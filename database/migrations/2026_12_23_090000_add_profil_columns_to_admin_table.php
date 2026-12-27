<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Kolom tambahan untuk halaman Profil Admin (Figma: jabatan, no HP, foto, login terakhir).
 * Tabel "admin" dibuat di Sprint 0, jadi kolom baru ditambah lewat migration ini.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('admin', function (Blueprint $table) {
            $table->string('jabatan', 100)->nullable()->after('nama');
            $table->string('no_hp', 20)->nullable()->after('email');
            $table->string('foto')->nullable()->after('no_hp');
            $table->timestamp('login_terakhir')->nullable()->after('role');
        });
    }

    public function down(): void
    {
        Schema::table('admin', function (Blueprint $table) {
            $table->dropColumn(['jabatan', 'no_hp', 'foto', 'login_terakhir']);
        });
    }
};
