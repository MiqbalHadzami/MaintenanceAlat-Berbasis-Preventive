<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\KategoriAlat;
use Illuminate\Http\Request;

class KategoriAlatController extends Controller
{
    public function index()
    {
        $kategori = KategoriAlat::withCount('alat')->orderBy('nama_kategori')->get();
        return view('admin.kategori.index', compact('kategori'));
    }

    public function create()
    {
        return view('admin.kategori.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_kategori' => 'required|string|max:100|unique:kategori_alat,nama_kategori',
        ]);

        KategoriAlat::create($validated);

        return redirect()->route('admin.kategori.index')
            ->with('success', 'Kategori alat berhasil ditambahkan.');
    }

    public function edit(KategoriAlat $kategori)
    {
        return view('admin.kategori.edit', compact('kategori'));
    }

    public function update(Request $request, KategoriAlat $kategori)
    {
        $validated = $request->validate([
            'nama_kategori' => 'required|string|max:100|unique:kategori_alat,nama_kategori,' . $kategori->id_kategori . ',id_kategori',
        ]);

        $kategori->update($validated);

        return redirect()->route('admin.kategori.index')
            ->with('success', 'Kategori alat berhasil diperbarui.');
    }

    public function destroy(KategoriAlat $kategori)
    {
        if ($kategori->alat()->count() > 0) {
            return back()->with('error', 'Kategori masih memiliki alat terdaftar, tidak dapat dihapus.');
        }

        $kategori->delete();

        return redirect()->route('admin.kategori.index')
            ->with('success', 'Kategori alat berhasil dihapus.');
    }
}
