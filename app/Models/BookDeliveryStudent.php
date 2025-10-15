<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class BookDeliveryStudent extends Model
{
    use HasFactory;

    protected $fillable = [
        'book_delivery_id',
        'student_id',
        'books',
        'signature',
    ];

    protected $casts = [
        'books' => 'array',
    ];

    public function bookDelivery()
    {
        return $this->belongsTo(BookDelivery::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'student_id');
    }
}
