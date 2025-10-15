<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('transfer_requests', function (Blueprint $table) {
            $table->id();
            $table->string('from_school')->nullable();
            $table->string('student_name');
            $table->string('student_code')->nullable();
            $table->string('national_id')->nullable();
            $table->string('nationality')->nullable();
            $table->string('stage')->nullable();
            $table->string('grade')->nullable();
            $table->enum('education_system', ['رسمي', 'خدمات', 'عمال']);
            $table->date('birth_date')->nullable();
            $table->string('guardian_name')->nullable();
            $table->string('guardian_national_id')->nullable();
            $table->text('reason')->nullable();
            $table->string('fees_status')->nullable();
            $table->string('books_tablet_status')->nullable();
            $table->date('transfer_fees_date')->nullable();
            $table->string('transfer_entity')->nullable();
            $table->string('to_school_name')->nullable();
            $table->string('to_school_admin')->nullable();
            $table->string('to_school_governorate')->nullable();
            $table->date('request_date')->nullable();                     
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('transfer_requests');
    }
};
