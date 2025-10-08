@extends('layouts.app')

@section('content')
<h1 class="text-2xl font-semibold text-gray-800">Edit Mata Kuliah</h1>
<form action="{{ route('courses.update', $course) }}" method="POST" class="mt-6 space-y-4 max-w-xl">
    @csrf
    @method('PUT')
    <div>
        <label class="block text-sm font-medium text-gray-700">Program Studi</label>
        <select name="study_program_id" class="mt-1 w-full rounded border-gray-300 shadow-sm focus:border-primary focus:ring-primary" required>
            @foreach ($programs as $program)
                <option value="{{ $program->id }}" @selected(old('study_program_id', $course->study_program_id) == $program->id)>{{ $program->name }}</option>
            @endforeach
        </select>
        @error('study_program_id')
            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
        @enderror
    </div>
    <div>
        <label class="block text-sm font-medium text-gray-700">Kode</label>
        <input type="text" name="code" value="{{ old('code', $course->code) }}" class="mt-1 w-full rounded border-gray-300 shadow-sm focus:border-primary focus:ring-primary" required>
        @error('code')
            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
        @enderror
    </div>
    <div>
        <label class="block text-sm font-medium text-gray-700">Nama</label>
        <input type="text" name="name" value="{{ old('name', $course->name) }}" class="mt-1 w-full rounded border-gray-300 shadow-sm focus:border-primary focus:ring-primary" required>
        @error('name')
            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
        @enderror
    </div>
    <div>
        <label class="block text-sm font-medium text-gray-700">SKS</label>
        <input type="number" name="credit" value="{{ old('credit', $course->credit) }}" min="1" max="6" class="mt-1 w-full rounded border-gray-300 shadow-sm focus:border-primary focus:ring-primary" required>
        @error('credit')
            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
        @enderror
    </div>
    <div>
        <label class="block text-sm font-medium text-gray-700">Dosen Pengampu</label>
        <select name="lecturer_id" class="mt-1 w-full rounded border-gray-300 shadow-sm focus:border-primary focus:ring-primary">
            <option value="">-- Pilih Dosen --</option>
            @foreach ($lecturers as $lecturer)
                <option value="{{ $lecturer->id }}" @selected(old('lecturer_id', $currentLecturerId) == $lecturer->id)>{{ $lecturer->name }}</option>
            @endforeach
        </select>
        @error('lecturer_id')
            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
        @enderror
    </div>
    <div>
        <label class="block text-sm font-medium text-gray-700">Deskripsi</label>
        <textarea name="description" rows="4" class="mt-1 w-full rounded border-gray-300 shadow-sm focus:border-primary focus:ring-primary">{{ old('description', $course->description) }}</textarea>
        @error('description')
            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
        @enderror
    </div>
    <button type="submit" class="rounded bg-primary px-4 py-2 text-white">Perbarui</button>
</form>
@endsection
