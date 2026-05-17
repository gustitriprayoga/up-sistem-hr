<div class="animate-fade-in-up pb-20" x-data="{ 
    showModal: false, 
    fileUrl: '', 
    fileType: '',
    activeTab: 'pribadi',
    openFile(url) {
        this.fileUrl = url;
        const ext = url.split('.').pop().toLowerCase();
        if (['jpg', 'jpeg', 'png', 'webp', 'gif'].includes(ext)) {
            this.fileType = 'image';
        } else if (ext === 'pdf') {
            this.fileType = 'pdf';
        } else {
            this.fileType = 'other';
        }
        this.showModal = true;
        document.body.classList.add('overflow-hidden');
    },
    closeModal() {
        this.showModal = false;
        document.body.classList.remove('overflow-hidden');
    }
}">
    <!-- Top Bar Navigation -->
    <div class="mb-10 flex flex-col md:flex-row md:items-center justify-between gap-6">
        <div>
            <div class="flex items-center gap-2 text-slate-400 mb-3">
                <a href="{{ route('admin.pegawai') }}" class="hover:text-indigo-600 transition text-xs font-bold uppercase tracking-wider text-slate-400">Manajemen Pegawai</a>
                <svg xmlns="http://www.w3.org/2000/svg" class="w-3 h-3 opacity-50" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3"><polyline points="9 18 15 12 9 6"></polyline></svg>
                <span class="text-slate-600 font-bold text-xs uppercase tracking-wider">Profil Detail</span>
            </div>
            <h2 class="text-3xl font-black text-slate-800 tracking-tight flex items-center gap-3">
                Profil Lengkap Personil
                @if($user->aktif)
                    <span class="inline-flex items-center px-3 py-1 bg-emerald-50 text-emerald-600 text-[10px] font-black uppercase tracking-widest rounded-lg border border-emerald-100">Aktif</span>
                @endif
            </h2>
        </div>
        <div class="flex items-center gap-3">
            <a href="{{ route('admin.pegawai') }}" class="px-6 py-3 bg-white border-2 border-slate-100 text-slate-600 font-black rounded-2xl hover:border-slate-300 transition flex items-center gap-3 text-xs uppercase tracking-widest shadow-sm">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><line x1="19" y1="12" x2="5" y2="12"></line><polyline points="12 19 5 12 12 5"></polyline></svg>
                Daftar Pegawai
            </a>
            <a href="{{ route('admin.pegawai.edit', $user->id) }}" class="px-6 py-3 bg-indigo-600 text-white font-black rounded-2xl hover:bg-indigo-700 transition flex items-center gap-3 text-xs uppercase tracking-widest shadow-lg shadow-indigo-100">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"></path><path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"></path></svg>
                Edit Data
            </a>
        </div>
    </div>

    @if(!$userDetail)
        <div class="bg-white p-16 rounded-[3rem] border-2 border-dashed border-slate-200 text-center shadow-sm">
            <div class="w-24 h-24 bg-amber-50 rounded-[2rem] flex items-center justify-center mx-auto mb-8 text-amber-500">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-12 h-12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M10.29 3.86L1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0z"></path><line x1="12" y1="9" x2="12" y2="13"></line><line x1="12" y1="17" x2="12.01" y2="17"></line></svg>
            </div>
            <h3 class="text-2xl font-black text-slate-800 mb-3 tracking-tight">Data Profil Belum Sinkron</h3>
            <p class="text-slate-500 max-w-md mx-auto font-medium leading-relaxed">Sistem belum menemukan data detail untuk akun ini. Pastikan Anda telah melakukan sinkronisasi dengan API Sains atau melengkapi profil melalui dashboard user.</p>
        </div>
    @else
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-10">
            <!-- Sidebar: Identity Card (4 columns) -->
            <div class="lg:col-span-4 space-y-8">
                <div class="bg-white rounded-[3.5rem] shadow-sm border border-slate-100 overflow-hidden">
                    <div class="h-32 bg-gradient-to-br from-indigo-900 to-slate-900 relative">
                        <div class="absolute -bottom-14 left-1/2 -translate-x-1/2 p-2 bg-white rounded-[2.5rem] shadow-xl">
                            <div class="w-28 h-28 rounded-[2rem] bg-indigo-600 flex items-center justify-center text-white text-4xl font-black shadow-inner">
                                {{ substr($user->name, 0, 1) }}
                            </div>
                        </div>
                    </div>
                    <div class="pt-20 pb-12 px-10 text-center border-b border-slate-50">
                        <h3 class="text-2xl font-black text-slate-800 tracking-tight mb-2">{{ $userDetail->nama_lengkap }}</h3>
                        <p class="text-indigo-600 font-black text-xs uppercase tracking-[0.2em] mb-8">{{ $role == 'dosen' ? 'Dosen Akademik' : 'Tenaga Kependidikan' }}</p>
                        
                        <div class="flex flex-wrap justify-center gap-3 mb-10">
                            <div class="px-4 py-2 bg-slate-50 text-slate-600 text-[10px] font-black rounded-xl border border-slate-100 uppercase tracking-tighter shadow-sm">
                                ID: {{ $user->username }}
                            </div>
                            @if($role == 'dosen' && ($roleDetail->nidn ?? null))
                                <div class="px-4 py-2 bg-indigo-50 text-indigo-600 text-[10px] font-black rounded-xl border border-indigo-100 uppercase tracking-tighter shadow-sm">
                                    NIDN: {{ $roleDetail->nidn }}
                                </div>
                            @elseif($role == 'pegawai' && ($roleDetail->nip ?? null))
                                <div class="px-4 py-2 bg-indigo-50 text-indigo-600 text-[10px] font-black rounded-xl border border-indigo-100 uppercase tracking-tighter shadow-sm">
                                    NIP: {{ $roleDetail->nip }}
                                </div>
                            @endif
                        </div>

                        <div class="space-y-4">
                            <div class="flex items-center gap-4 p-5 bg-slate-50 rounded-[2rem] group hover:bg-emerald-50 transition-all duration-300">
                                <div class="w-12 h-12 rounded-2xl bg-white flex items-center justify-center text-slate-400 group-hover:text-emerald-600 group-hover:scale-110 shadow-sm transition-all">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"></path></svg>
                                </div>
                                <div class="text-left overflow-hidden">
                                    <p class="text-[10px] font-black text-slate-400 uppercase tracking-widest mb-0.5">WhatsApp</p>
                                    <p class="text-sm font-black text-slate-700 truncate group-hover:text-emerald-700 tracking-tight">{{ $userDetail->no_hp ?? '-' }}</p>
                                </div>
                            </div>
                            <div class="flex items-center gap-4 p-5 bg-slate-50 rounded-[2rem] group hover:bg-indigo-50 transition-all duration-300">
                                <div class="w-12 h-12 rounded-2xl bg-white flex items-center justify-center text-slate-400 group-hover:text-indigo-600 group-hover:scale-110 shadow-sm transition-all">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"></path><polyline points="22,6 12,13 2,6"></polyline></svg>
                                </div>
                                <div class="text-left overflow-hidden">
                                    <p class="text-[10px] font-black text-slate-400 uppercase tracking-widest mb-0.5">Email Kampus</p>
                                    <p class="text-sm font-black text-slate-700 truncate group-hover:text-indigo-700 tracking-tight">{{ $userDetail->email_kampus ?? '-' }}</p>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="px-10 py-6 bg-slate-50 flex items-center justify-between">
                         <span class="text-[10px] font-black text-slate-400 uppercase tracking-widest">Update Terakhir</span>
                         <span class="text-[10px] font-black text-slate-600 uppercase">{{ $userDetail->updated_at->diffForHumans() }}</span>
                    </div>
                </div>

                <!-- Identity Files Card -->
                <div class="bg-white rounded-[3rem] shadow-sm border border-slate-100 p-10">
                    <h4 class="text-xs font-black text-slate-800 uppercase tracking-[0.2em] mb-8 flex items-center gap-4">
                        <span class="w-2.5 h-7 bg-indigo-600 rounded-full"></span>
                        Berkas Digital
                    </h4>
                    <div class="space-y-4">
                        <div class="p-6 bg-slate-50 rounded-[2rem] border border-slate-100 flex items-center justify-between group hover:border-indigo-200 transition-colors">
                            <div class="flex items-center gap-5">
                                <div class="w-14 h-14 rounded-2xl bg-white flex items-center justify-center text-indigo-600 shadow-sm group-hover:rotate-6 transition-transform">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="w-7 h-7" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path><polyline points="14 2 14 8 20 8"></polyline></svg>
                                </div>
                                <div>
                                    <p class="text-xs font-black text-slate-800 mb-1 uppercase tracking-tighter">Kartu Penduduk</p>
                                    <p class="text-[10px] font-bold text-slate-400 uppercase tracking-widest">{{ $userDetail->file_ktp ? 'Sudah Verifikasi' : 'Tidak Ada' }}</p>
                                </div>
                            </div>
                            @if($userDetail->file_ktp)
                                <button @click="openFile('{{ Storage::url($userDetail->file_ktp) }}')" class="w-12 h-12 flex items-center justify-center hover:bg-indigo-600 hover:text-white rounded-xl transition text-slate-400 shadow-sm bg-white border border-slate-100">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"></path><circle cx="12" cy="12" r="3"></circle></svg>
                                </button>
                            @endif
                        </div>
                        <div class="p-6 bg-slate-50 rounded-[2rem] border border-slate-100 flex items-center justify-between group hover:border-indigo-200 transition-colors">
                            <div class="flex items-center gap-5">
                                <div class="w-14 h-14 rounded-2xl bg-white flex items-center justify-center text-indigo-600 shadow-sm group-hover:rotate-6 transition-transform">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="w-7 h-7" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path><polyline points="14 2 14 8 20 8"></polyline></svg>
                                </div>
                                <div>
                                    <p class="text-xs font-black text-slate-800 mb-1 uppercase tracking-tighter">Kartu Keluarga</p>
                                    <p class="text-[10px] font-bold text-slate-400 uppercase tracking-widest">{{ $userDetail->file_kk ? 'Sudah Verifikasi' : 'Tidak Ada' }}</p>
                                </div>
                            </div>
                            @if($userDetail->file_kk)
                                <button @click="openFile('{{ Storage::url($userDetail->file_kk) }}')" class="w-12 h-12 flex items-center justify-center hover:bg-indigo-600 hover:text-white rounded-xl transition text-slate-400 shadow-sm bg-white border border-slate-100">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"></path><circle cx="12" cy="12" r="3"></circle></svg>
                                </button>
                            @endif
                        </div>
                    </div>
                </div>
            </div>

            <!-- Main Content: Detailed Information (8 columns) -->
            <div class="lg:col-span-8 space-y-8">
                <!-- Navigation Tabs -->
                <div class="flex items-center gap-2 p-2 bg-white rounded-3xl border border-slate-100 shadow-sm overflow-x-auto no-scrollbar">
                    <button @click="activeTab = 'pribadi'" :class="activeTab === 'pribadi' ? 'bg-indigo-600 text-white shadow-lg shadow-indigo-100' : 'text-slate-500 hover:bg-slate-50'" class="px-8 py-3.5 rounded-2xl font-black text-[10px] uppercase tracking-widest transition-all whitespace-nowrap">Data Pribadi</button>
                    <button @click="activeTab = 'akademik'" :class="activeTab === 'akademik' ? 'bg-indigo-600 text-white shadow-lg shadow-indigo-100' : 'text-slate-500 hover:bg-slate-50'" class="px-8 py-3.5 rounded-2xl font-black text-[10px] uppercase tracking-widest transition-all whitespace-nowrap">Data {{ $role == 'dosen' ? 'Akademik' : 'Struktural' }}</button>
                    <button @click="activeTab = 'pendidikan'" :class="activeTab === 'pendidikan' ? 'bg-indigo-600 text-white shadow-lg shadow-indigo-100' : 'text-slate-500 hover:bg-slate-50'" class="px-8 py-3.5 rounded-2xl font-black text-[10px] uppercase tracking-widest transition-all whitespace-nowrap">Riwayat Pendidikan</button>
                    <button @click="activeTab = 'karir'" :class="activeTab === 'karir' ? 'bg-indigo-600 text-white shadow-lg shadow-indigo-100' : 'text-slate-500 hover:bg-slate-50'" class="px-8 py-3.5 rounded-2xl font-black text-[10px] uppercase tracking-widest transition-all whitespace-nowrap">Karir & Organisasi</button>
                </div>

                <!-- Tab: Pribadi -->
                <div x-show="activeTab === 'pribadi'" x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0 translate-y-4" x-transition:enter-end="opacity-100 translate-y-0" class="space-y-8">
                    <div class="bg-white rounded-[3.5rem] shadow-sm border border-slate-100 overflow-hidden">
                        <div class="px-10 py-8 border-b border-slate-50 flex items-center justify-between">
                            <h3 class="text-xl font-black text-slate-800 tracking-tight flex items-center gap-4">
                                <div class="w-12 h-12 rounded-2xl bg-indigo-50 text-indigo-600 flex items-center justify-center">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"></path><circle cx="12" cy="7" r="4"></circle></svg>
                                </div>
                                Identitas Personal
                            </h3>
                        </div>
                        <div class="p-10 md:p-12">
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-y-10 gap-x-16 text-sm">
                                <div>
                                    <span class="text-[10px] font-black text-slate-400 uppercase tracking-widest block mb-3">NIK (Penduduk)</span>
                                    <p class="text-slate-800 font-bold text-lg leading-none tracking-tight">{{ $userDetail->nik ?? '-' }}</p>
                                </div>
                                <div>
                                    <span class="text-[10px] font-black text-slate-400 uppercase tracking-widest block mb-3">No. Kartu Keluarga</span>
                                    <p class="text-slate-800 font-bold text-lg leading-none tracking-tight">{{ $userDetail->no_kk ?? '-' }}</p>
                                </div>
                                <div>
                                    <span class="text-[10px] font-black text-slate-400 uppercase tracking-widest block mb-3">Tempat & Tanggal Lahir</span>
                                    <p class="text-slate-800 font-bold text-base leading-none">{{ $userDetail->tempat_lahir ?? '-' }}, {{ $userDetail->tanggal_lahir ? \Carbon\Carbon::parse($userDetail->tanggal_lahir)->translatedFormat('d F Y') : '-' }}</p>
                                </div>
                                <div>
                                    <span class="text-[10px] font-black text-slate-400 uppercase tracking-widest block mb-3">Jenis Kelamin</span>
                                    <p class="text-slate-800 font-bold text-base leading-none">{{ $userDetail->jenis_kelamin ?? '-' }}</p>
                                </div>
                                <div>
                                    <span class="text-[10px] font-black text-slate-400 uppercase tracking-widest block mb-3">Agama</span>
                                    <p class="text-slate-800 font-bold text-base leading-none">{{ $userDetail->agama->nama ?? '-' }}</p>
                                </div>
                                <div>
                                    <span class="text-[10px] font-black text-slate-400 uppercase tracking-widest block mb-3">Status Pernikahan</span>
                                    <p class="text-slate-800 font-bold text-base leading-none">{{ $userDetail->status_perkawinan ?? '-' }}</p>
                                </div>
                                <div class="md:col-span-2 p-8 bg-slate-50 rounded-[2.5rem] border border-slate-100 flex items-start gap-6">
                                    <div class="w-14 h-14 rounded-2xl bg-white flex items-center justify-center text-slate-400 shadow-sm shrink-0">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="w-7 h-7" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"></path><circle cx="12" cy="10" r="3"></circle></svg>
                                    </div>
                                    <div>
                                        <span class="text-[10px] font-black text-slate-400 uppercase tracking-widest block mb-2">Domisili Saat Ini</span>
                                        <p class="text-slate-700 font-bold text-base leading-relaxed italic">"{{ $userDetail->alamat_domisili ?? $userDetail->alamat_ktp ?? 'Alamat belum dilengkapi.' }}"</p>
                                        <p class="text-[10px] font-black text-indigo-600 uppercase tracking-widest mt-2">{{ $userDetail->kecamatan ?? '' }}, {{ $userDetail->kabupaten ?? '' }}</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Tab: Akademik -->
                <div x-show="activeTab === 'akademik'" style="display: none;" x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0 translate-y-4" x-transition:enter-end="opacity-100 translate-y-0" class="space-y-8">
                    <div class="bg-white rounded-[3.5rem] shadow-sm border border-slate-100 overflow-hidden">
                        <div class="px-10 py-8 border-b border-slate-50 flex items-center justify-between">
                            <h3 class="text-xl font-black text-slate-800 tracking-tight flex items-center gap-4">
                                <div class="w-12 h-12 rounded-2xl bg-purple-50 text-purple-600 flex items-center justify-center">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M22 10v6M2 10l10-5 10 5-10 5z"></path><path d="M6 12v5c3 3 9 3 12 0v-5"></path></svg>
                                </div>
                                Penempatan & Jabatan
                            </h3>
                        </div>
                        <div class="p-10 md:p-12">
                            @if($role == 'dosen' && $roleDetail)
                                <div class="grid grid-cols-1 md:grid-cols-2 gap-y-10 gap-x-16 text-sm">
                                    <div>
                                        <span class="text-[10px] font-black text-slate-400 uppercase tracking-widest block mb-3">NIDN / NIDK</span>
                                        <p class="text-indigo-600 font-black text-3xl tracking-tighter">{{ $roleDetail->nidn ?? '-' }}</p>
                                    </div>
                                    <div>
                                        <span class="text-[10px] font-black text-slate-400 uppercase tracking-widest block mb-3">Fakultas Utama</span>
                                        <p class="text-slate-800 font-bold text-lg leading-none tracking-tight">{{ $roleDetail->fakultas->nama ?? '-' }}</p>
                                    </div>
                                    <div>
                                        <span class="text-[10px] font-black text-slate-400 uppercase tracking-widest block mb-3">Homebase Program Studi</span>
                                        <p class="text-slate-800 font-bold text-lg leading-none tracking-tight">{{ $roleDetail->prodi->nama ?? '-' }}</p>
                                    </div>
                                    <div>
                                        <span class="text-[10px] font-black text-slate-400 uppercase tracking-widest block mb-3">Jabatan Akademik Terakhir</span>
                                        <p class="text-slate-800 font-bold text-lg leading-none tracking-tight">{{ $roleDetail->jabatan_fungsional ?? '-' }}</p>
                                    </div>
                                </div>
                            @elseif($role == 'pegawai' && $roleDetail)
                                <div class="grid grid-cols-1 md:grid-cols-2 gap-y-10 gap-x-16 text-sm">
                                    <div>
                                        <span class="text-[10px] font-black text-slate-400 uppercase tracking-widest block mb-3">Nomor Induk Pegawai (NIP)</span>
                                        <p class="text-indigo-600 font-black text-3xl tracking-tighter">{{ $roleDetail->nip ?? '-' }}</p>
                                    </div>
                                    <div>
                                        <span class="text-[10px] font-black text-slate-400 uppercase tracking-widest block mb-3">Unit Kerja Penempatan</span>
                                        <p class="text-slate-800 font-bold text-lg leading-none tracking-tight">{{ $roleDetail->unit_kerja ?? '-' }}</p>
                                    </div>
                                    <div>
                                        <span class="text-[10px] font-black text-slate-400 uppercase tracking-widest block mb-3">Divisi / Biro / Bagian</span>
                                        <p class="text-slate-800 font-bold text-lg leading-none tracking-tight">{{ $roleDetail->divisi ?? '-' }}</p>
                                    </div>
                                    <div>
                                        <span class="text-[10px] font-black text-slate-400 uppercase tracking-widest block mb-3">Jabatan Struktural</span>
                                        <p class="text-slate-800 font-bold text-lg leading-none tracking-tight">{{ $roleDetail->jabatan_struktural ?? '-' }}</p>
                                    </div>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>

                <!-- Tab: Pendidikan -->
                <div x-show="activeTab === 'pendidikan'" style="display: none;" x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0 translate-y-4" x-transition:enter-end="opacity-100 translate-y-0" class="space-y-8">
                    <div class="bg-white rounded-[3.5rem] shadow-sm border border-slate-100 overflow-hidden">
                        <div class="px-10 py-8 border-b border-slate-50 flex items-center justify-between">
                            <h3 class="text-xl font-black text-slate-800 tracking-tight flex items-center gap-4">
                                <div class="w-12 h-12 rounded-2xl bg-amber-50 text-amber-600 flex items-center justify-center">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M16 4h2a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2H6a2 2 0 0 1-2-2V6a2 2 0 0 1 2-2h2"></path><rect x="8" y="2" width="8" height="4" rx="1" ry="1"></rect></svg>
                                </div>
                                Rekam Jejak Akademik
                            </h3>
                        </div>
                        <div class="p-10 md:p-12">
                            <div class="space-y-8 relative before:absolute before:inset-0 before:ml-7 before:w-0.5 before:bg-slate-100 before:hidden md:before:block">
                                @forelse($userDetail->riwayatPendidikan as $pendidikan)
                                    <div class="relative flex flex-col md:flex-row gap-6 md:gap-12">
                                        <div class="w-14 h-14 rounded-2xl bg-white border-4 border-slate-50 text-indigo-600 flex items-center justify-center shrink-0 z-10 shadow-sm hidden md:flex font-black text-xs">
                                            {{ $pendidikan->jenjang }}
                                        </div>
                                        <div class="flex-1 bg-slate-50 p-8 rounded-[2.5rem] border border-slate-100 group hover:border-indigo-200 transition-colors">
                                            <div class="flex flex-col md:flex-row justify-between md:items-start gap-4">
                                                <div>
                                                    <span class="inline-block px-3 py-1 bg-indigo-100 text-indigo-700 text-[9px] font-black uppercase rounded-lg mb-3 tracking-widest md:hidden">Jenjang {{ $pendidikan->jenjang }}</span>
                                                    <h4 class="text-lg font-black text-slate-800 mb-1 tracking-tight">{{ $pendidikan->nama_institusi }}</h4>
                                                    <p class="text-sm font-bold text-slate-500 mb-4">{{ $pendidikan->program_studi }}</p>
                                                </div>
                                                <div class="px-4 py-2 bg-white rounded-xl border border-slate-100 text-slate-600 text-[10px] font-black uppercase tracking-widest shadow-sm self-start">
                                                    Lulus Th. {{ $pendidikan->tahun_lulus }}
                                                </div>
                                            </div>
                                            <div class="grid grid-cols-2 gap-4 mt-6 pt-6 border-t border-slate-200/50">
                                                <div>
                                                    <p class="text-[9px] font-black text-slate-400 uppercase tracking-widest mb-1">Gelar</p>
                                                    <p class="text-xs font-black text-slate-700">{{ $pendidikan->gelar_depan ? $pendidikan->gelar_depan . ' ' : '' }}{{ $pendidikan->gelar_belakang ?? '-' }}</p>
                                                </div>
                                                <div>
                                                    <p class="text-[9px] font-black text-slate-400 uppercase tracking-widest mb-1">IPK / Nilai</p>
                                                    <p class="text-xs font-black text-slate-700">{{ $pendidikan->ipk ?? '-' }}</p>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                @empty
                                    <p class="text-center py-10 text-slate-400 font-medium italic">Belum ada data riwayat pendidikan.</p>
                                @endforelse
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Tab: Karir -->
                <div x-show="activeTab === 'karir'" style="display: none;" x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0 translate-y-4" x-transition:enter-end="opacity-100 translate-y-0" class="space-y-8">
                    <!-- Riwayat Jabatan -->
                    <div class="bg-white rounded-[3.5rem] shadow-sm border border-slate-100 overflow-hidden">
                        <div class="px-10 py-8 border-b border-slate-50">
                            <h3 class="text-xl font-black text-slate-800 tracking-tight flex items-center gap-4">
                                <div class="w-12 h-12 rounded-2xl bg-blue-50 text-blue-600 flex items-center justify-center">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="2" y="7" width="20" height="14" rx="2" ry="2"></rect><path d="M16 21V5a2 2 0 0 0-2-2h-4a2 2 0 0 0-2 2v16"></path></svg>
                                </div>
                                Riwayat Jabatan & Kepangkatan
                            </h3>
                        </div>
                        <div class="p-10 md:p-12">
                            <div class="space-y-6">
                                @forelse($userDetail->riwayatJabatan as $riwayat)
                                    <div class="p-8 bg-slate-50 rounded-[2.5rem] border border-slate-100 flex flex-col md:flex-row justify-between gap-6 hover:border-indigo-200 transition-colors">
                                        <div>
                                            <h4 class="text-lg font-black text-slate-800 mb-1 tracking-tight">{{ $riwayat->jabatan->nama ?? $riwayat->nama_jabatan }}</h4>
                                            <p class="text-xs font-bold text-slate-500 uppercase tracking-widest mb-4">{{ $riwayat->unit_kerja ?? 'Universitas Pahlawan' }}</p>
                                            <div class="flex items-center gap-3">
                                                <span class="text-[10px] font-black text-slate-400 uppercase tracking-[0.2em]">Nomor SK:</span>
                                                <span class="text-[10px] font-black text-indigo-600 bg-white px-3 py-1 rounded-lg border border-slate-100">{{ $riwayat->no_sk ?? '-' }}</span>
                                            </div>
                                        </div>
                                        <div class="shrink-0 text-left md:text-right">
                                            <p class="text-[10px] font-black text-slate-400 uppercase tracking-widest mb-1 text-slate-400">Periode Jabatan</p>
                                            <p class="text-sm font-black text-slate-700 leading-none">
                                                {{ $riwayat->tgl_mulai ? \Carbon\Carbon::parse($riwayat->tgl_mulai)->format('Y') : '?' }}
                                                <span class="mx-2 text-slate-300">→</span>
                                                {{ $riwayat->tgl_selesai ? \Carbon\Carbon::parse($riwayat->tgl_selesai)->format('Y') : 'Sekarang' }}
                                            </p>
                                        </div>
                                    </div>
                                @empty
                                    <p class="text-center py-10 text-slate-400 font-medium italic">Belum ada data riwayat jabatan.</p>
                                @endforelse
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    @endif

    <!-- File Preview Modal (Teleported to Body) -->
    <template x-teleport="body">
        <div x-show="showModal" 
             class="fixed inset-0 z-[9999] flex items-center justify-center p-0 md:p-10 bg-slate-950/90 backdrop-blur-md"
             x-transition:enter="transition ease-out duration-300"
             x-transition:enter-start="opacity-0 scale-95"
             x-transition:enter-end="opacity-100 scale-100"
             x-transition:leave="transition ease-in duration-200"
             x-transition:leave-start="opacity-100 scale-100"
             x-transition:leave-end="opacity-0 scale-95"
             style="display: none;">
            
            <div class="bg-white rounded-none md:rounded-[3.5rem] shadow-2xl w-full max-w-5xl h-full md:h-auto md:max-h-[90vh] flex flex-col overflow-hidden relative"
                 @click.away="closeModal()">
                
                <div class="p-6 md:p-10 border-b border-slate-100 flex justify-between items-center bg-white flex-shrink-0 sticky top-0 z-10">
                    <div class="flex items-center gap-5">
                        <div class="p-4 bg-indigo-50 rounded-2xl text-indigo-600">
                            <svg xmlns="http://www.w3.org/2000/svg" class="w-7 h-7" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path><polyline points="14 2 14 8 20 8"></polyline></svg>
                        </div>
                        <div>
                            <h3 class="font-black text-slate-800 text-xl tracking-tight">Pratinjau Dokumen</h3>
                            <p class="text-[10px] font-black text-slate-400 uppercase tracking-widest mt-1">Dokumen Resmi Terverifikasi</p>
                        </div>
                    </div>
                    <button @click="closeModal()" class="w-12 h-12 flex items-center justify-center hover:bg-slate-100 rounded-2xl transition text-slate-400 hover:text-slate-600">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-8 h-8" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><line x1="18" y1="6" x2="6" y2="18"></line><line x1="6" y1="6" x2="18" y2="18"></line></svg>
                    </button>
                </div>

                <div class="flex-1 overflow-y-auto bg-slate-50 flex items-center justify-center p-6 md:p-16 min-h-0">
                    <template x-if="fileType === 'image'">
                        <img :src="fileUrl" class="max-w-full max-h-full object-contain shadow-2xl rounded-2xl border-8 border-white">
                    </template>
                    <template x-if="fileType === 'pdf'">
                        <iframe :src="fileUrl" class="w-full h-full min-h-[60vh] md:min-h-[70vh] rounded-[2.5rem] shadow-2xl border-0 bg-white" frameborder="0"></iframe>
                    </template>
                </div>

                <div class="p-8 md:p-10 border-t border-slate-100 bg-white flex flex-col sm:flex-row gap-4 flex-shrink-0">
                    <a :href="fileUrl" download class="flex-1 bg-indigo-600 text-white font-black py-5 px-10 rounded-[2rem] shadow-xl shadow-indigo-100 hover:bg-indigo-700 transition-all flex items-center justify-center gap-3 group text-xs uppercase tracking-[0.2em]">
                        <span>Unduh Dokumen</span>
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 group-hover:translate-y-1 transition-transform" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"></path><polyline points="7 10 12 15 17 10"></polyline><line x1="12" y1="15" x2="12" y2="3"></line></svg>
                    </a>
                    <button @click="closeModal()" class="sm:w-56 py-5 px-10 rounded-[2rem] font-black text-slate-500 hover:bg-slate-50 transition border-2 border-slate-100 text-xs uppercase tracking-[0.2em]">
                        Tutup
                    </button>
                </div>
            </div>
        </div>
    </template>
</div>
