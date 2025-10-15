<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('users', function (Blueprint $table) {
            $table->id();

            $table->string('name');
            $table->string('email')->nullable()->unique();
            $table->string('password')->nullable();
            $table->string('code')->nullable();
            $table->string('national_id')->nullable();
            $table->string('religion')->nullable();
            $table->string('status')->nullable();
            $table->string('class_number')->nullable();
            $table->string('birth_certificate')->nullable();
            $table->string('insurance_number')->nullable();

            // الأب
            $table->string('father_national_id')->nullable();
            $table->string('father_address')->nullable();
            $table->string('father_job')->nullable();
            $table->string('father_phone')->nullable();
            $table->string('father_qualification')->nullable();
            $table->string('educational_guardianship')->nullable();
            $table->string('reason_guardianship')->nullable();

            // الأم
            $table->string('mother_name')->nullable();
            $table->string('mother_national_id')->nullable();
            $table->string('mother_qualification')->nullable();
            $table->string('mother_job')->nullable();
            $table->string('mother_phone')->nullable();
            $table->string('mother_address')->nullable();

            // ولي الأمر
            $table->string('guardian_name')->nullable();
            $table->string('guardian_relation')->nullable();
            $table->string('guardian_national_id')->nullable();
            $table->string('guardian_qualification')->nullable();
            $table->string('guardian_job')->nullable();
            $table->string('guardian_address')->nullable();

            // الدراسة
            $table->string('school_transfers')->nullable();
            $table->string('reading_books')->nullable();
            $table->string('math')->nullable();
            $table->string('reading_program')->nullable();
            $table->string('first_language')->nullable();
            $table->string('second_language')->nullable();
            $table->string('exemptions')->nullable();

            // الرسوم
            $table->string('school_fees')->nullable();
            $table->string('payment_receipt_number')->nullable();
            $table->date('payment_date')->nullable();
            $table->string('payment_amount')->nullable();

            // الحالات الخاصة
            $table->string('special_case1')->nullable();
            $table->string('special_case2')->nullable();
            $table->string('special_case3')->nullable();
            $table->string('special_case4')->nullable();

            // الجنسية
            $table->string('original_nationality')->nullable();
            $table->string('country_from')->nullable();
            $table->string('other_nationality')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('users');
    }
};
