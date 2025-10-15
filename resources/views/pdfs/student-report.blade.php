<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>تقرير الطالب</title>
    <style>
        @font-face {
            font-family: 'Traditional Arabic';
            src: local('Traditional Arabic');
        }

        body {
            font-family: 'Traditional Arabic', Arial, sans-serif;
            direction: rtl;
            text-align: right;
            font-size: 12px;
            color: #000;
            background: white;
            padding: 0;
            margin: 0;
            line-height: 1.4;
        }

        .page-break {
            page-break-after: always;
        }

        .main-container {
            width: 100%;
            padding: 15px;
            box-sizing: border-box;
        }

        .header-section {
            text-align: center;
            margin-bottom: 20px;
            border-bottom: 3px solid #000;
            padding-bottom: 10px;
        }

        .header-title {
            font-size: 24px;
            font-weight: bold;
            color: #2563eb;
            margin-bottom: 5px;
        }

        .header-subtitle {
            font-size: 16px;
            color: #666;
        }

        .section-title {
            background: #2563eb;
            color: white;
            padding: 8px 15px;
            font-size: 16px;
            font-weight: bold;
            margin: 15px 0 10px 0;
            border-radius: 4px;
        }

        .info-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 15px;
        }

        .info-table td {
            border: 1px solid #ddd;
            padding: 8px;
        }

        .info-table .label {
            background: #f3f4f6;
            font-weight: bold;
            width: 30%;
        }

        .data-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 15px;
            font-size: 11px;
        }

        .data-table th {
            background: #e5e7eb;
            border: 1px solid #9ca3af;
            padding: 8px;
            font-weight: bold;
            text-align: center;
        }

        .data-table td {
            border: 1px solid #ddd;
            padding: 6px;
            text-align: center;
        }

        .data-table tr:nth-child(even) {
            background: #f9fafb;
        }

        .footer {
            text-align: center;
            margin-top: 30px;
            padding-top: 10px;
            border-top: 2px solid #000;
            font-size: 10px;
            color: #666;
        }

        .no-data {
            text-align: center;
            padding: 20px;
            color: #999;
            font-style: italic;
        }

        @page {
            margin: 15mm;
        }
    </style>
