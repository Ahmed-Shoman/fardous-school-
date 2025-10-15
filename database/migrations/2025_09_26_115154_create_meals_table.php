<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('meals', function (Blueprint $table) {
            $table->id();

            $table->string('day');
            $table->date('date');
            $table->integer('enrolled')->default(0);
            $table->integer('absent')->default(0);
            $table->integer('present')->default(0);
            $table->integer('meal1_in')->default(0);
            $table->integer('meal2_in')->default(0);
            $table->integer('meal1_per_student')->default(0);
            $table->integer('meal1_total')->default(0);
            $table->integer('meal2_per_student')->default(0);
            $table->integer('meal2_total')->default(0);
            $table->integer('meal1_carried')->default(0);
            $table->integer('meal2_carried')->default(0);
            $table->text('notes')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('meals');
    }
};
