<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('ulasan', function (Blueprint $table) {
            $table->id();
            // Satu akun satu ulasan, dan bisa diubah kapan saja
            $table->foreignId('user_id')->unique()->constrained('user')->cascadeOnDelete();
            $table->unsignedTinyInteger('rating'); // 1 sampai 5
            $table->text('komentar')->nullable();
            $table->boolean('tampil')->default(true); // dimatikan admin kalau tidak pantas
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('ulasan');
    }
};
