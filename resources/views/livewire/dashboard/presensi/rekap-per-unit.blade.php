<div class="min-h-screen bg-gradient-to-br from-slate-50 via-indigo-50/30 to-slate-50 py-8 px-4 sm:px-6 lg:px-8">
    <div class="max-w-7xl mx-auto space-y-8">
        
        <!-- Header -->
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <h1 class="text-3xl font-black text-slate-900">Rekap Per Unit Kerja</h1>
                <p class="mt-1 text-sm text-slate-600">Statistik kehadiran per unit kerja/departemen</p>
            </div>
            
            <button wire:click="exportCsv" 
                    class="inline-flex items-center gap-2 px-6 py-3 bg-gradient-to-r from-emerald-600 to-emerald-700 text-white font-bold rounded-2xl hover:from-emerald-700 hover:to-emerald-800 transition-all duration-200 shadow-lg shadow-emerald-500/30">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                </svg>
                Export CSV
            </button>
        </div>

        <!-- Filter Section -->
        <div class="bg-white rounded-[2rem] shadow-xl shadow-slate-200/50 p-6">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                <!-- Search -->
                <div>
                    <label class="block text-[10px] font-black uppercase tracking-widest text-slate-700 mb-2">
                        Cari Unit Kerja
                    </label>
                    <input type="text" 
                           wire:model.live="search"
                           placeholder="Nama unit kerja..."
                           class="w-full px-4 py-3 rounded-2xl bg-slate-50 border-transparent focus:ring-4 focus:ring-indigo-500/5 focus:border-indigo-500 transition-all">
                </div>

                <!-- Bulan -->
                <div>
                    <label class="block text-[10px] font-black uppercase tracking-widest text-slate-700 mb-2">
                        Bulan
                    </label>
                    <select wire:model.live="bulan"
                            class="w-full px-4 py-3 rounded-2xl bg-slate-50 border-transparent focus:ring-4 focus:ring-indigo-500/5 focus:border-indigo-500 transition-all">
                        @for($i = 1; $i <= 12; $i++)
                            <option value="{{ $i }}">{{ \Carbon\Carbon::create()->month($i)->format('F') }}</option>
                        @endfor
                    </select>
                </div>

                <!-- Tahun -->
                <div>
                    <label class="block text-[10px] font-black uppercase tracking-widest text-slate-700 mb-2">
                        Tahun
                    </label>
                    <select wire:model.live="tahun"
                            class="w-full px-4 py-3 rounded-2xl bg-slate-50 border-transparent focus:ring-4 focus:ring-indigo-500/5 focus:border-indigo-500 transition-all">
                        @for($y = date('Y'); $y >= date('Y') - 5; $y--)
                            <option value="{{ $y }}">{{ $y }}</option>
                        @endfor
                    </select>
                </div>
            </div>
        </div>

        <!-- Stats Cards -->
        <div class="grid grid-cols-1 md:grid-cols-4 gap-6">
            <div class="bg-gradient-to-br from-blue-500 to-blue-600 rounded-[2rem] p-6 text-white shadow-xl shadow-blue-500/30">
                <div class="text-[10px] font-black uppercase tracking-widest opacity-90 mb-2">Total Pegawai</div>
                <div class="text-4xl font-black">{{ number_format($stats['total_pegawai']) }}</div>
            </div>

            <div class="bg-gradient-to-br from-emerald-500 to-emerald-600 rounded-[2rem] p-6 text-white shadow-xl shadow-emerald-500/30">
                <div class="text-[10px] font-black uppercase tracking-widest opacity-90 mb-2">Total Hadir</div>
                <div class="text-4xl font-black">{{ number_format($stats['total_hadir']) }}</div>
            </div>

            <div class="bg-gradient-to-br from-amber-500 to-amber-600 rounded-[2rem] p-6 text-white shadow-xl shadow-amber-500/30">
                <div class="text-[10px] font-black uppercase tracking-widest opacity-90 mb-2">Total Terlambat</div>
                <div class="text-4xl font-black">{{ number_format($stats['total_terlambat']) }}</div>
            </div>

            <div class="bg-gradient-to-br from-purple-500 to-purple-600 rounded-[2rem] p-6 text-white shadow-xl shadow-purple-500/30">
                <div class="text-[10px] font-black uppercase tracking-widest opacity-90 mb-2">Total Izin</div>
                <div class="text-4xl font-black">{{ number_format($stats['total_izin']) }}</div>
            </div>
        </div>

        <!-- Table -->
        <div class="bg-white rounded-[2rem] shadow-xl shadow-slate-200/50 overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full">
                    <thead class="bg-gradient-to-r from-slate-50 to-slate-100">
                        <tr>
                            <th class="px-6 py-4 text-left text-[10px] font-black uppercase tracking-widest text-slate-700">No</th>
                            <th class="px-6 py-4 text-left text-[10px] font-black uppercase tracking-widest text-slate-700">Unit Kerja</th>
                            <th class="px-6 py-4 text-center text-[10px] font-black uppercase tracking-widest text-slate-700">Pegawai</th>
                            <th class="px-6 py-4 text-center text-[10px] font-black uppercase tracking-widest text-slate-700">Hadir</th>
                            <th class="px-6 py-4 text-center text-[10px] font-black uppercase tracking-widest text-slate-700">Terlambat</th>
                            <th class="px-6 py-4 text-center text-[10px] font-black uppercase tracking-widest text-slate-700">Izin</th>
                            <th class="px-6 py-4 text-center text-[10px] font-black uppercase tracking-widest text-slate-700">Sakit</th>
                            <th class="px-6 py-4 text-center text-[10px] font-black uppercase tracking-widest text-slate-700">Cuti</th>
                            <th class="px-6 py-4 text-center text-[10px] font-black uppercase tracking-widest text-slate-700">Alpha</th>
                            <th class="px-6 py-4 text-center text-[10px] font-black uppercase tracking-widest text-slate-700">Kehadiran</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse($rekapData as $index => $item)
                            <tr class="hover:bg-slate-50 transition-colors">
                                <td class="px-6 py-4 text-sm text-slate-600">{{ $index + 1 }}</td>
                                <td class="px-6 py-4">
                                    <div class="font-bold text-slate-900">{{ $item['unit']->nama }}</div>
                                </td>
                                <td class="px-6 py-4 text-center">
                                    <span class="inline-flex items-center justify-center w-10 h-10 rounded-xl bg-slate-100 text-slate-900 font-bold">
                                        {{ $item['total_pegawai'] }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 text-center">
                                    <span class="inline-flex items-center justify-center w-10 h-10 rounded-xl bg-emerald-100 text-emerald-900 font-bold">
                                        {{ $item['total_hadir'] }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 text-center">
                                    <span class="inline-flex items-center justify-center w-10 h-10 rounded-xl bg-amber-100 text-amber-900 font-bold">
                                        {{ $item['total_terlambat'] }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 text-center">
                                    <span class="inline-flex items-center justify-center w-10 h-10 rounded-xl bg-blue-100 text-blue-900 font-bold">
                                        {{ $item['total_izin'] }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 text-center">
                                    <span class="inline-flex items-center justify-center w-10 h-10 rounded-xl bg-purple-100 text-purple-900 font-bold">
                                        {{ $item['total_sakit'] }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 text-center">
                                    <span class="inline-flex items-center justify-center w-10 h-10 rounded-xl bg-indigo-100 text-indigo-900 font-bold">
                                        {{ $item['total_cuti'] }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 text-center">
                                    <span class="inline-flex items-center justify-center w-10 h-10 rounded-xl bg-red-100 text-red-900 font-bold">
                                        {{ $item['total_alpha'] }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 text-center">
                                    <div class="flex items-center justify-center gap-2">
                                        <div class="w-24 h-2 bg-slate-100 rounded-full overflow-hidden">
                                            <div class="h-full bg-gradient-to-r from-emerald-500 to-emerald-600 rounded-full transition-all duration-500"
                                                 style="width: {{ $item['persentase'] }}%"></div>
                                        </div>
                                        <span class="text-sm font-bold text-slate-900">{{ number_format($item['persentase'], 1) }}%</span>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="10" class="px-6 py-12 text-center text-slate-500">
                                    <div class="flex flex-col items-center gap-2">
                                        <svg class="w-12 h-12 text-slate-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                                        </svg>
                                        <p class="font-bold">Tidak ada data</p>
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

    </div>
</div>
