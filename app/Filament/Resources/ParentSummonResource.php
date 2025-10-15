<?php

namespace App\Filament\Resources;

use App\Filament\Resources\ParentSummonResource\Pages;
use App\Models\ParentSummon;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Tables\Actions\Action;
use Illuminate\Database\Eloquent\Model;
use Filament\Tables\Enums\FiltersLayout;
use Filament\Tables\Filters\Filter;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Filters\TernaryFilter;

class ParentSummonResource extends Resource
{
    protected static ?string $model = ParentSummon::class;
    protected static ?string $navigationIcon = 'heroicon-o-document-text';
    protected static ?string $navigationLabel = 'إضافة استدعاء ولي أمر';
    protected static ?string $pluralLabel = 'استدعاءات أولياء الأمور';
    protected static ?string $modelLabel = 'استدعاء ولي أمر';
    protected static ?string $navigationGroup = 'شؤون الطلبة';

    public static function getNavigationBadge(): ?string
    {
        return (string) static::getModel()::count();
    }

    public static function form(Form $form): Form
    {
        return $form->schema([
            Forms\Components\Section::make('بيانات استدعاء ولي الأمر')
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
                                $student = \App\Models\User::with(['grade', 'classroom'])->find($state);
                                if ($student) {
                                    $set('grade_id', $student->grade_id ?? null);
                                    $set('classroom_id', $student->classroom_id ?? null);
                                    $set('parent_name', $student->guardian_name ?? $student->father_name ?? '');
                                    $set('student_name', $student->name);
                                    $set('grade_name', $student->grade?->grade_name ?? '');
                                    $set('classroom_name', $student->classroom?->name ?? '');
                                }
                            }
                        })
                        ->helperText('اختر الطالب لعرض معاينة الاستدعاء'),

                    Forms\Components\Textarea::make('reason')
                        ->label('سبب الاستدعاء')
                        ->required()
                        ->rows(3)
                        ->placeholder('مثال: لمناقشة سلوك الطالب، لمناقشة المستوى الدراسي، إلخ...')
                        ->columnSpanFull(),

                    Forms\Components\Hidden::make('grade_id'),
                    Forms\Components\Hidden::make('classroom_id'),
                    Forms\Components\Hidden::make('school')->default('مدرسة الفردوس الرسمية المتميزة للغات'),
                    Forms\Components\Hidden::make('academic_year')->default(fn() => now()->format('Y') . '/' . now()->addYear()->format('Y')),
                    Forms\Components\Hidden::make('summon_date')->default(fn() => now()->format('Y-m-d')),
                    Forms\Components\Hidden::make('parent_name'),
                    Forms\Components\Hidden::make('student_affairs_officer')->default('نادية عزمي'),
                    Forms\Components\Hidden::make('stage_deputy')->default('مروة حامد'),
                    Forms\Components\Hidden::make('school_principal')->default('مروة حامد'),
                    Forms\Components\Hidden::make('administration')->default('إدارة غرب المنصورة التعليمية'),
                    
                    // Hidden fields for live preview
                    Forms\Components\Hidden::make('student_name'),
                    Forms\Components\Hidden::make('stage_name'),
                    Forms\Components\Hidden::make('grade_name'),
                    Forms\Components\Hidden::make('classroom_name'),
                ]),

            Forms\Components\Section::make('المعاينة المباشرة')
                ->schema([
                    Forms\Components\View::make('filament.forms.components.live-pdf-preview-parent-summon')
                        ->label('معاينة فورية لاستدعاء ولي الأمر'),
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

                Tables\Columns\TextColumn::make('summon_date')
                    ->label('تاريخ الاستدعاء')
                    ->date('d/m/Y')
                    ->sortable(),

                Tables\Columns\TextColumn::make('reason')
                    ->label('السبب')
                    ->limit(30)
                    ->tooltip(function (ParentSummon $record): string {
                        return $record->reason;
                    }),

                Tables\Columns\TextColumn::make('parent_name')
                    ->label('ولي الأمر')
                    ->searchable(),

                Tables\Columns\IconColumn::make('pdf_path')
                    ->label('PDF محفوظ')
                    ->boolean()
                    ->trueIcon('heroicon-o-check-circle')
                    ->falseIcon('heroicon-o-x-circle')
                    ->trueColor('success')
                    ->falseColor('danger')
                    ->getStateUsing(fn ($record) => ! empty($record->pdf_path)),

                Tables\Columns\TextColumn::make('created_at')
                    ->label('تاريخ الإنشاء')
                    ->dateTime('d/m/Y H:i')
                    ->sortable(),
            ])
            ->defaultSort('created_at', 'desc')

            ->filters([
                SelectFilter::make('grade_id')
                    ->label('الصف')
                    ->options(\App\Models\Grade::pluck('grade_name', 'id')->toArray()),

                SelectFilter::make('classroom_id')
                    ->label('الفصل')
                    ->options(\App\Models\Classroom::pluck('name', 'id')->toArray()),

                TernaryFilter::make('has_pdf')
                    ->label('PDF محفوظ')
                    ->trueLabel('نعم')
                    ->falseLabel('لا')
                    ->queries(
                        true: fn ($q) => $q->whereNotNull('pdf_path'),
                        false: fn ($q) => $q->whereNull('pdf_path'),
                        blank: fn ($q) => $q
                    )
                    ->indicateUsing(fn ($state) => match ($state) {
                        true  => 'PDF: نعم',
                        false => 'PDF: لا',
                        default => null,
                    }),
            ], layout: FiltersLayout::AboveContent)
            ->filtersFormColumns(3)
            ->persistFiltersInSession()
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
                        ->url(fn($record) => route('parent-summon.print-email', $record->id))
                        ->openUrlInNewTab(),

                    Action::make('print_and_whatsapp')
                        ->label('ارسال عبر الواتس اب فقط')
                        ->icon('heroicon-o-chat-bubble-left-right')
                        ->color('info')
                        ->url(fn($record) => route('parent-summon.print-whatsapp', $record->id))
                        ->openUrlInNewTab(),

                    Action::make('print_pdf')
                        ->label('طباعة')
                        ->icon('heroicon-o-printer')
                        ->color('primary')
                        ->url(fn($record) => route('parent-summon.save-print', $record->id))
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
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index'  => Pages\ListParentSummons::route('/'),
            'create' => Pages\CreateParentSummon::route('/create'),
            'view'   => Pages\ViewParentSummon::route('/{record}'),
            'edit'   => Pages\EditParentSummon::route('/{record}/edit'),
        ];
    }
}

