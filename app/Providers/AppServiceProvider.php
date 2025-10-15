<?php

namespace App\Providers;

use App\Observers\WeeklyEvaluationObserver;
use App\Observers\EvaluationObserver;
use App\Observers\TeacherActionObserver;
use Illuminate\Support\ServiceProvider;
use BezhanSalleh\FilamentLanguageSwitch\LanguageSwitch;
use App\Models\WeeklyEvaluation;
use App\Models\User;
use App\Models\Evaluation;
use App\Models\MonthlyExamItem;
use App\Models\StudentAbsence;



class AppServiceProvider extends ServiceProvider
{
    public function boot(): void
    {
        LanguageSwitch::configureUsing(function (LanguageSwitch $switch) {
            $switch->locales(['ar', 'en']);
        });

        WeeklyEvaluation::observe(WeeklyEvaluationObserver::class);
        Evaluation::observe(EvaluationObserver::class);

        MonthlyExamItem::observe(TeacherActionObserver::class);
        StudentAbsence::observe(TeacherActionObserver::class);

        ini_set('default_charset', 'UTF-8');
        mb_internal_encoding('UTF-8');
        mb_http_output('UTF-8');
        mb_regex_encoding('UTF-8');
    }
}