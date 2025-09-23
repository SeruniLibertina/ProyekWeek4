@extends('app')

@section('title', $title ?? 'Dashboard')

@section('content')
<div class="max-w-6xl mx-auto py-12 px-6">

    <!-- Header -->
    <div class="mb-10">
        <div class="bg-gradient-to-r from-pink-100 to-blue-100 p-6 rounded-xl shadow-sm">
            <h1 class="text-2xl font-bold text-gray-800">
                {{ $title }} - <span class="text-blue-600">{{ $user['name'] }}</span>
            </h1>
            <p class="mt-2 text-gray-600">
                Halo, <span class="font-semibold text-blue-600">{{ $user['name'] }}</span>!
                Selamat datang di 
                <span class="text-pink-500 font-medium">
                    {{ ucfirst(Session::get('user.role')) }} Dashboard
                </span>.
            </p>
        </div>
    </div>

    @if(Session::get('user.role') === 'admin')
        <!-- Admin Stats -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6 mb-10">
            <div class="bg-pink-100 p-6 rounded-xl shadow hover:shadow-md transition text-center">
                <h2 class="text-3xl font-bold text-pink-600">{{ $totalUsers ?? 0 }}</h2>
                <p class="mt-2 text-gray-700">Total Users</p>
            </div>
            <div class="bg-blue-100 p-6 rounded-xl shadow hover:shadow-md transition text-center">
                <h2 class="text-3xl font-bold text-blue-600">{{ $totalStudents ?? 0 }}</h2>
                <p class="mt-2 text-gray-700">Total Students</p>
            </div>
            <div class="bg-pink-50 p-6 rounded-xl shadow hover:shadow-md transition text-center">
                <h2 class="text-3xl font-bold text-pink-400">{{ $totalCourses ?? 0 }}</h2>
                <p class="mt-2 text-gray-700">Total Courses</p>
            </div>
            <div class="bg-blue-50 p-6 rounded-xl shadow hover:shadow-md transition text-center">
                <h2 class="text-3xl font-bold text-blue-400">{{ $totalAdmins ?? 0 }}</h2>
                <p class="mt-2 text-gray-700">Total Admins</p>
            </div>
        </div>

        <!-- Admin Menu -->
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-10">
            <a href="{{ route('admin.users.index') }}" class="bg-pink-200 hover:bg-pink-300 p-6 rounded-xl shadow transition text-center">
                <h3 class="text-pink-600 font-semibold text-lg">👥 Kelola Users</h3>
                <p class="text-gray-700 mt-2">Tambah, edit, hapus users</p>
            </a>
            <a href="{{ route('admin.courses.index') }}" class="bg-blue-200 hover:bg-blue-300 p-6 rounded-xl shadow transition text-center">
                <h3 class="text-blue-600 font-semibold text-lg">📚 Kelola Courses</h3>
                <p class="text-gray-700 mt-2">Tambah, edit, hapus mata kuliah</p>
            </a>
        </div>

    @else
        <!-- Student Courses -->
        <div class="bg-white border border-gray-200 rounded-xl shadow p-6 mb-10">
            <h4 class="text-lg font-semibold text-gray-700 mb-4">Daftar Course Tersedia</h4>
            <p class="mb-4 text-gray-600">
                Kamu memiliki akses ke 
                <span class="font-bold text-pink-600">{{ $coursesCount ?? 0 }}</span> course.
            </p>
            <div class="overflow-x-auto">
                <table class="min-w-full border border-gray-200 rounded-lg text-sm">
                    <thead class="bg-gradient-to-r from-pink-100 to-blue-100 text-gray-700">
                        <tr>
                            <th class="px-4 py-2 text-left font-medium">No</th>
                            <th class="px-4 py-2 text-left font-medium">Nama Course</th>
                            <th class="px-4 py-2 text-left font-medium">Deskripsi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($availableCourses as $i => $course)
                            <tr class="hover:bg-gray-50">
                                <td class="px-4 py-2 border-t">{{ $i + 1 }}</td>
                                <td class="px-4 py-2 border-t">{{ $course->name }}</td>
                                <td class="px-4 py-2 border-t">{{ $course->description ?? '-' }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="3" class="px-4 py-4 text-center text-gray-500">
                                    Belum ada course tersedia.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Action Buttons -->
        <div class="flex flex-wrap gap-4">
            <a href="{{ route('student.courses.list') }}" class="px-5 py-2 bg-blue-400 hover:bg-blue-500 text-white font-medium rounded-lg shadow transition">
                Lihat Semua Course
            </a>
            <a href="{{ route('student.crud.index') }}" class="px-5 py-2 bg-pink-400 hover:bg-pink-500 text-white font-medium rounded-lg shadow transition">
                Kelola Data Saya
            </a>
        </div>
    @endif
</div>
@endsection
