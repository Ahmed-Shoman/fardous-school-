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
        Schema::create('budgets', function (Blueprint $table) {
            $table->id();
            $table->foreignId('grade_id')->constrained('grades')->onDelete('cascade');
            $table->integer('classrooms_count')->default(0);
            $table->integer('boys')->default(0);
            $table->integer('girls')->default(0);
            $table->integer('muslim')->default(0);
            $table->integer('christian')->default(0);
            $table->integer('passed_and_transferred')->default(0);
            $table->integer('new_student')->default(0);
            $table->integer('failed')->default(0);
            $table->integer('dropped')->default(0);
            $table->integer('suspended')->default(0);
            $table->integer('passed_second_round')->default(0);
            $table->integer('re_enrolled')->default(0);
            $table->integer('transferred_from_school')->default(0);
            $table->integer('transferred_to_school')->default(0);
            $table->integer('orphans')->default(0);
            $table->integer('foreigners')->default(0);
            $table->integer('integration')->default(0);
            $table->integer('transferred_by_law')->default(0);
            $table->integer('total')->default(0);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('budgets');
    }
};
