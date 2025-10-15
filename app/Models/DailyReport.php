<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DailyReport extends Model
{
    protected $fillable = [
        'report_date',
        'assembly_supervisors',
        'floor_supervisor',
        'general_supervisor_1',
        'general_supervisor_2',
        
        // الصف الأول
        'grade1_enrolled',
        'grade1_present',
        'grade1_dropped',
        'grade1_absent',
        
        // الصف الثاني
        'grade2_enrolled',
        'grade2_present',
        'grade2_dropped',
        'grade2_absent',
        
        // الصف الثالث
        'grade3_enrolled',
        'grade3_present',
        'grade3_dropped',
        'grade3_absent',
        
        // الصف الرابع
        'grade4_enrolled',
        'grade4_present',
        'grade4_dropped',
        'grade4_absent',
        
        // الصف الخامس
        'grade5_enrolled',
        'grade5_present',
        'grade5_dropped',
        'grade5_absent',
        
        // الصف السادس
        'grade6_enrolled',
        'grade6_present',
        'grade6_dropped',
        'grade6_absent',
        
        'staff_absences',
        'staff_movements',
        'other_matters',
    ];

    protected $casts = [
        'report_date' => 'date',
    ];

    // حساب إجمالي المقيدين
    public function getTotalEnrolledAttribute()
    {
        return $this->grade1_enrolled + $this->grade2_enrolled + $this->grade3_enrolled +
               $this->grade4_enrolled + $this->grade5_enrolled + $this->grade6_enrolled;
    }

    // حساب إجمالي الحاضرين
    public function getTotalPresentAttribute()
    {
        return $this->grade1_present + $this->grade2_present + $this->grade3_present +
               $this->grade4_present + $this->grade5_present + $this->grade6_present;
    }

    // حساب إجمالي المنقطعين
    public function getTotalDroppedAttribute()
    {
        return $this->grade1_dropped + $this->grade2_dropped + $this->grade3_dropped +
               $this->grade4_dropped + $this->grade5_dropped + $this->grade6_dropped;
    }

    // حساب إجمالي الغياب
    public function getTotalAbsentAttribute()
    {
        return $this->grade1_absent + $this->grade2_absent + $this->grade3_absent +
               $this->grade4_absent + $this->grade5_absent + $this->grade6_absent;
    }

    // نسبة الحضور
    public function getAttendanceRateAttribute()
    {
        $total = $this->total_enrolled;
        if ($total == 0) return 0;
        return round(($this->total_present / $total) * 100, 2);
    }
}
