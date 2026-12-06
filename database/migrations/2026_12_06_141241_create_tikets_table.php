<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tiket', function (Blueprint $table) {
            $table->id();
            $table->foreignId('admin_id')->constrained('admin');
            // Kosong untuk tiket umum (Tiket Masuk, ATV), diisi untuk tiket show
            $table->foreignId('event_id')->nullable()->constrained('event')->nullOnDelete();
            $table->string('nama_tiket');
            $table->string('kategori');
            $table->unsignedInteger('harga'); // dalam Rupiah
            $table->text('deskripsi')->nullable();
            $table->unsignedInteger('kuota');
            $table->enum('status', ['aktif', 'nonaktif'])->default('aktif');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tiket');
    }
};