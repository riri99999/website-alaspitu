<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('pesanan', function (Blueprint $table) {
            // Diskon rombongan saat memesan: 0, 7, atau 10. total_harga sudah dipotong diskon ini.
            $table->unsignedTinyInteger('diskon_persen')->default(0)->after('biaya_layanan');
        });
    }

    public function down(): void
    {
        Schema::table('pesanan', function (Blueprint $table) {
            $table->dropColumn('diskon_persen');
        });
    }
};
