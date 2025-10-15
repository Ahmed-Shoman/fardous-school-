<?php

namespace App\Filament\Resources\UserResource\RelationManagers;

use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use App\Models\Timetable;

class TimetablesRelationManager extends RelationManager
{
    protected static string $relationship = 'timetables';
    
    protected static ?string $title = 'الجدول الدراسي';

    public function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Placeholder::make('info')
                    ->label('معلومة')
                    ->content('الجدول الدراسي يتم إدارته من صفحة الجداول الدراسية حسب الصف والفصل'),
            ]);
    }

    public function table(Table $table): Table
    {
        return $table
            ->modifyQueryUsing(function (Builder $query) {
                $owner = $this->getOwnerRecord();
                
                // عرض الجداول الدراسية الخاصة بصف وفصل الطالب
                return $query->where('grade_id', $owner->grade_id)
                            ->where('classroom_id', $owner->classroom_id);
            })
            ->columns([
                Tables\Columns\TextColumn::make('grade.grade_name')
                    ->label('الصف')
                    ->sortable(),
                Tables\Columns\TextColumn::make('classroom.name')
                    ->label('الفصل')
                    ->sortable(),
                Tables\Columns\TextColumn::make('days_count')
                    ->label('عدد الأيام')
                    ->getStateUsing(fn ($record) => $record->days()->count()),
                Tables\Columns\TextColumn::make('created_at')
                    ->label('تاريخ الإنشاء')
                    ->dateTime('Y-m-d')
                    ->sortable(),
            ])
            ->filters([
                //
            ])
            ->headerActions([
                // لا يوجد إضافة - يتم من صفحة الجداول
            ])
            ->actions([
                Tables\Actions\ViewAction::make()
                    ->label('عرض')
                    ->url(fn ($record) => route('filament.admin.resources.timetables.view', $record)),
            ])
            ->bulkActions([
                //
            ])
            ->emptyStateHeading('لا يوجد جدول دراسي')
            ->emptyStateDescription('لم يتم إنشاء جدول دراسي لهذا الصف والفصل بعد');
    }
    
    protected function getTableQuery(): Builder
    {
        $owner = $this->getOwnerRecord();
        
        return Timetable::query()
            ->where('grade_id', $owner->grade_id)
            ->where('classroom_id', $owner->classroom_id);
    }
}
