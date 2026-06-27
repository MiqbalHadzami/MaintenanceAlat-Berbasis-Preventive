<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Alat;
use App\Models\KategoriAlat;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class MasterAlatController extends Controller
{
    public function index()
    {
        $alat = Alat::with('kategoriAlat')->orderBy('nama_alat')->get();
        return view('admin.master.alat.index', compact('alat'));
    }

    public function create()
    {
        $kategori = KategoriAlat::orderBy('nama_kategori')->get();
        return view('admin.master.alat.create', compact('kategori'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'id_kategori'    => 'required|exists:kategori_alat,id_kategori',
            'kode_alat'      => 'required|string|max:50|unique:alat,kode_alat',
            'nama_alat'      => 'required|string|max:150',
            'deskripsi'      => 'nullable|string',
            'harga_sewa'     => 'required|numeric|min:0',
            'stok'           => 'required|integer|min:0',
            'threshold_jam'  => 'required|integer|min:1',
            'kondisi'        => 'required|in:baik,cukup,rusak',
            'gambar'         => 'nullable|image|max:2048',
        ]);

        if ($request->hasFile('gambar')) {
            $validated['gambar'] = $request->file('gambar')->store('alat', 'public');
        }

        Alat::create(array_merge($validated, [
            'status'           => 'tersedia',
            'jam_operasional'  => 0,
            'skor_kesehatan'   => 100,
            'status_kesehatan' => 'baik',
            'layak_disewa'     => 'ya',
        ]));

        return redirect()->route('admin.master.alat.index')
            ->with('success', 'Data alat berhasil ditambahkan.');
    }

    public function edit(Alat $master_alat)
    {
        $alat     = $master_alat;
        $kategori = KategoriAlat::orderBy('nama_kategori')->get();
        return view('admin.master.alat.edit', compact('alat', 'kategori'));
    }

    public function update(Request $request, Alat $master_alat)
    {
        $validated = $request->validate([
            'id_kategori'   => 'required|exists:kategori_alat,id_kategori',
            'kode_alat'     => 'required|string|max:50|unique:alat,kode_alat,' . $master_alat->id_alat . ',id_alat',
            'nama_alat'     => 'required|string|max:150',
            'deskripsi'     => 'nullable|string',
            'harga_sewa'    => 'required|numeric|min:0',
            'stok'          => 'required|integer|min:0',
            'threshold_jam' => 'required|integer|min:1',
            'kondisi'       => 'required|in:baik,cukup,rusak',
            'gambar'        => 'nullable|image|max:2048',
        ]);

        if ($request->hasFile('gambar')) {
            if ($master_alat->gambar) {
                Storage::disk('public')->delete($master_alat->gambar);
            }
            $validated['gambar'] = $request->file('gambar')->store('alat', 'public');
        }

        $master_alat->update($validated);

        return redirect()->route('admin.master.alat.index')
            ->with('success', 'Data alat berhasil diperbarui.');
    }

    public function destroy(Alat $master_alat)
    {
        if ($master_alat->status === 'disewa') {
            return back()->with('error', 'Alat sedang disewa, tidak dapat dihapus.');
        }

        $master_alat->delete();

        return redirect()->route('admin.master.alat.index')
            ->with('success', 'Data alat berhasil dihapus.');
    }
}
