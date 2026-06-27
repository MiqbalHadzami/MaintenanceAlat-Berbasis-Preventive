@extends('layouts.app')

@section('title', 'Beranda')

@section('styles')
<style>
    /* ── HERO ───────────────────────────────────────── */
    .hero {
        background-image:
            linear-gradient(135deg, rgba(5, 46, 22, 0.96) 0%, rgba(20, 83, 45, 0.92) 55%, rgba(21, 128, 61, 0.85) 100%),
            url('https://images.unsplash.com/photo-1500382017468-9049fed747ef?w=1920&q=80');
        background-position: center;
        background-size: cover;
        background-repeat: no-repeat;
        background-color: var(--green-950);
        min-height: 560px;
        display: flex;
        align-items: center;
        padding: 5rem 0 4rem;
        position: relative;
        overflow: hidden;
    }

    .hero::after {
        content: '';
        position: absolute;
        bottom: -2px;
        left: 0;
        right: 0;
        height: 80px;
        background: var(--bg-base);
        clip-path: ellipse(60% 100% at 50% 100%);
    }

    .hero-badge {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        background: rgba(74, 222, 128, 0.18);
        border: 1px solid rgba(74, 222, 128, 0.35);
        color: var(--green-400);
        padding: 0.4rem 0.9rem;
        border-radius: 99px;
        font-size: 0.8rem;
        font-weight: 600;
        margin-bottom: 1.25rem;
    }

    .hero-title {
        font-size: clamp(2rem, 5vw, 3rem);
        font-weight: 800;
        color: #fff;
        line-height: 1.2;
        letter-spacing: -0.75px;
        margin-bottom: 1.25rem;
    }

    .hero-title span {
        color: var(--green-400);
    }

    .hero-subtitle {
        color: rgba(255, 255, 255, 0.78);
        font-size: 1.05rem;
        line-height: 1.7;
        margin-bottom: 2rem;
        max-width: 520px;
    }

    .hero-actions {
        display: flex;
        gap: 0.75rem;
        flex-wrap: wrap;
    }

    .btn-hero-primary {
        background: var(--green-500);
        color: var(--green-950);
        font-weight: 700;
        padding: 0.8rem 1.75rem;
        border-radius: 10px;
        border: none;
        font-size: 0.95rem;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        gap: 8px;
        transition: all 0.2s;
    }

    .btn-hero-primary:hover {
        background: var(--green-400);
        color: var(--green-950);
        transform: translateY(-2px);
    }

    .btn-hero-ghost {
        background: rgba(255, 255, 255, 0.1);
        color: #fff;
        font-weight: 600;
        padding: 0.8rem 1.75rem;
        border-radius: 10px;
        border: 1px solid rgba(255, 255, 255, 0.25);
        font-size: 0.95rem;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        gap: 8px;
        transition: all 0.2s;
    }

    .btn-hero-ghost:hover {
        background: rgba(255, 255, 255, 0.2);
        color: #fff;
    }

    /* ── STAT PILLS ─────────────────────────────────── */
    .stat-grid {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 0.75rem;
    }

    .stat-pill {
        background: rgba(255, 255, 255, 0.08);
        border: 1px solid rgba(255, 255, 255, 0.14);
        border-radius: 14px;
        padding: 1.25rem 1rem;
        text-align: center;
        backdrop-filter: blur(8px);
        transition: background 0.2s;
    }

    .stat-pill:hover {
        background: rgba(255, 255, 255, 0.13);
    }

    .stat-pill .stat-value {
        font-size: 1.8rem;
        font-weight: 800;
        color: #fff;
        line-height: 1;
        margin-bottom: 0.35rem;
    }

    .stat-pill .stat-value span {
        color: var(--green-400);
    }

    .stat-pill .stat-label {
        font-size: 0.78rem;
        color: rgba(255, 255, 255, 0.62);
        font-weight: 500;
    }

    /* ── FEATURES ──────────────────────────────────── */
    .feature-card {
        background: #fff;
        border: 1px solid var(--border);
        border-radius: 14px;
        padding: 1.5rem;
        height: 100%;
        transition: all 0.2s;
        text-decoration: none;
        color: inherit;
        display: block;
    }

    .feature-card:hover {
        transform: translateY(-4px);
        box-shadow: 0 12px 32px rgba(0, 0, 0, 0.1);
        border-color: var(--green-400);
        color: inherit;
    }

    .feature-icon {
        width: 52px;
        height: 52px;
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.3rem;
        margin-bottom: 1rem;
    }

    /* ── KATEGORI PILLS ─────────────────────────────── */
    .kat-pill {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        background: #fff;
        border: 1.5px solid var(--border);
        border-radius: 99px;
        padding: 0.45rem 1rem;
        font-size: 0.82rem;
        font-weight: 600;
        color: var(--text-base);
        text-decoration: none;
        transition: all 0.15s;
    }

    .kat-pill:hover,
    .kat-pill.active {
        background: var(--green-600);
        border-color: var(--green-600);
        color: #fff;
    }

    /* ── SECTION ────────────────────────────────────── */
    .section-sep {
        width: 48px;
        height: 4px;
        background: var(--green-500);
        border-radius: 2px;
        margin: 0.5rem 0 1.5rem;
    }

    /* ── CTA BANNER ─────────────────────────────────── */
    .cta-banner {
        background: linear-gradient(135deg, var(--green-900), var(--green-700));
        border-radius: 20px;
        padding: 3rem;
        color: #fff;
        position: relative;
        overflow: hidden;
    }

    .cta-banner::before {
        content: '\f772';
        font-family: 'Font Awesome 6 Free';
        font-weight: 900;
        position: absolute;
        right: 3rem;
        top: 50%;
        transform: translateY(-50%);
        font-size: 8rem;
        color: rgba(255, 255, 255, 0.06);
    }

    .cta-banner h3 {
        font-weight: 800;
        font-size: 1.6rem;
        letter-spacing: -0.5px;
    }

    /* ── MOBILE RESPONSIVE ────────────────────────── */
    @media (max-width: 767px) {
        .hero {
            min-height: auto;
            padding: 3rem 0 5rem;
        }

        .hero-title {
            font-size: clamp(1.6rem, 7vw, 2.4rem);
        }

        .hero-subtitle {
            font-size: 0.92rem;
            margin-bottom: 1.5rem;
        }

        .btn-hero-primary,
        .btn-hero-ghost {
            padding: 0.7rem 1.25rem;
            font-size: 0.875rem;
            flex: 1;
            justify-content: center;
        }

        .hero-actions {
            flex-direction: row;
        }

        .stat-grid {
            grid-template-columns: 1fr 1fr;
            gap: 0.5rem;
        }

        .stat-pill {
            padding: 0.85rem 0.65rem;
        }

        .stat-pill .stat-value {
            font-size: 1.4rem;
        }

        .stat-pill .stat-label {
            font-size: 0.7rem;
        }

        .cta-banner {
            padding: 1.75rem 1.25rem;
            border-radius: 14px;
        }

        .cta-banner::before {
            display: none;
        }

        .cta-banner h3 {
            font-size: 1.3rem;
        }
    }
