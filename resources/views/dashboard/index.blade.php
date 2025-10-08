@extends('layouts.app')

@section('content')
<div class="grid gap-6 md:grid-cols-2 lg:grid-cols-4">
    <div class="rounded bg-white p-6 shadow">
        <h3 class="text-sm font-medium text-gray-500">Total Pengguna</h3>
        <p class="mt-2 text-3xl font-semibold text-primary">{{ $stats['totalUsers'] }}</p>
    </div>
    <div class="rounded bg-white p-6 shadow">
        <h3 class="text-sm font-medium text-gray-500">Program Studi</h3>
        <p class="mt-2 text-3xl font-semibold text-primary">{{ $stats['totalPrograms'] }}</p>
    </div>
    <div class="rounded bg-white p-6 shadow">
        <h3 class="text-sm font-medium text-gray-500">Mata Kuliah</h3>
        <p class="mt-2 text-3xl font-semibold text-primary">{{ $stats['totalCourses'] }}</p>
    </div>
    <div class="rounded bg-white p-6 shadow">
        <h3 class="text-sm font-medium text-gray-500">Materi</h3>
        <p class="mt-2 text-3xl font-semibold text-primary">{{ $stats['totalMaterials'] }}</p>
    </div>
</div>

<div class="mt-8 rounded bg-white p-6 shadow">
    <h2 class="text-lg font-semibold text-gray-800">Materi terbaru</h2>
    <div class="mt-4 divide-y">
        @forelse ($recentMaterials as $material)
            <div class="py-3">
                <p class="font-medium text-primary">{{ $material->title }}</p>
                <p class="text-sm text-gray-600">{{ $material->course->name }} &middot; oleh {{ $material->owner->name }}</p>
                <p class="text-xs text-gray-500">{{ optional($material->published_at)->format('d M Y H:i') }}</p>
            </div>
        @empty
            <p class="text-sm text-gray-500">Belum ada materi.</p>
        @endforelse
    </div>
</div>
@endsection
