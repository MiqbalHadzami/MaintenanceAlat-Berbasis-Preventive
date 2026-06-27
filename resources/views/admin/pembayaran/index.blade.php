@extends('layouts.admin_layout')

@section('title', 'Manajemen Pembayaran')
@section('page_title', 'Pembayaran Sewa')
@section('page_subtitle', 'Verifikasi status pembayaran dan pencatatan transaksi')

@section('admin_content')
<div class="card border-0 shadow-sm">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover mb-0 align-middle">
                <thead class="table-light">
                    <tr>
                        <th class="ps-3">Booking</th>
                        <th>Petani</th>
                        <th>Jumlah</th>
                        <th>Metode</th>
                        <th>Status</th>
                        <th>Tanggal Bayar</th>
                        <th class="text-end pe-3">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($pembayaran as $item)
                    <tr>
                        <td class="ps-3">#{{ $item->id_pembayaran }}<br><small class="text-muted">Sewa #{{ $item->penyewaan->id_penyewaan ?? '-' }}</small></td>
                        <td>{{ $item->penyewaan->petani->nama_petani ?? '---' }}</td>
                        <td>Rp {{ number_format($item->total_bayar, 0, ',', '.') }}</td>
                        <td>{{ $item->metode_bayar ?? '-' }}</td>
                        <td>
                            <span class="badge bg-{{ $item->status === 'dibayar' ? 'success' : ($item->status === 'pending' ? 'warning text-dark' : 'danger') }}">
                                {{ ucfirst($item->status) }}
                            </span>
                        </td>
                        <td>{{ $item->tanggal_bayar ? \Carbon\Carbon::parse($item->tanggal_bayar)->format('d/m/Y H:i') : '-' }}</td>
                        <td class="text-end pe-3">
                            <form action="{{ route('admin.pembayaran.update', $item->id_pembayaran) }}" method="POST" class="d-inline">
                                @csrf @method('PUT')
                                <select name="status" class="form-select form-select-sm d-inline w-auto me-2">
                                    <option value="pending" {{ $item->status === 'pending' ? 'selected' : '' }}>Pending</option>
                                    <option value="dibayar" {{ $item->status === 'dibayar' ? 'selected' : '' }}>Dibayar</option>
                                    <option value="gagal" {{ $item->status === 'gagal' ? 'selected' : '' }}>Gagal</option>
                                </select>
                                <button type="submit" class="btn btn-sm btn-primary">Simpan</button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="text-center text-muted py-4">Belum ada data pembayaran.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    @if($pembayaran->hasPages())
    <div class="card-footer bg-white">{{ $pembayaran->links() }}</div>
    @endif
</div>
@endsection