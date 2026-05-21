<div class="p-6 animate-fade-in-up">
    <!-- Header -->
    <div class="mb-6 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h1 class="text-2xl sm:text-3xl font-black text-slate-800 uppercase tracking-tighter">Master Jadwal Kerja</h1>
            <p class="text-slate-500 text-sm mt-1">Kelola shift kerja pegawai (Pagi, Siang, Malam, dll).</p>
        </div>
        <button wire:click="openModal" 
            class="flex items-center gap-2 px-5 py-3 bg-indigo-600 hover:bg-indigo-700 text-white rounded-2xl font-black uppercase tracking-widest text-xs shadow-lg shadow-indigo-600/20 transition-all">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
            Tambah Shift
        </button>
    </div>

    <!-- Statistik -->
    <div class="grid grid-cols-2 lg:grid-cols-3 gap-4 mb-6">
        <div class="bg-gradient-to-br from-indigo-600 to-purple-600 p-6 rounded-3xl text-white relative overflow-hidden shadow-xl shadow-indigo-600/20">
            <div class="absolute -right-4 -top-4 opacity-10">
                <svg class="w-24 h-24" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm.5 5H11v6l5.25 3.15.75-1.23-4.5-2.67V7z"/></svg>
            </div>
            <div class="relative z-10">
                <p class="text-indigo-200 text-[10px] font-black uppercase tracking-widest mb-2">Total Shift</p>
                <h4 class="text-4xl font-black tracking-tighter">{{ $shifts->total() }}</h4>
                <p class="text-indigo-200 text-[10px] font-bold mt-1">{{ $totalAktif }} aktif</p>
            </div>
        </div>
        <div class="bg-white/80 backdrop-blur-md p-6 rounded-3xl border border-white/50 shadow-sm">
            <p class="text-[10px] font-black text-slate-500 uppercase tracking-widest mb-2">Shift Aktif</p>
            <h4 class="text-4xl font-black text-emerald-600">{{ $totalAktif }}</h4>
            <p class="text-[10px] text-slate-400 font-bold mt-1">Siap digunakan</p>
        </div>
        <div class="bg-white/80 backdrop-blur-md p-6 rounded-3xl border border-white/50 shadow-sm col-span-2 lg:col-span-1">
            <p class="text-[10px] font-black text-slate-500 uppercase tracking-widest mb-2">Total Penugasan</p>
            <h4 class="text-4xl font-black text-purple-600">{{ $totalPenugasan }}</h4>
            <p class="text-[10px] text-slate-400 font-bold mt-1">Pegawai dengan shift aktif</p>
        </div>
    </div>

    <!-- Search -->
    <div class="mb-6">
        <div class="relative">
            <input type="text" wire:model.live.debounce.300ms="search" placeholder="Cari nama atau kode shift..." 
                class="w-full bg-white border border-slate-200 rounded-2xl px-5 py-4 pl-12 focus:ring-2 focus:ring-indigo-500 focus:border-transparent transition-all">
            <svg class="w-5 h-5 text-slate-400 absolute left-4 top-1/2 -translate-y-1/2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
        </div>
    </div>

    <!-- Shift Cards Grid -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
        @forelse($shifts as $shift)
            <div class="bg-white rounded-3xl border border-slate-100 p-6 hover:shadow-lg hover:shadow-slate-200/40 transition-all group">
                <div class="flex items-start justify-between mb-4">
                    <div class="flex items-center gap-3">
                        <div class="w-12 h-12 rounded-2xl flex items-center justify-center" style="background-color: {{ $shift->warna }}20; color: {{ $shift->warna }}">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        </div>
                        <div>
                            <h3 class="font-black text-slate-800">{{ $shift->nama }}</h3>
                            <p class="text-[10px] font-bold text-slate-400 uppercase tracking-widest">{{ $shift->kode }}</p>
                        </div>
                    </div>
                    <button wire:click="toggleStatus('{{ $shift->id }}')" class="relative inline-flex h-6 w-11 items-center rounded-full transition-colors {{ $shift->aktif ? 'bg-emerald-500' : 'bg-slate-300' }}">
                        <span class="inline-block h-4 w-4 transform rounded-full bg-white transition {{ $shift->aktif ? 'translate-x-6' : 'translate-x-1' }}"></span>
                    </button>
                </div>

                <div class="bg-slate-50 rounded-2xl p-4 mb-3">
                    <div class="flex items-center justify-between mb-2">
                        <span class="text-[10px] font-black text-slate-500 uppercase tracking-widest">Jam Kerja</span>
                        @if($shift->lintas_hari)
                            <span class="px-2 py-0.5 rounded-full bg-purple-100 text-purple-700 text-[8px] font-black uppercase tracking-widest">Lintas Hari</span>
                        @endif
                    </div>
                    <p class="text-2xl font-black text-slate-800 tracking-tighter">{{ $shift->jam_kerja_format }}</p>
                    <p class="text-[10px] font-bold text-slate-400 mt-1">{{ floor($shift->durasi_menit / 60) }}j {{ $shift->durasi_menit % 60 }}m</p>
                </div>

                <div class="grid grid-cols-2 gap-2 mb-4">
                    <div class="bg-amber-50 rounded-xl p-3">
                        <p class="text-[9px] font-black text-amber-700 uppercase tracking-widest mb-1">Toleransi</p>
                        <p class="text-lg font-black text-amber-700">{{ $shift->toleransi_terlambat }} <span class="text-[10px]">menit</span></p>
                    </div>
                    <div class="bg-indigo-50 rounded-xl p-3">
                        <p class="text-[9px] font-black text-indigo-700 uppercase tracking-widest mb-1">Pegawai</p>
                        <p class="text-lg font-black text-indigo-700">{{ $shift->pegawai_shifts_count }} <span class="text-[10px]">orang</span></p>
                    </div>
                </div>

                @if($shift->deskripsi)
                    <p class="text-xs text-slate-500 mb-4 leading-relaxed">{{ $shift->deskripsi }}</p>
                @endif

                <div class="flex items-center gap-2 pt-3 border-t border-slate-100">
                    <button wire:click="edit('{{ $shift->id }}')" class="flex-1 px-3 py-2 bg-slate-100 hover:bg-slate-200 text-slate-700 rounded-xl text-[10px] font-black uppercase tracking-widest transition-all">
                        ✏️ Edit
                    </button>
                    <button wire:click="delete('{{ $shift->id }}')" 
                        wire:confirm="Yakin hapus shift {{ $shift->nama }}?"
                        class="px-3 py-2 bg-rose-50 hover:bg-rose-100 text-rose-600 rounded-xl transition-all">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                    </button>
                </div>
            </div>
        @empty
            <div class="col-span-full py-20 text-center bg-white rounded-3xl border-2 border-dashed border-slate-200">
                <svg class="w-16 h-16 text-slate-300 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                <p class="text-slate-400 font-bold">Belum ada shift. Klik <strong>Tambah Shift</strong> untuk memulai.</p>
            </div>
        @endforelse
    </div>

    <div class="mt-6">{{ $shifts->links() }}</div>

    <!-- Modal Form -->
    @if($showModal)
    <template x-teleport="body">
    <div class="fixed inset-0 z-[55] overflow-y-auto" wire:keydown.escape="closeModal">
        <div class="min-h-screen flex items-end sm:items-center justify-center sm:p-4">
            <div class="fixed inset-0 bg-black/60 backdrop-blur-sm" wire:click="closeModal"></div>
            
            <div class="relative bg-white sm:rounded-3xl shadow-2xl w-full sm:max-w-2xl h-screen sm:h-auto sm:max-h-[90vh] overflow-hidden flex flex-col">
                <!-- Header -->
                <div class="bg-white border-b border-slate-100 px-6 py-4 flex-shrink-0">
                    <div class="flex items-center justify-between">
                        <div>
                            <h2 class="text-xl font-black text-slate-800">{{ $editMode ? 'Edit Shift' : 'Tambah Shift Baru' }}</h2>
                            <p class="text-[10px] font-bold text-slate-400 uppercase tracking-widest mt-0.5">Atur jadwal kerja pegawai</p>
                        </div>
                        <button wire:click="closeModal" class="p-2 rounded-lg hover:bg-slate-100 transition-all">
                            <svg class="w-5 h-5 text-slate-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                        </button>
                    </div>
                </div>

                <!-- Body -->
                <div class="flex-1 overflow-y-auto p-6 space-y-5">
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-[10px] font-black text-slate-500 uppercase tracking-widest mb-2">Nama Shift *</label>
                            <input type="text" wire:model="nama" placeholder="Misal: Shift Pagi" class="w-full bg-slate-50 border-transparent rounded-xl text-sm font-bold focus:bg-white focus:ring-indigo-500">
                            @error('nama') <p class="text-rose-500 text-[10px] font-bold mt-1">{{ $message }}</p> @enderror
                        </div>
                        <div>
                            <label class="block text-[10px] font-black text-slate-500 uppercase tracking-widest mb-2">Kode *</label>
                            <input type="text" wire:model="kode" placeholder="SHIFT-PAGI" class="w-full bg-slate-50 border-transparent rounded-xl text-sm font-bold uppercase focus:bg-white focus:ring-indigo-500">
                            @error('kode') <p class="text-rose-500 text-[10px] font-bold mt-1">{{ $message }}</p> @enderror
                        </div>
                    </div>

                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="block text-[10px] font-black text-slate-500 uppercase tracking-widest mb-2">Jam Masuk *</label>
                            <input type="time" wire:model="jam_masuk" class="w-full bg-slate-50 border-transparent rounded-xl text-sm font-bold focus:bg-white focus:ring-indigo-500">
                        </div>
                        <div>
                            <label class="block text-[10px] font-black text-slate-500 uppercase tracking-widest mb-2">Jam Keluar *</label>
                            <input type="time" wire:model="jam_keluar" class="w-full bg-slate-50 border-transparent rounded-xl text-sm font-bold focus:bg-white focus:ring-indigo-500">
                        </div>
                    </div>

                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="block text-[10px] font-black text-slate-500 uppercase tracking-widest mb-2">Toleransi (menit)</label>
                            <input type="number" wire:model="toleransi_terlambat" min="0" max="120" class="w-full bg-slate-50 border-transparent rounded-xl text-sm font-bold focus:bg-white focus:ring-indigo-500">
                            <p class="text-[9px] text-slate-400 font-bold mt-1">Maksimal terlambat tanpa potongan</p>
                        </div>
                        <div>
                            <label class="block text-[10px] font-black text-slate-500 uppercase tracking-widest mb-2">Warna Tag</label>
                            <div class="flex items-center gap-2 bg-slate-50 rounded-xl px-3 py-2">
                                <input type="color" wire:model="warna" class="h-7 w-14 rounded cursor-pointer border-0">
                                <span class="text-xs font-bold text-slate-600">{{ $warna }}</span>
                            </div>
                        </div>
                    </div>

                    <div>
                        <label class="block text-[10px] font-black text-slate-500 uppercase tracking-widest mb-2">Deskripsi</label>
                        <textarea wire:model="deskripsi" rows="2" placeholder="Catatan tambahan tentang shift ini..." class="w-full bg-slate-50 border-transparent rounded-xl text-sm font-medium focus:bg-white focus:ring-indigo-500"></textarea>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                        <label class="flex items-center gap-3 p-3 rounded-xl bg-purple-50 border border-purple-100 cursor-pointer">
                            <input type="checkbox" wire:model="lintas_hari" class="rounded text-purple-600 focus:ring-purple-500">
                            <div>
                                <p class="text-xs font-black text-purple-800">Shift Lintas Hari</p>
                                <p class="text-[9px] font-bold text-purple-600">Untuk shift malam (mis: 22:00-06:00)</p>
                            </div>
                        </label>
                        <label class="flex items-center gap-3 p-3 rounded-xl bg-emerald-50 border border-emerald-100 cursor-pointer">
                            <input type="checkbox" wire:model="aktif" class="rounded text-emerald-600 focus:ring-emerald-500">
                            <div>
                                <p class="text-xs font-black text-emerald-800">Aktifkan Shift</p>
                                <p class="text-[9px] font-bold text-emerald-600">Bisa langsung digunakan</p>
                            </div>
                        </label>
                    </div>
                </div>

                <!-- Footer -->
                <div class="bg-white border-t border-slate-100 px-6 py-4 flex flex-col sm:flex-row sm:justify-end gap-2 flex-shrink-0">
                    <button wire:click="closeModal" class="px-6 py-2.5 bg-slate-100 hover:bg-slate-200 text-slate-700 rounded-xl font-bold text-sm transition-all">Batal</button>
                    <button wire:click="save" class="px-6 py-2.5 bg-indigo-600 hover:bg-indigo-700 text-white rounded-xl font-bold text-sm transition-all shadow-md shadow-indigo-600/20">
                        💾 {{ $editMode ? 'Update' : 'Simpan' }}
                    </button>
                </div>
            </div>
        </div>
    </div>
    </template>
    @endif
</div>
