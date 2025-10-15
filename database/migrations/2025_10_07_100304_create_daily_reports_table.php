<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('daily_reports', function (Blueprint $table) {
            $table->id();
            $table->date('report_date');
            $table->text('assembly_supervisors')->nullable();
            $table->string('floor_supervisor')->nullable();
            $table->string('general_supervisor_1')->nullable();
            $table->string('general_supervisor_2')->nullable();
            $table->integer('grade1_enrolled')->default(0);
            $table->integer('grade1_present')->default(0);
            $table->integer('grade1_dropped')->default(0);
            $table->integer('grade1_absent')->default(0);
            $table->integer('grade2_enrolled')->default(0);
            $table->integer('grade2_present')->default(0);
            $table->integer('grade2_dropped')->default(0);
            $table->integer('grade2_absent')->default(0);
            $table->integer('grade3_enrolled')->default(0);
            $table->integer('grade3_present')->default(0);
            $table->integer('grade3_dropped')->default(0);
            $table->integer('grade3_absent')->default(0);
            $table->integer('grade4_enrolled')->default(0);
            $table->integer('grade4_present')->default(0);
            $table->integer('grade4_dropped')->default(0);
            $table->integer('grade4_absent')->default(0);
            $table->integer('grade5_enrolled')->default(0);
            $table->integer('grade5_present')->default(0);
            $table->integer('grade5_dropped')->default(0);
            $table->integer('grade5_absent')->default(0);
            $table->integer('grade6_enrolled')->default(0);
            $table->integer('grade6_present')->default(0);
            $table->integer('grade6_dropped')->default(0);
            $table->integer('grade6_absent')->default(0);
            $table->text('staff_absences')->nullable();
            $table->text('staff_movements')->nullable();
            $table->text('other_matters')->nullable();
            $table->timestamps();
            $table->index('report_date');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('daily_reports');
    }
};
