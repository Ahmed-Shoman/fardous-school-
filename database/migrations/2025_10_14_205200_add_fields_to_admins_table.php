<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('admins', function (Blueprint $table) {
            $table->string('mobile')->nullable()->after('email');
            $table->string('image')->nullable()->after('mobile');
            $table->string('role')->default('admin')->after('image');
            $table->boolean('is_active')->default(true)->after('role');
            $table->rememberToken()->after('password');
        });
    }

    public function down(): void
    {
        Schema::table('admins', function (Blueprint $table) {
            $table->dropColumn(['mobile', 'image', 'role', 'is_active', 'remember_token']);
        });
    }
};
