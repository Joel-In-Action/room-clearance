@extends('layouts.app')

@section('title', 'Confirmations')

{{-- ── Sidebar nav (supervisor only page) ── --}}
@section('sideopt')
<a href="{{ route('dashboard') }}" class="nav-item {{ request()->routeIs('dashboard') ? 'active' : '' }}">
    <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
        <rect x="3" y="3" width="7" height="7" rx="1"/>
        <rect x="14" y="3" width="7" height="7" rx="1"/>
        <rect x="3" y="14" width="7" height="7" rx="1"/>
        <rect x="14" y="14" width="7" height="7" rx="1"/>
    </svg>
    Dashboard
    @if(isset($pendingCount) && $pendingCount > 0)
        <span class="nav-badge">{{ $pendingCount }}</span>
    @endif
</a>
<a href="{{ route('supervisor.confirmations') }}" class="nav-item {{ request()->routeIs('supervisor.*') ? 'active' : '' }}">
    <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
    Confirmations
</a>
<a href="{{ route('clearances.history') }}" class="nav-item {{ request()->routeIs('clearances.*') ? 'active' : '' }}">
    <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/></svg>
    Clearance History
</a>
@endsection

{{-- ── Styles ── --}}
@push('styles')
<style>
    /* ── Summary strip ── */
    .conf-summary {
        display: flex;
        gap: 12px;
        margin-bottom: 24px;
    }
    .conf-stat {
        background: var(--surface);
        border: 1px solid var(--border);
        border-radius: var(--radius);
        padding: 14px 20px;
        display: flex;
        align-items: center;
        gap: 14px;
        flex: 1;
    }
    .conf-stat-icon {
        width: 38px; height: 38px;
        border-radius: 9px;
        display: flex; align-items: center; justify-content: center;
        flex-shrink: 0;
    }
    .conf-stat-icon svg { width: 20px; height: 20px; }
    .conf-stat-val  { font-size: 24px; font-weight: 700; font-family: 'JetBrains Mono', monospace; line-height: 1; }
    .conf-stat-lbl  { font-size: 10px; font-weight: 600; text-transform: uppercase; letter-spacing: .08em; color: var(--text-dim); margin-top: 3px; }

    /* ── Table card ── */
    .table-card {
        background: var(--surface);
        border: 1px solid var(--border);
        border-radius: var(--radius);
        overflow: hidden;
    }
    .table-card-header {
        padding: 16px 20px;
        border-bottom: 1px solid var(--border);
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
    }
    .table-card-header h2 {
        font-size: 13px;
        font-weight: 600;
        color: var(--text);
    }
    .header-meta {
        font-size: 11px;
        color: var(--text-dim);
    }

    /* ── Table ── */
    table {
        width: 100%;
        border-collapse: collapse;
    }
    thead th {
        padding: 10px 20px;
        text-align: left;
        font-size: 10px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: .09em;
        color: var(--text-dim);
        background: rgba(0,0,0,.15);
        border-bottom: 1px solid var(--border);
        white-space: nowrap;
    }
    tbody tr {
        border-bottom: 1px solid var(--border);
        transition: background .12s;
    }
    tbody tr:last-child { border-bottom: none; }
    tbody tr:hover { background: rgba(255,255,255,.02); }
    tbody td {
        padding: 14px 20px;
        font-size: 13px;
        color: var(--text-muted);
        vertical-align: middle;
    }

    /* Room number cell */
    .room-cell {
        font-family: 'JetBrains Mono', monospace;
        font-size: 16px;
        font-weight: 600;
        color: var(--text);
    }

    /* Dept check badges */
    .dept-checks {
        display: flex;
        gap: 6px;
        flex-wrap: wrap;
    }
    .dept-badge {
        display: inline-flex;
        align-items: center;
        gap: 4px;
        padding: 3px 9px;
        border-radius: 20px;
        font-size: 10px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: .06em;
    }
    .dept-badge svg { width: 11px; height: 11px; flex-shrink: 0; }
    .dept-badge.cleared {
        background: rgba(34,197,94,.12);
        color: #86efac;
        border: 1px solid rgba(34,197,94,.2);
    }
    .dept-badge.pending {
        background: rgba(239,68,68,.1);
        color: #fca5a5;
        border: 1px solid rgba(239,68,68,.15);
    }

    /* Status pill */
    .status-pill {
        display: inline-flex;
        align-items: center;
        gap: 5px;
        padding: 4px 10px;
        border-radius: 20px;
        font-size: 10px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: .07em;
        white-space: nowrap;
    }
    .status-pill .pip {
        width: 5px; height: 5px;
        border-radius: 50%;
    }
    .pill-ready   { background: rgba(245,158,11,.12); color: #fde68a; }
    .pill-pending { background: rgba(239,68,68,.12);  color: #fca5a5; }
    .pill-ready .pip   { background: #F59E0B; }
    .pill-pending .pip { background: #EF4444; }

    /* Confirm button */
    .btn-confirm {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 7px 14px;
        background: rgba(168,85,247,.12);
        color: #d8b4fe;
        border: 1px solid rgba(168,85,247,.25);
        border-radius: 7px;
        font-size: 12px;
        font-weight: 600;
        font-family: inherit;
        cursor: pointer;
        transition: background .15s, opacity .15s;
        white-space: nowrap;
    }
    .btn-confirm:hover   { background: rgba(168,85,247,.22); }
    .btn-confirm:active  { transform: scale(.97); }
    .btn-confirm:disabled {
        opacity: .3;
        cursor: not-allowed;
        transform: none;
    }
    .btn-confirm svg { width: 14px; height: 14px; }

    /* Since time */
    .since {
        font-size: 11px;
        color: var(--text-dim);
        white-space: nowrap;
    }

    /* ── Empty state ── */
    .empty-state {
        padding: 64px 20px;
        text-align: center;
        color: var(--text-dim);
    }
    .empty-state .empty-icon {
        width: 52px; height: 52px;
        background: rgba(34,197,94,.1);
        border-radius: 50%;
        display: flex; align-items: center; justify-content: center;
        margin: 0 auto 16px;
    }
    .empty-state .empty-icon svg { width: 26px; height: 26px; color: var(--vacant); }
    .empty-state h3 { font-size: 15px; font-weight: 600; color: var(--text); margin-bottom: 6px; }
    .empty-state p  { font-size: 13px; }
</style>
@endpush

@section('content')

@php
    $readyRooms   = $rooms->filter(fn($r) => $r->display_state['key'] === 'waiting');
    $pendingRooms = $rooms->filter(fn($r) => $r->display_state['key'] === 'departure');
@endphp

{{-- ── Summary strip ── --}}
<div class="conf-summary">
    <div class="conf-stat">
        <div class="conf-stat-icon" style="background:rgba(245,158,11,.12)">
            <svg fill="none" viewBox="0 0 24 24" stroke="#F59E0B" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
            </svg>
        </div>
        <div>
            <div class="conf-stat-val" style="color:var(--waiting)">{{ $readyRooms->count() }}</div>
            <div class="conf-stat-lbl">Ready to Confirm</div>
        </div>
    </div>
    <div class="conf-stat">
        <div class="conf-stat-icon" style="background:rgba(239,68,68,.12)">
            <svg fill="none" viewBox="0 0 24 24" stroke="#EF4444" stroke-width="2">
                <circle cx="12" cy="12" r="9"/>
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4m0 4h.01"/>
            </svg>
        </div>
        <div>
            <div class="conf-stat-val" style="color:var(--departure)">{{ $pendingRooms->count() }}</div>
            <div class="conf-stat-lbl">Departments Pending</div>
        </div>
    </div>
    <div class="conf-stat">
        <div class="conf-stat-icon" style="background:rgba(59,130,246,.12)">
            <svg fill="none" viewBox="0 0 24 24" stroke="#3B82F6" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16M3 21h18"/>
            </svg>
        </div>
        <div>
            <div class="conf-stat-val" style="color:var(--inhouse)">{{ $rooms->count() }}</div>
            <div class="conf-stat-lbl">Total Departures</div>
        </div>
    </div>
</div>

{{-- ── Main table ── --}}
<div class="table-card">
    <div class="table-card-header">
        <h2>Departure Rooms</h2>
        <span class="header-meta">{{ now()->format('D, d M Y · H:i') }}</span>
    </div>

    @if($rooms->count())
    <table>
        <thead>
            <tr>
                <th>Room</th>
                <th>Department Checks</th>
                <th>Status</th>
                <th>Since</th>
                <th style="text-align:right">Action</th>
            </tr>
        </thead>
        <tbody>
        @foreach($rooms as $room)
            @php
                $c       = $room->latestClearance ?? $room->activeClearance;
                $state   = $room->display_state;
                $allDone = $c &&
                    $c->housekeeping_status === 'cleared' &&
                    $c->maintenance_status  === 'cleared' &&
                    $c->it_status           === 'cleared';
            @endphp
            <tr>
                {{-- Room number --}}
                <td class="room-cell">{{ $room->room_number }}</td>

                {{-- Department check badges --}}
                <td>
                    <div class="dept-checks">
                        {{-- Housekeeping --}}
                        @if($c && $c->housekeeping_status === 'cleared')
                            <span class="dept-badge cleared">
                                <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
                                HK
                            </span>
                        @else
                            <span class="dept-badge pending">
                                <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="9"/><path stroke-linecap="round" d="M12 8v4m0 4h.01"/></svg>
                                HK
                            </span>
                        @endif

                        {{-- Maintenance --}}
                        @if($c && $c->maintenance_status === 'cleared')
                            <span class="dept-badge cleared">
                                <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
                                MNT
                            </span>
                        @else
                            <span class="dept-badge pending">
                                <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="9"/><path stroke-linecap="round" d="M12 8v4m0 4h.01"/></svg>
                                MNT
                            </span>
                        @endif

                        {{-- IT --}}
                        @if($c && $c->it_status === 'cleared')
                            <span class="dept-badge cleared">
                                <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
                                IT
                            </span>
                        @else
                            <span class="dept-badge pending">
                                <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="9"/><path stroke-linecap="round" d="M12 8v4m0 4h.01"/></svg>
                                IT
                            </span>
                        @endif
                    </div>
                </td>

                {{-- Status pill --}}
                <td>
                    @if($allDone)
                        <span class="status-pill pill-ready">
                            <span class="pip"></span>
                            Ready
                        </span>
                    @else
                        <span class="status-pill pill-pending">
                            <span class="pip"></span>
                            Pending
                        </span>
                    @endif
                </td>

                {{-- Since --}}
                <td>
                    <span class="since">
                        {{ $c ? $c->created_at->diffForHumans() : '—' }}
                    </span>
                </td>

                {{-- Confirm action --}}
                <td style="text-align:right">
                    <form method="POST" action="{{ route('rooms.confirm', $room) }}">
                        @csrf @method('PATCH')
                        <button
                            class="btn-confirm"
                            @unless($allDone) disabled title="HK, Maintenance and IT must all clear first" @endunless>
                            <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                            Confirm Room
                        </button>
                    </form>
                </td>
            </tr>
        @endforeach
        </tbody>
    </table>

    @else
    {{-- Empty state --}}
    <div class="empty-state">
        <div class="empty-icon">
            <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
            </svg>
        </div>
        <h3>All clear</h3>
        <p>No rooms currently awaiting confirmation.</p>
    </div>
    @endif
</div>

@endsection