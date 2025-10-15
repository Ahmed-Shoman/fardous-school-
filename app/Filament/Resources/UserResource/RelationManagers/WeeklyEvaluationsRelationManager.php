<?php

namespace App\Filament\Resources\UserResource\RelationManagers;

use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class WeeklyEvaluationsRelationManager extends RelationManager
{
    protected static string $relationship = 'weeklyEvaluations';
    
    protected static ?string $title = 'التقييمات الأسبوعية';

    public function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Select::make('subject_id')
                    ->label('المادة')
                    ->relationship('subject', 'name')
                    ->required(),
                Forms\Components\TextInput::make('week_number')
                    ->label('رقم الأسبوع')
                    ->numeric()
                    ->required(),
                Forms\Components\DatePicker::make('week_start')
                    ->label('بداية الأسبوع'),
                Forms\Components\TextInput::make('homework_score')
                    ->label('الواجب المنزلي')
                    ->numeric()
                    ->default(0),
                Forms\Components\TextInput::make('activity_score')
                    ->label('النشاط')
                    ->numeric()
                    ->default(0),
                Forms\Components\TextInput::make('class_participation')
                    ->label('المشاركة الصفية')
                    ->numeric()
                    ->default(0),
                Forms\Components\TextInput::make('performance_task')
                    ->label('مهمة الأداء')
                    ->numeric()
                    ->default(0),
                Forms\Components\TextInput::make('weekly_test')
                    ->label('الاختبار الأسبوعي')
                    ->numeric()
                    ->default(0),
                Forms\Components\Textarea::make('remarks')
                    ->label('ملاحظات')
                    ->rows(2),
            ]);
    }

    public function table(Table $table): Table
    {
        return $table
            ->recordTitleAttribute('week_number')
            ->columns([
                Tables\Columns\TextColumn::make('subject.name')
                    ->label('المادة')
                    ->searchable()
                    ->sortable(),
                Tables\Columns\TextColumn::make('week_number')
                    ->label('الأسبوع')
                    ->badge()
                    ->color('primary')
                    ->sortable(),
                Tables\Columns\TextColumn::make('week_start')
                    ->label('التاريخ')
                    ->date('Y-m-d')
                    ->sortable(),
                Tables\Columns\TextColumn::make('homework_score')
                    ->label('الواجب')
                    ->numeric(1),
                Tables\Columns\TextColumn::make('activity_score')
                    ->label('النشاط')
                    ->numeric(1),
                Tables\Columns\TextColumn::make('class_participation')
                    ->label('المشاركة')
                    ->numeric(1),
                Tables\Columns\TextColumn::make('weekly_test')
                    ->label('الاختبار')
                    ->numeric(1),
                Tables\Columns\TextColumn::make('weekly_total')
                    ->label('المجموع')
                    ->numeric(2)
                    ->weight('bold')
                    ->sortable(),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('subject_id')
                    ->label('المادة')
                    ->relationship('subject', 'name'),
                Tables\Filters\SelectFilter::make('week_number')
                    ->label('رقم الأسبوع')
                    ->options(array_combine(range(1, 20), range(1, 20))),
            ])
            ->headerActions([
                Tables\Actions\CreateAction::make()->label('إضافة تقييم أسبوعي'),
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
            ->defaultSort('week_number', 'desc');
    }
}
