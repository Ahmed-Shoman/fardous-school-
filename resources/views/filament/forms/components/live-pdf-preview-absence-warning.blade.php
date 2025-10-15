@php
$studentName = $this->data['student_name'] ?? '.....................';
$stageName = $this->data['stage_name'] ?? '.....................';
$gradeName = $this->data['grade_name'] ?? '.....................';
$birthDate = $this->data['birth_date_display'] ?? '.....................';
$parentName = $this->data['parent_name'] ?? '.....................';
$nationalId = $this->data['national_id_display'] ?? '.....................';
$religion = $this->data['religion'] ?? '.....................';
$schoolName = 'مدرسة الفردوس الرسمية المتميزة للغات';
$academicYear = now()->format('Y') . '/' . now()->addYear()->format('Y');
$message = 'قد تغيب عن المدرسة (15) يوماً ولم ترد منكم الأسباب المقبولة بعدم الحضور لذا نذكركم بأنه إذا لم يتقدم الطالب بسبب مقنع لفترة الغياب ستقوم المدرسة باتخاذ الإجراءات القانونية اللازمة وشكراً.';
$issuedOnDay = now()->format('d/m/Y');
$studentAffairsOfficer = $this->data['student_affairs_officer'] ?? 'نادية عزمي';
$stageDeputy = $this->data['stage_deputy'] ?? 'مروة حامد';
$schoolPrincipal = $this->data['school_principal'] ?? 'مروة حامد';
$administration = 'إدارة شرق مدينة نصر التعليمية';
@endphp

<div style="
    font-family: 'Traditional Arabic', Arial, sans-serif;
    direction: rtl;
    text-align: right;
    font-size: 14px;
    color: #000;
    background: white;
    line-height: 1.5;
    padding: 0;
    margin: 0;
">
    <div style="
        width: 100%;
        max-width: 800px;
        margin: 0 auto;
        border: 2px solid #000;
        box-sizing: border-box;
    ">
        <!-- Header -->
        <div style="border-bottom: 2px solid #000;">
            <div style="
                background: #a6e9ff;
                text-align: center;
                padding: 15px 5px;
                font-weight: bold;
            ">
                <div style="font-size: 22px; margin-bottom: 5px;">إنذار</div>
                <div style="font-size: 18px;">غياب</div>
            </div>
        </div>

        <!-- School Header -->
        <div style="
            background: #e0e0e0;
            text-align: center;
            padding: 10px;
            font-weight: bold;
            font-size: 16px;
            border-bottom: 2px solid #000;
        ">
            {{ $schoolName }}<br>
            العام الدراسي: {{ $academicYear }}
        </div>

        <!-- Student Info -->
        <table style="width: 100%; border-collapse: collapse; margin: 10px 0;">
            <tr>
                <td style="background: #f2f2f2; font-weight: bold; border: 1px solid #000; padding: 8px;">اسم الطالب:</td>
                <td style="border: 1px solid #000; padding: 8px;">{{ $studentName }}</td>
                <td style="background: #f2f2f2; font-weight: bold; border: 1px solid #000; padding: 8px;">المرحلة:</td>
                <td style="border: 1px solid #000; padding: 8px;">{{ $stageName }}</td>
            </tr>
            <tr>
                <td style="background: #f2f2f2; font-weight: bold; border: 1px solid #000; padding: 8px;">الصف:</td>
                <td style="border: 1px solid #000; padding: 8px;">{{ $gradeName }}</td>
                <td style="background: #f2f2f2; font-weight: bold; border: 1px solid #000; padding: 8px;">تاريخ الميلاد:</td>
                <td style="border: 1px solid #000; padding: 8px;">{{ $birthDate }}</td>
            </tr>
            <tr>
                <td style="background: #f2f2f2; font-weight: bold; border: 1px solid #000; padding: 8px;">ولي الأمر:</td>
                <td style="border: 1px solid #000; padding: 8px;">{{ $parentName }}</td>
                <td style="background: #f2f2f2; font-weight: bold; border: 1px solid #000; padding: 8px;">الرقم القومي:</td>
                <td style="border: 1px solid #000; padding: 8px;">{{ $nationalId }}</td>
            </tr>
            <tr>
                <td style="background: #f2f2f2; font-weight: bold; border: 1px solid #000; padding: 8px;">الديانة:</td>
                <td colspan="3" style="border: 1px solid #000; padding: 8px;">{{ $religion }}</td>
            </tr>
        </table>

        <!-- Warning Section -->
        <div style="
            background: #fff9e6;
            border-top: 2px solid #f59e0b;
            border-bottom: 2px solid #f59e0b;
            padding: 15px;
            text-align: justify;
            font-size: 16px;
            margin-top: 10px;
        ">
            <strong>نص الإنذار:</strong><br>
            {{ $message }}
        </div>

        <!-- Date -->
        <div style="
            text-align: right;
            padding: 10px;
            font-size: 14px;
            color: #000;
        ">
            <strong>تاريخ الإصدار:</strong> {{ $issuedOnDay }}
        </div>

        <!-- Signatures -->
        <table style="
            width: 100%;
            border-collapse: collapse;
            margin-top: 15px;
            border-top: 2px solid #000;
        ">
            <tr>
                <td style="border: 1px solid #000; text-align: center; padding: 15px;">
                    <div style="font-weight: bold;">مسؤول شئون الطلاب</div>
                    <div style="margin-top: 10px; font-weight: bold;">{{ $studentAffairsOfficer }}</div>
                </td>
                <td style="border: 1px solid #000; text-align: center; padding: 15px;">
                    <div style="font-weight: bold;">وكيل المرحلة</div>
                    <div style="margin-top: 10px; font-weight: bold;">{{ $stageDeputy }}</div>
                </td>
                <td style="border: 1px solid #000; text-align: center; padding: 15px;">
                    <div style="font-weight: bold;">مدير المدرسة</div>
                    <div style="margin-top: 10px; font-weight: bold;">{{ $schoolPrincipal }}</div>
                </td>
            </tr>
        </table>

        <!-- Footer -->
        <div style="
            text-align: center;
            font-size: 12px;
            margin: 10px 0;
            border-top: 1px solid #000;
            padding-top: 5px;
            color: #444;
        ">
            {{ $administration }}
        </div>
    </div>
</div>
