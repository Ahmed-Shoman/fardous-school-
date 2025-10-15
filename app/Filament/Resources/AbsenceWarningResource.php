<?php

namespace App\Filament\Resources;

use App\Filament\Resources\AbsenceWarningResource\Pages;
use App\Models\AbsenceWarning;
use App\Models\User;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Tables\Enums\FiltersLayout;
use Filament\Tables\Filters\SelectFilter;
use Filament\Notifications\Notification;

class AbsenceWarningResource extends Resource
{
    protected static ?string $model = AbsenceWarning::class;
    protected static ?string $navigationIcon = 'heroicon-o-exclamation-triangle';
    protected static ?string $navigationLabel = 'إنذارات الغياب';
    protected static ?string $pluralLabel = 'إنذارات الغياب';
    protected static ?string $navigationGroup = 'شؤون الطلبة';

    public static function getNavigationBadge(): ?string
    {
        return (string) static::getModel()::count();
    }

    public static function form(Form $form): Form
    {
        return $form->schema([
            Forms\Components\Section::make('بيانات الإنذار')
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
                                $student = User::with('grade.stage.agent')->find($state);
                                if ($student) {
                                    $set('grade_id', $student->grade_id);
                                    $set('national_id', $student->national_id ?? '');
                                    $set('birth_date', $student->birth_date);
                                    $set('parent_name', $student->guardian_name ?? $student->father_name ?? '');
                                    $set('religion', $student->religion ?? 'مسلم');

                                    $set('student_name', $student->name);
                                    $set('stage_name', $student->grade?->stage?->stage_name ?? '');
                                    $set('grade_name', $student->grade?->grade_name ?? '');
                                    $set('birth_date_display', $student->birth_date ? \Carbon\Carbon::parse($student->birth_date)->format('d/m/Y') : '');
                                    $set('national_id_display', $student->national_id ?? '');
                                    $agentName = $student->grade?->stage?->agent?->agent_name ?? 'مروة حامد';
                                    $set('stage_deputy', $agentName);
                                }
                            }
                        })
                        ->helperText('اختر الطالب لعرض معاينة الإنذار'),

                    Forms\Components\Hidden::make('grade_id'),
                    Forms\Components\Hidden::make('school')->default('مدرسة الفردوس الرسمية المتميزة للغات'),
                    Forms\Components\Hidden::make('national_id'),
                    Forms\Components\Hidden::make('birth_date'),
                    Forms\Components\Hidden::make('parent_name'),
                    Forms\Components\Hidden::make('religion'),
                    Forms\Components\Hidden::make('academic_year')->default(fn() => now()->format('Y') . '/' . now()->addYear()->format('Y')),
                    Forms\Components\Hidden::make('message')->default('قد تغيب عن المدرسة (15) يوماً ولم ترد منكم الأسباب المقبولة بعدم الحضور لذا نذكركم بأنه إذا لم يتقدم الطالب بسبب مقنع لفترة الغياب ستقوم المدرسة باتخاذ الإجراءات القانونية اللازمة وشكراً.'),
                    Forms\Components\Hidden::make('issued_on_day')->default(fn() => now()->format('Y-m-d')),
                    Forms\Components\Hidden::make('student_affairs_officer')->default('نادية عزمي'),
                    Forms\Components\Hidden::make('stage_deputy')->default('مروة حامد'),
                    Forms\Components\Hidden::make('school_principal')->default('مروة حامد'),
                    Forms\Components\Hidden::make('administration')->default('إدارة شرق مدينة نصر التعليمية'),
                    Forms\Components\Hidden::make('student_name'),
                    Forms\Components\Hidden::make('stage_name'),
                    Forms\Components\Hidden::make('grade_name'),
                    Forms\Components\Hidden::make('birth_date_display'),
                    Forms\Components\Hidden::make('national_id_display'),
                ]),

            Forms\Components\Section::make('المعاينة المباشرة')
                ->schema([
                    Forms\Components\View::make('filament.forms.components.live-pdf-preview-absence-warning')
                        ->label('معاينة فورية لإنذار الغياب'),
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
                    ->sortable(),
            ])
            ->defaultSort('created_at', 'desc')
            ->filters([
                SelectFilter::make('user.grade_id')
                    ->label('الصف الدراسي')
                    ->relationship('user.grade', 'grade_name'),

                SelectFilter::make('user.classroom_id')
                    ->label('الفصل')
                    ->relationship('user.classroom', 'name'),
            ], layout: FiltersLayout::AboveContent)
            ->persistFiltersInSession()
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
                        ->url(fn($record) => route('absence-warning.print-email', $record->id))
                        ->openUrlInNewTab(),

                    Tables\Actions\Action::make('print_and_whatsapp')
                        ->label('ارسال عبر الواتس اب فقط')
                        ->icon('heroicon-o-chat-bubble-left-right')
                        ->color('info')
                        ->url(fn($record) => route('absence-warning.print-whatsapp', $record->id))
                        ->openUrlInNewTab(),

                    Tables\Actions\Action::make('print_pdf')
                        ->label('طباعة')
                        ->icon('heroicon-o-printer')
                        ->color('primary')
                        ->url(fn($record) => route('absence-warning.save-print', $record->id))
                        ->openUrlInNewTab(),
                ])
                    ->label('إجراءات PDF')
                    ->icon('heroicon-o-document-text')
                    ->color('primary')
                    ->button(),

                Tables\Actions\DeleteAction::make()->label('حذف'),
            ])
            ->bulkActions([
                Tables\Actions\DeleteBulkAction::make()->label(' حذف المحدد'),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index'  => Pages\ListAbsenceWarnings::route('/'),
            'create' => Pages\CreateAbsenceWarning::route('/create'),
            'view'   => Pages\ViewAbsenceWarning::route('/{record}'),
            'edit'   => Pages\EditAbsenceWarning::route('/{record}/edit'),
        ];
    }
}
