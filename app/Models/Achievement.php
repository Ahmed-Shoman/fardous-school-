<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Achievement extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'slug',
        'description',
        'image',
    ];

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($achievement) {
            $achievement->slug = Str::slug($achievement->title);
        });

        static::updating(function ($achievement) {
            $achievement->slug = Str::slug($achievement->title);
        });
    }
}
