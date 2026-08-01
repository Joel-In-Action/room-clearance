{{-- resources/views/dashboard/index.blade.php --}}
@extends('layouts.normal')

@section('title', 'Room Board')

@push('styles')
<style>
    /* ── Stats (single row, 6 columns) ── */
    .stats-row {
        display: grid;
        grid-template-columns: repeat(7, 1fr);
        gap: 10px;
        margin-bottom: 22px;
    }
    .stat-card {
        background: var(--surface);
        border: 1px solid var(--border);
        border-radius: var(--radius);
        padding: 13px 15px;
        position: relative; overflow: hidden;
    }
    .stat-card::before {
        content: '';
        position: absolute; top: 0; left: 0; right: 0;
        height: 3px;
    }
    .stat-card.s-total::before      { background: var(--surface-2); }
    .stat-card.s-vacant::before     { background: var(--vacant); }
    .stat-card.s-inhouse::before    { background: var(--inhouse); }
    .stat-card.s-departure::before  { background: var(--departure); }
    .stat-card.s-waiting::before    { background: var(--waiting); }
    .stat-card.s-confirmed::before  { background: var(--confirmed); }
    .stat-card.s-undermaintenance::before { background: var(--undermaintenance); }

    .stat-val { font-size: 26px; font-weight: 700; font-family: 'JetBrains Mono', monospace; line-height: 1; color: var(--text); }
    .stat-lbl { font-size: 9px; font-weight: 600; text-transform: uppercase; letter-spacing: .08em; color: var(--text-dim); margin-top: 5px; white-space: nowrap; }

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

    /* .filter-tabs { display: flex; background: var(--surface); border: 1px solid var(--border); border-radius: 8px; padding: 3px; gap: 2px; } */
    .filter-tabs {
        display: flex;
        background: var(--surface);
        border: 1px solid var(--border);
        border-radius: 8px;
        padding: 3px;
        gap: 2px;
        overflow-x: auto;
        -webkit-overflow-scrolling: touch;
        scrollbar-width: none; /* Firefox */
        max-width: 100%;
    }
    .filter-tabs::-webkit-scrollbar {
        display: none; /* Chrome/Safari */
    }

    .ftab {
        padding: 5px 13px;
        border-radius: 6px;
        font-size: 12px;
        font-weight: 600;
        color: var(--text-muted);
        cursor: pointer;
        border: none;
        background: none;
        font-family: inherit;
        transition: background .15s, color .15s;
        white-space: nowrap;
        flex-shrink: 0;
    }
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
    .room-card.st-confirmed { border-left-color: var(--confirmed); }
    .room-card.st-undermaintenance { border-left-color: var(--undermaintenance); }

    .card-header { display: flex; align-items: flex-start; justify-content: space-between; gap: 8px; }
    .info-btn {
    background: var(--surface-2);
    border: 1px solid var(--border);
    color: var(--text-muted);
    border-radius: 6px;
    width: 26px; height: 26px;
    display: flex; align-items: center; justify-content: center;
    cursor: pointer;
    flex-shrink: 0;
    }
    .info-btn:hover { color: var(--accent); border-color: var(--accent); }

    .comment-modal {
        display: none;
        position: fixed;
        inset: 0;
        background: rgba(0,0,0,.6);
        z-index: 999;
    }
    .comment-modal-content {
        width: 420px;
        max-width: 90%;
        margin: 100px auto;
        background: var(--surface);
        border: 1px solid var(--border);
        border-radius: 12px;
        padding: 20px;
    }
    .comment-modal-header {
        display: flex; justify-content: space-between; align-items: center;
        margin-bottom: 16px;
    }
    .comment-modal-header button {
        background: none; border: none; color: var(--text-muted);
        font-size: 18px; cursor: pointer;
    }
    .comment-list {
        list-style: disc;
        padding-left: 20px;
        margin: 8px 0;
        font-size: 14px;
        color: var(--text);
    }


    .room-num    { font-family: 'JetBrains Mono', monospace; font-size: 22px; font-weight: 600; color: var(--text); line-height: 1; }

    .s-pill { font-size: 10px; font-weight: 700; text-transform: uppercase; letter-spacing: .07em; padding: 3px 9px; border-radius: 20px; white-space: nowrap; flex-shrink: 0; }
    .s-pill.pv { background: rgba(34,197,94,.15);  color: #86efac; }
    .s-pill.pi { background: rgba(59,130,246,.15); color: #93c5fd; }
    .s-pill.pd { background: rgba(239,68,68,.15);  color: #fca5a5; }
    .s-pill.pw { background: rgba(245,158,11,.15); color: #fde68a; }
    .s-pill.pr { background: rgba(168,85,247,.15); color: #d8b4fe; }
    .s-pill.pc { background: rgba(20,184,166,.15); color: #5eead4; }
    .s-pill.pu { background: rgba(249,115,22,.15); color: #fdba74; }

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
    .btn-u { background: rgba(249,115,22,.12); color: #fdba74; border-color: rgba(249,115,22,.2); }

    .no-action     { font-size: 11px; color: var(--text-dim);  width: 100%; text-align: center; padding: 4px 0; }
    .cleared-label { font-size: 11px; color: var(--vacant);    width: 100%; text-align: center; padding: 4px 0; }

    /* ── Empty ── */
    .empty-state { text-align: center; padding: 60px 20px; color: var(--text-dim); }
    .empty-state svg { width: 44px; height: 44px; margin: 0 auto 14px; display: block; opacity: .4; }
    .empty-state p   { font-size: 14px; }

    /* ── Responsive: collapse to 3-col on narrow screens ── */
    @media (max-width: 900px) {
        .stats-row { grid-template-columns: repeat(3, 1fr); }
    }
    @media (max-width: 520px) {
        .stats-row { grid-template-columns: repeat(2, 1fr); }
    }
    @media (max-width: 600px) {
        .toolbar { flex-direction: column; align-items: stretch; }
        .filter-tabs { width: 100%; }
    }
</style>
@endpush

@section('content')

{{-- Stats — single row, 6 columns --}}
<div class="stats-row">
    <div class="stat-card s-total">
        <div class="stat-val">{{ $stats['total'] }}</div>
        <div class="stat-lbl">Total Rooms</div>
    </div>
    <div class="stat-card s-undermaintenance">
        <div class="stat-val" style="color:var(--undermaintenance)">{{ $stats['undermaintenance'] }}</div>
        <div class="stat-lbl">Under Maintenance</div>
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
        <div class="stat-lbl">Departure</div>
    </div>
    <div class="stat-card s-waiting">
        <div class="stat-val" style="color:var(--waiting)">{{ $stats['awaiting_supervisor'] }}</div>
        <div class="stat-lbl">Awaiting Sup.</div>
    </div>
    <div class="stat-card s-confirmed">
        <div class="stat-val" style="color:var(--confirmed)">{{ $stats['confirmed'] }}</div>
        <div class="stat-lbl">Room Ready</div>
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
        <button class="ftab" data-filter="undermaintenance">Under Maintenance</button>
        <button class="ftab" data-filter="vacant">Vacant</button>
        <button class="ftab" data-filter="arrival">Arrival</button>
        <button class="ftab" data-filter="inhouse">In House</button>
        <button class="ftab" data-filter="departure">Departure</button>
        <button class="ftab" data-filter="confirmed">Room Ready</button>
    </div>
</div>

{{-- Room grid --}}
@forelse($roomsByFloor as $floor => $rooms)
<div class="floor-section" data-floor="{{ $floor }}">
    <div class="floor-label">
        <span>{{ $floor }}</span>
        <hr>
    </div>

    <div class="rooms-grid">
    @foreach($rooms as $room)
        @php
            $clearance = $room->latestClearance ?? $room->activeClearance;
            $status    = $clearance ? $clearance->status : 'vacant';
            $state     = $room->display_state;
            $role      = auth()->user()->role;

            $cardClass = match($state['key']) {
                'vacant'    => 'st-vacant',
                'undermaintenance' => 'st-undermaintenance',
                'inhouse'   => 'st-inhouse',
                'waiting'   => 'st-waiting',
                'ready'     => 'st-ready',
                'confirmed' => 'st-confirmed',
                default     => 'st-departure',
            };
            $pillClass = match($state['key']) {
                'vacant'    => 'pv',
                'undermaintenance' => 'pu',
                'inhouse'   => 'pi',
                'waiting'   => 'pw',
                'ready'     => 'pr',
                'confirmed' => 'pc',
                default     => 'pd',
            };
        @endphp

        <div class="room-card {{ $cardClass }}"
             data-status="{{ $status }}"
             data-state="{{ $state['key'] }}"
             data-room="{{ $room->room_number }}">

            {{-- Header --}}
            <!-- <div class="card-header">
                <div class="room-num">{{ $room->room_number }}</div>
                <span class="s-pill {{ $pillClass }}">{{ $state['label'] }}</span>
            </div> -->
            <div class="card-header">
            <div class="room-num">{{ $room->room_number }}</div>
            <div style="display:flex; align-items:center; gap:6px;">
                <button
                    type="button"
                    class="info-btn"
                    title="Room comments"
                    onclick="openCommentModal({{ Js::from($room->comment ?? '') }}, {{ Js::from($room->room_number) }})">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" width="16" height="16">
                        <circle cx="12" cy="12" r="10"/>
                        <line x1="12" y1="16" x2="12" y2="12"/>
                        <line x1="12" y1="8" x2="12.01" y2="8"/>
                    </svg>
                </button>
                <span class="s-pill {{ $pillClass }}">{{ $state['label'] }}</span>
            </div>
        </div>

        {{-- Clearance checklist --}}
        @if(in_array($status, ['departure', 'vacant', 'undermaintenance', 'arrival']) && $clearance)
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
            @if($role === 'reception' || $role === 'manager')
                @if($status !== 'vacant')
                <form method="POST" action="{{ route('rooms.setStatus', $room) }}" style="flex:1">
                    @csrf @method('PATCH')
                    <input type="hidden" name="status" value="vacant">
                    <button class="act-btn btn-v" style="width:100%">Vacant</button>
                </form>
                @endif
                @if($status !== 'inhouse')
                <form method="POST" action="{{ route('rooms.setStatus', $room) }}" style="flex:1">
                    @csrf @method('PATCH')
                    <input type="hidden" name="status" value="inhouse">
                    <button class="act-btn btn-i" style="width:100%">In House</button>
                </form>
                @endif
                @if($status !== 'departure')
                <form method="POST" action="{{ route('rooms.setStatus', $room) }}" style="flex:1">
                    @csrf @method('PATCH')
                    <input type="hidden" name="status" value="departure">
                    <button class="act-btn btn-d" style="width:100%">Departure</button>
                </form>
                @endif
                @if($status !== 'undermaintenance')
                <form method="POST" action="{{ route('rooms.setStatus', $room) }}" style="flex:1">
                    @csrf @method('PATCH')
                    <input type="hidden" name="status" value="undermaintenance">
                    <button class="act-btn btn-u" style="width:100%">Under Maintenance</button>
                </form>
                @endif
                @if($status !== 'arrival')
                <form method="POST" action="{{ route('rooms.setStatus', $room) }}" style="flex:1">
                    @csrf @method('PATCH')
                    <input type="hidden" name="status" value="arrival">
                    <button class="act-btn btn-p" style="width:100%">Arrival</button>
                </form>
                @endif
            @endif

            {{-- HOUSEKEEPING --}}
            @if($role === 'housekeeping' || $role === 'manager')
                @if(in_array($status, ['departure', 'vacant', 'undermaintenance', 'arrival']) && $clearance && $clearance->housekeeping_status === 'pending')
                    <form method="POST" action="{{ route('rooms.clear', [$room, 'housekeeping']) }}" style="flex:1">
                        @csrf @method('PATCH')
                        <button class="act-btn btn-c" style="width:100%">Mark Cleaned</button>
                    </form>
                @elseif(in_array($status, ['departure', 'vacant', 'undermaintenance', 'arrival']) && $clearance && $clearance->housekeeping_status === 'cleared')
                    <span class="cleared-label">✓ Cleaned</span>
                @else
                    <span class="no-action">No action needed</span>
                @endif
            @endif

            {{-- MAINTENANCE --}}
            @if($role === 'maintenance' || $role === 'manager')
                @if(in_array($status, ['departure', 'vacant', 'undermaintenance', 'arrival']) && $clearance && $clearance->maintenance_status === 'pending')
                    <form method="POST" action="{{ route('rooms.clear', [$room, 'maintenance']) }}" style="flex:1">
                        @csrf @method('PATCH')
                        <button class="act-btn btn-c" style="width:100%">Mark Checked</button>
                    </form>
                @elseif(in_array($status, ['departure', 'vacant', 'undermaintenance', 'arrival']) && $clearance && $clearance->maintenance_status === 'cleared')
                    <span class="cleared-label">✓ Checked</span>
                @else
                    <span class="no-action">No action needed</span>
                @endif
            @endif

            {{-- IT --}}
            @if($role === 'it' || $role === 'manager')
                @if(in_array($status, ['departure', 'vacant', 'undermaintenance', 'arrival']) && $clearance && $clearance->it_status === 'pending')
                    <form method="POST" action="{{ route('rooms.clear', [$room, 'it']) }}" style="flex:1">
                        @csrf @method('PATCH')
                        <button class="act-btn btn-c" style="width:100%">Mark Checked</button>
                    </form>
                @elseif(in_array($status, ['departure', 'vacant', 'undermaintenance', 'arrival']) && $clearance && $clearance->it_status === 'cleared')
                    <span class="cleared-label">✓ Checked</span>
                @else
                    <span class="no-action">No action needed</span>
                @endif
            @endif

            {{-- SUPERVISOR --}}
            @if($role === 'supervisor' && in_array($status, ['departure', 'vacant', 'undermaintenance', 'arrival']) && $clearance || $role === 'manager')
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

            {{-- Confirmed rooms — no further action for any role --}}
            @if($status === 'confirmed')
                <span class="cleared-label">✓ Room confirmed</span>
            @endif

        </div>

        </div>
    @endforeach
    </div>
</div>
@empty
<div class="empty-state">
    <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1">
        <path stroke-linecap="round" stroke-linejoin="round" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16M3 21h18M9 21v-3.5A1.5 1.5 0 0110.5 16h3a1.5 1.5 0 011.5 1.5V21"/>
    </svg>
    <p>No rooms yet. Add rooms from the Manage Rooms page.</p>
</div>
@endforelse

<div id="commentModal" class="comment-modal">
    <div class="comment-modal-content">
        <div class="comment-modal-header">
            <h3 id="commentModalTitle">Room Notes</h3>
            <button type="button" onclick="closeCommentModal()">✕</button>
        </div>

        <ul id="commentDisplayList" class="comment-list"></ul>
        <p id="commentEmptyMsg" class="no-action" style="display:none;">No comments yet.</p>
    </div>
</div>
@endsection

@push('scripts')
<script>
    const commentModal  = document.getElementById('commentModal');
    const commentTitle  = document.getElementById('commentModalTitle');
    const displayList   = document.getElementById('commentDisplayList');
    const emptyMsg      = document.getElementById('commentEmptyMsg');

    function openCommentModal(commentText, roomNumber) {
        commentTitle.textContent = 'Room ' + roomNumber + ' — Notes';
        const lines = commentText.split('\n').filter(l => l.trim() !== '');

        displayList.innerHTML = lines.map(l => `<li>${l.replace(/</g,'&lt;')}</li>`).join('');
        emptyMsg.style.display = lines.length ? 'none' : 'block';

        commentModal.style.display = 'block';
    }

    function closeCommentModal() {
        commentModal.style.display = 'none';
    }

    window.addEventListener('click', (e) => {
        if (e.target === commentModal) closeCommentModal();
    });

// kjsfkdjsfhdkjfhdjfhdsjk
    const tabs   = document.querySelectorAll('.ftab');
    const cards  = document.querySelectorAll('.room-card');
    const floors = document.querySelectorAll('.floor-section');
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
            // Match either the raw DB status OR the display state key (handles 'confirmed')
            const s = c.dataset.status;
            const k = c.dataset.state;
            const statusOk = f === 'all' || s === f || k === f;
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