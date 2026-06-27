<?php

namespace App\Http\Controllers\Pelanggan;

use App\Http\Controllers\Controller;
use App\Models\Alat;
use App\Models\DetailPenyewaan;
use App\Models\Pembayaran;
use App\Models\Penyewaan;
use App\Models\Wilayah; // IMPORT MODEL WILAYAH
use App\Models\Pengiriman; // IMPORT MODEL PENGIRIMAN
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PenyewaanController extends Controller
{
    public function index()
    {
        $petani = auth()->user()->petani;

        $penyewaan = Penyewaan::with(['detailPenyewaan.alat.kategoriAlat', 'pembayaran', 'pengiriman.wilayah'])
            ->where('id_petani', $petani->id_petani)
            ->orderByDesc('created_at')
            ->paginate(10);

        return view('pelanggan.penyewaan.index', compact('penyewaan'));
    }

    public function create($id_alat)
    {
        $alat = Alat::with('kategoriAlat')->findOrFail($id_alat);

        if (!$this->isRentable($alat)) {
            return redirect()->route('katalog.index')
                ->with('error', 'Alat sedang tidak layak disewa.');
        }

        // AMBIL DATA MASTER WILAYAH (KOTA) UNTUK DROPDOWN DI FORM CHECKOUT
        $daftarWilayah = Wilayah::orderBy('nama_kota', 'asc')->get();

        return view('pelanggan.penyewaan.create', compact('alat', 'daftarWilayah'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'id_alat'           => 'required|exists:alat,id_alat',
            'tanggal_ambil'     => 'required|date|after_or_equal:today',
            'lama_sewa'         => 'required|integer|min:1|max:30',
            'catatan'           => 'nullable|string|max:500',

            // VALIDASI TAMBAHAN UNTUK LOGISTIK KOTA
            'metode_pengiriman' => 'required|in:ambil_sendiri,diantarkan',
            'id_wilayah'        => 'required_if:metode_pengiriman,diantarkan|nullable|exists:wilayah,id_wilayah',
            'alamat_tujuan'     => 'required_if:metode_pengiriman,diantarkan|nullable|string|max:500',
            'foto_diri'         => 'required|image|mimes:jpeg,png,jpg,webp|max:2048',
        ]);

        $alat   = Alat::findOrFail($validated['id_alat']);
        $petani = auth()->user()->petani;

        if (!$this->isRentable($alat)) {
            return back()->with('error', 'Alat tidak tersedia untuk disewa saat ini.');
        }

        $tanggalAmbil      = Carbon::parse($validated['tanggal_ambil']);
        $tanggalJatuhTempo = $tanggalAmbil->copy()->addDays((int) $validated['lama_sewa']);

        $isOverlap = Penyewaan::whereHas('detailPenyewaan', function ($query) use ($alat) {
            $query->where('id_alat', $alat->id_alat);
        })
            ->whereIn('status', ['menunggu', 'berjalan'])
            ->where(function ($query) use ($tanggalAmbil, $tanggalJatuhTempo) {
                $query->whereBetween('tanggal_ambil', [$tanggalAmbil, $tanggalJatuhTempo])
                    ->orWhereBetween('tanggal_jatuh_tempo', [$tanggalAmbil, $tanggalJatuhTempo])
                    ->orWhere(function ($query) use ($tanggalAmbil, $tanggalJatuhTempo) {
                        $query->where('tanggal_ambil', '<=', $tanggalAmbil)
                            ->where('tanggal_jatuh_tempo', '>=', $tanggalJatuhTempo);
                    });
            })
            ->exists();

        if ($isOverlap) {
            return back()->with('error', 'Alat sudah terjadwal untuk periode yang sama. Pilih tanggal lain atau alat lain.');
        }

        DB::beginTransaction();
        try {
            // 1. Hitung biaya dasar sewa alat
            $biayaSewaAlat = $alat->harga_sewa * (int) $validated['lama_sewa'];
            $biayaKirim    = 0;

            // 2. Jika memilih 'diantarkan', ambil tarif ongkir dari master wilayah kota
            if ($validated['metode_pengiriman'] === 'diantarkan') {
                $wilayah = Wilayah::findOrFail($validated['id_wilayah']);
                $biayaKirim = $wilayah->tarif_ongkir;
            }

            // Total Biaya gabungan (Sewa + Ongkir Kota)
            $totalBiayaSemua = $biayaSewaAlat + $biayaKirim;

            // Upload foto data diri
            $fotoDiriPath = null;
            if ($request->hasFile('foto_diri')) {
                $fotoDiriPath = $request->file('foto_diri')->store('sewa_foto_diri', 'public');
            }

            // 3. Simpan ke tabel Penyewaan
            $penyewaan = Penyewaan::create([
                'id_petani'           => $petani->id_petani,
                'tanggal_ambil'       => $tanggalAmbil,
                'tanggal_jatuh_tempo' => $tanggalJatuhTempo,
                'lama_sewa'           => $validated['lama_sewa'],
                'total_biaya'         => $totalBiayaSemua, // Diisi total setelah ditambah ongkir
                'status'              => 'menunggu',
                'foto_diri'           => $fotoDiriPath,
            ]);

            // 4. Simpan ke tabel DetailPenyewaan
            DetailPenyewaan::create([
                'id_penyewaan' => $penyewaan->id_penyewaan,
                'id_alat'      => $alat->id_alat,
                'jumlah'       => 1,
                'subtotal'     => $biayaSewaAlat,
            ]);

            // 5. SIMPAN LOGIKA BARU KE TABEL PENGIRIMAN
            Pengiriman::create([
                'id_penyewaan'      => $penyewaan->id_penyewaan,
                'id_wilayah'        => $validated['metode_pengiriman'] === 'diantarkan' ? $validated['id_wilayah'] : null,
                'metode_pengiriman' => $validated['metode_pengiriman'],
                'alamat_tujuan'     => $validated['metode_pengiriman'] === 'diantarkan' ? $validated['alamat_tujuan'] : null,
                'biaya_kirim'       => $biayaKirim,
                'status_pengiriman' => 'menunggu',
            ]);

            // 6. Simpan ke tabel Pembayaran dengan grand total baru
            Pembayaran::create([
                'id_penyewaan' => $penyewaan->id_penyewaan,
                'total_bayar'  => $totalBiayaSemua,
                'metode_bayar' => null,
                'status'       => 'pending',
            ]);

            DB::commit();

            return redirect()->route('pelanggan.penyewaan.index')
                ->with('success', 'Pengajuan sewa berhasil! Menunggu konfirmasi & pembayaran.');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Gagal mengajukan sewa: ' . $e->getMessage());
        }
    }

    private function isRentable(Alat $alat): bool
    {
        return $alat->layak_disewa === 'ya'
            && $alat->status === 'tersedia'
            && $alat->status_kesehatan !== 'rusak';
    }
}
