<div class="p-6">
    <div class="mb-8">
        <h1 class="text-2xl font-black text-slate-800 uppercase tracking-tighter">Penugasan Jadwal Pegawai</h1>
        <p class="text-slate-500 text-sm">Tugaskan shift kerja ke pegawai secara individu atau massal.</p>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-4 gap-8">
        <!-- Configuration Section -->
        <div class="lg:col-span-1 space-y-6">
            <div class="bg-white rounded-3xl shadow-sm border border-slate-100 p-6 sticky top-6">
                <h2 class="text-lg font-bold text-slate-800 mb-6 flex items-center gap-2">
                    <div class="w-8 h-8 rounded-lg bg-indigo-600 flex items-center justify-center">
                        <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                    </div>
                    Konfigurasi Tugas
                </h2>

                <div class="space-y-4">
                    <div>
                        <label class="block text-xs font-black text-slate-500 uppercase tracking-widest mb-2">Pilih Jadwal (Shift)</label>
                        <select wire:model="selectedJadwal" class="w-full bg-slate-50 border-0 rounded-2xl px-4 py-3 text-sm focus:ring-2 focus:ring-indigo-500 transition-all">
                            <option value="">-- Pilih Shift --</option>
                            @foreach($jadwals as $j)
                                <option value="{{ $j->id }}">{{ $j->nama }} ({{ substr($j->jam_masuk, 0, 5) }} - {{ substr($j->jam_keluar, 0, 5) }})</option>
                            @endforeach
                        </select>
                        @error('selectedJadwal') <span class="text-rose-500 text-[10px] font-bold mt-1">{{ $message }}</span> @enderror
                    </div>

                    <div>
                        <label class="block text-xs font-black text-slate-500 uppercase tracking-widest mb-2">Tanggal Mulai</label>
                        <input wire:model="startDate" type="date" class="w-full bg-slate-50 border-0 rounded-2xl px-4 py-3 text-sm focus:ring-2 focus:ring-indigo-500 transition-all">
                        @error('startDate') <span class="text-rose-500 text-[10px] font-bold mt-1">{{ $message }}</span> @enderror
                    </div>

                    <div>
                        <label class="block text-xs font-black text-slate-500 uppercase tracking-widest mb-2">Tanggal Berakhir</label>
                        <input wire:model="endDate" type="date" class="w-full bg-slate-50 border-0 rounded-2xl px-4 py-3 text-sm focus:ring-2 focus:ring-indigo-500 transition-all">
                        @error('endDate') <span class="text-rose-500 text-[10px] font-bold mt-1">{{ $message }}</span> @enderror
                    </div>

                    <div class="p-4 bg-indigo-50 rounded-2xl border border-indigo-100 mt-6">
                        <p class="text-[10px] font-bold text-indigo-700 uppercase tracking-widest mb-1">Terpilih</p>
                        <p class="text-2xl font-black text-indigo-800">{{ count($selectedPegawai) }} <span class="text-sm font-medium">Pegawai</span></p>
                    </div>

                    <button wire:click="assignJadwal" class="w-full bg-indigo-600 text-white font-bold py-4 rounded-2xl hover:bg-indigo-700 transition-all shadow-lg shadow-indigo-600/20 text-sm mt-4 flex items-center justify-center gap-2">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                        Tugaskan Sekarang
                    </button>
                    @error('selectedPegawai') <p class="text-rose-500 text-[10px] font-black text-center mt-2 uppercase tracking-tighter">{{ $message }}</p> @enderror
                </div>
            </div>
        </div>

        <!-- Selection Section -->
        <div class="lg:col-span-3">
            <div class="bg-white rounded-3xl shadow-sm border border-slate-100 overflow-hidden">
                <div class="p-6 border-b border-slate-50 flex flex-wrap items-center justify-between gap-4">
                    <div class="relative flex-1 min-w-[300px]">
                        <span class="absolute left-4 top-1/2 -translate-y-1/2 text-slate-400">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                        </span>
                        <input wire:model.live="search" type="text" class="w-full bg-slate-50 border-0 rounded-2xl pl-11 pr-4 py-3 text-sm focus:ring-2 focus:ring-indigo-500 transition-all" placeholder="Cari nama atau NIP pegawai...">
                    </div>

                    <div class="flex items-center gap-2">
                        <select wire:model.live="filterUnit" class="bg-slate-50 border-0 rounded-2xl px-4 py-3 text-sm focus:ring-2 focus:ring-indigo-500 transition-all font-bold text-slate-600">
                            <option value="">Semua Unit Kerja</option>
                            @foreach($units as $unit)
                                <option value="{{ $unit }}">{{ $unit }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr class="bg-slate-50/50">
                                <th class="px-6 py-4 w-10">
                                    <input type="checkbox" class="rounded border-slate-300 text-indigo-600 focus:ring-indigo-500" onclick="alert('Gunakan centang pada baris pegawai untuk memilih.')" disabled>
                                </th>
                                <th class="px-6 py-4 text-[10px] font-black text-slate-500 uppercase tracking-widest">Pegawai</th>
                                <th class="px-6 py-4 text-[10px] font-black text-slate-500 uppercase tracking-widest">Unit Kerja</th>
                                <th class="px-6 py-4 text-[10px] font-black text-slate-500 uppercase tracking-widest">Status</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-50">
                            @forelse($listPegawai as $pegawai)
                                <tr class="hover:bg-slate-50/50 transition-all @if(in_array($pegawai->id, $selectedPegawai)) bg-indigo-50/30 @endif">
                                    <td class="px-6 py-4">
                                        <input type="checkbox" wire:model.live="selectedPegawai" value="{{ $pegawai->id }}" class="rounded-lg border-slate-300 text-indigo-600 focus:ring-indigo-500 w-5 h-5 cursor-pointer">
                                    </td>
                                    <td class="px-6 py-4">
                                        <div class="flex items-center gap-3">
                                            <div class="w-10 h-10 rounded-xl bg-indigo-100 flex items-center justify-center text-indigo-700 font-black text-sm">
                                                {{ substr($pegawai->user->name, 0, 1) }}
                                            </div>
                                            <div>
                                                <p class="text-sm font-bold text-slate-800">{{ $pegawai->user->name }}</p>
                                                <p class="text-[10px] font-medium text-slate-400 tracking-wider">{{ $pegawai->user->username }}</p>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="px-6 py-4 text-sm font-bold text-slate-600">
                                        {{ $pegawai->detailPegawai->unit_kerja ?? '-' }}
                                    </td>
                                    <td class="px-6 py-4">
                                        <span class="px-3 py-1 rounded-full bg-slate-100 text-slate-500 text-[9px] font-black uppercase tracking-widest">Aktif</span>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="px-6 py-12 text-center text-slate-400">
                                        Tidak ada pegawai ditemukan.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <div class="p-6 border-t border-slate-50">
                    {{ $listPegawai->links() }}
                </div>
            </div>
        </div>
    </div>
</div>
