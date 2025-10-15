<?php

namespace App\Filament\Resources;

use App\Filament\Resources\FinalEvaluationResource\Pages;
use App\Models\Evaluation;
use App\Models\User;
use App\Models\Subject;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Tables\Enums\FiltersLayout;
use Filament\Tables\Actions\Action;
use Filament\Notifications\Notification;
use Illuminate\Database\Eloquent\Builder;
use Livewire\Component as Livewire;
use Filament\Infolists;
use Filament\Infolists\Infolist;

class FinalEvaluationResource extends Resource
{
    protected static ?string $model = Evaluation::class;
    protected static ?string $navigationLabel = 'الدرجات النهائية';
    protected static ?string $modelLabel = 'درجة نهائية';
    protected static ?string $pluralModelLabel = 'الدرجات النهائية';
    protected static ?string $navigationIcon = 'heroicon-o-chart-bar';
    protected static ?int $navigationSort = 7;

    public static function getNavigationBadge(): ?string
    {
        return (string) static::getModel()::whereNull('week_number')->count();
    }

    public static function getEloquentQuery(): Builder
    {
        return parent::getEloquentQuery()->whereNull('week_number');
    }

    protected static function calculateTotals(callable $set, callable $get): void
    {
        $avgWeekly = (float) ($get('avg_weekly_score') ?? 0);
        $midterm1 = (float) ($get('midterm_exam') ?? 0);
        $midterm2 = (float) ($get('second_midterm_exam') ?? 0);
        $finalExam = (float) ($get('final_exam') ?? 0);

        $avgMidterm = 0;
        if ($midterm1 > 0 && $midterm2 > 0) {
            $avgMidterm = ($midterm1 + $midterm2) / 2;
        } elseif ($midterm1 > 0) {
            $avgMidterm = $midterm1;
        } elseif ($midterm2 > 0) {
            $avgMidterm = $midterm2;
        }
        $set('avg_midterm_exams', $avgMidterm);

        $total = $avgWeekly + $avgMidterm + $finalExam;
        $set('total_evaluation', $total);

        if ($total >= 90) {
            $set('status', 'ممتاز');
        } elseif ($total >= 80) {
            $set('status', 'جيد جداً');
        } elseif ($total >= 70) {
            $set('status', 'جيد');
        } elseif ($total >= 60) {
            $set('status', 'مقبول');
        } else {
            $set('status', 'يحتاج متابعة');
        }


        $userId = $get('user_id');
        $subjectId = $get('subject_id');
        $passingMark = 50;

        if ($userId && $subjectId) {
            $user = \App\Models\User::find($userId);
            if ($user && $user->stage_id) {
                $criterion = \App\Models\SuccessCriterion::where('subject_id', $subjectId)
                    ->where('stage_id', $user->stage_id)
                    ->first();
                if ($criterion) {
                    $passingMark = $criterion->passing_mark;
                }
            }
        }

        if ($total >= $passingMark) {
            $set('result', 'ناجح');
        } elseif ($total > 0) {
            $set('result', 'راسب');
        } else {
            $set('result', 'لم يتم التقييم');
        }
    }

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make('معلومات الطالب والمادة')
                    ->schema([
                        Forms\Components\Select::make('stage_id')
                            ->label('المرحلة')
                            ->options(\App\Models\Stage::pluck('stage_name', 'id')->toArray())
                            ->preload()
                            ->live()
                            ->afterStateUpdated(function (callable $set) {
                                $set('grade_id', null);
                                $set('classroom_id', null);
                                $set('user_id', null);
                            })
                            ->dehydrated(false),

                        Forms\Components\Select::make('grade_id')
                            ->label('الصف')
                            ->options(function (callable $get) {
                                $stageId = $get('stage_id');
                                if (!$stageId) {
                                    return [];
                                }
                                return \App\Models\Grade::where('stage_id', $stageId)
                                    ->pluck('grade_name', 'id')
                                    ->toArray();
                            })
                            ->live()
                            ->afterStateUpdated(function (callable $set) {
                                $set('classroom_id', null);
                                $set('user_id', null);
                            })
                            ->disabled(fn(callable $get) => !$get('stage_id'))
                            ->dehydrated(false),

                        Forms\Components\Select::make('classroom_id')
                            ->label('الفصل')
                            ->options(function (callable $get) {
                                $gradeId = $get('grade_id');
                                if (!$gradeId) {
                                    return [];
                                }
                                return \App\Models\Classroom::where('grade_id', $gradeId)
                                    ->pluck('name', 'id')
                                    ->toArray();
                            })
                            ->live()
                            ->afterStateUpdated(function (callable $set) {
                                $set('user_id', null);
                            })
                            ->disabled(fn(callable $get) => !$get('grade_id'))
                            ->dehydrated(false),

                        Forms\Components\Select::make('user_id')
                            ->label('اسم الطالب')
                            ->options(function (callable $get) {
                                $classroomId = $get('classroom_id');
                                if (!$classroomId) {
                                    return [];
                                }
                                return \App\Models\User::where('classroom_id', $classroomId)
                                    ->pluck('name', 'id')
                                    ->toArray();
                            })
                            ->searchable()
                            ->required()
                            ->disabled(fn(callable $get) => !$get('classroom_id')),

                        Forms\Components\Select::make('subject_id')
                            ->label('المادة')
                            ->relationship('subject', 'name')
                            ->searchable()
                            ->preload()
                            ->required(),
                    ])->columns(3),

