<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\BarangController;
use App\Http\Controllers\PelangganController;
use App\Http\Controllers\PenjualanController;
use App\Http\Controllers\DetailPenjualanController;

// Halaman Umum (Sebelum Login)
Route::get('/', function () {
    return view('welcome'); // Ganti dengan halaman depan jika ada
})->name('home');

// ==== LOGIN & LOGOUT ====
Route::get('/login', [LoginController::class, 'showLogin'])->name('login'); // Halaman login
Route::post('/login', [LoginController::class, 'actionLogin'])->name('actionLogin'); // Proses login
Route::post('/logout', [LoginController::class, 'actionLogout'])->name('logout'); // Proses logout

// ==== HALAMAN UTAMA (SETELAH LOGIN) ====
Route::middleware('auth')->group(function () {
    // Dashboard hanya bisa diakses setelah login
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard.index');

    // User Routes
    Route::get('/user', [UserController::class, 'index'])->name('user.index');
    Route::get('/user/create', [UserController::class, 'create'])->name('user.create');
    Route::post('/user', [UserController::class, 'store'])->name('user.store');
    Route::get('/user/{id}/edit', [UserController::class, 'edit'])->name('user.edit');
    Route::put('/user/{id}', [UserController::class, 'update'])->name('user.update');
    Route::delete('/user/{id}', [UserController::class, 'destroy'])->name('user.destroy');

    // Barang Routes
    Route::get('/barang', [BarangController::class, 'index'])->name('barang.index');
    Route::get('/barang/create', [BarangController::class, 'create'])->name('barang.create');
    Route::post('/barang/store', [BarangController::class, 'store'])->name('barang.store');
    Route::get('/barang/edit/{id}', [BarangController::class, 'edit'])->name('barang.edit');
    Route::put('/barang/update/{id}', [BarangController::class, 'update'])->name('barang.update');
    Route::delete('/barang/destroy/{id}', [BarangController::class, 'destroy'])->name('barang.destroy');


    // Pelanggan Routes
    Route::get('/pelanggan', [PelangganController::class, 'index'])->name('pelanggan.index');
    Route::get('/pelanggan/tambah', [PelangganController::class, 'create'])->name('pelanggan.create');
    Route::post('/pelanggan/simpan', [PelangganController::class, 'store'])->name('pelanggan.store');
    Route::get('/pelanggan/edit/{id}', [PelangganController::class, 'edit'])->name('pelanggan.edit');
    Route::put('/pelanggan/update/{id}', [PelangganController::class, 'update'])->name('pelanggan.update');
    Route::delete('/pelanggan/destroy/{id}', [PelangganController::class, 'destroy'])->name('pelanggan.destroy');

    // Penjualan Routes
    Route::get('/penjualan', [PenjualanController::class, 'index'])->name('penjualan.index');
    Route::get('/penjualan/tambah', [PenjualanController::class, 'create'])->name('penjualan.create');
    Route::post('/penjualan/simpan', [PenjualanController::class, 'store'])->name('penjualan.store');
    Route::get('/penjualan/edit/{id}', [PenjualanController::class, 'edit'])->name('penjualan.edit');
    Route::put('/penjualan/update/{id}', [PenjualanController::class, 'update'])->name('penjualan.update');
    Route::delete('/penjualan/destroy/{id}', [PenjualanController::class, 'destroy'])->name('penjualan.destroy');

    // Detail Penjualan Routes
    Route::get('/detail_penjualan', [DetailPenjualanController::class, 'index'])->name('detail_penjualan.index');
    Route::get('/detail_penjualan/tambah', [DetailPenjualanController::class, 'create'])->name('detail_penjualan.create');
    Route::post('/detail_penjualan/simpan', [DetailPenjualanController::class, 'store'])->name('detail_penjualan.store');
    Route::get('/detail_penjualan/edit/{id}', [DetailPenjualanController::class, 'edit'])->name('detail_penjualan.edit');
    Route::put('/detail_penjualan/update/{id}', [DetailPenjualanController::class, 'update'])->name('detail_penjualan.update');
    Route::delete('/detail_penjualan/destroy/{id}', [DetailPenjualanController::class, 'destroy'])->name('detail_penjualan.destroy');
});
