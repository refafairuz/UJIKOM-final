<?php

use GuzzleHttp\Middleware;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PelangganController;
use App\Http\Controllers\ProdukController;
use App\Http\Controllers\PenjualanController;
use App\Http\Controllers\DetailPenjualanController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\LoginController;

Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
Route::post('/login', [LoginController::class, 'login'])->name('login.submit');
Route::post('/logout', [LoginController::class, 'logout'])->name('logout');


Route::group(['middleware' => 'auth'], function () {
    Route::get('/', [DashboardController::class, 'index'])->name('home.dashboard');

    Route::resource('pelanggan', PelangganController::class)->except(['show']);

    Route::resource('produk', ProdukController::class)->except(['show']);

    Route::get('/penjualan', [PenjualanController::class, 'index'])->name('penjualan.index');

    Route::get('/penjualan/create', [PenjualanController::class,'create'])->name('penjualan.create');

    Route::post('/penjualan/store',[PenjualanController::class,'store'])->name('penjualan.store');

    Route::delete('/penjualan/{id}/destroy', [PenjualanController::class,'destroy'])->name('penjualan.destroy');

    Route::get('/penjualan/{id}/detail', [DetailPenjualanController::class, 'detail'])->name('penjualan.detail');

    Route::get('/penjualan/{id}/cetak', [DetailPenjualanController::class, 'cetak'])->name('penjualan.cetak');

    Route::post('/penjualan/{id}/bayar',[PenjualanController::class,'bayar'])->name('penjualan.bayar');
});
