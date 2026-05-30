<div class="p-6 animate-fade-in-up" x-data="{ showModal: @entangle('showModal') }">
    <!-- Header -->
    <div class="mb-8 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h1 class="text-2xl sm:text-3xl font-black text-slate-800 uppercase tracking-tighter">Manajemen Lowongan</h1>
            <p class="text-slate-500 text-sm mt-1">Kelola publikasi lowongan kerja Universitas Pahlawan.</p>
        </div>
        <div class="flex items-center gap-3">
            <button wire:click="create" class="px-6 py-3 bg-indigo-600 hover:bg-indigo-700 text-white rounded-2xl font-black uppercase tracking-widest text-xs shadow-lg shadow-indigo-600/20 transition-all flex items-center gap-2">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                Buka Lowongan
            </button>
        </div>
    </div>

    <!-- Status Tabs -->
    <div class="flex items-center gap-2 bg-slate-100 p-1.5 rounded-2xl w-fit mb-8 shadow-inner">
        <button wire:click="$set('statusFilter', 'buka')" 
            class="px-6 py-2.5 rounded-xl text-[10px] font-black uppercase tracking-widest transition-all {{ $statusFilter == 'buka' ? 'bg-white text-indigo-600 shadow-sm' : 'text-slate-500 hover:text-slate-700' }}">
            🟢 Aktif
        </button>
        <button wire:click="$set('statusFilter', 'tutup')" 
            class="px-6 py-2.5 rounded-xl text-[10px] font-black uppercase tracking-widest transition-all {{ $statusFilter == 'tutup' ? 'bg-white text-rose-600 shadow-sm' : 'text-slate-500 hover:text-slate-700' }}">
            🔴 Ditutup
        </button>
    </div>

    <!-- Main Content -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        @forelse($lowongans as $item)
            <div class="bg-white rounded-[2.5rem] border border-slate-100 p-8 shadow-sm hover:shadow-xl hover:shadow-indigo-500/5 transition-all group relative overflow-hidden">
                <div class="absolute -right-10 -top-10 w-32 h-32 bg-indigo-50/50 rounded-full blur-3xl group-hover:bg-indigo-100 transition-all duration-700"></div>
                
                <div class="relative">
                    <div class="flex justify-between items-start mb-4">
                        <span class="px-3 py-1 rounded-lg bg-indigo-100 text-indigo-600 text-[9px] font-black uppercase tracking-widest">{{ $item->tipe }}</span>
                        <div class="flex gap-1">
                            <button wire:click="edit('{{ $item->id }}')" class="p-2 rounded-xl bg-slate-50 text-slate-400 hover:text-indigo-600 transition-all shadow-sm"><svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"/></svg></button>
                            <button wire:click="toggleStatus('{{ $item->id }}')" class="p-2 rounded-xl bg-slate-50 text-slate-400 hover:text-amber-600 transition-all shadow-sm"><svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18.364 18.364A9 9 0 005.636 5.636m12.728 12.728A9 9 0 015.636 5.636m12.728 12.728L5.636 5.636"/></svg></button>
                        </div>
                    </div>

                    <h3 class="text-xl font-black text-slate-800 uppercase tracking-tighter mb-2">{{ $item->judul_posisi }}</h3>
                    <p class="text-xs text-slate-500 font-bold mb-6 italic">Deadline: {{ \Carbon\Carbon::parse($item->tanggal_tutup)->translatedFormat('d F Y') }}</p>
                    
                    <div class="space-y-4 mb-8">
                        <div>
                            <p class="text-[9px] font-black text-slate-400 uppercase tracking-widest mb-1">Kualifikasi Utama</p>
                            <p class="text-xs text-slate-600 leading-relaxed font-medium line-clamp-3">{{ $item->kualifikasi }}</p>
                        </div>
                    </div>

                    <a href="#" class="w-full py-4 bg-slate-50 hover:bg-indigo-600 text-slate-400 hover:text-white rounded-[1.5rem] flex items-center justify-center gap-2 font-black uppercase tracking-widest text-[10px] transition-all group/btn">
                        Lihat Pelamar
                        <svg class="w-4 h-4 transform group-hover/btn:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/></svg>
                    </a>
                </div>
            </div>
        @empty
            <div class="col-span-full py-20 text-center">
                <div class="w-20 h-20 bg-slate-100 rounded-[2rem] flex items-center justify-center mx-auto mb-4">
                    <svg class="w-10 h-10 text-slate-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"/></svg>
                </div>
                <h3 class="text-xl font-black text-slate-400 uppercase tracking-tighter">Tidak Ada Lowongan</h3>
                <p class="text-sm text-slate-400 font-bold">Silakan buka lowongan baru untuk mulai merekrut.</p>
            </div>
        @endforelse
    </div>

    <!-- Modal Form -->
    <template x-teleport="body">
        <div x-show="showModal" class="fixed inset-0 z-[999] flex items-center justify-center p-6 bg-slate-950/70 backdrop-blur-md" x-cloak style="display: none;">
            <div class="bg-white rounded-[3rem] shadow-2xl w-full max-w-2xl overflow-hidden border border-white/20" @click.away="showModal = false">
                <div class="px-8 py-6 border-b border-slate-100 flex items-center justify-between bg-slate-50/50">
                    <h3 class="text-xl font-black text-slate-800 uppercase tracking-tighter">{{ $isEdit ? 'Edit Lowongan' : 'Buka Lowongan Baru' }}</h3>
                    <button @click="showModal = false" class="text-slate-400 hover:text-slate-600 transition-colors">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                    </button>
                </div>
                <div class="p-8 grid grid-cols-1 md:grid-cols-2 gap-6 max-h-[70vh] overflow-y-auto">
                    <div class="md:col-span-2">
                        <label class="block text-[10px] font-black text-slate-400 uppercase tracking-widest mb-2">Nama Posisi / Judul Lowongan</label>
                        <input wire:model="judul_posisi" type="text" class="w-full bg-slate-50 border-none rounded-2xl px-5 py-3 text-sm font-bold focus:ring-4 focus:ring-indigo-500/10 transition-all" placeholder="Misal: Dosen Tetap Informatika">
                    </div>
                    <div>
                        <label class="block text-[10px] font-black text-slate-400 uppercase tracking-widest mb-2">Tipe Pegawai</label>
                        <select wire:model="tipe" class="w-full bg-slate-50 border-none rounded-2xl px-5 py-3 text-sm font-bold focus:ring-4 focus:ring-indigo-500/10 transition-all">
                            <option value="dosen">Dosen Tetap</option>
                            <option value="tendik">Tenaga Kependidikan</option>
                            <option value="kontrak">Kontrak / Luar Biasa</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-[10px] font-black text-slate-400 uppercase tracking-widest mb-2">Tanggal Penutupan</label>
                        <input wire:model="tanggal_tutup" type="date" class="w-full bg-slate-50 border-none rounded-2xl px-5 py-3 text-sm font-bold focus:ring-4 focus:ring-indigo-500/10 transition-all">
                    </div>
                    <div class="md:col-span-2">
                        <label class="block text-[10px] font-black text-slate-400 uppercase tracking-widest mb-2">Kualifikasi Pelamar</label>
                        <textarea wire:model="kualifikasi" class="w-full bg-slate-50 border-none rounded-2xl px-5 py-3 text-sm font-bold focus:ring-4 focus:ring-indigo-500/10 transition-all h-24" placeholder="Sebutkan kualifikasi minimum..."></textarea>
                    </div>
                    <div class="md:col-span-2">
                        <label class="block text-[10px] font-black text-slate-400 uppercase tracking-widest mb-2">Deskripsi Pekerjaan</label>
                        <textarea wire:model="deskripsi_pekerjaan" class="w-full bg-slate-50 border-none rounded-2xl px-5 py-3 text-sm font-bold focus:ring-4 focus:ring-indigo-500/10 transition-all h-24" placeholder="Detail tanggung jawab pekerjaan..."></textarea>
                    </div>
                </div>
                <div class="px-8 py-6 bg-slate-50/50 border-t border-slate-100 flex justify-end gap-3">
                    <button type="button" @click="showModal = false" class="px-6 py-3 text-xs font-black text-slate-400 uppercase tracking-widest hover:text-slate-600 transition-colors">Batal</button>
                    <button wire:click="store" class="px-8 py-3 bg-indigo-600 hover:bg-indigo-700 text-white rounded-2xl font-black uppercase tracking-widest text-xs shadow-lg shadow-indigo-600/20 transition-all">Publikasikan Lowongan</button>
                </div>
            </div>
        </div>
    </template>
</div>
