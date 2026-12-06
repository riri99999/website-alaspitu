<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pembayaran', function (Blueprint $table) {
            $table->id();
            $table->foreignId('pesanan_id')->constrained('pesanan')->cascadeOnDelete();
            // Admin yang memverifikasi, kosong selama belum diverifikasi
            $table->foreignId('admin_id')->nullable()->constrained('admin')->nullOnDelete();
            $table->string('metode'); // contoh: qris, transfer_bank
            $table->unsignedInteger('jumlah');
            $table->string('bukti_bayar')->nullable(); // path file upload
            $table->enum('status', ['menunggu', 'diterima', 'ditolak'])->default('menunggu');
            $table->dateTime('tanggal_bayar')->nullable();
            $table->dateTime('tanggal_verifikasi')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pembayaran');
    }
};