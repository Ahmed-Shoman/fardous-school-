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
        Schema::create('classroom_rosters', function (Blueprint $table) {
            $table->id();
            $table->foreignId('grade_id')->constrained('grades')->onDelete('cascade');
            $table->foreignId('classroom_id')->constrained('classrooms')->onDelete('cascade');
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade'); // الطالب
            
            // معلومات القائمة
            $table->string('list_number')->nullable(); // رقم القائمة (مثل: 1/1)
            $table->string('class_supervisor')->nullable(); // رائد الفصل
            $table->string('academic_year')->default('2025/2026');
            $table->integer('student_order')->nullable(); // ترتيب الطالب في القائمة
            
            // معلومات الطالب
            $table->string('student_name'); // الاسم
            $table->enum('gender', ['ذكر', 'أنثى'])->nullable(); // النوع
            $table->string('national_id', 14)->nullable(); // الرقم القومي
            
            // أعمدة إضافية (يمكن استخدامها للحضور أو التقييمات)
            $table->text('notes')->nullable(); // ملاحظات
            $table->integer('target_lists')->default(10); // هدف قوائم
            
            $table->timestamps();
            
            $table->index(['grade_id', 'classroom_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('classroom_rosters');
    }
};
