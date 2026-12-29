<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('list_invoices', function (Blueprint $table) {
            $table->id();
            $table->string('kode_invoice', 50);
            $table->string('id_produk', 11);
            $table->string('id_customer', 11);
            $table->string('nama_produk', 50);
            $table->string('qty', 11);
            $table->string('harga', 50);
            $table->string('total_harga', 50);
            $table->string('tanggal', 12);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('list_invoices');
    }
};
