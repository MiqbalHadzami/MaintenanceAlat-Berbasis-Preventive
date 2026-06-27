<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Tani Mitra Utama') — Sewa Alat Pertanian</title>
    <meta name="description" content="Platform sewa alat pertanian terpercaya dengan sistem maintenance preventif.">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.2/font/bootstrap-icons.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        :root {
            --green-950: #052e16;
            --green-900: #14532d;
            --green-800: #166534;
            --green-700: #15803d;
            --green-600: #16a34a;
            --green-500: #22c55e;
            --green-400: #4ade80;
            --green-100: #dcfce7;
            --green-50: #f0fdf4;
            --amber-400: #fbbf24;
            --text-base: #111827;
            --text-muted: #6b7280;
            --bg-base: #f8fafc;
            --border: #e5e7eb;
            --card-shadow: 0 1px 3px rgba(0, 0, 0, 0.08), 0 4px 16px rgba(0, 0, 0, 0.05);
            --card-hover-shadow: 0 8px 32px rgba(0, 0, 0, 0.12);
        }

        *,
        *::before,
        *::after {
            box-sizing: border-box;
        }

        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background: var(--bg-base);
            color: var(--text-base);
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            margin: 0;
        }

        /* ── NAVBAR ─────────────────────────────────────── */
        .site-nav {
            background: var(--green-950);
            padding: 0;
            position: sticky;
            top: 0;
            z-index: 1000;
            border-bottom: 1px solid rgba(255, 255, 255, 0.07);
        }

        .nav-top-bar {
            display: flex;
            align-items: center;
            height: 60px;
            padding: 0 1rem;
            gap: 0.75rem;
        }

        .nav-brand {
            display: flex;
            align-items: center;
            gap: 10px;
            text-decoration: none;
            flex-shrink: 0;
        }

        .nav-brand .brand-name {
            font-size: 1rem;
            font-weight: 800;
            color: #fff;
            letter-spacing: -0.3px;
            white-space: nowrap;
        }

        .nav-brand .brand-sub {
            font-size: 0.6rem;
            color: var(--green-400);
            font-weight: 500;
            display: block;
            line-height: 1;
        }

        /* Right side of topbar */
        .nav-right {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            margin-left: auto;
        }

        /* Desktop nav links (inside nav-right) */
        .nav-links {
            display: flex;
            align-items: center;
            gap: 0.25rem;
        }

        .nav-links a {
            color: rgba(255, 255, 255, 0.72);
            text-decoration: none;
            font-size: 0.875rem;
            font-weight: 500;
            padding: 0.45rem 0.7rem;
            border-radius: 8px;
            transition: all 0.15s;
            white-space: nowrap;
        }

        .nav-links a:hover,
        .nav-links a.active {
            color: #fff;
            background: rgba(255, 255, 255, 0.1);
        }

        .btn-nav-primary {
            background: var(--green-600);
            color: #fff;
            border: none;
            padding: 0.45rem 1rem;
            border-radius: 8px;
            font-size: 0.85rem;
            font-weight: 600;
            text-decoration: none;
            transition: background 0.15s;
            display: inline-flex;
            align-items: center;
            gap: 6px;
            white-space: nowrap;
        }

        .btn-nav-primary:hover {
            background: var(--green-700);
            color: #fff;
        }

        .nav-user-btn {
            display: flex;
            align-items: center;
            gap: 8px;
            background: rgba(255, 255, 255, 0.08);
            border: 1px solid rgba(255, 255, 255, 0.12);
            border-radius: 8px;
            padding: 0.4rem 0.75rem;
            color: #fff;
            font-size: 0.85rem;
            font-weight: 500;
            text-decoration: none;
            transition: background 0.15s;
            white-space: nowrap;
        }

        .nav-user-btn:hover {
            background: rgba(255, 255, 255, 0.14);
            color: #fff;
        }

        .nav-avatar {
            width: 28px;
            height: 28px;
            background: var(--green-600);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 0.75rem;
            font-weight: 700;
            color: #fff;
            flex-shrink: 0;
        }

        /* Hamburger toggler */
        .nav-toggler {
            background: rgba(255, 255, 255, 0.08);
            border: 1px solid rgba(255, 255, 255, 0.18);
            border-radius: 8px;
            padding: 0.4rem 0.6rem;
            color: #fff;
            cursor: pointer;
            display: none;
            font-size: 1rem;
            line-height: 1;
            flex-shrink: 0;
        }

        /* Mobile dropdown menu */
        .nav-mobile-menu {
            display: none;
            flex-direction: column;
            background: var(--green-900);
            border-top: 1px solid rgba(255, 255, 255, 0.07);
            padding: 0.5rem 0 0.75rem;
        }

        .nav-mobile-menu.open {
            display: flex;
        }

        .nav-mobile-menu a {
            color: rgba(255, 255, 255, 0.75);
            text-decoration: none;
            font-size: 0.9rem;
            font-weight: 500;
            padding: 0.7rem 1.25rem;
            display: flex;
            align-items: center;
            gap: 0.65rem;
            border-left: 3px solid transparent;
            transition: all 0.15s;
        }

        .nav-mobile-menu a:hover,
        .nav-mobile-menu a.active {
            color: #fff;
            background: rgba(255, 255, 255, 0.06);
            border-left-color: var(--green-400);
        }

        .nav-mobile-menu .mobile-action-row {
            padding: 0.5rem 1.25rem 0;
            margin-top: 0.25rem;
            border-top: 1px solid rgba(255, 255, 255, 0.07);
        }

        /* ── RESPONSIVE BREAKPOINTS ──────────────────── */
        @media (max-width: 767px) {
            .nav-links {
                display: none;
            }

            .nav-actions-desktop {
                display: none;
            }

            .nav-toggler {
                display: block;
            }
        }

        @media (min-width: 768px) {
            .nav-top-bar {
                padding: 0 1.5rem;
            }

            .nav-toggler {
                display: none;
            }

            .nav-mobile-menu {
                display: none !important;
            }
        }

        /* ── CONTENT ─────────────────────────────────────── */
        main {
            flex: 1;
        }

        /* ── ALERTS ─────────────────────────────────────── */
        .alert-top {
            border-left: 4px solid;
            border-radius: 10px;
        }

        .alert-top.alert-success {
            border-color: var(--green-500);
        }

        .alert-top.alert-danger {
            border-color: #ef4444;
        }

        .alert-top.alert-warning {
            border-color: var(--amber-400);
        }

        .alert-top.alert-info {
            border-color: #3b82f6;
        }

        /* ── BUTTONS ─────────────────────────────────────── */
        .btn-primary-custom {
            background: var(--green-600);
            color: #fff;
            border: none;
            font-weight: 600;
            padding: 0.55rem 1.4rem;
            border-radius: 10px;
            transition: all 0.15s;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 6px;
        }

        .btn-primary-custom:hover {
            background: var(--green-700);
            color: #fff;
            transform: translateY(-1px);
        }

        .btn-outline-custom {
            background: transparent;
            color: var(--green-700);
            border: 1.5px solid var(--green-600);
            font-weight: 600;
            padding: 0.55rem 1.4rem;
            border-radius: 10px;
            transition: all 0.15s;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 6px;
        }

        .btn-outline-custom:hover {
            background: var(--green-50);
            color: var(--green-800);
        }

        /* ── CARD BASE ─────────────────────────────────── */
        .card-base {
            background: #fff;
            border-radius: 14px;
            box-shadow: var(--card-shadow);
            border: 1px solid var(--border);
            transition: box-shadow 0.2s, transform 0.2s;
        }

        .card-base:hover {
            box-shadow: var(--card-hover-shadow);
        }

        /* ── HEALTH METER ─────────────────────────────── */
        .health-bar-track {
            height: 6px;
            background: #e5e7eb;
            border-radius: 99px;
            overflow: hidden;
        }

        .health-bar-fill {
            height: 100%;
            border-radius: 99px;
            transition: width 0.4s ease;
        }

        /* ── LOCKOUT OVERLAY ──────────────────────────── */
        .alat-card-locked {
            position: relative;
        }

        .alat-card-locked .card-inner {
            filter: blur(2px) saturate(0.6);
            pointer-events: none;
            user-select: none;
        }

        .lockout-overlay {
            position: absolute;
            inset: 0;
            z-index: 5;
            display: flex;
            align-items: center;
            justify-content: center;
            background: rgba(5, 46, 22, 0.5);
            border-radius: 14px;
        }

        .lockout-badge {
            background: #fff;
            color: var(--green-900);
            padding: 0.6rem 1.1rem;
            border-radius: 10px;
            font-weight: 700;
            font-size: 0.82rem;
            text-align: center;
            box-shadow: 0 4px 16px rgba(0, 0, 0, 0.2);
        }

        /* ── SECTION TITLES ─────────────────────────── */
        .section-label {
            font-size: 0.75rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.1em;
            color: var(--green-600);
        }

        .section-heading {
            font-size: clamp(1.4rem, 4vw, 1.75rem);
            font-weight: 800;
            color: var(--green-950);
            letter-spacing: -0.5px;
        }

        /* ── FOOTER ─────────────────────────────────── */
        .site-footer {
            background: var(--green-950);
            color: rgba(255, 255, 255, 0.6);
            padding: 2.5rem 0;
            margin-top: auto;
        }

        .site-footer .footer-brand {
            color: #fff;
            font-weight: 700;
            font-size: 1rem;
        }

        .site-footer a {
            color: rgba(255, 255, 255, 0.5);
            text-decoration: none;
            font-size: 0.85rem;
        }

        .site-footer a:hover {
            color: #fff;
        }

        /* ── TABLE RESPONSIVE OVERRIDE ──────────────── */
        .table-responsive {
            -webkit-overflow-scrolling: touch;
        }
    </style>
    @yield('styles')
