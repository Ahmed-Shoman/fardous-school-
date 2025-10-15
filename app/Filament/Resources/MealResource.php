<?php

namespace App\Filament\Resources;

use App\Filament\Resources\MealResource\Pages;
use App\Models\Meal;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Forms\Components\Section;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\DatePicker;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Tables\Columns\TextColumn;
use Filament\Infolists\Infolist;
use Filament\Infolists\Components\TextEntry;
use Filament\Infolists\Components\Section as InfoSection;
use Filament\Tables\Enums\FiltersLayout;
use Filament\Tables\Filters\Filter;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Filters\TernaryFilter;

class MealResource extends Resource
{
    protected static ?string $model = Meal::class;

    protected static ?string $navigationIcon = 'heroicon-o-clipboard-document-check';
    protected static ?string $navigationLabel = 'الوجبات الغذائية';
    protected static ?string $pluralLabel = 'الوجبات الغذائية';
    protected static ?string $modelLabel = 'وجبة غذائية';
    protected static ?string $navigationGroup = 'إدارة الطلاب';

    public static function getNavigationBadge(): ?string
    {
        return (string) static::getModel()::count();
    }

    public static function form(Form $form): Form
    {
        return $form->schema([
            Section::make('البيانات الأساسية')->schema([
                TextInput::make('day')->label('اليوم')->required(),
                DatePicker::make('date')->label('التاريخ')->required(),
            ])->columns(2),

            Section::make('الحضور والغياب')->schema([
                TextInput::make('enrolled')->label('المقيد')->numeric()->default(0)->reactive(),
                TextInput::make('absent')->label('الغائب')->numeric()->default(0)->reactive()
                    ->afterStateUpdated(function ($state, callable $set, callable $get) {
                        $set('present', max(0, (int) $get('enrolled') - (int) $state));
                    }),
                TextInput::make('present')->label('الحاضر')->numeric()->default(0)->disabled()->dehydrated(true),
            ])->columns(3),

            Section::make('وجبة 1')->schema([
                TextInput::make('meal1_in')->label('الوارد')->numeric()->default(0)->reactive()
                    ->afterStateUpdated(function ($state, callable $set, callable $get) {
                        $total = (int) $get('present') * (int) $get('meal1_per_student');
                        $set('meal1_total', $total);
                        $set('meal1_carried', max(0, (int) $state - $total));
                    }),
                TextInput::make('meal1_per_student')->label('للطالب الواحد')->numeric()->default(0)->reactive()
                    ->afterStateUpdated(function ($state, callable $set, callable $get) {
                        $total = (int) $get('present') * (int) $state;
                        $set('meal1_total', $total);
                        $set('meal1_carried', max(0, (int) $get('meal1_in') - $total));
                    }),
                TextInput::make('meal1_total')->label('جملة المنصرف')->numeric()->default(0)->disabled()->dehydrated(false),
                TextInput::make('meal1_carried')->label('المرحل')->numeric()->default(0)->disabled()->dehydrated(false),
            ])->columns(4),

            Section::make('وجبة 2')->schema([
                TextInput::make('meal2_in')->label('الوارد')->numeric()->default(0)->reactive()
                    ->afterStateUpdated(function ($state, callable $set, callable $get) {
                        $total = (int) $get('present') * (int) $get('meal2_per_student');
                        $set('meal2_total', $total);
                        $set('meal2_carried', max(0, (int) $state - $total));
                    }),
                TextInput::make('meal2_per_student')->label('للطالب الواحد')->numeric()->default(0)->reactive()
                    ->afterStateUpdated(function ($state, callable $set, callable $get) {
                        $total = (int) $get('present') * (int) $state;
                        $set('meal2_total', $total);
                        $set('meal2_carried', max(0, (int) $get('meal2_in') - $total));
                    }),
                TextInput::make('meal2_total')->label('جملة المنصرف')->numeric()->default(0)->disabled()->dehydrated(false),
                TextInput::make('meal2_carried')->label('المرحل')->numeric()->default(0)->disabled()->dehydrated(false),
            ])->columns(4),

            Section::make('ملاحظات')->schema([
                Textarea::make('notes')->label('ملاحظات إضافية')->columnSpanFull(),
            ]),
        ]);
    }

