<div class="min-h-screen bg-gradient-to-br from-slate-50 via-amber-50/30 to-slate-50 py-8 px-4 sm:px-6 lg:px-8">
    <div class="max-w-7xl mx-auto space-y-8">
        
        <!-- Header -->
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <h1 class="text-3xl font-black text-slate-900">Laporan Keterlambatan</h1>
                <p class="mt-1 text-sm text-slate-600">Ranking dan statistik keterlambatan pegawai</p>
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
                        Cari Pegawai
                    </label>
                    <input type="text" 
                           wire:model.live="search"
                           placeholder="Nama pegawai..."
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
            <div class="bg-gradient-to-br from-amber-500 to-amber-600 rounded-[2rem] p-6 text-white shadow-xl shadow-amber-500/30">
                <div class="text-[10px] font-black uppercase tracking-widest opacity-90 mb-2">Pegawai Terlambat</div>
                <div class="text-4xl font-black">{{ number_format($stats['total_pegawai']) }}</div>
            </div>

            <div class="bg-gradient-to-br from-orange-500 to-orange-600 rounded-[2rem] p-6 text-white shadow-xl shadow-orange-500/30">
                <div class="text-[10px] font-black uppercase tracking-widest opacity-90 mb-2">Total Frekuensi</div>
                <div class="text-4xl font-black">{{ number_format($stats['total_frekuensi']) }}</div>
            </div>

            <div class="bg-gradient-to-br from-red-500 to-red-600 rounded-[2rem] p-6 text-white shadow-xl shadow-red-500/30">
                <div class="text-[10px] font-black uppercase tracking-widest opacity-90 mb-2">Total Menit</div>
                <div class="text-4xl font-black">{{ number_format($stats['total_menit']) }}</div>
            </div>

            <div class="bg-gradient-to-br from-rose-500 to-rose-600 rounded-[2rem] p-6 text-white shadow-xl shadow-rose-500/30">
                <div class="text-[10px] font-black uppercase tracking-widest opacity-90 mb-2">Total Denda</div>
                <div class="text-4xl font-black">Rp {{ number_format($stats['total_denda'], 0, ',', '.') }}</div>
            </div>
        </div>

        <!-- Table -->
        <div class="bg-white rounded-[2rem] shadow-xl shadow-slate-200/50 overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full">
                    <thead class="bg-gradient-to-r from-slate-50 to-slate-100">
                        <tr>
                            <th class="px-6 py-4 text-left text-[10px] font-black uppercase tracking-widest text-slate-700">Rank</th>
                            <th class="px-6 py-4 text-left text-[10px] font-black uppercase tracking-widest text-slate-700">Nama Pegawai</th>
                            <th class="px-6 py-4 text-left text-[10px] font-black uppercase tracking-widest text-slate-700">NIP/NIDN</th>
                            <th class="px-6 py-4 text-left text-[10px] font-black uppercase tracking-widest text-slate-700">Unit Kerja</th>
                            <th class="px-6 py-4 text-center text-[10px] font-black uppercase tracking-widest text-slate-700">Frekuensi</th>
                            <th class="px-6 py-4 text-center text-[10px] font-black uppercase tracking-widest text-slate-700">Total Menit</th>
                            <th class="px-6 py-4 text-center text-[10px] font-black uppercase tracking-widest text-slate-700">Rata-rata</th>
                            <th class="px-6 py-4 text-right text-[10px] font-black uppercase tracking-widest text-slate-700">Denda</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse($laporanData as $index => $item)
                            <tr class="hover:bg-slate-50 transition-colors">
                                <td class="px-6 py-4">
                                    @if($index + 1 <= 3)
                                        <div class="flex items-center gap-2">
                                            <span class="inline-flex items-center justify-center w-8 h-8 rounded-xl 
                                                {{ $index + 1 == 1 ? 'bg-gradient-to-br from-yellow-400 to-yellow-500 text-white' : '' }}
                                                {{ $index + 1 == 2 ? 'bg-gradient-to-br from-slate-300 to-slate-400 text-white' : '' }}
                                                {{ $index + 1 == 3 ? 'bg-gradient-to-br from-amber-600 to-amber-700 text-white' : '' }}
                                                font-black text-sm shadow-lg">
                                                {{ $index + 1 }}
                                            </span>
                                            @if($index + 1 == 1)
                                                <svg class="w-5 h-5 text-yellow-500" fill="currentColor" viewBox="0 0 20 20">
                                                    <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z" />
                                                </svg>
                                            @endif
                                        </div>
                                    @else
                                        <span class="inline-flex items-center justify-center w-8 h-8 rounded-xl bg-slate-100 text-slate-600 font-bold text-sm">
                                            {{ $index + 1 }}
                                        </span>
                                    @endif
                                </td>
                                <td class="px-6 py-4">
                                    <div class="font-bold text-slate-900">{{ $item['nama'] }}</div>
                                </td>
                                <td class="px-6 py-4 text-sm text-slate-600">{{ $item['nip'] }}</td>
                                <td class="px-6 py-4 text-sm text-slate-600">{{ $item['unit_kerja'] }}</td>
                                <td class="px-6 py-4 text-center">
                                    <span class="inline-flex items-center justify-center px-3 py-1 rounded-xl bg-amber-100 text-amber-900 font-bold text-sm">
                                        {{ $item['frekuensi'] }}x
                                    </span>
                                </td>
                                <td class="px-6 py-4 text-center">
                                    <span class="inline-flex items-center justify-center px-3 py-1 rounded-xl bg-red-100 text-red-900 font-bold text-sm">
                                        {{ number_format($item['total_menit']) }} menit
                                    </span>
                                </td>
                                <td class="px-6 py-4 text-center text-sm text-slate-600">
                                    {{ number_format($item['rata_rata'], 1) }} menit
                                </td>
                                <td class="px-6 py-4 text-right">
                                    <span class="font-bold text-rose-600">
                                        Rp {{ number_format($item['denda'], 0, ',', '.') }}
                                    </span>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="px-6 py-12 text-center text-slate-500">
                                    <div class="flex flex-col items-center gap-2">
                                        <svg class="w-12 h-12 text-slate-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                                        </svg>
                                        <p class="font-bold">Tidak ada data keterlambatan</p>
                                        <p class="text-sm">Semua pegawai tepat waktu! 🎉</p>
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <!-- Pagination -->
            @if($totalPages > 1)
                <div class="px-6 py-4 border-t border-slate-100 flex items-center justify-between">
                    <div class="text-sm text-slate-600">
                        Halaman {{ $this->getPage() }} dari {{ $totalPages }}
                    </div>
                    <div class="flex gap-2">
                        @if($this->getPage() > 1)
                            <button wire:click="previousPage" 
                                    class="px-4 py-2 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 font-bold transition-colors">
                                Sebelumnya
                            </button>
                        @endif
                        
                        @if($this->getPage() < $totalPages)
                            <button wire:click="nextPage" 
                                    class="px-4 py-2 rounded-xl bg-indigo-600 hover:bg-indigo-700 text-white font-bold transition-colors">
                                Selanjutnya
                            </button>
                        @endif
                    </div>
                </div>
            @endif
        </div>

    </div>
</div>
