<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Daftar - {{ config('app.name') }}</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@3.4.13/dist/tailwind.min.css" rel="stylesheet">
</head>
<body class="bg-slate-100 text-slate-900">
    <div class="min-h-screen flex items-center justify-center px-4">
        <div class="w-full max-w-md rounded-lg bg-white p-8 shadow">
            <h1 class="text-2xl font-semibold mb-6 text-center">Buat akun baru</h1>
            <form method="POST" action="{{ route('register') }}" class="space-y-4">
                @csrf
                <div>
                    <label class="block text-sm font-medium text-slate-600">Nama Lengkap</label>
                    <input type="text" name="name" value="{{ old('name') }}" class="mt-1 w-full rounded border border-slate-300 px-3 py-2" required autofocus>
                    @error('name')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>
                <div>
                    <label class="block text-sm font-medium text-slate-600">Email</label>
                    <input type="email" name="email" value="{{ old('email') }}" class="mt-1 w-full rounded border border-slate-300 px-3 py-2" required>
                    @error('email')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>
                <div>
                    <label class="block text-sm font-medium text-slate-600">Kata Sandi</label>
                    <input type="password" name="password" class="mt-1 w-full rounded border border-slate-300 px-3 py-2" required>
                    @error('password')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>
                <div>
                    <label class="block text-sm font-medium text-slate-600">Konfirmasi Kata Sandi</label>
                    <input type="password" name="password_confirmation" class="mt-1 w-full rounded border border-slate-300 px-3 py-2" required>
                </div>
                <button type="submit" class="w-full rounded bg-indigo-600 py-2 text-white">Daftar</button>
            </form>
            <p class="mt-4 text-center text-sm text-slate-600">
                Sudah punya akun? <a href="{{ route('login') }}" class="text-indigo-600">Masuk</a>
            </p>
        </div>
    </div>
</body>
</html>
