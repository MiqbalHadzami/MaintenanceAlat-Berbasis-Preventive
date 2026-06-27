<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Admin') — Tani Mitra Utama Panel</title>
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
            --sidebar-w: 256px;
            --topbar-h: 64px;
            --bg: #f1f5f9;
            --border: #e2e8f0;
            --text: #0f172a;
            --text-muted: #64748b;
        }

        * {
            box-sizing: border-box;
        }

        html,
        body {
            overflow-x: hidden;
            max-width: 100%;
        }

        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background: var(--bg);
            color: var(--text);
            min-height: 100vh;
            display: flex;
        }

        /* ══ SIDEBAR ════════════════════════════════════ */
        .sidebar {
            width: var(--sidebar-w);
            height: 100vh;
            background: var(--green-950);
            position: fixed;
            top: 0;
            left: 0;
            z-index: 1050;
            display: flex;
            flex-direction: column;
            transition: transform 0.3s ease;
            overflow-y: auto;
            overflow-x: hidden;
        }

        .sidebar::-webkit-scrollbar {
            width: 4px;
        }

        .sidebar::-webkit-scrollbar-track {
            background: transparent;
        }

        .sidebar::-webkit-scrollbar-thumb {
            background: rgba(255, 255, 255, 0.1);
            border-radius: 2px;
        }

        /* Brand */
        .sidebar-brand {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 1rem 1.25rem;
            border-bottom: 1px solid rgba(255, 255, 255, 0.07);
            flex-shrink: 0;
            gap: 10px;
        }

        .sidebar-brand-link {
            display: flex;
            align-items: center;
            gap: 10px;
            text-decoration: none;
            flex: 1;
            min-width: 0;
        }

        .sidebar-brand .s-name {
            font-size: 0.9rem;
            font-weight: 800;
            color: #fff;
            line-height: 1.2;
            white-space: nowrap;
        }

        .sidebar-brand .s-sub {
            font-size: 0.62rem;
            color: var(--green-400);
            font-weight: 500;
        }

        /* Tombol close sidebar untuk mobile */
        .sidebar-close-btn {
            background: rgba(255, 255, 255, 0.08);
            border: 1px solid rgba(255, 255, 255, 0.15);
            border-radius: 8px;
            width: 32px;
            height: 32px;
            display: none;
            align-items: center;
            justify-content: center;
            color: rgba(255, 255, 255, 0.75);
            cursor: pointer;
            font-size: 0.9rem;
            flex-shrink: 0;
            transition: all 0.15s;
        }

        .sidebar-close-btn:hover {
            background: rgba(255, 255, 255, 0.15);
            color: #fff;
        }

        /* Nav sections */
        .nav-section-label {
            font-size: 0.63rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.1em;
            color: rgba(255, 255, 255, 0.3);
            padding: 1.1rem 1.25rem 0.35rem;
        }

        .sidebar-nav-link {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 0.6rem 1.25rem;
            color: rgba(255, 255, 255, 0.65);
            text-decoration: none;
            font-size: 0.835rem;
            font-weight: 500;
            border-left: 3px solid transparent;
            transition: all 0.15s;
            position: relative;
        }

        .sidebar-nav-link i {
            width: 18px;
            text-align: center;
            font-size: 0.85rem;
            flex-shrink: 0;
        }

        .sidebar-nav-link:hover {
            color: #fff;
            background: rgba(255, 255, 255, 0.06);
            border-left-color: rgba(255, 255, 255, 0.3);
        }

        .sidebar-nav-link.active {
            color: #fff;
            background: rgba(34, 197, 94, 0.12);
            border-left-color: var(--green-400);
            font-weight: 700;
        }

        .sidebar-nav-link .nav-badge {
            margin-left: auto;
            background: var(--green-600);
            color: #fff;
            font-size: 0.62rem;
            font-weight: 700;
            padding: 1px 6px;
            border-radius: 99px;
        }

        /* ══ MAIN AREA ══════════════════════════════════ */
        .main-wrapper {
            margin-left: var(--sidebar-w);
            flex: 1;
            display: flex;
            flex-direction: column;
            min-height: 100vh;
        }

        /* Topbar */
        .topbar {
            height: var(--topbar-h);
            background: #fff;
            border-bottom: 1px solid var(--border);
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0 1.5rem;
            position: sticky;
            top: 0;
            z-index: 100;
            gap: 0.75rem;
        }

        .topbar-left {
            display: flex;
            align-items: center;
            gap: 0.75rem;
            flex: 1;
            min-width: 0;
        }

        .page-title {
            font-size: 0.95rem;
            font-weight: 700;
            color: var(--text);
            margin: 0;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        .page-subtitle {
            font-size: 0.72rem;
            color: var(--text-muted);
            margin: 0;
            white-space: nowrap;
        }

        .topbar-right {
            display: flex;
            align-items: center;
            gap: 0.75rem;
            flex-shrink: 0;
        }

        .online-badge {
            display: flex;
            align-items: center;
            gap: 5px;
            background: var(--green-50);
            border: 1px solid var(--green-100);
            color: var(--green-700);
            padding: 0.3rem 0.7rem;
            border-radius: 99px;
            font-size: 0.73rem;
            font-weight: 600;
            white-space: nowrap;
        }

        .online-dot {
            width: 7px;
            height: 7px;
            background: var(--green-500);
            border-radius: 50%;
            animation: pulse 2s infinite;
            flex-shrink: 0;
        }

        @keyframes pulse {

            0%,
            100% {
                opacity: 1;
            }

            50% {
                opacity: 0.4;
            }
        }

        .topbar-toggle {
            background: var(--bg);
            border: 1px solid var(--border);
            border-radius: 8px;
            padding: 0.4rem 0.55rem;
            color: var(--text-muted);
            cursor: pointer;
            display: none;
            flex-shrink: 0;
        }

        /* ══ ADMIN PROFILE DROPDOWN (TOPBAR) ═══════════ */
        .admin-profile-btn {
            display: flex;
            align-items: center;
            gap: 9px;
            background: var(--bg);
            border: 1px solid var(--border);
            border-radius: 99px;
            padding: 0.3rem 0.65rem 0.3rem 0.3rem;
            cursor: pointer;
            transition: all 0.2s;
            text-decoration: none;
        }

        .admin-profile-btn:hover {
            background: #e9f0f9;
            border-color: #c7d7ed;
        }

        .admin-avatar-topbar {
            width: 34px;
            height: 34px;
            background: linear-gradient(135deg, var(--green-600), var(--green-500));
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 0.82rem;
            font-weight: 700;
            color: #fff;
            flex-shrink: 0;
            box-shadow: 0 2px 6px rgba(22, 163, 74, 0.3);
        }

        .admin-profile-info {
            line-height: 1.25;
        }

        .admin-profile-name {
            font-size: 0.8rem;
            font-weight: 700;
            color: var(--text);
            max-width: 110px;
            overflow: hidden;
            text-overflow: ellipsis;
            white-space: nowrap;
        }

        .admin-profile-role {
            font-size: 0.65rem;
            color: var(--text-muted);
            font-weight: 500;
        }

        .admin-dropdown-menu {
            border-radius: 14px !important;
            border: 1px solid var(--border) !important;
            box-shadow: 0 12px 28px -5px rgba(0, 0, 0, 0.12), 0 6px 12px -4px rgba(0, 0, 0, 0.07) !important;
            padding: 0.5rem !important;
            min-width: 230px !important;
            z-index: 9999 !important;
        }

        .admin-dropdown-header {
            padding: 0.6rem 0.85rem 0.75rem;
            border-bottom: 1px solid var(--border);
            margin-bottom: 0.4rem;
        }

        .admin-dropdown-header .dh-name {
            font-size: 0.875rem;
            font-weight: 700;
            color: var(--text);
            margin-bottom: 1px;
        }

        .admin-dropdown-header .dh-role {
            font-size: 0.72rem;
            color: var(--text-muted);
        }

        .admin-dropdown-menu .dropdown-item {
            border-radius: 8px;
            padding: 0.55rem 0.85rem;
            font-size: 0.85rem;
            font-weight: 500;
            color: var(--text) !important;
            transition: all 0.15s;
            display: flex !important;
            align-items: center;
            gap: 10px;
            cursor: pointer;
            width: 100%;
            text-align: left;
            background: transparent;
            border: none;
        }

        .admin-dropdown-menu .dropdown-item i {
            width: 16px;
            text-align: center;
            flex-shrink: 0;
        }

        .admin-dropdown-menu .dropdown-item:hover {
            background: var(--green-50) !important;
            color: var(--green-700) !important;
        }

        .admin-dropdown-menu .dropdown-item.item-danger {
            color: #dc2626 !important;
        }

        .admin-dropdown-menu .dropdown-item.item-danger:hover {
            background: #fef2f2 !important;
            color: #b91c1c !important;
        }

        .topbar-divider {
            width: 1px;
            height: 28px;
            background: var(--border);
            flex-shrink: 0;
        }

        /* Content */
        .content-area {
            flex: 1;
            padding: 1.5rem;
        }

        /* KPI Cards */
        .kpi-card {
            background: #fff;
            border: 1px solid var(--border);
            border-radius: 14px;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.05);
            transition: all 0.2s;
        }

        .kpi-card:hover {
            box-shadow: 0 6px 24px rgba(0, 0, 0, 0.1);
            transform: translateY(-2px);
        }

        .kpi-icon {
            width: 46px;
            height: 46px;
            border-radius: 11px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.1rem;
        }

        /* Tables */
        .table th {
            font-size: 0.75rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            color: var(--text-muted);
            background: #f8fafc;
        }

        tr.row-critical {
            background: #fff5f5 !important;
        }

        tr.row-critical td {
            border-color: #fecaca;
        }

        /* Cards */
        .panel-card {
            background: #fff;
            border: 1px solid var(--border);
            border-radius: 14px;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.05);
        }

        .panel-card-header {
            padding: 1rem 1.25rem;
            border-bottom: 1px solid var(--border);
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .panel-card-title {
            font-size: 0.875rem;
            font-weight: 700;
            color: var(--text);
            margin: 0;
        }

        /* Overlay sidebar mobile */
        .sidebar-overlay {
            display: none;
            position: fixed;
            inset: 0;
            background: rgba(0, 0, 0, 0.55);
            z-index: 1045;
        }

        .sidebar-overlay.active {
            display: block;
        }

        /* ══ RESPONSIVE ══════════════════════════════════ */
        @media (max-width: 991px) {
            .sidebar {
                transform: translateX(-100%);
            }

            .sidebar.open {
                transform: translateX(0);
            }

            .sidebar-close-btn {
                display: flex;
            }

            .main-wrapper {
                margin-left: 0;
                min-width: 0;
                width: 100%;
            }

            .topbar-toggle {
                display: block;
            }

            .topbar {
                padding: 0 0.75rem;
                gap: 0.5rem;
            }

            .page-title {
                font-size: 0.82rem;
            }

            .page-subtitle {
                display: none;
            }

            .online-badge {
                display: none;
            }

            .topbar-divider {
                display: none;
            }

            /* Sembunyikan nama admin & chevron di semua layar mobile */
            .admin-profile-info,
            .topbar-chevron {
                display: none !important;
            }

            /* Tombol profil jadi kompak (hanya avatar) — tapi JANGAN overflow:hidden */
            .admin-profile-btn {
                padding: 4px !important;
                background: var(--bg) !important;
                border: 1px solid var(--border) !important;
                border-radius: 50% !important;
                gap: 0 !important;
            }

            .topbar-time {
                display: none !important;
            }
        }

        @media (max-width: 575px) {
            .content-area {
                padding: 0.85rem 0.65rem;
            }

            .kpi-card .card-body {
                padding: 0.75rem !important;
            }

            .table-responsive {
                font-size: 0.78rem;
            }

            .modal-dialog {
                margin: 0.5rem;
            }

            .topbar {
                height: 54px;
                padding: 0 0.65rem;
            }

            .topbar-toggle {
                padding: 0.3rem 0.45rem;
            }

            .page-title {
                font-size: 0.78rem;
            }

            .admin-avatar-topbar {
                width: 30px;
                height: 30px;
                font-size: 0.75rem;
            }
        }
    </style>
    @yield('styles')
</head>

<body>

    {{-- Sidebar Overlay --}}
    <div class="sidebar-overlay" id="sidebarOverlay"></div>

    {{-- ══ SIDEBAR ══════════════════════════════════════════ --}}
    <aside class="sidebar" id="adminSidebar">

        {{-- Brand + Close button --}}
        <div class="sidebar-brand">
            <a href="{{ route('admin.dashboard') }}" class="sidebar-brand-link">
                <img src="{{ asset('images/logoV2.png') }}" alt="Logo" class="rounded" style="width: 44px; height: 44px; object-fit: cover; flex-shrink: 0;">
                <div>
                    <div class="s-name">Tani Mitra Utama</div>
                    <div class="s-sub">Panel Admin</div>
                </div>
            </a>
            <button class="sidebar-close-btn" id="closeSidebarBtn" type="button" aria-label="Tutup sidebar">
                <i class="fa-solid fa-xmark"></i>
            </button>
        </div>

        <nav style="flex:1; padding-bottom: 1rem;">

            {{-- Monitoring --}}
            <div class="nav-section-label">Monitoring</div>
            <a href="{{ route('admin.dashboard') }}"
                class="sidebar-nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                <i class="fa-solid fa-gauge-high"></i> Beranda
            </a>
            <a href="{{ route('admin.monitoring') }}"
                class="sidebar-nav-link {{ request()->routeIs('admin.monitoring*') ? 'active' : '' }}">
                <i class="fa-solid fa-heart-pulse"></i> Pemantauan Real Time
            </a>

            {{-- Operasional --}}
            <div class="nav-section-label">Operasional</div>
            <a href="{{ route('admin.penyewaan.index') }}"
                class="sidebar-nav-link {{ request()->routeIs('admin.penyewaan*') ? 'active' : '' }}">
                <i class="fa-solid fa-calendar-check"></i> Pemesanan &amp; Persetujuan
            </a>
            <a href="{{ route('admin.pengembalian.create') }}"
                class="sidebar-nav-link {{ request()->routeIs('admin.pengembalian.create') ? 'active' : '' }}">
                <i class="fa-solid fa-clipboard-check"></i> Proses Pengembalian
            </a>
            <a href="{{ route('admin.pengembalian.index') }}"
                class="sidebar-nav-link {{ request()->routeIs('admin.pengembalian.index') ? 'active' : '' }}">
                <i class="fa-solid fa-list-check"></i> Hasil Inspeksi
            </a>
            <a href="{{ route('admin.pembayaran.index') }}"
                class="sidebar-nav-link {{ request()->routeIs('admin.pembayaran*') ? 'active' : '' }}">
                <i class="fa-solid fa-credit-card"></i> Pembayaran
            </a>

            {{-- Maintenance --}}
            <div class="nav-section-label">Maintenance &amp; Perbaikan</div>
            <a href="{{ route('admin.perawatan.index') }}"
                class="sidebar-nav-link {{ request()->routeIs('admin.perawatan*') ? 'active' : '' }}">
                <i class="fa-solid fa-wrench"></i> Jadwal Perawatan
            </a>
            <a href="{{ route('admin.laporan-kerusakan.index') }}"
                class="sidebar-nav-link {{ request()->routeIs('admin.laporan-kerusakan*') ? 'active' : '' }}">
                <i class="fa-solid fa-screwdriver-wrench"></i> Barang Rusak
            </a>
            <a href="{{ route('admin.alat.index') }}"
                class="sidebar-nav-link {{ request()->routeIs('admin.alat*') ? 'active' : '' }}">
                <i class="fa-solid fa-lock-open"></i> Kontrol Akses Alat
            </a>

            {{-- Master Data --}}
            <div class="nav-section-label">Master Data</div>
            <a href="{{ route('admin.master.alat.index') }}"
                class="sidebar-nav-link {{ request()->routeIs('admin.master.alat*') ? 'active' : '' }}">
                <i class="fa-solid fa-boxes-stacked"></i> Data Alat
            </a>
            <a href="{{ route('admin.kategori.index') }}"
                class="sidebar-nav-link {{ request()->routeIs('admin.kategori*') ? 'active' : '' }}">
                <i class="fa-solid fa-tags"></i> Kategori Alat
            </a>

            {{-- Laporan --}}
            <div class="nav-section-label">Laporan</div>
            <a href="{{ route('admin.users.index') }}"
                class="sidebar-nav-link {{ request()->routeIs('admin.users*') ? 'active' : '' }}">
                <i class="fa-solid fa-users"></i> Data Pengguna
            </a>
            <a href="{{ route('admin.laporan.index') }}"
                class="sidebar-nav-link {{ request()->routeIs('admin.laporan*') ? 'active' : '' }}">
                <i class="fa-solid fa-chart-line"></i> Laporan Sewa
            </a>

        </nav>

    </aside>

    {{-- ══ MAIN ══════════════════════════════════════════════ --}}
    <div class="main-wrapper">

        {{-- Topbar --}}
        <header class="topbar">
            {{-- Kiri: toggle + judul --}}
            <div class="topbar-left">
                <button class="topbar-toggle" id="sidebarToggle" aria-label="Buka sidebar">
                    <i class="fa-solid fa-bars"></i>
                </button>
                <div style="min-width:0;">
                    <div class="page-title">@yield('page_title', 'Dashboard')</div>
                    <div class="page-subtitle">@yield('page_subtitle', 'Panel Manajemen Tani Mitra Utama')</div>
                </div>
            </div>

            {{-- Kanan: badge, waktu, profil admin --}}
            <div class="topbar-right">
                {{-- Status Online --}}
                <div class="online-badge">
                    <div class="online-dot"></div> Sistem Online
                </div>

                {{-- Waktu (sembunyikan di layar sangat kecil) --}}
                <span class="topbar-time d-none d-md-block" style="font-size:0.78rem; color:var(--text-muted); font-weight:500; white-space:nowrap;">
                    {{ date('d M Y, H:i') }} WIB
                </span>

                <div class="topbar-divider d-none d-md-block"></div>

                {{-- Admin Profile Dropdown --}}
                <div class="dropdown">
                    <a href="#" class="admin-profile-btn" id="adminProfileDropdown"
                        data-bs-toggle="dropdown" aria-expanded="false" aria-label="Menu profil admin">
                        {{-- Avatar inisial --}}
                        <div class="admin-avatar-topbar">
                            {{ strtoupper(substr(auth()->user()->name ?? 'A', 0, 1)) }}
                        </div>
                        {{-- Nama + role: hanya tampil di desktop (≥992px) --}}
                        <div class="admin-profile-info d-none d-lg-block">
                            <div class="admin-profile-name">{{ Str::limit(auth()->user()->name ?? 'Admin', 16) }}</div>
                            <div class="admin-profile-role">Administrator</div>
                        </div>
                        <i class="fa-solid fa-chevron-down topbar-chevron d-none d-lg-block text-muted" style="font-size:0.65rem;"></i>
                    </a>

                    <ul class="dropdown-menu dropdown-menu-end admin-dropdown-menu" aria-labelledby="adminProfileDropdown">
                        {{-- Header info user --}}
                        <li>
                            <div class="admin-dropdown-header">
                                <div class="dh-name">{{ auth()->user()->name ?? 'Admin' }}</div>
                                <div class="dh-role">Administrator · {{ auth()->user()->email ?? '' }}</div>
                            </div>
                        </li>
                        <li>
                            <hr class="dropdown-divider my-1" style="border-color: var(--border);">
                        </li>
                        {{-- Logout --}}
                        <li>
                            <form action="{{ route('admin.logout') }}" method="POST" class="m-0 p-0">
                                @csrf
                                <button type="submit" class="dropdown-item item-danger">
                                    <i class="fa-solid fa-right-from-bracket"></i>
                                    <span>Keluar</span>
                                </button>
                            </form>
                        </li>
                    </ul>
                </div>
            </div>
        </header>

        {{-- Flash Messages --}}
        <div class="content-area" style="padding-bottom: 0; padding-top: 0; flex: none;">
            @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show d-flex align-items-center gap-2 mt-3 border-0 rounded-3"
                style="background:#f0fdf4; color:#15803d;">
                <i class="fa-solid fa-circle-check"></i>
                <span>{{ session('success') }}</span>
                <button type="button" class="btn-close ms-auto" data-bs-dismiss="alert"></button>
            </div>
            @endif
            @if(session('error'))
            <div class="alert alert-danger alert-dismissible fade show d-flex align-items-center gap-2 mt-3 border-0 rounded-3"
                style="background:#fef2f2; color:#dc2626;">
                <i class="fa-solid fa-circle-exclamation"></i>
                <span>{{ session('error') }}</span>
                <button type="button" class="btn-close ms-auto" data-bs-dismiss="alert"></button>
            </div>
            @endif
        </div>

        {{-- Page Content --}}
        <main class="content-area">
            @yield('admin_content')
        </main>

    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        const sidebar = document.getElementById('adminSidebar');
        const overlay = document.getElementById('sidebarOverlay');
        const toggle = document.getElementById('sidebarToggle');
        const closeBtn = document.getElementById('closeSidebarBtn');

        function openSidebar() {
            sidebar.classList.add('open');
            overlay.classList.add('active');
            document.body.style.overflow = 'hidden';
        }

        function closeSidebar() {
            sidebar.classList.remove('open');
            overlay.classList.remove('active');
            document.body.style.overflow = '';
        }

        toggle?.addEventListener('click', () => {
            sidebar.classList.contains('open') ? closeSidebar() : openSidebar();
        });

        overlay?.addEventListener('click', closeSidebar);
        closeBtn?.addEventListener('click', closeSidebar);

        // Tutup sidebar otomatis saat nav-link diklik (mobile/tablet)
        sidebar.querySelectorAll('.sidebar-nav-link').forEach(link => {
            link.addEventListener('click', () => {
                if (window.innerWidth <= 991) closeSidebar();
            });
        });
    </script>
    @yield('scripts')
    @stack('scripts')
</body>

</html>