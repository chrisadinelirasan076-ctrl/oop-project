<?php

namespace Database\Seeders;

use App\Domain\Cost\RepairCost;
use App\Models\ActivityLog;
use App\Models\Building;
use App\Models\Classroom;
use App\Models\DamageReport;
use App\Models\Facility;
use App\Models\FacilityCategory;
use App\Models\MaintenanceTask;
use App\Models\RepairMaterial;
use App\Models\RepairRecord;
use App\Models\StatusHistory;
use App\Models\SystemNotification;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Users for each role
        $password = Hash::make('password123');

        $sysAdmin = User::create([
            'name' => 'Engr. David Reyes',
            'email' => 'sysadmin@school.edu',
            'password' => $password,
            'role' => User::ROLE_SYSTEM_ADMIN,
            'department' => 'Management Information Systems',
            'phone' => '+63 917 111 2233',
            'is_active' => true,
        ]);

        $schoolAdmin = User::create([
            'name' => 'Dr. Maria Santos',
            'email' => 'admin@school.edu',
            'password' => $password,
            'role' => User::ROLE_SCHOOL_ADMIN,
            'department' => 'Office of General Services',
            'phone' => '+63 918 333 4455',
            'is_active' => true,
        ]);

        $technician1 = User::create([
            'name' => 'Carlos Mendoza',
            'email' => 'technician@school.edu',
            'password' => $password,
            'role' => User::ROLE_MAINTENANCE,
            'department' => 'Electrical & Electronics Division',
            'phone' => '+63 920 555 6677',
            'is_active' => true,
        ]);

        $technician2 = User::create([
            'name' => 'Roberto Cruz',
            'email' => 'plumber@school.edu',
            'password' => $password,
            'role' => User::ROLE_MAINTENANCE,
            'department' => 'HVAC & Plumbing Division',
            'phone' => '+63 922 777 8899',
            'is_active' => true,
        ]);

        $teacher = User::create([
            'name' => 'Prof. Elena Gomez',
            'email' => 'teacher@school.edu',
            'password' => $password,
            'role' => User::ROLE_STUDENT_TEACHER,
            'department' => 'College of Arts and Sciences',
            'phone' => '+63 926 888 9900',
            'is_active' => true,
        ]);

        $student = User::create([
            'name' => 'Juan Dela Cruz',
            'email' => 'student@school.edu',
            'password' => $password,
            'role' => User::ROLE_STUDENT_TEACHER,
            'department' => 'BS Information Technology',
            'phone' => '+63 930 123 4567',
            'is_active' => true,
        ]);

        // 2. Buildings
        $b1 = Building::create([
            'name' => 'Science & Technology Complex',
            'code' => 'STC',
            'description' => 'Four-story building housing natural science laboratories and multimedia classrooms.',
            'number_of_floors' => 4,
            'is_active' => true,
        ]);

        $b2 = Building::create([
            'name' => 'Main Academic Hall',
            'code' => 'MAH',
            'description' => 'Central building containing general education lecture halls and faculty rooms.',
            'number_of_floors' => 3,
            'is_active' => true,
        ]);

        $b3 = Building::create([
            'name' => 'Engineering & Computer Studies',
            'code' => 'ECS',
            'description' => 'Specialized engineering shops, server rooms, and software development laboratories.',
            'number_of_floors' => 5,
            'is_active' => true,
        ]);

        // 3. Classrooms
        $c1 = Classroom::create([
            'building_id' => $b1->id,
            'room_number' => '101',
            'name' => 'Biology Lecture Room',
            'floor_level' => 1,
            'capacity' => 45,
            'status' => 'available',
            'notes' => 'Equipped with dual ceiling fans and wall projector.',
        ]);

        $c2 = Classroom::create([
            'building_id' => $b1->id,
            'room_number' => '201',
            'name' => 'Chemistry Laboratory',
            'floor_level' => 2,
            'capacity' => 35,
            'status' => 'available',
            'notes' => 'Includes emergency shower and fume hood.',
        ]);

        $c3 = Classroom::create([
            'building_id' => $b2->id,
            'room_number' => '102',
            'name' => 'General Education Hall',
            'floor_level' => 1,
            'capacity' => 60,
            'status' => 'available',
        ]);

        $c4 = Classroom::create([
            'building_id' => $b2->id,
            'room_number' => '205',
            'name' => 'Social Sciences Room',
            'floor_level' => 2,
            'capacity' => 40,
            'status' => 'available',
        ]);

        $c5 = Classroom::create([
            'building_id' => $b3->id,
            'room_number' => '301',
            'name' => 'Software Engineering Lab',
            'floor_level' => 3,
            'capacity' => 40,
            'status' => 'available',
            'notes' => '40 desktop workstations with projector.',
        ]);

        // 4. Facility Categories
        $catAC = FacilityCategory::create([
            'name' => 'Air Conditioning & Fans',
            'code' => 'HVAC',
            'icon' => 'bi-wind',
            'description' => 'Split-type AC units, window units, industrial exhaust fans, and ceiling fans.',
        ]);

        $catElectrical = FacilityCategory::create([
            'name' => 'Lighting & Electrical',
            'code' => 'ELEC',
            'icon' => 'bi-lightning-charge',
            'description' => 'Fluorescent lamps, LED fixtures, switches, breakers, and duplex electrical outlets.',
        ]);

        $catAV = FacilityCategory::create([
            'name' => 'Audio-Visual & Projectors',
            'code' => 'AV',
            'icon' => 'bi-projector',
            'description' => 'Ceiling mounted projectors, motor screens, audio amplifiers, and microphones.',
        ]);

        $catFurniture = FacilityCategory::create([
            'name' => 'Furniture & Seating',
            'code' => 'FURN',
            'icon' => 'bi-inboxes',
            'description' => 'Student armchairs, wooden teacher tables, computer desks, and whiteboards.',
        ]);

        $catDoors = FacilityCategory::create([
            'name' => 'Doors & Windows',
            'code' => 'DOOR',
            'icon' => 'bi-door-open',
            'description' => 'Entry doors, mortise locks, door closers, window jalousies, and glass panes.',
        ]);

        $catPlumbing = FacilityCategory::create([
            'name' => 'Plumbing & Sanitation',
            'code' => 'PLUMB',
            'icon' => 'bi-droplet',
            'description' => 'Wash basins, faucets, lab drainage pipes, and emergency safety showers.',
        ]);

        // 5. Facilities
        $f1 = Facility::create([
            'classroom_id' => $c1->id,
            'facility_category_id' => $catAC->id,
            'facility_code' => 'FAC-AC-101',
            'name' => 'Panasonic Inverter 2.5HP Split AC',
            'brand_model' => 'Panasonic CS-XU24XKQ',
            'serial_number' => 'PANA-9988231',
            'condition' => 'good',
            'purchase_date' => Carbon::now()->subYears(2),
            'estimated_cost' => 45000.00,
            'notes' => 'Requires regular cleaning every quarter.',
        ]);

        $f2 = Facility::create([
            'classroom_id' => $c1->id,
            'facility_category_id' => $catDoors->id,
            'facility_code' => 'FAC-DOOR-101',
            'name' => 'Main Wooden Entrance Door Lock',
            'brand_model' => 'Yale Heavy Duty Mortise',
            'serial_number' => 'YALE-002341',
            'condition' => 'fair',
            'purchase_date' => Carbon::now()->subYears(3),
            'estimated_cost' => 3500.00,
            'notes' => 'Frequently jammed due to heavy student usage.',
        ]);

        $f3 = Facility::create([
            'classroom_id' => $c5->id,
            'facility_category_id' => $catAV->id,
            'facility_code' => 'FAC-PROJ-301',
            'name' => 'Epson Full HD Laser Projector',
            'brand_model' => 'Epson EB-L200F',
            'serial_number' => 'EPS-4400192',
            'condition' => 'under_maintenance',
            'purchase_date' => Carbon::now()->subYear(),
            'estimated_cost' => 52000.00,
            'notes' => 'High intensity projector for presentations.',
        ]);

        $f4 = Facility::create([
            'classroom_id' => $c3->id,
            'facility_category_id' => $catElectrical->id,
            'facility_code' => 'FAC-FAN-102',
            'name' => 'Standard Industrial Ceiling Fan',
            'brand_model' => 'Standard Orbit 56',
            'serial_number' => 'STD-771120',
            'condition' => 'damaged',
            'purchase_date' => Carbon::now()->subYears(4),
            'estimated_cost' => 4200.00,
        ]);

        // 6. Realistic Damage Reports
        // Report 1: Completed and Verified repair using Encapsulated RepairCost!
        $rep1 = DamageReport::create([
            'report_number' => 'REP-202601-0001',
            'user_id' => $teacher->id,
            'classroom_id' => $c1->id,
            'facility_id' => $f1->id,
            'facility_category_id' => $catAC->id,
            'damage_type' => 'Water Leaking Heavily from Indoor Blower Unit',
            'location_details' => 'Front right corner near whiteboard',
            'description' => 'Water has started steadily dripping from the air conditioning unit directly onto student armchair desks. The drain tray seems severely clogged.',
            'photo_path' => null,
            'priority' => DamageReport::PRIORITY_HIGH,
            'status' => DamageReport::STATUS_COMPLETED,
            'is_safety_hazard' => false,
            'admin_notes' => 'Approved for immediate HVAC technician maintenance.',
            'reviewed_by' => $schoolAdmin->id,
            'reviewed_at' => Carbon::now()->subDays(6),
            'created_at' => Carbon::now()->subDays(7),
        ]);

        $task1 = MaintenanceTask::create([
            'damage_report_id' => $rep1->id,
            'assigned_to' => $technician2->id,
            'assigned_by' => $schoolAdmin->id,
            'assigned_at' => Carbon::now()->subDays(6),
            'expected_completion_date' => Carbon::now()->subDays(4),
            'started_at' => Carbon::now()->subDays(5),
            'completed_at' => Carbon::now()->subDays(4),
            'status' => MaintenanceTask::STATUS_VERIFIED,
            'instructions' => 'Clean condensate drain pipe and inspect evaporator coils.',
        ]);

        // Using encapsulated RepairCost to compute expenses
        $cost1 = new RepairCost();
        $cost1->setLaborCost(850.00);
        $cost1->addMaterial('Flexible PVC Drain Hose (3m)', 1, 350.00, 'pcs');
        $cost1->addMaterial('Chemical Coil Cleaner Solution', 2, 450.00, 'can');

        $rec1 = RepairRecord::create([
            'maintenance_task_id' => $task1->id,
            'technician_id' => $technician2->id,
            'inspection_findings' => 'Debris and mold buildup completely choked the condensate drain pipe. Slight water overflowed into the electrical wire trough.',
            'repair_actions' => 'Flushed drain pipe with pressure pump, replaced damaged 3m drain hose, and sanitized evaporator coil with foaming cleaner.',
            'total_material_cost' => $cost1->getMaterialCost(),
            'total_labor_cost' => $cost1->getLaborCost(),
            'total_cost' => $cost1->getTotalCost(),
            'completed_at' => Carbon::now()->subDays(4),
            'verified_by' => $schoolAdmin->id,
            'verified_at' => Carbon::now()->subDays(3),
            'verification_status' => RepairRecord::VERIFICATION_VERIFIED,
            'verification_notes' => 'Inspected during class; AC runs cool with zero water leakage. Excellent work.',
        ]);

        foreach ($cost1->getMaterials() as $mat) {
            RepairMaterial::create([
                'repair_record_id' => $rec1->id,
                'material_name' => $mat->getName(),
                'quantity' => $mat->getQuantity(),
                'unit' => $mat->getUnit(),
                'unit_cost' => $mat->getUnitCost(),
                'total_cost' => $mat->getSubtotal(),
            ]);
        }

        // Report 2: In-Progress repair on laser projector
        $rep2 = DamageReport::create([
            'report_number' => 'REP-202601-0002',
            'user_id' => $student->id,
            'classroom_id' => $c5->id,
            'facility_id' => $f3->id,
            'facility_category_id' => $catAV->id,
            'damage_type' => 'Laser Projector Flickering and Overheating Error',
            'location_details' => 'Ceiling center mount in Software Lab 301',
            'description' => 'During presentation, projector displays red warning light indicating high thermal cutoff and turns off after 5 minutes of operation.',
            'photo_path' => null,
            'priority' => DamageReport::PRIORITY_HIGH,
            'status' => DamageReport::STATUS_IN_PROGRESS,
            'is_safety_hazard' => false,
            'admin_notes' => 'Assigned to Carlos for optical and cooling fan inspection.',
            'reviewed_by' => $schoolAdmin->id,
            'reviewed_at' => Carbon::now()->subDays(2),
            'created_at' => Carbon::now()->subDays(3),
        ]);

        $task2 = MaintenanceTask::create([
            'damage_report_id' => $rep2->id,
            'assigned_to' => $technician1->id,
            'assigned_by' => $schoolAdmin->id,
            'assigned_at' => Carbon::now()->subDays(2),
            'expected_completion_date' => Carbon::now()->addDay(),
            'started_at' => Carbon::now()->subDay(),
            'status' => MaintenanceTask::STATUS_IN_PROGRESS,
            'instructions' => 'Clean intake filters and check cooling fan bearing rotation.',
        ]);

        // Report 3: CRITICAL SAFETY HAZARD (Rattling ceiling fan)
        $rep3 = DamageReport::create([
            'report_number' => 'REP-202601-0003',
            'user_id' => $teacher->id,
            'classroom_id' => $c3->id,
            'facility_id' => $f4->id,
            'facility_category_id' => $catElectrical->id,
            'damage_type' => 'Ceiling Fan Loose and Wobbling Violently with Sparks',
            'location_details' => 'Center row ceiling near aisle',
            'description' => 'Ceiling fan mounting bracket has come loose from concrete anchor. When switched to speed 3, it wobbles violently and emitted small electrical sparks. High risk of falling on students!',
            'photo_path' => null,
            'priority' => DamageReport::PRIORITY_CRITICAL,
            'status' => DamageReport::STATUS_ASSIGNED,
            'is_safety_hazard' => true,
            'admin_notes' => 'CRITICAL EMERGENCY: Breaker isolated. Technician Carlos dispatched immediately.',
            'reviewed_by' => $schoolAdmin->id,
            'reviewed_at' => Carbon::now()->subHours(8),
            'created_at' => Carbon::now()->subHours(10),
        ]);

        MaintenanceTask::create([
            'damage_report_id' => $rep3->id,
            'assigned_to' => $technician1->id,
            'assigned_by' => $schoolAdmin->id,
            'assigned_at' => Carbon::now()->subHours(8),
            'expected_completion_date' => Carbon::now()->addHours(6),
            'status' => MaintenanceTask::STATUS_ASSIGNED,
            'instructions' => 'Replace mounting anchor bolts and inspect electrical conduit.',
        ]);

        // Reports 4 & 5: RECURRING DAMAGE on Room 101 Entrance Door Lock
        // (This populates the Recurring Damage module to showcase the REPAIR vs REPLACE decision engine!)
        $rep4 = DamageReport::create([
            'report_number' => 'REP-202511-0012',
            'user_id' => $teacher->id,
            'classroom_id' => $c1->id,
            'facility_id' => $f2->id,
            'facility_category_id' => $catDoors->id,
            'damage_type' => 'Door Lock Tumbler Stuck',
            'description' => 'Lock cylinder jammed. Key could not turn to unlock door.',
            'priority' => DamageReport::PRIORITY_MEDIUM,
            'status' => DamageReport::STATUS_COMPLETED,
            'is_safety_hazard' => false,
            'created_at' => Carbon::now()->subMonths(3),
        ]);

        $task4 = MaintenanceTask::create([
            'damage_report_id' => $rep4->id,
            'assigned_to' => $technician1->id,
            'assigned_by' => $schoolAdmin->id,
            'assigned_at' => Carbon::now()->subMonths(3),
            'expected_completion_date' => Carbon::now()->subMonths(3)->addDays(2),
            'completed_at' => Carbon::now()->subMonths(3)->addDay(),
            'status' => MaintenanceTask::STATUS_VERIFIED,
        ]);

        RepairRecord::create([
            'maintenance_task_id' => $task4->id,
            'technician_id' => $technician1->id,
            'inspection_findings' => 'Internal springs broken due to forceful turning.',
            'repair_actions' => 'Lubricated mechanism and replaced cylinder pins.',
            'total_material_cost' => 650.00,
            'total_labor_cost' => 400.00,
            'total_cost' => 1050.00,
            'completed_at' => Carbon::now()->subMonths(3)->addDay(),
            'verification_status' => RepairRecord::VERIFICATION_VERIFIED,
        ]);

        $rep5 = DamageReport::create([
            'report_number' => 'REP-202512-0025',
            'user_id' => $student->id,
            'classroom_id' => $c1->id,
            'facility_id' => $f2->id,
            'facility_category_id' => $catDoors->id,
            'damage_type' => 'Door Latch Bolt Misaligned and Handle Loose',
            'description' => 'Handle detached from door plate and latch bolt does not engage strike plate.',
            'priority' => DamageReport::PRIORITY_MEDIUM,
            'status' => DamageReport::STATUS_COMPLETED,
            'is_safety_hazard' => false,
            'created_at' => Carbon::now()->subMonths(2),
        ]);

        $task5 = MaintenanceTask::create([
            'damage_report_id' => $rep5->id,
            'assigned_to' => $technician2->id,
            'assigned_by' => $schoolAdmin->id,
            'assigned_at' => Carbon::now()->subMonths(2),
            'expected_completion_date' => Carbon::now()->subMonths(2)->addDays(2),
            'completed_at' => Carbon::now()->subMonths(2)->addDay(),
            'status' => MaintenanceTask::STATUS_VERIFIED,
        ]);

        RepairRecord::create([
            'maintenance_task_id' => $task5->id,
            'technician_id' => $technician2->id,
            'inspection_findings' => 'Strike plate screws stripped out of wooden frame.',
            'repair_actions' => 'Inserted hardwood dowels and re-screwed plate.',
            'total_material_cost' => 450.00,
            'total_labor_cost' => 500.00,
            'total_cost' => 950.00,
            'completed_at' => Carbon::now()->subMonths(2)->addDay(),
            'verification_status' => RepairRecord::VERIFICATION_VERIFIED,
        ]);

        $rep6 = DamageReport::create([
            'report_number' => 'REP-202601-0004',
            'user_id' => $teacher->id,
            'classroom_id' => $c1->id,
            'facility_id' => $f2->id,
            'facility_category_id' => $catDoors->id,
            'damage_type' => 'Door Handle Completely Snapped Off',
            'description' => 'The metal handle lever broke off at the stem. Room cannot be closed securely from inside.',
            'priority' => DamageReport::PRIORITY_HIGH,
            'status' => DamageReport::STATUS_PENDING,
            'is_safety_hazard' => false,
            'created_at' => Carbon::now()->subDays(1),
        ]);

        // 7. Activity Logs
        ActivityLog::create([
            'user_id' => $sysAdmin->id,
            'action' => 'SYSTEM_INITIALIZED',
            'description' => 'System seeded with standard buildings, classrooms, facility categories, and demo accounts.',
            'ip_address' => '127.0.0.1',
            'user_agent' => 'System Seeder',
        ]);

        ActivityLog::create([
            'user_id' => $teacher->id,
            'action' => 'REPORT_CREATED',
            'subject_type' => DamageReport::class,
            'subject_id' => $rep3->id,
            'description' => 'Reported critical safety hazard: rattling ceiling fan in Room 102.',
            'ip_address' => '127.0.0.1',
            'user_agent' => 'Mozilla/5.0',
        ]);

        // 8. System Notifications
        SystemNotification::create([
            'user_id' => $schoolAdmin->id,
            'title' => '🚨 CRITICAL SAFETY HAZARD REPORTED',
            'message' => 'Report REP-202601-0003 at Main Academic Hall - Room 102.',
            'type' => 'danger',
            'link' => route('reports.show', $rep3->id),
            'is_read' => false,
        ]);

        SystemNotification::create([
            'user_id' => $technician1->id,
            'title' => 'New Maintenance Task Assigned',
            'message' => 'You were assigned to repair Task #3 at Main Academic Hall - Room 102.',
            'type' => 'warning',
            'link' => route('maintenance.tasks.show', 3),
            'is_read' => false,
        ]);

        SystemNotification::create([
            'user_id' => $teacher->id,
            'title' => 'Facility Repair Completed',
            'message' => 'Your reported AC issue REP-202601-0001 has been repaired and verified.',
            'type' => 'success',
            'link' => route('reports.show', $rep1->id),
            'is_read' => true,
            'read_at' => Carbon::now()->subDays(2),
        ]);
    }
}
