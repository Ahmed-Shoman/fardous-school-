<?php

namespace App\Filament\Resources\UserResource\RelationManagers;

use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class StudentCardsRelationManager extends RelationManager
{
    protected static string $relationship = 'studentCards';
    
    protected static ?string $title = 'كارنيهات الطالب';
    
    protected static ?string $modelLabel = 'كارنيه';

    public function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\FileUpload::make('student_photo')
                    ->label('صورة الطالب')
                    ->image()
                    ->imageEditor()
                    ->directory('student-photos')
                    ->maxSize(1024)
                    ->imageResizeMode('cover')
                    ->imageCropAspectRatio('1:1')
                    ->imageResizeTargetWidth('600')
                    ->imageResizeTargetHeight('600')
                    ->required(),
                
                Forms\Components\TextInput::make('academic_year')
                    ->label('العام الدراسي')
                    ->default(fn() => now()->format('Y') . '/' . now()->addYear()->format('Y'))
                    ->required(),
                
                Forms\Components\TextInput::make('school_motto')
                    ->label('شعار المدرسة')
                    ->default('العلم أساس التقدم'),
            ]);
    }

    public function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\ImageColumn::make('student_photo')
                    ->label('الصورة')
                    ->circular(),
                
                Tables\Columns\TextColumn::make('grade.grade_name')
                    ->label('الصف')
                    ->sortable(),
                
                Tables\Columns\TextColumn::make('classroom.name')
                    ->label('الفصل')
                    ->sortable(),
                
                Tables\Columns\TextColumn::make('academic_year')
                    ->label('العام الدراسي')
                    ->sortable(),
                
                Tables\Columns\TextColumn::make('created_at')
                    ->label('تاريخ الإنشاء')
                    ->dateTime('d/m/Y')
                    ->sortable(),
            ])
            ->filters([
                //
            ])
            ->headerActions([
                Tables\Actions\CreateAction::make()->label('إضافة كارنيه'),
            ])
            ->actions([
                Tables\Actions\ViewAction::make()->label('عرض'),
                Tables\Actions\EditAction::make()->label('تعديل'),
                Tables\Actions\DeleteAction::make()->label('حذف'),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make()->label('حذف المحدد'),
                ]),
            ])
            ->emptyStateHeading('لا توجد كارنيهات')
            ->emptyStateDescription('قم بإضافة كارنيه للطالب')
            ->emptyStateIcon('heroicon-o-identification');
    }
}
