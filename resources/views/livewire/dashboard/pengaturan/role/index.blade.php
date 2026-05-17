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
                <span class="text-slate-600 font-bold text-xs uppercase tracking-wider">Pengaturan Sistem</span>
            </div>
            <h2 class="text-3xl font-black text-slate-800 tracking-tight">Manajemen Role</h2>
            <p class="text-slate-500 text-sm font-medium mt-1">Kelola peran pengguna dan konfigurasi hak akses masing-masing peran.</p>
        </div>
        <div class="flex items-center gap-3">
            <button wire:click="openModal('create')" class="group px-6 py-3 bg-indigo-600 text-white font-black rounded-2xl shadow-lg shadow-indigo-100 hover:bg-indigo-700 transition-all flex items-center gap-3 text-xs uppercase tracking-widest">
                <div class="w-8 h-8 rounded-lg bg-white/20 flex items-center justify-center transition-colors">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><line x1="12" y1="5" x2="12" y2="19"></line><line x1="5" y1="12" x2="19" y2="12"></line></svg>
                </div>
                <span>Tambah Role</span>
            </button>
        </div>
    </div>

    <!-- Stats Overview -->
    <div class="grid grid-cols-1 sm:grid-cols-2 gap-6 mb-10">
        <div class="bg-white p-6 rounded-[2rem] border border-slate-100 shadow-sm flex items-center gap-5">
            <div class="w-14 h-14 rounded-2xl bg-indigo-50 text-indigo-600 flex items-center justify-center">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-7 h-7" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"></path><circle cx="9" cy="7" r="4"></circle><path d="M23 21v-2a4 4 0 0 0-3-3.87"></path><path d="M16 3.13a4 4 0 0 1 0 7.75"></path></svg>
            </div>
            <div>
                <p class="text-[10px] font-black text-slate-400 uppercase tracking-widest mb-1">Total Role</p>
                <h4 class="text-2xl font-black text-slate-800 tracking-tighter">{{ number_format($stats['total']) }}</h4>
            </div>
        </div>
    </div>

    <!-- Filters & Search -->
    <div class="bg-white p-4 rounded-[2.5rem] border border-slate-100 shadow-sm mb-6">
        <div class="relative group">
            <div class="absolute inset-y-0 left-0 pl-5 flex items-center pointer-events-none text-slate-400 group-focus-within:text-indigo-600 transition-colors">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><circle cx="11" cy="11" r="8"></circle><line x1="21" y1="21" x2="16.65" y2="16.65"></line></svg>
            </div>
            <input wire:model.live.debounce.300ms="search" type="text" placeholder="Cari nama role..." class="w-full pl-12 pr-6 py-4 rounded-2xl bg-slate-50 border-transparent focus:bg-white focus:border-indigo-500 focus:ring-4 focus:ring-indigo-500/5 font-bold text-slate-600 text-sm outline-none transition-all">
        </div>
    </div>

    <!-- Data Table -->
    <div class="bg-white rounded-[2.5rem] shadow-sm border border-slate-100 overflow-hidden">
        <div class="overflow-x-auto custom-scrollbar">
            <table class="w-full text-left border-collapse min-w-[800px]">
                <thead>
                    <tr class="text-[10px] font-black uppercase tracking-widest text-slate-400 border-b border-slate-50">
                        <th class="px-10 py-6 w-1/4">Nama Role</th>
                        <th class="px-6 py-6 text-center w-1/6">Guard</th>
                        <th class="px-6 py-6 w-2/4">Hak Akses (Permissions)</th>
                        <th class="px-10 py-6 text-right w-1/6">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-50">
                    @forelse($roles as $role)
                        <tr class="hover:bg-slate-50/80 transition-all duration-300 group">
                            <!-- Nama -->
                            <td class="px-10 py-6 align-top">
                                <span class="font-black text-sm text-slate-800 uppercase tracking-wide">
                                    {{ $role->name }}
                                </span>
                            </td>

                            <!-- Guard -->
                            <td class="px-6 py-6 text-center align-top">
                                <span class="text-xs font-bold text-slate-500">{{ $role->guard_name }}</span>
                            </td>
                            
                            <!-- Permissions -->
                            <td class="px-6 py-6 align-top">
                                <div class="flex flex-wrap gap-2">
                                    @forelse($role->permissions->take(8) as $perm)
                                        <span class="px-2 py-1 bg-indigo-50 text-indigo-600 text-[9px] font-black uppercase rounded-lg border border-indigo-100 tracking-wider">
                                            {{ $perm->name }}
                                        </span>
                                    @empty
                                        <span class="text-xs text-slate-400 italic">Tidak ada hak akses</span>
                                    @endforelse
                                    
                                    @if($role->permissions->count() > 8)
                                        <span class="px-2 py-1 bg-slate-100 text-slate-600 text-[9px] font-black uppercase rounded-lg border border-slate-200 tracking-wider">
                                            +{{ $role->permissions->count() - 8 }} lainnya
                                        </span>
                                    @endif
                                </div>
                            </td>

                            <!-- Aksi -->
                            <td class="px-10 py-6 text-right align-top">
                                <div class="flex justify-end gap-2">
                                    <button wire:click="edit('{{ $role->id }}')" class="p-2 text-indigo-600 hover:bg-indigo-50 rounded-xl transition-colors" title="Edit">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"></path><path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"></path></svg>
                                    </button>
                                    @if(!in_array($role->name, ['admin', 'dosen', 'pegawai']))
                                        <button wire:click="delete('{{ $role->id }}')" wire:confirm="Apakah Anda yakin ingin menghapus role ini?" class="p-2 text-red-600 hover:bg-red-50 rounded-xl transition-colors" title="Hapus">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="3 6 5 6 21 6"></polyline><path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"></path><line x1="10" y1="11" x2="10" y2="17"></line><line x1="14" y1="11" x2="14" y2="17"></line></svg>
                                        </button>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="px-10 py-20 text-center">
                                <div class="max-w-xs mx-auto">
                                    <div class="w-20 h-20 bg-slate-50 rounded-3xl flex items-center justify-center mx-auto mb-6">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="w-10 h-10 text-slate-200" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"></path><circle cx="9" cy="7" r="4"></circle><path d="M23 21v-2a4 4 0 0 0-3-3.87"></path><path d="M16 3.13a4 4 0 0 1 0 7.75"></path></svg>
                                    </div>
                                    <h5 class="text-slate-800 font-black text-lg mb-2">Data Kosong</h5>
                                    <p class="text-slate-400 text-sm font-medium">Belum ada data role atau tidak ditemukan hasil pencarian.</p>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        
        @if($roles->hasPages())
            <div class="px-10 py-8 bg-slate-50/50 border-t border-slate-100">
                {{ $roles->links() }}
            </div>
        @endif
    </div>

    <!-- Modal Form -->
    <div x-data="{ show: @entangle('isModalOpen') }" x-show="show" class="fixed inset-0 z-[999] flex items-center justify-center p-4 md:p-6 bg-slate-950/70 backdrop-blur-md" style="display: none;">
        <div class="bg-white rounded-[3rem] shadow-2xl w-full max-w-2xl max-h-[90vh] flex flex-col overflow-hidden border border-white/20" @click.away="show = false">
            <div class="p-8 md:p-10 border-b border-slate-100 flex justify-between items-center bg-white flex-shrink-0">
                <h3 class="font-black text-slate-800 text-2xl tracking-tight">{{ $modalMode === 'create' ? 'Tambah Role' : 'Edit Role' }}</h3>
                <button wire:click="closeModal" class="p-2 text-slate-400 hover:bg-slate-100 rounded-xl transition-colors">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><line x1="18" y1="6" x2="6" y2="18"></line><line x1="6" y1="6" x2="18" y2="18"></line></svg>
                </button>
            </div>

            <form wire:submit.prevent="save" class="flex flex-col flex-1 overflow-hidden">
                <div class="p-8 md:p-10 overflow-y-auto custom-scrollbar flex-1 space-y-8">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label class="block text-[10px] font-black text-slate-400 uppercase tracking-widest mb-2">Nama Role</label>
                            <input wire:model="name" type="text" class="w-full px-5 py-4 rounded-2xl bg-slate-50 border-transparent focus:bg-white focus:border-indigo-500 focus:ring-4 focus:ring-indigo-500/5 font-bold text-slate-600 text-sm outline-none transition-all" placeholder="Contoh: editor, manager" required>
                            @error('name') <span class="text-xs font-bold text-red-500 mt-1 block">{{ $message }}</span> @enderror
                        </div>

                        <div>
                            <label class="block text-[10px] font-black text-slate-400 uppercase tracking-widest mb-2">Guard Name</label>
                            <input wire:model="guard_name" type="text" class="w-full px-5 py-4 rounded-2xl bg-slate-50 border-transparent focus:bg-white focus:border-indigo-500 focus:ring-4 focus:ring-indigo-500/5 font-bold text-slate-600 text-sm outline-none transition-all" placeholder="web" required>
                            @error('guard_name') <span class="text-xs font-bold text-red-500 mt-1 block">{{ $message }}</span> @enderror
                        </div>
                    </div>

                    <div>
                        <div class="flex items-center justify-between mb-4">
                            <label class="block text-[10px] font-black text-slate-400 uppercase tracking-widest">Hak Akses (Permissions)</label>
                        </div>
                        
                        <div class="bg-slate-50 rounded-3xl border border-slate-100 p-6">
                            @if($permissionsList->isEmpty())
                                <p class="text-sm text-slate-500 italic text-center py-4">Belum ada permission terdaftar. Silakan tambah di menu Hak Akses.</p>
                            @else
                                <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-3 max-h-60 overflow-y-auto custom-scrollbar pr-2">
                                    @foreach($permissionsList as $perm)
                                        <label class="relative flex items-center p-3 rounded-2xl border cursor-pointer hover:bg-white transition-all {{ in_array($perm->name, $selectedPermissions) ? 'border-indigo-200 bg-white shadow-sm' : 'border-slate-200 bg-transparent' }}">
                                            <input type="checkbox" wire:model="selectedPermissions" value="{{ $perm->name }}" class="w-4 h-4 text-indigo-600 bg-slate-100 border-slate-300 rounded focus:ring-indigo-500 focus:ring-2">
                                            <span class="ml-3 text-xs font-bold {{ in_array($perm->name, $selectedPermissions) ? 'text-indigo-700' : 'text-slate-600' }} tracking-wide">{{ $perm->name }}</span>
                                        </label>
                                    @endforeach
                                </div>
                            @endif
                        </div>
                        @error('selectedPermissions') <span class="text-xs font-bold text-red-500 mt-1 block">{{ $message }}</span> @enderror
                    </div>
                </div>

                <div class="p-8 md:p-10 border-t border-slate-100 flex gap-4 bg-white flex-shrink-0">
                    <button type="button" wire:click="closeModal" class="flex-1 py-4 px-6 rounded-2xl font-bold text-slate-500 hover:bg-slate-50 transition border border-slate-200 text-sm">
                        Batal
                    </button>
                    <button type="submit" class="flex-1 py-4 px-6 bg-indigo-600 text-white font-black rounded-2xl shadow-xl shadow-indigo-100 hover:bg-indigo-700 transition-all text-sm">
                        Simpan Role
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
