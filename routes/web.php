<?php

use App\Http\Controllers\BarangController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\KategoriController;
use App\Http\Controllers\LaporanController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\PermintaanController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\SupplierController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return auth()->check()
        ? redirect()->route('dashboard')
        : redirect()->route('login');
});

Route::get('/dashboard', DashboardController::class)
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    Route::middleware('role:admin')->group(function () {
        Route::resource('kategoris', KategoriController::class)->except('show');
        Route::resource('suppliers', SupplierController::class)->except('show');
        Route::resource('barangs', BarangController::class)->except(['index', 'show']);
    });

    Route::resource('barangs', BarangController::class)->only(['index', 'show']);

    Route::middleware('role:admin,staff')->group(function () {
        Route::get('/permintaans-trash', [PermintaanController::class, 'trash'])->name('permintaans.trash');
        Route::patch('/permintaans/{id}/restore', [PermintaanController::class, 'restore'])->name('permintaans.restore');
        Route::delete('/permintaans/{id}/force-delete', [PermintaanController::class, 'forceDelete'])->name('permintaans.force-delete');
    });

    Route::resource('permintaans', PermintaanController::class)->only(['index', 'create', 'store', 'show', 'update', 'destroy']);
    Route::patch('/permintaans/{permintaan}/status', [PermintaanController::class, 'updateStatus'])->name('permintaans.status');
    Route::get('/permintaans/{permintaan}/berkas', [PermintaanController::class, 'downloadBerkas'])->name('permintaans.berkas');
    Route::get('/permintaans/{permintaan}/berkas/preview', [PermintaanController::class, 'previewBerkas'])->name('permintaans.berkas.preview');
    Route::get('/notifications', NotificationController::class)->name('notifications.index');

    Route::middleware('role:admin,manajer')->group(function () {
        Route::get('/laporan', [LaporanController::class, 'index'])->name('laporan.index');
        Route::get('/laporan/pdf', [LaporanController::class, 'exportPdf'])->name('laporan.pdf');
    });
});

require __DIR__.'/auth.php';
