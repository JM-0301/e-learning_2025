@extends('layouts.app')

@section('content')
<div class="mx-auto max-w-md rounded bg-white p-8 shadow">
    <h2 class="text-xl font-semibold text-gray-800">Masuk</h2>
    <form method="POST" action="{{ route('login.attempt') }}" class="mt-6 space-y-4">
        @csrf
        <div>
            <label for="email" class="block text-sm font-medium text-gray-700">Email</label>
            <input id="email" name="email" type="email" value="{{ old('email') }}" required autofocus class="mt-1 w-full rounded border-gray-300 shadow-sm focus:border-primary focus:ring-primary">
            @error('email')
                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
            @enderror
        </div>
        <div>
            <label for="password" class="block text-sm font-medium text-gray-700">Password</label>
            <input id="password" name="password" type="password" required class="mt-1 w-full rounded border-gray-300 shadow-sm focus:border-primary focus:ring-primary">
            @error('password')
                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
            @enderror
        </div>
        <div class="flex items-center justify-between">
            <label class="flex items-center space-x-2 text-sm text-gray-600">
                <input type="checkbox" name="remember" class="rounded border-gray-300 text-primary shadow-sm focus:ring-primary">
                <span>Ingat saya</span>
            </label>
            <button type="submit" class="rounded bg-primary px-4 py-2 text-white">Login</button>
        </div>
    </form>
</div>
@endsection
