@extends('layouts.admin_layout')

@section('title', 'Laporan Kerusakan')
@section('page_title', 'Manajemen Barang Rusak')
@section('page_subtitle', 'Kelola perbaikan, estimasi biaya, dan pemulihan status operasional alat tani')

@section('admin_content')
{{-- Statistik Kerusakan --}}
<div class="row g-3 mb-4">
    <div class="col-sm-6 col-xl-3">
        <div class="card kpi-card h-100">
            <div class="card-body d-flex align-items-center gap-3">
                <div class="kpi-icon bg-warning-subtle text-warning">
                    <i class="fa-solid fa-hourglass-half"></i>
                </div>
                <div>
                    <p class="text-muted small mb-0">Menunggu Penanganan</p>
                    <h4 class="mb-0 fw-bold">{{ $stats['menunggu'] }} Laporan</h4>
                </div>
            </div>
        </div>
    </div>
    <div class="col-sm-6 col-xl-3">
        <div class="card kpi-card h-100">
            <div class="card-body d-flex align-items-center gap-3">
                <div class="kpi-icon bg-info-subtle text-info">
                    <i class="fa-solid fa-screwdriver-wrench"></i>
                </div>
                <div>
                    <p class="text-muted small mb-0">Sedang Diperbaiki</p>
                    <h4 class="mb-0 fw-bold">{{ $stats['diperbaiki'] }} Alat</h4>
                </div>
            </div>
        </div>
    </div>
    <div class="col-sm-6 col-xl-3">
        <div class="card kpi-card h-100">
            <div class="card-body d-flex align-items-center gap-3">
                <div class="kpi-icon bg-success-subtle text-success">
                    <i class="fa-solid fa-circle-check"></i>
                </div>
                <div>
                    <p class="text-muted small mb-0">Perbaikan Selesai</p>
                    <h4 class="mb-0 fw-bold">{{ $stats['selesai'] }} Alat</h4>
                </div>
            </div>
        </div>
    </div>
    <div class="col-sm-6 col-xl-3">
        <div class="card kpi-card h-100">
            <div class="card-body d-flex align-items-center gap-3">
                <div class="kpi-icon bg-danger-subtle text-danger">
                    <i class="fa-solid fa-circle-xmark"></i>
                </div>
                <div>
                    <p class="text-muted small mb-0">Alat Tidak Layak</p>
                    <h4 class="mb-0 fw-bold text-danger">{{ $stats['tidak_layak'] }} Unit</h4>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- Tombol Aksi --}}
<div class="d-flex justify-content-between align-items-center mb-3">
    <h5 class="mb-0 fw-semibold text-dark"><i class="fa-solid fa-list-check me-2 text-primary"></i> Daftar Kerusakan & Perbaikan</h5>
    <a href="{{ route('admin.laporan-kerusakan.create') }}" class="btn btn-primary btn-sm">
        <i class="fa-solid fa-plus me-1"></i> Buat Laporan Manual
    </a>
</div>

