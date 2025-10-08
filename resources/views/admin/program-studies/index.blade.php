<x-layouts.app>
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-2xl font-semibold">Program Studi</h1>
        <a href="{{ route('admin.program-studies.create') }}" class="px-4 py-2 rounded bg-indigo-600 text-white">Tambah</a>
    </div>

    <div class="overflow-hidden rounded border border-slate-200 bg-white shadow-sm">
        <table class="min-w-full divide-y divide-slate-200">
            <thead class="bg-slate-50">
                <tr>
                    <th class="px-4 py-2 text-left text-xs font-semibold uppercase tracking-wide text-slate-500">Nama</th>
                    <th class="px-4 py-2 text-left text-xs font-semibold uppercase tracking-wide text-slate-500">Deskripsi</th>
                    <th class="px-4 py-2 text-right text-xs font-semibold uppercase tracking-wide text-slate-500">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-200">
                @forelse ($programStudies as $programStudy)
                    <tr>
                        <td class="px-4 py-2">{{ $programStudy->name }}</td>
                        <td class="px-4 py-2 text-sm text-slate-600">{{ $programStudy->description }}</td>
                        <td class="px-4 py-2 text-right space-x-2">
                            <a href="{{ route('admin.program-studies.edit', $programStudy) }}" class="text-sm text-indigo-600">Edit</a>
                            <form action="{{ route('admin.program-studies.destroy', $programStudy) }}" method="POST" class="inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-sm text-red-600" onclick="return confirm('Yakin hapus program studi ini?')">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="3" class="px-4 py-6 text-center text-sm text-slate-500">Belum ada data program studi.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-4">
        {{ $programStudies->links() }}
    </div>
</x-layouts.app>
