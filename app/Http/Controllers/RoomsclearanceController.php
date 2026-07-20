<?php

namespace App\Http\Controllers;

use App\Models\Room;
use App\Models\RoomClearance;
use Illuminate\Http\Request;

class RoomController extends Controller
{
    // ── Reception: manage/add rooms ──────────────────────────────

    public function manage()
    {
        $rooms = Room::with('activeClearance')->orderBy('room_number')->get();
        return view('rooms.manage', compact('rooms'));
    }

    // ── Reception: set room status ───────────────────────────────
    public function setStatus(Request $request, Room $room)
{
    $request->validate(['status' => 'required|in:vacant,departure,inhouse,undermaintenance']);

    $status = $request->status;
    $active = $room->activeClearance;

    if (in_array($status, ['departure', 'vacant', 'undermaintenance'])) {
        // Close any open clearance first
        if ($active) {
            $active->update(['is_completed' => true]);
        }
        // Open a fresh clearance record — requires housekeeping/maintenance/IT/supervisor checks
        RoomClearance::create([
            'room_id' => $room->id,
            'status'  => $status,
        ]);
    } elseif ($active) {
        // Switching to inhouse: update status on active record
        $active->update(['status' => $status]);
    } else {
        // No active clearance — create one for inhouse
        RoomClearance::create([
            'room_id' => $room->id,
            'status'  => 'inhouse',
        ]);
    }

    return back()->with('success', "Room {$room->room_number} set to " . ucfirst($status) . '.');
}

    public function setStatus_backup(Request $request, Room $room)
    {
        $request->validate(['status' => 'required|in:vacant,departure,inhouse,undermaintenance']);

        $status = $request->status;
        $active = $room->activeClearance;

        if ($status === 'departure') {
            // Close any open clearance first
            if ($active) {
                $active->update(['is_completed' => true]);
            }
            // Open a fresh clearance record
            RoomClearance::create([
                'room_id' => $room->id,
                'status'  => 'departure',
            ]);
        } elseif ($active) {
            // Switching to vacant or inhouse: update status on active record
            // or complete it if going vacant
            if ($status === 'vacant') {
                $active->update(['status' => 'vacant', 'is_completed' => true]);
            } else {
                $active->update(['status' => $status]);
            }
        } else {
            // No active clearance (room was vacant) — create one for inhouse
            if ($status === 'inhouse') {
                RoomClearance::create([
                    'room_id' => $room->id,
                    'status'  => 'inhouse',
                ]);
            }
            // vacant → vacant: nothing to do
        }

        return back()->with('success', "Room {$room->room_number} set to " . ucfirst($status) . '.');
    }

    // ── Department clearances ────────────────────────────────────

    public function clear(Request $request, Room $room, string $department)
    {
        abort_unless(in_array($department, ['housekeeping', 'maintenance', 'it']), 404);
        abort_unless(auth()->user()->hasRole($department), 403);

        $clearance = $room->activeClearance;
        abort_if(
            ! $clearance || ! in_array($clearance->status, ['departure', 'vacant', 'undermaintenance']),
            422,
            'Room is not in a clearable state.'
        );

        $clearance->update([
            "{$department}_status" => 'cleared',
            "{$department}_by"     => auth()->id(),
            "{$department}_at"     => now(),
        ]);

        return back()->with('success', ucfirst($department) . " cleared room {$room->room_number}.");
    }

    // ── Supervisor: confirm ──────────────────────────────────────

    public function confirm(Room $room)
    {
        $clearance = $room->activeClearance;
        abort_if(
            ! $clearance || ! in_array($clearance->status, ['departure', 'vacant', 'undermaintenance']),
            422,
            'Room is not in a clearable state.'
        );

        $allChecked = $clearance->housekeeping_status === 'cleared'
            && $clearance->maintenance_status === 'cleared'
            && $clearance->it_status          === 'cleared';

        abort_unless($allChecked, 422, 'All departments must clear the room first.');

        $clearance->update([
            'supervisor_status' => 'confirmed',
            'supervisor_by'     => auth()->id(),
            'supervisor_at'     => now(),
            'status'            => 'confirmed',
            'is_completed'      => true,
        ]);

        return back()->with('success', "Room {$room->room_number} confirmed and marked Ready.");
    }

    // ── Supervisor: confirmations page ───────────────────────────

    // public function confirmations()
    // {
    //     $rooms = Room::with('activeClearance')
    //         ->get()
    //         ->filter(fn($r) => in_array($r->display_state['key'], ['departure', 'waiting']))
    //         ->sortBy('room_number')
    //         ->values();

    //     return view('rooms.confirmations', compact('rooms'));
    // }

    public function confirmations()
    {
        $rooms = Room::with('activeClearance')
            ->get()
            ->filter(fn($r) => in_array($r->display_state['key'], ['departure', 'vacant', 'undermaintenance', 'waiting']))
            ->sortBy('room_number')
            ->values();

        return view('rooms.confirmations', compact('rooms'));
    }

    // ── All roles: clearance history ─────────────────────────────

    public function history()
    {
        $clearances = RoomClearance::with(['room', 'housekeepingUser', 'maintenanceUser', 'itUser', 'supervisorUser'])
            ->where('is_completed', true)
            ->orderByDesc('updated_at')
            ->paginate(25);

        return view('rooms.history', compact('clearances'));
    }
}