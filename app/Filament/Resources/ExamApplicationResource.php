<?php

namespace App\Filament\Resources;

use App\Filament\Resources\ExamApplicationResource\Pages;
use App\Models\ExamApplication;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Infolists;
use Filament\Infolists\Infolist;
use Filament\Tables\Table;
use Filament\Tables\Enums\FiltersLayout;

class ExamApplicationResource extends Resource
{
    protected static ?string $model = ExamApplication::class;

    protected static ?string $navigationIcon = 'heroicon-o-clipboard-document-list';
    protected static ?string $navigationLabel = 'استمارات التقدم للامتحان';
    protected static ?string $pluralModelLabel = 'استمارات التقدم';
    protected static ?string $modelLabel = 'استمارة';
    protected static ?string $navigationGroup = 'إدارة الامتحانات';

    public static function getNavigationBadge(): ?string
    {
        return (string) static::getModel()::count();
    }

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make('بيانات الطالب')
                    ->schema([
                        Forms\Components\Select::make('user_id')
                            ->label('اسم الطالب')
                            ->relationship('user', 'name')
                            ->searchable()
                            ->preload()
                            ->required()
                            ->live()
                            ->afterStateUpdated(function ($state, callable $set) {
                                if ($state) {
                                    $student = \App\Models\User::with(['grade', 'classroom'])->find($state);
                                    if ($student) {
                                        $set('student_code', $student->student_code ?? '');
                                        $set('grade_id', $student->grade_id ?? null);
                                        $set('classroom_id', $student->classroom_id ?? null);
                                        $set('national_id', $student->national_id ?? '');
                                        $set('student_code', $student->code ?? '');
                                        $set('guardian_name', $student->guardian_name ?? '');
                                        $set('address', $student->father_address ?? '');
                                        $set('religion', $student->religion ?? '');
                                        $set('nationality', $student->original_nationality ?? '');
                                        $set('father_name', $student->father_name ?? '');
                                    }
                                } else {
                                    $set('student_code', '');
                                    $set('grade_id', null);
                                    $set('classroom_id', null);
                                    $set('national_id', '');
                                    $set('guardian_name', '');
                                    $set('address', '');
                                    $set('phone', '');
                                    $set('enrollment_number', '');
                                }
                            }),

                        Forms\Components\TextInput::make('national_id')
                            ->label('الرقم القومي')
                            ->disabled(),

                        Forms\Components\TextInput::make('father_name')
                            ->label('اسم الأب')
                            ->disabled(),

                        Forms\Components\TextInput::make('nationality')
                            ->label('الجنسية')
                            ->disabled(),

                        Forms\Components\Select::make('religion')
                            ->label('الديانة')
                            ->options([
                                'مسلم'  => 'مسلم',
                                'مسيحي' => 'مسيحي',
                            ])
                            ->disabled(),
                    ])
                    ->columns(2),

                Forms\Components\Section::make('بيانات الميلاد')
                    ->schema([
                        Forms\Components\DatePicker::make('birth_date')->label('تاريخ الميلاد'),
                        Forms\Components\TextInput::make('birth_governorate')->label('محافظة الميلاد'),
                        Forms\Components\TextInput::make('birth_center')->label('المركز'),
                        Forms\Components\TextInput::make('birth_village')->label('القرية'),
                    ])
                    ->columns(2),

                Forms\Components\Section::make('بيانات القيد')
                    ->schema([
                        Forms\Components\Select::make('enrollment_status')
                            ->label('حالة القيد')
                            ->options([
                                'مقيد'   => 'مقيد',
                                'محول'   => 'محول',
                                'متخرج'  => 'متخرج',
                                'مفصول'  => 'مفصول',
                            ])
                            ->default('مقيد'),

                        Forms\Components\DatePicker::make('enrollment_date')
                            ->label('تاريخ الانضمام للصف'),

                        Forms\Components\TextInput::make('exam_absence_count')
                            ->label('عدد مرات عدم التقدم للامتحان')
                            ->numeric()
                            ->default(0),

                        Forms\Components\Select::make('class_enrollment_status')
                            ->label('حالة القيد بالصف')
                            ->options([
                                'مستمر' => 'مستمر',
                                'منقطع' => 'منقطع',
                                'راسب'  => 'راسب',
                            ]),
                    ])
                    ->columns(2),

                Forms\Components\Section::make('بيانات ولي الأمر')
                    ->schema([
                        Forms\Components\TextInput::make('father_address')->label('عنوان ولي الأمر'),
                        Forms\Components\TextInput::make('father_phone')->label('تليفون ولي الأمر'),
                    ])
                    ->columns(2),

