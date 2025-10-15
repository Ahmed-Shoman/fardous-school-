<?php

namespace App\Filament\Resources;

use App\Filament\Resources\TimetableResource\Pages;
use App\Models\Timetable;
use App\Models\Teacher;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Forms\Components\Repeater;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Tables\Enums\FiltersLayout;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Filters\Filter;
use Filament\Infolists;
use Filament\Infolists\Infolist;

class TimetableResource extends Resource
{
    protected static ?string $model = Timetable::class;

    protected static ?string $navigationIcon = 'heroicon-o-calendar-days';
    protected static ?int $navigationSort = 5;
    protected static ?string $modelLabel = 'جدول دراسي';
    protected static ?string $pluralModelLabel = 'الجداول الدراسية';

    public static function getNavigationBadge(): ?string
    {
        return (string) static::getModel()::count();
    }

    public static function form(Form $form): Form
    {
        return $form->schema([
            Forms\Components\Section::make('بيانات أساسية')
                ->schema([
                    Forms\Components\Select::make('stage_id')
                        ->relationship('stage', 'stage_name')
                        ->label('المرحلة الدراسية')
                        ->reactive()
                        ->required(),

                    Forms\Components\Select::make('grade_id')
                        ->label('الصف الدراسي')
                        ->reactive()
                        ->required()
                        ->options(fn (callable $get) =>
                            $get('stage_id')
                                ? \App\Models\Grade::where('stage_id', $get('stage_id'))->pluck('grade_name', 'id')
                                : []
                        ),

                    Forms\Components\Select::make('classroom_id')
                        ->label('الفصل')
                        ->required()
                        ->options(fn (callable $get) =>
                            $get('grade_id')
                                ? \App\Models\Classroom::where('grade_id', $get('grade_id'))->pluck('name', 'id')
                                : []
                        ),
                ])
                ->columns(3),

            Forms\Components\Section::make('الأيام والحصص')
                ->schema([
                    Repeater::make('days')
                        ->relationship('days')
                        ->label('الأيام')
                        ->schema([
                            Forms\Components\Select::make('day')
                                ->label('اليوم')
                                ->options([
                                    'Sunday'    => 'الأحد',
                                    'Monday'    => 'الإثنين',
                                    'Tuesday'   => 'الثلاثاء',
                                    'Wednesday' => 'الأربعاء',
                                    'Thursday'  => 'الخميس',
                                ])
                                ->required(),

                            Repeater::make('periods')
                                ->relationship('periods')
                                ->label('الحصص')
                                ->schema([
                                    Forms\Components\Select::make('subject_id')
                                        ->label('المادة')
                                        ->relationship('subject', 'name')
                                        ->required()
                                        ->live()
                                        ->searchable()
                                        ->preload(),

                                    Forms\Components\Select::make('teacher_id')
                                        ->label('المدرس')
                                        ->options(function (Forms\Get $get, $livewire) {
                                            $subjectId = $get('subject_id');
                                            $stageId = $livewire->data['stage_id'] ?? null;

                                            if (!$subjectId || !$stageId) {
                                                return Teacher::orderBy('name')->pluck('name', 'id')->toArray();
                                            }

                                            $teachers = Teacher::whereHas('teacherSubjects', function ($query) use ($subjectId, $stageId) {
                                                $query->where('subject_id', $subjectId)
                                                      ->where('stage_id', $stageId);
                                            })->orderBy('name')->pluck('name', 'id')->toArray();

                                            if (empty($teachers)) {
                                                return Teacher::orderBy('name')->pluck('name', 'id')->toArray();
                                            }
                                            
                                            return $teachers;
                                        })
                                        ->searchable()
                                        ->preload()
                                        ->live()
                                        ->helperText('يظهر المدرسون حسب المادة والمرحلة'),

                                    Forms\Components\TimePicker::make('start_time')
                                        ->label('وقت البداية')
                                        ->required(),

                                    Forms\Components\TimePicker::make('end_time')
                                        ->label('وقت النهاية')
                                        ->required(),
                                ])
                                ->columns(4),
                        ])
                        ->columns(1),
                ]),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('stage.stage_name')
                    ->label('المرحلة الدراسية')
                    ->sortable()
                    ->searchable(),

                Tables\Columns\TextColumn::make('grade.grade_name')
                    ->label('الصف الدراسي')
                    ->sortable()
                    ->searchable(),

                Tables\Columns\TextColumn::make('classroom.name')
                    ->label('الفصل')
                    ->sortable()
                    ->searchable(),

                Tables\Columns\TextColumn::make('days_count')
                    ->counts('days')
                    ->label('عدد الأيام')
                    ->sortable(),
            ])

            ->filters([

                SelectFilter::make('stage_id')
                    ->label('المرحلة الدراسية')
                    ->relationship('stage', 'stage_name'),

                SelectFilter::make('grade_id')
                    ->label('الصف الدراسي')
                    ->relationship('grade', 'grade_name'),

                SelectFilter::make('classroom_id')
                    ->label('الفصل')
                    ->relationship('classroom', 'name'),

                SelectFilter::make('day_filter')
                    ->label('اليوم')
                    ->options([
                        'Sunday'    => 'الأحد',
                        'Monday'    => 'الإثنين',
                        'Tuesday'   => 'الثلاثاء',
                        'Wednesday' => 'الأربعاء',
                        'Thursday'  => 'الخميس',
                    ])
                    ->query(function ($query, array $data) {
                        $value = $data['value'] ?? null;
                        return $query->when($value, fn ($q) =>
                            $q->whereHas('days', fn ($d) => $d->where('day', $value))
                        );
                    }),

                SelectFilter::make('subject_filter')
                    ->label('المادة')
                    ->options(
                        \App\Models\Subject::query()
                            ->orderBy('name')
                            ->pluck('name', 'id')
                            ->toArray()
                    )
                    ->query(function ($query, array $data) {
                        $subjectId = $data['value'] ?? null;
                        return $query->when($subjectId, fn ($q) =>
                            $q->whereHas('days.periods', fn ($p) => $p->where('subject_id', $subjectId))
                        );
                    }),
            ], layout: FiltersLayout::AboveContent)
            ->filtersFormColumns(4)
            ->persistFiltersInSession()

            ->headerActions([
                \Filament\Tables\Actions\Action::make('import')
                    ->label('استيراد الجدول')
                    ->color('success')
                    ->icon('heroicon-o-arrow-down-tray')
                    ->form([
                        Forms\Components\FileUpload::make('file')
                            ->label('اختر ملف CSV')
                            ->directory('imports')
                            ->acceptedFileTypes(['text/csv', 'application/csv'])
                            ->required(),

                        Forms\Components\Select::make('grade_id')
                            ->label(' اختر الصف')
                            ->options(\App\Models\Grade::pluck('grade_name', 'id')->toArray())
                            ->required(),

                        Forms\Components\Select::make('classroom_id')
                            ->label(' اختر الفصل')
                            ->options(\App\Models\Classroom::pluck('name', 'id')->toArray())
                            ->required(),
                    ])
                    ->action(fn (array $data) => self::handleImport($data)),

                \Filament\Tables\Actions\Action::make('export')
                    ->label('تصدير الجدول')
                    ->icon('heroicon-o-arrow-up-tray')
                    ->color('primary')
                    ->action(fn () => self::handleExport()),
            ])
            ->actions([
                Tables\Actions\ViewAction::make()->label(' عرض'),
                Tables\Actions\EditAction::make()->label('تعديل'),
                Tables\Actions\DeleteAction::make()->label(' حذف'),
            ])
            ->bulkActions([
                Tables\Actions\DeleteBulkAction::make()->label(' حذف المحدد'),
            ]);
    }

