<?php

namespace App\Services;

use App\Domain\Maintenance\Contracts\MaintenanceActionInterface;
use App\Domain\Maintenance\Contracts\MaintenanceActionResult;

/**
 * Service demonstrating POLYMORPHISM.
 *
 * Notice how executeAction() accepts the MaintenanceActionInterface type.
 * The service does not know (and does not need to know) whether the incoming object
 * is an AssignMaintenanceAction, UpdateRepairStatusAction, CompleteRepairAction,
 * or VerifyRepairAction.
 *
 * At runtime, PHP executes the exact overridden implementation corresponding to the
 * actual concrete object passed in! This is the essence of Polymorphism.
 */
class MaintenanceService
{
    /**
     * Executes any maintenance action polymorphically.
     *
     * @param MaintenanceActionInterface $action Any object implementing the contract
     * @return MaintenanceActionResult The uniform execution result
     */
    public function executeAction(MaintenanceActionInterface $action): MaintenanceActionResult
    {
        // Polymorphic call: The specific execute() behavior of the concrete child class runs here!
        return $action->execute();
    }
}
