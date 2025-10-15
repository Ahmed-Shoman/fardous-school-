<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class StudentExitPermit extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'grade_id',
        'classroom_id',
        'school',
        'academic_year',
        'exit_date',
        'reason',
        'parent_signature',
        'student_affairs_officer',
        'stage_deputy',
        'school_principal',
        'administration',
        'pdf_path'
    ];

    protected $casts = [
        'exit_date' => 'date',
    ];

   
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function grade(): BelongsTo
    {
        return $this->belongsTo(Grade::class);
    }


    public function classroom(): BelongsTo
    {
        return $this->belongsTo(Classroom::class);
    }

    public function getStudentNameAttribute(): string
    {
        return $this->user?->name ?? 'غير محدد';
    }

    public function getGradeNameAttribute(): string
    {
        return $this->grade?->grade_name ?? 'غير محدد';
    }

    public function getClassroomNameAttribute(): string
    {
        return $this->classroom?->name ?? 'غير محدد';
    }

    public function getHasPdfAttribute(): bool
    {
        return !empty($this->pdf_path);
    }

    public function hasSavedPdf(): bool
    {
        return !empty($this->pdf_path) && file_exists(storage_path('app/public/' . $this->pdf_path));
    }

    public function getPdfUrl(): ?string
    {
        return $this->pdf_path ? asset('storage/' . $this->pdf_path) : null;
    }
}
