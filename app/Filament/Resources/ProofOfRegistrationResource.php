<?php

namespace App\Filament\Resources;

use Filament\Forms;
use App\Models\User;
use Filament\Tables;
use App\Models\Grade;
use Filament\Forms\Form;
use Filament\Tables\Table;
use Filament\Resources\Resource;
use App\Models\ProofOfRegistration;
use Filament\Tables\Actions\Action;
use App\Filament\Resources\ProofOfRegistrationResource\Pages;
use Filament\Notifications\Notification;
use Filament\Tables\Enums\FiltersLayout;
use Filament\Tables\Filters\Filter;
use Filament\Tables\Filters\SelectFilter;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\DatePicker;

class ProofOfRegistrationResource extends Resource
{
    protected static ?string $model = ProofOfRegistration::class;
    protected static ?string $navigationIcon = 'heroicon-o-academic-cap';
    protected static ?string $navigationLabel = 'إضافة إثبات قيد';
    protected static ?string $pluralLabel = 'إثباتات القيد';
    protected static ?string $modelLabel = 'إثبات قيد';
    protected static ?string $navigationGroup = 'شؤون الطلبة';

    public static function getNavigationBadge(): ?string
    {
        return (string) static::getModel()::count();
    }

    public static function form(Form $form): Form
    {
        return $form->schema([
            Forms\Components\Section::make('بيانات إفادة القيد')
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
                                $student = \App\Models\User::with(['grade'])->find($state);
                                if ($student) {
                                    $set('religion', $student->religion ?? 'مسلم');
                                    $set('grade_id', $student->grade_id ?? null);
                                    $set('national_id', $student->national_id ?? '');
                                    $set('governorate', $student->governorate ?? '');
                                    $set('address', $student->father_address ?? '');
                                    $set('birth_date', $student->birth_date ?? '');
                                    $set('center', '');

                                    $set('student_name', $student->name);
                                    $set('grade_name', $student->grade?->grade_name ?? '');
                                    $set('birth_date_display', $student->birth_date ? \Carbon\Carbon::parse($student->birth_date)->format('d/m/Y') : '');
                                    $set('national_id_display', $student->national_id ?? '');
                                }
                            }
                        })
                        ->helperText('اختر الطالب لعرض معاينة إفادة القيد'),

                    Forms\Components\Hidden::make('grade_id'),
                    Forms\Components\Hidden::make('directorate')->default('الدقهلية'),
                    Forms\Components\Hidden::make('administration')->default('إدارة غرب المنصورة التعليمية'),
                    Forms\Components\Hidden::make('school')->default('مدرسة الفردوس الرسمية المتميزة للغات'),
                    Forms\Components\Hidden::make('academic_year')->default(fn() => now()->format('Y') . '/' . now()->addYear()->format('Y')),
                    Forms\Components\Hidden::make('student_status')->default('مقيد'),
                    Forms\Components\Hidden::make('national_id'),
                    Forms\Components\Hidden::make('birth_date'),
                    Forms\Components\Hidden::make('religion')->default('مسلم'),
                    Forms\Components\Hidden::make('address'),
                    Forms\Components\Hidden::make('center'),
                    Forms\Components\Hidden::make('governorate'),
                    Forms\Components\Hidden::make('student_affairs_officer')->default('نادية عزمي'),
                    Forms\Components\Hidden::make('stage_deputy')->default('مروة حامد'),
                    Forms\Components\Hidden::make('school_principal')->default('مروة حامد'),
                    Forms\Components\Hidden::make('notes'),

                    // Hidden fields for live preview
                    Forms\Components\Hidden::make('student_name'),
                    Forms\Components\Hidden::make('grade_name'),
                    Forms\Components\Hidden::make('birth_date_display'),
                    Forms\Components\Hidden::make('national_id_display'),
                ]),

            Forms\Components\Section::make('المعاينة المباشرة')
                ->schema([
                    Forms\Components\View::make('filament.forms.components.live-pdf-preview-proof-of-registration')
                        ->label('معاينة فورية لإثبات القيد'),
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

                Tables\Columns\TextColumn::make('grade.grade_name')
                    ->label('الصف')
                    ->default('غير محدد'),

                Tables\Columns\TextColumn::make('academic_year')
                    ->label('العام الدراسي')
                    ->sortable(),

                Tables\Columns\TextColumn::make('national_id')
                    ->label('الرقم القومي')
                    ->searchable()
                    ->copyable()
                    ->copyMessage('تم نسخ الرقم القومي')
                    ->copyMessageDuration(2000),

                Tables\Columns\TextColumn::make('student_status')
                    ->label('حالة الطالب')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'مقيد' => 'success',
                        'حالة قيده' => 'warning',
                        default => 'gray',
                    }),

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

                SelectFilter::make('student_status')
                    ->label('حالة الطالب')
                    ->options([
                        'مقيد' => 'مقيد',
                        'حالة قيده' => 'حالة قيده',
                    ]),

                SelectFilter::make('religion')
                    ->label('الديانة')
                    ->options([
                        'مسلم' => 'مسلم',
                        'مسيحي' => 'مسيحي',
                    ]),

                SelectFilter::make('grade_id')
                    ->label('الصف')
                    ->options(
                        Grade::query()
                            ->select('grade_name', 'id')
                            ->orderBy('id')
                            ->pluck('grade_name', 'id')
                            ->toArray()
                    ),

                SelectFilter::make('academic_year')
                    ->label('العام الدراسي')
                    ->options(
                        ProofOfRegistration::query()
                            ->select('academic_year')
                            ->distinct()
                            ->orderBy('academic_year', 'desc')
                            ->pluck('academic_year', 'academic_year')
                            ->toArray()
                    ),

                Filter::make('national_id_search')
                    ->label('الرقم القومي')
                    ->form([
                        TextInput::make('nid')
                            ->placeholder('ابحث بجزء من الرقم القومي'),
                    ])
                    ->query(function ($query, array $data) {
                        return $query->when(
                            filled($data['nid'] ?? null),
                            fn ($q) => $q->where('national_id', 'like', '%'.$data['nid'].'%')
                        );
                    })
                    ->indicateUsing(fn (array $data) =>
                        filled($data['nid'] ?? null) ? 'الرقم القومي يحتوي: "'.$data['nid'].'"' : null
                    ),
            ], layout: FiltersLayout::AboveContent)
            ->filtersFormColumns(5)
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
                        ->url(fn($record) => route('proof-registration.print-email', $record->id))
                        ->openUrlInNewTab(),

                    Tables\Actions\Action::make('print_and_whatsapp')
                        ->label('ارسال عبر الواتس اب فقط')
                        ->icon('heroicon-o-chat-bubble-left-right')
                        ->color('info')
                        ->url(fn($record) => route('proof-registration.print-whatsapp', $record->id))
                        ->openUrlInNewTab(),

                    Tables\Actions\Action::make('print_pdf')
                        ->label('طباعة')
                        ->icon('heroicon-o-printer')
                        ->color('primary')
                        ->url(fn($record) => route('proof-registration.save-print', $record->id))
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
            'index'  => Pages\ListProofOfRegistrations::route('/'),
            'create' => Pages\CreateProofOfRegistration::route('/create'),
            'view'   => Pages\ViewProofOfRegistration::route('/{record}'),
            'edit'   => Pages\EditProofOfRegistration::route('/{record}/edit'),
        ];
    }
}
