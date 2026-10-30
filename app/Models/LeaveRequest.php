<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class LeaveRequest extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'leave_type',
        'start_date',
        'end_date',
        'session_type',
        'reason',
        'status',
        'action_by_user_id',
        'action_reason',
        'action_at',
    ];

    protected function casts(): array
    {
        return [
            'start_date' => 'date',
            'end_date' => 'date',
            'action_at' => 'datetime',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function actionBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'action_by_user_id');
    }

    public function isPending(): bool
    {
        return $this->status === 'PENDING';
    }

    public function isApproved(): bool
    {
        return $this->status === 'APPROVED';
    }

    public function isRejected(): bool
    {
        return $this->status === 'REJECTED';
    }

    public function getLeaveTypeKhmerAttribute(): string
    {
        return match ($this->leave_type) {
            'SICK' => 'ច្បាប់ឈឺ (Sick Leave)',
            'ANNUAL' => 'ច្បាប់ប្រចាំឆ្នាំ (Annual Leave)',
            'PERSONAL' => 'ធុរៈផ្ទាល់ខ្លួន (Personal)',
            default => 'ផ្សេងៗ (Other)',
        };
    }

    public function getSessionTypeKhmerAttribute(): string
    {
        return match ($this->session_type) {
            'MORNING' => 'តែវេនព្រឹក (08:00 - 12:00)',
            'AFTERNOON' => 'តែវេនរសៀល (14:00 - 18:00)',
            default => 'ពេញមួយថ្ងៃ (Full Day)',
        };
    }
}
