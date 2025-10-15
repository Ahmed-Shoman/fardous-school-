@php
$studentName = $this->data['student_name'] ?? '.....................';
$school = 'مدرسة الفردوس الرسمية المتميزة للغات';
$gradeName = $this->data['grade_name'] ?? '............';
$classroomName = $this->data['classroom_name'] ?? '............';
$class = ($this->data['grade_name'] ?? false) ? ($gradeName . ' - ' . $classroomName) : '.....................';
$academicYear = $this->data['academic_year'] ?? now()->format('Y') . '/' . now()->addYear()->format('Y');
$schoolMotto = $this->data['school_motto'] ?? 'العلم أساس التقدم';
$deputyName = 'ياسر صلاح';
$principalName = 'حنان';

// Handle student photo
$studentPhotoData = $this->data['student_photo'] ?? null;
$studentPhotoUrl = null;

if ($studentPhotoData) {
    // If it's an array, get the first item safely
    if (is_array($studentPhotoData)) {
        $studentPhotoData = reset($studentPhotoData) ?: null;
    }
    
    // Get the photo URL
    if ($studentPhotoData) {
        // For TemporaryUploadedFile objects (during upload)
        if (is_object($studentPhotoData)) {
            try {
                $studentPhotoUrl = $studentPhotoData->temporaryUrl();
            } catch (\Exception $e) {
                // Silent fail
            }
        } 
        // For string paths (saved files)
        elseif (is_string($studentPhotoData)) {
            $studentPhotoUrl = \Storage::url($studentPhotoData);
        }
    }
}
@endphp

<div style="
    font-family: 'Traditional Arabic', Arial, sans-serif;
    direction: rtl;
    text-align: right;
    color: #000;
    background: #f5f5f5;
    padding: 20px;
    margin: 0;
">
    <!-- Card Container - ID Card Size -->
    <div style="
        width: 350px;
        height: 220px;
        margin: 0 auto;
        border: 3px solid #5a9f7e;
        border-radius: 10px;
        box-sizing: border-box;
        background: white;
        box-shadow: 0 4px 8px rgba(0,0,0,0.2);
        overflow: hidden;
    ">
        <!-- Header -->
        <div style="
            background: linear-gradient(135deg, #5a9f7e 0%, #4a8f6e 100%);
            text-align: center;
            padding: 8px 5px;
            border-bottom: 2px solid #5a9f7e;
        ">
            <div style="
                font-size: 14px;
                font-weight: bold;
                color: white;
                text-shadow: 1px 1px 2px rgba(0,0,0,0.3);
            ">الكارنيه المدرسي</div>
        </div>

        <!-- Main Content -->
        <div style="display: flex; padding: 8px; height: calc(100% - 70px);">
            <!-- Student Photo -->
            <div style="
                width: 80px;
                text-align: center;
                padding: 5px;
            ">
                @if($studentPhotoUrl)
                    <img src="{{ $studentPhotoUrl }}" 
                         alt="صورة" 
                         style="
                             width: 70px;
                             height: 85px;
                             object-fit: cover;
                             border-radius: 5px;
                             border: 3px solid #5a9f7e;
                         ">
                @else
                    <div style="
                        width: 70px;
                        height: 85px;
                        background: #e0e0e0;
                        border-radius: 5px;
                        border: 3px solid #5a9f7e;
                        display: flex;
                        align-items: center;
                        justify-content: center;
                    ">
                        <span style="color: #999; font-size: 10px;">صورة</span>
                    </div>
                @endif
            </div>

            <!-- Student Info -->
            <div style="flex: 1; padding: 0 8px; font-size: 11px;">
                <table style="width: 100%; border-collapse: collapse;">
                    <tr>
                        <td style="
                            background: linear-gradient(135deg, #5a9f7e 0%, #4a8f6e 100%);
                            color: white;
                            font-weight: bold;
                            padding: 4px 6px;
                            border: 1px solid #000;
                            font-size: 10px;
                        ">اسم الطالب:</td>
                        <td style="
                            border: 1px solid #000;
                            padding: 4px 6px;
                            background: white;
                            font-size: 10px;
                        ">{{ $studentName }}</td>
                    </tr>
                    <tr>
                        <td style="
                            background: linear-gradient(135deg, #5a9f7e 0%, #4a8f6e 100%);
                            color: white;
                            font-weight: bold;
                            padding: 4px 6px;
                            border: 1px solid #000;
                            font-size: 10px;
                        ">المدرسة:</td>
                        <td style="
                            border: 1px solid #000;
                            padding: 4px 6px;
                            background: white;
                            font-size: 9px;
                        ">{{ $school }}</td>
                    </tr>
                    <tr>
                        <td style="
                            background: linear-gradient(135deg, #5a9f7e 0%, #4a8f6e 100%);
                            color: white;
                            font-weight: bold;
                            padding: 4px 6px;
                            border: 1px solid #000;
                            font-size: 10px;
                        ">الصف:</td>
                        <td style="
                            border: 1px solid #000;
                            padding: 4px 6px;
                            background: white;
                            font-size: 10px;
                        ">{{ $class }}</td>
                    </tr>
                    <tr>
                        <td style="
                            background: linear-gradient(135deg, #5a9f7e 0%, #4a8f6e 100%);
                            color: white;
                            font-weight: bold;
                            padding: 4px 6px;
                            border: 1px solid #000;
                            font-size: 10px;
                        ">العام الدراسي:</td>
                        <td style="
                            border: 1px solid #000;
                            padding: 4px 6px;
                            background: white;
                            font-size: 10px;
                        ">{{ $academicYear }}</td>
                    </tr>
                </table>

                <!-- School Motto -->
                <div style="
                    margin-top: 5px;
                    padding: 4px;
                    background: linear-gradient(135deg, #d4edda 0%, #c3e6cb 100%);
                    text-align: center;
                    font-weight: bold;
                    font-size: 9px;
                    border-radius: 3px;
                    color: #2d6a4f;
                ">
                    {{ $schoolMotto }}
                </div>
            </div>
        </div>

        <!-- Footer -->
        <div style="
            background: linear-gradient(135deg, #5a9f7e 0%, #4a8f6e 100%);
            padding: 4px;
            border-top: 1px solid #000;
        ">
            <table style="width: 100%; border-collapse: collapse;">
                <tr>
                    <td style="
                        text-align: center;
                        padding: 2px;
                        width: 50%;
                        border-left: 1px solid white;
                    ">
                        <div style="font-size: 8px; color: white;">وكيل المدرسة:</div>
                        <div style="font-size: 9px; font-weight: bold; color: white;">{{ $deputyName }}</div>
                    </td>
                    <td style="
                        text-align: center;
                        padding: 2px;
                        width: 50%;
                    ">
                        <div style="font-size: 8px; color: white;">مدير المدرسة:</div>
                        <div style="font-size: 9px; font-weight: bold; color: white;">{{ $principalName }}</div>
                    </td>
                </tr>
            </table>
        </div>
    </div>
</div>
