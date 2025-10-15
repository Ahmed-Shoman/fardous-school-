<?php

namespace App\Filament\Resources;

use App\Filament\Resources\StudentEvaluationResource\Pages;
use App\Models\StudentEvaluation;
use App\Models\Grade;
use App\Models\Classroom;
use App\Models\User;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Tables\Enums\FiltersLayout;
use Filament\Tables\Actions\Action;
use Filament\Notifications\Notification;
use Filament\Infolists;
use Filament\Infolists\Infolist;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\StudentEvaluationExport;

class StudentEvaluationResource extends Resource
{
    protected static ?string $model = StudentEvaluation::class;
    protected static bool $shouldRegisterNavigation=false;

    protected static ?string $navigationLabel = 'سجل التقييد الشامل';
    protected static ?string $modelLabel = 'تقييم طالب';
    protected static ?string $pluralModelLabel = 'سجل التقييد الشامل';
    protected static ?string $navigationIcon = 'heroicon-o-academic-cap';
    protected static ?string $navigationGroup = 'التقييمات';

    public static function getNavigationBadge(): ?string
    {
        return (string) static::getModel()::count();
    }

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make('معلومات الطالب')
                    ->schema([
                        Forms\Components\Select::make('user_id')
                            ->label('اسم الطالب')
                            ->relationship('user', 'name')
                            ->searchable()
                            ->preload()
                            ->required()
                            ->reactive()
                            ->afterStateUpdated(function ($state, callable $set) {
                                if ($state) {
                                    $user = User::find($state);
                                    if ($user) {
                                        $set('grade_id', $user->grade_id);
                                        $set('classroom_id', $user->classroom_id);
                                    }
                                }
                            }),

                        Forms\Components\Select::make('grade_id')
                            ->label('الصف')
                            ->relationship('grade', 'grade_name')
                            ->searchable()
                            ->preload(),

                        Forms\Components\Select::make('classroom_id')
                            ->label('الفصل')
                            ->options(function (callable $get) {
                                $gradeId = $get('grade_id');
                                if (!$gradeId) return [];
                                return Classroom::where('grade_id', $gradeId)->pluck('name', 'id');
                            })
                            ->searchable()
                            ->preload(),

                        Forms\Components\TextInput::make('academic_year')
                            ->label('العام الدراسي')
                            ->default('2025/2026')
                            ->required(),

                        Forms\Components\Select::make('term')
                            ->label('الترم')
                            ->options([
                                'الترم الأول' => 'الترم الأول',
                                'الترم الثاني' => 'الترم الثاني',
                            ])
                            ->default('الترم الأول')
                            ->required(),

                        Forms\Components\Select::make('subject')
                            ->label('المادة')
                            ->options([
                                'اللغة العربية' => 'اللغة العربية',
                                'التربية الدينية' => 'التربية الدينية',
                                'اللغة الانجليزية' => 'اللغة الانجليزية',
                                'الرياضيات' => 'الرياضيات',
                                'الدراسات الاجتماعية' => 'الدراسات الاجتماعية',
                                'العلوم' => 'العلوم',
                                'التكنولوجيا' => 'التكنولوجيا',
                                'المهارات المهنية' => 'المهارات المهنية',
                                'ICT' => 'ICT',
                                'هندسة' => 'هندسة',
                                'رياضيات باللغة الانجليزية' => 'رياضيات باللغة الانجليزية',
                                'القيم واحترام الآخر' => 'القيم واحترام الآخر',
                            ])
                            ->searchable()
                            ->required(),
                    ])->columns(3),

