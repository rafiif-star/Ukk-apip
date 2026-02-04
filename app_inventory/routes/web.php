<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\AlatController;
use App\Http\Controllers\KategoriController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\PeminjamanController;
use App\Http\Controllers\PengembalianController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\PetugasController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

// Dashboard - Role Based
Route::get('/dashboard', [AlatController::class, 'dashboard'])->middleware(['auth', 'verified'])->name('dashboard');

// Admin Dashboard
Route::get('/admin/dashboard', function() {
    return view('admin.dashboard');
})->middleware(['auth', 'admin'])->name('admin.dashboard');

// CRUD Alat
Route::resource('alat', AlatController::class)->middleware(['auth']);

// CRUD Kategori
Route::resource('kategori', KategoriController::class)->middleware(['auth']);

// CRUD User (Admin Only)
Route::resource('users', UserController::class)->middleware(['auth']);

// CRUD Peminjaman
Route::resource('peminjaman', PeminjamanController::class)->middleware(['auth']);
Route::post('/peminjaman/{peminjaman}/approve', [PeminjamanController::class, 'approve'])
    ->middleware(['auth'])
    ->name('peminjaman.approve');
Route::post('/peminjaman/{peminjaman}/reject', [PeminjamanController::class, 'reject'])
    ->middleware(['auth'])
    ->name('peminjaman.reject');

// CRUD Pengembalian
Route::resource('pengembalian', PengembalianController::class)->middleware(['auth']);

// Peminjam: Ajukan Pengembalian (request) - user-facing
Route::middleware(['auth'])->group(function () {
    Route::get('/my-pengembalian/create', [\App\Http\Controllers\MyPengembalianController::class, 'create'])->name('my.pengembalian.create');
    Route::post('/my-pengembalian', [\App\Http\Controllers\MyPengembalianController::class, 'store'])->name('my.pengembalian.store');
});

// Petugas Routes
Route::prefix('petugas')->middleware(['auth', 'petugas'])->group(function () {
    Route::get('/dashboard', [PetugasController::class, 'dashboard'])->name('petugas.dashboard');
    
    // Persetujuan Peminjaman
    Route::get('/persetujuan', [PetugasController::class, 'persetujuan_index'])->name('petugas.persetujuan.index');
    Route::get('/persetujuan/{peminjaman}', [PetugasController::class, 'persetujuan_show'])->name('petugas.persetujuan.show');
    Route::post('/persetujuan/{peminjaman}/approve', [PetugasController::class, 'persetujuan_approve'])->name('petugas.persetujuan.approve');
    Route::post('/persetujuan/{peminjaman}/reject', [PetugasController::class, 'persetujuan_reject'])->name('petugas.persetujuan.reject');
    
    // Pemantauan Pengembalian
    Route::get('/pengembalian', [PetugasController::class, 'pengembalian_index'])->name('petugas.pengembalian.index');
    Route::get('/pengembalian/{pengembalian}', [PetugasController::class, 'pengembalian_show'])->name('petugas.pengembalian.show');
    Route::post('/pengembalian/{pengembalian}/terima', [PetugasController::class, 'pengembalian_terima'])->name('petugas.pengembalian.terima');
    
    // Laporan
    Route::get('/laporan/peminjaman', [PetugasController::class, 'laporan_peminjaman'])->name('petugas.laporan.peminjaman');
    Route::get('/laporan/pengembalian', [PetugasController::class, 'laporan_pengembalian'])->name('petugas.laporan.pengembalian');
    Route::get('/laporan/statistik', [PetugasController::class, 'laporan_statistik'])->name('petugas.laporan.statistik');
});

// Reports and Activity Logs
Route::prefix('reports')->middleware(['auth'])->group(function () {
    Route::get('/aktifitas-log', [ReportController::class, 'aktifitasLog'])->middleware('admin')->name('reports.aktifitas');
    Route::get('/peminjaman', [ReportController::class, 'peminjamanReport'])->middleware('admin')->name('reports.peminjaman');
    Route::get('/pengembalian', [ReportController::class, 'pengembalianReport'])->middleware('admin')->name('reports.pengembalian');
    Route::post('/peminjaman/print', [ReportController::class, 'printPeminjamanReport'])->middleware('admin')->name('reports.peminjaman.print');
    Route::post('/pengembalian/print', [ReportController::class, 'printPengembalianReport'])->middleware('admin')->name('reports.pengembalian.print');
    Route::get('/my-loans', [ReportController::class, 'myLoans'])->name('reports.my-loans');
});

// Profile
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
