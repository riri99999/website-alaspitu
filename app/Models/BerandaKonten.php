<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BerandaKonten extends Model
{
    protected $table = 'beranda_kontens';

    protected $fillable = [
    'section',
    'section_label',
    'section_type',
    'is_custom',
    'page_slug',
    'draft_content',
    'published_content',
    'sort_order',
    'is_visible',
    'is_deleted',
    'published_at',
    ];

    protected function casts(): array
    {
        return [
            'draft_content' => 'array',
            'published_content' => 'array',
            'sort_order' => 'integer',
            'is_visible' => 'boolean',
            'is_custom' => 'boolean',
            'is_deleted' => 'boolean',
            'published_at' => 'datetime',
        ];
    }
}
