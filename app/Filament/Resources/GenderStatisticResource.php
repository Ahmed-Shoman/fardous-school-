<?php

namespace App\Filament\Resources;

use App\Filament\Resources\GenderStatisticResource\Pages;
use App\Models\GenderStatistic;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Infolists;
use Filament\Infolists\Infolist;
use Filament\Tables\Table;
use Filament\Tables\Enums\FiltersLayout;
use Filament\Infolists\Components\TextEntry;
use Filament\Infolists\Components\Section;

class GenderStatisticResource extends Resource
{
    protected static ?string $model = GenderStatistic::class;

    protected static ?string $navigationIcon = 'heroicon-o-users';
    protected static ?string $navigationGroup = 'الإحصائيات';
    protected static ?string $modelLabel = 'إحصائية النوع';
    protected static ?string $pluralModelLabel = 'إحصائيات النوع';

    public static function getNavigationBadge(): ?string
    {
        return (string) static::getModel()::count();
    }

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make('المعلومات الأساسية')
                    ->description('اختر الصف والفصل لإضافة الإحصائية')
                    ->schema([
                        Forms\Components\Select::make('grade_id')
                            ->label('الصف')
                            ->options(\App\Models\Grade::query()->pluck('grade_name', 'id'))
                            ->searchable()
                            ->required()
                            ->reactive()
                            ->live(),

                        Forms\Components\Select::make('classroom_id')
                            ->label('الفصل')
                            ->options(function (callable $get) {
                                $gradeId = $get('grade_id');
                                if (!$gradeId) {
                                    return [];
                                }
                                return \App\Models\Classroom::query()
                                    ->where('grade_id', $gradeId)
                                    ->pluck('name', 'id');
                            })
                            ->searchable()
                            ->required()
                            ->live(),
                    ])->columns(2),

                Forms\Components\Section::make('إحصائيات الطلاب')
                    ->description('أدخل عدد الطلاب حسب النوع وسيُحسب الإجمالي تلقائياً')
                    ->schema([
                        Forms\Components\TextInput::make('boys_count')
                            ->numeric()
                            ->default(0)
                            ->minValue(0)
                            ->label('عدد البنين')
                            ->reactive()
                            ->live()
                            ->afterStateUpdated(
                                fn($state, callable $set, $get) =>
                                $set('total_count', (int) $state + (int) $get('girls_count'))
                            ),

                        Forms\Components\TextInput::make('girls_count')
                            ->numeric()
                            ->default(0)
                            ->minValue(0)
                            ->label('عدد البنات')
                            ->reactive()
                            ->live()
                            ->afterStateUpdated(
                                fn($state, callable $set, $get) =>
                                $set('total_count', (int) $state + (int) $get('boys_count'))
                            ),

                        Forms\Components\TextInput::make('total_count')
                            ->numeric()
                            ->disabled()
                            ->dehydrated()
                            ->label('إجمالي العدد'),
                    ])->columns(3),
            ]);
    }

    public static function infolist(Infolist $infolist): Infolist
    {
        return $infolist->schema([
            Section::make('معلومات الصف والفصل')->schema([
                TextEntry::make('grade.grade_name')
                    ->label('الصف')
                    ->badge()
                    ->color('warning')
                    ->size('lg'),
                TextEntry::make('classroom.name')
                    ->label('الفصل')
                    ->badge()
                    ->color('info')
                    ->size('lg'),
            ])->columns(2),

            Section::make('إحصائيات النوع')->schema([
                TextEntry::make('boys_count')
                    ->label('عدد البنين')
                    ->badge()
                    ->color('info')
                    ->size('lg')
                    ->weight('bold'),
                TextEntry::make('girls_count')
                    ->label('عدد البنات')
                    ->badge()
                    ->color('pink')
                    ->size('lg')
                    ->weight('bold'),
                TextEntry::make('total_count')
                    ->label('إجمالي العدد')
                    ->badge()
                    ->color('primary')
                    ->size('lg')
                    ->weight('bold'),
            ])->columns(3),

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
                Tables\Columns\TextColumn::make('grade.grade_name')
                    ->label('الصف')
                    ->sortable()
                    ->searchable(),

                Tables\Columns\TextColumn::make('classroom.name')
                    ->label('الفصل')
                    ->sortable()
                    ->searchable(),

                Tables\Columns\TextColumn::make('boys_count')
                    ->label('عدد البنين')
                    ->badge()
                    ->color('info')
                    ->sortable(),

                Tables\Columns\TextColumn::make('girls_count')
                    ->label('عدد البنات')
                    ->badge()
                    ->color('pink')
                    ->sortable(),

                Tables\Columns\TextColumn::make('total_count')
                    ->label('الإجمالي')
                    ->badge()
                    ->color('primary')
                    ->sortable(),

                Tables\Columns\TextColumn::make('created_at')
                    ->dateTime('d/m/Y H:i')
                    ->label('تاريخ الإنشاء')
                    ->sortable(),
            ])
            ->filters(
                [
                    Tables\Filters\SelectFilter::make('grade_id')
                        ->label('الصف')
                        ->placeholder('اختر الصف')
                        ->relationship('grade', 'grade_name')
                        ->searchable(),

                    Tables\Filters\SelectFilter::make('classroom_id')
                        ->label('الفصل')
                        ->placeholder('اختر الفصل')
                        ->relationship('classroom', 'name')
                        ->searchable(),

                    Tables\Filters\TernaryFilter::make('has_boys')
                        ->label('يحتوي على بنين؟')
                        ->placeholder('الكل')
                        ->trueLabel('نعم')
                        ->falseLabel('لا')
                        ->queries(
                            true: fn($query) => $query->where('boys_count', '>', 0),
                            false: fn($query) => $query->where('boys_count', '=', 0),
                            blank: fn($query) => $query
                        ),

                    Tables\Filters\TernaryFilter::make('has_girls')
                        ->label('يحتوي على بنات؟')
                        ->placeholder('الكل')
                        ->trueLabel('نعم')
                        ->falseLabel('لا')
                        ->queries(
                            true: fn($query) => $query->where('girls_count', '>', 0),
                            false: fn($query) => $query->where('girls_count', '=', 0),
                            blank: fn($query) => $query
                        ),

                    Tables\Filters\Filter::make('large_class')
                        ->label('أكثر من 50 طالب')
                        ->query(fn($query) => $query->where('total_count', '>', 50)),
                ],
                layout: FiltersLayout::AboveContent,
            )
            ->filtersFormColumns(3)
            ->defaultSort('created_at', 'desc')
            ->paginationPageOptions([10, 25, 50])
            ->actions([
                Tables\Actions\ViewAction::make()->label('عرض'),
                Tables\Actions\EditAction::make()->label('تعديل'),
                Tables\Actions\DeleteAction::make()->label('حذف'),
            ])
            ->bulkActions([
                Tables\Actions\DeleteBulkAction::make()->label('حذف المحدد'),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index'  => Pages\ListGenderStatistics::route('/'),
            'view' => Pages\ViewGenderStatistic::route('/{record}'),
            'create' => Pages\CreateGenderStatistic::route('/create'),
            'edit'   => Pages\EditGenderStatistic::route('/{record}/edit'),
        ];
    }
}
