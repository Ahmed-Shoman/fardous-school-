<?php

namespace App\Filament\Resources;

use App\Filament\Resources\ClassroomRosterResource\Pages;
use App\Filament\Resources\ClassroomRosterResource\RelationManagers;
use App\Models\ClassroomRoster;
use App\Models\Grade;
use App\Models\Classroom;
use App\Models\User;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use Filament\Infolists\Infolist;
use Filament\Infolists\Components\TextEntry;
use Filament\Infolists\Components\Section;

class ClassroomRosterResource extends Resource
{
    protected static ?string $model = ClassroomRoster::class;
    protected static ?string $navigationLabel = 'قوائم الفصول';
    protected static ?string $modelLabel = 'قائمة فصل';
    protected static ?string $pluralModelLabel = 'قوائم الفصول';
    protected static ?string $navigationIcon = 'heroicon-o-clipboard-document-list';
    protected static ?string $navigationGroup = 'المدرسة';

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
                        ->label('اختر الطالب')
                        ->options(User::pluck('name', 'id'))
                        ->searchable()
                        ->required()
                        ->reactive()
                        ->afterStateUpdated(function ($state, callable $set) {
                            $user = User::find($state);
                            if ($user) {
                                $set('student_name', $user->name);
                                $set('national_id', $user->national_id);
                                $set('gender', $user->gender);
                            }
                        })
                        ->columns(1),


                Forms\Components\Section::make('معلومات القائمة')
                    ->schema([
                        Forms\Components\Select::make('grade_id')
                            ->label('الصف')
                            ->options(Grade::pluck('grade_name', 'id'))
                            ->required()
                            ->reactive()
                            ->afterStateUpdated(fn (callable $set) => $set('classroom_id', null)),

                        Forms\Components\Select::make('classroom_id')
                            ->label('الفصل')
                            ->options(function (callable $get) {
                                $gradeId = $get('grade_id');
                                if ($gradeId) {
                                    return Classroom::where('grade_id', $gradeId)->pluck('name', 'id');
                                }
                                return Classroom::pluck('name', 'id');


                            })

                            ->required()
                            ->reactive(),

                            Forms\Components\TextInput::make('student_order')
                            ->label('ترتيب الطالب')
                            ->numeric()
                            ->placeholder('الترتيب في القائمة'),

                        Forms\Components\TextInput::make('list_number')
                            ->label('رقم القائمة')
                            ->placeholder('مثال: 1/1')
                            ->maxLength(50),

                        Forms\Components\TextInput::make('class_supervisor')
                            ->label('رائد الفصل')
                            ->maxLength(255),

                        Forms\Components\TextInput::make('academic_year')
                            ->label('العام الدراسي')
                            ->default('2025/2026')
                            ->required(),

                        Forms\Components\TextInput::make('target_lists')
                            ->label('هدف قوائم')
                            ->numeric()
                            ->default(10),
                    ])->columns(3),




                        // Forms\Components\TextInput::make('student_name')
                        //     ->label('اسم الطالب')
                        //     ->required()
                        //     ->maxLength(255),

                        // Forms\Components\Select::make('gender')
                        //     ->label('النوع')
                        //     ->options([
                        //         'ذكر' => 'ذكر',
                        //         'أنثى' => 'أنثى',
                        //     ]),

                        // Forms\Components\TextInput::make('national_id')
                        //     ->label('الرقم القومي')
                        //     ->maxLength(14),



