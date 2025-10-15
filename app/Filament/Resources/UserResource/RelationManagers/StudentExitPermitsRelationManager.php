<?php

namespace App\Filament\Resources\UserResource\RelationManagers;

use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class StudentExitPermitsRelationManager extends RelationManager
{
    protected static string $relationship = 'studentExitPermits';
    
    protected static ?string $title = 'تصاريح الخروج';

    public function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\DatePicker::make('exit_date')
                    ->label('تاريخ الخروج')
                    ->required()
                    ->default(now()),
                Forms\Components\Textarea::make('reason')
                    ->label('سبب الخروج')
                    ->required()
                    ->rows(3),
                Forms\Components\TextInput::make('academic_year')
                    ->label('السنة الدراسية')
                    ->default(date('Y')),
                Forms\Components\Toggle::make('parent_signature')
                    ->label('توقيع ولي الأمر')
                    ->default(false),
            ]);
    }

    public function table(Table $table): Table
    {
        return $table
            ->recordTitleAttribute('exit_date')
            ->columns([
                Tables\Columns\TextColumn::make('exit_date')
                    ->label('تاريخ الخروج')
                    ->date('Y-m-d')
                    ->sortable(),
                Tables\Columns\TextColumn::make('reason')
                    ->label('السبب')
                    ->limit(50)
                    ->wrap(),
                Tables\Columns\IconColumn::make('parent_signature')
                    ->label('توقيع ولي الأمر')
                    ->boolean(),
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
                Tables\Filters\TernaryFilter::make('parent_signature')
                    ->label('توقيع ولي الأمر')
                    ->placeholder('الكل')
                    ->trueLabel('موقع')
                    ->falseLabel('غير موقع'),
            ])
            ->headerActions([
                Tables\Actions\CreateAction::make()->label('إضافة تصريح'),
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
            ->defaultSort('exit_date', 'desc');
    }
}
