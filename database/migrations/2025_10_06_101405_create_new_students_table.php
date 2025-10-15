<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateNewStudentsTable extends Migration
{
    public function up()
    {
        Schema::create('new_students', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->foreignId('grade_id')->constrained()->onDelete('cascade');
            $table->foreignId('classroom_id')->constrained()->onDelete('cascade');
            $table->string('place_of_birth')->nullable();
            $table->decimal('total_mark', 5, 2)->nullable();
            $table->string('school_transferring_from')->nullable();
            $table->string('code')->unique()->nullable();
            $table->string('national_id')->unique()->nullable();
            $table->string('parent_name')->nullable();
            $table->string('parent_phone')->nullable();
            $table->text('parent_address')->nullable();
            $table->date('birth_date')->nullable();
            $table->enum('gender', ['male', 'female'])->nullable();
            $table->string('religion')->nullable();
            $table->string('nationality')->nullable();
            $table->date('registration_date')->nullable();
            $table->string('academic_year')->nullable();
            $table->enum('status', ['مسجل', 'منتظم', 'منسحب'])->default('مسجل');
            $table->text('notes')->nullable();
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('new_students');
    }
}
