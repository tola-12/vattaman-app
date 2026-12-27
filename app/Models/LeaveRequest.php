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

    protected $casts = [
        'start_date' => 'date',
        'end_date' => 'date',
        'action_at' => 'datetime',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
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

    public function getLeaveTypeLabelAttribute(): string
    {
        return match ($this->leave_type) {
            'SICK' => 'ច្បាប់ឈឺ (Sick Leave)',
            'ANNUAL' => 'ច្បាប់ប្រចាំឆ្នាំ (Annual Leave)',
            'PERSONAL' => 'ធុរៈផ្ទាល់ខ្លួន (Personal Leave)',
            'OTHER' => 'ច្បាប់ផ្សេងៗ',
            default => (string) $this->leave_type,
        };
    }

    public function getLeaveTypeKhmerAttribute(): string
    {
        return $this->leave_type_label;
    }

    public function getSessionTypeLabelAttribute(): string
    {
        return match ($this->session_type) {
            'FULL_DAY' => 'ពេញមួយថ្ងៃ (Full Day)',
            'MORNING' => 'ពេលព្រឹក (Morning Half-Day)',
            'AFTERNOON' => 'ពេលរសៀល (Afternoon Half-Day)',
            default => (string) ($this->session_type ?? 'ពេញមួយថ្ងៃ'),
        };
    }

    public function getSessionTypeKhmerAttribute(): string
    {
        return $this->session_type_label;
    }
}
