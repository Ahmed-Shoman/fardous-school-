<?php

namespace App\Filament\Resources;

use App\Filament\Resources\MonthlyExamResource\Pages;
use App\Models\MonthlyExam;
use App\Models\MonthlyExamItem;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Tables\Actions\Action;
use Filament\Tables\Enums\FiltersLayout;
use Filament\Notifications\Notification;

class MonthlyExamResource extends Resource
{
    protected static ?string $model = MonthlyExam::class;

    protected static bool $shouldRegisterNavigation=false;


    protected static ?string $navigationLabel = 'امتحانات الشهر';

    protected static ?string $navigationIcon = 'heroicon-o-clipboard-document';

    protected static ?string $navigationGroup = 'التقييمات';

    public static function getNavigationBadge(): ?string
    {
        return (string) static::getModel()::count();
    }

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make('بيانات الامتحان')
                    ->columns(3)
                    ->schema([
                        Forms\Components\Select::make('grade_id')
                            ->label('الصف')
                            ->relationship('grade', 'grade_name')
                            ->required()
                            ->searchable()
                            ->live()
                            ->createOptionForm([
                                Forms\Components\TextInput::make('grade_name')
                                    ->label('اسم الصف')
                                    ->required(),
                            ]),

                        Forms\Components\Select::make('classroom_id')
                            ->label('الفصل')
                            ->relationship('classroom', 'name')
                            ->required()
                            ->searchable()
                            ->live()
                            ->createOptionForm([
                                Forms\Components\TextInput::make('name')
                                    ->label('اسم الفصل')
                                    ->required(),
                            ]),

                        Forms\Components\Select::make('subject_id')
                            ->label('المادة')
                            ->relationship('subject', 'name')
                            ->required()
                            ->searchable()
                            ->createOptionForm([
                                Forms\Components\TextInput::make('name')
                                    ->label('اسم المادة')
                                    ->required(),
                                Forms\Components\TextInput::make('code')
                                    ->label('كود المادة'),
                            ]),
                    ]),

                Forms\Components\Section::make('درجات الطلاب')
                    ->schema([
                        Forms\Components\Repeater::make('items')
                            ->label('الطلاب والدرجات')
                            ->relationship('items')
                            ->columns(3)
                            ->addActionLabel('إضافة طالب')
                            ->schema([
                                Forms\Components\Select::make('user_id')
                                    ->label('الطالب')
                                    ->required()
                                    ->searchable()
                                    ->options(function (Forms\Get $get) {
                                        $gradeId = $get('../../grade_id') ?? $get('../grade_id') ?? $get('grade_id');
                                        $classroomId = $get('../../classroom_id') ?? $get('../classroom_id') ?? $get('classroom_id');

                                        if (!$gradeId || !$classroomId) {
                                            return [];
                                        }

                                        return \App\Models\User::where('grade_id', $gradeId)
                                            ->where('classroom_id', $classroomId)
                                            ->pluck('name', 'id');
                                    })
                                    ->createOptionForm([
                                        Forms\Components\TextInput::make('name')
                                            ->label('اسم الطالب')
                                            ->required(),
                                        Forms\Components\Select::make('grade_id')
                                            ->label('الصف')
                                            ->relationship('grade', 'grade_name')
                                            ->required(),
                                        Forms\Components\Select::make('classroom_id')
                                            ->label('الفصل')
                                            ->relationship('classroom', 'name')
                                            ->required(),
                                    ]),

                                Forms\Components\TextInput::make('month_name')
                                    ->label('الشهر')
                                    ->placeholder('مثال: أكتوبر')
                                    ->required(),

                                Forms\Components\TextInput::make('mark')
                                    ->label('الدرجة')
                                    ->numeric()
                                    ->default(0)
                                    ->nullable(),
                            ]),
                    ]),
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

                Tables\Columns\TextColumn::make('subject.name')
                    ->label('المادة')
                    ->sortable()
                    ->searchable(),

                Tables\Columns\TextColumn::make('items_count')
                    ->counts('items')
                    ->label('عدد الطلاب'),

