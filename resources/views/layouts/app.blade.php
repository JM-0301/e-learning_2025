<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ config('app.name', 'E-Learning 2025') }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gray-100 text-gray-800">
    <div class="min-h-screen">
        <nav class="bg-white shadow">
            <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
                <div class="flex h-16 items-center justify-between">
                    <div class="flex items-center space-x-6">
                        <a href="{{ route('dashboard') }}" class="text-lg font-semibold text-primary">{{ config('app.name') }}</a>
                        @auth
                            <a href="{{ route('materials.index') }}" class="text-sm font-medium text-gray-600 hover:text-primary">Materi</a>
                            @if (auth()->user()->hasAnyRole(['super-admin', 'admin-prodi']))
                                <a href="{{ route('courses.index') }}" class="text-sm font-medium text-gray-600 hover:text-primary">Mata Kuliah</a>
                                <a href="{{ route('study-programs.index') }}" class="text-sm font-medium text-gray-600 hover:text-primary">Program Studi</a>
                            @endif
                            @if (auth()->user()->hasRole('super-admin'))
                                <a href="{{ route('users.index') }}" class="text-sm font-medium text-gray-600 hover:text-primary">Pengguna</a>
                            @endif
                        @endauth
                    </div>
                    <div>
                        @auth
                            <form action="{{ route('logout') }}" method="POST">
                                @csrf
                                <button type="submit" class="rounded bg-primary px-4 py-2 text-sm font-semibold text-white hover:bg-primary-dark">Logout</button>
                            </form>
                        @else
                            <a href="{{ route('login') }}" class="rounded bg-primary px-4 py-2 text-sm font-semibold text-white hover:bg-primary-dark">Login</a>
                        @endauth
                    </div>
                </div>
            </div>
        </nav>
        <main class="mx-auto max-w-7xl px-4 py-6 sm:px-6 lg:px-8">
            @if (session('status'))
                <div class="mb-4 rounded border border-green-300 bg-green-100 px-4 py-2 text-green-800">
                    {{ session('status') }}
                </div>
            @endif
            @yield('content')
        </main>
    </div>
</body>
</html>
