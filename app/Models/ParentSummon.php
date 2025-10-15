<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ParentSummon extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'school',
        'grade_id',
        'classroom_id',
        'academic_year',
        'summon_date',
        'reason',
        'parent_name',
        'student_affairs_officer',
        'stage_deputy',
        'school_principal',
        'administration',
        'pdf_path',

    ];

    protected $casts = [
        'summon_date' => 'date',
    ];


    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function grade(): BelongsTo
    {
        return $this->belongsTo(Grade::class,'grade_id');
    }


    public function classroom(): BelongsTo
    {
        return $this->belongsTo(Classroom::class,'classroom_id');
    }

    public function getStudentNameAttribute(): string
    {
        return $this->student?->name ?? 'غير محدد';
    }

    public function getSummonDateFormattedAttribute(): string
    {
        return $this->summon_date ? $this->summon_date->format('d/m/Y') : '';
    }

    public function getPreferredTimeFormattedAttribute(): string
    {
        return $this->preferred_time ? $this->preferred_time->format('H:i') : '';
    }


    public function hasSavedPdf(): bool
    {
        return !empty($this->pdf_path) && file_exists(storage_path('app/public/' . $this->pdf_path));
    }


    public function getFullPdfPath(): ?string
    {
        return $this->pdf_path ? storage_path('app/public/' . $this->pdf_path) : null;
    }


    public function getPdfUrl(): ?string
    {
        return $this->pdf_path ? asset('storage/' . $this->pdf_path) : null;
    }


    public function scopeByGrade($query, $gradeId)
    {
        return $query->where('grade_id', $gradeId);
    }

    public function scopeByClassroom($query, $classroomId)
    {
        return $query->where('classroom_id', $classroomId);
    }

    public function scopeByDate($query, $date)
    {
        return $query->whereDate('summon_date', $date);
    }


    protected static function boot()
    {
            parent::boot();

        static::deleting(function ($model) {
            if ($model->pdf_path && file_exists(storage_path('app/public/' . $model->pdf_path))) {
                unlink(storage_path('app/public/' . $model->pdf_path));
            }
        });
    }
}
