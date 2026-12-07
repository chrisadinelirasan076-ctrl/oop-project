<?php

namespace App\Domain\Maintenance\Actions;

use App\Domain\Cost\RepairCost;
use App\Domain\Maintenance\Contracts\MaintenanceActionResult;
use App\Models\DamageReport;
use App\Models\MaintenanceTask;
use App\Models\RepairMaterial;
use App\Models\RepairRecord;
use App\Models\User;
use Carbon\Carbon;
use InvalidArgumentException;

/**
 * INHERITANCE, POLYMORPHISM, & ENCAPSULATION:
 *
 * Child class of AbstractMaintenanceAction for submitting finished repairs.
 * Directly integrates the encapsulated RepairCost domain object to validate
 * material costs and labor costs before persisting records.
 */
class CompleteRepairAction extends AbstractMaintenanceAction
{
    public function getActionName(): string
    {
        return 'COMPLETE_REPAIR';
    }

    public function getDescription(): string
    {
        return 'Finalizes repair work, calculates expenses via RepairCost, and submits for verification.';
    }

    protected function process(): MaintenanceActionResult
    {
        $findings = $this->parameters['inspection_findings'] ?? null;
        $actions = $this->parameters['repair_actions'] ?? null;
        $laborCost = (float) ($this->parameters['labor_cost'] ?? 0.0);
        $materialCost = (float) ($this->parameters['material_cost'] ?? 0.0);
        $materialsData = $this->parameters['materials'] ?? [];
        $beforePhoto = $this->parameters['before_photo_path'] ?? null;
        $afterPhoto = $this->parameters['after_photo_path'] ?? null;
        $notes = $this->parameters['completion_notes'] ?? null;

        if (empty(trim($findings ?? ''))) {
            throw new InvalidArgumentException('Inspection findings cannot be empty.');
        }

        if (empty(trim($actions ?? ''))) {
            throw new InvalidArgumentException('Repair actions performed must be documented.');
        }

        // ENCAPSULATION IN ACTION:
        // Using the RepairCost domain class to enforce validation and internal calculations
        $costCalculator = new RepairCost();
        $costCalculator->setLaborCost($laborCost);

        if (!empty($materialsData) && is_array($materialsData)) {
            foreach ($materialsData as $item) {
                if (!empty($item['name']) && isset($item['quantity']) && isset($item['unit_cost'])) {
                    $costCalculator->addMaterial(
                        (string) $item['name'],
                        (float) $item['quantity'],
                        (float) $item['unit_cost'],
                        (string) ($item['unit'] ?? 'pcs')
                    );
                }
            }
        } else {
            $costCalculator->setMaterialCost($materialCost);
        }

        $oldStatus = $this->task->status;

        // Create or update RepairRecord
        $record = RepairRecord::updateOrCreate(
            ['maintenance_task_id' => $this->task->id],
            [
                'technician_id' => $this->actor->id,
                'inspection_findings' => $findings,
                'repair_actions' => $actions,
                'before_photo_path' => $beforePhoto,
                'after_photo_path' => $afterPhoto,
                'completion_notes' => $notes,
                'total_material_cost' => $costCalculator->getMaterialCost(),
                'total_labor_cost' => $costCalculator->getLaborCost(),
                'total_cost' => $costCalculator->getTotalCost(),
                'completed_at' => Carbon::now(),
                'verification_status' => RepairRecord::VERIFICATION_PENDING,
            ]
        );

        // Store breakdown of materials
        if (!empty($costCalculator->getMaterials())) {
            $record->materials()->delete(); // clear previous if revision
            foreach ($costCalculator->getMaterials() as $mat) {
                RepairMaterial::create([
                    'repair_record_id' => $record->id,
                    'material_name' => $mat->getName(),
                    'quantity' => $mat->getQuantity(),
                    'unit' => $mat->getUnit(),
                    'unit_cost' => $mat->getUnitCost(),
                    'total_cost' => $mat->getSubtotal(),
                ]);
            }
        }

        // Transition task status
        $this->task->update([
            'status' => MaintenanceTask::STATUS_COMPLETED,
            'completed_at' => Carbon::now(),
        ]);

        // Transition damage report status
        $report = $this->task->damageReport;
        if ($report) {
            $report->update(['status' => DamageReport::STATUS_COMPLETED]);
        }

        // Inherited helper method for status recording
        $this->recordStatusHistory(
            $oldStatus,
            MaintenanceTask::STATUS_COMPLETED,
            "Completed with total cost of ₱".number_format($costCalculator->getTotalCost(), 2).". Pending admin verification."
        );

        // Notify school administrators for verification
        $admins = User::whereIn('role', [User::ROLE_SCHOOL_ADMIN, User::ROLE_SYSTEM_ADMIN])->get();
        foreach ($admins as $admin) {
            $this->notifyUser(
                $admin,
                'Repair Completed - Verification Required',
                "Technician {$this->actor->name} has completed work on Task #{$this->task->id} at {$report->classroom->full_location}.",
                route('admin.repairs.show', $this->task->id),
                'success'
            );
        }

        // Notify reporting user
        if ($report && $report->user) {
            $this->notifyUser(
                $report->user,
                'Facility Repair Completed',
                "Your reported facility issue #{$report->report_number} has been repaired by the maintenance team.",
                route('reports.show', $report->id),
                'success'
            );
        }

        return MaintenanceActionResult::success("Task #{$this->task->id} completed. Total expense: ₱".number_format($costCalculator->getTotalCost(), 2), [
            'task' => $this->task,
            'repair_record' => $record,
            'costs' => $costCalculator->toArray(),
        ]);
    }
}
