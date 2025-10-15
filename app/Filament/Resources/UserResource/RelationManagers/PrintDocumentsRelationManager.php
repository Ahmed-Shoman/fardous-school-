<?php

namespace App\Filament\Resources\UserResource\RelationManagers;

use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class PrintDocumentsRelationManager extends RelationManager
{
    protected static string $relationship = 'printDocuments';
    
    protected static ?string $title = 'أوراق الطباعة';

    public function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Select::make('document_type')
                    ->label('نوع المستند')
                    ->options([
                        'شهادة قيد' => 'شهادة قيد',
                        'شهادة نجاح' => 'شهادة نجاح',
                        'إثبات قيد' => 'إثبات قيد',
                        'كشف درجات' => 'كشف درجات',
                        'شهادة سلوك' => 'شهادة سلوك',
                    ])
                    ->required(),
                Forms\Components\DatePicker::make('print_date')
                    ->label('تاريخ الطباعة')
                    ->default(now()),
                Forms\Components\TextInput::make('document_number')
                    ->label('رقم المستند'),
                Forms\Components\Textarea::make('notes')
                    ->label('ملاحظات')
                    ->rows(2),
            ]);
    }

    public function table(Table $table): Table
    {
        return $table
            ->recordTitleAttribute('document_type')
            ->columns([
                Tables\Columns\TextColumn::make('document_type')
                    ->label('نوع المستند')
                    ->searchable()
                    ->sortable(),
                Tables\Columns\TextColumn::make('document_number')
                    ->label('رقم المستند')
                    ->searchable(),
                Tables\Columns\TextColumn::make('print_date')
                    ->label('تاريخ الطباعة')
                    ->date('Y-m-d')
                    ->sortable(),
                Tables\Columns\TextColumn::make('created_at')
                    ->label('تاريخ الإنشاء')
                    ->dateTime('Y-m-d H:i')
                    ->sortable(),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('document_type')
                    ->label('نوع المستند')
                    ->options([
                        'شهادة قيد' => 'شهادة قيد',
                        'شهادة نجاح' => 'شهادة نجاح',
                        'إثبات قيد' => 'إثبات قيد',
                        'كشف درجات' => 'كشف درجات',
                        'شهادة سلوك' => 'شهادة سلوك',
                    ]),
            ])
            ->headerActions([
                Tables\Actions\CreateAction::make()->label('إضافة مستند'),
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
            ->defaultSort('print_date', 'desc');
    }
}
