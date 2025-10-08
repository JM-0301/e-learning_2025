@extends('layouts.app')

@section('content')
<div class="mx-auto max-w-3xl text-center">
    <h1 class="text-3xl font-bold text-primary">Selamat datang di {{ config('app.name') }}</h1>
    <p class="mt-4 text-gray-600">Platform e-learning untuk mendukung proses belajar mengajar secara daring.</p>
    <div class="mt-6">
        @auth
            <a href="{{ route('dashboard') }}" class="rounded bg-primary px-4 py-2 text-white">Masuk ke Dashboard</a>
        @else
            <a href="{{ route('login') }}" class="rounded bg-primary px-4 py-2 text-white">Login</a>
        @endauth
    </div>
</div>
@endsection
