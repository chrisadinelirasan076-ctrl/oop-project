<?php

namespace Tests\Feature;

use App\Models\ActivityLog;
use App\Models\Building;
use App\Models\Classroom;
use App\Models\DamageReport;
use App\Models\Facility;
use App\Models\FacilityCategory;
use App\Models\MaintenanceTask;
use App\Models\SystemSetting;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class SystemAdminTest extends TestCase
{
    use RefreshDatabase;

    private User $sysAdmin;
    private User $schoolAdmin;
    private User $maintenance;
    private User $student;
    private Building $building;
    private Classroom $classroom;
    private FacilityCategory $category;

    protected function setUp(): void
    {
        parent::setUp();
        Storage::fake('public');

        $this->sysAdmin = User::factory()->create([
            'name' => 'Engr. System Admin',
            'email' => 'sysadmin@school.edu',
            'role' => User::ROLE_SYSTEM_ADMIN,
            'is_active' => true,
        ]);

        $this->schoolAdmin = User::factory()->create([
            'name' => 'Dr. School Admin',
            'email' => 'admin@school.edu',
            'role' => User::ROLE_SCHOOL_ADMIN,
            'is_active' => true,
        ]);

        $this->maintenance = User::factory()->create([
            'name' => 'Bob Maintenance',
            'email' => 'maintenance@school.edu',
            'role' => User::ROLE_MAINTENANCE,
            'is_active' => true,
        ]);

        $this->student = User::factory()->create([
            'name' => 'Alice Student',
            'email' => 'student@school.edu',
            'role' => User::ROLE_STUDENT_TEACHER,
            'is_active' => true,
        ]);

        $this->building = Building::create([
            'name' => 'Science Wing',
            'code' => 'SCI',
            'number_of_floors' => 3,
            'is_active' => true,
        ]);

        $this->classroom = Classroom::create([
            'building_id' => $this->building->id,
            'room_number' => '101',
            'name' => 'Biology Lab',
            'floor' => 1,
            'capacity' => 40,
            'room_type' => 'Laboratory',
            'is_active' => true,
        ]);

        $this->category = FacilityCategory::create([
            'name' => 'Audio Visual',
            'code' => 'AV',
            'is_active' => true,
        ]);
    }

    public function test_system_admin_registration_only(): void
    {
        $response = $this->post(route('register.post'), [
            'name' => 'New System Administrator',
            'email' => 'newadmin@school.edu',
            'department' => 'MIS Division',
            'password' => 'password123',
            'password_confirmation' => 'password123',
        ]);

        $response->assertRedirect(route('dashboard'));
        $this->assertDatabaseHas('users', [
            'email' => 'newadmin@school.edu',
            'role' => User::ROLE_SYSTEM_ADMIN,
        ]);
    }

    public function test_system_admin_can_manage_user_accounts_and_assign_roles(): void
    {
        $this->actingAs($this->sysAdmin);

        // 1. Create Maintenance Personnel
        $response1 = $this->post(route('admin.users.store'), [
            'name' => 'John Electrician',
            'email' => 'john.elec@school.edu',
            'role' => User::ROLE_MAINTENANCE,
            'department' => 'Electrical Services',
            'password' => 'password123',
            'is_active' => 1,
        ]);
        $response1->assertRedirect(route('admin.users.index'));
        $this->assertDatabaseHas('users', [
            'email' => 'john.elec@school.edu',
            'role' => User::ROLE_MAINTENANCE,
        ]);

        // 2. Create School Administrator
        $response2 = $this->post(route('admin.users.store'), [
            'name' => 'Dean Robinson',
            'email' => 'dean.rob@school.edu',
            'role' => User::ROLE_SCHOOL_ADMIN,
            'department' => 'Academic Affairs',
            'password' => 'password123',
            'is_active' => 1,
        ]);
        $response2->assertRedirect(route('admin.users.index'));
        $this->assertDatabaseHas('users', [
            'email' => 'dean.rob@school.edu',
            'role' => User::ROLE_SCHOOL_ADMIN,
        ]);

        // 3. Create Student / Teacher
        $response3 = $this->post(route('admin.users.store'), [
            'name' => 'Prof. Harrison',
            'email' => 'prof.harrison@school.edu',
            'role' => User::ROLE_STUDENT_TEACHER,
            'department' => 'Science Dept',
            'password' => 'password123',
            'is_active' => 1,
        ]);
        $response3->assertRedirect(route('admin.users.index'));
        $this->assertDatabaseHas('users', [
            'email' => 'prof.harrison@school.edu',
            'role' => User::ROLE_STUDENT_TEACHER,
        ]);
    }

    public function test_system_admin_can_manage_account_status(): void
    {
        $this->actingAs($this->sysAdmin);

        $targetUser = User::factory()->create([
            'role' => User::ROLE_MAINTENANCE,
            'is_active' => true,
        ]);

        // Toggle to inactive
        $response = $this->patch(route('admin.users.toggle', $targetUser->id));
        $response->assertRedirect();
        $this->assertFalse($targetUser->fresh()->is_active);

        // Log out admin to test user login attempt
        $this->app['auth']->logout();

        // Inactive user cannot login
        $loginResponse = $this->post(route('login.post'), [
            'email' => $targetUser->email,
            'password' => 'password',
        ]);
        $this->assertGuest();
        $loginResponse->assertSessionHas('error');
    }

    public function test_system_admin_can_configure_system_settings(): void
    {
        $this->actingAs($this->sysAdmin);

        $response = $this->put(route('admin.settings.update'), [
            'system_name' => 'Metro State FaciliTrack',
            'institution_name' => 'Metro State University',
            'support_email' => 'facilities@metro.edu',
            'support_phone' => '+63 2 8999 1111',
            'default_sla_days' => 5,
            'auto_escalate_hazards' => 1,
            'operating_hours' => 'Monday-Friday 8am-5pm',
            'announcement_banner' => 'Quarterly equipment safety check underway.',
            'enable_announcement' => 1,
        ]);

        $response->assertRedirect();
        $this->assertEquals('Metro State FaciliTrack', SystemSetting::get('system_name'));
        $this->assertEquals(5, SystemSetting::get('default_sla_days'));
    }

    public function test_system_admin_can_review_activity_logs(): void
    {
        $this->actingAs($this->sysAdmin);

        ActivityLog::create([
            'user_id' => $this->sysAdmin->id,
            'action' => 'TEST_ADMIN_ACTION',
            'description' => 'Tested system administration security scan.',
            'ip_address' => '127.0.0.1',
        ]);

        $response = $this->get(route('admin.logs.index'));
        $response->assertOk();
        $response->assertSee('TEST_ADMIN_ACTION');
        $response->assertSee('Tested system administration security scan.');
    }

    public function test_system_admin_can_manage_buildings_classrooms_and_equipment(): void
    {
        $this->actingAs($this->sysAdmin);

        // Building
        $bResponse = $this->post(route('admin.buildings.store'), [
            'name' => 'Engineering Hall',
            'code' => 'ENG',
            'number_of_floors' => 5,
            'is_active' => 1,
        ]);
        $bResponse->assertRedirect(route('admin.buildings.index'));
        $this->assertDatabaseHas('buildings', ['code' => 'ENG']);

        // Equipment / Facility Record
        $fResponse = $this->post(route('admin.facilities.store'), [
            'classroom_id' => $this->classroom->id,
            'facility_category_id' => $this->category->id,
            'facility_code' => 'PROJ-BIO-01',
            'name' => 'Laser Projector 4K',
            'condition' => 'good',
            'estimated_cost' => 45000,
        ]);
        $fResponse->assertRedirect(route('admin.facilities.index'));
        $this->assertDatabaseHas('facilities', ['facility_code' => 'PROJ-BIO-01']);
    }

    public function test_school_administrator_can_review_and_assign_maintenance_task(): void
    {
        $this->actingAs($this->student);

        // Student reports damage
        $report = DamageReport::create([
            'report_number' => 'REP-2026-0099',
            'user_id' => $this->student->id,
            'classroom_id' => $this->classroom->id,
            'facility_category_id' => $this->category->id,
            'damage_type' => 'Flickering Screen Display',
            'description' => 'The monitor keeps flickering during classes.',
            'priority' => 'medium',
            'status' => DamageReport::STATUS_PENDING,
        ]);

        // School Admin reviews and approves report
        $this->actingAs($this->schoolAdmin);
        $reviewResponse = $this->post(route('reports.review', $report->id), [
            'priority' => 'high',
            'decision' => 'approve',
            'admin_notes' => 'Approved for immediate technician assignment.',
        ]);
        $reviewResponse->assertRedirect();
        $this->assertEquals(DamageReport::STATUS_APPROVED, $report->fresh()->status);

        // School Admin assigns maintenance technician with expected completion date
        $assignResponse = $this->post(route('reports.assign', $report->id), [
            'assigned_to' => $this->maintenance->id,
            'priority' => 'high',
            'expected_completion_date' => now()->addDays(2)->format('Y-m-d'),
            'instructions' => 'Inspect video cable connection.',
        ]);
        $assignResponse->assertRedirect();
        $this->assertDatabaseHas('maintenance_tasks', [
            'damage_report_id' => $report->id,
            'assigned_to' => $this->maintenance->id,
            'status' => MaintenanceTask::STATUS_ASSIGNED,
        ]);
    }

    public function test_maintenance_personnel_can_update_status_and_complete_repair(): void
    {
        $report = DamageReport::create([
            'report_number' => 'REP-2026-0100',
            'user_id' => $this->student->id,
            'classroom_id' => $this->classroom->id,
            'facility_category_id' => $this->category->id,
            'damage_type' => 'AC Water Dropping',
            'description' => 'Water leaks from aircon.',
            'priority' => 'high',
            'status' => DamageReport::STATUS_ASSIGNED,
        ]);

        $task = MaintenanceTask::create([
            'damage_report_id' => $report->id,
            'assigned_to' => $this->maintenance->id,
            'assigned_by' => $this->schoolAdmin->id,
            'assigned_at' => now(),
            'expected_completion_date' => now()->addDays(2),
            'status' => MaintenanceTask::STATUS_ASSIGNED,
        ]);

        $this->actingAs($this->maintenance);

        // 1. Update status to in_progress
        $statusResponse1 = $this->patch(route('maintenance.tasks.update_status', $task->id), [
            'status' => 'in_progress',
        ]);
        $statusResponse1->assertRedirect();
        $this->assertEquals(MaintenanceTask::STATUS_IN_PROGRESS, $task->fresh()->status);

        // 2. Place on hold
        $statusResponse2 = $this->patch(route('maintenance.tasks.update_status', $task->id), [
            'status' => 'on_hold',
            'hold_reason' => 'Waiting for replacement drain pipe.',
        ]);
        $statusResponse2->assertRedirect();
        $this->assertEquals(MaintenanceTask::STATUS_ON_HOLD, $task->fresh()->status);

        // 3. Complete repair with materials, labor cost, and photos
        $completeResponse = $this->post(route('maintenance.tasks.complete_submit', $task->id), [
            'inspection_findings' => 'Clogged drainage tube caused condensate backup.',
            'repair_actions' => 'Flushed drain line and replaced 1 meter tubing.',
            'materials' => [
                [
                    'name' => 'Flexible Drain Hose',
                    'quantity' => 1,
                    'unit' => 'pc',
                    'unit_cost' => 150,
                ],
            ],
            'labor_cost' => 300,
            'before_photo' => UploadedFile::fake()->image('before.jpg'),
            'after_photo' => UploadedFile::fake()->image('after.jpg'),
        ]);

        $completeResponse->assertRedirect();
        $this->assertEquals(MaintenanceTask::STATUS_COMPLETED, $task->fresh()->status);
        $this->assertDatabaseHas('repair_records', [
            'maintenance_task_id' => $task->id,
            'technician_id' => $this->maintenance->id,
            'total_material_cost' => 150,
            'total_labor_cost' => 300,
            'total_cost' => 450,
        ]);
    }
}
