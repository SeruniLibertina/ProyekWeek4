@extends('layouts.app')

@section('content')
<div class="container">
    <h1>{{ $title }}</h1>

    <p>Welcome, <strong>{{ $user['name'] }}</strong>! Berikut daftar mata kuliah yang tersedia:</p>

    <table class="table table-bordered mt-3">
        <thead>
            <tr>
                <th>No</th>
                <th>Nama Course</th>
                <th>Deskripsi</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($courses as $i => $course)
                <tr>
                    <td>{{ $i + 1 }}</td>
                    <td>{{ $course->name }}</td>
                    <td>{{ $course->description }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="3" class="text-center">Belum ada course tersedia.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection
