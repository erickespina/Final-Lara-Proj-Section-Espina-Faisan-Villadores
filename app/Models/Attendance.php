<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Attendance extends Model
{
    protected $fillable = [
        'event_id',
        'student_id',
        'student_name',
        'attendance_status',
        'attendance_date',
    ];
}
