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
        Schema::create('facilities', function (Blueprint $table) {
            $table->id();
            $table->foreignId('classroom_id')->constrained('classrooms')->cascadeOnDelete();
            $table->foreignId('facility_category_id')->constrained('facility_categories')->cascadeOnDelete();
            $table->string('facility_code', 50)->unique();
            $table->string('name', 120);
            $table->string('brand_model', 120)->nullable();
            $table->string('serial_number', 80)->nullable();
            $table->string('condition', 30)->default('good')->index(); // good, fair, damaged, under_maintenance, decommissioned
            $table->date('purchase_date')->nullable();
            $table->decimal('estimated_cost', 10, 2)->default(0.00);
            $table->text('notes')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('facilities');
    }
};
