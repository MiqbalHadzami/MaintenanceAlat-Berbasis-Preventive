<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Alat;
use App\Models\Pembayaran;
use App\Models\Penyewaan;
use App\Models\RiwayatKondisiAlat;
use Illuminate\Http\Request;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class PembayaranController extends Controller
{
    /**
     * Daftar semua pembayaran — bisa filter berdasarkan status.
     */
    public function index(Request $request)
    {
        $query = Pembayaran::with([
            'penyewaan.petani.user',
            'penyewaan.detailPenyewaan.alat',
        ])->orderByRaw("FIELD(status, 'pending', 'dibayar', 'gagal')")->orderByDesc('created_at');

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $pembayaran = $query->paginate(15)->withQueryString();

        $statusCount = [
            'semua'   => Pembayaran::count(),
            'pending' => Pembayaran::where('status', 'pending')->count(),
            'dibayar' => Pembayaran::where('status', 'dibayar')->count(),
            'gagal'   => Pembayaran::where('status', 'gagal')->count(),
        ];

        return view('admin.pembayaran.index', compact('pembayaran', 'statusCount'));
    }

    /**
     * Konfirmasi pembayaran manual oleh admin (untuk transfer bank, dll.)
     *
     * PERBAIKAN:
     * - Sebelumnya hanya update status pembayaran saja tanpa efek apapun.
     * - Sekarang dicatat metode bayar dan tanggal bayar yang akurat.
     * - Tidak otomatis approve penyewaan — itu tetap tugas admin secara terpisah
     *   agar ada prinsip 4-eyes check.
     */
    public function update(Request $request, $id_pembayaran)
    {
        $pembayaran = Pembayaran::with('penyewaan')->findOrFail($id_pembayaran);

        $validated = $request->validate([
            'status'       => 'required|in:pending,dibayar,gagal',
            'metode_bayar' => 'nullable|string|max:100',
        ]);

        DB::beginTransaction();
        try {
            $statusLama = $pembayaran->status;
            $pembayaran->status = $validated['status'];

            if ($validated['status'] === 'dibayar') {
                $pembayaran->tanggal_bayar = Carbon::now();
                $pembayaran->metode_bayar  = $validated['metode_bayar'] ?? 'transfer_manual';
            }

            // Jika status diubah ke 'gagal', pastikan penyewaan juga dibatalkan
            if ($validated['status'] === 'gagal' && $pembayaran->penyewaan) {
                if ($pembayaran->penyewaan->status === 'menunggu') {
                    $pembayaran->penyewaan->status = 'dibatalkan';
                    $pembayaran->penyewaan->save();
                }
            }

            $pembayaran->save();

            DB::commit();

            $msg = 'Status pembayaran diperbarui: ' . strtoupper($statusLama) . ' → ' . strtoupper($validated['status']) . '.';
            if ($validated['status'] === 'dibayar') {
                $msg .= ' Silakan approve booking #' . ($pembayaran->penyewaan?->id_penyewaan) . ' jika belum.';
            }

            return back()->with('success', $msg);
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Gagal memperbarui pembayaran: ' . $e->getMessage());
        }
    }
}
