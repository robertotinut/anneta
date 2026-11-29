<!DOCTYPE html>
<html lang="id" class="h-full bg-slate-50">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex, nofollow">

    <title>{{ $title ?? 'ANNETA Inquiries Admin' }}</title>

    <x-favicon />

    <!-- Typography -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=cormorant-garamond:600,700|instrument-sans:400,500,600,700&display=swap" rel="stylesheet" />

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="h-full flex flex-col font-sans text-slate-800 bg-[#F4F2EC]">

    <!-- Top Admin Bar -->
    <header class="bg-[#0B1F33] text-white border-b border-white/10 sticky top-0 z-40">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-16 flex items-center justify-between">
            <div class="flex items-center gap-5">
                <a href="{{ route('admin.inquiries.index') }}" class="flex items-center gap-3">
                    <x-logo theme="dark" size="sm" />
                    <span class="text-xs font-bold uppercase tracking-widest text-slate-300 border-l border-white/20 pl-3 hidden sm:inline">
                        Inquiries Admin
                    </span>
                </a>

                <nav class="hidden md:flex items-center gap-1 pl-4">
                    <a href="{{ route('admin.inquiries.index') }}"
                       class="px-3 py-1.5 rounded-md text-xs font-semibold {{ request()->routeIs('admin.inquiries.*') ? 'bg-white/10 text-champagne-gold' : 'text-slate-300 hover:text-white' }}">
                        Inquiries
                    </a>
                    <a href="{{ route('home') }}" target="_blank" rel="noopener noreferrer"
                       class="px-3 py-1.5 rounded-md text-xs font-semibold text-slate-400 hover:text-white flex items-center gap-1">
                        <span>Lihat Website</span>
                        <span class="text-[10px]">↗</span>
                    </a>
                </nav>
            </div>

            <div class="flex items-center gap-4">
                @auth
                    <div class="flex items-center gap-3">
                        <span class="text-xs text-slate-300 hidden sm:inline">
                            {{ Auth::user()->name }}
                        </span>
                        <form action="{{ route('admin.logout') }}" method="POST">
                            @csrf
                            <button type="submit"
                                    class="text-xs font-semibold px-3 py-1.5 rounded bg-white/10 hover:bg-white/20 text-slate-200 hover:text-white transition-colors cursor-pointer">
                                Keluar
                            </button>
                        </form>
                    </div>
                @endauth
            </div>
        </div>
    </header>

    <!-- Main Content -->
    <main class="flex-1 max-w-7xl w-full mx-auto px-4 sm:px-6 lg:px-8 py-8">
        @if (session('success'))
            <div class="mb-6 p-4 rounded-md bg-emerald-50 border border-emerald-300 text-emerald-900 text-sm flex items-center justify-between">
                <div class="flex items-center gap-2">
                    <svg class="w-5 h-5 text-emerald-600 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                    </svg>
                    <span>{{ session('success') }}</span>
                </div>
            </div>
        @endif

        @if (session('status'))
            <div class="mb-6 p-4 rounded-md bg-sky-50 border border-sky-300 text-sky-900 text-sm">
                {{ session('status') }}
            </div>
        @endif

        {{ $slot }}
    </main>

    <!-- Footer -->
    <footer class="border-t border-stone-200 bg-white py-4 text-center text-xs text-slate-400">
        &copy; {{ date('Y') }} ANNETA Technologies · Sistem Monitoring Form &amp; Inquiry Internal
    </footer>

</body>
</html>
