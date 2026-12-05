<?php

use App\Http\Controllers\AssignPenghuniController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\KamarController;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\PembayaranController;
use App\Http\Controllers\PenghuniController;
use Illuminate\Support\Facades\Route;

Route::redirect('/', '/login');

Route::middleware('guest')->group(function () {
    Route::get('/login', [LoginController::class, 'show'])->name('login');
    Route::post('/login', [LoginController::class, 'authenticate']);
});

Route::middleware('auth')->group(function () {
    // admin dan pemilik
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::resource('pembayaran', PembayaranController::class)->only(['index']);
    Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

    // khusus admin
    Route::middleware('role:admin')->group(function () {
        Route::patch('kamar/{kamar}/toggle', [KamarController::class, 'toggle'])->name('kamar.toggle');
        Route::patch('pembayaran/{pembayaran}/bayar', [PembayaranController::class, 'bayar'])->name('pembayaran.bayar');

        Route::resource('kamar', KamarController::class)->except(['show', 'destroy']);
        Route::resource('penghuni', PenghuniController::class)->only(['index', 'create', 'store']);
        Route::resource('assignPenghuni', AssignPenghuniController::class)
            ->parameters(['assignPenghuni' => 'assignPenghuni'])
            ->only(['edit', 'update']);
    });
});
