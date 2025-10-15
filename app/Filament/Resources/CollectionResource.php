<?php

namespace App\Filament\Resources;

use App\Filament\Resources\CollectionResource\Pages;
use App\Models\Collection;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Infolists;
use Filament\Infolists\Infolist;
use Filament\Tables\Table;
use Filament\Tables\Actions\Action;
use Filament\Tables\Enums\FiltersLayout;
use Filament\Tables\Filters\TernaryFilter;
use Filament\Infolists\Components\TextEntry;
use Filament\Infolists\Components\Section;

class CollectionResource extends Resource
{
    protected static ?string $model = Collection::class;
    protected static ?string $navigationLabel = 'التحصيلات بالطالب';
    protected static ?string $pluralModelLabel = 'التحصيلات';
    protected static ?string $modelLabel = 'تحصيل';
    protected static ?string $navigationIcon = 'heroicon-o-banknotes';
    protected static ?string $navigationGroup = 'المصروفات';

    public static function getNavigationBadge(): ?string
    {
        return (string) static::getModel()::count();
    }

    public static function form(Form $form): Form
    {
        return $form
            ->schema([

                Forms\Components\Section::make('بيانات الطالب')
                    ->schema([
                        Forms\Components\Select::make('user_id')
                            ->label('اسم الطالب')
                            ->relationship('user', 'name')
                            ->searchable()
                            ->preload()
                            ->required()
                            ->live()
                            ->afterStateUpdated(function ($state, callable $set) {
                                if ($state) {
                                    $student = \App\Models\User::with(['grade', 'classroom'])->find($state);
                                    $set('national_id', $student?->national_id ?? '');
                                } else {
                                    $set('national_id', '');
                                }
                            }),

                        Forms\Components\TextInput::make('national_id')
                            ->label('الرقم القومي')
                            ->disabled()
                            ->dehydrated(),
                    ])
                    ->columns(2),

                Forms\Components\Section::make('بيانات السداد')
                    ->schema([
                        Forms\Components\Select::make('payment_status')
                            ->label('حالة السداد')
                            ->options([
                                'مدفوع'     => 'مدفوع',
                                'غير مدفوع' => 'غير مدفوع',
                            ])
                            ->required(),

                        Forms\Components\TextInput::make('payment_number')
                            ->label('رقم إصدار السداد'),

                        Forms\Components\DatePicker::make('payment_date')
                            ->label('تاريخ السداد'),

                        Forms\Components\TextInput::make('amount')
                            ->label('مبلغ السداد')
                            ->numeric()
                            ->prefix('ج.م')
                            ->required(),
                    ])
                    ->columns(4),

                Forms\Components\Section::make('ملاحظات')
                    ->schema([
                        Forms\Components\Textarea::make('notes')
                            ->label('ملاحظات')
                            ->rows(3),
                    ]),
            ]);
    }

