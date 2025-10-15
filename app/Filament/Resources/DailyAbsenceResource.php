<?php

namespace App\Filament\Resources;

use App\Filament\Resources\DailyAbsenceResource\Pages;
use App\Models\DailyAbsence;
use App\Exports\DailyAbsenceExport;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Forms\Components\Section;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Toggle;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Repeater;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Tables\Actions\Action;
use Filament\Tables\Enums\FiltersLayout;
use Maatwebsite\Excel\Facades\Excel;
use Filament\Infolists\Infolist;
use Filament\Infolists\Components\TextEntry;
use Filament\Infolists\Components\Section as InfoSection;
use Filament\Infolists\Components\RepeatableEntry;

class DailyAbsenceResource extends Resource
{
    protected static ?string $model = DailyAbsence::class;

    protected static ?string $navigationIcon = 'heroicon-o-clipboard-document-check';
    protected static ?string $navigationLabel = 'الغياب اليومي';
    protected static ?string $pluralModelLabel = 'الغياب اليومي';
    protected static ?string $modelLabel = 'غياب';
    protected static ?int $navigationSort = 6;

    public static function getNavigationBadge(): ?string
    {
        return (string) static::getModel()::count();
    }

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Section::make('بيانات الحصة الدراسية')
                    ->schema([
                        Select::make('grade_id')
                            ->label('الصف')
                            ->relationship('grade', 'grade_name')
                            ->preload()
                            ->required()
                            ->live()
                            ->afterStateUpdated(function ($state, callable $set) {
                                $set('classroom_id', null);
                                $set('teacher_id', null);
                                $set('subject_id', null);
                            }),

                        Select::make('classroom_id')
                            ->label('الفصل')
                            ->relationship('classroom', 'name', function ($query, callable $get) {
                                $gradeId = $get('grade_id');
                                if ($gradeId) {
                                    $query->where('grade_id', $gradeId);
                                }
                            })
                            ->preload()
                            ->required()
                            ->live()
                            ->disabled(fn (callable $get) => !$get('grade_id'))
                            ->afterStateUpdated(function ($state, callable $set) {
                                $set('teacher_id', null);
                                $set('subject_id', null);
                            }),

                        Select::make('teacher_id')
                            ->label('المدرس')
                            ->relationship('teacher', 'name', function ($query, callable $get) {
                                $gradeId = $get('grade_id');
                                $classroomId = $get('classroom_id');
                                
                                if ($gradeId && $classroomId) {
                                    $query->whereHas('teacherSubjects', function ($q) use ($gradeId, $classroomId) {
                                        $q->where('grade_id', $gradeId)
                                          ->where('classroom_id', $classroomId);
                                    });
                                }
                            })
                            ->preload()
                            ->live()
                            ->disabled(fn (callable $get) => !$get('classroom_id'))
                            ->afterStateUpdated(fn (callable $set) => $set('subject_id', null))
                            ->nullable(),

                        Select::make('subject_id')
                            ->label('المادة')
                            ->relationship('subject', 'name', function ($query, callable $get) {
                                $teacherId = $get('teacher_id');
                                $gradeId = $get('grade_id');
                                $classroomId = $get('classroom_id');
                                
                                if ($teacherId && $gradeId && $classroomId) {
                                    $query->whereHas('teacherSubjects', function ($q) use ($teacherId, $gradeId, $classroomId) {
                                        $q->where('teacher_id', $teacherId)
                                          ->where('grade_id', $gradeId)
                                          ->where('classroom_id', $classroomId);
                                    });
                                }
                            })
                            ->preload()
                            ->disabled(fn (callable $get) => !$get('teacher_id'))
                            ->nullable(),

                        DatePicker::make('date')
                            ->label('التاريخ')
                            ->default(now())
                            ->required()
                            ->displayFormat('d/m/Y')
                            ->native(false),
                    ])
                    ->columns(2),

                // Section::make('وقت الحصة (اختياري)')
                //     ->schema([
                //         Forms\Components\TimePicker::make('start_time')
                //             ->label('وقت البداية')
                //             ->seconds(false)
                //             ->native(false),

                //         Forms\Components\TimePicker::make('end_time')
                //             ->label('وقت النهاية')
                //             ->seconds(false)
                //             ->native(false),
                //     ])
                //     ->columns(2)
                //     ->collapsed(),



