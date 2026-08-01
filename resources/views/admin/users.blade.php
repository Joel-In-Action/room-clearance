@extends('layouts.normal')

@section('title', 'Users')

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

.btn-add{
    background:var(--accent);
    color:#fff;
    border:none;
    padding:10px 16px;
    border-radius:8px;
    cursor:pointer;
    font-weight:600;
}

.btn-add:hover{
    opacity:.9;
}

.table-card{
    background:var(--surface);
    border:1px solid var(--border);
    border-radius:var(--radius);
    overflow-x:auto;
    overflow-y:hidden;
    -webkit-overflow-scrolling:touch;
}

.user-table{
    width:100%;
    min-width:700px;
    border-collapse:collapse;
}

.user-table th{
    text-align:left;
    padding:14px;
    font-size:12px;
    font-weight:600;
    text-transform:uppercase;
    color:var(--text-muted);
    border-bottom:1px solid var(--border);
    white-space:nowrap;
}

.user-table td{
    padding:14px;
    border-bottom:1px solid var(--border);
    white-space:nowrap;
}

.user-table tbody tr{
    transition:.2s;
}

.user-table tbody tr:hover{
    background:var(--surface-2);
}

.role-badge{
    display:inline-flex;
    align-items:center;
    justify-content:center;
    padding:6px 12px;
    border-radius:999px;
    background:rgba(59,130,246,.15);
    color:#60a5fa;
    font-size:12px;
    font-weight:600;
}

.empty-state{
    text-align:center;
    padding:40px;
    color:var(--text-muted);
}

.mobile-scroll-hint{
    display:none;
    margin-bottom:10px;
    font-size:12px;
    color:var(--text-muted);
}

.modal{
    display:none;
    position:fixed;
    inset:0;
    background:rgba(0,0,0,.6);
    z-index:999;
    overflow:auto;
}

.modal-content{
    width:500px;
    max-width:95%;
    margin:60px auto;
    background:var(--surface);
    border:1px solid var(--border);
    border-radius:12px;
    padding:20px;
}

.modal-title{
    font-size:20px;
    font-weight:700;
    margin-bottom:20px;
}

.form-group{
    margin-bottom:16px;
}

.form-group label{
    display:block;
    margin-bottom:6px;
    font-size:13px;
    color:var(--text-muted);
}

.form-group input,
.form-group select{
    width:100%;
    padding:10px 12px;
    border:1px solid var(--border);
    border-radius:8px;
    background:var(--surface);
    color:var(--text);
}

.modal-actions{
    display:flex;
    gap:12px;
    margin-top:20px;
}

.modal-actions button{
    flex:1;
}

.btn-close{
    background:#6b7280;
}

@media (max-width:768px){

    .page-header{
        flex-direction:column;
        align-items:stretch;
        gap:12px;
    }

    .page-title{
        font-size:20px;
    }

    .btn-add{
        width:100%;
    }

    .mobile-scroll-hint{
        display:block;
    }

    .user-table{
        min-width:750px;
    }

    .modal-content{
        width:95%;
        margin:20px auto;
    }
}

.action-dropdown {
    position: relative;
    display: inline-block;
}

.btn-kebab {
    background: none;
    border: 1px solid var(--border);
    border-radius: 8px;
    width: 32px;
    height: 32px;
    display: flex;
    align-items: center;
    justify-content: center;
    color: var(--text-muted);
    cursor: pointer;
}
.btn-kebab:hover {
    background: var(--surface-2);
    color: var(--text);
}

.dropdown-menu {
    display: none;
    position: absolute;
    right: 0;
    top: calc(100% + 4px);
    background: var(--surface);
    border: 1px solid var(--border);
    border-radius: 8px;
    min-width: 120px;
    box-shadow: 0 6px 20px rgba(0,0,0,.3);
    z-index: 50;
    overflow: hidden;
}
.dropdown-menu.open {
    display: block;
}

