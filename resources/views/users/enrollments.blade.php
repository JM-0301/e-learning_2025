@extends('layouts.app')

@section('content')
<h1 class="text-2xl font-semibold text-gray-800">KRS {{ $user->name }}</h1>
<form action="{{ route('users.enrollments.update', $user) }}" method="POST" class="mt-6 space-y-4">
    @csrf
    @method('PUT')
    <div class="grid gap-4 md:grid-cols-2">
        @foreach ($courses as $course)
            <label class="flex items-center space-x-3 rounded border border-gray-200 bg-white p-4 shadow-sm">
                <input type="checkbox" name="courses[]" value="{{ $course->id }}" @checked($user->enrolledCourses->contains($course->id)) class="rounded border-gray-300 text-primary focus:ring-primary">
                <span>
                    <span class="font-medium text-gray-800">{{ $course->name }}</span>
                    <span class="block text-sm text-gray-500">{{ $course->studyProgram->name }}</span>
                </span>
            </label>
        @endforeach
    </div>
    <button type="submit" class="rounded bg-primary px-4 py-2 text-white">Simpan</button>
</form>
@endsection
