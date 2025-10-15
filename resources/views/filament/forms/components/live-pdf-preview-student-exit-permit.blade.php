@php
$studentName = $this->data['student_name'] ?? '.....................';
$gradeName = $this->data['grade_name'] ?? '.....................';
$classroomName = $this->data['classroom_name'] ?? '.....................';
$school = $this->data['school'] ?? 'مدرسة الفردوس الرسمية المتميزة للغات';
$academicYear = $this->data['academic_year'] ?? now()->format('Y') . '/' . now()->addYear()->format('Y');
$exitDate = $this->data['exit_date'] ?? now()->format('d/m/Y');
$reason = $this->data['reason'] ?? 'للأهمية';
$parentSignature = $this->data['parent_signature'] ?? '';
$stageDeputy = $this->data['stage_deputy'] ?? 'مروة حامد';
$schoolPrincipal = $this->data['school_principal'] ?? 'مروة حامد';
$administration = $this->data['administration'] ?? 'إدارة غرب المنصورة التعليمية';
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
                <div style="font-size: 22px; margin-bottom: 5px;">تصريح</div>
                <div style="font-size: 18px;">خروج طالب</div>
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
            {{ $school }}<br>
            العام الدراسي: {{ $academicYear }}
        </div>

        <!-- Student Info -->
        <table style="width: 100%; border-collapse: collapse; margin: 10px 0;">
            <tr>
                <td style="background: #f2f2f2; font-weight: bold; border: 1px solid #000; padding: 8px; text-align: center; font-size: 16px;">اسم الطالب:</td>
                <td style="border: 1px solid #000; padding: 8px; text-align: center; font-size: 16px;">{{ $studentName }}</td>
                <td style="background: #f2f2f2; font-weight: bold; border: 1px solid #000; padding: 8px; text-align: center; font-size: 16px;">الصف:</td>
                <td style="border: 1px solid #000; padding: 8px; text-align: center; font-size: 16px;">{{ $gradeName }}</td>
            </tr>
            <tr>
                <td style="background: #f2f2f2; font-weight: bold; border: 1px solid #000; padding: 8px; text-align: center; font-size: 16px;">الفصل:</td>
                <td style="border: 1px solid #000; padding: 8px; text-align: center; font-size: 16px;">{{ $classroomName }}</td>
                <td style="background: #f2f2f2; font-weight: bold; border: 1px solid #000; padding: 8px; text-align: center; font-size: 16px;">تاريخ الخروج:</td>
                <td style="border: 1px solid #000; padding: 8px; text-align: center; font-size: 16px;">{{ $exitDate }}</td>
            </tr>
        </table>

        <!-- Reason Section -->
        <div style="
            background: #fff9e6;
            border-top: 2px solid #f59e0b;
            border-bottom: 2px solid #f59e0b;
            padding: 15px;
            text-align: center;
            font-size: 16px;
            margin-top: 10px;
            font-weight: bold;
        ">
            <strong>سبب الخروج:</strong><br>
            {{ $reason }}
        </div>

        <!-- Date -->
        <div style="
            text-align: right;
            padding: 10px;
            font-size: 14px;
            color: #000;
        ">
            <strong>تاريخ الإصدار:</strong> {{ now()->format('d/m/Y') }}
        </div>

        <!-- Signatures -->
        <table style="
            width: 100%;
            border-collapse: collapse;
            margin-top: 15px;
            border-top: 2px solid #000;
        ">
            <tr>
                <td style="border: 1px solid #000; text-align: center; padding: 15px; vertical-align: bottom; height: 70px; font-size: 18px;">
                    <div style="font-weight: bold; margin-bottom: 10px;">ولي الأمر</div>
                    <div style="font-weight: bold; margin-top: 5px;">{{ $parentSignature }}</div>
                </td>
                <td style="border: 1px solid #000; text-align: center; padding: 15px; vertical-align: bottom; height: 70px; font-size: 18px;">
                    <div style="font-weight: bold; margin-bottom: 10px;">وكيل المرحلة</div>
                    <div style="font-weight: bold; margin-top: 5px;">{{ $stageDeputy }}</div>
                </td>
                <td style="border: 1px solid #000; text-align: center; padding: 15px; vertical-align: bottom; height: 70px; font-size: 18px;">
                    <div style="font-weight: bold; margin-bottom: 10px;">مدير المدرسة</div>
                    <div style="font-weight: bold; margin-top: 5px;">{{ $schoolPrincipal }}</div>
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