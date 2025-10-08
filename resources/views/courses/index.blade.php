<x-layouts.app>
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-2xl font-semibold">Daftar Mata Kuliah</h1>
        @can('create', App\Models\Course::class)
            <a href="{{ route('courses.create') }}" class="px-4 py-2 rounded bg-indigo-600 text-white">Tambah Mata Kuliah</a>
        @endcan
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        @forelse ($courses as $course)
            <div class="rounded border border-slate-200 bg-white p-5 shadow-sm">
                <h2 class="text-lg font-semibold">{{ $course->name }}</h2>
                <p class="text-sm text-slate-500">{{ $course->code }} · {{ optional($course->programStudy)->name }}</p>
                <p class="mt-3 text-sm text-slate-600">{{ \Illuminate\Support\Str::limit($course->description, 120) }}</p>
                <div class="mt-4 flex justify-between items-center text-sm">
                    <span class="text-slate-500">Dosen: {{ optional($course->lecturer)->name }}</span>
                    <a href="{{ route('courses.show', $course) }}" class="text-indigo-600">Detail</a>
                </div>
            </div>
        @empty
            <p class="text-slate-500">Belum ada mata kuliah terdaftar.</p>
        @endforelse
    </div>

    <div class="mt-6">
        {{ $courses->links() }}
    </div>
</x-layouts.app>
