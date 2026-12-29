<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Booking extends Model
{
    use HasFactory;

    public const STATUSES = ['upcoming', 'ongoing', 'completed', 'cancelled'];

    protected $fillable = [
        'user_id', 'event_name', 'description', 'venue', 'event_date',
        'start_time', 'end_time', 'max_participants', 'status',
    ];

    protected function casts(): array
    {
        return ['event_date' => 'date', 'max_participants' => 'integer'];
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function requests(): HasMany
    {
        return $this->hasMany(BookingRequest::class, 'booking_id');
    }

    public function requiredResources(): HasMany
    {
        return $this->hasMany(RequiredResource::class);
    }
}
