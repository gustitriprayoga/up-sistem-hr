
<div class="animate-fade-in-up">
    <!-- Header -->
    <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 mb-8">
        <div>
            <h2 class="text-2xl sm:text-3xl font-black text-slate-800 tracking-tight">Riwayat Presensi</h2>
            <p class="text-slate-500 font-medium mt-1">Lihat rekap kehadiran Anda setiap bulan.</p>
        </div>
        <div class="flex gap-2">
            <select wire:model.live="bulan" class="bg-white border-slate-200 rounded-xl text-sm font-bold text-slate-700 shadow-sm focus:ring-indigo-500 focus:border-indigo-500">
                @foreach(range(1, 12) as $m)
                    <option value="{{ $m }}">{{ Carbon\Carbon::create()->month($m)->translatedFormat('F') }}</option>
                @endforeach
            </select>
            <select wire:model.live="tahun" class="bg-white border-slate-200 rounded-xl text-sm font-bold text-slate-700 shadow-sm focus:ring-indigo-500 focus:border-indigo-500">
                @foreach(range(date('Y'), date('Y')-2) as $y)
                    <option value="{{ $y }}">{{ $y }}</option>
                @endforeach
            </select>
        </div>
    </div>

    <!-- Stats Grid -->
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-6 mb-8">
        <div class="bg-white/80 backdrop-blur-xl p-8 rounded-3xl border border-white/50 shadow-xl shadow-slate-200/40 relative overflow-hidden">
            <div class="absolute -right-4 -bottom-4 opacity-5 text-emerald-600">
                <svg class="w-24 h-24" fill="currentColor" viewBox="0 0 24 24"><path d="M9 16.17L4.83 12l-1.42 1.41L9 19 21 7l-1.41-1.41z"/></svg>
            </div>
            <p class="text-slate-500 text-xs font-bold uppercase tracking-widest mb-2">Total Hadir</p>
            <h4 class="text-4xl font-black text-emerald-600">{{ $stats['hadir'] }}</h4>
            <p class="text-[10px] text-slate-400 font-bold mt-1 uppercase tracking-tighter">Hari di bulan ini</p>
        </div>
        <div class="bg-white/80 backdrop-blur-xl p-8 rounded-3xl border border-white/50 shadow-xl shadow-slate-200/40 relative overflow-hidden">
             <div class="absolute -right-4 -bottom-4 opacity-5 text-amber-600">
                <svg class="w-24 h-24" fill="currentColor" viewBox="0 0 24 24"><path d="M11.99 2C6.47 2 2 6.48 2 12s4.47 10 9.99 10C17.52 22 22 17.52 22 12S17.52 2 11.99 2zM12 20c-4.42 0-8-3.58-8-8s3.58-8 8-8 8 3.58 8 8-3.58 8-8 8zm.5-13H11v6l5.25 3.15.75-1.23-4.5-2.67z"/></svg>
            </div>
            <p class="text-slate-500 text-xs font-bold uppercase tracking-widest mb-2">Terlambat</p>
            <h4 class="text-4xl font-black text-amber-600">{{ $stats['terlambat'] }}</h4>
            <p class="text-[10px] text-slate-400 font-bold mt-1 uppercase tracking-tighter">Kali terlambat</p>
        </div>
        <div class="bg-white/80 backdrop-blur-xl p-8 rounded-3xl border border-white/50 shadow-xl shadow-slate-200/40 relative overflow-hidden">
             <div class="absolute -right-4 -bottom-4 opacity-5 text-rose-600">
                <svg class="w-24 h-24" fill="currentColor" viewBox="0 0 24 24"><path d="M19 6.41L17.59 5 12 10.59 6.41 5 5 6.41 10.59 12 5 17.59 6.41 19 12 13.41 17.59 19 19 17.59 13.41 12z"/></svg>
            </div>
            <p class="text-slate-500 text-xs font-bold uppercase tracking-widest mb-2">Izin / Sakit</p>
            <h4 class="text-4xl font-black text-rose-600">{{ $stats['izin'] }}</h4>
            <p class="text-[10px] text-slate-400 font-bold mt-1 uppercase tracking-tighter">Hari tidak masuk</p>
        </div>
    </div>

    <!-- Riwayat List -->
    <div class="space-y-4">
        @forelse($riwayat as $item)
            <div class="bg-white/70 backdrop-blur-md p-6 rounded-3xl border border-white/60 shadow-sm hover:shadow-md hover:translate-x-1 transition-all group">
                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                    <div class="flex items-center gap-4">
                        <div class="w-14 h-14 rounded-2xl {{ $item->status == 'hadir' ? 'bg-emerald-50 text-emerald-600' : 'bg-amber-50 text-amber-600' }} flex flex-col items-center justify-center border {{ $item->status == 'hadir' ? 'border-emerald-100' : 'border-amber-100' }}">
                            <span class="text-xs font-black">{{ Carbon\Carbon::parse($item->tanggal)->format('d') }}</span>
                            <span class="text-[8px] font-bold uppercase tracking-widest">{{ Carbon\Carbon::parse($item->tanggal)->translatedFormat('D') }}</span>
                        </div>
                        <div>
                            <div class="flex items-center gap-2">
                                <h5 class="font-black text-slate-800 tracking-tight">{{ Carbon\Carbon::parse($item->tanggal)->translatedFormat('d F Y') }}</h5>
                                @if($item->status == 'hadir')
                                    <span class="bg-emerald-500/10 text-emerald-600 text-[9px] px-2 py-0.5 rounded-full font-black uppercase tracking-widest border border-emerald-500/20">On Time</span>
                                @else
                                    <span class="bg-amber-500/10 text-amber-600 text-[9px] px-2 py-0.5 rounded-full font-black uppercase tracking-widest border border-amber-500/20">Late</span>
                                @endif
                            </div>
                            <p class="text-xs font-medium text-slate-500 mt-0.5">Masuk: {{ $item->jam_masuk }} • Pulang: {{ $item->jam_keluar ?? '--:--' }}</p>
                        </div>
                    </div>
                    <div class="flex items-center gap-6">
                        @if($item->terlambat > 0)
                            <div class="text-right">
                                <p class="text-[10px] font-bold text-slate-400 uppercase tracking-widest">Keterlambatan</p>
                                <p class="text-sm font-black text-rose-500">{{ $item->terlambat }} Menit</p>
                            </div>
                        @endif
                        <div class="h-10 w-px bg-slate-100 hidden sm:block"></div>
                        <a href="#" class="w-10 h-10 rounded-full bg-slate-50 flex items-center justify-center text-slate-400 group-hover:bg-indigo-600 group-hover:text-white transition-all">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" /></svg>
                        </a>
                    </div>
                </div>
            </div>
        @empty
            <div class="py-20 text-center bg-white/50 rounded-3xl border border-dashed border-slate-200">
                <svg class="w-16 h-16 text-slate-200 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" /></svg>
                <p class="text-slate-400 font-bold">Belum ada data presensi untuk bulan ini.</p>
            </div>
        @endforelse
    </div>
</div>
