<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\RiceController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\PaymentController;
use App\Models\Rice;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    $rices = Rice::all();
    return view('dashboard', compact('rices'));
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Rice routes
    Route::resource('rice', RiceController::class);

    // Order routes
    Route::resource('order', OrderController::class);

    // Payment routes
    Route::resource('payment', PaymentController::class);
    Route::get('payment/create/{order}', [PaymentController::class, 'create'])->name('payment.create');
    Route::post('payment/{order}', [PaymentController::class, 'store'])->name('payment.store');
});

require __DIR__.'/auth.php';
