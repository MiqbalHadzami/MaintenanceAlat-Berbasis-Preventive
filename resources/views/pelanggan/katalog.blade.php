@extends('layouts.app')

@section('title', 'Katalog Alat Pertanian')

@section('styles')
<style>
    .page-header {
        background: linear-gradient(135deg, var(--green-950) 0%, var(--green-800) 100%);
        background-color: var(--green-950);
        padding: 2rem 0;
        color: #fff;
    }
    .page-header h1 { font-size: clamp(1.25rem, 4vw, 1.6rem); font-weight: 800; letter-spacing: -0.5px; }
    .page-header p   { color: rgba(255,255,255,0.65); font-size: 0.9rem; margin: 0; }

    .filter-card {
        background: #fff;
        border: 1px solid var(--border);
        border-radius: 14px;
        padding: 1.25rem 1.5rem;
        box-shadow: var(--card-shadow);
    }

    .status-badge-info {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 0.35rem 0.85rem;
        border-radius: 99px;
        font-size: 0.78rem;
        font-weight: 600;
        border: 1.5px solid;
    }

    .empty-state {
        text-align: center;
        padding: 3rem 1.5rem;
    }
    .empty-icon {
        width: 72px;
        height: 72px;
        background: var(--green-50);
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto 1.25rem;
    }

    .result-count {
        font-size: 0.82rem;
        color: var(--text-muted);
        font-weight: 500;
    }
    .result-count strong { color: var(--green-700); }

    /* Mobile filter toggle button */
    .filter-toggle-btn {
        display: none;
        width: 100%;
        background: #fff;
        border: 1.5px solid var(--border);
        border-radius: 12px;
        padding: 0.75rem 1rem;
        font-size: 0.875rem;
        font-weight: 600;
        color: var(--green-800);
        cursor: pointer;
        align-items: center;
        gap: 0.5rem;
        margin-bottom: 0.75rem;
        text-align: left;
    }

    @media (max-width: 991px) {
        .filter-toggle-btn { display: flex; }
        .filter-sidebar-inner { display: none; }
        .filter-sidebar-inner.open { display: block; }
        .page-header { padding: 1.5rem 0; }
        .page-header p { font-size: 0.82rem; }
    }
</style>
@endsection

@section('content')

{{-- ── Page Header ─────────────────────────────────────── --}}
<div class="page-header">
    <div class="container">
        <div class="d-flex align-items-center gap-3 mb-2">
            <a href="{{ route('beranda') }}" style="color:rgba(255,255,255,0.5); text-decoration:none; font-size:0.85rem;">
                <i class="fa-solid fa-house me-1"></i> Beranda
            </a>
            <i class="fa-solid fa-chevron-right" style="color:rgba(255,255,255,0.3); font-size:0.7rem;"></i>
            <span style="color:#4ade80; font-size:0.85rem; font-weight:600;">Katalog Alat</span>
        </div>
        <h1 class="mb-1"><i class="fa-solid fa-tractor me-2" style="color:#4ade80;"></i>Katalog Alat Pertanian</h1>
        <p>Temukan alat pertanian yang Anda butuhkan — semua dipantau sistem IoT untuk kualitas terjamin</p>
    </div>
</div>

