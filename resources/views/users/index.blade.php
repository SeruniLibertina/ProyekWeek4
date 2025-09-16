@extends('app')

@section('title', 'Kelola Users')

@section('content')
<div class="container" style="background: white; padding: 2rem; border-radius: 8px;">
    <h2>👥 Daftar Users</h2>

    @if(session('success'))
        <div style="background:#d4edda; color:#155724; padding:10px; border-radius:5px; margin:10px 0;">
            {{ session('success') }}
        </div>
    @endif

    <div style="margin: 1rem 0;">
        <a href="{{ route('admin.users.create') }}" style="background:#28a745; color:white; padding:0.5rem 1rem; border-radius:5px; text-decoration:none;">➕ Tambah User</a>
    </div>

    <table border="1" cellpadding="10" cellspacing="0" style="width:100%; border-collapse:collapse;">
        <thead style="background:#f8f9fa;">
            <tr>
                <th>ID</th>
                <th>Nama Lengkap</th>
                <th>Username</th>
                <th>Role</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse($users as $user)
            <tr>
                <td>{{ $user->user_id }}</td>
                <td>{{ $user->full_name }}</td>
                <td>{{ $user->username }}</td>
                <td>
                    <span style="padding:0.2rem 0.6rem; border-radius:4px; background:{{ $user->role === 'admin' ? '#007bff' : '#28a745' }}; color:white;">
                        {{ ucfirst($user->role) }}
                    </span>
                </td>
                <td>
                    <a href="{{ route('admin.users.show', $user) }}" style="color:#17a2b8; text-decoration:none;">Detail</a> | 
                    <a href="{{ route('admin.users.edit', $user) }}" style="color:#ffc107; text-decoration:none;">Edit</a> | 
                    <form action="{{ route('admin.users.destroy', $user) }}" method="POST" style="display:inline;">
                        @csrf
                        @method('DELETE')
                        <button type="submit" style="background:none; border:none; color:red; cursor:pointer;" onclick="return confirm('Yakin ingin menghapus user ini?')">Hapus</button>
                    </form>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="5" style="text-align:center; color:#6c757d;">Belum ada user</td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection
