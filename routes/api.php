<?php

use App\Http\Controllers\Admin\CustomerController as AdminCustomerController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\EkspedisiController as AdminEkspedisiController;
use App\Http\Controllers\Admin\InvoiceController as AdminInvoiceController;
use App\Http\Controllers\Admin\JabatanController as AdminJabatanController;
use App\Http\Controllers\Admin\KategoriController as AdminKategoriController;
use App\Http\Controllers\Admin\PegawaiController as AdminPegawaiController;
use App\Http\Controllers\Admin\ProdukController as AdminProdukController;
use App\Http\Controllers\Admin\UserController as AdminUserController;
use App\Http\Controllers\ProductController;
use Illuminate\Support\Facades\Route;

Route::apiResource('products', ProductController::class);

Route::prefix('admin')->name('api.admin.')->middleware(['web', 'auth'])->group(function (): void {
    Route::get('dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');

    Route::get('produks/create', [AdminProdukController::class, 'create'])->name('produks.create');
    Route::get('produks/{produk}/edit', [AdminProdukController::class, 'edit'])->name('produks.edit');
    Route::apiResource('produks', AdminProdukController::class);

    Route::get('kategoris/create', [AdminKategoriController::class, 'create'])->name('kategoris.create');
    Route::get('kategoris/{kategori}/edit', [AdminKategoriController::class, 'edit'])->name('kategoris.edit');
    Route::apiResource('kategoris', AdminKategoriController::class);

    Route::get('ekspedisis/create', [AdminEkspedisiController::class, 'create'])->name('ekspedisis.create');
    Route::get('ekspedisis/{ekspedisi}/edit', [AdminEkspedisiController::class, 'edit'])->name('ekspedisis.edit');
    Route::apiResource('ekspedisis', AdminEkspedisiController::class);

    Route::get('jabatans/create', [AdminJabatanController::class, 'create'])->name('jabatans.create');
    Route::get('jabatans/{jabatan}/edit', [AdminJabatanController::class, 'edit'])->name('jabatans.edit');
    Route::apiResource('jabatans', AdminJabatanController::class);

    Route::get('pegawais/create', [AdminPegawaiController::class, 'create'])->name('pegawais.create');
    Route::get('pegawais/{pegawai}/edit', [AdminPegawaiController::class, 'edit'])->name('pegawais.edit');
    Route::apiResource('pegawais', AdminPegawaiController::class);

    Route::get('customers/create', [AdminCustomerController::class, 'create'])->name('customers.create');
    Route::get('customers/{customer}/edit', [AdminCustomerController::class, 'edit'])->name('customers.edit');
    Route::apiResource('customers', AdminCustomerController::class);

    Route::get('invoices/create', [AdminInvoiceController::class, 'create'])->name('invoices.create');
    Route::get('invoices/{invoice}/edit', [AdminInvoiceController::class, 'edit'])->name('invoices.edit');
    Route::delete('invoices/{invoice}/items/{item}', [AdminInvoiceController::class, 'destroyItem'])->name('invoices.items.destroy');
    Route::apiResource('invoices', AdminInvoiceController::class)->only(['index', 'store', 'show', 'update', 'destroy']);

    Route::get('penggunas/create', [AdminUserController::class, 'create'])->name('penggunas.create');
    Route::get('penggunas/{user}/edit', [AdminUserController::class, 'edit'])->name('penggunas.edit');
    Route::apiResource('penggunas', AdminUserController::class)
        ->parameters(['penggunas' => 'user'])
        ->except(['create', 'edit']);
});