                Forms\Components\Section::make('تقييمات شهر أكتوبر')
                    ->description('الدرجة من 5 لكل أسبوع')
                    ->schema([
                        Forms\Components\TextInput::make('october_week1')
                            ->label('الأسبوع الأول')
                            ->numeric()
                            ->default(0)
                            ->minValue(0)
                            ->maxValue(5)
                            ->required(),

                        Forms\Components\TextInput::make('october_week2')
                            ->label('الأسبوع الثاني')
                            ->numeric()
                            ->default(0)
                            ->minValue(0)
                            ->maxValue(5)
                            ->required(),

                        Forms\Components\TextInput::make('october_week3')
                            ->label('الأسبوع الثالث')
                            ->numeric()
                            ->default(0)
                            ->minValue(0)
                            ->maxValue(5)
                            ->required(),

                        Forms\Components\TextInput::make('october_week4')
                            ->label('الأسبوع الرابع')
                            ->numeric()
                            ->default(0)
                            ->minValue(0)
                            ->maxValue(5)
                            ->required(),

                        Forms\Components\TextInput::make('october_week5')
                            ->label('الأسبوع الخامس')
                            ->numeric()
                            ->default(0)
                            ->minValue(0)
                            ->maxValue(5)
                            ->required(),

                        Forms\Components\Placeholder::make('october_total')
                            ->label('المجموع')
                            ->content(fn ($get) =>
                                ($get('october_week1') ?? 0) +
                                ($get('october_week2') ?? 0) +
                                ($get('october_week3') ?? 0) +
                                ($get('october_week4') ?? 0) +
                                ($get('october_week5') ?? 0)
                            ),
                    ])->columns(6)->collapsible(),

                Forms\Components\Section::make('تقييمات شهر نوفمبر')
                    ->description('الدرجة من 5 لكل أسبوع')
                    ->schema([
                        Forms\Components\TextInput::make('november_week1')
                            ->label('الأسبوع الأول')
                            ->numeric()
                            ->default(0)
                            ->minValue(0)
                            ->maxValue(5)
                            ->required(),

                        Forms\Components\TextInput::make('november_week2')
                            ->label('الأسبوع الثاني')
                            ->numeric()
                            ->default(0)
                            ->minValue(0)
                            ->maxValue(5)
                            ->required(),

                        Forms\Components\TextInput::make('november_week3')
                            ->label('الأسبوع الثالث')
                            ->numeric()
                            ->default(0)
                            ->minValue(0)
                            ->maxValue(5)
                            ->required(),

                        Forms\Components\TextInput::make('november_week4')
                            ->label('الأسبوع الرابع')
                            ->numeric()
                            ->default(0)
                            ->minValue(0)
                            ->maxValue(5)
                            ->required(),

                        Forms\Components\TextInput::make('november_week5')
                            ->label('الأسبوع الخامس')
                            ->numeric()
                            ->default(0)
                            ->minValue(0)
                            ->maxValue(5)
                            ->required(),

                        Forms\Components\Placeholder::make('november_total')
                            ->label('المجموع')
                            ->content(fn ($get) =>
                                ($get('november_week1') ?? 0) +
                                ($get('november_week2') ?? 0) +
                                ($get('november_week3') ?? 0) +
                                ($get('november_week4') ?? 0) +
                                ($get('november_week5') ?? 0)
                            ),
                    ])->columns(6)->collapsible(),

                Forms\Components\Section::make('تقييمات شهر ديسمبر')
                    ->description('الدرجة من 5 لكل أسبوع')
                    ->schema([
                        Forms\Components\TextInput::make('december_week1')
                            ->label('الأسبوع الأول')
                            ->numeric()
                            ->default(0)
                            ->minValue(0)
                            ->maxValue(5)
                            ->required(),

                        Forms\Components\TextInput::make('december_week2')
                            ->label('الأسبوع الثاني')
                            ->numeric()
                            ->default(0)
                            ->minValue(0)
                            ->maxValue(5)
                            ->required(),

                        Forms\Components\TextInput::make('december_week3')
                            ->label('الأسبوع الثالث')
                            ->numeric()
                            ->default(0)
                            ->minValue(0)
                            ->maxValue(5)
                            ->required(),

                        Forms\Components\TextInput::make('december_week4')
                            ->label('الأسبوع الرابع')
                            ->numeric()
                            ->default(0)
                            ->minValue(0)
                            ->maxValue(5)
                            ->required(),

                        Forms\Components\TextInput::make('december_week5')
                            ->label('الأسبوع الخامس')
                            ->numeric()
                            ->default(0)
                            ->minValue(0)
                            ->maxValue(5)
                            ->required(),

                        Forms\Components\Placeholder::make('december_total')
                            ->label('المجموع')
                            ->content(fn ($get) =>
                                ($get('december_week1') ?? 0) +
                                ($get('december_week2') ?? 0) +
                                ($get('december_week3') ?? 0) +
                                ($get('december_week4') ?? 0) +
                                ($get('december_week5') ?? 0)
                            ),
                    ])->columns(6)->collapsible(),

