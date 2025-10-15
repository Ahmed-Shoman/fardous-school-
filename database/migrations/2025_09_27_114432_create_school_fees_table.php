<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('school_fees', function (Blueprint $table) {
            $table->id();
            $table->foreignId('grade_id')->constrained()->cascadeOnDelete();
            $table->foreignId('classroom_id')->constrained()->cascadeOnDelete();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('national_id', 14);
            $table->string('payment_status')->default('غير مدفوع');
            $table->string('receipt_number')->nullable();
            $table->date('receipt_date')->nullable();
            $table->decimal('amount_pounds', 8, 0)->default(0);
            $table->decimal('amount_piasters', 2, 0)->default(0);
            $table->text('notes')->nullable();
            $table->string('academic_year')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('school_fees');
    }
};
