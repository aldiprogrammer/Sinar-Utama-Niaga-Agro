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
        Schema::create('produks', function (Blueprint $table) {
            $table->id();
            $table->string('kode_produk', 30);
            $table->string('tanggal_masuk', 30);
            $table->string('nama_produk', 50);
            $table->string('satuan', 30);
            $table->string('id_kategori', 30);
            $table->string('stok', 30);
            $table->string('harga_beli', 30);
            $table->string('harga_jual', 30);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('produks');
    }
};
