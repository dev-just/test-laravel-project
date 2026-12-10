<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Attributes\Fillable;
#[Fillable(['name'])]

class Status extends Model
{
    public function booking(): HasMany {
        return $this->hasMany(Booking::class);
    }
}
