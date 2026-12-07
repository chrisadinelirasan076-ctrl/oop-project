<?php

namespace Tests\Unit;

use App\Domain\Maintenance\Actions\AbstractMaintenanceAction;
use App\Domain\Maintenance\Actions\AssignMaintenanceAction;
use App\Domain\Maintenance\Actions\CompleteRepairAction;
use App\Domain\Maintenance\Actions\RejectReportAction;
use App\Domain\Maintenance\Actions\UpdateRepairStatusAction;
use App\Domain\Maintenance\Actions\VerifyRepairAction;
use App\Domain\Maintenance\Contracts\MaintenanceActionInterface;
use App\Domain\Maintenance\Contracts\MaintenanceActionResult;
use App\Models\Building;
use App\Models\Classroom;
use App\Models\DamageReport;
use App\Models\Facility;
use App\Models\FacilityCategory;
use App\Models\MaintenanceTask;
use App\Models\User;
use App\Services\MaintenanceService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class MaintenanceActionPolymorphismTest extends TestCase
{
    use RefreshDatabase;

    public function test_all_actions_inherit_from_abstract_action_and_implement_interface(): void
    {
        $actions = [
            AssignMaintenanceAction::class,
            UpdateRepairStatusAction::class,
            CompleteRepairAction::class,
            VerifyRepairAction::class,
            RejectReportAction::class,
        ];

        foreach ($actions as $actionClass) {
            $reflection = new \ReflectionClass($actionClass);

            $this->assertTrue(
                $reflection->isSubclassOf(AbstractMaintenanceAction::class),
                "{$actionClass} must inherit from AbstractMaintenanceAction"
            );

            $this->assertTrue(
                $reflection->implementsInterface(MaintenanceActionInterface::class),
                "{$actionClass} must implement MaintenanceActionInterface"
            );
        }
    }

    public function test_maintenance_service_executes_actions_polymorphically(): void
    {
        // 1. Setup minimal database records
        $admin = User::create([
            'name' => 'Admin User',
            'email' => 'admin_test@school.edu',
            'password' => bcrypt('password123'),
            'role' => 'school_admin',
        ]);

        $technician = User::create([
            'name' => 'Tech User',
            'email' => 'tech_test@school.edu',
            'password' => bcrypt('password123'),
            'role' => 'maintenance',
        ]);

        $building = Building::create(['name' => 'Tech Hall', 'code' => 'TH-01']);
        $classroom = Classroom::create(['building_id' => $building->id, 'room_number' => '101', 'name' => 'Room 101']);
        $category = FacilityCategory::create(['name' => 'Lighting', 'code' => 'LIGHT']);
        $facility = Facility::create([
            'classroom_id' => $classroom->id,
            'facility_category_id' => $category->id,
            'facility_code' => 'LGT-001',
            'name' => 'Ceiling Light A',
            'condition' => 'under_maintenance',
        ]);

        $report = DamageReport::create([
            'report_number' => 'REP-POLY-001',
            'user_id' => $admin->id,
            'facility_id' => $facility->id,
            'facility_category_id' => $category->id,
            'classroom_id' => $classroom->id,
            'damage_type' => 'Flickering Light',
            'description' => 'Light flickers constantly',
            'priority' => 'medium',
            'status' => 'pending',
        ]);

        $task = MaintenanceTask::create([
            'damage_report_id' => $report->id,
            'assigned_to' => $technician->id,
            'assigned_by' => $admin->id,
            'expected_completion_date' => now()->addDays(2),
            'status' => 'assigned',
        ]);

        $service = new MaintenanceService();

        // 2. Polymorphic Action 1: Assign Maintenance
        $assignAction = new AssignMaintenanceAction($task, $admin, [
            'assigned_to' => $technician->id,
            'priority' => 'high',
            'remarks' => 'Assigned for immediate repair',
        ]);

        $result1 = $service->executeAction($assignAction);

        $this->assertInstanceOf(MaintenanceActionResult::class, $result1);
        $this->assertTrue($result1->isSuccess());
        $this->assertEquals('assigned', $task->fresh()->status);
        $this->assertEquals($technician->id, $task->fresh()->assigned_to);

        // 3. Polymorphic Action 2: Update Status to In-Progress
        $startAction = new UpdateRepairStatusAction($task, $technician, [
            'status' => 'in_progress',
            'remarks' => 'Started diagnostics',
        ]);

        $result2 = $service->executeAction($startAction);

        $this->assertTrue($result2->isSuccess());
        $this->assertEquals('in_progress', $task->fresh()->status);

        // 4. Polymorphic Action 3: Complete Repair
        $completeAction = new CompleteRepairAction($task, $technician, [
            'inspection_findings' => 'Ballast burnt out causing flicker',
            'repair_actions' => 'Replaced ballast and starter bulb',
            'labor_cost' => 75.00,
            'completion_notes' => 'Completed smoothly',
            'materials' => [
                ['name' => 'Ballast 40W', 'quantity' => 1, 'unit_cost' => 25.00, 'unit' => 'pc'],
                ['name' => 'Fluorescent Bulb', 'quantity' => 2, 'unit_cost' => 8.00, 'unit' => 'pcs'],
            ],
        ]);

        $result3 = $service->executeAction($completeAction);

        $this->assertTrue($result3->isSuccess(), $result3->getMessage());
        $this->assertEquals('completed', $task->fresh()->status);
        $this->assertNotNull($task->fresh()->repairRecord);
        $this->assertEquals(75.00, (float)$task->fresh()->repairRecord->total_labor_cost);
        $this->assertEquals(41.00, (float)$task->fresh()->repairRecord->total_material_cost);

        // 5. Polymorphic Action 4: Verify Repair (Admin confirms and returns facility to available)
        $verifyAction = new VerifyRepairAction($task, $admin, [
            'quality_rating' => 5,
            'remarks' => 'Verified working properly',
        ]);

        $result4 = $service->executeAction($verifyAction);

        $this->assertEquals('verified', $task->fresh()->status);
        $this->assertEquals(DamageReport::STATUS_COMPLETED, $report->fresh()->status);
        $this->assertEquals('good', $facility->fresh()->condition);
    }
}
