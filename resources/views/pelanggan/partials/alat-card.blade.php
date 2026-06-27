@php
$locked = $item->layak_disewa === 'tidak' || in_array($item->status, ['maintenance', 'rusak']);
$persen = $item->threshold_jam > 0
? min(100, round(($item->jam_operasional / $item->threshold_jam) * 100))
: 0;
$healthScore = 100 - min($persen, 100);

// Warna bar berdasarkan kondisi
if ($persen >= 85) { $barColor = '#ef4444'; $healthTag = 'Kritis'; $tagClass = 'danger'; }
elseif ($persen >= 60) { $barColor = '#f59e0b'; $healthTag = 'Perlu Servis'; $tagClass = 'warning'; }
else { $barColor = '#22c55e'; $healthTag = 'Prima'; $tagClass = 'success'; }

$statusLock = match($item->status) {
'maintenance' => ['Sedang Perawatan', 'fa-wrench'],
'rusak' => ['Sedang Diperbaiki', 'fa-screwdriver-wrench'],
default => ['Tidak Tersedia', 'fa-lock'],
};
@endphp

<div class="col-6 col-sm-6 col-md-4 col-xl-3">
    <div class="card-base h-100 alat-card {{ $locked ? 'alat-card-locked' : '' }}"
        style="border-radius:14px; overflow:hidden; cursor: default;">

        {{-- Lock overlay --}}
        @if($locked)
        <div class="lockout-overlay">
            <div class="lockout-badge">
                <i class="fa-solid {{ $statusLock[1] }} me-2 text-warning"></i>
                {{ $statusLock[0] }}
            </div>
        </div>
        @endif

        <div class="card-inner">
            {{-- Gambar — dapat diklik menuju detail --}}
            <a href="{{ route('katalog.show', $item->id_alat) }}" class="d-block text-decoration-none" tabindex="-1">
                <div class="alat-img-wrap" style="height:150px; overflow:hidden; position:relative; background:#f3f4f6;">
                    @if($item->gambar)
                    <img src="{{ asset('storage/' . $item->gambar) }}"
                        alt="{{ $item->nama_alat }}"
                        style="width:100%; height:100%; object-fit:cover; transition:transform 0.3s;"
                        class="alat-img">
                    @else
                    <div style="width:100%;height:100%;display:flex;align-items:center;justify-content:center;">
                        <i class="fa-solid fa-tractor fa-3x" style="color:#d1fae5;"></i>
                    </div>
                    @endif

                    {{-- Badge kategori di atas gambar --}}
                    <div style="position:absolute; top:8px; left:8px;">
                        <span style="background:rgba(5,46,22,0.85); color:#4ade80; font-size:0.65rem; font-weight:700;
                                     padding:2px 7px; border-radius:99px; backdrop-filter:blur(4px);">
                            {{ $item->kategoriAlat->nama_kategori ?? 'Umum' }}
                        </span>
                    </div>

                    {{-- Badge status kesehatan --}}
                    @if(!$locked)
                    <div style="position:absolute; top:8px; right:8px;">
                        <span class="badge bg-{{ $tagClass }}" style="font-size:0.62rem;">
                            <i class="fa-solid fa-circle me-1" style="font-size:0.45rem;"></i>{{ $healthTag }}
                        </span>
                    </div>
                    @endif
                </div>
            </a>

            {{-- Konten Kartu --}}
            <div style="padding:0.85rem;">
                {{-- Nama alat sebagai link --}}
                <h6 class="fw-700 mb-2 text-truncate" style="font-size:0.87rem;">
                    <a href="{{ route('katalog.show', $item->id_alat) }}"
                       class="text-decoration-none alat-title-link"
                       style="color:#111827;">
                        {{ $item->nama_alat }}
                    </a>
                </h6>

                {{-- Harga --}}
                <div class="d-flex align-items-baseline gap-1 mb-2">
                    <span style="font-size:0.95rem; font-weight:800; color: #16a34a;">
                        Rp {{ number_format($item->harga_sewa, 0, ',', '.') }}
                    </span>
                    <span class="text-muted" style="font-size:0.72rem;">/hari</span>
                </div>

                {{-- Health Meter --}}
                <div class="mb-3">
                    <div class="d-flex justify-content-between align-items-center mb-1">
                        <span style="font-size:0.68rem; color:#6b7280; font-weight:500;">
                            <i class="fa-solid fa-heart-pulse me-1" style="color:{{ $barColor }};"></i>
                            Kesehatan
                        </span>
                        <span style="font-size:0.68rem; font-weight:700; color:{{ $barColor }};">
                            {{ $healthScore }}%
                        </span>
                    </div>
                    <div class="health-bar-track">
                        <div class="health-bar-fill" style="width:{{ $healthScore }}%; background:{{ $barColor }};"></div>
                    </div>
                </div>

                {{-- Tombol Aksi --}}
                @if($showAction ?? true)
                <div class="d-grid">
                    @if($locked)
                    <button class="btn btn-sm" style="background:#f1f5f9; color:#94a3b8; font-weight:600; border-radius:8px; font-size:0.8rem; padding:0.5rem; cursor:not-allowed;" disabled>
                        <i class="fa-solid fa-lock me-1"></i> Tidak Tersedia
                    </button>
                    @elseif(auth()->check() && auth()->user()->role === 2)
                    <a href="{{ route('pelanggan.penyewaan.create', $item->id_alat) }}"
                        style="background:#16a34a; color:#fff; font-weight:700; border-radius:8px; font-size:0.82rem; padding:0.55rem 1rem; text-decoration:none; text-align:center; display:block; transition:background 0.15s;">
                        <i class="fa-solid fa-calendar-check me-1"></i> Sewa Sekarang
                    </a>
                    @else
                    <a href="{{ route('pelanggan.login') }}"
                        style="background:#f0fdf4; color:#16a34a; border:1.5px solid #bbf7d0; font-weight:700; border-radius:8px; font-size:0.82rem; padding:0.55rem 1rem; text-decoration:none; text-align:center; display:block; transition:all 0.15s;">
                        <i class="fa-solid fa-right-to-bracket me-1"></i> Login
                    </a>
                    @endif
                </div>
                @endif
            </div>
        </div>
    </div>
</div>

<style>
    .alat-card:hover .alat-img {
        transform: scale(1.04);
    }

    .alat-title-link:hover {
        color: #16a34a !important;
    }

    @media (max-width: 400px) {
        .alat-img-wrap {
            height: 120px !important;
        }
    }
</style>