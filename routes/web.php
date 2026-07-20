<?php

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

// CONTROLLER
use App\Http\Controllers\LandingController;
use App\Http\Controllers\KelasController;
use App\Http\Controllers\KategoriController;

// Siswa
use App\Http\Controllers\Siswa\DashboardController as SiswaDashboardController;
use App\Http\Controllers\Siswa\PendaftaranController as SiswaPendaftaranController;
use App\Http\Controllers\Siswa\PembayaranController as SiswaPembayaranController;
use App\Http\Controllers\Siswa\KategoriKelasController;
use App\Http\Controllers\Siswa\PendaftaranStatusController;
use App\Http\Controllers\ProfileController;

// Admin
use App\Http\Controllers\Admin\KonfirmasiPendaftaranController;
use App\Http\Controllers\Admin\PembayaranController as AdminPembayaranController;
use App\Http\Controllers\Admin\DataSiswaController;
use App\Http\Controllers\Admin\DataPembayaranController;
use App\Http\Controllers\Admin\LaporanSiswaController;
use App\Http\Controllers\Admin\LaporanPembayaranController;
use App\Http\Controllers\Admin\AdminDashboardController;
use App\Http\Controllers\Admin\AdminSearchController;




// ================= HALAMAN LANDING ==================
Route::get('/', [LandingController::class, 'index'])->name('landing');

// Auth bawaan Laravel UI
Auth::routes();


// ================= ROUTE YANG BUTUH LOGIN ============
Route::middleware(['auth'])->group(function () {

    // ================== ADMIN ========================
    Route::middleware('role:admin')
        ->prefix('admin')
        ->name('admin.')
        ->group(function () {

            Route::get('/dashboard', [AdminDashboardController::class, 'index'])
                ->name('dashboard');

            Route::get('/search', [AdminSearchController::class, 'index'])
                ->name('search');

            // KELAS
            Route::get('/kelas/generate-kode', [KelasController::class, 'generateKode'])
                ->name('kelas.generateKode');

            Route::resource('kelas', KelasController::class);
            Route::resource('kategori', KategoriController::class);

            // ===== KONFIRMASI PENDAFTARAN =====
            Route::get('/konfirmasi-pendaftaran', [KonfirmasiPendaftaranController::class, 'index'])
                ->name('konfirmasi-pendaftaran.index');

            Route::get('/konfirmasi-pendaftaran/{pendaftaran}', [KonfirmasiPendaftaranController::class, 'show'])
                ->name('konfirmasi-pendaftaran.show');

            Route::post('/konfirmasi-pendaftaran/{pendaftaran}/approve', [KonfirmasiPendaftaranController::class, 'approve'])
                ->name('konfirmasi-pendaftaran.approve');

            Route::post('/konfirmasi-pendaftaran/{pendaftaran}/reject', [KonfirmasiPendaftaranController::class, 'reject'])
                ->name('konfirmasi-pendaftaran.reject');


            // ===== VERIFIKASI PEMBAYARAN =====
            Route::get('/pembayaran', [AdminPembayaranController::class, 'index'])
                ->name('pembayaran.index');

            Route::get('/pembayaran/{pembayaran}', [AdminPembayaranController::class, 'show'])
                ->name('pembayaran.show');

            Route::post('/pembayaran/{pembayaran}/approve', [AdminPembayaranController::class, 'approve'])
                ->name('pembayaran.approve');

            Route::post('/pembayaran/{pembayaran}/reject', [AdminPembayaranController::class, 'reject'])
                ->name('pembayaran.reject');

            Route::post('/konfirmasi-pendaftaran/{pendaftaran}/jadwal', 
                    [KonfirmasiPendaftaranController::class, 'updateJadwal']
                )->name('konfirmasi-pendaftaran.updateJadwal');

            Route::get('/data-siswa', [DataSiswaController::class, 'index'])
                ->name('data-siswa.index');

            Route::get('/data-siswa/{siswa}', [DataSiswaController::class, 'show'])
                ->name('data-siswa.show');

            Route::patch('/data-siswa/{siswa}/status', [DataSiswaController::class, 'updateStatus'])
                ->name('data-siswa.updateStatus');

              // Data Pembayaran (otomatis terisi setelah disetujui)
            Route::get('/data-pembayaran', [DataPembayaranController::class, 'index'])
                ->name('data-pembayaran.index'); // untuk menu "Lihat data pembayaran"

            Route::get('/data-pembayaran/{pembayaran}', [DataPembayaranController::class, 'show'])
                ->name('data-pembayaran.show');

             // LAPORAN DATA SISWA
            Route::get('/laporan-data-siswa', [LaporanSiswaController::class, 'index'])
                ->name('laporan-siswa.index');

            Route::get('/laporan-data-siswa/pdf', [LaporanSiswaController::class, 'pdf'])
                ->name('laporan-siswa.pdf');

            Route::get('/laporan-pembayaran', [LaporanPembayaranController::class, 'index'])
                ->name('laporan-pembayaran.index');

            Route::get('/laporan-pembayaran/pdf', [LaporanPembayaranController::class, 'pdf'])
                ->name('laporan-pembayaran.pdf');

            Route::get('/admin/kelas/{id}', [\App\Http\Controllers\Admin\KelasController::class, 'show'])
                ->name('admin.kelas.show');
        });

    // ================== SISWA ========================
    Route::middleware('role:siswa')
        ->prefix('siswa')
        ->name('siswa.')
        ->group(function () {

            Route::get('/dashboard', [SiswaDashboardController::class, 'index'])
                ->name('dashboard');

            // FORM PENDAFTARAN
            Route::get('/pendaftaran', [SiswaPendaftaranController::class, 'create'])
                ->name('pendaftaran.create');

            Route::post('/pendaftaran', [SiswaPendaftaranController::class, 'store'])
                ->name('pendaftaran.store');

            // FORM PEMBAYARAN (PAKAI ID PENDAFTARAN)
            Route::get('/pembayaran/create', [SiswaPembayaranController::class, 'create'])
                ->name('pembayaran.create');

            Route::post('/pembayaran', [SiswaPembayaranController::class, 'store'])
                ->name('pembayaran.store');     // -> siswa.pembayaran.store

            // KATEGORI KELAS UNTUK SISWA
            Route::get('/kategori-kelas', [KategoriKelasController::class, 'index'])
                ->name('kategori.index');


            Route::get('/status', [PendaftaranStatusController::class, 'index'])
                ->name('status')
                ->middleware(['auth']);

            Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
            Route::put('/profile', [ProfileController::class, 'update'])->name('profile.update');
        });

    // route bawaan /home
    Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');
});
