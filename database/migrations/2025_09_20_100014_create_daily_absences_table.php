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
        Schema::create('daily_absences', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
            $table->foreignId('grade_id')->constrained('grades')->onDelete('cascade');
            $table->foreignId('classroom_id')->constrained('classrooms')->onDelete('cascade');                // الصف
            $table->string('student_code')->unique();
            $table->string('national_id')->nullable();
            $table->string('enrollment_number')->nullable();
            $table->string('guardian_name')->nullable();
            $table->string('address')->nullable();
            $table->string('phone')->nullable();
            $table->enum('semester', ['first', 'second']);
            $table->boolean('is_enrolled')->default(true);
            $table->enum('status', ['present', 'absent', 'dropped'])->default('present');
            $table->string('signature')->nullable();
            $table->date('date');
            $table->timestamps();
        });
    }


    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('daily_absences');
    }
};
