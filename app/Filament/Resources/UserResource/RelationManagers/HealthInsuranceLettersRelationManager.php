<?php

namespace App\Filament\Resources\UserResource\RelationManagers;

use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class HealthInsuranceLettersRelationManager extends RelationManager
{
    protected static string $relationship = 'healthInsuranceLetters';
    
    protected static ?string $title = 'خطابات التأمين الصحي';

    public function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\TextInput::make('card_number')
                    ->label('رقم البطاقة')
                    ->required(),
                Forms\Components\TextInput::make('academic_year')
                    ->label('السنة الدراسية')
                    ->default(date('Y')),
                Forms\Components\TextInput::make('health_office')
                    ->label('مكتب الصحة'),
                Forms\Components\TextInput::make('school_name')
                    ->label('اسم المدرسة'),
            ]);
    }

    public function table(Table $table): Table
    {
        return $table
            ->recordTitleAttribute('card_number')
            ->columns([
                Tables\Columns\TextColumn::make('card_number')
                    ->label('رقم البطاقة')
                    ->searchable()
                    ->sortable(),
                Tables\Columns\TextColumn::make('academic_year')
                    ->label('السنة الدراسية')
                    ->sortable(),
                Tables\Columns\TextColumn::make('health_office')
                    ->label('مكتب الصحة')
                    ->toggleable(),
                Tables\Columns\TextColumn::make('grade.grade_name')
                    ->label('الصف')
                    ->sortable(),
                Tables\Columns\IconColumn::make('pdf_path')
                    ->label('PDF')
                    ->boolean()
                    ->getStateUsing(fn ($record) => !empty($record->pdf_path))
                    ->toggleable(),
                Tables\Columns\TextColumn::make('created_at')
                    ->label('تاريخ الإنشاء')
                    ->dateTime('Y-m-d')
                    ->sortable(),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('academic_year')
                    ->label('السنة الدراسية'),
            ])
            ->headerActions([
                Tables\Actions\CreateAction::make()->label('إضافة خطاب'),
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
            ->defaultSort('created_at', 'desc');
    }
}