                Section::make('غياب الطلبة')
                    ->schema([
                        Repeater::make('studentAbsences')
                            ->relationship('studentAbsences')
                            ->schema([
                                Select::make('user_id')
                                    ->label('اسم الطالب')
                                    ->relationship('user', 'name', function ($query, callable $get) {

                                        $classroomId = $get('../../classroom_id');
                                        if ($classroomId) {
                                            $query->where('classroom_id', $classroomId);
                                        }
                                    })
                                    ->searchable()
                                    ->preload()
                                    ->required()
                                    ->distinct()
                                    ->disableOptionsWhenSelectedInSiblingRepeaterItems(),

                                Forms\Components\Radio::make('status')
                                    ->label('حالة الحضور')
                                    ->options([
                                        'present' => 'حاضر',
                                        'absent'  => 'غائب',
                                        'late'    => 'متأخر',
                                        'excused' => 'غياب بعذر',
                                        'sick'    => 'مريض',
                                    ])
                                    ->required()
                                    ->default('present')
                                    ->inline()
                                    ->columnSpanFull(),

                                Forms\Components\Textarea::make('notes')
                                    ->label('ملاحظات')
                                    ->rows(2)
                                    ->columnSpanFull(),
                            ])
                            ->columns(2)
                            ->addActionLabel('إضافة طالب')
                            ->collapsible()
                            ->itemLabel(fn (array $state): ?string => \App\Models\User::find($state['user_id'])?->name ?? 'طالب جديد')
                            ->defaultItems(0)
                            ->reorderable(false),
                    ])
                    ->collapsed(),



