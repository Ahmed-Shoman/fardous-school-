<?php

namespace App\Filament\Resources;

use App\Filament\Resources\StudentTransferResource\Pages;
use App\Models\StudentTransfer;
use App\Models\User;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Forms\Get;
use Filament\Forms\Set;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Infolists;
use Filament\Infolists\Infolist;
use Filament\Tables\Table;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Enums\FiltersLayout;
use Filament\Infolists\Components\TextEntry;
use Filament\Infolists\Components\Section;

class StudentTransferResource extends Resource
{
    protected static ?string $model = StudentTransfer::class;

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';

    protected static ?string $navigationGroup = 'تحويلات الطلاب';
    protected static ?string $navigationLabel = 'تحويلات الطلاب';

    protected static ?string $pluralLabel = 'تحويلات الطلاب';
    protected static ?string $modelLabel = 'تحويلات الطلاب';
    public static function getNavigationBadge(): ?string
    {
        return (string) static::getModel()::count();
    }

    public static function form(Form $form): Form
    {
        return $form->schema([
            Forms\Components\Section::make('بيانات التحويل')
                ->schema([

                    Forms\Components\Select::make('user_id')
                        ->label('اختر الطالب')
                        ->options(User::pluck('name', 'id'))
                        ->searchable()
                        ->required()
                        ->live()
                        ->afterStateUpdated(function ($state, Set $set) {
                            if ($state) {
                                $student = User::find($state);

                                if ($student) {
                                    $set('student_name', $student->name);
                                    $set('grade', $student->grade?->grade_name ?? '');
                                    $set('religion', $student->religion ?? '');
                                    $set('gender', $student->gender ?? '');
                                    $set('birth_date', $student->birth_date ?? null);
                                    $set('national_id', $student->national_id ?? '');
                                }
                            } else {
                                $set('student_name', '');
                                $set('grade', '');
                                $set('religion', '');
                                $set('gender', '');
                                $set('birth_date', null);
                                $set('national_id', '');
                            }
                        }),

                    Forms\Components\TextInput::make('student_name')
                        ->label('اسم التلميذ')
                        ->disabled()
                        ->dehydrated(true),

                    Forms\Components\TextInput::make('grade')
                        ->label('الصف')
                        ->disabled()
                        ->dehydrated(true),

                    Forms\Components\Select::make('status')
                        ->label('حالة القيد')
                        ->required()
                        ->options([
                            'مقيد'     => 'مقيد',
                            'غير مقيد' => 'غير مقيد',
                        ]),

                    Forms\Components\Select::make('religion')
                        ->label('الديانة')
                        ->options([
                            'مسلم'  => 'مسلم',
                            'مسيحي' => 'مسيحي',
                        ])
                        ->disabled()
                        ->dehydrated(true),

                    Forms\Components\TextInput::make('national_id')
                        ->label('الرقم القومي')
                        ->disabled()
                        ->dehydrated(true),

                    Forms\Components\Select::make('gender')
                        ->label('النوع')
                        ->options([
                            'ذكر'  => 'ذكر',
                            'أنثى' => 'أنثى',
                        ])
                        ->disabled()
                        ->dehydrated(true),

                    Forms\Components\DatePicker::make('birth_date')
                        ->label('تاريخ الميلاد')
                        ->disabled()
                        ->dehydrated(true),

                    Forms\Components\TextInput::make('previous_administration')
                        ->label('الإدارة المحول منها')
                        ->maxLength(255),

                    Forms\Components\TextInput::make('previous_school')
                        ->label('المدرسة المحول منها')
                        ->maxLength(255),

                    Forms\Components\Select::make('payment_status')
                        ->label('موقفه من السداد')
                        ->required()
                        ->options([
                            'سدد'     => 'سدد',
                            'لم يسدد' => 'لم يسدد',
                        ]),
                ])
                ->columns(2),
        ]);
    }

