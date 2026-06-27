@extends('layouts.app')

@section('title', 'Profil Saya')

@section('styles')
<style>
    .profile-card {
        background: #fff;
        border-radius: 16px;
        border: 1px solid var(--border);
        box-shadow: var(--card-shadow);
        transition: transform 0.2s, box-shadow 0.2s;
    }
    
    .profile-avatar-container {
        width: 130px;
        height: 130px;
        border-radius: 50%;
        background: var(--green-50);
        border: 3px solid var(--green-600);
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 3rem;
        font-weight: 800;
        color: var(--green-700);
        overflow: hidden;
        margin: 0 auto 1.5rem;
        position: relative;
        box-shadow: 0 4px 10px rgba(22, 101, 52, 0.15);
    }

    .profile-avatar-container img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }

    .upload-btn-wrapper {
        position: relative;
        overflow: hidden;
        display: inline-block;
        cursor: pointer;
    }

    .upload-btn-wrapper input[type=file] {
        font-size: 100px;
        position: absolute;
        left: 0;
        top: 0;
        opacity: 0;
        cursor: pointer;
    }

    .profile-section-title {
        font-size: 1.15rem;
        font-weight: 700;
        color: var(--green-950);
        border-bottom: 2px solid var(--green-100);
        padding-bottom: 0.5rem;
        margin-bottom: 1.5rem;
    }

    .btn-save-profile {
        background: var(--green-600);
        color: #fff;
        font-weight: 700;
        padding: 0.65rem 1.75rem;
        border-radius: 10px;
        border: none;
        transition: all 0.15s;
    }

    .btn-save-profile:hover {
        background: var(--green-700);
        transform: translateY(-1px);
        box-shadow: 0 4px 12px rgba(22, 101, 52, 0.25);
    }
</style>
@endsection

@section('content')
<div class="container py-5">
    <div class="row mb-4">
        <div class="col-12">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('beranda') }}" class="text-success text-decoration-none">Beranda</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Profil Saya</li>
                </ol>
            </nav>
            <h2 class="section-heading mb-1">Pengaturan Profil</h2>
            <p class="text-muted small">Kelola data diri dan foto profil Anda untuk kelancaran penyewaan alat</p>
        </div>
    </div>

    <form action="{{ route('pelanggan.profile.update') }}" method="POST" enctype="multipart/form-data" id="profileForm">
        @csrf
        @method('PUT')

        <div class="row g-4">
            {{-- Sisi Kiri: Foto Profil Card --}}
            <div class="col-lg-4">
                <div class="profile-card p-4 text-center">
                    <div class="profile-avatar-container" id="avatarPreviewContainer">
                        @if($user->foto)
                            <img src="{{ asset('storage/' . $user->foto) }}" alt="Foto Profil" id="avatarPreviewImg">
                        @else
                            <span id="avatarInitials">{{ strtoupper(substr($user->name, 0, 1)) }}</span>
                        @endif
                    </div>

                    <h5 class="fw-bold mb-1 text-dark">{{ $user->name }}</h5>
                    <span class="badge bg-success-subtle text-success border px-2.5 py-1 mb-4">Mitra Petani</span>

                    <div class="upload-btn-wrapper w-100">
                        <button type="button" class="btn btn-outline-custom w-100 justify-content-center">
                            <i class="fa-solid fa-camera"></i> Ubah Foto Profil
                        </button>
                        <input type="file" name="foto" id="fotoInput" accept="image/jpeg,image/png,image/jpg,image/webp">
                    </div>
                    <small class="text-muted d-block mt-2">Format: JPG, PNG, WEBP (Max. 2MB)</small>
                </div>
            </div>

            {{-- Sisi Kanan: Form Data Diri --}}
            <div class="col-lg-8">
                <div class="profile-card p-4">
                    <h4 class="profile-section-title">
                        <i class="fa-solid fa-id-card me-2 text-success"></i> Data Diri Mitra Petani
                    </h4>

                    @if(session('success'))
                    <div class="alert alert-success alert-dismissible fade show d-flex align-items-center gap-2 border-0 rounded-3 mb-4" style="background:#f0fdf4; color:#15803d;">
                        <i class="fa-solid fa-circle-check"></i>
                        <span>{{ session('success') }}</span>
                        <button type="button" class="btn-close ms-auto" data-bs-dismiss="alert"></button>
                    </div>
                    @endif

                    @if($errors->any())
                    <div class="alert alert-danger py-2 small border-0 rounded-3 mb-4" style="background:#fef2f2;">
                        <ul class="mb-0 ps-3">
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                    @endif

                    <div class="row g-3">
                        {{-- Nama Lengkap --}}
                        <div class="col-md-6">
                            <label for="name" class="form-label">Nama Lengkap</label>
                            <div class="input-icon-wrap">
                                <input type="text" class="form-control" id="name" name="name" value="{{ old('name', $user->name) }}" required>
                            </div>
                        </div>

                        {{-- Alamat Email --}}
                        <div class="col-md-6">
                            <label for="email" class="form-label">Alamat Email (Login Utama)</label>
                            <div class="input-icon-wrap">
                                <input type="email" class="form-control bg-light text-muted" id="email" value="{{ $user->email }}" disabled style="cursor: not-allowed;">
                            </div>
                        </div>

                        {{-- No Telepon --}}
                        <div class="col-md-6">
                            <label for="no_hp" class="form-label">No. Telepon / WhatsApp</label>
                            <div class="input-icon-wrap">
                                <input type="text" class="form-control" id="no_hp" name="no_hp" value="{{ old('no_hp', $user->no_hp) }}" placeholder="Contoh: 08123456789">
                            </div>
                        </div>

                        {{-- Alamat Rumah --}}
                        <div class="col-12">
                            <label for="alamat" class="form-label">Alamat Lengkap Tempat Tinggal</label>
                            <textarea class="form-control" id="alamat" name="alamat" rows="3" placeholder="Tulis alamat pengiriman alat tani lengkap Anda di sini">{{ old('alamat', $user->alamat) }}</textarea>
                        </div>
                    </div>

                    <div class="mt-4 pt-2 border-top text-end">
                        <button type="submit" class="btn-save-profile">
                            <i class="fa-solid fa-save me-1"></i> Simpan Perubahan
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </form>
</div>
@endsection

@section('scripts')
<script>
    // Live image preview logic
    document.getElementById('fotoInput').addEventListener('change', function(event) {
        const file = event.target.files[0];
        if (file) {
            // Check size limits
            if (file.size > 2 * 1024 * 1024) {
                alert('Ukuran file maksimal adalah 2MB.');
                this.value = '';
                return;
            }
            
            const reader = new FileReader();
            reader.onload = function(e) {
                const previewContainer = document.getElementById('avatarPreviewContainer');
                let img = document.getElementById('avatarPreviewImg');
                const initials = document.getElementById('avatarInitials');

                if (initials) {
                    initials.remove();
                }

                if (!img) {
                    img = document.createElement('img');
                    img.id = 'avatarPreviewImg';
                    previewContainer.appendChild(img);
                }

                img.src = e.target.result;
            }
            reader.readAsDataURL(file);
        }
    });
</script>
@endsection
