<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Alat;
use App\Models\LaporanKerusakan;
use App\Models\Pengembalian;
use App\Models\Perawatan;
use App\Models\RiwayatKondisiAlat;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Carbon\Carbon;

class PengembalianController extends Controller
{
    /**
     * Daftar hasil inspeksi pengembalian alat.
     */
    public function index()
    {
        $pengembalian = Pengembalian::with([
            'penyewaan.petani',
            'penyewaan.detailPenyewaan.alat',
        ])
            ->orderByDesc('created_at')
            ->paginate(15);

        return view('admin.pengembalian.index', compact('pengembalian'));
    }

    /**
     * Form input pengembalian alat.
     */
    public function create()
    {
        $penyewaanAktif = \App\Models\Penyewaan::with(['petani', 'detailPenyewaan.alat'])
            ->where('status', 'berjalan')
            ->whereDoesntHave('pengembalian')
            ->orderByDesc('tanggal_ambil')
            ->get();

        return view('admin.pengembalian.create', compact('penyewaanAktif'));
    }

    /**
     * Proses pengembalian alat dengan kalkulasi denda lengkap.
     * - Denda keterlambatan: Rp 50.000 / hari
     * - Denda kerusakan: 20% (cukup) atau 50% (rusak) dari nilai sewa
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'id_penyewaan'      => 'required|exists:penyewaan,id_penyewaan',
            'jam_penggunaan'    => 'required|numeric|min:1',
            'hasil_inspeksi'    => 'nullable|string|max:500',
            'kondisi_alat'      => 'required|in:baik,cukup,rusak',
            'catatan_kerusakan' => 'nullable|string|max:1000',
            'foto_kerusakan'    => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        $penyewaan = \App\Models\Penyewaan::with('detailPenyewaan.alat')->findOrFail($validated['id_penyewaan']);
        $detail    = $penyewaan->detailPenyewaan->first();

        if (!$detail || !$detail->alat) {
            return back()->with('error', 'Data alat untuk transaksi ini tidak ditemukan.');
        }

        $alat = $detail->alat;

        DB::beginTransaction();
        try {
            // ── 1. Hitung Denda Keterlambatan ───────────────────────────
            $jatuhTempo     = Carbon::parse($penyewaan->tanggal_jatuh_tempo)->startOfDay();
            $tanggalKembali = Carbon::now()->startOfDay();
            $hariTerlambat  = $tanggalKembali->greaterThan($jatuhTempo)
                ? $jatuhTempo->diffInDays($tanggalKembali)
                : 0;
            $dendaKeterlambatan = $hariTerlambat * 50000;

            // ── 2. Hitung Denda Kerusakan ────────────────────────────────
            $nilaiSewa      = $alat->harga_sewa * $penyewaan->lama_sewa;
            $dendaKerusakan = 0;

            if ($validated['kondisi_alat'] === 'cukup') {
                $dendaKerusakan = $nilaiSewa * 0.20; // 20% dari nilai sewa
            } elseif ($validated['kondisi_alat'] === 'rusak') {
                $dendaKerusakan = $nilaiSewa * 0.50; // 50% dari nilai sewa
            }

            $totalDenda  = $dendaKeterlambatan + $dendaKerusakan;
            $statusDenda = $totalDenda > 0 ? 'belum_bayar' : 'tidak_ada';

            // ── 3. Upload Foto Kerusakan ─────────────────────────────────
            $fotoPath = null;
            if ($request->hasFile('foto_kerusakan')) {
                $fotoPath = $request->file('foto_kerusakan')
                                    ->store('kerusakan', 'public');
            }

            // ── 4. Akumulasi Jam Operasional Alat ───────────────────────
            $alat->jam_operasional += (int) $validated['jam_penggunaan'];

            // Cek threshold → maintenance
            if ($alat->jam_operasional >= $alat->threshold_jam) {
                $alat->status           = 'maintenance';
                $alat->status_kesehatan = 'perlu_perawatan';
                $alat->layak_disewa     = 'tidak';
            } elseif ($validated['kondisi_alat'] === 'rusak') {
                // Fisik rusak → status rusak
                $alat->status           = 'rusak';
                $alat->status_kesehatan = 'rusak';
                $alat->layak_disewa     = 'tidak';
            } else {
                // Kondisi baik atau cukup, belum threshold → tersedia
                $alat->status       = 'tersedia';
                $alat->layak_disewa = 'ya';
            }

            // Hitung ulang skor kesehatan
            if ($alat->threshold_jam > 0) {
                $persenPakai     = ($alat->jam_operasional / $alat->threshold_jam) * 100;
                $alat->skor_kesehatan = max(0, min(100, round(100 - $persenPakai)));
            }
            $alat->save();

            // ── 5. Simpan Data Pengembalian ──────────────────────────────
            $pengembalian = Pengembalian::create([
                'id_penyewaan'      => $penyewaan->id_penyewaan,
                'tanggal_kembali'   => now(),
                'hari_terlambat'    => $hariTerlambat,
                'denda'             => $dendaKeterlambatan,
                'denda_kerusakan'   => $dendaKerusakan,
                'total_denda'       => $totalDenda,
                'status_denda'      => $statusDenda,
                'kondisi_alat'      => $validated['kondisi_alat'],
                'jam_penggunaan'    => $validated['jam_penggunaan'],
                'hasil_inspeksi'    => $validated['hasil_inspeksi'] ?? null,
                'catatan_kerusakan' => $validated['catatan_kerusakan'] ?? null,
                'foto_kerusakan'    => $fotoPath,
                'perlu_servis'      => ($alat->jam_operasional >= $alat->threshold_jam || $validated['kondisi_alat'] === 'rusak') ? 'ya' : 'tidak',
            ]);

            // ── 6. Update Status Penyewaan ───────────────────────────────
            // Jika ada denda → status menunggu pelunasan
            $penyewaan->status = $totalDenda > 0 ? 'selesai' : 'selesai';
            $penyewaan->save();

            // ── 7. Jika Alat Rusak → Buat Laporan Kerusakan Otomatis ────
            if ($validated['kondisi_alat'] === 'rusak') {
                LaporanKerusakan::create([
                    'id_alat'             => $alat->id_alat,
                    'id_pengembalian'     => $pengembalian->id_pengembalian,
                    'judul_kerusakan'     => 'Kerusakan terdeteksi saat pengembalian #' . $penyewaan->id_penyewaan,
                    'deskripsi_kerusakan' => $validated['catatan_kerusakan'] ?? 'Alat dikembalikan dalam kondisi rusak.',
                    'foto_kerusakan'      => $fotoPath,
                    'tingkat_kerusakan'   => 'berat',
                    'estimasi_biaya'      => $dendaKerusakan,
                    'status_perbaikan'    => 'menunggu',
                ]);

                RiwayatKondisiAlat::create([
                    'id_alat'            => $alat->id_alat,
                    'tanggal'            => now(),
                    'kondisi_sebelumnya' => 'disewa',
                    'kondisi_sekarang'   => 'rusak',
                    'keterangan'         => 'Alat dikembalikan dalam kondisi rusak — laporan kerusakan dibuat otomatis.',
                ]);
            }

            DB::commit();

            $msg = 'Pengembalian berhasil diproses.';
            if ($totalDenda > 0) {
                $msg .= ' Total denda: Rp ' . number_format($totalDenda, 0, ',', '.') . ' (keterlambatan + kerusakan).';
            }

            return redirect()->route('admin.pengembalian.index')->with('success', $msg);
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }

    /**
     * Konfirmasi pelunasan denda pengembalian.
     */
    public function bayarDenda($id_pengembalian)
    {
        $pengembalian = Pengembalian::findOrFail($id_pengembalian);

        if ($pengembalian->status_denda === 'sudah_bayar') {
            return back()->with('info', 'Denda sudah lunas.');
        }

        $pengembalian->status_denda = 'sudah_bayar';
        $pengembalian->save();

        return back()->with('success', 'Denda berhasil dilunasi.');
    }
}
