<?php

namespace App\Filament\Resources;

use App\Filament\Resources\AdministratorResource\Pages;
use App\Models\Administrator;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Infolists;
use Filament\Infolists\Infolist;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Filament\Tables\Enums\FiltersLayout;
use Filament\Tables\Filters\Filter;
use Filament\Tables\Filters\SelectFilter;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\TextInput;
use Filament\Infolists\Components\TextEntry;
use Filament\Infolists\Components\Section;

class AdministratorResource extends Resource
{
    protected static ?string $model = Administrator::class;

    protected static ?string $navigationIcon = 'heroicon-o-users';
    protected static ?int $navigationSort = 3;
    protected static ?string $navigationLabel = 'القيادات';
    protected static ?string $modelLabel = 'قائد';
    protected static ?string $pluralModelLabel = 'القيادات';

    public static function getNavigationBadge(): ?string
    {
        return (string) static::getModel()::count();
    }
    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make('بيانات المؤسسة')
                    ->description('البيانات الأساسية الخاصة بالمؤسسة التعليمية')
                    ->schema([
                        Forms\Components\TextInput::make('governorate')
                            ->label('المحافظة')
                            ->required(),
                        Forms\Components\TextInput::make('directorate')
                            ->label('المديرية')
                            ->required(),
                        Forms\Components\TextInput::make('administration')
                            ->label('الإدارة')
                            ->required(),
                        Forms\Components\TextInput::make('school')
                            ->label('المدرسة')
                            ->required(),
                        Forms\Components\TextInput::make('academic_year')
                            ->label('العام الدراسي')
                            ->required(),
                    ])
                    ->columns(2),

                Forms\Components\Section::make('القيادات')
                    ->description('بيانات الإدارة المدرسية والقيادات')
                    ->schema([
                        Forms\Components\TextInput::make('principal')
                            ->label('مدير المدرسة')
                            ->required(),
                        Forms\Components\TextInput::make('student_affairs_vice')
                            ->label('وكيل شئون الطلبة')
                            ->required(),
                        Forms\Components\TextInput::make('student_affairs_officer')
                            ->label('مسئول شئون الطلبة')
                            ->required(),
                        Forms\Components\TextInput::make('it_officer')
                            ->label('مسئول الحاسب')
                            ->required(),
                    ])
                    ->columns(2),

                Forms\Components\Section::make('البيانات الإضافية')
                    ->description('معلومات إضافية متعلقة بالطلاب والسلوك')
                    ->schema([
                        Forms\Components\DatePicker::make('age_on')
                            ->label('السن في')
                            ->displayFormat('d/m/Y'),
                        Forms\Components\DatePicker::make('behavior_form_on')
                            ->label('استمارة سلوك في')
                            ->displayFormat('d/m/Y'),
                    ])
                    ->columns(2),
            ]);
    }

    public static function infolist(Infolist $infolist): Infolist
    {
        return $infolist->schema([
            Section::make('بيانات المؤسسة')->schema([
                TextEntry::make('governorate')
                    ->label('المحافظة')
                    ->badge()
                    ->color('primary')
                    ->size('lg'),
                TextEntry::make('directorate')
                    ->label('المديرية')
                    ->badge()
                    ->color('info'),
                TextEntry::make('administration')
                    ->label('الإدارة')
                    ->badge()
                    ->color('warning'),
                TextEntry::make('school')
                    ->label('المدرسة')
                    ->size('lg')
                    ->weight('bold'),
                TextEntry::make('academic_year')
                    ->label('العام الدراسي')
                    ->badge()
                    ->color('success'),
            ])->columns(3),

            Section::make('القيادات')->schema([
                TextEntry::make('principal')
                    ->label('مدير المدرسة')
                    ->size('lg')
                    ->weight('bold')
                    ->icon('heroicon-o-user-circle'),
                TextEntry::make('student_affairs_vice')
                    ->label('وكيل شئون الطلبة')
                    ->icon('heroicon-o-user'),
                TextEntry::make('student_affairs_officer')
                    ->label('مسئول شئون الطلبة')
                    ->icon('heroicon-o-user'),
                TextEntry::make('it_officer')
                    ->label('مسئول الحاسب')
                    ->icon('heroicon-o-computer-desktop'),
            ])->columns(2),

            Section::make('البيانات الإضافية')->schema([
                TextEntry::make('age_on')
                    ->label('السن في')
                    ->date('d/m/Y')
                    ->placeholder('غير محدد'),
                TextEntry::make('behavior_form_on')
                    ->label('استمارة سلوك في')
                    ->date('d/m/Y')
                    ->placeholder('غير محدد'),
            ])->columns(2),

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
                Tables\Columns\TextColumn::make('governorate')->label('المحافظة')->sortable()->searchable(),
                Tables\Columns\TextColumn::make('directorate')->label('المديرية')->sortable()->searchable(),
                Tables\Columns\TextColumn::make('administration')->label('الإدارة')->sortable()->searchable(),
                Tables\Columns\TextColumn::make('school')->label('المدرسة')->sortable()->searchable(),
                Tables\Columns\TextColumn::make('principal')->label('مدير المدرسة')->searchable(),
                Tables\Columns\TextColumn::make('student_affairs_vice')->label('وكيل شئون الطلبة'),
                Tables\Columns\TextColumn::make('student_affairs_officer')->label('مسئول شئون الطلبة'),
                Tables\Columns\TextColumn::make('it_officer')->label('مسئول الحاسب'),
                Tables\Columns\TextColumn::make('academic_year')->label('العام الدراسي')->sortable(),
                Tables\Columns\TextColumn::make('age_on')->date('d/m/Y')->label('السن في')->sortable(),
                Tables\Columns\TextColumn::make('behavior_form_on')->date('d/m/Y')->label('استمارة سلوك في')->sortable(),
            ])

            ->filters([
                SelectFilter::make('academic_year')
                    ->label('العام الدراسي')
                    ->options(
                        Administrator::query()->select('academic_year')->distinct()
                            ->pluck('academic_year', 'academic_year')->toArray()
                    ),
            ], layout: FiltersLayout::AboveContent)
            ->filtersFormColumns(1)

            ->actions([
                Tables\Actions\ViewAction::make()->label('عرض'),
                Tables\Actions\EditAction::make()->label('تعديل'),
                Tables\Actions\DeleteAction::make()->label('حذف'),
            ])
            ->bulkActions([
                Tables\Actions\DeleteBulkAction::make()->label('حذف المحدد'),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index'  => Pages\ListAdministrators::route('/'),
            'create' => Pages\CreateAdministrator::route('/create'),
            'view'   => Pages\ViewAdministrator::route('/{record}'),
            'edit'   => Pages\EditAdministrator::route('/{record}/edit'),
        ];
    }
}
