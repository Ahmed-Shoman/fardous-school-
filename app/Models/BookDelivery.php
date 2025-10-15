<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class BookDelivery extends Model
{
    use HasFactory;

    protected $fillable = [
        'grade_id',
        'classroom_id',
    ];


    public function grade()
    {
        return $this->belongsTo(Grade::class);
    }

    public function classroom()
    {
        return $this->belongsTo(Classroom::class);
    }

    public function users()
    {
        return $this->hasMany(BookDeliveryStudent::class);
    }
}
