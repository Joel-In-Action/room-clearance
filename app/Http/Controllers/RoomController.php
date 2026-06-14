<?php

namespace App\Http\Controllers;

use App\Models\Room;
use App\Models\RoomClearance;
use Illuminate\Http\Request;

class RoomController extends Controller
{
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

            'awaiting_supervisor' => RoomClearance::where(
                'supervisor_status',
                'pending'
            )->count(),
        ];

        return view('rooms', compact('rooms','stats'));
    }

    public function show(Room $room)
    {
        $room = Room::with('clearances.housekeepingUser', 'clearances.maintenanceUser', 'clearances.itUser', 'clearances.supervisorUser')
            ->findOrFail($room->id);
        return view('room-details', compact('room'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'room_number' => 'required|unique:rooms'
        ]);

        Room::create([
            'room_number' => $request->room_number,
        ]);

        return back()->with('success', 'Room created successfully');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Rooms $rooms)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Rooms $rooms)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Rooms $rooms)
    {
        //
    }
}
