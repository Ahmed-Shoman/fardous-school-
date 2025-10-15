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

        Schema::create('weekly_evaluations', function (Blueprint $table) {
            $table->id();

            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
            $table->foreignId('grade_id')->constrained('grades')->onDelete('cascade');
            $table->foreignId('classroom_id')->constrained('classrooms')->onDelete('cascade');
            $table->string('student_name')->nullable();
            $table->enum('term', ['first', 'second']);
            $table->string('month');
            $table->string('enrollment_status');

            $table->integer('homework_week1')->nullable();
            $table->integer('homework_week2')->nullable();
            $table->integer('homework_week3')->nullable();
            $table->integer('homework_week4')->nullable();
            $table->float('homework_average')->nullable();

            $table->integer('weekly_week1')->nullable();
            $table->integer('weekly_week2')->nullable();
            $table->integer('weekly_week3')->nullable();
            $table->integer('weekly_week4')->nullable();
            $table->float('weekly_average')->nullable();

            $table->integer('behavior_week1')->nullable();
            $table->integer('behavior_week2')->nullable();
            $table->integer('behavior_week3')->nullable();
            $table->integer('behavior_week4')->nullable();
            $table->float('behavior_average')->nullable();

            $table->timestamps();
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
