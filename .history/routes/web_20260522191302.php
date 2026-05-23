<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\HomeController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\PaymentGatewayController;
use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\ItemController;

Route::get('/', [HomeController::class, 'index'])->name('home');

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';

Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', function () {
        return view('admin.dashboard');
    })->name('dashboard');
    
    Route::get('/payment-gateways', [PaymentGatewayController::class, 'index'])->name('payment-gateways.index');
    Route::get('/payment-gateways/create', [PaymentGatewayController::class, 'create'])->name('payment-gateways.create');
    Route::post('/payment-gateways', [PaymentGatewayController::class, 'store'])->name('payment-gateways.store');
    Route::get('/payment-gateways/{payment_gateway}/edit', [PaymentGatewayController::class, 'edit'])->name('payment-gateways.edit');
    Route::put('/payment-gateways/{payment_gateway}', [PaymentGatewayController::class, 'update'])->name('payment-gateways.update');
    Route::delete('/payment-gateways/{payment_gateway}', [PaymentGatewayController::class, 'destroy'])->name('payment-gateways.destroy');
    Route::patch('/payment-gateways/{payment_gateway}/toggle-active', [PaymentGatewayController::class, 'toggleActive'])->name('payment-gateways.toggle-active');
    Route::resource('categories', CategoryController::class);
    Route::resource('items', ItemController::class);
});