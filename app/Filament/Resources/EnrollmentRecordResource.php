<?php

namespace App\Filament\Resources;

use App\Filament\Resources\EnrollmentRecordResource\Pages;
use App\Models\EnrollmentRecord;
use App\Models\User;
use App\Models\Classroom;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Infolists;
use Filament\Infolists\Infolist;
use Filament\Tables\Table;
use Filament\Tables\Enums\FiltersLayout;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Filters\Filter;
use Filament\Forms\Components\TextInput;
use Filament\Infolists\Components\TextEntry;
use Filament\Infolists\Components\Section;

class EnrollmentRecordResource extends Resource
{
    protected static ?string $model = EnrollmentRecord::class;

    protected static ?string $navigationIcon   = 'heroicon-o-clipboard-document-check';
    protected static ?string $navigationGroup  = 'التقارير';
    protected static ?string $modelLabel       = 'سجل القيد';
    protected static ?string $pluralModelLabel = 'سجلات القيد';
    public static function getNavigationBadge(): ?string
    {
        return (string) static::getModel()::count();
    }

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Select::make('user_id')
                    ->label('اسم الطالب')
                    ->relationship('user', 'name')
                    ->searchable()
                    ->preload()
                    ->afterStateUpdated(function ($state, callable $set) {
                        if ($state) {
                            $user = User::find($state);
                            if ($user) {
                                $set('student_name', $user->name);
                                $set('student_code', $user->student_code ?? null);
                                $set('national_id', $user->national_id ?? null);
                                $set('gender', $user->gender ?? null);
                                $set('birth_governorate', $user->birth_governorate ?? null);
                                $set('religion', $user->religion ?? null);
                                $set('classroom_id', $user->classroom_id ?? null);
                                $set('guardian_name', $user->guardian_name ?? null);
                                $set('guardian_address', $user->guardian_address ?? null);
                                $set('guardian_phone', $user->guardian_phone ?? null);
                            }
                        }
                    }),

                Forms\Components\TextInput::make('student_name')
                    ->label('اسم الطالب')
                    ->required()
                    ->disabled(),

                Forms\Components\TextInput::make('student_code')
                    ->label('كود الطالب')
                    ->disabled(),

                Forms\Components\TextInput::make('national_id')
                    ->label('الرقم القومي')
                    ->disabled(),

                Forms\Components\TextInput::make('age_on_october')
                    ->label('العمر في أكتوبر')
                    ->maxLength(255),

                Forms\Components\DatePicker::make('birth_date')
                    ->label('تاريخ الميلاد'),

                Forms\Components\Select::make('gender')
                    ->label('النوع')
                    ->options([
                        'ذكر'  => 'ذكر',
                        'أنثى' => 'أنثى',
                    ])
                    ->disabled(),

                Forms\Components\TextInput::make('birth_governorate')
                    ->label('محافظة الميلاد')
                    ->disabled(),

                Forms\Components\Select::make('religion')
                    ->label('الديانة')
                    ->options([
                        'مسلم'  => 'مسلم',
                        'مسيحي' => 'مسيحي',
                    ])
                    ->disabled(),

                Forms\Components\Select::make('classroom_id')
                    ->label('الفصل')
                    ->relationship('classroom', 'full_name')
                    ->searchable()
                    ->preload(),

                Forms\Components\Select::make('enrollment_status')
                    ->label('حالة القيد')
                    ->options([
                        'مقيد'      => 'مقيد',
                        'غير مقيد'  => 'غير مقيد',
                        'محول'      => 'محول',
                    ])
                    ->default('مقيد'),

                Forms\Components\TextInput::make('guardian_name')
                    ->label('اسم ولي الأمر'),

                Forms\Components\TextInput::make('guardian_address')
                    ->label('عنوان ولي الأمر'),

                Forms\Components\TextInput::make('guardian_phone')
                    ->label('رقم تليفون ولي الأمر'),

                Forms\Components\TextInput::make('insurance_number')
                    ->label('الرقم التأميني'),

