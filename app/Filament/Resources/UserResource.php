<?php

namespace App\Filament\Resources;

use Filament\Forms;
use App\Models\User;
use Filament\Tables;
use App\Models\Grade;
use App\Models\Stage;
use Filament\Forms\Form;
use App\Models\Classroom;
use Filament\Tables\Table;
use Filament\Resources\Resource;
use Filament\Forms\Components\Wizard;
use Illuminate\Validation\Rules\Numeric;
use Filament\Forms\Components\Wizard\Step;
use Doctrine\DBAL\Driver\Mysqli\Initializer\Options;
use Filament\Infolists;
use Filament\Infolists\Infolist;
use App\Exports\UserExport;
use Maatwebsite\Excel\Facades\Excel;
use Filament\Tables\Actions\Action;

class UserResource extends Resource
{
    protected static ?string $model = User::class;

    protected static ?string $navigationIcon = 'heroicon-o-user-group';
    protected static ?string $navigationLabel = 'الطلاب';

    protected static ?string $pluralModelLabel = 'الطلاب';
    protected static ?string $modelLabel = 'طالب';

    protected static ?int $navigationSort = 0;

    public static function getNavigationBadge(): ?string
    {
        return (string) static::getModel()::count();
    }
    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Wizard::make([
                    Step::make('بيانات الطالب ')->schema([
                        Forms\Components\TextInput::make('name')
                            ->label('الاسم')
                            ->required()
                            ->maxLength(50)
                            ->validationMessages([
                                'required' => 'الاسم مطلوب',
                                'max' => 'الاسم يجب ألا يتجاوز 50 حرف',
                            ]),

                        Forms\Components\TextInput::make('national_id')
                            ->label('الرقم القومي')
                            ->required()
                            ->maxLength(14)
                            ->minLength(14)
                            ->numeric()
                            ->unique(ignoreRecord: true)
                            ->live(onBlur: true)
                            ->afterStateUpdated(function ($state, callable $set) {
                                if (strlen($state) === 14) {

                                    $century = $state[0] == '2' ? 1900 : 2000;
                                    $year  = $century + intval(substr($state, 1, 2));
                                    $month = intval(substr($state, 3, 2));
                                    $day   = intval(substr($state, 5, 2));

                                    $birthDate = null;
                                    if (checkdate($month, $day, $year)) {
                                        $birthDate = sprintf('%04d-%02d-%02d', $year, $month, $day);
                                    }

                                    $genderDigit = intval(substr($state, 12, 1));
                                    $gender = $genderDigit % 2 === 0 ? 'أنثى' : 'ذكر';

                                    $govCode = intval(substr($state, 7, 2));
                                    $governorates = [
                                        1 => 'القاهرة',
                                        2 => 'الإسكندرية',
                                        3 => 'بورسعيد',
                                        4 => 'السويس',
                                        11 => 'دمياط',
                                        12 => 'الدقهلية',
                                        13 => 'الشرقية',
                                        14 => 'القليوبية',
                                        15 => 'كفر الشيخ',
                                        16 => 'الغربية',
                                        17 => 'المنوفية',
                                        18 => 'البحيرة',
                                        19 => 'الإسماعيلية',
                                        21 => 'الجيزة',
                                        22 => 'بني سويف',
                                        23 => 'الفيوم',
                                        24 => 'المنيا',
                                        25 => 'أسيوط',
                                        26 => 'سوهاج',
                                        27 => 'قنا',
                                        28 => 'أسوان',
                                        29 => 'الأقصر',
                                        31 => 'البحر الأحمر',
                                        32 => 'الوادى الجديد',
                                        33 => 'مطروح',
                                        34 => 'شمال سيناء',
                                        35 => 'جنوب سيناء',
                                    ];
                                    $governorate = $governorates[$govCode] ?? null;

                                    $set('birth_date', $birthDate);
                                    $set('gender', $gender);
                                    $set('governorate', $governorate);
                                }
                            }),

                        Forms\Components\DatePicker::make('birth_date')
                            ->label('تاريخ الميلاد')
                            ->disabled()
                            ->dehydrated(true),

                        Forms\Components\TextInput::make('gender')
                            ->label('النوع')
                            ->disabled()
                            ->dehydrated(true),

                        Forms\Components\TextInput::make('governorate')
                            ->label('المحافظة')
                            ->disabled()
                            ->dehydrated(true),

                        Forms\Components\TextInput::make('email')
                            ->label('البريد الإلكتروني')
                            ->email()
                            ->unique(ignoreRecord: true)
                            ->validationMessages([
                                'email' => 'البريد الإلكتروني غير صحيح',
                                'unique' => 'هذا البريد الإلكتروني مسجل مسبقاً',
                            ])
                            ->disabled(fn($livewire) => $livewire instanceof \Filament\Resources\Pages\EditRecord)
                            ->dehydrated(fn($livewire) => !($livewire instanceof \Filament\Resources\Pages\EditRecord))
                            ->hidden(fn($livewire) => $livewire instanceof \Filament\Resources\Pages\ViewRecord),

                        Forms\Components\TextInput::make('code')
                            ->label('الكود')
                            ->numeric()
                            ->minValue(1)
                            ->required()
                            ->unique(ignoreRecord: true)
                            ->validationMessages([
                                'required' => 'الكود مطلوب',
                                'numeric' => 'الكود يجب أن يكون رقم',
                                'min' => 'الكود يجب أن يكون أكبر من صفر',
                                'unique' => 'هذا الكود مسجل مسبقاً',
                            ]),

                        Forms\Components\Select::make('stage_id')
                            ->label('المرحلة')
                            ->options(Stage::pluck('stage_name', 'id')->toArray())
                            ->reactive()
                            ->live(debounce: 300)
                            ->afterStateUpdated(fn(callable $set) => $set('grade_id', null))
                            ->required(),

                        Forms\Components\Select::make('grade_id')
                            ->label('الصف')
                            ->options(function (callable $get) {
                                $stageId = $get('stage_id');
                                if (!$stageId) {
                                    return [];
                                }
                                return Grade::where('stage_id', $stageId)->pluck('grade_name', 'id')->toArray();
                            })
                            ->reactive()
                            ->live(debounce: 300)
                            ->afterStateUpdated(fn(callable $set) => $set('classroom_id', null))
                            ->required(),

                        Forms\Components\Select::make('classroom_id')
                            ->label('الفصل')
                            ->options(function (callable $get) {
                                $gradeId = $get('grade_id');
                                if (!$gradeId) {
                                    return [];
                                }
                                return Classroom::where('grade_id', $gradeId)->pluck('name', 'id')->toArray();
                            })
                            ->required()
                            ->reactive()
                            ->live(debounce: 300),

                        Forms\Components\Select::make('religion')
                            ->label('الديانة')
                            ->options([
                                'مسلم' => 'مسلم',
                                'مسيحي' => 'مسيحي',
                            ])
                            ->required()
                            ->native(false),

                        Forms\Components\Select::make('status')
                            ->label('حالة القيد')
                            ->options([
                                'new' => 'مستجد',
                                'enrolled' => 'مقيد',
                                'transferred' => 'منقول',
                                'repeating' => 'دور تانى',
                                'suspended' => 'موقوف قيده',
                                'expelled' => 'مفصول',
                            ])
                            ->required()
                            ->native(false)
                            ->live(onBlur: true)
                            ->afterStateUpdated(function ($state, callable $get, callable $set) {
                                if ($state === 'transferred') {
                                    $currentGradeId = $get('grade_id');
                                    $currentStageId = $get('stage_id');

                                    if (!$currentGradeId || !$currentStageId) {
                                        \Filament\Notifications\Notification::make()
                                            ->title(' خطأ')
                                            ->body('يرجى تحديد الصف والمرحلة أولاً')
                                            ->danger()
                                            ->send();
                                        return;
                                    }

                                    $currentGrade = \App\Models\Grade::find($currentGradeId);
                                    $currentStage = \App\Models\Stage::find($currentStageId);

                                    if (!$currentGrade || !$currentStage) {
                                        \Filament\Notifications\Notification::make()
                                            ->title(' خطأ')
                                            ->body('لم نتمكن من العثور على بيانات الصف أو المرحلة')
                                            ->danger()
                                            ->send();
                                        return;
                                    }


                                    $lastGrades = [
                                        'المرحلة الابتدائية' => 'السادس',
                                        'المرحلة الإعدادية' => 'الثالث',
                                        'المرحلة الثانوية' => 'الثالث',
                                    ];

                                    $isLastGrade = isset($lastGrades[$currentStage->stage_name]) &&
                                        str_contains($currentGrade->grade_name, $lastGrades[$currentStage->stage_name]);

                                    if ($isLastGrade) {

                                        $stageOrder = [
                                            'المرحلة الابتدائية' => 'المرحلة الإعدادية',
                                            'المرحلة الإعدادية' => 'المرحلة الثانوية',
                                        ];

                                        $nextStageName = $stageOrder[$currentStage->stage_name] ?? null;

                                        if ($nextStageName) {
                                            $nextStage = \App\Models\Stage::where('stage_name', 'LIKE', "%{$nextStageName}%")->first();

                                            if ($nextStage) {
                                                $firstGrade = \App\Models\Grade::where('stage_id', $nextStage->id)
                                                    ->orderBy('id', 'asc')
                                                    ->first();

                                                if ($firstGrade) {
                                                    $set('stage_id', $nextStage->id);
                                                    $set('grade_id', $firstGrade->id);
                                                    $set('classroom_id', null);
                                                    $set('status', 'enrolled');

                                                    \Filament\Notifications\Notification::make()
                                                        ->title('تم تغيير الصف تلقائياً')
                                                        ->body("تم نقل الطالب من {$currentStage->stage_name} - {$currentGrade->grade_name} إلى {$nextStage->stage_name} - {$firstGrade->grade_name} وتم تغيير الحالة إلى مقيد")
                                                        ->success()
                                                        ->send();
                                                }
                                            } else {
                                                \Filament\Notifications\Notification::make()
                                                    ->title(' تنبيه')
                                                    ->body("لم يتم العثور على المرحلة التالية: {$nextStageName}")
                                                    ->warning()
                                                    ->send();
                                            }
                                        } else {

                                            \Filament\Notifications\Notification::make()
                                                ->title(' تخرج الطالب')
                                                ->body("الطالب في آخر مرحلة دراسية - تم تخرجه")
                                                ->success()
                                                ->send();
                                        }
                                    } else {

                                        $grades = \App\Models\Grade::where('stage_id', $currentStage->id)
                                            ->orderBy('id', 'asc')
                                            ->get();

                                        $currentIndex = null;
                                        foreach ($grades as $index => $grade) {
                                            if ($grade->id === $currentGrade->id) {
                                                $currentIndex = $index;
                                                break;
                                            }
                                        }

                                        if ($currentIndex !== null && $currentIndex < $grades->count() - 1) {
                                            $nextGrade = $grades[$currentIndex + 1];

                                            $set('grade_id', $nextGrade->id);
                                            $set('classroom_id', null);
                                            $set('status', 'enrolled');

                                            \Filament\Notifications\Notification::make()
                                                ->title('تم تغيير الصف تلقائياً')
                                                ->body("تم نقل الطالب من {$currentGrade->grade_name} إلى {$nextGrade->grade_name} وتم تغيير الحالة إلى مقيد")
                                                ->success()
                                                ->send();
                                        }
                                    }
                                }
                            }),
                    ])->columns(3),

                    Step::make('بيانات ولي الأمر')->schema([
                        Forms\Components\Section::make('بيانات الأب')
                            ->schema([
                                Forms\Components\TextInput::make('father_name')
                                    ->label('اسم الأب')
                                    ->live(onBlur: true)
                                    ->afterStateUpdated(function ($state, callable $set, callable $get) {
                                        if ($state && !$get('guardian_name')) {
                                            $set('guardian_name', $state);
                                            $set('guardian_relation', 'الأب');
                                        }
                                    }),
                                Forms\Components\TextInput::make('father_national_id')
                                    ->label('الرقم القومي للأب')
                                    ->maxLength(14)
                                    ->minLength(14)
                                    ->numeric()
                                    ->live(onBlur: true)
                                    ->afterStateUpdated(function ($state, callable $set, callable $get) {
                                        if ($state && !$get('guardian_national_id')) {
                                            $set('guardian_national_id', $state);
                                        }
                                    }),

                                Forms\Components\TextInput::make('father_job')
                                    ->label('عمل الأب')
                                    ->live(onBlur: true)
                                    ->afterStateUpdated(function ($state, callable $set, callable $get) {
                                        if ($state && !$get('guardian_job')) {
                                            $set('guardian_job', $state);
                                        }
                                    }),

                                Forms\Components\TextInput::make('father_phone')
                                    ->label('تليفون الأب')
                                    ->maxLength(11)
                                    ->minLength(11)
                                    ->numeric(),

                                Forms\Components\TextInput::make('father_qualification')
                                    ->label('مؤهل الأب')
                                    ->live(onBlur: true)
                                    ->afterStateUpdated(function ($state, callable $set, callable $get) {
                                        if ($state && !$get('guardian_qualification')) {
                                            $set('guardian_qualification', $state);
                                        }
                                    }),

                                Forms\Components\TextInput::make('educational_guardianship')
                                    ->label('الولاية التعليمية'),

                                Forms\Components\TextInput::make('reason_guardianship')
                                    ->label('سبب الولاية التعليمية'),

                                Forms\Components\TextInput::make('father_address')
                                    ->label('عنوان الأب')
                                    ->columnSpanFull()
                                    ->live(onBlur: true)
                                    ->afterStateUpdated(function ($state, callable $set, callable $get) {
                                        if ($state && !$get('guardian_address')) {
                                            $set('guardian_address', $state);
                                        }
                                    }),
                            ])->columns(2),

                        Forms\Components\Section::make('بيانات الأم')
                            ->schema([
                                Forms\Components\TextInput::make('mother_name')
                                    ->label('اسم الأم'),

                                Forms\Components\TextInput::make('mother_national_id')
                                    ->label('الرقم القومي للأم')
                                    ->maxLength(14)
                                    ->minLength(14)
                                    ->numeric(),

                                Forms\Components\TextInput::make('mother_qualification')
                                    ->label('مؤهل الأم'),

                                Forms\Components\TextInput::make('mother_job')
                                    ->label('وظيفة الأم'),

                                Forms\Components\TextInput::make('mother_phone')
                                    ->label('تليفون الأم')
                                    ->maxLength(11)
                                    ->minLength(11)
                                    ->numeric(),

                                Forms\Components\TextInput::make('mother_address')
                                    ->label('عنوان الأم')
                                    ->columnSpanFull(),
                            ])->columns(2),

                        Forms\Components\Section::make('بيانات ولي الأمر')
                            ->description('يتم ملء البيانات تلقائياً من بيانات الأب')
                            ->schema([
                                Forms\Components\TextInput::make('guardian_name')
                                    ->label('اسم ولي الأمر'),

                                Forms\Components\TextInput::make('guardian_relation')
                                    ->label('صفته'),

                                Forms\Components\TextInput::make('guardian_national_id')
                                    ->label('الرقم القومي')
                                    ->maxLength(14)
                                    ->minLength(14)
                                    ->numeric(),

                                Forms\Components\TextInput::make('guardian_qualification')
                                    ->label('المؤهل'),

                                Forms\Components\TextInput::make('guardian_job')
                                    ->label('الوظيفة'),

                                Forms\Components\TextInput::make('guardian_address')
                                    ->label('العنوان')
                                    ->columnSpanFull(),
                            ])->columns(2),
                    ])->columns(1),

                    Step::make('بيانات إضافية')->schema([
                        Forms\Components\Section::make('الدراسة')
                            ->schema([
                                Forms\Components\TextInput::make('school_transfers')
                                    ->label('التحويلات المدرسية'),

                                Forms\Components\TextInput::make('reading_books')
                                    ->label('القراءة والكتب'),

                                Forms\Components\TextInput::make('math')
                                    ->label('الحساب'),

                                Forms\Components\TextInput::make('reading_program')
                                    ->label('برنامج القرائية'),

                                Forms\Components\TextInput::make('first_language')
                                    ->label('اللغة الأجنبية'),

                                Forms\Components\TextInput::make('second_language')
                                    ->label('اللغة الثانية'),

                                Forms\Components\TextInput::make('exemptions')
                                    ->label('الإعفاءات'),
                            ])->columns(2),

                        Forms\Components\Section::make('الرسوم')
                            ->schema([
                                Forms\Components\TextInput::make('school_fees')
                                    ->label('الرسوم المدرسية'),

                                Forms\Components\TextInput::make('payment_receipt_number')
                                    ->label('رقم قسيمة سداد المصروفات'),

                                Forms\Components\DatePicker::make('payment_date')
                                    ->label('تاريخ السداد'),

                                Forms\Components\TextInput::make('payment_amount')
                                    ->label('مبلغ السداد')
                                    ->numeric(),
                            ])->columns(2),

                        Forms\Components\Section::make('الحالات الخاصة والجنسية')
                            ->schema([
                                Forms\Components\TextInput::make('special_case1')
                                    ->label('الحالة الخاصة 1'),

                                Forms\Components\TextInput::make('special_case2')
                                    ->label('الحالة الخاصة 2'),

                                Forms\Components\TextInput::make('special_case3')
                                    ->label('الحالة الخاصة 3'),

                                Forms\Components\TextInput::make('special_case4')
                                    ->label('الحالة الخاصة 4'),

                                Forms\Components\TextInput::make('original_nationality')
                                    ->label('الجنسية الأصلية'),

                                Forms\Components\TextInput::make('country_from')
                                    ->label('الدولة القادم منها'),

                                Forms\Components\TextInput::make('other_nationality')
                                    ->label('جنسية أخرى'),
                            ])->columns(2),
                    ])->columns(1),
                ])
                    ->skippable()
                    ->columnSpanFull(),
            ]);
    }

    public static function infolist(Infolist $infolist): Infolist
    {
        return $infolist
            ->schema([
                Infolists\Components\Section::make('البيانات الشخصية')
                    ->schema([
                        Infolists\Components\TextEntry::make('name')
                            ->label('الاسم')
                            ->icon('heroicon-o-user')
                            ->weight('bold')
                            ->size('lg'),

                        Infolists\Components\TextEntry::make('code')
                            ->label('كود الطالب')
                            ->icon('heroicon-o-identification')
                            ->badge()
                            ->color('primary')
                            ->copyable()
                            ->default('غير محدد'),

                        Infolists\Components\TextEntry::make('national_id')
                            ->label('الرقم القومي')
                            ->icon('heroicon-o-credit-card')
                            ->badge()
                            ->color('success')
                            ->copyable()
                            ->default('غير محدد'),

                        Infolists\Components\TextEntry::make('email')
                            ->label('البريد الإلكتروني')
                            ->icon('heroicon-o-envelope')
                            ->copyable(),

                        Infolists\Components\TextEntry::make('phone')
                            ->label('رقم الهاتف')
                            ->icon('heroicon-o-phone')
                            ->copyable(),

                        Infolists\Components\TextEntry::make('gender')
                            ->label('النوع')
                            ->badge()
                            ->color(fn(string $state): string => match ($state) {
                                'male' => 'info',
                                'female' => 'danger',
                                default => 'gray',
                            }),

                        Infolists\Components\TextEntry::make('birth_date')
                            ->label('تاريخ الميلاد')
                            ->date('d/m/Y')
                            ->icon('heroicon-o-cake'),

                        Infolists\Components\TextEntry::make('religion')
                            ->label('الديانة'),
                    ])->columns(2),

                Infolists\Components\Section::make('البيانات الدراسية')
                    ->schema([
                        Infolists\Components\TextEntry::make('stage.stage_name')
                            ->label('المرحلة')
                            ->icon('heroicon-o-academic-cap')
                            ->badge()
                            ->color('warning'),

                        Infolists\Components\TextEntry::make('grade.grade_name')
                            ->label('الصف')
                            ->icon('heroicon-o-book-open')
                            ->badge()
                            ->color('info'),

                        Infolists\Components\TextEntry::make('classroom.name')
                            ->label('الفصل')
                            ->icon('heroicon-o-building-office-2')
                            ->badge()
                            ->color('success'),
                    ])->columns(3),

                Infolists\Components\Section::make('بيانات ولي الأمر')
                    ->schema([
                        Infolists\Components\TextEntry::make('father_name')
                            ->label('اسم الأب')
                            ->icon('heroicon-o-user'),

                        Infolists\Components\TextEntry::make('father_phone')
                            ->label('هاتف الأب')
                            ->icon('heroicon-o-phone')
                            ->copyable(),

                        Infolists\Components\TextEntry::make('father_email')
                            ->label('بريد الأب')
                            ->icon('heroicon-o-envelope')
                            ->copyable(),

                        Infolists\Components\TextEntry::make('guardian_name')
                            ->label('اسم ولي الأمر'),
                    ])->columns(2),

                Infolists\Components\Section::make('العنوان')
                    ->schema([
                        Infolists\Components\TextEntry::make('address')
                            ->label('العنوان')
                            ->icon('heroicon-o-map-pin')
                            ->columnSpanFull(),
                    ]),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('code')
                    ->label('الكود')
                    ->searchable()
                    ->sortable()
                    ->badge()
                    ->color('primary'),
                Tables\Columns\TextColumn::make('name')
                    ->label('الاسم')
                    ->searchable()
                    ->sortable()
                    ->weight('bold'),
                Tables\Columns\TextColumn::make('national_id')
                    ->label('الرقم القومي')
                    ->searchable()
                    ->copyable()
                    ->toggleable(),
                Tables\Columns\TextColumn::make('gender')
                    ->label('النوع')
                    ->badge()
                    ->color(fn(string $state): string => match ($state) {
                        'ذكر' => 'info',
                        'أنثى' => 'danger',
                        default => 'gray',
                    })
                    ->toggleable(),
                Tables\Columns\TextColumn::make('birth_date')
                    ->label('تاريخ الميلاد')
                    ->date('d/m/Y')
                    ->sortable()
                    ->toggleable(),
                Tables\Columns\TextColumn::make('religion')
                    ->label('الديانة')
                    ->badge()
                    ->color('success')
                    ->toggleable(),
                Tables\Columns\TextColumn::make('stage.stage_name')
                    ->label('المرحلة')
                    ->searchable()
                    ->sortable()
                    ->badge()
                    ->color('warning'),
                Tables\Columns\TextColumn::make('grade.grade_name')
                    ->label('الصف')
                    ->searchable()
                    ->sortable()
                    ->badge()
                    ->color('info'),
                Tables\Columns\TextColumn::make('classroom.name')
                    ->label('الفصل')
                    ->searchable()
                    ->sortable()
                    ->badge()
                    ->color('success'),
                Tables\Columns\TextColumn::make('status')
                    ->label('حالة القيد')
                    ->formatStateUsing(fn(string $state): string => match ($state) {
                        'new' => 'مستجد',
                        'enrolled' => 'مقيد',
                        'transferred' => 'منقول',
                        'repeating' => 'دور تانى',
                        'suspended' => 'موقوف قيده',
                        'expelled' => 'مفصول',
                        default => $state,
                    })
                    ->badge()
                    ->color(fn(string $state): string => match ($state) {
                        'new' => 'success',
                        'enrolled' => 'info',
                        'transferred' => 'warning',
                        'repeating' => 'warning',
                        'suspended' => 'danger',
                        'expelled' => 'danger',
                        default => 'gray',
                    })
                    ->sortable(),
                Tables\Columns\TextColumn::make('governorate')
                    ->label('المحافظة')
                    ->searchable()
                    ->toggleable(isToggledHiddenByDefault: true),
                Tables\Columns\TextColumn::make('father_name')
                    ->label('اسم الأب')
                    ->searchable()
                    ->toggleable(isToggledHiddenByDefault: true),
                Tables\Columns\TextColumn::make('father_phone')
                    ->label('هاتف الأب')
                    ->searchable()
                    ->copyable()
                    ->toggleable(),
                Tables\Columns\TextColumn::make('mother_name')
                    ->label('اسم الأم')
                    ->searchable()
                    ->toggleable(isToggledHiddenByDefault: true),
                Tables\Columns\TextColumn::make('mother_phone')
                    ->label('هاتف الأم')
                    ->searchable()
                    ->copyable()
                    ->toggleable(isToggledHiddenByDefault: true),
                Tables\Columns\TextColumn::make('guardian_name')
                    ->label('ولي الأمر')
                    ->searchable()
                    ->toggleable(isToggledHiddenByDefault: true),
                Tables\Columns\TextColumn::make('payment_amount')
                    ->label('مبلغ المصروفات')
                    ->money('EGP')
                    ->sortable()
                    ->toggleable(),
                Tables\Columns\TextColumn::make('payment_date')
                    ->label('تاريخ السداد')
                    ->date('d/m/Y')
                    ->sortable()
                    ->toggleable(),
                Tables\Columns\TextColumn::make('email')
                    ->label('البريد الإلكتروني')
                    ->searchable()
                    ->copyable()
                    ->toggleable(isToggledHiddenByDefault: true),
                Tables\Columns\ToggleColumn::make('is_active')
                    ->label('تنشيط/إلغاء')
                    ->onColor('success')
                    ->offColor('danger'),
                Tables\Columns\TextColumn::make('created_at')
                    ->label('تاريخ التسجيل')
                    ->dateTime('d/m/Y H:i')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([])
            ->actions([
                Tables\Actions\ViewAction::make()->label('عرض'),
                Tables\Actions\EditAction::make()->label('تعديل'),
                Tables\Actions\DeleteAction::make()->label('حذف'),
            ])
            ->bulkActions([
                Tables\Actions\BulkAction::make('export_selected')
                    ->label('تصدير المحدد')
                    ->icon('heroicon-o-arrow-down-tray')
                    ->color('success')
                    ->action(function ($records) {
                        return Excel::download(
                            new class($records) extends UserExport {
                                private $records;
                                
                                public function __construct($records)
                                {
                                    $this->records = $records;
                                }
                                
                                public function collection()
                                {
                                    return $this->records;
                                }
                            },
                            'selected_students_' . now()->format('Y-m-d_H-i-s') . '.xlsx'
                        );
                    }),
                Tables\Actions\DeleteBulkAction::make()->label('حذف متعدد'),
            ])
            ->headerActions([
                Action::make('export')
                    ->label('تصدير Excel')
                    ->icon('heroicon-o-arrow-down-tray')
                    ->color('success')
                    ->action(function () {
                        return Excel::download(new UserExport, 'students_' . now()->format('Y-m-d_H-i-s') . '.xlsx');
                    }),
            ])
            ->defaultSort('code', 'asc');
    }

    public static function getRelations(): array
    {
        return [
            // Relations are only shown in View page
        ];
    }

    public static function getViewRelations(): array
    {
        return [
            UserResource\RelationManagers\StudentCardsRelationManager::class,
            UserResource\RelationManagers\AbsencesRelationManager::class,
            UserResource\RelationManagers\TimetablesRelationManager::class,
            UserResource\RelationManagers\WeeklyEvaluationsRelationManager::class,
            UserResource\RelationManagers\EvaluationsRelationManager::class,
            UserResource\RelationManagers\ResultsRelationManager::class,
            UserResource\RelationManagers\WarningsRelationManager::class,
            UserResource\RelationManagers\ParentSummonsRelationManager::class,
            UserResource\RelationManagers\StudentExitPermitsRelationManager::class,
            UserResource\RelationManagers\CollectionsRelationManager::class,
            UserResource\RelationManagers\HealthInsuranceLettersRelationManager::class,
            UserResource\RelationManagers\PrintDocumentsRelationManager::class,
            UserResource\RelationManagers\BookDeliveryStudentsRelationManager::class,
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => UserResource\Pages\ListUsers::route('/'),
            'create' => UserResource\Pages\CreateUser::route('/create'),
            'view' => UserResource\Pages\ViewUser::route('/{record}'),
            'edit' => UserResource\Pages\EditUser::route('/{record}/edit'),
        ];
    }
}
