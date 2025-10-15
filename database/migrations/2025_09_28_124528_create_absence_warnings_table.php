<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /** * Run the migrations. */ public function up(): void
    {
        Schema::create('absence_warnings', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
            $table->string('school')->default('مدرسة الفردوس الرسمية المتميزة للغات');
            $table->foreignId('grade_id')->constrained('grades')->onDelete('cascade');
            $table->string('academic_year')->nullable();
            $table->enum('religion', ['مسلم', 'مسيحي'])->default('مسلم')->nullable();
            $table->string('national_id', 14);
            $table->date('birth_date')->nullable();
            $table->string('parent_name')->nullable();
            $table->string('message')->nullable();
            $table->date('issued_on_day')->nullable();
            $table->string('student_affairs_officer');
            $table->string('stage_deputy');
            $table->string('school_principal');
            $table->string('administration');
            $table->string('pdf_path')->nullable();
            $table->timestamps();
        });
    }
    /** * Reverse the migrations. */ public function down(): void
    {
        Schema::dropIfExists('absence_warnings');
    }
};
