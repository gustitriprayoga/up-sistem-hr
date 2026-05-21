<div class="p-6">
    <!-- Header -->
    <div class="mb-8 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h1 class="text-2xl font-black text-slate-800 uppercase tracking-tighter">Approval Cuti & Izin</h1>
            <p class="text-slate-500 text-sm mt-1">Verifikasi pengajuan ketidakhadiran pegawai.</p>
        </div>
        
        <div class="flex items-center gap-2 bg-slate-100 p-1 rounded-2xl">
            <button wire:click="$set('statusFilter', 'pending')" 
                class="px-4 py-2 rounded-xl text-xs font-black uppercase tracking-widest transition-all {{ $statusFilter == 'pending' ? 'bg-white text-indigo-600 shadow-sm' : 'text-slate-500 hover:text-slate-700' }}">
                Pending
            </button>
            <button wire:click="$set('statusFilter', 'verifikasi')" 
                class="px-4 py-2 rounded-xl text-xs font-black uppercase tracking-widest transition-all {{ $statusFilter == 'verifikasi' ? 'bg-white text-indigo-600 shadow-sm' : 'text-slate-500 hover:text-slate-700' }}">
                Riwayat
            </button>
        </div>
    </div>

    <!-- Search & Filter -->
    <div class="mb-6">
        <div class="relative">
            <input type="text" wire:model.live.debounce.300ms="search" placeholder="Cari nama pegawai..." 
                class="w-full bg-white border border-slate-200 rounded-2xl px-5 py-4 pl-12 focus:ring-2 focus:ring-indigo-500 focus:border-transparent transition-all">
            <svg class="w-5 h-5 text-slate-400 absolute left-4 top-1/2 -translate-y-1/2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
            </svg>
        </div>
    </div>

    <!-- Table -->
    <div class="bg-white rounded-3xl shadow-sm border border-slate-100 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead class="bg-slate-50 border-b border-slate-100">
                    <tr>
                        <th class="px-6 py-4 text-left text-xs font-black text-slate-500 uppercase tracking-wider">Pegawai</th>
                        <th class="px-6 py-4 text-left text-xs font-black text-slate-500 uppercase tracking-wider">Jenis</th>
                        <th class="px-6 py-4 text-left text-xs font-black text-slate-500 uppercase tracking-wider">Tanggal</th>
                        <th class="px-6 py-4 text-left text-xs font-black text-slate-500 uppercase tracking-wider">Keterangan</th>
                        <th class="px-6 py-4 text-center text-xs font-black text-slate-500 uppercase tracking-wider">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($pengajuan as $item)
                        <tr class="hover:bg-slate-50/50 transition-colors">
                            <td class="px-6 py-4">
                                <div class="flex items-center gap-3">
                                    <div class="w-10 h-10 rounded-full bg-indigo-100 flex items-center justify-center text-indigo-700 font-black text-xs">
                                        {{ substr($item->userDetail->user->name ?? '?', 0, 1) }}
                                    </div>
                                    <div>
                                        <p class="font-bold text-slate-800">{{ $item->userDetail->user->name ?? 'Unknown' }}</p>
                                        <p class="text-[10px] text-slate-400 font-bold uppercase tracking-widest">{{ $item->userDetail->nip ?? '-' }}</p>
                                    </div>
                                </div>
                            </td>
                            <td class="px-6 py-4">
                                <span class="px-3 py-1 rounded-lg text-[10px] font-black uppercase tracking-widest
                                    {{ $item->status == 'sakit' ? 'bg-rose-100 text-rose-600' : 
                                       ($item->status == 'cuti' ? 'bg-indigo-100 text-indigo-600' : 'bg-amber-100 text-amber-600') }}">
                                    {{ $item->status }}
                                </span>
                            </td>
                            <td class="px-6 py-4 text-sm font-bold text-slate-600">
                                {{ \Carbon\Carbon::parse($item->tanggal)->translatedFormat('d F Y') }}
                            </td>
                            <td class="px-6 py-4">
                                <p class="text-xs text-slate-500 max-w-xs truncate" title="{{ $item->keterangan }}">
                                    {{ $item->keterangan }}
                                </p>
                            </td>
                            <td class="px-6 py-4">
                                <div class="flex items-center justify-center gap-2">
                                    <button wire:click="showDetail('{{ $item->id }}')" 
                                        class="p-2 rounded-xl bg-slate-100 text-slate-600 hover:bg-slate-200 transition-all" title="Lihat Detail">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                                        </svg>
                                    </button>

                                    @if(!$item->diverifikasi)
                                        <button wire:click="approve('{{ $item->id }}')" 
                                            class="p-2 rounded-xl bg-emerald-50 text-emerald-600 hover:bg-emerald-100 transition-all" title="Setujui">
                                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                                            </svg>
                                        </button>
                                        <button wire:click="reject('{{ $item->id }}')" 
                                            wire:confirm="Yakin ingin menolak pengajuan ini?"
                                            class="p-2 rounded-xl bg-rose-50 text-rose-600 hover:bg-rose-100 transition-all" title="Tolak">
                                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                                            </svg>
                                        </button>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-6 py-12 text-center text-slate-400 font-bold">
                                Tidak ada pengajuan {{ $statusFilter }}.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="px-6 py-4 border-t border-slate-100">
            {{ $pengajuan->links() }}
        </div>
    </div>

    <!-- Modal Detail -->
    @if($showDetailModal && $selectedPengajuan)
    <div class="fixed inset-0 z-50 overflow-y-auto" wire:keydown.escape="closeDetailModal">
        <div class="min-h-screen px-4 flex items-center justify-center py-8">
            <div class="fixed inset-0 bg-black/50 backdrop-blur-sm transition-opacity" wire:click="closeDetailModal"></div>
            
            <div class="relative bg-white rounded-3xl shadow-2xl w-full max-w-lg max-h-[90vh] overflow-y-auto">
                <!-- Modal Header -->
                <div class="sticky top-0 bg-white border-b border-slate-100 px-6 py-4 rounded-t-3xl z-10">
                    <div class="flex items-center justify-between">
                        <h2 class="text-xl font-black text-slate-800">Detail Pengajuan</h2>
                        <button wire:click="closeDetailModal" class="p-2 rounded-lg hover:bg-slate-100 transition-all">
                            <svg class="w-5 h-5 text-slate-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                        </button>
                    </div>
                </div>

                <!-- Modal Body -->
                <div class="p-6 space-y-5">
                    <div class="flex items-center gap-4 p-4 bg-slate-50 rounded-2xl">
                        <div class="w-16 h-16 rounded-full bg-indigo-100 flex items-center justify-center text-indigo-700 font-black text-xl">
                            {{ substr($selectedPengajuan->userDetail->user->name ?? '?', 0, 1) }}
                        </div>
                        <div>
                            <h4 class="font-black text-slate-800 text-lg">{{ $selectedPengajuan->userDetail->user->name ?? 'Unknown' }}</h4>
                            <p class="text-xs font-bold text-slate-500 uppercase tracking-widest">{{ $selectedPengajuan->userDetail->nip ?? '-' }}</p>
                        </div>
                    </div>

                    <div class="grid grid-cols-2 gap-3">
                        <div class="p-4 rounded-2xl border border-slate-100">
                            <p class="text-[10px] font-black text-slate-400 uppercase tracking-widest mb-1">Jenis Pengajuan</p>
                            <p class="font-bold text-slate-800 capitalize">{{ $selectedPengajuan->status }}</p>
                        </div>
                        <div class="p-4 rounded-2xl border border-slate-100">
                            <p class="text-[10px] font-black text-slate-400 uppercase tracking-widest mb-1">Tanggal</p>
                            <p class="font-bold text-slate-800">{{ \Carbon\Carbon::parse($selectedPengajuan->tanggal)->translatedFormat('d F Y') }}</p>
                        </div>
                    </div>

                    <div class="p-4 rounded-2xl border border-slate-100">
                        <p class="text-[10px] font-black text-slate-400 uppercase tracking-widest mb-1">Alasan / Keterangan</p>
                        <p class="text-sm font-medium text-slate-600 leading-relaxed">{{ $selectedPengajuan->keterangan }}</p>
                    </div>

                    @if($selectedPengajuan->foto_masuk)
                        <div class="p-4 rounded-2xl border border-slate-100">
                            <p class="text-[10px] font-black text-slate-400 uppercase tracking-widest mb-3">Lampiran Dokumentasi</p>
                            
                            @php
                                $extension = pathinfo($selectedPengajuan->foto_masuk, PATHINFO_EXTENSION);
                                $isImage = in_array(strtolower($extension), ['jpg', 'jpeg', 'png', 'gif']);
                            @endphp

                            @if($isImage)
                                <a href="{{ asset('storage/' . $selectedPengajuan->foto_masuk) }}" target="_blank" class="block group relative rounded-xl overflow-hidden">
                                    <img src="{{ asset('storage/' . $selectedPengajuan->foto_masuk) }}" class="w-full h-48 object-cover group-hover:scale-105 transition-transform duration-500">
                                    <div class="absolute inset-0 bg-slate-900/40 opacity-0 group-hover:opacity-100 transition-opacity flex items-center justify-center">
                                        <span class="text-white font-bold text-xs bg-white/20 backdrop-blur-md px-4 py-2 rounded-full border border-white/30">Lihat Fullscreen</span>
                                    </div>
                                </a>
                            @else
                                <a href="{{ asset('storage/' . $selectedPengajuan->foto_masuk) }}" target="_blank" 
                                    class="flex items-center gap-4 p-4 bg-indigo-50 border border-indigo-100 rounded-xl hover:bg-indigo-100 transition-all group">
                                    <div class="w-12 h-12 rounded-lg bg-white flex items-center justify-center text-indigo-600 shadow-sm group-hover:scale-110 transition-transform">
                                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z"/>
                                        </svg>
                                    </div>
                                    <div>
                                        <p class="text-xs font-black text-indigo-700 uppercase tracking-widest">{{ strtoupper($extension) }} Document</p>
                                        <p class="text-[10px] font-bold text-indigo-500">Klik untuk melihat atau mengunduh</p>
                                    </div>
                                </a>
                            @endif
                        </div>
                    @endif
                </div>

                <!-- Modal Footer -->
                <div class="sticky bottom-0 bg-white border-t border-slate-100 px-6 py-4 rounded-b-3xl flex justify-end gap-2">
                    <button wire:click="closeDetailModal" class="px-6 py-2.5 bg-slate-100 hover:bg-slate-200 text-slate-700 rounded-xl font-bold text-sm transition-all">
                        Tutup
                    </button>
                    @if(!$selectedPengajuan->diverifikasi)
                        <button wire:click="approve('{{ $selectedPengajuan->id }}')" class="px-6 py-2.5 bg-emerald-600 hover:bg-emerald-700 text-white rounded-xl font-bold text-sm transition-all shadow-md shadow-emerald-600/20">
                            ✓ Setujui
                        </button>
                    @endif
                </div>
            </div>
        </div>
    </div>
    @endif
</div>
