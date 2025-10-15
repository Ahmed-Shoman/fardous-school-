<?php

namespace App\Filament\Resources;

use App\Filament\Resources\SchoolFeeResource\Pages;
use App\Models\SchoolFee;
use App\Models\User;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Tables;
use Filament\Infolists;
use Filament\Infolists\Infolist;
use Filament\Tables\Table;
use Filament\Resources\Resource;
use Filament\Tables\Enums\FiltersLayout;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Filters\Filter;
use Filament\Forms\Components\DatePicker;
use Filament\Infolists\Components\TextEntry;
use Filament\Infolists\Components\Section;

class SchoolFeeResource extends Resource
{
    protected static ?string $model = SchoolFee::class;

    protected static ?string $navigationIcon  = 'heroicon-o-currency-dollar';
    protected static ?string $navigationLabel = ' كشف المصروفات بالصف ';
    protected static ?string $pluralModelLabel = 'المصروفات';
    protected static ?string $modelLabel       = 'مصروف';
    protected static ?string $navigationGroup  = 'المصروفات';

    public static function getNavigationBadge(): ?string
    {
        return (string) static::getModel()::count();
    }

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Select::make('grade_id')
                    ->label('الصف')
                    ->relationship('grade', 'grade_name')
                    ->searchable()
                    ->preload()
                    ->required()
                    ->live()
                    ->afterStateUpdated(fn ($state, callable $set) => $set('classroom_id', null)),

                Forms\Components\Select::make('classroom_id')
                    ->label('الفصل')
                    ->options(function (callable $get) {
                        $gradeId = $get('grade_id');
                        if (! $gradeId) {
                            return [];
                        }
                        return \App\Models\Classroom::where('grade_id', $gradeId)->pluck('name', 'id');
                    })
                    ->searchable()
                    ->required()
                    ->live()
                    ->afterStateUpdated(fn ($state, callable $set) => $set('user_id', null)),

                Forms\Components\Select::make('user_id')
                    ->label('اسم الطالب')
                    ->options(function (callable $get) {
                        $classroomId = $get('classroom_id');
                        if (! $classroomId) {
                            return [];
                        }
                        return User::where('classroom_id', $classroomId)->pluck('name', 'id');
                    })
                    ->searchable()
                    ->required()
                    ->live()
                    ->afterStateUpdated(function ($state, callable $set) {
                        if ($state) {
                            $student = User::with(['grade', 'classroom'])->find($state);
                            if ($student) {
                                $set('grade_id', $student->grade_id ?? null);
                                $set('classroom_id', $student->classroom_id ?? null);
                                $set('national_id', $student->national_id ?? '');
                            }
                        } else {
                            $set('grade_id', null);
                            $set('classroom_id', null);
                            $set('national_id', '');
                        }
                    }),

                Forms\Components\TextInput::make('national_id')
                    ->label('الرقم القومي')
                    ->disabled()
                    ->dehydrated(true),

                Forms\Components\TextInput::make('receipt_number')
                    ->label('رقم القسيمة'),

                Forms\Components\DatePicker::make('receipt_date')
                    ->label('تاريخ القسيمة'),

                Forms\Components\TextInput::make('amount_pounds')
                    ->label('المبلغ (جنيه)')
                    ->numeric()
                    ->required(),

                Forms\Components\TextInput::make('amount_piasters')
                    ->label('المبلغ (قرش)')
                    ->numeric()
                    ->default(0),

                Forms\Components\Select::make('payment_status')
                    ->label('الموقف من السداد')
                    ->options([
                        'مدفوع'     => 'مدفوع',
                        'غير مدفوع' => 'غير مدفوع',
                        'قسط'       => 'قسط',
                    ])
                    ->default('غير مدفوع'),

                Forms\Components\TextInput::make('academic_year')
                    ->label('العام الدراسي')
                    ->default(now()->year . '/' . (now()->year + 1)),

