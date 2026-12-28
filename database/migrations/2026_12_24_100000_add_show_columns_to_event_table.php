<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('event', function (Blueprint $table) {
            $table->string('label', 50)->nullable();
            $table->string('deskripsi_singkat')->nullable();
            $table->string('catatan')->nullable();
            $table->string('status', 10)->default('terbit'); // draf / terbit
            $table->boolean('aktif')->default(true);
            $table->unsignedInteger('urutan')->default(0);
        });
    }

    public function down(): void
    {
        Schema::table('event', function (Blueprint $table) {
            $table->dropColumn(['label', 'deskripsi_singkat', 'catatan', 'status', 'aktif', 'urutan']);
        });
    }
};
