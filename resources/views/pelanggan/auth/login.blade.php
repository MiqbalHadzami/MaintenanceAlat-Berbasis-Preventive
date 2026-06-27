<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Masuk — Tani Mitra Utama</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        :root {
            --green-950: #052e16;
            --green-800: #166534;
            --green-700: #15803d;
            --green-600: #16a34a;
            --green-500: #22c55e;
            --green-400: #4ade80;
            --green-50: #f0fdf4;
        }

        * {
            box-sizing: border-box;
        }

        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            margin: 0;
            min-height: 100vh;
            display: grid;
            grid-template-columns: 1fr 1fr;
        }

        /* ── Sisi Kiri: Ilustrasi ─── */
        .left-panel {
            background:
                linear-gradient(160deg, rgba(5, 46, 22, 0.94) 0%, rgba(20, 83, 45, 0.88) 50%, rgba(21, 128, 61, 0.82) 100%),
                url('https://images.unsplash.com/photo-1625246333195-78d9c38ad449?w=1280&q=85') center/cover no-repeat;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            padding: 2.5rem;
            position: relative;
            overflow: hidden;
        }

        .left-panel::after {
            content: '';
            position: absolute;
            width: 320px;
            height: 320px;
            border-radius: 50%;
            background: rgba(74, 222, 128, 0.06);
            bottom: -80px;
            right: -80px;
        }

        .left-brand {
            display: flex;
            align-items: center;
            gap: 12px;
            text-decoration: none;
        }

        .left-brand .b-icon {
            width: 42px;
            height: 42px;
            background: var(--green-600);
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.1rem;
            color: #fff;
        }

        .left-brand .b-name {
            font-size: 1.2rem;
            font-weight: 800;
            color: #fff;
        }

        .left-brand .b-sub {
            font-size: 0.7rem;
            color: var(--green-400);
            display: block;
        }

        .left-content {
            flex: 1;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }

        .left-title {
            font-size: 2rem;
            font-weight: 800;
            color: #fff;
            letter-spacing: -0.5px;
            line-height: 1.25;
            margin-bottom: 1rem;
        }

        .left-title span {
            color: var(--green-400);
        }

        .left-sub {
            color: rgba(255, 255, 255, 0.65);
            font-size: 0.9rem;
            line-height: 1.7;
            margin-bottom: 2rem;
        }

        .feature-list {
            list-style: none;
            padding: 0;
            margin: 0;
        }

        .feature-list li {
            display: flex;
            align-items: center;
            gap: 10px;
            color: rgba(255, 255, 255, 0.78);
            font-size: 0.85rem;
            margin-bottom: 0.6rem;
        }

        .feature-list li i {
            width: 22px;
            height: 22px;
            background: rgba(74, 222, 128, 0.2);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--green-400);
            font-size: 0.65rem;
            flex-shrink: 0;
        }

        /* ── Sisi Kanan: Form ─── */
        .right-panel {
            background: #fff;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            padding: 3rem 2.5rem;
            overflow-y: auto;
        }

        .form-box {
            width: 100%;
            max-width: 400px;
        }

        .form-title {
            font-size: 1.5rem;
            font-weight: 800;
            color: #111827;
            letter-spacing: -0.5px;
            margin-bottom: 0.35rem;
        }

        .form-sub {
            color: #6b7280;
            font-size: 0.875rem;
            margin-bottom: 2rem;
        }

        .form-label {
            font-size: 0.82rem;
            font-weight: 700;
            color: #374151;
            margin-bottom: 0.4rem;
        }

        .form-control {
            border-radius: 10px;
            border: 1.5px solid #e5e7eb;
            padding: 0.65rem 0.9rem;
            font-size: 0.9rem;
            transition: border-color 0.15s, box-shadow 0.15s;
        }

        .form-control:focus {
            border-color: var(--green-500);
            box-shadow: 0 0 0 3px rgba(34, 197, 94, 0.15);
            outline: none;
        }

        .input-icon-wrap {
            position: relative;
        }

        .input-icon {
            position: absolute;
            left: 12px;
            top: 50%;
            transform: translateY(-50%);
            color: #9ca3af;
            font-size: 0.85rem;
        }

        .input-icon-wrap .form-control {
            padding-left: 2.25rem;
        }

        .btn-login {
            background: var(--green-600);
            color: #fff;
            border: none;
            border-radius: 10px;
            padding: 0.75rem;
            font-weight: 700;
            font-size: 0.95rem;
            width: 100%;
            transition: all 0.15s;
            cursor: pointer;
        }

        .btn-login:hover {
            background: var(--green-700);
            transform: translateY(-1px);
        }

        .btn-google {
            background: #fff;
            border: 1.5px solid #e5e7eb;
            border-radius: 10px;
            padding: 0.7rem;
            font-weight: 600;
            font-size: 0.875rem;
            color: #374151;
            width: 100%;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            transition: all 0.15s;
            text-decoration: none;
            cursor: pointer;
        }

        .btn-google:hover {
            background: #f9fafb;
            border-color: #d1d5db;
            color: #111827;
        }

        .btn-google img {
            flex-shrink: 0;
        }

        .divider {
            display: flex;
            align-items: center;
            gap: 0.75rem;
            color: #d1d5db;
            font-size: 0.78rem;
            font-weight: 600;
            margin: 1.25rem 0;
        }

        .divider::before,
        .divider::after {
            content: '';
            flex: 1;
            height: 1px;
            background: #f3f4f6;
        }

        .demo-info {
            background: var(--green-50);
            border: 1px solid #bbf7d0;
            border-radius: 10px;
            padding: 0.75rem 1rem;
            font-size: 0.8rem;
            color: var(--green-800);
            margin-top: 1.5rem;
        }

        @media (max-width: 767px) {
            body {
                grid-template-columns: 1fr;
            }

            .left-panel {
                display: none;
            }

            .right-panel {
                padding: 2rem 1rem;
                min-height: 100vh;
                background:
                    linear-gradient(135deg, rgba(5, 46, 22, 0.95) 0%, rgba(20, 83, 45, 0.9) 50%, rgba(21, 128, 61, 0.82) 100%),
                    url('https://images.unsplash.com/photo-1625246333195-78d9c38ad449?w=1920&q=80') center/cover no-repeat;
                justify-content: center;
                align-items: center;
                display: flex;
            }

            .form-box {
                background: rgba(255, 255, 255, 0.97);
                backdrop-filter: blur(20px);
                border-radius: 16px;
                border: 1px solid rgba(255, 255, 255, 0.25);
                padding: 2.25rem 1.5rem;
                box-shadow: 0 20px 50px rgba(0, 0, 0, 0.3);
                width: 100%;
                max-width: 440px;
            }

            .form-control {
                font-size: 1rem;
                padding: 0.75rem 0.9rem 0.75rem 2.5rem;
            }

            .btn-login {
                padding: 0.85rem;
                font-size: 1rem;
            }

            .btn-google {
                padding: 0.8rem;
                font-size: 0.9rem;
            }
        }
    </style>
