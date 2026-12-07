<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class RepairRecord extends Model
{
    use HasFactory;

    public const VERIFICATION_PENDING = 'pending_verification';
    public const VERIFICATION_VERIFIED = 'verified';
    public const VERIFICATION_REVISION = 'revision_requested';

    protected $fillable = [
        'maintenance_task_id',
        'technician_id',
        'inspection_findings',
        'repair_actions',
        'before_photo_path',
        'after_photo_path',
        'completion_notes',
        'total_material_cost',
        'total_labor_cost',
        'total_cost',
        'completed_at',
        'verified_by',
        'verified_at',
        'verification_status',
        'verification_notes',
    ];

    protected function casts(): array
    {
        return [
            'total_material_cost' => 'decimal:2',
            'total_labor_cost' => 'decimal:2',
            'total_cost' => 'decimal:2',
            'completed_at' => 'datetime',
            'verified_at' => 'datetime',
        ];
    }

    public function maintenanceTask(): BelongsTo
    {
        return $this->belongsTo(MaintenanceTask::class);
    }

    public function technician(): BelongsTo
    {
        return $this->belongsTo(User::class, 'technician_id');
    }

    public function verifier(): BelongsTo
    {
        return $this->belongsTo(User::class, 'verified_by');
    }

    public function materials(): HasMany
    {
        return $this->hasMany(RepairMaterial::class);
    }
}
