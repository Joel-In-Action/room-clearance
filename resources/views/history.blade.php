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

.table-card{
    background:var(--surface);
    border:1px solid var(--border);
    border-radius:var(--radius);
    overflow:hidden;
}

.history-table{
    width:100%;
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
}

.history-table td{
    padding:14px;
    border-bottom:1px solid var(--border);
    vertical-align:middle;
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
    margin-top:20px;
}

.pagination-wrap nav{
    display:flex;
    justify-content:center;
}

.pagination-wrap svg{
    width:16px;
    height:16px;
}

.pagination-wrap .flex{
    display:flex;
    gap:8px;
    align-items:center;
}

.pagination-wrap a,
.pagination-wrap span{
    min-width:38px;
    height:38px;
    display:flex;
    align-items:center;
    justify-content:center;
    text-decoration:none;
    border-radius:8px;
    border:1px solid var(--border);
    background:var(--surface);
    color:var(--text);
}

.pagination-wrap a:hover{
    border-color:var(--accent);
}

.pagination-wrap [aria-current="page"] span{
    background:var(--accent);
    color:#fff;
    border-color:var(--accent);
}

.empty-state{
    text-align:center;
    padding:40px;
    color:var(--text-muted);
}
</style>

<div class="page-header">
    <div>
        <div class="page-title">
            Room Clearance History
        </div>
    </div>
</div>

<div class="stats-row">

    <div class="stat-card">
        <div class="stat-value">
            {{ $clearances->total() }}
        </div>
        <div class="stat-label">
            Total Records
        </div>
    </div>

    <div class="stat-card">
        <div class="stat-value">
            {{ $clearances->where('is_completed', true)->count() }}
        </div>
        <div class="stat-label">
            Completed
        </div>
    </div>

    <div class="stat-card">
        <div class="stat-value">
            {{ $stats['vacant'] }}
        </div>
        <div class="stat-label">
            Vacant
        </div>
    </div>

    <div class="stat-card">
        <div class="stat-value">
            {{ $stats['inhouse'] }}
        </div>
        <div class="stat-label">
            In House
        </div>
    </div>

    <div class="stat-card">
        <div class="stat-value">
            {{ $stats['departure'] }}
        </div>
        <div class="stat-label">
            Departure
        </div>
    </div>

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

                    @if($clearance->status === 'vacant')
                        <span class="badge badge-vacant">
                            Vacant
                        </span>

                    @elseif($clearance->status === 'inhouse')
                        <span class="badge badge-inhouse">
                            In House
                        </span>

                    @else
                        <span class="badge badge-departure">
                            Departure
                        </span>
                    @endif

                </td>

                <td>
                    @if ($clearance->status === 'inhouse')
                        <span class="success">
                            ✓ {{ $clearance->housekeepingBy?->name ?? 'Cleared' }}
                        </span>
                    @elseif($clearance->housekeeping_status === 'cleared')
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
                    @if ($clearance->status === 'inhouse')
                        <span class="success">
                            ✓ {{ $clearance->maintenanceBy?->name ?? 'Cleared' }}
                        </span>
                    @elseif($clearance->maintenance_status === 'cleared')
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
                    @if ($clearance->status === 'inhouse')
                        <span class="success">
                            ✓ {{ $clearance->itBy?->name ?? 'Cleared' }}
                        </span>
                    @elseif($clearance->it_status === 'cleared')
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
                    @if ($clearance->status === 'inhouse')
                        <span class="success">
                            ✓ {{ $clearance->supervisorBy?->name ?? 'Confirmed' }}
                        </span>
                    @elseif($clearance->supervisor_status === 'confirmed')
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
                    @if ($clearance->status === 'inhouse')
                        <span class="success">
                            ✓ Complete
                        </span>
                    @elseif($clearance->is_completed)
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
                    {{ $clearance->created_at->format('d M Y') }}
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

<style>
.pagination-wrap {
    display: flex;
    justify-content: center;
    margin-top: 20px;
}
.pagination {
    display: flex;
    list-style: none;
    padding: 0;
}
.pagination li {
    margin: 0 5px;
}
.pagination a {
    display: block;
    padding: 8px 12px;
    background-color: #f8f9fa;
    border: 1px solid #dee2e6;
    border-radius: 4px;
    text-decoration: none;
    color: #007bff;
}
.pagination a:hover {
    background-color: #e2e6ea;
}
.pagination .active a {
    background-color: #007bff;
    color: #fff;
    border-color: #007bff;
}
</style>

@endsection