                Tables\Columns\TextColumn::make('created_at')
                    ->label('تاريخ التسجيل')
                    ->dateTime('d/m/Y H:i'),
            ])
            ->filters(
                [
                    Tables\Filters\SelectFilter::make('grade_id')
                        ->label('الصف')
                        ->relationship('grade', 'grade_name'),

                    Tables\Filters\SelectFilter::make('classroom_id')
                        ->label('الفصل')
                        ->relationship('classroom', 'name'),

                    Tables\Filters\SelectFilter::make('subject_id')
                        ->label('المادة')
                        ->relationship('subject', 'name'),

                    Tables\Filters\Filter::make('month_name')
                        ->form([
                            Forms\Components\TextInput::make('month_name')->label('الشهر'),
                        ])
                        ->query(function ($query, array $data) {
                            $month = $data['month_name'] ?? null;

                            return $query->when($month, function ($q) use ($month) {
                                $q->whereHas('items', function ($subQ) use ($month) {
                                    $subQ->where('month_name', $month);
                                });
                            });
                        }),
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
                            ->directory('imports')
                            ->required(),
                    ])
                    ->action(function (array $data) {

                        $storedPath = $data['file'];
                        $filePath = storage_path('app/public/' . $storedPath);

                        if (! $storedPath || ! file_exists($filePath)) {
                            Notification::make()
                                ->title('فشل الاستيراد')
                                ->body('لم يتم العثور على الملف')
                                ->danger()
                                ->send();
                            return;
                        }

                        if (($handle = fopen($filePath, 'r')) !== false) {
                            $header = fgetcsv($handle);
                            $header = array_map('trim', $header);
                            $success = 0;

                            while (($row = fgetcsv($handle)) !== false) {
                                if (empty(array_filter($row))) {
                                    continue;
                                }

                                $rowData = @array_combine($header, $row);
                                if (! $rowData) {
                                    continue;
                                }

                                $grade = \App\Models\Grade::firstOrCreate([
                                    'grade_name' => $rowData['الصف'] ?? 'غير محدد',
                                ]);

                                $classroom = \App\Models\Classroom::firstOrCreate([
                                    'name' => $rowData['الفصل'] ?? 'غير محدد',
                                ]);

                                $subject = \App\Models\Subject::firstOrCreate([
                                    'name' => $rowData['المادة'] ?? 'غير محدد',
                                ]);

                                $exam = MonthlyExam::firstOrCreate([
                                    'grade_id' => $grade->id,
                                    'classroom_id' => $classroom->id,
                                    'subject_id' => $subject->id,
                                ]);

                                $studentName = $rowData['اسم الطالب'] ?? '';
                                $student = \App\Models\User::where('name', $studentName)->first();

                                if ($student) {
                                    MonthlyExamItem::create([
                                        'monthly_exam_id' => $exam->id,
                                        'user_id'        => $student->id,
                                        'month_name'     => $rowData['الشهر'] ?? null,
                                        'mark'           => is_numeric($rowData['الدرجة'] ?? null) ? (float) $rowData['الدرجة'] : 0,
                                    ]);
                                    $success++;
                                }
                            }

                            fclose($handle);

                            Notification::make()
                                ->title('تم الاستيراد')
                                ->body("تم استيراد {$success} صف بنجاح")
                                ->success()
                                ->send();
                        }
                    }),

                Action::make('export')
                    ->label('تصدير ملف')
                    ->color('primary')
                    ->icon('heroicon-o-arrow-up-tray')
                    ->action(function () {
                        $fileName = 'monthly_exams_' . now()->format('Y_m_d_H_i_s') . '.csv';
                        $filePath = storage_path('app/public/' . $fileName);

                        $header = ['الصف', 'الفصل', 'المادة', 'اسم الطالب', 'الشهر', 'الدرجة'];
                        $handle = fopen($filePath, 'w');

                        fprintf($handle, chr(0xEF) . chr(0xBB) . chr(0xBF));
                        fputcsv($handle, $header);

                        $exams = MonthlyExam::with(['grade', 'classroom', 'subject', 'items.user'])->get();

                        foreach ($exams as $exam) {
                            foreach ($exam->items as $item) {
                                fputcsv($handle, [
                                    $exam->grade?->grade_name ?? '',
                                    $exam->classroom?->name ?? '',
                                    $exam->subject?->name ?? '',
                                    $item->user?->name ?? '',
                                    $item->month_name ?? '',
                                    $item->mark ?? 0,
                                ]);
                            }
                        }

                        fclose($handle);

                        return response()->download($filePath)->deleteFileAfterSend(true);
                    }),
            ])
            ->actions([
                Tables\Actions\ViewAction::make(),
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ]);
    }

    public static function getRelations(): array
    {
        return [];
    }

    public static function getPages(): array
    {
        return [
            'index'  => Pages\ListMonthlyExams::route('/'),
            'create' => Pages\CreateMonthlyExam::route('/create'),
            'edit'   => Pages\EditMonthlyExam::route('/{record}/edit'),
        ];
    }
}