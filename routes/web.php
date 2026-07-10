<?php

use App\Http\Controllers\Admin\EventController;
use App\Http\Controllers\Admin\TransactionManagementController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\MidtransWebhookController;
use App\Http\Controllers\User\CartController;
use App\Http\Controllers\User\TransactionController;
use Illuminate\Support\Facades\Route;

// 1. Rute Utama (Home)
Route::get('/', [HomeController::class, 'index'])->name('home');

// 2. Rute Detail Event (Publik)
Route::get('/event/{id}', [HomeController::class, 'show'])->name('event.show');

// 3. Endpoint Webhook Midtrans (Ditaruh secara publik agar server Midtrans bisa mengakses)
Route::post('/midtrans/callback', [MidtransWebhookController::class, 'handle']);

// Auth Routes (Hanya untuk yang belum login / Guest)
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
    
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);
});

// Logout (Harus login terlebih dahulu)
Route::post('/logout', [AuthController::class, 'logout'])->name('logout')->middleware('auth');

// Area khusus Admin
Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    // SUDAH DIUBAH: Mengarah ke view konten admin.dashboard
    Route::get('/dashboard', function () {
        return view('admin.dashboard'); 
    })->name('dashboard');
    
    // Rute CRUD Event
    Route::resource('events', EventController::class);

    // Rute untuk admin melihat semua transaksi masuk
    Route::get('/transactions', [TransactionManagementController::class, 'index'])->name('transactions.index');
});

// Area khusus User (Pembeli)
Route::middleware(['auth', 'role:user'])->prefix('user')->name('user.')->group(function () {
    // Tampilkan Dashboard & Cart
    Route::get('/dashboard', [TransactionController::class, 'dashboard'])->name('dashboard');
    
    // Rute Submit Keranjang dari Halaman Detail
    Route::post('/cart/add/{id}', [CartController::class, 'store'])->name('cart.store');

    // Rute Proses Checkout (Ke Midtrans)
    Route::post('/checkout', [TransactionController::class, 'checkout'])->name('checkout');

    // Tambahkan rute untuk melihat E-Tiket di sini
    Route::get('/ticket/{id}', [TransactionController::class, 'showTicket'])->name('ticket.show');
});