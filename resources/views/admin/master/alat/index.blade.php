@extends('layouts.admin_layout')

@section('title', 'Data Alat')
@section('page_title', 'Master Data Alat')
@section('page_subtitle', 'Kelola inventaris alat pertanian')

@section('admin_content')
<div class="d-flex justify-content-end mb-3">
    <a href="{{ route('admin.master.alat.create') }}" class="btn btn-success btn-sm">
        <i class="fa-solid fa-plus me-1"></i> Tambah Alat
    </a>
</div>

<div class="card border-0 shadow-sm">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover mb-0 align-middle">
                <thead class="table-light">
                    <tr>
                        <th class="ps-3">Kode</th>
                        <th>Gambar</th>
                        <th>Nama Alat</th>
                        <th>Kategori</th>
                        <th>Harga Sewa</th>
                        <th>Stok</th>
                        <th>Threshold</th>
                        <th>Status</th>
                        <th class="text-end pe-3">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($alat as $item)
                    <tr>
                        <td class="ps-3"><code>{{ $item->kode_alat }}</code></td>
                        <td>
                            @if($item->gambar)
                            <img src="{{ asset('storage/' . $item->gambar) }}" alt="{{ $item->nama_alat }}" width="48" height="48" class="rounded">
                            @else
                            <span class="text-muted small">Tidak ada</span>
                            @endif
                        </td>
                        <td><strong>{{ $item->nama_alat }}</strong></td>
                        <td>{{ $item->kategoriAlat->nama_kategori ?? '-' }}</td>
                        <td>Rp {{ number_format($item->harga_sewa, 0, ',', '.') }}</td>
                        <td>{{ $item->stok }}</td>
                        <td>{{ $item->threshold_jam }} jam</td>
                        <td><span class="badge bg-secondary">{{ $item->status }}</span></td>
                        <td class="text-end pe-3">
                            <a href="{{ route('admin.master.alat.edit', $item->id_alat) }}" class="btn btn-sm btn-outline-primary">
                                <i class="fa-solid fa-pen"></i>
                            </a>
                            <form action="{{ route('admin.master.alat.destroy', $item->id_alat) }}" method="POST" class="d-inline">
                                @csrf @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-outline-danger"
                                    onclick="return confirm('Hapus alat {{ $item->nama_alat }}?')">
                                    <i class="fa-solid fa-trash"></i>
                                </button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="8" class="text-center text-muted py-4">Belum ada data alat.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection