<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\AuthController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\TransactionController;

Route::get('/', function () {
    return redirect()->route('login');
});

Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

Route::middleware(['auth', 'admin'])->group(function () {
    Route::resource('admin/products', ProductController::class);
    Route::get('admin/transactions', [TransactionController::class, 'adminIndex'])->name('admin.transactions.index');
    Route::get('admin/transactions/{transaction}', [TransactionController::class, 'adminShow'])->name('admin.transactions.show');
});

Route::middleware(['auth', 'customer'])->group(function () {
    Route::get('customer/transactions', [TransactionController::class, 'customerIndex'])->name('customer.transactions.index');
    Route::get('customer/transactions/create', [TransactionController::class, 'create'])->name('customer.transactions.create');
    Route::post('customer/transactions', [TransactionController::class, 'store'])->name('customer.transactions.store');
    Route::get('customer/transactions/{transaction}', [TransactionController::class, 'customerShow'])->name('customer.transactions.show');
});
