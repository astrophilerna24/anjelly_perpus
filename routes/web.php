<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\BukuController;
use App\Http\Controllers\UlasanController;

Route::get('/', [AuthController::class, 'showLogin']);
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::get('/register', [AuthController::class, 'showRegister']);
Route::post('/register', [AuthController::class, 'register']);

Route::middleware(['auth'])->group(function () {
    Route::get('/dashboard', [BukuController::class, 'dashboard'])->name('dashboard');
    Route::post('/logout', [AuthController::class, 'logout']);

    // Role Admin & Petugas
    Route::middleware(['role:administrator,petugas'])->group(function () {
        Route::get('/buku', [BukuController::class, 'index']);
        Route::post('/buku', [BukuController::class, 'store']);
        Route::get('/buku/{id}/edit', [BukuController::class, 'edit']);
        Route::put('/buku/{id}', [BukuController::class, 'update']);
        Route::delete('/buku/{id}', [BukuController::class, 'destroy']);
        Route::get('/laporan', [BukuController::class, 'laporan']);
    });

    // Role Admin Saja (Kelola Petugas)
    Route::middleware(['role:administrator'])->group(function () {
        Route::get('/admin/petugas', [AuthController::class, 'indexPetugas']);
        Route::post('/admin/petugas', [AuthController::class, 'storePetugas']);
        
        // --- TAMBAHAN ROUTE EDIT PETUGAS BIAR GAK 404 ---
        Route::get('/admin/petugas/{id}/edit', [AuthController::class, 'editPetugas']);
        Route::put('/admin/petugas/{id}', [AuthController::class, 'updatePetugas']);
        
        Route::delete('/admin/petugas/{id}', [AuthController::class, 'destroyPetugas']);
    });

    // Role Peminjam
    Route::middleware(['role:peminjam'])->group(function () {
        Route::get('/peminjaman', [BukuController::class, 'indexPeminjaman']); 
        Route::get('/pinjam/{id}', [BukuController::class, 'pinjam']); 
        Route::post('/proses-pinjam', [BukuController::class, 'prosesPinjam']); 
        Route::post('/ulasan', [UlasanController::class, 'store']);
    });

    Route::get('/koleksi/{id}', [BukuController::class, 'tambahKoleksi']);
    Route::get('/koleksi-saya', [BukuController::class, 'koleksiSaya']);
});