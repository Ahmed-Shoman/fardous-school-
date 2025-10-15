<?php

namespace App\Filament\Resources;

use App\Models\User;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use App\Filament\Resources\NewStudentStatusResource\Pages;
use Filament\Infolists\Infolist;
use Filament\Infolists\Components\TextEntry;
use Filament\Infolists\Components\Section;

class NewStudentStatusResource extends Resource
{
    protected static ?string $model = User::class;

    protected static ?string $navigationIcon = 'heroicon-o-academic-cap';
    protected static ?string $navigationLabel = 'الطلاب الناجحين';
    protected static ?string $modelLabel = 'طالب ناجح';
    protected static ?string $pluralModelLabel = 'الطلاب الناجحين';

    protected static ?int $navigationSort = 10;

    public static function getNavigationBadge(): ?string
    {
        // الطلاب الذين لديهم تقييمات ولا يوجد لديهم أي مادة راسبة
        $allUserIds = \App\Models\Evaluation::whereNull('week_number')
            ->distinct()
            ->pluck('user_id');
        
        $failedUserIds = \App\Models\Evaluation::whereNull('week_number')
            ->where('result', 'راسب')
            ->distinct()
            ->pluck('user_id');
        
        $passedUserIds = $allUserIds->diff($failedUserIds);
        
        return (string) $passedUserIds->count();
    }

    public static function canCreate(): bool
    {
        return false;
    }

    public static function canEdit($record): bool
    {
        return false;
    }

    public static function canDelete($record): bool
    {
        return false;
    }

    public static function form(Form $form): Form
    {
        return $form->schema([]);
    }

