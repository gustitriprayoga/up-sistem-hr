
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
                    <!-- Header Section -->
                    <div class="px-4 py-3 bg-gradient-to-r from-slate-50 to-slate-100 border-b border-slate-200">
                        <p class="text-xs font-black text-slate-600 uppercase tracking-widest flex items-center gap-2">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                            Pilih Jenis Laporan
                        </p>
                    </div>
                    
                    <!-- Export Options -->
                    <div class="py-1">
                        <!-- Rekap Gaji -->
                        <a href="{{ route('admin.payroll.export-excel', $payroll->id) }}"
                           class="flex items-center gap-3 px-4 py-3 hover:bg-emerald-50/50 transition-all group">
                            <div class="w-9 h-9 rounded-xl bg-emerald-100 flex items-center justify-center flex-shrink-0 group-hover:bg-emerald-200 transition-all group-hover:scale-110">
                                <svg class="w-4 h-4 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                            </div>
                            <div class="flex-1 min-w-0">
                                <p class="text-sm font-bold text-slate-800 group-hover:text-emerald-700 transition-colors">Rekap Gaji</p>
                                <p class="text-xs text-slate-500 flex items-center gap-1.5">
                                    <span class="inline-flex px-1.5 py-0.5 bg-emerald-100 text-emerald-700 rounded text-[9px] font-black uppercase">XLSX</span>
                                    Semua pegawai
                                </p>
                            </div>
                            <svg class="w-4 h-4 text-slate-300 group-hover:text-emerald-500 transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                        </a>
                        
                        <!-- Divider -->
                        <div class="px-4 py-1.5">
                            <div class="border-t border-slate-100"></div>
                            <p class="text-[9px] font-black text-slate-400 uppercase tracking-widest mt-2">Laporan Pajak & BPJS</p>
                        </div>
                        
                        <!-- BPJS Kesehatan -->
                        <button wire:click="exportBpjsKesehatan"
                                class="w-full flex items-center gap-3 px-4 py-3 hover:bg-blue-50/50 transition-all group">
                            <div class="w-9 h-9 rounded-xl bg-blue-100 flex items-center justify-center flex-shrink-0 group-hover:bg-blue-200 transition-all group-hover:scale-110">
                                <svg class="w-4 h-4 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                            </div>
                            <div class="flex-1 min-w-0 text-left">
                                <p class="text-sm font-bold text-slate-800 group-hover:text-blue-700 transition-colors">BPJS Kesehatan</p>
                                <p class="text-xs text-slate-500 flex items-center gap-1.5">
                                    <span class="inline-flex px-1.5 py-0.5 bg-blue-100 text-blue-700 rounded text-[9px] font-black uppercase">CSV</span>
                                    Iuran 1% + 4%
                                </p>
                            </div>
                            <svg class="w-4 h-4 text-slate-300 group-hover:text-blue-500 transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                        </button>
                        
                        <!-- BPJS Ketenagakerjaan -->
                        <button wire:click="exportBpjsKetenagakerjaan"
                                class="w-full flex items-center gap-3 px-4 py-3 hover:bg-purple-50/50 transition-all group">
                            <div class="w-9 h-9 rounded-xl bg-purple-100 flex items-center justify-center flex-shrink-0 group-hover:bg-purple-200 transition-all group-hover:scale-110">
                                <svg class="w-4 h-4 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                            </div>
                            <div class="flex-1 min-w-0 text-left">
                                <p class="text-sm font-bold text-slate-800 group-hover:text-purple-700 transition-colors">BPJS Ketenagakerjaan</p>
                                <p class="text-xs text-slate-500 flex items-center gap-1.5">
                                    <span class="inline-flex px-1.5 py-0.5 bg-purple-100 text-purple-700 rounded text-[9px] font-black uppercase">CSV</span>
                                    JHT, JKK, JKM, JP
                                </p>
                            </div>
                            <svg class="w-4 h-4 text-slate-300 group-hover:text-purple-500 transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                        </button>
                        
                        <!-- PPh 21 -->
                        <button wire:click="exportPph21"
                                class="w-full flex items-center gap-3 px-4 py-3 hover:bg-rose-50/50 transition-all group">
                            <div class="w-9 h-9 rounded-xl bg-rose-100 flex items-center justify-center flex-shrink-0 group-hover:bg-rose-200 transition-all group-hover:scale-110">
                                <svg class="w-4 h-4 text-rose-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                            </div>
                            <div class="flex-1 min-w-0 text-left">
                                <p class="text-sm font-bold text-slate-800 group-hover:text-rose-700 transition-colors">Laporan PPh 21</p>
                                <p class="text-xs text-slate-500 flex items-center gap-1.5">
                                    <span class="inline-flex px-1.5 py-0.5 bg-rose-100 text-rose-700 rounded text-[9px] font-black uppercase">CSV</span>
                                    Pajak penghasilan
                                </p>
                            </div>
                            <svg class="w-4 h-4 text-slate-300 group-hover:text-rose-500 transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                        </button>
                        
                        <!-- Divider -->
                        <div class="px-4 py-1.5">
                            <div class="border-t border-slate-100"></div>
                            <p class="text-[9px] font-black text-slate-400 uppercase tracking-widest mt-2">Transfer Bank</p>
                        </div>
                        
                        <!-- Transfer Bank - HIGHLIGHTED -->
                        <button wire:click="exportBankTransfer"
                                class="w-full flex items-center gap-3 px-4 py-3 bg-gradient-to-r from-amber-50 to-orange-50 hover:from-amber-100 hover:to-orange-100 border-y border-amber-200 transition-all group relative overflow-hidden">
                            <div class="absolute inset-0 bg-gradient-to-r from-amber-400/10 to-orange-400/10 opacity-0 group-hover:opacity-100 transition-opacity"></div>
                            <div class="w-9 h-9 rounded-xl bg-gradient-to-br from-amber-500 to-orange-500 flex items-center justify-center flex-shrink-0 group-hover:scale-110 transition-all shadow-lg shadow-amber-500/30 relative z-10">
                                <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"/></svg>
                            </div>
                            <div class="flex-1 min-w-0 text-left relative z-10">
                                <p class="text-sm font-black text-slate-800 group-hover:text-amber-900 transition-colors flex items-center gap-2">
                                    Transfer Bank
                                    <span class="inline-flex px-2 py-0.5 bg-gradient-to-r from-amber-500 to-orange-500 text-white rounded-full text-[8px] font-black uppercase tracking-wider shadow-sm animate-pulse">NEW</span>
                                </p>
                                <p class="text-xs text-slate-600 font-medium flex items-center gap-1.5">
                                    <span class="inline-flex px-1.5 py-0.5 bg-amber-200 text-amber-800 rounded text-[9px] font-black uppercase">Multi-Format</span>
                                    4 format bank tersedia
                                </p>
                            </div>
                            <svg class="w-4 h-4 text-amber-500 group-hover:text-amber-700 transition-colors relative z-10" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                        </button>
                    </div>

                    @if(in_array($payroll->status, ['disetujui', 'dibayar']))
                    <!-- Email Section -->
                    <div class="border-t-2 border-slate-200">
                        <div class="px-4 py-2 bg-slate-50">
                            <p class="text-[9px] font-black text-slate-400 uppercase tracking-widest">Distribusi Slip Gaji</p>
                        </div>
                        <button wire:click="sendAllSlipEmail" wire:confirm="Kirim slip gaji ke SEMUA pegawai via email?"
                                class="w-full flex items-center gap-3 px-4 py-3 hover:bg-indigo-50 transition-all group">
                            <div class="w-9 h-9 rounded-xl bg-indigo-100 flex items-center justify-center flex-shrink-0 group-hover:bg-indigo-200 transition-all group-hover:scale-110">
                                <svg class="w-4 h-4 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                            </div>
                            <div class="flex-1 min-w-0 text-left">
                                <p class="text-sm font-black text-indigo-600 group-hover:text-indigo-700 transition-colors">Kirim Semua Slip</p>
                                <p class="text-[10px] text-indigo-500 font-bold uppercase tracking-wider">Via Email Pegawai</p>
                            </div>
                            <svg class="w-4 h-4 text-indigo-400 group-hover:text-indigo-600 transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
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

    <!-- Bank Account Statistics -->
    @if($bankStats)
    <div class="bg-gradient-to-br from-amber-50 to-orange-50 border border-amber-200 rounded-[2rem] p-6 mb-8">
        <div class="flex items-start justify-between mb-4">
            <div>
                <h3 class="text-sm font-black text-amber-900 uppercase tracking-widest flex items-center gap-2">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"/></svg>
                    Status Rekening Bank Pegawai
                </h3>
                <p class="text-xs text-amber-700 mt-1">Kelengkapan data rekening untuk transfer gaji</p>
            </div>
            <div class="px-4 py-2 bg-amber-600 text-white rounded-xl">
                <span class="text-2xl font-black">{{ number_format($bankStats['completion_percentage'], 1) }}%</span>
            </div>
        </div>
        
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-4">
            <div class="bg-white/60 backdrop-blur rounded-xl p-4">
                <span class="text-[10px] font-black text-slate-500 uppercase tracking-widest block mb-1">Total Pegawai</span>
                <div class="text-2xl font-black text-slate-800">{{ $bankStats['total'] }}</div>
            </div>
            <div class="bg-emerald-100/60 backdrop-blur rounded-xl p-4">
                <span class="text-[10px] font-black text-emerald-700 uppercase tracking-widest block mb-1">Sudah Ada Rekening</span>
                <div class="text-2xl font-black text-emerald-700">{{ $bankStats['with_account'] }}</div>
            </div>
            <div class="bg-rose-100/60 backdrop-blur rounded-xl p-4">
                <span class="text-[10px] font-black text-rose-700 uppercase tracking-widest block mb-1">Belum Ada Rekening</span>
                <div class="text-2xl font-black text-rose-700">{{ $bankStats['without_account'] }}</div>
            </div>
        </div>

        @if(!empty($bankStats['bank_breakdown']))
        <div class="bg-white/60 backdrop-blur rounded-xl p-4">
            <span class="text-[10px] font-black text-slate-500 uppercase tracking-widest block mb-3">Breakdown Per Bank</span>
            <div class="flex flex-wrap gap-2">
                @foreach($bankStats['bank_breakdown'] as $bank => $count)
                <div class="px-3 py-2 bg-white rounded-lg border border-amber-200 text-xs font-bold text-slate-700">
                    {{ $bank }}: <span class="text-amber-600">{{ $count }}</span>
                </div>
                @endforeach
            </div>
        </div>
        @endif
    </div>
    @endif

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

    <!-- Bank Format Selection Modal -->
    @if($showBankFormatModal)
        <template x-teleport="body">
        <div class="fixed inset-0 z-[100] bg-slate-900/50 backdrop-blur-sm flex items-center justify-center p-4" wire:keydown.escape="closeBankFormatModal">
            <div class="bg-white rounded-[2rem] shadow-2xl w-full max-w-2xl overflow-hidden animate-fade-in-up">
                <!-- Header -->
                <div class="bg-gradient-to-r from-amber-600 to-orange-600 px-8 py-6">
                    <div class="flex items-start justify-between">
                        <div>
                            <h3 class="text-2xl font-black text-white uppercase tracking-tight flex items-center gap-3">
                                <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"/></svg>
                                Pilih Format Transfer Bank
                            </h3>
                            <p class="text-white/80 text-sm mt-2 font-medium">Pilih format file transfer sesuai dengan bank yang digunakan</p>
                        </div>
                        <button wire:click="closeBankFormatModal" class="p-2 rounded-xl bg-white/10 hover:bg-white/20 text-white transition-all flex-shrink-0">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                        </button>
                    </div>
                </div>

                <!-- Content -->
                <div class="p-8">
                    <div class="space-y-3">
                        <!-- Generic CSV -->
                        <label class="flex items-start gap-4 p-5 border-2 rounded-2xl cursor-pointer transition-all hover:border-amber-300 hover:bg-amber-50/50 {{ $selectedBankFormat === 'generic' ? 'border-amber-500 bg-amber-50' : 'border-slate-200' }}">
                            <input type="radio" wire:model="selectedBankFormat" value="generic" class="mt-1 w-5 h-5 text-amber-600 focus:ring-amber-500">
                            <div class="flex-1">
                                <div class="flex items-center gap-2 mb-1">
                                    <span class="font-black text-slate-800 text-base">Generic CSV</span>
                                    <span class="px-2 py-0.5 bg-slate-100 text-slate-600 text-[9px] font-black uppercase tracking-widest rounded-full">Universal</span>
                                </div>
                                <p class="text-sm text-slate-600 font-medium">Format CSV standar yang bisa digunakan untuk semua bank. Cocok untuk import manual atau bank yang tidak memiliki format khusus.</p>
                                <div class="mt-2 text-xs text-slate-500">
                                    <span class="font-bold">Format:</span> CSV dengan delimiter standar
                                </div>
                            </div>
                        </label>

                        <!-- BRI -->
                        <label class="flex items-start gap-4 p-5 border-2 rounded-2xl cursor-pointer transition-all hover:border-blue-300 hover:bg-blue-50/50 {{ $selectedBankFormat === 'bri' ? 'border-blue-500 bg-blue-50' : 'border-slate-200' }}">
                            <input type="radio" wire:model="selectedBankFormat" value="bri" class="mt-1 w-5 h-5 text-blue-600 focus:ring-blue-500">
                            <div class="flex-1">
                                <div class="flex items-center gap-2 mb-1">
                                    <span class="font-black text-slate-800 text-base">BRI (Bank Rakyat Indonesia)</span>
                                    <span class="px-2 py-0.5 bg-blue-100 text-blue-600 text-[9px] font-black uppercase tracking-widest rounded-full">HOST-TO-HOST</span>
                                </div>
                                <p class="text-sm text-slate-600 font-medium">Format khusus BRI HOST-TO-HOST dengan fixed-width text file. Siap upload ke portal BRI Cash Management.</p>
                                <div class="mt-2 text-xs text-slate-500">
                                    <span class="font-bold">Format:</span> TXT fixed-width (No.Rek|Nama|Nominal|Keterangan)
                                </div>
                            </div>
                        </label>

                        <!-- BSI -->
                        <label class="flex items-start gap-4 p-5 border-2 rounded-2xl cursor-pointer transition-all hover:border-emerald-300 hover:bg-emerald-50/50 {{ $selectedBankFormat === 'bsi' ? 'border-emerald-500 bg-emerald-50' : 'border-slate-200' }}">
                            <input type="radio" wire:model="selectedBankFormat" value="bsi" class="mt-1 w-5 h-5 text-emerald-600 focus:ring-emerald-500">
                            <div class="flex-1">
                                <div class="flex items-center gap-2 mb-1">
                                    <span class="font-black text-slate-800 text-base">BSI (Bank Syariah Indonesia)</span>
                                    <span class="px-2 py-0.5 bg-emerald-100 text-emerald-600 text-[9px] font-black uppercase tracking-widest rounded-full">SYARIAH</span>
                                </div>
                                <p class="text-sm text-slate-600 font-medium">Format CSV khusus Bank Syariah Indonesia dengan kolom standar BSI. Include email penerima untuk notifikasi.</p>
                                <div class="mt-2 text-xs text-slate-500">
                                    <span class="font-bold">Format:</span> CSV dengan kode bank 451
                                </div>
                            </div>
                        </label>

                        <!-- Bank Riau Kepri -->
                        <label class="flex items-start gap-4 p-5 border-2 rounded-2xl cursor-pointer transition-all hover:border-purple-300 hover:bg-purple-50/50 {{ $selectedBankFormat === 'bank_riau_kepri' ? 'border-purple-500 bg-purple-50' : 'border-slate-200' }}">
                            <input type="radio" wire:model="selectedBankFormat" value="bank_riau_kepri" class="mt-1 w-5 h-5 text-purple-600 focus:ring-purple-500">
                            <div class="flex-1">
                                <div class="flex items-center gap-2 mb-1">
                                    <span class="font-black text-slate-800 text-base">Bank Riau Kepri</span>
                                    <span class="px-2 py-0.5 bg-purple-100 text-purple-600 text-[9px] font-black uppercase tracking-widest rounded-full">REGIONAL</span>
                                </div>
                                <p class="text-sm text-slate-600 font-medium">Format CSV khusus Bank Riau Kepri sesuai dengan template yang disediakan bank untuk transfer massal.</p>
                                <div class="mt-2 text-xs text-slate-500">
                                    <span class="font-bold">Format:</span> CSV dengan kode bank 119
                                </div>
                            </div>
                        </label>
                    </div>
                </div>

                <!-- Footer -->
                <div class="bg-slate-50 px-8 py-5 flex items-center justify-between gap-4">
                    <p class="text-xs text-slate-500 font-medium">
                        <span class="font-bold text-slate-700">Catatan:</span> File akan didownload sesuai format yang dipilih
                    </p>
                    <div class="flex items-center gap-3">
                        <button wire:click="closeBankFormatModal" class="px-6 py-2.5 bg-white border-2 border-slate-200 hover:border-slate-300 text-slate-700 rounded-xl font-bold text-sm transition-all">
                            Batal
                        </button>
                        <button wire:click="exportBankTransferWithFormat" class="px-6 py-2.5 bg-gradient-to-r from-amber-600 to-orange-600 hover:from-amber-700 hover:to-orange-700 text-white rounded-xl font-bold text-sm transition-all shadow-lg shadow-amber-600/30 flex items-center gap-2">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a2 2 0 002 2h12a2 2 0 002-2v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/></svg>
                            Download File Transfer
                        </button>
                    </div>
                </div>
            </div>
        </div>
        </template>
    @endif
</div>