.dropdown-item {
    display: block;
    width: 100%;
    text-align: left;
    padding: 10px 14px;
    font-size: 13px;
    color: var(--text);
    background: none;
    border: none;
    cursor: pointer;
    text-decoration: none;
}
.dropdown-item:hover {
    background: var(--surface-2);
}
.dropdown-item-danger {
    color: #fca5a5;
}
.dropdown-item-danger:hover {
    background: rgba(239,68,68,.1);
}
</style>
@if(session('success'))
    <div class="alert alert-success">
        {{ session('success') }}
    </div>
@endif
<div class="page-header">

    <div class="page-title">
        Users
    </div>

    <button type="button"
            class="btn-add"
            onclick="openModal()">
        + Add User
    </button>

</div>

<div class="mobile-scroll-hint">
    ← Swipe horizontally to view all columns →
</div>

<div class="table-card">

    <table class="user-table">

        <thead>
            <tr>
                <th>Name</th>
                <th>Email</th>
                <th>Role</th>
                <th>Actions</th>
            </tr>
        </thead>

        <tbody>

            @forelse($users as $user)

                <tr>

                    <td>
                        {{ $user->name }}
                    </td>

                    <td>
                        {{ $user->email }}
                    </td>

                    <td>
                        <span class="role-badge">
                            {{ ucfirst($user->role) }}
                        </span>
                    </td>

                    <td style="position:relative;">
                        <div class="action-dropdown">
                            <button type="button" class="btn-kebab" onclick="toggleDropdown(this, event)">
                                <svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2">
                                    <circle cx="12" cy="5" r="1.5"/>
                                    <circle cx="12" cy="12" r="1.5"/>
                                    <circle cx="12" cy="19" r="1.5"/>
                                </svg>
                            </button>

                            <div class="dropdown-menu">
                                <a href="/user/edit/{{ $user->id }}" class="dropdown-item">Edit</a>

                                <form action="/user/{{ $user->id }}" method="POST" style="margin:0;">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit"
                                            class="dropdown-item dropdown-item-danger"
                                            onclick="return confirm('Are you sure?')">
                                        Delete
                                    </button>
                                </form>
                            </div>
                        </div>
                    </td>

                </tr>

            @empty

                <tr>
                    <td colspan="4">
                        <div class="empty-state">
                            No users found.
                        </div>
                    </td>
                </tr>

            @endforelse

        </tbody>

    </table>

</div>

<div id="userModal" class="modal">

    <div class="modal-content">

        <div class="modal-title">
            Create User
        </div>

        <form method="POST"
              action="{{ route('users.store') }}">

            @csrf

            <div class="form-group">
                <label>Name</label>
                <input type="text"
                       name="name"
                       required>
            </div>

            <div class="form-group">
                <label>Email</label>
                <input type="email"
                       name="email"
                       required>
            </div>

            <div class="form-group">
                <label>Password</label>
                <input type="password"
                       name="password"
                       required>
            </div>

            <div class="form-group">
                <label>Role</label>

                <select name="role" required>
                    <option value="reception">Reception</option>
                    <option value="manager">Manager</option>
                    <option value="housekeeping">Housekeeping</option>
                    <option value="maintenance">Maintenance</option>
                    <option value="it">IT</option>
                    <option value="supervisor">Supervisor</option>
                    <option value="admin">Admin</option>
                </select>
            </div>

            <div class="modal-actions">

                <button type="submit"
                        class="btn-add">
                    Save User
                </button>

                <button type="button"
                        class="btn-add btn-close"
                        onclick="closeModal()">
                    Close
                </button>

            </div>

        </form>

    </div>

</div>

<script>
    function toggleDropdown(btn, event) {
    event.stopPropagation();
    const menu = btn.nextElementSibling;
    const isOpen = menu.classList.contains('open');

    // Close any other open dropdowns first
    document.querySelectorAll('.dropdown-menu.open').forEach(m => m.classList.remove('open'));

    if (!isOpen) menu.classList.add('open');
}

document.addEventListener('click', () => {
    document.querySelectorAll('.dropdown-menu.open').forEach(m => m.classList.remove('open'));
});


function openModal()
{
    document.getElementById('userModal').style.display = 'block';
}

function closeModal()
{
    document.getElementById('userModal').style.display = 'none';
}

window.onclick = function(event)
{
    let modal = document.getElementById('userModal');

    if(event.target === modal)
    {
        closeModal();
    }
}
</script>

@endsection