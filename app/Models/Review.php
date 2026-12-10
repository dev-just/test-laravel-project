<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
#[Fillable(['booking_id', 'body'])]

class Review extends Model
{
    public function booking(): BelongsTo {
        return $this->belongsTo(Booking::class);
    }
}