                Forms\Components\Section::make('الاختبار النهائي')
                    ->schema([
                        Forms\Components\TextInput::make('final_exam')
                            ->label('الاختبار النهائي')
                            ->numeric()
                            ->minValue(0)
                            ->maxValue(60)
                            ->default(0)
                            ->required()
                            ->suffix('/ 60')
                            ->live(onBlur: true)
                            ->afterStateUpdated(function ($state, callable $set, callable $get) {
                                self::calculateTotals($set, $get);
                            }),
                    ])->columns(1),

                Forms\Components\Section::make('الدرجات الأخرى')
                    ->schema([
                        Forms\Components\TextInput::make('avg_weekly_score')
                            ->label('متوسط التقييمات الأسبوعية')
                            ->numeric()
                            ->minValue(0)
                            ->maxValue(30)
                            ->default(0)
                            ->required()
                            ->suffix('/ 30')
                            ->readOnly()
                            ->dehydrated()
                            ->helperText('يتم حسابه من التقييمات الأسبوعية'),

                        Forms\Components\TextInput::make('midterm_exam')
                            ->label('اختبار الشهر الأول')
                            ->numeric()
                            ->minValue(0)
                            ->maxValue(10)
                            ->default(0)
                            ->required()
                            ->suffix('/ 10')
                            ->live(onBlur: true)
                            ->afterStateUpdated(function ($state, callable $set, callable $get) {
                                self::calculateTotals($set, $get);
                            }),

                        Forms\Components\TextInput::make('second_midterm_exam')
                            ->label('اختبار الشهر الثاني')
                            ->numeric()
                            ->minValue(0)
                            ->maxValue(10)
                            ->default(0)
                            ->required()
                            ->suffix('/ 10')
                            ->live(onBlur: true)
                            ->afterStateUpdated(function ($state, callable $set, callable $get) {
                                self::calculateTotals($set, $get);
                            }),

                        Forms\Components\TextInput::make('avg_midterm_exams')
                            ->label('متوسط الشهرين')
                            ->numeric()
                            ->readOnly()
                            ->dehydrated()
                            ->suffix('/ 10')
                            ->helperText('يتم حسابه تلقائياً'),

                        Forms\Components\TextInput::make('total_evaluation')
                            ->label('المجموع النهائي')
                            ->numeric()
                            ->readOnly()
                            ->dehydrated()
                            ->suffix('/ 100')
                            ->helperText('يتم حسابه تلقائياً'),

                        Forms\Components\Select::make('status')
                            ->label('الحالة')
                            ->options([
                                'ممتاز' => 'ممتاز',
                                'جيد جداً' => 'جيد جداً',
                                'جيد' => 'جيد',
                                'مقبول' => 'مقبول',
                                'يحتاج متابعة' => 'يحتاج متابعة',
                            ])
                            ->disabled()
                            ->dehydrated(),

                        Forms\Components\Select::make('result')
                            ->label('النتيجة')
                            ->options([
                                'ناجح' => 'ناجح',
                                'راسب' => 'راسب',
                                'لم يتم التقييم' => 'لم يتم التقييم',
                            ])
                            ->disabled()
                            ->dehydrated(),
                    ])->columns(3),

