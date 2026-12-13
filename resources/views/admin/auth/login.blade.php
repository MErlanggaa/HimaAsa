<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Login Admin — HIMA ASA</title>
    <link rel="icon" type="image/jpeg" href="{{ asset('images/logo-hima-asa.jpg') }}">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-gradient-to-br from-[#3E2723] via-[#5D4037] to-[#4E342E] flex items-center justify-center p-4">
    <div class="w-full max-w-md bg-white rounded-3xl p-8 shadow-2xl space-y-6">
        <div class="text-center space-y-2">
            <img src="{{ asset('images/logo-hima-asa.jpg') }}" alt="HIMA ASA" class="w-16 h-16 mx-auto rounded-full object-cover ring-2 ring-[#C5A46D] shadow-sm">
            <h1 class="text-2xl font-extrabold text-[#3E2723]">Portal Admin HIMA ASA</h1>
            <p class="text-xs text-slate-500">Masuk menggunakan akun Super Admin, Admin Website, atau Admin Pemilihan.</p>
        </div>

        @if($errors->any())
            <div class="p-3.5 rounded-xl bg-rose-50 border border-rose-200 text-rose-800 text-xs font-medium">
                @foreach($errors->all() as $error)
                    <p>{{ $error }}</p>
                @endforeach
            </div>
        @endif

        <form action="{{ route('admin.login.attempt') }}" method="POST" class="space-y-4">
            @csrf
            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">Email Admin</label>
                <input type="email" name="email" required value="{{ old('email') }}" autofocus placeholder="admin@hima-asa.org"
                       class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-blue-600">
            </div>

            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">Kata Sandi</label>
                <input type="password" name="password" required
                       class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-blue-600">
            </div>

            <label class="inline-flex items-center gap-2 text-xs text-slate-600 cursor-pointer">
                <input type="checkbox" name="remember" value="1" class="rounded border-slate-300">
                <span>Ingat sesi saya</span>
            </label>

            <button type="submit" class="w-full py-3 rounded-xl bg-[#3E2723] text-white font-bold text-sm hover:bg-[#5D4037] transition cursor-pointer">
                Masuk ke Dashboard
            </button>
        </form>

        <div class="text-center pt-2 border-t border-slate-100">
            <a href="{{ route('home') }}" class="text-xs font-semibold text-[#78350F] hover:underline">← Kembali ke Website Utama</a>
        </div>
    </div>
</body>
</html>
