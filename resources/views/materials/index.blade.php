@extends('layouts.app')

@section('content')
<div class="flex items-center justify-between">
    <h1 class="text-2xl font-semibold text-gray-800">Materi</h1>
    @if (auth()->user()->hasAnyRole(['super-admin', 'admin-prodi', 'dosen']))
        <a href="{{ route('materials.create') }}" class="rounded bg-primary px-4 py-2 text-white">Upload Materi</a>
    @endif
</div>

<div class="mt-4 overflow-hidden rounded bg-white shadow">
    <table class="min-w-full divide-y divide-gray-200">
        <thead class="bg-gray-50">
            <tr>
                <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-500">Judul</th>
                <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-500">Mata Kuliah</th>
                <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-500">Tipe</th>
                <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-500">Akses</th>
                <th class="px-6 py-3"></th>
            </tr>
        </thead>
        <tbody class="divide-y divide-gray-200 bg-white">
            @foreach ($materials as $material)
                <tr>
                    <td class="px-6 py-4 text-sm text-gray-700">{{ $material->title }}</td>
                    <td class="px-6 py-4 text-sm text-gray-700">{{ $material->course->name }}</td>
                    <td class="px-6 py-4 text-sm text-gray-700">{{ strtoupper($material->file_type) }}</td>
                    <td class="px-6 py-4 text-sm text-gray-700">{{ ucfirst($material->visibility) }}</td>
                    <td class="px-6 py-4 text-right text-sm space-x-2">
                        <a href="{{ route('materials.download', $material) }}" class="text-primary">Unduh</a>
                        @can('update', $material)
                            <a href="{{ route('materials.edit', $material) }}" class="text-primary">Edit</a>
                        @endcan
                        @can('delete', $material)
                            <form action="{{ route('materials.destroy', $material) }}" method="POST" class="inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-red-600" onclick="return confirm('Hapus materi ini?')">Hapus</button>
                            </form>
                        @endcan
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>

<div class="mt-4">{{ $materials->links() }}</div>
@endsection
