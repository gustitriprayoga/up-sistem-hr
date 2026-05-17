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
                <span class="text-slate-600 font-bold text-xs uppercase tracking-wider">Manajemen Pegawai</span>
            </div>
            <h2 class="text-3xl font-black text-slate-800 tracking-tight">Daftar Pegawai</h2>
            <p class="text-slate-500 text-sm font-medium mt-1">Kelola data dosen dan tenaga kependidikan Universitas Pahlawan.</p>
        </div>
        <div class="flex items-center gap-3">
            <button wire:click="startSync" wire:loading.attr="disabled" class="group px-6 py-3 bg-white border-2 border-slate-100 text-slate-700 font-black rounded-2xl shadow-sm hover:border-indigo-600 hover:text-indigo-600 transition-all flex items-center gap-3 text-xs uppercase tracking-widest">
                <div class="w-8 h-8 rounded-lg bg-slate-50 group-hover:bg-indigo-50 flex items-center justify-center transition-colors">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 group-hover:rotate-180 transition-transform duration-500" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M23 4v6h-6"></path><path d="M1 20v-6h6"></path><path d="M3.51 9a9 9 0 0 1 14.85-3.36L23 10M1 14l4.64 4.36A9 9 0 0 0 20.49 15"></path></svg>
                </div>
                <span>Sinkronisasi API</span>
            </button>
        </div>
    </div>

    <!-- Stats Overview -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6 mb-10">
        <div class="bg-white p-6 rounded-[2rem] border border-slate-100 shadow-sm flex items-center gap-5">
            <div class="w-14 h-14 rounded-2xl bg-indigo-50 text-indigo-600 flex items-center justify-center">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-7 h-7" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"></path><circle cx="9" cy="7" r="4"></circle><path d="M23 21v-2a4 4 0 0 0-3-3.87"></path><path d="M16 3.13a4 4 0 0 1 0 7.75"></path></svg>
            </div>
            <div>
                <p class="text-[10px] font-black text-slate-400 uppercase tracking-widest mb-1">Total Personil</p>
                <h4 class="text-2xl font-black text-slate-800 tracking-tighter">{{ number_format($stats['total']) }}</h4>
            </div>
        </div>
        <div class="bg-white p-6 rounded-[2rem] border border-slate-100 shadow-sm flex items-center gap-5">
            <div class="w-14 h-14 rounded-2xl bg-purple-50 text-purple-600 flex items-center justify-center">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-7 h-7" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M22 10v6M2 10l10-5 10 5-10 5z"></path><path d="M6 12v5c3 3 9 3 12 0v-5"></path></svg>
            </div>
            <div>
                <p class="text-[10px] font-black text-slate-400 uppercase tracking-widest mb-1">Total Dosen</p>
                <h4 class="text-2xl font-black text-slate-800 tracking-tighter">{{ number_format($stats['dosen']) }}</h4>
            </div>
        </div>
        <div class="bg-white p-6 rounded-[2rem] border border-slate-100 shadow-sm flex items-center gap-5">
            <div class="w-14 h-14 rounded-2xl bg-blue-50 text-blue-600 flex items-center justify-center">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-7 h-7" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="2" y="7" width="20" height="14" rx="2" ry="2"></rect><path d="M16 21V5a2 2 0 0 0-2-2h-4a2 2 0 0 0-2 2v16"></path></svg>
            </div>
            <div>
                <p class="text-[10px] font-black text-slate-400 uppercase tracking-widest mb-1">Total Pegawai</p>
                <h4 class="text-2xl font-black text-slate-800 tracking-tighter">{{ number_format($stats['pegawai']) }}</h4>
            </div>
        </div>
        <div class="bg-indigo-600 p-6 rounded-[2rem] shadow-lg shadow-indigo-100 flex items-center gap-5 text-white">
            <div class="w-14 h-14 rounded-2xl bg-white/20 flex items-center justify-center">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-7 h-7" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M16 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"></path><circle cx="9" cy="7" r="4"></circle><line x1="19" y1="8" x2="19" y2="14"></line><line x1="22" y1="11" x2="16" y2="11"></line></svg>
            </div>
            <div>
                <p class="text-[10px] font-black text-white/70 uppercase tracking-widest mb-1">Data Baru (Bln Ini)</p>
                <h4 class="text-2xl font-black tracking-tighter">0</h4>
            </div>
        </div>
    </div>

    <!-- Filters & Search -->
    <div class="bg-white p-4 rounded-[2.5rem] border border-slate-100 shadow-sm mb-6 flex flex-col md:flex-row gap-4">
        <div class="flex-1 relative group">
            <div class="absolute inset-y-0 left-0 pl-5 flex items-center pointer-events-none text-slate-400 group-focus-within:text-indigo-600 transition-colors">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><circle cx="11" cy="11" r="8"></circle><line x1="21" y1="21" x2="16.65" y2="16.65"></line></svg>
            </div>
            <input wire:model.live.debounce.300ms="search" type="text" placeholder="Cari nama, NIP, atau NIDN pegawai..." class="w-full pl-12 pr-6 py-4 rounded-2xl bg-slate-50 border-transparent focus:bg-white focus:border-indigo-500 focus:ring-4 focus:ring-indigo-500/5 font-bold text-slate-600 text-sm outline-none transition-all">
        </div>
        <div class="md:w-64">
            <select wire:model.live="role_filter" class="w-full px-6 py-4 rounded-2xl bg-slate-50 border-transparent focus:bg-white focus:border-indigo-500 focus:ring-4 focus:ring-indigo-500/5 font-bold text-slate-600 text-sm outline-none cursor-pointer appearance-none transition-all">
                <option value="">Semua Jabatan</option>
                <option value="dosen">Dosen Akademik</option>
                <option value="pegawai">Tenaga Kependidikan</option>
            </select>
        </div>
    </div>

    <!-- Data Table -->
    <div class="bg-white rounded-[2.5rem] shadow-sm border border-slate-100 overflow-hidden">
        <div class="overflow-x-auto custom-scrollbar">
            <table class="w-full text-left border-collapse min-w-[1000px]">
                <thead>
                    <tr class="text-[10px] font-black uppercase tracking-widest text-slate-400 border-b border-slate-50">
                        <th class="px-10 py-6">Informasi Personil</th>
                        <th class="px-6 py-6 text-center">Identitas ID</th>
                        <th class="px-6 py-6 text-center">Status Peran</th>
                        <th class="px-6 py-6">Unit / Penempatan Kerja</th>
                        <th class="px-10 py-6 text-right">Tindakan</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-50">
                    @forelse($users as $user)
                        <tr class="hover:bg-slate-50/80 transition-all duration-300 group">
                            <!-- Info -->
                            <td class="px-10 py-6">
                                <div class="flex items-center gap-5">
                                    <div class="relative">
                                        <div class="w-14 h-14 rounded-2xl bg-gradient-to-br from-slate-800 to-slate-900 flex items-center justify-center text-white font-black text-xl shadow-lg group-hover:scale-110 transition-transform duration-500">
                                            {{ substr($user->name, 0, 1) }}
                                        </div>
                                        <div class="absolute -bottom-1 -right-1 w-6 h-6 rounded-lg bg-white border-2 border-slate-50 flex items-center justify-center shadow-sm">
                                            <div class="w-2.5 h-2.5 rounded-full {{ $user->aktif ? 'bg-emerald-500 animate-pulse' : 'bg-slate-300' }}"></div>
                                        </div>
                                    </div>
                                    <div class="min-w-0">
                                        <p class="font-black text-slate-800 text-base mb-1 group-hover:text-indigo-600 transition-colors truncate tracking-tight">{{ $user->name }}</p>
                                        <div class="flex items-center gap-2">
                                            <p class="text-[11px] font-bold text-slate-400 truncate">{{ $user->email }}</p>
                                            <span class="w-1 h-1 rounded-full bg-slate-200"></span>
                                            <p class="text-[11px] font-black text-indigo-500 uppercase tracking-tighter">Aktif</p>
                                        </div>
                                    </div>
                                </div>
                            </td>

                            <!-- ID -->
                            <td class="px-6 py-6 text-center">
                                <span class="inline-flex items-center px-4 py-2 bg-slate-50 text-slate-600 font-mono text-[11px] font-black rounded-xl border border-slate-100 group-hover:bg-white group-hover:border-indigo-100 group-hover:text-indigo-600 transition-all">
                                    {{ $user->username }}
                                </span>
                            </td>

                            <!-- Role -->
                            <td class="px-6 py-6 text-center">
                                @php
                                    $isDosen = $user->hasRole('dosen');
                                    $tagStyle = $isDosen 
                                        ? 'bg-purple-50 text-purple-700 border-purple-100' 
                                        : 'bg-blue-50 text-blue-700 border-blue-100';
                                @endphp
                                <span class="{{ $tagStyle }} border px-4 py-2 rounded-xl text-[10px] font-black uppercase tracking-widest whitespace-nowrap">
                                    {{ $user->roles->first()?->name ?? 'User' }}
                                </span>
                            </td>

                            <!-- Unit -->
                            <td class="px-6 py-6">
                                <div class="max-w-[250px]">
                                    <p class="text-xs font-black text-slate-700 mb-1 line-clamp-1">
                                        @if($user->hasRole('dosen'))
                                            {{ $user->userDetail->detailDosen->prodi->nama ?? 'Prodi Belum Diatur' }}
                                        @else
                                            {{ $user->userDetail->detailPegawai->unit_kerja ?? 'Unit Belum Diatur' }}
                                        @endif
                                    </p>
                                    <div class="flex items-center gap-2 opacity-60">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="w-3 h-3 text-slate-400" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M3 21h18"></path><path d="M3 7v1a3 3 0 0 0 6 0V7m0 1a3 3 0 0 0 6 0V7m0 1a3 3 0 0 0 6 0V7H3l2-4h14l2 4"></path><path d="M5 21V10.85"></path><path d="M19 21V10.85"></path><path d="M9 21v-4a2 2 0 0 1 2-2h2a2 2 0 0 1 2 2v4"></path></svg>
                                        <p class="text-[9px] font-black text-slate-500 uppercase tracking-widest truncate">
                                            {{ $user->hasRole('dosen') ? ($user->userDetail->detailDosen->fakultas->nama ?? 'Universitas Pahlawan') : ($user->userDetail->detailPegawai->divisi ?? 'Administrasi Pahlawan') }}
                                        </p>
                                    </div>
                                </div>
                            </td>

                            <!-- Actions -->
                            <td class="px-10 py-6 text-right">
                                <a href="{{ route('admin.pegawai.show', $user->id) }}" class="inline-flex items-center gap-3 px-5 py-3 bg-white border-2 border-slate-100 text-slate-500 rounded-2xl hover:border-indigo-600 hover:text-indigo-600 transition-all font-black text-[10px] uppercase tracking-widest shadow-sm group-hover:shadow-md">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"></path><circle cx="12" cy="12" r="3"></circle></svg>
                                    Lihat Profil
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-10 py-32 text-center">
                                <div class="max-w-xs mx-auto">
                                    <div class="w-20 h-20 bg-slate-50 rounded-3xl flex items-center justify-center mx-auto mb-6">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="w-10 h-10 text-slate-200" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"></path><circle cx="9" cy="7" r="4"></circle><path d="M23 21v-2a4 4 0 0 0-3-3.87"></path><path d="M16 3.13a4 4 0 0 1 0 7.75"></path></svg>
                                    </div>
                                    <h5 class="text-slate-800 font-black text-lg mb-2">Tidak Ada Data</h5>
                                    <p class="text-slate-400 text-sm font-medium">Kami tidak dapat menemukan data pegawai dengan kata kunci tersebut.</p>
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

    <!-- Sync Progress Modal -->
    <div x-data="{ show: @entangle('showSyncModal'), is_running: @entangle('syncProgress.is_running') }" x-show="show" class="fixed inset-0 z-[999] flex items-center justify-center p-6 bg-slate-950/70 backdrop-blur-md" style="display: none;" @sync-next-page.window="$wire.processNextPage()">
        <div class="bg-white rounded-[3rem] shadow-2xl w-full max-w-lg overflow-hidden border border-white/20" @click.away="!is_running && (show = false)">
            <div class="p-12 text-center">
                <div class="w-24 h-24 rounded-[2rem] bg-indigo-50 text-indigo-600 flex items-center justify-center mx-auto mb-8 shadow-inner">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-12 h-12 {{ $syncProgress['is_running'] ? 'animate-spin' : '' }}" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M23 4v6h-6"></path><path d="M1 20v-6h6"></path><path d="M3.51 9a9 9 0 0 1 14.85-3.36L23 10M1 14l4.64 4.36A9 9 0 0 0 20.49 15"></path></svg>
                </div>
                <h3 class="font-black text-slate-800 text-2xl mb-4 tracking-tight">Sinkronisasi Basis Data</h3>
                <p class="text-slate-500 text-sm font-medium mb-10 leading-relaxed">Menghubungkan aplikasi dengan API Sains untuk memperbarui informasi kepegawaian secara otomatis.</p>

                @if($syncPreview)
                    <div class="grid grid-cols-2 gap-4 mb-10">
                        <div class="p-5 bg-slate-50 rounded-[2rem] border border-slate-100">
                            <span class="text-[10px] font-black text-slate-400 uppercase tracking-widest block mb-1">DATA PEGAWAI</span>
                            <span class="text-xl font-black text-slate-800">{{ number_format($syncPreview['pegawai']) }}</span>
                        </div>
                        <div class="p-5 bg-slate-50 rounded-[2rem] border border-slate-100">
                            <span class="text-[10px] font-black text-slate-400 uppercase tracking-widest block mb-1">DATA DOSEN</span>
                            <span class="text-xl font-black text-slate-800">{{ number_format($syncPreview['dosen']) }}</span>
                        </div>
                    </div>

                    @if($syncProgress['is_running'])
                        <div class="space-y-6">
                            <div class="flex justify-between items-end">
                                <div class="text-left">
                                    <p class="text-[10px] font-black text-indigo-600 uppercase tracking-[0.2em] mb-1 animate-pulse">PROSES BERJALAN</p>
                                    <p class="text-sm font-black text-slate-800">Halaman {{ $syncProgress['current_page'] }} dari {{ $syncProgress['total_pages'] }}</p>
                                </div>
                                <span class="text-2xl font-black text-indigo-600">{{ $syncProgress['percentage'] }}%</span>
                            </div>
                            <div class="w-full h-4 bg-slate-100 rounded-full p-1 overflow-hidden shadow-inner">
                                <div class="h-full bg-indigo-600 rounded-full transition-all duration-1000 shadow-lg shadow-indigo-200" style="width: {{ $syncProgress['percentage'] }}%"></div>
                            </div>
                        </div>
                    @else
                        <button wire:click="executeSync" class="w-full py-5 bg-indigo-600 text-white font-black rounded-3xl shadow-xl shadow-indigo-100 hover:bg-indigo-700 transition-all flex items-center justify-center gap-3 group">
                            <span>Mulai Sinkronisasi</span>
                            <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 group-hover:translate-x-1 transition-transform" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><line x1="5" y1="12" x2="19" y2="12"></line><polyline points="12 5 19 12 12 19"></polyline></svg>
                        </button>
                    @endif
                @endif
            </div>
        </div>
    </div>
</div>
