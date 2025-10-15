<?php

namespace App\Filament\Resources;

use App\Models\User;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\DB;
use App\Filament\Resources\SecondRoundStatusResource\Pages;
use Filament\Infolists;
use Filament\Infolists\Infolist;

class SecondRoundStatusResource extends Resource
{
    protected static ?string $model = User::class;

    protected static ?string $navigationIcon = 'heroicon-o-arrow-path';
    protected static ?string $navigationLabel = 'طلاب الدور الثاني';
    protected static ?string $modelLabel = 'طالب دور ثاني';
    protected static ?string $pluralModelLabel = 'طلاب الدور الثاني';
    protected static ?int $navigationSort = 1;

    public static function getNavigationBadge(): ?string
    {
       
        $userIdsFromEvaluations = \App\Models\Evaluation::whereNull('week_number')
            ->whereIn('result', ['دور ثاني', 'راسب'])
            ->select('user_id', DB::raw('COUNT(*) as failed_count'))
            ->groupBy('user_id')
            ->havingRaw('COUNT(*) <= 2') 
            ->pluck('user_id');
        
        $userIdsFromStatus = User::where('status', 'repeating')->pluck('id');
           
        $allUserIds = $userIdsFromEvaluations->merge($userIdsFromStatus)->unique();
        
        return (string) $allUserIds->count();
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
        return $infolist
            ->schema([
                Infolists\Components\Section::make('معلومات الطالب')
                    ->schema([
                        Infolists\Components\TextEntry::make('code')
                            ->label('كود الطالب')
                            ->icon('heroicon-o-identification')
                            ->badge()
                            ->color('primary')
                            ->size('lg')
                            ->weight('bold'),

                        Infolists\Components\TextEntry::make('name')
                            ->label('اسم الطالب')
                            ->icon('heroicon-o-user')
                            ->size('lg')
                            ->weight('bold'),

                        Infolists\Components\TextEntry::make('national_id')
                            ->label('الرقم القومي')
                            ->icon('heroicon-o-identification')
                            ->copyable()
                            ->copyMessage('تم نسخ الرقم القومي'),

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

                Infolists\Components\Section::make('المواد الراسبة')
                    ->schema([
                        Infolists\Components\TextEntry::make('failed_subjects_count')
                            ->label('عدد المواد الراسبة')
                            ->getStateUsing(function ($record) {
                                return \App\Models\Evaluation::where('user_id', $record->id)
                                    ->whereNull('week_number')
                                    ->whereIn('result', ['دور ثاني', 'راسب'])
                                    ->count();
                            })
                            ->badge()
                            ->color('warning')
                            ->size('lg'),

                        Infolists\Components\TextEntry::make('failed_subjects_list')
                            ->label('قائمة المواد الراسبة')
                            ->getStateUsing(function ($record) {
                                $evaluations = \App\Models\Evaluation::where('user_id', $record->id)
                                    ->whereNull('week_number')
                                    ->whereIn('result', ['دور ثاني', 'راسب'])
                                    ->with('subject')
                                    ->get();
                                
                                if ($evaluations->isEmpty()) {
                                    return 'لا توجد مواد راسبة من جدول الدرجات';
                                }
                                
                                return $evaluations->map(function ($eval) {
                                    return '• ' . $eval->subject->name . ' (' . number_format($eval->total_evaluation, 1) . '/100) - ' . $eval->result;
                                })->implode("\n");
                            })
                            ->columnSpanFull()
                            ->color('danger'),
                    ])->columns(2),

                Infolists\Components\Section::make('حالة الطالب')
                    ->schema([
                        Infolists\Components\TextEntry::make('status')
                            ->label('حالة القيد')
                            ->badge()
                            ->size('lg')
                            ->formatStateUsing(fn(string $state): string => match ($state) {
                                'new' => 'مستجد',
                                'enrolled' => 'مقيد',
                                'transferred' => 'منقول',
                                'repeating' => 'دور ثانى',
                                'suspended' => 'موقوف قيده',
                                'expelled' => 'مفصول',
                                default => $state,
                            })
                            ->color(fn(string $state): string => match ($state) {
                                'new' => 'success',
                                'enrolled' => 'info',
                                'transferred' => 'warning',
                                'repeating' => 'warning',
                                'suspended' => 'danger',
                                'expelled' => 'danger',
                                default => 'gray',
                            }),
                    ]),

                Infolists\Components\Section::make('بيانات الاتصال')
                    ->schema([
                        Infolists\Components\TextEntry::make('father_phone')
                            ->label('هاتف الأب')
                            ->icon('heroicon-o-phone')
                            ->copyable(),

                        Infolists\Components\TextEntry::make('mother_phone')
                            ->label('هاتف الأم')
                            ->icon('heroicon-o-phone')
                            ->copyable(),

                        Infolists\Components\TextEntry::make('email')
                            ->label('البريد الإلكتروني')
                            ->icon('heroicon-o-envelope')
                            ->copyable(),
                    ])->columns(3)
                    ->collapsible(),

                Infolists\Components\Section::make('معلومات إضافية')
                    ->schema([
                        Infolists\Components\TextEntry::make('created_at')
                            ->label('تاريخ التسجيل')
                            ->dateTime('d/m/Y')
                            ->icon('heroicon-o-calendar'),

                        Infolists\Components\TextEntry::make('updated_at')
                            ->label('آخر تحديث')
                            ->dateTime('d/m/Y H:i')
                            ->icon('heroicon-o-clock'),
                    ])
                    ->columns(2)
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
                    ->label('الصف الحالي')
                    ->sortable()
                    ->badge()
                    ->color('warning'),

                Tables\Columns\TextColumn::make('classroom.name')
                    ->label('الفصل')
                    ->sortable(),

                Tables\Columns\TextColumn::make('failed_subjects_count')
                    ->label('عدد المواد الراسبة')
                    ->getStateUsing(function ($record) {
                        return \App\Models\Evaluation::where('user_id', $record->id)
                            ->whereNull('week_number')
                            ->whereIn('result', ['دور ثاني', 'راسب'])
                            ->count();
                    })
                    ->badge()
                    ->color('warning'),

                Tables\Columns\TextColumn::make('failed_subjects')
                    ->label('المواد الراسبة')
                    ->getStateUsing(function ($record) {
                        $evaluations = \App\Models\Evaluation::where('user_id', $record->id)
                            ->whereNull('week_number')
                            ->whereIn('result', ['دور ثاني', 'راسب'])
                            ->with('subject')
                            ->get();
                        
                        $subjects = $evaluations->map(function ($eval) {
                            return $eval->subject->name . ' (' . number_format($eval->total_evaluation, 1) . '/100)';
                        })->toArray();
                        
                        return implode(', ', $subjects);
                    })
                    ->wrap()
                    ->color('danger')
                    ->weight('bold'),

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

                Tables\Filters\SelectFilter::make('failed_count')
                    ->label('عدد المواد (دور ثاني)')
                    ->options([
                        '1' => 'مادة واحدة',
                        '2' => 'مادتين',
                    ])
                    ->query(function (Builder $query, array $data) {
                        if (!isset($data['value'])) {
                            return $query;
                        }

                        $userIds = \App\Models\Evaluation::whereNull('week_number')
                            ->whereIn('result', ['دور ثاني', 'راسب'])
                            ->select('user_id', DB::raw('COUNT(*) as count'))
                            ->groupBy('user_id');

                        if ($data['value'] === '1') {
                            $userIds = $userIds->having('count', '=', 1);
                        } elseif ($data['value'] === '2') {
                            $userIds = $userIds->having('count', '=', 2);
                        }

                        $ids = $userIds->pluck('user_id');
                        return $query->whereIn('id', $ids);
                    }),
            ])
            ->actions([
                Tables\Actions\ViewAction::make()->label('عرض'),
            ])
            ->bulkActions([])
            ->defaultSort('name', 'asc');
    }

    public static function getEloquentQuery(): Builder
    {
        // الطلاب الراسبين في 1 أو 2 مادة من جدول الدرجات
        $userIdsFromEvaluations = \App\Models\Evaluation::whereNull('week_number')
            ->whereIn('result', ['دور ثاني', 'راسب'])
            ->select('user_id', DB::raw('COUNT(*) as failed_count'))
            ->groupBy('user_id')
            ->havingRaw('COUNT(*) <= 2')
            ->pluck('user_id');
        
        // الطلاب الذين حالتهم "repeating" من جدول Users
        $userIdsFromStatus = User::where('status', 'repeating')->pluck('id');
        
        // دمج القائمتين
        $allUserIds = $userIdsFromEvaluations->merge($userIdsFromStatus)->unique();
        
        return parent::getEloquentQuery()
            ->whereIn('id', $allUserIds)
            ->with(['stage', 'grade', 'classroom']);
    }

    public static function getRelations(): array
    {
        return [];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListSecondRoundStatuses::route('/'),
            'view' => Pages\ViewSecondRoundStatus::route('/{record}'),
        ];
    }
}