                Forms\Components\Textarea::make('notes')
                    ->label('ملاحظات')
                    ->columnSpanFull(),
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
                    ->color('warning'),
                TextEntry::make('classroom.name')
                    ->label('الفصل')
                    ->badge()
                    ->color('info'),
            ])->columns(2),

            Section::make('بيانات القسيمة')->schema([
                TextEntry::make('receipt_number')
                    ->label('رقم القسيمة')
                    ->badge()
                    ->color('primary')
                    ->placeholder('غير محدد'),
                TextEntry::make('receipt_date')
                    ->label('تاريخ القسيمة')
                    ->date('d/m/Y')
                    ->placeholder('غير محدد'),
            ])->columns(2),

            Section::make('بيانات المبلغ')->schema([
                TextEntry::make('amount_pounds')
                    ->label('المبلغ (جنيه)')
                    ->size('lg')
                    ->weight('bold')
                    ->color('success'),
                TextEntry::make('amount_piasters')
                    ->label('المبلغ (قرش)')
                    ->default('0'),
                TextEntry::make('total_amount')
                    ->label('الإجمالي')
                    ->getStateUsing(function ($record) {
                        $pounds = $record->amount_pounds ?? 0;
                        $piasters = $record->amount_piasters ?? 0;
                        return $pounds . ' جنيه و ' . $piasters . ' قرش';
                    })
                    ->badge()
                    ->color('success')
                    ->size('lg'),
            ])->columns(3),

            Section::make('حالة السداد')->schema([
                TextEntry::make('payment_status')
                    ->label('الموقف من السداد')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'مدفوع' => 'success',
                        'غير مدفوع' => 'danger',
                        'قسط' => 'warning',
                        default => 'gray',
                    })
                    ->size('lg'),
                TextEntry::make('academic_year')
                    ->label('العام الدراسي')
                    ->badge()
                    ->color('primary'),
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

                Tables\Columns\TextColumn::make('receipt_number')
                    ->label('رقم القسيمة')
                    ->searchable(),

                Tables\Columns\TextColumn::make('receipt_date')
                    ->label('تاريخ القسيمة')
                    ->date()
                    ->sortable(),

                Tables\Columns\TextColumn::make('amount_pounds')
                    ->label('المبلغ (جنيه)')
                    ->sortable(),

                Tables\Columns\TextColumn::make('amount_piasters')
                    ->label('المبلغ (قرش)'),

                Tables\Columns\TextColumn::make('payment_status')
                    ->label('الموقف من السداد')
                    ->badge()
                    ->colors([
                        'success' => 'مدفوع',
                        'danger'  => 'غير مدفوع',
                        'warning' => 'قسط',
                    ]),
            ])

            ->filters([

                SelectFilter::make('grade_id')
                    ->label('الصف')
                    ->relationship('grade', 'grade_name'),

                SelectFilter::make('classroom_id')
                    ->label('الفصل')
                    ->relationship('classroom', 'name'),

                SelectFilter::make('user_id')
                    ->label('الطالب')
                    ->options(User::orderBy('name')->pluck('name', 'id')->toArray()),

                SelectFilter::make('payment_status')
                    ->label('الموقف من السداد')
                    ->options([
                        'مدفوع'     => 'مدفوع',
                        'غير مدفوع' => 'غير مدفوع',
                        'قسط'       => 'قسط',
                    ]),

                SelectFilter::make('academic_year')
                    ->label('العام الدراسي')
                    ->options(
                        SchoolFee::query()
                            ->select('academic_year')
                            ->whereNotNull('academic_year')
                            ->distinct()
                            ->orderByDesc('academic_year')
                            ->pluck('academic_year', 'academic_year')
                            ->toArray()
                    ),

                Filter::make('receipt_date_on')
                    ->label('بيوم قسيمة محدد')
                    ->form([
                        DatePicker::make('on')->label('التاريخ'),
                    ])
                    ->query(fn ($query, array $data) =>
                        $query->when($data['on'] ?? null, fn ($q, $d) => $q->whereDate('receipt_date', $d))
                    )
                    ->indicateUsing(fn (array $data) =>
                        ($data['on'] ?? null) ? ('التاريخ: ' . $data['on']) : null
                    ),

                Filter::make('has_receipt_number')
                    ->label('له قسيمة؟')
                    ->query(fn ($q) => $q->whereNotNull('receipt_number')->where('receipt_number', '<>', ''))
                    ->toggle(),
            ], layout: FiltersLayout::AboveContent)
            ->filtersFormColumns(3)
            ->persistFiltersInSession()

            ->headerActions([
                Tables\Actions\Action::make('import')
                    ->label('استيراد ملف')
                    ->color('success')
                    ->icon('heroicon-o-arrow-down-tray')
                    ->form([
                        Forms\Components\FileUpload::make('file')
                            ->label('اختر ملف')
                            ->acceptedFileTypes(['text/csv', 'application/csv'])
                            ->required(),
                    ])
                    ->action(function (array $data) {
                        try {
                            $filePath = storage_path('app/public/' . $data['file']);
                            if (($handle = fopen($filePath, 'r')) !== false) {
                                $header       = fgetcsv($handle);
                                $successCount = 0;
                                $errorCount   = 0;
                                $errors       = [];

                                $header = array_map(function ($col) {
                                    return trim(str_replace(["\xEF\xBB\xBF", "\ufeff"], '', $col));
                                }, $header);

                                while (($row = fgetcsv($handle)) !== false) {
                                    try {
                                        if (empty(array_filter($row))) continue;
                                        if (count($row) < count($header)) {
                                            $row = array_pad($row, count($header), '');
                                        }
                                        $rowData = [];
                                        foreach ($header as $index => $column) {
                                            $value = isset($row[$index]) ? trim($row[$index]) : null;
                                            $rowData[$column] = ($value === '' ? null : $value);
                                        }

                                        if (! isset($rowData['user_id']) || ! is_numeric($rowData['user_id'])) {
                                            $rowData['user_id'] = null;
                                        }

                                        \App\Models\SchoolFee::create($rowData);
                                        $successCount++;
                                    } catch (\Exception $e) {
                                        $errors[] = "خطأ في معالجة صف: " . $e->getMessage();
                                        $errorCount++;
                                    }
                                }

                                fclose($handle);

                                $message = "تم استيراد {$successCount} سجل";
                                if ($errorCount > 0) {
                                    $message .= " (تم تجاهل {$errorCount} صف غير صالح)";
                                }

                                \Filament\Notifications\Notification::make()
                                    ->title($successCount > 0 ? "اكتمل الاستيراد" : "فشل الاستيراد")
                                    ->body($message)
                                    ->color($successCount > 0 ? 'success' : 'danger')
                                    ->send();
                            }
                        } catch (\Exception $e) {
                            \Filament\Notifications\Notification::make()
                                ->title("خطأ في قراءة الملف")
                                ->body("حدث خطأ: " . $e->getMessage())
                                ->danger()
                                ->send();
                        }
                    }),

                Tables\Actions\Action::make('export')
                    ->label('تصدير ملف')
                    ->color('primary')
                    ->icon('heroicon-o-arrow-up-tray')
                    ->action(function () {
                        $fileName = 'school_fees_' . now()->format('Y_m_d_H_i_s') . '.csv';

                        $fees = \App\Models\SchoolFee::with(['grade', 'classroom', 'user'])->get();

                        if ($fees->isEmpty()) {
                            \Filament\Notifications\Notification::make()
                                ->title("لا توجد بيانات للتصدير")
                                ->body("لا توجد سجلات مصروفات")
                                ->warning()
                                ->send();
                            return;
                        }

                        $header = [
                            'grade_id',
                            'grade_name',
                            'classroom_id',
                            'classroom_name',
                            'user_id',
                            'student_name',
                            'national_id',
                            'receipt_number',
                            'receipt_date',
                            'amount_pounds',
                            'amount_piasters',
                            'payment_status',
                            'academic_year',
                            'notes',
                        ];

                        return response()->streamDownload(function () use ($fees, $header) {
                            $handle = fopen('php://output', 'w');
                            fprintf($handle, chr(0xEF) . chr(0xBB) . chr(0xBF));
                            fputcsv($handle, $header);

                            foreach ($fees as $fee) {
                                fputcsv($handle, [
                                    $fee->grade_id,
                                    $fee->grade?->grade_name ?? '',
                                    $fee->classroom_id,
                                    $fee->classroom?->name ?? '',
                                    $fee->user_id,
                                    $fee->user?->name ?? '',
                                    $fee->national_id ?? '',
                                    $fee->receipt_number ?? '',
                                    $fee->receipt_date ?? '',
                                    $fee->amount_pounds ?? '',
                                    $fee->amount_piasters ?? '',
                                    $fee->payment_status ?? '',
                                    $fee->academic_year ?? '',
                                    $fee->notes ?? '',
                                ]);
                            }

                            fclose($handle);
                        }, $fileName, [
                            'Content-Type' => 'text/csv; charset=UTF-8',
                        ]);
                    }),
            ])

            ->actions([
                Tables\Actions\ViewAction::make(),
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\DeleteBulkAction::make(),
            ]);
    }

    public static function getRelations(): array
    {
        return [];
    }

    public static function getPages(): array
    {
        return [
            'index'  => Pages\ListSchoolFees::route('/'),
            'create' => Pages\CreateSchoolFee::route('/create'),
            'view'   => Pages\ViewSchoolFee::route('/{record}'),
            'edit'   => Pages\EditSchoolFee::route('/{record}/edit'),
        ];
    }
}
