<?php

namespace App\Filament\Resources;

use App\Filament\Resources\TopStudentResource\Pages;
use App\Models\TopStudent;
use App\Models\Stage;
use App\Models\Grade;
use App\Models\Classroom;
use App\Models\User;
use App\Models\Evaluation;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Infolists;
use Filament\Infolists\Infolist;
use Filament\Tables\Table;
use Filament\Tables\Enums\FiltersLayout;
use Filament\Tables\Filters\TernaryFilter;
use Illuminate\Database\Eloquent\Builder;

class TopStudentResource extends Resource
{
    protected static ?string $model = User::class;

    protected static ?string $navigationIcon = 'heroicon-o-star';
    protected static ?int $navigationSort = 2;
    protected static ?string $modelLabel = 'طالب متفوق';
    protected static ?string $pluralModelLabel = 'أوائل الطلبة';

    public static function getNavigationBadge(): ?string
    {
        
        $stages = Stage::all();
        $topStudentsCount = 0;
        
        foreach ($stages as $stage) {
            $topStudentsCount += static::getTopStudentsByStage($stage->id)->count();
        }
        
        return (string) $topStudentsCount;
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
    
    protected static function getTopStudentsByStage($stageId)
    {
       
        $allUserIds = Evaluation::whereNull('week_number')
            ->distinct()
            ->pluck('user_id');
        
        $failedUserIds = Evaluation::whereNull('week_number')
            ->where('result', 'راسب')
            ->distinct()
            ->pluck('user_id');
        
        $passedUserIds = $allUserIds->diff($failedUserIds);
        
   
        $studentsWithAverage = User::whereIn('id', $passedUserIds)
            ->where('stage_id', $stageId)
            ->get()
            ->map(function ($user) {
                $average = Evaluation::where('user_id', $user->id)
                    ->whereNull('week_number')
                    ->avg('total_evaluation');
                $user->average = $average ?? 0;
                return $user;
            })
            ->sortByDesc('average')
            ->take(10);
        
        return $studentsWithAverage;
    }

    public static function form(Form $form): Form
    {
        return $form->schema([]);
    }

    public static function infolist(Infolist $infolist): Infolist
    {
        return $infolist
            ->schema([
                Infolists\Components\Section::make('بيانات الطالب المتفوق')
                    ->schema([
                        Infolists\Components\TextEntry::make('code')
                            ->label('كود الطالب')
                            ->badge()
                            ->color('primary')
                            ->size('lg')
                            ->weight('bold'),

                        Infolists\Components\TextEntry::make('name')
                            ->label('اسم الطالب')
                            ->size('lg')
                            ->weight('bold'),

                        Infolists\Components\TextEntry::make('national_id')
                            ->label('الرقم القومي')
                            ->copyable(),
                    ])->columns(3),

                Infolists\Components\Section::make('البيانات الأكاديمية')
                    ->schema([
                        Infolists\Components\TextEntry::make('stage.stage_name')
                            ->label('المرحلة')
                            ->badge()
                            ->color('warning'),

                        Infolists\Components\TextEntry::make('grade.grade_name')
                            ->label('الصف')
                            ->badge()
                            ->color('info'),

                        Infolists\Components\TextEntry::make('classroom.name')
                            ->label('الفصل')
                            ->badge()
                            ->color('success'),
                    ])->columns(3),

                Infolists\Components\Section::make('الإنجاز الأكاديمي')
                    ->schema([
                        Infolists\Components\TextEntry::make('average')
                            ->label('المعدل')
                            ->getStateUsing(function ($record) {
                                return Evaluation::where('user_id', $record->id)
                                    ->whereNull('week_number')
                                    ->avg('total_evaluation');
                            })
                            ->badge()
                            ->color('success')
                            ->size('lg')
                            ->weight('bold')
                            ->formatStateUsing(fn ($state) => number_format($state, 2) . '%'),

                        Infolists\Components\TextEntry::make('total_score')
                            ->label('المجموع التراكمي')
                            ->getStateUsing(function ($record) {
                                return Evaluation::where('user_id', $record->id)
                                    ->whereNull('week_number')
                                    ->sum('total_evaluation');
                            })
                            ->badge()
                            ->color('primary')
                            ->size('lg')
                            ->formatStateUsing(fn ($state) => number_format($state, 2)),

                        Infolists\Components\TextEntry::make('subjects_count')
                            ->label('عدد المواد')
                            ->getStateUsing(function ($record) {
                                return Evaluation::where('user_id', $record->id)
                                    ->whereNull('week_number')
                                    ->count();
                            })
                            ->badge()
                            ->color('info')
                            ->size('lg'),
                    ])->columns(3),

                Infolists\Components\Section::make('تفاصيل المواد')
                    ->schema([
                        Infolists\Components\TextEntry::make('subjects_details')
                            ->label('درجات المواد')
                            ->getStateUsing(function ($record) {
                                $evaluations = Evaluation::where('user_id', $record->id)
                                    ->whereNull('week_number')
                                    ->with('subject')
                                    ->orderBy('total_evaluation', 'desc')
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
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('rank')
                    ->label('المركز')
                    ->getStateUsing(function ($record, $rowLoop) {
                        return $rowLoop->iteration;
                    })
                    ->badge()
                    ->color(fn($state) => match(true) {
                        $state == 1 => 'success',
                        $state <= 3 => 'warning',
                        default => 'gray',
                    })
                    ->size('lg')
                    ->weight('bold'),

                Tables\Columns\TextColumn::make('code')
                    ->label('الكود')
                    ->searchable(),

                Tables\Columns\TextColumn::make('name')
                    ->label('اسم الطالب')
                    ->searchable()
                    ->weight('bold'),

                Tables\Columns\TextColumn::make('stage.stage_name')
                    ->label('المرحلة')
                    ->badge()
                    ->color('warning'),

                Tables\Columns\TextColumn::make('grade.grade_name')
                    ->label('الصف')
                    ->badge()
                    ->color('info'),

                Tables\Columns\TextColumn::make('classroom.name')
                    ->label('الفصل')
                    ->badge()
                    ->color('success'),

                Tables\Columns\TextColumn::make('average')
                    ->label('المعدل')
                    ->getStateUsing(function ($record) {
                        return Evaluation::where('user_id', $record->id)
                            ->whereNull('week_number')
                            ->avg('total_evaluation');
                    })
                    ->badge()
                    ->color('success')
                    ->weight('bold')
                    ->size('lg')
                    ->formatStateUsing(fn ($state) => number_format($state, 2) . '%'),

                Tables\Columns\TextColumn::make('total_score')
                    ->label('المجموع التراكمي')
                    ->getStateUsing(function ($record) {
                        return Evaluation::where('user_id', $record->id)
                            ->whereNull('week_number')
                            ->sum('total_evaluation');
                    })
                    ->badge()
                    ->color('primary')
                    ->formatStateUsing(fn ($state) => number_format($state, 2)),
            ])

            ->filters(
                [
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
                ],
                layout: FiltersLayout::AboveContent,
            )
            ->filtersFormColumns(2)
            ->actions([
                Tables\Actions\ViewAction::make()->label('عرض'),
            ])
            ->bulkActions([])
            ->defaultSort(fn($query) => $query);
    }

    public static function getEloquentQuery(): Builder
    {
      
        $stages = Stage::all();
        $allTopStudents = collect();
        
        foreach ($stages as $stage) {
            $stageTopStudents = static::getTopStudentsByStage($stage->id);
            $allTopStudents = $allTopStudents->merge($stageTopStudents);
        }
    
        $sortedStudents = $allTopStudents->sortByDesc('average');
        $topStudentIds = $sortedStudents->pluck('id');

        return parent::getEloquentQuery()
            ->whereIn('id', $topStudentIds)
            ->orderByRaw('FIELD(id, ' . $topStudentIds->implode(',') . ')')
            ->with(['stage', 'grade', 'classroom']);
    }

    public static function getRelations(): array
    {
        return [];
    }

    public static function getPages(): array
    {
        return [
            'index'  => Pages\ListTopStudents::route('/'),
            'view' => Pages\ViewTopStudent::route('/{record}'),
        ];
    }
}