                    Section::make('ملاحظات')
                    ->schema([
                        Forms\Components\Textarea::make('notes')
                            ->label('ملاحظات')
                            ->rows(3)
                            ->columnSpanFull(),
                    ])
                    ->collapsed(),
            ]);
    }

    public static function infolist(Infolist $infolist): Infolist
    {
        return $infolist->schema([
            InfoSection::make('بيانات الحصة الدراسية')->schema([
                TextEntry::make('date')
                    ->label('التاريخ')
                    ->date('d/m/Y')
                    ->badge()
                    ->color('primary')
                    ->size('lg'),
                TextEntry::make('grade.grade_name')
                    ->label('الصف')
                    ->badge()
                    ->color('warning'),
                TextEntry::make('classroom.name')
                    ->label('الفصل')
                    ->badge()
                    ->color('info'),
                TextEntry::make('teacher.name')
                    ->label('المدرس')
                    ->placeholder('غير محدد'),
                TextEntry::make('subject.name')
                    ->label('المادة')
                    ->placeholder('غير محدد'),
            ])->columns(3),

            InfoSection::make('إحصائيات الحضور')->schema([
                TextEntry::make('total_students')
                    ->label('إجمالي الطلاب')
                    ->getStateUsing(fn ($record) => $record->studentAbsences()->count())
                    ->badge()
                    ->color('info')
                    ->size('lg'),
                TextEntry::make('present_count')
                    ->label('حاضر')
                    ->getStateUsing(fn ($record) => $record->studentAbsences()->where('status', 'present')->count())
                    ->badge()
                    ->color('success')
                    ->size('lg'),
                TextEntry::make('absent_count')
                    ->label('غائب')
                    ->getStateUsing(fn ($record) => $record->studentAbsences()->where('status', 'absent')->count())
                    ->badge()
                    ->color('danger')
                    ->size('lg'),
                TextEntry::make('late_count')
                    ->label('متأخر')
                    ->getStateUsing(fn ($record) => $record->studentAbsences()->where('status', 'late')->count())
                    ->badge()
                    ->color('warning')
                    ->size('lg'),
                TextEntry::make('excused_count')
                    ->label('غياب بعذر')
                    ->getStateUsing(fn ($record) => $record->studentAbsences()->where('status', 'excused')->count())
                    ->badge()
                    ->color('gray'),
            ])->columns(5),

            InfoSection::make('تفاصيل الطلاب')->schema([
                RepeatableEntry::make('غيابات الطلاب')
                    ->label('قائمة الطلاب')
                    ->schema([
                        TextEntry::make('user.name')
                            ->label('اسم الطالب'),
                        TextEntry::make('status')
                            ->label('الحالة')
                            ->formatStateUsing(fn (string $state): string => match ($state) {
                                'present' => 'حاضر',
                                'absent' => 'غائب',
                                'late' => 'متأخر',
                                'excused' => 'غياب بعذر',
                                'sick' => 'مريض',
                                default => $state,
                            })
                            ->badge()
                            ->color(fn (string $state): string => match ($state) {
                                'present' => 'success',
                                'absent' => 'danger',
                                'late' => 'warning',
                                'excused' => 'gray',
                                'sick' => 'info',
                                default => 'gray',
                            }),
                        TextEntry::make('notes')
                            ->label('ملاحظات')
                            ->placeholder('لا توجد')
                            ->columnSpanFull(),
                    ])
                    ->columns(2)
                    ->columnSpanFull(),
            ])->collapsible(),

            InfoSection::make('ملاحظات')->schema([
                TextEntry::make('notes')
                    ->label('ملاحظات عامة')
                    ->placeholder('لا توجد ملاحظات')
                    ->columnSpanFull(),
            ])->collapsible(),

            InfoSection::make('معلومات النظام')->schema([
                TextEntry::make('created_at')
                    ->label('تاريخ الإضافة')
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
                Tables\Columns\TextColumn::make('id')
                    ->label('رقم الحصة')
                    ->sortable(),

                Tables\Columns\TextColumn::make('grade.stage.stage_name')
                    ->label('المرحلة')
                    ->placeholder('غير محدد')
                    ->sortable()
                    ->searchable(),

                Tables\Columns\TextColumn::make('grade.grade_name')
                    ->label('الصف')
                    ->placeholder('غير محدد')
                    ->sortable()
                    ->searchable(),

                Tables\Columns\TextColumn::make('classroom.name')
                    ->label('الفصل')
                    ->placeholder('غير محدد')
                    ->sortable()
                    ->searchable(),

                Tables\Columns\TextColumn::make('teacher.name')
                    ->label('المدرس')
                    ->placeholder('غير محدد')
                    ->sortable()
                    ->searchable(),

                Tables\Columns\TextColumn::make('subject.name')
                    ->label('المادة')
                    ->placeholder('غير محدد')
                    ->sortable()
                    ->searchable(),

                Tables\Columns\TextColumn::make('date')
                    ->date('d/m/Y')
                    ->label('التاريخ')
                    ->sortable()
                    ->searchable(),

                Tables\Columns\TextColumn::make('start_time')
                    ->time('H:i')
                    ->label('وقت البداية')
                    ->placeholder('غير محدد')
                    ->toggleable(isToggledHiddenByDefault: true),

                Tables\Columns\TextColumn::make('end_time')
                    ->time('H:i')
                    ->label('وقت النهاية')
                    ->placeholder('غير محدد')
                    ->toggleable(isToggledHiddenByDefault: true),

                Tables\Columns\TextColumn::make('studentAbsences_count')
                    ->counts('studentAbsences')
                    ->label('إجمالي الطلاب')
                    ->badge()
                    ->color('info'),

                Tables\Columns\TextColumn::make('present_count')
                    ->label('حاضر')
                    ->badge()
                    ->color('success')
                    ->getStateUsing(function ($record) {
                        return $record->studentAbsences()->where('status', 'present')->count();
                    }),

                Tables\Columns\TextColumn::make('absent_count')
                    ->label('غائب')
                    ->badge()
                    ->color('danger')
                    ->getStateUsing(function ($record) {
                        return $record->studentAbsences()->where('status', 'absent')->count();
                    }),

                Tables\Columns\TextColumn::make('late_count')
                    ->label('متأخر')
                    ->badge()
                    ->color('warning')
                    ->getStateUsing(function ($record) {
                        return $record->studentAbsences()->where('status', 'late')->count();
                    })
                    ->toggleable(isToggledHiddenByDefault: true),

                Tables\Columns\TextColumn::make('notes')
                    ->label('ملاحظات')
                    ->placeholder('لا توجد')
                    ->limit(30)
                    ->toggleable(isToggledHiddenByDefault: true),

                Tables\Columns\TextColumn::make('created_at')
                    ->label('تاريخ الإضافة')
                    ->dateTime('d/m/Y H:i')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters(
                [
                    Tables\Filters\SelectFilter::make('grade_id')
                        ->label('الصف')
                        ->relationship('grade', 'grade_name')
                        ->searchable()
                        ->preload(),

                    Tables\Filters\SelectFilter::make('classroom_id')
                        ->label('الفصل')
                        ->relationship('classroom', 'name')
                        ->searchable()
                        ->preload(),

                    Tables\Filters\SelectFilter::make('teacher_id')
                        ->label('المدرس')
                        ->relationship('teacher', 'name')
                        ->searchable()
                        ->preload(),

                    Tables\Filters\SelectFilter::make('subject_id')
                        ->label('المادة')
                        ->relationship('subject', 'name')
                        ->searchable()
                        ->preload(),

                    Tables\Filters\Filter::make('date_range')
                        ->label('نطاق التاريخ')
                        ->form([
                            DatePicker::make('date_from')->label('من تاريخ'),
                            DatePicker::make('date_to')->label('إلى تاريخ'),
                        ])
                        ->query(function ($query, array $data) {
                            return $query
                                ->when($data['date_from'], fn($q, $date) => $q->whereDate('date', '>=', $date))
                                ->when($data['date_to'], fn($q, $date) => $q->whereDate('date', '<=', $date));
                        }),
                ],

            )
            ->filtersFormColumns(3)
            ->headerActions([
                Action::make('export')
                    ->label('تصدير إلى Excel')
                    ->icon('heroicon-o-arrow-down-tray')
                    ->color('success')
                    ->action(function () {
                        return Excel::download(new DailyAbsenceExport, 'daily-absences-' . date('Y-m-d') . '.xlsx');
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
                ]),
            ])
            ->defaultSort('date', 'desc');
    }

    public static function getRelations(): array
    {
        return [];
    }

    public static function getPages(): array
    {
        return [
            'index'  => Pages\ListDailyAbsences::route('/'),
            'create' => Pages\CreateDailyAbsence::route('/create'),
            'view'   => Pages\ViewDailyAbsence::route('/{record}'),
            'edit'   => Pages\EditDailyAbsence::route('/{record}/edit'),
        ];
    }
}