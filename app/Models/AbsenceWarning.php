<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class AbsenceWarning extends Model
{
    use HasFactory;

    protected $table = 'absence_warnings';

    protected $fillable = [
        'user_id',
        'school',
        'grade_id',
        'academic_year',
        'religion',
        'national_id',
        'birth_date',
        'parent_name',
        'message',
        'issued_on_day',
        'student_affairs_officer',
        'stage_deputy',
        'school_principal',
        'administration',
        'pdf_path',
    ];

    protected $casts = [
        //
    ];


    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function grade()
    {
        return $this->belongsTo(Grade::class);
    }

    public function stage()
    {
        return $this->hasOneThrough(
            Stage::class,
            Grade::class,
            'id',        // Foreign key on grades table
            'id',        // Foreign key on stages table
            'grade_id',  // Local key on absence_warnings table
            'stage_id'   // Local key on grades table
        );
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
