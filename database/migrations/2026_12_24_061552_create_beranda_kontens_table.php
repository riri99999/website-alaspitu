<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('beranda_kontens', function (Blueprint $table) {
            $table->id();

            // Identitas bagian Beranda
            $table->string('section')->unique();

            // Konten yang sedang diedit (draft)
            $table->json('draft_content')->nullable();

            // Konten yang tampil di website
            $table->json('published_content')->nullable();

            // Waktu terakhir dipublikasikan
            $table->timestamp('published_at')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('beranda_kontens');
    }
};
