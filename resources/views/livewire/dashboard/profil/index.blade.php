<div class="animate-fade-in-up pb-20">
    <script>
        document.addEventListener('livewire:initialized', () => {
             @this.on('alert', (event) => {
                 Swal.fire({
                     icon: event[0].type,
                     title: event[0].type === 'success' ? 'Berhasil!' : 'Gagal!',
                     text: event[0].message,
                     confirmButtonColor: '#4f46e5'
                 });
             });

             @if(session()->has('success'))
                 Swal.fire({
                     icon: 'success',
                     title: 'Berhasil!',
                     text: "{{ session('success') }}",
                     confirmButtonColor: '#4f46e5'
                 });
             @endif
        });
    </script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <!-- Header -->
    <div class="mb-8 flex flex-col md:flex-row md:items-center justify-between gap-4">
        <div>
            <div class="flex items-center gap-2 text-slate-400 mb-2">
                <a href="{{ route('dashboard') }}" class="hover:text-indigo-600 transition text-sm font-medium">Dashboard</a>
                <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="9 18 15 12 9 6"></polyline></svg>
                <span class="text-slate-600 font-bold text-sm">Profil Saya</span>
            </div>
            <h2 class="text-2xl font-black text-slate-800 tracking-tight">Profil Saya</h2>
        </div>
        <div class="flex flex-wrap gap-3">
            <a href="{{ route('dashboard') }}" class="px-5 py-2.5 bg-white border border-slate-200 text-slate-600 font-bold rounded-xl hover:bg-slate-50 transition flex items-center gap-2 text-sm shadow-sm">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><line x1="19" y1="12" x2="5" y2="12"></line><polyline points="12 19 5 12 12 5"></polyline></svg>
                Kembali
            </a>
            <button wire:click="syncWithApi" wire:loading.attr="disabled" class="px-5 py-2.5 bg-indigo-50 text-indigo-600 font-bold rounded-xl border border-indigo-100 hover:bg-indigo-100 transition flex items-center gap-2 text-sm disabled:opacity-50">
                <svg wire:loading.class="animate-spin" xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M23 4v6h-6"></path><path d="M1 20v-6h6"></path><path d="M3.51 9a9 9 0 0 1 14.85-3.36L23 10M1 14l4.64 4.36A9 9 0 0 0 20.49 15"></path></svg>
                <span wire:loading.remove>Sinkronkan API</span>
                <span wire:loading>Proses...</span>
            </button>
            <a href="{{ route('profil.edit') }}" class="px-5 py-2.5 bg-indigo-600 text-white font-bold rounded-xl shadow-lg shadow-indigo-200 hover:bg-indigo-700 transition flex items-center gap-2 text-sm">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"></path><path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"></path></svg>
                Edit Profil
            </a>
        </div>
    </div>

    @if(!$userDetail)
        <div class="bg-amber-50 border border-amber-200 p-10 rounded-3xl text-center shadow-sm">
            <div class="w-16 h-16 bg-amber-100 text-amber-600 rounded-full flex items-center justify-center mx-auto mb-6">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-8 h-8" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M10.29 3.86L1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0z"></path><line x1="12" y1="9" x2="12" y2="13"></line><line x1="12" y1="17" x2="12.01" y2="17"></line></svg>
            </div>
            <h3 class="text-xl font-black text-amber-900 mb-2 uppercase tracking-tight">Data Profil Belum Lengkap</h3>
            <p class="text-amber-800/80 mb-8 font-medium">Informasi personal Anda belum tersedia di sistem. Silakan sinkronisasi atau isi secara manual.</p>
            <a href="{{ route('profil.edit') }}" class="inline-flex items-center gap-2 px-8 py-3 bg-amber-600 text-white font-bold rounded-2xl shadow-lg shadow-amber-200 hover:bg-amber-700 transition uppercase text-xs tracking-widest">
                Lengkapi Profil Sekarang
            </a>
        </div>
    @else
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            <!-- Summary Card -->
            <div class="lg:col-span-1">
                <div class="bg-white p-8 rounded-3xl shadow-xl shadow-slate-200/50 border border-slate-100 text-center relative overflow-hidden group">
                    <div class="absolute top-0 left-0 w-full h-24 bg-gradient-to-r from-indigo-500 to-purple-600"></div>
                    
                    <div class="relative mt-8 mb-6">
                        <div class="w-24 h-24 bg-white p-1 rounded-full mx-auto shadow-lg relative z-10 overflow-hidden">
                            @if($userDetail->foto)
                                <img src="{{ asset('storage/' . $userDetail->foto) }}" class="w-full h-full rounded-full object-cover">
                            @else
                                <div class="w-full h-full rounded-full bg-slate-100 flex items-center justify-center text-slate-400">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="w-10 h-10" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"></path><circle cx="12" cy="7" r="4"></circle></svg>
                                </div>
                            @endif
                        </div>
                    </div>

                    <h3 class="text-xl font-black text-slate-800 tracking-tight">{{ $userDetail->nama_lengkap }}</h3>
                    <p class="text-indigo-600 font-black uppercase tracking-[0.2em] text-[10px] mt-2">{{ $role }}</p>
                    
                    <div class="mt-8 pt-8 border-t border-slate-50 grid grid-cols-1 gap-3 text-left">
                        <div class="flex items-center gap-4 p-3 rounded-2xl bg-slate-50 group-hover:bg-indigo-50 transition-colors">
                            <div class="w-9 h-9 rounded-xl bg-white flex items-center justify-center text-slate-400 shadow-sm">
                                <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="11" width="18" height="11" rx="2" ry="2"></rect><path d="M7 11V7a5 5 0 0 1 10 0v4"></path></svg>
                            </div>
                            <div>
                                <span class="text-[9px] font-black text-slate-400 uppercase tracking-widest block">ID Identitas</span>
                                <span class="font-bold text-slate-700 text-sm italic">
                                    @if($role == 'dosen') {{ $roleDetail->nidn ?? '-' }} 
                                    @elseif($role == 'pegawai') {{ $roleDetail->nip ?? '-' }}
                                    @elseif($role == 'mahasiswa') {{ $roleDetail->nim ?? '-' }}
                                    @endif
                                </span>
                            </div>
                        </div>
                        <div class="flex items-center gap-4 p-3 rounded-2xl bg-slate-50 group-hover:bg-indigo-50 transition-colors">
                            <div class="w-9 h-9 rounded-xl bg-white flex items-center justify-center text-slate-400 shadow-sm">
                                <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"></path><polyline points="22,6 12,13 2,6"></polyline></svg>
                            </div>
                            <div>
                                <span class="text-[9px] font-black text-slate-400 uppercase tracking-widest block">Email Kampus</span>
                                <span class="font-bold text-slate-700 truncate block max-w-[150px] text-sm italic">{{ $userDetail->email_kampus ?? '-' }}</span>
                            </div>
                        </div>

                        @if($userDetail->no_hp)
                        <a href="https://wa.me/{{ str_starts_with(preg_replace('/[^0-9]/', '', $userDetail->no_hp), '0') ? '62' . substr(preg_replace('/[^0-9]/', '', $userDetail->no_hp), 1) : preg_replace('/[^0-9]/', '', $userDetail->no_hp) }}" target="_blank" class="flex items-center gap-4 p-3 rounded-2xl bg-emerald-50 hover:bg-emerald-100 transition-colors">
                            <div class="w-9 h-9 rounded-xl bg-white flex items-center justify-center text-emerald-500 shadow-sm">
                                <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 11.5a8.38 8.38 0 0 1-.9 3.8 8.5 8.5 0 0 1-7.6 4.7 8.38 8.38 0 0 1-3.8-.9L3 21l1.9-5.7a8.38 8.38 0 0 1-.9-3.8 8.5 8.5 0 0 1 4.7-7.6 8.38 8.38 0 0 1 3.8-.9h.5a8.48 8.48 0 0 1 8 8v.5z"></path></svg>
                            </div>
                            <div>
                                <span class="text-[9px] font-black text-emerald-600 uppercase tracking-widest block">WhatsApp</span>
                                <span class="font-bold text-emerald-700 text-sm italic">{{ $userDetail->no_hp }}</span>
                            </div>
                        </a>
                        @endif
                    </div>

                    <div class="mt-8">
                        <a href="{{ route('profil.detail') }}" class="w-full py-4 bg-indigo-600 text-white font-bold rounded-2xl shadow-xl shadow-indigo-100 hover:bg-indigo-700 hover:-translate-y-0.5 transition flex items-center justify-center gap-2 text-xs uppercase tracking-widest">
                            <span>Profil Lengkap</span>
                            <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><line x1="5" y1="12" x2="19" y2="12"></line><polyline points="12 5 19 12 12 19"></polyline></svg>
                        </a>
                    </div>
                </div>
            </div>

            <!-- Side Info: Basic Details -->
            <div class="lg:col-span-2 space-y-6">
                <div class="bg-white p-8 rounded-3xl shadow-sm border border-slate-100">
                    <h4 class="text-base font-black text-slate-800 mb-6 flex items-center gap-3 uppercase tracking-tighter">
                        <span class="w-2 h-2 bg-indigo-600 rounded-full animate-pulse"></span>
                        Informasi Dasar
                    </h4>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-x-12 gap-y-6">
                        <div class="space-y-1">
                            <span class="text-[10px] font-black text-slate-300 uppercase tracking-widest">NIK (KTP)</span>
                            <p class="text-slate-700 font-bold text-sm">{{ $userDetail->nik ?? '-' }}</p>
                        </div>
                        <div class="space-y-1">
                            <span class="text-[10px] font-black text-slate-300 uppercase tracking-widest">No. Kartu Keluarga</span>
                            <p class="text-slate-700 font-bold text-sm">{{ $userDetail->no_kk ?? '-' }}</p>
                        </div>
                        <div class="space-y-1">
                            <span class="text-[10px] font-black text-slate-300 uppercase tracking-widest">Tempat, Tanggal Lahir</span>
                            <p class="text-slate-700 font-bold text-sm">
                                {{ $userDetail->tempat_lahir ?? '-' }}, {{ $userDetail->tanggal_lahir ? \Carbon\Carbon::parse($userDetail->tanggal_lahir)->translatedFormat('d F Y') : '-' }}
                            </p>
                        </div>
                        <div class="space-y-1">
                            <span class="text-[10px] font-black text-slate-300 uppercase tracking-widest">Jenis Kelamin</span>
                            <p class="text-slate-700 font-bold text-sm">
                                {{ $userDetail->jenis_kelamin == 'L' ? 'Laki-laki' : ($userDetail->jenis_kelamin == 'P' ? 'Perempuan' : '-') }}
                            </p>
                        </div>
                        <div class="space-y-1">
                            <span class="text-[10px] font-black text-slate-300 uppercase tracking-widest">Agama</span>
                            <p class="text-slate-700 font-bold text-sm">{{ $userDetail->agama->nama ?? '-' }}</p>
                        </div>
                        <div class="space-y-1">
                            <span class="text-[10px] font-black text-slate-300 uppercase tracking-widest">No. WhatsApp</span>
                            <p class="text-slate-700 font-bold text-sm italic underline text-indigo-600">{{ $userDetail->no_hp ?? '-' }}</p>
                        </div>
                    </div>
                </div>

                <div class="bg-white p-8 rounded-3xl shadow-sm border border-slate-100">
                    <h4 class="text-base font-black text-slate-800 mb-6 flex items-center gap-3 uppercase tracking-tighter">
                        <span class="w-2 h-2 bg-purple-600 rounded-full animate-pulse"></span>
                        Penempatan / Unit
                    </h4>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-x-12 gap-y-6 text-sm">
                        @if($role == 'dosen' && $roleDetail)
                            <div class="space-y-1">
                                <span class="text-[10px] font-black text-slate-300 uppercase tracking-widest">Fakultas</span>
                                <p class="text-slate-700 font-bold">{{ $roleDetail->fakultas->nama ?? '-' }}</p>
                            </div>
                            <div class="space-y-1">
                                <span class="text-[10px] font-black text-slate-300 uppercase tracking-widest">Program Studi</span>
                                <p class="text-slate-700 font-bold">{{ $roleDetail->prodi->nama ?? '-' }}</p>
                            </div>
                        @elseif($role == 'pegawai' && $roleDetail)
                            <div class="space-y-1">
                                <span class="text-[10px] font-black text-slate-300 uppercase tracking-widest">Unit Kerja</span>
                                <p class="text-slate-700 font-bold">{{ $roleDetail->unit_kerja ?? '-' }}</p>
                            </div>
                            <div class="space-y-1">
                                <span class="text-[10px] font-black text-slate-300 uppercase tracking-widest">Divisi</span>
                                <p class="text-slate-700 font-bold">{{ $roleDetail->divisi ?? '-' }}</p>
                            </div>
                        @elseif($role == 'mahasiswa' && $roleDetail)
                            <div class="space-y-1">
                                <span class="text-[10px] font-black text-slate-300 uppercase tracking-widest">Fakultas / Prodi</span>
                                <p class="text-slate-700 font-bold">{{ $roleDetail->fakultas->nama ?? '-' }} / {{ $roleDetail->prodi->nama ?? '-' }}</p>
                            </div>
                            <div class="space-y-1">
                                <span class="text-[10px] font-black text-slate-300 uppercase tracking-widest">Semester</span>
                                <p class="text-slate-700 font-bold">Semester {{ $roleDetail->semester ?? '-' }}</p>
                            </div>
                        @else
                            <p class="text-slate-400 italic text-xs">Data penempatan belum tersedia.</p>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    @endif
</div>