</style>
@endsection

@section('content')

{{-- ══ HERO ════════════════════════════════════════════════ --}}
<section class="hero">
    <div class="container">
        <div class="row align-items-center g-5">
            <div class="col-lg-6">
                <h1 class="hero-title">
                    Sewa Alat Pertanian<br>
                    <span>Berkualitas &amp; Terpantau</span>
                </h1>
                <p class="hero-subtitle">
                    Traktor, mesin panen,mesin pemotong &amp; memiliki {{ $totalAlat }} unit alat pertanian siap disewa.
                    Semua terpantau sistem Anda tahu kondisi mesin sebelum menyewa.
                </p>
                <div class="hero-actions">
                    <a href="{{ route('katalog.index') }}" class="btn-hero-primary">
                        <i class="fa-solid fa-tractor"></i> Lihat Katalog Alat
                    </a>
                    @guest
                    <a href="{{ route('pelanggan.login') }}" class="btn-hero-ghost">
                        <i class="fa-solid fa-right-to-bracket"></i> Login untuk Sewa
                    </a>
                    @endguest
                </div>
            </div>
            <div class="col-lg-6">
                <div class="stat-grid">
                    <div class="stat-pill">
                        <div class="stat-value">{{ $totalAlat }}<span></span></div>
                        <div class="stat-label">Unit Alat Pertanian</div>
                    </div>
                    <div class="stat-pill">
                        <div class="stat-value" style="color: #4ade80;">{{ $alatTersedia }}</div>
                        <div class="stat-label">Siap Disewa Sekarang</div>
                    </div>
                    <div class="stat-pill">
                        <div class="stat-value">{{ $totalKategori }}</div>
                        <div class="stat-label">Jenis Kategori Alat</div>
                    </div>
                    <div class="stat-pill">
                        <div class="stat-value">{{ $transaksiAktif }}</div>
                        <div class="stat-label">Transaksi Aktif Berjalan</div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- ══ FITUR UNGGULAN ═════════════════════════════════════ --}}
