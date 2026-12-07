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
        Schema::create('classrooms', function (Blueprint $table) {
            $table->id();
            $table->foreignId('building_id')->constrained('buildings')->cascadeOnDelete();
            $table->string('room_number', 40);
            $table->string('name', 120)->nullable();
            $table->unsignedSmallInteger('floor_level')->default(1);
            $table->unsignedSmallInteger('capacity')->default(40);
            $table->string('status', 30)->default('available')->index(); // available, under_maintenance, inactive
            $table->text('notes')->nullable();
            $table->timestamps();

            $table->unique(['building_id', 'room_number']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('classrooms');
    }
};
