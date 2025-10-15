<?php

namespace App\Models;

use App\Models\StudentDetail;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Stage extends Model
{
    use HasFactory;

    protected $table = 'stages';
    protected $fillable = ['stage_name', 'responsible_agent'];


    public function grades()
    {
        return $this->hasMany(Grade::class, 'stage_id');
    }

        public function studentDetails()
    {
        return $this->hasMany(StudentDetail::class);
    }

    public function agent()
    {
        return $this->hasOne(StageAgent::class);
    }

    // للبحث والفلترة
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    // Accessor للحصول على الاسم (للتوافق مع الكود القديم)
    public function getNameAttribute()
    {
        return $this->stage_name;
    }
}
