<?php

namespace App\Filament\Resources\UserResource\RelationManagers;

use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class WarningsRelationManager extends RelationManager
{
    protected static string $relationship = 'warnings';
    
    protected static ?string $title = 'الإنذارات';

    public function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\DatePicker::make('issued_on_day')
                    ->label('تاريخ الإنذار')
                    ->required()
                    ->default(now()),
                Forms\Components\TextInput::make('academic_year')
                    ->label('السنة الدراسية')
                    ->default(date('Y')),
                Forms\Components\Textarea::make('message')
                    ->label('نص الإنذار')
                    ->required()
                    ->rows(4),
                Forms\Components\TextInput::make('parent_name')
                    ->label('اسم ولي الأمر'),
            ]);
    }

    public function table(Table $table): Table
    {
        return $table
            ->recordTitleAttribute('issued_on_day')
            ->columns([
                Tables\Columns\TextColumn::make('issued_on_day')
                    ->label('التاريخ')
                    ->date('Y-m-d')
                    ->sortable(),
                Tables\Columns\TextColumn::make('academic_year')
                    ->label('السنة')
                    ->sortable(),
                Tables\Columns\TextColumn::make('message')
                    ->label('نص الإنذار')
                    ->limit(50)
                    ->wrap(),
                Tables\Columns\TextColumn::make('parent_name')
                    ->label('ولي الأمر')
                    ->toggleable(),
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
                Tables\Actions\CreateAction::make()->label('إضافة إنذار'),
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
            ->defaultSort('issued_on_day', 'desc');
    }
}
