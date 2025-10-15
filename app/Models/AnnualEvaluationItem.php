<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AnnualEvaluationItem extends Model
{
    use HasFactory;

    protected $fillable = [
        'annual_evaluation_id',
        'user_id',
        'month_name',
        'evaluation',
    ];

    public function annualEvaluation()
    {
        return $this->belongsTo(AnnualEvaluation::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
