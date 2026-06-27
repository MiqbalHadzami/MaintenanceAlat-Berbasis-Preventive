@extends('layouts.app')

@section('title', $alat->nama_alat . ' — Detail Alat')

@section('styles')
<style>
    .page-hero {
        background: linear-gradient(135deg, var(--green-950) 0%, var(--green-800) 100%);
        padding: 2rem 0;
        color: #fff;
    }

    .detail-wrapper {
        background: #fff;
        border: 1px solid var(--border);
        border-radius: 20px;
        box-shadow: 0 8px 40px -8px rgba(0,0,0,0.12);
        overflow: hidden;
    }

    .img-panel {
        background: #f8fafc;
        position: relative;
        min-height: 350px;
        display: flex;
        flex-direction: column;
    }

    .main-img {
        flex: 1;
        overflow: hidden;
        position: relative;
        min-height: 320px;
    }

    .main-img img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        transition: transform 0.5s ease;
    }

    .main-img:hover img {
        transform: scale(1.04);
    }

    .no-img-placeholder {
        width: 100%;
        height: 320px;
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        gap: 12px;
        color: #9ca3af;
        background: #f8fafc;
    }

    .status-overlay {
        position: absolute;
        inset: 0;
        background: rgba(15, 23, 42, 0.55);
        backdrop-filter: blur(2px);
        display: flex;
        align-items: center;
        justify-content: center;
        z-index: 5;
    }

    .status-overlay-badge {
        background: #fff;
        color: #0f172a;
        padding: 0.75rem 1.75rem;
        border-radius: 12px;
        font-weight: 800;
        font-size: 1rem;
        box-shadow: 0 8px 24px rgba(0,0,0,0.25);
        display: flex;
        align-items: center;
        gap: 10px;
    }

    .stat-grid {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 12px;
        padding: 1.25rem;
        border-top: 1px solid var(--border);
        background: #f8fafc;
    }

    .stat-box {
        background: #fff;
        border: 1px solid #e5e7eb;
        border-radius: 10px;
        padding: 0.85rem;
        text-align: center;
    }

    .stat-box .stat-label {
        font-size: 0.7rem;
        color: #6b7280;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 0.05em;
        margin-bottom: 4px;
    }

    .stat-box .stat-value {
        font-size: 1rem;
        font-weight: 800;
        color: #111827;
        text-transform: capitalize;
    }

    .info-panel {
        padding: 2rem 2.25rem;
        display: flex;
        flex-direction: column;
        height: 100%;
    }

    .badge-pill-green {
        background: var(--green-50);
        color: var(--green-700);
        border: 1px solid var(--green-100);
        font-weight: 700;
        font-size: 0.72rem;
        letter-spacing: 0.04em;
        padding: 4px 12px;
        border-radius: 99px;
    }

    .badge-pill-slate {
        background: #f1f5f9;
        color: #475569;
        border: 1px solid #e2e8f0;
        font-weight: 600;
        font-size: 0.72rem;
        letter-spacing: 0.04em;
        padding: 4px 12px;
        border-radius: 99px;
    }

    .price-block {
        background: linear-gradient(135deg, #f0fdf4 0%, #dcfce7 100%);
        border: 1px solid #bbf7d0;
        border-radius: 14px;
        padding: 1rem 1.25rem;
        display: inline-flex;
        align-items: baseline;
        gap: 8px;
        margin-bottom: 1.5rem;
    }

    .price-block .price-num {
        font-size: 2rem;
        font-weight: 800;
        color: #15803d;
        line-height: 1;
    }

    .price-block .price-unit {
        font-size: 0.85rem;
        font-weight: 600;
        color: #16a34a;
    }

    .deskripsi-text {
        color: #4b5563;
        line-height: 1.8;
        font-size: 0.93rem;
    }

    .iot-card {
        background: linear-gradient(135deg, #f8fafc 0%, #f1f5f9 100%);
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        padding: 1.25rem;
        margin-bottom: 1.75rem;
    }

    .iot-card-title {
        font-size: 0.82rem;
        font-weight: 800;
        text-transform: uppercase;
        letter-spacing: 0.06em;
        color: #374151;
        margin-bottom: 1rem;
        display: flex;
        align-items: center;
        gap: 8px;
    }

    .metric-row {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 10px;
        margin-bottom: 1rem;
    }

    .metric-item {
        background: #fff;
        border: 1px solid #e5e7eb;
        border-radius: 10px;
        padding: 0.75rem;
        display: flex;
        align-items: flex-start;
        gap: 10px;
    }

    .metric-icon {
        width: 36px;
        height: 36px;
        border-radius: 8px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1rem;
        flex-shrink: 0;
    }

    .metric-label {
        font-size: 0.65rem;
        color: #9ca3af;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 0.04em;
    }

    .metric-value {
        font-size: 0.82rem;
        font-weight: 700;
        color: #111827;
        margin-top: 2px;
        line-height: 1.3;
    }

    .health-bar-track-lg {
        height: 10px;
        background: #e5e7eb;
        border-radius: 99px;
        overflow: hidden;
    }

    .health-bar-fill-lg {
        height: 100%;
        border-radius: 99px;
        transition: width 0.6s ease;
    }

    .action-row {
        display: flex;
        gap: 12px;
        margin-top: auto;
        padding-top: 1.5rem;
    }

    .btn-sewa {
        flex: 1;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        background: linear-gradient(135deg, #16a34a, #15803d);
        color: #fff;
        font-weight: 700;
        font-size: 1rem;
        padding: 0.85rem 1.5rem;
        border-radius: 12px;
        text-decoration: none;
        border: none;
        transition: all 0.2s;
        box-shadow: 0 4px 14px rgba(22, 163, 74, 0.35);
        cursor: pointer;
    }

    .btn-sewa:hover {
        background: linear-gradient(135deg, #15803d, #14532d);
        color: #fff;
        transform: translateY(-2px);
        box-shadow: 0 8px 20px rgba(22, 163, 74, 0.45);
    }

    .btn-sewa:disabled,
    .btn-sewa.disabled {
        background: #e5e7eb;
        color: #9ca3af;
        cursor: not-allowed;
        box-shadow: none;
        transform: none;
    }

    .btn-sewa-outline {
        flex: 1;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        background: #fff;
        color: #16a34a;
        font-weight: 700;
        font-size: 1rem;
        padding: 0.85rem 1.5rem;
        border-radius: 12px;
        text-decoration: none;
        border: 2px solid #bbf7d0;
        transition: all 0.2s;
    }

    .btn-sewa-outline:hover {
        background: var(--green-50);
        color: #15803d;
        border-color: #86efac;
    }

    .btn-back {
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 6px;
        background: #f8fafc;
        color: #64748b;
        font-weight: 600;
        font-size: 0.9rem;
        padding: 0.85rem 1.25rem;
        border-radius: 12px;
        text-decoration: none;
        border: 1px solid #e2e8f0;
        white-space: nowrap;
        transition: all 0.2s;
    }

    .btn-back:hover {
        background: #f1f5f9;
        color: #334155;
    }

    @media (max-width: 991px) {
        .info-panel {
            padding: 1.5rem;
        }

        .metric-row {
            grid-template-columns: 1fr;
        }

        .stat-grid {
            grid-template-columns: repeat(4, 1fr);
        }

        .price-block .price-num {
            font-size: 1.5rem;
        }
    }

    @media (max-width: 576px) {
        .stat-grid {
            grid-template-columns: 1fr 1fr;
        }

        .action-row {
            flex-direction: column;
        }

        .btn-back {
            order: -1;
        }
    }
</style>
@endsection

@section('content')

@php
    $locked = $alat->layak_disewa === 'tidak' || in_array($alat->status, ['maintenance', 'rusak']);
    $persen = $alat->threshold_jam > 0
        ? min(100, round(($alat->jam_operasional / $alat->threshold_jam) * 100))
        : 0;
    $healthScore = 100 - min($persen, 100);

    if ($persen >= 85)      { $healthColor = '#dc2626'; $healthLabel = 'Kritis — Perlu Perawatan Segera'; $healthBadge = 'danger'; }
    elseif ($persen >= 60)  { $healthColor = '#d97706'; $healthLabel = 'Perlu Servis (Perlu Pemantauan)'; $healthBadge = 'warning'; }
    else                    { $healthColor = '#16a34a'; $healthLabel = 'Prima — Sangat Layak Pakai';     $healthBadge = 'success'; }

    $statusInfo = match($alat->status) {
        'maintenance' => ['Sedang Perawatan', 'fa-wrench', '#d97706'],
        'rusak'       => ['Sedang Diperbaiki', 'fa-screwdriver-wrench', '#dc2626'],
        'disewa'      => ['Sedang Disewa', 'fa-calendar-days', '#2563eb'],
        'tersedia'    => ['Tersedia', 'fa-circle-check', '#16a34a'],
        default       => ['Tidak Tersedia', 'fa-lock', '#6b7280'],
    };
@endphp

{{-- Hero breadcrumb --}}
<div class="page-hero">
    <div class="container">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb mb-3" style="--bs-breadcrumb-divider-color: rgba(255,255,255,0.35); font-size: 0.82rem;">
                <li class="breadcrumb-item">
                    <a href="{{ route('beranda') }}" style="color:rgba(255,255,255,0.6); text-decoration:none;">
                        <i class="fa-solid fa-house me-1"></i>Beranda
                    </a>
                </li>
                <li class="breadcrumb-item">
                    <a href="{{ route('katalog.index') }}" style="color:rgba(255,255,255,0.6); text-decoration:none;">
                        Katalog Alat
                    </a>
                </li>
                <li class="breadcrumb-item active" style="color: #4ade80; font-weight: 600;">
                    {{ $alat->nama_alat }}
                </li>
            </ol>
        </nav>
        <h1 class="fw-bold mb-1" style="font-size: clamp(1.3rem, 4vw, 1.7rem);">
            <i class="fa-solid fa-tractor me-2" style="color:#4ade80;"></i>{{ $alat->nama_alat }}
        </h1>
        <p style="color:rgba(255,255,255,0.6); margin:0; font-size:0.88rem;">
            Informasi lengkap dan status kesehatan IoT alat pertanian
        </p>
    </div>
</div>

<div class="container py-4">
    <div class="detail-wrapper">
        <div class="row g-0">

            {{-- ═══════════ Kolom Kiri — Gambar & Statistik ═══════════ --}}
            <div class="col-lg-5 img-panel" style="border-right: 1px solid var(--border);">

                <div class="main-img" style="position:relative;">
                    @if($alat->gambar)
                        <img src="{{ asset('storage/' . $alat->gambar) }}" alt="{{ $alat->nama_alat }}">
                    @else
                        <div class="no-img-placeholder">
                            <i class="fa-solid fa-tractor fa-4x" style="color:#d1fae5;"></i>
                            <span style="font-size:0.85rem; font-weight:600;">Gambar Belum Diunggah</span>
                        </div>
                    @endif

                    {{-- Status overlay kalau terkunci --}}
                    @if($locked)
                    <div class="status-overlay">
                        <div class="status-overlay-badge">
                            <i class="fa-solid {{ $statusInfo[1] }}" style="color: {{ $statusInfo[2] }};"></i>
                            {{ $statusInfo[0] }}
                        </div>
                    </div>
                    @endif

                    {{-- Badge kategori --}}
                    <div style="position:absolute; bottom:12px; left:12px;">
                        <span style="background:rgba(5,46,22,0.88); color:#4ade80; font-size:0.72rem; font-weight:700;
                                     padding:4px 10px; border-radius:99px; backdrop-filter:blur(6px);">
                            <i class="fa-solid fa-tag me-1"></i>{{ $alat->kategoriAlat->nama_kategori ?? 'Umum' }}
                        </span>
                    </div>

                    {{-- Badge status kesehatan --}}
                    @if(!$locked)
                    <div style="position:absolute; bottom:12px; right:12px;">
                        <span class="badge bg-{{ $healthBadge }}" style="font-size:0.75rem; padding:5px 10px;">
                            <i class="fa-solid fa-heart-pulse me-1"></i>{{ $healthScore }}%
                        </span>
                    </div>
                    @endif
                </div>

                {{-- Stats bawah gambar --}}
                <div class="stat-grid">
                    <div class="stat-box">
                        <div class="stat-label">Stok</div>
                        <div class="stat-value" style="color: #111827;">{{ $alat->stok }} Unit</div>
                    </div>
                    <div class="stat-box">
                        <div class="stat-label">Kondisi Fisik</div>
                        <div class="stat-value">{{ $alat->kondisi }}</div>
                    </div>
                    <div class="stat-box">
                        <div class="stat-label">Status</div>
                        <div class="stat-value" style="color: {{ $statusInfo[2] }}; font-size:0.82rem;">
                            <i class="fa-solid {{ $statusInfo[1] }} me-1"></i>{{ $statusInfo[0] }}
                        </div>
                    </div>
                    <div class="stat-box">
                        <div class="stat-label">Kode Alat</div>
                        <div class="stat-value" style="font-size:0.82rem; color:#475569;">{{ $alat->kode_alat }}</div>
                    </div>
                </div>
            </div>

            {{-- ═══════════ Kolom Kanan — Informasi Detail ═══════════ --}}
            <div class="col-lg-7">
                <div class="info-panel">

                    {{-- Badges --}}
                    <div class="d-flex flex-wrap gap-2 mb-3">
                        <span class="badge-pill-green">{{ $alat->kategoriAlat->nama_kategori ?? 'Umum' }}</span>
                        <span class="badge-pill-slate">{{ $alat->kode_alat }}</span>
                        @if(!$locked)
                        <span class="badge bg-success-subtle text-success border border-success-subtle" style="font-size:0.7rem;">
                            <i class="fa-solid fa-circle-check me-1"></i>Siap Disewa
                        </span>
                        @else
                        <span class="badge bg-warning-subtle text-warning border border-warning-subtle" style="font-size:0.7rem;">
                            <i class="fa-solid fa-triangle-exclamation me-1"></i>Tidak Tersedia
                        </span>
                        @endif
                    </div>

                    {{-- Judul --}}
                    <h2 class="fw-bold mb-1" style="color:#0f172a; font-size:clamp(1.3rem,3vw,1.7rem);">
                        {{ $alat->nama_alat }}
                    </h2>

                    {{-- Harga --}}
                    <div class="price-block mb-1">
                        <span class="price-num">Rp {{ number_format($alat->harga_sewa, 0, ',', '.') }}</span>
                        <span class="price-unit">/ hari sewa</span>
                    </div>

                    {{-- Deskripsi --}}
                    <div class="mb-4">
                        <h6 class="fw-700 mb-2" style="color:#374151; font-size:0.82rem; text-transform:uppercase; letter-spacing:0.05em;">
                            <i class="fa-solid fa-circle-info me-2 text-success"></i>Deskripsi Alat
                        </h6>
                        <p class="deskripsi-text mb-0">
                            {{ $alat->deskripsi ?? 'Belum ada deskripsi untuk alat pertanian ini.' }}
                        </p>
                    </div>

                    {{-- Panel IoT --}}
                    <div class="iot-card">
                        <div class="iot-card-title">
                            <i class="fa-solid fa-heart-pulse" style="color:#dc2626;"></i>
                            Status Kesehatan IoT Real-Time
                        </div>

                        <div class="metric-row">
                            {{-- Skor Kesehatan --}}
                            <div class="metric-item">
                                <div class="metric-icon" style="background:{{ $healthColor }}18; color:{{ $healthColor }};">
                                    <i class="fa-solid fa-shield-halved"></i>
                                </div>
                                <div>
                                    <div class="metric-label">Skor Kesehatan</div>
                                    <div class="metric-value" style="color:{{ $healthColor }};">{{ $healthScore }}%</div>
                                    <div style="font-size:0.65rem; color:#9ca3af; margin-top:2px;">{{ $healthLabel }}</div>
                                </div>
                            </div>

                            {{-- Jam Operasional --}}
                            <div class="metric-item">
                                <div class="metric-icon" style="background:#e0f2fe; color:#0284c7;">
                                    <i class="fa-solid fa-hourglass-half"></i>
                                </div>
                                <div>
                                    <div class="metric-label">Jam Penggunaan</div>
                                    <div class="metric-value">{{ $alat->jam_operasional }} Jam</div>
                                    <div style="font-size:0.65rem; color:#9ca3af; margin-top:2px;">Batas: {{ $alat->threshold_jam }} jam</div>
                                </div>
                            </div>

                            {{-- Servis Terakhir --}}
                            <div class="metric-item">
                                <div class="metric-icon" style="background:#f0fdf4; color:#16a34a;">
                                    <i class="fa-solid fa-calendar-check"></i>
                                </div>
                                <div>
                                    <div class="metric-label">Servis Terakhir</div>
                                    <div class="metric-value" style="font-size:0.78rem;">
                                        {{ $alat->tanggal_servis_terakhir
                                            ? \Carbon\Carbon::parse($alat->tanggal_servis_terakhir)->translatedFormat('d F Y')
                                            : 'Belum Pernah' }}
                                    </div>
                                </div>
                            </div>

                            {{-- Status IoT --}}
                            <div class="metric-item">
                                <div class="metric-icon" style="background:#f0fdf4; color:#15803d;">
                                    <i class="fa-solid fa-signal"></i>
                                </div>
                                <div>
                                    <div class="metric-label">Konektivitas</div>
                                    <div class="metric-value" style="color:#16a34a; font-size:0.8rem;">
                                        <i class="fa-solid fa-circle" style="font-size:0.5rem; vertical-align:middle;"></i> IoT Aktif
                                    </div>
                                </div>
                            </div>
                        </div>

                        {{-- Progress bar --}}
                        <div>
                            <div class="d-flex justify-content-between align-items-center mb-2" style="font-size:0.75rem;">
                                <span class="text-muted fw-600">Estimasi Masa Pakai Sebelum Servis</span>
                                <strong style="color:{{ $healthColor }};">{{ $healthScore }}% tersisa</strong>
                            </div>
                            <div class="health-bar-track-lg">
                                <div class="health-bar-fill-lg" style="width:{{ $healthScore }}%; background:{{ $healthColor }};"></div>
                            </div>
                        </div>
                    </div>

                    {{-- Tombol Aksi --}}
                    <div class="action-row">
                        @if($locked)
                            <button class="btn-sewa disabled" disabled>
                                <i class="fa-solid fa-ban"></i>
                                Alat Sedang Tidak Tersedia
                            </button>
                        @elseif(auth()->check() && auth()->user()->role === 2)
                            <a href="{{ route('pelanggan.penyewaan.create', $alat->id_alat) }}" class="btn-sewa">
                                <i class="fa-solid fa-calendar-check"></i>
                                Ajukan Sewa Sekarang
                            </a>
                        @else
                            <a href="{{ route('pelanggan.login') }}" class="btn-sewa-outline">
                                <i class="fa-solid fa-right-to-bracket"></i>
                                Login untuk Sewa
                            </a>
                        @endif
                        <a href="{{ route('katalog.index') }}" class="btn-back">
                            <i class="fa-solid fa-arrow-left"></i>
                            Kembali
                        </a>
                    </div>

                </div>
            </div>

        </div>
    </div>
</div>
@endsection