    public static function infolist(Infolist $infolist): Infolist
    {
        return $infolist->schema([
            Section::make('بيانات الطالب')->schema([
                TextEntry::make('code')
                    ->label('الكود')
                    ->badge()
                    ->color('primary')
                    ->size('lg'),
                TextEntry::make('name')
                    ->label('اسم الطالب')
                    ->size('lg')
                    ->weight('bold'),
                TextEntry::make('national_id')
                    ->label('الرقم القومي')
                    ->placeholder('غير محدد'),
            ])->columns(3),

            Section::make('البيانات الأكاديمية')->schema([
                TextEntry::make('stage.stage_name')
                    ->label('المرحلة')
                    ->badge()
                    ->color('warning'),
                TextEntry::make('grade.grade_name')
                    ->label('الصف')
                    ->badge()
                    ->color('info'),
                TextEntry::make('classroom.name')
                    ->label('الفصل')
                    ->badge()
                    ->color('success'),
            ])->columns(3),

            Section::make('النتيجة التراكمية')->schema([
                TextEntry::make('total_score')
                    ->label('المجموع التراكمي')
                    ->getStateUsing(function ($record) {
                        return \App\Models\Evaluation::where('user_id', $record->id)
                            ->whereNull('week_number')
                            ->sum('total_evaluation');
                    })
                    ->badge()
                    ->color('success')
                    ->size('lg')
                    ->weight('bold')
                    ->formatStateUsing(fn ($state) => number_format($state, 2)),

                TextEntry::make('subjects_count')
                    ->label('عدد المواد')
                    ->getStateUsing(function ($record) {
                        return \App\Models\Evaluation::where('user_id', $record->id)
                            ->whereNull('week_number')
                            ->count();
                    })
                    ->badge()
                    ->color('info')
                    ->size('lg'),

                TextEntry::make('average_score')
                    ->label('المعدل')
                    ->getStateUsing(function ($record) {
                        return \App\Models\Evaluation::where('user_id', $record->id)
                            ->whereNull('week_number')
                            ->avg('total_evaluation');
                    })
                    ->badge()
                    ->color('warning')
                    ->size('lg')
                    ->formatStateUsing(fn ($state) => number_format($state, 2) . '%'),
            ])->columns(3),

            Section::make('تفاصيل المواد')->schema([
                TextEntry::make('subjects_details')
                    ->label('درجات المواد')
                    ->getStateUsing(function ($record) {
                        $evaluations = \App\Models\Evaluation::where('user_id', $record->id)
                            ->whereNull('week_number')
                            ->with('subject')
                            ->get();
                        
                        return $evaluations->map(function ($eval) {
                            return '• ' . $eval->subject->name . ': ' . 
                                   number_format($eval->total_evaluation, 2) . '/100 - ' . 
                                   $eval->result;
                        })->implode("\n");
                    })
                    ->columnSpanFull()
                    ->color('primary'),
            ]),

            Section::make('معلومات النظام')->schema([
                TextEntry::make('created_at')
                    ->label('تاريخ التسجيل')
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
                Tables\Columns\TextColumn::make('code')
                    ->label('الكود')
                    ->searchable()
                    ->sortable(),

                Tables\Columns\TextColumn::make('name')
                    ->label('اسم الطالب')
                    ->searchable()
                    ->sortable(),

                Tables\Columns\TextColumn::make('national_id')
                    ->label('الرقم القومي')
                    ->searchable(),

                Tables\Columns\TextColumn::make('stage.stage_name')
                    ->label('المرحلة')
                    ->sortable(),

                Tables\Columns\TextColumn::make('grade.grade_name')
                    ->label('الصف')
                    ->sortable()
                    ->badge()
                    ->color('success'),

                Tables\Columns\TextColumn::make('classroom.name')
                    ->label('الفصل')
                    ->sortable(),

                Tables\Columns\TextColumn::make('total_score')
                    ->label('المجموع التراكمي')
                    ->getStateUsing(function ($record) {
                        return \App\Models\Evaluation::where('user_id', $record->id)
                            ->whereNull('week_number')
                            ->sum('total_evaluation');
                    })
                    ->badge()
                    ->color('success')
                    ->weight('bold')
                    ->sortable()
                    ->formatStateUsing(fn ($state) => number_format($state, 2)),

                Tables\Columns\TextColumn::make('subjects_count')
                    ->label('عدد المواد')
                    ->getStateUsing(function ($record) {
                        return \App\Models\Evaluation::where('user_id', $record->id)
                            ->whereNull('week_number')
                            ->count();
                    })
                    ->badge()
                    ->color('info'),

                Tables\Columns\TextColumn::make('average_score')
                    ->label('المعدل')
                    ->getStateUsing(function ($record) {
                        return \App\Models\Evaluation::where('user_id', $record->id)
                            ->whereNull('week_number')
                            ->avg('total_evaluation');
                    })
                    ->badge()
                    ->color('warning')
                    ->formatStateUsing(fn ($state) => number_format($state, 2) . '%'),

                Tables\Columns\TextColumn::make('created_at')
                    ->label('تاريخ التسجيل')
                    ->date('Y-m-d')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('stage_id')
                    ->label('المرحلة')
                    ->relationship('stage', 'stage_name')
                    ->multiple()
                    ->preload(),

                Tables\Filters\SelectFilter::make('grade_id')
                    ->label('الصف')
                    ->relationship('grade', 'grade_name')
                    ->multiple()
                    ->preload(),

                Tables\Filters\SelectFilter::make('classroom_id')
                    ->label('الفصل')
                    ->relationship('classroom', 'name')
                    ->multiple()
                    ->preload(),
            ])
            ->actions([
                Tables\Actions\ViewAction::make()->label('عرض'),
            ])
            ->bulkActions([])
            ->defaultSort('name', 'asc');
    }

    public static function getEloquentQuery(): Builder
    {

        $allUserIds = \App\Models\Evaluation::whereNull('week_number')
            ->distinct()
            ->pluck('user_id');

        $failedUserIds = \App\Models\Evaluation::whereNull('week_number')
            ->where('result', 'راسب')
            ->distinct()
            ->pluck('user_id');
      
        $passedUserIds = $allUserIds->diff($failedUserIds);
        
        return parent::getEloquentQuery()
            ->whereIn('id', $passedUserIds)
            ->with(['stage', 'grade', 'classroom']);
    }

    public static function getRelations(): array
    {
        return [];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListNewStudentStatuses::route('/'),
            'view' => Pages\ViewNewStudentStatus::route('/{record}'),
        ];
    }
}
