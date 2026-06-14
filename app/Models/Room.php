<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Room extends Model
{
    protected $fillable = ['room_number'];

    public function clearances()
    {
        return $this->hasMany(RoomClearance::class);
    }

    public function latestClearance()
    {
        return $this->hasOne(RoomClearance::class)->latestOfMany();
    }
}