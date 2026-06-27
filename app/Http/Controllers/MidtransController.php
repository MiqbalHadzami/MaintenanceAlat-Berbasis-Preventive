<?php

namespace App\Http\Controllers;

use App\Models\Pembayaran;
use App\Models\Penyewaan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Midtrans\Config;
use Midtrans\Snap;

class MidtransController extends Controller
{
    /**
     * Konfigurasi Midtrans sekali pakai.
     */
    private function configureMidtrans(): void
    {
        Config::$serverKey    = config('services.midtrans.server_key');
        Config::$isProduction = config('services.midtrans.is_production', false);
        Config::$isSanitized  = true;
        Config::$is3ds        = true;
    }

    // =========================================================
    // HALAMAN PEMBAYARAN — Generate Snap Token & tampilkan UI
    // =========================================================
    public function bayar($id_penyewaan)
    {
        $penyewaan = Penyewaan::with([
            'pembayaran',
            'petani.user',
            'detailPenyewaan.alat',
        ])->findOrFail($id_penyewaan);

        // Pastikan transaksi milik pelanggan yang sedang login
        $petani = auth()->user()->petani;
        if ($penyewaan->id_petani !== $petani->id_petani) {
            abort(403, 'Akses ditolak.');
        }

        $pembayaran = $penyewaan->pembayaran;

        if (!$pembayaran) {
            return back()->with('error', 'Data pembayaran tidak ditemukan.');
        }

        if ($pembayaran->status === 'dibayar') {
            return back()->with('info', 'Transaksi ini sudah dibayar sebelumnya.');
        }

        // Jika snap_token sudah ada dan belum expired, gunakan kembali
        if ($pembayaran->snap_token) {
            return view('pelanggan.penyewaan.bayar', compact('penyewaan', 'pembayaran'));
        }

        // Generate Snap Token baru
        $this->configureMidtrans();

        $orderId = 'SEWA-' . $penyewaan->id_penyewaan . '-' . time();

        $params = [
            'transaction_details' => [
                'order_id'     => $orderId,
                'gross_amount' => (int) $pembayaran->total_bayar,
            ],
            'customer_details' => [
                'first_name' => $penyewaan->petani->nama_petani ?? $penyewaan->petani->user->name,
                'email'      => $penyewaan->petani->email ?? $penyewaan->petani->user->email,
                'phone'      => $penyewaan->petani->no_hp ?? '-',
            ],
            'item_details' => [
                [
                    'id'       => 'ALAT-' . ($penyewaan->detailPenyewaan->first()->id_alat ?? 0),
                    'price'    => (int) $pembayaran->total_bayar,
                    'quantity' => 1,
                    'name'     => 'Sewa: ' . ($penyewaan->detailPenyewaan->first()->alat->nama_alat ?? 'Alat Pertanian'),
                ],
            ],
        ];

        try {
            $snapToken = Snap::getSnapToken($params);

            $pembayaran->update([
                'snap_token'        => $snapToken,
                'midtrans_order_id' => $orderId,
            ]);
        } catch (\Exception $e) {
            Log::error('Midtrans Error: ' . $e->getMessage());
            return back()->with('error', 'Gagal menghubungi layanan pembayaran. Coba beberapa saat lagi.');
        }

        return view('pelanggan.penyewaan.bayar', compact('penyewaan', 'pembayaran'));
    }

    // =========================================================
    // WEBHOOK CALLBACK — Dipanggil oleh server Midtrans
    // =========================================================
    public function callback(Request $request)
    {
        $payload    = $request->all();
        $serverKey  = config('services.midtrans.server_key');
        $orderId    = $payload['order_id']     ?? '';
        $statusCode = $payload['status_code']  ?? '';
        $grossAmount = $payload['gross_amount'] ?? '';

        // Verifikasi signature key (wajib untuk keamanan)
        $signatureKey = hash('sha512', $orderId . $statusCode . $grossAmount . $serverKey);

        if ($signatureKey !== ($payload['signature_key'] ?? '')) {
            Log::warning('Midtrans webhook: invalid signature for order ' . $orderId);
            return response()->json(['message' => 'Invalid signature'], 403);
        }

        $pembayaran = Pembayaran::where('midtrans_order_id', $orderId)->first();

        if (!$pembayaran) {
            Log::warning('Midtrans webhook: order not found — ' . $orderId);
            return response()->json(['message' => 'Order not found'], 404);
        }

        $transactionStatus = $payload['transaction_status'] ?? '';
        $fraudStatus       = $payload['fraud_status']       ?? '';

        if ($transactionStatus === 'capture' && $fraudStatus === 'accept') {
            $this->markAsPaid($pembayaran, $payload);
        } elseif ($transactionStatus === 'settlement') {
            $this->markAsPaid($pembayaran, $payload);
        } elseif (in_array($transactionStatus, ['cancel', 'deny', 'expire'])) {
            $pembayaran->update(['status' => 'gagal']);
        } elseif ($transactionStatus === 'pending') {
            $pembayaran->update(['status' => 'pending']);
        }

        return response()->json(['message' => 'OK']);
    }

    /**
     * Helper: tandai pembayaran sebagai berhasil.
     */
    private function markAsPaid(Pembayaran $pembayaran, array $payload): void
    {
        $pembayaran->update([
            'status'       => 'dibayar',
            'metode_bayar' => $payload['payment_type'] ?? null,
            'tanggal_bayar' => now(),
        ]);

        Log::info('Pembayaran berhasil untuk order: ' . $pembayaran->midtrans_order_id);
    }
}
