<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\Attributes\Fillable;

#[Fillable(['user_id', 'room_id', 'status_id', 'starts_at', 'payment_method'])]
class Booking extends Model
{
    public function user(): BelongsTo {
        return $this->belongsTo(User::class);
        }
        
        public function room(): BelongsTo {
        return $this->belongsTo(Room::class);
    }

    public function status(): BelongsTo {
        return $this->belongsTo(Status::class);
    }

    public function review(): HasOne {
        return $this->hasOne(Review::class);
    }
}
