@extends('layouts.admin_layout')

@section('title', 'Manajemen pemesanan')
@section('page_title', 'Daftar Pengajuan Sewa')
@section('page_subtitle', 'Verifikasi pemesanan, ketersediaan jadwal, dan status sewa')

@section('admin_content')
<div class="card border-0 shadow-sm">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover mb-0 align-middle">
                <thead class="table-light">
                    <tr>
                        <th class="ps-3">Pesanan</th>
                        <th>Petani</th>
                        <th>Alat</th>
                        <th>Periode & Logistik</th>
                        <th>Pembayaran</th>
                        <th>Status</th>
                        <th class="text-end pe-3">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($penyewaan as $item)
                    <tr>
                        <td class="ps-3"><strong>#{{ $item->id_penyewaan }}</strong><br><small class="text-muted">{{ $item->created_at->format('d/m/Y H:i') }}</small></td>
                        <td>
                            {{ $item->petani->nama_petani ?? '---' }}<br>
                            <small class="text-muted">{{ $item->petani->email ?? '' }}</small>
                            @if($item->foto_diri)
                            <div class="mt-1">
                                <button type="button" class="btn btn-sm btn-outline-success py-0 px-1 border-0"
                                    style="font-size: 0.75rem;"
                                    data-bs-toggle="modal"
                                    data-bs-target="#fotoDiriModal"
                                    data-foto-url="{{ asset('storage/' . $item->foto_diri) }}"
                                    data-petani-name="{{ $item->petani->nama_petani ?? 'Petani' }}">
                                    <i class="fa-solid fa-id-card me-1"></i> Foto Diri
                                </button>
                            </div>
                            @endif
                        </td>
                        <td>
                            @if($item->detailPenyewaan->first())
                            <strong>{{ $item->detailPenyewaan->first()->alat->nama_alat ?? '-' }}</strong><br>
                            <small class="text-muted">{{ $item->detailPenyewaan->first()->alat->kategoriAlat->nama_kategori ?? '-' }}</small>
                            @else
                            -
                            @endif
                        </td>
                        <td>
                            <span class="text-nowrap">
                                <i class="fa-solid fa-calendar-days text-muted me-1"></i>
                                {{ \Carbon\Carbon::parse($item->tanggal_ambil)->format('d/m/Y') }} - {{ \Carbon\Carbon::parse($item->tanggal_jatuh_tempo)->format('d/m/Y') }}
                            </span>

                            <div class="mt-2 p-2 bg-light rounded" style="font-size: 0.85rem; max-width: 250px;">
                                @if($item->pengiriman)
                                @if($item->pengiriman->metode_pengiriman === 'diantarkan')
                                <span class="badge bg-primary mb-1"><i class="fa-solid fa-truck me-1"></i> Kirim Kurir</span><br>
                                <strong>Kota:</strong> {{ $item->pengiriman->wilayah->nama_kota ?? 'Kota Tidak Terdaftar' }}<br>
                                <strong class="text-muted">Alamat:</strong> <span class="text-wrap d-block text-secondary">{{ $item->pengiriman->alamat_tujuan }}</span>
                                @else
                                <span class="badge bg-secondary mb-1"><i class="fa-solid fa-store me-1"></i> Ambil Sendiri</span><br>
                                <small class="text-muted">Petani mengambil langsung alat ke workshop/pool.</small>
                                @endif
                                @else
                                <span class="text-muted small"><em>Data logistik tidak tersedia</em></span>
                                @endif
                            </div>
                        </td>
                        <td>
                            Rp {{ number_format($item->pembayaran->total_bayar ?? 0, 0, ',', '.') }}<br>
                            <span class="badge bg-{{ $item->pembayaran->status === 'dibayar' ? 'success' : ($item->pembayaran->status === 'pending' ? 'warning text-dark' : 'danger') }}">
                                {{ ucfirst($item->pembayaran->status ?? 'pending') }}
                            </span>
                        </td>
                        <td>
                            <span class="badge bg-{{ $item->status === 'menunggu' ? 'secondary' : ($item->status === 'berjalan' ? 'info' : ($item->status === 'selesai' ? 'success' : 'danger')) }} text-{{ $item->status === 'menunggu' ? 'dark' : 'white' }}">
                                {{ ucfirst($item->status) }}
                            </span>
                        </td>
                        <td class="text-end pe-3">
                            <div class="d-flex gap-1 justify-content-end flex-wrap">
                                @if($item->status === 'menunggu')
                                <form action="{{ route('admin.penyewaan.approve', $item->id_penyewaan) }}" method="POST">
                                    @csrf
                                    <button type="submit" class="btn btn-sm btn-success">Approve</button>
                                </form>
                                <!-- <form action="{{ route('admin.penyewaan.reject', $item->id_penyewaan) }}" method="POST">
                                    @csrf
                                    <button type="submit" class="btn btn-sm btn-outline-danger">Reject</button>
                                </form> -->

                                @elseif($item->status === 'berjalan')
                                @if($item->pengiriman && $item->pengiriman->status_pengiriman === 'sampai_lokasi')
                                {{-- FORM SELESAI SEWA --}}
                                <form action="{{ route('admin.penyewaan.selesai', $item->id_penyewaan) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin alat telah dikembalikan dengan aman?')">
                                    @csrf
                                    <button type="submit" class="btn btn-sm btn-success">
                                        <i class="fa-solid fa-box-open me-1"></i> Selesai Sewa
                                    </button>
                                </form>
                                @else
                                {{-- FORM KIRIM / AMBIL --}}
                                <form action="{{ route('admin.penyewaan.ambil', $item->id_penyewaan) }}" method="POST">
                                    @csrf
                                    <button type="submit" class="btn btn-sm btn-outline-primary">
                                        {{ $item->pengiriman && $item->pengiriman->metode_pengiriman === 'diantarkan' ? 'Tandai Dikirim' : 'Tandai Diambil' }}
                                    </button>
                                </form>
                                @endif
                                @else
                                <span class="text-muted small">Tidak ada aksi</span>
                                @endif
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="text-center text-muted py-4">Belum ada pengajuan sewa.</td>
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

<!-- Modal Foto Diri -->
<div class="modal fade" id="fotoDiriModal" tabindex="-1" aria-labelledby="fotoDiriModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow">
            <div class="modal-header bg-success text-white">
                <h5 class="modal-title" id="fotoDiriModalLabel">Foto Data Diri Petani</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body text-center p-3">
                <img id="fotoDiriModalImg" src="" alt="Foto Data Diri" class="img-fluid rounded shadow-sm" style="max-height: 500px; object-fit: contain;">
            </div>
            <div class="modal-footer bg-light">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
            </div>
        </div>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const fotoDiriModal = document.getElementById('fotoDiriModal');
        if (fotoDiriModal) {
            fotoDiriModal.addEventListener('show.bs.modal', function(event) {
                const button = event.relatedTarget;
                const url = button.getAttribute('data-foto-url');
                const name = button.getAttribute('data-petani-name');

                const modalTitle = fotoDiriModal.querySelector('.modal-title');
                const modalImg = document.getElementById('fotoDiriModalImg');

                modalTitle.textContent = 'Foto Data Diri - ' + name;
                modalImg.src = url;
            });
        }
    });
</script>
@endsection