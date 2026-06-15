<?php

namespace App\Http\Controllers;

use App\Models\Room;

class DashboardController extends Controller
{
    public function dashboard()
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