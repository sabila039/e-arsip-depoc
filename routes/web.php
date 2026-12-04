<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ArsipController;
use App\Http\Controllers\KlasifikasiController;
use App\Http\Controllers\LokasiPenyimpananController;
use App\Http\Controllers\LaporanController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\NotifikasiController;

// Redirect Otomatis
Route::get('/', function () {
    if (Auth::check()) {
        $role = Auth::user()->role;
        if ($role === 'admin') return redirect()->route('admin.dashboard');
        if ($role === 'pimpinan') return redirect()->route('pimpinan.dashboard');
        if ($role === 'pengguna') return redirect()->route('pengguna.dashboard');
    }
    return redirect()->route('login');
});

// Autentikasi
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout')->middleware('auth');

// ==========================================
// RUTE SEMUA ROLE (Admin, Pimpinan, Pegawai)
// ==========================================
Route::middleware(['auth'])->group(function () {
    // Notifikasi
    Route::post('/notifikasi/{id}/read', [NotifikasiController::class, 'markAsRead'])->name('notifikasi.read');
    Route::post('/notifikasi/mark-all', [NotifikasiController::class, 'markAllRead'])->name('notifikasi.markAll');
    
    // Detail Arsip
    Route::get('/detail-arsip/{id}', [ArsipController::class, 'show'])->name('arsip.show')->whereNumber('id');
});

// ==========================================
// RUTE KHUSUS ADMIN
// ==========================================
Route::middleware(['auth', 'role:admin'])->group(function () { 
    Route::get('/admin/dashboard', [DashboardController::class, 'index'])->name('admin.dashboard');
    
    // Arsip (CRUD Penuh)
    Route::get('/admin/arsip', [ArsipController::class, 'index'])->name('admin.arsip');
    Route::get('/admin/pencarian', [ArsipController::class, 'search'])->name('admin.pencarian');
    Route::get('/admin/arsip/create', [ArsipController::class, 'create'])->name('admin.arsip.create');
    Route::post('/admin/arsip', [ArsipController::class, 'store'])->name('admin.arsip.store');
    Route::get('/admin/arsip/{id}/edit', [ArsipController::class, 'edit'])->name('admin.arsip.edit')->whereNumber('id');
    Route::put('/admin/arsip/{id}', [ArsipController::class, 'update'])->name('admin.arsip.update')->whereNumber('id');
    Route::delete('/admin/arsip/{id}', [ArsipController::class, 'destroy'])->name('admin.arsip.destroy')->whereNumber('id');
    
    // Verifikasi
    Route::post('/admin/arsip/{id}/verifikasi', [ArsipController::class, 'verifikasi'])->name('admin.arsip.verifikasi');

    // Import/Export/PDF
    Route::get('/admin/import-export', [ArsipController::class, 'importExportPage'])->name('admin.import_export');
    Route::get('/admin/arsip/export', [ArsipController::class, 'export_excel'])->name('admin.arsip.export');
    Route::post('/admin/arsip/import', [ArsipController::class, 'import_excel'])->name('admin.arsip.import');
    Route::get('/admin/arsip/cetak-pdf', [ArsipController::class, 'cetak_pdf'])->name('admin.arsip.cetak_pdf');

    // Master Data (Klasifikasi & Lokasi)
    Route::get('/admin/klasifikasi', [KlasifikasiController::class, 'index'])->name('admin.klasifikasi');
    Route::post('/admin/klasifikasi', [KlasifikasiController::class, 'store'])->name('admin.klasifikasi.store');
    Route::put('/admin/klasifikasi/{id}', [KlasifikasiController::class, 'update'])->name('admin.klasifikasi.update');
    Route::delete('/admin/klasifikasi/{id}', [KlasifikasiController::class, 'destroy'])->name('admin.klasifikasi.destroy');

    Route::get('/admin/lokasi', [LokasiPenyimpananController::class, 'index'])->name('admin.lokasi');
    Route::post('/admin/lokasi', [LokasiPenyimpananController::class, 'store'])->name('admin.lokasi.store');
    Route::put('/admin/lokasi/{id}', [LokasiPenyimpananController::class, 'update'])->name('admin.lokasi.update');
    Route::delete('/admin/lokasi/{id}', [LokasiPenyimpananController::class, 'destroy'])->name('admin.lokasi.destroy');

    // Laporan & User
    Route::get('/admin/laporan', [LaporanController::class, 'index'])->name('admin.laporan');
    Route::get('/admin/laporan/cetak', [LaporanController::class, 'cetak'])->name('admin.laporan.cetak');
    Route::get('/admin/users', [UserController::class, 'index'])->name('admin.users');
});

// ==========================================
// RUTE KHUSUS PIMPINAN
// ==========================================
Route::middleware(['auth', 'role:pimpinan'])->group(function () { 
    Route::get('/pimpinan/dashboard', [DashboardController::class, 'pimpinan'])->name('pimpinan.dashboard');
    Route::get('/pimpinan/arsip', [ArsipController::class, 'index'])->name('pimpinan.arsip');
    Route::get('/pimpinan/laporan', [LaporanController::class, 'index'])->name('pimpinan.laporan');
    Route::get('/pimpinan/laporan/cetak', [LaporanController::class, 'cetak'])->name('pimpinan.laporan.cetak');
    Route::get('/pimpinan/statistik', [DashboardController::class, 'statistik'])->name('pimpinan.statistik');
});

// ==========================================
// RUTE KHUSUS PENGGUNA (PEGAWAI)
// ==========================================
Route::middleware(['auth', 'role:pengguna'])->group(function () { 
    Route::get('/pengguna/dashboard', [DashboardController::class, 'pengguna'])->name('pengguna.dashboard');
    Route::get('/pengguna/arsip', [ArsipController::class, 'index'])->name('pengguna.arsip');
    Route::get('/pengguna/pencarian', [ArsipController::class, 'search'])->name('pengguna.pencarian');
    Route::get('/pengguna/arsip/create', [ArsipController::class, 'create'])->name('pengguna.arsip.create');
    Route::post('/pengguna/arsip', [ArsipController::class, 'store'])->name('pengguna.arsip.store');
});