<?php

namespace App\Filament\Resources;

use App\Filament\Resources\StudentDetailResource\Pages;
use App\Models\StudentDetail;
use App\Models\Grade;
use App\Exports\StudentDetailExport;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Tables\Actions\Action;
use Filament\Tables\Enums\FiltersLayout;
use Filament\Notifications\Notification;
use Filament\Infolists;
use Filament\Infolists\Infolist;
use Maatwebsite\Excel\Facades\Excel;

class StudentDetailResource extends Resource
{
    protected static ?string $model = StudentDetail::class;
    protected static ?string $navigationLabel = 'بيانات الطلاب التفصيلية';
    protected static ?string $modelLabel = 'بيانات الطالب';
    protected static ?string $pluralModelLabel = 'بيانات الطلاب';
    protected static ?string $navigationIcon = 'heroicon-o-identification';
    protected static ?string $navigationGroup = 'إدارة الطلاب';

    public static function getNavigationBadge(): ?string
    {
        return (string) static::getModel()::count();
    }

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make('اختيار الطالب')
                    ->schema([
                        Forms\Components\Select::make('user_id')
                            ->label('اسم الطالب')
                            ->relationship('user', 'name')
                            ->searchable()
                            ->preload()
                            ->required()
                            ->createOptionForm([
                                Forms\Components\TextInput::make('name')
                                    ->label('اسم الطالب')
                                    ->required(),
                                Forms\Components\TextInput::make('email')
                                    ->label('البريد الإلكتروني')
                                    ->email(),
                            ]),
                    ]),

                Forms\Components\Section::make('بيانات الهوية')
                    ->schema([
                        Forms\Components\TextInput::make('national_id')
                            ->label('الرقم القومي')
                            ->length(14)
                            ->unique(ignoreRecord: true)
                            ->placeholder('14 رقم'),

                        Forms\Components\TextInput::make('birth_certificate_id')
                            ->label('شهادة الميلاد')
                            ->maxLength(255),

                        Forms\Components\TextInput::make('student_code')
                            ->label('كود الطالب')
                            ->unique(ignoreRecord: true)
                            ->maxLength(255),

                        Forms\Components\Select::make('gender')
                            ->label('النوع')
                            ->options([
                                'ذكر' => 'ذكر',
                                'أنثى' => 'أنثى',
                            ]),
                    ])->columns(2),

                Forms\Components\Section::make('تاريخ الميلاد')
                    ->schema([
                        Forms\Components\TextInput::make('birth_year')
                            ->label('سنة الميلاد')
                            ->numeric()
                            ->minValue(1990)
                            ->maxValue(date('Y'))
                            ->reactive()
                            ->afterStateUpdated(fn ($state, $set, $get) => self::updateBirthDate($set, $get)),

                        Forms\Components\Select::make('birth_month')
                            ->label('شهر الميلاد')
                            ->options([
                                1 => 'يناير', 2 => 'فبراير', 3 => 'مارس', 4 => 'أبريل',
                                5 => 'مايو', 6 => 'يونيو', 7 => 'يوليو', 8 => 'أغسطس',
                                9 => 'سبتمبر', 10 => 'أكتوبر', 11 => 'نوفمبر', 12 => 'ديسمبر'
                            ])
                            ->reactive()
                            ->afterStateUpdated(fn ($state, $set, $get) => self::updateBirthDate($set, $get)),

                        Forms\Components\Select::make('birth_day')
                            ->label('يوم الميلاد')
                            ->options(array_combine(range(1, 31), range(1, 31)))
                            ->reactive()
                            ->afterStateUpdated(fn ($state, $set, $get) => self::updateBirthDate($set, $get)),

                        Forms\Components\DatePicker::make('birth_date')
                            ->label('التاريخ الكامل (محسوب تلقائياً)')
                            ->disabled(),
                    ])->columns(4),

                Forms\Components\Section::make('البيانات الأكاديمية')
                    ->schema([
                        Forms\Components\Select::make('stage_id')
                            ->label('المرحلة')
                            ->relationship('stage', 'stage_name')
                            ->searchable()
                            ->preload()
                            ->reactive()
                            ->afterStateUpdated(fn ($state, callable $set) => $set('grade_id', null)),

                        Forms\Components\Select::make('grade_id')
                            ->label('الصف')
                            ->options(function (callable $get) {
                                $stageId = $get('stage_id');
                                if (!$stageId) return [];
                                return Grade::where('stage_id', $stageId)->pluck('grade_name', 'id');
                            })
                            ->searchable()
                            ->preload(),
                    ])->columns(2),

