<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>كارنيه الطالب</title>
    <style>
        @page {
            size: 85.6mm 53.98mm;
            margin: 0;
        }

        body {
            font-family: 'DejaVu Sans', sans-serif;
            margin: 0;
            padding: 0;
            direction: rtl;
            text-align: right;
            -webkit-print-color-adjust: exact;
            print-color-adjust: exact;
        }
    </style>
</head>
<body>
    <!-- Card Container - ID Card Size -->
    <div style="
        width: 85.6mm;
        height: 53.98mm;
        border: 3px solid #5a9f7e;
        border-radius: 10px;
        box-sizing: border-box;
        background: white;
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
        <table style="width: 100%; padding: 8px; height: 32mm;" cellpadding="0" cellspacing="0">
            <tr>
                <td style="width: 80px; text-align: center; padding: 5px; vertical-align: top;">
                    <!-- Student Photo -->
                    @if($student_photo)
                        <img src="{{ $student_photo }}" 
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
                            display: table-cell;
                            vertical-align: middle;
                            text-align: center;
                        ">
                            <span style="color: #999; font-size: 10px;">صورة</span>
                        </div>
                    @endif
                </td>
                <td style="padding: 0 8px; font-size: 11px; vertical-align: top;">
                    <!-- Student Info -->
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
                            ">{{ $student_name }}</td>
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
                            ">{{ $academic_year }}</td>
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
                        {{ $school_motto }}
                    </div>
                </td>
            </tr>
        </table>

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
                        <div style="font-size: 9px; font-weight: bold; color: white;">{{ $deputy_name }}</div>
                    </td>
                    <td style="
                        text-align: center;
                        padding: 2px;
                        width: 50%;
                    ">
                        <div style="font-size: 8px; color: white;">مدير المدرسة:</div>
                        <div style="font-size: 9px; font-weight: bold; color: white;">{{ $principal_name }}</div>
                    </td>
                </tr>
            </table>
        </div>
    </div>
</body>
</html>
