<?php

namespace App\Filament\Resources;

use App\Filament\Resources\WeeklyEvaluationResource\Pages;
use App\Models\WeeklyEvaluation;
use App\Models\Grade;
use App\Models\Classroom;
use App\Models\Subject;
use App\Models\User;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Tables\Enums\FiltersLayout;

class WeeklyEvaluationResource extends Resource
{
    protected static ?string $model = WeeklyEvaluation::class;

    protected static ?string $navigationIcon  = 'heroicon-o-calendar-days';
    protected static ?string $navigationGroup = 'التقييمات';
    protected static ?string $navigationLabel = 'تقييمات الأسبوع';
    protected static ?string $modelLabel      = 'تقييم أسبوعي';
    protected static ?string $pluralModelLabel= 'تقييمات أسبوعية';

    public static function getNavigationBadge(): ?string
    {
        return (string) static::getModel()::count();
    }

    public static function form(Form $form): Form
    {
        return $form->schema([
            Forms\Components\Section::make('بيانات التقييم')
                ->columns(3)
                ->schema([
                    Forms\Components\Select::make('user_id')
                        ->label('الطالب')
                        ->options(User::query()->pluck('name','id'))
                        ->searchable()->preload()->required(),

                    Forms\Components\Select::make('subject_id')
                        ->label('المادة')
                        ->options(Subject::query()->pluck('name','id'))
                        ->searchable()->preload()->required()
                        ->reactive(),

                    Forms\Components\Select::make('month')
                        ->label('الشهر')
                        ->options([
                            1 => 'الشهر الأول',
                            2 => 'الشهر الثاني',
                        ])
                        ->required()
                        ->reactive(),

                    Forms\Components\Select::make('week_number')
                        ->label('رقم الأسبوع')
                        ->options(function (Forms\Get $get) {
                            $subjectId = $get('subject_id');
                            $month = $get('month');

                            if (!$subjectId || !$month) {
                                return [
                                    1 => 'الأسبوع 1',
                                    2 => 'الأسبوع 2',
                                    3 => 'الأسبوع 3',
                                    4 => 'الأسبوع 4',
                                ];
                            }

                            $lastWeek = WeeklyEvaluation::where('subject_id', $subjectId)
                                ->where('month', $month)
                                ->max('week_number');


                            if ($month == 2) {
                                $month1Complete = WeeklyEvaluation::where('subject_id', $subjectId)
                                    ->where('month', 1)
                                    ->where('week_number', 4)
                                    ->exists();

                                if (!$month1Complete) {
                                    return [];
                                }
                            }

                            $availableWeeks = [];

                            if (!$lastWeek) {

                                $availableWeeks[1] = 'الأسبوع 1';
                            } else {
                                $nextWeek = $lastWeek + 1;
                                if ($nextWeek <= 4) {
                                    $availableWeeks[$nextWeek] = "الأسبوع $nextWeek";
                                }
                            }

                            return $availableWeeks;
                        })
                        ->reactive()
                        ->helperText(function (Forms\Get $get) {
                            $subjectId = $get('subject_id');
                            $month = $get('month');

                            if (!$subjectId || !$month) {
                                return 'اختر المادة والشهر أولاً';
                            }

                            if ($month == 2) {
                                $month1Complete = WeeklyEvaluation::where('subject_id', $subjectId)
                                    ->where('month', 1)
                                    ->where('week_number', 4)
                                    ->exists();

                                if (!$month1Complete) {
                                    return '⚠ يجب إكمال جميع أسابيع الشهر الأول أولاً';
                                }
                            }

                            $lastWeek = WeeklyEvaluation::where('subject_id', $subjectId)
                                ->where('month', $month)
                                ->max('week_number');

                            if (!$lastWeek) {
                                return '✅ يمكنك البدء بالأسبوع 1';
                            } elseif ($lastWeek < 4) {
                                return "✅ الأسبوع التالي المتاح: " . ($lastWeek + 1);
                            } else {
                                return '✅ تم إكمال جميع الأسابيع';
                            }
                        })
                        ->required(),

                    Forms\Components\DatePicker::make('week_start')
                        ->label('تاريخ بداية الأسبوع'),
                ]),

            Forms\Components\Section::make('الدرجات الأسبوعية (من 30)')
                ->columns(3)
                ->schema([
                    Forms\Components\TextInput::make('homework_score')
                        ->label('كراسة الواجب')
                        ->numeric()->minValue(0)->maxValue(5)
                        ->suffix('/ 5'),

                    Forms\Components\TextInput::make('activity_score')
                        ->label('النشاط')
                        ->numeric()->minValue(0)->maxValue(5)
                        ->suffix('/ 5'),

                    Forms\Components\TextInput::make('class_participation')
                        ->label('التفاعل داخل الفصل')
                        ->numeric()->minValue(0)->maxValue(5)
                        ->suffix('/ 5'),

                    Forms\Components\TextInput::make('performance_task')
                        ->label('المهام الأدائية')
                        ->numeric()->minValue(0)->maxValue(8)
                        ->suffix('/ 8'),

                    Forms\Components\TextInput::make('weekly_test')
                        ->label('الاختبار الأسبوعي')
                        ->numeric()->minValue(0)->maxValue(7)
                        ->suffix('/ 7'),

                    Forms\Components\TextInput::make('weekly_total')
                        ->label('المجموع الأسبوعي')
                        ->numeric()
                        ->disabled()
                        ->suffix('/ 30'),
                ]),

            Forms\Components\Section::make('اختبارات الشهرين')
                ->columns(2)
                ->schema([
                    Forms\Components\TextInput::make('midterm_exam')
                        ->label('اختبار الشهر الأول')
                        ->numeric()->minValue(0)->maxValue(10)
                        ->suffix('/ 10')
                        ->reactive(),

                    Forms\Components\TextInput::make('second_midterm_exam')
                        ->label('اختبار الشهر الثاني')
                        ->numeric()->minValue(0)->maxValue(10)
                        ->suffix('/ 10')
                        ->reactive(),

                    Forms\Components\TextInput::make('avg_midterm_exams')
                        ->label('مجموع الشهرين')
                        ->numeric()
                        ->disabled()
                        ->suffix('/ 10'),

                    Forms\Components\TextInput::make('total_with_midterms')
                        ->label('المجموع الكلي')
                        ->numeric()
                        ->disabled()
                        ->suffix('/ 40'),
                ]),

            Forms\Components\Section::make('ملاحظات')
                ->schema([
                    Forms\Components\Textarea::make('remarks')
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
                Tables\Columns\TextColumn::make('user.name')->label('الطالب')->sortable()->searchable(),
                Tables\Columns\TextColumn::make('subject.name')->label('المادة')->sortable()->searchable(),
                Tables\Columns\TextColumn::make('month')
                    ->label('الشهر')
                    ->formatStateUsing(fn ($state) => $state == 1 ? 'الشهر الأول' : 'الشهر الثاني')
                    ->badge()
                    ->color(fn ($state) => $state == 1 ? 'info' : 'warning')
                    ->sortable(),
                Tables\Columns\TextColumn::make('week_number')
                    ->label('الأسبوع')
                    ->formatStateUsing(fn ($state) => "الأسبوع $state")
                    ->sortable(),
                Tables\Columns\TextColumn::make('weekly_total')
                    ->label('المجموع الأسبوعي')
                    ->suffix(' / 30')
                    ->color('success')
                    ->weight('bold')
                    ->sortable(),
                Tables\Columns\TextColumn::make('midterm_exam')
                    ->label('اختبار الشهر الأول')
                    ->suffix(' / 10')
                    ->color('info')
                    ->sortable()
                    ->toggleable(),
                Tables\Columns\TextColumn::make('second_midterm_exam')
                    ->label('اختبار الشهر الثاني')
                    ->suffix(' / 10')
                    ->color('warning')
                    ->sortable()
                    ->toggleable(),
                Tables\Columns\TextColumn::make('avg_midterm_exams')
                    ->label('مجموع الشهرين')
                    ->suffix(' / 10')
                    ->color('primary')
                    ->sortable()
                    ->toggleable(),
                Tables\Columns\TextColumn::make('total_with_midterms')
                    ->label('المجموع الكلي')
                    ->suffix(' / 40')
                    ->color('success')
                    ->weight('bold')
                    ->sortable()
                    ->toggleable(),
                Tables\Columns\TextColumn::make('created_at')->label('تاريخ التسجيل')->dateTime('d/m/Y H:i')->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters(
                [
                    Tables\Filters\SelectFilter::make('user_id')
                        ->label('الطالب')
                        ->relationship('user','name')
                        ->searchable()
                        ->preload(),

                    Tables\Filters\SelectFilter::make('subject_id')
                        ->label('المادة')
                        ->relationship('subject','name')
                        ->searchable()
                        ->preload(),

                    Tables\Filters\SelectFilter::make('month')
                        ->label('الشهر')
                        ->options([
                            1 => 'الشهر الأول',
                            2 => 'الشهر الثاني',
                        ]),

                    Tables\Filters\SelectFilter::make('week_number')
                        ->label('الأسبوع')
                        ->options([
                            1 => 'الأسبوع 1',
                            2 => 'الأسبوع 2',
                            3 => 'الأسبوع 3',
                            4 => 'الأسبوع 4',
                        ]),
                ],
                layout: FiltersLayout::AboveContent,
            )
            ->filtersFormColumns(4)
            ->actions([
                Tables\Actions\ViewAction::make()->label('عرض'),
                Tables\Actions\EditAction::make()->label('تعديل'),
                Tables\Actions\DeleteAction::make()->label('حذف'),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ]);
    }

    public static function getRelations(): array
    {
        return [];
    }

    public static function getPages(): array
    {
        return [
            'index'  => Pages\ListWeeklyEvaluations::route('/'),
            'create' => Pages\CreateWeeklyEvaluation::route('/create'),
            'edit'   => Pages\EditWeeklyEvaluation::route('/{record}/edit'),
        ];
    }
}
