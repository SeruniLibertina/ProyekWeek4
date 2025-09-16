@extends('app')

@section('title', 'Detail User')

@section('content')
<div class="container" style="background:white; padding:2rem; border-radius:8px;">
    <h2>👤 Detail User</h2>

    <ul>
        <li><strong>ID:</strong> {{ $user->user_id }}</li>
        <li><strong>Nama Lengkap:</strong> {{ $user->full_name }}</li>
        <li><strong>Username:</strong> {{ $user->username }}</li>
        <li><strong>Role:</strong> {{ ucfirst($user->role) }}</li>
    </ul>

    <a href="{{ route('admin.users.index') }}" style="background:#6c757d; color:white; padding:0.5rem 1rem; border-radius:5px; text-decoration:none;">⬅ Kembali</a>
</div>
@endsection
