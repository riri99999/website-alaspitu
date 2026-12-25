<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('beranda_kontens', function (Blueprint $table) {
            $table->dropUnique(['section']);

            $table->unique(
                ['page_slug', 'section'],
                'beranda_kontens_page_section_unique'
            );
        });
    }

    public function down(): void
    {
        Schema::table('beranda_kontens', function (Blueprint $table) {
            $table->dropUnique('beranda_kontens_page_section_unique');

            $table->unique('section');
        });
    }
};
