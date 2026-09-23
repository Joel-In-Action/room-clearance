@extends('layouts.normal')

@section('title', 'Rooms Comments')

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

.comment-section{
    margin-top:24px;
    padding-top:20px;
    border-top:1px solid var(--border);
}

.comment-list, .comment-editor {
    list-style: disc;
    padding-left: 20px;
    margin: 8px 0;
    font-size: 14px;
    color: var(--text-muted);
}

.comment-editor {
    border: 1px solid var(--border);
    border-radius: 8px;
    padding: 10px 10px 10px 26px;
    min-height: 60px;
    background: var(--surface-2);
    outline: none;
    color: var(--text);
}

.comment-editor li { margin-bottom: 4px; }

.btn-save-comment{
    margin-top:10px;
    padding:8px 16px;
    border:none;
    background:var(--accent);
    color:#fff;
    border-radius:8px;
    cursor:pointer;
    font-weight:600;
    font-size:13px;
}
</style>
<style>
.room-grid{
    display:grid;
    grid-template-columns:repeat(auto-fill,minmax(300px,1fr));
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


        <div class="detail-card room-card">

            <h2>
                Room {{ $room->room_number }}
            </h2>

            <br>

            <div class="detail-grid">

                <div class="detail-item">
                    <div class="label">Status</div>
                    <div class="value">{{ $room->status }}</div>
                </div>

            </div>

            <div class="comment-section">
                <div class="label">Manager Notes</div>

                @if(in_array(auth()->user()->role, ['admin', 'manager']))
                    <form method="POST" action="{{ route('rooms.updateComment', $room) }}" id="commentForm">
                        @csrf @method('PATCH')

                        <ul id="bulletEditor" class="comment-editor" contenteditable="false">
                            @if($room->comment)
                                @foreach(explode("\n", $room->comment) as $line)
                                    @if(trim($line) !== '')
                                        <li>{{ $line }}</li>
                                    @endif
                                @endforeach
                            @else
                                <li></li>
                            @endif
                        </ul>

                        <textarea name="comment" id="commentHidden" style="display:none"></textarea>
                    </form>
                @else
                    @if($room->comment)
                        <ul class="comment-list">
                            @foreach(explode("\n", $room->comment) as $line)
                                @if(trim($line) !== '')
                                    <li>{{ $line }}</li>
                                @endif
                            @endforeach
                        </ul>
                    @else
                        <div class="value" style="color:var(--text-muted);font-weight:400;">No notes yet.</div>
                    @endif
                @endif
            </div>

        </div>
    @endforeach

</div>
@endsection
