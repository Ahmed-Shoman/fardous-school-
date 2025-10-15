<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('evaluations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->nullable()->constrained('users')->nullOnUpdate();
            $table->foreignId('subject_id')->nullable()->constrained('subjects')->nullOnUpdate();
            $table->unsignedTinyInteger('week_number')->nullable();
            $table->date('week_start')->nullable();
            $table->decimal('homework_score', 5, 2)->nullable();
            $table->decimal('activity_score', 5, 2)->nullable();
            $table->decimal('class_participation', 5, 2)->nullable();
            $table->decimal('performance_task', 5, 2)->nullable();
            $table->decimal('weekly_test', 5, 2)->nullable();
            $table->decimal('weekly_total', 6, 2)->nullable();
            $table->decimal('avg_weekly_score', 5, 2)->nullable();
            $table->decimal('midterm_exam', 5, 2)->nullable();
            $table->decimal('second_midterm_exam', 5, 2)->nullable();
            $table->decimal('avg_midterm_exams', 5, 2)->nullable();
            $table->decimal('final_exam', 5, 2)->nullable();
            $table->decimal('total_evaluation', 6, 2)->nullable();
            $table->string('status')->nullable();
            $table->enum('result', ['ناجح', 'راسب', 'دور ثاني', 'لم يتم التقييم'])->default('لم يتم التقييم')->nullable();    // مثل "ممتاز" أو "يحتاج متابعة"
            $table->text('remarks')->nullable();
            $table->timestamps();
            $table->index(['user_id', 'subject_id', 'week_number']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('evaluations');
    }
};
