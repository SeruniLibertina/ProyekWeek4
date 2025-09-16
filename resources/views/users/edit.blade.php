@extends('app')

@section('title', 'Edit User')

@section('content')
<div class="container" style="background:white; padding:2rem; border-radius:8px;">
    <h2>✏️ Edit User</h2>

    <form action="{{ route('admin.users.update', $user) }}" method="POST">
        @csrf
        @method('PUT')

        <div>
            <label>Nama Lengkap</label>
            <input type="text" name="full_name" value="{{ old('full_name', $user->full_name) }}" required>
            @error('full_name') <small style="color:red">{{ $message }}</small> @enderror
        </div>

        <div>
            <label>Username</label>
            <input type="text" name="username" value="{{ old('username', $user->username) }}" required>
            @error('username') <small style="color:red">{{ $message }}</small> @enderror
        </div>

        <div>
            <label>Password (kosongkan jika tidak ingin diubah)</label>
            <input type="password" name="password">
            @error('password') <small style="color:red">{{ $message }}</small> @enderror
        </div>

        <div>
            <label>Role</label>
            <select name="role" required>
                <option value="student" {{ $user->role == 'student' ? 'selected' : '' }}>Student</option>
                <option value="admin" {{ $user->role == 'admin' ? 'selected' : '' }}>Admin</option>
            </select>
            @error('role') <small style="color:red">{{ $message }}</small> @enderror
        </div>

        <button type="submit" style="background:#007bff; color:white; padding:0.5rem 1rem; border:none; border-radius:5px; margin-top:1rem;">Update</button>
        <a href="{{ route('admin.users.index') }}" style="margin-left:1rem;">Batal</a>
    </form>
</div>
@endsection
