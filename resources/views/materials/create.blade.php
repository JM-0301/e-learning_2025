<x-layouts.app>
    <h1 class="text-2xl font-semibold mb-6">Unggah Materi untuk {{ $course->name }}</h1>

    <form action="{{ route('courses.materials.store', $course) }}" method="POST" enctype="multipart/form-data" class="space-y-4">
        @csrf
        <div>
            <label class="block text-sm font-medium text-slate-600">Judul Materi</label>
            <input type="text" name="title" value="{{ old('title') }}" class="mt-1 w-full rounded border border-slate-300 px-3 py-2" required>
        </div>
        <div>
            <label class="block text-sm font-medium text-slate-600">Deskripsi</label>
            <textarea name="description" rows="4" class="mt-1 w-full rounded border border-slate-300 px-3 py-2">{{ old('description') }}</textarea>
        </div>
        <div>
            <label class="block text-sm font-medium text-slate-600">File Materi (PDF / PPT)</label>
            <input type="file" name="file" accept="application/pdf,.ppt,.pptx" class="mt-1 w-full" required>
        </div>
        <div class="flex items-center gap-2">
            <input type="checkbox" name="is_active" value="1" class="h-4 w-4" checked>
            <span class="text-sm text-slate-600">Tampilkan materi ke mahasiswa</span>
        </div>
        <div class="flex items-center gap-3">
            <a href="{{ route('courses.show', $course) }}" class="px-4 py-2 rounded border border-slate-300">Batal</a>
            <button type="submit" class="px-4 py-2 rounded bg-indigo-600 text-white">Unggah</button>
        </div>
    </form>
</x-layouts.app>
