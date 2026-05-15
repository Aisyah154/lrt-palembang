<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\LrtController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    if (auth()->check()) {
        return auth()->user()->role == 'owner' 
            ? redirect('/owner/dashboard') 
            : redirect('/kasir/penjualan');
    }
    return redirect('/login');
});

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
    Route::get('/register', [AuthController::class, 'showRegister']);
    Route::post('/register', [AuthController::class, 'register']);
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    Route::prefix('kasir')->group(function () {
        Route::get('/penjualan', [LrtController::class, 'indexPenjualan']);
        Route::post('/transaksi', [LrtController::class, 'storeTransaksi']);
        Route::post('/cetak-preview', [LrtController::class, 'cetakPreview'])->name('tiket.cetakPreview');
        Route::get('/riwayat', [LrtController::class, 'riwayat'])->name('riwayat.index');
        
        // Routes Cetak Baru
        Route::post('/cetak-massal', [LrtController::class, 'cetakPdfMassal'])->name('tiket.cetakMassal');
        Route::get('/cetak-tiket/{id}', [LrtController::class, 'cetakSatuTiket'])->name('tiket.cetakSatu');
        
        Route::get('/tiket/edit/{id}', [LrtController::class, 'editTiket'])->name('tiket.edit');
        Route::put('/tiket/update/{id}', [LrtController::class, 'updateTiket'])->name('tiket.update');
        Route::delete('/tiket/delete/{id}', [LrtController::class, 'destroyTiket'])->name('tiket.destroy');
        Route::get('/export-excel', [LrtController::class, 'exportExcel'])->name('tiket.excel');
    });

    Route::prefix('owner')->group(function () {
        Route::get('/dashboard', [LrtController::class, 'dashboardOwner']);
        Route::get('/laporan', [LrtController::class, 'laporanOwner']);
    });
});
