<div class="p-6 animate-fade-in-up">
    <!-- Header -->
    <div class="mb-6 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h1 class="text-2xl sm:text-3xl font-black text-slate-800 uppercase tracking-tighter">Penugasan Shift</h1>
            <p class="text-slate-500 text-sm mt-1">Kelola penugasan jadwal kerja untuk setiap pegawai.</p>
        </div>
        <div class="flex items-center gap-2">
            <button wire:click="syncDefaultShifts" wire:loading.attr="disabled"
                class="flex items-center gap-2 px-5 py-3 bg-white border border-slate-200 hover:bg-slate-50 text-slate-700 rounded-2xl font-black uppercase tracking-widest text-xs shadow-sm transition-all">
                <svg wire:loading.remove class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/></svg>
                <svg wire:loading class="w-4 h-4 animate-spin" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/></svg>
                <span wire:loading.remove>Sync Default</span>
                <span wire:loading>Syncing...</span>
            </button>
            <button wire:click="openModal" 
                class="flex items-center gap-2 px-5 py-3 bg-indigo-600 hover:bg-indigo-700 text-white rounded-2xl font-black uppercase tracking-widest text-xs shadow-lg shadow-indigo-600/20 transition-all">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z"/></svg>
                Tugaskan Pegawai
            </button>
        </div>
    </div>

    <!-- Statistik -->
    <div class="grid grid-cols-2 lg:grid-cols-3 gap-4 mb-6">
        <div class="bg-gradient-to-br from-indigo-600 to-purple-600 p-6 rounded-3xl text-white shadow-xl shadow-indigo-600/20">
            <p class="text-indigo-200 text-[10px] font-black uppercase tracking-widest mb-2">Total Penugasan</p>
            <h4 class="text-4xl font-black tracking-tighter">{{ $assignments->total() }}</h4>
            <p class="text-indigo-200 text-[10px] font-bold mt-1">{{ $totalAktif }} aktif</p>
        </div>
        <div class="bg-white/80 backdrop-blur-md p-6 rounded-3xl border border-white/50 shadow-sm">
            <p class="text-[10px] font-black text-slate-500 uppercase tracking-widest mb-2">Pegawai Bershift</p>
            <h4 class="text-4xl font-black text-emerald-600">{{ $totalPegawai }}</h4>
            <p class="text-[10px] text-slate-400 font-bold mt-1">Pegawai unik</p>
        </div>
        <div class="bg-white/80 backdrop-blur-md p-6 rounded-3xl border border-white/50 shadow-sm col-span-2 lg:col-span-1">
            <p class="text-[10px] font-black text-slate-500 uppercase tracking-widest mb-2">Total Shift Tersedia</p>
            <h4 class="text-4xl font-black text-purple-600">{{ $shiftList->count() }}</h4>
            <p class="text-[10px] text-slate-400 font-bold mt-1">Siap ditugaskan</p>
        </div>
    </div>

    <!-- Filters -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-3 mb-6">
        <div class="relative">
            <input type="text" wire:model.live.debounce.300ms="search" placeholder="Cari nama atau NIK..." 
                class="w-full bg-white border border-slate-200 rounded-2xl px-4 py-3 pl-11 text-sm focus:ring-2 focus:ring-indigo-500 focus:border-transparent">
            <svg class="w-4 h-4 text-slate-400 absolute left-4 top-1/2 -translate-y-1/2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
        </div>
        <select wire:model.live="filterUnit" class="bg-white border border-slate-200 rounded-2xl px-4 py-3 text-sm font-bold focus:ring-2 focus:ring-indigo-500">
            <option value="">Semua Unit Kerja</option>
            @foreach($unitList as $u)
                <option value="{{ $u->id }}">{{ $u->nama }}</option>
            @endforeach
        </select>
        <select wire:model.live="filterShift" class="bg-white border border-slate-200 rounded-2xl px-4 py-3 text-sm font-bold focus:ring-2 focus:ring-indigo-500">
            <option value="">Semua Shift</option>
            @foreach($shiftList as $s)
                <option value="{{ $s->id }}">{{ $s->nama }} ({{ $s->jam_kerja_format }})</option>
            @endforeach
        </select>
    </div>

    <!-- Table -->
    <div class="bg-white rounded-3xl border border-slate-100 overflow-hidden shadow-sm">
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead class="bg-slate-50 border-b border-slate-100">
                    <tr>
                        <th class="px-6 py-4 text-left text-[10px] font-black text-slate-500 uppercase tracking-widest">Pegawai</th>
                        <th class="px-6 py-4 text-left text-[10px] font-black text-slate-500 uppercase tracking-widest">Shift</th>
                        <th class="px-6 py-4 text-left text-[10px] font-black text-slate-500 uppercase tracking-widest">Periode</th>
                        <th class="px-6 py-4 text-left text-[10px] font-black text-slate-500 uppercase tracking-widest">Hari Kerja</th>
                        <th class="px-6 py-4 text-center text-[10px] font-black text-slate-500 uppercase tracking-widest">Status</th>
                        <th class="px-6 py-4 text-center text-[10px] font-black text-slate-500 uppercase tracking-widest">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($assignments as $a)
                        <tr class="hover:bg-slate-50/50 transition-colors">
                            <td class="px-6 py-4">
                                <div class="flex items-center gap-3">
                                    <div class="w-10 h-10 rounded-full bg-indigo-100 flex items-center justify-center text-indigo-700 font-black text-xs">
                                        {{ substr($a->userDetail->user->name ?? '?', 0, 1) }}
                                    </div>
                                    <div>
                                        <p class="font-bold text-slate-800 text-sm">{{ $a->userDetail->user->name ?? '-' }}</p>
                                        <p class="text-[10px] text-slate-400 font-bold">{{ $a->userDetail->nik ?? '-' }}</p>
                                    </div>
                                </div>
                            </td>
                            <td class="px-6 py-4">
                                <div class="flex items-center gap-2">
                                    <span class="w-2 h-8 rounded-full" style="background-color: {{ $a->shift->warna ?? '#6366f1' }}"></span>
                                    <div>
                                        <p class="font-bold text-slate-800 text-sm">{{ $a->shift->nama ?? '-' }}</p>
                                        <p class="text-[10px] text-slate-400 font-bold">{{ $a->shift->jam_kerja_format ?? '-' }}</p>
                                    </div>
                                </div>
                            </td>
                            <td class="px-6 py-4 text-xs text-slate-600 font-bold">
                                <p>{{ $a->tanggal_mulai?->translatedFormat('d M Y') }}</p>
                                <p class="text-slate-400">s/d {{ $a->tanggal_selesai ? $a->tanggal_selesai->translatedFormat('d M Y') : 'Selamanya' }}</p>
                            </td>
                            <td class="px-6 py-4">
                                @if(!empty($a->hari_kerja))
                                    <div class="flex flex-wrap gap-1">
                                        @foreach($a->hari_kerja as $h)
                                            <span class="px-2 py-0.5 rounded-md bg-slate-100 text-slate-700 text-[9px] font-black uppercase">{{ substr($h, 0, 3) }}</span>
                                        @endforeach
                                    </div>
                                @else
                                    <span class="text-[10px] text-slate-400 font-bold uppercase tracking-widest">Setiap Hari</span>
                                @endif
                            </td>
                            <td class="px-6 py-4 text-center">
                                <button wire:click="toggleAktif('{{ $a->id }}')" class="relative inline-flex h-6 w-11 items-center rounded-full transition-colors {{ $a->aktif ? 'bg-emerald-500' : 'bg-slate-300' }}">
                                    <span class="inline-block h-4 w-4 transform rounded-full bg-white transition {{ $a->aktif ? 'translate-x-6' : 'translate-x-1' }}"></span>
                                </button>
                            </td>
                            <td class="px-6 py-4">
                                <div class="flex items-center justify-center gap-2">
                                    <button wire:click="edit('{{ $a->id }}')" class="p-2 rounded-xl bg-slate-100 hover:bg-indigo-100 text-slate-600 hover:text-indigo-600 transition-all" title="Edit">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                                    </button>
                                    <button wire:click="delete('{{ $a->id }}')" wire:confirm="Hapus penugasan ini?" class="p-2 rounded-xl bg-rose-50 hover:bg-rose-100 text-rose-600 transition-all" title="Hapus">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                    </button>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-6 py-16 text-center">
                                <svg class="w-16 h-16 text-slate-200 mx-auto mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/></svg>
                                <p class="text-slate-400 font-bold">Belum ada penugasan shift.</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="px-6 py-4 border-t border-slate-100">{{ $assignments->links() }}</div>
    </div>

    <!-- Modal Form -->
    @if($showModal)
    <template x-teleport="body">
    <div class="fixed inset-0 z-[55] overflow-y-auto" wire:keydown.escape="closeModal">
        <div class="min-h-screen flex items-end sm:items-center justify-center sm:p-4">
            <div class="fixed inset-0 bg-black/60 backdrop-blur-sm" wire:click="closeModal"></div>
            
            <div class="relative bg-white sm:rounded-3xl shadow-2xl w-full sm:max-w-2xl h-screen sm:h-auto sm:max-h-[90vh] overflow-hidden flex flex-col">
                <div class="bg-white border-b border-slate-100 px-6 py-4 flex-shrink-0 flex items-center justify-between">
                    <div>
                        <h2 class="text-xl font-black text-slate-800">{{ $editMode ? 'Edit Penugasan' : 'Tugaskan Pegawai ke Shift' }}</h2>
                        <p class="text-[10px] font-bold text-slate-400 uppercase tracking-widest mt-0.5">Atur jadwal kerja pegawai</p>
                    </div>
                    <button wire:click="closeModal" class="p-2 rounded-lg hover:bg-slate-100">
                        <svg class="w-5 h-5 text-slate-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                    </button>
                </div>

                <div class="flex-1 overflow-y-auto p-6 space-y-5">
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-[10px] font-black text-slate-500 uppercase tracking-widest mb-2">Pegawai *</label>
                            <select wire:model="user_detail_id" class="w-full bg-slate-50 border-transparent rounded-xl text-sm font-bold focus:bg-white focus:ring-indigo-500" {{ $editMode ? 'disabled' : '' }}>
                                <option value="">-- Pilih Pegawai --</option>
                                @foreach($pegawaiList as $p)
                                    <option value="{{ $p->id }}">{{ $p->user->name ?? '-' }} ({{ $p->nik }})</option>
                                @endforeach
                            </select>
                            @error('user_detail_id') <p class="text-rose-500 text-[10px] font-bold mt-1">{{ $message }}</p> @enderror
                        </div>
                        <div>
                            <label class="block text-[10px] font-black text-slate-500 uppercase tracking-widest mb-2">Shift *</label>
                            <select wire:model="shift_id" class="w-full bg-slate-50 border-transparent rounded-xl text-sm font-bold focus:bg-white focus:ring-indigo-500">
                                <option value="">-- Pilih Shift --</option>
                                @foreach($shiftList as $s)
                                    <option value="{{ $s->id }}">{{ $s->nama }} · {{ $s->jam_kerja_format }}</option>
                                @endforeach
                            </select>
                            @error('shift_id') <p class="text-rose-500 text-[10px] font-bold mt-1">{{ $message }}</p> @enderror
                        </div>
                    </div>

                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="block text-[10px] font-black text-slate-500 uppercase tracking-widest mb-2">Tgl Mulai *</label>
                            <input type="date" wire:model="tanggal_mulai" class="w-full bg-slate-50 border-transparent rounded-xl text-sm font-bold focus:bg-white focus:ring-indigo-500">
                        </div>
                        <div>
                            <label class="block text-[10px] font-black text-slate-500 uppercase tracking-widest mb-2">Tgl Selesai (opsional)</label>
                            <input type="date" wire:model="tanggal_selesai" class="w-full bg-slate-50 border-transparent rounded-xl text-sm font-bold focus:bg-white focus:ring-indigo-500">
                            <p class="text-[9px] text-slate-400 font-bold mt-1">Kosongkan jika berlaku terus</p>
                        </div>
                    </div>

                    <div>
                        <label class="block text-[10px] font-black text-slate-500 uppercase tracking-widest mb-3">Hari Kerja</label>
                        <div class="grid grid-cols-4 sm:grid-cols-7 gap-2">
                            @foreach($hariOptions as $key => $label)
                                <label class="cursor-pointer">
                                    <input type="checkbox" value="{{ $key }}" wire:model="hari_kerja" class="peer sr-only">
                                    <div class="px-3 py-2 rounded-xl border-2 border-slate-200 text-center peer-checked:border-indigo-500 peer-checked:bg-indigo-50 peer-checked:text-indigo-700 transition-all">
                                        <p class="text-[10px] font-black uppercase tracking-tighter">{{ substr($label, 0, 3) }}</p>
                                    </div>
                                </label>
                            @endforeach
                        </div>
                        <p class="text-[9px] text-slate-400 font-bold mt-2">Kosongkan untuk berlaku setiap hari</p>
                    </div>

                    <div>
                        <label class="block text-[10px] font-black text-slate-500 uppercase tracking-widest mb-2">Catatan</label>
                        <textarea wire:model="catatan" rows="2" placeholder="Catatan tambahan..." class="w-full bg-slate-50 border-transparent rounded-xl text-sm font-medium focus:bg-white focus:ring-indigo-500"></textarea>
                    </div>

                    <label class="flex items-center gap-3 p-3 rounded-xl bg-emerald-50 border border-emerald-100 cursor-pointer">
                        <input type="checkbox" wire:model="aktif" class="rounded text-emerald-600">
                        <div>
                            <p class="text-xs font-black text-emerald-800">Aktifkan Penugasan</p>
                            <p class="text-[9px] font-bold text-emerald-600">Pegawai akan mengikuti shift ini saat presensi</p>
                        </div>
                    </label>
                </div>

                <div class="bg-white border-t border-slate-100 px-6 py-4 flex flex-col sm:flex-row sm:justify-end gap-2 flex-shrink-0">
                    <button wire:click="closeModal" class="px-6 py-2.5 bg-slate-100 hover:bg-slate-200 text-slate-700 rounded-xl font-bold text-sm">Batal</button>
                    <button wire:click="save" class="px-6 py-2.5 bg-indigo-600 hover:bg-indigo-700 text-white rounded-xl font-bold text-sm shadow-md shadow-indigo-600/20">
                        💾 {{ $editMode ? 'Update' : 'Tugaskan' }}
                    </button>
                </div>
            </div>
        </div>
    </div>
    </template>
    @endif
</div>
