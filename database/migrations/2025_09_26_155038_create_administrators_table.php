<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('administrators', function (Blueprint $table) {
            $table->id();
            $table->string('governorate');
            $table->string('directorate');
            $table->string('administration');
            $table->string('school');
            $table->string('principal');
            $table->string('student_affairs_vice');
            $table->string('it_officer');
            $table->string('academic_year');
            $table->date('age_on')->nullable();
            $table->date('behavior_form_on')->nullable();
            $table->string('student_affairs_officer'); 
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('administrators');
    }
};
