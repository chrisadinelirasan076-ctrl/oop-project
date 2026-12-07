<?php

namespace App\Models;

use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Carbon;

/**
 * @property int $id
 * @property string $name
 * @property string $email
 * @property string $role
 * @property string|null $phone
 * @property string|null $department
 * @property string|null $avatar_path
 * @property bool $is_active
 * @property Carbon|null $email_verified_at
 * @property string $password
 * @property string|null $remember_token
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 */
class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    public const ROLE_STUDENT_TEACHER = 'student_teacher';
    public const ROLE_MAINTENANCE = 'maintenance';
    public const ROLE_SCHOOL_ADMIN = 'school_admin';
    public const ROLE_SYSTEM_ADMIN = 'system_admin';

    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
        'phone',
        'department',
        'avatar_path',
        'is_active',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'is_active' => 'boolean',
        ];
    }

    public function isStudentTeacher(): bool
    {
        return $this->role === self::ROLE_STUDENT_TEACHER;
    }

    public function isMaintenance(): bool
    {
        return $this->role === self::ROLE_MAINTENANCE;
    }

    public function isSchoolAdmin(): bool
    {
        return $this->role === self::ROLE_SCHOOL_ADMIN;
    }

    public function isSystemAdmin(): bool
    {
        return $this->role === self::ROLE_SYSTEM_ADMIN;
    }

    public function hasRole(string|array $roles): bool
    {
        if (is_array($roles)) {
            return in_array($this->role, $roles, true);
        }

        return $this->role === $roles;
    }

    public function canManageFacilities(): bool
    {
        return in_array($this->role, [self::ROLE_SCHOOL_ADMIN, self::ROLE_SYSTEM_ADMIN], true);
    }

    public function damageReports(): HasMany
    {
        return $this->hasMany(DamageReport::class, 'user_id');
    }

    public function assignedTasks(): HasMany
    {
        return $this->hasMany(MaintenanceTask::class, 'assigned_to');
    }

    public function createdTasks(): HasMany
    {
        return $this->hasMany(MaintenanceTask::class, 'assigned_by');
    }

    public function repairRecords(): HasMany
    {
        return $this->hasMany(RepairRecord::class, 'technician_id');
    }

    public function notifications(): HasMany
    {
        return $this->hasMany(SystemNotification::class, 'user_id');
    }

    public function unreadNotifications(): HasMany
    {
        return $this->hasMany(SystemNotification::class, 'user_id')->where('is_read', false);
    }

    public function activityLogs(): HasMany
    {
        return $this->hasMany(ActivityLog::class, 'user_id');
    }
}
