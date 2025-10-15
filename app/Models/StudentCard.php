<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class StudentCard extends Model
{
    protected $fillable = [
        'user_id',
        'grade_id',
        'classroom_id',
        'academic_year',
        'school_motto',
        'student_photo',
        'pdf_path',
    ];

    public function hasSavedPdf(): bool
    {
        return !empty($this->pdf_path) && Storage::disk('public')->exists($this->pdf_path);
    }

    public function getPdfUrl(): string
    {
        return Storage::url($this->pdf_path);
    }

    public function student()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function grade()
    {
        return $this->belongsTo(\App\Models\Grade::class);
    }

    public function classroom()
    {
        return $this->belongsTo(\App\Models\Classroom::class);
    }

    
}