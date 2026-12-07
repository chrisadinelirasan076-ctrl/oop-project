<?php

namespace App\Domain\Maintenance\Actions;

use App\Domain\Maintenance\Contracts\MaintenanceActionResult;
use App\Models\DamageReport;
use App\Models\MaintenanceTask;
use Carbon\Carbon;
use InvalidArgumentException;

/**
 * INHERITANCE & POLYMORPHISM:
 * Child class of AbstractMaintenanceAction for updating repair status during work.
 */
class UpdateRepairStatusAction extends AbstractMaintenanceAction
{
    public function getActionName(): string
    {
        return 'UPDATE_REPAIR_STATUS';
    }

    public function getDescription(): string
    {
        return 'Updates the operational status of an ongoing maintenance task.';
    }

    protected function process(): MaintenanceActionResult
    {
        $targetStatus = $this->parameters['status'] ?? null;
        $remarks = $this->parameters['remarks'] ?? null;
        $holdReason = $this->parameters['hold_reason'] ?? null;

        $allowedStatuses = [
            MaintenanceTask::STATUS_ASSIGNED,
            MaintenanceTask::STATUS_IN_PROGRESS,
            MaintenanceTask::STATUS_ON_HOLD,
        ];

        if (!in_array($targetStatus, $allowedStatuses, true)) {
            throw new InvalidArgumentException("Invalid intermediate status: '{$targetStatus}'.");
        }

        if ($targetStatus === MaintenanceTask::STATUS_ON_HOLD && empty(trim($holdReason ?? ''))) {
            throw new InvalidArgumentException('A reason is mandatory when placing a task on hold.');
        }

        $oldStatus = $this->task->status;
        $updateData = [
            'status' => $targetStatus,
        ];

        if ($targetStatus === MaintenanceTask::STATUS_IN_PROGRESS && !$this->task->started_at) {
            $updateData['started_at'] = Carbon::now();
        }

        if ($targetStatus === MaintenanceTask::STATUS_ON_HOLD) {
            $updateData['hold_reason'] = $holdReason;
        } elseif ($targetStatus === MaintenanceTask::STATUS_IN_PROGRESS) {
            $updateData['hold_reason'] = null; // cleared once resumed
        }

        $this->task->update($updateData);

        // Synchronize linked damage report status
        $report = $this->task->damageReport;
        if ($report) {
            $reportStatus = match ($targetStatus) {
                MaintenanceTask::STATUS_IN_PROGRESS => DamageReport::STATUS_IN_PROGRESS,
                MaintenanceTask::STATUS_ON_HOLD => DamageReport::STATUS_UNDER_REVIEW,
                default => DamageReport::STATUS_ASSIGNED,
            };
            $report->update(['status' => $reportStatus]);
        }

        // Inherited helper method
        $statusNote = $remarks ?: ($targetStatus === MaintenanceTask::STATUS_ON_HOLD ? "On hold: {$holdReason}" : "Status changed to {$targetStatus}");
        $this->recordStatusHistory($oldStatus, $targetStatus, $statusNote);

        // Notify reporting user and admin of progress
        if ($report && $report->user) {
            $this->notifyUser(
                $report->user,
                'Damage Report Status Update',
                "Your report #{$report->report_number} is now {$targetStatus}.",
                route('reports.show', $report->id),
                'info'
            );
        }

        return MaintenanceActionResult::success("Task #{$this->task->id} transitioned from {$oldStatus} to {$targetStatus}.", [
            'task' => $this->task,
            'previous_status' => $oldStatus,
            'new_status' => $targetStatus,
        ]);
    }
}
