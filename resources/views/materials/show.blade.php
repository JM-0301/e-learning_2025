@extends('layouts.app')

@section('content')
<div class="rounded bg-white p-6 shadow">
    <h1 class="text-2xl font-semibold text-gray-800">{{ $material->title }}</h1>
    <p class="mt-2 text-sm text-gray-600">Mata kuliah: {{ $material->course->name }}</p>
    <p class="mt-2 text-sm text-gray-600">Diunggah oleh: {{ $material->owner->name }}</p>
    <p class="mt-4 text-gray-700">{{ $material->description }}</p>
    <div class="mt-6">
        <a href="{{ route('materials.download', $material) }}" class="rounded bg-primary px-4 py-2 text-white">Unduh Materi</a>
    </div>
</div>
@endsection
