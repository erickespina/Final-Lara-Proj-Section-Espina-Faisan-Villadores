<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

// TEMPORARY: Member 1 owns this model. Keep their version when merging.
class Member extends Model
{
    protected $fillable = [
        'student_id', 'first_name', 'last_name', 'course', 'year_level',
        'contact_number', 'email', 'status',
    ];

    public function attendances(): HasMany
    {
        return $this->hasMany(Attendance::class);
    }
}