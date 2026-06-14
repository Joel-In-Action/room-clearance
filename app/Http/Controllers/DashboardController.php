<?php

namespace App\Http\Controllers;

use App\Models\Room;

class DashboardController extends Controller
{
    public function dashboard()
    {
        // User Dashboard
        $rooms = Room::with('activeClearance')
            ->orderBy('room_number')
            ->get();

        $roomsByFloor = $rooms->groupBy('floor');

        $stats = [
            'total'               => $rooms->count(),
            'vacant'              => $rooms->where('status', 'vacant')->count(),
            'inhouse'             => $rooms->where('status', 'inhouse')->count(),
            'departure'           => $rooms->where('status', 'departure')->count(),
            'awaiting_supervisor' => $rooms->filter(fn($r) => $r->display_state['key'] === 'waiting')->count(),
        ];

        $pendingCount = $stats['departure'];

        return view('dashboard.index', compact('roomsByFloor', 'stats', 'pendingCount'));
    }

    public function adminDashboard()
    {
        // Admin Dashboard
        $rooms = Room::with('activeClearance')
            ->orderBy('room_number')
            ->get();

        $roomsByFloor = $rooms->groupBy('floor');

        $stats = [
            'total'               => $rooms->count(),
            'vacant'              => $rooms->where('status', 'vacant')->count(),
            'inhouse'             => $rooms->where('status', 'inhouse')->count(),
            'departure'           => $rooms->where('status', 'departure')->count(),
            'awaiting_supervisor' => $rooms->filter(fn($r) => $r->display_state['key'] === 'waiting')->count(),
        ];

        $pendingCount = $stats['departure'];

        return view('dashboard.adminDashboard', compact('roomsByFloor', 'stats', 'pendingCount', 'rooms'));
    }
}