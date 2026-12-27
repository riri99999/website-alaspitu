<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('beranda_kontens', function (Blueprint $table) {
            $table->string('section_label')->nullable()->after('section');
            $table->boolean('is_custom')->default(false)->after('section_label');
        });
    }

    public function down(): void
    {
        Schema::table('beranda_kontens', function (Blueprint $table) {
            $table->dropColumn(['section_label', 'is_custom']);
        });
    }
};
