<?php

namespace App\Filament\Resources\UserResource\RelationManagers;

use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class ParentSummonsRelationManager extends RelationManager
{
    protected static string $relationship = 'parentSummons';
    
    protected static ?string $title = 'استدعاء ولي الأمر';

    public function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\DatePicker::make('summon_date')
                    ->label('تاريخ الاستدعاء')
                    ->required()
                    ->default(now()),
                Forms\Components\TextInput::make('parent_name')
                    ->label('اسم ولي الأمر')
                    ->required(),
                Forms\Components\Textarea::make('reason')
                    ->label('سبب الاستدعاء')
                    ->required()
                    ->rows(4),
                Forms\Components\TextInput::make('academic_year')
                    ->label('السنة الدراسية')
                    ->default(date('Y')),
            ]);
    }

    public function table(Table $table): Table
    {
        return $table
            ->recordTitleAttribute('summon_date')
            ->columns([
                Tables\Columns\TextColumn::make('summon_date')
                    ->label('تاريخ الاستدعاء')
                    ->date('Y-m-d')
                    ->sortable(),
                Tables\Columns\TextColumn::make('parent_name')
                    ->label('ولي الأمر')
                    ->searchable(),
                Tables\Columns\TextColumn::make('reason')
                    ->label('السبب')
                    ->limit(50)
                    ->wrap(),
                Tables\Columns\TextColumn::make('academic_year')
                    ->label('السنة')
                    ->sortable(),
                Tables\Columns\IconColumn::make('pdf_path')
                    ->label('PDF')
                    ->boolean()
                    ->getStateUsing(fn ($record) => !empty($record->pdf_path))
                    ->toggleable(),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('academic_year')
                    ->label('السنة الدراسية'),
            ])
            ->headerActions([
                Tables\Actions\CreateAction::make()->label('إضافة استدعاء'),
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
            ->defaultSort('summon_date', 'desc');
    }
}
