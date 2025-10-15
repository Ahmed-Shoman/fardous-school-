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
        // Drop old student_absences table if exists
        Schema::dropIfExists('student_absences');
        
        Schema::create('student_absences', function (Blueprint $table) {
            $table->id();
            $table->foreignId('daily_absence_id')->constrained('daily_absences')->onDelete('cascade'); // ربط مع جدول الغياب اليومي
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade'); // الطالب
            $table->enum('status', ['present', 'absent', 'late', 'excused', 'sick'])->default('present'); // حالة الحضور
            $table->text('notes')->nullable(); // ملاحظات
            $table->timestamps();
            
            // Unique constraint to prevent duplicate entries
            $table->unique(['daily_absence_id', 'user_id']);
            
            // Index for better query performance
            $table->index(['user_id', 'status']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('student_absences');
    }
};
