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
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class DamageReportTest extends TestCase
{
    use RefreshDatabase;

    private User $student;
    private User $admin;
    private User $technician;
    private Facility $facility;
    private Classroom $classroom;
    private FacilityCategory $category;

    protected function setUp(): void
    {
        parent::setUp();

        // Seed users
        $this->student = User::create([
            'name' => 'Alice Student',
            'email' => 'student@school.edu',
            'password' => bcrypt('password123'),
            'role' => User::ROLE_STUDENT_TEACHER,
            'is_active' => true,
        ]);

        $this->admin = User::create([
            'name' => 'Bob Admin',
            'email' => 'admin@school.edu',
            'password' => bcrypt('password123'),
            'role' => User::ROLE_SCHOOL_ADMIN,
            'is_active' => true,
        ]);

        $this->technician = User::create([
            'name' => 'Charlie Tech',
            'email' => 'tech@school.edu',
            'password' => bcrypt('password123'),
            'role' => User::ROLE_MAINTENANCE,
            'is_active' => true,
        ]);

        // Seed facility structure
        $building = Building::create(['name' => 'Science Wing', 'code' => 'SCI-01']);
        $this->classroom = Classroom::create([
            'building_id' => $building->id,
            'room_number' => '201',
            'name' => 'Lab 201',
        ]);
        $this->category = FacilityCategory::create(['name' => 'HVAC', 'code' => 'HVAC']);
        $this->facility = Facility::create([
            'classroom_id' => $this->classroom->id,
            'facility_category_id' => $this->category->id,
            'facility_code' => 'AC-201',
            'name' => 'Split AC Unit',
            'condition' => 'good',
            'estimated_cost' => 1200.00,
        ]);
    }

    public function test_student_can_view_report_create_page(): void
    {
        $response = $this->actingAs($this->student)->get(route('reports.create'));
        $response->assertStatus(200);
        $response->assertSee('Submit Damage Report');
    }

    public function test_student_can_submit_damage_report(): void
    {
        Storage::fake('public');
        $fakeImage = UploadedFile::fake()->image('damage.jpg');

        $response = $this->actingAs($this->student)->post(route('reports.store'), [
            'facility_id' => $this->facility->id,
            'facility_category_id' => $this->category->id,
            'classroom_id' => $this->classroom->id,
            'damage_type' => 'AC Leaking Water',
            'description' => 'The AC unit is dripping water onto student desks.',
            'is_safety_hazard' => false,
            'photo' => $fakeImage,
        ]);

        $this->assertDatabaseHas('damage_reports', [
            'damage_type' => 'AC Leaking Water',
            'priority' => 'medium',
            'status' => 'pending',
            'facility_id' => $this->facility->id,
        ]);

        $report = DamageReport::first();
        $response->assertRedirect(route('reports.show', $report->id));
    }

    public function test_safety_hazard_report_auto_escalates_to_critical_priority(): void
    {
        $response = $this->actingAs($this->student)->post(route('reports.store'), [
            'facility_id' => $this->facility->id,
            'facility_category_id' => $this->category->id,
            'classroom_id' => $this->classroom->id,
            'damage_type' => 'Exposed Live Wires',
            'description' => 'Wires sparking near switch in laboratory.',
            'is_safety_hazard' => true,
        ]);

        $report = DamageReport::where('damage_type', 'Exposed Live Wires')->first();
        $this->assertNotNull($report);
        $this->assertTrue((bool)$report->is_safety_hazard);
        // PriorityEvaluator auto-escalation rule
        $this->assertEquals('critical', $report->priority);
    }

    public function test_school_admin_can_assign_technician_to_report(): void
    {
        $report = DamageReport::create([
            'report_number' => 'REP-TEST-100',
            'user_id' => $this->student->id,
            'facility_id' => $this->facility->id,
            'facility_category_id' => $this->category->id,
            'classroom_id' => $this->classroom->id,
            'damage_type' => 'Broken AC',
            'description' => 'Needs repair immediately',
            'priority' => 'medium',
            'status' => 'pending',
        ]);

        $response = $this->actingAs($this->admin)->post(route('reports.assign', $report->id), [
            'assigned_to' => $this->technician->id,
            'priority' => 'high',
            'expected_completion_date' => now()->addDays(2)->format('Y-m-d'),
            'instructions' => 'Assigned to Charlie for inspection',
        ]);

        $response->assertRedirect(route('reports.show', $report->id));
        $this->assertEquals('assigned', $report->fresh()->status);
        $this->assertDatabaseHas('maintenance_tasks', [
            'damage_report_id' => $report->id,
            'assigned_to' => $this->technician->id,
            'status' => 'assigned',
        ]);
    }

    public function test_technician_can_complete_repair_with_encapsulated_costs(): void
    {
        $report = DamageReport::create([
            'report_number' => 'REP-TEST-101',
            'user_id' => $this->student->id,
            'facility_id' => $this->facility->id,
            'facility_category_id' => $this->category->id,
            'classroom_id' => $this->classroom->id,
            'damage_type' => 'Filter Clogged',
            'description' => 'Needs replacement and coil cleaning',
            'priority' => 'medium',
            'status' => 'approved',
        ]);

        $task = MaintenanceTask::create([
            'damage_report_id' => $report->id,
            'assigned_to' => $this->technician->id,
            'assigned_by' => $this->admin->id,
            'expected_completion_date' => now()->addDays(1),
            'status' => 'in_progress',
        ]);

        $response = $this->actingAs($this->technician)->post(route('maintenance.tasks.complete_submit', $task->id), [
            'inspection_findings' => 'Air filter completely blocked with dust.',
            'repair_actions' => 'Cleaned drainage and installed new HEPA filter.',
            'labor_cost' => 80.00,
            'completion_notes' => 'Tested airflow after replacement.',
            'materials' => [
                ['name' => 'HEPA Filter 12x12', 'quantity' => 1, 'unit_cost' => 35.00, 'unit' => 'pc'],
                ['name' => 'Drain Hose', 'quantity' => 2, 'unit_cost' => 10.00, 'unit' => 'm'],
            ],
        ]);

        $response->assertRedirect(route('maintenance.tasks.show', $task->id));
        $this->assertEquals('completed', $task->fresh()->status);

        $this->assertDatabaseHas('repair_records', [
            'maintenance_task_id' => $task->id,
            'technician_id' => $this->technician->id,
            'total_labor_cost' => 80.00,
            'total_material_cost' => 55.00, // 35 + 20
        ]);
    }

    public function test_student_cannot_access_admin_repair_management(): void
    {
        $response = $this->actingAs($this->student)->get(route('admin.repairs.index'));
        $response->assertStatus(403);
    }

    public function test_recurring_breakdown_detection_page_accessible_by_admin(): void
    {
        // Create 3 reports for the same facility
        for ($i = 1; $i <= 3; $i++) {
            DamageReport::create([
                'report_number' => "REP-REC-00{$i}",
                'user_id' => $this->student->id,
                'facility_id' => $this->facility->id,
                'facility_category_id' => $this->category->id,
                'classroom_id' => $this->classroom->id,
                'damage_type' => "Breakdown #{$i}",
                'description' => "Recurrent issue #{$i}",
                'priority' => 'high',
                'status' => 'pending',
            ]);
        }

        $response = $this->actingAs($this->admin)->get(route('admin.recurring.index'));
        $response->assertStatus(200);
        $response->assertSee('Recurring Facility Damage');
        $response->assertSee('Split AC Unit');
    }
}
