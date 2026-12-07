<?php

namespace App\Domain\Maintenance\Actions;

use App\Domain\Maintenance\Contracts\MaintenanceActionResult;
use App\Models\DamageReport;
use App\Models\MaintenanceTask;
use App\Models\RepairRecord;
use Carbon\Carbon;
use InvalidArgumentException;

/**
 * INHERITANCE & POLYMORPHISM:
 * Child class of AbstractMaintenanceAction for school admin verification of repairs.
 */
class VerifyRepairAction extends AbstractMaintenanceAction
{
    public function getActionName(): string
    {
        return 'VERIFY_REPAIR';
    }

    public function getDescription(): string
    {
        return 'Verifies completed maintenance work, closes task, or requests revisions.';
    }

    protected function process(): MaintenanceActionResult
    {
        $decision = $this->parameters['decision'] ?? 'verify'; // 'verify' or 'request_revision'
        $notes = $this->parameters['verification_notes'] ?? null;
        $facilityCondition = $this->parameters['facility_condition'] ?? 'good';

        $record = $this->task->repairRecord;
        if (!$record) {
            throw new InvalidArgumentException("Task #{$this->task->id} has no repair record to verify.");
        }

        $oldStatus = $this->task->status;

        if ($decision === 'verify') {
            $record->update([
                'verification_status' => RepairRecord::VERIFICATION_VERIFIED,
                'verified_by' => $this->actor->id,
                'verified_at' => Carbon::now(),
                'verification_notes' => $notes,
            ]);

            $this->task->update(['status' => MaintenanceTask::STATUS_VERIFIED]);

            $report = $this->task->damageReport;
            if ($report) {
                $report->update(['status' => DamageReport::STATUS_COMPLETED]);

                // Update facility condition if linked
                if ($report->facility) {
                    $report->facility->update(['condition' => $facilityCondition]);
                }
            }

            $this->recordStatusHistory(
                $oldStatus,
                MaintenanceTask::STATUS_VERIFIED,
                "Work verified and approved by {$this->actor->name}. Facility condition marked as: {$facilityCondition}."
            );

            // Notify technician
            if ($this->task->assignedTechnician) {
                $this->notifyUser(
                    $this->task->assignedTechnician,
                    'Repair Work Verified',
                    "Your repair work on Task #{$this->task->id} has been verified and officially approved.",
                    route('maintenance.tasks.show', $this->task->id),
                    'success'
                );
            }

            return MaintenanceActionResult::success("Task #{$this->task->id} repair work successfully verified.", [
                'task' => $this->task,
                'status' => MaintenanceTask::STATUS_VERIFIED,
            ]);
        }

        // Otherwise: Request Revision
        if (empty(trim($notes ?? ''))) {
            throw new InvalidArgumentException('Revision instructions are required when requesting revisions.');
        }

        $record->update([
            'verification_status' => RepairRecord::VERIFICATION_REVISION,
            'verified_by' => $this->actor->id,
            'verified_at' => Carbon::now(),
            'verification_notes' => $notes,
        ]);

        $this->task->update(['status' => MaintenanceTask::STATUS_IN_PROGRESS]);

        $this->recordStatusHistory(
            $oldStatus,
            MaintenanceTask::STATUS_IN_PROGRESS,
            "Revision requested by {$this->actor->name}: {$notes}"
        );

        if ($this->task->assignedTechnician) {
            $this->notifyUser(
                $this->task->assignedTechnician,
                'Repair Revision Requested',
                "Admin {$this->actor->name} requested revisions on Task #{$this->task->id}: {$notes}",
                route('maintenance.tasks.show', $this->task->id),
                'warning'
            );
        }

        return MaintenanceActionResult::success("Revision requested for Task #{$this->task->id}.", [
            'task' => $this->task,
            'status' => MaintenanceTask::STATUS_IN_PROGRESS,
        ]);
    }
}
