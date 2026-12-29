<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class RequiredResource extends Model
{
    protected $fillable = [
        'booking_id', 'resource_name', 'quantity', 'remarks', 'status',
        'reviewed_by', 'review_remarks', 'reviewed_at',
    ];

    protected function casts(): array
    {
        return ['quantity' => 'integer', 'reviewed_at' => 'datetime'];
    }

    public function booking(): BelongsTo
    {
        return $this->belongsTo(Booking::class);
    }

    public function reviewer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'reviewed_by');
    }
}
