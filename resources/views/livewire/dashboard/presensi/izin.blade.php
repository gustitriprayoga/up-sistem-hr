<div class="animate-fade-in-up">
    <!-- Header -->
    <div class="mb-8">
        <h2 class="text-2xl sm:text-3xl font-black text-slate-800 tracking-tight">Pengajuan Izin / Sakit</h2>
        <p class="text-slate-500 font-medium mt-1">Ajukan ketidakhadiran Anda secara resmi melalui sistem.</p>
    </div>

    <!-- Statistik Cards -->
    <div class="grid grid-cols-2 lg:grid-cols-5 gap-4 mb-8">
        <!-- Sisa Cuti -->
        <div class="bg-gradient-to-br from-indigo-600 to-indigo-700 p-6 rounded-3xl text-white relative overflow-hidden lg:col-span-2 shadow-xl shadow-indigo-600/20">
            <div class="absolute -right-6 -top-6 opacity-10">
                <svg class="w-32 h-32" fill="currentColor" viewBox="0 0 24 24">
                    <path d="M19 3h-1V1h-2v2H8V1H6v2H5c-1.11 0-1.99.9-1.99 2L3 19c0 1.1.89 2 2 2h14c1.1 0 2-.9 2-2V5c0-1.1-.9-2-2-2zm0 16H5V8h14v11zM7 10h5v5H7z"/>
                </svg>
            </div>
            <div class="relative z-10">
                <p class="text-indigo-200 text-[10px] font-black uppercase tracking-widest mb-2">Sisa Cuti Tahunan {{ date('Y') }}</p>
                <div class="flex items-baseline gap-2">
                    <h4 class="text-5xl font-black tracking-tighter">{{ $sisaCuti }}</h4>
                    <span class="text-sm font-bold text-indigo-200">/ {{ $totalCutiTahunan }} Hari</span>
                </div>
                <div class="mt-3 bg-indigo-800/40 rounded-full h-2 overflow-hidden">
                    <div class="bg-white h-full rounded-full transition-all" style="width: {{ ($sisaCuti / $totalCutiTahunan) * 100 }}%"></div>
                </div>
                <p class="text-indigo-200 text-[10px] font-bold mt-2">{{ $totalCutiTahunan - $sisaCuti }} hari telah digunakan</p>
            </div>
        </div>

        <!-- Total Izin -->
        <div class="bg-white/80 backdrop-blur-md p-5 rounded-3xl border border-white/50 shadow-sm">
            <div class="flex items-center gap-2 mb-2">
                <div class="w-8 h-8 rounded-lg bg-amber-100 flex items-center justify-center text-amber-600">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                </div>
                <p class="text-[10px] font-black text-slate-500 uppercase tracking-widest">Izin</p>
            </div>
            <h4 class="text-3xl font-black text-amber-600">{{ $statistik['izin'] }}</h4>
            <p class="text-[10px] text-slate-400 font-bold mt-1">Hari di {{ date('Y') }}</p>
        </div>

        <!-- Total Sakit -->
        <div class="bg-white/80 backdrop-blur-md p-5 rounded-3xl border border-white/50 shadow-sm">
            <div class="flex items-center gap-2 mb-2">
                <div class="w-8 h-8 rounded-lg bg-rose-100 flex items-center justify-center text-rose-600">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"/></svg>
                </div>
                <p class="text-[10px] font-black text-slate-500 uppercase tracking-widest">Sakit</p>
            </div>
            <h4 class="text-3xl font-black text-rose-600">{{ $statistik['sakit'] }}</h4>
            <p class="text-[10px] text-slate-400 font-bold mt-1">Hari di {{ date('Y') }}</p>
        </div>

        <!-- Total WFH -->
        <div class="bg-white/80 backdrop-blur-md p-5 rounded-3xl border border-white/50 shadow-sm">
            <div class="flex items-center gap-2 mb-2">
                <div class="w-8 h-8 rounded-lg bg-emerald-100 flex items-center justify-center text-emerald-600">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/></svg>
                </div>
                <p class="text-[10px] font-black text-slate-500 uppercase tracking-widest">WFH</p>
            </div>
            <h4 class="text-3xl font-black text-emerald-600">{{ $statistik['wfh'] }}</h4>
            <p class="text-[10px] text-slate-400 font-bold mt-1">Hari di {{ date('Y') }}</p>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        <!-- Form Section -->
        <div class="lg:col-span-1">
            <div class="bg-white/80 backdrop-blur-xl border border-white/50 p-8 rounded-3xl shadow-xl shadow-slate-200/40 sticky top-6">
                <div class="flex items-center gap-3 mb-6">
                    <div class="w-12 h-12 rounded-2xl bg-indigo-100 flex items-center justify-center text-indigo-600">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                    </div>
                    <div>
                        <h3 class="text-lg font-black text-slate-800 tracking-tight">Form Pengajuan</h3>
                        <p class="text-[10px] font-bold text-slate-400 uppercase tracking-widest">Isi data dengan lengkap</p>
                    </div>
                </div>

                <form wire:submit.prevent="submit" class="space-y-5">
                    <div>
                        <label class="block text-xs font-black text-slate-500 uppercase tracking-widest mb-2">Jenis Pengajuan</label>
                        <select wire:model.live="kategori" class="w-full bg-slate-50 border-transparent rounded-xl text-sm font-bold focus:bg-white focus:ring-indigo-500 focus:border-indigo-500 transition-all">
                            <option value="izin">📋 Izin Keperluan Pribadi</option>
                            <option value="sakit">🤒 Sakit (Dengan Surat Dokter)</option>
                            <option value="cuti">🌴 Cuti Tahunan ({{ $sisaCuti }} sisa)</option>
                            <option value="dinas_luar">✈️ Dinas Luar</option>
                            <option value="wfh">🏠 Work From Home (WFH)</option>
                        </select>
                    </div>

                    @if($kategori === 'cuti' && $sisaCuti === 0)
                        <div class="bg-rose-50 border border-rose-200 p-3 rounded-xl">
                            <p class="text-[10px] font-bold text-rose-600 leading-relaxed">
                                ⚠️ <strong>Cuti Habis!</strong> Sisa cuti tahunan Anda untuk tahun {{ date('Y') }} sudah habis. Silakan pilih kategori lain.
                            </p>
                        </div>
                    @endif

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
                        <textarea wire:model="keterangan" rows="3" class="w-full bg-slate-50 border-transparent rounded-xl text-sm font-medium focus:bg-white focus:ring-indigo-500 focus:border-indigo-500 transition-all" placeholder="Jelaskan alasan pengajuan Anda (min. 10 karakter)..."></textarea>
                        @error('keterangan') <span class="text-rose-500 text-[10px] font-bold">{{ $message }}</span> @enderror
                    </div>

                    <div>
                        <label class="block text-xs font-black text-slate-500 uppercase tracking-widest mb-2">
                            @if($kategori === 'sakit')
                                🤒 Upload Surat Dokter
                            @elseif($kategori === 'dinas_luar')
                                ✈️ Upload Surat Tugas
                            @elseif($kategori === 'wfh')
                                🏠 Foto Kegiatan WFH
                            @else
                                📎 Lampiran Dokumen
                            @endif
                        </label>
                        <div class="relative group">
                            <input type="file" wire:model="lampiran" accept=".jpg,.jpeg,.png,.pdf,.doc,.docx" class="absolute inset-0 w-full h-full opacity-0 cursor-pointer z-10">
                            <div class="bg-slate-50 border-2 border-dashed border-slate-200 rounded-2xl p-6 text-center group-hover:border-indigo-400 transition-all @error('lampiran') border-rose-300 bg-rose-50/30 @enderror">
                                <div wire:loading wire:target="lampiran" class="flex flex-col items-center">
                                    <div class="animate-spin h-8 w-8 border-4 border-indigo-500 border-t-transparent rounded-full mb-2"></div>
                                    <p class="text-[10px] font-bold text-indigo-500">Uploading...</p>
                                </div>
                                <div wire:loading.remove wire:target="lampiran">
                                    @if($lampiran)
                                        <svg class="w-8 h-8 text-emerald-500 mx-auto mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                        <p class="text-xs font-bold text-emerald-600 truncate">{{ $lampiran->getClientOriginalName() }}</p>
                                        <p class="text-[8px] text-slate-400 font-bold mt-1">Klik untuk ganti file</p>
                                    @else
                                        <svg class="w-8 h-8 text-slate-300 mx-auto mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a2 2 0 002 2h12a2 2 0 002-2v-1m-4-8l-4-4m0 0L8 8m4-4v12"/></svg>
                                        <p class="text-[10px] font-bold text-slate-500">Klik untuk upload bukti</p>
                                        <p class="text-[8px] text-slate-400 mt-1 uppercase tracking-tighter">Format: JPG, PNG, PDF, DOC (Maks 5MB)</p>
                                    @endif
                                </div>
                            </div>
                        </div>
                        @error('lampiran') <span class="text-rose-500 text-[10px] font-bold mt-1 block">{{ $message }}</span> @enderror
                    </div>

                    <button type="submit" 
                        wire:loading.attr="disabled"
                        wire:target="submit"
                        @if($kategori === 'cuti' && $sisaCuti === 0) disabled @endif
                        class="w-full bg-indigo-600 text-white font-black py-4 rounded-2xl shadow-lg shadow-indigo-600/20 hover:bg-indigo-700 transition-all flex items-center justify-center gap-2 disabled:bg-slate-300 disabled:cursor-not-allowed disabled:shadow-none">
                        <span wire:loading.remove wire:target="submit">Kirim Pengajuan</span>
                        <span wire:loading wire:target="submit" class="animate-spin h-5 w-5 border-2 border-white border-t-transparent rounded-full"></span>
                    </button>
                </form>
            </div>
        </div>

        <!-- History Section -->
        <div class="lg:col-span-2">
            <div class="bg-white/80 backdrop-blur-xl border border-white/50 p-8 rounded-3xl shadow-xl shadow-slate-200/40 min-h-full">
                <!-- Header & Filter -->
                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-6">
                    <div>
                        <h3 class="text-xl font-black text-slate-800 tracking-tight">Riwayat Pengajuan</h3>
                        <p class="text-[10px] font-bold text-slate-400 uppercase tracking-widest mt-1">20 pengajuan terakhir</p>
                    </div>
                    
                    <!-- Filter Tabs -->
                    <div class="flex items-center gap-1 bg-slate-100 p-1 rounded-2xl">
                        <button wire:click="$set('filterStatus', 'all')" 
                            class="px-3 py-1.5 rounded-xl text-[10px] font-black uppercase tracking-widest transition-all {{ $filterStatus == 'all' ? 'bg-white text-indigo-600 shadow-sm' : 'text-slate-500 hover:text-slate-700' }}">
                            Semua
                        </button>
                        <button wire:click="$set('filterStatus', 'pending')" 
                            class="px-3 py-1.5 rounded-xl text-[10px] font-black uppercase tracking-widest transition-all {{ $filterStatus == 'pending' ? 'bg-white text-amber-600 shadow-sm' : 'text-slate-500 hover:text-slate-700' }}">
                            Pending
                        </button>
                        <button wire:click="$set('filterStatus', 'approved')" 
                            class="px-3 py-1.5 rounded-xl text-[10px] font-black uppercase tracking-widest transition-all {{ $filterStatus == 'approved' ? 'bg-white text-emerald-600 shadow-sm' : 'text-slate-500 hover:text-slate-700' }}">
                            Disetujui
                        </button>
                        <button wire:click="$set('filterStatus', 'rejected')" 
                            class="px-3 py-1.5 rounded-xl text-[10px] font-black uppercase tracking-widest transition-all {{ $filterStatus == 'rejected' ? 'bg-white text-rose-600 shadow-sm' : 'text-slate-500 hover:text-slate-700' }}">
                            Ditolak
                        </button>
                    </div>
                </div>
                
                <div class="space-y-3">
                    @forelse($riwayatIzin as $item)
                        @php
                            $isRejected = str_starts_with($item->keterangan ?? '', 'Ditolak:');
                            $isApproved = $item->diverifikasi && !$isRejected;
                            $isPending = !$item->diverifikasi;
                            
                            $statusConfig = match(true) {
                                $isPending => ['color' => 'amber', 'label' => 'Menunggu', 'icon' => '⏳'],
                                $isRejected => ['color' => 'rose', 'label' => 'Ditolak', 'icon' => '❌'],
                                $isApproved => ['color' => 'emerald', 'label' => 'Disetujui', 'icon' => '✅'],
                                default => ['color' => 'slate', 'label' => 'Unknown', 'icon' => '?']
                            };

                            $kategoriConfig = match($item->status) {
                                'sakit' => ['bg' => 'bg-rose-100', 'text' => 'text-rose-600', 'icon' => '🤒'],
                                'cuti' => ['bg' => 'bg-indigo-100', 'text' => 'text-indigo-600', 'icon' => '🌴'],
                                'wfh' => ['bg' => 'bg-emerald-100', 'text' => 'text-emerald-600', 'icon' => '🏠'],
                                'dinas_luar' => ['bg' => 'bg-purple-100', 'text' => 'text-purple-600', 'icon' => '✈️'],
                                default => ['bg' => 'bg-amber-100', 'text' => 'text-amber-600', 'icon' => '📋']
                            };
                        @endphp
                        
                        <div class="flex items-center justify-between p-4 rounded-2xl bg-slate-50/50 border border-slate-100 hover:border-indigo-200 hover:bg-white transition-all group">
                            <div class="flex items-center gap-4 flex-1 min-w-0">
                                <div class="w-12 h-12 rounded-2xl flex items-center justify-center text-xl flex-shrink-0 {{ $kategoriConfig['bg'] }}">
                                    {{ $kategoriConfig['icon'] }}
                                </div>
                                <div class="flex-1 min-w-0">
                                    <div class="flex items-center gap-2">
                                        <h5 class="text-sm font-black text-slate-800 capitalize">{{ str_replace('_', ' ', $item->status) }}</h5>
                                        <span class="px-2 py-0.5 rounded-full bg-{{ $statusConfig['color'] }}-100 text-{{ $statusConfig['color'] }}-700 text-[9px] font-black uppercase tracking-widest">
                                            {{ $statusConfig['icon'] }} {{ $statusConfig['label'] }}
                                        </span>
                                    </div>
                                    <p class="text-[10px] font-bold text-slate-500 mt-1">{{ Carbon\Carbon::parse($item->tanggal)->translatedFormat('d F Y') }}</p>
                                    @if($item->keterangan)
                                        <p class="text-[10px] text-slate-400 mt-0.5 truncate">{{ Str::limit($item->keterangan, 60) }}</p>
                                    @endif
                                </div>
                            </div>
                            <div class="flex items-center gap-2 flex-shrink-0">
                                <button wire:click="showDetail('{{ $item->id }}')" class="p-2 rounded-xl bg-slate-100 text-slate-600 hover:bg-indigo-100 hover:text-indigo-600 transition-all" title="Lihat Detail">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                                    </svg>
                                </button>
                                @if($isPending)
                                    <button wire:click="cancelPengajuan('{{ $item->id }}')" 
                                        wire:confirm="Yakin ingin membatalkan pengajuan ini?"
                                        class="p-2 rounded-xl bg-slate-100 text-slate-600 hover:bg-rose-100 hover:text-rose-600 transition-all" title="Batalkan">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                                        </svg>
                                    </button>
                                @endif
                            </div>
                        </div>
                    @empty
                        <div class="py-20 text-center border-2 border-dashed border-slate-100 rounded-3xl">
                            <svg class="w-16 h-16 text-slate-200 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                            <p class="text-slate-400 font-bold">
                                @if($filterStatus === 'all')
                                    Belum ada riwayat pengajuan.
                                @else
                                    Tidak ada pengajuan dengan status "{{ $filterStatus }}".
                                @endif
                            </p>
                        </div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>

    <!-- Modal Detail -->
    @if($showDetailModal && $selectedDetail)
    <template x-teleport="body">
    <div class="fixed inset-0 z-[55] overflow-y-auto" wire:keydown.escape="closeDetailModal">
        <div class="min-h-screen flex items-end sm:items-center justify-center sm:p-4">
            <div class="fixed inset-0 bg-black/60 backdrop-blur-sm transition-opacity" wire:click="closeDetailModal"></div>
            
            <div class="relative bg-white sm:rounded-3xl shadow-2xl w-full sm:max-w-2xl h-screen sm:h-auto sm:max-h-[90vh] overflow-hidden flex flex-col">
                @php
                    $isRejected = str_starts_with($selectedDetail->keterangan ?? '', 'Ditolak:');
                    $isApproved = $selectedDetail->diverifikasi && !$isRejected;
                    $isPending = !$selectedDetail->diverifikasi;
                    
                    $statusConfig = match(true) {
                        $isPending => ['color' => 'amber', 'label' => 'Menunggu Persetujuan'],
                        $isRejected => ['color' => 'rose', 'label' => 'Ditolak'],
                        $isApproved => ['color' => 'emerald', 'label' => 'Disetujui'],
                        default => ['color' => 'slate', 'label' => 'Unknown']
                    };
                @endphp

                <!-- Modal Header -->
                <div class="bg-white border-b border-slate-100 px-4 sm:px-6 py-4 z-10 flex-shrink-0">
                    <div class="flex items-center justify-between">
                        <div>
                            <h2 class="text-lg sm:text-xl font-black text-slate-800">Detail Pengajuan</h2>
                            <p class="text-[10px] font-bold text-slate-400 uppercase tracking-widest mt-0.5">Riwayat permohonan ketidakhadiran</p>
                        </div>
                        <button wire:click="closeDetailModal" class="p-2 rounded-lg hover:bg-slate-100 transition-all">
                            <svg class="w-5 h-5 text-slate-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                        </button>
                    </div>
                </div>

                <!-- Modal Body (Scrollable) -->
                <div class="flex-1 overflow-y-auto p-4 sm:p-6 space-y-5">
                    <!-- Status Badge -->
                    <div class="bg-{{ $statusConfig['color'] }}-50 border border-{{ $statusConfig['color'] }}-200 p-4 rounded-2xl flex items-center gap-3">
                        <div class="w-10 h-10 rounded-full bg-{{ $statusConfig['color'] }}-100 flex items-center justify-center text-{{ $statusConfig['color'] }}-600">
                            @if($isPending)
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                            @elseif($isApproved)
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                            @else
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                            @endif
                        </div>
                        <div>
                            <p class="text-[10px] font-black text-{{ $statusConfig['color'] }}-700 uppercase tracking-widest">Status</p>
                            <p class="text-sm font-black text-{{ $statusConfig['color'] }}-800">{{ $statusConfig['label'] }}</p>
                        </div>
                    </div>

                    <div class="grid grid-cols-2 gap-3">
                        <div class="p-4 rounded-2xl border border-slate-100">
                            <p class="text-[10px] font-black text-slate-400 uppercase tracking-widest mb-1">Jenis</p>
                            <p class="font-bold text-slate-800 capitalize">{{ str_replace('_', ' ', $selectedDetail->status) }}</p>
                        </div>
                        <div class="p-4 rounded-2xl border border-slate-100">
                            <p class="text-[10px] font-black text-slate-400 uppercase tracking-widest mb-1">Tanggal</p>
                            <p class="font-bold text-slate-800">{{ Carbon\Carbon::parse($selectedDetail->tanggal)->translatedFormat('d F Y') }}</p>
                        </div>
                    </div>

                    <div class="p-4 rounded-2xl border border-slate-100">
                        <p class="text-[10px] font-black text-slate-400 uppercase tracking-widest mb-1">Alasan / Keterangan</p>
                        <p class="text-sm font-medium text-slate-600 leading-relaxed">{{ $selectedDetail->keterangan }}</p>
                    </div>

                    @if($selectedDetail->foto_masuk)
                        <div class="p-4 rounded-2xl border border-slate-100">
                            <p class="text-[10px] font-black text-slate-400 uppercase tracking-widest mb-3">Lampiran Dokumentasi</p>
                            
                            @php
                                $extension = strtolower(pathinfo($selectedDetail->foto_masuk, PATHINFO_EXTENSION));
                                $isImage = in_array($extension, ['jpg', 'jpeg', 'png', 'gif', 'webp']);
                                $isPdf = $extension === 'pdf';
                                $isDoc = in_array($extension, ['doc', 'docx']);
                                $fileUrl = asset('storage/' . $selectedDetail->foto_masuk);
                                $fileName = basename($selectedDetail->foto_masuk);

                                $fileIcon = match(true) {
                                    $isImage => 'bg-emerald-100 text-emerald-600',
                                    $isPdf => 'bg-rose-100 text-rose-600',
                                    $isDoc => 'bg-blue-100 text-blue-600',
                                    default => 'bg-slate-100 text-slate-600'
                                };
                            @endphp

                            <button wire:click="viewDocument" 
                                class="w-full flex items-center gap-4 p-4 bg-gradient-to-br from-indigo-50 to-purple-50 border-2 border-indigo-100 rounded-2xl hover:border-indigo-300 hover:shadow-lg hover:shadow-indigo-200/40 transition-all group">
                                <div class="w-14 h-14 rounded-2xl bg-white shadow-sm flex items-center justify-center {{ $fileIcon }} group-hover:scale-110 transition-transform">
                                    @if($isImage)
                                        <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                                    @elseif($isPdf)
                                        <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                                    @else
                                        <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z"/></svg>
                                    @endif
                                </div>
                                <div class="flex-1 text-left min-w-0">
                                    <p class="text-sm font-black text-slate-800 truncate">{{ $fileName }}</p>
                                    <p class="text-[10px] font-bold text-slate-500 uppercase tracking-widest mt-0.5">{{ strtoupper($extension) }} · Klik untuk membuka</p>
                                </div>
                                <div class="flex-shrink-0 w-10 h-10 rounded-xl bg-indigo-600 text-white flex items-center justify-center group-hover:scale-110 transition-transform">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                                </div>
                            </button>
                        </div>
                    @endif

                    @if($isApproved && $selectedDetail->diverifikasi_oleh)
                        <div class="p-4 rounded-2xl bg-emerald-50 border border-emerald-100 flex items-center gap-3">
                            <div class="w-8 h-8 rounded-full bg-emerald-100 flex items-center justify-center text-emerald-600">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                            </div>
                            <div>
                                <p class="text-[10px] font-black text-emerald-700 uppercase tracking-widest">Disetujui</p>
                                <p class="text-xs font-bold text-emerald-600">{{ Carbon\Carbon::parse($selectedDetail->updated_at)->translatedFormat('d F Y, H:i') }}</p>
                            </div>
                        </div>
                    @endif
                </div>

                <!-- Modal Footer -->
                <div class="bg-white border-t border-slate-100 px-4 sm:px-6 py-4 flex justify-end flex-shrink-0">
                    <button wire:click="closeDetailModal" class="px-6 py-2.5 bg-slate-100 hover:bg-slate-200 text-slate-700 rounded-xl font-bold text-sm transition-all">
                        Tutup
                    </button>
                </div>
            </div>
        </div>
    </div>
    </template>
    @endif

    <!-- Fullscreen Document Viewer -->
    @if($showDocumentViewer && $selectedDetail && $selectedDetail->foto_masuk)
        @php
            $vExt = strtolower(pathinfo($selectedDetail->foto_masuk, PATHINFO_EXTENSION));
            $vIsImage = in_array($vExt, ['jpg', 'jpeg', 'png', 'gif', 'webp']);
            $vIsPdf = $vExt === 'pdf';
            $vIsDoc = in_array($vExt, ['doc', 'docx']);
            $vUrl = asset('storage/' . $selectedDetail->foto_masuk);
            $vName = basename($selectedDetail->foto_masuk);
        @endphp
        <template x-teleport="body">
        <div class="fixed inset-0 z-[100] bg-slate-900 flex flex-col" wire:keydown.escape="closeDocumentViewer">
            <!-- Top Bar -->
            <div class="flex items-center justify-between p-4 sm:px-6 bg-slate-900/80 border-b border-white/10 flex-shrink-0">
                <div class="flex items-center gap-3 min-w-0">
                    <div class="w-10 h-10 rounded-xl bg-white/10 backdrop-blur-md flex items-center justify-center text-white flex-shrink-0">
                        @if($vIsImage)
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                        @else
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                        @endif
                    </div>
                    <div class="min-w-0">
                        <p class="text-sm sm:text-base font-black text-white truncate">{{ $vName }}</p>
                        <p class="text-[10px] font-bold text-white/50 uppercase tracking-widest">{{ strtoupper($vExt) }} Document Viewer</p>
                    </div>
                </div>
                <button wire:click="closeDocumentViewer" class="flex-shrink-0 p-2 rounded-xl bg-white/10 hover:bg-white/20 text-white transition-all">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                </button>
            </div>

            <!-- Document Area -->
            <div class="flex-1 overflow-auto flex items-center justify-center p-2 sm:p-6">
                @if($vIsImage)
                    <img src="{{ $vUrl }}" alt="{{ $vName }}" class="max-w-full max-h-full object-contain rounded-xl shadow-2xl">
                @elseif($vIsPdf)
                    <iframe src="{{ $vUrl }}" class="w-full h-full bg-white rounded-xl shadow-2xl" frameborder="0"></iframe>
                @elseif($vIsDoc)
                    <div class="max-w-md w-full bg-white rounded-3xl p-8 sm:p-12 text-center shadow-2xl">
                        <div class="w-24 h-24 mx-auto mb-6 rounded-3xl bg-gradient-to-br from-blue-500 to-indigo-600 flex items-center justify-center text-white shadow-xl shadow-blue-500/30">
                            <svg class="w-12 h-12" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                        </div>
                        <p class="text-2xl font-black text-slate-800 mb-2">{{ strtoupper($vExt) }} Document</p>
                        <p class="text-sm font-bold text-slate-500 mb-6 break-all">{{ $vName }}</p>
                        <p class="text-sm text-slate-500 leading-relaxed">File Microsoft Word tidak bisa di-preview langsung di browser. Silakan unduh untuk melihatnya.</p>
                    </div>
                @endif
            </div>

            <!-- Bottom Action Bar -->
            <div class="flex flex-col sm:flex-row items-stretch sm:items-center justify-between gap-3 p-4 sm:px-6 bg-slate-900/80 border-t border-white/10 flex-shrink-0">
                <p class="text-[10px] font-bold text-white/50 uppercase tracking-widest hidden sm:block">Tekan ESC untuk menutup</p>
                <div class="flex items-center gap-2">
                    <a href="{{ $vUrl }}" target="_blank" class="flex-1 sm:flex-none flex items-center justify-center gap-2 px-5 py-3 bg-white/10 hover:bg-white/20 text-white rounded-xl font-bold text-sm transition-all">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/></svg>
                        Buka di Tab Baru
                    </a>
                    <a href="{{ $vUrl }}" download="{{ $vName }}" class="flex-1 sm:flex-none flex items-center justify-center gap-2 px-5 py-3 bg-indigo-600 hover:bg-indigo-700 text-white rounded-xl font-bold text-sm transition-all shadow-lg shadow-indigo-600/30">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a2 2 0 002 2h12a2 2 0 002-2v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/></svg>
                        Download
                    </a>
                </div>
            </div>
        </div>
        </template>
    @endif
</div>
