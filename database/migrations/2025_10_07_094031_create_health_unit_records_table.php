<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('health_unit_records', function (Blueprint $table) {
            $table->id();
            $table->string('branch')->nullable();
            $table->string('medical_area')->nullable();
            $table->string('registration_place')->nullable();
            $table->string('linked_clinic_name')->nullable();
            $table->date('school_survey_date')->nullable();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->foreignId('grade_id')->nullable()->constrained()->onDelete('set null');
            $table->foreignId('classroom_id')->nullable()->constrained()->onDelete('set null');
            $table->string('national_id')->nullable();
            $table->string('parent_phone')->nullable();
            $table->decimal('hemoglobin', 5, 2)->nullable();
            $table->decimal('weight', 5, 2)->nullable();
            $table->decimal('height', 5, 2)->nullable();
            $table->string('mass_result')->nullable();
            $table->boolean('is_negative')->nullable();
            $table->boolean('is_positive')->nullable();
            $table->date('referral_date')->nullable();
            $table->text('previous_visit')->nullable();
            $table->enum('referral_result', ['سلبي', 'إيجابي'])->nullable();
            $table->text('notes')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('health_unit_records');
    }
};
