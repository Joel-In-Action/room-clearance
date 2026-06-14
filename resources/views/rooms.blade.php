@extends('dashboard.adminDashboard')

@section('title', 'Room Board')

@section('content')

<style>
.room-grid{
    display:grid;
    grid-template-columns:repeat(auto-fill,minmax(180px,1fr));
    gap:16px;
}

.room-card{
    background:var(--surface);
    border:1px solid var(--border);
    border-radius:var(--radius);
    padding:16px;
    text-decoration:none;
    color:inherit;
    transition:.2s;
}

.room-card:hover{
    transform:translateY(-2px);
    border-color:var(--accent);
}

.room-number{
    font-size:24px;
    font-weight:700;
}

.room-type{
    color:var(--text-muted);
    font-size:13px;
    margin-top:4px;
}

.room-status{
    margin-top:14px;
    display:inline-flex;
    align-items:center;
    gap:8px;
    font-size:12px;
    font-weight:600;
}

.status-dot{
    width:10px;
    height:10px;
    border-radius:50%;
}
</style>

<div class="room-grid">

    @foreach($rooms as $room)

        @php
            $colors = [
                'vacant' => 'var(--vacant)',
                'in_house' => 'var(--inhouse)',
                'departure' => 'var(--departure)',
                'awaiting' => 'var(--waiting)',
                'ready' => 'var(--ready)',
            ];
        @endphp

        <a href="{{ route('rooms.show',$room->id) }}"
           class="room-card">

            <div class="room-number">
                {{ $room->room_number }}
            </div>

            <div class="room-type">
                {{ $room->room_type }}
            </div>

            <div class="room-status">
                <span class="status-dot"
                      style="background:{{ $colors[$room->status] ?? '#999' }}">
                </span>

                {{ ucwords(str_replace('_',' ',$room->status)) }}
            </div>

        </a>

    @endforeach

</div>

@endsection