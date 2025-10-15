# إصلاح مشكلة صلاحية المعلم لإدخال الدرجات

## 🔴 المشكلة
المعلم يحصل على رسالة خطأ:
```json
{
    "status": "false",
    "message": "ليس لديك صلاحية لإدخال درجات هذه المادة",
    "data": null
}
```

## ✅ الحل

### السبب
النظام كان يتحقق من جدول `teacher_assignments` فقط، لكن المعلم يُسجل في جدول `teacher_subjects`.

### التعديلات التي تمت

**1. تحديث دالة `checkTeacherSubject` في `EvaluationController.php`:**
```php
private function checkTeacherSubject($teacherId, $subjectId)
{
    // التحقق من جدول teacher_subjects (الجدول الأساسي)
    $exists = \App\Models\TeacherSubject::where('teacher_id', $teacherId)
        ->where('subject_id', $subjectId)
        ->exists();
    
    // إذا لم يوجد، نتحقق من teacher_assignments
    if (!$exists) {
        $exists = TeacherAssignment::where('teacher_id', $teacherId)
            ->where('subject_id', $subjectId)
            ->exists();
    }
    
    // إذا لم يوجد، نتحقق من جدول subject_teacher القديم
    if (!$exists) {
        $exists = DB::table('subject_teacher')
            ->where('teacher_id', $teacherId)
            ->where('subject_id', $subjectId)
            ->exists();
    }
    
    return $exists;
}
```

**2. تحديث `getMySubjects` لجلب المواد من الجدول الصحيح:**
```php
public function getMySubjects(Request $request)
{
    $teacher = $request->user();
    
    // جلب المواد من teacher_subjects أولاً
    $subjects = Subject::whereHas('teacherSubjects', function ($query) use ($teacher) {
        $query->where('teacher_id', $teacher->id);
    })->get();
    
    // إذا لم توجد مواد، نجرب من teacher_assignments
    if ($subjects->isEmpty()) {
        $subjects = Subject::whereHas('teacherAssignments', function ($query) use ($teacher) {
            $query->where('teacher_id', $teacher->id);
        })->get();
    }

    return ApiResponse::sendResponse(200, 'تم جلب المواد بنجاح', SubjectResource::collection($subjects));
}
```

**3. إضافة relationships في `Subject.php`:**
```php
public function teacherSubjects()
{
    return $this->hasMany(\App\Models\TeacherSubject::class);
}

public function teacherAssignments()
{
    return $this->hasMany(\App\Models\TeacherAssignment::class);
}
```

**4. إضافة endpoint للتشخيص:**
```
GET /api/teacher/evaluations/debug-info
```

## 🧪 اختبار الحل

### 1. استدعاء endpoint التشخيص:
```bash
GET /api/teacher/evaluations/debug-info
Headers:
  Authorization: Bearer {teacher_token}
```

**الاستجابة المتوقعة:**
```json
{
    "status": "true",
    "message": "معلومات المعلم",
    "data": {
        "teacher_id": 1,
        "teacher_name": "اسم المعلم",
        "teacher_subjects_count": 1,
        "teacher_subjects": [
            {
                "id": 1,
                "subject_id": 1,
                "subject_name": "اللغة العربية",
                "stage": "المرحلة الابتدائية",
                "grade": "الصف الأول",
                "classroom": "أ"
            }
        ],
        "check_subject_1": true
    }
}
```

### 2. جرب إدخال الدرجات مرة أخرى:
```bash
POST /api/teacher/evaluations/batch-weekly
Headers:
  Authorization: Bearer {teacher_token}
Body:
{
    "subject_id": 1,
    "week_number": 1,
    "month": 1,
    "evaluations": [...]
}
```

## 📊 الجداول المستخدمة

| الجدول | الاستخدام | الأولوية |
|--------|-----------|----------|
| `teacher_subjects` | الجدول الأساسي (يحتوي على المرحلة والصف والفصل) | 1 |
| `teacher_assignments` | جدول احتياطي | 2 |
| `subject_teacher` | جدول قديم | 3 |

## ✅ النتيجة

الآن المعلم يمكنه إدخال الدرجات بنجاح بعد إضافة المادة من Filament Admin Panel في قسم "المعلمين" → تعديل المعلم → "المواد الدراسية".

## 🔍 ملاحظات

- تأكد من إضافة المادة للمعلم من Filament Admin Panel
- الجدول `teacher_subjects` يحتوي على: `teacher_id`, `subject_id`, `stage_id`, `grade_id`, `classroom_id`
- النظام يتحقق من 3 جداول بالترتيب لضمان التوافق مع الإصدارات القديمة
