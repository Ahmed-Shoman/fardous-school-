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
        Schema::create('exam_applications', function (Blueprint $table) {
            $table->id();

            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
            $table->string('academic_year');
            $table->string('national_id')->nullable();
            $table->enum('gender', ['male', 'female'])->nullable();
            $table->date('birth_date')->nullable();
            $table->string('birth_governorate')->nullable();
            $table->string('birth_center')->nullable();
            $table->string('birth_village')->nullable();
            $table->date('registration_date')->nullable();
            $table->string('nationality')->nullable();
            $table->enum('religion', ['muslim', 'christian'])->default('muslim');
            $table->enum('enrollment_status', ['enrolled', 'transferred', 'graduated', 'expelled']);
            $table->date('enrollment_date')->nullable();
            $table->integer('exam_absence_count')->default(0);
            $table->enum('class_enrollment_status', ['continuing', 'dropped', 'failed']);
            $table->string('father_name');
            $table->string('father_address')->nullable();
            $table->string('father_phone')->nullable();
            $table->integer('seat_number')->nullable();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('exam_applications');
    }
};
