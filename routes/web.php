<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Gateways\PayPalPaymentController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

## Paypal
Route::get('/paypal', [PayPalPaymentController::class, 'index'])->name('gateways.paypal.index');
Route::get('/paypal/checkout', [PayPalPaymentController::class, 'createTransaction'])->name('paypal.checkout');
Route::get('/paypal/success', [PayPalPaymentController::class, 'successTransaction'])->name('paypal.success');
Route::get('/paypal/cancel', [PayPalPaymentController::class, 'cancelTransaction'])->name('paypal.cancel');

require __DIR__.'/auth.php';