                Forms\Components\Section::make('ملاحظات')
                    ->schema([
                        Forms\Components\Textarea::make('remarks')
                            ->label('ملاحظات')
                            ->rows(3)
                            ->columnSpanFull(),
                    ]),
            ]);
    }

    public static function infolist(Infolist $infolist): Infolist
    {
        return $infolist
            ->schema([
                Infolists\Components\Section::make('معلومات الطالب والمادة')
                    ->schema([
                        Infolists\Components\TextEntry::make('user.name')
                            ->label('اسم الطالب')
                            ->icon('heroicon-o-user')
                            ->weight('bold')
                            ->size('lg'),

                        Infolists\Components\TextEntry::make('user.code')
                            ->label('كود الطالب')
                            ->icon('heroicon-o-identification')
                            ->badge()
                            ->color('primary'),

                        Infolists\Components\TextEntry::make('user.stage.stage_name')
                            ->label('المرحلة')
                            ->badge()
                            ->color('warning'),

                        Infolists\Components\TextEntry::make('user.grade.grade_name')
                            ->label('الصف')
                            ->badge()
                            ->color('info'),

                        Infolists\Components\TextEntry::make('user.classroom.name')
                            ->label('الفصل')
                            ->badge()
                            ->color('success'),

                        Infolists\Components\TextEntry::make('subject.name')
                            ->label('المادة')
                            ->icon('heroicon-o-book-open')
                            ->badge()
                            ->color('primary')
                            ->size('lg'),
                    ])->columns(3),

                Infolists\Components\Section::make('الدرجات')
                    ->schema([
                        Infolists\Components\TextEntry::make('avg_weekly_score')
                            ->label('متوسط التقييمات الأسبوعية')
                            ->suffix(' / 30')
                            ->badge()
                            ->color('success')
                            ->formatStateUsing(fn($state) => number_format($state, 2)),

                        Infolists\Components\TextEntry::make('midterm_exam')
                            ->label('اختبار الشهر الأول')
                            ->suffix(' / 10')
                            ->badge()
                            ->color('info')
                            ->formatStateUsing(fn($state) => number_format($state, 2)),

                        Infolists\Components\TextEntry::make('second_midterm_exam')
                            ->label('اختبار الشهر الثاني')
                            ->suffix(' / 10')
                            ->badge()
                            ->color('info')
                            ->formatStateUsing(fn($state) => number_format($state, 2)),

                        Infolists\Components\TextEntry::make('avg_midterm_exams')
                            ->label('متوسط الشهرين')
                            ->suffix(' / 10')
                            ->badge()
                            ->color('warning')
                            ->formatStateUsing(fn($state) => number_format($state, 2)),

                        Infolists\Components\TextEntry::make('final_exam')
                            ->label('الاختبار النهائي')
                            ->suffix(' / 60')
                            ->badge()
                            ->color('primary')
                            ->weight('bold')
                            ->size('lg')
                            ->formatStateUsing(fn($state) => number_format($state, 2)),

                        Infolists\Components\TextEntry::make('total_evaluation')
                            ->label('المجموع النهائي')
                            ->suffix(' / 100')
                            ->badge()
                            ->color('success')
                            ->weight('bold')
                            ->size('lg')
                            ->formatStateUsing(fn($state) => number_format($state, 2)),
                    ])->columns(3),

                Infolists\Components\Section::make('النتيجة والحالة')
                    ->schema([
                        Infolists\Components\TextEntry::make('status')
                            ->label('الحالة')
                            ->badge()
                            ->size('lg')
                            ->color(fn(string $state): string => match ($state) {
                                'ممتاز' => 'success',
                                'جيد جداً' => 'info',
                                'جيد' => 'warning',
                                'مقبول' => 'gray',
                                'يحتاج متابعة' => 'danger',
                                default => 'gray',
                            }),

                        Infolists\Components\TextEntry::make('result')
                            ->label('النتيجة')
                            ->badge()
                            ->size('lg')
                            ->weight('bold')
                            ->color(fn(string $state): string => match ($state) {
                                'ناجح' => 'success',
                                'راسب' => 'danger',
                                'لم يتم التقييم' => 'gray',
                                default => 'gray',
                            }),
                    ])->columns(2),

                Infolists\Components\Section::make('ملاحظات')
                    ->schema([
                        Infolists\Components\TextEntry::make('remarks')
                            ->label('ملاحظات')
                            ->default('لا توجد ملاحظات')
                            ->columnSpanFull(),
                    ])
                    ->collapsible(),

                Infolists\Components\Section::make('معلومات إضافية')
                    ->schema([
                        Infolists\Components\TextEntry::make('created_at')
                            ->label('تاريخ الإنشاء')
                            ->dateTime('d/m/Y H:i')
                            ->icon('heroicon-o-calendar'),

                        Infolists\Components\TextEntry::make('updated_at')
                            ->label('آخر تحديث')
                            ->dateTime('d/m/Y H:i')
                            ->icon('heroicon-o-clock'),
                    ])
                    ->columns(2)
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
                    ->sortable()
                    ->weight('bold'),

                Tables\Columns\TextColumn::make('user.code')
                    ->label('كود الطالب')
                    ->searchable()
                    ->sortable()
                    ->badge()
                    ->color('primary'),

                Tables\Columns\TextColumn::make('user.stage.stage_name')
                    ->label('المرحلة')
                    ->badge()
                    ->color('warning')
                    ->sortable()
                    ->toggleable(),

                Tables\Columns\TextColumn::make('user.grade.grade_name')
                    ->label('الصف')
                    ->badge()
                    ->color('info')
                    ->sortable()
                    ->toggleable(),

                Tables\Columns\TextColumn::make('user.classroom.name')
                    ->label('الفصل')
                    ->badge()
                    ->color('success')
                    ->sortable()
                    ->toggleable(),

                Tables\Columns\TextColumn::make('subject.name')
                    ->label('المادة')
                    ->badge()
                    ->color('primary')
                    ->searchable()
                    ->sortable(),

                Tables\Columns\TextColumn::make('avg_weekly_score')
                    ->label('متوسط الأسبوعي')
                    ->color('success')
                    ->suffix('/30')
                    ->sortable()
                    ->formatStateUsing(fn($state) => number_format($state, 2)),

                Tables\Columns\TextColumn::make('avg_midterm_exams')
                    ->label('متوسط الشهرين')
                    ->numeric()
                    ->color('warning')
                    ->suffix(' / 10')
                    ->sortable()
                    ->formatStateUsing(fn($state) => number_format($state, 2)),

                Tables\Columns\TextColumn::make('final_exam')
                    ->label('الاختبار النهائي')
                    ->badge()
                    ->color('info')
                    ->suffix('/60')
                    ->formatStateUsing(fn($state) => number_format($state, 2)),

                Tables\Columns\TextColumn::make('total_evaluation')
                    ->label('المجموع النهائي')
                    ->badge()
                    ->color('success')
                    ->suffix('/100')
                    ->weight('bold')
                    ->sortable()
                    ->formatStateUsing(
                        fn($state, $record) =>
                        $record->final_exam > 0 ? number_format($state, 2) : '-'
                    )
                    ->placeholder('-'),

                Tables\Columns\TextColumn::make('status')
                    ->label('الحالة')
                    ->badge()
                    ->color(fn(string $state): string => match ($state) {
                        'ممتاز' => 'success',
                        'جيد جداً' => 'info',
                        'جيد' => 'warning',
                        'مقبول' => 'gray',
                        'يحتاج متابعة' => 'danger',
                        default => 'gray',
                    })
                    ->sortable()
                    ->formatStateUsing(
                        fn($state, $record) =>
                        $record->final_exam > 0 ? $state : '-'
                    )
                    ->placeholder('-'),

                Tables\Columns\TextColumn::make('result')
                    ->label('النتيجة')
                    ->badge()
                    ->color(
                        fn(string $state, $record): string =>
                        $record->final_exam > 0 ? match ($state) {
                            'ناجح' => 'success',
                            'راسب' => 'danger',
                            'لم يتم التقييم' => 'gray',
                            default => 'gray',
                        } : 'gray'
                    )
                    ->sortable()
                    ->weight('bold')
                    ->formatStateUsing(
                        fn($state, $record) =>
                        $record->final_exam > 0 ? $state : '-'
                    )
                    ->placeholder('-'),

                Tables\Columns\TextColumn::make('created_at')
                    ->label('تاريخ الإنشاء')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('grade')
                    ->label('الصف')
                    ->relationship('user.grade', 'grade_name')
                    ->searchable()
                    ->preload(),

                Tables\Filters\SelectFilter::make('classroom')
                    ->label('الفصل')
                    ->relationship('user.classroom', 'name')
                    ->searchable()
                    ->preload(),

                Tables\Filters\SelectFilter::make('subject_id')
                    ->label('المادة')
                    ->relationship('subject', 'name')
                    ->searchable()
                    ->preload(),

                Tables\Filters\SelectFilter::make('result')
                    ->label('النتيجة')
                    ->options([
                        'ناجح' => 'ناجح',
                        'راسب' => 'راسب',
                    ]),
            ], layout: FiltersLayout::AboveContent)
            ->filtersFormColumns(4)
            ->headerActions([
                Action::make('export')
                    ->label('تصدير إلى Excel')
                    ->icon('heroicon-o-arrow-down-tray')
                    ->color('success')
                    ->action(function () {
                        $evaluations = Evaluation::with(['user', 'subject'])
                            ->whereNull('week_number')
                            ->get();

                        $spreadsheet = new \PhpOffice\PhpSpreadsheet\Spreadsheet();
                        $sheet = $spreadsheet->getActiveSheet();

                        $headers = [
                            'الرقم',
                            'اسم الطالب',
                            'كود الطالب',
                            'الفصل',
                            'المادة',
                            'متوسط الأسبوعي',
                            'اختبار الشهر الأول',
                            'الاختبار النهائي',
                            'المجموع النهائي',
                            'الحالة',
                            'ملاحظات'
                        ];
                        $sheet->fromArray($headers, null, 'A1');

                        $row = 2;
                        foreach ($evaluations as $evaluation) {
                            $data = [
                                $evaluation->id,
                                $evaluation->user?->name ?? '',
                                $evaluation->user?->code ?? '',
                                $evaluation->user?->classroom?->name ?? '',
                                $evaluation->subject?->name ?? '',
                                number_format($evaluation->avg_weekly_score ?? 0, 2),
                                number_format($evaluation->midterm_exam ?? 0, 2),
                                number_format($evaluation->final_exam ?? 0, 2),
                                number_format($evaluation->total_evaluation ?? 0, 2),
                                $evaluation->status ?? '',
                                $evaluation->remarks ?? '',
                            ];
                            $sheet->fromArray($data, null, 'A' . $row);
                            $row++;
                        }
                        $sheet->getStyle('A1:K1')->getFont()->setBold(true);
                        $sheet->getStyle('A1:K1')->getFill()
                            ->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)
                            ->getStartColor()->setRGB('4CAF50');

                        foreach (range('A', 'K') as $col) {
                            $sheet->getColumnDimension($col)->setAutoSize(true);
                        }

                        $writer = new \PhpOffice\PhpSpreadsheet\Writer\Xlsx($spreadsheet);
                        $fileName = 'final-evaluations-' . date('Y-m-d') . '.xlsx';
                        $tempFile = tempnam(sys_get_temp_dir(), $fileName);
                        $writer->save($tempFile);

                        return response()->download($tempFile, $fileName)->deleteFileAfterSend(true);
                    }),
            ])
            ->actions([
                Tables\Actions\ViewAction::make()->label('عرض'),
                Tables\Actions\EditAction::make()->label('تعديل'),
                Tables\Actions\DeleteAction::make()
                    ->label('حذف')
                    ->requiresConfirmation()
                    ->modalHeading('حذف التقييم')
                    ->modalDescription('هل أنت متأكد من حذف هذا التقييم؟ لا يمكن التراجع عن هذا الإجراء.')
                    ->modalSubmitActionLabel('نعم، احذف')
                    ->modalCancelActionLabel('إلغاء'),

                Tables\Actions\Action::make('view_weekly')
                    ->label('عرض التقييمات الأسبوعية')
                    ->icon('heroicon-o-calendar')
                    ->color('info')
                    ->url(
                        fn(Evaluation $record): string =>
                        route('filament.admin.resources.weekly-evaluations.index', [
                            'tableFilters' => [
                                'user_id' => ['value' => $record->user_id],
                                'subject_id' => ['value' => $record->subject_id],
                            ]
                        ])
                    ),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make()
                        ->label('حذف المحدد')
                        ->requiresConfirmation()
                        ->modalHeading('حذف التقييمات المحددة')
                        ->modalDescription('هل أنت متأكد من حذف التقييمات المحددة؟ لا يمكن التراجع عن هذا الإجراء.')
                        ->modalSubmitActionLabel('نعم، احذف الكل')
                        ->modalCancelActionLabel('إلغاء'),

                    Tables\Actions\BulkAction::make('export_selected')
                        ->label('تصدير المحدد')
                        ->icon('heroicon-o-arrow-down-tray')
                        ->color('success')
                        ->action(function ($records) {
                            $spreadsheet = new \PhpOffice\PhpSpreadsheet\Spreadsheet();
                            $sheet = $spreadsheet->getActiveSheet();

                            $headers = [
                                'الرقم',
                                'اسم الطالب',
                                'كود الطالب',
                                'الفصل',
                                'المادة',
                                'متوسط الأسبوعي',
                                'اختبار الشهر الأول',
                                'الاختبار النهائي',
                                'المجموع النهائي',
                                'الحالة',
                                'ملاحظات'
                            ];
                            $sheet->fromArray($headers, null, 'A1');

                            $row = 2;
                            foreach ($records as $evaluation) {
                                $data = [
                                    $evaluation->id,
                                    $evaluation->user?->name ?? '',
                                    $evaluation->user?->code ?? '',
                                    $evaluation->user?->classroom?->name ?? '',
                                    $evaluation->subject?->name ?? '',
                                    number_format($evaluation->avg_weekly_score ?? 0, 2),
                                    number_format($evaluation->midterm_exam ?? 0, 2),
                                    number_format($evaluation->final_exam ?? 0, 2),
                                    number_format($evaluation->total_evaluation ?? 0, 2),
                                    $evaluation->status ?? '',
                                    $evaluation->remarks ?? '',
                                ];
                                $sheet->fromArray($data, null, 'A' . $row);
                                $row++;
                            }

                            $sheet->getStyle('A1:K1')->getFont()->setBold(true);
                            foreach (range('A', 'K') as $col) {
                                $sheet->getColumnDimension($col)->setAutoSize(true);
                            }

                            $writer = new \PhpOffice\PhpSpreadsheet\Writer\Xlsx($spreadsheet);
                            $fileName = 'final-evaluations-selected-' . date('Y-m-d') . '.xlsx';
                            $tempFile = tempnam(sys_get_temp_dir(), $fileName);
                            $writer->save($tempFile);

                            return response()->download($tempFile, $fileName)->deleteFileAfterSend(true);
                        }),
                ]),
            ])
            ->defaultSort('total_evaluation', 'desc');
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListFinalEvaluations::route('/'),
            'create' => Pages\CreateFinalEvaluation::route('/create'),
            'view' => Pages\ViewFinalEvaluation::route('/{record}'),
            'edit' => Pages\EditFinalEvaluation::route('/{record}/edit'),
        ];
    }
}
