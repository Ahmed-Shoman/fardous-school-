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
        Schema::create('teachers', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('password')->nullable();
            $table->string('national_id')->unique();
            $table->string('phone');
            $table->foreignId('qualification_id')->constrained('qualifications');
            $table->foreignId('specialization_id')->constrained('specializations');
            $table->enum('job_type', ['teaching', 'administrative', 'service']);
            $table->enum('job_title', ['teacher', 'supervisor', 'manager', 'assistant']);
            $table->year('graduation_year');
            $table->year('join_year');
            $table->year('appointment_year');
            $table->enum('cadre_job', ['permanent', 'contract', 'temporary'])->nullable();
            $table->string('image')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('teachers');
    }
};
