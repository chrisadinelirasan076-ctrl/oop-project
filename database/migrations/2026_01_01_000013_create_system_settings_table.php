<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('system_settings', function (Blueprint $table) {
            $table->id();
            $table->string('key', 80)->unique();
            $table->text('value')->nullable();
            $table->string('group', 40)->default('general')->index();
            $table->string('type', 20)->default('string');
            $table->string('description')->nullable();
            $table->timestamps();
        });

        // Seed initial default system configuration values
        $defaults = [
            [
                'key' => 'system_name',
                'value' => 'FaciliTrack Campus Maintenance',
                'group' => 'general',
                'type' => 'string',
                'description' => 'System and portal display brand name.',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'key' => 'institution_name',
                'value' => 'University State College of Science & Technology',
                'group' => 'general',
                'type' => 'string',
                'description' => 'Official name of the academic institution.',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'key' => 'support_email',
                'value' => 'facilities@school.edu',
                'group' => 'general',
                'type' => 'string',
                'description' => 'Primary facilities support & inquiry email.',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'key' => 'support_phone',
                'value' => '+63 (02) 8123-4567',
                'group' => 'general',
                'type' => 'string',
                'description' => 'Campus maintenance emergency hotline number.',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'key' => 'default_sla_days',
                'value' => '3',
                'group' => 'maintenance',
                'type' => 'integer',
                'description' => 'Default expected completion turnaround time in business days.',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'key' => 'auto_escalate_hazards',
                'value' => '1',
                'group' => 'maintenance',
                'type' => 'boolean',
                'description' => 'Automatically escalate flagged critical safety hazards to High/Critical.',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'key' => 'operating_hours',
                'value' => 'Monday - Saturday, 7:00 AM - 6:00 PM',
                'group' => 'maintenance',
                'type' => 'string',
                'description' => 'Physical maintenance crew active operating hours.',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'key' => 'announcement_banner',
                'value' => 'Campus Maintenance Protocol: Routine building HVAC and electrical inspections ongoing this quarter.',
                'group' => 'announcements',
                'type' => 'text',
                'description' => 'Broadcast notice displayed on facility reporting dashboards.',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'key' => 'enable_announcement',
                'value' => '1',
                'group' => 'announcements',
                'type' => 'boolean',
                'description' => 'Toggle visibility of campus announcement banner.',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ];

        DB::table('system_settings')->insert($defaults);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('system_settings');
    }
};
