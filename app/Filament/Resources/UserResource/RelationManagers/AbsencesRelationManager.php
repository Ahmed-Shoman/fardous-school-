<?php

namespace App\Filament\Resources\UserResource\RelationManagers;

use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class AbsencesRelationManager extends RelationManager
{
    protected static string $relationship = 'absences';
    
    protected static ?string $title = 'الغياب';

    public function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Select::make('daily_absence_id')
                    ->label('الحصة')
                    ->relationship('dailyAbsence', 'id')
                    ->getOptionLabelFromRecordUsing(fn ($record) => 
                        $record->date->format('Y-m-d') . ' - ' . 
                        $record->subject?->name . ' - ' . 
                        $record->teacher?->name
                    )
                    ->searchable()
                    ->preload()
                    ->required(),
                Forms\Components\Select::make('status')
                    ->label('الحالة')
                    ->options([
                        'present' => 'حاضر',
                        'absent' => 'غائب',
                        'late' => 'متأخر',
                        'excused' => 'استئذان',
                        'sick' => 'مريض',
                    ])
                    ->required()
                    ->default('present'),
                Forms\Components\Textarea::make('notes')
                    ->label('ملاحظات')
                    ->rows(3)
                    ->columnSpanFull(),
            ]);
    }

    public function table(Table $table): Table
    {
        return $table
            ->recordTitleAttribute('id')
            ->columns([
                Tables\Columns\TextColumn::make('dailyAbsence.date')
                    ->label('التاريخ')
                    ->date('Y-m-d')
                    ->sortable(),
                Tables\Columns\TextColumn::make('dailyAbsence.subject.name')
                    ->label('المادة')
                    ->toggleable(),
                Tables\Columns\TextColumn::make('dailyAbsence.teacher.name')
                    ->label('المدرس')
                    ->toggleable(),
                Tables\Columns\BadgeColumn::make('status')
                    ->label('الحالة')
                    ->colors([
                        'danger' => 'absent',
                        'success' => 'present',
                        'warning' => 'late',
                        'info' => 'excused',
                        'primary' => 'sick',
                    ])
                    ->formatStateUsing(fn (string $state): string => match ($state) {
                        'present' => 'حاضر',
                        'absent' => 'غائب',
                        'late' => 'متأخر',
                        'excused' => 'استئذان',
                        'sick' => 'مريض',
                        default => $state,
                    }),
                Tables\Columns\TextColumn::make('notes')
                    ->label('ملاحظات')
                    ->limit(50)
                    ->toggleable(),
                Tables\Columns\TextColumn::make('created_at')
                    ->label('تاريخ التسجيل')
                    ->dateTime('Y-m-d')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('status')
                    ->label('الحالة')
                    ->options([
                        'present' => 'حاضر',
                        'absent' => 'غائب',
                        'late' => 'متأخر',
                        'excused' => 'استئذان',
                        'sick' => 'مريض',
                    ]),
            ])
            ->headerActions([
                Tables\Actions\CreateAction::make()->label('تسجيل غياب'),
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
            ->defaultSort('dailyAbsence.date', 'desc');
    }
}
