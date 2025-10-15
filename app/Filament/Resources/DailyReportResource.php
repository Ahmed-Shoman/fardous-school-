<?php

namespace App\Filament\Resources;

use App\Filament\Resources\DailyReportResource\Pages;
use App\Models\DailyReport;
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
use App\Exports\DailyReportExport;

class DailyReportResource extends Resource
{
    protected static ?string $model = DailyReport::class;
    protected static ?string $navigationLabel = 'التقرير اليومي';
    protected static ?string $modelLabel = 'تقرير يومي';
    protected static ?string $pluralModelLabel = 'التقارير اليومية';
    protected static ?string $navigationIcon = 'heroicon-o-document-text';
    protected static ?string $navigationGroup = 'التقارير';

    public static function getNavigationBadge(): ?string
    {
        return (string) static::getModel()::count();
    }

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make('معلومات التقرير')
                    ->schema([
                        Forms\Components\DatePicker::make('report_date')
                            ->label('تاريخ التقرير')
                            ->required()
                            ->default(now())
                            ->unique(ignoreRecord: true),
                    ]),

                Forms\Components\Section::make('الطابور والإشراف')
                    ->schema([
                        Forms\Components\Textarea::make('assembly_supervisors')
                            ->label('مشرفي الطابور')
                            ->rows(3)
                            ->placeholder('أدخل أسماء مشرفي الطابور (كل اسم في سطر)')
                            ->columnSpanFull(),

                        Forms\Components\TextInput::make('floor_supervisor')
                            ->label('مشرف الدور')
                            ->maxLength(255),

                        Forms\Components\TextInput::make('general_supervisor_1')
                            ->label('المشرف العام الأول')
                            ->maxLength(255),

                        Forms\Components\TextInput::make('general_supervisor_2')
                            ->label('المشرف العام الثاني')
                            ->maxLength(255),
                    ])->columns(2),

                Forms\Components\Section::make('الصف الأول')
                    ->schema([
                        Forms\Components\TextInput::make('grade1_enrolled')
                            ->label('مقيد')
                            ->numeric()
                            ->default(0)
                            ->minValue(0),

                        Forms\Components\TextInput::make('grade1_present')
                            ->label('حاضر')
                            ->numeric()
                            ->default(0)
                            ->minValue(0),

                        Forms\Components\TextInput::make('grade1_dropped')
                            ->label('منقطع')
                            ->numeric()
                            ->default(0)
                            ->minValue(0),

                        Forms\Components\TextInput::make('grade1_absent')
                            ->label('غائب')
                            ->numeric()
                            ->default(0)
                            ->minValue(0),
                    ])->columns(4)->collapsible(),

                Forms\Components\Section::make('الصف الثاني')
                    ->schema([
                        Forms\Components\TextInput::make('grade2_enrolled')
                            ->label('مقيد')
                            ->numeric()
                            ->default(0)
                            ->minValue(0),

                        Forms\Components\TextInput::make('grade2_present')
                            ->label('حاضر')
                            ->numeric()
                            ->default(0)
                            ->minValue(0),

                        Forms\Components\TextInput::make('grade2_dropped')
                            ->label('منقطع')
                            ->numeric()
                            ->default(0)
                            ->minValue(0),

                        Forms\Components\TextInput::make('grade2_absent')
                            ->label('غائب')
                            ->numeric()
                            ->default(0)
                            ->minValue(0),
                    ])->columns(4)->collapsible(),

                Forms\Components\Section::make('الصف الثالث')
                    ->schema([
                        Forms\Components\TextInput::make('grade3_enrolled')
                            ->label('مقيد')
                            ->numeric()
                            ->default(0)
                            ->minValue(0),

                        Forms\Components\TextInput::make('grade3_present')
                            ->label('حاضر')
                            ->numeric()
                            ->default(0)
                            ->minValue(0),

                        Forms\Components\TextInput::make('grade3_dropped')
                            ->label('منقطع')
                            ->numeric()
                            ->default(0)
                            ->minValue(0),

                        Forms\Components\TextInput::make('grade3_absent')
                            ->label('غائب')
                            ->numeric()
                            ->default(0)
                            ->minValue(0),
                    ])->columns(4)->collapsible(),

