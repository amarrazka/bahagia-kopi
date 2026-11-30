<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\MenuController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\PublicController;
use App\Http\Controllers\PublicOrderController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

// ── Halaman Publik Bahagia Kopi ───────────────────────────────────────────────
Route::get('/', [PublicController::class, 'index'])->name('home');
Route::get('/order', [PublicOrderController::class, 'create'])->name('orders.public.create');
Route::post('/order', [PublicOrderController::class, 'store'])->name('orders.public.store');
Route::get('/order/{orderCode}', [PublicOrderController::class, 'show'])->name('orders.qris.show');
Route::post('/order/{orderCode}/confirm-payment', [PublicOrderController::class, 'confirmPayment'])->name('orders.qris.confirm');

// ── Autentikasi ───────────────────────────────────────────────────────────────
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.attempt');
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->name('register.store');
});

Route::post('/logout', [AuthController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');

// ── Panel Admin / Barista (Wajib Login) ──────────────────────────────────────
Route::prefix('admin')->name('admin.')->middleware('auth')->group(function () {

    // Dashboard — semua role bisa akses
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Pesanan — admin & worker bisa akses
    Route::middleware('role:admin,worker')->group(function () {
        Route::resource('orders', OrderController::class);
        Route::post('orders/{order}/verify-payment', [OrderController::class, 'verifyPayment'])
            ->name('orders.verify-payment');
    });

    // Menu, Kategori, Pelanggan — HANYA admin
    Route::middleware('role:admin')->group(function () {
        Route::resource('categories', CategoryController::class)->except(['show']);
        Route::resource('menus', MenuController::class)->except(['show']);
        Route::resource('customers', CustomerController::class)->except(['show']);
        Route::resource('users', UserController::class)->except(['show']);
    });
});
