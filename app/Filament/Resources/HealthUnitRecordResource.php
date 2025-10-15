<?php

namespace App\Filament\Resources;

use App\Filament\Resources\HealthUnitRecordResource\Pages;
use App\Models\HealthUnitRecord;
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
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\HealthUnitRecordExport;
use Filament\Infolists\Infolist;
use Filament\Infolists\Components\TextEntry;
use Filament\Infolists\Components\Section;
use Filament\Infolists\Components\IconEntry;

class HealthUnitRecordResource extends Resource
{
    protected static ?string $model = HealthUnitRecord::class;
    protected static ?string $navigationLabel = 'كشف الوحدة الصحية';
    protected static ?string $modelLabel = 'سجل صحي';
    protected static ?string $pluralModelLabel = 'كشف الوحدة الصحية';
    protected static ?string $navigationIcon = 'heroicon-o-heart';
    protected static ?string $navigationGroup = 'السجلات الصحية';

    public static function getNavigationBadge(): ?string
    {
        return (string) static::getModel()::count();
    }

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make('بيانات عامة')
                    ->schema([
                        Forms\Components\TextInput::make('branch')
                            ->label('الفرع')
                            ->maxLength(255),

                        Forms\Components\TextInput::make('medical_area')
                            ->label('المنطقة الطبية')
                            ->maxLength(255),

                        Forms\Components\TextInput::make('registration_place')
                            ->label('مكان التسجيل')
                            ->maxLength(255),

                        Forms\Components\TextInput::make('linked_clinic_name')
                            ->label('اسم عيادة الرابط')
                            ->maxLength(255),

                        Forms\Components\DatePicker::make('school_survey_date')
                            ->label('تاريخ المسح بالمدرسة')
                            ->default(now()),
                    ])->columns(2),

