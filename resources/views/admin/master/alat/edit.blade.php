@extends('layouts.admin_layout')

@section('title', 'Edit Alat')
@section('page_title', 'Edit Data Alat')

@section('admin_content')
<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="card border-0 shadow-sm">
            <div class="card-body p-4">
                <form action="{{ route('admin.master.alat.update', $alat->id_alat) }}" method="POST" enctype="multipart/form-data">
                    @csrf @method('PUT')
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Kategori</label>
                            <select name="id_kategori" class="form-select @error('id_kategori') is-invalid @enderror" required>
                                @foreach($kategori as $k)
                                <option value="{{ $k->id_kategori }}" {{ old('id_kategori', $alat->id_kategori) == $k->id_kategori ? 'selected' : '' }}>{{ $k->nama_kategori }}</option>
                                @endforeach
                            </select>
                            @error('id_kategori')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Kode Alat</label>
                            <input type="text" name="kode_alat" class="form-control @error('kode_alat') is-invalid @enderror" value="{{ old('kode_alat', $alat->kode_alat) }}" required>
                            @error('kode_alat')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-12">
                            <label class="form-label fw-semibold">Nama Alat</label>
                            <input type="text" name="nama_alat" class="form-control @error('nama_alat') is-invalid @enderror" value="{{ old('nama_alat', $alat->nama_alat) }}" required>
                            @error('nama_alat')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-12">
                            <label class="form-label fw-semibold">Deskripsi</label>
                            <textarea name="deskripsi" class="form-control" rows="2">{{ old('deskripsi', $alat->deskripsi) }}</textarea>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-semibold">Harga Sewa (Rp)</label>
                            <input type="number" name="harga_sewa" class="form-control @error('harga_sewa') is-invalid @enderror" value="{{ old('harga_sewa', $alat->harga_sewa) }}" min="0" required>
                            @error('harga_sewa')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-semibold">Stok</label>
                            <input type="number" name="stok" class="form-control @error('stok') is-invalid @enderror" value="{{ old('stok', $alat->stok) }}" min="0" required>
                            @error('stok')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-semibold">Threshold Jam</label>
                            <input type="number" name="threshold_jam" class="form-control @error('threshold_jam') is-invalid @enderror" value="{{ old('threshold_jam', $alat->threshold_jam) }}" min="1" required>
                            @error('threshold_jam')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-semibold">Gambar Alat</label>
                            <input type="file" name="gambar" class="form-control @error('gambar') is-invalid @enderror" accept="image/*">
                            @error('gambar')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            @if($alat->gambar)
                            <small class="text-muted">Gambar saat ini: <a href="{{ asset('storage/' . $alat->gambar) }}" target="_blank">Lihat</a></small>
                            @endif
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-semibold">Kondisi</label>
                            <select name="kondisi" class="form-select" required>
                                @foreach(['baik','cukup','rusak'] as $k)
                                <option value="{{ $k }}" {{ old('kondisi', $alat->kondisi) === $k ? 'selected' : '' }}>{{ ucfirst($k) }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    <div class="d-flex gap-2 mt-4">
                        <button type="submit" class="btn btn-success">Update</button>
                        <a href="{{ route('admin.master.alat.index') }}" class="btn btn-outline-secondary">Batal</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection