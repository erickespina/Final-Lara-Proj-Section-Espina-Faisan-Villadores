<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Attendance extends Model
{
    public const STATUSES = ['Present', 'Late', 'Absent'];

    public const ROLES = ['student', 'teacher'];

    public const TIME_FIELDS = [
        'morning_time_in' => 'Morning time in',
        'lunch_time_out' => 'Lunch time out',
        'afternoon_time_in' => 'Afternoon time in',
        'afternoon_time_out' => 'Afternoon time out',
    ];

    protected $fillable = [
        'event_id', 'member_id', 'recorded_by', 'role', 'attendance_status', 'attendance_date',
        'morning_time_in', 'lunch_time_out', 'afternoon_time_in', 'afternoon_time_out',
    ];

    protected function casts(): array
    {
        return ['attendance_date' => 'date:Y-m-d'];
    }

    public function event(): BelongsTo
    {
        return $this->belongsTo(Event::class);
    }

    public function member(): BelongsTo
    {
        return $this->belongsTo(Member::class);
    }

    public function recorder(): BelongsTo
    {
        return $this->belongsTo(User::class, 'recorded_by');
    }
}