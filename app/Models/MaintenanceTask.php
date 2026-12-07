<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\Relations\MorphMany;

class MaintenanceTask extends Model
{
    use HasFactory;

    public const STATUS_ASSIGNED = 'assigned';
    public const STATUS_IN_PROGRESS = 'in_progress';
    public const STATUS_ON_HOLD = 'on_hold';
    public const STATUS_COMPLETED = 'completed';
    public const STATUS_VERIFIED = 'verified';

    protected $fillable = [
        'damage_report_id',
        'assigned_to',
        'assigned_by',
        'assigned_at',
        'expected_completion_date',
        'started_at',
        'completed_at',
        'status',
        'hold_reason',
        'instructions',
    ];

    protected function casts(): array
    {
        return [
            'assigned_at' => 'datetime',
            'expected_completion_date' => 'date',
            'started_at' => 'datetime',
            'completed_at' => 'datetime',
        ];
    }

    public function damageReport(): BelongsTo
    {
        return $this->belongsTo(DamageReport::class);
    }

    public function assignedTechnician(): BelongsTo
    {
        return $this->belongsTo(User::class, 'assigned_to');
    }

    public function assignedAdmin(): BelongsTo
    {
        return $this->belongsTo(User::class, 'assigned_by');
    }

    public function repairRecord(): HasOne
    {
        return $this->hasOne(RepairRecord::class);
    }

    public function statusHistories(): MorphMany
    {
        return $this->morphMany(StatusHistory::class, 'trackable')->latest();
    }

    public function getStatusBadgeClass(): string
    {
        return match ($this->status) {
            self::STATUS_VERIFIED => 'success',
            self::STATUS_COMPLETED => 'teal text-white',
            self::STATUS_IN_PROGRESS => 'info text-dark',
            self::STATUS_ON_HOLD => 'warning text-dark',
            default => 'primary',
        };
    }
}
