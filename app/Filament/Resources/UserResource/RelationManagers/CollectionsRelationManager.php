<?php

namespace App\Filament\Resources\UserResource\RelationManagers;

use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class CollectionsRelationManager extends RelationManager
{
    protected static string $relationship = 'collections';
    
    protected static ?string $title = 'المدفوعات';

    public function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Select::make('payment_status')
                    ->label('حالة السداد')
                    ->options([
                        'مدفوع' => 'مدفوع',
                        'غير مدفوع' => 'غير مدفوع',
                    ])
                    ->required()
                    ->default('مدفوع'),
                Forms\Components\TextInput::make('payment_number')
                    ->label('رقم إصدار السداد'),
                Forms\Components\DatePicker::make('payment_date')
                    ->label('تاريخ السداد')
                    ->default(now()),
                Forms\Components\TextInput::make('amount')
                    ->label('مبلغ السداد')
                    ->numeric()
                    ->prefix('ج.م')
                    ->required(),
                Forms\Components\Textarea::make('notes')
                    ->label('ملاحظات')
                    ->rows(3),
            ]);
    }

    public function table(Table $table): Table
    {
        return $table
            ->recordTitleAttribute('amount')
            ->columns([
                Tables\Columns\TextColumn::make('payment_status')
                    ->label('حالة السداد')
                    ->badge()
                    ->color(fn (string $state) => $state === 'مدفوع' ? 'success' : 'danger'),
                Tables\Columns\TextColumn::make('amount')
                    ->label('المبلغ')
                    ->money('EGP')
                    ->sortable(),
                Tables\Columns\TextColumn::make('payment_number')
                    ->label('رقم الإصدار')
                    ->searchable(),
                Tables\Columns\TextColumn::make('payment_date')
                    ->label('تاريخ السداد')
                    ->date('Y-m-d')
                    ->sortable(),
                Tables\Columns\TextColumn::make('notes')
                    ->label('ملاحظات')
                    ->limit(30)
                    ->toggleable(),
                Tables\Columns\TextColumn::make('created_at')
                    ->label('تاريخ التسجيل')
                    ->dateTime('Y-m-d')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('payment_status')
                    ->label('حالة السداد')
                    ->options([
                        'مدفوع' => 'مدفوع',
                        'غير مدفوع' => 'غير مدفوع',
                    ]),
            ])
            ->headerActions([
                Tables\Actions\CreateAction::make()->label('إضافة دفعة'),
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
            ->defaultSort('payment_date', 'desc');
    }
}
