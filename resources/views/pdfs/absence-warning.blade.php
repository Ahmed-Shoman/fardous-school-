<!DOCTYPE html>
<html lang="ar" dir="rtl">

<head>
    <meta charset="UTF-8">
    <title>إنذار غياب</title>
    <style>
        @font-face {
            font-family: 'Traditional Arabic';
            src: local('Traditional Arabic');
        }

        body {
            font-family: 'Traditional Arabic', Arial, sans-serif;
            direction: rtl;
            text-align: right;
            font-size: 14px;
            color: #000;
            background: white;
            padding: 0;
            margin: 0;
            line-height: 1.5;
        }

        .main-container {
            width: 100%;
            max-width: 800px;
            margin: 0 auto;
            border: 2px solid #000;
            position: relative;
            box-sizing: border-box;
        }

        .header-section {
            width: 100%;
            border-bottom: 2px solid #000;
        }

        .title-section {
            background: #a6e9ff;
            text-align: center;
            padding: 15px 5px;
            font-weight: bold;
        }

        .main-title {
            font-size: 22px;
            margin-bottom: 5px;
        }

        .sub-title {
            font-size: 18px;
        }

        .school-header {
            background: #e0e0e0;
            text-align: center;
            padding: 10px;
            font-weight: bold;
            font-size: 16px;
            border-bottom: 2px solid #000;
        }

        .info-table {
            width: 100%;
            border-collapse: collapse;
            margin: 10px 0;
        }

        .info-table td {
            border: 1px solid #000;
            padding: 8px 5px;
            text-align: center;
            font-size: 16px;
        }

        .label-cell {
            background: #f2f2f2;
            font-weight: bold;
            width: 25%;
        }

        .content-cell {
            background: white;
        }

        .warning-section {
            background: #fff9e6;
            border-top: 2px solid #f59e0b;
            border-bottom: 2px solid #f59e0b;
            padding: 15px;
            text-align: justify;
            margin-top: 10px;
            font-size: 16px;
        }

        .signatures-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 15px;
            border-top: 2px solid #000;
        }

        .signatures-table td {
            border: 1px solid #000;
            text-align: center;
            padding: 15px 5px;
            vertical-align: bottom;
            height: 70px;
            font-size: 18px;
        }

        .signature-label {
            font-weight: bold;
            margin-bottom: 10px;
        }

        .signature-name {
            font-weight: bold;
            margin-top: 5px;
        }

        .date-stamp {
            text-align: right;
            padding: 10px;
            font-size: 14px;
            color: #333;
        }

        .footer-note {
            text-align: center;
            font-size: 12px;
            margin: 10px 0;
            border-top: 1px solid #000;
            padding-top: 5px;
            color: #444;
        }
    </style>
</head>

<body>
    <div class="main-container">
        <div class="header-section">
            <div class="title-section">
                <div class="main-title">إنذار</div>
                <div class="sub-title">غياب</div>
            </div>
        </div>

        <div class="school-header">
            {{ $school_name }}<br>
            العام الدراسي: {{ $academic_year }}
        </div>

        <table class="info-table">
            <tr>
                <td class="label-cell">اسم الطالب:</td>
                <td class="content-cell">{{ $student_name }}</td>
                <td class="label-cell">المرحلة:</td>
                <td class="content-cell">{{ $stage_name ?? '' }}</td>
            </tr>
            <tr>
                <td class="label-cell">الصف:</td>
                <td class="content-cell">{{ $grade_name }}</td>
                <td class="label-cell">تاريخ الميلاد:</td>
                <td class="content-cell">{{ $birth_date }}</td>
            </tr>
            <tr>
                <td class="label-cell">ولي الأمر:</td>
                <td class="content-cell">{{ $parent_name }}</td>
                <td class="label-cell">الرقم القومي:</td>
                <td class="content-cell">{{ $national_id }}</td>
            </tr>
            <tr>
                <td class="label-cell">الديانة:</td>
                <td class="content-cell" colspan="3">{{ $religion }}</td>
            </tr>
        </table>

        <div class="warning-section">
            <strong>نص الإنذار:</strong><br>
            {{ $message }}
        </div>

        <div class="date-stamp">
            <strong>تاريخ الإصدار:</strong> {{ $issued_on_day }}
        </div>

        <table class="signatures-table">
            <tr>
                <td>
                    <div class="signature-label">مسؤول شئون الطلاب</div>
                    <div class="signature-name">{{ $student_affairs_officer }}</div>
                </td>
                <td>
                    <div class="signature-label">وكيل المرحلة</div>
                    <div class="signature-name">{{ $stage_deputy }}</div>
                </td>
                <td>
                    <div class="signature-label">مدير المدرسة</div>
                    <div class="signature-name">{{ $school_principal }}</div>
                </td>
            </tr>
        </table>

        <div class="footer-note">
            {{ $administration }}
        </div>
    </div>
</body>

</html>
