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
        Schema::table('users', function (Blueprint $table) {
            $table->string('role', 30)->default('student_teacher')->after('email')->index();
            $table->string('phone', 30)->nullable()->after('role');
            $table->string('department', 100)->nullable()->after('phone');
            $table->string('avatar_path')->nullable()->after('department');
            $table->boolean('is_active')->default(true)->after('avatar_path')->index();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['role', 'phone', 'department', 'avatar_path', 'is_active']);
        });
    }
};
