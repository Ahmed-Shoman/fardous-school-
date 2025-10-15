<?php

namespace App\Filament\Resources;

use App\Filament\Resources\SchoolFeesRegisterResource\Pages;
use App\Models\SchoolFeesRegister;
use App\Models\Grade;
use App\Models\Classroom;
use App\Models\SchoolReceiptRecord;
use App\Models\User;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Tables\Enums\FiltersLayout;
use Illuminate\Database\Eloquent\Builder;
use Filament\Infolists\Infolist;
use Filament\Infolists\Components\TextEntry;
use Filament\Infolists\Components\Section;


class SchoolFeesRegisterResource extends Resource
{
    protected static ?string $model = SchoolReceiptRecord::class;

    protected static ?string $navigationIcon = 'heroicon-o-banknotes';
    protected static ?string $navigationGroup = 'المصروفات';
    protected static ?string $navigationLabel = 'سجل المتحصلات المدرسية';
    protected static ?string $modelLabel = 'سجل متحصل';
    protected static ?string $pluralModelLabel = 'سجل المتحصلات المدرسية';

    public static function getNavigationBadge(): ?string
    {
        return (string) static::getModel()::count();
    }

    public static function form(Form $form): Form
    {
        return $form->schema([

            Forms\Components\Section::make('البيانات الأكاديمية')
                ->columns(4)
                ->schema([
                    Forms\Components\Select::make('grade_id')
                        ->label('الصف')
                        ->options(Grade::query()->pluck('grade_name', 'id'))
                        ->searchable()->preload()->reactive(),

                    Forms\Components\Select::make('classroom_id')
                        ->label('الفصل')
                        ->options(function (callable $get) {
                            $gradeId = $get('grade_id');
                            return $gradeId
                                ? Classroom::query()->where('grade_id', $gradeId)->pluck('name','id')
                                : Classroom::query()->pluck('name','id');
                        })
                        ->searchable()->preload(),

                    Forms\Components\Select::make('user_id')
                        ->label('اسم الطالب')
                        ->options(User::query()->pluck('name','id'))
                        ->searchable()->preload()
                        ->reactive()
                        ->afterStateUpdated(function ($state, callable $set) {
                            if ($state) {
                                $u = User::find($state);
                                $set('student_name', $u?->name ?? '');
                                $set('religion', $u?->religion ?? null);
                                $set('nationality', $u?->original_nationality ?? null);
                                $set('birth_date', $u?->birth_date ?? null);
                            }
                        }),
                ])->columns(3),

            Forms\Components\Section::make('بيانات الطالب')
                ->columns(4)
                ->schema([
                    Forms\Components\DatePicker::make('entry_date')->label('تاريخ الدخول'),
                    Forms\Components\DatePicker::make('birth_date')
                        ->label('تاريخ الميلاد')
                        ->reactive()
                        ->afterStateUpdated(fn($state, callable $set) => $set('age_on_oct1', static::calcAgeOnOct1($state))),
                    Forms\Components\TextInput::make('age_on_oct1')
                        ->label('السن في أول أكتوبر (سنوات)')
                        ->numeric()
                        ->helperText('يُحسب تلقائيًا من تاريخ الميلاد'),
                    Forms\Components\TextInput::make('nationality')->label('جنسية الطالب'),
                    Forms\Components\Select::make('religion')
                        ->label('الديانة')
                        ->options(['مسلم' => 'مسلم', 'مسيحي' => 'مسيحي']),
                    Forms\Components\TextInput::make('enrollment_status')->label('القيد'),
                    Forms\Components\TextInput::make('stay_duration')->label('مدة بقاؤه'),
                ]),

            Forms\Components\Section::make('المتحصلات')
                ->columns(6)
                ->schema([
                    Forms\Components\TextInput::make('fee_parents')->label('آباء')->numeric()->default(0)->reactive()
                        ->afterStateUpdated(fn($state, callable $set, $get) => $set('fee_total', static::sumFees($get))),
                    Forms\Components\TextInput::make('fee_labs')->label('معامل')->numeric()->default(0)->reactive()
                        ->afterStateUpdated(fn($state, callable $set, $get) => $set('fee_total', static::sumFees($get))),
                    Forms\Components\TextInput::make('fee_accidents')->label('حوادث')->numeric()->default(0)->reactive()
                        ->afterStateUpdated(fn($state, callable $set, $get) => $set('fee_total', static::sumFees($get))),
                    Forms\Components\TextInput::make('fee_libraries')->label('مكتبات')->numeric()->default(0)->reactive()
                        ->afterStateUpdated(fn($state, callable $set, $get) => $set('fee_total', static::sumFees($get))),
                    Forms\Components\TextInput::make('fee_union')->label('اتحاد')->numeric()->default(0)->reactive()
                        ->afterStateUpdated(fn($state, callable $set, $get) => $set('fee_total', static::sumFees($get))),
                    Forms\Components\TextInput::make('fee_notebooks')->label('كراسات')->numeric()->default(0)->reactive()
                        ->afterStateUpdated(fn($state, callable $set, $get) => $set('fee_total', static::sumFees($get))),
                    Forms\Components\TextInput::make('fee_total')->label('الجملة')->numeric()->disabled()->dehydrated(),
                ]),

            Forms\Components\Section::make('إيصال المتحصلات')
                ->columns(3)
                ->schema([
                    Forms\Components\TextInput::make('receipt_number')->label('رقم القسيمة'),
                    Forms\Components\DatePicker::make('receipt_date')->label('تاريخها'),
                ]),

            Forms\Components\Section::make('رسم إعادة القيد')
                ->columns(3)
                ->schema([
                    Forms\Components\TextInput::make('re_enroll_fee')->label('إعادة القيد')->numeric()->default(0),
                    Forms\Components\TextInput::make('re_enroll_receipt_number')->label('رقم القسيمة'),
                    Forms\Components\DatePicker::make('re_enroll_receipt_date')->label('تاريخها'),
                ]),

            Forms\Components\Section::make('بيانات ولي الأمر')
                ->columns(4)
                ->schema([
                    Forms\Components\TextInput::make('father_name')->label('اسم والد التلميذ'),
                    Forms\Components\TextInput::make('father_job')->label('صناعته'),
                    Forms\Components\TextInput::make('guardian_name')->label('اسم ولي أمر التلميذ'),
                    Forms\Components\TextInput::make('guardian_job')->label('صناعته'),
                ]),

            Forms\Components\Section::make('ملاحظات')
                ->schema([
                    Forms\Components\Textarea::make('notes')->label('ملاحظات')->rows(3),
                ]),
        ]);
    }

