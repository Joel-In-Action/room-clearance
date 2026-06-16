@extends('layouts.normal')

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

.btn-add-room{
    background:var(--accent);
    color:#fff;
    border:none;
    padding:10px 16px;
    border-radius:8px;
    cursor:pointer;
    font-weight:600;
}

////
.modal{
    display:none;
    position:fixed;
    inset:0;
    background:rgba(0,0,0,.6);
    z-index:999;
}

.modal-content{
    width:400px;
    max-width:90%;
    margin:100px auto;
    background:var(--surface);
    border:1px solid var(--border);
    border-radius:12px;
    padding:20px;
}

.modal-header{
    display:flex;
    justify-content:space-between;
    align-items:center;
    margin-bottom:20px;
}

.modal-header button{
    background:none;
    border:none;
    color:white;
    font-size:18px;
    cursor:pointer;
}

.form-group{
    margin-bottom:15px;
}

.form-group label{
    display:block;
    margin-bottom:6px;
    font-size:13px;
}

.form-group input{
    width:100%;
    padding:10px;
    border:1px solid var(--border);
    background:var(--surface-2);
    color:white;
    border-radius:8px;
}

.btn-save{
    width:100%;
    padding:10px;
    border:none;
    background:var(--accent);
    color:white;
    border-radius:8px;
    cursor:pointer;
}

/* Add to your CSS */
.modal {
    display: none;
    position: fixed;
    inset: 0;
    background: rgba(0,0,0,0.6);
    z-index: 999;
    /* Optional: add transition for smoothness */
    transition: opacity 0.3s ease;
}

.modal-content {
    width: 400px;
    max-width: 90%;
    margin: 100px auto;
    border: 1px solid var(--border);
    border-radius: 12px;
    padding: 20px;
    /* Add box-shadow for better visibility */
    box-shadow: 0 4px 8px rgba(0,0,0,0.2);
}
</style>

<div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:20px;">
    <h2 style="font-size:20px;">Rooms</h2>

    <button onclick="openModal()" class="btn-add-room">
        + Add Room
    </button>
</div>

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

        <a href="{{ route('rooms.show', $room->id) }}"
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

<div id="roomModal" class="modal">

    <div class="modal-content">

        <div class="modal-header">
            <h3>Add New Room</h3>

            <button type="button" onclick="closeModal()">
                ✕
            </button>
        </div>

        <form action="{{ route('rooms.store') }}" method="POST">
            @csrf

            <div class="form-group">
                <label>Room Name / Number</label>

                <input
                    type="text"
                    name="room_number"
                    required
                    placeholder="Example: 101">
            </div>

            <button type="submit" class="btn-save">
                Save Room
            </button>

        </form>

    </div>

</div>


<script>
    function openModal() {
        document.getElementById('roomModal').style.display = 'block';
    }

    function closeModal() {
        document.getElementById('roomModal').style.display = 'none';
    }

    window.onclick = function(event) {
        let modal = document.getElementById('roomModal');

        if(event.target === modal) {
            modal.style.display = 'none';
        }
    }
</script>
@endsection