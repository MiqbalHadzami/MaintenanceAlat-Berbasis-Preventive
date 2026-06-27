<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Portal Admin — Tani Mitra Utama</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        * {
            box-sizing: border-box;
        }

        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            min-height: 100vh;
            background:
                linear-gradient(135deg, rgba(5, 46, 22, 0.95) 0%, rgba(20, 83, 45, 0.9) 50%, rgba(21, 128, 61, 0.82) 100%),
                url('https://images.unsplash.com/photo-1625246333195-78d9c38ad449?w=1920&q=80') center/cover no-repeat;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 2rem 1rem;
            position: relative;
        }

        /* Floating decorations */
        .deco {
            position: fixed;
            color: rgba(255, 255, 255, 0.04);
            font-size: 6rem;
            animation: floatDeco 8s ease-in-out infinite;
            pointer-events: none;
        }

        .deco-1 {
            top: 10%;
            left: 5%;
            animation-delay: 0s;
        }

        .deco-2 {
            bottom: 15%;
            right: 8%;
            animation-delay: 3s;
            font-size: 4rem;
        }

        .deco-3 {
            top: 45%;
            right: 3%;
            animation-delay: 5s;
            font-size: 3.5rem;
        }

        .deco-4 {
            bottom: 30%;
            left: 4%;
            animation-delay: 1.5s;
            font-size: 3rem;
        }

        @keyframes floatDeco {

            0%,
            100% {
                transform: translateY(0) rotate(0deg);
            }

            50% {
                transform: translateY(-18px) rotate(6deg);
            }
        }

        /* Card */
        .admin-login-card {
            background: rgba(255, 255, 255, 0.97);
            backdrop-filter: blur(20px);
            border-radius: 20px;
            width: 100%;
            max-width: 420px;
            overflow: hidden;
            box-shadow: 0 24px 80px rgba(0, 0, 0, 0.4);
            position: relative;
            z-index: 1;
        }

        /* Card header */
        .card-top {
            background: linear-gradient(135deg, #052e16 0%, #166534 100%);
            padding: 2.25rem 2rem 1.75rem;
            text-align: center;
            position: relative;
        }

        .card-top .brand-icon {
            width: 60px;
            height: 60px;
            background: rgba(255, 255, 255, 0.12);
            border: 2px solid rgba(255, 255, 255, 0.2);
            border-radius: 16px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 1rem;
            font-size: 1.5rem;
            color: #4ade80;
        }

        .card-top h1 {
            font-size: 1.25rem;
            font-weight: 800;
            color: #fff;
            margin-bottom: 0.25rem;
            letter-spacing: -0.3px;
        }

        .card-top p {
            color: rgba(255, 255, 255, 0.6);
            font-size: 0.8rem;
            margin: 0;
        }

        /* Admin badge */
        .admin-badge {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            background: rgba(74, 222, 128, 0.18);
            border: 1px solid rgba(74, 222, 128, 0.35);
            color: #4ade80;
            padding: 0.2rem 0.65rem;
            border-radius: 99px;
            font-size: 0.7rem;
            font-weight: 700;
            margin-bottom: 0.75rem;
        }

        /* Card body */
        .card-body-custom {
            padding: 2.5rem 2rem 2rem;
        }

        .form-label {
            font-size: 0.82rem;
            font-weight: 700;
            color: #374151;
        }

        .form-control {
            border-radius: 10px;
            border: 1.5px solid #e5e7eb;
            padding: 0.65rem 0.9rem 0.65rem 2.5rem;
            font-size: 0.875rem;
            transition: all 0.15s;
        }

        .form-control:focus {
            border-color: #22c55e;
            box-shadow: 0 0 0 3px rgba(34, 197, 94, 0.15);
        }

        .input-wrap {
            position: relative;
        }

        .input-icon {
            position: absolute;
            left: 12px;
            top: 50%;
            transform: translateY(-50%);
            color: #9ca3af;
            font-size: 0.82rem;
        }

        .btn-admin-login {
            background: linear-gradient(135deg, #15803d, #16a34a);
            color: #fff;
            border: none;
            border-radius: 10px;
            padding: 0.75rem;
            font-weight: 700;
            font-size: 0.95rem;
            width: 100%;
            transition: all 0.2s;
            cursor: pointer;
            letter-spacing: 0.2px;
        }

        .btn-admin-login:hover {
            background: linear-gradient(135deg, #166534, #15803d);
            transform: translateY(-1px);
            box-shadow: 0 6px 20px rgba(21, 128, 61, 0.4);
        }

        .security-info {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 6px;
            color: #9ca3af;
            font-size: 0.75rem;
            margin-top: 1.5rem;
        }

        @media (max-width: 480px) {
            body {
                padding: 1rem 0.75rem;
                align-items: flex-start;
                padding-top: 1.5rem;
            }

            .admin-login-card {
                border-radius: 16px;
            }

            .card-top {
                padding: 1.75rem 1.25rem 1.5rem;
            }

            .card-body-custom {
                padding: 1.5rem 1.25rem 1.5rem;
            }

            .form-control {
                font-size: 1rem;
                padding: 0.7rem 0.85rem 0.7rem 2.4rem;
            }

            .btn-admin-login {
                padding: 0.85rem;
                font-size: 1rem;
            }
        }
    </style>
</head>

<body>

    {{-- Floating decorations --}}
    <i class="fa-solid fa-tractor deco deco-1"></i>
    <i class="fa-solid fa-seedling deco deco-2"></i>
    <i class="fa-solid fa-leaf deco deco-3"></i>
    <i class="fa-solid fa-wheat-awn deco deco-4"></i>

    <div class="admin-login-card">
        <div class="card-top">
            <div class="admin-badge">
                <i class="fa-solid fa-shield-halved" style="font-size:0.65rem;"></i> Akses Admin
            </div>
            <div class="brand-icon" style="overflow: hidden; padding: 0; display: flex; align-items: center; justify-content: center;">
                <img src="{{ asset('images/logoV2.png') }}" alt="Logo" style="width: 100%; height: 100%; object-fit: cover;">
            </div>
            <h1>Tani Mitra Utama Admin</h1>
            <p>Panel Manajemen Sewa &amp; Maintenance Alat Pertanian</p>
        </div>
        <div class="card-body-custom">
            @if(session('error'))
            <div class="alert py-2 small d-flex align-items-center gap-2 border-0 rounded-3 mb-4"
                style="background:#fef2f2; color:#dc2626;">
                <i class="fa-solid fa-circle-exclamation"></i> {{ session('error') }}
            </div>
            @endif
            @if(session('success'))
            <div class="alert py-2 small d-flex align-items-center gap-2 border-0 rounded-3 mb-4"
                style="background:#f0fdf4; color:#16a34a;">
                <i class="fa-solid fa-circle-check"></i> {{ session('success') }}
            </div>
            @endif

            <form action="{{ route('admin.login.submit') }}" method="POST">
                @csrf
                <div class="mb-3">
                    <label for="email" class="form-label">Email Admin</label>
                    <div class="input-wrap">
                        <i class="fa-solid fa-envelope input-icon"></i>
                        <input type="email"
                            class="form-control @error('email') is-invalid @enderror"
                            id="email" name="email"
                            value="{{ old('email') }}"
                            placeholder="admin@tanimitrautama.com"
                            required autofocus>
                    </div>
                    @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>

                <div class="mb-3">
                    <label for="password" class="form-label">Password</label>
                    <div class="input-wrap">
                        <i class="fa-solid fa-lock input-icon"></i>
                        <input type="password"
                            class="form-control @error('password') is-invalid @enderror"
                            id="password" name="password"
                            placeholder="••••••••" required>
                    </div>
                    @error('password')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>

                <div class="form-check mb-4">
                    <input type="checkbox" class="form-check-input" id="remember" name="remember">
                    <label class="form-check-label small" for="remember" style="color:#6b7280;">Ingat sesi ini</label>
                </div>

                <button type="submit" class="btn-admin-login">
                    <i class="fa-solid fa-right-to-bracket me-2"></i> Masuk sebagai Admin
                </button>
            </form>

            <div class="security-info">
                <i class="fa-solid fa-shield-halved" style="color:#22c55e;"></i>
                Akses terlindungi — hanya untuk administrator sistem
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>