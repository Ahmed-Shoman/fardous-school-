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
        Schema::create('student_transfers', function (Blueprint $table) {
            $table->id();
            $table->string('student_name');
            $table->string('grade');
            $table->string('status');
            $table->string('religion');
            $table->string('national_id');
            $table->string('gender');
            $table->date('birth_date');
            $table->string('previous_administration')->nullable();
            $table->string('previous_school')->nullable();
            $table->string('payment_status');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('student_transfers');
}
};
