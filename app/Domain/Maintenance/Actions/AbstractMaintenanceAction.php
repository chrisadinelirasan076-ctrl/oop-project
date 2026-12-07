<?php

namespace App\Domain\Maintenance\Actions;

use App\Domain\Maintenance\Contracts\MaintenanceActionInterface;
use App\Domain\Maintenance\Contracts\MaintenanceActionResult;
use App\Models\ActivityLog;
use App\Models\MaintenanceTask;
use App\Models\StatusHistory;
use App\Models\SystemNotification;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Throwable;


abstract class AbstractMaintenanceAction implements MaintenanceActionInterface
{
    protected MaintenanceTask $task;
    protected User $actor;
    protected array $parameters;
    protected Carbon $timestamp;

    public function __construct(MaintenanceTask $task, User $actor, array $parameters = [])
    {
        $this->task = $task;
        $this->actor = $actor;
        $this->parameters = $parameters;
        $this->timestamp = Carbon::now();
    }

    public function getTask(): MaintenanceTask
    {
        return $this->task;
    }

    public function getActor(): User
    {
        return $this->actor;
    }

    public function getParameters(): array
    {
        return $this->parameters;
    }

    /**
     * Common inherited helper for writing audit logs.
     */
    protected function logActivity(string $action, string $description): void
    {
        ActivityLog::create([
            'user_id' => $this->actor->id,
            'action' => $action,
            'subject_type' => MaintenanceTask::class,
            'subject_id' => $this->task->id,
            'description' => $description,
            'ip_address' => request()->ip() ?? '127.0.0.1',
            'user_agent' => request()->userAgent() ?? 'CLI/System',
        ]);
    }

    /**
     * Common inherited helper for logging status history.
     */
    protected function recordStatusHistory(string $oldStatus, string $newStatus, ?string $remarks = null): void
    {
        StatusHistory::create([
            'trackable_type' => MaintenanceTask::class,
            'trackable_id' => $this->task->id,
            'previous_status' => $oldStatus,
            'new_status' => $newStatus,
            'changed_by' => $this->actor->id,
            'remarks' => $remarks,
        ]);
    }

    /**
     * Common inherited helper for sending system notifications.
     */
    protected function notifyUser(User $recipient, string $title, string $message, ?string $link = null, string $type = 'info'): void
    {
        SystemNotification::create([
            'user_id' => $recipient->id,
            'title' => $title,
            'message' => $message,
            'type' => $type,
            'link' => $link,
            'is_read' => false,
        ]);
    }

    /**
     * Abstract method that must be overridden by every child class.
     * Demonstrates Abstraction and enables Polymorphism.
     */
    abstract protected function process(): MaintenanceActionResult;

    /**
     * Template Method Pattern:
     * Guarantees that every child action executes safely within a DB transaction
     * and handles unexpected errors cleanly.
     */
    public function execute(): MaintenanceActionResult
    {
        try {
            return DB::transaction(function () {
                $result = $this->process();

                if ($result->isSuccess()) {
                    $this->logActivity(
                        $this->getActionName(),
                        "Executed {$this->getActionName()} on Task #{$this->task->id}. {$result->getMessage()}"
                    );
                }

                return $result;
            });
        } catch (Throwable $e) {
            return MaintenanceActionResult::failure(
                "Error executing {$this->getActionName()}: {$e->getMessage()}",
                ['exception' => $e->getMessage()]
            );
        }
    }
}
