<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Article extends Model
{
    use HasFactory, SoftDeletes;

    // Kolom yang boleh diisi (mass assignment)
    protected $fillable = [
    'title',
    'slug',
    'excerpt',
    'featured_image',        // 🔥 HARUS SAMA DENGAN FILAMENT & DB
    'content',
    'status',
    'published_at',
];


    // Konversi otomatis tipe data
    protected $casts = [
        'published_at' => 'datetime',
    ];
}
