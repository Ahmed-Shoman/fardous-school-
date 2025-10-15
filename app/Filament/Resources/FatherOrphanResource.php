<?php

namespace App\Filament\Resources;

use App\Filament\Resources\FatherOrphanResource\Pages;
use App\Models\FatherOrphan;
use App\Models\Grade;
use App\Models\Classroom;
use App\Models\User;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Tables\Enums\FiltersLayout;
use Illuminate\Support\Carbon;
use Illuminate\Database\Eloquent\Builder;
use Filament\Infolists\Infolist;
use Filament\Infolists\Components\TextEntry;
use Filament\Infolists\Components\Section;

class FatherOrphanResource extends Resource
{
    protected static ?string $model = FatherOrphan::class;

    protected static ?string $navigationIcon = 'heroicon-o-heart';
    protected static ?string $navigationGroup = 'الإرشاد الاجتماعي';
    protected static ?string $navigationLabel = 'كشف أيتام الأب';
    protected static ?string $modelLabel = 'كشف أيتام الأب';
    protected static ?string $pluralModelLabel = 'كشوف أيتام الأب';

    public static function getNavigationBadge(): ?string
    {
        try {
            return (string) static::getModel()::count();
        } catch (\Throwable) {
            return null;
        }
    }

    public static function form(Form $form): Form
    {
        return $form->schema([

            Forms\Components\Section::make('البيانات الأكاديمية')
                ->columns(3)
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
                                ? Classroom::query()->where('grade_id', $gradeId)->pluck('name', 'id')
                                : Classroom::query()->pluck('name', 'id');
                        })
                        ->searchable()->preload(),

                    Forms\Components\Select::make('user_id')
                        ->label('الاسم (من المستخدمين)')
                        ->options(User::query()->pluck('name', 'id'))
                        ->searchable()->preload()->reactive()
                        ->afterStateUpdated(function ($state, callable $set) {
                            if ($state) {
                                $u = User::find($state);
                                $set('student_name', $u?->name ?? '');
                                $set('national_id', $u?->national_id ?? null);
                                $set('gender', $u?->gender ?? null);
                                $set('religion', $u?->religion ?? null);
                                $set('birth_date', $u?->birth_date ?? null);
                                $set('classroom_id', $u?->classroom_id ?? null);
                                $set('grade_id', $u?->grade_id ?? null);
                                $set('enrollment_status', $u?->status ?? null);
                            }
                        }),
                ]),

            Forms\Components\Section::make('بيانات الطالب')
                ->columns(4)
                ->schema([
                    Forms\Components\TextInput::make('student_name')->label('الاسم')->required(),
                    Forms\Components\TextInput::make('national_id')->label('الرقم القومي')->maxLength(20),

                    Forms\Components\DatePicker::make('birth_date')
                        ->label('تاريخ الميلاد')
                        ->reactive()
                        ->afterStateUpdated(fn($state, callable $set) => $set('age_on_2025_10_01', self::ageOnFixedDate($state))),

                    Forms\Components\TextInput::make('age_on_2025_10_01')
                        ->label('السن في 01/10/2025 (سنوات)')
                        ->numeric()
                        ->helperText('يُحسب تلقائيًا من تاريخ الميلاد'),

                    Forms\Components\Select::make('gender')->label('النوع')->options(['ذكر' => 'ذكر', 'أنثى' => 'أنثى'])->native(false),
                    Forms\Components\Select::make('religion')->label('الديانة')->options(['مسلم' => 'مسلم', 'مسيحي' => 'مسيحي'])->native(false),
                    Forms\Components\TextInput::make('enrollment_status')->label('حالة القيد')->placeholder('مقيد / محول / ...'),
                    Forms\Components\TextInput::make('status')->label('الحالة')->placeholder('يتيم الأب / مستحق / ...'),
                ]),

            Forms\Components\Section::make('القيمة')
                ->columns(2)
                ->schema([
                    Forms\Components\TextInput::make('orphans_total')->label('جملة الأيتام')->numeric()->prefix('ج.م')->default(0),
                ]),
        ]);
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
                TextEntry::make('user.name')
                    ->label('مرتبط بمستخدم')
                    ->placeholder('غير مرتبط'),
            ])->columns(3),

            Section::make('بيانات الطالب')->schema([
                TextEntry::make('student_name')
                    ->label('الاسم')
                    ->size('lg')
                    ->weight('bold'),
                TextEntry::make('national_id')
                    ->label('الرقم القومي')
                    ->placeholder('غير محدد'),
                TextEntry::make('gender')
                    ->label('النوع')
                    ->badge()
                    ->color(fn($state) => $state === 'ذكر' ? 'info' : 'pink'),
                TextEntry::make('religion')
                    ->label('الديانة')
                    ->badge()
                    ->color(fn($state) => $state === 'مسلم' ? 'success' : 'warning'),
            ])->columns(2),

            Section::make('تاريخ الميلاد والسن')->schema([
                TextEntry::make('birth_date')
                    ->label('تاريخ الميلاد')
                    ->date('d/m/Y')
                    ->placeholder('غير محدد'),
                TextEntry::make('age_on_2025_10_01')
                    ->label('السن في 01/10/2025')
                    ->suffix(' سنة')
                    ->badge()
                    ->color('success')
                    ->placeholder('غير محدد'),
            ])->columns(2),

            Section::make('الحالة')->schema([
                TextEntry::make('enrollment_status')
                    ->label('حالة القيد')
                    ->badge()
                    ->color('primary')
                    ->placeholder('غير محدد'),
                TextEntry::make('status')
                    ->label('الحالة')
                    ->badge()
                    ->color('warning')
                    ->placeholder('غير محدد'),
            ])->columns(2),

            Section::make('القيمة المالية')->schema([
                TextEntry::make('orphans_total')
                    ->label('جملة الأيتام')
                    ->money('EGP', true)
                    ->badge()
                    ->color('primary')
                    ->size('lg')
                    ->weight('bold'),
            ]),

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

    protected static function ageOnFixedDate($birthDate): ?int
    {
        if (!$birthDate) return null;
        try {
            $b = Carbon::parse($birthDate);
            $fixed = Carbon::create(2025, 10, 1);
            return $b->diffInYears($fixed);
        } catch (\Throwable) {
            return null;
        }
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('grade.grade_name')->label('الصف')->sortable()->searchable(),
                Tables\Columns\TextColumn::make('classroom.name')->label('الفصل')->sortable()->searchable(),
                Tables\Columns\TextColumn::make('student_name')->label('الاسم')->searchable(),
                Tables\Columns\TextColumn::make('national_id')->label('الرقم القومي')->searchable(),
                Tables\Columns\TextColumn::make('age_on_2025_10_01')->label('السن في 01/10/2025')->suffix(' سنة'),
                Tables\Columns\TextColumn::make('birth_date')->label('تاريخ الميلاد')->date('d/m/Y'),
                Tables\Columns\TextColumn::make('gender')->label('النوع')->badge()->color(fn($state) => $state === 'ذكر' ? 'info' : 'pink'),
                Tables\Columns\TextColumn::make('religion')->label('الديانة')->badge()->color(fn($state) => $state === 'مسلم' ? 'success' : 'warning'),
                Tables\Columns\TextColumn::make('enrollment_status')->label('حالة القيد'),
                Tables\Columns\TextColumn::make('status')->label('الحالة'),
                Tables\Columns\TextColumn::make('orphans_total')->label('جملة الأيتام')->money('EGP', true)->badge()->color('primary'),
                Tables\Columns\TextColumn::make('created_at')->label('أضيف في')->dateTime('d/m/Y H:i')->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters(
                [
                    Tables\Filters\SelectFilter::make('grade_id')->label('الصف')->relationship('grade', 'grade_name'),
                    Tables\Filters\SelectFilter::make('classroom_id')->label('الفصل')->relationship('classroom', 'name'),
                    Tables\Filters\SelectFilter::make('gender')->label('النوع')->options(['ذكر' => 'ذكر', 'أنثى' => 'أنثى']),
                    Tables\Filters\SelectFilter::make('religion')->label('الديانة')->options(['مسلم' => 'مسلم', 'مسيحي' => 'مسيحي']),
                    Tables\Filters\SelectFilter::make('enrollment_status')->label('حالة القيد')
                        ->options(['مقيد' => 'مقيد', 'محول' => 'محول', 'منقطع' => 'منقطع', 'راسب' => 'راسب', 'متخرج' => 'متخرج']),
                    Tables\Filters\Filter::make('student_search')->label('الاسم')
                        ->form([Forms\Components\TextInput::make('q')->label('بحث بالاسم')])
                        ->query(function (Builder $query, array $data) {
                            $q = $data['q'] ?? null;
                            return $query->when($q, fn(Builder $qq) => $qq->where('student_name', 'like', "%{$q}%"));
                        }),
                ],
                layout: FiltersLayout::AboveContent,
            )
            ->filtersFormColumns(3)
            ->actions([
                Tables\Actions\ViewAction::make()->label('عرض'),
                Tables\Actions\EditAction::make()->label('تعديل'),
                Tables\Actions\DeleteAction::make()->label('حذف'),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([Tables\Actions\DeleteBulkAction::make()]),
            ]);
    }

    public static function getRelations(): array
    {
        return [];
    }

    public static function getPages(): array
    {
        return [
            'index'  => Pages\ListFatherOrphans::route('/'),
            'create' => Pages\CreateFatherOrphan::route('/create'),
            'view'   => Pages\ViewFatherOrphan::route('/{record}'),
            'edit'   => Pages\EditFatherOrphan::route('/{record}/edit'),
        ];
    }
}
