<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Blog extends Model
{
    use HasFactory;

   protected $fillable = [
    'title',
    'description',
    'slug',        
    'thumbnail',
    'images',
    'status',
    'is_active',
    'published_at',
];

    protected $casts = [
        'images' => 'array',
        'is_active' => 'boolean',
        'published_at' => 'datetime',
    ];
}
