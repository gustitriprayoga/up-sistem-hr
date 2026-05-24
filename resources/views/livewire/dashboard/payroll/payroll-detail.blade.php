
<div class="p-6 animate-fade-in-up">
    <!-- Header -->
    <div class="mb-8 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div class="flex items-center gap-4">
            <a href="{{ route('admin.payroll.proses') }}" class="p-3 rounded-2xl bg-white border border-slate-100 text-slate-400 hover:text-indigo-600 transition-all shadow-sm">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
            </a>
            <div>
                <h1 class="text-2xl sm:text-3xl font-black text-slate-800 uppercase tracking-tighter">Detail Penggajian</h1>
                <p class="text-slate-500 text-sm mt-1">Periode: <span class="font-bold text-indigo-600">{{ $listBulan[sprintf('%02d', $payroll->bulan)] }} {{ $payroll->tahun }}</span></p>
            </div>
        </div>
        <div class="flex items-center gap-3">
            @if($payroll->status === 'draft')
                <button wire:click="finalize" wire:confirm="Yakin ingin memfinalisasi payroll ini? Data tidak dapat diubah lagi."
                    class="px-6 py-3 bg-emerald-600 hover:bg-emerald-700 text-white rounded-2xl font-black uppercase tracking-widest text-xs shadow-lg shadow-emerald-600/20 transition-all flex items-center gap-2">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                    Finalisasi & Kunci
                </button>
            @endif
            <button class="px-6 py-3 bg-white border border-slate-200 text-slate-600 rounded-2xl font-black uppercase tracking-widest text-xs shadow-sm hover:bg-slate-50 transition-all flex items-center gap-2">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                Export Excel
            </button>
        </div>
    </div>

    <!-- Summary Cards -->
    <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8">
        <div class="bg-white p-6 rounded-[2rem] border border-slate-100 shadow-sm relative overflow-hidden group">
            <div class="absolute -right-4 -top-4 w-24 h-24 bg-indigo-50/50 rounded-full blur-3xl group-hover:bg-indigo-100/50 transition-all"></div>
            <div class="relative">
                <span class="text-[10px] font-black text-slate-400 uppercase tracking-widest block mb-1">Total Gaji Bersih</span>
                <div class="text-xl font-black text-slate-800 italic">Rp {{ number_format($details->sum('gaji_bersih'), 0, ',', '.') }}</div>
            </div>
        </div>
        <div class="bg-white p-6 rounded-[2rem] border border-slate-100 shadow-sm">
            <span class="text-[10px] font-black text-slate-400 uppercase tracking-widest block mb-1">Total Pegawai</span>
            <div class="text-xl font-black text-slate-800">{{ $payroll->details_count }} Orang</div>
        </div>
        <div class="bg-white p-6 rounded-[2rem] border border-slate-100 shadow-sm">
            <span class="text-[10px] font-black text-slate-400 uppercase tracking-widest block mb-1">Status</span>
            @php
                $colors = [
                    'draft' => 'bg-amber-100 text-amber-600',
                    'diproses' => 'bg-indigo-100 text-indigo-600',
                    'disetujui' => 'bg-emerald-100 text-emerald-600',
                    'dibayar' => 'bg-emerald-500 text-white',
                ];
            @endphp
            <div class="inline-flex mt-1 px-3 py-1 rounded-full text-[9px] font-black uppercase tracking-widest {{ $colors[$payroll->status] }}">
                {{ $payroll->status }}
            </div>
        </div>
        <div class="bg-white p-6 rounded-[2rem] border border-slate-100 shadow-sm">
            <span class="text-[10px] font-black text-slate-400 uppercase tracking-widest block mb-1">Pajak PPh21</span>
            <div class="text-xl font-black text-rose-500 italic">Rp {{ number_format($details->sum('pajak_pph21'), 0, ',', '.') }}</div>
        </div>
    </div>

    <!-- Main Content -->
    <div class="bg-white rounded-[2.5rem] border border-slate-100 overflow-hidden shadow-sm shadow-slate-200/50">
        <!-- Table Header / Search -->
        <div class="px-8 py-6 border-b border-slate-50 flex flex-col md:flex-row md:items-center justify-between gap-4">
            <h2 class="text-sm font-black text-slate-800 uppercase tracking-widest">Daftar Gaji Pegawai</h2>
            <div class="relative w-full md:w-72">
                <input wire:model.live="search" type="text" placeholder="Cari nama pegawai..." 
                    class="w-full bg-slate-50 border-transparent rounded-2xl pl-10 pr-4 py-2 text-xs font-bold focus:bg-white focus:ring-4 focus:ring-indigo-500/5 transition-all">
                <svg class="w-4 h-4 absolute left-3 top-2.5 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
            </div>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead class="bg-slate-50">
                    <tr>
                        <th class="px-8 py-4 text-[10px] font-black text-slate-400 uppercase tracking-widest">Pegawai</th>
                        <th class="px-8 py-4 text-[10px] font-black text-slate-400 uppercase tracking-widest">Gaji Pokok</th>
                        <th class="px-8 py-4 text-[10px] font-black text-slate-400 uppercase tracking-widest text-emerald-600">Pendapatan</th>
                        <th class="px-8 py-4 text-[10px] font-black text-slate-400 uppercase tracking-widest text-rose-600">Potongan</th>
                        <th class="px-8 py-4 text-[10px] font-black text-slate-400 uppercase tracking-widest italic">Gaji Bersih</th>
                        <th class="px-8 py-4 text-[10px] font-black text-slate-400 uppercase tracking-widest text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-50">
                    @forelse($details as $detail)
                        <tr class="hover:bg-slate-50/50 transition-colors group">
                            <td class="px-8 py-4">
                                <div class="flex items-center gap-3">
                                    <div class="w-10 h-10 rounded-2xl bg-indigo-50 flex items-center justify-center text-indigo-600 font-black text-xs">
                                        {{ substr($detail->userDetail->nama_lengkap, 0, 2) }}
                                    </div>
                                    <div class="flex flex-col">
                                        <span class="font-black text-slate-800 text-xs">{{ $detail->userDetail->nama_lengkap }}</span>
                                        <span class="text-[9px] font-bold text-slate-400 uppercase tracking-widest">NIK: {{ $detail->userDetail->nik }}</span>
                                    </div>
                                </div>
                            </td>
                            <td class="px-8 py-4 font-bold text-slate-600 text-xs">
                                Rp {{ number_format($detail->gaji_pokok, 0, ',', '.') }}
                            </td>
                            <td class="px-8 py-4">
                                <span class="text-xs font-black text-emerald-600 italic">Rp {{ number_format($detail->total_pendapatan, 0, ',', '.') }}</span>
                            </td>
                            <td class="px-8 py-4">
                                <span class="text-xs font-black text-rose-500 italic">Rp {{ number_format($detail->total_potongan, 0, ',', '.') }}</span>
                            </td>
                            <td class="px-8 py-4">
                                <div class="px-3 py-2 rounded-xl bg-slate-50 group-hover:bg-indigo-50 transition-all inline-block border border-transparent group-hover:border-indigo-100">
                                    <span class="text-xs font-black text-slate-800 italic">Rp {{ number_format($detail->gaji_bersih, 0, ',', '.') }}</span>
                                </div>
                            </td>
                            <td class="px-8 py-4 text-right">
                                <button class="p-2 rounded-xl bg-slate-100 hover:bg-indigo-600 text-slate-400 hover:text-white transition-all shadow-sm group/btn" title="Lihat Slip">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"/></svg>
                                </button>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-8 py-12 text-center text-slate-400 font-bold italic">Tidak ditemukan data pegawai.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        
        @if($details->hasPages())
            <div class="px-8 py-4 bg-slate-50 border-t border-slate-100">
                {{ $details->links() }}
            </div>
        @endif
    </div>
</div>
