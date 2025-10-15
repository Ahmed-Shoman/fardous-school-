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
        Schema::create('student_details', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
            $table->string('national_id', 14)->nullable()->unique();
            $table->string('student_code')->nullable()->unique();
            $table->string('birth_certificate_id')->nullable();
            $table->integer('birth_year')->nullable();
            $table->integer('birth_month')->nullable();
            $table->integer('birth_day')->nullable();
            $table->date('birth_date')->nullable();
            $table->enum('gender', ['ذكر', 'أنثى'])->nullable();
            $table->foreignId('stage_id')->nullable()->constrained('stages')->onDelete('set null'); // المرحلة
            $table->foreignId('grade_id')->nullable()->constrained('grades')->onDelete('set null'); // الصف
            $table->text('notes')->nullable();
            $table->timestamps();
            $table->index(['national_id']);
            $table->index(['student_code']);
            $table->index(['stage_id', 'grade_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('student_details');
    }
};
