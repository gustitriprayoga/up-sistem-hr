<div class="p-6 animate-fade-in-up" x-data="{ showModal: @entangle('showPreviewModal') }">
    <!-- Header -->
    <div class="mb-8 flex flex-col md:flex-row md:items-center md:justify-between gap-6">
        <div>
            <h1 class="text-2xl sm:text-3xl font-black text-slate-800 uppercase tracking-tighter">Portal Slip Gaji</h1>
            <p class="text-slate-500 text-sm mt-1">Akses arsip dan unduh slip gaji bulanan Anda secara mandiri.</p>
        </div>
        
        <!-- Filter Tahun -->
        <div class="flex items-center gap-3">
            <span class="text-xs font-black text-slate-400 uppercase tracking-widest">Tahun:</span>
            <select wire:model.live="searchYear" class="px-4 py-3 bg-white border border-slate-200 text-slate-700 text-xs font-bold rounded-2xl shadow-sm focus:outline-none focus:ring-2 focus:ring-indigo-500 transition-all">
                @for($y = now()->year; $y >= now()->year - 5; $y--)
                    <option value="{{ $y }}">{{ $y }}</option>
                @endfor
            </select>
        </div>
    </div>

    <!-- Error/Notice State -->
    @if(isset($error))
        <div class="p-8 bg-red-50 border border-red-100 rounded-[2rem] text-center max-w-2xl mx-auto">
            <div class="w-16 h-16 bg-red-100 text-red-600 rounded-full flex items-center justify-center mx-auto mb-4">
                <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
            </div>
            <h3 class="text-lg font-bold text-red-800 uppercase tracking-tight">Akun Belum Terhubung</h3>
            <p class="text-red-600 text-sm mt-2">{{ $error }}</p>
        </div>
    @else
        <!-- Slips Grid -->
        @if($slips->isEmpty())
            <div class="p-16 bg-white border border-slate-100 rounded-[2rem] text-center shadow-sm max-w-2xl mx-auto animate-pulse">
                <div class="w-16 h-16 bg-slate-50 text-slate-400 rounded-full flex items-center justify-center mx-auto mb-4">
                    <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                </div>
                <h3 class="text-base font-black text-slate-700 uppercase tracking-widest">Tidak Ada Data</h3>
                <p class="text-slate-400 text-xs mt-2">Belum ada slip gaji yang dipublikasikan pada tahun {{ $searchYear }}.</p>
            </div>
        @else
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                @foreach($slips as $slip)
                    @php
                        $isApproved = $slip->penggajian->status === 'disetujui';
                    @endphp
                    <div class="bg-white p-6 rounded-[2rem] border border-slate-100 shadow-sm relative overflow-hidden group hover:shadow-md hover:border-slate-200 transition-all duration-300">
                        <div class="absolute -right-4 -top-4 w-24 h-24 bg-indigo-50/30 rounded-full blur-3xl group-hover:bg-indigo-100/30 transition-all"></div>
                        
                        <div class="relative">
                            <!-- Bulan & Tahun -->
                            <div class="flex items-center justify-between mb-4">
                                <div>
                                    <h3 class="text-lg font-black text-slate-800 uppercase tracking-tight">
                                        {{ $listBulan[sprintf('%02d', $slip->penggajian->bulan)] }}
                                    </h3>
                                    <span class="text-[10px] font-black text-slate-400 uppercase tracking-widest block mt-0.5">
                                        Tahun {{ $slip->penggajian->tahun }}
                                    </span>
                                </div>
                                <span class="px-3 py-1 rounded-full text-[8px] font-black uppercase tracking-widest bg-emerald-50 text-emerald-600">
                                    Dibayar
                                </span>
                            </div>

                            <hr class="border-slate-100 my-4" />

                            <!-- Gaji Bersih Detail -->
                            <div class="space-y-2 mb-6">
                                <div class="flex justify-between items-center text-xs">
                                    <span class="text-slate-400">Total Pendapatan</span>
                                    <span class="font-bold text-slate-700">Rp {{ number_format($slip->total_pendapatan, 0, ',', '.') }}</span>
                                </div>
                                <div class="flex justify-between items-center text-xs">
                                    <span class="text-slate-400">Total Potongan</span>
                                    <span class="font-bold text-rose-600">-Rp {{ number_format($slip->total_potongan, 0, ',', '.') }}</span>
                                </div>
                                <div class="flex justify-between items-center pt-2 border-t border-dashed border-slate-100">
                                    <span class="text-xs font-black text-slate-500 uppercase tracking-wide">Penerimaan Bersih</span>
                                    <span class="text-sm font-black text-indigo-600">Rp {{ number_format($slip->gaji_bersih, 0, ',', '.') }}</span>
                                </div>
                            </div>

                            <!-- Tombol Aksi -->
                            <div class="grid grid-cols-2 gap-3 pt-2">
                                <button wire:click="openPreview('{{ $slip->id }}')"
                                    class="py-3 px-4 bg-slate-50 border border-slate-100 hover:bg-slate-100 text-slate-600 rounded-xl text-xs font-black uppercase tracking-wider transition-all flex items-center justify-center gap-1.5 shadow-sm">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                                    Pratinjau
                                </button>
                                <a href="{{ route('admin.payroll.download-slip', $slip->id) }}"
                                    class="py-3 px-4 bg-indigo-600 hover:bg-indigo-700 text-white rounded-xl text-xs font-black uppercase tracking-wider transition-all flex items-center justify-center gap-1.5 shadow-md shadow-indigo-600/10 hover:shadow-indigo-600/20 text-center">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/></svg>
                                    Unduh PDF
                                </a>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>

            <!-- Pagination -->
            <div class="mt-8">
                {{ $slips->links() }}
            </div>
        @endif
    @endif

    <!-- Fullscreen PDF Preview Modal -->
    <template x-teleport="body">
        <div x-show="showModal" 
            class="fixed inset-0 z-[100] flex flex-col bg-slate-900"
            x-transition:enter="transition ease-out duration-300"
            x-transition:enter-start="opacity-0 translate-y-4"
            x-transition:enter-end="opacity-100 translate-y-0"
            x-transition:leave="transition ease-in duration-200"
            x-transition:leave-start="opacity-100 translate-y-0"
            x-transition:leave-end="opacity-0 translate-y-4"
            style="display: none;">
            
            <!-- Modal Header -->
            <div class="px-6 py-4 bg-slate-950/85 backdrop-blur-md border-b border-slate-800 flex items-center justify-between shadow-lg">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 bg-indigo-500/10 rounded-xl flex items-center justify-center text-indigo-400">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                    </div>
                    <div>
                        <h3 class="text-sm font-black text-white uppercase tracking-wider">Pratinjau Slip Gaji</h3>
                        <p class="text-[11px] text-slate-400 mt-0.5">Universitas Pahlawan Tuanku Tambusai</p>
                    </div>
                </div>
                
                <!-- Close Button -->
                <button @click="showModal = false" wire:click="closePreview" 
                    class="p-2 bg-slate-800 text-slate-400 hover:text-white rounded-xl transition-all hover:bg-slate-700">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                </button>
            </div>

            <!-- Modal Content (PDF Iframe) -->
            <div class="flex-1 bg-slate-900 relative">
                @if($selectedDetailId)
                    <iframe src="{{ route('admin.payroll.stream-slip', $selectedDetailId) }}" 
                        class="w-full h-full border-0 bg-slate-900" 
                        loading="lazy">
                    </iframe>
                @else
                    <div class="absolute inset-0 flex items-center justify-center text-slate-500 text-xs">
                        Memuat berkas pratinjau...
                    </div>
                @endif
            </div>

            <!-- Modal Footer -->
            <div class="px-6 py-4 bg-slate-950/85 backdrop-blur-md border-t border-slate-800 flex items-center justify-between shadow-inner">
                <span class="text-[10px] font-black text-slate-500 uppercase tracking-widest hidden sm:inline">
                    Pastikan perangkat terhubung ke printer untuk mencetak langsung.
                </span>
                <div class="flex items-center gap-3 w-full sm:w-auto sm:ml-auto">
                    <button @click="showModal = false" wire:click="closePreview"
                        class="flex-1 sm:flex-none px-6 py-3 bg-slate-800 hover:bg-slate-700 text-slate-300 rounded-xl text-xs font-black uppercase tracking-wider transition-all">
                        Tutup
                    </button>
                    @if($selectedDetailId)
                        <a href="{{ route('admin.payroll.download-slip', $selectedDetailId) }}"
                            class="flex-1 sm:flex-none px-6 py-3 bg-indigo-600 hover:bg-indigo-700 text-white rounded-xl text-xs font-black uppercase tracking-wider transition-all shadow-lg shadow-indigo-600/20 text-center flex items-center justify-center gap-2">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/></svg>
                            Download PDF
                        </a>
                    @endif
                </div>
            </div>
        </div>
    </template>
</div>
