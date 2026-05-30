<div class="p-6 animate-fade-in-up" x-data="{ showEvalModal: @entangle('showEvalModal') }">
    <!-- Header -->
    <div class="mb-8 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h1 class="text-2xl sm:text-3xl font-black text-slate-800 uppercase tracking-tighter">Evaluasi Kinerja</h1>
            <p class="text-slate-500 text-sm mt-1">Pantau dan catat realisasi capaian SKP Anda Tahun {{ $tahun }}</p>
        </div>
        <div class="flex items-center gap-3">
            <select wire:model.live="tahun" class="bg-white border border-slate-200 rounded-2xl px-5 py-3 text-sm font-bold shadow-sm focus:ring-4 focus:ring-indigo-500/10 outline-none transition-all">
                @for($y = date('Y'); $y >= date('Y') - 5; $y--)
                    <option value="{{ $y }}">{{ $y }}</option>
                @endfor
            </select>
        </div>
    </div>

    <!-- Target Cards Grid -->
    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        @forelse($targets as $item)
            <div class="bg-white rounded-[2.5rem] border border-slate-100 p-8 shadow-sm hover:shadow-xl hover:shadow-indigo-500/5 transition-all group relative overflow-hidden">
                <div class="absolute -right-8 -top-8 w-28 h-28 bg-indigo-50/50 rounded-full blur-3xl group-hover:bg-indigo-100/60 transition-all duration-700"></div>
                <div class="relative">
                    <!-- Status badge -->
                    <div class="flex items-start justify-between mb-5">
                        <span class="px-3 py-1 rounded-lg text-[9px] font-black uppercase tracking-widest
                            {{ $item->status === 'approved' ? 'bg-emerald-100 text-emerald-600' : 'bg-amber-100 text-amber-600' }}">
                            {{ $item->status }}
                        </span>
                        @if($item->kinerja)
                            <div class="text-right">
                                <div class="text-2xl font-black text-indigo-600 italic">{{ number_format($item->kinerja->nilai_capaian ?? 0, 1) }}</div>
                                <div class="text-[9px] font-bold text-slate-400 uppercase tracking-widest">Nilai Capaian</div>
                            </div>
                        @endif
                    </div>

                    <h3 class="text-lg font-black text-slate-800 uppercase tracking-tight mb-2">{{ $item->judul_target }}</h3>
                    <p class="text-xs text-slate-500 font-bold mb-6">{{ Str::limit($item->deskripsi, 60) }}</p>

                    <!-- Progress Bar -->
                    @if($item->kinerja)
                        @php $pct = min(100, ($item->kinerja->realisasi_kuantitas / max(1, $item->target_kuantitas)) * 100); @endphp
                        <div class="mb-6">
                            <div class="flex justify-between items-center mb-2">
                                <span class="text-[9px] font-black text-slate-400 uppercase tracking-widest">Capaian Volume</span>
                                <span class="text-[10px] font-black text-indigo-600">{{ $item->kinerja->realisasi_kuantitas }} / {{ $item->target_kuantitas }} {{ $item->satuan_kuantitas }}</span>
                            </div>
                            <div class="w-full bg-slate-100 rounded-full h-2.5">
                                <div class="bg-gradient-to-r from-indigo-500 to-purple-600 h-2.5 rounded-full transition-all duration-700"
                                    style="width: {{ $pct }}%"></div>
                            </div>
                        </div>
                    @else
                        <div class="mb-6 p-4 bg-slate-50 rounded-2xl border border-dashed border-slate-200 text-center">
                            <p class="text-xs font-bold text-slate-400 italic">Belum ada data evaluasi untuk target ini.</p>
                        </div>
                    @endif

                    <!-- Target Details -->
                    <div class="grid grid-cols-2 gap-3 mb-6">
                        <div class="p-3 rounded-xl bg-slate-50">
                            <p class="text-[9px] font-black text-slate-400 uppercase tracking-widest mb-1">Target Volume</p>
                            <p class="text-sm font-black text-slate-800">{{ $item->target_kuantitas }} <span class="text-xs font-bold text-slate-400">{{ $item->satuan_kuantitas }}</span></p>
                        </div>
                        <div class="p-3 rounded-xl bg-slate-50">
                            <p class="text-[9px] font-black text-slate-400 uppercase tracking-widest mb-1">Target Kualitas</p>
                            <p class="text-sm font-black text-slate-800">{{ $item->target_kualitas }}%</p>
                        </div>
                    </div>

                    <!-- Umpan Balik -->
                    @if($item->kinerja?->umpan_balik_atasan)
                        <div class="mb-6 p-4 bg-indigo-50 rounded-2xl">
                            <p class="text-[9px] font-black text-indigo-400 uppercase tracking-widest mb-1">Umpan Balik Atasan</p>
                            <p class="text-xs font-bold text-indigo-700 leading-relaxed">{{ $item->kinerja->umpan_balik_atasan }}</p>
                        </div>
                    @endif

                    <button wire:click="openEval('{{ $item->id }}')"
                        class="w-full py-4 bg-slate-900 hover:bg-indigo-600 text-white rounded-[1.5rem] font-black uppercase tracking-widest text-[10px] transition-all duration-300 shadow-lg shadow-slate-900/10">
                        {{ $item->kinerja ? '✏ Perbarui Evaluasi' : '+ Input Realisasi' }}
                    </button>
                </div>
            </div>
        @empty
            <div class="col-span-2 py-24 text-center bg-white rounded-[2.5rem] border border-slate-100">
                <div class="w-20 h-20 bg-slate-100 rounded-[2rem] flex items-center justify-center mx-auto mb-4">
                    <svg class="w-10 h-10 text-slate-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                </div>
                <h3 class="text-xl font-black text-slate-400 uppercase tracking-tighter mb-2">Belum Ada Target SKP</h3>
                <p class="text-sm text-slate-400 font-bold mb-6">Buat target SKP terlebih dahulu melalui menu <a href="{{ route('admin.kinerja.skp') }}" class="text-indigo-600 underline">Target SKP</a>.</p>
            </div>
        @endforelse
    </div>

    {{ $targets->links() }}

    <!-- Eval Modal -->
    <template x-teleport="body">
        <div x-show="showEvalModal" class="fixed inset-0 z-[999] flex items-center justify-center p-6 bg-slate-950/70 backdrop-blur-md" x-cloak style="display: none;">
            <div class="bg-white rounded-[3rem] shadow-2xl w-full max-w-lg overflow-hidden border border-white/20" @click.away="showEvalModal = false">
                <div class="px-8 py-6 border-b border-slate-100 flex items-center justify-between bg-slate-50/50">
                    <h3 class="text-xl font-black text-slate-800 uppercase tracking-tighter">Input Realisasi</h3>
                    <button @click="showEvalModal = false" class="text-slate-400 hover:text-slate-600 transition-colors">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                    </button>
                </div>
                <div class="p-8 space-y-5">
                    <div>
                        <label class="block text-[10px] font-black text-slate-400 uppercase tracking-widest mb-2">Realisasi Kuantitas</label>
                        <input wire:model="realisasi_kuantitas" type="number" class="w-full bg-slate-50 border-none rounded-2xl px-5 py-3 text-sm font-bold focus:ring-4 focus:ring-indigo-500/10 transition-all">
                        @error('realisasi_kuantitas') <p class="text-xs text-rose-500 mt-1 font-bold">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label class="block text-[10px] font-black text-slate-400 uppercase tracking-widest mb-2">Realisasi Kualitas (0-100%)</label>
                        <input wire:model="realisasi_kualitas" type="number" min="0" max="100" class="w-full bg-slate-50 border-none rounded-2xl px-5 py-3 text-sm font-bold focus:ring-4 focus:ring-indigo-500/10 transition-all">
                    </div>
                    <div>
                        <label class="block text-[10px] font-black text-slate-400 uppercase tracking-widest mb-2">Umpan Balik Atasan</label>
                        <textarea wire:model="umpan_balik" rows="3" class="w-full bg-slate-50 border-none rounded-2xl px-5 py-3 text-sm font-bold focus:ring-4 focus:ring-indigo-500/10 transition-all" placeholder="Catatan dari atasan..."></textarea>
                    </div>
                </div>
                <div class="px-8 py-6 bg-slate-50/50 border-t border-slate-100 flex justify-end gap-3">
                    <button type="button" @click="showEvalModal = false" class="px-6 py-3 text-xs font-black text-slate-400 uppercase tracking-widest hover:text-slate-600 transition-colors">Batal</button>
                    <button wire:click="saveEval" class="px-8 py-3 bg-indigo-600 hover:bg-indigo-700 text-white rounded-2xl font-black uppercase tracking-widest text-xs shadow-lg shadow-indigo-600/20 transition-all">Simpan Evaluasi</button>
                </div>
            </div>
        </div>
    </template>
</div>
