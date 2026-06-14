<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Room extends Model
{
    protected $fillable = ['room_number', 'floor', 'status', 'current_clearance_id'];

    public function currentClearance(): BelongsTo
    {
        return $this->belongsTo(RoomClearance::class, 'current_clearance_id');
    }

    public function clearances(): HasMany
    {
        return $this->hasMany(RoomClearance::class);
    }

    public function getDisplayStateAttribute(): array
    {
        if ($this->status === 'vacant') {
            return ['key' => 'vacant',  'label' => 'Vacant'];
        }

        if ($this->status === 'inhouse') {
            return ['key' => 'inhouse', 'label' => 'In House'];
        }

        // departure
        $c = $this->currentClearance;

        if (! $c) {
            return ['key' => 'departure', 'label' => 'Pending'];
        }

        $allChecked = $c->housekeeping_status === 'cleared'
            && $c->maintenance_status  === 'cleared'
            && $c->it_status           === 'cleared';

        if ($allChecked && $c->supervisor_status === 'confirmed') {
            return ['key' => 'ready',    'label' => 'Ready'];
        }

        if ($allChecked) {
            return ['key' => 'waiting',  'label' => 'Awaiting Supervisor'];
        }

        return ['key' => 'departure', 'label' => 'Pending'];
    }
}