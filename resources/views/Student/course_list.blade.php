 @extends('app')

@section('content')
<div class="bg-white/70 backdrop-blur-md border border-pink-100 rounded-xl shadow-md p-6">
    <h1 class="text-2xl font-bold text-gray-800 mb-4">{{ $title }}</h1>

    <p class="text-gray-600 mb-6">
        Welcome, <span class="font-semibold text-blue-600">{{ $user['name'] }}</span>! Berikut daftar mata kuliah yang tersedia:
    </p>



    <div class="overflow-x-auto">
        <table class="min-w-full border border-gray-200 rounded-lg text-sm">
            <thead class="bg-gradient-to-r from-pink-100 via-pink-50 to-blue-100 text-gray-700">
                <tr>
                    <th class="px-4 py-2 text-left font-medium">No</th>
                    <th class="px-4 py-2 text-left font-medium">Nama Course</th>
                    <th class="px-4 py-2 text-left font-medium">Deskripsi</th>
                    <th class="px-4 py-2 text-left font-medium">Status</th>
                    <th class="px-4 py-2 text-left font-medium">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @forelse ($courses as $i => $course)
                @php
                    // cek apakah student sudah ambil course ini
                    $alreadyTaken = \App\Models\Take::where('student_id', $user['id'])
                        ->where('course_id', $course->course_id)
                        ->exists();
                @endphp
                <tr class="hover:bg-pink-50/50 transition duration-200">
                    <td class="px-4 py-2">{{ $i + 1 }}</td>
                    <td class="px-4 py-2 font-medium text-gray-800">{{ $course->name }}</td>
                    <td class="px-4 py-2 text-gray-600">{{ $course->description ?? '-' }}</td>
                    <td class="px-4 py-2">
                        @if($alreadyTaken)
                            <span class="px-2 py-1 bg-green-100 text-green-700 text-xs rounded-md">Sudah diambil</span>
                        @else
                            <span class="px-2 py-1 bg-gray-100 text-gray-600 text-xs rounded-md">Belum diambil</span>
                        @endif
                    </td>
                    <td class="px-4 py-2">
                        @if(!$alreadyTaken)
                            <form action="{{ route('student.courses.enroll', $course->course_id) }}" method="POST">
                                @csrf
                                <button type="submit" class="px-3 py-1 bg-gradient-to-r from-pink-400 to-blue-400 hover:from-pink-500 hover:to-blue-500 text-white font-medium rounded-lg text-sm transition duration-200 shadow-sm">
                                    Ambil
                                </button>
                            </form>
                        @else
                            <button class="px-3 py-1 bg-gray-300 text-gray-600 rounded-lg text-sm cursor-not-allowed" disabled>
                                Sudah diambil
                            </button>
                        @endif
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" class="px-4 py-4 text-center text-gray-500">Belum ada course tersedia.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection 
