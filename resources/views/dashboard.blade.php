<x-layouts.app>
    <h2 class="text-2xl font-semibold mb-6">Halo, {{ $user->name }}</h2>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        <div class="rounded-lg border border-slate-200 bg-white p-6 shadow-sm">
            <p class="text-sm uppercase text-slate-500">Program Studi</p>
            <p class="text-3xl font-bold">{{ $stats['programStudies'] }}</p>
        </div>
        <div class="rounded-lg border border-slate-200 bg-white p-6 shadow-sm">
            <p class="text-sm uppercase text-slate-500">Mata Kuliah</p>
            <p class="text-3xl font-bold">{{ $stats['courses'] }}</p>
        </div>
        <div class="rounded-lg border border-slate-200 bg-white p-6 shadow-sm">
            <p class="text-sm uppercase text-slate-500">Materi</p>
            <p class="text-3xl font-bold">{{ $stats['materials'] }}</p>
        </div>
    </div>
</x-layouts.app>
