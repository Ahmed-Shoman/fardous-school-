<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('enrollment_records', function (Blueprint $table) {
            $table->id();

            $table->foreignId('user_id')->nullable()->constrained('users')->cascadeOnDelete();
            $table->foreignId('grade_id')->nullable()->constrained('grades')->nullOnDelete();
            $table->foreignId('classroom_id')->nullable()->constrained('classrooms')->nullOnDelete();
            $table->string('student_name');
            $table->string('national_id')->unique();
            $table->string('student_code')->unique();
            $table->string('age_on_october')->nullable();
            $table->date('birth_date');
            $table->enum('gender', ['ذكر', 'أنثى']);
            $table->string('birth_governorate');
            $table->enum('religion', ['مسلم', 'مسيحي']);
            $table->enum('enrollment_status', ['مقيد', 'غير مقيد', 'محول'])->default('مقيد');
            $table->decimal('school_fees', 10, 2)->nullable();
            $table->date('school_entry_date')->nullable();
            $table->string('transfer_status')->nullable();
            $table->string('transfer_school')->nullable();
            $table->string('insurance_number')->nullable();
            $table->string('guardian_name')->nullable();
            $table->string('guardian_address')->nullable();
            $table->string('guardian_job')->nullable();
            $table->string('guardian_phone')->nullable();
            $table->text('notes')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('enrollment_records');
    }
};
