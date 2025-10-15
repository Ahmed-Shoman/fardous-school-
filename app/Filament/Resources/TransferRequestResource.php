<?php

namespace App\Filament\Resources;

use App\Filament\Resources\TransferRequestResource\Pages;
use App\Models\TransferRequest;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Infolists\Infolist;
use Filament\Infolists\Components\TextEntry;
use Filament\Infolists\Components\Section;

class TransferRequestResource extends Resource
{
    protected static ?string $model = TransferRequest::class;

    protected static ?string $navigationIcon = 'heroicon-o-users';
    protected static ?string $navigationLabel = 'طلبات التحويل';
    protected static ?string $pluralLabel = 'طلبات التحويل';
    protected static ?string $modelLabel = 'طلب تحويل';
    protected static ?string $navigationGroup = 'تحويلات الطلاب';
    public static function getNavigationBadge(): ?string
    {
        return (string) static::getModel()::count();
    }
    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make('بيانات الطالب')
                    ->schema([
                        Forms\Components\TextInput::make('from_school')->label('من مدرسه'),
                        Forms\Components\TextInput::make('student_name')->label('اسم الطالب')->required(),
                        Forms\Components\TextInput::make('student_code')->label('الرقم الكودي'),
                        Forms\Components\TextInput::make('national_id')->label('الرقم القومي'),
                        Forms\Components\TextInput::make('nationality')->label('الجنسيه'),
                        Forms\Components\TextInput::make('stage')->label('المرحله'),
                        Forms\Components\TextInput::make('grade')->label('الصف الدراسي'),
                        Forms\Components\Select::make('education_system')
                            ->label('نظام التعليم')
                            ->options([
                                'رسمي' => 'رسمي',
                                'خدمات' => 'خدمات',
                                'عمال' => 'عمال',
                            ]),
                        Forms\Components\DatePicker::make('birth_date')->label('تاريخ الميلاد'),
                    ])->columns(2),

                Forms\Components\Section::make('بيانات ولي الامر')
                    ->schema([
                        Forms\Components\TextInput::make('guardian_name')->label('اسم ولي امر الطالب'),
                        Forms\Components\TextInput::make('guardian_national_id')->label('الرقم القومي لولي الامر'),
                    ])->columns(2),

                Forms\Components\Section::make('بيانات التحويل')
                    ->schema([
                        Forms\Components\Textarea::make('reason')->label('سبب التحويل'),
                        Forms\Components\TextInput::make('fees_status')->label('الموقف من سداد الرسوم'),
                        Forms\Components\TextInput::make('books_tablet_status')->label('استلام الكتب والتابلت'),
                        Forms\Components\DatePicker::make('transfer_fees_date')->label('تاريخ تسديد رسوم التحويل بالخارج'),
                        Forms\Components\TextInput::make('transfer_entity')->label('الجهه'),
                    ])->columns(2),

