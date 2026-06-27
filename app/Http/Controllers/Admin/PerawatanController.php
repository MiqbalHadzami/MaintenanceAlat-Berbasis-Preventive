<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Perawatan;
use App\Models\Alat;
use Illuminate\Support\Facades\DB;

class PerawatanController extends Controller
{
    /**
     * Riwayat maintenance / perawatan alat.
     */
    public function index()
    {
        $perawatan = Perawatan::with('alat.kategoriAlat')
            ->orderByDesc('tanggal_perawatan')
            ->paginate(15);

        return view('admin.perawatan.index', compact('perawatan'));
    }

    /**
     * Tandai perawatan sebagai selesai dan reset alat terkait.
     * - Ubah status_perawatan menjadi 'selesai' di tabel perawatan.
     * - Reset jam_operasional alat jadi 0.
     * - Update status alat jadi 'tersedia', status_kesehatan 'baik', layak_disewa 'ya'.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id_perawatan
     * @return \Illuminate\Http\RedirectResponse
     */
    public function selesaiPerawatan(Request $request, $id_perawatan)
    {
        DB::beginTransaction();

        try {
            // Cari data perawatan dan alat terkait
            $perawatan = Perawatan::findOrFail($id_perawatan);
            $alat = Alat::findOrFail($perawatan->id_alat);

            // Update status perawatan
            $perawatan->status_perawatan = 'selesai';
            $perawatan->save();

            // Reset & update status alat
            $alat->jam_operasional   = 0;
            $alat->status            = 'tersedia';
            $alat->status_kesehatan  = 'baik';
            $alat->layak_disewa      = 'ya';
            $alat->tanggal_servis_terakhir = now()->toDateString();
            $alat->save();

            // Tambah riwayat kondisi alat
            \App\Models\RiwayatKondisiAlat::create([
                'id_alat'            => $alat->id_alat,
                'tanggal'            => now(),
                'kondisi_sebelumnya' => 'maintenance',
                'kondisi_sekarang'   => 'tersedia',
                'keterangan'         => 'Perawatan selesai — jam operasional direset ke 0.',
            ]);

            DB::commit();
            return redirect()->back()->with('success', 'Perawatan selesai dan alat tersedia kembali.');
        } catch (\Exception $e) {
            DB::rollBack();
            // Bisa disesuaikan dengan kebutuhan pesan
            return redirect()->back()->with('error', 'Gagal menyelesaikan perawatan: ' . $e->getMessage());
        }
    }
}