    public static function handleImport(array $data)
    {

    }

    public static function handleExport()
    {

    }

    public static function infolist(Infolist $infolist): Infolist
    {
        return $infolist
            ->schema([
                Infolists\Components\Section::make('معلومات الجدول')
                    ->schema([
                        Infolists\Components\TextEntry::make('stage.stage_name')
                            ->label('المرحلة الدراسية'),
                        Infolists\Components\TextEntry::make('grade.grade_name')
                            ->label('الصف الدراسي'),
                        Infolists\Components\TextEntry::make('classroom.name')
                            ->label('الفصل'),
                    ])->columns(3),

                Infolists\Components\Section::make('الجدول الأسبوعي')
                    ->schema([
                        Infolists\Components\RepeatableEntry::make('days')
                            ->label('')
                            ->schema([
                                Infolists\Components\TextEntry::make('day')
                                    ->label('اليوم')
                                    ->badge()
                                    ->color('success'),
                                Infolists\Components\RepeatableEntry::make('periods')
                                    ->label('الحصص')
                                    ->schema([
                                        Infolists\Components\TextEntry::make('subject.name')
                                            ->label('المادة'),
                                        Infolists\Components\TextEntry::make('teacher.name')
                                            ->label('المعلم'),
                                        Infolists\Components\TextEntry::make('start_time')
                                            ->label('من')
                                            ->time('H:i'),
                                        Infolists\Components\TextEntry::make('end_time')
                                            ->label('إلى')
                                            ->time('H:i'),
                                    ])->columns(4),
                            ]),
                    ]),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index'  => Pages\ListTimetables::route('/'),
            'create' => Pages\CreateTimetable::route('/create'),
            'view'   => Pages\ViewTimetable::route('/{record}'),
            'edit'   => Pages\EditTimetable::route('/{record}/edit'),
        ];
    }
}