<section class="py-5">
    <div class="container">
        <div class="text-center mb-5">
            <div class="section-label">Keunggulan Platform</div>
            <h2 class="section-heading">Kenapa Pilih Tani Mitra Utama?</h2>
            <div class="section-sep mx-auto"></div>
            <p class="text-muted" style="max-width:520px; margin: 0 auto;">
                Lebih dari sekadar sewa kami memberikan transparansi penuh kondisi mesin dengan teknologi
            </p>
        </div>
        <div class="row g-3">
            <div class="col-md-6 col-lg-3">
                <div class="feature-card">
                    <div class="feature-icon" style="background:#dcfce7; color:#16a34a;">
                        <i class="fa-solid fa-gauge-high"></i>
                    </div>
                    <h6 class="fw-700 mb-2">Health Meter</h6>
                    <p class="text-muted small mb-0">
                        Pantau jam operasional, suhu mesin &amp; skor kesehatan alat secara real-time sebelum memutuskan sewa.
                    </p>
                </div>
            </div>
            <div class="col-md-6 col-lg-3">
                <div class="feature-card">
                    <div class="feature-icon" style="background:#fef3c7; color:#d97706;">
                        <i class="fa-solid fa-calendar-check"></i>
                    </div>
                    <h6 class="fw-700 mb-2">Booking &amp; Validasi Jadwal</h6>
                    <p class="text-muted small mb-0">
                        Sistem otomatis menolak pemesanan yang bertabrakan jadwal — tidak ada risiko double booking.
                    </p>
                </div>
            </div>
            <div class="col-md-6 col-lg-3">
                <div class="feature-card">
                    <div class="feature-icon" style="background:#ede9fe; color:#7c3aed;">
                        <i class="fa-solid fa-truck"></i>
                    </div>
                    <h6 class="fw-700 mb-2">Antar Jemput Alat</h6>
                    <p class="text-muted small mb-0">
                        Pilih diantarkan ke lahan atau ambil sendiri. Ongkir otomatis dihitung berdasarkan wilayah Anda.
                    </p>
                </div>
            </div>
            <div class="col-md-6 col-lg-3">
                <div class="feature-card">
                    <div class="feature-icon" style="background:#fee2e2; color:#dc2626;">
                        <i class="fa-solid fa-shield-halved"></i>
                    </div>
                    <h6 class="fw-700 mb-2">Smart Lock Preventif</h6>
                    <p class="text-muted small mb-0">
                        Alat dalam perawatan otomatis dikunci Anda tidak bisa menyewa alat yang kondisinya tidak prima.
                    </p>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- ══ KATEGORI ALAT ══════════════════════════════════════ --}}
