<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Masuk - {{ config('app.name') }}</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@3.4.13/dist/tailwind.min.css" rel="stylesheet">
</head>
<body class="bg-slate-100 text-slate-900">
    <div class="min-h-screen flex items-center justify-center px-4">
        <div class="w-full max-w-md rounded-lg bg-white p-8 shadow">
            <h1 class="text-2xl font-semibold mb-6 text-center">Masuk ke {{ config('app.name') }}</h1>
            <form method="POST" action="{{ route('login') }}" class="space-y-4">
                @csrf
                <div>
                    <label class="block text-sm font-medium text-slate-600">Email</label>
                    <input type="email" name="email" value="{{ old('email') }}" class="mt-1 w-full rounded border border-slate-300 px-3 py-2" required autofocus>
                    @error('email')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>
                <div>
                    <label class="block text-sm font-medium text-slate-600">Kata Sandi</label>
                    <input type="password" name="password" class="mt-1 w-full rounded border border-slate-300 px-3 py-2" required>
                </div>
                <div class="flex items-center justify-between">
                    <label class="flex items-center gap-2 text-sm text-slate-600">
                        <input type="checkbox" name="remember" class="h-4 w-4">
                        Ingat saya
                    </label>
                    <a href="{{ route('register') }}" class="text-sm text-indigo-600">Daftar akun</a>
                </div>
                <button type="submit" class="w-full rounded bg-indigo-600 py-2 text-white">Masuk</button>
            </form>
        </div>
    </div>
</body>
</html>
