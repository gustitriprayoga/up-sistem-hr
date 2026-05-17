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
            <h2 class="text-3xl font-black text-slate-800 tracking-tight">Hak Akses Pengguna</h2>
            <p class="text-slate-500 text-sm font-medium mt-1">Atur penugasan (sync) role kepada setiap pengguna di sistem.</p>
        </div>
    </div>

    <!-- Stats Overview -->
    <div class="grid grid-cols-1 sm:grid-cols-2 gap-6 mb-10">
        <div class="bg-white p-6 rounded-[2rem] border border-slate-100 shadow-sm flex items-center gap-5">
            <div class="w-14 h-14 rounded-2xl bg-indigo-50 text-indigo-600 flex items-center justify-center">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-7 h-7" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"></path><circle cx="9" cy="7" r="4"></circle><path d="M23 21v-2a4 4 0 0 0-3-3.87"></path><path d="M16 3.13a4 4 0 0 1 0 7.75"></path></svg>
            </div>
            <div>
                <p class="text-[10px] font-black text-slate-400 uppercase tracking-widest mb-1">Total Pengguna</p>
                <h4 class="text-2xl font-black text-slate-800 tracking-tighter">{{ number_format($stats['total']) }}</h4>
            </div>
        </div>
        <div class="bg-white p-6 rounded-[2rem] border border-slate-100 shadow-sm flex items-center gap-5">
            <div class="w-14 h-14 rounded-2xl bg-red-50 text-red-600 flex items-center justify-center">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-7 h-7" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16z"></path><polyline points="3.27 6.96 12 12.01 20.73 6.96"></polyline><line x1="12" y1="22.08" x2="12" y2="12"></line></svg>
            </div>
            <div>
                <p class="text-[10px] font-black text-slate-400 uppercase tracking-widest mb-1">Total Administrator</p>
                <h4 class="text-2xl font-black text-slate-800 tracking-tighter">{{ number_format($stats['admin']) }}</h4>
            </div>
        </div>
    </div>

    <!-- Filters & Search -->
    <div class="bg-white p-4 rounded-[2.5rem] border border-slate-100 shadow-sm mb-6">
        <div class="relative group">
            <div class="absolute inset-y-0 left-0 pl-5 flex items-center pointer-events-none text-slate-400 group-focus-within:text-indigo-600 transition-colors">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><circle cx="11" cy="11" r="8"></circle><line x1="21" y1="21" x2="16.65" y2="16.65"></line></svg>
            </div>
            <input wire:model.live.debounce.300ms="search" type="text" placeholder="Cari nama atau username pengguna..." class="w-full pl-12 pr-6 py-4 rounded-2xl bg-slate-50 border-transparent focus:bg-white focus:border-indigo-500 focus:ring-4 focus:ring-indigo-500/5 font-bold text-slate-600 text-sm outline-none transition-all">
        </div>
    </div>

    <!-- Data Table -->
    <div class="bg-white rounded-[2.5rem] shadow-sm border border-slate-100 overflow-hidden">
        <div class="overflow-x-auto custom-scrollbar">
            <table class="w-full text-left border-collapse min-w-[800px]">
                <thead>
                    <tr class="text-[10px] font-black uppercase tracking-widest text-slate-400 border-b border-slate-50">
                        <th class="px-10 py-6 w-1/3">Informasi Pengguna</th>
                        <th class="px-6 py-6 w-1/4">Username/ID</th>
                        <th class="px-6 py-6 w-1/3">Roles Tersinkronisasi</th>
                        <th class="px-10 py-6 text-right w-1/6">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-50">
                    @forelse($users as $user)
                        <tr class="hover:bg-slate-50/80 transition-all duration-300 group">
                            <!-- User Info -->
                            <td class="px-10 py-6">
                                <div class="flex items-center gap-4">
                                    <div class="w-10 h-10 rounded-xl bg-gradient-to-br from-indigo-500 to-purple-600 flex items-center justify-center text-white font-bold shadow-sm shrink-0">
                                        {{ substr($user->name, 0, 1) }}
                                    </div>
                                    <div class="min-w-0">
                                        <p class="text-sm font-black text-slate-800 tracking-tight truncate">{{ $user->name }}</p>
                                        <p class="text-[10px] font-bold text-slate-400 truncate">{{ $user->email }}</p>
                                    </div>
                                </div>
                            </td>

                            <!-- ID -->
                            <td class="px-6 py-6">
                                <span class="font-mono text-xs font-bold text-slate-500 bg-slate-100 px-3 py-1.5 rounded-lg border border-slate-200">
                                    {{ $user->username }}
                                </span>
                            </td>
                            
                            <!-- Roles -->
                            <td class="px-6 py-6">
                                <div class="flex flex-wrap gap-2">
                                    @forelse($user->roles as $role)
                                        @php
                                            $roleColor = match($role->name) {
                                                'admin' => 'bg-red-50 text-red-600 border-red-100',
                                                'dosen' => 'bg-purple-50 text-purple-600 border-purple-100',
                                                'pegawai' => 'bg-blue-50 text-blue-600 border-blue-100',
                                                default => 'bg-slate-50 text-slate-600 border-slate-100'
                                            };
                                        @endphp
                                        <span class="px-2 py-1 {{ $roleColor }} text-[9px] font-black uppercase rounded-lg border tracking-wider">
                                            {{ $role->name }}
                                        </span>
                                    @empty
                                        <span class="text-xs text-slate-400 italic">Tidak ada role</span>
                                    @endforelse
                                </div>
                            </td>

                            <!-- Aksi -->
                            <td class="px-10 py-6 text-right">
                                <button wire:click="edit('{{ $user->id }}')" class="inline-flex items-center gap-2 px-4 py-2 bg-white border border-slate-200 text-slate-600 hover:text-indigo-600 hover:border-indigo-600 rounded-xl transition-all shadow-sm text-[10px] font-black uppercase tracking-widest">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M12 20h9"></path><path d="M16.5 3.5a2.121 2.121 0 0 1 3 3L7 19l-4 1 1-4L16.5 3.5z"></path></svg>
                                    Atur Akses
                                </button>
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
                                    <p class="text-slate-400 text-sm font-medium">Pengguna tidak ditemukan.</p>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        
        @if($users->hasPages())
            <div class="px-10 py-8 bg-slate-50/50 border-t border-slate-100">
                {{ $users->links() }}
            </div>
        @endif
    </div>

    <!-- Modal Form -->
    <div x-data="{ show: @entangle('isModalOpen') }" x-show="show" class="fixed inset-0 z-[999] flex items-center justify-center p-4 md:p-6 bg-slate-950/70 backdrop-blur-md" style="display: none;">
        <div class="bg-white rounded-[3rem] shadow-2xl w-full max-w-xl max-h-[90vh] flex flex-col overflow-hidden border border-white/20" @click.away="show = false">
            <div class="p-8 md:p-10 border-b border-slate-100 flex justify-between items-center bg-white flex-shrink-0">
                <div>
                    <h3 class="font-black text-slate-800 text-2xl tracking-tight">Atur Hak Akses Pengguna</h3>
                    <p class="text-xs font-bold text-slate-500 mt-1 uppercase tracking-widest">{{ $name }} ({{ $username }})</p>
                </div>
                <button wire:click="closeModal" class="p-2 text-slate-400 hover:bg-slate-100 rounded-xl transition-colors">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><line x1="18" y1="6" x2="6" y2="18"></line><line x1="6" y1="6" x2="18" y2="18"></line></svg>
                </button>
            </div>

            <form wire:submit.prevent="save" class="flex flex-col flex-1 overflow-hidden">
                <div class="p-8 md:p-10 overflow-y-auto custom-scrollbar flex-1 space-y-6">
                    <div>
                        <div class="flex items-center justify-between mb-4">
                            <label class="block text-[10px] font-black text-slate-400 uppercase tracking-widest">Pilih Role yang Diberikan</label>
                        </div>
                        
                        <div class="bg-slate-50 rounded-3xl border border-slate-100 p-6">
                            @if($rolesList->isEmpty())
                                <p class="text-sm text-slate-500 italic text-center py-4">Belum ada role terdaftar di sistem.</p>
                            @else
                                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 max-h-80 overflow-y-auto custom-scrollbar pr-2">
                                    @foreach($rolesList as $role)
                                        <label class="relative flex items-center p-4 rounded-2xl border cursor-pointer hover:bg-white transition-all {{ in_array($role->name, $selectedRoles) ? 'border-indigo-400 bg-white shadow-md shadow-indigo-100/50' : 'border-slate-200 bg-transparent' }}">
                                            <input type="checkbox" wire:model="selectedRoles" value="{{ $role->name }}" class="w-5 h-5 text-indigo-600 bg-slate-100 border-slate-300 rounded focus:ring-indigo-500 focus:ring-2">
                                            <span class="ml-4 text-sm font-black {{ in_array($role->name, $selectedRoles) ? 'text-indigo-700' : 'text-slate-600' }} uppercase tracking-wide">{{ $role->name }}</span>
                                        </label>
                                    @endforeach
                                </div>
                            @endif
                        </div>
                        <p class="text-[10px] font-bold text-slate-400 mt-4 leading-relaxed bg-amber-50 p-4 rounded-2xl text-amber-700 border border-amber-100">
                            <strong class="font-black">Catatan:</strong> Sinkronisasi role akan mengganti role lama dengan yang Anda centang saat ini. Pastikan pilihan sudah benar.
                        </p>
                    </div>
                </div>

                <div class="p-8 md:p-10 border-t border-slate-100 flex gap-4 bg-white flex-shrink-0">
                    <button type="button" wire:click="closeModal" class="flex-1 py-4 px-6 rounded-2xl font-bold text-slate-500 hover:bg-slate-50 transition border border-slate-200 text-sm">
                        Batal
                    </button>
                    <button type="submit" class="flex-1 py-4 px-6 bg-indigo-600 text-white font-black rounded-2xl shadow-xl shadow-indigo-100 hover:bg-indigo-700 transition-all text-sm">
                        Simpan Hak Akses
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