</head>

<body>

    <nav class="site-nav">
        <div class="nav-top-bar">
            <a class="nav-brand" href="{{ route('beranda') }}">
                <img src="{{ asset('images/logoV2.png') }}" alt="Logo" class="rounded" style="width: 50px; height: 50px; object-fit: cover; flex-shrink: 0;">
                <div>
                    <span class="brand-name">Tani Mitra Utama</span>
                    <span class="brand-sub">Sewa &amp; Maintenance Alat Tani</span>
                </div>
            </a>

            <div class="nav-links ms-auto me-2">
                <a href="{{ route('beranda') }}" class="{{ request()->routeIs('beranda') ? 'active' : '' }}">
                    <i class="fa-solid fa-house me-1"></i> Beranda
                </a>
                <a href="{{ route('katalog.index') }}" class="{{ request()->routeIs('katalog.*') ? 'active' : '' }}">
                    <i class="fa-solid fa-tractor me-1"></i> Katalog Alat
                </a>
                {{-- PERBAIKAN: Hanya muncul jika yang login adalah Petani/Pelanggan (Role 2) --}}
                @if(auth()->check() && auth()->user()->role === 2)
                <a href="{{ route('pelanggan.penyewaan.index') }}" class="{{ request()->routeIs('pelanggan.penyewaan.*') ? 'active' : '' }}">
                    <i class="fa-solid fa-clock-rotate-left me-1"></i> Riwayat Sewa
                </a>
                @endif
            </div>

            <div class="nav-actions-desktop d-none d-md-flex align-items-center gap-2">
                {{-- PERBAIKAN UTAMA: Amankan pengecekan menu Dropdown User --}}
                @if(auth()->check() && auth()->user()->role === 2)
                <div class="dropdown">
                    <a href="#" class="nav-user-btn" data-bs-toggle="dropdown" aria-expanded="false">
                        <div class="nav-avatar" style="overflow: hidden; display: flex; align-items: center; justify-content: center;">
                            @if(auth()->check() && auth()->user()->foto)
                            <img src="{{ asset('storage/' . auth()->user()->foto) }}" alt="Avatar" style="width: 100%; height: 100%; object-fit: cover;">
                            @else
                            {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                            @endif
                        </div>
                        <span class="d-none d-lg-inline">{{ Str::limit(auth()->user()->name, 14) }}</span>
                        <i class="fa-solid fa-chevron-down" style="font-size:0.7rem; opacity:0.6;"></i>
                    </a>
                    <ul class="dropdown-menu dropdown-menu-end mt-2 border-0 shadow">
                        <li>
                            <h6 class="dropdown-header small">{{ auth()->user()->email }}</h6>
                        </li>
                        <li>
                            <hr class="dropdown-divider my-1">
                        </li>
                        <li>
                            <a class="dropdown-item" href="{{ route('pelanggan.profile.index') }}">
                                <i class="fa-solid fa-user me-2 text-muted"></i> Profil Saya
                            </a>
                        </li>
                        <li>
                            <hr class="dropdown-divider my-1">
                        </li>
                        <li>
                            <form action="{{ route('pelanggan.logout') }}" method="POST">
                                @csrf
                                <button type="submit" class="dropdown-item text-danger">
                                    <i class="fa-solid fa-right-from-bracket me-2"></i> Logout
                                </button>
                            </form>
                        </li>
                    </ul>
                </div>
                @else
                {{-- Jika belum login ATAU yang login adalah Admin (role 1), tampilkan tombol Masuk --}}
                <a href="{{ route('pelanggan.login') }}" class="btn-nav-primary">
                    <i class="fa-solid fa-right-to-bracket"></i> Masuk
                </a>
                @endif
            </div>

            <button class="nav-toggler" id="navToggler" aria-label="Menu">
                <i class="fa-solid fa-bars"></i>
            </button>
        </div>

        <div class="nav-mobile-menu" id="navMobileMenu">
            <a href="{{ route('beranda') }}" class="{{ request()->routeIs('beranda') ? 'active' : '' }}">
                <i class="fa-solid fa-house"></i> Beranda
            </a>
            <a href="{{ route('katalog.index') }}" class="{{ request()->routeIs('katalog.*') ? 'active' : '' }}">
                <i class="fa-solid fa-tractor"></i> Katalog Alat
            </a>
            {{-- PERBAIKAN MOBILE: Hanya muncul jika user login bertindak sebagai Petani --}}
            @if(auth()->check() && auth()->user()->role === 2)
            <a href="{{ route('pelanggan.penyewaan.index') }}" class="{{ request()->routeIs('pelanggan.penyewaan.*') ? 'active' : '' }}">
                <i class="fa-solid fa-clock-rotate-left"></i> Riwayat Sewa
            </a>
            @endif
            <div class="mobile-action-row">
                {{-- PERBAIKAN MOBILE DROPDOWN --}}
                @if(auth()->check() && auth()->user()->role === 2)
                <div class="d-flex align-items-center gap-2 mb-2 mt-1">
                    <div class="nav-avatar" style="overflow: hidden; display: flex; align-items: center; justify-content: center;">
                        @if(auth()->check() && auth()->user()->foto)
                        <img src="{{ asset('storage/' . auth()->user()->foto) }}" alt="Avatar" style="width: 100%; height: 100%; object-fit: cover;">
                        @else
                        {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                        @endif
                    </div>
                    <div style="color:#fff; font-size:0.85rem; font-weight:600;">{{ Str::limit(auth()->user()->name, 22) }}</div>
                </div>
                <a href="{{ route('pelanggan.profile.index') }}" style="width:100%; background:rgba(255,255,255,0.08); border:1px solid rgba(255,255,255,0.12); color:#fff; border-radius:8px; padding:0.55rem; font-size:0.85rem; font-weight:600; cursor:pointer; text-decoration:none; display:flex; align-items:center; justify-content:center; gap:8px;" class="mb-2">
                    <i class="fa-solid fa-user"></i> Profil Saya
                </a>
                <form action="{{ route('pelanggan.logout') }}" method="POST">
                    @csrf
                    <button type="submit" style="width:100%; background:rgba(239,68,68,0.15); border:1px solid rgba(239,68,68,0.3); color:#fca5a5; border-radius:8px; padding:0.55rem; font-size:0.85rem; font-weight:600; cursor:pointer;">
                        <i class="fa-solid fa-right-from-bracket me-2"></i> Logout
                    </button>
                </form>
                @else
                <a href="{{ route('pelanggan.login') }}" class="btn-nav-primary w-100 justify-content-center mt-1">
                    <i class="fa-solid fa-right-to-bracket"></i> Masuk
                </a>
                @endif
            </div>
        </div>
    </nav>

    @if(session('success'))
    <div class="container-fluid px-3 px-md-4 mt-3">
        <div class="alert alert-success alert-top alert-dismissible fade show d-flex align-items-center gap-2" role="alert">
            <i class="fa-solid fa-circle-check text-success flex-shrink-0"></i>
            <span>{{ session('success') }}</span>
            <button type="button" class="btn-close ms-auto" data-bs-dismiss="alert"></button>
        </div>
    </div>
    @endif
    @if(session('error'))
    <div class="container-fluid px-3 px-md-4 mt-3">
        <div class="alert alert-danger alert-top alert-dismissible fade show d-flex align-items-center gap-2" role="alert">
            <i class="fa-solid fa-circle-exclamation text-danger flex-shrink-0"></i>
            <span>{{ session('error') }}</span>
            <button type="button" class="btn-close ms-auto" data-bs-dismiss="alert"></button>
        </div>
    </div>
    @endif
    @if(session('warning'))
    <div class="container-fluid px-3 px-md-4 mt-3">
        <div class="alert alert-warning alert-top alert-dismissible fade show d-flex align-items-center gap-2" role="alert">
            <i class="fa-solid fa-triangle-exclamation text-warning flex-shrink-0"></i>
            <span>{{ session('warning') }}</span>
            <button type="button" class="btn-close ms-auto" data-bs-dismiss="alert"></button>
        </div>
    </div>
    @endif

    <main>
        @yield('content')
    </main>

    <footer class="site-footer">
        <div class="container">
            <div class="row g-4 align-items-start">
                <div class="col-12 col-md-4">
                    <div class="footer-brand mb-2">
                        <img src="{{ asset('images/logoV2.png') }}" alt="Logo" class="rounded me-2" style="width: 28px; height: 28px; object-fit: cover; display: inline-block; vertical-align: middle;">Tani Mitra Utama
                    </div>
                    <p class="small mb-0" style="opacity:0.6; line-height:1.7;">
                        Platform sewa alat pertanian terpercaya dengan sistem preventive maintenance berbasis Real Time. Alat selalu prima, panen selalu sukses.
                    </p>
                </div>
                <div class="col-6 col-md-2 offset-md-2">
                    <div class="fw-semibold mb-2" style="color: rgba(255,255,255,0.8); font-size:0.85rem;">Layanan</div>
                    <div class="d-flex flex-column gap-1">
                        <a href="{{ route('katalog.index') }}">Katalog Alat</a>
                        <a href="{{ route('pelanggan.login') }}">Sewa Alat</a>
                    </div>
                </div>
                <div class="col-6 col-md-2">
                    <div class="fw-semibold mb-2" style="color: rgba(255,255,255,0.8); font-size:0.85rem;">Akun</div>
                    <div class="d-flex flex-column gap-1">
                        <a href="{{ route('pelanggan.login') }}">Login Petani</a>
                        <a href="{{ route('admin.login') }}">Portal Admin</a>
                    </div>
                </div>
            </div>
            <hr style="border-color: rgba(255,255,255,0.1); margin: 2rem 0 1rem;">
            <div class="text-center small" style="opacity:0.45;">
                &copy; {{ date('Y') }} Tani Mitra Utama — Sistem Informasi Sewa &amp; Maintenance Alat Pertanian
            </div>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Mobile hamburger toggle
        const navToggler = document.getElementById('navToggler');
        const navMobileMenu = document.getElementById('navMobileMenu');
        navToggler?.addEventListener('click', () => {
            navMobileMenu.classList.toggle('open');
            const icon = navToggler.querySelector('i');
            icon.classList.toggle('fa-bars');
            icon.classList.toggle('fa-xmark');
        });
    </script>
    @stack('scripts')
    @yield('scripts')
</body>

</html>