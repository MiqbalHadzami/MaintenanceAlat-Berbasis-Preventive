<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Alat;
use App\Models\LaporanKerusakan;
use App\Models\Perawatan;
use App\Models\RiwayatKondisiAlat;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class LaporanKerusakanController extends Controller
{
    /**
     * Daftar semua laporan kerusakan.
     */
    public function index()
    {
        $laporan = LaporanKerusakan::with(['alat.kategoriAlat', 'pengembalian'])
            ->orderByRaw("FIELD(status_perbaikan, 'menunggu', 'diperbaiki', 'selesai', 'tidak_layak')")
            ->orderByDesc('created_at')
            ->paginate(15);

        // Statistik ringkas untuk header
        $stats = [
            'menunggu'    => LaporanKerusakan::where('status_perbaikan', 'menunggu')->count(),
            'diperbaiki'  => LaporanKerusakan::where('status_perbaikan', 'diperbaiki')->count(),
            'selesai'     => LaporanKerusakan::where('status_perbaikan', 'selesai')->count(),
            'tidak_layak' => LaporanKerusakan::where('status_perbaikan', 'tidak_layak')->count(),
        ];

        return view('admin.laporan_kerusakan.index', compact('laporan', 'stats'));
    }

    /**
     * Form buat laporan kerusakan baru (manual oleh admin).
     */
    public function create()
    {
        $alat = Alat::with('kategoriAlat')
            ->whereIn('status', ['rusak', 'maintenance', 'tersedia'])
            ->orderBy('nama_alat')
            ->get();

        return view('admin.laporan_kerusakan.create', compact('alat'));
    }

    /**
     * Simpan laporan kerusakan baru.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'id_alat'             => 'required|exists:alat,id_alat',
            'judul_kerusakan'     => 'required|string|max:200',
            'deskripsi_kerusakan' => 'required|string',
            'tingkat_kerusakan'   => 'required|in:ringan,sedang,berat',
            'estimasi_biaya'      => 'required|numeric|min:0',
            'foto_kerusakan'      => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        $alat = Alat::findOrFail($validated['id_alat']);

        DB::beginTransaction();
        try {
            $fotoPath = null;
            if ($request->hasFile('foto_kerusakan')) {
                $fotoPath = $request->file('foto_kerusakan')
                                    ->store('kerusakan', 'public');
            }

            LaporanKerusakan::create(array_merge($validated, [
                'foto_kerusakan'   => $fotoPath,
                'status_perbaikan' => 'menunggu',
            ]));

            // Update status alat → rusak / maintenance
            $statusBaru = $validated['tingkat_kerusakan'] === 'berat' ? 'rusak' : 'maintenance';
            $alat->update([
                'status'           => $statusBaru,
                'layak_disewa'     => 'tidak',
                'status_kesehatan' => $statusBaru === 'rusak' ? 'rusak' : 'perlu_perawatan',
            ]);

            RiwayatKondisiAlat::create([
                'id_alat'            => $alat->id_alat,
                'tanggal'            => now(),
                'kondisi_sebelumnya' => $alat->getOriginal('status') ?? $alat->status,
                'kondisi_sekarang'   => $statusBaru,
                'keterangan'         => 'Laporan kerusakan dibuat: ' . $validated['judul_kerusakan'],
            ]);

            DB::commit();
            return redirect()->route('admin.laporan-kerusakan.index')
                ->with('success', 'Laporan kerusakan berhasil dibuat. Status alat diperbarui.');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Gagal menyimpan laporan: ' . $e->getMessage());
        }
    }

    /**
     * Ubah status perbaikan laporan.
     * Mendukung: menunggu → diperbaiki → selesai / tidak_layak
     */
    public function updateStatus(Request $request, $id_laporan)
    {
        $validated = $request->validate([
            'status_perbaikan'          => 'required|in:diperbaiki,selesai,tidak_layak',
            'teknisi'                   => 'nullable|string|max:100',
            'catatan_teknisi'           => 'nullable|string|max:1000',
            'biaya_aktual'              => 'nullable|numeric|min:0',
            'tanggal_selesai_perbaikan' => 'nullable|date',
        ]);

        $laporan = LaporanKerusakan::with('alat')->findOrFail($id_laporan);
        $alat    = $laporan->alat;

        DB::beginTransaction();
        try {
            $update = [
                'status_perbaikan' => $validated['status_perbaikan'],
                'teknisi'          => $validated['teknisi'] ?? $laporan->teknisi,
                'catatan_teknisi'  => $validated['catatan_teknisi'] ?? $laporan->catatan_teknisi,
                'biaya_aktual'     => $validated['biaya_aktual'] ?? $laporan->biaya_aktual,
            ];

            if ($validated['status_perbaikan'] === 'diperbaiki') {
                $update['tanggal_mulai_perbaikan'] = now()->toDateString();
            }

            if (in_array($validated['status_perbaikan'], ['selesai', 'tidak_layak'])) {
                $update['tanggal_selesai_perbaikan'] = $validated['tanggal_selesai_perbaikan'] ?? now()->toDateString();
            }

            $laporan->update($update);

            // ── Update status alat berdasarkan hasil perbaikan ──────────
            if ($validated['status_perbaikan'] === 'selesai') {
                $alat->update([
                    'status'                 => 'tersedia',
                    'layak_disewa'           => 'ya',
                    'status_kesehatan'       => 'baik',
                    'jam_operasional'        => 0,
                    'skor_kesehatan'         => 100,
                    'tanggal_servis_terakhir'=> now()->toDateString(),
                ]);

                // Buat record perawatan corrective
                Perawatan::create([
                    'id_alat'           => $alat->id_alat,
                    'tanggal_perawatan' => now(),
                    'jenis_perawatan'   => 'corrective',
                    'status_perawatan'  => 'selesai',
                    'biaya_perawatan'   => $validated['biaya_aktual'] ?? 0,
                    'keterangan'        => 'Perbaikan kerusakan: ' . $laporan->judul_kerusakan,
                    'teknisi'           => $validated['teknisi'] ?? null,
                    'jam_servis'        => $alat->jam_operasional,
                ]);

                RiwayatKondisiAlat::create([
                    'id_alat'            => $alat->id_alat,
                    'tanggal'            => now(),
                    'kondisi_sebelumnya' => 'rusak',
                    'kondisi_sekarang'   => 'tersedia',
                    'keterangan'         => 'Perbaikan selesai — alat tersedia kembali.',
                ]);

            } elseif ($validated['status_perbaikan'] === 'tidak_layak') {
                // Alat write-off → nonaktifkan permanen
                $alat->update([
                    'status'           => 'rusak',
                    'layak_disewa'     => 'tidak',
                    'status_kesehatan' => 'rusak',
                    'skor_kesehatan'   => 0,
                ]);

                RiwayatKondisiAlat::create([
                    'id_alat'            => $alat->id_alat,
                    'tanggal'            => now(),
                    'kondisi_sebelumnya' => 'rusak',
                    'kondisi_sekarang'   => 'tidak_layak (write-off)',
                    'keterangan'         => 'Alat dinyatakan tidak layak digunakan. Laporan: ' . $laporan->judul_kerusakan,
                ]);
            }

            DB::commit();
            return back()->with('success', 'Status perbaikan berhasil diperbarui.');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Gagal memperbarui status: ' . $e->getMessage());
        }
    }
}
