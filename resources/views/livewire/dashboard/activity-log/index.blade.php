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
                <span class="text-slate-600 font-bold text-xs uppercase tracking-wider">Monitoring</span>
            </div>
            <h2 class="text-3xl font-black text-slate-800 tracking-tight">Log Aktivitas Sistem</h2>
            <p class="text-slate-500 text-sm font-medium mt-1">Pantau seluruh perubahan data dan interaksi pengguna di sistem.</p>
        </div>
        <div class="flex items-center gap-3">
            <button wire:click="clearLogs" class="group px-6 py-3 bg-white border-2 border-slate-100 text-slate-700 font-black rounded-2xl shadow-sm hover:border-red-600 hover:text-red-600 transition-all flex items-center gap-3 text-xs uppercase tracking-widest">
                <div class="w-8 h-8 rounded-lg bg-slate-50 group-hover:bg-red-50 flex items-center justify-center transition-colors">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="3 6 5 6 21 6"></polyline><path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"></path><line x1="10" y1="11" x2="10" y2="17"></line><line x1="14" y1="11" x2="14" y2="17"></line></svg>
                </div>
                <span>Bersihkan Log</span>
            </button>
        </div>
    </div>

    <!-- Filters -->
    <div class="bg-white p-4 rounded-[2.5rem] border border-slate-100 shadow-sm mb-6 grid grid-cols-1 md:grid-cols-3 lg:grid-cols-4 gap-4">
        <div class="lg:col-span-2 relative group">
            <div class="absolute inset-y-0 left-0 pl-5 flex items-center pointer-events-none text-slate-400 group-focus-within:text-indigo-600 transition-colors">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><circle cx="11" cy="11" r="8"></circle><line x1="21" y1="21" x2="16.65" y2="16.65"></line></svg>
            </div>
            <input wire:model.live.debounce.300ms="search" type="text" placeholder="Cari aktivitas atau properti..." class="w-full pl-12 pr-6 py-4 rounded-2xl bg-slate-50 border-transparent focus:bg-white focus:border-indigo-500 focus:ring-4 focus:ring-indigo-500/5 font-bold text-slate-600 text-sm outline-none transition-all">
        </div>
        <div>
            <select wire:model.live="event_filter" class="w-full px-6 py-4 rounded-2xl bg-slate-50 border-transparent focus:bg-white focus:border-indigo-500 focus:ring-4 focus:ring-indigo-500/5 font-bold text-slate-600 text-sm outline-none cursor-pointer appearance-none transition-all">
                <option value="">Semua Event</option>
                @foreach($events as $event)
                    <option value="{{ $event }}">{{ strtoupper($event) }}</option>
                @endforeach
            </select>
        </div>
        <div>
            <select wire:model.live="subject_filter" class="w-full px-6 py-4 rounded-2xl bg-slate-50 border-transparent focus:bg-white focus:border-indigo-500 focus:ring-4 focus:ring-indigo-500/5 font-bold text-slate-600 text-sm outline-none cursor-pointer appearance-none transition-all">
                <option value="">Semua Subjek</option>
                @foreach($subjects as $subject)
                    <option value="{{ $subject }}">{{ class_basename($subject) }}</option>
                @endforeach
            </select>
        </div>
    </div>

    <!-- Log Table -->
    <div class="bg-white rounded-[2.5rem] shadow-sm border border-slate-100 overflow-hidden">
        <div class="overflow-x-auto custom-scrollbar">
            <table class="w-full text-left border-collapse min-w-[1000px]">
                <thead>
                    <tr class="text-[10px] font-black uppercase tracking-widest text-slate-400 border-b border-slate-50">
                        <th class="px-10 py-6">Waktu</th>
                        <th class="px-6 py-6 text-center">Event</th>
                        <th class="px-6 py-6">Subjek & Deskripsi</th>
                        <th class="px-6 py-6">Pelaku (Causer)</th>
                        <th class="px-10 py-6 text-right">Data</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-50">
                    @forelse($logs as $log)
                        <tr class="hover:bg-slate-50/80 transition-all duration-300 group">
                            <!-- Waktu -->
                            <td class="px-10 py-6">
                                <p class="text-xs font-black text-slate-800 tracking-tight">{{ $log->created_at->translatedFormat('d M Y') }}</p>
                                <p class="text-[10px] font-bold text-slate-400 uppercase tracking-widest">{{ $log->created_at->format('H:i:s') }}</p>
                            </td>

                            <!-- Event -->
                            <td class="px-6 py-6 text-center">
                                @php
                                    $eventColor = match($log->event) {
                                        'created' => 'bg-emerald-50 text-emerald-600 border-emerald-100',
                                        'updated' => 'bg-blue-50 text-blue-600 border-blue-100',
                                        'deleted' => 'bg-red-50 text-red-600 border-red-100',
                                        default => 'bg-slate-50 text-slate-600 border-slate-100'
                                    };
                                @endphp
                                <span class="{{ $eventColor }} border px-3 py-1.5 rounded-xl text-[9px] font-black uppercase tracking-widest">
                                    {{ $log->event ?? 'Log' }}
                                </span>
                            </td>

                            <!-- Subjek & Deskripsi -->
                            <td class="px-6 py-6">
                                <div class="max-w-xs">
                                    <p class="text-xs font-black text-slate-700 mb-1 capitalize">{{ $log->description }}</p>
                                    <p class="text-[10px] font-bold text-slate-400 uppercase tracking-tighter">
                                        {{ class_basename($log->subject_type) }} #{{ $log->subject_id }}
                                    </p>
                                </div>
                            </td>

                            <!-- Pelaku -->
                            <td class="px-6 py-6">
                                <div class="flex items-center gap-3">
                                    <div class="w-8 h-8 rounded-lg bg-slate-800 flex items-center justify-center text-white text-[10px] font-black shadow-sm">
                                        {{ $log->causer ? substr($log->causer->name, 0, 1) : 'S' }}
                                    </div>
                                    <div class="min-w-0">
                                        <p class="text-xs font-black text-slate-800 truncate tracking-tight">{{ $log->causer->name ?? 'System' }}</p>
                                        <p class="text-[9px] font-bold text-slate-400 truncate uppercase tracking-widest">
                                            {{ $log->causer ? $log->causer->roles->first()?->name : 'Automated' }}
                                        </p>
                                    </div>
                                </div>
                            </td>

                            <!-- Data (Detail Button) -->
                            <td class="px-10 py-6 text-right">
                                <button x-data @click="Swal.fire({
                                    title: 'Detail Perubahan',
                                    html: '<pre class=\'text-left text-xs bg-slate-50 p-4 rounded-xl overflow-x-auto\'>' + JSON.stringify({{ $log->properties }}, null, 2) + '</pre>',
                                    confirmButtonColor: '#4f46e5',
                                    width: '600px'
                                })" class="inline-flex items-center gap-2 px-4 py-2 bg-white border border-slate-100 text-slate-500 rounded-xl hover:border-indigo-600 hover:text-indigo-600 transition-all font-black text-[9px] uppercase tracking-widest shadow-sm">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"></path><circle cx="12" cy="12" r="3"></circle></svg>
                                    Lihat Data
                                </button>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-10 py-32 text-center">
                                <div class="max-w-xs mx-auto">
                                    <div class="w-20 h-20 bg-slate-50 rounded-3xl flex items-center justify-center mx-auto mb-6">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="w-10 h-10 text-slate-200" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path><polyline points="14 2 14 8 20 8"></polyline></svg>
                                    </div>
                                    <h5 class="text-slate-800 font-black text-lg mb-2">Belum Ada Aktivitas</h5>
                                    <p class="text-slate-400 text-sm font-medium">Sistem belum mencatat adanya aktivitas terbaru.</p>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        
        @if($logs->hasPages())
            <div class="px-10 py-8 bg-slate-50/50 border-t border-slate-100">
                {{ $logs->links() }}
            </div>
        @endif
    </div>
</div>