    public static function infolist(Infolist $infolist): Infolist
    {
        return $infolist->schema([
            InfoSection::make('البيانات الأساسية')->schema([
                TextEntry::make('day')->label('اليوم'),
                TextEntry::make('date')->label('التاريخ')->date('d/m/Y'),
            ])->columns(2),

            InfoSection::make('الحضور والغياب')->schema([
                TextEntry::make('enrolled')->label('المقيد'),
                TextEntry::make('absent')->label('الغائب'),
                TextEntry::make('present')->label('الحاضر'),
            ])->columns(3),

            InfoSection::make('وجبة 1')->schema([
                TextEntry::make('meal1_in')->label('الوارد'),
                TextEntry::make('meal1_per_student')->label('للطالب الواحد'),
                TextEntry::make('meal1_total')->label('جملة المنصرف'),
                TextEntry::make('meal1_carried')->label('المرحل'),
            ])->columns(4),

            InfoSection::make('وجبة 2')->schema([
                TextEntry::make('meal2_in')->label('الوارد'),
                TextEntry::make('meal2_per_student')->label('للطالب الواحد'),
                TextEntry::make('meal2_total')->label('جملة المنصرف'),
                TextEntry::make('meal2_carried')->label('المرحل'),
            ])->columns(4),

            InfoSection::make('ملاحظات')->schema([
                TextEntry::make('notes')->label('ملاحظات إضافية')->columnSpanFull(),
            ]),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('date')->label('التاريخ')->date('d/m/Y')->sortable()->toggleable(),
                TextColumn::make('day')->label('اليوم')->sortable()->toggleable(),
                TextColumn::make('enrolled')->label('المقيد')->sortable()->toggleable(),
                TextColumn::make('absent')->label('الغائب')->sortable()->toggleable(),
                TextColumn::make('present')->label('الحاضر')->sortable()->toggleable(),
                TextColumn::make('meal1_in')->label('وارد 1')->toggleable(),
                TextColumn::make('meal1_per_student')->label('للطالب (1)')->toggleable(),
                TextColumn::make('meal1_total')->label('جملة (1)')->toggleable(),
                TextColumn::make('meal1_carried')->label('مرحل (1)')->toggleable(),
                TextColumn::make('meal2_in')->label('وارد 2')->toggleable(),
                TextColumn::make('meal2_per_student')->label('للطالب (2)')->toggleable(),
                TextColumn::make('meal2_total')->label('جملة (2)')->toggleable(),
                TextColumn::make('meal2_carried')->label('مرحل (2)')->toggleable(),
                TextColumn::make('notes')->label('ملاحظات')->limit(40)->toggleable(),
            ])
            ->filters([

                Filter::make('date_on')
                    ->label('بيوم محدد')
                    ->form([
                        DatePicker::make('on')->label('التاريخ'),
                    ])
                    ->query(fn ($query, array $data) =>
                        $query->when($data['on'] ?? null, fn ($q, $d) => $q->whereDate('date', $d))
                    )
                    ->indicateUsing(fn (array $data) =>
                        ($data['on'] ?? null) ? ('التاريخ: ' . $data['on']) : null
                    ),


                SelectFilter::make('day')
                    ->label('اليوم')
                    ->options([
                        'السبت' => 'السبت',
                        'الأحد' => 'الأحد',
                        'الاثنين' => 'الاثنين',
                        'الثلاثاء' => 'الثلاثاء',
                        'الأربعاء' => 'الأربعاء',
                        'الخميس' => 'الخميس',
                        'الجمعة' => 'الجمعة',
                    ]),


                TernaryFilter::make('has_notes')
                    ->label('ملاحظات موجودة؟')
                    ->trueLabel('نعم')
                    ->falseLabel('لا')
                    ->queries(
                        true: fn ($q) => $q->whereNotNull('notes')->where('notes', '<>', ''),
                        false: fn ($q) => $q->where(function ($sub) { $sub->whereNull('notes')->orWhere('notes', ''); }),
                        blank: fn ($q) => $q
                    )
                    ->indicateUsing(fn ($state) => match ($state) {
                        true  => 'ملاحظات: موجودة',
                        false => 'ملاحظات: غير موجودة',
                        default => null,
                    }),

                Filter::make('today')
                    ->label('اليوم')
                    ->query(fn ($q) => $q->whereDate('date', now()->toDateString()))
                    ->toggle(),

                Filter::make('this_week')
                    ->label('هذا الأسبوع')
                    ->query(fn ($q) => $q
                        ->whereDate('date', '>=', now()->startOfWeek()->toDateString())
                        ->whereDate('date', '<=', now()->endOfWeek()->toDateString())
                    )
                    ->toggle(),

            ], layout: FiltersLayout::AboveContent)
            ->filtersFormColumns(3)
            ->persistFiltersInSession()
            ->defaultSort('date', 'desc')
            ->actions([
                Tables\Actions\ViewAction::make()->label('عرض'),
                Tables\Actions\EditAction::make()->label('تعديل'),
                Tables\Actions\DeleteAction::make()->label('حذف'),
            ])
            ->bulkActions([
                Tables\Actions\DeleteBulkAction::make()->label('حذف المحدد'),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index'  => Pages\ListMeals::route('/'),
            'create' => Pages\CreateMeal::route('/create'),
            'view'   => Pages\ViewMeal::route('/{record}'),
            'edit'   => Pages\EditMeal::route('/{record}/edit'),
        ];
    }
}
