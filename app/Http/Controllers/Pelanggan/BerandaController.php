<?php

namespace App\Http\Controllers\Pelanggan;

use App\Http\Controllers\Controller;
use App\Models\Alat;
use App\Models\KategoriAlat;
use App\Models\Penyewaan;

class BerandaController extends Controller
{
    public function index()
    {
        $totalAlat      = Alat::count();
        $alatTersedia   = Alat::where('layak_disewa', 'ya')->where('status', 'tersedia')->count();
        $totalKategori  = KategoriAlat::count();
        $transaksiAktif = Penyewaan::whereIn('status', ['menunggu', 'berjalan'])->count();

        $alatUnggulan = Alat::with('kategoriAlat')
            ->where('layak_disewa', 'ya')
            ->where('status', 'tersedia')
            ->orderByDesc('skor_kesehatan')
            ->limit(3)
            ->get();

        $kategori = KategoriAlat::withCount('alat')->orderBy('nama_kategori')->get();

        return view('pelanggan.beranda', compact(
            'totalAlat',
            'alatTersedia',
            'totalKategori',
            'transaksiAktif',
            'alatUnggulan',
            'kategori'
        ));
    }
}
