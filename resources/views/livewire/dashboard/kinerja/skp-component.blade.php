<div class="p-6 animate-fade-in-up" x-data="{ showModal: @entangle('showModal') }">
    <!-- Header -->
    <div class="mb-8 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h1 class="text-2xl sm:text-3xl font-black text-slate-800 uppercase tracking-tighter">Perencanaan SKP</h1>
            <p class="text-slate-500 text-sm mt-1">Sasaran Kinerja Pegawai Tahun {{ $tahun }}</p>
        </div>
        <div class="flex items-center gap-3">
            <button wire:click="create" class="px-6 py-3 bg-indigo-600 hover:bg-indigo-700 text-white rounded-2xl font-black uppercase tracking-widest text-xs shadow-lg shadow-indigo-600/20 transition-all flex items-center gap-2">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                Tambah Target
            </button>
        </div>
    </div>

    <!-- Stats Row -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
        <div class="bg-white p-6 rounded-[2rem] border border-slate-100 shadow-sm relative overflow-hidden group">
            <div class="absolute -right-4 -top-4 w-24 h-24 bg-indigo-50/50 rounded-full blur-3xl group-hover:bg-indigo-100/50 transition-all"></div>
            <div class="relative">
                <span class="text-[10px] font-black text-slate-400 uppercase tracking-widest block mb-1">Total Sasaran</span>
                <div class="text-3xl font-black text-slate-800 italic">{{ $targets->total() }} <span class="text-sm font-bold text-slate-400">Target</span></div>
            </div>
        </div>
        <div class="bg-white p-6 rounded-[2rem] border border-slate-100 shadow-sm">
            <span class="text-[10px] font-black text-slate-400 uppercase tracking-widest block mb-1">Status Draft</span>
            <div class="text-3xl font-black text-amber-500 italic">{{ $targets->where('status', 'draft')->count() }} <span class="text-sm font-bold text-slate-400">Menunggu</span></div>
        </div>
        <div class="bg-white p-6 rounded-[2rem] border border-slate-100 shadow-sm">
            <span class="text-[10px] font-black text-slate-400 uppercase tracking-widest block mb-1">Semester Aktif</span>
            <div class="text-3xl font-black text-indigo-600 italic">SMT {{ $semester }} <span class="text-sm font-bold text-slate-400">{{ $tahun }}</span></div>
        </div>
    </div>

    <!-- Main Content -->
    <div class="bg-white rounded-[2.5rem] border border-slate-100 overflow-hidden shadow-sm shadow-slate-200/50">
        <div class="px-8 py-6 border-b border-slate-50 flex flex-col md:flex-row md:items-center justify-between gap-4">
            <h2 class="text-sm font-black text-slate-800 uppercase tracking-widest">Daftar Target SKP</h2>
            <div class="relative w-full md:w-72">
                <input wire:model.live="search" type="text" placeholder="Cari target..." 
                    class="w-full bg-slate-50 border-transparent rounded-2xl pl-10 pr-4 py-2 text-xs font-bold focus:bg-white focus:ring-4 focus:ring-indigo-500/5 transition-all">
                <svg class="w-4 h-4 absolute left-3 top-2.5 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
            </div>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead class="bg-slate-50">
                    <tr>
                        <th class="px-8 py-4 text-[10px] font-black text-slate-400 uppercase tracking-widest">Target Kinerja</th>
                        <th class="px-8 py-4 text-[10px] font-black text-slate-400 uppercase tracking-widest text-center">Volume</th>
                        <th class="px-8 py-4 text-[10px] font-black text-slate-400 uppercase tracking-widest text-center">Status</th>
                        <th class="px-8 py-4 text-[10px] font-black text-slate-400 uppercase tracking-widest text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-50">
                    @forelse($targets as $item)
                        <tr class="hover:bg-slate-50/50 transition-colors group">
                            <td class="px-8 py-4">
                                <div class="flex flex-col">
                                    <span class="font-black text-slate-800 text-xs uppercase tracking-tight">{{ $item->judul_target }}</span>
                                    <span class="text-[9px] font-bold text-slate-400 mt-0.5">{{ Str::limit($item->deskripsi, 50) }}</span>
                                </div>
                            </td>
                            <td class="px-8 py-4 text-center">
                                <div class="inline-flex flex-col">
                                    <span class="text-xs font-black text-slate-800">{{ $item->target_kuantitas }}</span>
                                    <span class="text-[9px] font-bold text-slate-400 uppercase">{{ $item->satuan_kuantitas }}</span>
                                </div>
                            </td>
                            <td class="px-8 py-4 text-center">
                                <span class="px-3 py-1 rounded-lg text-[9px] font-black uppercase tracking-widest 
                                    {{ $item->status == 'approved' ? 'bg-emerald-100 text-emerald-600' : 'bg-amber-100 text-amber-600' }}">
                                    {{ $item->status }}
                                </span>
                            </td>
                            <td class="px-8 py-4 text-right">
                                <div class="flex items-center justify-end gap-2">
                                    <button wire:click="edit('{{ $item->id }}')" class="p-2 rounded-xl bg-slate-100 text-slate-400 hover:text-indigo-600 transition-all">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"/></svg>
                                    </button>
                                    <button wire:click="delete('{{ $item->id }}')" wire:confirm="Hapus target ini?" class="p-2 rounded-xl bg-slate-100 text-slate-400 hover:text-rose-600 transition-all">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                    </button>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="px-8 py-12 text-center text-slate-400 font-bold italic text-sm">Belum ada sasaran kinerja yang dibuat.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- Modal Form -->
    <template x-teleport="body">
        <div x-show="showModal" class="fixed inset-0 z-[999] flex items-center justify-center p-6 bg-slate-950/70 backdrop-blur-md" x-cloak style="display: none;">
            <div class="bg-white rounded-[3rem] shadow-2xl w-full max-w-lg overflow-hidden border border-white/20" @click.away="showModal = false">
                <div class="px-8 py-6 border-b border-slate-100 flex items-center justify-between bg-slate-50/50">
                    <h3 class="text-xl font-black text-slate-800 uppercase tracking-tighter">{{ $isEdit ? 'Edit Target' : 'Tambah Target Baru' }}</h3>
                    <button @click="showModal = false" class="text-slate-400 hover:text-slate-600 transition-colors">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                    </button>
                </div>
                <div class="p-8 space-y-5">
                    <div>
                        <label class="block text-[10px] font-black text-slate-400 uppercase tracking-widest mb-2">Judul Sasaran Kinerja</label>
                        <input wire:model="judul_target" type="text" class="w-full bg-slate-50 border-none rounded-2xl px-5 py-3 text-sm font-bold focus:ring-4 focus:ring-indigo-500/10 transition-all" placeholder="Misal: Menyusun Laporan Keuangan Bulanan">
                    </div>
                    <div>
                        <label class="block text-[10px] font-black text-slate-400 uppercase tracking-widest mb-2">Deskripsi Detail</label>
                        <textarea wire:model="deskripsi" class="w-full bg-slate-50 border-none rounded-2xl px-5 py-3 text-sm font-bold focus:ring-4 focus:ring-indigo-500/10 transition-all h-24" placeholder="Jelaskan detail aktivitas..."></textarea>
                    </div>
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="block text-[10px] font-black text-slate-400 uppercase tracking-widest mb-2">Target Volume</label>
                            <input wire:model="target_kuantitas" type="number" class="w-full bg-slate-50 border-none rounded-2xl px-5 py-3 text-sm font-bold focus:ring-4 focus:ring-indigo-500/10 transition-all">
                        </div>
                        <div>
                            <label class="block text-[10px] font-black text-slate-400 uppercase tracking-widest mb-2">Satuan</label>
                            <select wire:model="satuan_kuantitas" class="w-full bg-slate-50 border-none rounded-2xl px-5 py-3 text-sm font-bold focus:ring-4 focus:ring-indigo-500/10 transition-all">
                                <option value="Laporan">Laporan</option>
                                <option value="Dokumen">Dokumen</option>
                                <option value="Kegiatan">Kegiatan</option>
                                <option value="Jam">Jam</option>
                                <option value="Mahasiswa">Mahasiswa</option>
                            </select>
                        </div>
                    </div>
                </div>
                <div class="px-8 py-6 bg-slate-50/50 border-t border-slate-100 flex justify-end gap-3">
                    <button type="button" @click="showModal = false" class="px-6 py-3 text-xs font-black text-slate-400 uppercase tracking-widest hover:text-slate-600 transition-colors">Batal</button>
                    <button wire:click="store" class="px-8 py-3 bg-indigo-600 hover:bg-indigo-700 text-white rounded-2xl font-black uppercase tracking-widest text-xs shadow-lg shadow-indigo-600/20 transition-all">Simpan Target</button>
                </div>
            </div>
        </div>
    </template>
</div>
