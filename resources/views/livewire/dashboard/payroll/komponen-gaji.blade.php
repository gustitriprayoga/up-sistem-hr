
<div class="p-6 animate-fade-in-up" x-data="{ showModal: @entangle('showModal') }">
    <!-- Header -->
    <div class="mb-6 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h1 class="text-2xl sm:text-3xl font-black text-slate-800 uppercase tracking-tighter">Master Komponen Gaji</h1>
            <p class="text-slate-500 text-sm mt-1">Atur daftar pendapatan dan potongan gaji pegawai.</p>
        </div>
        <button wire:click="openModal" 
            class="flex items-center gap-2 px-5 py-3 bg-indigo-600 hover:bg-indigo-700 text-white rounded-2xl font-black uppercase tracking-widest text-xs shadow-lg shadow-indigo-600/20 transition-all">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
            Tambah Komponen
        </button>
    </div>

    <!-- Search & Filter -->
    <div class="mb-6">
        <div class="relative max-w-md">
            <input type="text" wire:model.live.debounce.300ms="search" placeholder="Cari kode atau nama komponen..." 
                class="w-full bg-white border border-slate-200 rounded-2xl px-4 py-3 pl-11 text-sm focus:ring-2 focus:ring-indigo-500 focus:border-transparent transition-all">
            <svg class="w-4 h-4 text-slate-400 absolute left-4 top-1/2 -translate-y-1/2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
        </div>
    </div>

    <!-- Table -->
    <div class="bg-white rounded-[2.5rem] border border-slate-100 overflow-hidden shadow-sm shadow-slate-200/50 mb-8">
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead class="bg-slate-50 border-b border-slate-100">
                    <tr>
                        <th class="px-6 py-4 text-left text-[10px] font-black text-slate-500 uppercase tracking-widest">Urutan</th>
                        <th class="px-6 py-4 text-left text-[10px] font-black text-slate-500 uppercase tracking-widest">Komponen</th>
                        <th class="px-6 py-4 text-left text-[10px] font-black text-slate-500 uppercase tracking-widest">Jenis</th>
                        <th class="px-6 py-4 text-left text-[10px] font-black text-slate-500 uppercase tracking-widest">Tipe</th>
                        <th class="px-6 py-4 text-right text-[10px] font-black text-slate-500 uppercase tracking-widest">Nilai Default</th>
                        <th class="px-6 py-4 text-center text-[10px] font-black text-slate-500 uppercase tracking-widest">Status</th>
                        <th class="px-6 py-4 text-center text-[10px] font-black text-slate-500 uppercase tracking-widest">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($komponens as $k)
                        <tr class="hover:bg-slate-50/50 transition-colors">
                            <td class="px-6 py-4 text-sm font-bold text-slate-400">#{{ $k->urutan }}</td>
                            <td class="px-6 py-4">
                                <div class="flex flex-col">
                                    <span class="font-black text-slate-800 text-sm">{{ $k->nama }}</span>
                                    <span class="text-[10px] font-bold text-slate-400 tracking-wider">{{ $k->kode }}</span>
                                </div>
                            </td>
                            <td class="px-6 py-4">
                                @if($k->jenis == 'pendapatan')
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[10px] font-black uppercase tracking-widest bg-emerald-50 text-emerald-600 border border-emerald-100">
                                        {{ $k->jenis }}
                                    </span>
                                @else
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[10px] font-black uppercase tracking-widest bg-rose-50 text-rose-600 border border-rose-100">
                                        {{ $k->jenis }}
                                    </span>
                                @endif
                            </td>
                            <td class="px-6 py-4 text-xs font-bold text-slate-600 capitalize">{{ $k->tipe }}</td>
                            <td class="px-6 py-4 text-right text-sm font-black text-slate-800">
                                @if($k->tipe == 'persentase')
                                    {{ (float)$k->nilai_default }}%
                                @else
                                    Rp {{ number_format($k->nilai_default, 0, ',', '.') }}
                                @endif
                            </td>
                            <td class="px-6 py-4 text-center">
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[9px] font-black uppercase {{ $k->aktif ? 'bg-emerald-500 text-white' : 'bg-slate-200 text-slate-500' }}">
                                    {{ $k->aktif ? 'Aktif' : 'Non-Aktif' }}
                                </span>
                            </td>
                            <td class="px-6 py-4">
                                <div class="flex items-center justify-center gap-2">
                                    <button wire:click="edit('{{ $k->id }}')" class="p-2 rounded-xl bg-slate-100 hover:bg-indigo-100 text-slate-600 hover:text-indigo-600 transition-all shadow-sm">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"/></svg>
                                    </button>
                                    <button wire:click="delete('{{ $k->id }}')" wire:confirm="Yakin ingin menghapus komponen ini?" class="p-2 rounded-xl bg-rose-50 hover:bg-rose-100 text-rose-600 transition-all shadow-sm">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                    </button>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-6 py-12 text-center text-slate-400 font-bold">Data tidak ditemukan.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="px-6 py-4 border-t border-slate-100">
            {{ $komponens->links() }}
        </div>
    </div>

    <!-- Modal -->
    <template x-teleport="body">
        <div x-show="showModal" class="fixed inset-0 z-[60] overflow-y-auto" x-cloak>
            <div class="flex items-end sm:items-center justify-center min-h-screen p-4">
                <div x-show="showModal" 
                     x-transition:enter="ease-out duration-300"
                     x-transition:enter-start="opacity-0"
                     x-transition:enter-end="opacity-100"
                     x-transition:leave="ease-in duration-200"
                     x-transition:leave-start="opacity-100"
                     x-transition:leave-end="opacity-0"
                     class="fixed inset-0 bg-slate-900/60 backdrop-blur-sm" @click="showModal = false"></div>
                
                <div x-show="showModal"
                     x-transition:enter="ease-out duration-300"
                     x-transition:enter-start="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95"
                     x-transition:enter-end="opacity-100 translate-y-0 sm:scale-100"
                     x-transition:leave="ease-in duration-200"
                     x-transition:leave-start="opacity-100 translate-y-0 sm:scale-100"
                     x-transition:leave-end="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95"
                     class="relative bg-white rounded-[2rem] shadow-2xl w-full max-w-lg overflow-hidden transform transition-all">
                    
                    <div class="px-8 py-6 border-b border-slate-100 flex items-center justify-between">
                        <h3 class="text-xl font-black text-slate-800 uppercase tracking-tighter">
                            {{ $editMode ? 'Edit Komponen' : 'Tambah Komponen Baru' }}
                        </h3>
                        <button @click="showModal = false" class="text-slate-400 hover:text-slate-600">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                        </button>
                    </div>

                    <form wire:submit.prevent="save" class="p-8 space-y-5">
                        <div class="grid grid-cols-2 gap-4">
                            <div>
                                <label class="block text-[10px] font-black text-slate-500 uppercase tracking-widest mb-2">Kode Komponen *</label>
                                <input type="text" wire:model="kode" placeholder="Misal: GAPOK" 
                                    class="w-full bg-slate-50 border-transparent rounded-xl px-4 py-3 text-sm font-bold focus:bg-white focus:ring-4 focus:ring-indigo-500/5 transition-all">
                                @error('kode') <span class="text-rose-500 text-[10px] font-bold">{{ $message }}</span> @enderror
                            </div>
                            <div>
                                <label class="block text-[10px] font-black text-slate-500 uppercase tracking-widest mb-2">Urutan Tampilan</label>
                                <input type="number" wire:model="urutan" 
                                    class="w-full bg-slate-50 border-transparent rounded-xl px-4 py-3 text-sm font-bold focus:bg-white focus:ring-4 focus:ring-indigo-500/5 transition-all">
                            </div>
                        </div>

                        <div>
                            <label class="block text-[10px] font-black text-slate-500 uppercase tracking-widest mb-2">Nama Komponen *</label>
                            <input type="text" wire:model="nama" placeholder="Misal: Gaji Pokok" 
                                class="w-full bg-slate-50 border-transparent rounded-xl px-4 py-3 text-sm font-bold focus:bg-white focus:ring-4 focus:ring-indigo-500/5 transition-all">
                            @error('nama') <span class="text-rose-500 text-[10px] font-bold">{{ $message }}</span> @enderror
                        </div>

                        <div class="grid grid-cols-2 gap-4">
                            <div>
                                <label class="block text-[10px] font-black text-slate-500 uppercase tracking-widest mb-2">Jenis *</label>
                                <select wire:model="jenis" class="w-full bg-slate-50 border-transparent rounded-xl px-4 py-3 text-sm font-bold focus:bg-white focus:ring-4 focus:ring-indigo-500/5">
                                    <option value="pendapatan">Pendapatan (+)</option>
                                    <option value="potongan">Potongan (-)</option>
                                </select>
                            </div>
                            <div>
                                <label class="block text-[10px] font-black text-slate-500 uppercase tracking-widest mb-2">Tipe Nilai *</label>
                                <select wire:model="tipe" class="w-full bg-slate-50 border-transparent rounded-xl px-4 py-3 text-sm font-bold focus:bg-white focus:ring-4 focus:ring-indigo-500/5">
                                    <option value="tetap">Tetap</option>
                                    <option value="variabel">Variabel</option>
                                    <option value="persentase">Persentase (%)</option>
                                </select>
                            </div>
                        </div>

                        <div>
                            <label class="block text-[10px] font-black text-slate-500 uppercase tracking-widest mb-2">Nilai Default (Rp / %)</label>
                            <div class="relative">
                                <input type="number" wire:model="nilai_default" 
                                    class="w-full bg-slate-50 border-transparent rounded-xl px-4 py-3 text-sm font-bold focus:bg-white focus:ring-4 focus:ring-indigo-500/5 transition-all">
                            </div>
                            @error('nilai_default') <span class="text-rose-500 text-[10px] font-bold">{{ $message }}</span> @enderror
                        </div>

                        <div class="flex gap-4">
                            <label class="flex items-center gap-2 cursor-pointer group">
                                <input type="checkbox" wire:model="kena_pajak" class="rounded border-slate-200 text-indigo-600 focus:ring-indigo-500/20">
                                <span class="text-[10px] font-black text-slate-500 uppercase tracking-wider group-hover:text-slate-800 transition-colors">Kena Pajak</span>
                            </label>
                            <label class="flex items-center gap-2 cursor-pointer group">
                                <input type="checkbox" wire:model="kena_bpjs" class="rounded border-slate-200 text-indigo-600 focus:ring-indigo-500/20">
                                <span class="text-[10px] font-black text-slate-500 uppercase tracking-wider group-hover:text-slate-800 transition-colors">Kena BPJS</span>
                            </label>
                        </div>

                        <div class="pt-4 flex gap-3">
                            <button type="button" @click="showModal = false" 
                                class="flex-1 px-6 py-3 bg-slate-100 hover:bg-slate-200 text-slate-700 rounded-2xl font-black uppercase tracking-widest text-xs transition-all">
                                Batal
                            </button>
                            <button type="submit" 
                                class="flex-[2] px-6 py-3 bg-indigo-600 hover:bg-indigo-700 text-white rounded-2xl font-black uppercase tracking-widest text-xs shadow-lg shadow-indigo-600/20 transition-all">
                                {{ $editMode ? 'Simpan Perubahan' : 'Simpan Komponen' }}
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </template>
</div>
</div>
