<?php

namespace App\Domain\Priority;

use Carbon\Carbon;
use InvalidArgumentException;

/**
 * Domain class encapsulating priority evaluation rules.
 */
class PriorityEvaluator
{
    private string $priority;
    private bool $isSafetyHazard;
    private int $estimatedSlaHours;

    public function __construct(string $priority = 'medium', bool $isSafetyHazard = false)
    {
        $this->isSafetyHazard = $isSafetyHazard;
        $this->setPriority($priority);
    }

    public function setPriority(string $priority): self
    {
        $validPriorities = ['low', 'medium', 'high', 'critical'];
        $normalized = strtolower(trim($priority));

        if (!in_array($normalized, $validPriorities, true)) {
            throw new InvalidArgumentException("Invalid priority level '{$priority}'. Must be one of: ".implode(', ', $validPriorities));
        }

        // Automatic escalation if safety hazard is flagged
        if ($this->isSafetyHazard && $normalized !== 'critical') {
            $normalized = 'critical';
        }

        $this->priority = $normalized;
        $this->estimatedSlaHours = match ($this->priority) {
            'critical' => 4,
            'high' => 24,
            'medium' => 48,
            default => 72,
        };

        return $this;
    }

    public function getPriority(): string
    {
        return $this->priority;
    }

    public function isSafetyHazard(): bool
    {
        return $this->isSafetyHazard;
    }

    public function getSlaHours(): int
    {
        return $this->estimatedSlaHours;
    }

    public function calculateExpectedCompletionDate(?Carbon $startDate = null): Carbon
    {
        $base = $startDate ? $startDate->copy() : Carbon::now();
        return $base->addHours($this->estimatedSlaHours);
    }
}
