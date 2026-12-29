<?php

use App\Http\Controllers\Admin\CustomerController as AdminCustomerController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\InvoiceController as AdminInvoiceController;
use App\Http\Controllers\Admin\KategoriController as AdminKategoriController;
use App\Http\Controllers\Admin\ProdukController as AdminProdukController;
use App\Http\Controllers\ProductController;
use Illuminate\Support\Facades\Route;

Route::apiResource('products', ProductController::class);

Route::prefix('admin')->name('api.admin.')->group(function (): void {
    Route::get('dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');

    Route::get('produks/create', [AdminProdukController::class, 'create'])->name('produks.create');
    Route::get('produks/{produk}/edit', [AdminProdukController::class, 'edit'])->name('produks.edit');
    Route::apiResource('produks', AdminProdukController::class);

    Route::get('kategoris/create', [AdminKategoriController::class, 'create'])->name('kategoris.create');
    Route::get('kategoris/{kategori}/edit', [AdminKategoriController::class, 'edit'])->name('kategoris.edit');
    Route::apiResource('kategoris', AdminKategoriController::class);

    Route::get('customers/create', [AdminCustomerController::class, 'create'])->name('customers.create');
    Route::get('customers/{customer}/edit', [AdminCustomerController::class, 'edit'])->name('customers.edit');
    Route::apiResource('customers', AdminCustomerController::class);

    Route::get('invoices/create', [AdminInvoiceController::class, 'create'])->name('invoices.create');
    Route::apiResource('invoices', AdminInvoiceController::class)->only(['index', 'store', 'show', 'destroy']);
});
