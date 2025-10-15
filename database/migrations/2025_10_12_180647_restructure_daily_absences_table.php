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
        // Drop the old table structure
        Schema::dropIfExists('daily_absences');
        
        // Create new daily_absences table as session/class period
        Schema::create('daily_absences', function (Blueprint $table) {
            $table->id();
            $table->foreignId('grade_id')->constrained('grades')->onDelete('cascade'); // الصف (يحتوي على stage_id للمرحلة)
            $table->foreignId('classroom_id')->constrained('classrooms')->onDelete('cascade'); // الفصل
            $table->foreignId('teacher_id')->nullable()->constrained('teachers')->onDelete('set null'); // المدرس
            $table->foreignId('subject_id')->nullable()->constrained('subjects')->onDelete('set null'); // المادة
            $table->date('date'); // اليوم
            $table->time('start_time')->nullable(); // وقت البداية (اختياري)
            $table->time('end_time')->nullable(); // وقت النهاية (اختياري)
            $table->text('notes')->nullable(); // ملاحظات
            $table->timestamps();
            
            // Index for better query performance
            $table->index(['grade_id', 'classroom_id', 'date']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('daily_absences');
        
        // Restore old table structure
        Schema::create('daily_absences', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
            $table->foreignId('grade_id')->constrained('grades')->onDelete('cascade');
            $table->foreignId('classroom_id')->constrained('classrooms')->onDelete('cascade');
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
};
