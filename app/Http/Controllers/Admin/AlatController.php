<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Alat;
use App\Models\Perawatan;
use App\Models\RiwayatKondisiAlat;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AlatController extends Controller
{
    /**
     * Halaman kontrol siklus hidup & kelayakan sewa (Lock/Unlock).
     */
    public function index()
    {
        $alat = Alat::with('kategoriAlat')
            ->orderBy('nama_alat')
            ->get();

        return view('admin.alat.index', compact('alat'));
    }

    /**
     * Kunci alat — nonaktifkan kelayakan sewa.
     */
    public function lock(Request $request, $id_alat)
    {
        $alat = Alat::findOrFail($id_alat);

        if ($alat->status === 'disewa') {
            return back()->with('error', 'Alat sedang disewa, tidak dapat dikunci.');
        }

        $statusSebelum = $alat->status;
        $alat->layak_disewa = 'tidak';
        if ($alat->status === 'tersedia') {
            $alat->status = 'maintenance';
        }
        $alat->save();

        RiwayatKondisiAlat::create([
            'id_alat'            => $alat->id_alat,
            'tanggal'            => now(),
            'kondisi_sebelumnya' => $statusSebelum,
            'kondisi_sekarang'   => 'maintenance (locked)',
            'keterangan'         => 'Admin mengunci alat — layak_disewa = tidak',
        ]);

        return back()->with('success', "Alat \"{$alat->nama_alat}\" berhasil dikunci.");
    }

    /**
     * Buka kunci alat — aktifkan kelayakan sewa.
     */
    public function unlock(Request $request, $id_alat)
    {
        $alat = Alat::findOrFail($id_alat);

        if ($alat->status_kesehatan === 'rusak') {
            return back()->with('error', 'Alat rusak, selesaikan perbaikan terlebih dahulu.');
        }

        if ($alat->jam_operasional >= $alat->threshold_jam) {
            return back()->with('error', 'Jam operasional masih melebihi threshold. Kirim ke bengkel dulu.');
        }

        $alat->layak_disewa     = 'ya';
        $alat->status           = 'tersedia';
        $alat->status_kesehatan = 'baik';
        $alat->save();

        RiwayatKondisiAlat::create([
            'id_alat'            => $alat->id_alat,
            'tanggal'            => now(),
            'kondisi_sebelumnya' => 'maintenance (locked)',
            'kondisi_sekarang'   => 'tersedia (unlocked)',
            'keterangan'         => 'Admin membuka kunci alat — layak_disewa = ya',
        ]);

        return back()->with('success', "Alat \"{$alat->nama_alat}\" berhasil dibuka kuncinya.");
    }

    /**
     * Kirim alat ke bengkel — buat jadwal perawatan & set status maintenance.
     */
    public function kirimKeBengkel(Request $request, $id_alat)
    {
        $validated = $request->validate([
            'keterangan' => 'nullable|string|max:500',
        ]);

        $alat = Alat::findOrFail($id_alat);

        if ($alat->status === 'disewa') {
            return back()->with('error', 'Alat sedang disewa, tidak dapat dikirim ke bengkel.');
        }

        DB::beginTransaction();
        try {
            $statusSebelum = $alat->status;
            $alat->status           = 'maintenance';
            $alat->status_kesehatan = 'perlu_perawatan';
            $alat->layak_disewa     = 'tidak';
            $alat->save();

            Perawatan::create([
                'id_alat'           => $alat->id_alat,
                'tanggal_perawatan' => now(),
                'biaya_perawatan'   => 0,
                'keterangan'        => $validated['keterangan'] ?? 'Perawatan preventive — threshold jam tercapai',
                'jenis_perawatan'   => 'preventive',
                'status_perawatan'  => 'dijadwalkan',
                'jam_servis'        => $alat->jam_operasional,
                'teknisi'           => null,
            ]);

            RiwayatKondisiAlat::create([
                'id_alat'            => $alat->id_alat,
                'tanggal'            => now(),
                'kondisi_sebelumnya' => $statusSebelum,
                'kondisi_sekarang'   => 'maintenance',
                'keterangan'         => 'Dikirim ke bengkel — jam: ' . $alat->jam_operasional . '/' . $alat->threshold_jam,
            ]);

            DB::commit();
            return back()->with('success', "Alat \"{$alat->nama_alat}\" dikirim ke bengkel untuk perawatan.");
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Gagal mengirim ke bengkel: ' . $e->getMessage());
        }
    }
}
