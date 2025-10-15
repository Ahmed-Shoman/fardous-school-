<?php

namespace App\Filament\Resources;

use App\Filament\Resources\SpecializationResource\Pages;
use App\Models\Specialization;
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

class SpecializationResource extends Resource
{
    protected static ?string $model = Specialization::class;

    protected static ?string $navigationIcon = 'heroicon-o-briefcase';
    protected static ?string $navigationGroup = 'إدارة المعلمين';
    protected static ?string $modelLabel = 'التخصص';
    protected static ?string $pluralModelLabel = 'التخصصات';

    public static function getNavigationBadge(): ?string
    {
        return (string) static::getModel()::count();
    }

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\TextInput::make('name')
                    ->label('اسم التخصص')
                    ->required()
                    ->maxLength(255),
            ]);
    }

    public static function infolist(Infolist $infolist): Infolist
    {
        return $infolist->schema([
            Section::make('معلومات التخصص')->schema([
                TextEntry::make('id')
                    ->label('المعرف')
                    ->badge()
                    ->color('primary'),
                TextEntry::make('name')
                    ->label('اسم التخصص')
                    ->size('lg')
                    ->weight('bold')
                    ->icon('heroicon-o-briefcase'),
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
                    ->label('اسم التخصص')
                    ->searchable(),

                Tables\Columns\TextColumn::make('created_at')
                    ->label('تاريخ الإضافة')
                    ->dateTime('d/m/Y H:i'),
            ])
            ->filters(
                [

                    Tables\Filters\Filter::make('name_contains')
                        ->label('اسم التخصص')
                        ->form([
                            Forms\Components\TextInput::make('q')->label('بحث بالاسم'),
                        ])
                        ->query(function ($query, array $data) {
                            $q = $data['q'] ?? null;
                            return $query->when($q, fn($qq) => $qq->where('name', 'like', "%{$q}%"));
                        }),


                    Tables\Filters\Filter::make('id_equals')
                        ->label('ID')
                        ->form([
                            Forms\Components\TextInput::make('id')->numeric()->label('القيمة'),
                        ])
                        ->query(function ($query, array $data) {
                            $id = $data['id'] ?? null;
                            return $query->when($id, fn($qq) => $qq->where('id', $id));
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
            'index'  => Pages\ListSpecializations::route('/'),
            'view'   => Pages\ViewSpecialization::route('/{record}'),
            // 'create' => Pages\CreateSpecialization::route('/create'),
            // 'edit'   => Pages\EditSpecialization::route('/{record}/edit'),
        ];
    }
}