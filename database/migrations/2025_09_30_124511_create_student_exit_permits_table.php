<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('student_exit_permits', function (Blueprint $table) {
            $table->id();

            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('grade_id')->constrained()->cascadeOnDelete();
            $table->foreignId('classroom_id')->constrained('classrooms')->onDelete('cascade');
            $table->string('school')->default('مدرسة الفردوس الرسمية المتميزة للغات')->nullable();
            $table->string('academic_year')->default('2026/2025')->nullable();
            $table->date('exit_date')->nullable();
            $table->text('reason')->default('للأهمية')->nullable();
            $table->string('parent_signature')->nullable();
            $table->string('student_affairs_officer')->nullable();
            $table->string('stage_deputy')->nullable();
            $table->string('school_principal')->nullable();
            $table->string('administration')->nullable();
            $table->string('pdf_path')->nullable();
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('student_exit_permits');
    }
};
