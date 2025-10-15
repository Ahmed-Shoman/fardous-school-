<?php

namespace App\Filament\Resources;

use Filament\Forms;
use App\Models\User;
use Filament\Tables;
use App\Models\Grade;
use Filament\Forms\Form;
use Filament\Tables\Table;
use Filament\Resources\Resource;
use App\Models\StudentExitPermit;
use Filament\Tables\Actions\Action;
use App\Models\Classroom;
use App\Filament\Resources\StudentExitPermitResource\Pages;
use Filament\Notifications\Notification;
use Filament\Tables\Enums\FiltersLayout;
use Filament\Tables\Filters\Filter;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Filters\TernaryFilter;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\TextInput;

class StudentExitPermitResource extends Resource
{
    protected static ?string $model = StudentExitPermit::class;

    protected static ?string $navigationIcon = 'heroicon-o-arrow-right-on-rectangle';
    protected static ?string $navigationLabel = 'إضافة تصريح خروج';
    protected static ?string $pluralLabel = 'تصاريح الخروج';
    protected static ?string $modelLabel = 'تصريح خروج';
    protected static ?string $navigationGroup = 'شؤون الطلبة';

    public static function getNavigationBadge(): ?string
    {
        return (string) static::getModel()::count();
    }

    public static function form(Form $form): Form
    {
        return $form->schema([
            Forms\Components\Section::make('بيانات تصريح الخروج')
                ->schema([
                    Forms\Components\Select::make('user_id')
                        ->label('اسم الطالب')
                        ->relationship('user', 'name')
                        ->searchable()
                        ->preload()
                        ->required()
                        ->live(debounce: 300)
                        ->placeholder('.....................')
                        ->disabled(fn($livewire) => $livewire instanceof \Filament\Resources\Pages\ViewRecord)
                        ->afterStateUpdated(function ($state, callable $set) {
                            if ($state) {
                                $student = User::with(['grade', 'classroom'])->find($state);
                                if ($student) {
                                    $set('grade_id', $student->grade_id ?? null);
                                    $set('classroom_id', $student->classroom_id ?? null);
                                    $set('parent_signature', $student->guardian_name ?? $student->father_name ?? '');

                                    $set('student_name', $student->name);
                                    $set('grade_name', $student->grade?->grade_name ?? '');
                                    $set('classroom_name', $student->classroom?->name ?? '');
                                }
                            }
                        })
                        ->helperText('اختر الطالب لعرض معاينة تصريح الخروج'),

                    Forms\Components\Textarea::make('reason')
                        ->label('سبب الخروج')
                        ->required()
                        ->rows(3)
                        ->placeholder('مثال: للذهاب إلى الطبيب، ظرف عائلي، إلخ...')
                        ->live(debounce: 300) 
                        ->columnSpanFull(),


                    Forms\Components\Hidden::make('grade_id'),
                    Forms\Components\Hidden::make('classroom_id'),
                    Forms\Components\Hidden::make('school')->default('مدرسة الفردوس الرسمية المتميزة للغات'),
                    Forms\Components\Hidden::make('academic_year')->default(fn() => now()->format('Y') . '/' . now()->addYear()->format('Y')),
                    Forms\Components\Hidden::make('exit_date')->default(fn() => now()->format('Y-m-d')),
                    Forms\Components\Hidden::make('parent_signature'),
                    Forms\Components\Hidden::make('student_affairs_officer')->default('نادية عزمي'),
                    Forms\Components\Hidden::make('stage_deputy')->default('مروة حامد'),
                    Forms\Components\Hidden::make('school_principal')->default('مروة حامد'),
                    Forms\Components\Hidden::make('administration')->default('إدارة غرب المنصورة التعليمية'),

                    // Hidden fields for live preview
                    Forms\Components\Hidden::make('student_name'),
                    Forms\Components\Hidden::make('grade_name'),
                    Forms\Components\Hidden::make('classroom_name'),
                ]),

            Forms\Components\Section::make('المعاينة المباشرة')
                ->schema([
                    Forms\Components\View::make('filament.forms.components.live-pdf-preview-student-exit-permit')
                        ->label('معاينة فورية لتصريح الخروج'),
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

                Tables\Columns\TextColumn::make('exit_date')
                    ->label('تاريخ الخروج')
                    ->date('d/m/Y')
                    ->sortable(),

                Tables\Columns\TextColumn::make('reason')
                    ->label('السبب')
                    ->limit(30)
                    ->tooltip(function (StudentExitPermit $record): string {
                        return $record->reason;
                    }),

                Tables\Columns\TextColumn::make('parent_signature')
                    ->label('توقيع ولي الأمر')
                    ->searchable(),

                Tables\Columns\IconColumn::make('pdf_path')
                    ->label('PDF محفوظ')
                    ->boolean()
                    ->trueIcon('heroicon-o-check-circle')
                    ->falseIcon('heroicon-o-x-circle')
                    ->trueColor('success')
                    ->falseColor('danger')
                    ->getStateUsing(fn($record) => ! empty($record->pdf_path)),

                Tables\Columns\TextColumn::make('created_at')
                    ->label('تاريخ الإنشاء')
                    ->dateTime('d/m/Y H:i')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->defaultSort('created_at', 'desc')

            ->filters([

                SelectFilter::make('grade_id')
                    ->label('الصف')
                    ->options(Grade::pluck('grade_name', 'id')->toArray()),

                SelectFilter::make('classroom_id')
                    ->label('الفصل')
                    ->options(Classroom::pluck('name', 'id')->toArray()),

                SelectFilter::make('academic_year')
                    ->label('العام الدراسي')
                    ->options(
                        StudentExitPermit::query()
                            ->select('academic_year')
                            ->distinct()
                            ->orderBy('academic_year', 'desc')
                            ->pluck('academic_year', 'academic_year')
                            ->toArray()
                    ),

                TernaryFilter::make('has_pdf')
                    ->label('PDF محفوظ')
                    ->trueLabel('نعم')
                    ->falseLabel('لا')
                    ->queries(
                        true: fn($q) => $q->whereNotNull('pdf_path'),
                        false: fn($q) => $q->whereNull('pdf_path'),
                        blank: fn($q) => $q
                    )
                    ->indicateUsing(fn($state) => match ($state) {
                        true  => 'PDF: نعم',
                        false => 'PDF: لا',
                        default => null,
                    }),
            ], layout: FiltersLayout::AboveContent)
            ->filtersFormColumns(4)
            ->actions([
                Tables\Actions\ViewAction::make()->label('عرض'),
                Tables\Actions\EditAction::make()->label('تعديل'),

                Tables\Actions\ActionGroup::make([
                    Action::make('open_saved_pdf')
                        ->label('فتح ملف PDF المحفوظ')
                        ->icon('heroicon-o-document')
                        ->color('gray')
                        ->visible(fn($record) => $record->hasSavedPdf())
                        ->url(fn($record) => $record->getPdfUrl())
                        ->openUrlInNewTab(),

                    Action::make('print_and_email')
                        ->label('ارسال عبر الايميل فقط')
                        ->icon('heroicon-o-envelope')
                        ->color('success')
                        ->url(fn($record) => route('student-exit-permit.print-email', $record->id))
                        ->openUrlInNewTab(),

                    Action::make('print_and_whatsapp')
                        ->label('ارسال عبر الواتس اب فقط')
                        ->icon('heroicon-o-chat-bubble-left-right')
                        ->color('info')
                        ->url(fn($record) => route('student-exit-permit.print-whatsapp', $record->id))
                        ->openUrlInNewTab(),

                    Action::make('print_pdf')
                        ->label('طباعة')
                        ->icon('heroicon-o-printer')
                        ->color('primary')
                        ->url(fn($record) => route('student-exit-permit.save-print', $record->id))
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
                        ->label('حذف المحدد')
                        ->icon('heroicon-o-trash'),
                ]),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index'  => Pages\ListStudentExitPermits::route('/'),
            'create' => Pages\CreateStudentExitPermit::route('/create'),
            'view'   => Pages\ViewStudentExitPermit::route('/{record}'),
            'edit'   => Pages\EditStudentExitPermit::route('/{record}/edit'),
        ];
    }
}
