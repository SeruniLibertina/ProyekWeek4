@extends('app')

@section('content')
<div class="bg-white/80 backdrop-blur-md border border-pink-100 rounded-xl shadow-md p-6">
    <h1 class="text-2xl font-bold text-gray-800 mb-6">{{ $title }}</h1>

    <form action="{{ route('student.crud.update', $data->id) }}" method="POST" class="space-y-4">
        @csrf
        @method('PUT')

        <div>
            <label for="title" class="block mb-1 font-medium text-gray-700">Judul</label>
            <input type="text" name="title" id="title" value="{{ $data->title }}" class="w-full border border-gray-300 rounded-lg px-3 py-2" required>
            @error('title') <div class="text-red-600 text-sm mt-1">{{ $message }}</div> @enderror
        </div>

        <div>
            <label for="description" class="block mb-1 font-medium text-gray-700">Deskripsi</label>
            <textarea name="description" id="description" rows="4" class="w-full border border-gray-300 rounded-lg px-3 py-2" required>{{ $data->description }}</textarea>
            @error('description') <div class="text-red-600 text-sm mt-1">{{ $message }}</div> @enderror
        </div>

        <div class="flex gap-4 mt-4">
            <button class="bg-pink-500 hover:bg-pink-600 text-white font-medium px-4 py-2 rounded-lg transition">Update</button>
            <a href="{{ route('student.crud.index') }}" class="bg-gray-300 hover:bg-gray-400 text-gray-800 font-medium px-4 py-2 rounded-lg transition">Kembali</a>
        </div>
    </form>
</div>
@endsection
