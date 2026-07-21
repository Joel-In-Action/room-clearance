@extends('layouts.normal')

@section('title', 'Room Clearance History')

@section('content')

<style>
.page-header{
    display:flex;
    justify-content:space-between;
    align-items:center;
    margin-bottom:24px;
}

.page-title{
    font-size:24px;
    font-weight:700;
}

.stats-row{
    display:grid;
    grid-template-columns:repeat(auto-fit,minmax(180px,1fr));
    gap:16px;
    margin-bottom:24px;
}

.stat-card{
    background:var(--surface);
    border:1px solid var(--border);
    border-radius:var(--radius);
    padding:18px;
}

.stat-value{
    font-size:28px;
    font-weight:700;
}

.stat-label{
    color:var(--text-muted);
    font-size:13px;
    margin-top:4px;
}

.mobile-scroll-hint{
    display:none;
    margin-bottom:10px;
    color:var(--text-muted);
    font-size:12px;
}

.table-card{
    background:var(--surface);
    border:1px solid var(--border);
    border-radius:var(--radius);
    overflow-x:auto;
    overflow-y:hidden;
    -webkit-overflow-scrolling:touch;
}

.history-table{
    width:100%;
    min-width:1100px;
    border-collapse:collapse;
}

.history-table thead{
    background:var(--surface-2);
}

.history-table th{
    text-align:left;
    padding:14px;
    font-size:12px;
    font-weight:600;
    text-transform:uppercase;
    color:var(--text-muted);
    border-bottom:1px solid var(--border);
    white-space:nowrap;
}

.history-table td{
    padding:14px;
    border-bottom:1px solid var(--border);
    vertical-align:middle;
    white-space:nowrap;
}

.history-table tbody tr{
    transition:.2s;
}

.history-table tbody tr:hover{
    background:var(--surface-2);
}

.badge{
    display:inline-flex;
    align-items:center;
    justify-content:center;
    min-width:90px;
    padding:6px 12px;
    border-radius:999px;
    font-size:11px;
    font-weight:600;
}

.badge-vacant{
    background:rgba(34,197,94,.15);
    color:#22c55e;
}

.badge-inhouse{
    background:rgba(59,130,246,.15);
    color:#60a5fa;
}

.badge-departure{
    background:rgba(239,68,68,.15);
    color:#f87171;
}

.badge-undermaintenance{
    background:rgba(249,115,22,.15);
    color:#fb923c;
}

.success{
    color:#22c55e;
    font-weight:600;
}

.pending{
    color:#f59e0b;
    font-weight:600;
}

.room-badge{
    display:inline-flex;
    align-items:center;
    justify-content:center;
    min-width:70px;
    padding:6px 12px;
    border-radius:8px;
    background:var(--surface-2);
    font-weight:600;
}
.pagination-wrap{
    display:flex;
    justify-content:center;
    margin-top:24px;
}

.pagination-wrap ul{
    display:flex;
    align-items:center;
    list-style:none;
    margin:0;
    padding:0;
    gap:6px;
}

.pagination-wrap li{
    list-style:none;
}

.pagination-wrap li a,
.pagination-wrap li span{
    display:inline-flex;
    align-items:center;
    justify-content:center;
    min-width:36px;
    height:36px;
    padding:0 10px;
    border-radius:8px;
    background:var(--surface);
    border:1px solid var(--border);
    color:var(--text-muted);
    font-size:13px;
    font-weight:600;
    text-decoration:none;
    transition:.2s;
}

.pagination-wrap li a:hover{
    background:var(--surface-2);
    color:var(--text);
}

/* Active/current page */
.pagination-wrap li.active span{
    background:#60a5fa;
    color:#0b1120;
    border-color:#60a5fa;
}

/* Disabled prev/next arrows */
.pagination-wrap li.disabled span{
    opacity:.35;
    cursor:not-allowed;
    background:transparent;
    border-color:var(--border);
}

.empty-state{
    text-align:center;
    padding:40px;
    color:var(--text-muted);
}

@media (max-width:768px){

    .page-title{
        font-size:20px;
    }

    .stats-row{
        grid-template-columns:repeat(2,1fr);
    }

    .mobile-scroll-hint{
        display:block;
    }

    .history-table{
        min-width:1200px;
    }
}
</style>

