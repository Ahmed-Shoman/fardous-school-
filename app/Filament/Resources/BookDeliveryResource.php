<?php

namespace App\Filament\Resources;

use App\Filament\Resources\BookDeliveryResource\Pages;
use App\Models\BookDelivery;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\TagsColumn;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Enums\FiltersLayout;
use Filament\Tables\Filters\Filter;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Filters\TernaryFilter;
use Filament\Forms\Components\DatePicker;
use Filament\Infolists;
use Filament\Infolists\Infolist;

class BookDeliveryResource extends Resource
{
    protected static ?string $model = BookDelivery::class;

    protected static ?string $navigationIcon = 'heroicon-o-book-open';
    protected static ?string $navigationLabel = 'تسليم الكتب';
    protected static ?string $pluralLabel = 'تسليم الكتب';
    protected static ?string $modelLabel = 'تسليم كتاب';
    protected static ?string $navigationGroup = 'إدارة الطلاب';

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
                    ->reactive()
                    ->required(),

                Forms\Components\Select::make('classroom_id')
                    ->label('الفصل')
                    ->options(function (callable $get) {
                        $gradeId = $get('grade_id');
                        if (! $gradeId) {
                            return [];
                        }
                        return \App\Models\Classroom::where('grade_id', $gradeId)->pluck('name', 'id');
                    })
                    ->reactive()
                    ->required(),

                Forms\Components\HasManyRepeater::make('users')
                    ->label('الطلاب و الكتب')
                    ->relationship('users')
                    ->schema([
                        Forms\Components\Select::make('student_id')
                            ->label('الطالب')
                            ->options(function (callable $get) {
                                $classroomId = $get('../../classroom_id');
                                if (! $classroomId) {
                                    return [];
                                }
                                return \App\Models\User::where('classroom_id', $classroomId)->pluck('name', 'id');
                            })
                            ->required(),

                        Forms\Components\Repeater::make('books')
                            ->label('الكتب المستلمة')
                            ->schema([
                                Forms\Components\TextInput::make('name')
                                    ->label('اسم الكتاب')
                                    ->required(),
                                Forms\Components\Toggle::make('is_received')
                                    ->label('✔ استلم؟')
                                    ->default(false),
                            ])
                            ->columns(2),

                        Forms\Components\FileUpload::make('signature')
                            ->label('التوقيع')
                            ->directory('signatures')
                            ->image(),
                    ])
                    ->columns(1),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('grade.grade_name')
                    ->label('الصف')
                    ->searchable()
                    ->sortable(),

                TextColumn::make('classroom.name')
                    ->label('الفصل')
                    ->searchable()
                    ->sortable(),

                TextColumn::make('users.name')
                    ->label('اسم الطالب')
                    ->searchable(),

                TagsColumn::make('books')
                    ->label('الكتب')
                    ->separator(',')
                    ->colors([
                        'primary',
                        'success',
                        'warning',
                        'danger',
                        'info',
                    ]),

                TextColumn::make('signature_status')
                    ->label('التوقيع')
                    ->badge()
                    ->getStateUsing(function ($record) {
                        $hasSignature = $record->users()->whereNotNull('signature')->exists();
                        return $hasSignature ? 'تم التوقيع' : 'لم يتم';
                    })
                    ->color(fn (string $state): string => $state === 'تم التوقيع' ? 'success' : 'gray'),

