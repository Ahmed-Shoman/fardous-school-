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
        Schema::create('parent_summons', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
            $table->string('school')->default('مدرسة الفردوس الرسمية المتميزة للغات')->nullable();
            $table->foreignId('grade_id')->constrained('grades')->onDelete('cascade');
            $table->foreignId('classroom_id')->constrained('classrooms')->onDelete('cascade');
            $table->string('academic_year')->default('2026/2025')->nullable();
            $table->date('summon_date')->nullable();
            $table->text('reason')->default('للأهمية القصوى')->nullable();
            $table->string('parent_name')->nullable();
            $table->string('student_affairs_officer')->nullable();
            $table->string('stage_deputy')->nullable();
            $table->string('school_principal')->nullable();
            $table->string('administration')->nullable();
            $table->string('pdf_path')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('parent_summons');
    }
};