                        // Forms\Components\Textarea::make('notes')
                        //     ->label('ملاحظات')
                        //     ->rows(3)
                        //     ->columnSpanFull(),
                    ])->columns(2),
            ]);
    }

    public static function infolist(Infolist $infolist): Infolist
    {
        return $infolist->schema([
            Section::make('معلومات القائمة')->schema([
                TextEntry::make('list_number')
                    ->label('رقم القائمة')
                    ->badge()
                    ->color('primary')
                    ->placeholder('غير محدد'),
                TextEntry::make('grade.grade_name')
                    ->label('الصف')
                    ->badge()
                    ->color('warning'),
                TextEntry::make('classroom.name')
                    ->label('الفصل')
                    ->badge()
                    ->color('info'),
                TextEntry::make('class_supervisor')
                    ->label('رائد الفصل')
                    ->placeholder('غير محدد'),
                TextEntry::make('academic_year')
                    ->label('العام الدراسي')
                    ->badge()
                    ->color('success'),
                TextEntry::make('target_lists')
                    ->label('هدف قوائم')
                    ->badge()
                    ->color('gray'),
            ])->columns(3),

            Section::make('معلومات الطالب')->schema([
                TextEntry::make('student_order')
                    ->label('ترتيب الطالب')
                    ->badge()
                    ->color('primary')
                    ->size('lg'),
                TextEntry::make('student_name')
                    ->label('اسم الطالب')
                    ->size('lg')
                    ->weight('bold'),
                TextEntry::make('user.name')
                    ->label('مرتبط بمستخدم')
                    ->placeholder('غير مرتبط'),
                TextEntry::make('gender')
                    ->label('النوع')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'ذكر' => 'info',
                        'أنثى' => 'pink',
                        default => 'gray',
                    }),
                TextEntry::make('national_id')
                    ->label('الرقم القومي')
                    ->placeholder('غير محدد'),
            ])->columns(3),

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
                Tables\Columns\TextColumn::make('student_order')
                    ->label('الترتيب')
                    ->sortable()
                    ->searchable(),

                Tables\Columns\TextColumn::make('student_name')
                    ->label('اسم الطالب')
                    ->sortable()
                    ->searchable(),

                Tables\Columns\TextColumn::make('grade.grade_name')
                    ->label('الصف')
                    ->sortable()
                    ->searchable(),

                Tables\Columns\TextColumn::make('classroom.name')
                    ->label('الفصل')
                    ->sortable(),

                Tables\Columns\TextColumn::make('list_number')
                    ->label('رقم القائمة')
                    ->searchable(),

                Tables\Columns\TextColumn::make('gender')
                    ->label('النوع')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'ذكر' => 'info',
                        'أنثى' => 'danger',
                        default => 'gray',
                    }),

                Tables\Columns\TextColumn::make('class_supervisor')
                    ->label('رائد الفصل')
                    ->searchable()
                    ->toggleable(isToggledHiddenByDefault: true),

                Tables\Columns\TextColumn::make('national_id')
                    ->label('الرقم القومي')
                    ->searchable()
                    ->toggleable(isToggledHiddenByDefault: true),

                Tables\Columns\TextColumn::make('academic_year')
                    ->label('العام الدراسي')
                    ->searchable(),

                Tables\Columns\TextColumn::make('created_at')
                    ->label('تاريخ الإنشاء')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('grade_id')
                    ->label('الصف')
                    ->options(Grade::pluck('grade_name', 'id')),

                Tables\Filters\SelectFilter::make('classroom_id')
                    ->label('الفصل')
                    ->options(Classroom::pluck('name', 'id')),

                Tables\Filters\SelectFilter::make('gender')
                    ->label('النوع')
                    ->options([
                        'ذكر' => 'ذكر',
                        'أنثى' => 'أنثى',
                    ]),

                Tables\Filters\SelectFilter::make('academic_year')
                    ->label('العام الدراسي')
                    ->options([
                        '2024/2025' => '2024/2025',
                        '2025/2026' => '2025/2026',
                        '2026/2027' => '2026/2027',
                    ]),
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
            ->defaultSort('student_order', 'asc');
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListClassroomRosters::route('/'),
            'create' => Pages\CreateClassroomRoster::route('/create'),
            'view' => Pages\ViewClassroomRoster::route('/{record}'),
            'edit' => Pages\EditClassroomRoster::route('/{record}/edit'),
        ];
    }
}