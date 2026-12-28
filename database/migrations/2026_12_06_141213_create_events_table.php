<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('event', function (Blueprint $table) {
            $table->id();
            $table->foreignId('admin_id')->constrained('admin');
            $table->string('nama_event');
            $table->text('deskripsi');
            $table->string('gambar')->nullable();
            $table->string('lokasi')->nullable();
            $table->string('durasi')->nullable(); // contoh: "20-30 menit"
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('event');
    }
};