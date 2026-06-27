@extends('layouts.admin_layout')

@section('title', 'Riwayat Maintenance')
@section('page_title', 'Riwayat Maintenance')
@section('page_subtitle', 'Kelola perawatan alat & selesaikan servis')

@section('admin_content')
<div class="card border-0 shadow-sm">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover mb-0 align-middle">
                <thead class="table-light">
                    <tr>
                        <th class="ps-3">Alat</th>
                        <th>Tanggal</th>
                        <th>Jenis</th>
                        <th>Jam Servis</th>
                        <th>Biaya</th>
                        <th>Teknisi</th>
                        <th>Status</th>
                        <th class="text-end pe-3">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($perawatan as $item)
                    <tr>
                        <td class="ps-3">
                            <strong>{{ $item->alat->nama_alat ?? '-' }}</strong>
                            <br><small class="text-muted">{{ $item->alat->kategoriAlat->nama_kategori ?? '' }}</small>
                        </td>
                        <td>{{ \Carbon\Carbon::parse($item->tanggal_perawatan)->format('d/m/Y') }}</td>
                        <td>
                            <span class="badge bg-{{ $item->jenis_perawatan === 'preventive' ? 'info' : 'warning' }}-subtle text-dark">
                                {{ ucfirst($item->jenis_perawatan) }}
                            </span>
                        </td>
                        <td>{{ $item->jam_servis }} jam</td>
                        <td>Rp {{ number_format($item->biaya_perawatan, 0, ',', '.') }}</td>
                        <td>{{ $item->teknisi ?? '-' }}</td>
                        <td>
                            @if($item->status_perawatan === 'selesai')
                            <span class="badge bg-success">Selesai</span>
                            @else
                            <span class="badge bg-warning text-dark">Dijadwalkan</span>
                            @endif
                        </td>
                        <td class="text-end pe-3">
                            @if($item->status_perawatan === 'dijadwalkan')
                            <form action="{{ route('admin.perawatan.selesai', $item->id_perawatan) }}" method="POST" class="d-inline">
                                @csrf
                                <button type="submit" class="btn btn-sm btn-success"
                                        onclick="return confirm('Selesai perawatan? Jam operasional akan direset ke 0 dan alat tersedia kembali.')">
                                    <i class="fa-solid fa-check me-1"></i> Selesai Perawatan
                                </button>
                            </form>
                            @else
                            <span class="text-muted small">—</span>
                            @endif
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="8" class="text-center text-muted py-4">Belum ada riwayat maintenance.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    @if($perawatan->hasPages())
    <div class="card-footer bg-white">{{ $perawatan->links() }}</div>
    @endif
</div>
@endsection
