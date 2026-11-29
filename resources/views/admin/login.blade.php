<!DOCTYPE html>
<html lang="id" class="h-full bg-[#0B1F33]">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex, nofollow">

    <title>Login Admin · ANNETA Technologies</title>

    <x-favicon />

    <!-- Typography -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=cormorant-garamond:600,700|instrument-sans:400,500,600,700&display=swap" rel="stylesheet" />

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="h-full flex items-center justify-center p-4 font-sans text-white bg-[#0B1F33]">

    <div class="w-full max-w-md bg-[#0F243C] border border-white/15 rounded-lg p-8 sm:p-10 shadow-2xl space-y-7">
        <!-- Logo & Header -->
        <div class="text-center space-y-3">
            <div class="flex justify-center">
                <x-logo theme="dark" size="lg" />
            </div>
            <div>
                <h1 class="text-lg font-bold text-white tracking-wide">Inquiries Admin Portal</h1>
                <p class="text-xs text-slate-400 mt-1">Monitoring dan manajemen form inquiry proyek</p>
            </div>
        </div>

        @if ($errors->any())
            <div class="p-3.5 bg-red-950/60 border border-red-500/40 rounded text-xs text-red-200">
                {{ $errors->first() }}
            </div>
        @endif

        @if (session('status'))
            <div class="p-3.5 bg-sky-950/60 border border-sky-500/40 rounded text-xs text-sky-200">
                {{ session('status') }}
            </div>
        @endif

        <!-- Form -->
        <form action="{{ route('admin.login.submit') }}" method="POST" class="space-y-4">
            @csrf

            <div>
                <label for="email" class="block text-[11px] font-bold uppercase tracking-wider text-slate-300 mb-1.5">
                    Email Administrator
                </label>
                <input type="email" id="email" name="email" required autofocus
                       value="{{ old('email', 'admin@anneta.cloud') }}"
                       class="w-full px-3.5 py-2.5 bg-[#081728] border border-white/20 rounded text-sm text-white placeholder-slate-500 focus:outline-none focus:border-champagne-gold transition-colors">
            </div>

            <div>
                <label for="password" class="block text-[11px] font-bold uppercase tracking-wider text-slate-300 mb-1.5">
                    Kata Sandi
                </label>
                <input type="password" id="password" name="password" required
                       class="w-full px-3.5 py-2.5 bg-[#081728] border border-white/20 rounded text-sm text-white placeholder-slate-500 focus:outline-none focus:border-champagne-gold transition-colors">
            </div>

            <div class="flex items-center justify-between text-xs pt-1">
                <label class="flex items-center gap-2 cursor-pointer text-slate-300">
                    <input type="checkbox" name="remember" value="1" class="rounded bg-[#081728] border-white/20 text-champagne-gold focus:ring-0">
                    <span>Ingat sesi saya</span>
                </label>
            </div>

            <div class="pt-2">
                <button type="submit"
                        class="w-full py-3 bg-champagne-gold hover:bg-soft-gold text-dark-navy text-xs font-bold uppercase tracking-widest rounded transition-colors cursor-pointer">
                    Masuk ke Dashboard →
                </button>
            </div>
        </form>

        <div class="pt-4 border-t border-white/10 text-center">
            <a href="{{ route('home') }}" class="text-xs text-slate-400 hover:text-white transition-colors">
                ← Kembali ke Website Utama
            </a>
        </div>
    </div>

</body>
</html>
