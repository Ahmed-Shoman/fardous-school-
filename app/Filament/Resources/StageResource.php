<?php

namespace App\Filament\Resources;

use App\Filament\Resources\StageResource\Pages;
use App\Models\Stage;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Infolists;
use Filament\Infolists\Infolist;
use Filament\Tables\Table;
use Filament\Infolists\Components\TextEntry;
use Filament\Infolists\Components\Section;

class StageResource extends Resource
{
    protected static ?string $model = Stage::class;

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';
    protected static ?string $navigationGroup = 'المدرسة';
    protected static ?string $modelLabel = 'مرحلة';
    protected static ?string $pluralModelLabel = 'المراحل';


     public static function getNavigationBadge(): ?string
    {
        return (string) static::getModel()::count();
    }

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\TextInput::make('stage_name')
                    ->label('اسم المرحلة')
                    ->required()
                    ->maxLength(100),

                Forms\Components\TextInput::make('responsible_agent')
                    ->label('اسم الوكيل المسئول عن المرحلة')
                    ->maxLength(255),
            ]);
    }

    public static function infolist(Infolist $infolist): Infolist
    {
        return $infolist->schema([
            Section::make('معلومات المرحلة')->schema([
                TextEntry::make('id')
                    ->label('المعرف')
                    ->badge()
                    ->color('primary'),
                TextEntry::make('stage_name')
                    ->label('اسم المرحلة')
                    ->size('lg')
                    ->weight('bold'),
                TextEntry::make('responsible_agent')
                    ->label('الوكيل المسئول')
                    ->placeholder('غير محدد')
                    ->icon('heroicon-o-user'),
            ])->columns(3),

            Section::make('معلومات النظام')->schema([
                TextEntry::make('created_at')
                    ->label('تاريخ الإنشاء')
                    ->dateTime('d/m/Y - h:i A'),
                TextEntry::make('updated_at')
                    ->label('تاريخ التحديث')
                    ->dateTime('d/m/Y - h:i A'),
            ])->columns(2)
            ->collapsible()
            ->collapsed(),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('id')
                    ->label('المعرف')
                    ->sortable(),

                Tables\Columns\TextColumn::make('stage_name')
                    ->label('اسم المرحلة')
                    ->searchable(),

                Tables\Columns\TextColumn::make('responsible_agent')
                    ->label('الوكيل المسئول')
                    ->searchable(),

                Tables\Columns\TextColumn::make('created_at')
                    ->label('تاريخ الإنشاء')
                    ->dateTime(),
            ])
            ->filters([

            ])
            ->actions([
                Tables\Actions\ViewAction::make(),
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
                        ->modalHeading('حذف جميع المراحل')
                        ->modalDescription('هل أنت متأكد من حذف جميع المراحل؟ هذا الإجراء لا يمكن التراجع عنه.')
                        ->modalSubmitActionLabel('نعم، احذف الكل')
                        ->modalCancelActionLabel('إلغاء')
                        ->action(function () {
                            Stage::query()->delete();
                            \Filament\Notifications\Notification::make()
                                ->title('تم حذف جميع المراحل بنجاح')
                                ->success()
                                ->send();
                        })
                        ->deselectRecordsAfterCompletion(),
                ]),
            ]);
    }

    public static function getRelations(): array
    {
        return [

        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListStages::route('/'),
            'view' => Pages\ViewStage::route('/{record}'),
            //'create' => Pages\CreateStage::route('/create'),
            //'edit' => Pages\EditStage::route('/{record}/edit'),
        ];
    }
}
