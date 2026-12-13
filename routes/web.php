<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\MenuController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\ServerController;
use App\Http\Middleware\AdminAuth;
use Illuminate\Support\Facades\Route;

Route::get('/', [MenuController::class, 'home'])->name('home');
Route::get('/menu', [MenuController::class, 'index'])->name('menu');

Route::get('/keranjang', [CartController::class, 'index'])->name('cart.index');
Route::post('/keranjang/tambah/{menu}', [CartController::class, 'add'])->name('cart.add');
Route::post('/keranjang/ubah/{menu}', [CartController::class, 'update'])->name('cart.update');
Route::post('/keranjang/hapus/{menu}', [CartController::class, 'remove'])->name('cart.remove');

Route::post('/pesan', [OrderController::class, 'store'])->name('order.store');
Route::get('/pesanan/{order}', [OrderController::class, 'show'])->name('order.show');

Route::get('/admin/login', [AdminController::class, 'loginForm'])->name('admin.login');
Route::post('/admin/login', [AdminController::class, 'login'])->name('admin.login.post');
Route::middleware(AdminAuth::class)->group(function () {
    Route::get('/admin', [AdminController::class, 'orders'])->name('admin.orders');
    Route::post('/admin/pesanan/{order}/status', [AdminController::class, 'updateStatus'])->name('admin.status');
    Route::post('/admin/logout', [AdminController::class, 'logout'])->name('admin.logout');
});

// Untuk pengujian cloud
Route::get('/health', [ServerController::class, 'health'])->name('health');
Route::get('/server-info', [ServerController::class, 'info'])->name('server.info');
