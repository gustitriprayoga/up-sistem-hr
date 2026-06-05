<div class="p-6 animate-fade-in-up">
    <!-- Header -->
    <div class="mb-8 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h1 class="text-2xl sm:text-3xl font-black text-slate-800 uppercase tracking-tighter">Manajemen Rekening Bank</h1>
            <p class="text-slate-500 text-sm mt-1">Kelola data rekening bank seluruh pegawai untuk transfer gaji</p>
        </div>
    </div>

    <!-- Statistics Card -->
    <div class="bg-gradient-to-br from-indigo-50 to-purple-50 border border-indigo-200 rounded-[2rem] p-6 mb-8">
        <div class="flex items-start justify-between mb-4">
            <div>
                <h3 class="text-sm font-black text-indigo-900 uppercase tracking-widest flex items-center gap-2">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/></svg>
                    Statistik Kelengkapan Data
                </h3>
            </div>
            <div class="px-4 py-2 bg-indigo-600 text-white rounded-xl">
                <span class="text-2xl font-black">{{ $stats['percentage'] }}%</span>
            </div>
        </div>
        
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
            <div class="bg-white/60 backdrop-blur rounded-xl p-4">
                <span class="text-[10px] font-black text-slate-500 uppercase tracking-widest block mb-1">Total Pegawai</span>
                <div class="text-2xl font-black text-slate-800">{{ $stats['total'] }}</div>
            </div>
            <div class="bg-emerald-100/60 backdrop-blur rounded-xl p-4">
                <span class="text-[10px] font-black text-emerald-700 uppercase tracking-widest block mb-1">Sudah Lengkap</span>
                <div class="text-2xl font-black text-emerald-700">{{ $stats['with_account'] }}</div>
            </div>
            <div class="bg-rose-100/60 backdrop-blur rounded-xl p-4">
                <span class="text-[10px] font-black text-rose-700 uppercase tracking-widest block mb-1">Belum Lengkap</span>
                <div class="text-2xl font-black text-rose-700">{{ $stats['without_account'] }}</div>
            </div>
        </div>
    </div>

    <!-- Filters -->
    <div class="bg-white rounded-[2rem] border border-slate-100 p-6 mb-6 shadow-sm">
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
            <!-- Search -->
            <div>
                <label class="text-[10px] font-black text-slate-400 uppercase tracking-widest block mb-2">Cari Pegawai</label>
                <input wire:model.live="search" type="text" placeholder="Nama, NIK, atau No. Rekening..." 
                    class="w-full bg-slate-50 border-transparent rounded-xl px-4 py-2 text-sm font-bold focus:bg-white focus:ring-2 focus:ring-indigo-500/20 transition-all">
            </div>
            
            <!-- Bank Filter -->
            <div>
                <label class="text-[10px] font-black text-slate-400 uppercase tracking-widest block mb-2">Filter Bank</label>
                <select wire:model.live="filterBank" class="w-full bg-slate-50 border-transparent rounded-xl px-4 py-2 text-sm font-bold focus:bg-white focus:ring-2 focus:ring-indigo-500/20 transition-all">
                    <option value="">Semua Bank</option>
                    @foreach($banks as $bank)
                        <option value="{{ $bank->id }}">{{ $bank->nama }}</option>
                    @endforeach
                </select>
            </div>
            
            <!-- Status Filter -->
            <div>
                <label class="text-[10px] font-black text-slate-400 uppercase tracking-widest block mb-2">Filter Status</label>
                <select wire:model.live="filterStatus" class="w-full bg-slate-50 border-transparent rounded-xl px-4 py-2 text-sm font-bold focus:bg-white focus:ring-2 focus:ring-indigo-500/20 transition-all">
                    <option value="all">Semua Status</option>
                    <option value="with_account">Sudah Ada Rekening</option>
                    <option value="without_account">Belum Ada Rekening</option>
                </select>
            </div>
        </div>
    </div>

    <!-- Table -->
    <div class="bg-white rounded-[2.5rem] border border-slate-100 overflow-hidden shadow-sm shadow-slate-200/50">
        <div class="px-8 py-6 border-b border-slate-50">
            <h2 class="text-sm font-black text-slate-800 uppercase tracking-widest">Daftar Rekening Bank Pegawai</h2>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead class="bg-slate-50">
                    <tr>
                        <th class="px-8 py-4 text-[10px] font-black text-slate-400 uppercase tracking-widest">Pegawai</th>
                        <th class="px-8 py-4 text-[10px] font-black text-slate-400 uppercase tracking-widest">Unit Kerja</th>
                        <th class="px-8 py-4 text-[10px] font-black text-slate-400 uppercase tracking-widest">Bank</th>
                        <th class="px-8 py-4 text-[10px] font-black text-slate-400 uppercase tracking-widest">No. Rekening</th>
                        <th class="px-8 py-4 text-[10px] font-black text-slate-400 uppercase tracking-widest">Nama Rekening</th>
                        <th class="px-8 py-4 text-[10px] font-black text-slate-400 uppercase tracking-widest text-center">Status</th>
                        <th class="px-8 py-4 text-[10px] font-black text-slate-400 uppercase tracking-widest text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-50">
                    @forelse($employees as $employee)
                        <tr class="hover:bg-slate-50/50 transition-colors group">
                            <td class="px-8 py-4">
                                <div class="flex items-center gap-3">
                                    <div class="w-10 h-10 rounded-2xl bg-indigo-50 flex items-center justify-center text-indigo-600 font-black text-xs">
                                        {{ substr($employee->nama_lengkap, 0, 2) }}
                                    </div>
                                    <div>
                                        <span class="font-black text-slate-800 text-xs block">{{ $employee->nama_lengkap }}</span>
                                        <span class="text-[9px] font-bold text-slate-400 uppercase tracking-widest">NIK: {{ $employee->nik ?? '-' }}</span>
                                    </div>
                                </div>
                            </td>
                            <td class="px-8 py-4">
                                <span class="text-xs font-medium text-slate-600">{{ $employee->unitKerja?->nama ?? '-' }}</span>
                            </td>
                            <td class="px-8 py-4">
                                @if($employee->bank)
                                    <div class="inline-flex px-3 py-1 bg-blue-50 text-blue-700 rounded-lg text-xs font-bold">
                                        {{ $employee->bank->nama }}
                                    </div>
                                @else
                                    <span class="text-xs text-slate-400 italic">-</span>
                                @endif
                            </td>
                            <td class="px-8 py-4">
                                @if($employee->no_rekening)
                                    <span class="text-xs font-mono font-bold text-slate-700">{{ $employee->no_rekening }}</span>
                                @else
                                    <span class="text-xs text-slate-400 italic">Belum diisi</span>
                                @endif
                            </td>
                            <td class="px-8 py-4">
                                @if($employee->nama_rekening)
                                    <span class="text-xs font-bold text-slate-700">{{ $employee->nama_rekening }}</span>
                                @else
                                    <span class="text-xs text-slate-400 italic">-</span>
                                @endif
                            </td>
                            <td class="px-8 py-4 text-center">
                                @if($employee->no_rekening)
                                    <span class="inline-flex px-2 py-1 bg-emerald-100 text-emerald-700 rounded-full text-[9px] font-black uppercase tracking-widest">
                                        ✓ Lengkap
                                    </span>
                                @else
                                    <span class="inline-flex px-2 py-1 bg-rose-100 text-rose-700 rounded-full text-[9px] font-black uppercase tracking-widest">
                                        ✗ Kosong
                                    </span>
                                @endif
                            </td>
                            <td class="px-8 py-4 text-right">
                                <div class="flex items-center justify-end gap-2">
                                    <button wire:click="openEditModal('{{ $employee->id }}')"
                                        class="p-2 rounded-xl bg-indigo-50 hover:bg-indigo-600 text-indigo-600 hover:text-white transition-all shadow-sm" 
                                        title="Edit Rekening">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                                    </button>
                                    @if($employee->no_rekening)
                                        <button wire:click="deleteAccount('{{ $employee->id }}')" 
                                            wire:confirm="Yakin ingin menghapus data rekening?"
                                            class="p-2 rounded-xl bg-rose-50 hover:bg-rose-600 text-rose-600 hover:text-white transition-all shadow-sm" 
                                            title="Hapus Rekening">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                        </button>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-8 py-12 text-center text-slate-400 font-bold italic">
                                Tidak ditemukan data pegawai.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        
        @if($employees->hasPages())
            <div class="px-8 py-4 bg-slate-50 border-t border-slate-100">
                {{ $employees->links() }}
            </div>
        @endif
    </div>

    <!-- Edit Modal -->
    @if($showEditModal)
        <template x-teleport="body">
        <div class="fixed inset-0 z-[100] bg-slate-900/50 backdrop-blur-sm flex items-center justify-center p-4" wire:keydown.escape="closeEditModal">
            <div class="bg-white rounded-[2rem] shadow-2xl w-full max-w-lg overflow-hidden animate-fade-in-up">
                <!-- Header -->
                <div class="bg-gradient-to-r from-indigo-600 to-purple-600 px-8 py-6">
                    <div class="flex items-start justify-between">
                        <div>
                            <h3 class="text-2xl font-black text-white uppercase tracking-tight">
                                Edit Rekening Bank
                            </h3>
                            <p class="text-white/80 text-sm mt-1 font-medium">Update data rekening pegawai</p>
                        </div>
                        <button wire:click="closeEditModal" class="p-2 rounded-xl bg-white/10 hover:bg-white/20 text-white transition-all">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                        </button>
                    </div>
                </div>

                <!-- Content -->
                <div class="p-8 space-y-5">
                    @if($validationError)
                        <div class="bg-rose-50 border border-rose-200 rounded-xl p-4 flex items-start gap-3">
                            <svg class="w-5 h-5 text-rose-600 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                            <div>
                                <p class="text-sm font-bold text-rose-900">Error Validasi</p>
                                <p class="text-sm text-rose-700 mt-1">{{ $validationError }}</p>
                            </div>
                        </div>
                    @endif

                    <!-- Bank -->
                    <div>
                        <label class="text-xs font-black text-slate-700 uppercase tracking-widest block mb-2">
                            Bank <span class="text-rose-500">*</span>
                        </label>
                        <select wire:model="editBankId" class="w-full bg-slate-50 border-2 border-slate-200 rounded-xl px-4 py-3 text-sm font-bold focus:bg-white focus:border-indigo-500 transition-all">
                            <option value="">Pilih Bank</option>
                            @foreach($banks as $bank)
                                <option value="{{ $bank->id }}">{{ $bank->nama }}</option>
                            @endforeach
                        </select>
                    </div>

                    <!-- No Rekening -->
                    <div>
                        <label class="text-xs font-black text-slate-700 uppercase tracking-widest block mb-2">
                            Nomor Rekening <span class="text-rose-500">*</span>
                        </label>
                        <input wire:model="editNoRekening" type="text" placeholder="Contoh: 1234567890" 
                            class="w-full bg-slate-50 border-2 border-slate-200 rounded-xl px-4 py-3 text-sm font-mono font-bold focus:bg-white focus:border-indigo-500 transition-all">
                        <p class="text-xs text-slate-500 mt-2">Hanya angka, tanpa spasi atau strip</p>
                    </div>

                    <!-- Nama Rekening -->
                    <div>
                        <label class="text-xs font-black text-slate-700 uppercase tracking-widest block mb-2">
                            Nama Pemilik Rekening <span class="text-rose-500">*</span>
                        </label>
                        <input wire:model="editNamaRekening" type="text" placeholder="Sesuai buku tabungan" 
                            class="w-full bg-slate-50 border-2 border-slate-200 rounded-xl px-4 py-3 text-sm font-bold focus:bg-white focus:border-indigo-500 transition-all">
                        <p class="text-xs text-slate-500 mt-2">Harus PERSIS sama dengan nama di buku rekening</p>
                    </div>
                </div>

                <!-- Footer -->
                <div class="bg-slate-50 px-8 py-5 flex items-center justify-end gap-3">
                    <button wire:click="closeEditModal" class="px-6 py-2.5 bg-white border-2 border-slate-200 hover:border-slate-300 text-slate-700 rounded-xl font-bold text-sm transition-all">
                        Batal
                    </button>
                    <button wire:click="saveAccount" class="px-6 py-2.5 bg-gradient-to-r from-indigo-600 to-purple-600 hover:from-indigo-700 hover:to-purple-700 text-white rounded-xl font-bold text-sm transition-all shadow-lg shadow-indigo-600/30 flex items-center gap-2">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                        Simpan Perubahan
                    </button>
                </div>
            </div>
        </div>
        </template>
    @endif
</div>