                Forms\Components\Section::make('ملاحظات')
                    ->schema([
                        Forms\Components\Textarea::make('notes')
                            ->label('ملاحظات')
                            ->rows(3)
                            ->columnSpanFull(),
                    ]),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('user.name')
                    ->label('اسم الطالب')
                    ->searchable()
                    ->sortable(),

                Tables\Columns\TextColumn::make('grade.grade_name')
                    ->label('الصف')
                    ->badge()
                    ->color('info')
                    ->sortable(),

                Tables\Columns\TextColumn::make('classroom.name')
                    ->label('الفصل')
                    ->badge()
                    ->color('warning')
                    ->sortable(),

                Tables\Columns\TextColumn::make('subject')
                    ->label('المادة')
                    ->badge()
                    ->color('primary')
                    ->searchable()
                    ->sortable(),

                Tables\Columns\TextColumn::make('term')
                    ->label('الترم')
                    ->badge()
                    ->sortable(),

                Tables\Columns\TextColumn::make('october_total')
                    ->label('أكتوبر')
                    ->badge()
                    ->color('success')
                    ->suffix('/25')
                    ->sortable(),

                Tables\Columns\TextColumn::make('november_total')
                    ->label('نوفمبر')
                    ->badge()
                    ->color('success')
                    ->suffix('/25')
                    ->sortable(),

                Tables\Columns\TextColumn::make('december_total')
                    ->label('ديسمبر')
                    ->badge()
                    ->color('success')
                    ->suffix('/25')
                    ->sortable(),

                Tables\Columns\TextColumn::make('final_total')
                    ->label('المجموع النهائي')
                    ->badge()
                    ->color('danger')
                    ->suffix('/75')
                    ->sortable()
                    ->weight('bold'),

                Tables\Columns\TextColumn::make('average')
                    ->label('المتوسط')
                    ->badge()
                    ->color('warning')
                    ->getStateUsing(fn ($record) => $record->average)
                    ->sortable(),

                Tables\Columns\TextColumn::make('academic_year')
                    ->label('العام الدراسي')
                    ->toggleable(isToggledHiddenByDefault: true),

                Tables\Columns\TextColumn::make('created_at')
                    ->label('تاريخ الإنشاء')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('grade_id')
                    ->label('الصف')
                    ->relationship('grade', 'grade_name'),

                Tables\Filters\SelectFilter::make('classroom_id')
                    ->label('الفصل')
                    ->relationship('classroom', 'name'),

                Tables\Filters\SelectFilter::make('subject')
                    ->label('المادة')
                    ->options([
                        'اللغة العربية' => 'اللغة العربية',
                        'التربية الدينية' => 'التربية الدينية',
                        'اللغة الانجليزية' => 'اللغة الانجليزية',
                        'الرياضيات' => 'الرياضيات',
                        'الدراسات الاجتماعية' => 'الدراسات الاجتماعية',
                        'العلوم' => 'العلوم',
                        'التكنولوجيا' => 'التكنولوجيا',
                        'المهارات المهنية' => 'المهارات المهنية',
                        'ICT' => 'ICT',
                        'هندسة' => 'هندسة',
                    ]),

                Tables\Filters\SelectFilter::make('term')
                    ->label('الترم')
                    ->options([
                        'الترم الأول' => 'الترم الأول',
                        'الترم الثاني' => 'الترم الثاني',
                    ]),

