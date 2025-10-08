@extends('layouts.app')

@section('content')
<h1 class="text-2xl font-semibold text-gray-800">Tambah Program Studi</h1>
<form action="{{ route('study-programs.store') }}" method="POST" class="mt-6 space-y-4 max-w-xl">
    @csrf
    <div>
        <label class="block text-sm font-medium text-gray-700">Kode</label>
        <input type="text" name="code" value="{{ old('code') }}" class="mt-1 w-full rounded border-gray-300 shadow-sm focus:border-primary focus:ring-primary" required>
        @error('code')
            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
        @enderror
    </div>
    <div>
        <label class="block text-sm font-medium text-gray-700">Nama</label>
        <input type="text" name="name" value="{{ old('name') }}" class="mt-1 w-full rounded border-gray-300 shadow-sm focus:border-primary focus:ring-primary" required>
        @error('name')
            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
        @enderror
    </div>
    <div>
        <label class="block text-sm font-medium text-gray-700">Deskripsi</label>
        <textarea name="description" rows="4" class="mt-1 w-full rounded border-gray-300 shadow-sm focus:border-primary focus:ring-primary">{{ old('description') }}</textarea>
        @error('description')
            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
        @enderror
    </div>
    <button type="submit" class="rounded bg-primary px-4 py-2 text-white">Simpan</button>
</form>
@endsection