                TextColumn::make('created_at')
                    ->label('تاريخ الإدخال')
                    ->dateTime('d/m/Y H:i')
                    ->sortable(),
            ])
            ->defaultSort('created_at', 'desc')

            ->filters([

                SelectFilter::make('grade_id')
                    ->label('الصف')
                    ->relationship('grade', 'grade_name'),

                SelectFilter::make('classroom_id')
                    ->label('الفصل')
                    ->relationship('classroom', 'name'),

                TernaryFilter::make('has_signature')
                    ->label('يوجد توقيع')
                    ->trueLabel('نعم')
                    ->falseLabel('لا')
                    ->queries(
                        true: fn ($q) => $q->whereNotNull('signature'),
                        false: fn ($q) => $q->whereNull('signature'),
                        blank: fn ($q) => $q
                    )
                    ->indicateUsing(fn ($state) => match ($state) {
                        true  => 'التوقيع: موجود',
                        false => 'التوقيع: غير موجود',
                        default => null,
                    }),

            ], layout: FiltersLayout::AboveContent)
            ->filtersFormColumns(3)
            ->persistFiltersInSession()

            ->actions([
                Tables\Actions\ViewAction::make()->label('عرض'),
                Tables\Actions\EditAction::make()->label('تعديل'),
                Tables\Actions\DeleteAction::make()->label('حذف'),
            ])
            ->bulkActions([
                Tables\Actions\DeleteBulkAction::make()->label('حذف المحدد'),
            ]);
    }

    public static function infolist(Infolist $infolist): Infolist
    {
        return $infolist
            ->schema([
                Infolists\Components\Section::make('معلومات الصف والفصل')
                    ->schema([
                        Infolists\Components\TextEntry::make('grade.grade_name')
                            ->label('الصف')
                            ->size(Infolists\Components\TextEntry\TextEntrySize::Large)
                            ->weight('bold')
                            ->icon('heroicon-o-academic-cap')
                            ->color('primary'),

                        Infolists\Components\TextEntry::make('classroom.name')
                            ->label('الفصل')
                            ->size(Infolists\Components\TextEntry\TextEntrySize::Large)
                            ->weight('bold')
                            ->icon('heroicon-o-building-office')
                            ->color('success'),

                        Infolists\Components\TextEntry::make('created_at')
                            ->label('تاريخ الإنشاء')
                            ->dateTime('d/m/Y H:i')
                            ->icon('heroicon-o-calendar'),

                        Infolists\Components\TextEntry::make('updated_at')
                            ->label('آخر تحديث')
                            ->dateTime('d/m/Y H:i')
                            ->since()
                            ->icon('heroicon-o-clock'),
                    ])
                    ->columns(2)
                    ->icon('heroicon-o-information-circle'),

                Infolists\Components\Section::make('الطلاب والكتب المستلمة')
                    ->schema([
                        Infolists\Components\RepeatableEntry::make('users')
                            ->label('')
                            ->schema([
                                Infolists\Components\TextEntry::make('user.name')
                                    ->label('اسم الطالب')
                                    ->size(Infolists\Components\TextEntry\TextEntrySize::Medium)
                                    ->weight('bold')
                                    ->icon('heroicon-o-user')
                                    ->color('primary'),

                                Infolists\Components\TextEntry::make('books')
                                    ->label('الكتب المستلمة')
                                    ->listWithLineBreaks()
                                    ->bulleted()
                                    ->formatStateUsing(function ($state) {
                                        if (is_array($state)) {
                                            return collect($state)->map(function ($book) {
                                                $status = isset($book['is_received']) && $book['is_received'] 
                                                    ? '✅' 
                                                    : '❌';
                                                return $status . ' ' . ($book['name'] ?? '');
                                            })->filter()->implode("\n");
                                        }
                                        return $state;
                                    })
                                    ->columnSpanFull(),

                                Infolists\Components\ImageEntry::make('signature')
                                    ->label('التوقيع')
                                    ->size(150)
                                    ->defaultImageUrl(null)
                                    ->columnSpanFull(),
                            ])
                            ->columns(2)
                            ->columnSpanFull(),
                    ])
                    ->icon('heroicon-o-book-open')
                    ->collapsible(),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index'  => Pages\ListBookDeliveries::route('/'),
            'create' => Pages\CreateBookDelivery::route('/create'),
            'view'   => Pages\ViewBookDelivery::route('/{record}'),
            'edit'   => Pages\EditBookDelivery::route('/{record}/edit'),
        ];
    }
}

