<?php

namespace App\Filament\Resources;

use App\Filament\Resources\StudentBehaviorResource\Pages;
use App\Models\StudentBehavior;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Infolists;
use Filament\Infolists\Infolist;
use Filament\Tables\Table;
use Filament\Tables\Actions\Action;
use Filament\Tables\Enums\FiltersLayout;
use Filament\Notifications\Notification;
use Filament\Infolists\Components\TextEntry;
use Filament\Infolists\Components\Section;

class StudentBehaviorResource extends Resource
{
    protected static ?string $model = StudentBehavior::class;
    protected static ?string $navigationIcon = 'heroicon-o-clipboard-document-list';
    protected static ?string $navigationLabel = 'سلوك الطلاب';
    protected static ?string $navigationGroup = 'إدارة الطلاب';

    protected static ?string $pluralModelLabel= 'سلوك الطلاب';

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
                    ->relationship('student', 'name')
                    ->searchable()
                    ->preload()
                    ->required()
                    ->live()
                    ->afterStateUpdated(function ($state, callable $set) {
                        if ($state) {
                            $student = \App\Models\User::with(['stage', 'grade', 'classroom'])->find($state);
                            if ($student) {
                                $set('stage_id', $student->stage_id ?? null);
                                $set('grade_id', $student->grade_id ?? null);
                                $set('classroom_id', $student->classroom_id ?? null);
                            }
                        } else {
                            $set('stage_id', null);
                            $set('grade_id', null);
                            $set('classroom_id', null);
                        }
                    }),

                Forms\Components\Hidden::make('stage_id'),
                Forms\Components\Hidden::make('grade_id'),
                Forms\Components\Hidden::make('classroom_id'),

                Forms\Components\DatePicker::make('date')
                    ->label('التاريخ')
                    ->default(now())
                    ->required(),

                Forms\Components\Select::make('status')
                    ->label('الحالة')
                    ->options([
                        'ح' => 'حضور',
                        'غ' => 'غياب',
                    ])
                    ->default('ح')
                    ->required(),

                Forms\Components\TextInput::make('score')
                    ->numeric()
                    ->default(5)
                    ->label('درجة السلوك'),
            ]);
    }

    public static function infolist(Infolist $infolist): Infolist
    {
        return $infolist->schema([
            Section::make('معلومات الطالب')->schema([
                TextEntry::make('student.name')->label('اسم الطالب'),
                TextEntry::make('stage.stage_name')->label('المرحلة'),
                TextEntry::make('grade.grade_name')->label('الصف'),
                TextEntry::make('classroom.name')->label('الفصل'),
            ])->columns(2),

            Section::make('بيانات السلوك')->schema([
                TextEntry::make('date')->label('التاريخ')->date('d/m/Y'),
                TextEntry::make('status')
                    ->label('الحالة')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'ح' => 'success',
                        'غ' => 'danger',
                        default => 'gray',
                    })
                    ->formatStateUsing(fn (string $state): string => match ($state) {
                        'ح' => 'حضور',
                        'غ' => 'غياب',
                        default => $state,
                    }),
                TextEntry::make('score')->label('درجة السلوك'),
            ])->columns(3),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('student.name')->label('الطالب')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('date')->label('التاريخ')->date('d-m-Y')->sortable(),
                Tables\Columns\TextColumn::make('status')
                    ->label('الحالة')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'ح' => 'success',
                        'غ' => 'danger',
                        default => 'gray',
                    }),
                Tables\Columns\TextColumn::make('score')->label('الدرجة')->sortable(),
            ])

            ->filters(
                [
                    Tables\Filters\SelectFilter::make('stage_id')
                        ->label('المرحلة')
                        ->relationship('stage', 'stage_name'),

                    Tables\Filters\SelectFilter::make('grade_id')
                        ->label('الصف')
                        ->relationship('grade', 'grade_name'),

                    Tables\Filters\SelectFilter::make('classroom_id')
                        ->label('الفصل')
                        ->relationship('classroom', 'name'),

                    Tables\Filters\SelectFilter::make('status')
                        ->label('الحالة')
                        ->options([
                            'ح' => 'حضور',
                            'غ' => 'غياب',
                        ]),


                ],
                layout: FiltersLayout::AboveContent,
            )
            ->filtersFormColumns(4)

            ->headerActions([
                Action::make('import')
                    ->label('استيراد ملف')
                    ->color('success')
                    ->icon('heroicon-o-arrow-down-tray')
                    ->form([
                        Forms\Components\FileUpload::make('file')
                            ->label('اختر ملف CSV')
                            ->acceptedFileTypes(['text/csv', 'application/csv'])
                            ->required(),
                    ])
                    ->action(function (array $data) {
                        try {
                            $filePath = storage_path('app/public/' . $data['file']);
                            if (($handle = fopen($filePath, 'r')) !== false) {
                                $header = fgetcsv($handle);
                                $successCount = 0;

                                while (($row = fgetcsv($handle)) !== false) {
                                    if (empty(array_filter($row))) continue;

                                    $rowData = array_combine($header, $row);
                                    StudentBehavior::create($rowData);
                                    $successCount++;
                                }
                                fclose($handle);

                                Notification::make()
                                    ->title('تم الاستيراد بنجاح!')
                                    ->body("تم استيراد {$successCount} سجل")
                                    ->success()
                                    ->send();
                            }
                        } catch (\Exception $e) {
                            Notification::make()
                                ->title('خطأ في الاستيراد!')
                                ->body('حدث خطأ: ' . $e->getMessage())
                                ->danger()
                                ->send();
                        }
                    }),
            ])

            ->actions([
                Tables\Actions\ViewAction::make(),
                Tables\Actions\EditAction::make()->label('تعديل'),
                Tables\Actions\DeleteAction::make()->label('حذف'),
            ])

            ->bulkActions([
                Tables\Actions\DeleteBulkAction::make()->label('حذف متعدد'),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index'  => Pages\ListStudentBehaviors::route('/'),
            'view'   => Pages\ViewStudentBehavior::route('/{record}'),
          //  'create' => Pages\CreateStudentBehavior::route('/create'),
           // 'edit'   => Pages\EditStudentBehavior::route('/{record}/edit'),
        ];
    }
}