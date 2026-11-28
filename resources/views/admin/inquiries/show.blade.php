<x-admin-layout>
    <x-slot name="title">Detail Inquiry #{{ $inquiry->id }} - {{ $inquiry->name }} · ANNETA Admin</x-slot>

    <div class="space-y-6 max-w-5xl">

        <!-- Top Navigation & Action -->
        <div class="flex items-center justify-between gap-4">
            <a href="{{ route('admin.inquiries.index') }}"
               class="inline-flex items-center gap-1.5 text-xs font-semibold text-slate-500 hover:text-deep-navy transition-colors">
                <span>← Kembali ke Semua Inquiries</span>
            </a>

            <div class="flex items-center gap-3">
                <a href="{{ $inquiry->whatsapp_chat_url }}" target="_blank" rel="noopener noreferrer"
                   class="inline-flex items-center gap-2 px-4 py-2 rounded-md bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-bold tracking-wide transition-colors">
                    <svg class="w-4 h-4 fill-white" viewBox="0 0 24 24">
                        <path d="M12.031 6.172c-3.181 0-5.767 2.586-5.768 5.766-.001 1.298.38 2.27 1.019 3.287l-.711 2.598 2.664-.698c.974.55 1.776.812 2.796.812 3.179 0 5.767-2.587 5.768-5.766 0-3.18-2.588-5.799-5.799zm3.387 8.24c-.144.405-.837.774-1.17.822-.312.043-.687.067-2.128-.535-1.716-.717-2.825-2.455-2.91-2.57-.087-.114-.694-.925-.694-1.765 0-.84.44-1.253.597-1.425.158-.173.345-.216.46-.216.115 0 .23 0 .33.006.107.006.25.04.388.373.144.346.49 1.199.533 1.286.044.086.072.187.015.301-.058.115-.087.187-.173.287-.087.1-.184.223-.263.298-.09.086-.184.18-.079.36.105.18.468.772 1.004 1.25.69.615 1.272.805 1.452.894.18.087.288.072.396-.057.108-.13.46-.535.584-.722.122-.187.245-.158.41-.097.166.06.994.469 1.165.556.172.086.287.13.33.202.043.072.043.418-.101.823z" />
                        <path fill-rule="evenodd" clip-rule="evenodd" d="M12 2C6.477 2 2 6.477 2 12c0 1.891.523 3.662 1.433 5.178L2 22l4.981-1.399C8.423 21.493 10.154 22 12 22c5.523 0 10-4.477 10-10S17.523 2 12 2zm0 18c-1.636 0-3.15-.49-4.417-1.332l-.317-.21-2.966.833.847-2.893-.231-.334C4.043 14.807 3.5 13.456 3.5 12c0-4.687 3.813-8.5 8.5-8.5s8.5 3.813 8.5 8.5-3.813 8.5-8.5 8.5z" />
                    </svg>
                    <span>Hubungi Klien via WhatsApp</span>
                </a>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">

            <!-- Left Col (8 cols): Client Details & Message -->
            <div class="lg:col-span-8 space-y-6">

                <!-- Client Info Card -->
                <div class="bg-white border border-stone-200 rounded-lg p-6 shadow-sm space-y-5">
                    <div class="flex flex-wrap items-center justify-between gap-3 pb-4 border-b border-stone-200">
                        <div>
                            <span class="text-[10px] font-bold uppercase tracking-wider text-slate-400 block">ID INQUIRY #{{ $inquiry->id }}</span>
                            <h2 class="font-serif text-2xl font-bold text-deep-navy">{{ $inquiry->name }}</h2>
                            <div class="text-xs text-slate-500 mt-0.5">{{ $inquiry->company ?: 'Individu / Perusahaan belum dicantumkan' }}</div>
                        </div>

                        <div>
                            @if($inquiry->status === 'new')
                                <span class="px-3 py-1 rounded-full text-xs font-bold bg-amber-100 text-amber-800 border border-amber-200">
                                    Belum Dihubungi
                                </span>
                            @elseif($inquiry->status === 'contacted')
                                <span class="px-3 py-1 rounded-full text-xs font-bold bg-sky-100 text-sky-800 border border-sky-200">
                                    Sudah Dihubungi
                                </span>
                            @elseif($inquiry->status === 'in_discussion')
                                <span class="px-3 py-1 rounded-full text-xs font-bold bg-emerald-100 text-emerald-800 border border-emerald-200">
                                    Dalam Diskusi
                                </span>
                            @else
                                <span class="px-3 py-1 rounded-full text-xs font-bold bg-slate-100 text-slate-600 border border-slate-200">
                                    Selesai
                                </span>
                            @endif
                        </div>
                    </div>

                    <!-- Meta Grid -->
                    <div class="grid grid-cols-2 sm:grid-cols-3 gap-4 text-xs">
                        <div>
                            <span class="text-[10px] uppercase tracking-wider text-slate-400 block font-bold">Nomor WhatsApp</span>
                            <span class="font-bold text-deep-navy text-sm mt-0.5 block">{{ $inquiry->whatsapp }}</span>
                        </div>
                        <div>
                            <span class="text-[10px] uppercase tracking-wider text-slate-400 block font-bold">Solusi Diminati</span>
                            <span class="font-semibold text-slate-800 mt-0.5 block">{{ $inquiry->service ?: 'General' }}</span>
                        </div>
                        <div>
                            <span class="text-[10px] uppercase tracking-wider text-slate-400 block font-bold">Target Waktu</span>
                            <span class="font-semibold text-slate-800 mt-0.5 block">{{ $inquiry->budget ?: '-' }}</span>
                        </div>
                        <div>
                            <span class="text-[10px] uppercase tracking-wider text-slate-400 block font-bold">Waktu Pengiriman</span>
                            <span class="text-slate-600 mt-0.5 block">{{ $inquiry->created_at->format('d M Y, H:i') }} WIB</span>
                        </div>
                        <div>
                            <span class="text-[10px] uppercase tracking-wider text-slate-400 block font-bold">Bahasa Pilihan</span>
                            <span class="text-slate-600 mt-0.5 block uppercase font-semibold">{{ $inquiry->locale }}</span>
                        </div>
                    </div>

                    <!-- Message Body -->
                    <div class="pt-4 border-t border-stone-200">
                        <span class="text-[11px] uppercase tracking-wider text-slate-400 block font-bold mb-2">
                            Pesan &amp; Cakupan Kebutuhan Proyek:
                        </span>
                        <div class="p-4 bg-slate-50 border border-stone-200 rounded text-sm text-slate-800 whitespace-pre-wrap leading-relaxed">
                            {{ $inquiry->message }}
                        </div>
                    </div>
                </div>

                <!-- Privacy & Audit Information Card -->
                <div class="bg-white border border-stone-200 rounded-lg p-5 shadow-sm space-y-3">
                    <div class="flex items-center justify-between">
                        <h3 class="text-xs font-bold uppercase tracking-wider text-slate-500">
                            Informasi Audit Privasi (Zero Third-Party)
                        </h3>
                        <span class="text-[10px] px-2 py-0.5 rounded bg-emerald-50 text-emerald-700 font-bold border border-emerald-200">
                            Server-Side Direct Storage
                        </span>
                    </div>
                    <p class="text-xs text-slate-500">
                        Formulir ini dikirim langsung ke server Laravel internal tanpa perantara API pihak ketiga, CRM eksternal, atau skrip pelacak.
                    </p>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 text-xs text-slate-600 pt-2 border-t border-stone-100">
                        <div>
                            <span class="text-[10px] text-slate-400 uppercase font-bold block">Alamat IP Klien:</span>
                            <span class="font-mono text-xs">{{ $inquiry->ip_address ?: '-' }}</span>
                        </div>
                        <div>
                            <span class="text-[10px] text-slate-400 uppercase font-bold block">User Agent Browser:</span>
                            <span class="text-xs truncate block" title="{{ $inquiry->user_agent }}">{{ $inquiry->user_agent ?: '-' }}</span>
                        </div>
                    </div>
                </div>

            </div>

            <!-- Right Col (4 cols): Follow-up & Management -->
            <div class="lg:col-span-4 space-y-6">

                <!-- Update Status & Notes Form -->
                <div class="bg-white border border-stone-200 rounded-lg p-6 shadow-sm space-y-5">
                    <div>
                        <h3 class="font-bold text-sm text-deep-navy">Tindak Lanjut &amp; Status</h3>
                        <p class="text-xs text-slate-500 mt-1">Ubah status proses atau simpan catatan internal tim.</p>
                    </div>

                    <form action="{{ route('admin.inquiries.update', $inquiry) }}" method="POST" class="space-y-4">
                        @csrf
                        @method('PATCH')

                        <div>
                            <label for="status" class="block text-[11px] font-bold uppercase tracking-wider text-slate-500 mb-1.5">
                                Status Inquiry
                            </label>
                            <select id="status" name="status"
                                    class="w-full px-3 py-2 bg-slate-50 border border-stone-300 rounded text-xs text-deep-navy font-semibold focus:outline-none focus:border-deep-navy">
                                <option value="new" @selected($inquiry->status === 'new')>Belum Dihubungi (Baru)</option>
                                <option value="contacted" @selected($inquiry->status === 'contacted')>Sudah Dihubungi (Follow up)</option>
                                <option value="in_discussion" @selected($inquiry->status === 'in_discussion')>Dalam Diskusi / Penjajakan</option>
                                <option value="closed" @selected($inquiry->status === 'closed')>Selesai / Diarsipkan</option>
                            </select>
                        </div>

                        <div>
                            <label for="notes" class="block text-[11px] font-bold uppercase tracking-wider text-slate-500 mb-1.5">
                                Catatan Internal Admin
                            </label>
                            <textarea id="notes" name="notes" rows="4"
                                      placeholder="Tambahkan catatan tindak lanjut, misalnya: 'Sudah di-chat, meeting demo dijadwalkan Rabu jam 14.00'..."
                                      class="w-full px-3 py-2 bg-slate-50 border border-stone-300 rounded text-xs text-slate-800 placeholder-slate-400 focus:outline-none focus:border-deep-navy">{{ old('notes', $inquiry->notes) }}</textarea>
                        </div>

                        <button type="submit"
                                class="w-full py-2.5 bg-deep-navy hover:bg-dark-navy text-white text-xs font-bold uppercase tracking-wider rounded transition-colors cursor-pointer">
                            Simpan Perubahan
                        </button>
                    </form>
                </div>

                <!-- Danger Zone: Delete Inquiry -->
                <div class="bg-white border border-red-200 rounded-lg p-5 shadow-sm space-y-3">
                    <h4 class="text-xs font-bold text-red-900 uppercase tracking-wider">Hapus Inquiry</h4>
                    <p class="text-xs text-slate-500">
                        Jika inquiry ini merupakan pesan uji coba atau spam, Anda dapat menghapusnya secara permanen.
                    </p>
                    <form action="{{ route('admin.inquiries.destroy', $inquiry) }}" method="POST"
                          onsubmit="return confirm('Apakah Anda yakin ingin menghapus data inquiry ini?');">
                        @csrf
                        @method('DELETE')
                        <button type="submit"
                                class="w-full py-2 px-3 bg-red-50 hover:bg-red-100 text-red-700 border border-red-200 text-xs font-bold rounded transition-colors cursor-pointer">
                            Hapus Data Inquiry
                        </button>
                    </form>
                </div>

            </div>

        </div>

    </div>
</x-admin-layout>
