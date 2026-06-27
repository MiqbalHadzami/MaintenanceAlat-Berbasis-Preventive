@extends('layouts.admin_layout')

@section('title', 'Buat Laporan Kerusakan')
@section('page_title', 'Laporkan Kerusakan Baru')
@section('page_subtitle', 'Catat kerusakan fisik alat tani secara manual untuk dinonaktifkan dari katalog rental')

@section('admin_content')
<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white py-3">
                <h6 class="mb-0 fw-semibold text-dark"><i class="fa-solid fa-file-invoice-dollar me-2 text-danger"></i>Form Laporan Kerusakan</h6>
            </div>
            <div class="card-body">
                <form action="{{ route('admin.laporan-kerusakan.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf

                    <div class="mb-3">
                        <label class="form-label small fw-bold">Pilih Alat Tani</label>
                        <select name="id_alat" class="form-select @error('id_alat') is-invalid @enderror" required>
                            <option value="">-- Pilih Alat --</option>
                            @foreach($alat as $item)
                                <option value="{{ $item->id_alat }}" {{ old('id_alat') == $item->id_alat ? 'selected' : '' }}>
                                    {{ $item->nama_alat }} ({{ $item->kode_alat }}) - Status: {{ ucfirst($item->status) }}
                                </option>
                            @endforeach
                        </select>
                        @error('id_alat')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label small fw-bold">Judul / Masalah Kerusakan</label>
                        <input type="text" name="judul_kerusakan" class="form-control @error('judul_kerusakan') is-invalid @enderror" 
                               value="{{ old('judul_kerusakan') }}" placeholder="Contoh: Rantai Mesin Traktor Putus / Piston Pecah" required>
                        @error('judul_kerusakan')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label small fw-bold">Tingkat Kerusakan</label>
                            <select name="tingkat_kerusakan" class="form-select @error('tingkat_kerusakan') is-invalid @enderror" required>
                                <option value="ringan" {{ old('tingkat_kerusakan') == 'ringan' ? 'selected' : '' }}>Ringan (Alat Masih Bisa Jalan)</option>
                                <option value="sedang" {{ old('tingkat_kerusakan') == 'sedang' ? 'selected' : '' }}>Sedang (Fungsi Terbatas)</option>
                                <option value="berat" {{ old('tingkat_kerusakan') == 'berat' ? 'selected' : '' }} selected>Berat (Mati Total / Harus Segera Diservis)</option>
                            </select>
                            @error('tingkat_kerusakan')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6 mb-3">
                            <label class="form-label small fw-bold">Estimasi Biaya Perbaikan (Rp)</label>
                            <input type="number" name="estimasi_biaya" class="form-control @error('estimasi_biaya') is-invalid @enderror" 
                                   value="{{ old('estimasi_biaya', 0) }}" min="0" placeholder="0" required>
                            @error('estimasi_biaya')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label small fw-bold">Deskripsi Kerusakan</label>
                        <textarea name="deskripsi_kerusakan" class="form-control @error('deskripsi_kerusakan') is-invalid @enderror" 
                                  rows="4" placeholder="Jelaskan secara detail bagian alat tani yang mengalami kerusakan..." required>{{ old('deskripsi_kerusakan') }}</textarea>
                        @error('deskripsi_kerusakan')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-4">
                        <label class="form-label small fw-bold">Foto Bukti Kerusakan</label>
                        <input type="file" name="foto_kerusakan" class="form-control @error('foto_kerusakan') is-invalid @enderror" accept="image/*">
                        <div class="form-text small text-muted">Format yang didukung: JPG, JPEG, PNG. Maksimal ukuran 2MB.</div>
                        @error('foto_kerusakan')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="d-flex justify-content-end gap-2">
                        <a href="{{ route('admin.laporan-kerusakan.index') }}" class="btn btn-sm btn-outline-secondary">Batal</a>
                        <button type="submit" class="btn btn-sm btn-primary">
                            <i class="fa-solid fa-floppy-disk me-1"></i> Simpan Laporan
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
