<?php

namespace App\Domain\Maintenance\Actions;

use App\Domain\Maintenance\Contracts\MaintenanceActionResult;
use App\Models\DamageReport;
use App\Models\MaintenanceTask;
use App\Models\User;
use Carbon\Carbon;
use InvalidArgumentException;


class AssignMaintenanceAction extends AbstractMaintenanceAction
{
    public function getActionName(): string
    {
        return 'ASSIGN_MAINTENANCE';
    }

    public function getDescription(): string
    {
        return 'Assigns a maintenance technician and sets an expected completion date.';
    }

    protected function process(): MaintenanceActionResult
    {
        $technicianId = $this->parameters['assigned_to'] ?? null;
        $expectedDate = $this->parameters['expected_completion_date'] ?? null;
        $instructions = $this->parameters['instructions'] ?? null;

        if (!$technicianId) {
            throw new InvalidArgumentException('A technician must be designated for assignment.');
        }

        $technician = User::where('id', $technicianId)
            ->where('role', User::ROLE_MAINTENANCE)
            ->where('is_active', true)
            ->first();

        if (!$technician) {
            throw new InvalidArgumentException('Designated user is not an active maintenance personnel.');
        }

        $expectedCarbon = $expectedDate ? Carbon::parse($expectedDate) : Carbon::now()->addDays(3);

        $oldStatus = $this->task->status;
        $this->task->update([
            'assigned_to' => $technician->id,
            'assigned_by' => $this->actor->id,
            'assigned_at' => Carbon::now(),
            'expected_completion_date' => $expectedCarbon,
            'instructions' => $instructions,
            'status' => MaintenanceTask::STATUS_ASSIGNED,
        ]);

        // Synchronize linked damage report status
        $report = $this->task->damageReport;
        if ($report) {
            $report->update([
                'status' => DamageReport::STATUS_ASSIGNED,
            ]);
        }

        // Inherited helper method for status recording
        $this->recordStatusHistory($oldStatus, MaintenanceTask::STATUS_ASSIGNED, "Assigned to {$technician->name}");

        // Inherited helper method for notification
        $this->notifyUser(
            $technician,
            'New Maintenance Task Assigned',
            "You have been assigned to repair task #{$this->task->id} ({$report->damage_type}) at {$report->classroom->full_location}.",
            route('maintenance.tasks.show', $this->task->id),
            'info'
        );

        return MaintenanceActionResult::success("Task #{$this->task->id} successfully assigned to {$technician->name}.", [
            'task' => $this->task,
            'technician' => $technician,
        ]);
    }
}
