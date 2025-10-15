<?php

namespace App\Filament\Resources;

use App\Filament\Resources\AnnualEvaluationResource\Pages;
use App\Models\AnnualEvaluation;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use pxlrbt\FilamentExcel\Actions\Tables\ExportAction;
use pxlrbt\FilamentExcel\Actions\Tables\ImportAction;
use Filament\Tables\Enums\FiltersLayout;
use Filament\Tables\Filters\Filter;
use Filament\Tables\Filters\SelectFilter;
use Filament\Forms\Components\DatePicker;

class AnnualEvaluationResource extends Resource
{
    protected static ?string $model = AnnualEvaluation::class;

    protected static ?string $navigationIcon   = 'heroicon-o-clipboard-document-check';

    protected static bool $shouldRegisterNavigation=false;

    protected static ?string $navigationLabel  = '  أعمال السنه';
    protected static ?string $pluralLabel      = 'أعمال السنة';
    protected static ?string $navigationGroup  = 'التقييمات';

    public static function getNavigationBadge(): ?string
    {
        return (string) static::getModel()::count();
    }

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Select::make('grade_id')
                    ->relationship('grade', 'grade_name')
                    ->label('الصف الدراسي')
                    ->required()
                    ->reactive(),

                Forms\Components\Select::make('classroom_id')
                    ->label('الفصل')
                    ->required()
                    ->reactive()
                    ->options(function (callable $get) {
                        $gradeId = $get('grade_id');
                        if (! $gradeId) {
                            return [];
                        }
                        return \App\Models\Classroom::where('grade_id', $gradeId)->pluck('name', 'id');
                    }),

                Forms\Components\Select::make('subject_id')
                    ->relationship('subject', 'name')
                    ->label('المادة')
                    ->required(),

