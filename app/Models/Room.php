<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Room extends Model
{
    protected $fillable = ['room_number'];

    // ── Relationships ────────────────────────────────────────────

    public function clearances(): HasMany
    {
        return $this->hasMany(RoomClearance::class);
    }

    // The active (latest incomplete) clearance record
    public function activeClearance(): HasOne
    {
        return $this->hasOne(RoomClearance::class)
            ->where('is_completed', false)
            ->latestOfMany();
    }

    // ── Derived status from active clearance ─────────────────────

    public function getStatusAttribute(): string
    {
        $c = $this->activeClearance;
        return $c ? $c->status : 'vacant';
    }

    // ── Display state ────────────────────────────────────────────

    public function getDisplayStateAttribute(): array
    {
        $status = $this->status;
        $c      = $this->activeClearance;

        if ($status === 'vacant') {
            return ['key' => 'vacant',  'label' => 'Vacant'];
        }

        if ($status === 'inhouse') {
            return ['key' => 'inhouse', 'label' => 'In House'];
        }

        // departure
        if (! $c) {
            return ['key' => 'departure', 'label' => 'Pending'];
        }

        $allChecked = $c->housekeeping_status === 'cleared'
            && $c->maintenance_status  === 'cleared'
            && $c->it_status           === 'cleared';

        if ($allChecked && $c->supervisor_status === 'confirmed') {
            return ['key' => 'ready',   'label' => 'Ready'];
        }

        if ($allChecked) {
            return ['key' => 'waiting', 'label' => 'Awaiting Supervisor'];
        }

        return ['key' => 'departure', 'label' => 'Pending'];
    }
}