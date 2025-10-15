<?php

namespace App\Observers;

use Filament\Notifications\Notification;
use App\Models\User;
use Illuminate\Database\Eloquent\Model;

class TeacherActionObserver
{
    public function created(Model $model): void
    {
        $this->notifyAdmins($model, 'created');
    }

    public function updated(Model $model): void
    {
        $this->notifyAdmins($model, 'updated');
    }

    public function deleted(Model $model): void
    {
        $this->notifyAdmins($model, 'deleted');
    }

    protected function notifyAdmins(Model $model, string $action): void
    {
        if (!auth()->check()) {
            return;
        }

        $user = auth()->user();
        
        if (!($user instanceof \App\Models\Teacher)) {
            return;
        }

        $teacher = $user;
        $modelName = $this->getModelNameInArabic($model);
        $actionText = $this->getActionText($action);
        
        $admins = \App\Models\Admin::where('is_active', true)->get();

        foreach ($admins as $admin) {
            Notification::make()
                ->title("إجراء جديد من المدرس")
                ->body("قام المدرس {$teacher->name} بـ {$actionText} {$modelName}")
                ->success()
                ->icon('heroicon-o-bell-alert')
                ->sendToDatabase($admin);
        }
    }

    protected function getModelNameInArabic(Model $model): string
    {
        return match(class_basename($model)) {
            'MonthlyExamItem' => 'درجات',
            'StudentAbsence' => 'غياب طالب',
            'Evaluation' => 'تقييم',
            'WeeklyEvaluation' => 'تقييم أسبوعي',
            'Result' => 'نتيجة',
            default => 'سجل'
        };
    }

    protected function getActionText(string $action): string
    {
        return match($action) {
            'created' => 'إضافة',
            'updated' => 'تحديث',
            'deleted' => 'حذف',
            default => 'تعديل'
        };
    }
}
