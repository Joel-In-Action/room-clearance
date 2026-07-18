<?php

namespace App\Http\Controllers;

use App\Models\Room;

class DashboardController extends Controller
{
    public function dashboard_backup()
    {
        $rooms = Room::with('latestClearance')
            ->withCount('clearances')
            ->get()
            ->sortBy(fn($r) => (int) $r->room_number)
            ->values();
 
        // Group by floor block — first digit(s) of room number before the
        // last two digits. 101-116 -> "1", 201-221 -> "2", etc.
        $roomsByFloor = $rooms->groupBy(function ($room) {
            $number = (string) $room->room_number;
            $floor  = substr($number, 0, max(1, strlen($number) - 2));
            return "Floor {$floor}";
        })->sortBy(function ($group, $key) {
            return (int) filter_var($key, FILTER_SANITIZE_NUMBER_INT);
        });
        dd($stats);

 
        $stats = [
            'total'               => $rooms->count(),
            'vacant'              => $rooms->filter(fn($r) => ($r->latestClearance->status ?? 'vacant') === 'vacant')->count(),
            'inhouse'             => $rooms->filter(fn($r) => ($r->latestClearance->status ?? 'vacant') === 'inhouse')->count(),
            'departure'           => $rooms->filter(fn($r) => ($r->latestClearance->status ?? 'vacant') === 'departure')->count(),
            'undermaintenance'    => $rooms->filter(fn($r) => ($r->latestClearance->status ?? 'vacant') === 'undermaintenance')->count(),
            'awaiting_supervisor' => $rooms->filter(fn($r) => $r->display_state['key'] === 'waiting')->count(),
        ];
 
        $pendingCount = $stats['departure'];
 
        return view('dashboard.index', compact('roomsByFloor', 'stats', 'pendingCount'));
    }

    public function dashboard()
    {
        $rooms = Room::with('latestClearance')
            ->withCount('clearances')
            ->get()
            ->sortBy(fn($r) => (int) $r->room_number)
            ->values();
 
        // Group by floor block — first digit(s) of room number before the
        // last two digits. 101-116 -> "1", 201-221 -> "2", etc.
        $roomsByFloor = $rooms->groupBy(function ($room) {
            $number = (string) $room->room_number;
            $floor  = substr($number, 0, max(1, strlen($number) - 2));
            return "Floor {$floor}";
        })->sortBy(function ($group, $key) {
            return (int) filter_var($key, FILTER_SANITIZE_NUMBER_INT);
        });
 
        $stats = [
            'total'               => $rooms->count(),
            'vacant'              => $rooms->filter(fn($r) => ($r->latestClearance->status ?? 'vacant') === 'vacant')->count(),
            'inhouse'             => $rooms->filter(fn($r) => ($r->latestClearance->status ?? 'vacant') === 'inhouse')->count(),
            'departure'           => $rooms->filter(fn($r) => ($r->latestClearance->status ?? 'vacant') === 'departure')->count(),
            'awaiting_supervisor' => $rooms->filter(fn($r) => $r->display_state['key'] === 'waiting')->count(),
            'undermaintenance'    => $rooms->filter(fn($r) => ($r->latestClearance->status ?? 'vacant') === 'undermaintenance')->count(),
            'confirmed'           => $rooms->filter(fn($r) => ($r->latestClearance->status ?? 'vacant') === 'confirmed')->count(),
        ];
 
        $pendingCount = $stats['departure'];
 
        return view('dashboard.index', compact('roomsByFloor', 'stats', 'pendingCount'));

    }

    public function adminDashboard()
    {
       $rooms = Room::with('latestClearance')
            ->withCount('clearances')
            ->orderBy('room_number')
            ->get();

        // Group by "All Rooms" since there's no floor column
        $roomsByFloor = $rooms->groupBy(fn($r) => 'All Rooms');

        $stats = [
            'total'               => $rooms->count(),
            'vacant'              => $rooms->filter(fn($r) => ($r->latestClearance->status ?? 'vacant') === 'vacant')->count(),
            'inhouse'             => $rooms->filter(fn($r) => ($r->latestClearance->status ?? 'vacant') === 'inhouse')->count(),
            'departure'           => $rooms->filter(fn($r) => ($r->latestClearance->status ?? 'vacant') === 'departure')->count(),
            'awaiting_supervisor' => $rooms->filter(fn($r) => $r->display_state['key'] === 'waiting')->count(),
        ];

        $pendingCount = $stats['departure'];

        return view('dashboard.index', compact('roomsByFloor', 'stats', 'pendingCount'));
    }
}