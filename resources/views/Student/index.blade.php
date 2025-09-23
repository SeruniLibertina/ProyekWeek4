@extends('app')

@section('content')
<div class="bg-white/80 backdrop-blur-md border border-pink-100 rounded-xl shadow-md p-6">
    <h1 class="text-2xl font-bold text-gray-800 mb-6">{{ $title }}</h1>

    <div class="mb-4">
        <a href="{{ route('student.crud.create') }}" class="bg-blue-400 hover:bg-blue-500 text-white px-4 py-2 rounded-lg font-medium transition">+ Tambah Data</a>
    </div>

    @if(session('success'))
        <div class="bg-green-100 text-green-700 border border-green-200 p-4 rounded-lg mb-4">
            {{ session('success') }}
        </div>
    @endif

    <div class="overflow-x-auto">
        <table class="min-w-full border border-gray-200 rounded-lg text-sm">
            <thead class="bg-gradient-to-r from-pink-100 to-blue-100 text-gray-700">
                <tr>
                    <th class="px-4 py-2 text-left font-medium">No</th>
                    <th class="px-4 py-2 text-left font-medium">Judul</th>
                    <th class="px-4 py-2 text-left font-medium">Deskripsi</th>
                    <th class="px-4 py-2 text-left font-medium">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @forelse ($studentData as $i => $item)
                <tr class="hover:bg-pink-50 transition">
                    <td class="px-4 py-2">{{ $i + 1 }}</td>
                    <td class="px-4 py-2 font-medium text-gray-800">{{ $item->title }}</td>
                    <td class="px-4 py-2 text-gray-600">{{ $item->description }}</td>
                    <td class="px-4 py-2 flex gap-2">
                        <a href="{{ route('student.crud.edit', $item->id) }}" class="px-3 py-1 bg-yellow-400 hover:bg-yellow-500 text-white rounded-lg text-sm transition">Edit</a>
                        <form action="{{ route('student.crud.destroy', $item->id) }}" method="POST" onsubmit="return confirm('Yakin mau hapus data ini?')">
                            @csrf
                            @method('DELETE')
                            <button class="px-3 py-1 bg-red-500 hover:bg-red-600 text-white rounded-lg text-sm transition">Hapus</button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="4" class="px-4 py-4 text-center text-gray-500">Belum ada data.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
y