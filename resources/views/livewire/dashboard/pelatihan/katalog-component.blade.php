<div class="p-6 animate-fade-in-up" x-data="{ showModal: @entangle('showModal') }">
    <!-- Header -->
    <div class="mb-8 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h1 class="text-2xl sm:text-3xl font-black text-slate-800 uppercase tracking-tighter">Katalog Pelatihan</h1>
            <p class="text-slate-500 text-sm mt-1">Daftar program pengembangan kompetensi pegawai.</p>
        </div>
        <button wire:click="create" class="px-6 py-3 bg-indigo-600 hover:bg-indigo-700 text-white rounded-2xl font-black uppercase tracking-widest text-xs shadow-lg shadow-indigo-600/20 transition-all flex items-center gap-2">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
            Tambah Program
        </button>
    </div>

    <!-- Filters -->
    <div class="flex flex-wrap items-center gap-4 mb-8">
        <div class="relative flex-1 min-w-[200px]">
            <input wire:model.live="search" type="text" placeholder="Cari pelatihan..." class="w-full bg-white border border-slate-100 rounded-2xl px-5 py-3 pl-12 text-sm font-bold shadow-sm focus:ring-4 focus:ring-indigo-500/5 transition-all outline-none">
            <svg class="w-5 h-5 absolute left-4 top-1/2 -translate-y-1/2 text-slate-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
        </div>
        <select wire:model.live="kategoriFilter" class="bg-white border border-slate-100 rounded-2xl px-5 py-3 text-sm font-bold shadow-sm focus:ring-4 focus:ring-indigo-500/5 transition-all outline-none">
            <option value="all">Semua Kategori</option>
            <option value="teknis">Kompetensi Teknis</option>
            <option value="manajerial">Manajerial</option>
            <option value="fungsional">Fungsional</option>
        </select>
    </div>

    <!-- Program Grid -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        @forelse($programs as $item)
            <div class="bg-white rounded-[2.5rem] border border-slate-100 p-8 shadow-sm hover:shadow-xl hover:shadow-indigo-500/5 transition-all group relative overflow-hidden">
                <div class="relative">
                    <div class="flex justify-between items-start mb-6">
                        <span class="px-3 py-1 rounded-lg bg-indigo-50 text-indigo-600 text-[9px] font-black uppercase tracking-widest">{{ $item->kategori }}</span>
                        <div class="w-10 h-10 rounded-xl bg-slate-50 flex items-center justify-center text-indigo-600">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/></svg>
                        </div>
                    </div>
                    <h3 class="text-xl font-black text-slate-800 uppercase tracking-tighter mb-2">{{ $item->nama_pelatihan }}</h3>
                    <p class="text-xs text-slate-500 font-bold mb-6 italic">{{ $item->penyelenggara }}</p>
                    
                    <div class="grid grid-cols-2 gap-4 mb-8">
                        <div class="p-4 rounded-2xl bg-slate-50">
                            <p class="text-[9px] font-black text-slate-400 uppercase tracking-widest mb-1">Durasi</p>
                            <p class="text-xs font-black text-slate-800">{{ $item->durasi_jam }} JPL</p>
                        </div>
                        <div class="p-4 rounded-2xl bg-slate-50">
                            <p class="text-[9px] font-black text-slate-400 uppercase tracking-widest mb-1">Kuota</p>
                            <p class="text-xs font-black text-slate-800">{{ $item->kuota }} Peserta</p>
                        </div>
                    </div>

                    <div class="flex items-center gap-2 mb-8">
                        <svg class="w-4 h-4 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                        <span class="text-[10px] font-bold text-slate-600">{{ \Carbon\Carbon::parse($item->tanggal_mulai)->translatedFormat('d M') }} - {{ \Carbon\Carbon::parse($item->tanggal_selesai)->translatedFormat('d M Y') }}</span>
                    </div>

                    <button class="w-full py-4 bg-slate-900 hover:bg-slate-800 text-white rounded-[1.5rem] font-black uppercase tracking-widest text-[10px] transition-all shadow-lg shadow-slate-900/20">Daftar Sekarang</button>
                </div>
            </div>
        @empty
            <div class="col-span-full py-20 text-center">
                <h3 class="text-xl font-black text-slate-400 uppercase tracking-tighter">Belum Ada Pelatihan</h3>
                <p class="text-sm text-slate-400 font-bold">Program pelatihan akan muncul di sini segera.</p>
            </div>
        @endforelse
    </div>

    <!-- Modal Form -->
    <template x-teleport="body">
        <div x-show="showModal" class="fixed inset-0 z-[999] flex items-center justify-center p-6 bg-slate-950/70 backdrop-blur-md" x-cloak style="display: none;">
            <div class="bg-white rounded-[3rem] shadow-2xl w-full max-w-lg overflow-hidden border border-white/20" @click.away="showModal = false">
                <div class="px-8 py-6 border-b border-slate-100 flex items-center justify-between bg-slate-50/50">
                    <h3 class="text-xl font-black text-slate-800 uppercase tracking-tighter">Tambah Program Baru</h3>
                    <button @click="showModal = false" class="text-slate-400 hover:text-slate-600 transition-colors">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                    </button>
                </div>
                <div class="p-8 space-y-4 max-h-[70vh] overflow-y-auto">
                    <div>
                        <label class="block text-[10px] font-black text-slate-400 uppercase tracking-widest mb-2">Nama Pelatihan</label>
                        <input wire:model="nama_pelatihan" type="text" class="w-full bg-slate-50 border-none rounded-2xl px-5 py-3 text-sm font-bold focus:ring-4 focus:ring-indigo-500/10 transition-all">
                    </div>
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="block text-[10px] font-black text-slate-400 uppercase tracking-widest mb-2">Kategori</label>
                            <select wire:model="kategori" class="w-full bg-slate-50 border-none rounded-2xl px-5 py-3 text-sm font-bold focus:ring-4 focus:ring-indigo-500/10 transition-all">
                                <option value="teknis">Teknis</option>
                                <option value="manajerial">Manajerial</option>
                                <option value="fungsional">Fungsional</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-[10px] font-black text-slate-400 uppercase tracking-widest mb-2">Penyelenggara</label>
                            <input wire:model="penyelenggara" type="text" class="w-full bg-slate-50 border-none rounded-2xl px-5 py-3 text-sm font-bold focus:ring-4 focus:ring-indigo-500/10 transition-all">
                        </div>
                    </div>
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="block text-[10px] font-black text-slate-400 uppercase tracking-widest mb-2">Tgl Mulai</label>
                            <input wire:model="tanggal_mulai" type="date" class="w-full bg-slate-50 border-none rounded-2xl px-5 py-3 text-sm font-bold focus:ring-4 focus:ring-indigo-500/10 transition-all">
                        </div>
                        <div>
                            <label class="block text-[10px] font-black text-slate-400 uppercase tracking-widest mb-2">Tgl Selesai</label>
                            <input wire:model="tanggal_selesai" type="date" class="w-full bg-slate-50 border-none rounded-2xl px-5 py-3 text-sm font-bold focus:ring-4 focus:ring-indigo-500/10 transition-all">
                        </div>
                    </div>
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="block text-[10px] font-black text-slate-400 uppercase tracking-widest mb-2">JPL (Jam)</label>
                            <input wire:model="durasi_jam" type="number" class="w-full bg-slate-50 border-none rounded-2xl px-5 py-3 text-sm font-bold focus:ring-4 focus:ring-indigo-500/10 transition-all">
                        </div>
                        <div>
                            <label class="block text-[10px] font-black text-slate-400 uppercase tracking-widest mb-2">Kuota</label>
                            <input wire:model="kuota" type="number" class="w-full bg-slate-50 border-none rounded-2xl px-5 py-3 text-sm font-bold focus:ring-4 focus:ring-indigo-500/10 transition-all">
                        </div>
                    </div>
                </div>
                <div class="px-8 py-6 bg-slate-50/50 border-t border-slate-100 flex justify-end gap-3">
                    <button type="button" @click="showModal = false" class="px-6 py-3 text-xs font-black text-slate-400 uppercase tracking-widest hover:text-slate-600 transition-colors">Batal</button>
                    <button wire:click="store" class="px-8 py-3 bg-indigo-600 hover:bg-indigo-700 text-white rounded-2xl font-black uppercase tracking-widest text-xs shadow-lg shadow-indigo-600/20 transition-all">Tambahkan</button>
                </div>
            </div>
        </div>
    </template>
</div>
