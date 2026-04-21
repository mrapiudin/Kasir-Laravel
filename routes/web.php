<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboard;
use App\Http\Controllers\Admin\ProductController as AdminProduct;
use App\Http\Controllers\Admin\TransactionController as AdminTransaction;
use App\Http\Controllers\Admin\UserController as AdminUser;
use App\Http\Controllers\Staff\DashboardController as StaffDashboard;
use App\Http\Controllers\Staff\ProductController as StaffProduct;
use App\Http\Controllers\Staff\PembelianController as StaffPembelian;

// ─── Redirect root ke landing page ───────────────────────────────────────
Route::get('/', function () {
    return view('landing');
})->name('home');

// ─── Auth Routes ──────────────────────────────────────────────────────────
Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
Route::post('/login', [LoginController::class, 'login'])->name('login.post');
Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

// ─── Admin Routes ─────────────────────────────────────────────────────────
Route::prefix('admin')->name('admin.')->middleware(['auth', 'role:admin'])->group(function () {
    Route::get('/dashboard', [AdminDashboard::class, 'index'])->name('dashboard');

    // Inventory / Products
    Route::get('/products', [AdminProduct::class, 'index'])->name('products.index');
    Route::get('/products/create', [AdminProduct::class, 'create'])->name('products.create');
    Route::post('/products', [AdminProduct::class, 'store'])->name('products.store');
    Route::get('/products/{id}/edit', [AdminProduct::class, 'edit'])->name('products.edit');
    Route::put('/products/{id}', [AdminProduct::class, 'update'])->name('products.update');
    Route::delete('/products/{id}', [AdminProduct::class, 'destroy'])->name('products.destroy');
    Route::get('/products/{id}/stock', [AdminProduct::class, 'editStock'])->name('products.stock');
    Route::post('/products/{id}/stock', [AdminProduct::class, 'updateStock'])->name('products.stock.update');

    // Transactions
    Route::get('/transactions', [AdminTransaction::class, 'index'])->name('transactions.index');
    Route::get('/transactions/{id}', [AdminTransaction::class, 'show'])->name('transactions.show');

    // User Management
    Route::get('/users', [AdminUser::class, 'index'])->name('users.index');
    Route::get('/users/create', [AdminUser::class, 'create'])->name('users.create');
    Route::post('/users', [AdminUser::class, 'store'])->name('users.store');
    Route::get('/users/{id}/edit', [AdminUser::class, 'edit'])->name('users.edit');
    Route::put('/users/{id}', [AdminUser::class, 'update'])->name('users.update');
    Route::delete('/users/{id}', [AdminUser::class, 'destroy'])->name('users.destroy');
});

// ─── Staff Routes ─────────────────────────────────────────────────────────
Route::prefix('staff')->name('staff.')->middleware(['auth', 'role:staff'])->group(function () {
    Route::get('/dashboard', [StaffDashboard::class, 'index'])->name('dashboard');

    // Product (hanya lihat inventory)
    Route::get('/products', [StaffProduct::class, 'index'])->name('products.index');

    // Endpoint Check Customer via Phone
    Route::get('/pembelian/check-customer', [StaffPembelian::class, 'checkCustomer'])->name('pembelian.checkCustomer');

    // Pembelian Process & Flow
    Route::get('/pembelian', [StaffPembelian::class, 'index'])->name('pembelian.index');
    Route::get('/pembelian/create', [StaffPembelian::class, 'create'])->name('pembelian.create');
    Route::post('/pembelian/process-cart', [StaffPembelian::class, 'processCart'])->name('pembelian.processCart');
    Route::get('/pembelian/checkout', [StaffPembelian::class, 'checkout'])->name('pembelian.checkout');
    Route::post('/pembelian/checkout', [StaffPembelian::class, 'store'])->name('pembelian.store');
    
    // Show & Print (must be below exact routes)
    Route::get('/pembelian/{id}', [StaffPembelian::class, 'show'])->name('pembelian.show');
    Route::get('/pembelian/{id}/pdf', [StaffPembelian::class, 'receiptPdf'])->name('pembelian.pdf');
});
