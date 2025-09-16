@extends('layouts.app')

@section('content')
<div class="container">
    <h1>{{ $title }}</h1>
    <p>Halo, <strong>{{ $user['name'] }}</strong>! Selamat datang di Student Dashboard.</p>

    <div class="alert alert-info mt-3">
        Kamu punya akses ke <strong>{{ $coursesCount }}</strong> course.
    </div>

    <h4>Daftar Course Tersedia</h4>
    <table class="table table-bordered mt-3">
        <thead>
            <tr>
                <th>No</th>
                <th>Nama Course</th>
                <th>Deskripsi</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($availableCourses as $i => $course)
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

    <a href="{{ route('student.courses.list') }}" class="btn btn-primary">Lihat Semua Course</a>
    <a href="{{ route('student.crud.index') }}" class="btn btn-success">Kelola Data Saya</a>
</div>
@endsection
