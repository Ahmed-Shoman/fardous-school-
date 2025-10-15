<?php

namespace App\Filament\Resources;

use App\Filament\Resources\StudentCardResource\Pages;
use App\Models\StudentCard;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Forms\Components\Section;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Tables\Enums\FiltersLayout;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Filters\TernaryFilter;
use Filament\Infolists;
use Filament\Infolists\Infolist;

class StudentCardResource extends Resource
{
    protected static ?string $model = StudentCard::class;

    protected static ?string $navigationIcon  = 'heroicon-o-identification';
    protected static ?string $navigationGroup = 'شؤون الطلبة';
    protected static ?string $navigationLabel = 'كارنيه الطالب';
    protected static ?string $pluralLabel     = 'كارنيهات الطلاب';
    protected static ?string $modelLabel      = 'كارنيه الطالب';

    public static function getNavigationBadge(): ?string
    {
        return cache()->remember('student_cards_count', 300, function () {
            return (string) static::getModel()::count();
        });
    }

    public static function form(Form $form): Form
    {
        return $form
            ->schema([

                Section::make('بيانات الكارنيه')
                    ->description('اختر الطالب وارفع صورته')
                    ->schema([
                        Forms\Components\Select::make('user_id')
                            ->label('اسم الطالب')
                            ->relationship('student', 'name')
                            ->searchable()
                            ->preload()
                            ->required()
                            ->live(debounce: 300)
                            ->afterStateUpdated(function ($state, callable $set) {
                                if ($state) {
                                    $student = \App\Models\User::with(['grade', 'classroom'])->find($state);
                                    if ($student) {
                                        $set('student_name', $student->name);
                                        $set('grade_id', $student->grade_id);
                                        $set('classroom_id', $student->classroom_id);
                                        $set('grade_name', $student->grade?->grade_name ?? '');
                                        $set('classroom_name', $student->classroom?->name ?? '');
                                        $set('academic_year', now()->format('Y') . '/' . now()->addYear()->format('Y'));
                                        $set('school_motto', 'العلم أساس التقدم');
                                    }
                                }
                            })
                            ->helperText('اختر الطالب لملء البيانات تلقائياً')
                            ->columnSpanFull(),

                        Forms\Components\FileUpload::make('student_photo')
                            ->label('صورة الطالب')
                            ->image()
                            ->imageEditor()
                            ->directory('student-photos')
                            ->maxSize(1024)
                            ->imageResizeMode('cover')
                            ->imageCropAspectRatio('1:1')
                            ->imageResizeTargetWidth('600')
                            ->imageResizeTargetHeight('600')
                            ->acceptedFileTypes(['image/jpeg', 'image/jpg', 'image/png'])
                            ->helperText('الصورة يجب أن تكون: خلفية بيضاء، ملامح واضحة، 600x600 بكسل، أقل من 1 ميجا')
                            ->validationMessages([
                                'required' => 'صورة الطالب مطلوبة',
                                'image' => 'الملف يجب أن يكون صورة',
                                'max' => 'حجم الصورة يجب أن يكون أقل من 1 ميجا',
                            ])
                            ->columnSpanFull(),

                        Forms\Components\Hidden::make('student_name'),
                        Forms\Components\Hidden::make('grade_id'),
                        Forms\Components\Hidden::make('classroom_id'),
                        Forms\Components\Hidden::make('grade_name'),
                        Forms\Components\Hidden::make('classroom_name'),
                        Forms\Components\Hidden::make('academic_year')->default(fn() => now()->format('Y') . '/' . now()->addYear()->format('Y')),
                        Forms\Components\Hidden::make('school_motto')->default('العلم أساس التقدم'),
                    ]),

                Section::make('المعاينة المباشرة')

                    ->schema([
                        Forms\Components\View::make('filament.forms.components.live-pdf-preview-student-card')
                            ->label('معاينة فورية لكارنيه الطالب'),
                    ])
                    ->collapsible()
                    ->collapsed(true),
            ]);
    }

