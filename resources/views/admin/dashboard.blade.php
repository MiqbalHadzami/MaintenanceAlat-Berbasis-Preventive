@extends('layouts.admin_layout')

@section('title', 'Dashboard')
@section('page_title', 'Beranda Pemantauan')
@section('page_subtitle', 'Pantau kesehatan mesin & threshold alat tani')

@section('admin_content')
<div class="row g-3 mb-4">
    <div class="col-sm-6 col-xl-3">
        <div class="card kpi-card h-100">
            <div class="card-body d-flex align-items-center gap-3">
                <div class="kpi-icon bg-primary-subtle text-primary">
                    <i class="fa-solid fa-boxes-stacked"></i>
                </div>
                <div>
                    <p class="text-muted small mb-0">Total Unit Alat</p>
                    <h4 class="mb-0 fw-bold">{{ $totalAlat }}</h4>
                </div>
            </div>
        </div>
    </div>
    <div class="col-sm-6 col-xl-3">
        <div class="card kpi-card h-100">
            <div class="card-body d-flex align-items-center gap-3">
                <div class="kpi-icon bg-warning-subtle text-warning">
                    <i class="fa-solid fa-clock"></i>
                </div>
                <div>
                    <p class="text-muted small mb-0">Transaksi Berjalan</p>
                    <h4 class="mb-0 fw-bold">{{ $transaksiBerjalan }}</h4>
                </div>
            </div>
        </div>
    </div>
    <div class="col-sm-6 col-xl-3">
        <div class="card kpi-card h-100">
            <div class="card-body d-flex align-items-center gap-3">
                <div class="kpi-icon bg-danger-subtle text-danger">
                    <i class="fa-solid fa-triangle-exclamation"></i>
                </div>
                <div>
                    <p class="text-muted small mb-0">Alat Kritis (Butuh Servis)</p>
                    <h4 class="mb-0 fw-bold text-danger">{{ $alatKritis }}</h4>
                </div>
            </div>
        </div>
    </div>
    <div class="col-sm-6 col-xl-3">
        <div class="card kpi-card h-100">
            <div class="card-body d-flex align-items-center gap-3">
                <div class="kpi-icon bg-success-subtle text-success">
                    <i class="fa-solid fa-sack-dollar"></i>
                </div>
                <div>
                    <p class="text-muted small mb-0">Total Pendapatan</p>
                    <h4 class="mb-0 fw-bold">Rp {{ number_format($totalPendapatan, 0, ',', '.') }}</h4>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row g-3 mb-4">
    <div class="col-lg-6">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white py-3">
                <h6 class="mb-0 fw-semibold"><i class="fa-solid fa-chart-area me-2 text-primary"></i> Grafik Pendapatan 6 Bulan</h6>
            </div>
            <div class="card-body">
                @if($pendapatanBulanan->isEmpty())
                <p class="text-muted">Belum ada data pendapatan.</p>
                @else
                @foreach($pendapatanBulanan as $row)
                <div class="mb-3">
                    <div class="d-flex justify-content-between mb-1">
                        <small>{{ \Carbon\Carbon::createFromFormat('Y-m', $row->bulan)->translatedFormat('F Y') }}</small>
                        <small class="fw-semibold">Rp {{ number_format($row->total, 0, ',', '.') }}</small>
                    </div>
                    <div class="progress" style="height:8px;">
                        <div class="progress-bar bg-success" style="width:{{ min(100, round(($row->total / max(1, $pendapatanBulanan->max('total'))) * 100)) }}%"></div>
                    </div>
                </div>
                @endforeach
                @endif
            </div>
        </div>
    </div>
</div>

@if($alertThreshold->count() > 0)
<div class="alert alert-danger d-flex align-items-start gap-2 mb-4" role="alert">
    <i class="fa-solid fa-bell mt-1"></i>
    <div>
        <strong>Peringatan Threshold!</strong>
        {{ $alertThreshold->count() }} alat memerlukan perhatian segera.
        <a href="{{ route('admin.monitoring') }}" class="alert-link">Lihat Pemantauan Real Time</a>
    </div>
</div>
@endif

<div class="card border-0 shadow-sm mb-4">
    <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
        <h6 class="mb-0 fw-semibold"><i class="fa-solid fa-table me-2 text-success"></i>Status Threshold Alat Tani</h6>
        <span class="badge bg-secondary">{{ $daftarAlat->count() }} unit</span>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover mb-0 align-middle">
                <thead class="table-light">
                    <tr>
                        <th class="ps-3">Nama Alat</th>
                        <th>Kategori</th>
                        <th>Jam Kerja Saat Ini</th>
                        <th>Batas Maksimal (Threshold)</th>
                        <th>Status Kesehatan</th>
                        <th class="text-end pe-3">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($daftarAlat as $alat)
                    @php $kritis = $alat->jam_operasional >= $alat->threshold_jam; @endphp
                    <tr class="{{ $kritis ? 'row-critical' : '' }}">
                        <td class="ps-3">
                            @if($kritis)
                            <i class="fa-solid fa-circle-exclamation text-danger me-1" title="Threshold tercapai"></i>
                            @endif
                            <strong>{{ $alat->nama_alat }}</strong>
                            <br><small class="text-muted">{{ $alat->kode_alat }}</small>
                        </td>
                        <td>{{ $alat->kategoriAlat->nama_kategori ?? '-' }}</td>
                        <td>
                            <span class="{{ $kritis ? 'text-danger fw-bold' : '' }}">
                                {{ $alat->jam_operasional }} jam
                            </span>
                            @if($alat->threshold_jam > 0)
                            <div class="progress mt-1" style="height:4px;width:100px;">
                                <div class="progress-bar {{ $kritis ? 'bg-danger' : 'bg-success' }}"
                                    style="width:{{ min(100, round(($alat->jam_operasional / $alat->threshold_jam) * 100)) }}%"></div>
                            </div>
                            @endif
                        </td>
                        <td>{{ $alat->threshold_jam }} jam</td>
                        <td>
                            @if($alat->status_kesehatan === 'baik')
                            <span class="badge bg-success-subtle text-success border">Baik</span>
                            @elseif($alat->status_kesehatan === 'perlu_perawatan')
                            <span class="badge bg-warning-subtle text-warning border">Perlu Perawatan</span>
                            @else
                            <span class="badge bg-danger-subtle text-danger border">Rusak</span>
                            @endif
                        </td>
                        <td class="text-end pe-3">
                            @if($kritis || $alat->status === 'maintenance')
                            <form action="{{ route('admin.alat.kirim-bengkel', $alat->id_alat) }}" method="POST" class="d-inline">
                                @csrf
                                <button type="submit" class="btn btn-sm btn-danger"
                                    onclick="return confirm('Kirim {{ $alat->nama_alat }} ke bengkel?')">
                                    <i class="fa-solid fa-screwdriver-wrench me-1"></i> Kirim ke Bengkel
                                </button>
                            </form>
                            @else
                            <span class="text-muted small">Normal</span>
                            @endif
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