<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\AuthController as AdminAuthController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\PengembalianController;
use App\Http\Controllers\Admin\PerawatanController;
use App\Http\Controllers\Admin\AlatController;
use App\Http\Controllers\Admin\KategoriAlatController;
use App\Http\Controllers\Admin\MasterAlatController;
use App\Http\Controllers\Admin\PembayaranController;
use App\Http\Controllers\Admin\ReportController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Admin\LaporanKerusakanController;
use App\Http\Controllers\Admin\PenyewaanController as AdminPenyewaanController;
use App\Http\Controllers\Pelanggan\BerandaController;
use App\Http\Controllers\Pelanggan\AuthController as PelangganAuthController;
use App\Http\Controllers\Pelanggan\KatalogController;
use App\Http\Controllers\Pelanggan\PenyewaanController as PelangganPenyewaanController;
use App\Http\Controllers\MidtransController;

/*
|--------------------------------------------------------------------------
| Web Routes - Tani Mitra Utama
|--------------------------------------------------------------------------
*/

// Beranda & Katalog (Akses Publik / Tanpa Login)
Route::get('/', [BerandaController::class, 'index'])->name('beranda');
Route::get('/katalog', [KatalogController::class, 'index'])->name('katalog.index');
Route::get('/katalog/{id}', [KatalogController::class, 'show'])->name('katalog.show');


// ============================================================
// ROUTE PELANGGAN / PETANI
// ============================================================

