<?php

namespace App\Filament\Resources;

use App\Filament\Resources\BudgetResource\Pages;
use App\Models\Budget;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Infolists;
use Filament\Infolists\Infolist;
use Filament\Tables\Table;
use Filament\Tables\Actions\Action;
use Filament\Tables\Enums\FiltersLayout;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Filters\Filter;
use Filament\Infolists\Components\TextEntry;
use Filament\Infolists\Components\Section;

class BudgetResource extends Resource
{
    protected static ?string $model = Budget::class;

    protected static ?string $navigationIcon  = 'heroicon-o-banknotes';
    protected static ?string $navigationGroup = 'المدرسة';
    protected static ?string $pluralLabel     = 'مزانية المدرسة';
    protected static ?string $label           = 'الإحصائية';

    public static function getNavigationBadge(): ?string
    {
        return (string) static::getModel()::count();
    }

    public static function form(Form $form): Form
    {
        return $form->schema([
            Forms\Components\Section::make('بيانات أساسية')
                ->schema([
                    Forms\Components\Select::make('grade_id')
                        ->label('الصف')
                        ->relationship('grade_name', 'grade_name')
                        ->required(),
                    Forms\Components\TextInput::make('classrooms_count')->label('عدد الفصول')->numeric()->default(0),
                ])
                ->columns(2),

            Forms\Components\Section::make('التوزيع الأساسي')
                ->schema([
                    Forms\Components\TextInput::make('boys')->label('بنين')->numeric()->default(0)->reactive()
                        ->afterStateUpdated(fn ($state, $set, $get) => $set('total', self::calculateTotal($get))),
                    Forms\Components\TextInput::make('girls')->label('بنات')->numeric()->default(0)->reactive()
                        ->afterStateUpdated(fn ($state, $set, $get) => $set('total', self::calculateTotal($get))),
                    Forms\Components\TextInput::make('muslim')->label('مسلم')->numeric()->default(0)->reactive()
                        ->afterStateUpdated(fn ($state, $set, $get) => $set('total', self::calculateTotal($get))),
                    Forms\Components\TextInput::make('christian')->label('مسيحي')->numeric()->default(0)->reactive()
                        ->afterStateUpdated(fn ($state, $set, $get) => $set('total', self::calculateTotal($get))),
                ])
                ->columns(4),

            Forms\Components\Section::make('الحالة الدراسية')
                ->schema([
                    Forms\Components\TextInput::make('passed_and_transferred')->label('ناجحة ومنقولة')->numeric()->default(0)->reactive()
                        ->afterStateUpdated(fn ($s, $set, $get) => $set('total', self::calculateTotal($get))),
                    Forms\Components\TextInput::make('new_student')->label('مستجد')->numeric()->default(0)->reactive()
                        ->afterStateUpdated(fn ($s, $set, $get) => $set('total', self::calculateTotal($get))),
                    Forms\Components\TextInput::make('failed')->label('راسب')->numeric()->default(0)->reactive()
                        ->afterStateUpdated(fn ($s, $set, $get) => $set('total', self::calculateTotal($get))),
                    Forms\Components\TextInput::make('dropped')->label('منقطع')->numeric()->default(0)->reactive()
                        ->afterStateUpdated(fn ($s, $set, $get) => $set('total', self::calculateTotal($get))),
                    Forms\Components\TextInput::make('suspended')->label('موقوف القيد')->numeric()->default(0)->reactive()
                        ->afterStateUpdated(fn ($s, $set, $get) => $set('total', self::calculateTotal($get))),
                    Forms\Components\TextInput::make('passed_second_round')->label('ناجح دور ثاني')->numeric()->default(0)->reactive()
                        ->afterStateUpdated(fn ($s, $set, $get) => $set('total', self::calculateTotal($get))),
                    Forms\Components\TextInput::make('re_enrolled')->label('معاد القيد')->numeric()->default(0)->reactive()
                        ->afterStateUpdated(fn ($s, $set, $get) => $set('total', self::calculateTotal($get))),
                ])->columns(7),

            Forms\Components\Section::make('التحويلات')
                ->schema([
                    Forms\Components\TextInput::make('transferred_from_school')->label('المحولين من المدرسة')->numeric()->default(0)->reactive()
                        ->afterStateUpdated(fn ($s, $set, $get) => $set('total', self::calculateTotal($get))),
                    Forms\Components\TextInput::make('transferred_to_school')->label('المحولين إلى المدرسة')->numeric()->default(0)->reactive()
                        ->afterStateUpdated(fn ($s, $set, $get) => $set('total', self::calculateTotal($get))),
                ])
                ->columns(2),

            Forms\Components\Section::make('حالات خاصة')
                ->schema([
                    Forms\Components\TextInput::make('orphans')->label('أيتام الأب')->numeric()->default(0)->reactive()
                        ->afterStateUpdated(fn ($s, $set, $get) => $set('total', self::calculateTotal($get))),
                    Forms\Components\TextInput::make('foreigners')->label('الوافدون')->numeric()->default(0)->reactive()
                        ->afterStateUpdated(fn ($s, $set, $get) => $set('total', self::calculateTotal($get))),
                    Forms\Components\TextInput::make('integration')->label('الدمج')->numeric()->default(0)->reactive()
                        ->afterStateUpdated(fn ($s, $set, $get) => $set('total', self::calculateTotal($get))),
                    Forms\Components\TextInput::make('transferred_by_law')->label('منقول بالقانون')->numeric()->default(0)->reactive()
                        ->afterStateUpdated(fn ($s, $set, $get) => $set('total', self::calculateTotal($get))),
                ])
                ->columns(4),

            Forms\Components\Section::make('الإجمالي')
                ->schema([
                    Forms\Components\TextInput::make('total')
                        ->label('الجملة')
                        ->numeric()
                        ->default(0)
                        ->disabled()
                        ->dehydrated(false)
                        ->reactive()
                        ->afterStateHydrated(fn ($set, $get) => $set('total', self::calculateTotal($get))),
                ]),
        ]);
    }

