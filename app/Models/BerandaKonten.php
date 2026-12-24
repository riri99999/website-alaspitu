<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BerandaKonten extends Model
{
    protected $table = 'beranda_kontens';

    protected $fillable = [
        'section',
        'page_slug',
        'draft_content',
        'published_content',
        'sort_order',
        'is_visible',
        'published_at',
    ];

    protected function casts(): array
    {
        return [
            'draft_content' => 'array',
            'published_content' => 'array',
            'sort_order' => 'integer',
            'is_visible' => 'boolean',
            'published_at' => 'datetime',
        ];
    }
}
