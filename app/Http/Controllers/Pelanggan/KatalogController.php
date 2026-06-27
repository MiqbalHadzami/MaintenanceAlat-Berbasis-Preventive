<?php

namespace App\Http\Controllers\Pelanggan;

use App\Http\Controllers\Controller;
use App\Models\Alat;
use App\Models\KategoriAlat;
use Illuminate\Http\Request;

class KatalogController extends Controller
{
    public function index(Request $request)
    {
        $kategoriList = KategoriAlat::orderBy('nama_kategori')->get();
        $kategoriId   = $request->query('kategori');
        $cari         = $request->query('cari');

        $query = Alat::with('kategoriAlat')->orderBy('nama_alat');

        if ($kategoriId) {
            $query->where('id_kategori', $kategoriId);
        }

        if ($cari) {
            $query->where(function ($q) use ($cari) {
                $q->where('nama_alat', 'like', "%{$cari}%")
                  ->orWhere('kode_alat', 'like', "%{$cari}%");
            });
        }

        $alat = $query->get();

        return view('pelanggan.katalog', compact('alat', 'kategoriList', 'kategoriId', 'cari'));
    }

    public function show($id)
    {
        $alat = Alat::with('kategoriAlat')->findOrFail($id);
        return view('pelanggan.detail_alat', compact('alat'));
    }
}