    public static function infolist(Infolist $infolist): Infolist
    {
        return $infolist
            ->schema([
                Infolists\Components\Section::make('بيانات الكارنيه')
                    ->schema([
                        Infolists\Components\Grid::make(3)
                            ->schema([
                                Infolists\Components\Group::make([
                                    Infolists\Components\TextEntry::make('student.name')
                                        ->label('اسم الطالب')
                                        ->icon('heroicon-o-user')
                                        ->color('primary'),

                                    Infolists\Components\TextEntry::make('grade.grade_name')
                                        ->label('الصف')
                                        ->icon('heroicon-o-academic-cap'),

                                    Infolists\Components\TextEntry::make('classroom.name')
                                        ->label('الفصل')
                                        ->icon('heroicon-o-building-office-2'),

                                    Infolists\Components\TextEntry::make('academic_year')
                                        ->label('العام الدراسي')
                                        ->icon('heroicon-o-calendar'),

                                    Infolists\Components\TextEntry::make('school_motto')
                                        ->label('شعار المدرسة')
                                        ->icon('heroicon-o-light-bulb')
                                        ->default('العلم أساس التقدم'),
                                ])->columnSpan(2),

                                Infolists\Components\ImageEntry::make('student_photo')
                                    ->label('صورة الطالب')
                                    ->circular()
                                    ->size(150)
                                    ->columnSpan(1),
                            ]),
                    ]),

                Infolists\Components\Section::make('معلومات إضافية')
                    ->schema([
                        Infolists\Components\TextEntry::make('created_at')
                            ->label('تاريخ الإنشاء')
                            ->dateTime('d/m/Y H:i')
                            ->icon('heroicon-o-clock'),

                        Infolists\Components\TextEntry::make('updated_at')
                            ->label('آخر تحديث')
                            ->dateTime('d/m/Y H:i')
                            ->icon('heroicon-o-arrow-path'),
                    ])->columns(2),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->modifyQueryUsing(fn ($query) => $query->with(['student', 'grade', 'classroom']))
            ->columns([
                Tables\Columns\TextColumn::make('student.name')
                    ->label('اسم الطالب')
                    ->searchable()
                    ->sortable(),

                Tables\Columns\TextColumn::make('grade.grade_name')
                    ->label('الصف')
                    ->badge()
                    ->color('info')
                    ->sortable(),

                Tables\Columns\TextColumn::make('classroom.name')
                    ->label('الفصل')
                    ->badge()
                    ->color('warning')
                    ->sortable(),

                Tables\Columns\TextColumn::make('academic_year')
                    ->label('العام الدراسي')
                    ->searchable()
                    ->sortable(),

                Tables\Columns\ImageColumn::make('student_photo')
                    ->label('صورة الطالب')
                    ->circular()
                    ->size(40),
            ])
            ->defaultSort('created_at', 'desc')
            ->defaultPaginationPageOption(25)
            ->paginationPageOptions([10, 25, 50, 100])

            ->filters([
                SelectFilter::make('user_id')
                    ->label('الطالب')
                    ->relationship('student', 'name')
                    ->searchable()
                    ->preload(),

                SelectFilter::make('grade_id')
                    ->label('الصف')
                    ->relationship('grade', 'grade_name')
                    ->searchable()
                    ->preload(),

                SelectFilter::make('classroom_id')
                    ->label('الفصل')
                    ->relationship('classroom', 'name')
                    ->searchable()
                    ->preload(),
            ], layout: FiltersLayout::AboveContent)
            ->filtersFormColumns(3)
            ->persistFiltersInSession()

            ->actions([
                Tables\Actions\ViewAction::make()
                    ->label('عرض')
                    ->url(fn ($record) => StudentCardResource::getUrl('view', ['record' => $record])),
                Tables\Actions\EditAction::make()->label('تعديل'),

                Tables\Actions\ActionGroup::make([
                    Tables\Actions\Action::make('print_and_email')
                        ->label('ارسال عبر الايميل فقط')
                        ->icon('heroicon-o-envelope')
                        ->color('success')
                        ->url(fn($record) => route('student-card.print-email', $record->id))
                        ->openUrlInNewTab(),

                    Tables\Actions\Action::make('print_and_whatsapp')
                        ->label('ارسال عبر الواتس اب فقط')
                        ->icon('heroicon-o-chat-bubble-left-right')
                        ->color('info')
                        ->url(fn($record) => route('student-card.print-whatsapp', $record->id))
                        ->openUrlInNewTab(),

                    Tables\Actions\Action::make('print_pdf')
                        ->label('طباعة')
                        ->icon('heroicon-o-printer')
                        ->color('primary')
                        ->url(fn($record) => route('student-card.save-print', $record->id))
                        ->openUrlInNewTab(),
                ])
                    ->label('طباعة الكارنيه')
                    ->icon('heroicon-o-printer')
                    ->color('primary')
                    ->button(),

                Tables\Actions\DeleteAction::make()->label('حذف'),
            ])
            ->bulkActions([
                Tables\Actions\DeleteBulkAction::make()->label('حذف المحدد'),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index'  => Pages\ListStudentCards::route('/'),
            'create' => Pages\CreateStudentCard::route('/create'),
            'view'   => Pages\ViewStudentCard::route('/{record}'),
            'edit'   => Pages\EditStudentCard::route('/{record}/edit'),
        ];
    }
}