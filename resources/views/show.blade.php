@extends('layouts.normal')

@section('title', 'Room '.$room->room_number)

@section('content')

<style>
.detail-card{
    background:var(--surface);
    border:1px solid var(--border);
    border-radius:var(--radius);
    padding:24px;
}

.detail-grid{
    display:grid;
    grid-template-columns:1fr 1fr;
    gap:20px;
}

.detail-item{
    padding:12px;
    background:var(--surface-2);
    border-radius:8px;
}

.label{
    font-size:11px;
    text-transform:uppercase;
    color:var(--text-muted);
}

.value{
    margin-top:6px;
    font-size:15px;
    font-weight:600;
}
</style>

<div class="detail-card">

    <h2>
        Room {{ $room->room_number }}
    </h2>

    <br>

    <div class="detail-grid">

        <div class="detail-item">
            <div class="label">Room Type</div>
            <div class="value">{{ $room->room_type }}</div>
        </div>

        <div class="detail-item">
            <div class="label">Status</div>
            <div class="value">{{ $room->status }}</div>
        </div>

        <div class="detail-item">
            <div class="label">Guest</div>
            <div class="value">
                {{ $room->guest_name ?? 'No Guest' }}
            </div>
        </div>

        <div class="detail-item">
            <div class="label">Check Out</div>
            <div class="value">
                {{ $room->checkout_date ?? '-' }}
            </div>
        </div>

    </div>

</div>

@endsection