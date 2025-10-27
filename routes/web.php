<?php

use Illuminate\Support\Facades\Route;

// ==============================
// ✅ USER SIDE CONTROLLERS
// ==============================
use App\Http\Controllers\User\GameShopController;
use App\Http\Controllers\User\OrderCheckoutController;
use App\Http\Controllers\User\PaymentProofController;

// ==============================
// ✅ ADMIN SIDE CONTROLLERS
// ==============================
use App\Http\Controllers\GameController;
use App\Http\Controllers\RankController;
use App\Http\Controllers\PackageController;
use App\Http\Controllers\OrderController as AdminOrderController;
use App\Http\Controllers\PaymentProofController as AdminPaymentProofController;


// ==============================
// ✅ USER SIDE
// ==============================

// Halaman utama user (Landing Page)
Route::get('/', function () {
    return view('admin.index');
})->name('home');

// Pilih game
Route::get('/games', [GameShopController::class, 'index'])->name('games.list');

// Pilih paket berdasarkan game
Route::get('/games/{game}/packages', [GameShopController::class, 'packages'])->name('games.packages');

// Checkout
Route::get('/order/{package}', [OrderCheckoutController::class, 'create'])->name('order.create');
Route::post('/order/{package}', [OrderCheckoutController::class, 'store'])->name('order.store');

// Upload bukti pembayaran (User)
Route::post('/order/{order}/payment-proof', [PaymentProofController::class, 'store'])->name('order.payment.store');


// ==============================
// ✅ ADMIN SIDE
// ==============================
Route::prefix('admin')->name('admin.')->group(function () {

    // Dashboard Admin
    Route::get('/', function () {
        return view('admin.dashboard');
    })->name('dashboard');

    // CRUD Game
    Route::resource('games', GameController::class);

    // CRUD Rank
    Route::resource('ranks', RankController::class);

    // CRUD Package
    Route::resource('packages', PackageController::class);

    // CRUD Orders (Admin Only — no create/store/edit on admin side)
    Route::resource('orders', AdminOrderController::class)->except(['create', 'store', 'edit']);

    // Verifikasi Bukti Pembayaran (Admin)
    Route::post('/payment/{paymentProof}/verify', [AdminPaymentProofController::class, 'verify'])->name('payment.verify');
});
