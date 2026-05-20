<div class="border-l-2 border-slate-200 pl-4 {{ $level > 0 ? 'ml-8' : '' }}">
    <div class="flex items-center justify-between py-4 px-5 rounded-2xl hover:bg-slate-50 transition-all duration-300 group">
        <div class="flex items-center gap-4 flex-1">
            <!-- Icon & Jenis Badge -->
            <div class="flex items-center gap-3">
                @if($unit->children->count() > 0)
                    <div class="w-10 h-10 rounded-xl bg-amber-50 text-amber-600 flex items-center justify-center">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M22 19a2 2 0 0 1-2 2H4a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h5l2 3h9a2 2 0 0 1 2 2z"></path></svg>
                    </div>
                @else
                    <div class="w-10 h-10 rounded-xl bg-slate-100 text-slate-400 flex items-center justify-center">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path><polyline points="14 2 14 8 20 8"></polyline></svg>
                    </div>
                @endif
                
                @php
                    $jenisColor = match($unit->jenis) {
                        'rektorat' => 'text-red-600 bg-red-50 border-red-100',
                        'fakultas' => 'text-blue-600 bg-blue-50 border-blue-100',
                        'jurusan' => 'text-emerald-600 bg-emerald-50 border-emerald-100',
                        'prodi' => 'text-purple-600 bg-purple-50 border-purple-100',
                        'biro' => 'text-amber-600 bg-amber-50 border-amber-100',
                        'lembaga' => 'text-cyan-600 bg-cyan-50 border-cyan-100',
                        'upt' => 'text-pink-600 bg-pink-50 border-pink-100',
                        default => 'text-slate-600 bg-slate-50 border-slate-100'
                    };
                @endphp
                <span class="text-[10px] font-black uppercase tracking-widest px-3 py-1.5 rounded-lg border {{ $jenisColor }}">
                    {{ ucfirst($unit->jenis) }}
                </span>
            </div>
            
            <!-- Unit Info -->
            <div class="flex-1">
                <div class="flex items-center gap-3">
                    <span class="font-black text-slate-800 tracking-tight">{{ $unit->nama }}</span>
                    <span class="font-mono text-[10px] font-bold text-indigo-600 bg-indigo-50 px-2 py-1 rounded-lg border border-indigo-100">{{ $unit->kode }}</span>
                    
                    @if(!$unit->aktif)
                        <span class="text-[10px] font-black uppercase tracking-widest px-2 py-1 rounded-lg border bg-red-50 text-red-600 border-red-100">
                            Nonaktif
                        </span>
                    @endif
                </div>
                
                <div class="flex items-center gap-4 mt-2">
                    @if($unit->kepalaUnit)
                        <div class="text-[10px] font-bold text-slate-400 flex items-center gap-1">
                            <svg xmlns="http://www.w3.org/2000/svg" class="w-3 h-3" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"></path><circle cx="12" cy="7" r="4"></circle></svg>
                            {{ $unit->kepalaUnit->nama_lengkap }}
                        </div>
                    @endif
                    
                    @if($unit->children->count() > 0)
                        <div class="text-[10px] font-bold text-slate-400 flex items-center gap-1">
                            <svg xmlns="http://www.w3.org/2000/svg" class="w-3 h-3" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"></path><circle cx="9" cy="7" r="4"></circle><path d="M23 21v-2a4 4 0 0 0-3-3.87"></path><path d="M16 3.13a4 4 0 0 1 0 7.75"></path></svg>
                            {{ $unit->children->count() }} sub-unit
                        </div>
                    @endif
                </div>
            </div>
        </div>
        
        <!-- Actions -->
        <div class="flex items-center gap-1 opacity-0 group-hover:opacity-100 transition-opacity">
            <button wire:click="edit('{{ $unit->id }}')" class="p-2 text-indigo-600 hover:bg-indigo-50 rounded-xl transition-colors" title="Edit">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"></path><path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"></path></svg>
            </button>
            <button wire:click="toggleAktif('{{ $unit->id }}')" class="p-2 {{ $unit->aktif ? 'text-emerald-600 hover:bg-emerald-50' : 'text-slate-400 hover:bg-slate-100' }} rounded-xl transition-colors" title="{{ $unit->aktif ? 'Nonaktifkan' : 'Aktifkan' }}">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
                    @if($unit->aktif)
                        <path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"></path><polyline points="22 4 12 14.01 9 11.01"></polyline>
                    @else
                        <circle cx="12" cy="12" r="10"></circle><line x1="4.93" y1="4.93" x2="19.07" y2="19.07"></line>
                    @endif
                </svg>
            </button>
            <button wire:click="delete('{{ $unit->id }}')" wire:confirm="Apakah Anda yakin ingin menghapus unit kerja ini?" class="p-2 text-red-600 hover:bg-red-50 rounded-xl transition-colors" title="Hapus">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="3 6 5 6 21 6"></polyline><path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"></path></svg>
            </button>
        </div>
    </div>
    
    @if($unit->children->count() > 0)
        <div class="mt-1 space-y-1">
            @foreach($unit->children as $child)
                @include('livewire.dashboard.master-data.unit-kerja.tree-item', ['unit' => $child, 'level' => $level + 1])
            @endforeach
        </div>
    @endif
</div>
