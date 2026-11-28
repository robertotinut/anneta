<x-admin-layout>
    <x-slot name="title">Daftar Inquiries Masuk · ANNETA Admin</x-slot>

    <div class="space-y-6">

        <!-- Top Header & Actions -->
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div>
                <h1 class="font-serif text-2xl sm:text-3xl font-bold text-deep-navy">Form Inquiry Masuk</h1>
                <p class="text-xs sm:text-sm text-slate-500 mt-1">
                    Monitoring data calon klien yang mengirim form konsultasi dari landing page ANNETA.
                </p>
            </div>
            <div class="flex items-center gap-2">
                <span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded bg-emerald-100 text-emerald-800 text-xs font-semibold">
                    <span class="w-2 h-2 rounded-full bg-emerald-500 animate-pulse"></span>
                    <span>Penyimpanan Lokal Mandiri (Zero Third-Party)</span>
                </span>
            </div>
        </div>

        <!-- 4 Metric Cards -->
        <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
            <!-- Total -->
            <a href="{{ route('admin.inquiries.index', ['status' => 'all']) }}"
               class="p-4 bg-white border border-stone-200 rounded-lg hover:border-champagne-gold transition-colors block">
                <span class="text-[11px] font-bold uppercase tracking-wider text-slate-400 block">Total Masuk</span>
                <div class="font-serif text-3xl font-bold text-deep-navy mt-1">{{ $metrics['total'] }}</div>
                <span class="text-[11px] text-slate-500 mt-1 block">Semua formulir yang masuk</span>
            </a>

            <!-- Baru (New) -->
            <a href="{{ route('admin.inquiries.index', ['status' => 'new']) }}"
               class="p-4 bg-white border border-amber-300 rounded-lg hover:border-amber-400 transition-colors block relative overflow-hidden">
                <span class="text-[11px] font-bold uppercase tracking-wider text-amber-700 block flex items-center justify-between">
                    <span>Belum Dihubungi</span>
                    @if($metrics['new'] > 0)
                        <span class="w-2 h-2 rounded-full bg-amber-500 animate-ping"></span>
                    @endif
                </span>
                <div class="font-serif text-3xl font-bold text-amber-900 mt-1">{{ $metrics['new'] }}</div>
                <span class="text-[11px] text-amber-700 mt-1 block">Perlu tindak lanjut</span>
            </a>

            <!-- Dihubungi -->
            <a href="{{ route('admin.inquiries.index', ['status' => 'contacted']) }}"
               class="p-4 bg-white border border-stone-200 rounded-lg hover:border-champagne-gold transition-colors block">
                <span class="text-[11px] font-bold uppercase tracking-wider text-sky-700 block">Sudah Dihubungi</span>
                <div class="font-serif text-3xl font-bold text-sky-900 mt-1">{{ $metrics['contacted'] }}</div>
                <span class="text-[11px] text-slate-500 mt-1 block">Telah di-chat / follow up</span>
            </a>

            <!-- Dalam Diskusi -->
            <a href="{{ route('admin.inquiries.index', ['status' => 'in_discussion']) }}"
               class="p-4 bg-white border border-stone-200 rounded-lg hover:border-champagne-gold transition-colors block">
                <span class="text-[11px] font-bold uppercase tracking-wider text-emerald-700 block">Dalam Diskusi</span>
                <div class="font-serif text-3xl font-bold text-emerald-900 mt-1">{{ $metrics['in_discussion'] }}</div>
                <span class="text-[11px] text-slate-500 mt-1 block">Tahap demo / penjajakan</span>
            </a>
        </div>

        <!-- Filter & Search Controls Bar -->
        <div class="bg-white border border-stone-200 rounded-lg p-4 flex flex-col md:flex-row md:items-center justify-between gap-4">
            <!-- Filter Pills -->
            <div class="flex items-center gap-1.5 overflow-x-auto pb-1 md:pb-0 text-xs">
                <a href="{{ route('admin.inquiries.index', ['status' => 'all', 'q' => $search]) }}"
                   class="px-3 py-1.5 rounded-full font-semibold whitespace-nowrap transition-colors {{ $status === 'all' ? 'bg-[#0B1F33] text-white' : 'bg-slate-100 text-slate-600 hover:bg-slate-200' }}">
                    Semua ({{ $metrics['total'] }})
                </a>
                <a href="{{ route('admin.inquiries.index', ['status' => 'new', 'q' => $search]) }}"
                   class="px-3 py-1.5 rounded-full font-semibold whitespace-nowrap transition-colors {{ $status === 'new' ? 'bg-amber-600 text-white' : 'bg-slate-100 text-slate-600 hover:bg-slate-200' }}">
                    Baru ({{ $metrics['new'] }})
                </a>
                <a href="{{ route('admin.inquiries.index', ['status' => 'contacted', 'q' => $search]) }}"
                   class="px-3 py-1.5 rounded-full font-semibold whitespace-nowrap transition-colors {{ $status === 'contacted' ? 'bg-sky-600 text-white' : 'bg-slate-100 text-slate-600 hover:bg-slate-200' }}">
                    Dihubungi ({{ $metrics['contacted'] }})
                </a>
                <a href="{{ route('admin.inquiries.index', ['status' => 'in_discussion', 'q' => $search]) }}"
                   class="px-3 py-1.5 rounded-full font-semibold whitespace-nowrap transition-colors {{ $status === 'in_discussion' ? 'bg-emerald-600 text-white' : 'bg-slate-100 text-slate-600 hover:bg-slate-200' }}">
                    Dalam Diskusi ({{ $metrics['in_discussion'] }})
                </a>
                <a href="{{ route('admin.inquiries.index', ['status' => 'closed', 'q' => $search]) }}"
                   class="px-3 py-1.5 rounded-full font-semibold whitespace-nowrap transition-colors {{ $status === 'closed' ? 'bg-slate-700 text-white' : 'bg-slate-100 text-slate-600 hover:bg-slate-200' }}">
                    Selesai ({{ $metrics['closed'] }})
                </a>
            </div>

            <!-- Search Field -->
            <form action="{{ route('admin.inquiries.index') }}" method="GET" class="flex items-center gap-2">
                <input type="hidden" name="status" value="{{ $status }}">
                <div class="relative w-full sm:w-64">
                    <input type="text" name="q" value="{{ $search }}" placeholder="Cari nama, WA, PT..."
                           class="w-full pl-8 pr-3 py-1.5 bg-slate-50 border border-stone-200 rounded text-xs text-slate-800 placeholder-slate-400 focus:outline-none focus:border-deep-navy">
                    <svg class="w-4 h-4 text-slate-400 absolute left-2.5 top-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                    </svg>
                </div>
                @if($search)
                    <a href="{{ route('admin.inquiries.index', ['status' => $status]) }}" class="text-xs text-slate-500 hover:text-slate-800">
                        Reset
                    </a>
                @endif
            </form>
        </div>

        <!-- Inquiries Table Card -->
        <div class="bg-white border border-stone-200 rounded-lg shadow-sm overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-left text-xs">
                    <thead class="bg-slate-50 border-b border-stone-200 text-slate-500 uppercase tracking-wider font-semibold text-[10px]">
                        <tr>
                            <th class="px-5 py-3.5">Waktu Masuk</th>
                            <th class="px-5 py-3.5">Status</th>
                            <th class="px-5 py-3.5">Calon Klien &amp; Perusahaan</th>
                            <th class="px-5 py-3.5">Kontak WhatsApp</th>
                            <th class="px-5 py-3.5">Solusi Diminati</th>
                            <th class="px-5 py-3.5">Target Waktu</th>
                            <th class="px-5 py-3.5 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-stone-100">
                        @forelse($inquiries as $inquiry)
                            <tr class="hover:bg-slate-50/80 transition-colors {{ $inquiry->status === 'new' ? 'bg-amber-50/30 font-medium' : '' }}">
                                <!-- Waktu -->
                                <td class="px-5 py-4 whitespace-nowrap text-slate-500">
                                    <div class="font-semibold text-slate-800">{{ $inquiry->created_at->translatedFormat('d M Y') }}</div>
                                    <div class="text-[10px] text-slate-400">{{ $inquiry->created_at->format('H:i') }} WIB ({{ $inquiry->created_at->diffForHumans() }})</div>
                                </td>

                                <!-- Status Badge -->
                                <td class="px-5 py-4 whitespace-nowrap">
                                    @if($inquiry->status === 'new')
                                        <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-[10px] font-bold bg-amber-100 text-amber-800 border border-amber-200">
                                            <span class="w-1.5 h-1.5 rounded-full bg-amber-600"></span>
                                            <span>Baru</span>
                                        </span>
                                    @elseif($inquiry->status === 'contacted')
                                        <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-[10px] font-bold bg-sky-100 text-sky-800 border border-sky-200">
                                            <span class="w-1.5 h-1.5 rounded-full bg-sky-600"></span>
                                            <span>Dihubungi</span>
                                        </span>
                                    @elseif($inquiry->status === 'in_discussion')
                                        <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-[10px] font-bold bg-emerald-100 text-emerald-800 border border-emerald-200">
                                            <span class="w-1.5 h-1.5 rounded-full bg-emerald-600"></span>
                                            <span>Dalam Diskusi</span>
                                        </span>
                                    @else
                                        <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-[10px] font-bold bg-slate-100 text-slate-600 border border-slate-200">
                                            <span>Selesai</span>
                                        </span>
                                    @endif
                                </td>

                                <!-- Nama & Perusahaan -->
                                <td class="px-5 py-4">
                                    <div class="font-bold text-deep-navy text-sm">{{ $inquiry->name }}</div>
                                    <div class="text-slate-500 text-xs">{{ $inquiry->company ?: '-' }}</div>
                                </td>

                                <!-- WhatsApp Button -->
                                <td class="px-5 py-4 whitespace-nowrap">
                                    <div class="flex items-center gap-2">
                                        <span class="font-semibold text-slate-800">{{ $inquiry->whatsapp }}</span>
                                        <a href="{{ $inquiry->whatsapp_chat_url }}" target="_blank" rel="noopener noreferrer"
                                           title="Chat Klien via WhatsApp"
                                           class="inline-flex items-center gap-1 px-2 py-1 bg-emerald-600 hover:bg-emerald-700 text-white rounded text-[10px] font-bold tracking-wide transition-colors">
                                            <svg class="w-3 h-3 fill-white" viewBox="0 0 24 24">
                                                <path d="M12.031 6.172c-3.181 0-5.767 2.586-5.768 5.766-.001 1.298.38 2.27 1.019 3.287l-.711 2.598 2.664-.698c.974.55 1.776.812 2.796.812 3.179 0 5.767-2.587 5.768-5.766 0-3.18-2.588-5.799-5.768-5.799zm3.387 8.24c-.144.405-.837.774-1.17.822-.312.043-.687.067-2.128-.535-1.716-.717-2.825-2.455-2.91-2.57-.087-.114-.694-.925-.694-1.765 0-.84.44-1.253.597-1.425.158-.173.345-.216.46-.216.115 0 .23 0 .33.006.107.006.25.04.388.373.144.346.49 1.199.533 1.286.044.086.072.187.015.301-.058.115-.087.187-.173.287-.087.1-.184.223-.263.298-.09.086-.184.18-.079.36.105.18.468.772 1.004 1.25.69.615 1.272.805 1.452.894.18.087.288.072.396-.057.108-.13.46-.535.584-.722.122-.187.245-.158.41-.097.166.06.994.469 1.165.556.172.086.287.13.33.202.043.072.043.418-.101.823z" />
                                                <path fill-rule="evenodd" clip-rule="evenodd" d="M12 2C6.477 2 2 6.477 2 12c0 1.891.523 3.662 1.433 5.178L2 22l4.981-1.399C8.423 21.493 10.154 22 12 22c5.523 0 10-4.477 10-10S17.523 2 12 2zm0 18c-1.636 0-3.15-.49-4.417-1.332l-.317-.21-2.966.833.847-2.893-.231-.334C4.043 14.807 3.5 13.456 3.5 12c0-4.687 3.813-8.5 8.5-8.5s8.5 3.813 8.5 8.5-3.813 8.5-8.5 8.5z" />
                                            </svg>
                                            <span>Chat WA</span>
                                        </a>
                                    </div>
                                </td>

                                <!-- Solusi -->
                                <td class="px-5 py-4">
                                    <span class="inline-block px-2.5 py-1 rounded bg-slate-100 text-slate-700 text-[11px] font-semibold">
                                        {{ $inquiry->service ?: 'General' }}
                                    </span>
                                </td>

                                <!-- Budget / Timeline -->
                                <td class="px-5 py-4 whitespace-nowrap text-slate-500 text-xs">
                                    {{ $inquiry->budget ?: '-' }}
                                </td>

                                <!-- Aksi -->
                                <td class="px-5 py-4 whitespace-nowrap text-right">
                                    <a href="{{ route('admin.inquiries.show', $inquiry) }}"
                                       class="inline-flex items-center gap-1 px-3 py-1.5 rounded bg-deep-navy hover:bg-dark-navy text-white text-xs font-semibold transition-colors">
                                        <span>Buka Detail</span>
                                        <span>→</span>
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="px-5 py-12 text-center text-slate-400">
                                    <div class="max-w-sm mx-auto space-y-2">
                                        <svg class="w-10 h-10 mx-auto text-slate-300" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4" />
                                        </svg>
                                        <div class="text-sm font-semibold text-slate-600">Belum ada inquiry yang cocok</div>
                                        <p class="text-xs text-slate-400">Form yang disubmit melalui landing page akan langsung tampil di sini.</p>
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if($inquiries->hasPages())
                <div class="p-4 border-t border-stone-200 bg-slate-50">
                    {{ $inquiries->links() }}
                </div>
            @endif
        </div>

    </div>
</x-admin-layout>
