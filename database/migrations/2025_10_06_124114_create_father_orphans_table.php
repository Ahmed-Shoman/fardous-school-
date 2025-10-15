<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('father_orphans', function (Blueprint $table) {
            $table->id();

            // علاقات اختيارية
            $table->foreignId('grade_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('classroom_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();

            // بيانات أساسية
            $table->string('student_name')->nullable();          // الاسم
            $table->string('national_id', 50)->nullable();       // الرقم القومي
            $table->date('birth_date')->nullable();              // تاريخ الميلاد
            $table->unsignedTinyInteger('age_on_2025_10_01')->nullable(); // السن في 1/10/2025 (بالسنوات)
            $table->enum('gender', ['ذكر','أنثى'])->nullable();           // النوع
            $table->enum('religion', ['مسلم','مسيحي'])->nullable();       // الديانة
            $table->string('enrollment_status')->nullable();     // حالة القيد (مقيد/محول/...)
            $table->string('status')->nullable();                // الحالة (مثلاً: يتيم الأب/مستحق/...)
            $table->decimal('orphans_total', 10, 2)->default(0); // جملة الأيتام (كمبلغ/قيمة)

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('father_orphans');
    }
};