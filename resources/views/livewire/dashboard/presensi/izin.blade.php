
<div class="animate-fade-in-up">
    <!-- Header -->
    <div class="mb-8">
        <h2 class="text-2xl sm:text-3xl font-black text-slate-800 tracking-tight">Pengajuan Izin / Sakit</h2>
        <p class="text-slate-500 font-medium mt-1">Ajukan ketidakhadiran Anda secara resmi melalui sistem.</p>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        <!-- Form Section -->
        <div class="lg:col-span-1">
            <div class="bg-white/80 backdrop-blur-xl border border-white/50 p-8 rounded-3xl shadow-xl shadow-slate-200/40">
                <form wire:submit.prevent="submit" class="space-y-6">
                    <div>
                        <label class="block text-xs font-black text-slate-500 uppercase tracking-widest mb-2">Jenis Pengajuan</label>
                        <select wire:model="kategori" class="w-full bg-slate-50 border-transparent rounded-xl text-sm font-bold focus:bg-white focus:ring-indigo-500 focus:border-indigo-500 transition-all">
                            <option value="izin">Izin Keperluan Pribadi</option>
                            <option value="sakit">Sakit (Dengan Surat Dokter)</option>
                            <option value="cuti">Cuti Tahunan</option>
                            <option value="dinas_luar">Dinas Luar</option>
                            <option value="wfh">Work From Home (WFH)</option>
                        </select>
                    </div>

                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs font-black text-slate-500 uppercase tracking-widest mb-2">Tgl Mulai</label>
                            <input type="date" wire:model="tanggal_mulai" class="w-full bg-slate-50 border-transparent rounded-xl text-sm font-bold focus:bg-white focus:ring-indigo-500 focus:border-indigo-500 transition-all">
                        </div>
                        <div>
                            <label class="block text-xs font-black text-slate-500 uppercase tracking-widest mb-2">Tgl Selesai</label>
                            <input type="date" wire:model="tanggal_selesai" class="w-full bg-slate-50 border-transparent rounded-xl text-sm font-bold focus:bg-white focus:ring-indigo-500 focus:border-indigo-500 transition-all">
                        </div>
                    </div>

                    <div>
                        <label class="block text-xs font-black text-slate-500 uppercase tracking-widest mb-2">Alasan / Keterangan</label>
                        <textarea wire:model="keterangan" rows="3" class="w-full bg-slate-50 border-transparent rounded-xl text-sm font-medium focus:bg-white focus:ring-indigo-500 focus:border-indigo-500 transition-all" placeholder="Jelaskan alasan pengajuan Anda..."></textarea>
                        @error('keterangan') <span class="text-rose-500 text-[10px] font-bold">{{ $message }}</span> @enderror
                    </div>

                    <div>
                        <label class="block text-xs font-black text-slate-500 uppercase tracking-widest mb-2">Lampiran (Wajib: JPG, PNG, PDF, DOC)</label>
                        <div class="relative group">
                            <input type="file" wire:model="lampiran" class="absolute inset-0 w-full h-full opacity-0 cursor-pointer z-10">
                            <div class="bg-slate-50 border-2 border-dashed border-slate-200 rounded-2xl p-6 text-center group-hover:border-indigo-400 transition-all">
                                @if($lampiran)
                                    <p class="text-xs font-bold text-indigo-600 truncate">{{ $lampiran->getClientOriginalName() }}</p>
                                @else
                                    <svg class="w-8 h-8 text-slate-300 mx-auto mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a2 2 0 002 2h12a2 2 0 002-2v-1m-4-8l-4-4m0 0L8 8m4-4v12" /></svg>
                                    <p class="text-[10px] font-bold text-slate-400">Klik untuk upload bukti (Surat Dokter/Dokumen)</p>
                                    <p class="text-[8px] text-slate-400 mt-1 uppercase tracking-tighter">Format: JPG, PNG, PDF, DOC (Maks 5MB)</p>
                                @endif
                            </div>
                        </div>
                        @error('lampiran') <span class="text-rose-500 text-[10px] font-bold">{{ $message }}</span> @enderror
                    </div>

                    <button type="submit" class="w-full bg-indigo-600 text-white font-black py-4 rounded-2xl shadow-lg shadow-indigo-600/20 hover:bg-indigo-700 transition-all flex items-center justify-center gap-2">
                        <span wire:loading.remove>Kirim Pengajuan</span>
                        <span wire:loading class="animate-spin h-5 w-5 border-2 border-white border-t-transparent rounded-full"></span>
                    </button>
                </form>
            </div>
        </div>

        <!-- History Section -->
        <div class="lg:col-span-2">
            <div class="bg-white/80 backdrop-blur-xl border border-white/50 p-8 rounded-3xl shadow-xl shadow-slate-200/40 min-h-full">
                <h3 class="text-xl font-black text-slate-800 mb-6">Status Pengajuan Terakhir</h3>
                
                <div class="space-y-4">
                    @forelse($riwayatIzin as $item)
                        <div class="flex items-center justify-between p-4 rounded-2xl bg-slate-50 border border-slate-100">
                            <div class="flex items-center gap-4">
                                <div class="w-12 h-12 rounded-xl flex items-center justify-center font-black text-xs uppercase
                                    {{ $item->status == 'sakit' ? 'bg-rose-100 text-rose-600' : 'bg-amber-100 text-amber-600' }}">
                                    {{ substr($item->status, 0, 1) }}
                                </div>
                                <div>
                                    <h5 class="text-sm font-black text-slate-800 capitalize">{{ $item->status }}</h5>
                                    <p class="text-[10px] font-bold text-slate-500">{{ Carbon\Carbon::parse($item->tanggal)->translatedFormat('d F Y') }}</p>
                                </div>
                            </div>
                            <div class="flex items-center gap-4">
                                @if($item->diverifikasi)
                                    <span class="px-3 py-1 rounded-full bg-emerald-100 text-emerald-700 text-[9px] font-black uppercase tracking-widest">Disetujui</span>
                                @else
                                    <span class="px-3 py-1 rounded-full bg-slate-200 text-slate-500 text-[9px] font-black uppercase tracking-widest">Pending</span>
                                @endif
                                <button class="text-slate-400 hover:text-indigo-600 transition-all">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
                                </button>
                            </div>
                        </div>
                    @empty
                        <div class="py-20 text-center border-2 border-dashed border-slate-100 rounded-3xl">
                            <p class="text-slate-400 font-bold">Belum ada riwayat pengajuan.</p>
                        </div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
</div>
