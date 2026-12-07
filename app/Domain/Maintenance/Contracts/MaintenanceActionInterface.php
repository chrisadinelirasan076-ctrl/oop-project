<?php

namespace App\Domain\Maintenance\Contracts;

/**
 * ABSTRACTION: Defines the contract for any maintenance workflow action.
 * External services interact exclusively with this abstraction, hiding all
 * underlying implementation details of database operations, status updates,
 * and business rules.
 */
interface MaintenanceActionInterface
{
    /**
     * Executes the maintenance action and returns a structured result.
     */
    public function execute(): MaintenanceActionResult;

    /**
     * Returns a human-readable name of the action for UI and audit logs.
     */
    public function getActionName(): string;

    /**
     * Returns a descriptive summary of what this action accomplishes.
     */
    public function getDescription(): string;
}
