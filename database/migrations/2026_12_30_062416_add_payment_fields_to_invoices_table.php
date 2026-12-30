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
        Schema::table('invoices', function (Blueprint $table) {
            $table->string('status_pembayaran', 20)->default('Lunas')->after('tanggal');
            $table->string('termin', 50)->nullable()->after('status_pembayaran');
            $table->string('due_date', 11)->nullable()->after('termin');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('invoices', function (Blueprint $table) {
            $table->dropColumn(['status_pembayaran', 'termin', 'due_date']);
        });
    }
};
