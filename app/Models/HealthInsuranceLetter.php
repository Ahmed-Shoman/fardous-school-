<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class HealthInsuranceLetter extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'school_name',
        'grade_id',
        'classroom_id',
        'academic_year',
        'card_number',
        'health_office',
        'student_affairs_officer',
        'stage_deputy',
        'school_principal',
        'administration',
        'pdf_path',
    ];

    protected $casts = [
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];


    public function user()
    {
        return $this->belongsTo(User::class);
    }


    public function grade()
    {
        return $this->belongsTo(Grade::class);
    }

    public function classroom()
    {
        return $this->belongsTo(Classroom::class);
    }

    public function hasSavedPdf(): bool
    {
        return !empty($this->pdf_path) && Storage::disk('public')->exists($this->pdf_path);
    }

    public function getPdfUrl()
    {
        if ($this->pdf_path && Storage::disk('public')->exists($this->pdf_path)) {
            return asset('storage/' . $this->pdf_path);
        }
        return null;
    }
}
