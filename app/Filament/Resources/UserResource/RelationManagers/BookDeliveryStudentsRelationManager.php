<?php

namespace App\Filament\Resources\UserResource\RelationManagers;

use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class BookDeliveryStudentsRelationManager extends RelationManager
{
    protected static string $relationship = 'bookDeliveryStudents';
    
    protected static ?string $title = 'استلام الكتب';

    public function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Select::make('book_delivery_id')
                    ->label('دفعة التسليم')
                    ->relationship('bookDelivery', 'id')
                    ->getOptionLabelFromRecordUsing(fn ($record) => "دفعة {$record->grade->grade_name} - {$record->classroom->name}")
                    ->required(),
                Forms\Components\Repeater::make('books')
                    ->label('الكتب')
                    ->schema([
                        Forms\Components\TextInput::make('name')
                            ->label('اسم الكتاب')
                            ->required(),
                        Forms\Components\Toggle::make('received')
                            ->label('تم الاستلام')
                            ->default(false),
                    ])
                    ->columns(2)
                    ->defaultItems(1),
                Forms\Components\FileUpload::make('signature')
                    ->label('التوقيع')
                    ->image()
                    ->directory('signatures'),
            ]);
    }

    public function table(Table $table): Table
    {
        return $table
            ->recordTitleAttribute('id')
            ->columns([
                Tables\Columns\TextColumn::make('bookDelivery.grade.grade_name')
                    ->label('الصف')
                    ->sortable(),
                Tables\Columns\TextColumn::make('bookDelivery.classroom.name')
                    ->label('الفصل')
                    ->sortable(),
                Tables\Columns\TextColumn::make('books')
                    ->label('عدد الكتب')
                    ->getStateUsing(fn ($record) => is_array($record->books) ? count($record->books) : 0),
                Tables\Columns\TextColumn::make('books')
                    ->label('الكتب المستلمة')
                    ->getStateUsing(function ($record) {
                        if (!is_array($record->books)) return 0;
                        return collect($record->books)->where('received', true)->count();
                    })
                    ->color('success'),
                Tables\Columns\IconColumn::make('signature')
                    ->label('التوقيع')
                    ->boolean()
                    ->getStateUsing(fn ($record) => !empty($record->signature)),
                Tables\Columns\TextColumn::make('created_at')
                    ->label('تاريخ التسجيل')
                    ->dateTime('Y-m-d')
                    ->sortable(),
            ])
            ->filters([
                //
            ])
            ->headerActions([
                Tables\Actions\CreateAction::make()->label('إضافة استلام كتب'),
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
            ->defaultSort('created_at', 'desc');
    }
}
