<?php

namespace App\Http\Controllers;

use App\Models\Room;
use App\Models\RoomClearance;
use Illuminate\Http\Request;

class RoomController extends Controller
{
    public function store(Request $request) {
        $request->validate(['room_number' => 'required|string']);
        Room::create(['room_number' => $request->room_number]);
        return back()->with('success', 'Room added successfully.');
    }

    public function updateComment(Request $request, Room $room)
    {
        $request->validate(['comment' => 'nullable|string|max:2000']);

        $room->update(['comment' => $request->comment]);

        return back()->with('success', "Comment updated for room {$room->room_number}.");
    }

    public function comment(Request $request)
    {
        $rooms = Room::with('latestClearance')
            ->withCount('clearances')
            ->orderBy('room_number')
            ->get();

        return view('comments', compact('rooms'));
    }

    public function rooms()
    {
        $rooms = Room::with('latestClearance')
            ->withCount('clearances')
            ->orderBy('room_number')
            ->get();

        $stats = [
            'total' => $rooms->count(),

            'vacant' => RoomClearance::where('status','vacant')->count(),

            'inhouse' => RoomClearance::where('status','inhouse')->count(),

            'departure' => RoomClearance::where('status','departure')->count(),

            'undermaintenance' => RoomClearance::where('status','undermaintenance')->count(),

            'awaiting_supervisor' => RoomClearance::where(
                'supervisor_status',
                'pending'
            )->count(),
        ];

        return view('rooms', compact('rooms','stats'));
    }

    public function show($room)
    {
        $room = Room::with('clearances.housekeepingUser', 'clearances.maintenanceUser', 'clearances.itUser', 'clearances.supervisorUser')
            ->findOrFail($room);
        return view('show', compact('room'));
    }


    // ── Reception: manage/add rooms ──────────────────────────────

    public function manage()
    {
        $rooms = Room::with('latestClearance')->orderBy('room_number')->get();
        return view('rooms.manage', compact('rooms'));
    }

    // ── Reception: set room status ───────────────────────────────
    public function setStatus(Request $request, Room $room)
    {
        $request->validate(['status' => 'required|in:vacant,departure,inhouse,undermaintenance,arrival']);

        $status = $request->status;
        $active = $room->activeClearance;

        if (in_array($status, ['departure', 'vacant', 'undermaintenance', 'arrival'])) {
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

    // ── Department clearances ────────────────────────────────────

    public function clear(Request $request, Room $room, string $department)
    {
        // Validate department segment from URL
        if (! in_array($department, ['housekeeping', 'maintenance', 'it', 'manager'])) {
            abort(404);
        }

        // Role must match the department being cleared
        // if (auth()->user()->role !== $department) {
        //     return back()->with('error', 'You are not authorised to clear this department.');
        // }

        $clearance = $room->latestClearance ?? $room->activeClearance;

        // Room must be in departure state
        // if (! $clearance || $clearance->status !== 'departure') {
        //     return back()->with('error', "Room {$room->room_number} is not in departure state.");
        // }
        if (! $clearance || ! in_array($clearance->status, ['departure', 'vacant', 'undermaintenance', 'arrival'])) {
            return back()->with('error', "Room {$room->room_number} is not in a clearable state.");
        }

        // Already cleared — nothing to do
        if ($clearance->{"{$department}_status"} === 'cleared') {
            return back()->with('error', "Room {$room->room_number} already cleared by {$department}.");
        }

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
        $clearance = $room->latestClearance ?? $room->activeClearance;

        // if (! $clearance || $clearance->status !== 'departure') {
        //     return back()->with('error', "Room {$room->room_number} is not in departure state.");
        // }
        if (! $clearance || ! in_array($clearance->status, ['departure', 'vacant', 'undermaintenance', 'arrival'])) {
            return back()->with('error', "Room {$room->room_number} is not in a clearable state.");
        }

        $pending = [];
        if ($clearance->housekeeping_status !== 'cleared') $pending[] = 'Housekeeping';
        if ($clearance->maintenance_status  !== 'cleared') $pending[] = 'Maintenance';
        if ($clearance->it_status           !== 'cleared') $pending[] = 'IT';

        if (! empty($pending)) {
            return back()->with('error', 'Still pending: ' . implode(', ', $pending) . '.');
        }

        $clearance->update([
            'supervisor_status' => 'confirmed',
            'supervisor_by'     => auth()->id(),
            'supervisor_at'     => now(),
            'status'            => 'confirmed',
            // Not marking is_completed here — the cycle only fully closes
            // once reception releases the room back to vacant.
        ]);

        return back()->with('success', "Room {$room->room_number} confirmed. Awaiting reception to release as vacant.");
    }

    // ── Supervisor: confirmations page ───────────────────────────

   public function confirmations()
    {
        $rooms = Room::with('latestClearance')
            ->get()
            ->filter(fn($r) => in_array($r->display_state['key'], ['departure', 'waiting']))
            ->sortByDesc(fn($r) => $r->display_state['key'] === 'waiting')
            ->sortBy('room_number')
            ->values();

        $pendingCount = $rooms->count();

        return view('confirmations', compact('rooms', 'pendingCount'));
    }

    // ── All roles: clearance history ─────────────────────────────

    // public function history()
    // {
    //     $clearances = RoomClearance::with(['room', 'housekeepingUser', 'maintenanceUser', 'itUser', 'supervisorUser'])
    //         ->where('is_completed', true)
    //         ->orderByDesc('updated_at')
    //         ->paginate(25);

    //     return view('history', compact('clearances'));
    // }

    public function history()
    {
         // Fetch rooms with latest clearance info and clearances count
        $rooms = Room::with('latestClearance')
            ->withCount('clearances')
            ->orderBy('room_number')
            ->get();

        $stats = [
            'total'               => $rooms->count(),
            'vacant'              => $rooms->filter(fn($r) => ($r->latestClearance->status ?? 'vacant') === 'vacant')->count(),
            'inhouse'             => $rooms->filter(fn($r) => ($r->latestClearance->status ?? 'vacant') === 'inhouse')->count(),
            'departure'           => $rooms->filter(fn($r) => ($r->latestClearance->status ?? 'vacant') === 'departure')->count(),
            'undermaintenance'    => $rooms->filter(fn($r) => ($r->latestClearance->status ?? 'vacant') === 'undermaintenance')->count(),
            'awaiting_supervisor' => $rooms->filter(fn($r) => $r->display_state['key'] === 'waiting')->count(),
        ];

        $clearances = RoomClearance::with([
            'room',
            'housekeepingBy',
            'maintenanceBy',
            'itBy',
            'supervisorBy'
        ])
        ->latest()
        ->paginate(20);

        return view('history', compact('stats', 'clearances'));
    }
}
