@extends('layouts.normal')

@section('title', 'Edit User')

@section('content')

<style>
.edit-card{
    max-width:700px;
    margin:0 auto;
    background:var(--surface);
    border:1px solid var(--border);
    border-radius:var(--radius);
    padding:24px;
}

.page-title{
    font-size:20px;
    font-weight:600;
    margin-bottom:20px;
}

.form-group{
    margin-bottom:18px;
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
    padding:12px;
    border:1px solid var(--border);
    border-radius:8px;
    background:var(--surface-2);
    color:var(--text);
    font-family:inherit;
}

.form-group small{
    color:var(--text-muted);
    font-size:12px;
}

.button-row{
    display:flex;
    gap:10px;
    margin-top:25px;
}

.btn-save{
    background:var(--accent);
    color:white;
    border:none;
    padding:12px 20px;
    border-radius:8px;
    cursor:pointer;
    font-weight:600;
}

.btn-cancel{
    background:var(--surface-2);
    color:var(--text);
    border:1px solid var(--border);
    padding:12px 20px;
    border-radius:8px;
    text-decoration:none;
}
</style>

<div class="edit-card">

    <div class="page-title">
        Edit User
    </div>

    <form method="POST"
          action="{{ route('users.update',$user) }}">

        @csrf
        @method('PUT')

        <div class="form-group">
            <label>Full Name</label>

            <input type="text"
                   name="name"
                   value="{{ old('name',$user->name) }}"
                   required>
        </div>

        <div class="form-group">
            <label>Email Address</label>

            <input type="email"
                   name="email"
                   value="{{ old('email',$user->email) }}"
                   required>
        </div>

        <div class="form-group">
            <label>Role</label>

            <select name="role" required>

                <option value="reception"
                    {{ $user->role == 'reception' ? 'selected' : '' }}>
                    Reception
                </option>

                <option value="housekeeping"
                    {{ $user->role == 'housekeeping' ? 'selected' : '' }}>
                    Housekeeping
                </option>

                <option value="maintenance"
                    {{ $user->role == 'maintenance' ? 'selected' : '' }}>
                    Maintenance
                </option>

                <option value="it"
                    {{ $user->role == 'it' ? 'selected' : '' }}>
                    IT
                </option>

                <option value="supervisor"
                    {{ $user->role == 'supervisor' ? 'selected' : '' }}>
                    Supervisor
                </option>

                <option value="admin"
                    {{ $user->role == 'admin' ? 'selected' : '' }}>
                    Admin
                </option>

            </select>
        </div>

        <div class="form-group">
            <label>New Password</label>

            <input type="password"
                   name="password">

            <small>
                Leave blank to keep current password.
            </small>
        </div>

        <div class="button-row">

            <button type="submit"
                    class="btn-save">
                Update User
            </button>

            <a href="{{ route('users.index') }}"
               class="btn-cancel">
                Cancel
            </a>

        </div>

    </form>

</div>

@endsection