    protected static function calcAgeOnOct1($birthDate): ?int
    {
        if (!$birthDate) return null;
        try {
            $b = \Illuminate\Support\Carbon::parse($birthDate);
            $oct1 = \Illuminate\Support\Carbon::create(now()->year, 10, 1);
            if ($b->greaterThan($oct1)) {
                $oct1->subYear();
            }
            return $b->diffInYears($oct1);
        } catch (\Throwable $e) {
            return null;
        }
    }

    protected static function sumFees(callable $get): float
    {
        return (float) ($get('fee_parents') ?? 0)
             + (float) ($get('fee_labs') ?? 0)
             + (float) ($get('fee_accidents') ?? 0)
             + (float) ($get('fee_libraries') ?? 0)
             + (float) ($get('fee_union') ?? 0)
             + (float) ($get('fee_notebooks') ?? 0);
    }

    public static function infolist(Infolist $infolist): Infolist
    {
        return $infolist->schema([
            Section::make('البيانات الأكاديمية')->schema([
                TextEntry::make('grade.grade_name')
                    ->label('الصف')
                    ->badge()
                    ->color('warning'),
                TextEntry::make('classroom.name')
                    ->label('الفصل')
                    ->badge()
                    ->color('info'),
                TextEntry::make('student_name')
                    ->label('اسم الطالب')
                    ->size('lg')
                    ->weight('bold'),
                TextEntry::make('user.name')
                    ->label('مرتبط بمستخدم')
                    ->placeholder('غير مرتبط'),
            ])->columns(2),

            Section::make('بيانات الطالب')->schema([
                TextEntry::make('entry_date')
                    ->label('تاريخ الدخول')
                    ->date('d/m/Y')
                    ->placeholder('غير محدد'),
                TextEntry::make('birth_date')
                    ->label('تاريخ الميلاد')
                    ->date('d/m/Y')
                    ->placeholder('غير محدد'),
                TextEntry::make('age_on_oct1')
                    ->label('السن في أول أكتوبر')
                    ->suffix(' سنة')
                    ->badge()
                    ->color('success')
                    ->placeholder('غير محدد'),
                TextEntry::make('nationality')
                    ->label('الجنسية')
                    ->placeholder('غير محدد'),
                TextEntry::make('religion')
                    ->label('الديانة')
                    ->badge()
                    ->color(fn($state) => $state === 'مسلم' ? 'success' : 'warning'),
                TextEntry::make('enrollment_status')
                    ->label('القيد')
                    ->badge()
                    ->color('primary')
                    ->placeholder('غير محدد'),
                TextEntry::make('stay_duration')
                    ->label('مدة بقاؤه')
                    ->placeholder('غير محدد'),
            ])->columns(4),

            Section::make('المتحصلات')->schema([
                TextEntry::make('fee_parents')
                    ->label('آباء')
                    ->money('EGP', true)
                    ->badge()
                    ->color('info'),
                TextEntry::make('fee_labs')
                    ->label('معامل')
                    ->money('EGP', true)
                    ->badge()
                    ->color('info'),
                TextEntry::make('fee_accidents')
                    ->label('حوادث')
                    ->money('EGP', true)
                    ->badge()
                    ->color('info'),
                TextEntry::make('fee_libraries')
                    ->label('مكتبات')
                    ->money('EGP', true)
                    ->badge()
                    ->color('info'),
                TextEntry::make('fee_union')
                    ->label('اتحاد')
                    ->money('EGP', true)
                    ->badge()
                    ->color('info'),
                TextEntry::make('fee_notebooks')
                    ->label('كراسات')
                    ->money('EGP', true)
                    ->badge()
                    ->color('info'),
                TextEntry::make('fee_total')
                    ->label('الجملة')
                    ->money('EGP', true)
                    ->badge()
                    ->color('success')
                    ->size('lg')
                    ->weight('bold'),
            ])->columns(4),

            Section::make('إيصال المتحصلات')->schema([
                TextEntry::make('receipt_number')
                    ->label('رقم القسيمة')
                    ->badge()
                    ->color('primary')
                    ->placeholder('غير محدد'),
                TextEntry::make('receipt_date')
                    ->label('تاريخها')
                    ->date('d/m/Y')
                    ->placeholder('غير محدد'),
            ])->columns(2),

            Section::make('رسم إعادة القيد')->schema([
                TextEntry::make('re_enroll_fee')
                    ->label('إعادة القيد')
                    ->money('EGP', true)
                    ->badge()
                    ->color('warning'),
                TextEntry::make('re_enroll_receipt_number')
                    ->label('رقم القسيمة')
                    ->badge()
                    ->color('primary')
                    ->placeholder('غير محدد'),
                TextEntry::make('re_enroll_receipt_date')
                    ->label('تاريخها')
                    ->date('d/m/Y')
                    ->placeholder('غير محدد'),
            ])->columns(3),

            Section::make('بيانات ولي الأمر')->schema([
                TextEntry::make('father_name')
                    ->label('اسم والد التلميذ')
                    ->placeholder('غير محدد'),
                TextEntry::make('father_job')
                    ->label('صناعته')
                    ->placeholder('غير محدد'),
                TextEntry::make('guardian_name')
                    ->label('اسم ولي أمر التلميذ')
                    ->placeholder('غير محدد'),
                TextEntry::make('guardian_job')
                    ->label('صناعته')
                    ->placeholder('غير محدد'),
            ])->columns(2),

            Section::make('ملاحظات')->schema([
                TextEntry::make('notes')
                    ->label('ملاحظات')
                    ->placeholder('لا توجد ملاحظات')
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

                Tables\Columns\TextColumn::make('grade.grade_name')->label('الصف')->sortable()->searchable(),
                Tables\Columns\TextColumn::make('classroom.name')->label('الفصل')->sortable()->searchable(),

                Tables\Columns\TextColumn::make('student_name')
                    ->label('اسم الطالب')
                    ->searchable(),

                Tables\Columns\TextColumn::make('entry_date')->label('تاريخ الدخول')->date('d/m/Y'),
                Tables\Columns\TextColumn::make('birth_date')->label('تاريخ الميلاد')->date('d/m/Y'),

                Tables\Columns\TextColumn::make('age_on_oct1')
                    ->label('السن ف أول أكتوبر')
                    ->suffix(' سنة'),

                Tables\Columns\TextColumn::make('nationality')->label('الجنسية'),
                Tables\Columns\TextColumn::make('religion')->label('الديانة'),
                Tables\Columns\TextColumn::make('enrollment_status')->label('القيد'),
                Tables\Columns\TextColumn::make('stay_duration')->label('مدة بقاؤه'),

                Tables\Columns\TextColumn::make('fee_parents')->label('آباء')->money('EGP', true),
                Tables\Columns\TextColumn::make('fee_labs')->label('معامل')->money('EGP', true),
                Tables\Columns\TextColumn::make('fee_accidents')->label('حوادث')->money('EGP', true),
                Tables\Columns\TextColumn::make('fee_libraries')->label('مكتبات')->money('EGP', true),
                Tables\Columns\TextColumn::make('fee_union')->label('اتحاد')->money('EGP', true),
                Tables\Columns\TextColumn::make('fee_notebooks')->label('كراسات')->money('EGP', true),

                Tables\Columns\TextColumn::make('fee_total')
                    ->label('الجملة')
                    ->badge()
                    ->color('primary')
                    ->money('EGP', true),

                Tables\Columns\TextColumn::make('receipt_number')->label('رقم القسيمة'),
                Tables\Columns\TextColumn::make('receipt_date')->label('تاريخها')->date('d/m/Y'),

                Tables\Columns\TextColumn::make('re_enroll_fee')->label('إعادة القيد')->money('EGP', true),
                Tables\Columns\TextColumn::make('re_enroll_receipt_number')->label('رقم قسيمة إعادة القيد'),
                Tables\Columns\TextColumn::make('re_enroll_receipt_date')->label('تاريخها')->date('d/m/Y'),

                Tables\Columns\TextColumn::make('father_name')->label('اسم والد التلميذ'),
                Tables\Columns\TextColumn::make('father_job')->label('صناعته'),
                Tables\Columns\TextColumn::make('guardian_name')->label('اسم ولي الأمر'),
                Tables\Columns\TextColumn::make('guardian_job')->label('صناعته'),

                Tables\Columns\TextColumn::make('notes')->label('ملاحظات')->limit(30),
                Tables\Columns\TextColumn::make('created_at')->label('أُضيف في')->dateTime('d/m/Y H:i')->toggleable(isToggledHiddenByDefault: true),
            ])
           ->filters(
    [
        Tables\Filters\SelectFilter::make('grade_id')
            ->label('الصف')
            ->relationship('grade','grade_name'),

        Tables\Filters\SelectFilter::make('classroom_id')
            ->label('الفصل')
            ->relationship('classroom','name'),

        Tables\Filters\SelectFilter::make('religion')
            ->label('الديانة')
            ->options(['مسلم'=>'مسلم','مسيحي'=>'مسيحي']),

        Tables\Filters\SelectFilter::make('enrollment_status')
            ->label('القيد')
            ->options([
                'مقيد'=>'مقيد','محول'=>'محول','متخرج'=>'متخرج','مفصول'=>'مفصول',
            ]),

        Tables\Filters\Filter::make('student_search')
            ->label('اسم الطالب')
            ->form([
                Forms\Components\TextInput::make('q')->label('بحث بالاسم'),
            ])
            ->query(function (Builder $query, array $data) {
                $search = $data['q'] ?? null;
                return $query->when($search, function (Builder $q, $value) {
                    $q->where('student_name', 'like', "%{$value}%");
                });
            }),
    ],
    layout: FiltersLayout::AboveContent,
)


            ->filtersFormColumns(5)
            ->actions([
                Tables\Actions\ViewAction::make()->label('عرض'),
                Tables\Actions\EditAction::make()->label('تعديل'),
                Tables\Actions\DeleteAction::make()->label('حذف'),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([ Tables\Actions\DeleteBulkAction::make() ]),
            ]);
    }

    public static function getRelations(): array { return []; }

    public static function getPages(): array
    {
        return [
            'index'  => Pages\ListSchoolFeesRegisters::route('/'),
            'create' => Pages\CreateSchoolFeesRegister::route('/create'),
            'view'   => Pages\ViewSchoolFeesRegister::route('/{record}'),
            'edit'   => Pages\EditSchoolFeesRegister::route('/{record}/edit'),
        ];
    }
}