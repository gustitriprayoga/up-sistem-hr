<div class="p-6">
    <!-- Header -->
    <div class="mb-8">
        <h1 class="text-2xl font-black text-slate-800 uppercase tracking-tighter">Persetujuan Pendaftaran Ulang Wajah</h1>
        <p class="text-slate-500 text-sm mt-1">Tinjau dan setujui permintaan pendaftaran ulang data biometrik pegawai.</p>
    </div>

    <!-- Filter Tabs -->
    <div class="flex flex-wrap gap-2 mb-6">
        @php
            $tabs = [
                'pending' => 'Menunggu',
                'approved' => 'Disetujui',
                'rejected' => 'Ditolak',
                'all' => 'Semua',
            ];
        @endphp
        @foreach($tabs as $key => $label)
        <button wire:click="filterBy('{{ $key }}')"
                class="px-4 py-2 rounded-xl text-sm font-bold transition-all
                       {{ $statusFilter === $key ? 'bg-indigo-600 text-white shadow-lg shadow-indigo-600/20' : 'bg-white text-slate-600 hover:bg-slate-50 border border-slate-100' }}">
            {{ $label }}
            @if($key === 'pending' && $pendingCount > 0)
                <span class="ml-1 bg-amber-400 text-amber-900 text-xs font-black rounded-full px-2 py-0.5">{{ $pendingCount }}</span>
            @endif
        </button>
        @endforeach
    </div>

    <!-- Requests Table -->
    <div class="bg-white rounded-3xl shadow-sm border border-slate-100 overflow-hidden">
        @if($requests->count() > 0)
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead>
                    <tr class="border-b border-slate-100 bg-slate-50/50">
                        <th class="text-left py-3 px-6 text-xs font-black text-slate-500 uppercase tracking-wider">Pegawai</th>
                        <th class="text-left py-3 px-4 text-xs font-black text-slate-500 uppercase tracking-wider">Tanggal Pengajuan</th>
                        <th class="text-left py-3 px-4 text-xs font-black text-slate-500 uppercase tracking-wider">Alasan</th>
                        <th class="text-center py-3 px-4 text-xs font-black text-slate-500 uppercase tracking-wider">Status</th>
                        <th class="text-center py-3 px-6 text-xs font-black text-slate-500 uppercase tracking-wider">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($requests as $request)
                    <tr class="border-b border-slate-50 hover:bg-slate-50 transition-colors">
                        <td class="py-4 px-6">
                            <div class="font-bold text-slate-800">{{ $request->userDetail->nama_lengkap ?? 'Tidak diketahui' }}</div>
                            <div class="text-xs text-slate-500">{{ $request->userDetail->email ?? '-' }}</div>
                        </td>
                        <td class="py-4 px-4 text-sm text-slate-600">
                            {{ $request->requested_at?->translatedFormat('d M Y, H:i') ?? '-' }}
                        </td>
                        <td class="py-4 px-4 text-sm text-slate-600">
                            {{ \Illuminate\Support\Str::limit($request->reason, 40) ?: '-' }}
                        </td>
                        <td class="py-4 px-4 text-center">
                            @php
                                $badge = match($request->status) {
                                    'pending' => 'bg-amber-50 text-amber-700',
                                    'approved' => 'bg-emerald-50 text-emerald-700',
                                    'rejected' => 'bg-rose-50 text-rose-700',
                                    default => 'bg-slate-100 text-slate-600',
                                };
                            @endphp
                            <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-bold {{ $badge }}">
                                {{ $request->status_label }}
                            </span>
                        </td>
                        <td class="py-4 px-6 text-center">
                            <button wire:click="viewRequest('{{ $request->id }}')"
                                    class="text-indigo-600 hover:text-indigo-700 font-bold text-sm">
                                Tinjau
                            </button>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <div class="p-4 border-t border-slate-50">
            {{ $requests->links() }}
        </div>
        @else
        <div class="text-center py-16">
            <svg class="w-16 h-16 mx-auto text-slate-300 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
            </svg>
            <p class="text-slate-500 font-medium">Tidak ada permintaan</p>
            <p class="text-slate-400 text-sm mt-1">Belum ada permintaan pendaftaran ulang untuk filter ini.</p>
        </div>
        @endif
    </div>

    <!-- Detail Modal -->
    @if($showModal && $this->selectedRequest)
    <div class="fixed inset-0 z-50 overflow-y-auto">
        <div class="min-h-screen px-4 flex items-center justify-center">
            <div class="fixed inset-0 bg-black/50 backdrop-blur-sm" wire:click="closeModal"></div>

            <div class="relative bg-white rounded-3xl shadow-2xl w-full max-w-lg">
                <div class="border-b border-slate-100 px-6 py-4 flex items-center justify-between">
                    <h3 class="text-lg font-black text-slate-800">Tinjau Permintaan</h3>
                    <button wire:click="closeModal" class="text-slate-400 hover:text-slate-600">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                        </svg>
                    </button>
                </div>

                <div class="p-6 space-y-4">
                    <!-- User Info -->
                    <div>
                        <label class="block text-xs font-black text-slate-400 uppercase tracking-widest mb-1">Pegawai</label>
                        <p class="font-bold text-slate-800">{{ $this->selectedRequest->userDetail->nama_lengkap ?? '-' }}</p>
                        <p class="text-sm text-slate-500">{{ $this->selectedRequest->userDetail->email ?? '-' }}</p>
                    </div>

                    <!-- Reason -->
                    <div>
                        <label class="block text-xs font-black text-slate-400 uppercase tracking-widest mb-1">Alasan</label>
                        <p class="text-sm text-slate-700 bg-slate-50 rounded-xl p-3">{{ $this->selectedRequest->reason ?: 'Tidak ada alasan disertakan.' }}</p>
                    </div>

                    <!-- Current Status -->
                    <div>
                        <label class="block text-xs font-black text-slate-400 uppercase tracking-widest mb-1">Status Saat Ini</label>
                        <p class="text-sm font-bold text-slate-700">{{ $this->selectedRequest->status_label }}</p>
                        @if($this->selectedRequest->reviewer)
                        <p class="text-xs text-slate-500 mt-1">Ditinjau oleh {{ $this->selectedRequest->reviewer->name }} pada {{ $this->selectedRequest->reviewed_at?->translatedFormat('d M Y, H:i') }}</p>
                        @endif
                    </div>

                    @if($this->selectedRequest->isPending())
                    <!-- Review Notes -->
                    <div>
                        <label class="block text-xs font-black text-slate-400 uppercase tracking-widest mb-1">Catatan (Opsional)</label>
                        <textarea wire:model="reviewNotes" rows="2"
                                  class="w-full bg-slate-50 border-0 rounded-xl px-4 py-3 text-sm focus:ring-2 focus:ring-indigo-500"
                                  placeholder="Tambahkan catatan untuk pegawai..."></textarea>
                    </div>

                    <!-- Actions -->
                    <div class="flex gap-3 pt-2">
                        <button wire:click="reject"
                                class="flex-1 bg-rose-50 hover:bg-rose-100 text-rose-600 font-bold py-3 rounded-xl transition-all">
                            Tolak
                        </button>
                        <button wire:click="approve"
                                class="flex-1 bg-emerald-600 hover:bg-emerald-700 text-white font-bold py-3 rounded-xl transition-all shadow-lg shadow-emerald-600/20">
                            Setujui
                        </button>
                    </div>
                    @else
                    <div class="bg-slate-50 rounded-xl p-3 text-sm text-slate-600">
                        @if($this->selectedRequest->review_notes)
                            <span class="font-bold">Catatan:</span> {{ $this->selectedRequest->review_notes }}
                        @else
                            Permintaan ini sudah ditinjau.
                        @endif
                    </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
    @endif
</div>
