<?php

namespace App\Filament\Resources\TopStudentResource\Pages;

use App\Filament\Resources\TopStudentResource;
use App\Models\Stage;
use App\Models\Grade;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;
use Filament\Resources\Components\Tab;
use Illuminate\Database\Eloquent\Builder;

class ListTopStudents extends ListRecords
{
    protected static string $resource = TopStudentResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make()->label('إضافة طالب متفوق'),
        ];
    }
    
    public function getTabs(): array
    {
        $tabs = [
            'الكل' => Tab::make('الكل')
                ->label('الكل')
                ->icon('heroicon-o-queue-list')
                ->badge(fn () => $this->getTopStudentsCount()),
        ];

        $stages = Stage::with('grades')->get();
        
        foreach ($stages as $stage) {
            $tabs[$stage->stage_name] = Tab::make($stage->stage_name)
                ->label($stage->stage_name)
                ->icon('heroicon-o-academic-cap')
                ->badge(fn () => $this->getTopStudentsCountByStage($stage->id))
                ->badgeColor('warning')
                ->modifyQueryUsing(fn (Builder $query) => $query->where('stage_id', $stage->id));
            
            foreach ($stage->grades as $grade) {
                $tabs[$stage->stage_name . '_' . $grade->grade_name] = Tab::make($stage->stage_name . '_' . $grade->grade_name)
                    ->label($grade->grade_name)
                    ->icon('heroicon-o-book-open')
                    ->badge(fn () => $this->getTopStudentsCountByGrade($grade->id))
                    ->badgeColor('info')
                    ->modifyQueryUsing(fn (Builder $query) => $query->where('grade_id', $grade->id));
            }
        }

        return $tabs;
    }

    protected function getTopStudentsCount(): int
    {
        return TopStudentResource::getEloquentQuery()->count();
    }

    protected function getTopStudentsCountByStage($stageId): int
    {
        return TopStudentResource::getEloquentQuery()->where('stage_id', $stageId)->count();
    }

    protected function getTopStudentsCountByGrade($gradeId): int
    {
        return TopStudentResource::getEloquentQuery()->where('grade_id', $gradeId)->count();
    }
}
