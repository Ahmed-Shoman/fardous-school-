<?php

namespace App\Filament\Resources;

use App\Filament\Resources\HealthInsuranceLetterResource\Pages;
use App\Models\HealthInsuranceLetter;
use App\Models\User;
use App\Models\Grade;
use App\Models\Classroom;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Notifications\Notification;

class HealthInsuranceLetterResource extends Resource
{
    protected static ?string $model = HealthInsuranceLetter::class;
    protected static ?string $navigationIcon = 'heroicon-o-heart';
    protected static ?string $navigationLabel = 'إضافة خطاب تأمين صحي';
    protected static ?string $pluralLabel = 'خطابات تأمين صحي';
    protected static ?string $modelLabel = 'خطاب تأمين صحي';
    protected static ?string $navigationGroup = 'شؤون الطلبة';

    public static function getNavigationBadge(): ?string
    {
        return (string) static::getModel()::count();
    }

    public static function form(Form $form): Form
    {
        return $form->schema([
            Forms\Components\Section::make(' بيانات خطاب التأمين الصحي')
                ->schema([
                    Forms\Components\Select::make('user_id')
                        ->label('اسم الطالب')
                        ->relationship('user', 'name')
                        ->searchable()
                        ->preload()
                        ->required()
                        ->live(debounce: 300)
                        ->placeholder('.....................')
                        ->disabled(fn ($livewire) => $livewire instanceof \Filament\Resources\Pages\ViewRecord)
                        ->afterStateUpdated(function ($state, callable $set) {
                            if ($state) {
                                $student = User::with(['grade', 'classroom'])->find($state);
                                if ($student) {
                                    $set('grade_id', $student->grade_id ?? null);
                                    $set('classroom_id', $student->classroom_id ?? null);

                                    $set('student_name', $student->name);
                                    $set('grade_name', $student->grade?->grade_name ?? '');
                                    $set('classroom_name', $student->classroom?->name ?? '');
                                    $set('code', $student->code ?? '');
                                }
                            }
                        })
                        ->helperText('اختر الطالب لعرض معاينة الخطاب'),

                    Forms\Components\Hidden::make('grade_id'),
                    Forms\Components\Hidden::make('classroom_id'),
                    Forms\Components\Hidden::make('school_name')->default('مدرسة الفردوس الرسمية المتميزة للغات'),
                    Forms\Components\Hidden::make('academic_year')->default(fn() => now()->format('Y') . '/' . now()->addYear()->format('Y')),
                    Forms\Components\Hidden::make('code')->default(''),
                    Forms\Components\Hidden::make('health_office')->default('مكتب الصحة بغرب المنصورة'),
                    Forms\Components\Hidden::make('student_affairs_officer')->default('نادية عزمي'),
                    Forms\Components\Hidden::make('stage_deputy')->default('مروة حامد'),
                    Forms\Components\Hidden::make('school_principal')->default('مروة حامد'),
                    Forms\Components\Hidden::make('administration')->default('إدارة غرب المنصورة التعليمية'),
                    Forms\Components\Hidden::make('student_name'),
                    Forms\Components\Hidden::make('grade_name'),
                    Forms\Components\Hidden::make('classroom_name'),
                ]),

            Forms\Components\Section::make('المعاينة المباشرة')
                ->schema([
                    Forms\Components\View::make('filament.forms.components.live-pdf-preview-health-insurance')
                        ->label('معاينة فورية لخطاب التأمين الصحي'),
                ])
                ->collapsible()
                ->collapsed(false),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('user.name')
                    ->label('اسم الطالب')
                    ->searchable()
                    ->sortable(),

                Tables\Columns\TextColumn::make('academic_year')
                    ->label('العام الدراسي')
                    ->sortable(),

                Tables\Columns\TextColumn::make('card_number')
                    ->label('رقم البطاقة')
                    ->searchable()
                    ->copyable()
                    ->copyMessage('تم نسخ رقم البطاقة'),

                Tables\Columns\IconColumn::make('pdf_path')
                    ->label('ملف PDF محفوظ')
                    ->boolean()
                    ->trueIcon('heroicon-o-check-circle')
                    ->falseIcon('heroicon-o-x-circle')
                    ->trueColor('success')
                    ->falseColor('danger')
                    ->getStateUsing(fn($record) => $record->hasSavedPdf()),

                Tables\Columns\TextColumn::make('created_at')
                    ->label('تاريخ الإنشاء')
                    ->dateTime('d/m/Y H:i')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->defaultSort('created_at', 'desc')
            ->filters([
                Tables\Filters\SelectFilter::make('grade_id')
                    ->label('الصف')
                    ->relationship('grade', 'grade_name'),

                Tables\Filters\Filter::make('academic_year')
                    ->form([
                        Forms\Components\TextInput::make('academic_year')
                            ->label('العام الدراسي'),
                    ])
                    ->query(function ($query, array $data) {
                        return $query->when($data['academic_year'], fn($q, $year) => $q->where('academic_year', $year));
                    }),
            ])
            ->actions([
                Tables\Actions\ViewAction::make()->label('عرض'),
                Tables\Actions\EditAction::make()->label('تعديل'),

                Tables\Actions\ActionGroup::make([
                    Tables\Actions\Action::make('open_saved_pdf')
                        ->label('فتح ملف PDF المحفوظ')
                        ->icon('heroicon-o-document')
                        ->color('gray')
                        ->visible(fn($record) => $record->hasSavedPdf())
                        ->url(fn($record) => $record->getPdfUrl())
                        ->openUrlInNewTab(),

                    Tables\Actions\Action::make('print_and_email')
                        ->label('ارسال عبر الايميل فقط')
                        ->icon('heroicon-o-envelope')
                        ->color('success')
                        ->url(fn($record) => route('health-insurance.print-email', $record->id))
                        ->openUrlInNewTab(),

                    Tables\Actions\Action::make('print_and_whatsapp')
                        ->label('ارسال عبر الواتس اب فقط')
                        ->icon('heroicon-o-chat-bubble-left-right')
                        ->color('info')
                        ->url(fn($record) => route('health-insurance.print-whatsapp', $record->id))
                        ->openUrlInNewTab(),

                    Tables\Actions\Action::make('print_pdf')
                        ->label('طباعة')
                        ->icon('heroicon-o-printer')
                        ->color('primary')
                        ->url(fn($record) => route('health-insurance.save-print', $record->id))
                        ->openUrlInNewTab(),
                ])
                    ->label('إجراءات PDF')
                    ->icon('heroicon-o-document-text')
                    ->color('primary')
                    ->button(),

                Tables\Actions\DeleteAction::make()->label('حذف'),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make()
                        ->label('حذف المحدد'),
                ]),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index'  => Pages\ListHealthInsuranceLetters::route('/'),
            'create' => Pages\CreateHealthInsuranceLetter::route('/create'),
            'view'   => Pages\ViewHealthInsuranceLetter::route('/{record}'),
            'edit'   => Pages\EditHealthInsuranceLetter::route('/{record}/edit'),
        ];
    }
}