                Forms\Components\Section::make('المدرسة المطلوب التحويل اليها')
                    ->schema([
                        Forms\Components\TextInput::make('to_school_name')->label('اسم المدرسه'),
                        Forms\Components\TextInput::make('to_school_admin')->label('الاداره'),
                        Forms\Components\TextInput::make('to_school_governorate')->label('المحافظه'),
                        Forms\Components\DatePicker::make('request_date')->label('التاريخ'),
                    ])->columns(2),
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
                TextEntry::make('student_code')
                    ->label('الرقم الكودي')
                    ->badge()
                    ->color('primary')
                    ->placeholder('غير محدد'),
                TextEntry::make('national_id')
                    ->label('الرقم القومي')
                    ->placeholder('غير محدد'),
                TextEntry::make('nationality')
                    ->label('الجنسية')
                    ->placeholder('غير محدد'),
                TextEntry::make('birth_date')
                    ->label('تاريخ الميلاد')
                    ->date('d/m/Y')
                    ->placeholder('غير محدد'),
            ])->columns(3),

            Section::make('البيانات الدراسية')->schema([
                TextEntry::make('from_school')
                    ->label('من مدرسة')
                    ->placeholder('غير محدد'),
                TextEntry::make('stage')
                    ->label('المرحلة')
                    ->badge()
                    ->color('info'),
                TextEntry::make('grade')
                    ->label('الصف الدراسي')
                    ->badge()
                    ->color('warning'),
                TextEntry::make('education_system')
                    ->label('نظام التعليم')
                    ->badge()
                    ->color('success'),
            ])->columns(2),

            Section::make('بيانات ولي الأمر')->schema([
                TextEntry::make('guardian_name')
                    ->label('اسم ولي أمر الطالب')
                    ->placeholder('غير محدد'),
                TextEntry::make('guardian_national_id')
                    ->label('الرقم القومي لولي الأمر')
                    ->placeholder('غير محدد'),
            ])->columns(2),

            Section::make('بيانات التحويل')->schema([
                TextEntry::make('reason')
                    ->label('سبب التحويل')
                    ->placeholder('غير محدد')
                    ->columnSpanFull(),
                TextEntry::make('fees_status')
                    ->label('الموقف من سداد الرسوم')
                    ->placeholder('غير محدد'),
                TextEntry::make('books_tablet_status')
                    ->label('استلام الكتب والتابلت')
                    ->placeholder('غير محدد'),
                TextEntry::make('transfer_fees_date')
                    ->label('تاريخ تسديد رسوم التحويل')
                    ->date('d/m/Y')
                    ->placeholder('غير محدد'),
                TextEntry::make('transfer_entity')
                    ->label('الجهة')
                    ->placeholder('غير محدد'),
            ])->columns(2),

            Section::make('المدرسة المطلوب التحويل إليها')->schema([
                TextEntry::make('to_school_name')
                    ->label('اسم المدرسة')
                    ->size('lg')
                    ->weight('bold')
                    ->placeholder('غير محدد'),
                TextEntry::make('to_school_admin')
                    ->label('الإدارة')
                    ->badge()
                    ->color('warning')
                    ->placeholder('غير محدد'),
                TextEntry::make('to_school_governorate')
                    ->label('المحافظة')
                    ->badge()
                    ->color('primary')
                    ->placeholder('غير محدد'),
                TextEntry::make('request_date')
                    ->label('التاريخ')
                    ->date('d/m/Y')
                    ->badge()
                    ->color('success')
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
                Tables\Columns\TextColumn::make('student_name')
                    ->label('اسم الطالب')
                    ->searchable()
                    ->sortable(),

                Tables\Columns\TextColumn::make('student_code')
                    ->label('الكود')
                    ->toggleable(),

                Tables\Columns\TextColumn::make('national_id')
                    ->label('الرقم القومي')
                    ->toggleable(),

                Tables\Columns\TextColumn::make('from_school')
                    ->label('من مدرسه')
                    ->toggleable(),

                Tables\Columns\TextColumn::make('to_school_name')
                    ->label('إلى مدرسه')
                    ->toggleable(),

                Tables\Columns\TextColumn::make('stage')
                    ->label('المرحلة')
                    ->badge()
                    ->color('info')
                    ->sortable()
                    ->toggleable(),

                Tables\Columns\TextColumn::make('education_system')
                    ->label('نظام التعليم')
                    ->badge()
                    ->color('success')
                    ->sortable()
                    ->toggleable(),

                Tables\Columns\TextColumn::make('to_school_governorate')
                    ->label('المحافظة')
                    ->sortable()
                    ->toggleable(),

                Tables\Columns\TextColumn::make('request_date')
                    ->label('التاريخ')
                    ->date('d/m/Y')
                    ->sortable()
                    ->toggleable(),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('stage')
                    ->label('المرحلة')
                    ->options([
                        'ابتدائي' => 'ابتدائي',
                        'إعدادي' => 'إعدادي',
                        'ثانوي' => 'ثانوي',
                    ]),

                Tables\Filters\SelectFilter::make('education_system')
                    ->label('نظام التعليم')
                    ->options([
                        'رسمي' => 'رسمي',
                        'خدمات' => 'خدمات',
                        'عمال' => 'عمال',
                    ]),

                Tables\Filters\SelectFilter::make('to_school_governorate')
                    ->label('المحافظة')
                    ->options(
                        fn() => \App\Models\TransferRequest::query()
                            ->select('to_school_governorate')
                            ->distinct()
                            ->pluck('to_school_governorate', 'to_school_governorate')
                            ->toArray()
                    ),

                Tables\Filters\Filter::make('request_date')
                    ->form([
                        Forms\Components\DatePicker::make('from')->label('من تاريخ'),
                        Forms\Components\DatePicker::make('until')->label('إلى تاريخ'),
                    ])
                    ->query(
                        fn($query, $data) => $query
                            ->when($data['from'], fn($q, $date) => $q->whereDate('request_date', '>=', $date))
                            ->when($data['until'], fn($q, $date) => $q->whereDate('request_date', '<=', $date))
                    )
                    ->label('التاريخ'),
            ], layout: \Filament\Tables\Enums\FiltersLayout::AboveContent)
            ->defaultSort('request_date', 'desc')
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
            'index' => Pages\ListTransferRequests::route('/'),
            'create' => Pages\CreateTransferRequest::route('/create'),
            'view' => Pages\ViewTransferRequest::route('/{record}'),
            'edit' => Pages\EditTransferRequest::route('/{record}/edit'),
        ];
    }
}