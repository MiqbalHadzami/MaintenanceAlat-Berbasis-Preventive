@extends('layouts.admin_layout')

@section('title', 'Hasil Inspeksi')
@section('page_title', 'Hasil Inspeksi Pengembalian')
@section('page_subtitle', 'Riwayat inspeksi alat yang dikembalikan petani')

@section('admin_content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <span class="text-muted small">Total: {{ $pengembalian->total() }} record</span>
    <a href="{{ route('admin.pengembalian.create') }}" class="btn btn-success btn-sm">
        <i class="fa-solid fa-plus me-1"></i> Input Pengembalian Baru
    </a>
</div>

<div class="card border-0 shadow-sm">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover mb-0 align-middle">
                <thead class="table-light">
                    <tr>
                        <th class="ps-3">ID</th>
                        <th>Petani</th>
                        <th>Alat</th>
                        <th>Waktu Kembali</th>
                        <th>Jam Penggunaan</th>
                        <th>Kondisi / Servis</th>
                        <th>Denda &amp; Status</th>
                        <th>Hasil Inspeksi</th>
                        <th class="text-end pe-3">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($pengembalian as $item)
                    @php
                        $alat = $item->penyewaan->detailPenyewaan->first()->alat ?? null;
                        $petani = $item->penyewaan->petani ?? null;
                    @endphp
                    <tr>
                        <td class="ps-3">#{{ $item->id_pengembalian }}</td>
                        <td>
                            <div class="fw-semibold text-dark">{{ $petani->nama_petani ?? '-' }}</div>
                            <small class="text-muted">Booking #{{ $item->id_penyewaan }}</small>
                        </td>
                        <td>{{ $alat->nama_alat ?? '-' }}</td>
                        <td>
                            {{ $item->tanggal_kembali ? \Carbon\Carbon::parse($item->tanggal_kembali)->format('d/m/Y H:i') : '-' }}
                        </td>
                        <td><strong>{{ $item->jam_penggunaan }}</strong> jam</td>
                        <td>
                            <div class="mb-1">
                                @if($item->kondisi_alat === 'baik')
                                <span class="badge bg-success">Baik</span>
                                @elseif($item->kondisi_alat === 'cukup')
                                <span class="badge bg-warning text-dark">Cukup</span>
                                @else
                                <span class="badge bg-danger">Rusak</span>
                                @endif
                            </div>
                            <div>
                                @if($item->perlu_servis === 'ya')
                                <span class="badge bg-danger-subtle text-danger border border-danger-subtle small" style="font-size: 0.7rem;">
                                    <i class="fa-solid fa-wrench"></i> Perlu Servis
                                </span>
                                @else
                                <span class="badge bg-light text-muted border border-light-subtle small" style="font-size: 0.7rem;">
                                    Bagus
                                </span>
                                @endif
                            </div>
                        </td>
                        <td>
                            @if($item->total_denda > 0)
                                <div class="fw-semibold text-danger">Rp {{ number_format($item->total_denda, 0, ',', '.') }}</div>
                                <div class="mt-1">
                                    @if($item->status_denda === 'sudah_bayar')
                                        <span class="badge bg-success-subtle text-success border border-success-subtle">Lunas</span>
                                    @else
                                        <span class="badge bg-danger-subtle text-danger border border-danger-subtle">Belum Bayar</span>
                                    @endif
                                </div>
                            @else
                                <span class="text-muted small">Tidak ada denda</span>
                            @endif
                        </td>
                        <td>
                            <small class="text-muted" title="{{ $item->hasil_inspeksi }}">
                                {{ Str::limit($item->hasil_inspeksi ?? '-', 40) }}
                            </small>
                            @if($item->catatan_kerusakan)
                                <br><small class="text-danger"><em>{{ Str::limit($item->catatan_kerusakan, 40) }}</em></small>
                            @endif
                        </td>
                        <td class="text-end pe-3">
                            @if($item->total_denda > 0 && $item->status_denda === 'belum_bayar')
                                <form action="{{ route('admin.pengembalian.bayar-denda', $item->id_pengembalian) }}" method="POST" class="d-inline">
                                    @csrf
                                    <button type="submit" class="btn btn-sm btn-outline-success" onclick="return confirm('Apakah Anda yakin denda ini telah dilunasi?')">
                                        <i class="fa-solid fa-money-bill-wave me-1"></i> Lunasi Denda
                                    </button>
                                </form>
                            @else
                                <span class="text-muted small">—</span>
                            @endif
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="9" class="text-center text-muted py-4">Belum ada data inspeksi.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    @if($pengembalian->hasPages())
    <div class="card-footer bg-white">{{ $pengembalian->links() }}</div>
    @endif
</div>
@endsection
