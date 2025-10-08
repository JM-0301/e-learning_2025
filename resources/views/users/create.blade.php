@extends('layouts.app')

@section('content')
<h1 class="text-2xl font-semibold text-gray-800">Tambah Pengguna</h1>
<form action="{{ route('users.store') }}" method="POST" class="mt-6 space-y-4 max-w-xl">
    @csrf
    <div>
        <label class="block text-sm font-medium text-gray-700">Nama</label>
        <input type="text" name="name" value="{{ old('name') }}" class="mt-1 w-full rounded border-gray-300 shadow-sm focus:border-primary focus:ring-primary" required>
        @error('name')
            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
        @enderror
    </div>
    <div>
        <label class="block text-sm font-medium text-gray-700">Email</label>
        <input type="email" name="email" value="{{ old('email') }}" class="mt-1 w-full rounded border-gray-300 shadow-sm focus:border-primary focus:ring-primary" required>
        @error('email')
            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
        @enderror
    </div>
    <div>
        <label class="block text-sm font-medium text-gray-700">Password</label>
        <input type="password" name="password" class="mt-1 w-full rounded border-gray-300 shadow-sm focus:border-primary focus:ring-primary" required>
        @error('password')
            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
        @enderror
    </div>
    <div>
        <label class="block text-sm font-medium text-gray-700">Konfirmasi Password</label>
        <input type="password" name="password_confirmation" class="mt-1 w-full rounded border-gray-300 shadow-sm focus:border-primary focus:ring-primary" required>
    </div>
    <div>
        <label class="block text-sm font-medium text-gray-700">Program Studi</label>
        <select name="study_program_id" class="mt-1 w-full rounded border-gray-300 shadow-sm focus:border-primary focus:ring-primary">
            <option value="">-- Pilih Program Studi --</option>
            @foreach ($programs as $program)
                <option value="{{ $program->id }}" @selected(old('study_program_id') == $program->id)>{{ $program->name }}</option>
            @endforeach
        </select>
        @error('study_program_id')
            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
        @enderror
    </div>
    <div>
        <label class="block text-sm font-medium text-gray-700">Role</label>
        <select name="role" class="mt-1 w-full rounded border-gray-300 shadow-sm focus:border-primary focus:ring-primary" required>
            @foreach ($roles as $role)
                <option value="{{ $role }}" @selected(old('role') == $role)>{{ ucfirst(str_replace('-', ' ', $role)) }}</option>
            @endforeach
        </select>
        @error('role')
            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
        @enderror
    </div>
    <button type="submit" class="rounded bg-primary px-4 py-2 text-white">Simpan</button>
</form>
@endsection
