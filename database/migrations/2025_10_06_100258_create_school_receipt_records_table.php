<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('school_receipt_records', function (Blueprint $table) {
            $table->id();

            $table->foreignId('grade_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('classroom_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();

            $table->string('student_name')->nullable();
            $table->date('entry_date')->nullable();
            $table->date('birth_date')->nullable();
            $table->unsignedTinyInteger('age_on_oct1')->nullable();
            $table->string('nationality')->nullable();
            $table->string('religion')->nullable();
            $table->string('enrollment_status')->nullable();
            $table->string('stay_duration')->nullable();

            $table->decimal('fee_parents', 10, 2)->default(0);
            $table->decimal('fee_labs', 10, 2)->default(0);
            $table->decimal('fee_accidents', 10, 2)->default(0);
            $table->decimal('fee_libraries', 10, 2)->default(0);
            $table->decimal('fee_union', 10, 2)->default(0);
            $table->decimal('fee_notebooks', 10, 2)->default(0);
            $table->decimal('fee_total', 10, 2)->default(0);

            $table->string('receipt_number')->nullable();
            $table->date('receipt_date')->nullable();

            $table->decimal('re_enroll_fee', 10, 2)->default(0);
            $table->string('re_enroll_receipt_number')->nullable();
            $table->date('re_enroll_receipt_date')->nullable();

            $table->string('father_name')->nullable();
            $table->string('father_job')->nullable();
            $table->string('guardian_name')->nullable();
            $table->string('guardian_job')->nullable();

            $table->text('notes')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('school_receipt_records');
    }
};
