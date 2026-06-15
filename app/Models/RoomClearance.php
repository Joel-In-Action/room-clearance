<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class RoomClearance extends Model
{
    protected $fillable = [
        'room_id',
        'status',
        'housekeeping_status', 'housekeeping_by', 'housekeeping_at',
        'maintenance_status',  'maintenance_by',  'maintenance_at',
        'it_status',           'it_by',           'it_at',
        'supervisor_status',   'supervisor_by',   'supervisor_at',
        'is_completed',
    ];

    protected $casts = [
        'housekeeping_at' => 'datetime',
        'maintenance_at'  => 'datetime',
        'it_at'           => 'datetime',
        'supervisor_at'   => 'datetime',
        'is_completed'    => 'boolean',
    ];


    public function housekeepingUser(): BelongsTo
    {
        return $this->belongsTo(User::class, 'housekeeping_by');
    }

    public function maintenanceUser(): BelongsTo
    {
        return $this->belongsTo(User::class, 'maintenance_by');
    }

    public function itUser(): BelongsTo
    {
        return $this->belongsTo(User::class, 'it_by');
    }

    public function supervisorUser(): BelongsTo
    {
        return $this->belongsTo(User::class, 'supervisor_by');
    }



     public function room()
    {
        return $this->belongsTo(Room::class);
    }

    public function housekeepingBy()
    {
        return $this->belongsTo(User::class, 'housekeeping_by');
    }

    public function maintenanceBy()
    {
        return $this->belongsTo(User::class, 'maintenance_by');
    }

    public function itBy()
    {
        return $this->belongsTo(User::class, 'it_by');
    }

    public function supervisorBy()
    {
        return $this->belongsTo(User::class, 'supervisor_by');
    }

}