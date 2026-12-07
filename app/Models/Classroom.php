<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Classroom extends Model
{
    use HasFactory;

    protected $fillable = [
        'building_id',
        'room_number',
        'name',
        'floor_level',
        'capacity',
        'status',
        'notes',
    ];

    protected function casts(): array
    {
        return [
            'floor_level' => 'integer',
            'capacity' => 'integer',
        ];
    }

    public function building(): BelongsTo
    {
        return $this->belongsTo(Building::class);
    }

    public function facilities(): HasMany
    {
        return $this->hasMany(Facility::class);
    }

    public function damageReports(): HasMany
    {
        return $this->hasMany(DamageReport::class);
    }

    public function getFullLocationAttribute(): string
    {
        $buildingName = $this->building ? $this->building->name : 'Unknown Building';
        $namePart = $this->name ? " ({$this->name})" : '';
        return "{$buildingName} - Room {$this->room_number}{$namePart}";
    }
}
