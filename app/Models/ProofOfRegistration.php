<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class ProofOfRegistration extends Model
{
    use HasFactory;


     protected $fillable = [
        'directorate',
        'administration',
        'school',
        'user_id',
        'grade_id',
        'academic_year',
        'student_status',
        'religion',
        'national_id',
        'birth_date',
        'address',
        'center',
        'governorate',
        'student_affairs_officer',
        'stage_deputy',
        'school_principal',
        'administration',
        'notes',
        'pdf_path', 
    ];

    protected $casts = [
        'birth_date' => 'date',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function grade()
    {
        return $this->belongsTo(Grade::class);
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
