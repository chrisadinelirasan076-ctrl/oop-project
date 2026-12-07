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
        Schema::create('damage_reports', function (Blueprint $table) {
            $table->id();
            $table->string('report_number', 40)->unique();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('classroom_id')->constrained('classrooms')->cascadeOnDelete();
            $table->foreignId('facility_id')->nullable()->constrained('facilities')->nullOnDelete();
            $table->foreignId('facility_category_id')->constrained('facility_categories')->cascadeOnDelete();
            $table->string('damage_type', 100);
            $table->string('location_details', 150)->nullable();
            $table->text('description');
            $table->string('photo_path')->nullable();
            $table->string('priority', 20)->default('medium')->index(); // low, medium, high, critical
            $table->string('status', 30)->default('pending')->index(); // pending, under_review, approved, rejected, assigned, in_progress, completed, cancelled
            $table->boolean('is_safety_hazard')->default(false)->index();
            $table->text('admin_notes')->nullable();
            $table->text('rejection_reason')->nullable();
            $table->foreignId('reviewed_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('reviewed_at')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('damage_reports');
    }
};
