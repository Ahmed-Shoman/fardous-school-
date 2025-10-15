<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class StudentDetail extends Model
{
    protected $fillable = [
        'user_id',
        'national_id',
        'birth_certificate_id',
        'birth_year',
        'birth_month',
        'birth_day',
        'birth_date',
        'gender',
        'student_code',
        'stage_id',
        'grade_id',
        'classroom_id',
        'notes',
    ];

    protected $casts = [
        'birth_date' => 'date',
    ];

    // العلاقات
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function stage(): BelongsTo
    {
        return $this->belongsTo(Stage::class);
    }

    public function grade(): BelongsTo
    {
        return $this->belongsTo(Grade::class);
    }

    public function classroom(): BelongsTo
    {
        return $this->belongsTo(Classroom::class);
    }

     // Mutators - تحديث تلقائي للتاريخ عند تغيير المكونات
    public function setBirthYearAttribute($value)
    {
        $this->attributes['birth_year'] = $value;
        $this->updateBirthDate();
    }

    public function setBirthMonthAttribute($value)
    {
        $this->attributes['birth_month'] = $value;
        $this->updateBirthDate();
    }

    public function setBirthDayAttribute($value)
    {
        $this->attributes['birth_day'] = $value;
        $this->updateBirthDate();
    }

    // تحديث التاريخ الكامل
    private function updateBirthDate()
    {
        if ($this->birth_year && $this->birth_month && $this->birth_day) {
            try {
                $this->attributes['birth_date'] = date('Y-m-d', mktime(0, 0, 0, $this->birth_month, $this->birth_day, $this->birth_year));
            } catch (\Exception $e) {
                $this->attributes['birth_date'] = null;
            }
        }
    }

    // حساب العمر
    public function getAgeAttribute()
    {
        if (!$this->birth_date) return null;
        return $this->birth_date->diffInYears(now());
    }

    // جلب أو إنشاء سجل للمستخدم
    public static function getOrCreateForUser($userId)
    {
        return static::firstOrCreate([
            'user_id' => $userId
        ]);
    }
}
