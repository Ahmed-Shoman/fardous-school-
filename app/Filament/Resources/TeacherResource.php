<?php

namespace App\Filament\Resources;

use App\Filament\Resources\TeacherResource\Pages;
use App\Models\Teacher;
use App\Models\Qualification;
use App\Models\Specialization;
use App\Models\Stage;
use App\Models\Grade;
use App\Models\Classroom;
use App\Models\Subject;
use App\Exports\TeacherExport;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Tables\Actions\Action;
use Filament\Notifications\Notification;
use Filament\Infolists;
use Filament\Infolists\Infolist;
use Maatwebsite\Excel\Facades\Excel;

class TeacherResource extends Resource
{
    protected static ?string $model = Teacher::class;

    protected static ?string $navigationIcon = 'heroicon-o-user-group';
    protected static ?int $navigationSort = 8;
    protected static ?string $modelLabel = 'معلم';
    protected static ?string $pluralModelLabel = 'المعلمين';

    public static function getNavigationBadge(): ?string
    {
        return (string) static::getModel()::count();
    }
    public static function form(Form $form): Form
    {
        return $form
            ->schema([

                Forms\Components\Section::make('البيانات الأساسية')
                    ->schema([
                        Forms\Components\TextInput::make('name')
                            ->label('الاسم')
                            ->required(),

                        Forms\Components\TextInput::make('national_id')
                            ->label('الرقم القومي')
                            ->required()
                            ->unique(ignoreRecord: true),

                        Forms\Components\TextInput::make('phone')
                            ->label('رقم الهاتف')
                            ->required(),

                        Forms\Components\TextInput::make('password')
                            ->label('كلمة المرور')
                            ->password()
                            ->revealable()
                            ->dehydrateStateUsing(fn($state) => !empty($state) ? bcrypt($state) : null)
                            ->required(fn($context) => $context === 'create')
                            ->dehydrated(fn($state) => filled($state)),

                            Forms\Components\Section::make('الملف الشخصي')
                            ->schema([
                                Forms\Components\FileUpload::make('image')
                                    ->label('صورة المعلم')
                                    ->image()
                                    ->directory('teachers')
                                    ->imagePreviewHeight('100'),
                            ]),
                    ])->columns(4),

                Forms\Components\Section::make('التعليم والتخصص')
                    ->schema([
                        Forms\Components\Select::make('qualification_id')
                            ->label('المؤهل')
                            ->options(Qualification::pluck('name', 'id')->toArray())
                            ->required(),

                        Forms\Components\Select::make('specialization_id')
                            ->label('التخصص')
                            ->options(Specialization::pluck('name', 'id')->toArray())
                            ->required(),

                        Forms\Components\TextInput::make('graduation_year')
                            ->label('سنة التخرج')
                            ->numeric()
                            ->length(4),
                    ])->columns(3),

                Forms\Components\Section::make('الوظيفة')
                    ->schema([
                        Forms\Components\Select::make('job_type')
                            ->label('نوع الوظيفة')
                            ->options([
                                'teaching'       => 'تدريسي',
                                'administrative' => 'إداري',
                                'service'        => 'خدمي',
                            ])
                            ->required(),

                        Forms\Components\Select::make('job_title')
                            ->label('المسمى الوظيفي')
                            ->options([
                                'teacher'    => 'معلم',
                                'supervisor' => 'موجه',
                                'manager'    => 'مدير',
                                'assistant'  => 'مساعد',
                            ])
                            ->required(),

                        Forms\Components\Select::make('cadre_job')
                            ->label('الوظيفة على الكادر')
                            ->options([
                                'permanent' => 'مثبت',
                                'contract'  => 'متعاقد',
                                'temporary' => 'مؤقت',
                            ]),

                        Forms\Components\TextInput::make('join_year')
                            ->label('سنة الالتحاق بالمدرسة')
                            ->numeric()
                            ->length(4),

                        Forms\Components\TextInput::make('appointment_year')
                            ->label('سنة التعيين')
                            ->numeric()
                            ->length(4),
                        // Forms\Components\Select::make('subjects')
                        //     ->label('المواد التي يدرسها')
                        //     ->multiple()
                        //     ->relationship('subjects', 'name')
                        //     ->searchable()
                        //     ->preload(),
                    ])->columns(5),



                Forms\Components\Section::make('المواد الدراسية')
                    ->schema([
                        Forms\Components\Repeater::make('teacherSubjects')
                            ->label('المواد')
                            ->relationship('teacherSubjects')
                            ->schema([
                                Forms\Components\Select::make('stage_id')
                                    ->label('المرحلة')
                                    ->options(Stage::pluck('stage_name', 'id'))
                                    ->required()
                                    ->live()
                                    ->afterStateUpdated(fn(callable $set) => $set('grade_id', null)),

                                Forms\Components\Select::make('grade_id')
                                    ->label('الصف')
                                    ->options(function (callable $get) {
                                        $stageId = $get('stage_id');
                                        if (!$stageId) {
                                            return [];
                                        }
                                        return Grade::where('stage_id', $stageId)->pluck('grade_name', 'id');
                                    })
                                    ->required()
                                    ->live()
                                    ->afterStateUpdated(fn(callable $set) => $set('classroom_id', null)),

                                Forms\Components\Select::make('classroom_id')
                                    ->label('الفصل')
                                    ->options(function (callable $get) {
                                        $gradeId = $get('grade_id');
                                        if (!$gradeId) {
                                            return [];
                                        }
                                        return Classroom::where('grade_id', $gradeId)->pluck('name', 'id');
                                    })
                                    ->required()
                                    ->searchable(),

                                Forms\Components\Select::make('subject_id')
                                    ->label('المادة')
                                    ->options(Subject::pluck('name', 'id'))
                                    ->required()
                                    ->searchable()
                                    ->live()
                                    ->disableOptionWhen(function ($value, $state, Forms\Get $get) {
                                        $currentGradeId = $get('grade_id');
                                        $currentClassroomId = $get('classroom_id');

                                        if (!$currentGradeId || !$currentClassroomId) {
                                            return false;
                                        }

                                        $allItems = collect($get('../../teacherSubjects'));

                                        foreach ($allItems as $item) {
                                          
                                            if (isset($item['subject_id']) && $item['subject_id'] == $state) {
                                                continue;
                                            }

                                            if (isset($item['subject_id'], $item['grade_id'], $item['classroom_id'])
                                                && $item['subject_id'] == $value
                                                && $item['grade_id'] == $currentGradeId
                                                && $item['classroom_id'] == $currentClassroomId) {
                                                return true;
                                            }
                                        }

                                        return false;
                                    }),
                            ])
                            ->columns(4)
                            ->defaultItems(0)
                            ->addActionLabel('إضافة مادة')
                            ->collapsible()
                            ->itemLabel(fn(array $state): ?string =>
                                Subject::find($state['subject_id'])?->name ?? 'مادة جديدة'
                            ),
                    ]),
            ]);
    }


    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\ImageColumn::make('image')->label('الصورة')->circular(),
                Tables\Columns\TextColumn::make('name')->label('الاسم')->searchable(),
                Tables\Columns\TextColumn::make('national_id')->label('الرقم القومي')->searchable(),
                Tables\Columns\TextColumn::make('phone')->label('رقم الهاتف'),
                Tables\Columns\TextColumn::make('qualification.name')->label('المؤهل'),
                Tables\Columns\TextColumn::make('specialization.name')->label('التخصص'),
                Tables\Columns\TextColumn::make('job_type')
                    ->label('نوع الوظيفة')
                    ->formatStateUsing(fn($state) => match ($state) {
                        'teaching'       => 'تدريسي',
                        'administrative' => 'إداري',
                        'service'        => 'خدمي',
                        default          => $state,
                    }),
                Tables\Columns\TextColumn::make('job_title')
                    ->label('المسمى الوظيفي')
                    ->formatStateUsing(fn($state) => [
                        'teacher'    => 'معلم',
                        'supervisor' => 'موجه',
                        'manager'    => 'مدير',
                        'assistant'  => 'مساعد',
                    ][$state] ?? $state),
                Tables\Columns\TextColumn::make('graduation_year')->label('سنة التخرج'),
                Tables\Columns\TextColumn::make('join_year')->label('سنة الالتحاق'),
                Tables\Columns\TextColumn::make('appointment_year')->label('سنة التعيين'),
                Tables\Columns\TextColumn::make('cadre_job')
                    ->label('الوظيفة على الكادر')
                    ->formatStateUsing(fn($state) => [
                        'permanent' => 'مثبت',
                        'contract'  => 'متعاقد',
                        'temporary' => 'مؤقت',
                    ][$state] ?? $state),
                Tables\Columns\TextColumn::make('teacherSubjects_count')
                    ->counts('teacherSubjects')
                    ->label('عدد المواد')
                    ->badge()
                    ->color('success'),
            ])
            ->headerActions([
                Action::make('export')
                    ->label('تصدير إلى Excel')
                    ->icon('heroicon-o-arrow-down-tray')
                    ->color('success')
                    ->action(function () {
                        return Excel::download(new TeacherExport, 'teachers-' . date('Y-m-d') . '.xlsx');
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

    public static function infolist(Infolist $infolist): Infolist
    {
        return $infolist
            ->schema([
                Infolists\Components\Section::make('البيانات الأساسية')
                    ->schema([
                        Infolists\Components\ImageEntry::make('image')
                            ->label('الصورة')
                            ->circular()
                            ->defaultImageUrl(url('/images/default-avatar.png')),
                        Infolists\Components\TextEntry::make('name')
                            ->label('الاسم'),
                        Infolists\Components\TextEntry::make('national_id')
                            ->label('الرقم القومي'),
                        Infolists\Components\TextEntry::make('phone')
                            ->label('رقم الهاتف'),
                    ])->columns(4),

                Infolists\Components\Section::make('التعليم والتخصص')
                    ->schema([
                        Infolists\Components\TextEntry::make('qualification.name')
                            ->label('المؤهل'),
                        Infolists\Components\TextEntry::make('specialization.name')
                            ->label('التخصص'),
                        Infolists\Components\TextEntry::make('graduation_year')
                            ->label('سنة التخرج'),
                    ])->columns(3),

                Infolists\Components\Section::make('الوظيفة')
                    ->schema([
                        Infolists\Components\TextEntry::make('job_type')
                            ->label('نوع الوظيفة')
                            ->formatStateUsing(fn($state) => match ($state) {
                                'teaching'       => 'تدريسي',
                                'administrative' => 'إداري',
                                'service'        => 'خدمي',
                                default          => $state,
                            })
                            ->badge()
                            ->color(fn($state) => match ($state) {
                                'teaching'       => 'success',
                                'administrative' => 'info',
                                'service'        => 'warning',
                                default          => 'gray',
                            }),
                        Infolists\Components\TextEntry::make('job_title')
                            ->label('المسمى الوظيفي')
                            ->formatStateUsing(fn($state) => [
                                'teacher'    => 'معلم',
                                'supervisor' => 'موجه',
                                'manager'    => 'مدير',
                                'assistant'  => 'مساعد',
                            ][$state] ?? $state)
                            ->badge(),
                        Infolists\Components\TextEntry::make('cadre_job')
                            ->label('الوظيفة على الكادر')
                            ->formatStateUsing(fn($state) => [
                                'permanent' => 'مثبت',
                                'contract'  => 'متعاقد',
                                'temporary' => 'مؤقت',
                            ][$state] ?? $state)
                            ->badge()
                            ->color(fn($state) => match ($state) {
                                'permanent' => 'success',
                                'contract'  => 'warning',
                                'temporary' => 'danger',
                                default     => 'gray',
                            }),
                        Infolists\Components\TextEntry::make('join_year')
                            ->label('سنة الالتحاق بالمدرسة'),
                        Infolists\Components\TextEntry::make('appointment_year')
                            ->label('سنة التعيين'),
                    ])->columns(3),

                Infolists\Components\Section::make('المواد الدراسية')
                    ->schema([
                        Infolists\Components\RepeatableEntry::make('teacherSubjects')
                            ->label('المواد')
                            ->schema([
                                Infolists\Components\TextEntry::make('stage.stage_name')
                                    ->label('المرحلة')
                                    ->badge()
                                    ->color('info'),
                                Infolists\Components\TextEntry::make('grade.grade_name')
                                    ->label('الصف')
                                    ->badge(),
                                Infolists\Components\TextEntry::make('classroom.name')
                                    ->label('الفصل')
                                    ->badge(),
                                Infolists\Components\TextEntry::make('subject.name')
                                    ->label('المادة')
                                    ->badge()
                                    ->color('success'),
                            ])
                            ->columns(4)
                            ->columnSpanFull(),
                    ])
                    ->collapsible(),
            ]);
    }

    public static function getRelations(): array
    {
        return [];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListTeachers::route('/'),
            'create' => Pages\CreateTeacher::route('/create'),
            'view' => Pages\ViewTeacher::route('/{record}'),
            'edit' => Pages\EditTeacher::route('/{record}/edit'),
        ];
    }
}
