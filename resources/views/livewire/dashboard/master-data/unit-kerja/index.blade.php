<div class="animate-fade-in-up pb-20">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        document.addEventListener('livewire:initialized', () => {
             @this.on('alert', (event) => {
                 Swal.fire({
                     icon: event[0].type,
                     title: event[0].type === 'success' ? 'Berhasil!' : 'Info',
                     text: event[0].message,
                     confirmButtonColor: '#4f46e5'
                 });
             });
        });
    </script>

    <!-- Header & Action -->
    <div class="mb-10 flex flex-col lg:flex-row lg:items-end justify-between gap-6">
        <div>
            <div class="flex items-center gap-2 text-slate-400 mb-3">
                <a href="{{ route('dashboard') }}" class="hover:text-indigo-600 transition text-xs font-bold uppercase tracking-wider">Dashboard</a>
                <svg xmlns="http://www.w3.org/2000/svg" class="w-3 h-3 opacity-50" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3"><polyline points="9 18 15 12 9 6"></polyline></svg>
                <span class="text-slate-600 font-bold text-xs uppercase tracking-wider">Master Data</span>
            </div>
            <h2 class="text-3xl font-black text-slate-800 tracking-tight">Unit Kerja</h2>
            <p class="text-slate-500 text-sm font-medium mt-1">Kelola struktur organisasi dan hirarki unit kerja universitas.</p>
        </div>
        <div class="flex items-center gap-3">
            <button wire:click="openModal('create')" class="group px-6 py-3 bg-indigo-600 text-white font-black rounded-2xl shadow-lg shadow-indigo-100 hover:bg-indigo-700 transition-all flex items-center gap-3 text-xs uppercase tracking-widest">
                <div class="w-8 h-8 rounded-lg bg-white/20 flex items-center justify-center transition-colors">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><line x1="12" y1="5" x2="12" y2="19"></line><line x1="5" y1="12" x2="19" y2="12"></line></svg>
                </div>
                <span>Tambah Unit</span>
            </button>
        </div>
    </div>

    <!-- Stats Overview -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6 mb-10">
        <div class="bg-white p-6 rounded-[2rem] border border-slate-100 shadow-sm flex items-center gap-5">
            <div class="w-14 h-14 rounded-2xl bg-indigo-50 text-indigo-600 flex items-center justify-center">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-7 h-7" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path></svg>
            </div>
            <div>
                <p class="text-[10px] font-black text-slate-400 uppercase tracking-widest mb-1">Total Unit</p>
                <h4 class="text-2xl font-black text-slate-800 tracking-tighter">{{ number_format($stats['total']) }}</h4>
            </div>
        </div>
        <div class="bg-white p-6 rounded-[2rem] border border-slate-100 shadow-sm flex items-center gap-5">
            <div class="w-14 h-14 rounded-2xl bg-emerald-50 text-emerald-600 flex items-center justify-center">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-7 h-7" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"></path><polyline points="22 4 12 14.01 9 11.01"></polyline></svg>
            </div>
            <div>
                <p class="text-[10px] font-black text-slate-400 uppercase tracking-widest mb-1">Unit Aktif</p>
                <h4 class="text-2xl font-black text-slate-800 tracking-tighter">{{ number_format($stats['aktif']) }}</h4>
            </div>
        </div>
        <div class="bg-white p-6 rounded-[2rem] border border-slate-100 shadow-sm flex items-center gap-5">
            <div class="w-14 h-14 rounded-2xl bg-purple-50 text-purple-600 flex items-center justify-center">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-7 h-7" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path></svg>
            </div>
            <div>
                <p class="text-[10px] font-black text-slate-400 uppercase tracking-widest mb-1">Fakultas</p>
                <h4 class="text-2xl font-black text-slate-800 tracking-tighter">{{ number_format($stats['fakultas']) }}</h4>
            </div>
        </div>
        <div class="bg-white p-6 rounded-[2rem] border border-slate-100 shadow-sm flex items-center gap-5">
            <div class="w-14 h-14 rounded-2xl bg-orange-50 text-orange-600 flex items-center justify-center">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-7 h-7" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"></path><polyline points="9 22 9 12 15 12 15 22"></polyline></svg>
            </div>
            <div>
                <p class="text-[10px] font-black text-slate-400 uppercase tracking-widest mb-1">Rektorat</p>
                <h4 class="text-2xl font-black text-slate-800 tracking-tighter">{{ number_format($stats['rektorat']) }}</h4>
            </div>
        </div>
    </div>

    <!-- Filters & View Toggle -->
    <div class="bg-white p-4 rounded-[2.5rem] border border-slate-100 shadow-sm mb-6 flex flex-col md:flex-row gap-4">
        <div class="flex-1 relative group">
            <div class="absolute inset-y-0 left-0 pl-5 flex items-center pointer-events-none text-slate-400 group-focus-within:text-indigo-600 transition-colors">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><circle cx="11" cy="11" r="8"></circle><line x1="21" y1="21" x2="16.65" y2="16.65"></line></svg>
            </div>
            <input wire:model.live.debounce.300ms="search" type="text" placeholder="Cari nama atau kode unit..." class="w-full pl-12 pr-6 py-4 rounded-2xl bg-slate-50 border-transparent focus:bg-white focus:border-indigo-500 focus:ring-4 focus:ring-indigo-500/5 font-bold text-slate-600 text-sm outline-none transition-all">
        </div>
        <div class="md:w-48">
            <select wire:model.live="jenis_filter" class="w-full px-6 py-4 rounded-2xl bg-slate-50 border-transparent focus:bg-white focus:border-indigo-500 focus:ring-4 focus:ring-indigo-500/5 font-bold text-slate-600 text-sm outline-none cursor-pointer appearance-none transition-all">
                <option value="">Semua Jenis</option>
                @foreach($jenisList as $jenis)
                    <option value="{{ $jenis }}">{{ ucfirst($jenis) }}</option>
                @endforeach
            </select>
        </div>
        <div class="md:w-48">
            <select wire:model.live="parent_filter" class="w-full px-6 py-4 rounded-2xl bg-slate-50 border-transparent focus:bg-white focus:border-indigo-500 focus:ring-4 focus:ring-indigo-500/5 font-bold text-slate-600 text-sm outline-none cursor-pointer appearance-none transition-all">
                <option value="">Semua Parent</option>
                @foreach($parentList as $parent)
                    <option value="{{ $parent->id }}">{{ $parent->nama }}</option>
                @endforeach
            </select>
        </div>
        <div>
            <button wire:click="toggleViewMode" class="w-full md:w-auto px-6 py-4 bg-slate-100 hover:bg-indigo-50 text-slate-700 hover:text-indigo-600 font-bold rounded-2xl transition-all flex items-center justify-center gap-2">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    @if($viewMode === 'list')
                        <path d="M3 3h7v7H3zM14 3h7v7h-7zM14 14h7v7h-7zM3 14h7v7H3z"></path>
                    @else
                        <line x1="8" y1="6" x2="21" y2="6"></line><line x1="8" y1="12" x2="21" y2="12"></line><line x1="8" y1="18" x2="21" y2="18"></line><line x1="3" y1="6" x2="3.01" y2="6"></line><line x1="3" y1="12" x2="3.01" y2="12"></line><line x1="3" y1="18" x2="3.01" y2="18"></line>
                    @endif
                </svg>
                <span class="text-xs uppercase tracking-wider">{{ $viewMode === 'list' ? 'Tree' : 'List' }}</span>
            </button>
        </div>
    </div>

    {{-- Content --}}
    @if($viewMode === 'list')
        <!-- List View - Data Table -->
        <div class="bg-white rounded-[2.5rem] shadow-sm border border-slate-100 overflow-hidden">
            <div class="overflow-x-auto custom-scrollbar">
                <table class="w-full text-left border-collapse min-w-[900px]">
                    <thead>
                        <tr class="text-[10px] font-black uppercase tracking-widest text-slate-400 border-b border-slate-50">
                            <th class="px-10 py-6">Kode</th>
                            <th class="px-6 py-6">Nama Unit</th>
                            <th class="px-6 py-6 text-center">Jenis</th>
                            <th class="px-6 py-6">Parent</th>
                            <th class="px-6 py-6">Kepala Unit</th>
                            <th class="px-6 py-6 text-center">Status</th>
                            <th class="px-10 py-6 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-50">
                        @forelse($unitKerjaList as $unit)
                            <tr class="hover:bg-slate-50/80 transition-all duration-300 group">
                                <!-- Kode -->
                                <td class="px-10 py-6">
                                    <span class="font-mono text-xs font-black text-indigo-600 bg-indigo-50 px-3 py-1.5 rounded-lg border border-indigo-100">
                                        {{ $unit->kode }}
                                    </span>
                                </td>

                                <!-- Nama -->
                                <td class="px-6 py-6">
                                    <p class="text-sm font-black text-slate-800 tracking-tight">{{ $unit->nama }}</p>
                                    @if($unit->parent)
                                        <p class="text-[10px] font-bold text-slate-400 mt-1">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="w-3 h-3 inline-block mr-1" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="9 18 15 12 9 6"></polyline></svg>
                                            {{ $unit->parent->nama }}
                                        </p>
                                    @endif
                                </td>

                                <!-- Jenis -->
                                <td class="px-6 py-6 text-center">
                                    @php
                                        $jenisColor = match($unit->jenis) {
                                            'rektorat' => 'text-red-600 bg-red-50 border-red-100',
                                            'fakultas' => 'text-blue-600 bg-blue-50 border-blue-100',
                                            'jurusan' => 'text-emerald-600 bg-emerald-50 border-emerald-100',
                                            'prodi' => 'text-purple-600 bg-purple-50 border-purple-100',
                                            'biro' => 'text-amber-600 bg-amber-50 border-amber-100',
                                            'lembaga' => 'text-cyan-600 bg-cyan-50 border-cyan-100',
                                            'upt' => 'text-pink-600 bg-pink-50 border-pink-100',
                                            default => 'text-slate-600 bg-slate-50 border-slate-100'
                                        };
                                    @endphp
                                    <span class="text-[10px] font-black uppercase tracking-widest px-3 py-1.5 rounded-lg border {{ $jenisColor }}">
                                        {{ ucfirst($unit->jenis) }}
                                    </span>
                                </td>

                                <!-- Parent -->
                                <td class="px-6 py-6">
                                    <span class="text-xs font-bold text-slate-500">{{ $unit->parent ? $unit->parent->nama : '-' }}</span>
                                </td>

                                <!-- Kepala Unit -->
                                <td class="px-6 py-6">
                                    <span class="text-xs font-bold text-slate-500">{{ $unit->kepalaUnit ? $unit->kepalaUnit->nama_lengkap : '-' }}</span>
                                </td>

                                <!-- Status -->
                                <td class="px-6 py-6 text-center">
                                    <button wire:click="toggleAktif('{{ $unit->id }}')" class="relative inline-flex items-center justify-center w-12 h-6 transition-colors duration-300 ease-in-out rounded-full focus:outline-none {{ $unit->aktif ? 'bg-emerald-500' : 'bg-slate-200' }}">
                                        <span class="absolute left-1 w-4 h-4 transition-transform duration-300 ease-in-out bg-white rounded-full {{ $unit->aktif ? 'translate-x-6' : 'translate-x-0' }}"></span>
                                    </button>
                                </td>

                                <!-- Aksi -->
                                <td class="px-10 py-6 text-right">
                                    <div class="flex justify-end gap-2">
                                        <button wire:click="edit('{{ $unit->id }}')" class="p-2 text-indigo-600 hover:bg-indigo-50 rounded-xl transition-colors" title="Edit">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"></path><path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"></path></svg>
                                        </button>
                                        <button wire:click="delete('{{ $unit->id }}')" wire:confirm="Apakah Anda yakin ingin menghapus unit kerja ini?" class="p-2 text-red-600 hover:bg-red-50 rounded-xl transition-colors" title="Hapus">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="3 6 5 6 21 6"></polyline><path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"></path><line x1="10" y1="11" x2="10" y2="17"></line><line x1="14" y1="11" x2="14" y2="17"></line></svg>
                                        </button>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="px-10 py-20 text-center">
                                    <div class="max-w-xs mx-auto">
                                        <div class="w-20 h-20 bg-slate-50 rounded-3xl flex items-center justify-center mx-auto mb-6">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="w-10 h-10 text-slate-200" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path></svg>
                                        </div>
                                        <h5 class="text-slate-800 font-black text-lg mb-2">Data Kosong</h5>
                                        <p class="text-slate-400 text-sm font-medium">Belum ada data unit kerja atau tidak ditemukan hasil pencarian.</p>
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            
            @if($unitKerjaList->hasPages())
                <div class="px-10 py-8 bg-slate-50/50 border-t border-slate-100">
                    {{ $unitKerjaList->links() }}
                </div>
            @endif
        </div>
    @else
        <!-- Tree View -->
        <div class="bg-white rounded-[2.5rem] shadow-sm border border-slate-100 p-8">
            <div class="space-y-2">
                @foreach($unitKerjaList as $unit)
                    @include('livewire.dashboard.master-data.unit-kerja.tree-item', ['unit' => $unit, 'level' => 0])
                @endforeach
            </div>
        </div>
    @endif

    <!-- Modal Form -->
    <div x-data="{ show: @entangle('isModalOpen') }" x-show="show" class="fixed inset-0 z-[999] flex items-center justify-center p-6 bg-slate-950/70 backdrop-blur-md" style="display: none;">
        <div class="bg-white rounded-[3rem] shadow-2xl w-full max-w-2xl overflow-hidden border border-white/20" @click.away="show = false">
            <div class="p-8 md:p-10">
                <div class="flex justify-between items-center mb-8">
                    <h3 class="font-black text-slate-800 text-2xl tracking-tight">{{ $modalMode === 'create' ? 'Tambah Unit Kerja' : 'Edit Unit Kerja' }}</h3>
                    <button wire:click="closeModal" class="p-2 text-slate-400 hover:bg-slate-100 rounded-xl transition-colors">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><line x1="18" y1="6" x2="6" y2="18"></line><line x1="6" y1="6" x2="18" y2="18"></line></svg>
                    </button>
                </div>

                <form wire:submit.prevent="save" class="space-y-6">
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="block text-[10px] font-black text-slate-400 uppercase tracking-widest mb-2">Kode Unit</label>
                            <input wire:model="kode" type="text" class="w-full px-5 py-4 rounded-2xl bg-slate-50 border-transparent focus:bg-white focus:border-indigo-500 focus:ring-4 focus:ring-indigo-500/5 font-bold text-slate-600 text-sm outline-none transition-all" placeholder="Contoh: FK-01" required>
                            @error('kode') <span class="text-xs font-bold text-red-500 mt-1 block">{{ $message }}</span> @enderror
                        </div>
                        <div>
                            <label class="block text-[10px] font-black text-slate-400 uppercase tracking-widest mb-2">Jenis Unit</label>
                            <select wire:model="jenis" class="w-full px-5 py-4 rounded-2xl bg-slate-50 border-transparent focus:bg-white focus:border-indigo-500 focus:ring-4 focus:ring-indigo-500/5 font-bold text-slate-600 text-sm outline-none cursor-pointer appearance-none transition-all" required>
                                @foreach($jenisList as $j)
                                    <option value="{{ $j }}">{{ ucfirst($j) }}</option>
                                @endforeach
                            </select>
                            @error('jenis') <span class="text-xs font-bold text-red-500 mt-1 block">{{ $message }}</span> @enderror
                        </div>
                    </div>

                    <div>
                        <label class="block text-[10px] font-black text-slate-400 uppercase tracking-widest mb-2">Nama Unit</label>
                        <input wire:model="nama" type="text" class="w-full px-5 py-4 rounded-2xl bg-slate-50 border-transparent focus:bg-white focus:border-indigo-500 focus:ring-4 focus:ring-indigo-500/5 font-bold text-slate-600 text-sm outline-none transition-all" placeholder="Contoh: Fakultas Teknik" required>
                        @error('nama') <span class="text-xs font-bold text-red-500 mt-1 block">{{ $message }}</span> @enderror
                    </div>

                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="block text-[10px] font-black text-slate-400 uppercase tracking-widest mb-2">Parent Unit</label>
                            <select wire:model="parent_id" class="w-full px-5 py-4 rounded-2xl bg-slate-50 border-transparent focus:bg-white focus:border-indigo-500 focus:ring-4 focus:ring-indigo-500/5 font-bold text-slate-600 text-sm outline-none cursor-pointer appearance-none transition-all">
                                <option value="">-- Tidak Ada Parent --</option>
                                @foreach($parentList as $parent)
                                    @if($modalMode === 'edit' && $parent->id !== $unit_kerja_id)
                                        <option value="{{ $parent->id }}">{{ $parent->nama }}</option>
                                    @elseif($modalMode === 'create')
                                        <option value="{{ $parent->id }}">{{ $parent->nama }}</option>
                                    @endif
                                @endforeach
                            </select>
                            @error('parent_id') <span class="text-xs font-bold text-red-500 mt-1 block">{{ $message }}</span> @enderror
                        </div>
                        <div>
                            <label class="block text-[10px] font-black text-slate-400 uppercase tracking-widest mb-2">Kepala Unit</label>
                            <select wire:model="kepala_unit_id" class="w-full px-5 py-4 rounded-2xl bg-slate-50 border-transparent focus:bg-white focus:border-indigo-500 focus:ring-4 focus:ring-indigo-500/5 font-bold text-slate-600 text-sm outline-none cursor-pointer appearance-none transition-all">
                                <option value="">-- Pilih Kepala --</option>
                                @foreach($kepalaUnitList as $kepala)
                                    <option value="{{ $kepala->id }}">{{ $kepala->nama_lengkap }}</option>
                                @endforeach
                            </select>
                            @error('kepala_unit_id') <span class="text-xs font-bold text-red-500 mt-1 block">{{ $message }}</span> @enderror
                        </div>
                    </div>

                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="block text-[10px] font-black text-slate-400 uppercase tracking-widest mb-2">Telepon</label>
                            <input wire:model="telepon" type="text" class="w-full px-5 py-4 rounded-2xl bg-slate-50 border-transparent focus:bg-white focus:border-indigo-500 focus:ring-4 focus:ring-indigo-500/5 font-bold text-slate-600 text-sm outline-none transition-all" placeholder="08xxxxxxxxxx">
                            @error('telepon') <span class="text-xs font-bold text-red-500 mt-1 block">{{ $message }}</span> @enderror
                        </div>
                        <div>
                            <label class="block text-[10px] font-black text-slate-400 uppercase tracking-widest mb-2">Email</label>
                            <input wire:model="email" type="email" class="w-full px-5 py-4 rounded-2xl bg-slate-50 border-transparent focus:bg-white focus:border-indigo-500 focus:ring-4 focus:ring-indigo-500/5 font-bold text-slate-600 text-sm outline-none transition-all" placeholder="unit@universitas.ac.id">
                            @error('email') <span class="text-xs font-bold text-red-500 mt-1 block">{{ $message }}</span> @enderror
                        </div>
                    </div>

                    <div>
                        <label class="block text-[10px] font-black text-slate-400 uppercase tracking-widest mb-2">Alamat</label>
                        <textarea wire:model="alamat" class="w-full px-5 py-4 rounded-2xl bg-slate-50 border-transparent focus:bg-white focus:border-indigo-500 focus:ring-4 focus:ring-indigo-500/5 font-bold text-slate-600 text-sm outline-none transition-all resize-none" rows="2" placeholder="Alamat lengkap unit kerja..."></textarea>
                        @error('alamat') <span class="text-xs font-bold text-red-500 mt-1 block">{{ $message }}</span> @enderror
                    </div>

                    <div class="flex items-center gap-3 mt-4">
                        <label class="relative inline-flex items-center cursor-pointer">
                            <input type="checkbox" wire:model="aktif" class="sr-only peer">
                            <div class="w-11 h-6 bg-slate-200 peer-focus:outline-none rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-slate-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-emerald-500"></div>
                        </label>
                        <span class="text-sm font-bold text-slate-700">Status Aktif</span>
                    </div>

                    <div class="pt-6 mt-6 border-t border-slate-100 flex gap-4">
                        <button type="button" wire:click="closeModal" class="flex-1 py-4 px-6 rounded-2xl font-bold text-slate-500 hover:bg-slate-50 transition border border-slate-200 text-sm">
                            Batal
                        </button>
                        <button type="submit" class="flex-1 py-4 px-6 bg-indigo-600 text-white font-black rounded-2xl shadow-xl shadow-indigo-100 hover:bg-indigo-700 transition-all text-sm">
                            Simpan Data
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
