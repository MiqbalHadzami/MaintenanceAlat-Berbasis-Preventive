@extends('layouts.admin_layout')

@section('title', 'Kontrol Akses Alat')
@section('page_title', 'Kontrol Kelayakan Sewa Alat')
@section('page_subtitle', 'Kontrol Akses Alat System — kelola siklus hidup alat')

@section('admin_content')
<div class="alert alert-info small mb-4">
    <i class="fa-solid fa-info-circle me-1"></i>
    <strong>Lock</strong> menonaktifkan kelayakan sewa. <strong>Unlock</strong> mengaktifkan kembali jika alat memenuhi syarat (tidak rusak & jam operasional di bawah threshold).
</div>

<div class="card border-0 shadow-sm">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover mb-0 align-middle">
                <thead class="table-light">
                    <tr>
                        <th class="ps-3">Alat</th>
                        <th>Status</th>
                        <th>Jam / Threshold</th>
                        <th>Kesehatan</th>
                        <th>Layak Disewa</th>
                        <th class="text-end pe-3">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($alat as $item)
                    @php $kritis = $item->jam_operasional >= $item->threshold_jam; @endphp
                    <tr class="{{ $kritis ? 'row-critical' : '' }}">
                        <td class="ps-3">
                            <strong>{{ $item->nama_alat }}</strong>
                            <br><small class="text-muted">{{ $item->kode_alat }} · {{ $item->kategoriAlat->nama_kategori ?? '-' }}</small>
                        </td>
                        <td>
                            @php
                            $statusColor = ['tersedia'=>'success','disewa'=>'primary','maintenance'=>'warning','rusak'=>'danger'];
                            @endphp
                            <span class="badge bg-{{ $statusColor[$item->status] ?? 'secondary' }}-subtle text-{{ $statusColor[$item->status] ?? 'secondary' }} border">
                                {{ ucfirst($item->status) }}
                            </span>
                        </td>
                        <td class="{{ $kritis ? 'text-danger fw-bold' : '' }}">
                            {{ $item->jam_operasional }} / {{ $item->threshold_jam }} jam
                        </td>
                        <td>{{ ucfirst(str_replace('_', ' ', $item->status_kesehatan)) }}</td>
                        <td>
                            @if($item->layak_disewa === 'ya')
                            <span class="badge bg-success"><i class="fa-solid fa-lock-open me-1"></i> Ya</span>
                            @else
                            <span class="badge bg-danger"><i class="fa-solid fa-lock me-1"></i> Tidak</span>
                            @endif
                        </td>
                        <td class="text-end pe-3">
                            <div class="d-flex gap-1 justify-content-end flex-wrap">
                                @if($item->layak_disewa === 'ya')
                                <form action="{{ route('admin.alat.lock', $item->id_alat) }}" method="POST">
                                    @csrf
                                    <button type="submit" class="btn btn-sm btn-outline-danger"
                                        onclick="return confirm('Kunci alat {{ $item->nama_alat }}?')">
                                        <i class="fa-solid fa-lock"></i> Lock
                                    </button>
                                </form>
                                @else
                                <form action="{{ route('admin.alat.unlock', $item->id_alat) }}" method="POST">
                                    @csrf
                                    <button type="submit" class="btn btn-sm btn-outline-success"
                                        onclick="return confirm('Buka kunci alat {{ $item->nama_alat }}?')">
                                        <i class="fa-solid fa-lock-open"></i> Unlock
                                    </button>
                                </form>
                                @endif

                                @if($kritis || $item->status === 'maintenance')
                                <form action="{{ route('admin.alat.kirim-bengkel', $item->id_alat) }}" method="POST">
                                    @csrf
                                    <button type="submit" class="btn btn-sm btn-warning"
                                        onclick="return confirm('Kirim ke bengkel?')">
                                        <i class="fa-solid fa-screwdriver-wrench"></i>
                                    </button>
                                </form>
                                @endif
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="text-center text-muted py-4">Belum ada data alat.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection