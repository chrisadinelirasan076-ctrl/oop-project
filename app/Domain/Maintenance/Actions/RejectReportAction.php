<?php

namespace App\Domain\Maintenance\Actions;

use App\Domain\Maintenance\Contracts\MaintenanceActionResult;
use App\Models\DamageReport;
use App\Models\MaintenanceTask;
use Carbon\Carbon;
use InvalidArgumentException;

/**
 * INHERITANCE & POLYMORPHISM:
 * Child class of AbstractMaintenanceAction for rejecting reports with documented reasons.
 */
class RejectReportAction extends AbstractMaintenanceAction
{
    public function getActionName(): string
    {
        return 'REJECT_REPORT';
    }

    public function getDescription(): string
    {
        return 'Rejects an invalid or duplicate damage report with a recorded reason.';
    }

    protected function process(): MaintenanceActionResult
    {
        $reason = $this->parameters['reason'] ?? null;

        if (empty(trim($reason ?? ''))) {
            throw new InvalidArgumentException('A specific reason is required to reject a damage report.');
        }

        $report = $this->task->damageReport;
        if (!$report) {
            throw new InvalidArgumentException("Task #{$this->task->id} has no associated report to reject.");
        }

        $oldStatus = $report->status;
        $report->update([
            'status' => DamageReport::STATUS_REJECTED,
            'rejection_reason' => $reason,
            'reviewed_by' => $this->actor->id,
            'reviewed_at' => Carbon::now(),
        ]);

        $this->task->update([
            'status' => MaintenanceTask::STATUS_COMPLETED,
            'completed_at' => Carbon::now(),
        ]);

        $this->recordStatusHistory($oldStatus, DamageReport::STATUS_REJECTED, "Report rejected: {$reason}");

        if ($report->user) {
            $this->notifyUser(
                $report->user,
                'Damage Report Rejected',
                "Your report #{$report->report_number} was rejected by school administration. Reason: {$reason}",
                route('reports.show', $report->id),
                'danger'
            );
        }

        return MaintenanceActionResult::success("Report #{$report->report_number} was marked as rejected.", [
            'report' => $report,
            'reason' => $reason,
        ]);
    }
}
