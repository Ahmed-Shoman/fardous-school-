<?php

namespace App\Filament\Resources;

use App\Filament\Resources\AchievementResource\Pages;
use App\Models\Achievement;
use App\Exports\AchievementExport;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Infolists;
use Filament\Infolists\Infolist;
use Filament\Tables\Table;
use Filament\Tables\Actions\Action;
use Illuminate\Database\Eloquent\Builder;
use Filament\Tables\Enums\FiltersLayout;
use Filament\Tables\Filters\Filter;
use Filament\Tables\Filters\TernaryFilter;
use Filament\Forms\Components\TextInput;
use Maatwebsite\Excel\Facades\Excel;
use Filament\Infolists\Components\TextEntry;
use Filament\Infolists\Components\Section;
use Filament\Infolists\Components\ImageEntry;
use Filament\Forms\Components\RichEditor;


class AchievementResource extends Resource
{
    protected static ?string $model = Achievement::class;

    protected static ?string $navigationIcon = 'heroicon-o-trophy';
    protected static ?string $pluralModelLabel = 'انجازات مدرستنا';
    protected static ?string $navigationGroup = 'المحتوى';


    public static function getNavigationBadge(): ?string
    {
        return (string) static::getModel()::count();
    }

    public static function form(Form $form): Form
    {
        return $form->schema([
            Forms\Components\Section::make('البيانات الأساسية')
                ->schema([
                    TextInput::make('title')
                        ->label('عنوان الإنجاز')
                        ->required()
                        ->maxLength(255),

                    Forms\Components\Hidden::make('slug'),

                    Forms\Components\RichEditor::make('description')
                        ->label('الوصف')
                        ->toolbarButtons([
                            'bold',
                            'italic',
                            'underline',
                            'strike',
                            'bulletList',
                            'orderedList',
                            'link',
                            'blockquote',
                            'codeBlock',
                        ])
                        ->columnSpanFull(),
                ])
                ->collapsed(false),

            Forms\Components\Section::make('المرفقات')
                ->schema([
                    Forms\Components\FileUpload::make('image')
                        ->label('صورة الإنجاز')
                        ->image()
                        ->directory('achievements/images')
                        ->preserveFilenames()
                        ->maxSize(2048),
                ]),
        ]);
    }

    public static function infolist(Infolist $infolist): Infolist
    {
        return $infolist->schema([
            Section::make('بيانات الإنجاز')->schema([
                TextEntry::make('title')
                    ->label('عنوان الإنجاز')
                    ->size('lg')
                    ->weight('bold')
                    ->icon('heroicon-o-trophy'),
                TextEntry::make('slug')
                    ->label('Slug')
                    ->copyable()
                    ->badge()
                    ->color('gray'),
            ])->columns(2),

            Section::make('الوصف')->schema([
                TextEntry::make('description')
                    ->label('الوصف')
                    ->placeholder('لا يوجد وصف')
                    ->columnSpanFull(),
            ])->collapsible(),

            Section::make('الصورة')->schema([
                ImageEntry::make('image')
                    ->label('صورة الإنجاز')
                    ->defaultImageUrl(asset('images/placeholder.png'))
                    ->columnSpanFull(),
            ])->collapsible(),

            Section::make('معلومات النظام')->schema([
                TextEntry::make('created_at')
                    ->label('تاريخ الإضافة')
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
                Tables\Columns\ImageColumn::make('image')
                    ->label('الصورة')
                    ->circular(),

                Tables\Columns\TextColumn::make('title')
                    ->label('العنوان')
                    ->searchable()
                    ->sortable(),

                Tables\Columns\TextColumn::make('slug')
                    ->label('Slug')
                    ->toggleable(isToggledHiddenByDefault: true)
                    ->copyable(),

                Tables\Columns\TextColumn::make('description')
                    ->label('الوصف')
                    ->limit(50),

                Tables\Columns\TextColumn::make('created_at')
                    ->label('تاريخ الإضافة')
                    ->dateTime('d/m/Y H:i')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->defaultSort('id', 'desc')

            ->filters([
                Filter::make('title_contains')
                    ->label('بحث بالعنوان')
                    ->form([
                        TextInput::make('title')->placeholder('اكتب كلمة من العنوان'),
                    ])
                    ->query(function (Builder $query, array $data) {
                        return $query->when(
                            filled($data['title'] ?? null),
                            fn (Builder $q) => $q->where('title', 'like', '%' . $data['title'] . '%')
                        );
                    })
                    ->indicateUsing(function (array $data): ?string {
                        return filled($data['title'] ?? null)
                            ? 'العنوان يحتوي: "' . $data['title'] . '"' : null;
                    }),

                TernaryFilter::make('has_image')
                    ->label('حالة الصورة')
                    ->trueLabel('مع صورة')
                    ->falseLabel('بدون صورة')
                    ->queries(
                        true: fn (Builder $q) => $q->whereNotNull('image'),
                        false: fn (Builder $q) => $q->whereNull('image'),
                        blank: fn (Builder $q) => $q
                    )
                    ->indicateUsing(fn ($state) => match ($state) {
                        true  => 'الصورة: موجودة',
                        false => 'الصورة: غير موجودة',
                        default => null,
                    }),
            ], layout: FiltersLayout::AboveContent)
            ->filtersFormColumns(2)
            ->persistFiltersInSession()
            ->headerActions([
                Action::make('export')
                    ->label('تصدير إلى Excel')
                    ->icon('heroicon-o-arrow-down-tray')
                    ->color('success')
                    ->action(function () {
                        return Excel::download(new AchievementExport, 'achievements-' . date('Y-m-d') . '.xlsx');
                    }),
            ])
            ->actions([
                Tables\Actions\ViewAction::make(),
                Tables\Actions\EditAction::make()->label('تعديل'),
                Tables\Actions\DeleteAction::make()->label('حذف'),
            ]);
    }

    public static function getRelations(): array
    {
        return [];
    }

    public static function getPages(): array
    {
        return [
            'index'  => Pages\ListAchievements::route('/'),
            'view'   => Pages\ViewAchievement::route('/{record}'),
           // 'create' => Pages\CreateAchievement::route('/create'),
           // 'edit'   => Pages\EditAchievement::route('/{record}/edit'),
        ];
    }
}