@extends('layouts.normal')

@section('title', 'Users')

@section('content')

<style>
.page-header{
    display:flex;
    justify-content:space-between;
    align-items:center;
    margin-bottom:20px;
}

.btn-add{
    background:var(--accent);
    color:white;
    border:none;
    padding:10px 16px;
    border-radius:8px;
    cursor:pointer;
}

.table-card{
    background:var(--surface);
    border:1px solid var(--border);
    border-radius:var(--radius);
    overflow:hidden;
}

.user-table{
    width:100%;
    border-collapse:collapse;
}

.user-table th{
    text-align:left;
    padding:14px;
    font-size:12px;
    color:var(--text-muted);
    border-bottom:1px solid var(--border);
}

.user-table td{
    padding:14px;
    border-bottom:1px solid var(--border);
}

.action-btn{
    padding:6px 10px;
    border:none;
    border-radius:6px;
    cursor:pointer;
    margin-right:4px;
}

.edit-btn{
    background:#2563eb;
    color:white;
}

.delete-btn{
    background:#dc2626;
    color:white;
}

.modal{
    display:none;
    position:fixed;
    inset:0;
    background:rgba(0,0,0,.6);
    z-index:999;
}

.modal-content{
    width:500px;
    max-width:95%;
    margin:80px auto;
    background:var(--surface);
    border-radius:12px;
    padding:20px;
}

.form-group{
    margin-bottom:15px;
}

.form-group label{
    display:block;
    margin-bottom:6px;
}

.form-group input,
.form-group select{
    width:100%;
    padding:10px;
    border:1px solid var(--border);
    border-radius:8px;
}
</style>

<div class="page-header">
    <h2>Users</h2>

    <button class="btn-add" onclick="openModal()">
        + Add User
    </button>
</div>

<div class="table-card">

    <table class="user-table">

        <thead>
            <tr>
                <th>Name</th>
                <th>Email</th>
                <th>Role</th>
                <!-- <th width="180">Actions</th> -->
            </tr>
        </thead>

        <tbody>

        @forelse($users as $user)

            <tr>
                <td>{{ $user->name }}</td>

                <td>{{ $user->email }}</td>

                <td>
                    <span class="role-badge">
                        {{ ucfirst($user->role) }}
                    </span>
                </td>

                <td>

                    <!-- <a href="{{ route('users.edit',$user) }}"
                       class="action-btn edit-btn">
                        Edit
                    </a> -->

                    <form action="{{ route('users.destroy',$user) }}"
                          method="POST"
                          style="display:inline">

                        @csrf
                        @method('DELETE')

                        <!-- <button class="action-btn delete-btn">
                            Delete
                        </button> -->

                    </form>

                </td>
            </tr>

        @empty

            <tr>
                <td colspan="4">
                    No users found.
                </td>
            </tr>

        @endforelse

        </tbody>

    </table>

</div>

<div id="userModal" class="modal">

    <div class="modal-content">
        <div id="userModal" class="modal">
            <div class="modal-content" style="position:relative;">
                
            </div>
        </div>

        <h3>Create User</h3>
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
                    <option value="housekeeping">Housekeeping</option>
                    <option value="maintenance">Maintenance</option>
                    <option value="it">IT</option>
                    <option value="supervisor">Supervisor</option>
                </select>
            </div>

            <div style="display:flex;justify-content:space-between;align-items:center;margin-top:20px;">
                <button class="btn-add"
                    style="width:45%">
                Save User
            </button>
            <button class="btn-add"
                    style="width:45%" onclick="closeModal()">Close</button>
            </div>

        </form>

    </div>

</div>

<script>
function closeModal() {
    document.getElementById('userModal').style.display='none';
}
function openModal()
{
    document.getElementById('userModal').style.display='block';
}

window.onclick = function(event)
{
    let modal = document.getElementById('userModal');

    if(event.target === modal)
    {
        modal.style.display='none';
    }
}
</script>

@endsection