                Forms\Components\Section::make('الصف الرابع')
                    ->schema([
                        Forms\Components\TextInput::make('grade4_enrolled')
                            ->label('مقيد')
                            ->numeric()
                            ->default(0)
                            ->minValue(0),

                        Forms\Components\TextInput::make('grade4_present')
                            ->label('حاضر')
                            ->numeric()
                            ->default(0)
                            ->minValue(0),

                        Forms\Components\TextInput::make('grade4_dropped')
                            ->label('منقطع')
                            ->numeric()
                            ->default(0)
                            ->minValue(0),

                        Forms\Components\TextInput::make('grade4_absent')
                            ->label('غائب')
                            ->numeric()
                            ->default(0)
                            ->minValue(0),
                    ])->columns(4)->collapsible(),

                Forms\Components\Section::make('الصف الخامس')
                    ->schema([
                        Forms\Components\TextInput::make('grade5_enrolled')
                            ->label('مقيد')
                            ->numeric()
                            ->default(0)
                            ->minValue(0),

                        Forms\Components\TextInput::make('grade5_present')
                            ->label('حاضر')
                            ->numeric()
                            ->default(0)
                            ->minValue(0),

                        Forms\Components\TextInput::make('grade5_dropped')
                            ->label('منقطع')
                            ->numeric()
                            ->default(0)
                            ->minValue(0),

                        Forms\Components\TextInput::make('grade5_absent')
                            ->label('غائب')
                            ->numeric()
                            ->default(0)
                            ->minValue(0),
                    ])->columns(4)->collapsible(),

                Forms\Components\Section::make('الصف السادس')
                    ->schema([
                        Forms\Components\TextInput::make('grade6_enrolled')
                            ->label('مقيد')
                            ->numeric()
                            ->default(0)
                            ->minValue(0),

                        Forms\Components\TextInput::make('grade6_present')
                            ->label('حاضر')
                            ->numeric()
                            ->default(0)
                            ->minValue(0),

                        Forms\Components\TextInput::make('grade6_dropped')
                            ->label('منقطع')
                            ->numeric()
                            ->default(0)
                            ->minValue(0),

                        Forms\Components\TextInput::make('grade6_absent')
                            ->label('غائب')
                            ->numeric()
                            ->default(0)
                            ->minValue(0),
                    ])->columns(4)->collapsible(),

                Forms\Components\Section::make('معلومات إضافية')
                    ->schema([
                        Forms\Components\Textarea::make('staff_absences')
                            ->label('غياب العاملين')
                            ->rows(4)
                            ->columnSpanFull(),

                        Forms\Components\Textarea::make('staff_movements')
                            ->label('تحركات العاملين')
                            ->rows(4)
                            ->columnSpanFull(),

                        Forms\Components\Textarea::make('other_matters')
                            ->label('أمور أخرى')
                            ->rows(4)
                            ->columnSpanFull(),
                    ]),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('report_date')
                    ->label('التاريخ')
                    ->date('Y/m/d - l')
                    ->sortable()
                    ->searchable(),

                Tables\Columns\TextColumn::make('total_enrolled')
                    ->label('إجمالي المقيدين')
                    ->badge()
                    ->color('info')
                    ->getStateUsing(fn ($record) => $record->total_enrolled),

                Tables\Columns\TextColumn::make('total_present')
                    ->label('إجمالي الحاضرين')
                    ->badge()
                    ->color('success')
                    ->getStateUsing(fn ($record) => $record->total_present),

                Tables\Columns\TextColumn::make('total_absent')
                    ->label('إجمالي الغياب')
                    ->badge()
                    ->color('danger')
                    ->getStateUsing(fn ($record) => $record->total_absent),

