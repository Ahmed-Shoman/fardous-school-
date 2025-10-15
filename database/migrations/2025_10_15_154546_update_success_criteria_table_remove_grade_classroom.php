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
        Schema::table('success_criteria', function (Blueprint $table) {
            // حذف الحقول غير المطلوبة
            $table->dropForeign(['grade_id']);
            $table->dropForeign(['classroom_id']);
            $table->dropColumn(['grade_id', 'classroom_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('success_criteria', function (Blueprint $table) {
            // إعادة الحقول في حالة الرجوع
            $table->foreignId('grade_id')->nullable()->constrained()->onDelete('cascade');
            $table->foreignId('classroom_id')->nullable()->constrained()->onDelete('cascade');
        });
    }
};