@if($kategori->count())
<section class="py-4" style="background:#fff; border-top: 1px solid var(--border); border-bottom: 1px solid var(--border);">
    <div class="container">
        <div class="d-flex align-items-center justify-content-between mb-3">
            <h6 class="fw-700 mb-0" style="color: var(--green-900);">
                <i class="fa-solid fa-layer-group me-2 text-success"></i> Kategori Alat Pertanian
            </h6>
            <a href="{{ route('katalog.index') }}" class="small text-success fw-600 text-decoration-none">
                Lihat semua <i class="fa-solid fa-arrow-right ms-1"></i>
            </a>
        </div>
        <div class="d-flex flex-wrap gap-2">
            <a href="{{ route('katalog.index') }}" class="kat-pill active">
                <i class="fa-solid fa-border-all"></i> Semua Alat
            </a>
            @foreach($kategori as $kat)
            <a href="{{ route('katalog.index', ['kategori' => $kat->id_kategori]) }}" class="kat-pill">
                <i class="fa-solid fa-tag"></i>
                {{ $kat->nama_kategori }}
                <span style="color: var(--text-muted); font-weight:400;">({{ $kat->alat_count }})</span>
            </a>
            @endforeach
        </div>
    </div>
</section>
@endif

{{-- ══ ALAT UNGGULAN ══════════════════════════════════════ --}}
<section class="py-5">
    <div class="container">
        <div class="d-flex justify-content-between align-items-end mb-4">
            <div>
                <div class="section-label">Pilihan Terbaik</div>
                <h2 class="section-heading mb-0">Alat Siap Pakai</h2>
                <div class="section-sep mt-2 mb-0"></div>
            </div>
            <a href="{{ route('katalog.index') }}" class="btn-outline-custom btn-sm">
                Lihat Semua <i class="fa-solid fa-arrow-right ms-1"></i>
            </a>
        </div>

        <div class="row g-3">
            @forelse($alatUnggulan as $item)
            @include('pelanggan.partials.alat-card', ['item' => $item])
            @empty
            <div class="col-12 text-center py-5">
                <div style="width:72px;height:72px;background:#f0fdf4;border-radius:50%;display:flex;align-items:center;justify-content:center;margin:0 auto 1rem;">
                    <i class="fa-solid fa-box-open fa-2x text-success" style="opacity:0.4;"></i>
                </div>
                <p class="text-muted small">Belum ada alat tersedia saat ini.</p>
            </div>
            @endforelse
        </div>
    </div>
</section>

{{-- ══ CTA BANNER ═════════════════════════════════════════ --}}
<section class="py-5" style="background:#fff; border-top:1px solid var(--border);">
    <div class="container">
        <div class="cta-banner">
            <div class="row align-items-center">
                <div class="col-md-8">
                    <div class="hero-badge d-inline-flex mb-3" style="background:rgba(74,222,128,0.2);">
                        <i class="fa-solid fa-seedling"></i> Musim Tanam Dimulai
                    </div>
                    <h3>Siap Memulai Musim Panen?</h3>
                    <p style="color:rgba(255,255,255,0.78); margin-bottom:1.5rem; max-width:480px;">
                        Daftarkan diri atau langsung jelajahi katalog kami. Proses sewa mudah, transparan, dan alat selalu terjamin kualitasnya.
                    </p>
                    <div class="d-flex gap-3 flex-wrap">
                        <a href="{{ route('katalog.index') }}" class="btn-hero-primary">
                            <i class="fa-solid fa-tractor"></i> Jelajahi Katalog
                        </a>
                        @guest
                        <a href="{{ route('pelanggan.login') }}" class="btn-hero-ghost">
                            Masuk Akun
                        </a>
                        @endguest
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

@endsection