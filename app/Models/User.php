<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'role_id',
        'department_id',
        'employment_type',
        'employee_code',
        'name',
        'email',
        'phone_number',
        'password',
        'is_active',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'password' => 'hashed',
            'is_active' => 'boolean',
        ];
    }

    public function role(): BelongsTo
    {
        return $this->belongsTo(Role::class);
    }

    public function department(): BelongsTo
    {
        return $this->belongsTo(Department::class);
    }

    public function scheduleAssignments(): HasMany
    {
        return $this->hasMany(UserScheduleAssignment::class);
    }

    public function attendanceRecords(): HasMany
    {
        return $this->hasMany(AttendanceRecord::class);
    }

    public function leaveRequests(): HasMany
    {
        return $this->hasMany(LeaveRequest::class);
    }

    public function tasks(): HasMany
    {
        return $this->hasMany(Task::class);
    }

    // Helper functions សម្រាប់ពិនិត្យ Role ងាយស្រួលក្នុង Blade និង Policy
    public function isSystemAdmin(): bool
    {
        return $this->role?->name === 'system_admin';
    }

    public function isHrAdmin(): bool
    {
        return $this->role?->name === 'hr_admin';
    }

    public function isStaff(): bool
    {
        return $this->role?->name === 'staff';
    }

    public function isFullTime(): bool
    {
        return $this->employment_type === 'FULL_TIME';
    }

    public function isPartTime(): bool
    {
        return $this->employment_type === 'PART_TIME';
    }

    public function isIntern(): bool
    {
        return $this->employment_type === 'INTERN';
    }

    public function getEmploymentTypeKhmerAttribute(): string
    {
        return match ($this->employment_type) {
            'FULL_TIME' => 'ពេញម៉ោង',
            'PART_TIME' => 'ក្រៅម៉ោង',
            'INTERN' => 'កម្មសិក្សា',
            default => 'ពេញម៉ោង',
        };
    }
}