                Tables\Columns\TextColumn::make('attendance_rate')
                    ->label('نسبة الحضور')
                    ->badge()
                    ->color('warning')
                    ->suffix('%')
                    ->getStateUsing(fn ($record) => $record->attendance_rate),

                Tables\Columns\TextColumn::make('general_supervisor_1')
                    ->label('المشرف العام')
                    ->toggleable(),

                Tables\Columns\TextColumn::make('floor_supervisor')
                    ->label('مشرف الدور')
                    ->toggleable(isToggledHiddenByDefault: true),

                Tables\Columns\TextColumn::make('created_at')
                    ->label('تاريخ الإنشاء')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                Tables\Filters\Filter::make('report_date')
                    ->form([
                        Forms\Components\DatePicker::make('from')
                            ->label('من تاريخ'),
                        Forms\Components\DatePicker::make('until')
                            ->label('إلى تاريخ'),
                    ])
                    ->query(function ($query, array $data) {
                        return $query
                            ->when($data['from'], fn ($q, $date) => $q->whereDate('report_date', '>=', $date))
                            ->when($data['until'], fn ($q, $date) => $q->whereDate('report_date', '<=', $date));
                    }),
                
                Tables\Filters\Filter::make('high_attendance')
                    ->label('حضور عالي (أكثر من 90%)')
                    ->query(fn ($query) => $query->whereRaw('(
                        (grade1_present + grade2_present + grade3_present + grade4_present + grade5_present + grade6_present) / 
                        NULLIF((grade1_enrolled + grade2_enrolled + grade3_enrolled + grade4_enrolled + grade5_enrolled + grade6_enrolled), 0) * 100
                    ) > 90')),
                
                Tables\Filters\Filter::make('low_attendance')
                    ->label('حضور منخفض (أقل من 80%)')
                    ->query(fn ($query) => $query->whereRaw('(
                        (grade1_present + grade2_present + grade3_present + grade4_present + grade5_present + grade6_present) / 
                        NULLIF((grade1_enrolled + grade2_enrolled + grade3_enrolled + grade4_enrolled + grade5_enrolled + grade6_enrolled), 0) * 100
                    ) < 80')),
            ], layout: FiltersLayout::AboveContent)
            ->filtersFormColumns(3)
            ->headerActions([
                Action::make('export')
                    ->label('تصدير إلى Excel')
                    ->icon('heroicon-o-arrow-down-tray')
                    ->color('success')
                    ->action(function () {
                        return Excel::download(new DailyReportExport, 'daily-reports-' . date('Y-m-d') . '.xlsx');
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
                            'التاريخ', 'مشرفي الطابور', 'مشرف الدور', 'المشرف العام الأول', 'المشرف العام الثاني',
                            'الأول-مقيد', 'الأول-حاضر', 'الأول-منقطع', 'الأول-غائب',
                            'الثاني-مقيد', 'الثاني-حاضر', 'الثاني-منقطع', 'الثاني-غائب',
                            'الثالث-مقيد', 'الثالث-حاضر', 'الثالث-منقطع', 'الثالث-غائب',
                            'الرابع-مقيد', 'الرابع-حاضر', 'الرابع-منقطع', 'الرابع-غائب',
                            'الخامس-مقيد', 'الخامس-حاضر', 'الخامس-منقطع', 'الخامس-غائب',
                            'السادس-مقيد', 'السادس-حاضر', 'السادس-منقطع', 'السادس-غائب',
                            'غياب العاملين', 'تحركات العاملين', 'أمور أخرى'
                        ];
                        
                        $sheet->fromArray($headers, null, 'A1');
                        
                        // تنسيق الرأس
                        $sheet->getStyle('A1:AF1')->getFont()->setBold(true);
                        $sheet->getStyle('A1:AF1')->getFill()
                            ->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)
                            ->getStartColor()->setRGB('4CAF50');
                        
                        // ضبط عرض الأعمدة
                        foreach (range('A', 'AF') as $col) {
                            $sheet->getColumnDimension($col)->setAutoSize(true);
                        }
                        
                        $writer = new \PhpOffice\PhpSpreadsheet\Writer\Xlsx($spreadsheet);
                        $fileName = 'daily-report-template.xlsx';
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
                                    DailyReport::create([
                                        'report_date' => !empty($row[0]) ? $row[0] : now(),
                                        'assembly_supervisors' => $row[1] ?? null,
                                        'floor_supervisor' => $row[2] ?? null,
                                        'general_supervisor_1' => $row[3] ?? null,
                                        'general_supervisor_2' => $row[4] ?? null,
                                        
                                        // الصف الأول
                                        'grade1_enrolled' => (int)($row[5] ?? 0),
                                        'grade1_present' => (int)($row[6] ?? 0),
                                        'grade1_dropped' => (int)($row[7] ?? 0),
                                        'grade1_absent' => (int)($row[8] ?? 0),
                                        
                                        // الصف الثاني
                                        'grade2_enrolled' => (int)($row[9] ?? 0),
                                        'grade2_present' => (int)($row[10] ?? 0),
                                        'grade2_dropped' => (int)($row[11] ?? 0),
                                        'grade2_absent' => (int)($row[12] ?? 0),
                                        
                                        // الصف الثالث
                                        'grade3_enrolled' => (int)($row[13] ?? 0),
                                        'grade3_present' => (int)($row[14] ?? 0),
                                        'grade3_dropped' => (int)($row[15] ?? 0),
                                        'grade3_absent' => (int)($row[16] ?? 0),
                                        
                                        // الصف الرابع
                                        'grade4_enrolled' => (int)($row[17] ?? 0),
                                        'grade4_present' => (int)($row[18] ?? 0),
                                        'grade4_dropped' => (int)($row[19] ?? 0),
                                        'grade4_absent' => (int)($row[20] ?? 0),
                                        
                                        // الصف الخامس
                                        'grade5_enrolled' => (int)($row[21] ?? 0),
                                        'grade5_present' => (int)($row[22] ?? 0),
                                        'grade5_dropped' => (int)($row[23] ?? 0),
                                        'grade5_absent' => (int)($row[24] ?? 0),
                                        
                                        // الصف السادس
                                        'grade6_enrolled' => (int)($row[25] ?? 0),
                                        'grade6_present' => (int)($row[26] ?? 0),
                                        'grade6_dropped' => (int)($row[27] ?? 0),
                                        'grade6_absent' => (int)($row[28] ?? 0),
                                        
                                        'staff_absences' => $row[29] ?? null,
                                        'staff_movements' => $row[30] ?? null,
                                        'other_matters' => $row[31] ?? null,
                                    ]);

                                    $successCount++;
                                } catch (\Exception $e) {
                                    $errorCount++;
                                }
                            }

