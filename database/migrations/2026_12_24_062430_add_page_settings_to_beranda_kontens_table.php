<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('beranda_kontens', function (Blueprint $table) {
            $table->string('page_slug')
                ->default('beranda')
                ->after('section');

            $table->unsignedInteger('sort_order')
                ->default(0)
                ->after('published_content');

            $table->boolean('is_visible')
                ->default(true)
                ->after('sort_order');

            $table->index('page_slug');
        });
    }

    public function down(): void
    {
        Schema::table('beranda_kontens', function (Blueprint $table) {
            $table->dropIndex(['page_slug']);

            $table->dropColumn([
                'page_slug',
                'sort_order',
                'is_visible',
            ]);
        });
    }
};
