<?php

namespace App\Filament\Resources;

use App\Filament\Resources\ReligionStatisticResource\Pages;
use App\Models\ReligionStatistic;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Infolists;
use Filament\Infolists\Infolist;
use Filament\Tables\Table;
use Filament\Tables\Enums\FiltersLayout;
use Filament\Tables\Actions\Action;
use Filament\Infolists\Components\TextEntry;
use Filament\Infolists\Components\Section;

class ReligionStatisticResource extends Resource
{
    protected static ?string $model = ReligionStatistic::class;

    protected static ?string $navigationIcon = 'heroicon-o-chart-bar';
    protected static ?string $navigationGroup = 'الإحصائيات';
    protected static ?string $modelLabel = 'إحصائية الديانات';
    protected static ?string $pluralModelLabel = 'إحصائيات الديانات';


    public static function getNavigationBadge(): ?string
    {
        return (string) static::getModel()::count();
    }
    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make('المعلومات الأساسية')
                    ->description('اختر الصف والفصل لإضافة الإحصائية')
                    ->schema([
                        Forms\Components\Select::make('grade_id')
                            ->label('الصف')
                            ->options(\App\Models\Grade::pluck('grade_name', 'id'))
                            ->searchable()
                            ->required()
                            ->reactive()
                            ->columnSpan(1),

                        Forms\Components\Select::make('classroom_id')
                            ->label('الفصل')
                            ->options(function (callable $get) {
                                $gradeId = $get('grade_id');
                                if (!$gradeId) {
                                    return [];
                                }
                                return \App\Models\Classroom::where('grade_id', $gradeId)
                                    ->pluck('name', 'id');
                            })
                            ->searchable()
                            ->required()
                            ->columnSpan(1),
                    ])->columns(2),

