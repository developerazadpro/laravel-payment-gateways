<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\SslCommerzPaymentController;


Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// SSL commerce
Route::get('/', [SslCommerzPaymentController::class, 'checkout'])->name('checkout');
Route::post('/pay', [SslCommerzPaymentController::class, 'pay'])->name('pay');
Route::post('/success', [SslCommerzPaymentController::class, 'success'])->name('success');
Route::post('/fail', [SslCommerzPaymentController::class, 'fail']);
Route::post('/cancel', [SslCommerzPaymentController::class, 'cancel'])->name('cancel');

require __DIR__.'/auth.php';
