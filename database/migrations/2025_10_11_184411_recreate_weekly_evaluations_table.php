<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::dropIfExists('weekly_evaluations');
        Schema::create('weekly_evaluations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
            $table->foreignId('subject_id')->constrained('subjects')->onDelete('cascade');
            $table->foreignId('grade_id')->nullable()->constrained('grades')->onDelete('cascade');
            $table->foreignId('classroom_id')->nullable()->constrained('classrooms')->onDelete('cascade');
            $table->unsignedTinyInteger('month');
            $table->unsignedTinyInteger('week_number');
            $table->date('week_start')->nullable();
            $table->decimal('homework_score', 5, 2)->nullable();
            $table->decimal('activity_score', 5, 2)->nullable();
            $table->decimal('class_participation', 5, 2)->nullable();
            $table->decimal('performance_task', 5, 2)->nullable();
            $table->decimal('weekly_test', 5, 2)->nullable();
            $table->decimal('weekly_total', 6, 2)->nullable();
            $table->decimal('midterm_exam', 5, 2)->nullable();
            $table->decimal('second_midterm_exam', 5, 2)->nullable();
            $table->decimal('avg_midterm_exams', 5, 2)->nullable();
            $table->decimal('total_with_midterms', 6, 2)->nullable();
            $table->text('remarks')->nullable();
            $table->timestamps();
            $table->index(['user_id', 'subject_id', 'month', 'week_number']);
            $table->unique(['user_id', 'subject_id', 'month', 'week_number'], 'unique_weekly_evaluation');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('weekly_evaluations');
    }
};
