<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pesanan', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('user');
            $table->string('kode_booking')->unique(); // contoh: AP20261011003
            $table->date('tanggal_kunjungan');
            $table->text('catatan')->nullable();
            $table->unsignedInteger('biaya_layanan')->default(0);
            $table->unsignedInteger('total_harga');
            $table->enum('status', [
                'menunggu_pembayaran',
                'menunggu_konfirmasi',
                'terkonfirmasi',
                'dibatalkan',
            ])->default('menunggu_pembayaran');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pesanan');
    }
};