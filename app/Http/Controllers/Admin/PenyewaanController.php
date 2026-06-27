<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Alat;
use App\Models\Pembayaran;
use App\Models\Penyewaan;
use App\Models\RiwayatKondisiAlat;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class PenyewaanController extends Controller
{
    /**
     * Daftar semua transaksi sewa — admin bisa filter berdasarkan status.
     */
    public function index(Request $request)
    {
        $query = Penyewaan::with([
            'petani.user',
            'detailPenyewaan.alat.kategoriAlat',
            'pembayaran',
            'pengiriman.wilayah',
        ])->orderByRaw("FIELD(status, 'menunggu', 'berjalan', 'selesai', 'dibatalkan')");

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $penyewaan       = $query->orderByDesc('created_at')->paginate(15)->withQueryString();
        $statusCount     = [
            'semua'       => Penyewaan::count(),
            'menunggu'    => Penyewaan::where('status', 'menunggu')->count(),
            'berjalan'    => Penyewaan::where('status', 'berjalan')->count(),
            'selesai'     => Penyewaan::where('status', 'selesai')->count(),
            'dibatalkan'  => Penyewaan::where('status', 'dibatalkan')->count(),
        ];

        return view('admin.penyewaan.index', compact('penyewaan', 'statusCount'));
    }

    /**
     * APPROVE BOOKING
     *
     * Alur yang benar:
     * 1. Admin approve dulu (status: menunggu → berjalan)
     * 2. Alat dikunci dari disewa pihak lain
     * 3. Status logistik diubah sesuai metode pengiriman
     * 4. Pembayaran TIDAK perlu dibayar dulu — pelanggan bayar setelah approved
     *    (cocok untuk sistem COD / transfer manual yang dikonfirmasi admin)
     *
     * Catatan: Jika menggunakan Midtrans Snap, pembayaran sudah terjadi
     * sebelum order masuk. Kita dukung kedua alur.
     */
    public function approve(Request $request, $id_penyewaan)
    {
        $penyewaan = Penyewaan::with([
            'detailPenyewaan.alat',
            'pembayaran',
            'pengiriman',
        ])->findOrFail($id_penyewaan);

        if ($penyewaan->status !== 'menunggu') {
            return back()->with('error', 'Booking ini sudah tidak bisa diubah (status: ' . $penyewaan->status . ').');
        }

        $detail = $penyewaan->detailPenyewaan->first();
        $alat   = $detail?->alat;

        if (!$alat) {
            return back()->with('error', 'Data alat dalam transaksi ini tidak ditemukan.');
        }

        // Cek ketersediaan alat saat ini (mungkin sudah dipesan orang lain duluan)
        if (!in_array($alat->status, ['tersedia'])) {
            return back()->with('error', "Alat \"{$alat->nama_alat}\" tidak lagi tersedia (status: {$alat->status}). Tidak bisa approve.");
        }

        if ($alat->layak_disewa === 'tidak') {
            return back()->with('error', "Alat \"{$alat->nama_alat}\" sedang dikunci/tidak layak disewa.");
        }

        DB::beginTransaction();
        try {
            // 1. Ubah status penyewaan → berjalan
            $penyewaan->status = 'berjalan';
            $penyewaan->save();

            // 2. Kunci alat — tidak bisa disewa pihak lain
            $alat->status      = 'disewa';
            $alat->layak_disewa = 'tidak';
            $alat->save();

            // 3. Catat riwayat kondisi alat
            RiwayatKondisiAlat::create([
                'id_alat'            => $alat->id_alat,
                'tanggal'            => now(),
                'kondisi_sebelumnya' => 'tersedia',
                'kondisi_sekarang'   => 'disewa',
                'keterangan'         => "Disetujui oleh admin — Booking #" . $penyewaan->id_penyewaan,
            ]);

            // 4. Update status pengiriman berdasarkan metode
            if ($penyewaan->pengiriman) {
                if ($penyewaan->pengiriman->metode_pengiriman === 'diantarkan') {
                    $penyewaan->pengiriman->status_pengiriman = 'proses_antar';
                    $penyewaan->pengiriman->tanggal_kirim     = Carbon::now();
                } else {
                    // ambil_sendiri → petani datang ambil ke gudang
                    $penyewaan->pengiriman->status_pengiriman = 'siap_diambil';
                }

                // Simpan nama kurir jika ada dari form input admin
                if ($request->filled('nama_kurir')) {
                    $penyewaan->pengiriman->nama_kurir = $request->nama_kurir;
                }

                $penyewaan->pengiriman->save();
            }

            DB::commit();

            $msg = "Booking #{$penyewaan->id_penyewaan} berhasil disetujui.";
            if ($penyewaan->pembayaran && $penyewaan->pembayaran->status === 'pending') {
                $msg .= " Pelanggan perlu menyelesaikan pembayaran Rp " . number_format($penyewaan->pembayaran->total_bayar, 0, ',', '.');
            }

            return back()->with('success', $msg);
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Gagal menyetujui booking: ' . $e->getMessage());
        }
    }

    /**
     * TOLAK BOOKING
     * - Ubah status penyewaan → dibatalkan
     * - Ubah status pembayaran → gagal (jika ada)
     * - Set status pengiriman → dibatalkan (bukan 'selesai' — itu salah logika)
     * - Kembalikan alat ke 'tersedia' jika sempat dikunci
     */
    public function reject(Request $request, $id_penyewaan)
    {
        $penyewaan = Penyewaan::with([
            'detailPenyewaan.alat',
            'pembayaran',
            'pengiriman',
        ])->findOrFail($id_penyewaan);

        if ($penyewaan->status !== 'menunggu') {
            return back()->with('error', 'Booking ini sudah tidak bisa ditolak (status: ' . $penyewaan->status . ').');
        }

        $validated = $request->validate([
            'alasan_tolak' => 'nullable|string|max:500',
        ]);

        DB::beginTransaction();
        try {
            $penyewaan->status = 'dibatalkan';
            $penyewaan->save();

            // Batalkan pembayaran jika ada
            if ($penyewaan->pembayaran) {
                $penyewaan->pembayaran->status    = 'gagal';
                $penyewaan->pembayaran->save();
            }

            // PERBAIKAN: status pengiriman → dibatalkan, bukan 'selesai'
            if ($penyewaan->pengiriman) {
                $penyewaan->pengiriman->status_pengiriman = 'dibatalkan';
                $penyewaan->pengiriman->save();
            }

            // Kembalikan alat jika statusnya sudah terlanjur berubah
            $alat = $penyewaan->detailPenyewaan->first()?->alat;
            if ($alat && $alat->status === 'disewa') {
                $alat->status       = 'tersedia';
                $alat->layak_disewa = 'ya';
                $alat->save();

                RiwayatKondisiAlat::create([
                    'id_alat'            => $alat->id_alat,
                    'tanggal'            => now(),
                    'kondisi_sebelumnya' => 'disewa',
                    'kondisi_sekarang'   => 'tersedia',
                    'keterangan'         => "Booking #{$penyewaan->id_penyewaan} ditolak/dibatalkan admin.",
                ]);
            }

            DB::commit();
            return back()->with('success', "Booking #{$penyewaan->id_penyewaan} berhasil ditolak.");
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Gagal menolak booking: ' . $e->getMessage());
        }
    }

    /**
     * KONFIRMASI SERAH TERIMA FISIK ALAT
     * - Diklik saat alat sudah benar-benar di tangan petani
     * - Update status_pengiriman → sampai_lokasi
     */
    public function ambil(Request $request, $id_penyewaan)
    {
        $penyewaan = Penyewaan::with(['pengiriman'])->findOrFail($id_penyewaan);

        if ($penyewaan->status !== 'berjalan') {
            return back()->with('error', 'Booking harus berstatus berjalan untuk konfirmasi serah terima.');
        }

        DB::beginTransaction();
        try {
            if ($penyewaan->pengiriman) {
                $penyewaan->pengiriman->status_pengiriman = 'sampai_lokasi';

                // Untuk ambil sendiri, tanggal kirim baru diisi saat fisik berpindah tangan
                if ($penyewaan->pengiriman->metode_pengiriman === 'ambil_sendiri') {
                    $penyewaan->pengiriman->tanggal_kirim = Carbon::now();
                }

                $penyewaan->pengiriman->save();
            }

            DB::commit();
            return back()->with('success', 'Alat berhasil diserahterimakan kepada petani.');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Gagal memperbarui status serah terima: ' . $e->getMessage());
        }
    }

    /**
     * KONFIRMASI ALAT SUDAH KEMBALI KE POOL (tanpa inspeksi detail)
     *
     * PENTING: Ini hanya untuk kasus darurat / fast-track.
     * Alur normal pengembalian harus melalui PengembalianController::store()
     * yang punya kalkulasi denda, foto kerusakan, update jam operasional, dll.
     *
     * Method ini hanya menutup status penyewaan dan pengiriman,
     * TIDAK mereset jam operasional alat (itu tugas form inspeksi).
     */
    public function selesaiSewa(Request $request, $id_penyewaan)
    {
        $penyewaan = Penyewaan::with([
            'detailPenyewaan.alat',
            'pengiriman',
            'pengembalian',   // cek apakah sudah punya data inspeksi
        ])->findOrFail($id_penyewaan);

        if ($penyewaan->status !== 'berjalan') {
            return back()->with('error', 'Transaksi harus berstatus berjalan untuk diselesaikan.');
        }

        // Jika sudah ada data pengembalian dari form inspeksi, redirect ke sana
        if ($penyewaan->pengembalian) {
            return back()->with('info', 'Pengembalian untuk transaksi ini sudah diproses melalui form inspeksi.');
        }

        DB::beginTransaction();
        try {
            // Ubah status penyewaan → selesai
            $penyewaan->status = 'selesai';
            $penyewaan->save();

            // Tutup jalur logistik
            if ($penyewaan->pengiriman) {
                $penyewaan->pengiriman->status_pengiriman = 'selesai';
                $penyewaan->pengiriman->tanggal_kembali   = Carbon::now();
                $penyewaan->pengiriman->save();
            }

            $alat = $penyewaan->detailPenyewaan->first()?->alat;
            $estimasiJam = (int) $penyewaan->lama_sewa * 8;

            // Kembalikan alat ke tersedia (jam operasional diupdate lewat form inspeksi)
            if ($alat && $alat->status === 'disewa') {
                $alat->jam_operasional += $estimasiJam;

                // Cek threshold
                if ($alat->jam_operasional >= $alat->threshold_jam) {
                    $alat->status           = 'maintenance';
                    $alat->layak_disewa     = 'tidak';
                    $alat->status_kesehatan = 'perlu_perawatan';
                } else {
                    $alat->status       = 'tersedia';
                    $alat->layak_disewa = 'ya';
                }

                // Hitung ulang skor kesehatan
                if ($alat->threshold_jam > 0) {
                    $persen = ($alat->jam_operasional / $alat->threshold_jam) * 100;
                    $alat->skor_kesehatan = max(0, min(100, round(100 - $persen)));
                }

                $alat->save();

                RiwayatKondisiAlat::create([
                    'id_alat'            => $alat->id_alat,
                    'tanggal'            => now(),
                    'kondisi_sebelumnya' => 'disewa',
                    'kondisi_sekarang'   => $alat->status,
                    'keterangan'         => "Sewa selesai (fast-track) — Booking #{$penyewaan->id_penyewaan}.",
                ]);
            }

            // ── Buat data Pengembalian default ──────────────────────────────
            $jatuhTempo     = Carbon::parse($penyewaan->tanggal_jatuh_tempo)->startOfDay();
            $tanggalKembali = Carbon::now()->startOfDay();
            $hariTerlambat  = $tanggalKembali->greaterThan($jatuhTempo)
                ? $jatuhTempo->diffInDays($tanggalKembali)
                : 0;
            $dendaKeterlambatan = $hariTerlambat * 50000;

            \App\Models\Pengembalian::create([
                'id_penyewaan'      => $penyewaan->id_penyewaan,
                'tanggal_kembali'   => now(),
                'hari_terlambat'    => $hariTerlambat,
                'denda'             => $dendaKeterlambatan,
                'denda_kerusakan'   => 0,
                'total_denda'       => $dendaKeterlambatan,
                'status_denda'      => $dendaKeterlambatan > 0 ? 'belum_bayar' : 'tidak_ada',
                'kondisi_alat'      => 'baik',
                'jam_penggunaan'    => $estimasiJam,
                'hasil_inspeksi'    => 'Diselesaikan otomatis (fast-track oleh admin)',
                'perlu_servis'      => ($alat && $alat->jam_operasional >= $alat->threshold_jam) ? 'ya' : 'tidak',
            ]);

            DB::commit();
            return back()->with('success', "Transaksi #{$penyewaan->id_penyewaan} berhasil diselesaikan (fast-track).");
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Gagal menyelesaikan sewa: ' . $e->getMessage());
        }
    }

    /**
     * KONFIRMASI PEMBAYARAN MANUAL OLEH ADMIN
     * (Untuk transfer bank / metode non-Midtrans)
     * Jika pembayaran dikonfirmasi tapi booking masih 'menunggu',
     * admin tetap harus approve booking secara terpisah.
     */
    public function konfirmasiPembayaran(Request $request, $id_penyewaan)
    {
        $penyewaan = Penyewaan::with('pembayaran')->findOrFail($id_penyewaan);

        if (!$penyewaan->pembayaran) {
            return back()->with('error', 'Data pembayaran tidak ditemukan.');
        }

        if ($penyewaan->pembayaran->status === 'dibayar') {
            return back()->with('info', 'Pembayaran sudah tercatat sebagai dibayar.');
        }

        $validated = $request->validate([
            'metode_bayar' => 'required|string|max:100',
        ]);

        $penyewaan->pembayaran->update([
            'status'        => 'dibayar',
            'metode_bayar'  => $validated['metode_bayar'],
            'tanggal_bayar' => now(),
        ]);

        return back()->with('success', 'Pembayaran berhasil dikonfirmasi. Silakan approve booking jika belum.');
    }
}
