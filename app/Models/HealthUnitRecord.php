<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class HealthUnitRecord extends Model
{
    protected $fillable = [
        // بيانات عامة
        'branch',
        'medical_area',
        'registration_place',
        'linked_clinic_name',
        'school_survey_date',
        
        // بيانات الطالب
        'user_id',
        'grade_id',
        'classroom_id',
        'national_id',
        'parent_phone',
        
        // نتائج البحث
        'hemoglobin',
        'weight',
        'height',
        
        // نتائج التسجيل
        'mass_result',
        'is_negative',
        'is_positive',
        
        // الإحالة للعيادة
        'referral_date',
        'previous_visit',
        'referral_result',
        
        'notes',
    ];

    protected $casts = [
        'school_survey_date' => 'date',
        'referral_date' => 'date',
        'is_negative' => 'boolean',
        'is_positive' => 'boolean',
        'hemoglobin' => 'decimal:2',
        'weight' => 'decimal:2',
        'height' => 'decimal:2',
    ];

    // العلاقات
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

    // حساب مؤشر كتلة الجسم (BMI)
    public function getBmiAttribute()
    {
        if ($this->weight && $this->height) {
            $heightInMeters = $this->height / 100;
            return round($this->weight / ($heightInMeters * $heightInMeters), 2);
        }
        return null;
    }
}