                Forms\Components\Repeater::make('items')
                    ->relationship('items')
                    ->label('تقييم الطلاب')
                    ->schema([
                        Forms\Components\Select::make('user_id')
                            ->label('اسم الطالب')
                            ->searchable()
                            ->required()
                            ->options(function (callable $get) {
                                $classroomId = $get('../../classroom_id');
                                if (! $classroomId) {
                                    return [];
                                }
                                return \App\Models\User::where('classroom_id', $classroomId)->pluck('name', 'id');
                            }),

                        Forms\Components\Select::make('month_name')
                            ->label('الشهر')
                            ->options([
                                'أكتوبر'  => 'أكتوبر',
                                'نوفمبر'  => 'نوفمبر',
                                'ديسمبر'  => 'ديسمبر',
                            ])
                            ->required(),

                        Forms\Components\Select::make('evaluation')
                            ->label('التقييم')
                            ->options([
                                'أقل من المتوقع'         => 'أقل من المتوقع',
                                'يلبي التوقعات أحياناً'  => 'يلبي التوقعات أحياناً',
                                'يلبي التوقعات غالباً'   => 'يلبي التوقعات غالباً',
                                'يفوق التوقعات دائماً'   => 'يفوق التوقعات دائماً',
                            ])
                            ->required(),
                    ])
                    ->columns(3)
                    ->collapsible(),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('grade.grade_name')->label('الصف'),
                Tables\Columns\TextColumn::make('classroom.name')->label('الفصل'),
                Tables\Columns\TextColumn::make('subject.name')->label('المادة'),
                Tables\Columns\TextColumn::make('items_count')
                    ->counts('items')
                    ->label('عدد التقييمات'),
                Tables\Columns\TextColumn::make('created_at')
                    ->label('تاريخ الإنشاء')
                    ->dateTime('d/m/Y H:i')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])

            ->filters([
                SelectFilter::make('grade_id')
                    ->relationship('grade', 'grade_name')
                    ->label('الصف'),

                SelectFilter::make('classroom_id')
                    ->relationship('classroom', 'name')
                    ->label('الفصل'),

                SelectFilter::make('subject_id')
                    ->relationship('subject', 'name')
                    ->label('المادة'),

                Filter::make('month_name')
                    ->label('الشهر')
                    ->form([
                        Forms\Components\Select::make('month_name')
                            ->label('الشهر')
                            ->options([
                                'أكتوبر'  => 'أكتوبر',
                                'نوفمبر'  => 'نوفمبر',
                                'ديسمبر'  => 'ديسمبر',
                            ]),
                    ])
                    ->query(function ($query, array $data) {
                        return $query->when(
                            $data['month_name'] ?? null,
                            fn ($q, $month) =>
                                $q->whereHas('items', fn ($subQ) => $subQ->where('month_name', $month))
                        );
                    }),


            ], layout: FiltersLayout::AboveContent)
            ->filtersFormColumns(4)
            ->persistFiltersInSession()

            ->headerActions([
                Tables\Actions\Action::make('import')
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
                        $filePath = storage_path('app/public/' . $data['file']);
                        if (! file_exists($filePath)) {
                            \Filament\Notifications\Notification::make()
                                ->title("فشل الاستيراد")
                                ->body("لم يتم العثور على الملف")
                                ->danger()
                                ->send();
                            return;
                        }

                        if (($handle = fopen($filePath, 'r')) !== false) {
                            $header  = fgetcsv($handle);
                            $header  = array_map('trim', $header);
                            $success = 0;

                            while (($row = fgetcsv($handle)) !== false) {
                                if (empty(array_filter($row))) continue;

                                $rowData = array_combine($header, $row);

                                $grade     = \App\Models\Grade::firstOrCreate(['grade_name' => $rowData['الصف'] ?? 'غير محدد']);
                                $classroom = \App\Models\Classroom::firstOrCreate(['name' => $rowData['الفصل'] ?? 'غير محدد']);
                                $subject   = \App\Models\Subject::firstOrCreate(['name' => $rowData['المادة'] ?? 'غير محدد']);

                                $evaluation = \App\Models\AnnualEvaluation::firstOrCreate([
                                    'grade_id'     => $grade->id,
                                    'classroom_id' => $classroom->id,
                                    'subject_id'   => $subject->id,
                                ]);

                                $student = \App\Models\User::where('name', $rowData['اسم الطالب'] ?? '')->first();

                                if ($student) {
                                    \App\Models\AnnualEvaluationItem::create([
                                        'annual_evaluation_id' => $evaluation->id,
                                        'user_id'              => $student->id,
                                        'month_name'           => $rowData['الشهر'] ?? null,
                                        'evaluation'           => $rowData['التقييم'] ?? null,
                                    ]);
                                    $success++;
                                }
                            }
                            fclose($handle);

                            \Filament\Notifications\Notification::make()
                                ->title("تم الاستيراد")
                                ->body("تم استيراد {$success} صف بنجاح")
                                ->success()
                                ->send();
                        }
                    }),

                Tables\Actions\Action::make('export')
                    ->label('تصدير ملف')
                    ->color('primary')
                    ->icon('heroicon-o-arrow-up-tray')
                    ->action(function () {
                        $fileName = 'annual_evaluations_' . now()->format('Y_m_d_H_i_s') . '.csv';
                        $filePath = storage_path('app/public/' . $fileName);

                        $header  = ['الصف', 'الفصل', 'المادة', 'اسم الطالب', 'الشهر', 'التقييم'];
                        $handle  = fopen($filePath, 'w');
                        fprintf($handle, chr(0xEF) . chr(0xBB) . chr(0xBF)); // UTF-8 BOM
                        fputcsv($handle, $header);

                        $evaluations = \App\Models\AnnualEvaluation::with(['grade', 'classroom', 'subject', 'items.user'])->get();

                        foreach ($evaluations as $evaluation) {
                            foreach ($evaluation->items as $item) {
                                fputcsv($handle, [
                                    $evaluation->grade?->grade_name ?? '',
                                    $evaluation->classroom?->name   ?? '',
                                    $evaluation->subject?->name     ?? '',
                                    $item->user?->name              ?? '',
                                    $item->month_name               ?? '',
                                    $item->evaluation               ?? '',
                                ]);
                            }
                        }

                        fclose($handle);

                        return response()->download($filePath)->deleteFileAfterSend(true);
                    }),
            ])

            ->actions([
                Tables\Actions\ViewAction::make()->label('عرض'),
                Tables\Actions\EditAction::make()->label('تعديل'),
                Tables\Actions\DeleteAction::make()->label('حذف'),
            ])
            ->bulkActions([
                Tables\Actions\DeleteBulkAction::make()->label('حذف متعدد'),
            ]);
    }

    public static function getRelations(): array
    {
        return [];
    }

    public static function getPages(): array
    {
        return [
            'index'  => Pages\ListAnnualEvaluations::route('/'),
            'create' => Pages\CreateAnnualEvaluation::route('/create'),
            'edit'   => Pages\EditAnnualEvaluation::route('/{record}/edit'),
  ];
}
}