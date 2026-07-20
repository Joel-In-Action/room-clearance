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

    // Used by: Room::with('activeClearance') or Room::with('latestClearance')
    public function activeClearance(): HasOne
    {
        return $this->hasOne(RoomClearance::class)
            ->where('is_completed', false)
            ->latestOfMany();
    }

    public function latestClearance(): HasOne
    {
        return $this->hasOne(RoomClearance::class)
            ->where('is_completed', false)
            ->latestOfMany();
    }

    // ── Derived status ───────────────────────────────────────────
    // Works whether you eager-loaded activeClearance or latestClearance

    public function getStatusAttribute(): string
    {
        $c = $this->relationLoaded('latestClearance')
            ? $this->latestClearance
            : $this->activeClearance;

        return $c ? $c->status : 'vacant';
    }

    // ── Display state ────────────────────────────────────────────
    public function getDisplayStateAttribute(): array
{
    $c = $this->relationLoaded('latestClearance')
        ? $this->latestClearance
        : $this->activeClearance;

    $status = $c ? $c->status : 'vacant';

    if ($status === 'inhouse') {
        return ['key' => 'inhouse', 'label' => 'In House'];
    }

    if ($status === 'confirmed') {
        return ['key' => 'ready', 'label' => 'Confirmed — Ready'];
    }

    // departure, vacant, undermaintenance all share the same clearance workflow
    if (in_array($status, ['departure', 'vacant', 'undermaintenance'])) {

        $originLabel = match($status) {
            'vacant'           => 'Vacant',
            'undermaintenance' => 'Under Maintenance',
            default            => 'Departure',
        };

        if (! $c) {
            return ['key' => $this->status, 'label' => $originLabel . ' — Pending'];
        }

        $allChecked = $c->housekeeping_status === 'cleared'
            && $c->maintenance_status === 'cleared'
            && $c->it_status          === 'cleared';

        if ($allChecked && $c->supervisor_status === 'confirmed') {
            return ['key' => 'ready', 'label' => 'Ready'];
        }

        if ($allChecked) {
            return ['key' => 'waiting', 'label' => $originLabel . ' — Awaiting Supervisor'];
        }

        return ['key' => $status, 'label' => $originLabel . ' — Pending'];
    }

    return ['key' => 'vacant', 'label' => 'Vacant'];
}

    public function getDisplayStateAttribute_backup(): array
    {
        $c = $this->relationLoaded('latestClearance')
            ? $this->latestClearance
            : $this->activeClearance;
 
        $status = $c ? $c->status : 'vacant';
 
        if ($status === 'vacant') {
            return ['key' => 'vacant',  'label' => 'Vacant'];
        }
 
        if ($status === 'inhouse') {
            return ['key' => 'inhouse', 'label' => 'In House'];
        }
 
        if ($status === 'confirmed') {
            return ['key' => 'ready', 'label' => 'Confirmed — Ready'];
        }

        if ($status === 'undermaintenance') {
            return ['key' => 'undermaintenance', 'label' => 'Under Maintenance'];
        }
 
        // departure
        if (! $c) {
            return ['key' => 'departure', 'label' => 'Pending'];
        }
 
        $allChecked = $c->housekeeping_status === 'cleared'
            && $c->maintenance_status === 'cleared'
            && $c->it_status          === 'cleared';
 
        if ($allChecked && $c->supervisor_status === 'confirmed') {
            return ['key' => 'ready',   'label' => 'Ready'];
        }
 
        if ($allChecked) {
            return ['key' => 'waiting', 'label' => 'Awaiting Supervisor'];
        }
 
        return ['key' => 'departure', 'label' => 'Pending'];
    }

}