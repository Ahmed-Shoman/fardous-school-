<?php

namespace App\Filament\Resources;

use App\Filament\Resources\EventResource\Pages;
use App\Models\Event;
use App\Exports\EventExport;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Infolists;
use Filament\Infolists\Infolist;
use Filament\Tables\Table;
use Filament\Tables\Actions\Action;
use Filament\Infolists\Components\TextEntry;
use Filament\Infolists\Components\Section;
use Filament\Infolists\Components\ImageEntry;
use Illuminate\Database\Eloquent\Builder;
use Carbon\Carbon;
use Filament\Tables\Enums\FiltersLayout;
use Filament\Tables\Filters\Filter;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Filters\TernaryFilter;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\DatePicker;
use Maatwebsite\Excel\Facades\Excel;

class EventResource extends Resource
{
    protected static ?string $model = Event::class;

    protected static ?string $pluralModelLabel = 'فعاليات دورية';
    protected static ?string $navigationGroup = 'المحتوى';
    protected static ?string $navigationIcon = 'heroicon-o-calendar-days';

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
                        ->label('عنوان الفعالية')
                        ->required()
                        ->maxLength(255),

                    Forms\Components\Hidden::make('slug'),

                    Forms\Components\Textarea::make('description')
                        ->label('الوصف')
                        ->rows(3),

                    DatePicker::make('event_date')
                        ->label('تاريخ الفعالية')
                        ->required(),
                ]),

            Forms\Components\Section::make('المرفقات')
                ->schema([
                    Forms\Components\FileUpload::make('image')
                        ->label('صورة الفعالية')
                        ->image()
                        ->directory('events/images')
                        ->preserveFilenames()
                        ->maxSize(2048),
                ]),
        ]);
    }

    public static function infolist(Infolist $infolist): Infolist
    {
        return $infolist->schema([
            Section::make('بيانات الفعالية')->schema([
                TextEntry::make('title')
                    ->label('عنوان الفعالية')
                    ->size('lg')
                    ->weight('bold'),
                TextEntry::make('slug')
                    ->label('Slug')
                    ->copyable()
                    ->badge()
                    ->color('gray'),
                TextEntry::make('event_date')
                    ->label('تاريخ الفعالية')
                    ->date('d/m/Y')
                    ->badge()
                    ->color('primary'),
            ])->columns(3),

            Section::make('الوصف')->schema([
                TextEntry::make('description')
                    ->label('الوصف')
                    ->placeholder('لا يوجد وصف')
                    ->columnSpanFull(),
            ])->collapsible(),

            Section::make('الصورة')->schema([
                ImageEntry::make('image')
                    ->label('صورة الفعالية')
                    ->defaultImageUrl(asset('images/placeholder.png'))
                    ->columnSpanFull(),
            ])->collapsible(),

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
                Tables\Columns\ImageColumn::make('image')
                    ->label('الصورة')
                    ->circular(),

                Tables\Columns\TextColumn::make('title')
                    ->label('العنوان')
                    ->searchable()
                    ->sortable(),

                Tables\Columns\TextColumn::make('slug')
                    ->label('Slug')
                    ->copyable()
                    ->toggleable(isToggledHiddenByDefault: true),

                Tables\Columns\TextColumn::make('event_date')
                    ->label('تاريخ الفعالية')
                    ->date('d/m/Y')
                    ->sortable(),
            ])
            ->defaultSort('event_date', 'desc')

            ->filters([

                Filter::make('title_search')
                    ->label('بحث بالعنوان')
                    ->form([
                        TextInput::make('q')->placeholder('اكتب جزءًا من العنوان'),
                    ])
                    ->query(function (Builder $query, array $data) {
                        return $query->when(
                            filled($data['q'] ?? null),
                            fn(Builder $q) => $q->where('title', 'like', '%' . $data['q'] . '%')
                        );
                    })
                    ->indicateUsing(
                        fn(array $data) =>
                        filled($data['q'] ?? null) ? 'العنوان يحتوي: "' . $data['q'] . '"' : null
                    ),

                SelectFilter::make('event_year')
                    ->label('سنة الفعالية')
                    ->options(
                        Event::query()
                            ->selectRaw('YEAR(event_date) as y')
                            ->whereNotNull('event_date')
                            ->groupBy('y')
                            ->orderByDesc('y')
                            ->pluck('y', 'y')
                            ->toArray()
                    )
                    ->query(function (Builder $query, array $data) {
                        return $query->when(
                            filled($data['value'] ?? null),
                            fn(Builder $q, $year) => $q->whereYear('event_date', $year)
                        );
                    }),

                TernaryFilter::make('has_image')
                    ->label('صورة مرفقة')
                    ->trueLabel('نعم')
                    ->falseLabel('لا')
                    ->queries(
                        true: fn(Builder $q) => $q->whereNotNull('image'),
                        false: fn(Builder $q) => $q->whereNull('image'),
                        blank: fn(Builder $q) => $q
                    )
                    ->indicateUsing(fn($state) => match ($state) {
                        true  => 'صورة: موجودة',
                        false => 'صورة: غير موجودة',
                        default => null,
                    }),

                Filter::make('upcoming')
                    ->label('فعاليات قادمة')
                    ->query(fn(Builder $q) => $q->whereDate('event_date', '>=', Carbon::today()))
                    ->toggle(),

                Filter::make('past')
                    ->label('فعاليات سابقة')
                    ->query(fn(Builder $q) => $q->whereDate('event_date', '<', Carbon::today()))
                    ->toggle(),
            ], layout: FiltersLayout::AboveContent)
            ->filtersFormColumns(3)
            ->persistFiltersInSession()
            ->headerActions([
                Action::make('export')
                    ->label('تصدير إلى Excel')
                    ->icon('heroicon-o-arrow-down-tray')
                    ->color('success')
                    ->action(function () {
                        return Excel::download(new EventExport, 'events-' . date('Y-m-d') . '.xlsx');
                    }),
            ]);
    }

    public static function getRelations(): array
    {
        return [];
    }

    public static function getPages(): array
    {
        return [
            'index'  => Pages\ListEvents::route('/'),
            'view' => Pages\ViewEvent::route('/{record}'),
            //'create' => Pages\CreateEvent::route('/create'),
            // 'edit'   => Pages\EditEvent::route('/{record}/edit'),
        ];
    }
}
