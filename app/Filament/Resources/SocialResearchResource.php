<?php

namespace App\Filament\Resources;

use App\Models\Classroom;
use App\Models\SocialResearch;
use App\Models\User;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Enums\FiltersLayout;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use App\Filament\Resources\SocialResearchResource\Pages;
use Filament\Infolists\Infolist;
use Filament\Infolists\Components\TextEntry;
use Filament\Infolists\Components\Section;

class SocialResearchResource extends Resource
{
    protected static ?string $model = SocialResearch::class;

    protected static ?string $navigationIcon = 'heroicon-o-user-circle';
    protected static ?string $navigationGroup = 'الإرشاد الاجتماعي';
    protected static ?string $navigationLabel = 'بحث اجتماعي';
    protected static ?string $modelLabel = 'بحث اجتماعي';
    protected static ?string $pluralModelLabel = 'الأبحاث الاجتماعية';

    public static function getNavigationBadge(): ?string
    {
        try {
            return (string) static::getModel()::count();
        } catch (\Throwable $e) {
            return null;
        }
    }

    public static function form(Form $form): Form
    {
        return $form->schema([

            Forms\Components\Section::make('بيانات الطالب')
                ->columns(3)
                ->schema([
                    Forms\Components\Select::make('user_id')
                        ->label('اسم الطالب')
                        ->options(User::query()->pluck('name', 'id'))
                        ->searchable()
                        ->preload()
                        ->reactive()
                        ->afterStateUpdated(function ($state, callable $set) {
                            if ($state) {
                                $u = User::find($state);
                                $set('student_name', $u?->name ?? '');
                                $set('national_id', $u?->national_id ?? null);
                                $set('gender', $u?->gender ?? null);
                                $set('religion', $u?->religion ?? null);
                                $set('birth_date', $u?->birth_date ?? null);
                                $set('classroom_id', $u?->classroom_id ?? null);
                                $set('enrollment_status', $u?->status ?? null);
                            }
                        }),

                    Forms\Components\TextInput::make('student_name')
                        ->label('اسم الطالب (ثابت)')
                        ->required(),

                    Forms\Components\TextInput::make('national_id')
                        ->label('الرقم القومي')
                        ->maxLength(20),
                ]),

            Forms\Components\Section::make('بيانات عامة')
                ->columns(3)
                ->schema([
                    Forms\Components\Select::make('gender')
                        ->label('النوع')
                        ->options(['ذكر' => 'ذكر', 'أنثى' => 'أنثى'])
                        ->native(false),

                    Forms\Components\Select::make('religion')
                        ->label('الديانة')
                        ->options(['مسلم' => 'مسلم', 'مسيحي' => 'مسيحي'])
                        ->native(false),

                    Forms\Components\TextInput::make('enrollment_status')
                        ->label('حالة القيد')
                        ->placeholder('مقيد / محول / منقطع ...'),
                ]),

            Forms\Components\Section::make('الفصل وتاريخ الميلاد')
                ->columns(2)
                ->schema([
                    Forms\Components\Select::make('classroom_id')
                        ->label('الفصل')
                        ->options(Classroom::query()->pluck('name', 'id'))
                        ->searchable()
                        ->preload(),

                    Forms\Components\DatePicker::make('birth_date')
                        ->label('تاريخ الميلاد')
                        ->displayFormat('d/m/Y'),
                ]),

            Forms\Components\Section::make('ملاحظات')
                ->schema([
                    Forms\Components\Textarea::make('notes')->label('ملاحظات')->rows(4),
                ]),
        ]);
    }

    public static function infolist(Infolist $infolist): Infolist
    {
        return $infolist->schema([
            Section::make('بيانات الطالب')->schema([
                TextEntry::make('student_name')
                    ->label('اسم الطالب')
                    ->size('lg')
                    ->weight('bold'),
                TextEntry::make('national_id')
                    ->label('الرقم القومي')
                    ->placeholder('غير محدد'),
                TextEntry::make('user.name')
                    ->label('مرتبط بمستخدم')
                    ->placeholder('غير مرتبط'),
            ])->columns(3),

            Section::make('بيانات عامة')->schema([
                TextEntry::make('gender')
                    ->label('النوع')
                    ->badge()
                    ->color(fn($state) => $state === 'ذكر' ? 'info' : 'pink'),
                TextEntry::make('religion')
                    ->label('الديانة')
                    ->badge()
                    ->color(fn($state) => $state === 'مسلم' ? 'success' : 'warning'),
                TextEntry::make('enrollment_status')
                    ->label('حالة القيد')
                    ->badge()
                    ->color('primary')
                    ->placeholder('غير محدد'),
            ])->columns(3),

            Section::make('الفصل وتاريخ الميلاد')->schema([
                TextEntry::make('classroom.name')
                    ->label('الفصل')
                    ->badge()
                    ->color('warning')
                    ->placeholder('غير محدد'),
                TextEntry::make('birth_date')
                    ->label('تاريخ الميلاد')
                    ->date('d/m/Y')
                    ->placeholder('غير محدد'),
                TextEntry::make('age')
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
                Tables\Columns\TextColumn::make('student_name')->label('اسم الطالب')->searchable(),
                Tables\Columns\TextColumn::make('national_id')->label('الرقم القومي')->searchable(),
                Tables\Columns\TextColumn::make('gender')->label('النوع')->badge()->color(fn($s) => $s === 'ذكر' ? 'info' : 'pink'),
                Tables\Columns\TextColumn::make('religion')->label('الديانة')->badge()->color(fn($s) => $s === 'مسلم' ? 'success' : 'warning'),
                Tables\Columns\TextColumn::make('enrollment_status')->label('حالة القيد'),
                Tables\Columns\TextColumn::make('classroom.name')->label('الفصل')->toggleable(),
                Tables\Columns\TextColumn::make('birth_date')->label('تاريخ الميلاد')->date('d/m/Y'),
                Tables\Columns\TextColumn::make('notes')->label('ملاحظات')->limit(30),
            ])
            ->filters(
                [
                    Tables\Filters\Filter::make('student_name')
                        ->label('اسم الطالب')
                        ->form([Forms\Components\TextInput::make('q')->label('بحث بالاسم')])
                        ->query(function (Builder $query, array $data) {
                            $q = $data['q'] ?? null;
                            return $query->when($q, fn(Builder $qq) => $qq->where('student_name', 'like', "%{$q}%"));
                        }),

                    Tables\Filters\SelectFilter::make('gender')->label('النوع')->options(['ذكر' => 'ذكر', 'أنثى' => 'أنثى']),
                    Tables\Filters\SelectFilter::make('religion')->label('الديانة')->options(['مسلم' => 'مسلم', 'مسيحي' => 'مسيحي']),
                    Tables\Filters\SelectFilter::make('enrollment_status')->label('حالة القيد')
                        ->options(['مقيد' => 'مقيد', 'محول' => 'محول', 'منقطع' => 'منقطع', 'راسب' => 'راسب', 'متخرج' => 'متخرج']),
                    Tables\Filters\SelectFilter::make('classroom_id')->label('الفصل')->relationship('classroom', 'name'),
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
            'index' => Pages\ListSocialResearch::route('/'),
            'create' => Pages\CreateSocialResearch::route('/create'),
            'view'   => Pages\ViewSocialResearch::route('/{record}'),
            'edit'   => Pages\EditSocialResearch::route('/{record}/edit'),
        ];
    }
}
