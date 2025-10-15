<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('student_evaluations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->foreignId('grade_id')->nullable()->constrained()->onDelete('set null');
            $table->foreignId('classroom_id')->nullable()->constrained()->onDelete('set null');
            $table->string('academic_year');
            $table->enum('term', ['الترم الأول', 'الترم الثاني']);
            $table->string('subject');
            $table->integer('october_week1')->default(0);
            $table->integer('october_week2')->default(0);
            $table->integer('october_week3')->default(0);
            $table->integer('october_week4')->default(0);
            $table->integer('october_week5')->default(0);
            $table->integer('october_total')->default(0);
            $table->integer('november_week1')->default(0);
            $table->integer('november_week2')->default(0);
            $table->integer('november_week3')->default(0);
            $table->integer('november_week4')->default(0);
            $table->integer('november_week5')->default(0);
            $table->integer('november_total')->default(0);
            $table->integer('december_week1')->default(0);
            $table->integer('december_week2')->default(0);
            $table->integer('december_week3')->default(0);
            $table->integer('december_week4')->default(0);
            $table->integer('december_week5')->default(0);
            $table->integer('december_total')->default(0);
            $table->integer('final_total')->default(0);
            $table->text('notes')->nullable();
            $table->timestamps();
            $table->index(['user_id', 'academic_year', 'term', 'subject']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('student_evaluations');
    }
};