                Forms\Components\Section::make('بيانات إضافية')
                    ->schema([
                        Forms\Components\TextInput::make('academic_year')->label('السنة الدراسية'),
                        Forms\Components\TextInput::make('seat_number')->label('رقم الجلوس'),
                        Forms\Components\DatePicker::make('registration_date')->label('تاريخ التسجيل'),
                    ])
                    ->columns(2),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('user.name')
                    ->label('اسم الطالب')
                    ->searchable(),

                Tables\Columns\TextColumn::make('national_id')
                    ->label('الرقم القومي'),

                Tables\Columns\TextColumn::make('father_name')
                    ->label('اسم الأب'),

                Tables\Columns\TextColumn::make('nationality')
                    ->label('الجنسية'),


                Tables\Columns\TextColumn::make('religion')
                    ->label('الديانة')
                    ->badge()
                    ->color(fn($state) => $state === 'مسلم' ? 'success' : 'info'),

                Tables\Columns\TextColumn::make('academic_year')
                    ->label('السنة الدراسية'),

                Tables\Columns\TextColumn::make('enrollment_status')
                    ->label('حالة القيد')
                    ->badge()
                    ->color(fn($state) => match ($state) {
                        'مقيد'  => 'success',
                        'محول'  => 'warning',
                        'متخرج' => 'info',
                        'مفصول' => 'danger',
                        default => 'secondary',
                    }),

                Tables\Columns\TextColumn::make('class_enrollment_status')
                    ->label('القيد بالصف')
                    ->badge()
                    ->color(fn($state) => match ($state) {
                        'مستمر' => 'success',
                        'منقطع' => 'warning',
                        'راسب'  => 'danger',
                        default => 'secondary',
                    }),

                Tables\Columns\TextColumn::make('seat_number')
                    ->label('رقم الجلوس'),
            ])

            ->filters(
                [

                    Tables\Filters\Filter::make('student_name')
                        ->label('اسم الطالب')
                        ->form([
                            Forms\Components\TextInput::make('q')->label('بحث بالاسم'),
                        ])
                        ->query(function ($query, array $data) {
                            $q = $data['q'] ?? null;
                            return $query->when(
                                $q,
                                fn($qq) =>
                                $qq->whereHas('user', fn($uq) => $uq->where('name', 'like', "%{$q}%"))
                            );
                        }),

                    Tables\Filters\SelectFilter::make('religion')
                        ->label('الديانة')
                        ->options([
                            'مسلم'  => 'مسلم',
                            'مسيحي' => 'مسيحي',
                        ]),

                    Tables\Filters\SelectFilter::make('enrollment_status')
                        ->label('حالة القيد')
                        ->options([
                            'مقيد'  => 'مقيد',
                            'محول'  => 'محول',
                            'متخرج' => 'متخرج',
                            'مفصول' => 'مفصول',
                        ]),


                    Tables\Filters\SelectFilter::make('class_enrollment_status')
                        ->label('القيد بالصف')
                        ->options([
                            'مستمر' => 'مستمر',
                            'منقطع' => 'منقطع',
                            'راسب'  => 'راسب',
                        ]),

                    Tables\Filters\Filter::make('academic_year_contains')
                        ->label('السنة الدراسية')
                        ->form([
                            Forms\Components\TextInput::make('year')->label('القيمة'),
                        ])
                        ->query(function ($query, array $data) {
                            $year = $data['year'] ?? null;
                            return $query->when(
                                $year,
                                fn($q) =>
                                $q->where('academic_year', 'like', "%{$year}%")
                            );
                        }),

                    Tables\Filters\Filter::make('seat_number_equals')
                        ->label('رقم الجلوس')
                        ->form([
                            Forms\Components\TextInput::make('seat')->label('الرقم'),
                        ])
                        ->query(function ($query, array $data) {
                            $seat = $data['seat'] ?? null;
                            return $query->when(
                                $seat,
                                fn($q) =>
                                $q->where('seat_number', $seat)
                            );
                        }),
                ],


            )
            ->filtersFormColumns(3)

            ->actions([
                Tables\Actions\ViewAction::make(),
                Tables\Actions\EditAction::make()->label('تعديل'),
                Tables\Actions\DeleteAction::make()->label('حذف'),
            ])
            ->bulkActions([
                Tables\Actions\DeleteBulkAction::make()->label('حذف متعدد'),
            ]);
    }

    public static function getRelations(): array
    {
        return [];
    }

    public static function getPages(): array
    {
        return [
            'index'  => Pages\ListExamApplications::route('/'),
            'create' => Pages\CreateExamApplication::route('/create'),
            'edit'   => Pages\EditExamApplication::route('/{record}/edit'),
        ];
    }
}
