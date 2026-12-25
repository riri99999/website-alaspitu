<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Desain terbaru tidak memakai kuota: kosong berarti tiket tidak dibatasi.
 * Kolomnya tidak dihapus supaya data lama tetap ada.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('tiket', function (Blueprint $table) {
            $table->unsignedInteger('kuota')->nullable()->change();
        });
    }

    public function down(): void
    {
        DB::table('tiket')->whereNull('kuota')->update(['kuota' => 0]);

        Schema::table('tiket', function (Blueprint $table) {
            $table->unsignedInteger('kuota')->nullable(false)->change();
        });
    }
};
