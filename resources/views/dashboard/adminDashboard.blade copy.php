@extends('layouts.app')

@section('sideopt')

        <a href="{{ route('rooms') }}" class="nav-item">
            <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><rect x="3" y="3" width="7" height="7" rx="1"/><rect x="14" y="3" width="7" height="7" rx="1"/><rect x="3" y="14" width="7" height="7" rx="1"/><rect x="14" y="14" width="7" height="7" rx="1"/></svg>
            Room Board
            @if(isset($pendingCount) && $pendingCount > 0)
                <span class="nav-badge">{{ $pendingCount }}</span>
            @endif
        </a>

@endsection

@push('styles')
<style>
    /* ── Stats ── */
    .stats-row {
        display: grid;
        grid-template-columns: repeat(5, 1fr);
        gap: 12px;
        margin-bottom: 24px;
    }
    .stat-card {
        background: var(--surface);
        border: 1px solid var(--border);
        border-radius: var(--radius);
        padding: 16px 18px;
        position: relative; overflow: hidden;
    }
    .stat-card::before {
        content: '';
        position: absolute; top: 0; left: 0; right: 0;
        height: 3px;
    }
    .stat-card.s-total::before    { background: var(--surface-2); }
    .stat-card.s-vacant::before   { background: var(--vacant); }
    .stat-card.s-inhouse::before  { background: var(--inhouse); }
    .stat-card.s-departure::before{ background: var(--departure); }
    .stat-card.s-waiting::before  { background: var(--waiting); }
    .stat-val { font-size: 30px; font-weight: 700; font-family: 'JetBrains Mono', monospace; line-height: 1; color: var(--text); }
    .stat-lbl { font-size: 10px; font-weight: 600; text-transform: uppercase; letter-spacing: .08em; color: var(--text-dim); margin-top: 6px; }

    /* ── Toolbar ── */
    .toolbar { display: flex; align-items: center; gap: 10px; margin-bottom: 18px; flex-wrap: wrap; }
    .toolbar h2 { font-size: 14px; font-weight: 600; color: var(--text); margin-right: auto; }

    .search-box {
        display: flex; align-items: center; gap: 7px;
        background: var(--surface); border: 1px solid var(--border);
        border-radius: 8px; padding: 7px 12px;
    }
    .search-box svg { width: 14px; height: 14px; color: var(--text-dim); flex-shrink: 0; }
    .search-box input { background: none; border: none; outline: none; font-size: 13px; color: var(--text); font-family: inherit; width: 150px; }
    .search-box input::placeholder { color: var(--text-dim); }

    .filter-tabs { display: flex; background: var(--surface); border: 1px solid var(--border); border-radius: 8px; padding: 3px; gap: 2px; }
    .ftab { padding: 5px 13px; border-radius: 6px; font-size: 12px; font-weight: 600; color: var(--text-muted); cursor: pointer; border: none; background: none; font-family: inherit; transition: background .15s, color .15s; }
    .ftab:hover  { background: var(--surface-2); color: var(--text); }
    .ftab.active { background: var(--surface-2); color: var(--accent); }

    /* ── Floor sections ── */
    .floor-section  { margin-bottom: 28px; }
    .floor-label    { display: flex; align-items: center; gap: 10px; margin-bottom: 12px; }
    .floor-label span { font-size: 10px; font-weight: 700; text-transform: uppercase; letter-spacing: .12em; color: var(--text-dim); white-space: nowrap; }
    .floor-label hr { flex: 1; border: none; border-top: 1px solid var(--border); }

    .rooms-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(210px, 1fr)); gap: 12px; }

    /* ── Room card ── */
    .room-card {
        background: var(--surface);
        border: 1px solid var(--border);
        border-radius: var(--radius);
        border-left-width: 5px;
        padding: 15px;
        display: flex; flex-direction: column; gap: 11px;
        transition: transform .15s, box-shadow .15s;
    }
    .room-card:hover { transform: translateY(-2px); box-shadow: 0 6px 20px rgba(0,0,0,.25); }

    .room-card.st-vacant    { border-left-color: var(--vacant); }
    .room-card.st-inhouse   { border-left-color: var(--inhouse); }
    .room-card.st-departure { border-left-color: var(--departure); }
    .room-card.st-waiting   { border-left-color: var(--waiting); }
    .room-card.st-ready     { border-left-color: var(--ready); }

    .card-header { display: flex; align-items: flex-start; justify-content: space-between; gap: 8px; }
    .room-num    { font-family: 'JetBrains Mono', monospace; font-size: 22px; font-weight: 600; color: var(--text); line-height: 1; }
    .room-floor  { font-size: 10px; color: var(--text-dim); margin-top: 3px; }

    .s-pill { font-size: 10px; font-weight: 700; text-transform: uppercase; letter-spacing: .07em; padding: 3px 9px; border-radius: 20px; white-space: nowrap; flex-shrink: 0; }
    .s-pill.pv { background: rgba(34,197,94,.15);  color: #86efac; }
    .s-pill.pi { background: rgba(59,130,246,.15); color: #93c5fd; }
    .s-pill.pd { background: rgba(239,68,68,.15);  color: #fca5a5; }
    .s-pill.pw { background: rgba(245,158,11,.15); color: #fde68a; }
    .s-pill.pr { background: rgba(168,85,247,.15); color: #d8b4fe; }

    /* Clearance checklist */
    .chk-list { border-top: 1px solid var(--border); padding-top: 10px; display: flex; flex-direction: column; gap: 5px; }
    .chk-item { display: flex; align-items: center; gap: 7px; font-size: 11.5px; color: var(--text-muted); }
    .chk-item.done { color: var(--vacant); }
    .chk-icon { width: 14px; height: 14px; flex-shrink: 0; }

    /* Action buttons */
    .card-actions { display: flex; gap: 6px; flex-wrap: wrap; border-top: 1px solid var(--border); padding-top: 10px; }
    .act-btn {
        flex: 1; padding: 6px 8px; border-radius: 6px;
        font-size: 11px; font-weight: 600; font-family: inherit;
        cursor: pointer; border: 1px solid transparent;
        transition: opacity .15s; text-align: center; white-space: nowrap; min-width: 0;
    }
    .act-btn:hover   { opacity: .8; }
    .act-btn:active  { transform: scale(.97); }
    .act-btn:disabled { opacity: .3; cursor: not-allowed; }
    .btn-v { background: rgba(34,197,94,.12);  color: #86efac;  border-color: rgba(34,197,94,.2); }
    .btn-i { background: rgba(59,130,246,.12); color: #93c5fd;  border-color: rgba(59,130,246,.2); }
    .btn-d { background: rgba(239,68,68,.12);  color: #fca5a5;  border-color: rgba(239,68,68,.2); }
    .btn-c { background: rgba(245,158,11,.12); color: #fde68a;  border-color: rgba(245,158,11,.2); }
    .btn-p { background: rgba(168,85,247,.12); color: #d8b4fe;  border-color: rgba(168,85,247,.2); }

    .no-action { font-size: 11px; color: var(--text-dim); width: 100%; text-align: center; padding: 4px 0; }
    .cleared-label { font-size: 11px; color: var(--vacant); width: 100%; text-align: center; padding: 4px 0; }

    /* ── Empty ── */
    .empty-state { text-align: center; padding: 60px 20px; color: var(--text-dim); }
    .empty-state svg { width: 44px; height: 44px; margin: 0 auto 14px; display: block; opacity: .4; }
    .empty-state p   { font-size: 14px; }
</style>
@endpush

@section('content')

{{-- Stats --}}
<div class="stats-row">
    <div class="stat-card s-total">
        <div class="stat-val">{{ $stats['total'] }}</div>
        <div class="stat-lbl">Total Rooms</div>
    </div>
    <div class="stat-card s-vacant">
        <div class="stat-val" style="color:var(--vacant)">{{ $stats['vacant'] }}</div>
        <div class="stat-lbl">Vacant</div>
    </div>
    <div class="stat-card s-inhouse">
        <div class="stat-val" style="color:var(--inhouse)">{{ $stats['inhouse'] }}</div>
        <div class="stat-lbl">In House</div>
    </div>
    <div class="stat-card s-departure">
        <div class="stat-val" style="color:var(--departure)">{{ $stats['departure'] }}</div>
        <div class="stat-lbl">Departures</div>
    </div>
    <div class="stat-card s-waiting">
        <div class="stat-val" style="color:var(--waiting)">{{ $stats['awaiting_supervisor'] }}</div>
        <div class="stat-lbl">Awaiting Supervisor</div>
    </div>
</div>

{{-- Toolbar --}}
<div class="toolbar">
    <h2>All Rooms</h2>

    <div class="search-box">
        <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0"/></svg>
        <input type="text" id="roomSearch" placeholder="Search room…">
    </div>

    <div class="filter-tabs">
        <button class="ftab active" data-filter="all">All</button>
        <button class="ftab" data-filter="vacant">Vacant</button>
        <button class="ftab" data-filter="inhouse">In House</button>
        <button class="ftab" data-filter="departure">Departure</button>
    </div>
</div>

{{-- Room grid grouped by floor --}}
@forelse($roomsByFloor as $floor => $rooms)
<div class="floor-section" data-floor="{{ $floor }}">
    <div class="floor-label">
        <span>Floor {{ $floor }}</span>
        <hr>
    </div>

    <div class="rooms-grid">
    @foreach($rooms as $room)
        @php
            $state     = $room->display_state;
            $clearance = $room->currentClearance;
            $role      = auth()->user()->getRoleNames()->first();

            $cardClass = match($state['key']) {
                'vacant'  => 'st-vacant',
                'inhouse' => 'st-inhouse',
                'waiting' => 'st-waiting',
                'ready'   => 'st-ready',
                default   => 'st-departure',
            };
            $pillClass = match($state['key']) {
                'vacant'  => 'pv',
                'inhouse' => 'pi',
                'waiting' => 'pw',
                'ready'   => 'pr',
                default   => 'pd',
            };
        @endphp

        <div class="room-card {{ $cardClass }}"
             data-status="{{ $room->status }}"
             data-room="{{ $room->room_number }}">

            {{-- Header --}}
            <div class="card-header">
                <div>
                    <div class="room-num">{{ $room->room_number }}</div>
                    <div class="room-floor">Floor {{ $room->floor }}</div>
                </div>
                <span class="s-pill {{ $pillClass }}">{{ $state['label'] }}</span>
            </div>

            {{-- Clearance checklist (departure only) --}}
            @if($room->status === 'departure' && $clearance)
            <div class="chk-list">
                @foreach(['housekeeping' => 'Housekeeping', 'maintenance' => 'Maintenance', 'it' => 'IT'] as $dept => $label)
                    @php $cleared = $clearance->{$dept.'_status'} === 'cleared'; @endphp
                    <div class="chk-item {{ $cleared ? 'done' : '' }}">
                        @if($cleared)
                            <svg class="chk-icon" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
                        @else
                            <svg class="chk-icon" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><circle cx="12" cy="12" r="9"/></svg>
                        @endif
                        {{ $label }}
                    </div>
                @endforeach
            </div>
            @endif

            {{-- Actions --}}
            <div class="card-actions">

                {{-- RECEPTION --}}
                @if($role === 'reception')
                    @if($room->status !== 'vacant')
                    <form method="POST" action="{{ route('rooms.setStatus', $room) }}" style="flex:1">
                        @csrf @method('PATCH')
                        <input type="hidden" name="status" value="vacant">
                        <button class="act-btn btn-v" style="width:100%">Vacant</button>
                    </form>
                    @endif
                    @if($room->status !== 'inhouse')
                    <form method="POST" action="{{ route('rooms.setStatus', $room) }}" style="flex:1">
                        @csrf @method('PATCH')
                        <input type="hidden" name="status" value="inhouse">
                        <button class="act-btn btn-i" style="width:100%">In House</button>
                    </form>
                    @endif
                    @if($room->status !== 'departure')
                    <form method="POST" action="{{ route('rooms.setStatus', $room) }}" style="flex:1">
                        @csrf @method('PATCH')
                        <input type="hidden" name="status" value="departure">
                        <button class="act-btn btn-d" style="width:100%">Departure</button>
                    </form>
                    @endif
                @endif

                {{-- HOUSEKEEPING --}}
                @if($role === 'housekeeping')
                    @if($room->status === 'departure' && $clearance && $clearance->housekeeping_status === 'pending')
                        <form method="POST" action="{{ route('rooms.clear', [$room, 'housekeeping']) }}" style="flex:1">
                            @csrf @method('PATCH')
                            <button class="act-btn btn-c" style="width:100%">Mark Cleaned</button>
                        </form>
                    @elseif($room->status === 'departure' && $clearance && $clearance->housekeeping_status === 'cleared')
                        <span class="cleared-label">✓ Cleaned by you</span>
                    @else
                        <span class="no-action">No action needed</span>
                    @endif
                @endif

                {{-- MAINTENANCE --}}
                @if($role === 'maintenance')
                    @if($room->status === 'departure' && $clearance && $clearance->maintenance_status === 'pending')
                        <form method="POST" action="{{ route('rooms.clear', [$room, 'maintenance']) }}" style="flex:1">
                            @csrf @method('PATCH')
                            <button class="act-btn btn-c" style="width:100%">Mark Checked</button>
                        </form>
                    @elseif($room->status === 'departure' && $clearance && $clearance->maintenance_status === 'cleared')
                        <span class="cleared-label">✓ Checked by you</span>
                    @else
                        <span class="no-action">No action needed</span>
                    @endif
                @endif

                {{-- IT --}}
                @if($role === 'it')
                    @if($room->status === 'departure' && $clearance && $clearance->it_status === 'pending')
                        <form method="POST" action="{{ route('rooms.clear', [$room, 'it']) }}" style="flex:1">
                            @csrf @method('PATCH')
                            <button class="act-btn btn-c" style="width:100%">Mark Checked</button>
                        </form>
                    @elseif($room->status === 'departure' && $clearance && $clearance->it_status === 'cleared')
                        <span class="cleared-label">✓ Checked by you</span>
                    @else
                        <span class="no-action">No action needed</span>
                    @endif
                @endif

                {{-- SUPERVISOR --}}
                @if($role === 'supervisor' && $room->status === 'departure' && $clearance)
                    @php
                        $allDone = $clearance->housekeeping_status === 'cleared'
                            && $clearance->maintenance_status === 'cleared'
                            && $clearance->it_status === 'cleared';
                    @endphp
                    <form method="POST" action="{{ route('rooms.confirm', $room) }}" style="flex:1">
                        @csrf @method('PATCH')
                        <button class="act-btn btn-p" style="width:100%"
                            @unless($allDone) disabled title="All departments must clear first" @endunless>
                            Confirm Room
                        </button>
                    </form>
                @endif

            </div>

        </div>
    @endforeach
    </div>
</div>
@empty
<div class="empty-state">
    <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1"><path stroke-linecap="round" stroke-linejoin="round" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16M3 21h18M9 21v-3.5A1.5 1.5 0 0110.5 16h3a1.5 1.5 0 011.5 1.5V21"/></svg>
    <p>No rooms yet. Add rooms from the Manage Rooms page.</p>
</div>
@endforelse

@endsection

@push('scripts')
<script>
    const tabs    = document.querySelectorAll('.ftab');
    const cards   = document.querySelectorAll('.room-card');
    const floors  = document.querySelectorAll('.floor-section');
    const search  = document.getElementById('roomSearch');

    tabs.forEach(t => t.addEventListener('click', () => {
        tabs.forEach(x => x.classList.remove('active'));
        t.classList.add('active');
        filter();
    }));

    search.addEventListener('input', filter);

    function filter() {
        const f = document.querySelector('.ftab.active').dataset.filter;
        const q = search.value.toLowerCase().trim();

        cards.forEach(c => {
            const statusOk = f === 'all' || c.dataset.status === f;
            const searchOk = !q || c.dataset.room.toLowerCase().includes(q);
            c.style.display = (statusOk && searchOk) ? '' : 'none';
        });

        floors.forEach(s => {
            const hasVisible = [...s.querySelectorAll('.room-card')].some(c => c.style.display !== 'none');
            s.style.display = hasVisible ? '' : 'none';
        });
    }
</script>
@endpush

























@extends('layouts.app')

@section('title', 'Room Board')

@push('styles')
<style>
    /* ── Stats ── */
    .stats-row {
        display: grid;
        grid-template-columns: repeat(5, 1fr);
        gap: 12px;
        margin-bottom: 24px;
    }
    .stat-card {
        background: var(--surface);
        border: 1px solid var(--border);
        border-radius: var(--radius);
        padding: 16px 18px;
        position: relative; overflow: hidden;
    }
    .stat-card::before {
        content: '';
        position: absolute; top: 0; left: 0; right: 0;
        height: 3px;
    }
    .stat-card.s-total::before    { background: var(--surface-2); }
    .stat-card.s-vacant::before   { background: var(--vacant); }
    .stat-card.s-inhouse::before  { background: var(--inhouse); }
    .stat-card.s-departure::before{ background: var(--departure); }
    .stat-card.s-waiting::before  { background: var(--waiting); }
    .stat-val { font-size: 30px; font-weight: 700; font-family: 'JetBrains Mono', monospace; line-height: 1; color: var(--text); }
    .stat-lbl { font-size: 10px; font-weight: 600; text-transform: uppercase; letter-spacing: .08em; color: var(--text-dim); margin-top: 6px; }

    /* ── Toolbar ── */
    .toolbar { display: flex; align-items: center; gap: 10px; margin-bottom: 18px; flex-wrap: wrap; }
    .toolbar h2 { font-size: 14px; font-weight: 600; color: var(--text); margin-right: auto; }

    .search-box {
        display: flex; align-items: center; gap: 7px;
        background: var(--surface); border: 1px solid var(--border);
        border-radius: 8px; padding: 7px 12px;
    }
    .search-box svg { width: 14px; height: 14px; color: var(--text-dim); flex-shrink: 0; }
    .search-box input { background: none; border: none; outline: none; font-size: 13px; color: var(--text); font-family: inherit; width: 150px; }
    .search-box input::placeholder { color: var(--text-dim); }

    .filter-tabs { display: flex; background: var(--surface); border: 1px solid var(--border); border-radius: 8px; padding: 3px; gap: 2px; }
    .ftab { padding: 5px 13px; border-radius: 6px; font-size: 12px; font-weight: 600; color: var(--text-muted); cursor: pointer; border: none; background: none; font-family: inherit; transition: background .15s, color .15s; }
    .ftab:hover  { background: var(--surface-2); color: var(--text); }
    .ftab.active { background: var(--surface-2); color: var(--accent); }

    /* ── Room grid ── */
    .rooms-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(210px, 1fr)); gap: 12px; }

    /* ── Room card ── */
    .room-card {
        background: var(--surface);
        border: 1px solid var(--border);
        border-radius: var(--radius);
        border-left-width: 5px;
        padding: 15px;
        display: flex; flex-direction: column; gap: 11px;
        transition: transform .15s, box-shadow .15s;
    }
    .room-card:hover { transform: translateY(-2px); box-shadow: 0 6px 20px rgba(0,0,0,.25); }

    .room-card.st-vacant    { border-left-color: var(--vacant); }
    .room-card.st-inhouse   { border-left-color: var(--inhouse); }
    .room-card.st-departure { border-left-color: var(--departure); }
    .room-card.st-waiting   { border-left-color: var(--waiting); }
    .room-card.st-ready     { border-left-color: var(--ready); }

    .card-header { display: flex; align-items: flex-start; justify-content: space-between; gap: 8px; }
    .room-num    { font-family: 'JetBrains Mono', monospace; font-size: 22px; font-weight: 600; color: var(--text); line-height: 1; }

    .s-pill { font-size: 10px; font-weight: 700; text-transform: uppercase; letter-spacing: .07em; padding: 3px 9px; border-radius: 20px; white-space: nowrap; flex-shrink: 0; }
    .s-pill.pv { background: rgba(34,197,94,.15);  color: #86efac; }
    .s-pill.pi { background: rgba(59,130,246,.15); color: #93c5fd; }
    .s-pill.pd { background: rgba(239,68,68,.15);  color: #fca5a5; }
    .s-pill.pw { background: rgba(245,158,11,.15); color: #fde68a; }
    .s-pill.pr { background: rgba(168,85,247,.15); color: #d8b4fe; }

    /* Clearance checklist */
    .chk-list { border-top: 1px solid var(--border); padding-top: 10px; display: flex; flex-direction: column; gap: 5px; }
    .chk-item { display: flex; align-items: center; gap: 7px; font-size: 11.5px; color: var(--text-muted); }
    .chk-item.done { color: var(--vacant); }
    .chk-icon { width: 14px; height: 14px; flex-shrink: 0; }

    /* Action buttons */
    .card-actions { display: flex; gap: 6px; flex-wrap: wrap; border-top: 1px solid var(--border); padding-top: 10px; }
    .act-btn {
        flex: 1; padding: 6px 8px; border-radius: 6px;
        font-size: 11px; font-weight: 600; font-family: inherit;
        cursor: pointer; border: 1px solid transparent;
        transition: opacity .15s; text-align: center; white-space: nowrap; min-width: 0;
    }
    .act-btn:hover   { opacity: .8; }
    .act-btn:active  { transform: scale(.97); }
    .act-btn:disabled { opacity: .3; cursor: not-allowed; }
    .btn-v { background: rgba(34,197,94,.12);  color: #86efac;  border-color: rgba(34,197,94,.2); }
    .btn-i { background: rgba(59,130,246,.12); color: #93c5fd;  border-color: rgba(59,130,246,.2); }
    .btn-d { background: rgba(239,68,68,.12);  color: #fca5a5;  border-color: rgba(239,68,68,.2); }
    .btn-c { background: rgba(245,158,11,.12); color: #fde68a;  border-color: rgba(245,158,11,.2); }
    .btn-p { background: rgba(168,85,247,.12); color: #d8b4fe;  border-color: rgba(168,85,247,.2); }

    .no-action     { font-size: 11px; color: var(--text-dim);   width: 100%; text-align: center; padding: 4px 0; }
    .cleared-label { font-size: 11px; color: var(--vacant);     width: 100%; text-align: center; padding: 4px 0; }

    /* ── Empty ── */
    .empty-state { text-align: center; padding: 60px 20px; color: var(--text-dim); }
    .empty-state svg { width: 44px; height: 44px; margin: 0 auto 14px; display: block; opacity: .4; }
    .empty-state p   { font-size: 14px; }
</style>
@endpush

@section('content')

{{-- Stats --}}
<div class="stats-row">
    <div class="stat-card s-total">
        <div class="stat-val">{{ $stats['total'] }}</div>
        <div class="stat-lbl">Total Rooms</div>
    </div>
    <div class="stat-card s-vacant">
        <div class="stat-val" style="color:var(--vacant)">{{ $stats['vacant'] }}</div>
        <div class="stat-lbl">Vacant</div>
    </div>
    <div class="stat-card s-inhouse">
        <div class="stat-val" style="color:var(--inhouse)">{{ $stats['inhouse'] }}</div>
        <div class="stat-lbl">In House</div>
    </div>
    <div class="stat-card s-departure">
        <div class="stat-val" style="color:var(--departure)">{{ $stats['departure'] }}</div>
        <div class="stat-lbl">Departures</div>
    </div>
    <div class="stat-card s-waiting">
        <div class="stat-val" style="color:var(--waiting)">{{ $stats['awaiting_supervisor'] }}</div>
        <div class="stat-lbl">Awaiting Supervisor</div>
    </div>
</div>

{{-- Toolbar --}}
<div class="toolbar">
    <h2>All Rooms</h2>

    <div class="search-box">
        <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
            <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0"/>
        </svg>
        <input type="text" id="roomSearch" placeholder="Search room…">
    </div>

    <div class="filter-tabs">
        <button class="ftab active" data-filter="all">All</button>
        <button class="ftab" data-filter="vacant">Vacant</button>
        <button class="ftab" data-filter="inhouse">In House</button>
        <button class="ftab" data-filter="departure">Departure</button>
    </div>
</div>

{{-- Room grid --}}
@if($rooms->count())
<div class="rooms-grid" id="roomsGrid">
@foreach($rooms as $room)
    @php
        $state     = $room->display_state;
        $clearance = $room->activeClearance;
        $role      = auth()->user()->getRoleNames()->first();

        $cardClass = match($state['key']) {
            'vacant'  => 'st-vacant',
            'inhouse' => 'st-inhouse',
            'waiting' => 'st-waiting',
            'ready'   => 'st-ready',
            default   => 'st-departure',
        };
        $pillClass = match($state['key']) {
            'vacant'  => 'pv',
            'inhouse' => 'pi',
            'waiting' => 'pw',
            'ready'   => 'pr',
            default   => 'pd',
        };
    @endphp

    <div class="room-card {{ $cardClass }}"
         data-status="{{ $room->status }}"
         data-room="{{ $room->room_number }}">

        {{-- Header --}}
        <div class="card-header">
            <div class="room-num">{{ $room->room_number }}</div>
            <span class="s-pill {{ $pillClass }}">{{ $state['label'] }}</span>
        </div>

        {{-- Clearance checklist (departure only) --}}
        @if($room->status === 'departure' && $clearance)
        <div class="chk-list">
            @foreach(['housekeeping' => 'Housekeeping', 'maintenance' => 'Maintenance', 'it' => 'IT'] as $dept => $deptLabel)
                @php $cleared = $clearance->{$dept.'_status'} === 'cleared'; @endphp
                <div class="chk-item {{ $cleared ? 'done' : '' }}">
                    @if($cleared)
                        <svg class="chk-icon" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/>
                        </svg>
                    @else
                        <svg class="chk-icon" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                            <circle cx="12" cy="12" r="9"/>
                        </svg>
                    @endif
                    {{ $deptLabel }}
                </div>
            @endforeach
        </div>
        @endif

        {{-- Actions --}}
        <div class="card-actions">

            {{-- RECEPTION --}}
            @if($role === 'reception')
                @if($room->status !== 'vacant')
                <form method="POST" action="{{ route('rooms.setStatus', $room) }}" style="flex:1">
                    @csrf @method('PATCH')
                    <input type="hidden" name="status" value="vacant">
                    <button class="act-btn btn-v" style="width:100%">Vacant</button>
                </form>
                @endif
                @if($room->status !== 'inhouse')
                <form method="POST" action="{{ route('rooms.setStatus', $room) }}" style="flex:1">
                    @csrf @method('PATCH')
                    <input type="hidden" name="status" value="inhouse">
                    <button class="act-btn btn-i" style="width:100%">In House</button>
                </form>
                @endif
                @if($room->status !== 'departure')
                <form method="POST" action="{{ route('rooms.setStatus', $room) }}" style="flex:1">
                    @csrf @method('PATCH')
                    <input type="hidden" name="status" value="departure">
                    <button class="act-btn btn-d" style="width:100%">Departure</button>
                </form>
                @endif
            @endif

            {{-- HOUSEKEEPING --}}
            @if($role === 'housekeeping')
                @if($room->status === 'departure' && $clearance && $clearance->housekeeping_status === 'pending')
                    <form method="POST" action="{{ route('rooms.clear', [$room, 'housekeeping']) }}" style="flex:1">
                        @csrf @method('PATCH')
                        <button class="act-btn btn-c" style="width:100%">Mark Cleaned</button>
                    </form>
                @elseif($room->status === 'departure' && $clearance && $clearance->housekeeping_status === 'cleared')
                    <span class="cleared-label">✓ Cleaned by you</span>
                @else
                    <span class="no-action">No action needed</span>
                @endif
            @endif

            {{-- MAINTENANCE --}}
            @if($role === 'maintenance')
                @if($room->status === 'departure' && $clearance && $clearance->maintenance_status === 'pending')
                    <form method="POST" action="{{ route('rooms.clear', [$room, 'maintenance']) }}" style="flex:1">
                        @csrf @method('PATCH')
                        <button class="act-btn btn-c" style="width:100%">Mark Checked</button>
                    </form>
                @elseif($room->status === 'departure' && $clearance && $clearance->maintenance_status === 'cleared')
                    <span class="cleared-label">✓ Checked by you</span>
                @else
                    <span class="no-action">No action needed</span>
                @endif
            @endif

            {{-- IT --}}
            @if($role === 'it')
                @if($room->status === 'departure' && $clearance && $clearance->it_status === 'pending')
                    <form method="POST" action="{{ route('rooms.clear', [$room, 'it']) }}" style="flex:1">
                        @csrf @method('PATCH')
                        <button class="act-btn btn-c" style="width:100%">Mark Checked</button>
                    </form>
                @elseif($room->status === 'departure' && $clearance && $clearance->it_status === 'cleared')
                    <span class="cleared-label">✓ Checked by you</span>
                @else
                    <span class="no-action">No action needed</span>
                @endif
            @endif

            {{-- SUPERVISOR --}}
            @if($role === 'supervisor' && $room->status === 'departure' && $clearance)
                @php
                    $allDone = $clearance->housekeeping_status === 'cleared'
                        && $clearance->maintenance_status === 'cleared'
                        && $clearance->it_status === 'cleared';
                @endphp
                <form method="POST" action="{{ route('rooms.confirm', $room) }}" style="flex:1">
                    @csrf @method('PATCH')
                    <button class="act-btn btn-p" style="width:100%"
                        @unless($allDone) disabled title="All departments must clear first" @endunless>
                        Confirm Room
                    </button>
                </form>
            @endif

        </div>

    </div>
@endforeach
</div>
@else
<div class="empty-state">
    <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1">
        <path stroke-linecap="round" stroke-linejoin="round" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16M3 21h18M9 21v-3.5A1.5 1.5 0 0110.5 16h3a1.5 1.5 0 011.5 1.5V21"/>
    </svg>
    <p>No rooms yet. Add rooms from the Manage Rooms page.</p>
</div>
@endif

@endsection

@push('scripts')
<script>
    const tabs   = document.querySelectorAll('.ftab');
    const cards  = document.querySelectorAll('.room-card');
    const search = document.getElementById('roomSearch');

    tabs.forEach(t => t.addEventListener('click', () => {
        tabs.forEach(x => x.classList.remove('active'));
        t.classList.add('active');
        filter();
    }));

    search.addEventListener('input', filter);

    function filter() {
        const f = document.querySelector('.ftab.active').dataset.filter;
        const q = search.value.toLowerCase().trim();
        cards.forEach(c => {
            const statusOk = f === 'all' || c.dataset.status === f;
            const searchOk = !q || c.dataset.room.toLowerCase().includes(q);
            c.style.display = (statusOk && searchOk) ? '' : 'none';
        });
    }
</script>
@endpush