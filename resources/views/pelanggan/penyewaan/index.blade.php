@extends('layouts.app')

@section('title', 'Riwayat Penyewaan')

@section('content')
<div class="container py-4">
    <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
        <div>
            <h2 class="fw-bold text-success mb-1">
                <i class="fa-solid fa-clock-rotate-left me-2"></i>Riwayat Penyewaan
            </h2>
            <p class="text-muted small mb-0">Pantau status pemesanan & pengajuan sewa Anda</p>
        </div>
        <a href="{{ route('katalog.index') }}" class="btn-primary-custom py-2 px-3 text-white small" style="font-size: 0.85rem;">
            <i class="fa-solid fa-plus me-1"></i> Sewa Alat Baru
        </a>
    </div>

    <div class="card border-0 shadow-sm">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover mb-0 align-middle">
                    <thead class="table-light">
                        <tr>
                            <th class="ps-3">#</th>
                            <th>Alat</th>
                            <th>Tgl Ambil</th>
                            <th>Lama</th>
                            <th>Total</th>
                            <th>Status Sewa</th>
                            <th>Pembayaran</th>
                            <th class="pe-3">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($penyewaan as $item)
                        @php
                            $detail = $item->detailPenyewaan->first();
                            $alatItem = $detail->alat ?? null;
                            $statusMap = [
                                'menunggu'   => ['Menunggu', 'warning'],
                                'berjalan'   => ['Berjalan', 'primary'],
                                'selesai'    => ['Selesai', 'success'],
                                'dibatalkan' => ['Dibatalkan', 'danger'],
                            ];
                            $st = $statusMap[$item->status] ?? ['?', 'secondary'];
                            $payMap = [
                                'pending' => ['Pending', 'warning'],
                                'dibayar' => ['Dibayar', 'success'],
                                'gagal'   => ['Gagal', 'danger'],
                            ];
                            $pay = $payMap[$item->pembayaran->status ?? 'pending'] ?? ['-', 'secondary'];
                        @endphp
                        <tr>
                            <td class="ps-3">#{{ $item->id_penyewaan }}</td>
                            <td>
                                <strong>{{ $alatItem->nama_alat ?? '-' }}</strong>
                                <br><small class="text-muted">{{ $alatItem->kode_alat ?? '' }}</small>
                            </td>
                            <td>{{ \Carbon\Carbon::parse($item->tanggal_ambil)->format('d/m/Y') }}</td>
                            <td>{{ $item->lama_sewa }} hari</td>
                            <td class="fw-semibold">Rp {{ number_format($item->total_biaya, 0, ',', '.') }}</td>
                            <td><span class="badge bg-{{ $st[1] }}-subtle text-{{ $st[1] }} border">{{ $st[0] }}</span></td>
                            <td><span class="badge bg-{{ $pay[1] }}-subtle text-{{ $pay[1] }}">{{ $pay[0] }}</span></td>
                            <td class="pe-3">
                                @if($item->status === 'menunggu' && ($item->pembayaran->status ?? '') === 'pending')
                                <span class="badge bg-info-subtle text-info">Menunggu Bayar</span>
                                @else
                                <span class="text-muted small">—</span>
                                @endif
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="8" class="text-center py-5 text-muted">
                                <i class="fa-solid fa-inbox fa-2x mb-2 d-block opacity-25"></i>
                                Belum ada riwayat penyewaan.
                                <br>
                                <a href="{{ route('katalog.index') }}" class="btn-primary-custom mt-3">Mulai Sewa Alat</a>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
        @if($penyewaan->hasPages())
        <div class="card-footer bg-white">{{ $penyewaan->links() }}</div>
        @endif
    </div>
</div>
@endsection
