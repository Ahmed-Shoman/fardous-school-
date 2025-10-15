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
        Schema::create('proof_of_registrations', function (Blueprint $table) {
            $table->id();
            $table->string('directorate')->default('الدقهلية')->nullable();
            $table->string('administration')->nullable();
            $table->string('school')->default('مدرسة الفردوس الرسمية المتميزة للغات')->nullable();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('grade_id')->constrained()->cascadeOnDelete();
            $table->string('academic_year')->nullable();
            $table->string('student_status')->default('قيده')->nullable();
            $table->enum('religion', ['مسلم', 'مسيحي'])->default('مسلم')->nullable();
            $table->string('national_id', 14)->nullable();
            $table->date('birth_date')->nullable();
            $table->text('address')->nullable();
            $table->string('center')->nullable();
            $table->string('governorate')->nullable();
            $table->string('student_affairs_officer')->nullable();
            $table->string('stage_deputy')->nullable();
            $table->string('school_principal')->nullable();
            $table->text('notes')->nullable();
            $table->string('pdf_path')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('proof_of_registration');
    }
};
