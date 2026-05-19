
<div class="animate-fade-in-up">
    <!-- Header -->
    <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 mb-8">
        <div>
            <h2 class="text-2xl sm:text-3xl font-black text-slate-800 tracking-tight">Monitoring Presensi</h2>
            <p class="text-slate-500 font-medium mt-1">Pantau kehadiran pegawai secara real-time hari ini.</p>
        </div>
        <div class="flex gap-2">
            <input type="date" wire:model.live="date" class="bg-white border-slate-200 rounded-xl text-sm font-bold text-slate-700 shadow-sm focus:ring-indigo-500 focus:border-indigo-500">
            <button class="bg-indigo-600 text-white px-4 py-2 rounded-xl text-sm font-bold shadow-lg shadow-indigo-600/20 hover:bg-indigo-700 transition-all">
                Export Recap
            </button>
        </div>
    </div>

    <!-- Stats Grid -->
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4 mb-8">
        <div class="bg-white p-6 rounded-3xl border border-slate-100 shadow-sm">
            <p class="text-slate-500 text-xs font-bold uppercase tracking-widest mb-2">Total Pegawai</p>
            <h4 class="text-3xl font-black text-slate-800">{{ $stats['total'] }}</h4>
        </div>
        <div class="bg-emerald-50 p-6 rounded-3xl border border-emerald-100 shadow-sm">
            <p class="text-emerald-600 text-xs font-bold uppercase tracking-widest mb-2">Hadir Tepat Waktu</p>
            <h4 class="text-3xl font-black text-emerald-800">{{ $stats['hadir'] }}</h4>
        </div>
        <div class="bg-amber-50 p-6 rounded-3xl border border-amber-100 shadow-sm">
            <p class="text-amber-600 text-xs font-bold uppercase tracking-widest mb-2">Terlambat</p>
            <h4 class="text-3xl font-black text-amber-800">{{ $stats['terlambat'] }}</h4>
        </div>
        <div class="bg-rose-50 p-6 rounded-3xl border border-rose-100 shadow-sm">
            <p class="text-rose-600 text-xs font-bold uppercase tracking-widest mb-2">Alpha / Belum Absen</p>
            <h4 class="text-3xl font-black text-rose-800">{{ $stats['total'] - ($stats['hadir'] + $stats['terlambat'] + $stats['izin']) }}</h4>
        </div>
    </div>

    <!-- Main Content -->
    <div class="bg-white rounded-3xl border border-slate-100 shadow-xl overflow-hidden">
        <div class="p-6 border-b border-slate-100 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div class="relative w-full sm:w-64">
                <span class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                    <svg class="h-4 w-4 text-slate-400" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" /></svg>
                </span>
                <input type="text" wire:model.live="search" placeholder="Cari Nama / NIK..." class="pl-10 w-full bg-slate-50 border-transparent rounded-xl text-sm font-medium focus:bg-white focus:ring-indigo-500 focus:border-indigo-500 transition-all">
            </div>
            <div class="flex gap-2">
                <button class="text-xs font-bold text-slate-500 hover:text-indigo-600 px-3 py-1 rounded-lg">Semua</button>
                <button class="text-xs font-bold text-slate-500 hover:text-indigo-600 px-3 py-1 rounded-lg">Hadir</button>
                <button class="text-xs font-bold text-slate-500 hover:text-indigo-600 px-3 py-1 rounded-lg">Terlambat</button>
            </div>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left">
                <thead class="bg-slate-50 border-b border-slate-100">
                    <tr>
                        <th class="px-6 py-4 text-[10px] font-black uppercase tracking-widest text-slate-500">Pegawai</th>
                        <th class="px-6 py-4 text-[10px] font-black uppercase tracking-widest text-slate-500">Waktu Masuk</th>
                        <th class="px-6 py-4 text-[10px] font-black uppercase tracking-widest text-slate-500">Status</th>
                        <th class="px-6 py-4 text-[10px] font-black uppercase tracking-widest text-slate-500">Lokasi</th>
                        <th class="px-6 py-4 text-[10px] font-black uppercase tracking-widest text-slate-500 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-50">
                    @forelse($presensi as $item)
                        <tr class="hover:bg-slate-50/50 transition-all">
                            <td class="px-6 py-4">
                                <div class="flex items-center gap-3">
                                    <div class="w-10 h-10 rounded-xl bg-indigo-100 flex items-center justify-center text-indigo-700 font-black text-sm">
                                        {{ substr($item->userDetail->user->name, 0, 1) }}
                                    </div>
                                    <div>
                                        <p class="text-sm font-bold text-slate-800">{{ $item->userDetail->user->name }}</p>
                                        <p class="text-[10px] font-medium text-slate-500">{{ $item->userDetail->user->username }}</p>
                                    </div>
                                </div>
                            </td>
                            <td class="px-6 py-4">
                                <p class="text-sm font-black text-slate-700">{{ $item->jam_masuk }}</p>
                                @if($item->terlambat > 0)
                                    <p class="text-[10px] font-bold text-rose-500">Terlambat {{ $item->terlambat }} menit</p>
                                @endif
                            </td>
                            <td class="px-6 py-4">
                                @if(in_array($item->status, ['hadir', 'terlambat']))
                                    @if($item->status == 'hadir')
                                        <span class="px-3 py-1 rounded-full bg-emerald-100 text-emerald-700 text-[10px] font-black uppercase tracking-widest">Hadir</span>
                                    @else
                                        <span class="px-3 py-1 rounded-full bg-amber-100 text-amber-700 text-[10px] font-black uppercase tracking-widest">Terlambat</span>
                                    @endif
                                @else
                                    <span class="px-3 py-1 rounded-full bg-indigo-100 text-indigo-700 text-[10px] font-black uppercase tracking-widest">{{ $item->status }}</span>
                                @endif

                                @if(!$item->diverifikasi && in_array($item->status, ['izin', 'sakit', 'cuti', 'dinas_luar', 'wfh']))
                                    <span class="block mt-1 text-[8px] font-bold text-slate-400 uppercase tracking-tighter italic">Menunggu Verifikasi</span>
                                @elseif($item->diverifikasi)
                                    <span class="block mt-1 text-[8px] font-bold text-emerald-500 uppercase tracking-tighter">Verified</span>
                                @endif
                            </td>
                            <td class="px-6 py-4">
                                <a href="https://www.google.com/maps?q={{ $item->latitude_masuk }},{{ $item->longitude_masuk }}" target="_blank" class="text-[10px] font-bold text-indigo-600 hover:underline flex items-center gap-1">
                                    <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                                    Lihat Maps
                                </a>
                            </td>
                            <td class="px-6 py-4 text-right flex items-center justify-end gap-2">
                                @if(!$item->diverifikasi && in_array($item->status, ['izin', 'sakit', 'cuti', 'dinas_luar', 'wfh']))
                                    <button wire:click="verify('{{ $item->id }}')" class="bg-indigo-600 text-white px-3 py-1 rounded-lg text-[9px] font-black uppercase tracking-widest hover:bg-indigo-700 transition-all shadow-md shadow-indigo-600/20">
                                        Verifikasi
                                    </button>
                                @endif
                                <button class="text-slate-400 hover:text-slate-600">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 5v.01M12 12v.01M12 19v.01M12 6a1 1 0 110-2 1 1 0 010 2zm0 7a1 1 0 110-2 1 1 0 010 2zm0 7a1 1 0 110-2 1 1 0 010 2z" /></svg>
                                </button>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-6 py-12 text-center">
                                <p class="text-slate-400 font-medium">Tidak ada data presensi pada tanggal ini.</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
