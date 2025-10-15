<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('social_researches', function (Blueprint $table) {
            $table->id();

            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('classroom_id')->nullable()->constrained()->nullOnDelete();

            $table->string('student_name')->nullable();
            $table->string('national_id')->nullable();
            $table->enum('gender', ['ذكر','أنثى'])->nullable();
            $table->enum('religion', ['مسلم','مسيحي'])->nullable();
            $table->string('enrollment_status')->nullable();
            $table->date('birth_date')->nullable();
            $table->text('notes')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('social_researches');
    }
};
