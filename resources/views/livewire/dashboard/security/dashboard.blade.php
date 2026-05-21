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

    <!-- Header -->
    <div class="mb-10 flex flex-col lg:flex-row lg:items-end justify-between gap-6">
        <div>
            <div class="flex items-center gap-2 text-slate-400 mb-3">
                <a href="{{ route('dashboard') }}" class="hover:text-indigo-600 transition text-xs font-bold uppercase tracking-wider">Dashboard</a>
                <svg xmlns="http://www.w3.org/2000/svg" class="w-3 h-3 opacity-50" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3"><polyline points="9 18 15 12 9 6"></polyline></svg>
                <span class="text-slate-600 font-bold text-xs uppercase tracking-wider">Keamanan</span>
            </div>
            <h2 class="text-3xl font-black text-slate-800 tracking-tight">Security Dashboard</h2>
            <p class="text-slate-500 text-sm font-medium mt-1">Pantau aktivitas login dan keamanan sistem.</p>
        </div>
        <div class="flex items-center gap-3">
            <select wire:model.live="period" class="px-6 py-3 bg-white border-2 border-slate-100 text-slate-700 font-black rounded-2xl shadow-sm hover:border-indigo-600 transition-all text-xs uppercase tracking-widest cursor-pointer appearance-none">
                <option value="7d">7 Hari Terakhir</option>
                <option value="30d">30 Hari Terakhir</option>
                <option value="90d">90 Hari Terakhir</option>
            </select>
        </div>
    </div>

    <!-- Stats Cards -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6 mb-10">
        <!-- Total Logins -->
        <div class="bg-white p-6 rounded-[2rem] border border-slate-100 shadow-sm">
            <div class="flex items-center gap-4">
                <div class="w-12 h-12 rounded-2xl bg-indigo-50 text-indigo-600 flex items-center justify-center">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M15 3h4a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2h-4"></path><polyline points="10 17 15 12 10 7"></polyline><line x1="15" y1="12" x2="3" y2="12"></line></svg>
                </div>
                <div>
                    <p class="text-[10px] font-black text-slate-400 uppercase tracking-widest mb-1">Total Login</p>
                    <h4 class="text-2xl font-black text-slate-800 tracking-tighter">{{ number_format($loginStats['total_logins']) }}</h4>
                </div>
            </div>
        </div>

        <!-- Successful Logins -->
        <div class="bg-white p-6 rounded-[2rem] border border-slate-100 shadow-sm">
            <div class="flex items-center gap-4">
                <div class="w-12 h-12 rounded-2xl bg-emerald-50 text-emerald-600 flex items-center justify-center">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"></path><polyline points="22 4 12 14.01 9 11.01"></polyline></svg>
                </div>
                <div>
                    <p class="text-[10px] font-black text-slate-400 uppercase tracking-widest mb-1">Berhasil</p>
                    <h4 class="text-2xl font-black text-emerald-600 tracking-tighter">{{ number_format($loginStats['successful']) }}</h4>
                </div>
            </div>
        </div>

        <!-- Failed Logins -->
        <div class="bg-white p-6 rounded-[2rem] border border-slate-100 shadow-sm">
            <div class="flex items-center gap-4">
                <div class="w-12 h-12 rounded-2xl bg-red-50 text-red-600 flex items-center justify-center">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"></circle><line x1="15" y1="9" x2="9" y2="15"></line><line x1="9" y1="9" x2="15" y2="15"></line></svg>
                </div>
                <div>
                    <p class="text-[10px] font-black text-slate-400 uppercase tracking-widest mb-1">Gagal</p>
                    <h4 class="text-2xl font-black text-red-600 tracking-tighter">{{ number_format($loginStats['failed']) }}</h4>
                </div>
            </div>
        </div>

        <!-- Suspicious IPs -->
        <div class="bg-white p-6 rounded-[2rem] border border-slate-100 shadow-sm">
            <div class="flex items-center gap-4">
                <div class="w-12 h-12 rounded-2xl bg-amber-50 text-amber-600 flex items-center justify-center">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M10.29 3.86L1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0z"></path><line x1="12" y1="9" x2="12" y2="13"></line><line x1="12" y1="17" x2="12.01" y2="17"></line></svg>
                </div>
                <div>
                    <p class="text-[10px] font-black text-slate-400 uppercase tracking-widest mb-1">IP Mencurigakan</p>
                    <h4 class="text-2xl font-black text-amber-600 tracking-tighter">{{ count($suspiciousIps) }}</h4>
                </div>
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-10">
        <!-- Suspicious IPs Table -->
        <div class="bg-white rounded-[2.5rem] shadow-sm border border-slate-100 overflow-hidden">
            <div class="px-8 py-6 border-b border-slate-50">
                <h3 class="font-black text-slate-800 text-lg tracking-tight">IP Mencurigakan</h3>
                <p class="text-slate-400 text-xs font-medium mt-1">IP dengan 3+ percobaan login gagal</p>
            </div>
            <div class="p-6">
                @if(count($suspiciousIps) > 0)
                    <div class="space-y-3">
                        @foreach($suspiciousIps as $item)
                            @php
                                $blocked = cache()->get('blocked_ips', []);
                                $isBlocked = isset($blocked[$item->ip]);
                            @endphp
                            <div class="flex items-center justify-between p-4 rounded-2xl {{ $isBlocked ? 'bg-red-50 border border-red-100' : 'bg-slate-50' }}">
                                <div class="flex items-center gap-3">
                                    <div class="w-10 h-10 rounded-xl {{ $isBlocked ? 'bg-red-100 text-red-600' : 'bg-white text-slate-600' }} flex items-center justify-center shadow-sm">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="3" width="18" height="18" rx="2" ry="2"></rect><line x1="3" y1="9" x2="21" y2="9"></line><line x1="9" y1="21" x2="9" y2="9"></line></svg>
                                    </div>
                                    <div>
                                        <p class="font-mono text-sm font-black text-slate-800">{{ $item->ip }}</p>
                                        <p class="text-[10px] font-bold text-slate-400 uppercase tracking-wider">{{ $item->attempts }} percobaan gagal</p>
                                    </div>
                                </div>
                                @if($isBlocked)
                                    <button wire:click="unblockIp('{{ $item->ip }}')" class="px-4 py-2 bg-white text-emerald-600 font-bold rounded-xl text-xs uppercase tracking-wider hover:bg-emerald-50 transition border border-emerald-200">
                                        Unblock
                                    </button>
                                @else
                                    <button wire:click="blockIp('{{ $item->ip }}')" wire:confirm="Yakin ingin memblokir IP ini?" class="px-4 py-2 bg-red-600 text-white font-bold rounded-xl text-xs uppercase tracking-wider hover:bg-red-700 transition">
                                        Block
                                    </button>
                                @endif
                            </div>
                        @endforeach
                    </div>
                @else
                    <div class="text-center py-10">
                        <div class="w-16 h-16 bg-slate-50 rounded-2xl flex items-center justify-center mx-auto mb-4">
                            <svg xmlns="http://www.w3.org/2000/svg" class="w-8 h-8 text-slate-200" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"></path><polyline points="22 4 12 14.01 9 11.01"></polyline></svg>
                        </div>
                        <p class="text-slate-400 text-sm font-medium">Tidak ada IP mencurigakan</p>
                    </div>
                @endif
            </div>
        </div>

        <!-- Blocked IPs -->
        <div class="bg-white rounded-[2.5rem] shadow-sm border border-slate-100 overflow-hidden">
            <div class="px-8 py-6 border-b border-slate-50">
                <h3 class="font-black text-slate-800 text-lg tracking-tight">IP Diblokir</h3>
                <p class="text-slate-400 text-xs font-medium mt-1">Daftar IP yang saat ini diblokir</p>
            </div>
            <div class="p-6">
                @php
                    $blockedIps = cache()->get('blocked_ips', []);
                @endphp
                @if(count($blockedIps) > 0)
                    <div class="space-y-3">
                        @foreach($blockedIps as $ip => $data)
                            <div class="flex items-center justify-between p-4 rounded-2xl bg-red-50 border border-red-100">
                                <div class="flex items-center gap-3">
                                    <div class="w-10 h-10 rounded-xl bg-red-100 text-red-600 flex items-center justify-center">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"></circle><line x1="4.93" y1="4.93" x2="19.07" y2="19.07"></line></svg>
                                    </div>
                                    <div>
                                        <p class="font-mono text-sm font-black text-slate-800">{{ $ip }}</p>
                                        <p class="text-[10px] font-bold text-slate-400 uppercase tracking-wider">
                                            Diblokir: {{ \Carbon\Carbon::parse($data['blocked_at'])->diffForHumans() }}
                                        </p>
                                    </div>
                                </div>
                                <button wire:click="unblockIp('{{ $ip }}')" class="px-4 py-2 bg-white text-emerald-600 font-bold rounded-xl text-xs uppercase tracking-wider hover:bg-emerald-50 transition border border-emerald-200">
                                    Unblock
                                </button>
                            </div>
                        @endforeach
                    </div>
                @else
                    <div class="text-center py-10">
                        <div class="w-16 h-16 bg-slate-50 rounded-2xl flex items-center justify-center mx-auto mb-4">
                            <svg xmlns="http://www.w3.org/2000/svg" class="w-8 h-8 text-slate-200" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="11" width="18" height="11" rx="2" ry="2"></rect><path d="M7 11V7a5 5 0 0 1 10 0v4"></path></svg>
                        </div>
                        <p class="text-slate-400 text-sm font-medium">Tidak ada IP yang diblokir</p>
                    </div>
                @endif
            </div>
        </div>
    </div>

    <!-- Recent Security Activities -->
    <div class="bg-white rounded-[2.5rem] shadow-sm border border-slate-100 overflow-hidden">
        <div class="px-8 py-6 border-b border-slate-50">
            <h3 class="font-black text-slate-800 text-lg tracking-tight">Aktivitas Keamanan Terbaru</h3>
            <p class="text-slate-400 text-xs font-medium mt-1">Log aktivitas login dan akses sistem</p>
        </div>
        <div class="overflow-x-auto custom-scrollbar">
            <table class="w-full text-left border-collapse min-w-[800px]">
                <thead>
                    <tr class="text-[10px] font-black uppercase tracking-widest text-slate-400 border-b border-slate-50">
                        <th class="px-8 py-5">Waktu</th>
                        <th class="px-6 py-5">Pengguna</th>
                        <th class="px-6 py-5">Aktivitas</th>
                        <th class="px-6 py-5">IP Address</th>
                        <th class="px-8 py-5 text-center">Status</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-50">
                    @forelse($recentActivities as $activity)
                        <tr class="hover:bg-slate-50/80 transition-all duration-300">
                            <td class="px-8 py-5">
                                <p class="text-xs font-black text-slate-800 tracking-tight">{{ \Carbon\Carbon::parse($activity->created_at)->translatedFormat('d M Y') }}</p>
                                <p class="text-[10px] font-bold text-slate-400 uppercase tracking-widest">{{ \Carbon\Carbon::parse($activity->created_at)->format('H:i:s') }}</p>
                            </td>
                            <td class="px-6 py-5">
                                <span class="text-sm font-black text-slate-800">{{ $activity->causer->name ?? 'System' }}</span>
                            </td>
                            <td class="px-6 py-5">
                                <span class="text-xs font-bold text-slate-600">{{ $activity->description }}</span>
                            </td>
                            <td class="px-6 py-5">
                                <span class="font-mono text-xs font-bold text-slate-500 bg-slate-50 px-2 py-1 rounded-lg">
                                    {{ $activity->properties['ip'] ?? '-' }}
                                </span>
                            </td>
                            <td class="px-8 py-5 text-center">
                                @if(isset($activity->properties['success']) && $activity->properties['success'])
                                    <span class="inline-flex items-center gap-1 px-3 py-1 rounded-full text-[9px] font-black uppercase tracking-widest bg-emerald-50 text-emerald-600 border border-emerald-100">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="w-3 h-3" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3"><polyline points="20 6 9 17 4 12"></polyline></svg>
                                        Berhasil
                                    </span>
                                @else
                                    <span class="inline-flex items-center gap-1 px-3 py-1 rounded-full text-[9px] font-black uppercase tracking-widest bg-red-50 text-red-600 border border-red-100">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="w-3 h-3" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3"><line x1="18" y1="6" x2="6" y2="18"></line><line x1="6" y1="6" x2="18" y2="18"></line></svg>
                                        Gagal
                                    </span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-8 py-16 text-center">
                                <div class="max-w-xs mx-auto">
                                    <div class="w-16 h-16 bg-slate-50 rounded-2xl flex items-center justify-center mx-auto mb-4">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="w-8 h-8 text-slate-200" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"></path></svg>
                                    </div>
                                    <h5 class="text-slate-800 font-black text-lg mb-2">Belum Ada Aktivitas</h5>
                                    <p class="text-slate-400 text-sm font-medium">Tidak ada aktivitas keamanan tercatat pada periode ini.</p>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        
        @if($recentActivities->hasPages())
            <div class="px-8 py-6 bg-slate-50/50 border-t border-slate-100">
                {{ $recentActivities->links() }}
            </div>
        @endif
    </div>
</div>