<div class="page-header">
    <div class="page-title">
        Room Clearance History
    </div>
</div>

<div class="stats-row">

    <div class="stat-card">
        <div class="stat-value">{{ $clearances->total() }}</div>
        <div class="stat-label">Total Records</div>
    </div>

    <div class="stat-card">
        <div class="stat-value">
            {{ $clearances->where('is_completed', true)->count() }}
        </div>
        <div class="stat-label">Room Ready</div>
    </div>

    <div class="stat-card">
        <div class="stat-value">{{ $stats['vacant'] }}</div>
        <div class="stat-label">Vacant</div>
    </div>

    <div class="stat-card">
        <div class="stat-value">{{ $stats['inhouse'] }}</div>
        <div class="stat-label">In House</div>
    </div>

    <div class="stat-card">
        <div class="stat-value">{{ $stats['departure'] }}</div>
        <div class="stat-label">Departure</div>
    </div>

    <div class="stat-card">
        <div class="stat-value">{{ $stats['undermaintenance'] }}</div>
        <div class="stat-label">Under Maintenance</div>
    </div>

</div>

<div class="mobile-scroll-hint">
    ← Swipe horizontally to view all columns →
</div>

<div class="table-card">

    <table class="history-table">

        <thead>
            <tr>
                <th>Room</th>
                <th>Status</th>
                <th>Housekeeping</th>
                <th>Maintenance</th>
                <th>IT</th>
                <th>Supervisor</th>
                <th>Completed</th>
                <th>Date</th>
            </tr>
        </thead>

        <tbody>

        @forelse($clearances as $clearance)

            <tr>

                <td>
                    <span class="room-badge">
                        {{ $clearance->room->room_number }}
                    </span>
                </td>

                <td>
                    <span class="badge badge-{{ $clearance->status }}">
                        {{ ucfirst($clearance->status) }}
                    </span>
                </td>

                <td>

                    @if($clearance->status === 'inhouse' || $clearance->housekeeping_status === 'cleared')
                        <span class="success">
                            ✓ {{ $clearance->housekeepingBy?->name ?? 'Cleared' }}
                        </span>
                    @else
                        <span class="pending">
                            Pending
                        </span>
                    @endif

                </td>

                <td>

                    @if($clearance->status === 'inhouse' || $clearance->maintenance_status === 'cleared')
                        <span class="success">
                            ✓ {{ $clearance->maintenanceBy?->name ?? 'Cleared' }}
                        </span>
                    @else
                        <span class="pending">
                            Pending
                        </span>
                    @endif

                </td>

                <td>

                    @if($clearance->status === 'inhouse' || $clearance->it_status === 'cleared')
                        <span class="success">
                            ✓ {{ $clearance->itBy?->name ?? 'Cleared' }}
                        </span>
                    @else
                        <span class="pending">
                            Pending
                        </span>
                    @endif

                </td>

                <td>

                    @if($clearance->status === 'inhouse' || $clearance->supervisor_status === 'confirmed')
                        <span class="success">
                            ✓ {{ $clearance->supervisorBy?->name ?? 'Confirmed' }}
                        </span>
                    @else
                        <span class="pending">
                            Pending
                        </span>
                    @endif

                </td>

                <td>

                    @if($clearance->status === 'inhouse' || $clearance->is_completed)
                        <span class="success">
                            ✓ Complete
                        </span>
                    @else
                        <span class="pending">
                            In Progress
                        </span>
                    @endif

                </td>

                <td>
                    <strong>{{ $clearance->created_at->format('d M Y') }}</strong>
                    <br>
                    <small style="color:var(--text-muted)">
                        {{ $clearance->created_at->format('H:i') }}
                    </small>
                </td>

            </tr>

        @empty

            <tr>
                <td colspan="8">
                    <div class="empty-state">
                        No clearance history found.
                    </div>
                </td>
            </tr>

        @endforelse

        </tbody>

    </table>

</div>

<div class="pagination-wrap">
    {{ $clearances->links() }}
</div>

@endsection