<x-layouts.app>
    <h1 class="text-2xl font-semibold mb-6">Ubah Mata Kuliah</h1>

    <form action="{{ route('courses.update', $course) }}" method="POST" class="space-y-4">
        @csrf
        @method('PUT')
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div>
                <label class="block text-sm font-medium text-slate-600">Program Studi</label>
                <select name="program_study_id" class="mt-1 w-full rounded border border-slate-300 px-3 py-2" required>
                    @foreach ($programStudies as $programStudy)
                        <option value="{{ $programStudy->id }}" @selected(old('program_study_id', $course->program_study_id) == $programStudy->id)>{{ $programStudy->name }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-sm font-medium text-slate-600">Dosen Pengampu</label>
                <select name="lecturer_id" class="mt-1 w-full rounded border border-slate-300 px-3 py-2" required>
                    @foreach ($lecturers as $lecturer)
                        <option value="{{ $lecturer->id }}" @selected(old('lecturer_id', $course->lecturer_id) == $lecturer->id)>{{ $lecturer->name }}</option>
                    @endforeach
                </select>
            </div>
        </div>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
            <div>
                <label class="block text-sm font-medium text-slate-600">Kode</label>
                <input type="text" name="code" value="{{ old('code', $course->code) }}" class="mt-1 w-full rounded border border-slate-300 px-3 py-2" required>
            </div>
            <div class="md:col-span-2">
                <label class="block text-sm font-medium text-slate-600">Nama</label>
                <input type="text" name="name" value="{{ old('name', $course->name) }}" class="mt-1 w-full rounded border border-slate-300 px-3 py-2" required>
            </div>
        </div>
        <div>
            <label class="block text-sm font-medium text-slate-600">Jumlah SKS</label>
            <input type="number" name="credit" value="{{ old('credit', $course->credit) }}" class="mt-1 w-32 rounded border border-slate-300 px-3 py-2" min="1">
        </div>
        <div>
            <label class="block text-sm font-medium text-slate-600">Deskripsi</label>
            <textarea name="description" rows="5" class="mt-1 w-full rounded border border-slate-300 px-3 py-2">{{ old('description', $course->description) }}</textarea>
        </div>
        <div class="flex items-center gap-3">
            <a href="{{ route('courses.show', $course) }}" class="px-4 py-2 rounded border border-slate-300">Batal</a>
            <button type="submit" class="px-4 py-2 rounded bg-indigo-600 text-white">Simpan Perubahan</button>
        </div>
    </form>
</x-layouts.app>
