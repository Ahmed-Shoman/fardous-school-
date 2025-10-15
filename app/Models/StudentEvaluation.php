<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class StudentEvaluation extends Model
{
    protected $fillable = [
        'user_id',
        'grade_id',
        'classroom_id',
        'academic_year',
        'term',
        'subject',
        
        // أكتوبر
        'october_week1',
        'october_week2',
        'october_week3',
        'october_week4',
        'october_week5',
        'october_total',
        
        // نوفمبر
        'november_week1',
        'november_week2',
        'november_week3',
        'november_week4',
        'november_week5',
        'november_total',
        
        // ديسمبر
        'december_week1',
        'december_week2',
        'december_week3',
        'december_week4',
        'december_week5',
        'december_total',
        
        'final_total',
        'notes',
    ];

    protected $casts = [
        'october_week1' => 'integer',
        'october_week2' => 'integer',
        'october_week3' => 'integer',
        'october_week4' => 'integer',
        'october_week5' => 'integer',
        'november_week1' => 'integer',
        'november_week2' => 'integer',
        'november_week3' => 'integer',
        'november_week4' => 'integer',
        'november_week5' => 'integer',
        'december_week1' => 'integer',
        'december_week2' => 'integer',
        'december_week3' => 'integer',
        'december_week4' => 'integer',
        'december_week5' => 'integer',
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

    // حساب المجاميع تلقائياً
    protected static function boot()
    {
        parent::boot();

        static::saving(function ($model) {
            // حساب مجموع أكتوبر
            $model->october_total = $model->october_week1 + $model->october_week2 + 
                                   $model->october_week3 + $model->october_week4 + 
                                   $model->october_week5;
            
            // حساب مجموع نوفمبر
            $model->november_total = $model->november_week1 + $model->november_week2 + 
                                    $model->november_week3 + $model->november_week4 + 
                                    $model->november_week5;
            
            // حساب مجموع ديسمبر
            $model->december_total = $model->december_week1 + $model->december_week2 + 
                                    $model->december_week3 + $model->december_week4 + 
                                    $model->december_week5;
            
            // حساب المجموع النهائي
            $model->final_total = $model->october_total + $model->november_total + 
                                 $model->december_total;
        });
    }

    // حساب المتوسط
    public function getAverageAttribute()
    {
        $totalWeeks = 15; // 5 أسابيع × 3 أشهر
        return $totalWeeks > 0 ? round($this->final_total / $totalWeeks, 2) : 0;
    }
}
