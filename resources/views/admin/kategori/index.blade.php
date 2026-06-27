@extends('layouts.admin_layout')

@section('title', 'Kategori Alat')
@section('page_title', 'Master Kategori Alat')
@section('page_subtitle', 'Kelola kategori alat pertanian')

@section('admin_content')
<div class="d-flex justify-content-end mb-3">
    <a href="{{ route('admin.kategori.create') }}" class="btn btn-success btn-sm">
        <i class="fa-solid fa-plus me-1"></i> Tambah Kategori
    </a>
</div>

<div class="card border-0 shadow-sm">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover mb-0 align-middle">
                <thead class="table-light">
                    <tr>
                        <th class="ps-3">#</th>
                        <th>Nama Kategori</th>
                        <th>Jumlah Alat</th>
                        <th class="text-end pe-3">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($kategori as $item)
                    <tr>
                        <td class="ps-3">{{ $item->id_kategori }}</td>
                        <td><strong>{{ $item->nama_kategori }}</strong></td>
                        <td><span class="badge bg-secondary">{{ $item->alat_count }} alat</span></td>
                        <td class="text-end pe-3">
                            <a href="{{ route('admin.kategori.edit', $item->id_kategori) }}" class="btn btn-sm btn-outline-primary">
                                <i class="fa-solid fa-pen"></i>
                            </a>
                            <form action="{{ route('admin.kategori.destroy', $item->id_kategori) }}" method="POST" class="d-inline">
                                @csrf @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-outline-danger"
                                        onclick="return confirm('Hapus kategori {{ $item->nama_kategori }}?')">
                                    <i class="fa-solid fa-trash"></i>
                                </button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="4" class="text-center text-muted py-4">Belum ada kategori.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
