<?php

namespace App\Filament\Resources;

use App\Filament\Resources\QualificationResource\Pages;
use App\Models\Qualification;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Infolists;
use Filament\Infolists\Infolist;
use Filament\Tables\Table;
use Filament\Tables\Enums\FiltersLayout;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Filters\Filter;
use Filament\Forms\Components\TextInput;
use Filament\Infolists\Components\TextEntry;
use Filament\Infolists\Components\Section;

class QualificationResource extends Resource
{
    protected static ?string $model = Qualification::class;

    protected static ?string $navigationIcon = 'heroicon-o-academic-cap';
    protected static ?string $navigationGroup = 'إدارة المعلمين';
    protected static ?string $modelLabel = 'المؤهل';
    protected static ?string $pluralModelLabel = 'المؤهلات';

    public static function getNavigationBadge(): ?string
    {
        return (string) static::getModel()::count();
    }

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\TextInput::make('name')
                    ->label('اسم المؤهل')
                    ->required()
                    ->maxLength(255),
            ]);
    }

    public static function infolist(Infolist $infolist): Infolist
    {
        return $infolist->schema([
            Section::make('معلومات المؤهل')->schema([
                TextEntry::make('id')
                    ->label('المعرف')
                    ->badge()
                    ->color('primary'),
                TextEntry::make('name')
                    ->label('اسم المؤهل')
                    ->size('lg')
                    ->weight('bold')
                    ->icon('heroicon-o-academic-cap'),
            ])->columns(2),

            Section::make('معلومات النظام')->schema([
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
                    ->sortable()
                    ->label('ID'),

                Tables\Columns\TextColumn::make('name')
                    ->label('اسم المؤهل')
                    ->searchable()
                    ->sortable(),

                Tables\Columns\TextColumn::make('created_at')
                    ->label('تاريخ الإضافة')
                    ->dateTime('d/m/Y H:i')
                    ->sortable(),
            ])

            ->filters([

                SelectFilter::make('name')
                    ->label('اسم المؤهل')
                    ->options(
                        Qualification::query()
                            ->orderBy('name')
                            ->pluck('name', 'name')
                            ->toArray()
                    ),

                Filter::make('search_text')
                    ->label('بحث')
                    ->form([
                        TextInput::make('q')->placeholder('ابحث باسم المؤهل'),
                    ])
                    ->query(function ($query, array $data) {
                        $q = $data['q'] ?? null;
                        return $query->when(
                            $q,
                            fn($qq) =>
                            $qq->where('name', 'like', '%' . $q . '%')
                        );
                    })
                    ->indicateUsing(
                        fn(array $data) =>
                        filled($data['q'] ?? null) ? ('بحث: "' . $data['q'] . '"') : null
                    ),

                Filter::make('created_today')
                    ->label('أُضيف اليوم')
                    ->query(fn($q) => $q->whereDate('created_at', now()->toDateString()))
                    ->toggle(),
            ], layout: FiltersLayout::AboveContent)
            ->filtersFormColumns(3)
            ->persistFiltersInSession()

            ->actions([
                Tables\Actions\ViewAction::make(),
                Tables\Actions\EditAction::make()->label('تعديل'),
                Tables\Actions\DeleteAction::make()->label('حذف'),
            ])
            ->bulkActions([
                Tables\Actions\DeleteBulkAction::make()->label('حذف المحدد'),
            ]);
    }

    public static function getRelations(): array
    {
        return [];
    }

    public static function getPages(): array
    {
        return [
            'index'  => Pages\ListQualifications::route('/'),
            'view'   => Pages\ViewQualification::route('/{record}'),
            'create' => Pages\CreateQualification::route('/create'),
            'edit'   => Pages\EditQualification::route('/{record}/edit'),
        ];
    }
}