                Tables\Filters\SelectFilter::make('academic_year')
                    ->label('العام الدراسي')
                    ->options([
                        '2024/2025' => '2024/2025',
                        '2025/2026' => '2025/2026',
                        '2026/2027' => '2026/2027',
                    ]),
            ], layout: FiltersLayout::AboveContent)
            ->filtersFormColumns(5)
            ->headerActions([
                Action::make('export')
                    ->label('تصدير إلى Excel')
                    ->icon('heroicon-o-arrow-down-tray')
                    ->color('success')
                    ->action(function () {
                        return Excel::download(new StudentEvaluationExport, 'student-evaluations-' . date('Y-m-d') . '.xlsx');
                    }),

                Action::make('download_template')
                    ->label('تحميل نموذج Excel')
                    ->icon('heroicon-o-document-arrow-down')
                    ->color('gray')
                    ->action(function () {
                        $spreadsheet = new \PhpOffice\PhpSpreadsheet\Spreadsheet();
                        $sheet = $spreadsheet->getActiveSheet();

                        // إضافة العناوين
                        $headers = [
                            'اسم الطالب', 'المادة', 'الترم', 'العام الدراسي',
                            'أكتوبر-أسبوع1', 'أكتوبر-أسبوع2', 'أكتوبر-أسبوع3', 'أكتوبر-أسبوع4', 'أكتوبر-أسبوع5',
                            'نوفمبر-أسبوع1', 'نوفمبر-أسبوع2', 'نوفمبر-أسبوع3', 'نوفمبر-أسبوع4', 'نوفمبر-أسبوع5',
                            'ديسمبر-أسبوع1', 'ديسمبر-أسبوع2', 'ديسمبر-أسبوع3', 'ديسمبر-أسبوع4', 'ديسمبر-أسبوع5',
                            'ملاحظات'
                        ];

                        $sheet->fromArray($headers, null, 'A1');

                        // تنسيق الرأس
                        $sheet->getStyle('A1:T1')->getFont()->setBold(true);
                        $sheet->getStyle('A1:T1')->getFill()
                            ->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)
                            ->getStartColor()->setRGB('4CAF50');

                        // ضبط عرض الأعمدة
                        foreach (range('A', 'T') as $col) {
                            $sheet->getColumnDimension($col)->setAutoSize(true);
                        }

                        $writer = new \PhpOffice\PhpSpreadsheet\Writer\Xlsx($spreadsheet);
                        $fileName = 'student-evaluation-template.xlsx';
                        $tempFile = tempnam(sys_get_temp_dir(), $fileName);
                        $writer->save($tempFile);

                        return response()->download($tempFile, $fileName)->deleteFileAfterSend(true);
                    }),

                Action::make('import')
                    ->label('استيراد من Excel')
                    ->icon('heroicon-o-arrow-up-tray')
                    ->color('primary')
                    ->form([
                        Forms\Components\FileUpload::make('file')
                            ->label('اختر ملف Excel')
                            ->acceptedFileTypes([
                                'application/vnd.ms-excel',
                                'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
                                'text/csv',
                            ])
                            ->directory('imports')
                            ->required(),
                    ])
                    ->action(function (array $data) {
                        try {
                            $filePath = storage_path('app/public/' . $data['file']);

                            $spreadsheet = \PhpOffice\PhpSpreadsheet\IOFactory::load($filePath);
                            $sheet = $spreadsheet->getActiveSheet();
                            $rows = $sheet->toArray();

                            // تخطي الصف الأول (العناوين)
                            array_shift($rows);

                            $successCount = 0;
                            $errorCount = 0;

                            foreach ($rows as $row) {
                                if (empty(array_filter($row))) continue;

                                try {
                                    // البحث عن الطالب بالاسم
                                    $user = User::where('name', $row[0])->first();

                                    if (!$user) {
                                        $errorCount++;
                                        continue;
                                    }

                                    StudentEvaluation::create([
                                        'user_id' => $user->id,
                                        'grade_id' => $user->grade_id,
                                        'classroom_id' => $user->classroom_id,
                                        'subject' => $row[1] ?? null,
                                        'term' => $row[2] ?? 'الترم الأول',
                                        'academic_year' => $row[3] ?? '2025/2026',

                                        // أكتوبر
                                        'october_week1' => (int)($row[4] ?? 0),
                                        'october_week2' => (int)($row[5] ?? 0),
                                        'october_week3' => (int)($row[6] ?? 0),
                                        'october_week4' => (int)($row[7] ?? 0),
                                        'october_week5' => (int)($row[8] ?? 0),

                                        // نوفمبر
                                        'november_week1' => (int)($row[9] ?? 0),
                                        'november_week2' => (int)($row[10] ?? 0),
                                        'november_week3' => (int)($row[11] ?? 0),
                                        'november_week4' => (int)($row[12] ?? 0),
                                        'november_week5' => (int)($row[13] ?? 0),

                                        // ديسمبر
                                        'december_week1' => (int)($row[14] ?? 0),
                                        'december_week2' => (int)($row[15] ?? 0),
                                        'december_week3' => (int)($row[16] ?? 0),
                                        'december_week4' => (int)($row[17] ?? 0),
                                        'december_week5' => (int)($row[18] ?? 0),

                                        'notes' => $row[19] ?? null,
                                    ]);

                                    $successCount++;
                                } catch (\Exception $e) {
                                    $errorCount++;
                                }
                            }

                            Notification::make()
                                ->title('تم الاستيراد بنجاح!')
                                ->body("تم استيراد {$successCount} تقييم. فشل {$errorCount} تقييم.")
                                ->success()
                                ->send();

                        } catch (\Exception $e) {
                            Notification::make()
                                ->title('خطأ في الاستيراد!')
                                ->body('حدث خطأ: ' . $e->getMessage())
                                ->danger()
                                ->send();
                        }
                    }),
            ])
            ->actions([
                Tables\Actions\ViewAction::make(),
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                    Tables\Actions\BulkAction::make('export_selected')
                        ->label('تصدير المحدد')
                        ->icon('heroicon-o-arrow-down-tray')
                        ->color('success')
                        ->action(function ($records) {
                            $spreadsheet = new \PhpOffice\PhpSpreadsheet\Spreadsheet();
                            $sheet = $spreadsheet->getActiveSheet();

                            // العناوين
                            $headers = [
                                'الرقم', 'اسم الطالب', 'الصف', 'الفصل', 'المادة', 'الترم', 'العام الدراسي',
                                'أكتوبر-أسبوع1', 'أكتوبر-أسبوع2', 'أكتوبر-أسبوع3', 'أكتوبر-أسبوع4', 'أكتوبر-أسبوع5', 'أكتوبر-المجموع',
                                'نوفمبر-أسبوع1', 'نوفمبر-أسبوع2', 'نوفمبر-أسبوع3', 'نوفمبر-أسبوع4', 'نوفمبر-أسبوع5', 'نوفمبر-المجموع',
                                'ديسمبر-أسبوع1', 'ديسمبر-أسبوع2', 'ديسمبر-أسبوع3', 'ديسمبر-أسبوع4', 'ديسمبر-أسبوع5', 'ديسمبر-المجموع',
                                'المجموع النهائي', 'المتوسط', 'ملاحظات'
                            ];
                            $sheet->fromArray($headers, null, 'A1');

                            // البيانات
                            $row = 2;
                            foreach ($records as $record) {
                                $data = [
                                    $record->id,
                                    $record->user?->name ?? '',
                                    $record->grade?->grade_name ?? '',
                                    $record->classroom?->name ?? '',
                                    $record->subject,
                                    $record->term,
                                    $record->academic_year,

                                    $record->october_week1, $record->october_week2, $record->october_week3,
                                    $record->october_week4, $record->october_week5, $record->october_total,

                                    $record->november_week1, $record->november_week2, $record->november_week3,
                                    $record->november_week4, $record->november_week5, $record->november_total,

                                    $record->december_week1, $record->december_week2, $record->december_week3,
                                    $record->december_week4, $record->december_week5, $record->december_total,

                                    $record->final_total,
                                    $record->average,
                                    $record->notes ?? '',
                                ];
                                $sheet->fromArray($data, null, 'A' . $row);
                                $row++;
                            }

                            // تنسيق
                            $sheet->getStyle('A1:AB1')->getFont()->setBold(true);
                            foreach (range('A', 'Z') as $col) {
                                $sheet->getColumnDimension($col)->setAutoSize(true);
                            }
                            $sheet->getColumnDimension('AA')->setAutoSize(true);
                            $sheet->getColumnDimension('AB')->setAutoSize(true);

                            $writer = new \PhpOffice\PhpSpreadsheet\Writer\Xlsx($spreadsheet);
                            $fileName = 'student-evaluations-selected-' . date('Y-m-d') . '.xlsx';
                            $tempFile = tempnam(sys_get_temp_dir(), $fileName);
                            $writer->save($tempFile);

                            return response()->download($tempFile, $fileName)->deleteFileAfterSend(true);
                        }),
                ]),
            ])
            ->defaultSort('created_at', 'desc');
    }

    public static function infolist(Infolist $infolist): Infolist
    {
        return $infolist
            ->schema([
                Infolists\Components\Section::make('معلومات الطالب')
                    ->schema([
                        Infolists\Components\TextEntry::make('user.name')
                            ->label('اسم الطالب'),
                        Infolists\Components\TextEntry::make('grade.grade_name')
                            ->label('الصف'),
                        Infolists\Components\TextEntry::make('classroom.name')
                            ->label('الفصل'),
                        Infolists\Components\TextEntry::make('subject')
                            ->label('المادة')
                            ->badge()
                            ->color('primary'),
                        Infolists\Components\TextEntry::make('term')
                            ->label('الترم')
                            ->badge(),
                        Infolists\Components\TextEntry::make('academic_year')
                            ->label('العام الدراسي'),
                    ])->columns(3),

                Infolists\Components\Section::make('تقييمات شهر أكتوبر')
                    ->schema([
                        Infolists\Components\TextEntry::make('october_week1')
                            ->label('الأسبوع 1')
                            ->badge()
                            ->suffix('/5'),
                        Infolists\Components\TextEntry::make('october_week2')
                            ->label('الأسبوع 2')
                            ->badge()
                            ->suffix('/5'),
                        Infolists\Components\TextEntry::make('october_week3')
                            ->label('الأسبوع 3')
                            ->badge()
                            ->suffix('/5'),
                        Infolists\Components\TextEntry::make('october_week4')
                            ->label('الأسبوع 4')
                            ->badge()
                            ->suffix('/5'),
                        Infolists\Components\TextEntry::make('october_week5')
                            ->label('الأسبوع 5')
                            ->badge()
                            ->suffix('/5'),
                        Infolists\Components\TextEntry::make('october_total')
                            ->label('المجموع')
                            ->badge()
                            ->color('success')
                            ->suffix('/25')
                            ->weight('bold'),
                    ])->columns(6),

                Infolists\Components\Section::make('تقييمات شهر نوفمبر')
                    ->schema([
                        Infolists\Components\TextEntry::make('november_week1')
                            ->label('الأسبوع 1')
                            ->badge()
                            ->suffix('/5'),
                        Infolists\Components\TextEntry::make('november_week2')
                            ->label('الأسبوع 2')
                            ->badge()
                            ->suffix('/5'),
                        Infolists\Components\TextEntry::make('november_week3')
                            ->label('الأسبوع 3')
                            ->badge()
                            ->suffix('/5'),
                        Infolists\Components\TextEntry::make('november_week4')
                            ->label('الأسبوع 4')
                            ->badge()
                            ->suffix('/5'),
                        Infolists\Components\TextEntry::make('november_week5')
                            ->label('الأسبوع 5')
                            ->badge()
                            ->suffix('/5'),
                        Infolists\Components\TextEntry::make('november_total')
                            ->label('المجموع')
                            ->badge()
                            ->color('success')
                            ->suffix('/25')
                            ->weight('bold'),
                    ])->columns(6),

                Infolists\Components\Section::make('تقييمات شهر ديسمبر')
                    ->schema([
                        Infolists\Components\TextEntry::make('december_week1')
                            ->label('الأسبوع 1')
                            ->badge()
                            ->suffix('/5'),
                        Infolists\Components\TextEntry::make('december_week2')
                            ->label('الأسبوع 2')
                            ->badge()
                            ->suffix('/5'),
                        Infolists\Components\TextEntry::make('december_week3')
                            ->label('الأسبوع 3')
                            ->badge()
                            ->suffix('/5'),
                        Infolists\Components\TextEntry::make('december_week4')
                            ->label('الأسبوع 4')
                            ->badge()
                            ->suffix('/5'),
                        Infolists\Components\TextEntry::make('december_week5')
                            ->label('الأسبوع 5')
                            ->badge()
                            ->suffix('/5'),
                        Infolists\Components\TextEntry::make('december_total')
                            ->label('المجموع')
                            ->badge()
                            ->color('success')
                            ->suffix('/25')
                            ->weight('bold'),
                    ])->columns(6),

                Infolists\Components\Section::make('الإجماليات')
                    ->schema([
                        Infolists\Components\TextEntry::make('final_total')
                            ->label('المجموع النهائي')
                            ->badge()
                            ->color('danger')
                            ->suffix('/75')
                            ->size('lg'),
                        Infolists\Components\TextEntry::make('average')
                            ->label('المتوسط')
                            ->badge()
                            ->color('warning')
                            ->size('lg'),
                        Infolists\Components\TextEntry::make('notes')
                            ->label('ملاحظات')
                            ->columnSpanFull(),
                    ])->columns(2),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListStudentEvaluations::route('/'),
            'create' => Pages\CreateStudentEvaluation::route('/create'),
            'edit' => Pages\EditStudentEvaluation::route('/{record}/edit'),
            'view' => Pages\ViewStudentEvaluation::route('/{record}'),
        ];
    }
}
