<?php

use App\Http\Controllers\Admin\AuthController as AdminAuthController;
use App\Http\Controllers\Admin\InvoiceController as AdminInvoiceController;
use App\Http\Controllers\HomeController;
use Illuminate\Support\Facades\Route;

Route::get('/', HomeController::class)->name('home');

Route::get('/admin/login', [AdminAuthController::class, 'showLoginForm'])->name('admin.login');
Route::post('/admin/login', [AdminAuthController::class, 'login'])->name('admin.login.submit');

Route::middleware('auth')->group(function (): void {
    Route::post('/admin/logout', [AdminAuthController::class, 'logout'])->name('admin.logout');

    Route::get('/admin/invoices/{invoice}/print', [AdminInvoiceController::class, 'cetak'])
        ->name('admin.invoices.print');

    Route::get('/admin/invoices/{invoice}/print-surat-jalan', [AdminInvoiceController::class, 'cetakSuratJalan'])
        ->name('admin.invoices.print-surat-jalan');

    Route::get('/admin/invoices/{invoice}/print-kedua', [AdminInvoiceController::class, 'cetakKedua'])
        ->name('admin.invoices.print-kedua');

    Route::get('/admin/{any?}', fn () => view('admin'))
        ->where('any', '.*')
        ->name('admin');
});