                Forms\Components\Section::make('ملاحظات')
                    ->schema([
                        Forms\Components\Textarea::make('notes')
                            ->label('ملاحظات')
                            ->rows(4)
                            ->columnSpanFull(),
                    ]),
            ]);
    }

    private static function updateBirthDate($set, $get)
    {
        $year = $get('birth_year');
        $month = $get('birth_month');
        $day = $get('birth_day');

        if ($year && $month && $day) {
            try {
                $date = date('Y-m-d', mktime(0, 0, 0, $month, $day, $year));
                $set('birth_date', $date);
            } catch (\Exception $e) {
                $set('birth_date', null);
            }
        }
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('user.name')
                    ->label('اسم الطالب')
                    ->searchable()
                    ->sortable(),

                Tables\Columns\TextColumn::make('student_code')
                    ->label('كود الطالب')
                    ->searchable()
                    ->badge()
                    ->color('primary'),

                Tables\Columns\TextColumn::make('national_id')
                    ->label('الرقم القومي')
                    ->searchable()
                    ->toggleable(),

                Tables\Columns\TextColumn::make('gender')
                    ->label('النوع')
                    ->badge()
                    ->color(fn ($state) => $state === 'أنثى' ? 'pink' : 'primary'),

                Tables\Columns\TextColumn::make('birth_date')
                    ->label('تاريخ الميلاد')
                    ->date('Y/m/d')
                    ->sortable(),

                Tables\Columns\TextColumn::make('age')
                    ->label('العمر')
                    ->getStateUsing(function ($record) {
                        if ($record->birth_date) {
                            return now()->diffInYears($record->birth_date) . ' سنة';
                        }
                        return '-';
                    })
                    ->badge()
                    ->color('success'),

                Tables\Columns\TextColumn::make('stage.stage_name')
                    ->label('المرحلة')
                    ->badge()
                    ->color('warning'),

                Tables\Columns\TextColumn::make('grade.grade_name')
                    ->label('الصف')
                    ->badge()
                    ->color('info'),

                Tables\Columns\TextColumn::make('birth_certificate_id')
                    ->label('شهادة الميلاد')
                    ->toggleable(isToggledHiddenByDefault: true),

                Tables\Columns\TextColumn::make('created_at')
                    ->label('تاريخ الإنشاء')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])

            ->filters(
                [
                    Tables\Filters\SelectFilter::make('gender')
                        ->label('النوع')
                        ->options([
                            'ذكر' => 'ذكر',
                            'أنثى' => 'أنثى',
                        ]),

                    Tables\Filters\SelectFilter::make('stage_id')
                        ->label('المرحلة')
                        ->relationship('stage', 'stage_name'),

                    Tables\Filters\SelectFilter::make('grade_id')
                        ->label('الصف')
                        ->relationship('grade', 'grade_name'),
                ],
                layout: FiltersLayout::AboveContent,
            )
            ->filtersFormColumns(3)

            ->headerActions([
                Action::make('export')
                    ->label('تصدير إلى Excel')
                    ->icon('heroicon-o-arrow-down-tray')
                    ->color('success')
                    ->action(function () {
                        return Excel::download(new StudentDetailExport, 'student-details-' . date('Y-m-d') . '.xlsx');
                    }),

                Action::make('import')
                    ->label('استيراد ملف')
                    ->color('primary')
                    ->icon('heroicon-o-arrow-up-tray')
                    ->form([
                        Forms\Components\FileUpload::make('file')
                            ->label('اختر ملف CSV')
                            ->acceptedFileTypes(['text/csv', 'application/csv'])
                            ->directory('imports')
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

                                    StudentDetail::create($rowData);
                                    $successCount++;
                                }
                                fclose($handle);

                                Notification::make()
                                    ->title('تم الاستيراد بنجاح!')
                                    ->body("تم استيراد {$successCount} سجل")
                                    ->success()
                                    ->send();
                            }
                        } catch (\Exception $e) {
                            Notification::make()
                                ->title('خطأ في الاستيراد!')
                                ->body('حدث خطأ: ' . $e->getMessage())
                                ->danger()
                                ->send();
                        }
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
            ])
            ->emptyStateActions([
                Tables\Actions\CreateAction::make(),
            ]);
    }

    public static function infolist(Infolist $infolist): Infolist
    {
        return $infolist
            ->schema([
                Infolists\Components\Section::make('البيانات الأساسية')
                    ->schema([
                        Infolists\Components\TextEntry::make('user.name')
                            ->label('اسم الطالب')
                            ->size('lg')
                            ->weight('bold'),
                        Infolists\Components\TextEntry::make('student_code')
                            ->label('كود الطالب')
                            ->badge()
                            ->color('primary'),
                        Infolists\Components\TextEntry::make('gender')
                            ->label('النوع')
                            ->badge()
                            ->color(fn ($state) => $state === 'أنثى' ? 'pink' : 'primary'),
                    ])->columns(3),

                Infolists\Components\Section::make('بيانات الهوية')
                    ->schema([
                        Infolists\Components\TextEntry::make('national_id')
                            ->label('الرقم القومي')
                            ->placeholder('غير محدد'),
                        Infolists\Components\TextEntry::make('birth_certificate_id')
                            ->label('شهادة الميلاد')
                            ->placeholder('غير محدد'),
                    ])->columns(2),

                Infolists\Components\Section::make('تاريخ الميلاد والعمر')
                    ->schema([
                        Infolists\Components\TextEntry::make('birth_date')
                            ->label('تاريخ الميلاد')
                            ->date('Y/m/d')
                            ->placeholder('غير محدد'),
                        Infolists\Components\TextEntry::make('birth_year')
                            ->label('سنة الميلاد'),
                        Infolists\Components\TextEntry::make('birth_month')
                            ->label('شهر الميلاد')
                            ->formatStateUsing(fn ($state) => match($state) {
                                1 => 'يناير', 2 => 'فبراير', 3 => 'مارس', 4 => 'أبريل',
                                5 => 'مايو', 6 => 'يونيو', 7 => 'يوليو', 8 => 'أغسطس',
                                9 => 'سبتمبر', 10 => 'أكتوبر', 11 => 'نوفمبر', 12 => 'ديسمبر',
                                default => '-'
                            }),
                        Infolists\Components\TextEntry::make('birth_day')
                            ->label('يوم الميلاد'),
                        Infolists\Components\TextEntry::make('age')
                            ->label('العمر')
                            ->getStateUsing(function ($record) {
                                if ($record->birth_date) {
                                    return now()->diffInYears($record->birth_date) . ' سنة';
                                }
                                return '-';
                            })
                            ->badge()
                            ->color('success'),
                    ])->columns(3),

                Infolists\Components\Section::make('البيانات الأكاديمية')
                    ->schema([
                        Infolists\Components\TextEntry::make('stage.stage_name')
                            ->label('المرحلة')
                            ->badge()
                            ->color('warning'),
                        Infolists\Components\TextEntry::make('grade.grade_name')
                            ->label('الصف')
                            ->badge()
                            ->color('info'),
                    ])->columns(2),

                Infolists\Components\Section::make('ملاحظات')
                    ->schema([
                        Infolists\Components\TextEntry::make('notes')
                            ->label('ملاحظات')
                            ->placeholder('لا توجد ملاحظات')
                            ->columnSpanFull(),
                    ])
                    ->collapsible(),

                Infolists\Components\Section::make('معلومات النظام')
                    ->schema([
                        Infolists\Components\TextEntry::make('created_at')
                            ->label('تاريخ الإنشاء')
                            ->dateTime('d/m/Y - h:i A'),
                        Infolists\Components\TextEntry::make('updated_at')
                            ->label('تاريخ التحديث')
                            ->dateTime('d/m/Y - h:i A'),
                    ])->columns(2)
                    ->collapsible()
                    ->collapsed(),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index'  => Pages\ListStudentDetails::route('/'),
            'create' => Pages\CreateStudentDetail::route('/create'),
            'view'   => Pages\ViewStudentDetail::route('/{record}'),
            'edit'   => Pages\EditStudentDetail::route('/{record}/edit'),
        ];
    }
}
