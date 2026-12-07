<?php

namespace Tests\Feature;

use App\Models\Building;
use App\Models\Classroom;
use App\Models\DamageReport;
use App\Models\Facility;
use App\Models\FacilityCategory;
use App\Models\MaintenanceTask;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DashboardTest extends TestCase
{
    use RefreshDatabase;

    private Building $building;
    private Classroom $classroom;
    private FacilityCategory $category;

    protected function setUp(): void
    {
        parent::setUp();

        $this->building = Building::create([
            'name' => 'Engineering Hall',
            'code' => 'ENG',
            'number_of_floors' => 4,
            'is_active' => true,
        ]);

        $this->classroom = Classroom::create([
            'building_id' => $this->building->id,
            'room_number' => '301',
            'name' => 'Lecture Room 301',
            'floor' => 3,
            'capacity' => 50,
            'room_type' => 'Lecture Room',
            'is_active' => true,
        ]);

        $this->category = FacilityCategory::create([
            'name' => 'HVAC & Cooling',
            'code' => 'HVAC',
            'is_active' => true,
        ]);
    }

    public function test_guests_are_redirected_to_the_login_page()
    {
        $response = $this->get(route('dashboard'));
        $response->assertRedirect(route('login'));
    }

    public function test_system_administrator_can_visit_dashboard_with_recurring_classrooms()
    {
        $sysAdmin = User::factory()->create([
            'role' => User::ROLE_SYSTEM_ADMIN,
            'is_active' => true,
        ]);

        $reporter = User::factory()->create([
            'role' => User::ROLE_STUDENT_TEACHER,
            'is_active' => true,
        ]);

        // Create 3 damage reports in the classroom to trigger recurring condition (>= 2)
        for ($i = 1; $i <= 3; $i++) {
            DamageReport::create([
                'report_number' => "REP-2026-00{$i}",
                'user_id' => $reporter->id,
                'classroom_id' => $this->classroom->id,
                'facility_category_id' => $this->category->id,
                'damage_type' => "Aircon Leak {$i}",
                'description' => "Test description for recurring report {$i}",
                'priority' => 'high',
                'status' => DamageReport::STATUS_PENDING,
            ]);
        }

        $this->actingAs($sysAdmin);

        $response = $this->get(route('dashboard'));

        $response->assertOk();
        $response->assertSee('System Administrator Command Center');
        $response->assertSee('Lecture Room 301');
    }

    public function test_school_administrator_can_visit_dashboard()
    {
        $schoolAdmin = User::factory()->create([
            'role' => User::ROLE_SCHOOL_ADMIN,
            'is_active' => true,
        ]);

        $this->actingAs($schoolAdmin);

        $response = $this->get(route('dashboard'));

        $response->assertOk();
        $response->assertSee('School Facility Maintenance Overview');
    }

    public function test_maintenance_personnel_can_visit_dashboard()
    {
        $technician = User::factory()->create([
            'role' => User::ROLE_MAINTENANCE,
            'is_active' => true,
        ]);

        $this->actingAs($technician);

        $response = $this->get(route('dashboard'));

        $response->assertOk();
        $response->assertSee('My Maintenance Workdesk');
    }

    public function test_student_teacher_can_visit_dashboard()
    {
        $student = User::factory()->create([
            'role' => User::ROLE_STUDENT_TEACHER,
            'is_active' => true,
        ]);

        $this->actingAs($student);

        $response = $this->get(route('dashboard'));

        $response->assertOk();
        $response->assertSee('My Submitted Damage Reports');
    }
}
