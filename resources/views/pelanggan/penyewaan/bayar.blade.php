@extends('layouts.app')

@section('title', 'Pembayaran Sewa Alat')

@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-7">

            {{-- Header --}}
            <div class="text-center mb-4">
                <div class="mb-3">
                    <span class="badge bg-warning text-dark fs-6 px-3 py-2">
                        <i class="bi bi-clock-history me-1"></i> Menunggu Pembayaran
                    </span>
                </div>
                <h2 class="fw-bold">Selesaikan Pembayaran</h2>
                <p class="text-muted">Selesaikan pembayaran untuk mengaktifkan pemesanan Anda</p>
            </div>

            {{-- Card Rincian --}}
            <div class="card shadow-sm border-0 mb-4">
                <div class="card-header bg-primary text-white fw-semibold">
                    <i class="bi bi-receipt me-1"></i> Rincian Transaksi
                    <span class="float-end text-white-50 small">#{{ $penyewaan->id_penyewaan }}</span>
                </div>
                <div class="card-body">
                    @php
                        $detail = $penyewaan->detailPenyewaan->first();
                        $alat   = $detail->alat ?? null;
                    @endphp

                    @if($alat)
                    <div class="d-flex align-items-center mb-3 p-3 bg-light rounded">
                        @if($alat->gambar)
                            <img src="{{ asset('storage/' . $alat->gambar) }}" alt="{{ $alat->nama_alat }}"
                                 class="rounded me-3" style="width:64px;height:64px;object-fit:cover;">
                        @else
                            <div class="rounded me-3 bg-secondary d-flex align-items-center justify-content-center"
                                 style="width:64px;height:64px;">
                                <i class="bi bi-tools text-white fs-4"></i>
                            </div>
                        @endif
                        <div>
                            <div class="fw-bold">{{ $alat->nama_alat }}</div>
                            <div class="text-muted small">{{ $alat->kategoriAlat->nama_kategori ?? '-' }}</div>
                            <div class="text-primary small">Rp {{ number_format($alat->harga_sewa, 0, ',', '.') }} / hari</div>
                        </div>
                    </div>
                    @endif

                    <table class="table table-sm mb-0">
                        <tr>
                            <td class="text-muted">Tanggal Ambil</td>
                            <td class="fw-semibold">{{ \Carbon\Carbon::parse($penyewaan->tanggal_ambil)->translatedFormat('d F Y') }}</td>
                        </tr>
                        <tr>
                            <td class="text-muted">Lama Sewa</td>
                            <td class="fw-semibold">{{ $penyewaan->lama_sewa }} hari</td>
                        </tr>
                        <tr>
                            <td class="text-muted">Jatuh Tempo</td>
                            <td class="fw-semibold">{{ \Carbon\Carbon::parse($penyewaan->tanggal_jatuh_tempo)->translatedFormat('d F Y') }}</td>
                        </tr>
                        @if($penyewaan->pengiriman)
                        <tr>
                            <td class="text-muted">Metode Pengiriman</td>
                            <td>
                                @if($penyewaan->pengiriman->metode_pengiriman === 'diantarkan')
                                    <span class="badge bg-info text-dark">Diantarkan</span>
                                    <small class="text-muted d-block">{{ $penyewaan->pengiriman->alamat_tujuan }}</small>
                                @else
                                    <span class="badge bg-secondary">Ambil Sendiri</span>
                                @endif
                            </td>
                        </tr>
                        @if($penyewaan->pengiriman->biaya_kirim > 0)
                        <tr>
                            <td class="text-muted">Ongkos Kirim</td>
                            <td>Rp {{ number_format($penyewaan->pengiriman->biaya_kirim, 0, ',', '.') }}</td>
                        </tr>
                        @endif
                        @endif
                        <tr class="table-primary">
                            <td class="fw-bold">Total Pembayaran</td>
                            <td class="fw-bold text-primary fs-5">
                                Rp {{ number_format($pembayaran->total_bayar, 0, ',', '.') }}
                            </td>
                        </tr>
                    </table>
                </div>
            </div>

            {{-- Tombol Bayar --}}
            @if($pembayaran->status === 'dibayar')
                <div class="alert alert-success text-center">
                    <i class="bi bi-check-circle-fill me-2 fs-5"></i>
                    <strong>Pembayaran sudah lunas!</strong><br>
                    <small>Dibayar pada {{ \Carbon\Carbon::parse($pembayaran->tanggal_bayar)->translatedFormat('d F Y, H:i') }}</small>
                </div>
                <a href="{{ route('pelanggan.penyewaan.index') }}" class="btn btn-outline-primary w-100">
                    <i class="bi bi-arrow-left me-1"></i> Kembali ke Riwayat Sewa
                </a>
            @else
                <div class="d-grid gap-2">
                    <button id="pay-button" class="btn btn-primary btn-lg fw-bold py-3">
                        <i class="bi bi-credit-card me-2"></i>
                        Bayar Sekarang — Rp {{ number_format($pembayaran->total_bayar, 0, ',', '.') }}
                    </button>
                    <a href="{{ route('pelanggan.penyewaan.index') }}" class="btn btn-outline-secondary">
                        Bayar Nanti
                    </a>
                </div>

                <p class="text-center text-muted small mt-3">
                    <i class="bi bi-shield-lock me-1"></i>
                    Pembayaran aman melalui <strong>Midtrans</strong> — mendukung GoPay, OVO, Transfer Bank, Kartu Kredit & lainnya.
                </p>
            @endif

        </div>
    </div>
</div>
@endsection

@if($pembayaran->status !== 'dibayar')
@push('scripts')
<script src="https://app.sandbox.midtrans.com/snap/snap.js"
        data-client-key="{{ config('services.midtrans.client_key') }}"></script>
<script>
    document.getElementById('pay-button').addEventListener('click', function () {
        this.disabled = true;
        this.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span> Memuat Pembayaran...';

        snap.pay('{{ $pembayaran->snap_token }}', {
            onSuccess: function (result) {
                window.location.href = '{{ route('pelanggan.penyewaan.index') }}?bayar=sukses';
            },
            onPending: function (result) {
                alert('Pembayaran sedang diproses. Cek riwayat sewa Anda.');
                window.location.href = '{{ route('pelanggan.penyewaan.index') }}';
            },
            onError: function (result) {
                alert('Pembayaran gagal. Silakan coba lagi.');
                document.getElementById('pay-button').disabled = false;
                document.getElementById('pay-button').innerHTML =
                    '<i class="bi bi-credit-card me-2"></i> Bayar Sekarang — Rp {{ number_format($pembayaran->total_bayar, 0, ',', '.') }}';
            },
            onClose: function () {
                document.getElementById('pay-button').disabled = false;
                document.getElementById('pay-button').innerHTML =
                    '<i class="bi bi-credit-card me-2"></i> Bayar Sekarang — Rp {{ number_format($pembayaran->total_bayar, 0, ',', '.') }}';
            }
        });
    });
</script>
@endpush
@endif
