<div class="animate-fade-in-up pb-20">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        document.addEventListener('livewire:initialized', () => {
             @this.on('alert', (event) => {
                 Swal.fire({
                     icon: event[0].type,
                     title: event[0].type === 'success' ? 'Berhasil!' : (event[0].type === 'warning' ? 'Perhatian!' : 'Info'),
                     text: event[0].message,
                     confirmButtonColor: '#4f46e5'
                 });
             });
        });
    </script>

    <!-- Header -->
    <div class="mb-10 flex flex-col lg:flex-row lg:items-end justify-between gap-6">
        <div>
            <div class="flex items-center gap-2 text-slate-400 mb-3">
                <a href="{{ route('dashboard') }}" class="hover:text-indigo-600 transition text-xs font-bold uppercase tracking-wider">Dashboard</a>
                <svg xmlns="http://www.w3.org/2000/svg" class="w-3 h-3 opacity-50" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3"><polyline points="9 18 15 12 9 6"></polyline></svg>
                <span class="text-slate-600 font-bold text-xs uppercase tracking-wider">Pengaturan</span>
            </div>
            <h2 class="text-3xl font-black text-slate-800 tracking-tight">Mode Pemeliharaan</h2>
            <p class="text-slate-500 text-sm font-medium mt-1">Kelola status pemeliharaan sistem dan akses darurat.</p>
        </div>
    </div>

    <!-- Status Card -->
    <div class="bg-white rounded-[2.5rem] shadow-sm border {{ $maintenanceMode ? 'border-amber-200 bg-gradient-to-br from-amber-50 to-white' : 'border-slate-100' }} mb-8 overflow-hidden">
        <div class="p-8 md:p-10">
            <div class="flex flex-col md:flex-row md:items-center justify-between gap-6">
                <div class="flex items-center gap-5">
                    <div class="w-16 h-16 rounded-2xl {{ $maintenanceMode ? 'bg-amber-100 text-amber-600' : 'bg-emerald-100 text-emerald-600' }} flex items-center justify-center">
                        @if($maintenanceMode)
                            <svg xmlns="http://www.w3.org/2000/svg" class="w-8 h-8" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <path d="M10.29 3.86L1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0z"></path>
                                <line x1="12" y1="9" x2="12" y2="13"></line>
                                <line x1="12" y1="17" x2="12.01" y2="17"></line>
                            </svg>
                        @else
                            <svg xmlns="http://www.w3.org/2000/svg" class="w-8 h-8" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"></path>
                                <polyline points="22 4 12 14.01 9 11.01"></polyline>
                            </svg>
                        @endif
                    </div>
                    <div>
                        <h3 class="text-xl font-black text-slate-800 tracking-tight">
                            {{ $maintenanceMode ? 'Mode Pemeliharaan Aktif' : 'Sistem Berjalan Normal' }}
                        </h3>
                        <p class="text-sm font-medium {{ $maintenanceMode ? 'text-amber-600' : 'text-slate-500' }} mt-1">
                            {{ $maintenanceMode ? 'Hanya admin dan IP whitelist yang dapat mengakses sistem.' : 'Semua pengguna dapat mengakses sistem dengan normal.' }}
                        </p>
                    </div>
                </div>
                
                <button onclick="confirmToggleMaintenance({{ $maintenanceMode ? 'false' : 'true' }})"
                    class="px-8 py-4 {{ $maintenanceMode ? 'bg-emerald-600 hover:bg-emerald-700' : 'bg-amber-600 hover:bg-amber-700' }} text-white font-black rounded-2xl shadow-lg transition-all flex items-center gap-3 text-xs uppercase tracking-widest">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        @if($maintenanceMode)
                            <path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"></path>
                            <polyline points="22 4 12 14.01 9 11.01"></polyline>
                        @else
                            <circle cx="12" cy="12" r="10"></circle>
                            <line x1="4.93" y1="4.93" x2="19.07" y2="19.07"></line>
                        @endif
                    </svg>
                    <span>{{ $maintenanceMode ? 'Nonaktifkan' : 'Aktifkan' }}</span>
                </button>
            </div>
        </div>
    </div>

    <script>
        function confirmToggleMaintenance(isActivating) {
            Swal.fire({
                title: isActivating ? 'Aktifkan Mode Pemeliharaan?' : 'Nonaktifkan Mode Pemeliharaan?',
                text: isActivating ? 'Ini akan memblokir akses semua pengguna non-admin.' : 'Sistem akan kembali normal dan dapat diakses semua pengguna.',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#4f46e5',
                cancelButtonColor: '#64748b',
                confirmButtonText: isActivating ? 'Ya, Aktifkan' : 'Ya, Nonaktifkan',
                cancelButtonText: 'Batal'
            }).then((result) => {
                if (result.isConfirmed) {
                    @this.call('toggleMaintenanceMode');
                }
            });
        }
    </script>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <!-- Maintenance Message -->
        <div class="bg-white rounded-[2.5rem] shadow-sm border border-slate-100 overflow-hidden">
            <div class="px-8 py-6 border-b border-slate-50">
                <h3 class="font-black text-slate-800 text-lg tracking-tight">Pesan Pemeliharaan</h3>
                <p class="text-slate-400 text-xs font-medium mt-1">Pesan yang akan ditampilkan saat mode pemeliharaan aktif</p>
            </div>
            <div class="p-6">
                <textarea wire:model="maintenanceMessage" 
                    class="w-full px-5 py-4 rounded-2xl bg-slate-50 border-transparent focus:bg-white focus:border-indigo-500 focus:ring-4 focus:ring-indigo-500/5 font-bold text-slate-600 text-sm outline-none transition-all resize-none"
                    rows="4"
                    placeholder="Tulis pesan pemeliharaan..."></textarea>
                @error('maintenanceMessage') 
                    <span class="text-xs font-bold text-red-500 mt-2 block">{{ $message }}</span> 
                @enderror
                
                <button wire:click="updateMessage" 
                    class="mt-4 w-full px-6 py-4 bg-indigo-600 text-white font-black rounded-2xl shadow-lg shadow-indigo-100 hover:bg-indigo-700 transition-all text-xs uppercase tracking-widest">
                    Simpan Pesan
                </button>
            </div>
        </div>

        <!-- IP Whitelist -->
        <div class="bg-white rounded-[2.5rem] shadow-sm border border-slate-100 overflow-hidden">
            <div class="px-8 py-6 border-b border-slate-50">
                <h3 class="font-black text-slate-800 text-lg tracking-tight">IP Whitelist</h3>
                <p class="text-slate-400 text-xs font-medium mt-1">IP yang dapat mengakses sistem saat mode pemeliharaan aktif</p>
            </div>
            <div class="p-6">
                <div class="flex gap-3 mb-6">
                    <input wire:model="newIp" 
                        type="text" 
                        class="flex-1 px-5 py-4 rounded-2xl bg-slate-50 border-transparent focus:bg-white focus:border-indigo-500 focus:ring-4 focus:ring-indigo-500/5 font-mono text-slate-600 text-sm outline-none transition-all"
                        placeholder="Masukkan IP address">
                    <button wire:click="getCurrentIp" 
                        class="px-4 py-4 bg-slate-100 text-slate-600 font-bold rounded-2xl hover:bg-slate-200 transition text-xs uppercase tracking-wider"
                        title="Gunakan IP Anda saat ini">
                        IP Saya
                    </button>
                    <button wire:click="addIp" 
                        class="px-6 py-4 bg-indigo-600 text-white font-black rounded-2xl shadow-lg hover:bg-indigo-700 transition-all text-xs uppercase tracking-widest">
                        Tambah
                    </button>
                </div>
                @error('newIp') 
                    <span class="text-xs font-bold text-red-500 mb-3 block">{{ $message }}</span> 
                @enderror

                @if(count($whitelistedIps) > 0)
                    <div class="space-y-3">
                        @foreach($whitelistedIps as $ip)
                            <div class="flex items-center justify-between p-4 rounded-2xl bg-slate-50 group">
                                <div class="flex items-center gap-3">
                                    <div class="w-10 h-10 rounded-xl bg-emerald-100 text-emerald-600 flex items-center justify-center">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                            <rect x="3" y="3" width="18" height="18" rx="2" ry="2"></rect>
                                            <line x1="3" y1="9" x2="21" y2="9"></line>
                                            <line x1="9" y1="21" x2="9" y2="9"></line>
                                        </svg>
                                    </div>
                                    <span class="font-mono text-sm font-black text-slate-800">{{ $ip }}</span>
                                </div>
                                <button onclick="confirmRemoveIp('{{ $ip }}')"
                                    class="p-2 text-red-600 hover:bg-red-50 rounded-xl transition-colors opacity-0 group-hover:opacity-100">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                        <polyline points="3 6 5 6 21 6"></polyline>
                                        <path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"></path>
                                    </svg>
                                </button>
                            </div>
                        @endforeach
                    </div>
                    
                    <script>
                        function confirmRemoveIp(ip) {
                            Swal.fire({
                                title: 'Hapus IP dari Whitelist?',
                                text: 'IP ' + ip + ' tidak akan bisa mengakses sistem saat mode pemeliharaan aktif.',
                                icon: 'warning',
                                showCancelButton: true,
                                confirmButtonColor: '#dc2626',
                                cancelButtonColor: '#64748b',
                                confirmButtonText: 'Ya, Hapus',
                                cancelButtonText: 'Batal'
                            }).then((result) => {
                                if (result.isConfirmed) {
                                    @this.call('removeIp', ip);
                                }
                            });
                        }
                    </script>
                @else
                    <div class="text-center py-10">
                        <div class="w-16 h-16 bg-slate-50 rounded-2xl flex items-center justify-center mx-auto mb-4">
                            <svg xmlns="http://www.w3.org/2000/svg" class="w-8 h-8 text-slate-200" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <rect x="3" y="3" width="18" height="18" rx="2" ry="2"></rect>
                                <line x1="3" y1="9" x2="21" y2="9"></line>
                                <line x1="9" y1="21" x2="9" y2="9"></line>
                            </svg>
                        </div>
                        <p class="text-slate-400 text-sm font-medium">Belum ada IP dalam whitelist</p>
                        <p class="text-slate-300 text-xs mt-1">Admin selalu dapat mengakses sistem</p>
                    </div>
                @endif
            </div>
        </div>
    </div>

    <!-- Info Card -->
    <div class="mt-8 bg-slate-50 rounded-[2.5rem] p-6 md:p-8 border border-slate-100">
        <div class="flex items-start gap-4">
            <div class="w-10 h-10 rounded-xl bg-indigo-100 text-indigo-600 flex items-center justify-center flex-shrink-0">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <circle cx="12" cy="12" r="10"></circle>
                    <line x1="12" y1="16" x2="12" y2="12"></line>
                    <line x1="12" y1="8" x2="12.01" y2="8"></line>
                </svg>
            </div>
            <div>
                <h4 class="font-black text-slate-800 text-sm tracking-tight mb-2">Informasi Penting</h4>
                <ul class="text-slate-500 text-sm font-medium space-y-2">
                    <li class="flex items-center gap-2">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 text-indigo-500" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="20 6 9 17 4 12"></polyline></svg>
                        Admin dengan role "admin" selalu dapat mengakses sistem terlepas dari mode pemeliharaan
                    </li>
                    <li class="flex items-center gap-2">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 text-indigo-500" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="20 6 9 17 4 12"></polyline></svg>
                        IP whitelist berguna untuk memberikan akses ke tim teknis atau developer
                    </li>
                    <li class="flex items-center gap-2">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 text-indigo-500" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="20 6 9 17 4 12"></polyline></svg>
                        Mode pemeliharaan tidak mempengaruhi akses ke halaman ini
                    </li>
                </ul>
            </div>
        </div>
    </div>
</div>
