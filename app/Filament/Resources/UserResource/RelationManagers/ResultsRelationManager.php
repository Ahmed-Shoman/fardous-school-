<?php

namespace App\Filament\Resources\UserResource\RelationManagers;

use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class ResultsRelationManager extends RelationManager
{
    protected static string $relationship = 'results';
    
    protected static ?string $title = 'النتائج';

    public function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Select::make('subject_id')
                    ->label('المادة')
                    ->relationship('subject', 'name')
                    ->required(),
                Forms\Components\TextInput::make('score')
                    ->label('الدرجة')
                    ->numeric()
                    ->required()
                    ->minValue(0)
                    ->maxValue(100),
                Forms\Components\TextInput::make('max_score')
                    ->label('الدرجة النهائية')
                    ->numeric()
                    ->default(100),
                Forms\Components\Select::make('semester')
                    ->label('الفصل الدراسي')
                    ->options([
                        'first' => 'الأول',
                        'second' => 'الثاني',
                    ])
                    ->required(),
                Forms\Components\TextInput::make('academic_year')
                    ->label('السنة الدراسية')
                    ->default(date('Y')),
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
                Tables\Columns\TextColumn::make('score')
                    ->label('الدرجة')
                    ->sortable(),
                Tables\Columns\TextColumn::make('max_score')
                    ->label('من')
                    ->sortable(),
                Tables\Columns\TextColumn::make('percentage')
                    ->label('النسبة المئوية')
                    ->getStateUsing(fn ($record) => $record->max_score > 0 ? round(($record->score / $record->max_score) * 100, 2) . '%' : '-'),
                Tables\Columns\BadgeColumn::make('semester')
                    ->label('الفصل')
                    ->colors([
                        'primary' => 'first',
                        'success' => 'second',
                    ])
                    ->formatStateUsing(fn (string $state): string => match ($state) {
                        'first' => 'الأول',
                        'second' => 'الثاني',
                        default => $state,
                    }),
                Tables\Columns\TextColumn::make('academic_year')
                    ->label('السنة')
                    ->sortable(),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('semester')
                    ->label('الفصل الدراسي')
                    ->options([
                        'first' => 'الأول',
                        'second' => 'الثاني',
                    ]),
                Tables\Filters\SelectFilter::make('academic_year')
                    ->label('السنة الدراسية'),
            ])
            ->headerActions([
                Tables\Actions\CreateAction::make()->label('إضافة نتيجة'),
            ])
            ->actions([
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
