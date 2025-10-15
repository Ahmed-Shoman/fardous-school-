<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    use HasFactory, Notifiable, HasApiTokens;

    protected $fillable = [
        'name',
        'email',
        'password',
        'code',
        'national_id',
        'religion',
        'status',
        'class_number',
        'birth_certificate',
        'insurance_number',
        'is_active',
        'phone',
        'image',
        'stage_id',
        'grade_id',
        'classroom_id',
        'birth_date',
        'governorate',
        'district',
        'gender',
        // الأب
        'father_name',
        'father_national_id',
        'father_address',
        'father_job',
        'father_phone',
        'father_qualification',
        'educational_guardianship',
        'reason_guardianship',

        // الأم
        'mother_name',
        'mother_national_id',
        'mother_qualification',
        'mother_job',
        'mother_phone',
        'mother_address',

        // ولي الأمر
        'guardian_name',
        'guardian_relation',
        'guardian_national_id',
        'guardian_qualification',
        'guardian_job',
        'guardian_address',

        // الدراسة
        'school_transfers',
        'reading_books',
        'math',
        'reading_program',
        'first_language',
        'second_language',
        'exemptions',

        // الرسوم
        'school_fees',
        'payment_receipt_number',
        'payment_date',
        'payment_amount',

        // الحالات الخاصة
        'special_case1',
        'special_case2',
        'special_case3',
        'special_case4',

        // الجنسية
        'original_nationality',
        'country_from',
        'other_nationality',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected $casts = [
        'payment_date' => 'date',
        'email_verified_at' => 'datetime',
        'password' => 'hashed',
        'birth_date' => 'date',
        'is_active' => 'boolean',
    ];

    protected $attributes = [
        'is_active' => true,
    ];

    public function stage()
    {
        return $this->belongsTo(Stage::class);
    }

    public function grade()
    {
        return $this->belongsTo(Grade::class);
    }

    public function classroom()
    {
        return $this->belongsTo(Classroom::class);
    }

    public function studentDetail()
    {
        return $this->hasOne(StudentDetail::class);
    }

    public function getStudentCode()
    {
        return $this->studentDetail?->student_code ?? 'غير محدد';
    }

    public function getNationalId()
    {
        return $this->studentDetail?->national_id ?? 'غير محدد';
    }

    public function collections()
    {
        return $this->hasMany(Collection::class);
    }

    public function proofOfRegistrations()
    {
        return $this->hasMany(ProofOfRegistration::class, 'user_id');
    }

    public function managedProofOfRegistrations()
    {
        return $this->hasMany(ProofOfRegistration::class, 'created_by_user_id');
    }

    public function enrollmentRecord()
    {
        return $this->hasOne(\App\Models\EnrollmentRecord::class);
    }

    public function absences()
    {
        return $this->hasMany(StudentAbsence::class);
    }

    public function studentAbsences()
    {
        return $this->hasMany(\App\Models\StudentAbsence::class, 'user_id');
    }

    public function results()
    {
        return $this->hasMany(MonthlyExamItem::class);
    }

    public function warnings()
    {
        return $this->hasMany(AbsenceWarning::class);
    }

    public function printDocuments()
    {
        return $this->hasMany(ProofOfRegistration::class, 'user_id');
    }

    public function bookDeliveryStudents()
    {
        return $this->hasMany(BookDeliveryStudent::class, 'student_id');
    }

    public function evaluations()
    {
        return $this->hasMany(Evaluation::class);
    }

    public function healthInsuranceLetters()
    {
        return $this->hasMany(HealthInsuranceLetter::class);
    }

    public function parentSummons()
    {
        return $this->hasMany(ParentSummon::class);
    }

    public function studentExitPermits()
    {
        return $this->hasMany(StudentExitPermit::class);
    }

    public function studentCards()
    {
        return $this->hasMany(StudentCard::class);
    }

    public function timetables()
    {
        return $this->hasManyThrough(
            Timetable::class,
            Classroom::class,
            'id',           
            'classroom_id',
            'classroom_id', 
            'id'           
        )->where('timetables.grade_id', $this->grade_id);
    }

    public function topStudents()
    {

        return TopStudent::where('student_name', $this->name)
            ->where('grade_id', $this->grade_id)
            ->where('classroom_id', $this->classroom_id);
    }

    public function weeklyEvaluations()
    {
        return $this->hasMany(WeeklyEvaluation::class);
    }

  
    public function routeNotificationForVonage($notification)
    {
        
        $phone = $this->phone;

        if (!str_starts_with($phone, '+')) {
          
            if (str_starts_with($phone, '0')) {
                $phone = '+2' . $phone;
            } else {
                $phone = '+20' . $phone;
            }
        }

        return $phone;
    }

}
