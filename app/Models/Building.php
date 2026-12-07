<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasManyThrough;

class Building extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'code',
        'description',
        'number_of_floors',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'number_of_floors' => 'integer',
            'is_active' => 'boolean',
        ];
    }

    public function classrooms(): HasMany
    {
        return $this->hasMany(Classroom::class);
    }

    public function facilities(): HasManyThrough
    {
        return $this->hasManyThrough(Facility::class, Classroom::class);
    }

    public function damageReports(): HasManyThrough
    {
        return $this->hasManyThrough(DamageReport::class, Classroom::class);
    }
}
