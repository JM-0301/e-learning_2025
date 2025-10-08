@extends('layouts.app')

@section('content')
<div class="flex items-center justify-between">
    <h1 class="text-2xl font-semibold text-gray-800">Mata Kuliah</h1>
    @if (auth()->user()->hasAnyRole(['super-admin', 'admin-prodi']))
        <a href="{{ route('courses.create') }}" class="rounded bg-primary px-4 py-2 text-white">Tambah</a>
    @endif
</div>

<div class="mt-4 overflow-hidden rounded bg-white shadow">
    <table class="min-w-full divide-y divide-gray-200">
        <thead class="bg-gray-50">
            <tr>
                <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-500">Kode</th>
                <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-500">Nama</th>
                <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-500">Program Studi</th>
                <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-500">SKS</th>
                <th class="px-6 py-3"></th>
            </tr>
        </thead>
        <tbody class="divide-y divide-gray-200 bg-white">
            @foreach ($courses as $course)
                <tr>
                    <td class="px-6 py-4 text-sm text-gray-700">{{ $course->code }}</td>
                    <td class="px-6 py-4 text-sm text-gray-700">{{ $course->name }}</td>
                    <td class="px-6 py-4 text-sm text-gray-700">{{ $course->studyProgram->name }}</td>
                    <td class="px-6 py-4 text-sm text-gray-700">{{ $course->credit }}</td>
                    <td class="px-6 py-4 text-right text-sm">
                        @if (auth()->user()->hasAnyRole(['super-admin', 'admin-prodi']))
                            <a href="{{ route('courses.edit', $course) }}" class="text-primary">Edit</a>
                            <form action="{{ route('courses.destroy', $course) }}" method="POST" class="inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="ml-2 text-red-600" onclick="return confirm('Hapus mata kuliah ini?')">Hapus</button>
                            </form>
                        @endif
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>

<div class="mt-4">{{ $courses->links() }}</div>
@endsection
