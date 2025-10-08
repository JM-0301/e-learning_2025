@extends('layouts.app')

@section('content')
<h1 class="text-2xl font-semibold text-gray-800">Upload Materi</h1>
@if ($courses->isEmpty())
    <div class="mt-4 rounded border border-amber-300 bg-amber-50 p-4 text-amber-800">
        Tidak ada mata kuliah yang tersedia untuk dipilih. Pastikan Anda telah terdaftar sebagai pengampu mata kuliah atau hubungi administrator.
    </div>
@else
    <form action="{{ route('materials.store') }}" method="POST" enctype="multipart/form-data" class="mt-6 space-y-4 max-w-xl">
        @csrf
        <div>
            <label class="block text-sm font-medium text-gray-700">Mata Kuliah</label>
            <select name="course_id" class="mt-1 w-full rounded border-gray-300 shadow-sm focus:border-primary focus:ring-primary" required>
                @foreach ($courses as $course)
                    <option value="{{ $course->id }}" @selected(old('course_id') == $course->id)>{{ $course->name }}</option>
                @endforeach
            </select>
            @error('course_id')
                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
            @enderror
        </div>
        <div>
            <label class="block text-sm font-medium text-gray-700">Judul</label>
            <input type="text" name="title" value="{{ old('title') }}" class="mt-1 w-full rounded border-gray-300 shadow-sm focus:border-primary focus:ring-primary" required>
            @error('title')
                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
            @enderror
        </div>
        <div>
            <label class="block text-sm font-medium text-gray-700">Deskripsi</label>
            <textarea name="description" rows="4" class="mt-1 w-full rounded border-gray-300 shadow-sm focus:border-primary focus:ring-primary">{{ old('description') }}</textarea>
            @error('description')
                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
            @enderror
        </div>
        <div>
            <label class="block text-sm font-medium text-gray-700">File</label>
            <input type="file" name="file" accept=".pdf,.ppt,.pptx" class="mt-1 w-full" required>
            @error('file')
                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
            @enderror
        </div>
        <div>
            <label class="block text-sm font-medium text-gray-700">Visibilitas</label>
            <select name="visibility" class="mt-1 w-full rounded border-gray-300 shadow-sm focus:border-primary focus:ring-primary">
                <option value="public" @selected(old('visibility') === 'public')>Publik</option>
                <option value="enrolled" @selected(old('visibility') === 'enrolled')>Mahasiswa Terdaftar</option>
            </select>
            @error('visibility')
                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
            @enderror
        </div>
        <div>
            <label class="block text-sm font-medium text-gray-700">Tanggal Publikasi</label>
            <input type="datetime-local" name="published_at" value="{{ old('published_at') }}" class="mt-1 w-full rounded border-gray-300 shadow-sm focus:border-primary focus:ring-primary">
            @error('published_at')
                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
            @enderror
        </div>
        <button type="submit" class="rounded bg-primary px-4 py-2 text-white">Unggah</button>
    </form>
@endif
@endsection
