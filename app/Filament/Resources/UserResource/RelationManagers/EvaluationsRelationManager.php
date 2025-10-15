<?php

namespace App\Filament\Resources\UserResource\RelationManagers;

use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class EvaluationsRelationManager extends RelationManager
{
    protected static string $relationship = 'evaluations';
    
    protected static ?string $title = 'التقييمات النهائية';

    public function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Select::make('subject_id')
                    ->label('المادة')
                    ->relationship('subject', 'name')
                    ->required(),
                Forms\Components\TextInput::make('avg_weekly_score')
                    ->label('متوسط التقييم الأسبوعي')
                    ->numeric()
                    ->default(0),
                Forms\Components\TextInput::make('midterm_exam')
                    ->label('اختبار الشهر الأول')
                    ->numeric()
                    ->default(0),
                Forms\Components\TextInput::make('second_midterm_exam')
                    ->label('اختبار الشهر الثاني')
                    ->numeric()
                    ->default(0),
                Forms\Components\TextInput::make('final_exam')
                    ->label('الاختبار النهائي')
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
            ->recordTitleAttribute('subject.name')
            ->columns([
                Tables\Columns\TextColumn::make('subject.name')
                    ->label('المادة')
                    ->searchable()
                    ->sortable(),
                Tables\Columns\TextColumn::make('avg_weekly_score')
                    ->label('متوسط الأسبوعي')
                    ->numeric(2)
                    ->sortable(),
                Tables\Columns\TextColumn::make('avg_midterm_exams')
                    ->label('متوسط الشهري')
                    ->numeric(2)
                    ->sortable(),
                Tables\Columns\TextColumn::make('final_exam')
                    ->label('النهائي')
                    ->numeric(2)
                    ->sortable(),
                Tables\Columns\TextColumn::make('total_evaluation')
                    ->label('المجموع')
                    ->numeric(2)
                    ->sortable()
                    ->weight('bold'),
                Tables\Columns\BadgeColumn::make('result')
                    ->label('النتيجة')
                    ->colors([
                        'success' => 'ناجح',
                        'warning' => 'دور ثاني',
                        'danger' => 'راسب',
                        'gray' => 'لم يتم التقييم',
                    ])
                    ->getStateUsing(fn ($record) => $record->determineResult()),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('subject_id')
                    ->label('المادة')
                    ->relationship('subject', 'name'),
            ])
            ->headerActions([
                Tables\Actions\CreateAction::make()->label('إضافة تقييم'),
            ])
            ->actions([
                Tables\Actions\EditAction::make()->label('تعديل'),
                Tables\Actions\ViewAction::make()->label('عرض'),
                Tables\Actions\DeleteAction::make()->label('حذف'),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make()->label('حذف متعدد'),
                ]),
            ])
            ->defaultSort('subject.name', 'asc');
    }
}
