<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class WorkScheduleSession extends Model
{
    protected $fillable = [
        'work_schedule_id',
        'session_type',
        'start_time',
        'end_time',
        'scan_start_time',
        'scan_end_time',
    ];

    public function schedule(): BelongsTo
    {
        return $this->belongsTo(WorkSchedule::class, 'work_schedule_id');
    }
}
