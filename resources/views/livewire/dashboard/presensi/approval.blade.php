<div class="p-6 animate-fade-in-up">
    <!-- Header -->
    <div class="mb-6 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h1 class="text-2xl sm:text-3xl font-black text-slate-800 uppercase tracking-tighter">Approval Cuti & Izin</h1>
            <p class="text-slate-500 text-sm mt-1">Verifikasi pengajuan ketidakhadiran pegawai.</p>
        </div>
        
        <div class="flex items-center gap-2 bg-slate-100 p-1 rounded-2xl">
            <button wire:click="$set('statusFilter', 'pending')" 
                class="px-4 py-2 rounded-xl text-xs font-black uppercase tracking-widest transition-all flex items-center gap-2 {{ $statusFilter == 'pending' ? 'bg-white text-amber-600 shadow-sm' : 'text-slate-500 hover:text-slate-700' }}">
                <span class="w-2 h-2 rounded-full bg-amber-500 animate-pulse"></span>
                Pending
                @if(($statistik['pending'] ?? 0) > 0)
                    <span class="px-1.5 py-0.5 rounded-full bg-amber-100 text-amber-700 text-[9px]">{{ $statistik['pending'] }}</span>
                @endif
            </button>
            <button wire:click="$set('statusFilter', 'verifikasi')" 
                class="px-4 py-2 rounded-xl text-xs font-black uppercase tracking-widest transition-all {{ $statusFilter == 'verifikasi' ? 'bg-white text-indigo-600 shadow-sm' : 'text-slate-500 hover:text-slate-700' }}">
                Riwayat
            </button>
        </div>
    </div>

    <!-- Statistik Cards -->
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
        <!-- Pending -->
        <div class="bg-gradient-to-br from-amber-500 to-orange-600 p-5 rounded-3xl text-white relative overflow-hidden shadow-lg shadow-amber-500/20">
            <div class="absolute -right-4 -top-4 opacity-10">
                <svg class="w-24 h-24" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm-1 16h-2v-2h2v2zm2.07-7.75l-.9.92C11.45 11.9 11 12.5 11 14h-2v-.5c0-1.1.45-2.1 1.17-2.83l1.24-1.26c.37-.36.59-.86.59-1.41 0-1.1-.9-2-2-2s-2 .9-2 2H6c0-2.21 1.79-4 4-4s4 1.79 4 4c0 .88-.36 1.68-.93 2.25z"/></svg>
            </div>
            <div class="relative z-10">
                <p class="text-amber-100 text-[10px] font-black uppercase tracking-widest mb-2">Menunggu Persetujuan</p>
                <h4 class="text-3xl font-black tracking-tighter">{{ $statistik['pending'] ?? 0 }}</h4>
                <p class="text-amber-100 text-[10px] font-bold mt-1">Pengajuan</p>
            </div>
        </div>

        <!-- Hari Ini -->
        <div class="bg-white/80 backdrop-blur-md p-5 rounded-3xl border border-white/50 shadow-sm">
            <div class="flex items-center gap-2 mb-2">
                <div class="w-8 h-8 rounded-lg bg-indigo-100 flex items-center justify-center text-indigo-600">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                </div>
                <p class="text-[10px] font-black text-slate-500 uppercase tracking-widest">Diajukan Hari Ini</p>
            </div>
            <h4 class="text-3xl font-black text-indigo-600">{{ $statistik['today'] ?? 0 }}</h4>
            <p class="text-[10px] text-slate-400 font-bold mt-1">{{ now()->translatedFormat('d F Y') }}</p>
        </div>

        <!-- Minggu Ini -->
        <div class="bg-white/80 backdrop-blur-md p-5 rounded-3xl border border-white/50 shadow-sm">
            <div class="flex items-center gap-2 mb-2">
                <div class="w-8 h-8 rounded-lg bg-purple-100 flex items-center justify-center text-purple-600">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                </div>
                <p class="text-[10px] font-black text-slate-500 uppercase tracking-widest">Total Minggu Ini</p>
            </div>
            <h4 class="text-3xl font-black text-purple-600">{{ $statistik['this_week'] ?? 0 }}</h4>
            <p class="text-[10px] text-slate-400 font-bold mt-1">Dalam 7 hari</p>
        </div>

        <!-- Disetujui Bulan Ini -->
        <div class="bg-white/80 backdrop-blur-md p-5 rounded-3xl border border-white/50 shadow-sm">
            <div class="flex items-center gap-2 mb-2">
                <div class="w-8 h-8 rounded-lg bg-emerald-100 flex items-center justify-center text-emerald-600">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                </div>
                <p class="text-[10px] font-black text-slate-500 uppercase tracking-widest">Disetujui Bulan Ini</p>
            </div>
            <h4 class="text-3xl font-black text-emerald-600">{{ $statistik['approved_month'] ?? 0 }}</h4>
            <p class="text-[10px] text-slate-400 font-bold mt-1">{{ now()->translatedFormat('F Y') }}</p>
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
    <template x-teleport="body">
    <div class="fixed inset-0 z-[55] overflow-y-auto" wire:keydown.escape="closeDetailModal">
        <div class="min-h-screen flex items-end sm:items-center justify-center sm:p-4">
            <div class="fixed inset-0 bg-black/60 backdrop-blur-sm transition-opacity" wire:click="closeDetailModal"></div>
            
            <div class="relative bg-white sm:rounded-3xl shadow-2xl w-full sm:max-w-2xl h-screen sm:h-auto sm:max-h-[90vh] overflow-hidden flex flex-col">
                <!-- Modal Header -->
                <div class="bg-white border-b border-slate-100 px-4 sm:px-6 py-4 z-10 flex-shrink-0">
                    <div class="flex items-center justify-between">
                        <div>
                            <h2 class="text-lg sm:text-xl font-black text-slate-800">Detail Pengajuan</h2>
                            <p class="text-[10px] font-bold text-slate-400 uppercase tracking-widest mt-0.5">Verifikasi pengajuan ketidakhadiran</p>
                        </div>
                        <button wire:click="closeDetailModal" class="p-2 rounded-lg hover:bg-slate-100 transition-all">
                            <svg class="w-5 h-5 text-slate-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                        </button>
                    </div>
                </div>

                <!-- Modal Body (Scrollable) -->
                <div class="flex-1 overflow-y-auto p-4 sm:p-6 space-y-5">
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
                                $extension = strtolower(pathinfo($selectedPengajuan->foto_masuk, PATHINFO_EXTENSION));
                                $isImage = in_array($extension, ['jpg', 'jpeg', 'png', 'gif', 'webp']);
                                $isPdf = $extension === 'pdf';
                                $isDoc = in_array($extension, ['doc', 'docx']);
                                $fileUrl = asset('storage/' . $selectedPengajuan->foto_masuk);
                                $fileName = basename($selectedPengajuan->foto_masuk);

                                $fileIcon = match(true) {
                                    $isImage => 'bg-emerald-100 text-emerald-600',
                                    $isPdf => 'bg-rose-100 text-rose-600',
                                    $isDoc => 'bg-blue-100 text-blue-600',
                                    default => 'bg-slate-100 text-slate-600'
                                };
                            @endphp

                            <button wire:click="viewDocument" 
                                class="w-full flex items-center gap-4 p-4 bg-gradient-to-br from-indigo-50 to-purple-50 border-2 border-indigo-100 rounded-2xl hover:border-indigo-300 hover:shadow-lg hover:shadow-indigo-200/40 transition-all group">
                                <div class="w-14 h-14 rounded-2xl bg-white shadow-sm flex items-center justify-center {{ $fileIcon }} group-hover:scale-110 transition-transform">
                                    @if($isImage)
                                        <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                                    @elseif($isPdf)
                                        <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                                    @else
                                        <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z"/></svg>
                                    @endif
                                </div>
                                <div class="flex-1 text-left min-w-0">
                                    <p class="text-sm font-black text-slate-800 truncate">{{ $fileName }}</p>
                                    <p class="text-[10px] font-bold text-slate-500 uppercase tracking-widest mt-0.5">{{ strtoupper($extension) }} · Klik untuk membuka</p>
                                </div>
                                <div class="flex-shrink-0 w-10 h-10 rounded-xl bg-indigo-600 text-white flex items-center justify-center group-hover:scale-110 transition-transform">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                                </div>
                            </button>
                        </div>
                    @endif
                </div>

                <!-- Modal Footer -->
                <div class="bg-white border-t border-slate-100 px-4 sm:px-6 py-4 flex flex-col sm:flex-row sm:justify-end gap-2 flex-shrink-0">
                    <button wire:click="closeDetailModal" class="px-6 py-2.5 bg-slate-100 hover:bg-slate-200 text-slate-700 rounded-xl font-bold text-sm transition-all">
                        Tutup
                    </button>
                    @if(!$selectedPengajuan->diverifikasi)
                        <button wire:click="reject('{{ $selectedPengajuan->id }}')" 
                            wire:confirm="Yakin ingin menolak pengajuan ini?"
                            class="px-6 py-2.5 bg-rose-50 hover:bg-rose-100 text-rose-700 rounded-xl font-bold text-sm transition-all">
                            ✕ Tolak
                        </button>
                        <button wire:click="approve('{{ $selectedPengajuan->id }}')" class="px-6 py-2.5 bg-emerald-600 hover:bg-emerald-700 text-white rounded-xl font-bold text-sm transition-all shadow-md shadow-emerald-600/20">
                            ✓ Setujui
                        </button>
                    @endif
                </div>
            </div>
        </div>
    </div>
    </template>
    @endif

    <!-- Fullscreen Document Viewer -->
    @if($showDocumentViewer && $selectedPengajuan && $selectedPengajuan->foto_masuk)
        @php
            $vExt = strtolower(pathinfo($selectedPengajuan->foto_masuk, PATHINFO_EXTENSION));
            $vIsImage = in_array($vExt, ['jpg', 'jpeg', 'png', 'gif', 'webp']);
            $vIsPdf = $vExt === 'pdf';
            $vIsDoc = in_array($vExt, ['doc', 'docx']);
            $vUrl = asset('storage/' . $selectedPengajuan->foto_masuk);
            $vName = basename($selectedPengajuan->foto_masuk);
        @endphp
        <template x-teleport="body">
        <div class="fixed inset-0 z-[100] bg-slate-900 flex flex-col" wire:keydown.escape="closeDocumentViewer">
            <!-- Top Bar -->
            <div class="flex items-center justify-between p-4 sm:px-6 bg-slate-900/80 border-b border-white/10 flex-shrink-0">
                <div class="flex items-center gap-3 min-w-0">
                    <div class="w-10 h-10 rounded-xl bg-white/10 backdrop-blur-md flex items-center justify-center text-white flex-shrink-0">
                        @if($vIsImage)
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                        @else
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                        @endif
                    </div>
                    <div class="min-w-0">
                        <p class="text-sm sm:text-base font-black text-white truncate">{{ $vName }}</p>
                        <p class="text-[10px] font-bold text-white/50 uppercase tracking-widest">{{ strtoupper($vExt) }} Document Viewer · {{ $selectedPengajuan->userDetail->user->name ?? 'Unknown' }}</p>
                    </div>
                </div>
                <button wire:click="closeDocumentViewer" class="flex-shrink-0 p-2 rounded-xl bg-white/10 hover:bg-white/20 text-white transition-all">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                </button>
            </div>

            <!-- Document Area -->
            <div class="flex-1 overflow-auto flex items-center justify-center p-2 sm:p-6">
                @if($vIsImage)
                    <img src="{{ $vUrl }}" alt="{{ $vName }}" class="max-w-full max-h-full object-contain rounded-xl shadow-2xl">
                @elseif($vIsPdf)
                    <iframe src="{{ $vUrl }}" class="w-full h-full bg-white rounded-xl shadow-2xl" frameborder="0"></iframe>
                @elseif($vIsDoc)
                    <div class="max-w-md w-full bg-white rounded-3xl p-8 sm:p-12 text-center shadow-2xl">
                        <div class="w-24 h-24 mx-auto mb-6 rounded-3xl bg-gradient-to-br from-blue-500 to-indigo-600 flex items-center justify-center text-white shadow-xl shadow-blue-500/30">
                            <svg class="w-12 h-12" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                        </div>
                        <p class="text-2xl font-black text-slate-800 mb-2">{{ strtoupper($vExt) }} Document</p>
                        <p class="text-sm font-bold text-slate-500 mb-6 break-all">{{ $vName }}</p>
                        <p class="text-sm text-slate-500 leading-relaxed">File Microsoft Word tidak bisa di-preview langsung di browser. Silakan unduh untuk melihatnya.</p>
                    </div>
                @endif
            </div>

            <!-- Bottom Action Bar -->
            <div class="flex flex-col sm:flex-row items-stretch sm:items-center justify-between gap-3 p-4 sm:px-6 bg-slate-900/80 border-t border-white/10 flex-shrink-0">
                <p class="text-[10px] font-bold text-white/50 uppercase tracking-widest hidden sm:block">Tekan ESC untuk menutup</p>
                <div class="flex items-center gap-2">
                    <a href="{{ $vUrl }}" target="_blank" class="flex-1 sm:flex-none flex items-center justify-center gap-2 px-5 py-3 bg-white/10 hover:bg-white/20 text-white rounded-xl font-bold text-sm transition-all">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/></svg>
                        Buka di Tab Baru
                    </a>
                    <a href="{{ $vUrl }}" download="{{ $vName }}" class="flex-1 sm:flex-none flex items-center justify-center gap-2 px-5 py-3 bg-indigo-600 hover:bg-indigo-700 text-white rounded-xl font-bold text-sm transition-all shadow-lg shadow-indigo-600/30">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a2 2 0 002 2h12a2 2 0 002-2v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/></svg>
                        Download
                    </a>
                </div>
            </div>
        </div>
        </template>
    @endif
</div>