                            Notification::make()
                                ->title('تم الاستيراد بنجاح!')
                                ->body("تم استيراد {$successCount} تقرير. فشل {$errorCount} تقرير.")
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
                Tables\Actions\ViewAction::make()->label('عرض'),
                Tables\Actions\EditAction::make()->label('تعديل'),
                Tables\Actions\DeleteAction::make()->label('حذف'),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make()->label('حذف متعدد'),
                    Tables\Actions\BulkAction::make('export_selected')
                        ->label('تصدير المحدد')
                        ->icon('heroicon-o-arrow-down-tray')
                        ->color('success')
                        ->action(function ($records) {
                            $spreadsheet = new \PhpOffice\PhpSpreadsheet\Spreadsheet();
                            $sheet = $spreadsheet->getActiveSheet();
                            
                            // العناوين
                            $headers = [
                                'الرقم', 'التاريخ', 'مشرفي الطابور', 'مشرف الدور', 'المشرف العام الأول', 'المشرف العام الثاني',
                                'الأول-مقيد', 'الأول-حاضر', 'الأول-منقطع', 'الأول-غائب',
                                'الثاني-مقيد', 'الثاني-حاضر', 'الثاني-منقطع', 'الثاني-غائب',
                                'الثالث-مقيد', 'الثالث-حاضر', 'الثالث-منقطع', 'الثالث-غائب',
                                'الرابع-مقيد', 'الرابع-حاضر', 'الرابع-منقطع', 'الرابع-غائب',
                                'الخامس-مقيد', 'الخامس-حاضر', 'الخامس-منقطع', 'الخامس-غائب',
                                'السادس-مقيد', 'السادس-حاضر', 'السادس-منقطع', 'السادس-غائب',
                                'إجمالي المقيدين', 'إجمالي الحاضرين', 'إجمالي المنقطعين', 'إجمالي الغياب', 'نسبة الحضور %',
                                'غياب العاملين', 'تحركات العاملين', 'أمور أخرى'
                            ];
                            $sheet->fromArray($headers, null, 'A1');
                            
                            // البيانات
                            $row = 2;
                            foreach ($records as $record) {
                                $data = [
                                    $record->id,
                                    $record->report_date->format('Y-m-d'),
                                    $record->assembly_supervisors ?? '',
                                    $record->floor_supervisor ?? '',
                                    $record->general_supervisor_1 ?? '',
                                    $record->general_supervisor_2 ?? '',
                                    
                                    $record->grade1_enrolled, $record->grade1_present, $record->grade1_dropped, $record->grade1_absent,
                                    $record->grade2_enrolled, $record->grade2_present, $record->grade2_dropped, $record->grade2_absent,
                                    $record->grade3_enrolled, $record->grade3_present, $record->grade3_dropped, $record->grade3_absent,
                                    $record->grade4_enrolled, $record->grade4_present, $record->grade4_dropped, $record->grade4_absent,
                                    $record->grade5_enrolled, $record->grade5_present, $record->grade5_dropped, $record->grade5_absent,
                                    $record->grade6_enrolled, $record->grade6_present, $record->grade6_dropped, $record->grade6_absent,
                                    
                                    $record->total_enrolled, $record->total_present, $record->total_dropped, $record->total_absent,
                                    $record->attendance_rate,
                                    
                                    $record->staff_absences ?? '',
                                    $record->staff_movements ?? '',
                                    $record->other_matters ?? '',
                                ];
                                $sheet->fromArray($data, null, 'A' . $row);
                                $row++;
                            }
                            
                            // تنسيق
                            $sheet->getStyle('A1:AL1')->getFont()->setBold(true);
                            foreach (range('A', 'Z') as $col) {
                                $sheet->getColumnDimension($col)->setAutoSize(true);
                            }
                            foreach (['AA', 'AB', 'AC', 'AD', 'AE', 'AF', 'AG', 'AH', 'AI', 'AJ', 'AK', 'AL'] as $col) {
                                $sheet->getColumnDimension($col)->setAutoSize(true);
                            }
                            
                            $writer = new \PhpOffice\PhpSpreadsheet\Writer\Xlsx($spreadsheet);
                            $fileName = 'daily-reports-selected-' . date('Y-m-d') . '.xlsx';
                            $tempFile = tempnam(sys_get_temp_dir(), $fileName);
                            $writer->save($tempFile);
                            
                            return response()->download($tempFile, $fileName)->deleteFileAfterSend(true);
                        }),
                ]),
            ])
            ->defaultSort('report_date', 'desc');
    }

    public static function infolist(Infolist $infolist): Infolist
    {
        return $infolist
            ->schema([
                Infolists\Components\Section::make('معلومات التقرير')
                    ->schema([
                        Infolists\Components\TextEntry::make('report_date')
                            ->label('تاريخ التقرير')
                            ->date('l, Y/m/d'),
                    ]),

                Infolists\Components\Section::make('الطابور والإشراف')
                    ->schema([
                        Infolists\Components\TextEntry::make('assembly_supervisors')
                            ->label('مشرفي الطابور')
                            ->columnSpanFull(),

                        Infolists\Components\TextEntry::make('floor_supervisor')
                            ->label('مشرف الدور'),

                        Infolists\Components\TextEntry::make('general_supervisor_1')
                            ->label('المشرف العام الأول'),

                        Infolists\Components\TextEntry::make('general_supervisor_2')
                            ->label('المشرف العام الثاني'),
                    ])->columns(2),

                Infolists\Components\Section::make('إحصائيات الحضور')
                    ->schema([
                        Infolists\Components\Grid::make(6)
                            ->schema([
                                Infolists\Components\TextEntry::make('grade1_stats')
                                    ->label('الأول')
                                    ->state(fn ($record) => "مقيد: {$record->grade1_enrolled}\nحاضر: {$record->grade1_present}\nمنقطع: {$record->grade1_dropped}\nغائب: {$record->grade1_absent}"),

                                Infolists\Components\TextEntry::make('grade2_stats')
                                    ->label('الثاني')
                                    ->state(fn ($record) => "مقيد: {$record->grade2_enrolled}\nحاضر: {$record->grade2_present}\nمنقطع: {$record->grade2_dropped}\nغائب: {$record->grade2_absent}"),

                                Infolists\Components\TextEntry::make('grade3_stats')
                                    ->label('الثالث')
                                    ->state(fn ($record) => "مقيد: {$record->grade3_enrolled}\nحاضر: {$record->grade3_present}\nمنقطع: {$record->grade3_dropped}\nغائب: {$record->grade3_absent}"),

                                Infolists\Components\TextEntry::make('grade4_stats')
                                    ->label('الرابع')
                                    ->state(fn ($record) => "مقيد: {$record->grade4_enrolled}\nحاضر: {$record->grade4_present}\nمنقطع: {$record->grade4_dropped}\nغائب: {$record->grade4_absent}"),

                                Infolists\Components\TextEntry::make('grade5_stats')
                                    ->label('الخامس')
                                    ->state(fn ($record) => "مقيد: {$record->grade5_enrolled}\nحاضر: {$record->grade5_present}\nمنقطع: {$record->grade5_dropped}\nغائب: {$record->grade5_absent}"),

                                Infolists\Components\TextEntry::make('grade6_stats')
                                    ->label('السادس')
                                    ->state(fn ($record) => "مقيد: {$record->grade6_enrolled}\nحاضر: {$record->grade6_present}\nمنقطع: {$record->grade6_dropped}\nغائب: {$record->grade6_absent}"),
                            ]),
                    ]),

                Infolists\Components\Section::make('الإجماليات')
                    ->schema([
                        Infolists\Components\TextEntry::make('total_enrolled')
                            ->label('إجمالي المقيدين')
                            ->badge()
                            ->color('info'),

                        Infolists\Components\TextEntry::make('total_present')
                            ->label('إجمالي الحاضرين')
                            ->badge()
                            ->color('success'),

                        Infolists\Components\TextEntry::make('total_dropped')
                            ->label('إجمالي المنقطعين')
                            ->badge()
                            ->color('warning'),

                        Infolists\Components\TextEntry::make('total_absent')
                            ->label('إجمالي الغياب')
                            ->badge()
                            ->color('danger'),

                        Infolists\Components\TextEntry::make('attendance_rate')
                            ->label('نسبة الحضور')
                            ->badge()
                            ->suffix('%')
                            ->color('primary'),
                    ])->columns(5),

                Infolists\Components\Section::make('معلومات إضافية')
                    ->schema([
                        Infolists\Components\TextEntry::make('staff_absences')
                            ->label('غياب العاملين')
                            ->columnSpanFull(),

                        Infolists\Components\TextEntry::make('staff_movements')
                            ->label('تحركات العاملين')
                            ->columnSpanFull(),

                        Infolists\Components\TextEntry::make('other_matters')
                            ->label('أمور أخرى')
                            ->columnSpanFull(),
                    ]),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListDailyReports::route('/'),
            'create' => Pages\CreateDailyReport::route('/create'),
            'edit' => Pages\EditDailyReport::route('/{record}/edit'),
            'view' => Pages\ViewDailyReport::route('/{record}'),
        ];
    }
}
