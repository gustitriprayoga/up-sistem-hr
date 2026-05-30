
<div class="p-6 animate-fade-in-up">
    <!-- Header -->
    <div class="mb-8 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        @if(session('info'))
            <div class="fixed top-24 right-8 z-50 animate-bounce">
                <div class="bg-indigo-600 text-white px-6 py-3 rounded-2xl shadow-2xl font-bold text-sm flex items-center gap-3">
                    {{ session('info') }}
                </div>
            </div>
        @endif
        <div class="flex items-center gap-4">
            <a href="{{ route('admin.payroll.proses') }}" class="p-3 rounded-2xl bg-white border border-slate-100 text-slate-400 hover:text-indigo-600 transition-all shadow-sm">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
            </a>
            <div>
                <h1 class="text-2xl sm:text-3xl font-black text-slate-800 uppercase tracking-tighter">Detail Penggajian</h1>
                <p class="text-slate-500 text-sm mt-1">Periode: <span class="font-bold text-indigo-600">{{ $listBulan[sprintf('%02d', $payroll->bulan)] }} {{ $payroll->tahun }}</span></p>
            </div>
        </div>
        <div class="flex flex-wrap items-center gap-3">
            @if($payroll->status === 'draft')
                <button wire:click="finalize" wire:confirm="Yakin ingin memfinalisasi payroll ini? Data tidak dapat diubah lagi."
                    class="px-6 py-3 bg-emerald-600 hover:bg-emerald-700 text-white rounded-2xl font-black uppercase tracking-widest text-xs shadow-lg shadow-emerald-600/20 transition-all flex items-center gap-2">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                    Finalisasi & Kunci
                </button>
            @endif
            
            <!-- Export Dropdown -->
            <div x-data="{ open: false }" class="relative">
                <button @click="open = !open" @click.away="open = false"
                    class="px-6 py-3 bg-indigo-600 hover:bg-indigo-700 text-white rounded-2xl font-black uppercase tracking-widest text-xs shadow-lg shadow-indigo-600/20 transition-all flex items-center gap-2">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                    Export Laporan
                    <svg class="w-3 h-3" :class="open ? 'rotate-180' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                </button>
                
                <div x-show="open" 
                     x-transition:enter="transition ease-out duration-100"
                     x-transition:enter-start="transform opacity-0 scale-95"
                     x-transition:enter-end="transform opacity-100 scale-100"
                     x-transition:leave="transition ease-in duration-75"
                     x-transition:leave-start="transform opacity-100 scale-100"
                     x-transition:leave-end="transform opacity-0 scale-95"
                     class="absolute right-0 mt-2 w-64 bg-white rounded-2xl shadow-xl border border-slate-100 py-2 z-50"
                     style="display: none;">
                    
                    <div class="px-4 py-2 border-b border-slate-100">
                        <p class="text-xs font-black text-slate-400 uppercase tracking-widest">Pilih Jenis Laporan</p>
                    </div>
                    
                    <a href="{{ route('admin.payroll.export-excel', $payroll->id) }}"
                       class="flex items-center gap-3 px-4 py-3 hover:bg-slate-50 transition-colors">
                        <div class="w-8 h-8 rounded-xl bg-emerald-100 flex items-center justify-center flex-shrink-0">
                            <svg class="w-4 h-4 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                        </div>
                        <div class="flex-1 min-w-0">
                            <p class="text-sm font-bold text-slate-800">Rekap Gaji</p>
                            <p class="text-xs text-slate-500">Excel - Semua pegawai</p>
                        </div>
                    </a>
                    
                    <button wire:click="exportBpjsKesehatan"
                            class="w-full flex items-center gap-3 px-4 py-3 hover:bg-slate-50 transition-colors">
                        <div class="w-8 h-8 rounded-xl bg-blue-100 flex items-center justify-center flex-shrink-0">
                            <svg class="w-4 h-4 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                        </div>
                        <div class="flex-1 min-w-0 text-left">
                            <p class="text-sm font-bold text-slate-800">BPJS Kesehatan</p>
                            <p class="text-xs text-slate-500">CSV - Iuran 1% + 4%</p>
                        </div>
                    </button>
                    
                    <button wire:click="exportBpjsKetenagakerjaan"
                            class="w-full flex items-center gap-3 px-4 py-3 hover:bg-slate-50 transition-colors">
                        <div class="w-8 h-8 rounded-xl bg-purple-100 flex items-center justify-center flex-shrink-0">
                            <svg class="w-4 h-4 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                        </div>
                        <div class="flex-1 min-w-0 text-left">
                            <p class="text-sm font-bold text-slate-800">BPJS Ketenagakerjaan</p>
                            <p class="text-xs text-slate-500">CSV - JHT, JKK, JKM, JP</p>
                        </div>
                    </button>
                    
                    <button wire:click="exportPph21"
                            class="w-full flex items-center gap-3 px-4 py-3 hover:bg-slate-50 transition-colors">
                        <div class="w-8 h-8 rounded-xl bg-rose-100 flex items-center justify-center flex-shrink-0">
                            <svg class="w-4 h-4 text-rose-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        </div>
                        <div class="flex-1 min-w-0 text-left">
                            <p class="text-sm font-bold text-slate-800">Laporan PPh 21</p>
                            <p class="text-xs text-slate-500">CSV - Pajak penghasilan</p>
                        </div>
                    </button>
                    
                    <button wire:click="exportBankTransfer"
                            class="w-full flex items-center gap-3 px-4 py-3 hover:bg-slate-50 transition-colors">
                        <div class="w-8 h-8 rounded-xl bg-amber-100 flex items-center justify-center flex-shrink-0">
                            <svg class="w-4 h-4 text-amber-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"/></svg>
                        </div>
                        <div class="flex-1 min-w-0 text-left">
                            <p class="text-sm font-bold text-slate-800">Transfer Bank</p>
                            <p class="text-xs text-slate-500">CSV - File transfer massal</p>
                        </div>
                    </button>

                    @if(in_array($payroll->status, ['disetujui', 'dibayar']))
                    <div class="mt-2 pt-2 border-t border-slate-100">
                        <button wire:click="sendAllSlipEmail" wire:confirm="Kirim slip gaji ke SEMUA pegawai via email?"
                                class="w-full flex items-center gap-3 px-4 py-3 hover:bg-indigo-50 transition-colors">
                            <div class="w-8 h-8 rounded-xl bg-indigo-100 flex items-center justify-center flex-shrink-0">
                                <svg class="w-4 h-4 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                            </div>
                            <div class="flex-1 min-w-0 text-left">
                                <p class="text-sm font-black text-indigo-600">Kirim Semua Slip</p>
                                <p class="text-[10px] text-indigo-400 font-bold uppercase tracking-wider">Via Email Pegawai</p>
                            </div>
                        </button>
                    </div>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <!-- Summary Cards -->
    <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8">
        <div class="bg-white p-6 rounded-[2rem] border border-slate-100 shadow-sm relative overflow-hidden group">
            <div class="absolute -right-4 -top-4 w-24 h-24 bg-indigo-50/50 rounded-full blur-3xl group-hover:bg-indigo-100/50 transition-all"></div>
            <div class="relative">
                <span class="text-[10px] font-black text-slate-400 uppercase tracking-widest block mb-1">Total Gaji Bersih</span>
                <div class="text-xl font-black text-slate-800 italic">Rp {{ number_format($details->sum('gaji_bersih'), 0, ',', '.') }}</div>
            </div>
        </div>
        <div class="bg-white p-6 rounded-[2rem] border border-slate-100 shadow-sm">
            <span class="text-[10px] font-black text-slate-400 uppercase tracking-widest block mb-1">Total Pegawai</span>
            <div class="text-xl font-black text-slate-800">{{ $payroll->details_count }} Orang</div>
        </div>
        <div class="bg-white p-6 rounded-[2rem] border border-slate-100 shadow-sm">
            <span class="text-[10px] font-black text-slate-400 uppercase tracking-widest block mb-1">Status</span>
            @php
                $colors = [
                    'draft' => 'bg-amber-100 text-amber-600',
                    'diproses' => 'bg-indigo-100 text-indigo-600',
                    'disetujui' => 'bg-emerald-100 text-emerald-600',
                    'dibayar' => 'bg-emerald-500 text-white',
                ];
            @endphp
            <div class="inline-flex mt-1 px-3 py-1 rounded-full text-[9px] font-black uppercase tracking-widest {{ $colors[$payroll->status] }}">
                {{ $payroll->status }}
            </div>
        </div>
        <div class="bg-white p-6 rounded-[2rem] border border-slate-100 shadow-sm">
            <span class="text-[10px] font-black text-slate-400 uppercase tracking-widest block mb-1">Pajak PPh21</span>
            <div class="text-xl font-black text-rose-500 italic">Rp {{ number_format($details->sum('pajak_pph21'), 0, ',', '.') }}</div>
        </div>
    </div>

    <!-- Main Content -->
    <div class="bg-white rounded-[2.5rem] border border-slate-100 overflow-hidden shadow-sm shadow-slate-200/50">
        <!-- Table Header / Search -->
        <div class="px-8 py-6 border-b border-slate-50 flex flex-col md:flex-row md:items-center justify-between gap-4">
            <h2 class="text-sm font-black text-slate-800 uppercase tracking-widest">Daftar Gaji Pegawai</h2>
            <div class="relative w-full md:w-72">
                <input wire:model.live="search" type="text" placeholder="Cari nama pegawai..." 
                    class="w-full bg-slate-50 border-transparent rounded-2xl pl-10 pr-4 py-2 text-xs font-bold focus:bg-white focus:ring-4 focus:ring-indigo-500/5 transition-all">
                <svg class="w-4 h-4 absolute left-3 top-2.5 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
            </div>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead class="bg-slate-50">
                    <tr>
                        <th class="px-8 py-4 text-[10px] font-black text-slate-400 uppercase tracking-widest">Pegawai</th>
                        <th class="px-8 py-4 text-[10px] font-black text-slate-400 uppercase tracking-widest">Gaji Pokok</th>
                        <th class="px-8 py-4 text-[10px] font-black text-slate-400 uppercase tracking-widest text-emerald-600">Pendapatan</th>
                        <th class="px-8 py-4 text-[10px] font-black text-slate-400 uppercase tracking-widest text-rose-600">Potongan</th>
                        <th class="px-8 py-4 text-[10px] font-black text-slate-400 uppercase tracking-widest italic">Gaji Bersih</th>
                        <th class="px-8 py-4 text-[10px] font-black text-slate-400 uppercase tracking-widest text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-50">
                    @forelse($details as $detail)
                        <tr class="hover:bg-slate-50/50 transition-colors group">
                            <td class="px-8 py-4">
                                <div class="flex items-center gap-3">
                                    <div class="w-10 h-10 rounded-2xl bg-indigo-50 flex items-center justify-center text-indigo-600 font-black text-xs">
                                        {{ substr($detail->userDetail->nama_lengkap, 0, 2) }}
                                    </div>
                                    <div class="flex flex-col">
                                        <span class="font-black text-slate-800 text-xs">{{ $detail->userDetail->nama_lengkap }}</span>
                                        <span class="text-[9px] font-bold text-slate-400 uppercase tracking-widest">NIK: {{ $detail->userDetail->nik }}</span>
                                    </div>
                                </div>
                            </td>
                            <td class="px-8 py-4 font-bold text-slate-600 text-xs">
                                Rp {{ number_format($detail->gaji_pokok, 0, ',', '.') }}
                            </td>
                            <td class="px-8 py-4">
                                <span class="text-xs font-black text-emerald-600 italic">Rp {{ number_format($detail->total_pendapatan, 0, ',', '.') }}</span>
                            </td>
                            <td class="px-8 py-4">
                                <span class="text-xs font-black text-rose-500 italic">Rp {{ number_format($detail->total_potongan, 0, ',', '.') }}</span>
                            </td>
                            <td class="px-8 py-4">
                                <div class="px-3 py-2 rounded-xl bg-slate-50 group-hover:bg-indigo-50 transition-all inline-block border border-transparent group-hover:border-indigo-100">
                                    <span class="text-xs font-black text-slate-800 italic">Rp {{ number_format($detail->gaji_bersih, 0, ',', '.') }}</span>
                                </div>
                            </td>
                            <td class="px-8 py-4 text-right flex items-center justify-end gap-2">
                                @if(in_array($payroll->status, ['disetujui', 'dibayar']))
                                    <button wire:click="sendSlipEmail('{{ $detail->id }}')"
                                       class="inline-flex p-2 rounded-xl bg-indigo-50 hover:bg-indigo-600 text-indigo-600 hover:text-white transition-all shadow-sm group/btn border border-indigo-100" title="Kirim Slip via Email">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                                    </button>
                                @endif
                                <button wire:click="openPreview('{{ $detail->id }}')"
                                   class="inline-flex p-2 rounded-xl bg-indigo-50 hover:bg-indigo-600 text-indigo-600 hover:text-white transition-all shadow-sm group/btn border border-indigo-100" title="Pratinjau Slip Gaji">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                                </button>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-8 py-12 text-center text-slate-400 font-bold italic">Tidak ditemukan data pegawai.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        
        @if($details->hasPages())
            <div class="px-8 py-4 bg-slate-50 border-t border-slate-100">
                {{ $details->links() }}
            </div>
        @endif
    </div>

    <!-- Fullscreen Document Viewer / Preview Slip Gaji -->
    @if($showPreviewModal && $selectedDetailId)
        @php
            $previewUrl = route('admin.payroll.stream-slip', $selectedDetailId);
            $downloadUrl = route('admin.payroll.download-slip', $selectedDetailId);
            $selectedDetail = \App\Models\DetailPenggajian::find($selectedDetailId);
        @endphp
        <template x-teleport="body">
        <div class="fixed inset-0 z-[100] bg-slate-900 flex flex-col" wire:keydown.escape="closePreview">
            <!-- Top Bar -->
            <div class="flex items-center justify-between p-4 sm:px-6 bg-slate-900/80 border-b border-white/10 flex-shrink-0">
                <div class="flex items-center gap-3 min-w-0">
                    <div class="w-10 h-10 rounded-xl bg-white/10 backdrop-blur-md flex items-center justify-center text-white flex-shrink-0">
                        <svg class="w-5 h-5 text-indigo-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                    </div>
                    <div class="min-w-0">
                        <p class="text-sm sm:text-base font-black text-white truncate">Slip_Gaji_{{ Str::slug($selectedDetail->userDetail->nama_lengkap ?? 'Pegawai') }}.pdf</p>
                        <p class="text-[10px] font-bold text-white/50 uppercase tracking-widest">Format PDF · Pratinjau Slip Gaji Karyawan</p>
                    </div>
                </div>
                <button wire:click="closePreview" class="flex-shrink-0 p-2 rounded-xl bg-white/10 hover:bg-white/20 text-white transition-all">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                </button>
            </div>

            <!-- Document Area -->
            <div class="flex-1 overflow-auto flex items-center justify-center p-2 sm:p-6 bg-slate-800">
                <iframe src="{{ $previewUrl }}" class="w-full h-full bg-white rounded-2xl shadow-2xl" frameborder="0"></iframe>
            </div>

            <!-- Bottom Action Bar -->
            <div class="flex flex-col sm:flex-row items-stretch sm:items-center justify-between gap-3 p-4 sm:px-6 bg-slate-900/80 border-t border-white/10 flex-shrink-0">
                <p class="text-[10px] font-bold text-white/50 uppercase tracking-widest hidden sm:block">Tekan ESC untuk menutup halaman pratinjau</p>
                <div class="flex items-center gap-2">
                    <button wire:click="closePreview" class="flex-1 sm:flex-none px-6 py-3 bg-white/10 hover:bg-white/20 text-white rounded-xl font-bold text-sm transition-all">
                        Tutup
                    </button>
                    <a href="{{ $downloadUrl }}" target="_blank" class="flex-1 sm:flex-none flex items-center justify-center gap-2 px-6 py-3 bg-emerald-600 hover:bg-emerald-700 text-white rounded-xl font-bold text-sm transition-all shadow-lg shadow-emerald-600/30">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a2 2 0 002 2h12a2 2 0 002-2v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/></svg>
                        Download PDF
                    </a>
                </div>
            </div>
        </div>
        </template>
    @endif
</div>
