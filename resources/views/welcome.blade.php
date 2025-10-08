<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ config('app.name', 'E-Learning') }}</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@3.4.13/dist/tailwind.min.css" rel="stylesheet">
</head>
<body class="bg-slate-100 text-slate-900">
    <div class="min-h-screen flex flex-col items-center justify-center px-4">
        <h1 class="text-4xl font-bold mb-4">Selamat datang di {{ config('app.name', 'E-Learning') }}</h1>
        <p class="max-w-2xl text-center text-lg text-slate-600 mb-8">
            Platform pembelajaran daring yang menghubungkan mahasiswa dan dosen dalam satu portal terpadu.
        </p>
        <div class="flex gap-4">
            <a href="{{ route('login') }}" class="px-4 py-2 rounded bg-indigo-600 text-white">Masuk</a>
            <a href="{{ route('register') }}" class="px-4 py-2 rounded border border-indigo-600 text-indigo-600">Daftar</a>
        </div>
    </div>
</body>
</html>
