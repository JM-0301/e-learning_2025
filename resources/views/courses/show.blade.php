<x-layouts.app>
    <div class="flex justify-between items-start mb-6">
        <div>
            <h1 class="text-3xl font-semibold">{{ $course->name }}</h1>
            <p class="text-slate-500">{{ $course->code }} · {{ optional($course->programStudy)->name }} · {{ $course->credit }} SKS</p>
        </div>
        <div class="flex gap-2">
            @can('update', $course)
                <a href="{{ route('courses.edit', $course) }}" class="px-4 py-2 rounded border border-slate-300">Edit</a>
            @endcan
            @can('delete', $course)
                <form action="{{ route('courses.destroy', $course) }}" method="POST" onsubmit="return confirm('Yakin hapus mata kuliah ini?')">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="px-4 py-2 rounded bg-red-600 text-white">Hapus</button>
                </form>
            @endcan
        </div>
    </div>

    <div class="prose max-w-none">
        <p>{{ $course->description }}</p>
    </div>

    <section class="mt-8">
        <div class="flex justify-between items-center mb-4">
            <h2 class="text-xl font-semibold">Materi Kuliah</h2>
            @can('uploadMaterial', $course)
                <a href="{{ route('courses.materials.create', $course) }}" class="px-4 py-2 rounded bg-indigo-600 text-white">Unggah Materi</a>
            @endcan
        </div>

        <div class="space-y-4">
            @forelse ($course->materials as $material)
                <div class="rounded border border-slate-200 bg-white p-4 shadow-sm flex items-start justify-between">
                    <div>
                        <h3 class="font-semibold">{{ $material->title }}</h3>
                        <p class="text-sm text-slate-500">{{ $material->file_type }} · Dipublikasikan {{ $material->published_at?->translatedFormat('d F Y') }}</p>
                        <p class="mt-2 text-sm text-slate-600">{{ $material->description }}</p>
                        @if ($material->file_url)
                            <a href="{{ $material->file_url }}" class="mt-2 inline-block text-indigo-600" target="_blank">Unduh</a>
                        @endif
                    </div>
                    @can('delete', $material)
                        <form action="{{ route('courses.materials.destroy', [$course, $material]) }}" method="POST" onsubmit="return confirm('Hapus materi ini?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="text-sm text-red-600">Hapus</button>
                        </form>
                    @endcan
                </div>
            @empty
                <p class="text-sm text-slate-500">Belum ada materi diunggah.</p>
            @endforelse
        </div>
    </section>
</x-layouts.app>
