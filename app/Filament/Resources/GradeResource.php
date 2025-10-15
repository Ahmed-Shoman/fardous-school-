<?php

namespace App\Filament\Resources;

use App\Filament\Resources\GradeResource\Pages;
use App\Models\Grade;
use App\Models\Stage;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Infolists;
use Filament\Infolists\Infolist;
use Filament\Tables\Table;
use Filament\Tables\Enums\FiltersLayout;

class GradeResource extends Resource
{
    protected static ?string $model = Grade::class;

    protected static ?string $navigationIcon = 'heroicon-o-academic-cap';
    protected static ?string $navigationGroup = 'المدرسة';
    protected static ?string $modelLabel = 'صف';
    protected static ?string $pluralModelLabel = 'الصفوف';

    public static function getNavigationBadge(): ?string
    {
        return (string) static::getModel()::count();
    }

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Select::make('stage_id')
                    ->label('المرحلة')
                    ->options(Stage::query()->pluck('stage_name', 'id'))
                    ->searchable()
                    ->required(),

                Forms\Components\TextInput::make('grade_name')
                    ->label('اسم الصف')
                    ->required()
                    ->maxLength(100),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('id')
                    ->label('ID')
                    ->sortable(),

                Tables\Columns\TextColumn::make('stage.stage_name')
                    ->label('المرحلة')
                    ->sortable()
                    ->searchable(),

                Tables\Columns\TextColumn::make('grade_name')
                    ->label('اسم الصف')
                    ->searchable(),

                Tables\Columns\TextColumn::make('created_at')
                    ->label('تاريخ الإنشاء')
                    ->dateTime(),
            ])
            ->filters(
                [

                    Tables\Filters\SelectFilter::make('stage_id')
                        ->label('المرحلة')
                        ->relationship('stage', 'stage_name'),

                    Tables\Filters\Filter::make('grade_name')
                        ->label('اسم الصف')
                        ->form([
                            Forms\Components\TextInput::make('q')->label('بحث بالاسم'),
                        ])
                        ->query(function ($query, array $data) {
                            $q = $data['q'] ?? null;
                            return $query->when($q, fn ($qq) => $qq->where('grade_name', 'like', "%{$q}%"));
                        }),
                ],

            )
            ->filtersFormColumns(2)
            ->actions([
                Tables\Actions\ViewAction::make()->label('عرض'),
                Tables\Actions\EditAction::make()->label('تعديل'),
                Tables\Actions\DeleteAction::make()->label('حذف'),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make()->label('حذف المحدد'),
                    
                    Tables\Actions\BulkAction::make('deleteAll')
                        ->label('حذف الكل')
                        ->icon('heroicon-o-trash')
                        ->color('danger')
                        ->requiresConfirmation()
                        ->modalHeading('حذف جميع الصفوف')
                        ->modalDescription('هل أنت متأكد من حذف جميع الصفوف؟ هذا الإجراء لا يمكن التراجع عنه.')
                        ->modalSubmitActionLabel('نعم، احذف الكل')
                        ->modalCancelActionLabel('إلغاء')
                        ->action(function () {
                            \App\Models\Grade::query()->delete();
                            \Filament\Notifications\Notification::make()
                                ->title('تم حذف جميع الصفوف بنجاح')
                                ->success()
                                ->send();
                        })
                        ->deselectRecordsAfterCompletion(),
                ]),
            ]);
    }

    public static function infolist(Infolist $infolist): Infolist
    {
        return $infolist
            ->schema([
                Infolists\Components\Section::make('معلومات الصف')
                    ->schema([
                        Infolists\Components\TextEntry::make('stage.stage_name')
                            ->label('المرحلة'),
                        Infolists\Components\TextEntry::make('grade_name')
                            ->label('اسم الصف'),
                        Infolists\Components\TextEntry::make('created_at')
                            ->label('تاريخ الإنشاء')
                            ->dateTime(),
                    ])->columns(2),
            ]);
    }

    public static function getRelations(): array
    {
        return [];
    }

    public static function getPages(): array
    {
        return [
            'index'  => Pages\ListGrades::route('/'),
            'view'   => Pages\ViewGrade::route('/{record}'),
            // 'create' => Pages\CreateGrade::route('/create'),
            // 'edit'   => Pages\EditGrade::route('/{record}/edit'),
        ];
    }
}