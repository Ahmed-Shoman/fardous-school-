<?php

namespace App\Filament\Resources;

use App\Filament\Resources\ClassroomResource\Pages;
use App\Models\Classroom;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Tables\Enums\FiltersLayout;
use Filament\Tables\Filters\SelectFilter;
use Filament\Infolists;
use Filament\Infolists\Infolist;

class ClassroomResource extends Resource
{
    protected static ?string $model = Classroom::class;

    protected static ?string $navigationIcon  = 'heroicon-o-building-office-2';
  protected static ?string $pluralModelLabel = 'الفصول';
    protected static ?string $navigationLabel = 'الفصول';
    protected static ?string $navigationGroup = 'المدرسة';

    public static function getNavigationBadge(): ?string
    {
        return (string) static::getModel()::count();
    }

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Select::make('stage_id')
                    ->relationship('grade.stage', 'stage_name')
                    ->label('المرحلة')
                    ->reactive()
                    ->afterStateUpdated(fn(callable $set) => $set('grade_id', null))
                    ->required(),

                Forms\Components\Select::make('grade_id')
                    ->relationship(
                        'grade',
                        'grade_name',
                        fn($query, $get) =>
                        $query->where('stage_id', $get('stage_id'))
                    )
                    ->label('الصف')
                    ->reactive()
                    ->required(),

                Forms\Components\TextInput::make('name')
                    ->label('اسم الفصل (قصير)')
                    ->required(),

                Forms\Components\TextInput::make('full_name')
                    ->label('الاسم الكامل للفصل')
                    ->required(),

                Forms\Components\TextInput::make('capacity')
                    ->numeric()
                    ->default(30)
                    ->label('السعة'),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('grade.stage.stage_name')->label('المرحلة')->sortable()->searchable(),
                Tables\Columns\TextColumn::make('grade.grade_name')->label('الصف')->sortable()->searchable(),
                Tables\Columns\TextColumn::make('name')->label('الفصل')->searchable(),
                Tables\Columns\TextColumn::make('full_name')->label('الاسم الكامل')->searchable(),
                Tables\Columns\TextColumn::make('capacity')->label('السعة')->sortable(),
            ])
            ->filters([

                SelectFilter::make('stage_id')
                    ->label('المرحلة')
                    ->options(
                        \App\Models\Stage::query()
                            ->orderBy('stage_name')
                            ->pluck('stage_name', 'id')
                            ->toArray()
                    )
                    ->query(function ($query, array $data) {
                        $stageId = $data['value'] ?? null;
                        return $query->when(
                            $stageId,
                            fn($q) =>
                            $q->whereHas('grade', fn($g) => $g->where('stage_id', $stageId))
                        );
                    }),


                SelectFilter::make('grade_id')
                    ->label('الصف')
                    ->relationship('grade', 'grade_name'),

                SelectFilter::make('capacity')
                    ->label('السعة')
                    ->options(
                        Classroom::query()
                            ->select('capacity')
                            ->whereNotNull('capacity')
                            ->distinct()
                            ->orderBy('capacity')
                            ->pluck('capacity', 'capacity')
                            ->toArray()
                    ),
            ], layout: FiltersLayout::AboveContent)
            ->filtersFormColumns(3)
            ->persistFiltersInSession()

            ->actions([
                Tables\Actions\ViewAction::make(),
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\DeleteBulkAction::make(),
            ])
            ->defaultSort('grade_id', 'asc');
    }

    public static function infolist(Infolist $infolist): Infolist
    {
        return $infolist
            ->schema([
                Infolists\Components\Section::make('معلومات الفصل')
                    ->schema([
                        Infolists\Components\TextEntry::make('grade.stage.stage_name')
                            ->label('المرحلة')
                            ->badge()
                            ->color('primary')
                            ->size('lg'),
                        Infolists\Components\TextEntry::make('grade.grade_name')
                            ->label('الصف')
                            ->badge()
                            ->color('warning')
                            ->size('lg'),
                        Infolists\Components\TextEntry::make('name')
                            ->label('اسم الفصل')
                            ->size('lg')
                            ->weight('bold'),
                        Infolists\Components\TextEntry::make('full_name')
                            ->label('الاسم الكامل')
                            ->badge()
                            ->color('info'),
                        Infolists\Components\TextEntry::make('capacity')
                            ->label('السعة')
                            ->badge()
                            ->color('success')
                            ->suffix(' طالب'),
                    ])->columns(3),

                Infolists\Components\Section::make('معلومات النظام')
                    ->schema([
                        Infolists\Components\TextEntry::make('created_at')
                            ->label('تاريخ الإنشاء')
                            ->dateTime('d/m/Y - h:i A'),
                        Infolists\Components\TextEntry::make('updated_at')
                            ->label('تاريخ التحديث')
                            ->dateTime('d/m/Y - h:i A'),
                    ])->columns(2)
                    ->collapsible()
                    ->collapsed(),
            ]);
    }

    public static function getRelations(): array
    {
        return [];
    }

    public static function getPages(): array
    {
        return [
            'index'  => Pages\ListClassrooms::route('/'),
            // 'create' => Pages\CreateClassroom::route('/create'),
            'view'   => Pages\ViewClassroom::route('/{record}'),
            // 'edit'   => Pages\EditClassroom::route('/{record}/edit'),
        ];
    }
}
