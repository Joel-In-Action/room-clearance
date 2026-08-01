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

<div class="detail-card">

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

                <ul id="bulletEditor" class="comment-editor" contenteditable="true">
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
                <button type="submit" class="btn-save-comment">Save Notes</button>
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

<script>
    const editor = document.getElementById('bulletEditor');
    const hidden = document.getElementById('commentHidden');
    const form   = document.getElementById('commentForm');

    if (editor) {
        editor.addEventListener('keydown', (e) => {
            if (e.key === 'Enter') {
                e.preventDefault();
                const li = document.createElement('li');
                editor.appendChild(li);

                const range = document.createRange();
                const sel = window.getSelection();
                range.setStart(li, 0);
                range.collapse(true);
                sel.removeAllRanges();
                sel.addRange(range);
            }
        });

        form.addEventListener('submit', () => {
            const lines = [...editor.querySelectorAll('li')]
                .map(li => li.textContent.trim())
                .filter(line => line !== '');
            hidden.value = lines.join('\n');
        });
    }
</script>

@endsection