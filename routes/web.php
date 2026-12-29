<?php

use App\Http\Controllers\Admin\InvoiceController as AdminInvoiceController;
use App\Http\Controllers\HomeController;
use Illuminate\Support\Facades\Route;

Route::get('/', HomeController::class)->name('home');

Route::get('/admin/invoices/{invoice}/print', [AdminInvoiceController::class, 'cetak'])
    ->name('admin.invoices.print');

Route::get('/admin/{any?}', fn () => view('admin'))
    ->where('any', '.*')
    ->name('admin');