    public static function calculateTotal($get): int
    {
        $fields = [
            'boys',
            'girls',
            'muslim',
            'christian',
            'passed_and_transferred',
            'new_student',
            'failed',
            'dropped',
            'suspended',
            'passed_second_round',
            're_enrolled',
            'orphans',
            'foreigners',
            'integration',
            'transferred_by_law',
        ];

        $total = 0;

        foreach ($fields as $field) {
            $total += (int) $get($field);
        }
        $total -= (int) $get('transferred_from_school');
        $total += (int) $get('transferred_to_school');

        return $total;
    }

    public static function infolist(Infolist $infolist): Infolist
    {
        return $infolist->schema([
            Section::make('بيانات أساسية')->schema([
                TextEntry::make('grade_name.grade_name')
                    ->label('الصف')
                    ->badge()
                    ->color('warning')
                    ->size('lg'),
                TextEntry::make('classrooms_count')
                    ->label('عدد الفصول')
                    ->badge()
                    ->color('info'),
            ])->columns(2),

            Section::make('التوزيع الأساسي')->schema([
                TextEntry::make('boys')
                    ->label('بنين')
                    ->badge()
                    ->color('info')
                    ->size('lg'),
                TextEntry::make('girls')
                    ->label('بنات')
                    ->badge()
                    ->color('pink')
                    ->size('lg'),
                TextEntry::make('muslim')
                    ->label('مسلم')
                    ->badge()
                    ->color('success')
                    ->size('lg'),
                TextEntry::make('christian')
                    ->label('مسيحي')
                    ->badge()
                    ->color('warning')
                    ->size('lg'),
            ])->columns(4),

            Section::make('الحالة الدراسية')->schema([
                TextEntry::make('passed_and_transferred')
                    ->label('ناجحة ومنقولة')
                    ->badge()
                    ->color('success'),
                TextEntry::make('new_student')
                    ->label('مستجد')
                    ->badge()
                    ->color('primary'),
                TextEntry::make('failed')
                    ->label('راسب')
                    ->badge()
                    ->color('danger'),
                TextEntry::make('dropped')
                    ->label('منقطع')
                    ->badge()
                    ->color('gray'),
                TextEntry::make('suspended')
                    ->label('موقوف القيد')
                    ->badge()
                    ->color('danger'),
                TextEntry::make('passed_second_round')
                    ->label('ناجح دور ثاني')
                    ->badge()
                    ->color('warning'),
                TextEntry::make('re_enrolled')
                    ->label('معاد القيد')
                    ->badge()
                    ->color('info'),
            ])->columns(4),

            Section::make('التحويلات')->schema([
                TextEntry::make('transferred_from_school')
                    ->label('المحولين من المدرسة')
                    ->badge()
                    ->color('danger'),
                TextEntry::make('transferred_to_school')
                    ->label('المحولين إلى المدرسة')
                    ->badge()
                    ->color('success'),
            ])->columns(2),

            Section::make('حالات خاصة')->schema([
                TextEntry::make('orphans')
                    ->label('أيتام الأب')
                    ->badge()
                    ->color('gray'),
                TextEntry::make('foreigners')
                    ->label('الوافدون')
                    ->badge()
                    ->color('info'),
                TextEntry::make('integration')
                    ->label('الدمج')
                    ->badge()
                    ->color('warning'),
                TextEntry::make('transferred_by_law')
                    ->label('منقول بالقانون')
                    ->badge()
                    ->color('primary'),
            ])->columns(4),

            Section::make('الإجمالي')->schema([
                TextEntry::make('total')
                    ->label('الجملة')
                    ->badge()
                    ->color('success')
                    ->size('lg')
                    ->weight('bold'),
            ]),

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
                Tables\Columns\TextColumn::make('grade_name.grade_name')
                    ->label('الصف')
                    ->sortable()
                    ->searchable(),

                Tables\Columns\TextColumn::make('classrooms_count')->label('عدد الفصول')->numeric(),

                Tables\Columns\TextColumn::make('boys')->label('بنين')->numeric(),
                Tables\Columns\TextColumn::make('girls')->label('بنات')->numeric(),
                Tables\Columns\TextColumn::make('muslim')->label('مسلم')->numeric(),
                Tables\Columns\TextColumn::make('christian')->label('مسيحي')->numeric(),

                Tables\Columns\TextColumn::make('total')
                    ->label('الجملة')
                    ->numeric()
                    ->badge()
                    ->color('success'),

                Tables\Columns\TextColumn::make('created_at')
                    ->label('تاريخ الإنشاء')
                    ->dateTime(),
            ])

            ->filters([
                SelectFilter::make('grade_id')
                    ->label('الصف')
                    ->relationship('grade_name', 'grade_name'),

                Filter::make('has_boys')
                    ->label('به بنين (>0)')
                    ->query(fn ($q) => $q->where('boys', '>', 0))
                    ->toggle(),

                Filter::make('has_girls')
                    ->label('به بنات (>0)')
                    ->query(fn ($q) => $q->where('girls', '>', 0))
                    ->toggle(),

                Filter::make('has_muslim')
                    ->label('به مسلم (>0)')
                    ->query(fn ($q) => $q->where('muslim', '>', 0))
                    ->toggle(),

                Filter::make('has_christian')
                    ->label('به مسيحي (>0)')
                    ->query(fn ($q) => $q->where('christian', '>', 0))
                    ->toggle(),

                Filter::make('has_total')
                    ->label('له إجمالي (>0)')
                    ->query(fn ($q) => $q->where('total', '>', 0))
                    ->toggle(),
            ], layout: FiltersLayout::AboveContent)
            ->filtersFormColumns(3)
            ->persistFiltersInSession()

            ->headerActions([
                Action::make('import')
                    ->label('استيراد ملف')
                    ->color('success')
                    ->icon('heroicon-o-arrow-down-tray')
                    ->form([
                        \Filament\Forms\Components\FileUpload::make('file')
                            ->label('اختر ملف')
                            ->acceptedFileTypes(['text/csv', 'application/csv'])
                            ->required(),
                    ])
                    ->action(function (array $data) {
                        try {
                            $filePath = storage_path('app/public/' . $data['file']);
                            if (($handle = fopen($filePath, 'r')) !== false) {
                                $header = fgetcsv($handle);
                                $successCount = 0;
                                $errorCount   = 0;
                                $errors       = [];

                                $header = array_map(function ($col) {
                                    return trim(str_replace(["\xEF\xBB\xBF", "\ufeff"], '', $col));
                                }, $header);

                                while (($row = fgetcsv($handle)) !== false) {
                                    try {
                                        if (empty(array_filter($row))) continue;
                                        if (count($row) < count($header)) {
                                            $row = array_pad($row, count($header), '');
                                        }
                                        $rowData = [];
                                        foreach ($header as $index => $column) {
                                            $value = isset($row[$index]) ? trim($row[$index]) : null;
                                            $rowData[$column] = $value;
                                        }
                                        \App\Models\Budget::create($rowData);
                                        $successCount++;
                                    } catch (\Exception $e) {
                                        $errors[] = "خطأ في معالجة صف: " . $e->getMessage();
                                        $errorCount++;
                                    }
                                }

                                fclose($handle);

                                $message = "تم استيراد {$successCount} سجل";
                                if ($errorCount > 0) {
                                    $message .= " (تم تجاهل {$errorCount} صف غير صالح)";
                                }

                                \Filament\Notifications\Notification::make()
                                    ->title($successCount > 0 ? "اكتمل الاستيراد" : "فشل الاستيراد")
                                    ->body($message)
                                    ->color($successCount > 0 ? 'success' : 'danger')
                                    ->send();
                            }
                        } catch (\Exception $e) {
                            \Filament\Notifications\Notification::make()
                                ->title("خطأ في قراءة الملف")
                                ->body("حدث خطأ: " . $e->getMessage())
                                ->danger()
                                ->send();
                        }
                    }),

                Action::make('export')
                    ->label('تصدير ملف')
                    ->color('primary')
                    ->icon('heroicon-o-arrow-up-tray')
                    ->action(function () {
                        $fileName = 'budgets_' . now()->format('Y_m_d_H_i_s') . '.csv';

                        $budgets = \App\Models\Budget::with('grade_name')->get();

                        if ($budgets->isEmpty()) {
                            \Filament\Notifications\Notification::make()
                                ->title("لا توجد بيانات للتصدير")
                                ->body("لا توجد سجلات ميزانية")
                                ->warning()
                                ->send();
                            return;
                        }

                        $header = [
                            'grade_id',
                            'grade_name',
                            'classrooms_count',
                            'boys',
                            'girls',
                            'muslim',
                            'christian',
                            'passed_and_transferred',
                            'new_student',
                            'failed',
                            'dropped',
                            'suspended',
                            'passed_second_round',
                            're_enrolled',
                            'transferred_from_school',
                            'transferred_to_school',
                            'orphans',
                            'foreigners',
                            'integration',
                            'transferred_by_law',
                            'total',
                        ];

                        return response()->streamDownload(function () use ($budgets, $header) {
                            $handle = fopen('php://output', 'w');
                            fprintf($handle, chr(0xEF) . chr(0xBB) . chr(0xBF));
                            fputcsv($handle, $header);

                            foreach ($budgets as $budget) {
                                fputcsv($handle, [
                                    $budget->grade_id,
                                    $budget->grade_name?->grade_name ?? '',
                                    $budget->classrooms_count ?? 0,
                                    $budget->boys ?? 0,
                                    $budget->girls ?? 0,
                                    $budget->muslim ?? 0,
                                    $budget->christian ?? 0,
                                    $budget->passed_and_transferred ?? 0,
                                    $budget->new_student ?? 0,
                                    $budget->failed ?? 0,
                                    $budget->dropped ?? 0,
                                    $budget->suspended ?? 0,
                                    $budget->passed_second_round ?? 0,
                                    $budget->re_enrolled ?? 0,
                                    $budget->transferred_from_school ?? 0,
                                    $budget->transferred_to_school ?? 0,
                                    $budget->orphans ?? 0,
                                    $budget->foreigners ?? 0,
                                    $budget->integration ?? 0,
                                    $budget->transferred_by_law ?? 0,
                                    $budget->total ?? 0,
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
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\DeleteBulkAction::make(),
            ]);
    }

    public static function getRelations(): array
    {
        return [];
    }

    public static function getPages(): array
    {
        return [
            'index'  => Pages\ListBudgets::route('/'),
            'create' => Pages\CreateBudget::route('/create'),
            'view'   => Pages\ViewBudget::route('/{record}'),
            'edit'   => Pages\EditBudget::route('/{record}/edit'),
        ];
    }
}