<div class="container py-4">
    <div class="row g-4">

        {{-- ── Sidebar Filter ───────────────────────────── --}}
        <div class="col-lg-3">
            <!-- Mobile toggle button -->
            <button class="filter-toggle-btn" id="filterToggleBtn" onclick="toggleFilter()">
                <i class="fa-solid fa-sliders"></i>
                <span>Filter &amp; Cari</span>
                <i class="fa-solid fa-chevron-down ms-auto" id="filterChevron"></i>
            </button>

            <div class="filter-sidebar-inner" id="filterSidebarInner">
            <div class="filter-card mb-3">
                <h6 class="fw-700 mb-3" style="color: var(--green-900);">
                    <i class="fa-solid fa-sliders me-2 text-success"></i>Filter &amp; Cari
                </h6>
                <form action="{{ route('katalog.index') }}" method="GET">
                    <div class="mb-3">
                        <label class="form-label small fw-600 mb-1">Cari Alat</label>
                        <div class="input-group input-group-sm">
                            <span class="input-group-text bg-light border-end-0">
                                <i class="fa-solid fa-magnifying-glass text-muted" style="font-size:0.78rem;"></i>
                            </span>
                            <input type="text" name="cari" class="form-control border-start-0 ps-0"
                                   value="{{ $cari }}" placeholder="Nama atau kode alat...">
                        </div>
                    </div>

                    <div class="mb-4">
                        <label class="form-label small fw-600 mb-2">Kategori</label>
                        <div class="d-flex flex-column gap-1">
                            <label class="d-flex align-items-center gap-2 py-1 px-2 rounded hover-bg"
                                   style="cursor:pointer; font-size:0.85rem; border:1.5px solid {{ !$kategoriId ? 'var(--green-500)' : 'transparent' }}; background: {{ !$kategoriId ? 'var(--green-50)' : 'transparent' }}; border-radius:8px;">
                                <input type="radio" name="kategori" value="" class="d-none"
                                       {{ !$kategoriId ? 'checked' : '' }} onchange="this.form.submit()">
                                <i class="fa-solid fa-border-all text-success" style="width:16px;"></i>
                                <span style="font-weight: {{ !$kategoriId ? '700' : '500' }};">Semua Kategori</span>
                            </label>
                            @foreach($kategoriList as $kat)
                            <label class="d-flex align-items-center gap-2 py-1 px-2 rounded"
                                   style="cursor:pointer; font-size:0.85rem; border:1.5px solid {{ $kategoriId == $kat->id_kategori ? 'var(--green-500)' : 'transparent' }}; background: {{ $kategoriId == $kat->id_kategori ? 'var(--green-50)' : 'transparent' }}; border-radius:8px;">
                                <input type="radio" name="kategori" value="{{ $kat->id_kategori }}" class="d-none"
                                       {{ $kategoriId == $kat->id_kategori ? 'checked' : '' }} onchange="this.form.submit()">
                                <i class="fa-solid fa-tag text-success" style="width:16px; font-size:0.75rem;"></i>
                                <span style="font-weight: {{ $kategoriId == $kat->id_kategori ? '700' : '500' }}; flex:1;">{{ $kat->nama_kategori }}</span>
                                <span class="badge" style="background:var(--green-100); color:var(--green-800); font-size:0.65rem;">{{ $kat->alat->count() }}</span>
                            </label>
                            @endforeach
                        </div>
                    </div>

                    <div class="d-grid gap-2">
                        <button type="submit" class="btn btn-success btn-sm fw-600">
                            <i class="fa-solid fa-filter me-1"></i> Terapkan Filter
                        </button>
                        <a href="{{ route('katalog.index') }}" class="btn btn-outline-secondary btn-sm">
                            <i class="fa-solid fa-rotate me-1"></i> Reset
                        </a>
                    </div>
                </form>
            </div>

            {{-- Keterangan Status --}}
            <div class="filter-card">
                <h6 class="fw-700 mb-3" style="color: var(--green-900); font-size:0.85rem;">
                    <i class="fa-solid fa-circle-info me-2 text-info"></i>Keterangan Status
                </h6>
                <div class="d-flex flex-column gap-2">
                    <div class="d-flex align-items-center gap-2">
                        <span class="badge bg-success" style="font-size:0.65rem; width:16px; height:16px; border-radius:50%; padding:0; display:inline-block;"></span>
                        <span style="font-size:0.8rem;">Prima — Siap Disewa</span>
                    </div>
                    <div class="d-flex align-items-center gap-2">
                        <span class="badge bg-warning" style="font-size:0.65rem; width:16px; height:16px; border-radius:50%; padding:0; display:inline-block;"></span>
                        <span style="font-size:0.8rem;">Perlu Servis (masih bisa)</span>
                    </div>
                    <div class="d-flex align-items-center gap-2">
                        <span class="badge bg-danger" style="font-size:0.65rem; width:16px; height:16px; border-radius:50%; padding:0; display:inline-block;"></span>
                        <span style="font-size:0.8rem;">Kritis — Segera Servis</span>
                    </div>
                    <div class="d-flex align-items-center gap-2">
                        <i class="fa-solid fa-lock text-secondary" style="width:16px; font-size:0.78rem;"></i>
                        <span style="font-size:0.8rem;">Terkunci — Tidak Bisa Disewa</span>
                    </div>
                </div>
            </div>
            </div>{{-- /filter-sidebar-inner --}}
        </div>

        {{-- ── Grid Alat ────────────────────────────────── --}}
        <div class="col-lg-9">
            {{-- Result info --}}
            <div class="d-flex align-items-center justify-content-between mb-3 flex-wrap gap-2">
                <p class="result-count mb-0">
                    Menampilkan <strong>{{ $alat->count() }}</strong> alat pertanian
                    @if($cari) untuk pencarian "<strong>{{ $cari }}</strong>" @endif
                    @if($kategoriId) dalam kategori terpilih @endif
                </p>
                <div class="d-flex gap-2">
                    <span class="status-badge-info" style="color:#16a34a; border-color:#bbf7d0; background:#f0fdf4;">
                        <i class="fa-solid fa-circle" style="font-size:0.5rem;"></i> Tersedia
                    </span>
                    <span class="status-badge-info" style="color:#b45309; border-color:#fde68a; background:#fffbeb;">
                        <i class="fa-solid fa-wrench" style="font-size:0.65rem;"></i> Maintenance
                    </span>
                </div>
            </div>

            <div class="row g-3">
                @forelse($alat as $item)
                    @include('pelanggan.partials.alat-card', ['item' => $item])
                @empty
                <div class="col-12">
                    <div class="empty-state">
                        <div class="empty-icon">
                            <i class="fa-solid fa-magnifying-glass fa-2x" style="color:#86efac;"></i>
                        </div>
                        <h6 class="fw-700 mb-1">Alat Tidak Ditemukan</h6>
                        <p class="text-muted small mb-3">
                            Tidak ada alat yang cocok dengan filter pencarian Anda.
                        </p>
                        <a href="{{ route('katalog.index') }}" class="btn-outline-custom" style="font-size:0.85rem; padding:0.45rem 1.25rem;">
                            <i class="fa-solid fa-rotate me-1"></i> Reset Filter
                        </a>
                    </div>
                </div>
                @endforelse
            </div>
        </div>

    </div>
</div>

@endsection

@section('scripts')
<script>
    function toggleFilter() {
        const inner = document.getElementById('filterSidebarInner');
        const chevron = document.getElementById('filterChevron');
        inner.classList.toggle('open');
        chevron.classList.toggle('fa-chevron-down');
        chevron.classList.toggle('fa-chevron-up');
    }

    // Auto-open on desktop
    if (window.innerWidth >= 992) {
        const inner = document.getElementById('filterSidebarInner');
        if (inner) inner.classList.add('open');
    }
</script>
@endsection
