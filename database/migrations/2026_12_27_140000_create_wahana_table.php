<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('wahana', function (Blueprint $table) {
            $table->id();
            $table->foreignId('admin_id')->constrained('admin');
            $table->string('nama', 100);
            $table->string('kategori', 50)->nullable();
            $table->string('deskripsi_singkat')->nullable();
            $table->text('deskripsi')->nullable();
            $table->string('jam_operasional', 50)->nullable(); // contoh: "08.00 - 17.00"
            $table->boolean('buka')->default(true);
            $table->string('gambar')->nullable();
            $table->json('galeri')->nullable();                // daftar alamat foto
            $table->boolean('unggulan')->default(false);       // muncul sebagai kartu di Beranda
            $table->string('status', 10)->default('terbit');   // draf / terbit
            $table->boolean('aktif')->default(true);           // saklar tampil di website
            $table->unsignedInteger('urutan')->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('wahana');
    }
};
