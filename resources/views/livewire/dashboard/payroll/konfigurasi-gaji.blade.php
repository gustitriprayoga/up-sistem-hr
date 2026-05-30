
<div class="p-6 animate-fade-in-up" x-data="{ showModal: @entangle('showModal') }">
    <!-- Header -->
    <div class="mb-6 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h1 class="text-2xl sm:text-3xl font-black text-slate-800 uppercase tracking-tighter">Konfigurasi Gaji Pegawai</h1>
            <p class="text-slate-500 text-sm mt-1">Atur besaran gaji dan tunjangan untuk setiap individu pegawai.</p>
        </div>
    </div>

    <!-- Stats Cards -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 mb-8">
        <div class="bg-white p-6 rounded-[2rem] border border-slate-100 shadow-sm">
            <p class="text-[9px] font-black text-slate-400 uppercase tracking-widest mb-1">Total Pegawai</p>
            <div class="flex items-end justify-between">
                <h3 class="text-2xl font-black text-slate-800 tracking-tighter">{{ number_format($stats['total']) }}</h3>
                <div class="w-8 h-8 rounded-xl bg-slate-50 flex items-center justify-center text-slate-400">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/></svg>
                </div>
            </div>
        </div>
        <div class="bg-white p-6 rounded-[2rem] border border-slate-100 shadow-sm">
            <p class="text-[9px] font-black text-emerald-500 uppercase tracking-widest mb-1">Sudah Dikonfigurasi</p>
            <div class="flex items-end justify-between">
                <h3 class="text-2xl font-black text-slate-800 tracking-tighter">{{ number_format($stats['configured']) }}</h3>
                <div class="w-8 h-8 rounded-xl bg-emerald-50 flex items-center justify-center text-emerald-600">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                </div>
            </div>
        </div>
        <div class="bg-white p-6 rounded-[2rem] border border-slate-100 shadow-sm">
            <p class="text-[9px] font-black text-rose-500 uppercase tracking-widest mb-1">Belum Dikonfigurasi</p>
            <div class="flex items-end justify-between">
                <h3 class="text-2xl font-black text-slate-800 tracking-tighter">{{ number_format($stats['pending']) }}</h3>
                <div class="w-8 h-8 rounded-xl bg-rose-50 flex items-center justify-center text-rose-600">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
                </div>
            </div>
        </div>
        <div class="bg-white p-6 rounded-[2rem] border border-slate-100 shadow-sm border-l-4 border-l-indigo-500">
            <p class="text-[9px] font-black text-indigo-500 uppercase tracking-widest mb-1">Anggaran Bulanan (Est)</p>
            <div class="flex items-end justify-between">
                <h3 class="text-xl font-black text-slate-800 tracking-tighter">Rp {{ number_format($stats['total_budget'], 0, ',', '.') }}</h3>
                <div class="w-8 h-8 rounded-xl bg-indigo-50 flex items-center justify-center text-indigo-600">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                </div>
            </div>
        </div>
    </div>

    <!-- Filters & Bulk Actions -->
    <div class="mb-6 space-y-4">
        <div class="flex flex-col md:flex-row gap-4">
            <div class="relative flex-1 max-w-md">
                <input type="text" wire:model.live.debounce.300ms="search" placeholder="Cari nama pegawai..." 
                    class="w-full bg-white border border-slate-200 rounded-2xl px-4 py-3 pl-11 text-sm focus:ring-4 focus:ring-indigo-500/5 transition-all font-bold">
                <svg class="w-4 h-4 text-slate-400 absolute left-4 top-1/2 -translate-y-1/2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
            </div>
            <div class="w-full md:w-48">
                <select wire:model.live="filterRole" class="w-full bg-white border border-slate-200 rounded-2xl px-4 py-3 text-sm focus:ring-4 focus:ring-indigo-500/5 transition-all font-black text-slate-600 uppercase tracking-widest">
                    <option value="">Semua Peran</option>
                    <option value="dosen">Dosen</option>
                    <option value="tendik">Tendik / Staff</option>
                </select>
            </div>
            <div class="w-full md:w-64">
                <select wire:model.live="filterUnit" class="w-full bg-white border border-slate-200 rounded-2xl px-4 py-3 text-sm focus:ring-4 focus:ring-indigo-500/5 transition-all font-black text-slate-600 uppercase tracking-widest">
                    <option value="">Semua Unit Kerja</option>
                    @foreach($units as $u)
                        <option value="{{ $u->id }}">{{ $u->nama }}</option>
                    @endforeach
                </select>
            </div>
        </div>

        <!-- Bulk Action Card -->
        <div x-data="{ open: false }" class="bg-indigo-50/30 border border-indigo-100/50 rounded-[2rem] overflow-hidden">
            <button @click="open = !open" class="w-full px-6 py-4 flex items-center justify-between hover:bg-indigo-50/50 transition-all">
                <div class="flex items-center gap-3">
                    <div class="w-8 h-8 rounded-xl bg-indigo-600 text-white flex items-center justify-center">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/></svg>
                    </div>
                    <span class="text-xs font-black text-indigo-900 uppercase tracking-widest text-left">Aksi Massal (Penugasan Cepat)</span>
                </div>
                <svg class="w-5 h-5 text-indigo-400 transition-transform" :class="open ? 'rotate-180' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
            </button>
            <div x-show="open" x-collapse>
                <div class="px-6 pb-6 pt-2">
                    <div class="grid grid-cols-1 sm:grid-cols-12 gap-4 items-end bg-white p-6 rounded-3xl border border-indigo-100/50 shadow-sm">
                        <div class="sm:col-span-3">
                            <label class="block text-[9px] font-black text-slate-500 uppercase tracking-widest mb-2 px-1">Target Unit</label>
                            <select wire:model="bulkUnitId" class="w-full bg-slate-50 border-transparent rounded-xl px-4 py-3 text-xs font-bold focus:bg-white focus:ring-4 focus:ring-indigo-500/5">
                                <option value="">Seluruh Pegawai Aktif</option>
                                @foreach($units as $u)
                                    <option value="{{ $u->id }}">{{ $u->nama }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="sm:col-span-4">
                            <label class="block text-[9px] font-black text-slate-500 uppercase tracking-widest mb-2 px-1">Komponen Gaji</label>
                            <select wire:model="bulkKomponenId" class="w-full bg-slate-50 border-transparent rounded-xl px-4 py-3 text-xs font-bold focus:bg-white focus:ring-4 focus:ring-indigo-500/5">
                                <option value="">-- Pilih Komponen --</option>
                                @foreach($allKomponens as $ak)
                                    <option value="{{ $ak->id }}">{{ $ak->nama }} ({{ $ak->kode }})</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="sm:col-span-3">
                            <label class="block text-[9px] font-black text-slate-500 uppercase tracking-widest mb-2 px-1">Nilai Nominal</label>
                            <input type="number" wire:model="bulkNilai" class="w-full bg-slate-50 border-transparent rounded-xl px-4 py-3 text-xs font-bold focus:bg-white focus:ring-4 focus:ring-indigo-500/5">
                        </div>
                        <div class="sm:col-span-2">
                            <button wire:click="bulkAddKomponen" wire:loading.attr="disabled"
                                class="w-full h-[44px] bg-indigo-600 hover:bg-indigo-700 text-white rounded-xl font-black uppercase tracking-widest text-[10px] shadow-lg shadow-indigo-600/20 transition-all">
                                <span wire:loading.remove>Terapkan</span>
                                <span wire:loading>...</span>
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Table -->
    <div class="bg-white rounded-[2.5rem] border border-slate-100 overflow-hidden shadow-sm shadow-slate-200/50 mb-8">
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead class="bg-slate-50 border-b border-slate-100">
                    <tr>
                        <th class="px-6 py-4 text-left text-[10px] font-black text-slate-500 uppercase tracking-widest">Pegawai</th>
                        <th class="px-6 py-4 text-left text-[10px] font-black text-slate-500 uppercase tracking-widest">Unit Kerja</th>
                        <th class="px-6 py-4 text-left text-[10px] font-black text-slate-500 uppercase tracking-widest">Komponen Gaji</th>
                        <th class="px-6 py-4 text-right text-[10px] font-black text-slate-500 uppercase tracking-widest">Gaji Bersih</th>
                        <th class="px-6 py-4 text-center text-[10px] font-black text-slate-500 uppercase tracking-widest">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($pegawais as $p)
                        <tr class="hover:bg-slate-50/50 transition-colors group">
                            <td class="px-6 py-4">
                                <div class="flex items-center gap-3">
                                    <div class="w-10 h-10 rounded-full bg-indigo-50 flex items-center justify-center text-indigo-600 font-black text-xs border border-indigo-100">
                                        {{ substr($p->nama_lengkap, 0, 1) }}
                                    </div>
                                    <div class="flex flex-col">
                                        <span class="font-black text-slate-800 text-sm tracking-tight">{{ $p->nama_lengkap }}</span>
                                        <span class="text-[10px] font-bold text-slate-400 uppercase tracking-wider">NIK: {{ $p->nik ?? '-' }}</span>
                                    </div>
                                </div>
                            </td>
                            <td class="px-6 py-4">
                                <span class="text-xs font-bold text-slate-500">{{ $p->unitKerja->nama ?? '-' }}</span>
                            </td>
                            <td class="px-6 py-4">
                                <div class="flex flex-wrap gap-1">
                                    @forelse($p->konfigurasiGaji as $kg)
                                        <span class="px-2 py-0.5 rounded-lg bg-slate-100 text-slate-600 text-[9px] font-black uppercase tracking-tighter border border-slate-200/50">
                                            {{ $kg->komponenGaji->kode }}
                                        </span>
                                    @empty
                                        <span class="text-[10px] font-bold text-rose-300 italic">Belum diatur</span>
                                    @endforelse
                                </div>
                            </td>
                            <td class="px-6 py-4 text-right">
                                @php
                                    $total = $p->konfigurasiGaji->sum(function($kg) {
                                        return $kg->komponenGaji->jenis == 'pendapatan' ? $kg->nilai : -$kg->nilai;
                                    });
                                @endphp
                                <span class="font-black text-slate-800 text-sm">Rp {{ number_format($total, 0, ',', '.') }}</span>
                            </td>
                            <td class="px-6 py-4">
                                <div class="flex items-center justify-center">
                                    <button wire:click="configure('{{ $p->id }}')" 
                                        class="flex items-center gap-2 px-4 py-2 bg-indigo-50 hover:bg-indigo-600 text-indigo-600 hover:text-white rounded-xl font-black uppercase tracking-widest text-[10px] transition-all border border-indigo-100 group-hover:shadow-md group-hover:shadow-indigo-600/10">
                                        <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37a1.724 1.724 0 002.572-1.065z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                                        Kelola Gaji
                                    </button>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-6 py-12 text-center text-slate-400 font-bold italic">Pegawai tidak ditemukan.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="px-6 py-4 border-t border-slate-100 bg-slate-50/30">
            {{ $pegawais->links() }}
        </div>
    </div>

    <!-- Configuration Modal -->
    <template x-teleport="body">
        <div x-show="showModal" class="fixed inset-0 z-[60] overflow-y-auto" x-cloak>
            <div class="flex items-end sm:items-center justify-center min-h-screen p-4">
                <div x-show="showModal" x-transition.opacity class="fixed inset-0 bg-slate-900/60 backdrop-blur-sm" @click="showModal = false"></div>
                
                <div x-show="showModal" x-transition.scale.95 
                     class="relative bg-white rounded-[2.5rem] shadow-2xl w-full max-w-3xl overflow-hidden transform transition-all">
                    
                    <div class="px-8 py-6 border-b border-slate-100 flex items-center justify-between bg-slate-50/50">
                        <div>
                            <h3 class="text-xl font-black text-slate-800 uppercase tracking-tighter">Pengaturan Gaji Personal</h3>
                            <p class="text-[10px] font-bold text-indigo-600 uppercase tracking-widest mt-1">{{ $selectedUser->nama_lengkap ?? '' }}</p>
                        </div>
                        <button @click="showModal = false" class="p-2 rounded-xl hover:bg-slate-200 text-slate-400 hover:text-slate-600 transition-all">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                        </button>
                    </div>

                    <div class="p-8 space-y-8 max-h-[70vh] overflow-y-auto scrollbar-hide">
                        <!-- Power Actions -->
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div class="p-5 bg-slate-50 rounded-3xl border border-slate-100">
                                <h4 class="text-[9px] font-black text-slate-500 uppercase tracking-widest mb-3">Salin Konfigurasi</h4>
                                <div class="flex gap-2">
                                    <select wire:model="sourceUserId" class="flex-1 bg-white border-slate-200 rounded-xl px-3 py-2 text-xs font-bold focus:ring-4 focus:ring-indigo-500/5">
                                        <option value="">Pilih Pegawai Sumber...</option>
                                        @foreach($otherPegawais as $op)
                                            <option value="{{ $op->id }}">{{ $op->nama_lengkap }}</option>
                                        @endforeach
                                    </select>
                                    <button wire:click="copyFromUser" class="px-4 py-2 bg-indigo-600 text-white rounded-xl font-black uppercase tracking-widest text-[9px] hover:bg-indigo-700 transition-all shadow-lg shadow-indigo-600/20">Salin</button>
                                </div>
                            </div>
                            <div class="p-5 bg-rose-50/50 rounded-3xl border border-rose-100/50 flex flex-col justify-between">
                                <h4 class="text-[9px] font-black text-rose-500 uppercase tracking-widest mb-3">Reset Pengaturan</h4>
                                <button wire:click="resetKonfigurasi" wire:confirm="Yakin ingin menghapus seluruh komponen gaji pegawai ini?" 
                                    class="w-full px-4 py-2.5 bg-rose-100 hover:bg-rose-600 text-rose-600 hover:text-white rounded-xl font-black uppercase tracking-widest text-[9px] transition-all">
                                    Hapus Semua Komponen
                                </button>
                            </div>
                        </div>

                        <!-- Add New Component -->
                        <div class="bg-indigo-50/50 rounded-3xl p-6 border border-indigo-100 shadow-inner">
                            <h4 class="text-[10px] font-black text-indigo-600 uppercase tracking-[0.2em] mb-4">Tambah Komponen Gaji</h4>
                            <div class="grid grid-cols-1 sm:grid-cols-12 gap-4 items-end">
                                <div class="sm:col-span-6">
                                    <label class="block text-[9px] font-black text-slate-500 uppercase tracking-widest mb-2 px-1">Pilih Komponen</label>
                                    <select wire:model.live="newKomponenId" class="w-full bg-white border-slate-200 rounded-xl px-4 py-3 text-sm font-bold focus:ring-4 focus:ring-indigo-500/5 transition-all">
                                        <option value="">-- Pilih Komponen --</option>
                                        @foreach($allKomponens as $ak)
                                            <option value="{{ $ak->id }}">{{ $ak->nama }} ({{ $ak->kode }})</option>
                                        @endforeach
                                    </select>
                                    @error('newKomponenId') <span class="text-rose-500 text-[10px] font-bold mt-1 block">{{ $message }}</span> @enderror
                                </div>
                                <div class="sm:col-span-4">
                                    <label class="block text-[9px] font-black text-slate-500 uppercase tracking-widest mb-2 px-1">Nilai (Rp / %)</label>
                                    <input type="number" wire:model="newNilai" class="w-full bg-white border-slate-200 rounded-xl px-4 py-3 text-sm font-bold focus:ring-4 focus:ring-indigo-500/5 transition-all">
                                    @error('newNilai') <span class="text-rose-500 text-[10px] font-bold mt-1 block">{{ $message }}</span> @enderror
                                </div>
                                <div class="sm:col-span-2">
                                    <button wire:click="addKomponen" class="w-full h-[46px] flex items-center justify-center bg-indigo-600 text-white rounded-xl hover:bg-indigo-700 transition-all shadow-lg shadow-indigo-600/20 group">
                                        <svg class="w-5 h-5 group-hover:scale-110 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                                    </button>
                                </div>
                            </div>
                        </div>

                        <!-- Current Components -->
                        <div>
                            <div class="flex items-center justify-between mb-4 px-2">
                                <h4 class="text-[10px] font-black text-slate-400 uppercase tracking-[0.2em]">Komponen Terpasang</h4>
                                <div class="flex gap-4">
                                    @php
                                        $pdt = collect($konfigurasi)->where('komponen_gaji.jenis', 'pendapatan')->sum('nilai');
                                        $pot = collect($konfigurasi)->where('komponen_gaji.jenis', 'potongan')->sum('nilai');
                                    @endphp
                                    <div class="text-[9px] font-black uppercase">
                                        <span class="text-slate-400">Total:</span> 
                                        <span class="text-indigo-600">Rp {{ number_format($pdt - $pot, 0, ',', '.') }}</span>
                                    </div>
                                </div>
                            </div>
                            <div class="space-y-3">
                                @forelse($konfigurasi as $index => $kg)
                                    <div class="flex items-center justify-between p-4 bg-white border border-slate-100 rounded-2xl hover:border-indigo-100 transition-all group shadow-sm">
                                        <div class="flex items-center gap-4">
                                            <div class="w-10 h-10 rounded-xl {{ $kg['komponen_gaji']['jenis'] == 'pendapatan' ? 'bg-emerald-50 text-emerald-600' : 'bg-rose-50 text-rose-600' }} flex items-center justify-center border {{ $kg['komponen_gaji']['jenis'] == 'pendapatan' ? 'border-emerald-100' : 'border-rose-100' }}">
                                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    @if($kg['komponen_gaji']['jenis'] == 'pendapatan')
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"/>
                                                    @else
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 12H4"/>
                                                    @endif
                                                </svg>
                                            </div>
                                            <div>
                                                <p class="text-sm font-black text-slate-800 tracking-tight">{{ $kg['komponen_gaji']['nama'] }}</p>
                                                <p class="text-[9px] font-bold text-slate-400 uppercase tracking-widest">{{ $kg['komponen_gaji']['kode'] }} • {{ $kg['komponen_gaji']['tipe'] }}</p>
                                            </div>
                                        </div>
                                        <div class="flex items-center gap-4">
                                            <div class="text-right">
                                                <input type="number" 
                                                    value="{{ (float)$kg['nilai'] }}" 
                                                    onchange="@this.updateNilai('{{ $kg['id'] }}', this.value)"
                                                    class="w-32 bg-slate-50 border-transparent rounded-xl px-3 py-2 text-sm font-black text-right focus:bg-white focus:ring-4 focus:ring-indigo-500/5 transition-all">
                                            </div>
                                            <button wire:click="removeKomponen('{{ $kg['id'] }}')" class="p-2 text-slate-300 hover:text-rose-600 transition-colors">
                                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                            </button>
                                        </div>
                                    </div>
                                @empty
                                    <div class="text-center py-10 bg-slate-50 rounded-[2rem] border border-dashed border-slate-200">
                                        <div class="w-12 h-12 bg-white rounded-full flex items-center justify-center mx-auto mb-3 shadow-sm">
                                            <svg class="w-6 h-6 text-slate-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
                                        </div>
                                        <p class="text-[10px] font-black text-slate-400 uppercase tracking-widest">Belum ada komponen gaji terpasang</p>
                                    </div>
                                @endforelse
                            </div>
                        </div>
                    </div>

                    <div class="px-8 py-6 bg-slate-50 border-t border-slate-100 flex justify-end gap-3 shadow-inner">
                        <button @click="showModal = false" class="px-8 py-3 bg-white border border-slate-200 hover:bg-slate-50 text-slate-600 rounded-2xl font-black uppercase tracking-widest text-xs transition-all shadow-sm">
                            Tutup
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </template>
</div>
</div>