</head>

<body>

    {{-- ── Kiri: Ilustrasi & Branding ─── --}}
    <div class="left-panel">
        <a href="{{ route('beranda') }}" class="left-brand">
            <img src="{{ asset('images/logoV2.png') }}" alt="Logo" class="rounded" style="width: 90px; height: 90px; object-fit: cover;">
            <div>
                <span class="b-name">Tani Mitra Utama</span>
                <span class="b-sub">Sewa &amp; Maintenance Alat Tani</span>
            </div>
        </a>

        <div class="left-content" style="padding: 2rem 0;">
            <h2 class="left-title">
                Sewa Alat Tani<br>
                <span>Lebih Mudah &amp;</span><br>Transparan
            </h2>
            <p class="left-sub">
                Masuk ke akun Anda untuk mengakses katalog alat pertanian lengkap dan ajukan sewa dengan beberapa clicks saja.
            </p>
            <ul class="feature-list">
                <li><i class="fa-solid fa-check"></i> Katalog unit alat pertanian</li>
                <li><i class="fa-solid fa-check"></i> Pantau kesehatan mesin real time</li>
                <li><i class="fa-solid fa-check"></i> Pengiriman ke lahan &amp; ongkir otomatis</li>
                <li><i class="fa-solid fa-check"></i> Pembayaran online via Midtrans</li>
            </ul>
        </div>

        <div style="color: rgba(255,255,255,0.3); font-size:0.75rem;">
            &copy; {{ date('Y') }} Tani Mitra Utama — Sistem Sewa Alat Pertanian
        </div>
    </div>

    {{-- ── Kanan: Form Login ─── --}}
    <div class="right-panel">
        <div class="form-box">
            {{-- Brand Logo (Hanya muncul di mobile) --}}
            <div class="d-flex d-md-none align-items-center gap-2 mb-4 justify-content-center">
                <img src="{{ asset('images/logoV2.png') }}" alt="Logo" class="rounded" style="width: 80px; height: 80px; object-fit: cover;">
                <div>
                    <span class="b-name" style="font-weight: 800; color: var(--green-950); font-size: 1.1rem; line-height: 1.2; display: block;">Tani Mitra Utama</span>
                    <span class="b-sub" style="font-size: 0.65rem; color: var(--green-600); font-weight: 600; display: block;">Sewa &amp; Maintenance Alat Tani</span>
                </div>
            </div>

            <div class="form-title">Selamat Datang 👋</div>
            <p class="form-sub">Masuk ke akun petani Anda untuk mulai menyewa alat</p>

            {{-- Flash Messages --}}
            @if(session('error'))
            <div class="alert alert-danger py-2 small d-flex align-items-center gap-2 border-0 rounded-3 mb-3" style="background:#fef2f2;">
                <i class="fa-solid fa-circle-exclamation text-danger"></i>
                {{ session('error') }}
            </div>
            @endif
            @if(session('success'))
            <div class="alert alert-success py-2 small d-flex align-items-center gap-2 border-0 rounded-3 mb-3" style="background:#f0fdf4;">
                <i class="fa-solid fa-circle-check text-success"></i>
                {{ session('success') }}
            </div>
            @endif

            {{-- Google OAuth --}}
            <!--<a href="{{ route('pelanggan.auth.google') }}" class="btn-google">
                <img src="https://www.google.com/favicon.ico" width="18" height="18" alt="Google">
                Lanjutkan dengan Google
            </a> 

            <div class="divider">atau masuk dengan email</div> -->

            {{-- Form Email --}}
            <form action="{{ route('pelanggan.login.submit') }}" method="POST">
                @csrf
                <div class="mb-3">
                    <label for="email" class="form-label">Alamat Email</label>
                    <div class="input-icon-wrap">
                        <i class="fa-solid fa-envelope input-icon"></i>
                        <input type="email" class="form-control @error('email') is-invalid @enderror"
                            id="email" name="email" value="{{ old('email') }}"
                            placeholder="nama@email.com" required autofocus>
                    </div>
                    @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>

                <div class="mb-3">
                    <label for="password" class="form-label">Password</label>
                    <div class="input-icon-wrap">
                        <i class="fa-solid fa-lock input-icon"></i>
                        <input type="password" class="form-control @error('password') is-invalid @enderror"
                            id="password" name="password" placeholder="••••••••" required>
                    </div>
                    @error('password')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>

                <div class="d-flex align-items-center justify-content-between mb-4">
                    <div class="form-check mb-0">
                        <input type="checkbox" class="form-check-input" id="remember" name="remember">
                        <label class="form-check-label small" for="remember" style="color:#6b7280;">Ingat saya</label>
                    </div>
                </div>

                <button type="submit" class="btn-login">
                    <i class="fa-solid fa-right-to-bracket me-2"></i> Masuk ke Akun
                </button>

                <div class="text-center mt-3 small">
                    <span class="text-muted">Belum memiliki akun?</span>
                    <a href="{{ route('pelanggan.register') }}" class="text-success fw-bold ms-1" style="text-decoration:none;">Daftar Sekarang</a>
                </div>
            </form>

            <div class="text-center mt-4">
                <a href="{{ route('beranda') }}" style="color:#9ca3af; font-size:0.82rem; text-decoration:none;">
                    <i class="fa-solid fa-arrow-left me-1"></i> Kembali ke Beranda
                </a>
            </div>

            {{-- Demo credentials --}}
            <div class="demo-info">
                <i class="fa-solid fa-circle-info me-1"></i>
                <strong>Demo:</strong> petani@gmail.com / <strong>petani123</strong>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>