{{-- Tabel Laporan Kerusakan --}}
<div class="card border-0 shadow-sm mb-4">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover mb-0 align-middle">
                <thead class="table-light">
                    <tr>
                        <th class="ps-3" style="width: 250px;">Nama Alat / Kode</th>
                        <th>Rincian Kerusakan</th>
                        <th>Biaya Estimasi / Aktual</th>
                        <th>Status Perbaikan</th>
                        <th class="text-end pe-3" style="width: 200px;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($laporan as $item)
                    <tr>
                        <td class="ps-3">
                            <strong>{{ $item->alat->nama_alat }}</strong>
                            <br><small class="text-muted">{{ $item->alat->kode_alat }}</small>
                            <br><span class="badge bg-{{ $item->alat->kategoriAlat ? 'secondary' : 'light' }} small mt-1">
                                {{ $item->alat->kategoriAlat->nama_kategori ?? '-' }}
                            </span>
                        </td>
                        <td>
                            <div class="fw-semibold text-dark">{{ $item->judul_kerusakan }}</div>
                            <small class="text-muted">{{ Str::limit($item->deskripsi_kerusakan, 80) }}</small>
                            @if($item->foto_kerusakan)
                                <div class="mt-1">
                                    <a href="{{ asset('storage/' . $item->foto_kerusakan) }}" target="_blank" class="badge bg-light text-primary border text-decoration-none">
                                        <i class="fa-regular fa-image me-1"></i> Lihat Foto Kerusakan
                                    </a>
                                </div>
                            @endif
                        </td>
                        <td>
                            <span class="text-muted small">Est: Rp {{ number_format($item->estimasi_biaya, 0, ',', '.') }}</span>
                            @if($item->biaya_aktual !== null)
                                <br><span class="text-success fw-semibold small">Akt: Rp {{ number_format($item->biaya_aktual, 0, ',', '.') }}</span>
                            @endif
                        </td>
                        <td>
                            <span class="badge bg-{{ $item->badgeColor() }}-subtle text-{{ $item->badgeColor() }} border border-{{ $item->badgeColor() }}">
                                {{ ucfirst($item->status_perbaikan) }}
                            </span>
                            @if($item->status_perbaikan === 'diperbaiki' && $item->teknisi)
                                <br><small class="text-muted">Teknisi: {{ $item->teknisi }}</small>
                            @endif
                        </td>
                        <td class="text-end pe-3">
                            @if($item->status_perbaikan === 'menunggu')
                                {{-- Tombol Proses Perbaikan --}}
                                <button type="button" class="btn btn-sm btn-outline-info" data-bs-toggle="modal" data-bs-target="#modalProses-{{ $item->id_laporan }}">
                                    <i class="fa-solid fa-screwdriver-wrench me-1"></i> Perbaiki
                                </button>
                            @elseif($item->status_perbaikan === 'diperbaiki')
                                {{-- Tombol Selesaikan Perbaikan --}}
                                <button type="button" class="btn btn-sm btn-outline-success" data-bs-toggle="modal" data-bs-target="#modalSelesai-{{ $item->id_laporan }}">
                                    <i class="fa-solid fa-check me-1"></i> Konfirmasi Selesai
                                </button>
                            @else
                                <span class="text-muted small">Selesai ditangani</span>
                            @endif
                        </td>
                    </tr>

                    {{-- Modal Mulai Perbaikan --}}
                    @if($item->status_perbaikan === 'menunggu')
                    <div class="modal fade" id="modalProses-{{ $item->id_laporan }}" tabindex="-1" aria-hidden="true">
                        <div class="modal-dialog">
                            <form action="{{ route('admin.laporan-kerusakan.update-status', $item->id_laporan) }}" method="POST">
                                @csrf
                                @method('PATCH')
                                <input type="hidden" name="status_perbaikan" value="diperbaiki">
                                <div class="modal-content">
                                    <div class="modal-header">
                                        <h6 class="modal-title fw-bold">Kirim Alat ke Bengkel & Tunjuk Teknisi</h6>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                    </div>
                                    <div class="modal-body">
                                        <p class="text-muted small">Alat <strong>{{ $item->alat->nama_alat }}</strong> akan diubah statusnya menjadi sedang diperbaiki.</p>
                                        <div class="mb-3">
                                            <label class="form-label small fw-bold">Nama Teknisi / Bengkel</label>
                                            <input type="text" name="teknisi" class="form-control form-control-sm" placeholder="Contoh: Bengkel Subur Tani / Pak Joko" required>
                                        </div>
                                    </div>
                                    <div class="modal-footer">
                                        <button type="button" class="btn btn-sm btn-secondary" data-bs-dismiss="modal">Batal</button>
                                        <button type="submit" class="btn btn-sm btn-info text-white"><i class="fa-solid fa-wrench me-1"></i> Mulai Perbaikan</button>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                    @endif

                    {{-- Modal Konfirmasi Selesai --}}
                    @if($item->status_perbaikan === 'diperbaiki')
                    <div class="modal fade" id="modalSelesai-{{ $item->id_laporan }}" tabindex="-1" aria-hidden="true">
                        <div class="modal-dialog">
                            <form action="{{ route('admin.laporan-kerusakan.update-status', $item->id_laporan) }}" method="POST">
                                @csrf
                                @method('PATCH')
                                <div class="modal-content">
                                    <div class="modal-header">
                                        <h6 class="modal-title fw-bold">Hasil Akhir Perbaikan / Servis</h6>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                    </div>
                                    <div class="modal-body">
                                        <div class="mb-3">
                                            <label class="form-label small fw-bold">Keputusan Perbaikan</label>
                                            <select name="status_perbaikan" class="form-select form-select-sm" id="selectStatus-{{ $item->id_laporan }}" required>
                                                <option value="selesai">Selesai (Alat Bagus & Siap Disewa Kembali)</option>
                                                <option value="tidak_layak">Tidak Layak (Alat Rusak Total / Write-off)</option>
                                            </select>
                                        </div>
                                        <div class="mb-3">
                                            <label class="form-label small fw-bold">Biaya Perbaikan Aktual (Rp)</label>
                                            <input type="number" name="biaya_aktual" class="form-control form-control-sm" value="{{ (int) $item->estimasi_biaya }}" min="0" required>
                                        </div>
                                        <div class="mb-3">
                                            <label class="form-label small fw-bold">Catatan Penyelesaian</label>
                                            <textarea name="catatan_teknisi" class="form-control form-control-sm" rows="3" placeholder="Deskripsikan bagian yang diganti atau alasan alat afkir..."></textarea>
                                        </div>
                                    </div>
                                    <div class="modal-footer">
                                        <button type="button" class="btn btn-sm btn-secondary" data-bs-dismiss="modal">Batal</button>
                                        <button type="submit" class="btn btn-sm btn-success"><i class="fa-solid fa-circle-check me-1"></i> Simpan Hasil</button>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                    @endif

                    @empty
                    <tr>
                        <td colspan="5" class="text-center text-muted py-4">Belum ada laporan kerusakan alat tani.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<div class="d-flex justify-content-center">
    {{ $laporan->links() }}
</div>
@endsection
