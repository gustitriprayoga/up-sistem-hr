
<div class="p-6 animate-fade-in-up" x-data="{ showModalGenerate: @entangle('showModalGenerate') }">
    <!-- Header -->
    <div class="mb-8 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h1 class="text-2xl sm:text-3xl font-black text-slate-800 uppercase tracking-tighter">Siklus Penggajian</h1>
            <p class="text-slate-500 text-sm mt-1">Kelola pembuatan dan kalkulasi gaji bulanan otomatis.</p>
        </div>
        <button @click="showModalGenerate = true" 
            class="flex items-center gap-2 px-6 py-3 bg-indigo-600 hover:bg-indigo-700 text-white rounded-2xl font-black uppercase tracking-widest text-xs shadow-lg shadow-indigo-600/20 transition-all">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
            Buka Periode Gaji
        </button>
    </div>

    <!-- Stats Section -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
        <div class="bg-white p-6 rounded-[2rem] border border-slate-100 shadow-sm">
            <div class="flex items-center gap-4 mb-2">
                <div class="w-10 h-10 rounded-xl bg-indigo-50 text-indigo-600 flex items-center justify-center">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                </div>
                <span class="text-[10px] font-black text-slate-400 uppercase tracking-widest">Total Periode</span>
            </div>
            <div class="text-2xl font-black text-slate-800">{{ $history->total() }}</div>
        </div>
        <div class="bg-white p-6 rounded-[2rem] border border-slate-100 shadow-sm">
            <div class="flex items-center gap-4 mb-2">
                <div class="w-10 h-10 rounded-xl bg-amber-50 text-amber-600 flex items-center justify-center">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                </div>
                <span class="text-[10px] font-black text-slate-400 uppercase tracking-widest">Status Draft</span>
            </div>
            <div class="text-2xl font-black text-slate-800">{{ $history->where('status', 'draft')->count() }}</div>
        </div>
        <div class="bg-white p-6 rounded-[2rem] border border-slate-100 shadow-sm">
            <div class="flex items-center gap-4 mb-2">
                <div class="w-10 h-10 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                </div>
                <span class="text-[10px] font-black text-slate-400 uppercase tracking-widest">Selesai Dibayar</span>
            </div>
            <div class="text-2xl font-black text-slate-800">{{ $history->where('status', 'dibayar')->count() }}</div>
        </div>
    </div>

    <!-- History Table -->
    <div class="bg-white rounded-[2.5rem] border border-slate-100 overflow-hidden shadow-sm shadow-slate-200/50">
        <div class="px-8 py-6 border-b border-slate-50 flex items-center justify-between">
            <h2 class="text-sm font-black text-slate-800 uppercase tracking-widest">Riwayat Penggajian</h2>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead class="bg-slate-50">
                    <tr>
                        <th class="px-8 py-4 text-[10px] font-black text-slate-400 uppercase tracking-widest">Periode</th>
                        <th class="px-8 py-4 text-[10px] font-black text-slate-400 uppercase tracking-widest">Status</th>
                        <th class="px-8 py-4 text-[10px] font-black text-slate-400 uppercase tracking-widest text-center">Jumlah Pegawai</th>
                        <th class="px-8 py-4 text-[10px] font-black text-slate-400 uppercase tracking-widest">Dibuat Oleh</th>
                        <th class="px-8 py-4 text-[10px] font-black text-slate-400 uppercase tracking-widest text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-50">
                    @forelse($history as $item)
                        <tr class="hover:bg-slate-50/50 transition-colors">
                            <td class="px-8 py-5">
                                <div class="flex flex-col">
                                    <span class="font-black text-slate-800 text-sm">{{ $listBulan[sprintf('%02d', $item->bulan)] }} {{ $item->tahun }}</span>
                                    <span class="text-[9px] font-bold text-slate-400 uppercase tracking-widest">Periode: {{ $item->bulan }}/{{ $item->tahun }}</span>
                                </div>
                            </td>
                            <td class="px-8 py-5">
                                @php
                                    $colors = [
                                        'draft' => 'bg-amber-100 text-amber-600',
                                        'diproses' => 'bg-indigo-100 text-indigo-600',
                                        'disetujui' => 'bg-emerald-100 text-emerald-600',
                                        'dibayar' => 'bg-emerald-500 text-white',
                                    ];
                                @endphp
                                <span class="px-3 py-1 rounded-full text-[9px] font-black uppercase tracking-widest {{ $colors[$item->status] }}">
                                    {{ $item->status }}
                                </span>
                            </td>
                            <td class="px-8 py-5 text-center font-bold text-slate-600">
                                {{ $item->details_count }} Pegawai
                            </td>
                            <td class="px-8 py-5">
                                <div class="text-xs font-bold text-slate-600">{{ $item->pembuat->name ?? 'System' }}</div>
                                <div class="text-[9px] text-slate-400 font-medium">{{ $item->created_at->format('d/m/Y H:i') }}</div>
                            </td>
                            <td class="px-8 py-5 text-right">
                                <div class="flex items-center justify-end gap-2">
                                    <a href="{{ route('admin.payroll.detail', $item->id) }}" class="p-2 rounded-xl bg-slate-100 hover:bg-indigo-100 text-slate-500 hover:text-indigo-600 transition-all" title="Lihat Detail">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                                    </a>
                                    @if($item->status === 'draft')
                                        <button wire:click="delete('{{ $item->id }}')" wire:confirm="Yakin ingin menghapus draf gaji ini?" 
                                            class="p-2 rounded-xl bg-rose-50 hover:bg-rose-100 text-rose-600 transition-all">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                        </button>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-8 py-12 text-center text-slate-400 font-bold italic">Belum ada riwayat penggajian.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="px-8 py-4 bg-slate-50 border-t border-slate-100">
            {{ $history->links() }}
        </div>
    </div>

    <!-- Modal Generate -->
    <template x-teleport="body">
        <div x-show="showModalGenerate" class="fixed inset-0 z-[60] overflow-y-auto" x-cloak>
            <div class="flex items-end sm:items-center justify-center min-h-screen p-4">
                <div x-show="showModalGenerate" x-transition.opacity class="fixed inset-0 bg-slate-900/60 backdrop-blur-sm" @click="showModalGenerate = false"></div>
                
                <div x-show="showModalGenerate" x-transition.scale.95 
                     class="relative bg-white rounded-[2.5rem] shadow-2xl w-full max-w-md overflow-hidden transform transition-all">
                    
                    <div class="px-8 py-6 border-b border-slate-100 flex items-center justify-between">
                        <h3 class="text-xl font-black text-slate-800 uppercase tracking-tighter">Buka Periode Gaji</h3>
                        <button @click="showModalGenerate = false" class="text-slate-400 hover:text-slate-600 transition-colors">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                        </button>
                    </div>

                    <div class="p-8 space-y-6">
                        <p class="text-sm text-slate-500 leading-relaxed">Pilih bulan dan tahun periode gaji yang ingin diproses. Sistem akan melakukan kalkulasi otomatis berdasarkan konfigurasi tiap pegawai.</p>
                        
                        <div class="grid grid-cols-2 gap-4">
                            <div>
                                <label class="block text-[10px] font-black text-slate-500 uppercase tracking-widest mb-2">Bulan</label>
                                <select wire:model="bulan" class="w-full bg-slate-50 border-transparent rounded-2xl px-4 py-3 text-sm font-bold focus:bg-white focus:ring-4 focus:ring-indigo-500/5 transition-all">
                                    @foreach($listBulan as $val => $label)
                                        <option value="{{ $val }}">{{ $label }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div>
                                <label class="block text-[10px] font-black text-slate-500 uppercase tracking-widest mb-2">Tahun</label>
                                <select wire:model="tahun" class="w-full bg-slate-50 border-transparent rounded-2xl px-4 py-3 text-sm font-bold focus:bg-white focus:ring-4 focus:ring-indigo-500/5 transition-all">
                                    @for($y = date('Y'); $y >= date('Y')-2; $y--)
                                        <option value="{{ $y }}">{{ $y }}</option>
                                    @endfor
                                </select>
                            </div>
                        </div>

                        <div class="p-4 bg-indigo-50 rounded-2xl border border-indigo-100 flex gap-4">
                            <div class="w-8 h-8 rounded-full bg-indigo-600 text-white flex-shrink-0 flex items-center justify-center">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                            </div>
                            <p class="text-[10px] text-indigo-700 font-bold leading-normal italic">Pastikan seluruh konfigurasi gaji pegawai telah diperbarui sebelum menjalankan proses ini.</p>
                        </div>
                    </div>

                    <div class="px-8 py-6 bg-slate-50 border-t border-slate-100 flex gap-3">
                        <button @click="showModalGenerate = false" class="flex-1 px-6 py-3 bg-white border border-slate-200 text-slate-600 rounded-2xl font-black uppercase tracking-widest text-xs transition-all shadow-sm">Batal</button>
                        <button wire:click="generate" wire:loading.attr="disabled" 
                            class="flex-[2] px-6 py-3 bg-indigo-600 hover:bg-indigo-700 text-white rounded-2xl font-black uppercase tracking-widest text-xs shadow-lg shadow-indigo-600/20 transition-all flex items-center justify-center gap-2">
                            <span wire:loading.remove>Mulai Kalkulasi</span>
                            <span wire:loading>Memproses...</span>
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </template>
</div>
