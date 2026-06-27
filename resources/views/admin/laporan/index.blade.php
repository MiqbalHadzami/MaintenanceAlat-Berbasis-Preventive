@extends('layouts.admin_layout')

@section('title', 'Laporan & Rekap')
@section('page_title', 'Laporan Keuangan & Utilitas Alat')
@section('page_subtitle', 'Ringkasan pendapatan, status sewa, dan alat paling sering dipakai')

@section('admin_content')
<div class="row g-3 mb-4">
    <div class="col-md-4">
        <div class="card kpi-card h-100">
            <div class="card-body">
                <p class="text-muted small mb-1">Total Transaksi</p>
                <h3 class="mb-0 fw-bold">{{ $totalTransaksi }}</h3>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card kpi-card h-100">
            <div class="card-body">
                <p class="text-muted small mb-1">Total Pendapatan</p>
                <h3 class="mb-0 fw-bold">Rp {{ number_format($totalPendapatan, 0, ',', '.') }}</h3>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card kpi-card h-100">
            <div class="card-body">
                <p class="text-muted small mb-1">Pembayaran Belum Terverifikasi</p>
                <h3 class="mb-0 fw-bold">{{ $transaksiPending }}</h3>
            </div>
        </div>
    </div>
</div>

<div class="row g-3 mb-4">
    <div class="col-lg-6">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white py-3">
                <h6 class="mb-0 fw-semibold">Pendapatan 6 Bulan Terakhir</h6>
            </div>
            <div class="card-body">
                @if($pendapatanBulanan->isEmpty())
                <p class="text-muted">Belum ada pendapatan tercatat.</p>
                @else
                <ul class="list-group list-group-flush">
                    @foreach($pendapatanBulanan as $row)
                    <li class="list-group-item d-flex justify-content-between align-items-center">
                        {{ \Carbon\Carbon::createFromFormat('Y-m', $row->bulan)->translatedFormat('F Y') }}
                        <span>Rp {{ number_format($row->total, 0, ',', '.') }}</span>
                    </li>
                    @endforeach
                </ul>
                @endif
            </div>
        </div>
    </div>
    <div class="col-lg-6">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white py-3">
                <h6 class="mb-0 fw-semibold">Top 5 Alat Paling Sering Disewa</h6>
            </div>
            <div class="card-body">
                @if($topAlat->isEmpty())
                <p class="text-muted">Belum ada data sewa.</p>
                @else
                <ul class="list-group list-group-flush">
                    @foreach($topAlat as $item)
                    <li class="list-group-item">
                        <strong>{{ $item->alat->nama_alat ?? 'Alat tidak diketahui' }}</strong><br>
                        <small class="text-muted">{{ $item->alat->kategoriAlat->nama_kategori ?? '-' }}</small>
                        <span class="badge bg-success float-end">{{ $item->total_sewa }}x</span>
                    </li>
                    @endforeach
                </ul>
                @endif
            </div>
        </div>
    </div>
</div>

<div class="card border-0 shadow-sm">
    <div class="card-header bg-white py-3">
        <h6 class="mb-0 fw-semibold">Utilitas Alat</h6>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover mb-0 align-middle">
                <thead class="table-light">
                    <tr>
                        <th class="ps-3">Alat</th>
                        <th>Kategori</th>
                        <th>Status</th>
                        <th>Jam Operasional</th>
                        <th>Kelayakan</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($alatDenganStatus as $item)
                    <tr>
                        <td class="ps-3">{{ $item->nama_alat }}</td>
                        <td>{{ $item->kategoriAlat->nama_kategori ?? '-' }}</td>
                        <td>{{ ucfirst($item->status) }}</td>
                        <td>{{ $item->jam_operasional }} jam</td>
                        <td>{{ $item->layak_disewa === 'ya' ? 'Layak' : 'Tidak Layak' }}</td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="text-center text-muted py-4">Belum ada data alat.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection