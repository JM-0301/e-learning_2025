<x-layouts.app>
    <h1 class="text-2xl font-semibold mb-6">Tambah Program Studi</h1>

    <form action="{{ route('admin.program-studies.store') }}" method="POST" class="space-y-4">
        @csrf
        <div>
            <label class="block text-sm font-medium text-slate-600">Nama</label>
            <input type="text" name="name" value="{{ old('name') }}" class="mt-1 w-full rounded border border-slate-300 px-3 py-2" required>
        </div>
        <div>
            <label class="block text-sm font-medium text-slate-600">Deskripsi</label>
            <textarea name="description" rows="4" class="mt-1 w-full rounded border border-slate-300 px-3 py-2">{{ old('description') }}</textarea>
        </div>
        <div class="flex items-center gap-3">
            <a href="{{ route('admin.program-studies.index') }}" class="px-4 py-2 rounded border border-slate-300">Batal</a>
            <button type="submit" class="px-4 py-2 rounded bg-indigo-600 text-white">Simpan</button>
        </div>
    </form>
</x-layouts.app>
