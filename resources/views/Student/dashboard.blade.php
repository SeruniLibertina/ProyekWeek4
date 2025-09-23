<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Dashboard</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gradient-to-br from-pink-50 via-white to-blue-50 min-h-screen font-sans text-gray-800">

    <div class="max-w-6xl mx-auto py-12 px-6">
        <!-- Header -->
        <div class="mb-10">
            
            <div class="bg-gradient-to-r from-pink-100 to-blue-100 p-6 rounded-xl shadow-sm">
                <h1 class="text-2xl font-bold text-gray-800">
                    {{ $title }} - <span class="text-blue-600">{{ $user['name'] }}</span>
                </h1>
                <p class="mt-2 text-gray-600">
                    Halo, <span class="font-semibold text-blue-600">{{ $user['name'] }}</span>!
                    Selamat datang di <span class="text-pink-500 font-medium">Student Dashboard</span>.
            </p>
                </p>
            </div>
        </div>


        <!-- Info card -->
        <div class="bg-white border border-gray-200 rounded-xl shadow-sm p-6 mb-10">
            <p class="text-lg text-gray-700">
                Kamu memiliki akses ke 
                <span class="font-bold text-pink-600">{{ $coursesCount }}</span> course.
            </p>
        </div>

        <!-- Table -->
        <div class="bg-white border border-gray-200 rounded-xl shadow-sm p-6 mb-10">
            <h4 class="text-lg font-semibold text-gray-700 mb-4">Daftar Course Tersedia</h4>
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
                                <td colspan="3" class="px-4 py-4 text-center text-gray-500">Belum ada course tersedia.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Action buttons -->
        <div class="flex space-x-4">
            <a href="{{ route('student.courses.list') }}"
               class="px-5 py-2 bg-blue-500 hover:bg-blue-600 text-white font-medium rounded-lg shadow-sm transition">
                Lihat Semua Course
            </a>
            <a href="{{ route('student.crud.index') }}"
               class="px-5 py-2 bg-pink-500 hover:bg-pink-600 text-white font-medium rounded-lg shadow-sm transition">
                Kelola Data Saya
            </a>
        </div>
    </div>

</body>
</html>