    public static function infolist(Infolist $infolist): Infolist
    {
        return $infolist->schema([
            Section::make('بيانات الطالب')->schema([
                TextEntry::make('user.name')
                    ->label('اسم الطالب')
                    ->size('lg')
                    ->weight('bold'),
                TextEntry::make('national_id')
                    ->label('الرقم القومي')
                    ->placeholder('غير محدد'),
            ])->columns(2),

            Section::make('بيانات السداد')->schema([
                TextEntry::make('payment_status')
                    ->label('حالة السداد')
                    ->badge()
                    ->color(fn (string $state) => $state === 'مدفوع' ? 'success' : 'danger')
                    ->size('lg'),
                TextEntry::make('payment_number')
                    ->label('رقم إصدار السداد')
                    ->badge()
                    ->color('primary')
                    ->placeholder('غير محدد'),
                TextEntry::make('payment_date')
                    ->label('تاريخ السداد')
                    ->date('d/m/Y')
                    ->placeholder('غير محدد'),
                TextEntry::make('amount')
                    ->label('مبلغ السداد')
                    ->money('EGP', true)
                    ->badge()
                    ->color('success')
                    ->size('lg')
                    ->weight('bold'),
            ])->columns(2),

            Section::make('ملاحظات')->schema([
                TextEntry::make('notes')
                    ->label('ملاحظات')
                    ->placeholder('لا توجد ملاحظات')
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
                Tables\Columns\TextColumn::make('user.name')
                    ->label('اسم الطالب')
                    ->searchable()
                    ->sortable(),

                Tables\Columns\TextColumn::make('national_id')
                    ->label('الرقم القومي')
                    ->searchable(),

                Tables\Columns\TextColumn::make('payment_status')
                    ->label('حالة السداد')
                    ->badge()
                    ->color(fn (string $state) => $state === 'مدفوع' ? 'success' : 'danger'),

                Tables\Columns\TextColumn::make('payment_number')
                    ->label('رقم إصدار السداد'),

                Tables\Columns\TextColumn::make('payment_date')
                    ->label('تاريخ السداد')
                    ->date(),

                Tables\Columns\TextColumn::make('amount')
                    ->label('المبلغ')
                    ->money('EGP', true),

                Tables\Columns\TextColumn::make('notes')
                    ->label('ملاحظات')
                    ->limit(30),
            ])

            ->filters(
                [

                    Tables\Filters\SelectFilter::make('payment_status')
                        ->label('حالة السداد')
                        ->options([
                            'مدفوع'     => 'مدفوع',
                            'غير مدفوع' => 'غير مدفوع',
                        ]),


                    Tables\Filters\Filter::make('student_name')
                        ->label('اسم الطالب')
                        ->form([
                            Forms\Components\TextInput::make('q')->label('بحث بالاسم'),
                        ])
                        ->query(function ($query, array $data) {
                            $q = $data['q'] ?? null;
                            return $query->when($q, function ($qq) use ($q) {
                                $qq->whereHas('user', fn ($uq) => $uq->where('name', 'like', "%{$q}%"));
                            });
                        }),

                    Tables\Filters\Filter::make('payment_date_equals')
                        ->label('تاريخ السداد')
                        ->form([
                            Forms\Components\DatePicker::make('date')->label('التاريخ'),
                        ])
                        ->query(function ($query, array $data) {
                            $date = $data['date'] ?? null;
                            return $query->when($date, fn ($q) => $q->whereDate('payment_date', '=', $date));
                        }),

                    TernaryFilter::make('has_payment_number')
                        ->label('برقم إصدار السداد')
                        ->placeholder('الكل')
                        ->trueLabel('بـ رقم')
                        ->falseLabel('بدون رقم')
                        ->queries(
                            true: fn ($q) => $q->whereNotNull('payment_number')->where('payment_number', '!=', ''),
                            false: fn ($q) => $q->where(function ($qq) {
                                $qq->whereNull('payment_number')->orWhere('payment_number', '');
                            }),
                            blank: fn ($q) => $q
                        ),
                ],
                layout: FiltersLayout::AboveContent,
            )
            ->filtersFormColumns(4)

            ->headerActions([
                Action::make('import')
                    ->label('استيراد ملف')
                    ->color('success')
                    ->icon('heroicon-o-arrow-down-tray')
                    ->form([
                        Forms\Components\FileUpload::make('file')
                            ->label('اختر ملف CSV')
                            ->acceptedFileTypes(['text/csv', 'application/csv'])
                            ->required(),
                    ])
                    ->action(function (array $data) {
                        try {
                            $filePath = storage_path('app/public/' . $data['file']);
                            if (($handle = fopen($filePath, 'r')) !== false) {
                                $header = fgetcsv($handle);
                                $successCount = 0;

                                while (($row = fgetcsv($handle)) !== false) {
                                    if (empty(array_filter($row))) continue;

                                    $rowData = array_combine($header, $row);

                                    $user = \App\Models\User::where('name', $rowData['اسم الطالب'] ?? '')->first();

                                    Collection::create([
                                        'user_id'        => $user?->id,
                                        'national_id'    => $rowData['الرقم القومي'] ?? null,
                                        'payment_status' => $rowData['حالة السداد'] ?? 'غير مدفوع',
                                        'payment_number' => $rowData['رقم إصدار السداد'] ?? null,
                                        'payment_date'   => $rowData['تاريخ السداد'] ?? null,
                                        'amount'         => $rowData['المبلغ'] ?? 0,
                                        'notes'          => $rowData['ملاحظات'] ?? null,
                                    ]);

                                    $successCount++;
                                }
                                fclose($handle);

                                \Filament\Notifications\Notification::make()
                                    ->title('تم الاستيراد بنجاح!')
                                    ->body("تم استيراد {$successCount} سجل")
                                    ->success()
                                    ->send();
                            }
                        } catch (\Exception $e) {
                            \Filament\Notifications\Notification::make()
                                ->title('خطأ في الاستيراد!')
                                ->body('حدث خطأ: ' . $e->getMessage())
                                ->danger()
                                ->send();
                        }
                    }),

                Action::make('export')
                    ->label('تصدير ملف')
                    ->color('primary')
                    ->icon('heroicon-o-arrow-up-tray')
                    ->action(function () {
                        $fileName = 'collections_' . now()->format('Y_m_d_H_i_s') . '.csv';
                        $collections = Collection::with('user')->get();

                        if ($collections->isEmpty()) {
                            \Filament\Notifications\Notification::make()
                                ->title('لا توجد بيانات للتصدير')
                                ->body('لا توجد سجلات تحصيل')
                                ->warning()
                                ->send();
                            return;
                        }

                        $header = [
                            'اسم الطالب',
                            'الرقم القومي',
                            'حالة السداد',
                            'رقم إصدار السداد',
                            'تاريخ السداد',
                            'المبلغ',
                            'ملاحظات',
                        ];

                        return response()->streamDownload(function () use ($collections, $header) {
                            $handle = fopen('php://output', 'w');
                            fprintf($handle, chr(0xEF) . chr(0xBB) . chr(0xBF));
                            fputcsv($handle, $header);

                            foreach ($collections as $collection) {
                                fputcsv($handle, [
                                    $collection->user?->name ?? '',
                                    $collection->national_id ?? '',
                                    $collection->payment_status ?? '',
                                    $collection->payment_number ?? '',
                                    $collection->payment_date ?? '',
                                    $collection->amount ?? 0,
                                    $collection->notes ?? '',
                                ]);
                            }

                            fclose($handle);
                        }, $fileName, [
                            'Content-Type' => 'text/csv; charset=UTF-8',
                        ]);
                    }),
            ])
            ->actions([
                Tables\Actions\ViewAction::make(),
                Tables\Actions\EditAction::make()->label('تعديل'),
                Tables\Actions\DeleteAction::make()->label('حذف'),
            ])
            ->bulkActions([
                Tables\Actions\DeleteBulkAction::make()->label('حذف متعدد'),
            ])
            ->emptyStateActions([
                Tables\Actions\CreateAction::make()->label('إنشاء'),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index'  => Pages\ListCollections::route('/'),
            'create' => Pages\CreateCollection::route('/create'),
            'view'   => Pages\ViewCollection::route('/{record}'),
            'edit'   => Pages\EditCollection::route('/{record}/edit'),
        ];
    }
}