    public static function infolist(Infolist $infolist): Infolist
    {
        return $infolist->schema([
            Section::make('بيانات الطالب')->schema([
                TextEntry::make('student_name')
                    ->label('اسم التلميذ')
                    ->size('lg')
                    ->weight('bold'),
                TextEntry::make('user.name')
                    ->label('مرتبط بمستخدم')
                    ->placeholder('غير مرتبط'),
                TextEntry::make('national_id')
                    ->label('الرقم القومي')
                    ->placeholder('غير محدد'),
                TextEntry::make('grade')
                    ->label('الصف')
                    ->badge()
                    ->color('warning'),
                TextEntry::make('gender')
                    ->label('النوع')
                    ->badge()
                    ->color(fn($state) => $state === 'ذكر' ? 'info' : 'pink'),
                TextEntry::make('religion')
                    ->label('الديانة')
                    ->badge()
                    ->color(fn($state) => $state === 'مسلم' ? 'success' : 'warning'),
                TextEntry::make('birth_date')
                    ->label('تاريخ الميلاد')
                    ->date('d/m/Y')
                    ->placeholder('غير محدد'),
            ])->columns(3),

            Section::make('بيانات التحويل')->schema([
                TextEntry::make('status')
                    ->label('حالة القيد')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'مقيد' => 'success',
                        'غير مقيد' => 'danger',
                        default => 'gray',
                    })
                    ->size('lg'),
                TextEntry::make('payment_status')
                    ->label('موقف السداد')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'سدد' => 'success',
                        'لم يسدد' => 'danger',
                        default => 'gray',
                    })
                    ->size('lg'),
            ])->columns(2),

            Section::make('المدرسة السابقة')->schema([
                TextEntry::make('previous_administration')
                    ->label('الإدارة المحول منها')
                    ->badge()
                    ->color('warning')
                    ->placeholder('غير محدد'),
                TextEntry::make('previous_school')
                    ->label('المدرسة المحول منها')
                    ->badge()
                    ->color('info')
                    ->placeholder('غير محدد'),
            ])->columns(2),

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
                Tables\Columns\TextColumn::make('student_name')->label('اسم التلميذ')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('status')->label('حالة القيد')->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'مقيد' => 'success',
                        'غير مقيد' => 'danger',
                        default => 'gray',
                    }),
                Tables\Columns\TextColumn::make('previous_administration')->label('الإدارة المحول منها')->searchable()->limit(30),
                Tables\Columns\TextColumn::make('previous_school')->label('المدرسة المحول منها')->searchable()->limit(30),
                Tables\Columns\TextColumn::make('payment_status')->label('موقف السداد')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'سدد' => 'success',
                        'لم يسدد' => 'danger',
                        default => 'gray',
                    }),
                Tables\Columns\TextColumn::make('created_at')->label('تاريخ الإنشاء')->dateTime('d/m/Y')->sortable()->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                SelectFilter::make('grade')
                    ->label('الصف')
                    ->options(
                        StudentTransfer::query()->pluck('grade', 'grade')->unique()->toArray()
                    ),

                SelectFilter::make('religion')
                    ->label('الديانة')
                    ->options([
                        'مسلم'  => 'مسلم',
                        'مسيحي' => 'مسيحي',
                    ]),

                SelectFilter::make('gender')
                    ->label('النوع')
                    ->options([
                        'ذكر'  => 'ذكر',
                        'أنثى' => 'أنثى',
                    ]),

                SelectFilter::make('payment_status')
                    ->label('موقف السداد')
                    ->options([
                        'سدد'     => 'سدد',
                        'لم يسدد' => 'لم يسدد',
                    ]),
            ], layout: FiltersLayout::AboveContent)
            ->actions([
                Tables\Actions\ViewAction::make(),
                Tables\Actions\EditAction::make(),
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
            'index'  => Pages\ListStudentTransfers::route('/'),
            'create' => Pages\CreateStudentTransfer::route('/create'),
            'view'   => Pages\ViewStudentTransfer::route('/{record}'),
            'edit'   => Pages\EditStudentTransfer::route('/{record}/edit'),
        ];
}
}