// Pelanggan Auth (Hanya jika BELUM login di guard web/pelanggan)
Route::prefix('pelanggan')->name('pelanggan.')->middleware('guest:web')->group(function () {
    Route::get('/login', [PelangganAuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [PelangganAuthController::class, 'login'])->name('login.submit');
    Route::get('/register', [PelangganAuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [PelangganAuthController::class, 'register'])->name('register.submit');

    // Google OAuth
    Route::get('/auth/google', [PelangganAuthController::class, 'redirectGoogle'])->name('auth.google');
    Route::get('/auth/google/callback', [PelangganAuthController::class, 'callbackGoogle'])->name('auth.google.callback');
});

// Pelanggan Protected (Harus Login via Guard WEB & Memiliki Role Pelanggan)
Route::prefix('pelanggan')->name('pelanggan.')->middleware(['auth:web', 'pelanggan'])->group(function () {
    Route::post('/logout', [PelangganAuthController::class, 'logout'])->name('logout');
    Route::get('/penyewaan', [PelangganPenyewaanController::class, 'index'])->name('penyewaan.index');
    Route::get('/penyewaan/buat/{id_alat}', [PelangganPenyewaanController::class, 'create'])->name('penyewaan.create');
    Route::post('/penyewaan', [PelangganPenyewaanController::class, 'store'])->name('penyewaan.store');

    // Profile
    Route::get('/profil', [App\Http\Controllers\Pelanggan\ProfileController::class, 'index'])->name('profile.index');
    Route::put('/profil', [App\Http\Controllers\Pelanggan\ProfileController::class, 'update'])->name('profile.update');

    // Midtrans: Halaman Pembayaran
    Route::get('/penyewaan/{id_penyewaan}/bayar', [MidtransController::class, 'bayar'])->name('penyewaan.bayar');
});


// ============================================================
// ROUTE ADMIN BACKEND
// ============================================================

// Admin Auth (Hanya jika BELUM login di guard admin)
Route::prefix('admin')->name('admin.')->middleware('guest:admin')->group(function () {
    Route::get('/login', [AdminAuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AdminAuthController::class, 'login'])->name('login.submit');
});

// Admin Protected (Harus Login via Guard ADMIN & Memiliki Role Admin)
Route::prefix('admin')->name('admin.')->middleware(['auth:admin', 'admin'])->group(function () {
    Route::post('/logout', [AdminAuthController::class, 'logout'])->name('logout');

    // Dashboard & Monitoring IoT
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/monitoring', [DashboardController::class, 'monitoring'])->name('monitoring');
    Route::get('/monitoring/data', [DashboardController::class, 'monitoringData'])->name('monitoring.data');

    // Pengembalian & Denda
    Route::get('/pengembalian', [PengembalianController::class, 'index'])->name('pengembalian.index');
    Route::get('/pengembalian/create', [PengembalianController::class, 'create'])->name('pengembalian.create');
    Route::post('/pengembalian/store', [PengembalianController::class, 'store'])->name('pengembalian.store');
    Route::post('/pengembalian/{id_pengembalian}/bayar-denda', [PengembalianController::class, 'bayarDenda'])->name('pengembalian.bayar-denda');

    // Perawatan Alat (Preventive Maintenance)
    Route::get('/perawatan', [PerawatanController::class, 'index'])->name('perawatan.index');
    Route::post('/perawatan/{id_perawatan}/selesai', [PerawatanController::class, 'selesaiPerawatan'])->name('perawatan.selesai');

    // Kontrol Kunci Alat (IoT Lock/Unlock)
    Route::get('/alat/kontrol', [AlatController::class, 'index'])->name('alat.index');
    Route::post('/alat/{id_alat}/lock', [AlatController::class, 'lock'])->name('alat.lock');
    Route::post('/alat/{id_alat}/unlock', [AlatController::class, 'unlock'])->name('alat.unlock');
    Route::post('/alat/{id_alat}/kirim-bengkel', [AlatController::class, 'kirimKeBengkel'])->name('alat.kirim-bengkel');

    // Management Sewa (Sisi Admin)
    Route::get('/penyewaan', [AdminPenyewaanController::class, 'index'])->name('penyewaan.index');
    Route::post('/penyewaan/{id_penyewaan}/approve', [AdminPenyewaanController::class, 'approve'])->name('penyewaan.approve');
    Route::post('/penyewaan/{id_penyewaan}/reject', [AdminPenyewaanController::class, 'reject'])->name('penyewaan.reject');
    Route::post('/penyewaan/{id_penyewaan}/ambil', [AdminPenyewaanController::class, 'ambil'])->name('penyewaan.ambil');
    Route::post('/penyewaan/{id_penyewaan}/selesai', [AdminPenyewaanController::class, 'selesaiSewa'])->name('penyewaan.selesai');

    // Verifikasi Pembayaran Manual
    Route::get('/pembayaran', [PembayaranController::class, 'index'])->name('pembayaran.index');
    Route::put('/pembayaran/{id_pembayaran}', [PembayaranController::class, 'update'])->name('pembayaran.update');

    // Manajemen Pengguna (Users)
    Route::resource('users', UserController::class)->except(['show', 'create', 'store']);

    // Laporan Global (Report)
    Route::get('/laporan', [ReportController::class, 'index'])->name('laporan.index');

    // Master Data Kategori & Alat
    Route::resource('kategori', KategoriAlatController::class)
        ->except(['show'])
        ->parameters(['kategori' => 'kategori']);

    Route::resource('master/alat', MasterAlatController::class)
        ->except(['show'])
        ->names('master.alat')
        ->parameters(['alat' => 'master_alat']);

    // Laporan Kerusakan Alat oleh Tim Lapangan
    Route::get('/laporan-kerusakan', [LaporanKerusakanController::class, 'index'])->name('laporan-kerusakan.index');
    Route::get('/laporan-kerusakan/buat', [LaporanKerusakanController::class, 'create'])->name('laporan-kerusakan.create');
    Route::post('/laporan-kerusakan', [LaporanKerusakanController::class, 'store'])->name('laporan-kerusakan.store');
    Route::patch('/laporan-kerusakan/{id_laporan}/status', [LaporanKerusakanController::class, 'updateStatus'])->name('laporan-kerusakan.update-status');
});


// ============================================================
// WEBHOOK MIDTRANS (Akses Publik Eksternal - Tanpa CSRF)
// ============================================================
Route::post('/webhook/midtrans', [MidtransController::class, 'callback'])
    ->name('midtrans.callback');
