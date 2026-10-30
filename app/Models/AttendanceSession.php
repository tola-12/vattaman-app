<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class AttendanceSession extends Model
{
    protected $fillable = [
        'attendance_record_id',
        'session_type',
        'check_in_time',
        'check_out_time',
        'late_minutes',
        'early_leave_minutes',
        'session_status',
    ];

    protected $casts = [
        'late_minutes' => 'integer',
        'early_leave_minutes' => 'integer',
    ];

    public function attendanceRecord(): BelongsTo
    {
        return $this->belongsTo(AttendanceRecord::class);
    }

    public function events(): HasMany
    {
        return $this->hasMany(AttendanceEvent::class);
    }
}