                Forms\Components\Textarea::make('notes')
                    ->label('ملاحظات')
                    ->columnSpanFull(),
            ])
            ->columns(2);
    }

    public static function infolist(Infolist $infolist): Infolist
    {
        return $infolist->schema([
            Section::make('بيانات الطالب')->schema([
                TextEntry::make('user.name')
                    ->label('اسم الطالب')
                    ->size('lg')
                    ->weight('bold'),
                TextEntry::make('student_code')
                    ->label('كود الطالب')
                    ->badge()
                    ->color('primary')
                    ->placeholder('غير محدد'),
                TextEntry::make('national_id')
                    ->label('الرقم القومي')
                    ->placeholder('غير محدد'),
                TextEntry::make('insurance_number')
                    ->label('الرقم التأميني')
                    ->placeholder('غير محدد'),
            ])->columns(2),

            Section::make('بيانات شخصية')->schema([
                TextEntry::make('gender')
                    ->label('النوع')
                    ->badge()
                    ->color(fn($state) => $state === 'ذكر' ? 'info' : 'pink'),
                TextEntry::make('religion')
                    ->label('الديانة')
                    ->badge()
                    ->color(fn($state) => $state === 'مسلم' ? 'success' : 'warning'),
                TextEntry::make('birth_date')
                    ->label('تاريخ الميلاد')
                    ->date('d/m/Y')
                    ->placeholder('غير محدد'),
                TextEntry::make('age_on_october')
                    ->label('العمر في أكتوبر')
                    ->badge()
                    ->color('success')
                    ->placeholder('غير محدد'),
                TextEntry::make('birth_governorate')
                    ->label('محافظة الميلاد')
                    ->placeholder('غير محدد'),
            ])->columns(3),

            Section::make('بيانات القيد')->schema([
                TextEntry::make('classroom.full_name')
                    ->label('الفصل')
                    ->badge()
                    ->color('warning')
                    ->placeholder('غير محدد'),
                TextEntry::make('enrollment_status')
                    ->label('حالة القيد')
                    ->badge()
                    ->color(fn(string $state): string => match ($state) {
                        'مقيد' => 'success',
                        'غير مقيد' => 'danger',
                        'محول' => 'warning',
                        default => 'gray',
                    })
                    ->placeholder('غير محدد'),
            ])->columns(2),

            Section::make('بيانات ولي الأمر')->schema([
                TextEntry::make('guardian_name')
                    ->label('اسم ولي الأمر')
                    ->placeholder('غير محدد'),
                TextEntry::make('guardian_phone')
                    ->label('رقم تليفون ولي الأمر')
                    ->placeholder('غير محدد'),
                TextEntry::make('guardian_address')
                    ->label('عنوان ولي الأمر')
                    ->placeholder('غير محدد')
                    ->columnSpanFull(),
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
                    ->sortable()
                    ->searchable(),

                Tables\Columns\TextColumn::make('code')
                    ->label('كود الطالب')
                    ->searchable(),

                Tables\Columns\TextColumn::make('gender')
                    ->label('النوع'),

                Tables\Columns\TextColumn::make('birth_governorate')
                    ->label('محافظة الميلاد'),

                Tables\Columns\TextColumn::make('religion')
                    ->label('الديانة'),

                Tables\Columns\TextColumn::make('classroom.full_name')
                    ->label('الفصل'),

                Tables\Columns\TextColumn::make('enrollment_status')
                    ->label('حالة القيد'),

                Tables\Columns\TextColumn::make('guardian_name')
                    ->label('ولي الأمر'),

                Tables\Columns\TextColumn::make('guardian_phone')
                    ->label('رقم ولي الأمر'),
            ])
            ->filters([

                SelectFilter::make('classroom_id')
                    ->label('الفصل')
                    ->relationship('classroom', 'full_name'),

                SelectFilter::make('enrollment_status')
                    ->label('حالة القيد')
                    ->options([
                        'مقيد'      => 'مقيد',
                        'غير مقيد'  => 'غير مقيد',
                        'محول'      => 'محول',
                    ]),

                SelectFilter::make('gender')
                    ->label('النوع')
                    ->options([
                        'ذكر'  => 'ذكر',
                        'أنثى' => 'أنثى',
                    ]),


                SelectFilter::make('religion')
                    ->label('الديانة')
                    ->options([
                        'مسلم'  => 'مسلم',
                        'مسيحي' => 'مسيحي',
                    ]),

                Filter::make('search_text')
                    ->label('بحث')
                    ->form([
                        TextInput::make('q')->placeholder('ابحث باسم الطالب أو الكود'),
                    ])
                    ->query(function ($query, array $data) {
                        $q = $data['q'] ?? null;
                        return $query->when($q, fn ($qq) =>
                            $qq->where(function ($sub) use ($q) {
                                $sub->whereHas('user', fn ($u) => $u->where('name', 'like', '%'.$q.'%'))
                                    ->orWhere('code', 'like', '%'.$q.'%')
                                    ->orWhere('student_code', 'like', '%'.$q.'%');
                            })
                        );
                    })
                    ->indicateUsing(fn (array $data) =>
                        filled($data['q'] ?? null) ? 'بحث: "'.$data['q'].'"' : null
                    ),


                Filter::make('has_insurance')
                    ->label('له رقم تأميني؟')
                    ->query(fn ($q) => $q->whereNotNull('insurance_number')->where('insurance_number', '<>', ''))
                    ->toggle(),

                Filter::make('has_guardian_phone')
                    ->label('به هاتف لولي الأمر؟')
                    ->query(fn ($q) => $q->whereNotNull('guardian_phone')->where('guardian_phone', '<>', ''))
                    ->toggle(),
            ], layout: FiltersLayout::AboveContent)
            ->filtersFormColumns(3)
            ->persistFiltersInSession()

            ->actions([
                Tables\Actions\ViewAction::make(),
                Tables\Actions\EditAction::make()->label('تعديل'),
                Tables\Actions\DeleteAction::make()->label('حذف'),
            ])
            ->bulkActions([
                Tables\Actions\DeleteBulkAction::make()->label('حذف المحدد'),
            ]);
    }

    public static function getRelations(): array
    {
        return [];
    }

    public static function getPages(): array
    {
        return [
            'index'  => Pages\ListEnrollmentRecords::route('/'),
            'create' => Pages\CreateEnrollmentRecord::route('/create'),
            'view'   => Pages\ViewEnrollmentRecord::route('/{record}'),
            'edit'   => Pages\EditEnrollmentRecord::route('/{record}/edit'),
        ];
    }
}