                Forms\Components\Section::make('بيانات الطالب')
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
                                    $user = \App\Models\User::find($state);
                                    if ($user) {
                                        // تحميل البيانات تلقائياً
                                        $set('grade_id', $user->grade_id);
                                        $set('classroom_id', $user->classroom_id);
                                        $set('national_id', $user->national_id ?? $user->studentDetail?->national_id);
                                        $set('parent_phone', $user->father_phone ?? $user->mother_phone ?? $user->phone);
                                    }
                                }
                            }),

                        Forms\Components\Select::make('grade_id')
                            ->label('الصف')
                            ->relationship('grade', 'grade_name')
                            ->searchable()
                            ->preload()
                            ->reactive()
                            ->afterStateUpdated(fn ($state, callable $set) => $set('classroom_id', null)),

                        Forms\Components\Select::make('classroom_id')
                            ->label('الفصل')
                            ->options(function (callable $get) {
                                $gradeId = $get('grade_id');
                                if (!$gradeId) return [];
                                return Classroom::where('grade_id', $gradeId)->pluck('name', 'id');
                            })
                            ->searchable()
                            ->preload(),

                        Forms\Components\TextInput::make('national_id')
                            ->label('الرقم القومي')
                            ->maxLength(14)
                            ->tel(),

                        Forms\Components\TextInput::make('parent_phone')
                            ->label('رقم تليفون ولي الأمر')
                            ->tel()
                            ->maxLength(255),
                    ])->columns(2),

                Forms\Components\Section::make('نتائج البحث')
                    ->schema([
                        Forms\Components\TextInput::make('hemoglobin')
                            ->label('الهيموجلوبين')
                            ->numeric()
                            ->step(0.01)
                            ->suffix('g/dL'),

                        Forms\Components\TextInput::make('weight')
                            ->label('الوزن')
                            ->numeric()
                            ->step(0.01)
                            ->suffix('كجم'),

                        Forms\Components\TextInput::make('height')
                            ->label('الطول')
                            ->numeric()
                            ->step(0.01)
                            ->suffix('سم'),
                    ])->columns(3),

                Forms\Components\Section::make('نتائج التسجيل')
                    ->schema([
                        Forms\Components\TextInput::make('mass_result')
                            ->label('الكتلة')
                            ->maxLength(255),

                        Forms\Components\Toggle::make('is_negative')
                            ->label('سلبي')
                            ->inline(false),

                        Forms\Components\Toggle::make('is_positive')
                            ->label('إيجابي')
                            ->inline(false),
                    ])->columns(3),

                Forms\Components\Section::make('الإحالة للعيادة')
                    ->schema([
                        Forms\Components\DatePicker::make('referral_date')
                            ->label('تاريخ الإحالة'),

                        Forms\Components\Textarea::make('previous_visit')
                            ->label('زيارة سابقة')
                            ->rows(3)
                            ->columnSpanFull(),

                        Forms\Components\Select::make('referral_result')
                            ->label('نتيجة الإحالة')
                            ->options([
                                'سلبي' => 'سلبي',
                                'إيجابي' => 'إيجابي',
                            ]),
                    ])->columns(2),

                Forms\Components\Section::make('ملاحظات')
                    ->schema([
                        Forms\Components\Textarea::make('notes')
                            ->label('ملاحظات')
                            ->rows(4)
                            ->columnSpanFull(),
                    ]),
            ]);
    }

    public static function infolist(Infolist $infolist): Infolist
    {
        return $infolist->schema([
            Section::make('بيانات الطالب')->schema([
                TextEntry::make('user.name')
                    ->label('اسم الطالب')
                    ->size('lg')
                    ->weight('bold'),
                TextEntry::make('national_id')
                    ->label('الرقم القومي')
                    ->placeholder('غير محدد'),
                TextEntry::make('grade.grade_name')
                    ->label('الصف')
                    ->badge()
                    ->color('info'),
                TextEntry::make('classroom.name')
                    ->label('الفصل')
                    ->badge()
                    ->color('warning'),
                TextEntry::make('parent_phone')
                    ->label('رقم تليفون ولي الأمر')
                    ->placeholder('غير محدد'),
            ])->columns(3),

            Section::make('بيانات عامة')->schema([
                TextEntry::make('branch')
                    ->label('الفرع')
                    ->placeholder('غير محدد'),
                TextEntry::make('medical_area')
                    ->label('المنطقة الطبية')
                    ->placeholder('غير محدد'),
                TextEntry::make('registration_place')
                    ->label('مكان التسجيل')
                    ->placeholder('غير محدد'),
                TextEntry::make('linked_clinic_name')
                    ->label('اسم عيادة الرابط')
                    ->placeholder('غير محدد'),
                TextEntry::make('school_survey_date')
                    ->label('تاريخ المسح بالمدرسة')
                    ->date('d/m/Y')
                    ->placeholder('غير محدد'),
            ])->columns(3),

            Section::make('نتائج البحث')->schema([
                TextEntry::make('hemoglobin')
                    ->label('الهيموجلوبين')
                    ->suffix(' g/dL')
                    ->badge()
                    ->color('success')
                    ->placeholder('غير محدد'),
                TextEntry::make('weight')
                    ->label('الوزن')
                    ->suffix(' كجم')
                    ->badge()
                    ->color('info')
                    ->placeholder('غير محدد'),
                TextEntry::make('height')
                    ->label('الطول')
                    ->suffix(' سم')
                    ->badge()
                    ->color('warning')
                    ->placeholder('غير محدد'),
            ])->columns(3),

            Section::make('نتائج التسجيل')->schema([
                TextEntry::make('mass_result')
                    ->label('الكتلة')
                    ->placeholder('غير محدد'),
                IconEntry::make('is_negative')
                    ->label('سلبي')
                    ->boolean()
                    ->trueColor('success')
                    ->falseColor('gray'),
                IconEntry::make('is_positive')
                    ->label('إيجابي')
                    ->boolean()
                    ->trueColor('danger')
                    ->falseColor('gray'),
            ])->columns(3),

            Section::make('الإحالة للعيادة')->schema([
                TextEntry::make('referral_date')
                    ->label('تاريخ الإحالة')
                    ->date('d/m/Y')
                    ->placeholder('غير محدد'),
                TextEntry::make('referral_result')
                    ->label('نتيجة الإحالة')
                    ->badge()
                    ->color(fn ($state) => $state === 'إيجابي' ? 'danger' : 'success')
                    ->placeholder('غير محدد'),
                TextEntry::make('previous_visit')
                    ->label('زيارة سابقة')
                    ->placeholder('غير محدد')
                    ->columnSpanFull(),
            ])->columns(2),

            Section::make('ملاحظات')->schema([
                TextEntry::make('notes')
                    ->label('ملاحظات')
                    ->placeholder('لا توجد ملاحظات')
                    ->columnSpanFull(),
            ])->collapsible(),

            Section::make('معلومات النظام')->schema([
                TextEntry::make('created_at')
                    ->label('تاريخ الإنشاء')
                    ->dateTime('d/m/Y - h:i A'),
                TextEntry::make('updated_at')
                    ->label('تاريخ التحديث')
                    ->dateTime('d/m/Y - h:i A'),
            ])->columns(2)
            ->collapsible()
            ->collapsed(),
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

                Tables\Columns\TextColumn::make('national_id')
                    ->label('الرقم القومي')
                    ->searchable()
                    ->toggleable(),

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

                Tables\Columns\TextColumn::make('school_survey_date')
                    ->label('تاريخ المسح')
                    ->date('Y/m/d')
                    ->sortable(),

                Tables\Columns\TextColumn::make('hemoglobin')
                    ->label('الهيموجلوبين')
                    ->suffix(' g/dL')
                    ->sortable()
                    ->toggleable(),

                Tables\Columns\TextColumn::make('weight')
                    ->label('الوزن')
                    ->suffix(' كجم')
                    ->sortable()
                    ->toggleable(),

                Tables\Columns\TextColumn::make('height')
                    ->label('الطول')
                    ->suffix(' سم')
                    ->sortable()
                    ->toggleable(),

                Tables\Columns\IconColumn::make('is_positive')
                    ->label('إيجابي')
                    ->boolean()
                    ->trueColor('danger')
                    ->falseColor('gray')
                    ->toggleable(),

                Tables\Columns\IconColumn::make('is_negative')
                    ->label('سلبي')
                    ->boolean()
                    ->trueColor('success')
                    ->falseColor('gray')
                    ->toggleable(),

                Tables\Columns\TextColumn::make('referral_result')
                    ->label('نتيجة الإحالة')
                    ->badge()
                    ->color(fn ($state) => $state === 'إيجابي' ? 'danger' : 'success')
                    ->toggleable(),

                Tables\Columns\TextColumn::make('medical_area')
                    ->label('المنطقة الطبية')
                    ->toggleable(isToggledHiddenByDefault: true),

                Tables\Columns\TextColumn::make('linked_clinic_name')
                    ->label('عيادة الرابط')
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

                Tables\Filters\SelectFilter::make('referral_result')
                    ->label('نتيجة الإحالة')
                    ->options([
                        'سلبي' => 'سلبي',
                        'إيجابي' => 'إيجابي',
                    ]),

                Tables\Filters\TernaryFilter::make('is_positive')
                    ->label('نتيجة إيجابية'),


            ], layout: FiltersLayout::AboveContent)
            ->filtersFormColumns(5)
            ->headerActions([
                Action::make('export')
                    ->label('تصدير إلى Excel')
                    ->icon('heroicon-o-arrow-down-tray')
                    ->color('success')
                    ->action(function () {
                        return Excel::download(new HealthUnitRecordExport, 'health-unit-records-' . date('Y-m-d') . '.xlsx');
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
                            'الرقم', 'الاسم', 'الرقم القومي', 'الصف', 'الفصل',
                            'رقم تليفون ولي الأمر', 'الفرع', 'المنطقة الطبية',
                            'مكان التسجيل', 'اسم عيادة الرابط', 'تاريخ المسح بالمدرسة',
                            'الهيموجلوبين', 'الوزن', 'الطول', 'الكتلة',
                            'سلبي', 'إيجابي', 'تاريخ الإحالة', 'زيارة سابقة',
                            'نتيجة الإحالة', 'ملاحظات'
                        ];
                        
                        $sheet->fromArray($headers, null, 'A1');
                        
                        // تنسيق الرأس
                        $sheet->getStyle('A1:U1')->getFont()->setBold(true);
                        $sheet->getStyle('A1:U1')->getFill()
                            ->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)
                            ->getStartColor()->setRGB('4CAF50');
                        
                        // ضبط عرض الأعمدة
                        foreach (range('A', 'U') as $col) {
                            $sheet->getColumnDimension($col)->setAutoSize(true);
                        }
                        
                        $writer = new \PhpOffice\PhpSpreadsheet\Writer\Xlsx($spreadsheet);
                        $fileName = 'health-unit-template.xlsx';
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
                                    // البحث عن الطالب بالاسم أو الرقم القومي
                                    $user = User::where('name', $row[1])
                                        ->orWhere('national_id', $row[2])
                                        ->first();

                                    if (!$user) {
                                        $errorCount++;
                                        continue;
                                    }

                                    HealthUnitRecord::create([
                                        'user_id' => $user->id,
                                        'national_id' => $row[2] ?? null,
                                        'grade_id' => $user->grade_id,
                                        'classroom_id' => $user->classroom_id,
                                        'parent_phone' => $row[5] ?? null,
                                        'branch' => $row[6] ?? null,
                                        'medical_area' => $row[7] ?? null,
                                        'registration_place' => $row[8] ?? null,
                                        'linked_clinic_name' => $row[9] ?? null,
                                        'school_survey_date' => !empty($row[10]) ? $row[10] : null,
                                        'hemoglobin' => !empty($row[11]) ? $row[11] : null,
                                        'weight' => !empty($row[12]) ? $row[12] : null,
                                        'height' => !empty($row[13]) ? $row[13] : null,
                                        'mass_result' => $row[14] ?? null,
                                        'is_negative' => isset($row[15]) && in_array($row[15], ['نعم', '1', 'true']) ? true : false,
                                        'is_positive' => isset($row[16]) && in_array($row[16], ['نعم', '1', 'true']) ? true : false,
                                        'referral_date' => !empty($row[17]) ? $row[17] : null,
                                        'previous_visit' => $row[18] ?? null,
                                        'referral_result' => $row[19] ?? null,
                                        'notes' => $row[20] ?? null,
                                    ]);

                                    $successCount++;
                                } catch (\Exception $e) {
                                    $errorCount++;
                                }
                            }

                            Notification::make()
                                ->title('تم الاستيراد بنجاح!')
                                ->body("تم استيراد {$successCount} سجل. فشل {$errorCount} سجل.")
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
                                'الرقم', 'الاسم', 'الرقم القومي', 'الصف', 'الفصل',
                                'رقم تليفون ولي الأمر', 'الفرع', 'المنطقة الطبية',
                                'مكان التسجيل', 'اسم عيادة الرابط', 'تاريخ المسح بالمدرسة',
                                'الهيموجلوبين', 'الوزن', 'الطول', 'الكتلة',
                                'سلبي', 'إيجابي', 'تاريخ الإحالة', 'زيارة سابقة',
                                'نتيجة الإحالة', 'ملاحظات'
                            ];
                            $sheet->fromArray($headers, null, 'A1');
                            
                            // البيانات
                            $row = 2;
                            foreach ($records as $record) {
                                $data = [
                                    $record->id,
                                    $record->user?->name ?? '',
                                    $record->national_id ?? '',
                                    $record->grade?->grade_name ?? '',
                                    $record->classroom?->name ?? '',
                                    $record->parent_phone ?? '',
                                    $record->branch ?? '',
                                    $record->medical_area ?? '',
                                    $record->registration_place ?? '',
                                    $record->linked_clinic_name ?? '',
                                    $record->school_survey_date?->format('Y-m-d') ?? '',
                                    $record->hemoglobin ?? '',
                                    $record->weight ?? '',
                                    $record->height ?? '',
                                    $record->mass_result ?? '',
                                    $record->is_negative ? 'نعم' : 'لا',
                                    $record->is_positive ? 'نعم' : 'لا',
                                    $record->referral_date?->format('Y-m-d') ?? '',
                                    $record->previous_visit ?? '',
                                    $record->referral_result ?? '',
                                    $record->notes ?? '',
                                ];
                                $sheet->fromArray($data, null, 'A' . $row);
                                $row++;
                            }
                            
                            // تنسيق
                            $sheet->getStyle('A1:U1')->getFont()->setBold(true);
                            foreach (range('A', 'U') as $col) {
                                $sheet->getColumnDimension($col)->setAutoSize(true);
                            }
                            
                            $writer = new \PhpOffice\PhpSpreadsheet\Writer\Xlsx($spreadsheet);
                            $fileName = 'health-unit-selected-' . date('Y-m-d') . '.xlsx';
                            $tempFile = tempnam(sys_get_temp_dir(), $fileName);
                            $writer->save($tempFile);
                            
                            return response()->download($tempFile, $fileName)->deleteFileAfterSend(true);
                        }),
                ]),
            ])
            ->emptyStateActions([
                Tables\Actions\CreateAction::make()->label('إنشاء'),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListHealthUnitRecords::route('/'),
            'create' => Pages\CreateHealthUnitRecord::route('/create'),
            'edit' => Pages\EditHealthUnitRecord::route('/{record}/edit'),
            'view' => Pages\ViewHealthUnitRecord::route('/{record}'),
        ];
    }
}
