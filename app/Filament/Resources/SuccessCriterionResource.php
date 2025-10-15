<?php

namespace App\Filament\Resources;

use App\Filament\Resources\SuccessCriterionResource\Pages;
use App\Models\SuccessCriterion;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class SuccessCriterionResource extends Resource
{
    protected static ?string $model = SuccessCriterion::class;

    protected static ?string $navigationIcon = 'heroicon-o-check-badge';
    protected static ?string $navigationLabel = 'إعدادات النجاح';
    protected static ?string $pluralModelLabel = 'إعدادات النجاح';
    protected static ?string $modelLabel = 'إعداد النجاح';
    protected static ?string $navigationGroup = 'الإعدادات الأكاديمية';
    protected static ?string $slug = 'success-criteria';

    public static function getNavigationBadge(): ?string
    {
        return (string) static::getModel()::count();
    }

    public static function form(Form $form): Form
    {
        return $form->schema([
            Forms\Components\Section::make('إعدادات النجاح')
                ->description('قم بتحديد المرحلة والمادة ودرجة النجاح المطلوبة.')
                ->schema([
                    Forms\Components\Select::make('stage_id')
                        ->label('المرحلة الدراسية')
                        ->relationship('stage', 'stage_name')
                        ->required()
                        ->searchable()
                        ->preload(),

                    Forms\Components\Select::make('subject_id')
                        ->label('المادة')
                        ->relationship('subject', 'name')
                        ->required()
                        ->searchable()
                        ->preload(),

                    Forms\Components\TextInput::make('passing_mark')
                        ->label('درجة النجاح')
                        ->numeric()
                        ->required()
                        ->minValue(0)
                        ->maxValue(100)
                        ->default(50)
                        ->suffix('/ 100')
                        ->helperText('الدرجة المطلوبة للنجاح في هذه المادة'),
                ])
                ->columns(3),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('stage.stage_name')
                    ->label('المرحلة')
                    ->sortable()
                    ->badge()
                    ->color('warning'),

                Tables\Columns\TextColumn::make('subject.name')
                    ->label('المادة')
                    ->sortable()
                    ->badge()
                    ->color('info'),

                Tables\Columns\TextColumn::make('passing_mark')
                    ->label('درجة النجاح')
                    ->sortable()
                    ->badge()
                    ->suffix(' / 100')
                    ->color(fn($state) => $state >= 50 ? 'success' : 'danger')
                    ->weight('bold'),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('stage_id')
                    ->label('تصفية حسب المرحلة')
                    ->relationship('stage', 'stage_name'),

                Tables\Filters\SelectFilter::make('subject_id')
                    ->label('تصفية حسب المادة')
                    ->relationship('subject', 'name'),
            ])
            ->actions([
                Tables\Actions\ViewAction::make(),
                Tables\Actions\EditAction::make()->label('تعديل'),
                Tables\Actions\DeleteAction::make()->label('حذف'),
            ])
            ->bulkActions([
                Tables\Actions\DeleteBulkAction::make()->label('حذف المحدد'),
            ])
            ->emptyStateHeading('لا توجد إعدادات نجاح بعد')
            ->emptyStateDescription('ابدأ بإضافة إعداد نجاح جديد من الزر أدناه.')
            ->emptyStateActions([
                Tables\Actions\CreateAction::make()->label('إضافة إعداد نجاح جديد'),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index'  => Pages\ListSuccessCriteria::route('/'),
            // 'create' => Pages\CreateSuccessCriterion::route('/create'),
            // 'edit'   => Pages\EditSuccessCriterion::route('/{record}/edit'),
        ];
    }
}