                Forms\Components\Section::make('إحصائيات الطلاب')
                    ->description('أدخل عدد الطلاب حسب الديانة وسيُحسب الإجمالي تلقائياً')
                    ->schema([
                        Forms\Components\TextInput::make('muslim_count')
                            ->numeric()
                            ->default(0)
                            ->label('عدد المسلمين')
                            ->reactive()
                            ->afterStateUpdated(
                                fn($state, callable $set, $get) =>
                                $set('total_count', $state + (int) $get('christian_count'))
                            )
                            ->columnSpan(1),

                        Forms\Components\TextInput::make('christian_count')
                            ->numeric()
                            ->default(0)
                            ->label('عدد المسيحيين')
                            ->reactive()
                            ->afterStateUpdated(
                                fn($state, callable $set, $get) =>
                                $set('total_count', $state + (int) $get('muslim_count'))
                            )
                            ->columnSpan(1),

                        Forms\Components\TextInput::make('total_count')
                            ->numeric()
                            ->disabled()
                            ->dehydrated()
                            ->label('إجمالي العدد')
                            ->columnSpan(2),
                    ])->columns(2),
            ]);
    }

    public static function infolist(Infolist $infolist): Infolist
    {
        return $infolist->schema([
            Section::make('معلومات الصف والفصل')->schema([
                TextEntry::make('grade.grade_name')
                    ->label('الصف')
                    ->badge()
                    ->color('warning')
                    ->size('lg'),
                TextEntry::make('classroom.name')
                    ->label('الفصل')
                    ->badge()
                    ->color('info')
                    ->size('lg'),
            ])->columns(2),

            Section::make('إحصائيات الديانات')->schema([
                TextEntry::make('muslim_count')
                    ->label('عدد المسلمين')
                    ->badge()
                    ->color('success')
                    ->size('lg')
                    ->weight('bold'),
                TextEntry::make('christian_count')
                    ->label('عدد المسيحيين')
                    ->badge()
                    ->color('warning')
                    ->size('lg')
                    ->weight('bold'),
                TextEntry::make('total_count')
                    ->label('إجمالي العدد')
                    ->badge()
                    ->color('primary')
                    ->size('lg')
                    ->weight('bold'),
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
                Tables\Columns\TextColumn::make('grade.grade_name')
                    ->label('الصف')
                    ->sortable()
                    ->searchable(),

                Tables\Columns\TextColumn::make('classroom.name')
                    ->label('الفصل')
                    ->sortable()
                    ->searchable(),

                Tables\Columns\BadgeColumn::make('muslim_count')
                    ->label('المسلمون')
                    ->colors(['success'])
                    ->sortable(),

                Tables\Columns\BadgeColumn::make('christian_count')
                    ->label('المسيحيون')
                    ->colors(['warning'])
                    ->sortable(),

                Tables\Columns\BadgeColumn::make('total_count')
                    ->label('الإجمالي')
                    ->colors(['primary'])
                    ->sortable(),

                Tables\Columns\TextColumn::make('created_at')
                    ->dateTime('d/m/Y H:i')
                    ->label('تاريخ الإنشاء')
                    ->sortable(),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('grade_id')
                    ->label('الصف')
                    ->placeholder('اختر الصف')
                    ->relationship('grade', 'grade_name')
                    ->searchable(),

                Tables\Filters\SelectFilter::make('classroom_id')
                    ->label('الفصل')
                    ->placeholder('اختر الفصل')
                    ->relationship('classroom', 'name')
                    ->searchable(),

                Tables\Filters\TernaryFilter::make('has_christians')
                    ->label('يحتوي على مسيحيين؟')
                    ->placeholder('الكل')
                    ->trueLabel('نعم')
                    ->falseLabel('لا')
                    ->queries(
                        true: fn($query) => $query->where('christian_count', '>', 0),
                        false: fn($query) => $query->where('christian_count', '=', 0),
                    ),

                Tables\Filters\TernaryFilter::make('has_muslims')
                    ->label('يحتوي على مسلمين؟')
                    ->placeholder('الكل')
                    ->trueLabel('نعم')
                    ->falseLabel('لا')
                    ->queries(
                        true: fn($query) => $query->where('muslim_count', '>', 0),
                        false: fn($query) => $query->where('muslim_count', '=', 0),
                    ),

                Tables\Filters\Filter::make('large_class')
                    ->label('أكثر من 50 طالب')
                    ->query(fn($query) => $query->where('total_count', '>', 50)),
            ], layout: FiltersLayout::AboveContent)
            ->headerActions([
                Action::make('import')
                    ->label('استيراد ملف')
                    ->color('success')
                    ->icon('heroicon-o-arrow-down-tray')
                    ->form([
                        Forms\Components\FileUpload::make('file')
                            ->label('اختر ملف CSV')
                            ->acceptedFileTypes(['text/csv', 'application/csv'])
                            ->required()
                            ->directory('imports')
                            ->visibility('private'),
                    ])
                    ->action(function (array $data) {
                        try {
                            $filePath = storage_path('app/' . $data['file']);
                            if (!file_exists($filePath)) {
                                throw new \Exception("الملف غير موجود");
                            }

                            if (($handle = fopen($filePath, 'r')) !== false) {
                                $header = fgetcsv($handle);
                                $successCount = 0;

                                while (($row = fgetcsv($handle)) !== false) {
                                    if (empty(array_filter($row))) continue;

                                    $rowData = array_combine($header, $row);

                                    $cleanData = collect($rowData)->only([
                                        'grade_id',
                                        'classroom_id',
                                        'muslim_count',
                                        'christian_count',
                                        'total_count',
                                    ])->toArray();

                                    ReligionStatistic::create($cleanData);
                                    $successCount++;
                                }
                                fclose($handle);

                                \Filament\Notifications\Notification::make()
                                    ->title("تم الاستيراد بنجاح")
                                    ->body("تم استيراد {$successCount} سجل")
                                    ->success()
                                    ->send();
                            }
                        } catch (\Exception $e) {
                            \Filament\Notifications\Notification::make()
                                ->title("خطأ في الاستيراد")
                                ->body("حدث خطأ: " . $e->getMessage())
                                ->danger()
                                ->send();
                        }
                    }),
            ])
            ->defaultSort('created_at', 'desc')
            ->paginated([10, 25, 50]);
    }

    public static function getPages(): array
{
    return [
        'index'  => Pages\ListReligionStatistics::route('/'),
        'create' => Pages\CreateReligionStatistic::route('/create'),
        'view'   => Pages\ViewReligionStatistic::route('/{record}'),
        'edit'   => Pages\EditReligionStatistic::route('/{record}/edit'),
    ];
}

}