</head>
<body>
    <!-- الصفحة الأولى: بيانات الطالب -->
    <div class="main-container">
        <div class="header-section">
            <div class="header-title">تقرير شامل للطالب</div>
            <div class="header-subtitle">{{ $school ?? 'مدرسة الفردوس الرسمية المتميزة للغات' }}</div>
            <div class="header-subtitle">{{ $administration ?? 'إدارة غرب المنصورة التعليمية' }}</div>
        </div>

        <div class="section-title">📋 البيانات الشخصية</div>
        <table class="info-table">
            <tr>
                <td class="label">اسم الطالب:</td>
                <td>{{ $student_name }}</td>
                <td class="label">الرقم القومي:</td>
                <td>{{ $national_id }}</td>
            </tr>
            <tr>
                <td class="label">تاريخ الميلاد:</td>
                <td>{{ $birth_date }}</td>
                <td class="label">الديانة:</td>
                <td>{{ $religion }}</td>
            </tr>
            <tr>
                <td class="label">النوع:</td>
                <td>{{ $gender }}</td>
                <td class="label">رقم الهاتف:</td>
                <td>{{ $phone }}</td>
            </tr>
            <tr>
                <td class="label">العنوان:</td>
                <td colspan="3">{{ $address }}</td>
            </tr>
        </table>

        <div class="section-title">🎓 البيانات الدراسية</div>
        <table class="info-table">
            <tr>
                <td class="label">المرحلة:</td>
                <td>{{ $stage_name }}</td>
                <td class="label">الصف:</td>
                <td>{{ $grade_name }}</td>
            </tr>
            <tr>
                <td class="label">الفصل:</td>
                <td>{{ $classroom_name }}</td>
                <td class="label">العام الدراسي:</td>
                <td>{{ $academic_year }}</td>
            </tr>
        </table>

        <div class="section-title">👨‍👩‍👦 بيانات ولي الأمر</div>
        <table class="info-table">
            <tr>
                <td class="label">اسم الأب:</td>
                <td>{{ $father_name }}</td>
                <td class="label">وظيفة الأب:</td>
                <td>{{ $father_job }}</td>
            </tr>
            <tr>
                <td class="label">هاتف الأب:</td>
                <td>{{ $father_phone }}</td>
                <td class="label">اسم الأم:</td>
                <td>{{ $mother_name }}</td>
            </tr>
            <tr>
                <td class="label">هاتف الأم:</td>
                <td>{{ $mother_phone }}</td>
                <td class="label">ولي الأمر:</td>
                <td>{{ $guardian_name }}</td>
            </tr>
        </table>

        <div class="footer">
            تاريخ الطباعة: {{ now()->format('d/m/Y H:i') }}
        </div>
    </div>

    <!-- فاصل الصفحات -->
    <div class="page-break"></div>

    <!-- صفحة الإيصالات المالية -->
    @if($collections && $collections->count() > 0)
        <div class="main-container">
            <div class="header-section">
                <div class="header-title">💰 الإيصالات المالية</div>
                <div class="header-subtitle">{{ $student_name }}</div>
            </div>

            <table class="data-table">
                <thead>
                    <tr>
                        <th style="width: 10%">#</th>
                        <th style="width: 20%">التاريخ</th>
                        <th style="width: 20%">المبلغ</th>
                        <th style="width: 50%">البيان</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($collections as $collection)
                        <tr>
                            <td>{{ $collection['receipt_number'] }}</td>
                            <td>{{ $collection['date'] }}</td>
                            <td>{{ $collection['amount'] }} جنيه</td>
                            <td>{{ $collection['description'] }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>

            <div class="footer">
                {{ $school ?? 'مدرسة الفردوس الرسمية المتميزة للغات' }}<br>
                {{ $administration ?? 'إدارة غرب المنصورة التعليمية' }}
            </div>
        </div>
        <div class="page-break"></div>
    @endif

    <!-- صفحة سجل الغياب -->
    @if($absences && $absences->count() > 0)
        <div class="main-container">
            <div class="header-section">
                <div class="header-title">📅 سجل الغياب</div>
                <div class="header-subtitle">{{ $student_name }}</div>
            </div>

            <table class="data-table">
                <thead>
                    <tr>
                        <th style="width: 10%">#</th>
                        <th style="width: 30%">التاريخ</th>
                        <th style="width: 60%">السبب</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($absences as $index => $absence)
                        <tr>
                            <td>{{ $index + 1 }}</td>
                            <td>{{ $absence['date'] }}</td>
                            <td>{{ $absence['reason'] }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>

            <div class="footer">
                {{ $school ?? 'مدرسة الفردوس الرسمية المتميزة للغات' }}<br>
                {{ $administration ?? 'إدارة غرب المنصورة التعليمية' }}
            </div>
        </div>
        <div class="page-break"></div>
    @endif

    <!-- صفحة الإنذارات -->
    @if($warnings && $warnings->count() > 0)
        <div class="main-container">
            <div class="header-section">
                <div class="header-title">⚠️ الإنذارات</div>
                <div class="header-subtitle">{{ $student_name }}</div>
            </div>

            <table class="data-table">
                <thead>
                    <tr>
                        <th style="width: 10%">#</th>
                        <th style="width: 30%">التاريخ</th>
                        <th style="width: 60%">السبب</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($warnings as $index => $warning)
                        <tr>
                            <td>{{ $index + 1 }}</td>
                            <td>{{ $warning['date'] }}</td>
                            <td>{{ $warning['reason'] }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>

            <div class="footer">
                {{ $school ?? 'مدرسة الفردوس الرسمية المتميزة للغات' }}<br>
                {{ $administration ?? 'إدارة غرب المنصورة التعليمية' }}
            </div>
        </div>
        <div class="page-break"></div>
    @endif

    <!-- صفحة التقييمات -->
    @if($evaluations && $evaluations->count() > 0)
        <div class="main-container">
            <div class="header-section">
                <div class="header-title">📊 التقييمات</div>
                <div class="header-subtitle">{{ $student_name }}</div>
            </div>

            <table class="data-table">
                <thead>
                    <tr>
                        <th style="width: 5%">#</th>
                        <th style="width: 20%">المادة</th>
                        <th style="width: 10%">الأسبوع</th>
                        <th style="width: 13%">الأسبوعي</th>
                        <th style="width: 13%">متوسط الشهري</th>
                        <th style="width: 13%">النهائي</th>
                        <th style="width: 13%">الإجمالي</th>
                        <th style="width: 13%">النتيجة</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($evaluations as $index => $evaluation)
                        <tr>
                            <td>{{ $index + 1 }}</td>
                            <td>{{ $evaluation['subject'] }}</td>
                            <td>{{ $evaluation['week_number'] }}</td>
                            <td>{{ $evaluation['weekly_total'] }}</td>
                            <td>{{ $evaluation['midterm_avg'] }}</td>
                            <td>{{ $evaluation['final_exam'] }}</td>
                            <td>{{ $evaluation['total'] }}</td>
                            <td>{{ $evaluation['result'] }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>

            <div class="footer">
                {{ $school ?? 'مدرسة الفردوس الرسمية المتميزة للغات' }}<br>
                {{ $administration ?? 'إدارة غرب المنصورة التعليمية' }}
            </div>
        </div>
        <div class="page-break"></div>
    @endif

    <!-- صفحة التقييمات الأسبوعية -->
    @if($weeklyEvaluations && $weeklyEvaluations->count() > 0)
        <div class="main-container">
            <div class="header-section">
                <div class="header-title">📅 التقييمات الأسبوعية</div>
                <div class="header-subtitle">{{ $student_name }}</div>
            </div>

            <table class="data-table">
                <thead>
                    <tr>
                        <th style="width: 10%">#</th>
                        <th style="width: 30%">التاريخ</th>
                        <th style="width: 30%">الأسبوع</th>
                        <th style="width: 30%">التقييم</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($weeklyEvaluations as $index => $evaluation)
                        <tr>
                            <td>{{ $index + 1 }}</td>
                            <td>{{ $evaluation['date'] }}</td>
                            <td>{{ $evaluation['week'] }}</td>
                            <td>{{ $evaluation['evaluation'] }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>

            <div class="footer">
                {{ $school ?? 'مدرسة الفردوس الرسمية المتميزة للغات' }}<br>
                {{ $administration ?? 'إدارة غرب المنصورة التعليمية' }}
            </div>
        </div>
        <div class="page-break"></div>
    @endif

    <!-- صفحة النتائج -->
    @if($results && $results->count() > 0)
        <div class="main-container">
            <div class="header-section">
                <div class="header-title">📈 النتائج</div>
                <div class="header-subtitle">{{ $student_name }}</div>
            </div>

            <table class="data-table">
                <thead>
                    <tr>
                        <th style="width: 10%">#</th>
                        <th style="width: 25%">التاريخ</th>
                        <th style="width: 35%">المادة</th>
                        <th style="width: 15%">الدرجة</th>
                        <th style="width: 15%">الإجمالي</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($results as $index => $result)
                        <tr>
                            <td>{{ $index + 1 }}</td>
                            <td>{{ $result['date'] }}</td>
                            <td>{{ $result['subject'] }}</td>
                            <td>{{ $result['grade'] }}</td>
                            <td>{{ $result['total'] }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>

            <div class="footer">
                {{ $school ?? 'مدرسة الفردوس الرسمية المتميزة للغات' }}<br>
                {{ $administration ?? 'إدارة غرب المنصورة التعليمية' }}
            </div>
        </div>
        <div class="page-break"></div>
    @endif

    <!-- صفحة خطابات التأمين الصحي -->
    @if($healthInsuranceLetters && $healthInsuranceLetters->count() > 0)
        <div class="main-container">
            <div class="header-section">
                <div class="header-title">🏥 خطابات التأمين الصحي</div>
                <div class="header-subtitle">{{ $student_name }}</div>
            </div>

            <table class="data-table">
                <thead>
                    <tr>
                        <th style="width: 10%">#</th>
                        <th style="width: 45%">التاريخ</th>
                        <th style="width: 45%">العام الدراسي</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($healthInsuranceLetters as $index => $letter)
                        <tr>
                            <td>{{ $index + 1 }}</td>
                            <td>{{ $letter['date'] }}</td>
                            <td>{{ $letter['academic_year'] }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>

            <div class="footer">
                {{ $school ?? 'مدرسة الفردوس الرسمية المتميزة للغات' }}<br>
                {{ $administration ?? 'إدارة غرب المنصورة التعليمية' }}
            </div>
        </div>
        <div class="page-break"></div>
    @endif

    <!-- صفحة استدعاءات ولي الأمر -->
    @if($parentSummons && $parentSummons->count() > 0)
        <div class="main-container">
            <div class="header-section">
                <div class="header-title">📞 استدعاءات ولي الأمر</div>
                <div class="header-subtitle">{{ $student_name }}</div>
            </div>

            <table class="data-table">
                <thead>
                    <tr>
                        <th style="width: 10%">#</th>
                        <th style="width: 30%">التاريخ</th>
                        <th style="width: 60%">السبب</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($parentSummons as $index => $summon)
                        <tr>
                            <td>{{ $index + 1 }}</td>
                            <td>{{ $summon['date'] }}</td>
                            <td>{{ $summon['reason'] }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>

            <div class="footer">
                {{ $school ?? 'مدرسة الفردوس الرسمية المتميزة للغات' }}<br>
                {{ $administration ?? 'إدارة غرب المنصورة التعليمية' }}
            </div>
        </div>
        <div class="page-break"></div>
    @endif

    <!-- صفحة تصاريح الخروج -->
    @if($studentExitPermits && $studentExitPermits->count() > 0)
        <div class="main-container">
            <div class="header-section">
                <div class="header-title">🚪 تصاريح الخروج</div>
                <div class="header-subtitle">{{ $student_name }}</div>
            </div>

            <table class="data-table">
                <thead>
                    <tr>
                        <th style="width: 10%">#</th>
                        <th style="width: 30%">التاريخ</th>
                        <th style="width: 60%">السبب</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($studentExitPermits as $index => $permit)
                        <tr>
                            <td>{{ $index + 1 }}</td>
                            <td>{{ $permit['date'] }}</td>
                            <td>{{ $permit['reason'] }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>

            <div class="footer">
                {{ $school ?? 'مدرسة الفردوس الرسمية المتميزة للغات' }}<br>
                {{ $administration ?? 'إدارة غرب المنصورة التعليمية' }}
            </div>
        </div>
        <div class="page-break"></div>
    @endif

    <!-- صفحة الجداول الدراسية -->
    @if($timetables && $timetables->count() > 0)
        <div class="main-container">
            <div class="header-section">
                <div class="header-title">📅 الجدول الدراسي</div>
                <div class="header-subtitle">{{ $student_name }}</div>
            </div>

            <table class="data-table">
                <thead>
                    <tr>
                        <th style="width: 10%">#</th>
                        <th style="width: 20%">اليوم</th>
                        <th style="width: 20%">الحصة</th>
                        <th style="width: 30%">المادة</th>
                        <th style="width: 20%">المعلم</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($timetables as $index => $timetable)
                        <tr>
                            <td>{{ $index + 1 }}</td>
                            <td>{{ $timetable['day'] }}</td>
                            <td>{{ $timetable['period'] }}</td>
                            <td>{{ $timetable['subject'] }}</td>
                            <td>{{ $timetable['teacher'] }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>

            <div class="footer">
                {{ $school ?? 'مدرسة الفردوس الرسمية المتميزة للغات' }}<br>
                {{ $administration ?? 'إدارة غرب المنصورة التعليمية' }}
            </div>
        </div>
        <div class="page-break"></div>
    @endif

    <!-- صفحة المستندات المطبوعة -->
    @if($printDocuments && $printDocuments->count() > 0)
        <div class="main-container">
            <div class="header-section">
                <div class="header-title">📄 المستندات المطبوعة (إثبات القيد)</div>
                <div class="header-subtitle">{{ $student_name }}</div>
            </div>

            <table class="data-table">
                <thead>
                    <tr>
                        <th style="width: 10%">#</th>
                        <th style="width: 30%">التاريخ</th>
                        <th style="width: 30%">العام الدراسي</th>
                        <th style="width: 30%">الحالة</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($printDocuments as $index => $document)
                        <tr>
                            <td>{{ $index + 1 }}</td>
                            <td>{{ $document['date'] }}</td>
                            <td>{{ $document['academic_year'] }}</td>
                            <td>{{ $document['status'] }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>

            <div class="footer">
                {{ $school ?? 'مدرسة الفردوس الرسمية المتميزة للغات' }}<br>
                {{ $administration ?? 'إدارة غرب المنصورة التعليمية' }}
            </div>
        </div>
        <div class="page-break"></div>
    @endif

    <!-- صفحة تسليم الكتب -->
    @if($bookDeliveryStudents && $bookDeliveryStudents->count() > 0)
        <div class="main-container">
            <div class="header-section">
                <div class="header-title">📚 تسليم الكتب</div>
                <div class="header-subtitle">{{ $student_name }}</div>
            </div>

            <table class="data-table">
                <thead>
                    <tr>
                        <th style="width: 10%">#</th>
                        <th style="width: 25%">التاريخ</th>
                        <th style="width: 35%">اسم الكتاب</th>
                        <th style="width: 15%">الكمية</th>
                        <th style="width: 15%">الحالة</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($bookDeliveryStudents as $index => $delivery)
                        <tr>
                            <td>{{ $index + 1 }}</td>
                            <td>{{ $delivery['date'] }}</td>
                            <td>{{ $delivery['book_name'] }}</td>
                            <td>{{ $delivery['quantity'] }}</td>
                            <td>{{ $delivery['status'] }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>

            <div class="footer">
                {{ $school ?? 'مدرسة الفردوس الرسمية المتميزة للغات' }}<br>
                {{ $administration ?? 'إدارة غرب المنصورة التعليمية' }}
            </div>
        </div>
    @endif
</body>
</html>
