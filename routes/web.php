<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\StockController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;

Route::get('/', function () {
    return view('landing');
})->name('landing');

Route::middleware('guest')->group(function () {
    Route::get('login', [AuthController::class, 'showLoginForm'])->name('login');
    Route::post('login', [AuthController::class, 'login'])->name('login.post');
    Route::post('api/login', [AuthController::class, 'loginApi'])->name('login.api');
    Route::get('register', [AuthController::class, 'showRegisterForm'])->name('register');
    Route::post('register', [AuthController::class, 'register'])->name('register.post');

    // Password reset
    Route::get('password/forgot', [AuthController::class, 'showForgotForm'])->name('password.request');
    Route::post('password/email', [AuthController::class, 'sendResetLink'])->name('password.email');
    Route::get('password/reset/{token}', [AuthController::class, 'showResetForm'])->name('password.reset');
    Route::post('password/reset', [AuthController::class, 'resetPassword'])->name('password.update');
});

Route::post('logout', [AuthController::class, 'logout'])->name('logout')->middleware('auth');

Route::middleware(['auth'])->group(function () {
    Route::get('dashboard', [DashboardController::class, 'index'])->name('dashboard');

    Route::resource('products', ProductController::class)->except(['show']);
    Route::get('products/{product}', [ProductController::class, 'show'])->name('products.show');
    Route::get('products/{product}/label-qr', [ProductController::class, 'labelQr'])->name('products.label_qr');

    Route::resource('users', \App\Http\Controllers\UserController::class)->except(['show']);

    // Stock
    Route::get('stock', [StockController::class, 'index'])->name('stock.index');
    Route::get('stock/in', [StockController::class, 'createIn'])->name('stock.in');
    Route::post('stock/in', [StockController::class, 'storeIn'])->name('stock.in.store');
    Route::get('stock/out', [StockController::class, 'createOut'])->name('stock.out');
    Route::post('stock/out', [StockController::class, 'storeOut'])->name('stock.out.store');
    Route::get('stock/movement/{id}/edit', [StockController::class, 'editMovement'])->name('stock.movement.edit');
    Route::put('stock/movement/{id}', [StockController::class, 'updateMovement'])->name('stock.movement.update');
    Route::get('stock/movement/{id}/print', [StockController::class, 'printMovement'])->name('stock.movement.print');
    Route::delete('stock/movement/{id}', [StockController::class, 'destroyMovement'])->name('stock.movement.destroy');

    // Reports
    Route::get('reports/stock-summary', [ReportController::class, 'stockSummary'])->name('reports.stock_summary');
    Route::get('reports/movements', [ReportController::class, 'movements'])->name('reports.movements');
});
