<div class="animate-fade-in-up pb-20" x-data="{ 
    showModal: false, 
    fileUrl: '', 
    fileType: '',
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
    <!-- Header -->
    <div class="mb-8 flex flex-col md:flex-row md:items-center justify-between gap-4">
        <div>
            <div class="flex items-center gap-2 text-slate-400 mb-2">
                <a href="{{ route('profil') }}" class="hover:text-indigo-600 transition">Profil Saya</a>
                <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="9 18 15 12 9 6"></polyline></svg>
                <span class="text-slate-600 font-bold">Detail Lengkap</span>
            </div>
            <h2 class="text-3xl font-black text-slate-800 tracking-tight">Detail Profil Lengkap</h2>
        </div>
        <div class="flex flex-wrap gap-3">
            <a href="{{ route('profil') }}" class="px-5 py-2.5 bg-white border border-slate-200 text-slate-600 font-bold rounded-xl hover:bg-slate-50 transition flex items-center gap-2 text-sm shadow-sm">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><line x1="19" y1="12" x2="5" y2="12"></line><polyline points="12 19 5 12 12 5"></polyline></svg>
                Kembali
            </a>
            <a href="{{ route('profil.edit') }}" class="px-5 py-2.5 bg-indigo-600 text-white font-bold rounded-xl shadow-lg shadow-indigo-200 hover:bg-indigo-700 transition flex items-center gap-2 text-sm">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"></path><path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"></path></svg>
                Edit Data
            </a>
        </div>
    </div>

    @if(!$userDetail)
        <div class="bg-amber-50 border border-amber-200 p-8 rounded-3xl text-center shadow-sm">
            <h3 class="text-xl font-bold text-amber-900 mb-2">Data Profil Tidak Ditemukan</h3>
            <p class="text-amber-800/80 mb-6">Silakan lengkapi profil atau sinkronisasi ulang.</p>
        </div>
    @else
        <div class="space-y-8">
            <!-- 1. Identitas Utama & Akun -->
            <div class="bg-white rounded-3xl shadow-sm border border-slate-100 overflow-hidden">
                <div class="bg-gradient-to-r from-slate-800 to-slate-900 px-8 py-6 text-white">
                    <h3 class="text-lg font-bold flex items-center gap-2">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"></path><circle cx="12" cy="7" r="4"></circle></svg>
                        Identitas Utama & Peran
                    </h3>
                </div>
                <div class="p-8">
                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                        <div class="space-y-4">
                            <div>
                                <span class="text-xs font-bold text-slate-400 uppercase tracking-widest block mb-1">Nama Lengkap</span>
                                <p class="text-slate-800 font-bold text-lg">{{ $userDetail->nama_lengkap }}</p>
                            </div>
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                <div>
                                    <span class="text-xs font-bold text-slate-400 uppercase tracking-widest block mb-1">NIK</span>
                                    <p class="text-slate-700 font-medium">{{ $userDetail->nik ?? '-' }}</p>
                                    @if($userDetail->file_ktp)
                                        <button type="button" @click="openFile('{{ Storage::url($userDetail->file_ktp) }}')" class="mt-1 text-indigo-600 hover:text-indigo-800 transition flex items-center gap-1 font-bold text-[10px] uppercase">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="w-3 h-3" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M13 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V9z"></path><polyline points="13 2 13 9 20 9"></polyline></svg>
                                            Lihat KTP
                                        </button>
                                    @endif
                                </div>
                                <div>
                                    <span class="text-xs font-bold text-slate-400 uppercase tracking-widest block mb-1">No. KK</span>
                                    <p class="text-slate-700 font-medium">{{ $userDetail->no_kk ?? '-' }}</p>
                                    @if($userDetail->file_kk)
                                        <button type="button" @click="openFile('{{ Storage::url($userDetail->file_kk) }}')" class="mt-1 text-indigo-600 hover:text-indigo-800 transition flex items-center gap-1 font-bold text-[10px] uppercase">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="w-3 h-3" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M13 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V9z"></path><polyline points="13 2 13 9 20 9"></polyline></svg>
                                            Lihat KK
                                        </button>
                                    @endif
                                </div>
                            </div>
                            <div>
                                <span class="text-xs font-bold text-slate-400 uppercase tracking-widest block mb-1">Status Keanggotaan</span>
                                <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-bold bg-green-100 text-green-700 uppercase">
                                    {{ $role }}
                                </span>
                            </div>
                        </div>
                        
                        <div class="space-y-4 border-l border-slate-50 pl-0 md:pl-8">
                            @if($role == 'dosen' && $roleDetail)
                                <div>
                                    <span class="text-xs font-bold text-slate-400 uppercase tracking-widest block mb-1">NIDN / NIDK</span>
                                    <p class="text-indigo-600 font-black text-xl">{{ $roleDetail->nidn ?? '-' }}</p>
                                </div>
                                <div>
                                    <span class="text-xs font-bold text-slate-400 uppercase tracking-widest block mb-1">Fakultas</span>
                                    <p class="text-slate-700 font-medium">{{ $roleDetail->fakultas->nama ?? '-' }}</p>
                                </div>
                                <div>
                                    <span class="text-xs font-bold text-slate-400 uppercase tracking-widest block mb-1">Program Studi</span>
                                    <p class="text-slate-700 font-medium">{{ $roleDetail->prodi->nama ?? '-' }}</p>
                                </div>
                            @elseif($role == 'pegawai' && $roleDetail)
                                <div>
                                    <span class="text-xs font-bold text-slate-400 uppercase tracking-widest block mb-1">NIP (Nomor Induk Pegawai)</span>
                                    <p class="text-indigo-600 font-black text-xl">{{ $roleDetail->nip ?? '-' }}</p>
                                </div>
                                <div>
                                    <span class="text-xs font-bold text-slate-400 uppercase tracking-widest block mb-1">Jabatan Struktural</span>
                                    <p class="text-slate-700 font-medium">{{ $roleDetail->jabatan_struktural ?? '-' }}</p>
                                </div>
                                <div>
                                    <span class="text-xs font-bold text-slate-400 uppercase tracking-widest block mb-1">Unit Kerja / Divisi</span>
                                    <p class="text-slate-700 font-medium">{{ $roleDetail->unit_kerja ?? '-' }} / {{ $roleDetail->divisi ?? '-' }}</p>
                                </div>
                            @elseif($role == 'mahasiswa' && $roleDetail)
                                <div>
                                    <span class="text-xs font-bold text-slate-400 uppercase tracking-widest block mb-1">NIM (Nomor Induk Mahasiswa)</span>
                                    <p class="text-indigo-600 font-black text-xl">{{ $roleDetail->nim ?? '-' }}</p>
                                </div>
                                <div class="grid grid-cols-2 gap-4">
                                    <div>
                                        <span class="text-xs font-bold text-slate-400 uppercase tracking-widest block mb-1">Semester</span>
                                        <p class="text-slate-700 font-medium">{{ $roleDetail->semester ?? '-' }}</p>
                                    </div>
                                    <div>
                                        <span class="text-xs font-bold text-slate-400 uppercase tracking-widest block mb-1">Total SKS</span>
                                        <p class="text-slate-700 font-medium">{{ $roleDetail->sks ?? '0' }} SKS</p>
                                    </div>
                                </div>
                                <div>
                                    <span class="text-xs font-bold text-slate-400 uppercase tracking-widest block mb-1">Program Studi</span>
                                    <p class="text-slate-700 font-medium">{{ $roleDetail->prodi->nama ?? '-' }}</p>
                                </div>
                            @endif
                        </div>

                        <div class="space-y-4 border-l border-slate-50 pl-0 lg:pl-8">
                            <div>
                                <span class="text-xs font-bold text-slate-400 uppercase tracking-widest block mb-1">Email Kampus</span>
                                <p class="text-slate-700 font-medium break-all">{{ $userDetail->email_kampus ?? '-' }}</p>
                            </div>
                            <div>
                                <span class="text-xs font-bold text-slate-400 uppercase tracking-widest block mb-1">Email Pribadi</span>
                                <p class="text-slate-700 font-medium break-all">{{ $userDetail->email ?? '-' }}</p>
                            </div>
                            <div>
                                <span class="text-xs font-bold text-slate-400 uppercase tracking-widest block mb-1">Kontak WhatsApp</span>
                                @if($userDetail->no_hp)
                                    <a href="https://wa.me/{{ str_starts_with(preg_replace('/[^0-9]/', '', $userDetail->no_hp), '0') ? '62' . substr(preg_replace('/[^0-9]/', '', $userDetail->no_hp), 1) : preg_replace('/[^0-9]/', '', $userDetail->no_hp) }}" target="_blank" class="text-emerald-600 font-bold hover:text-emerald-700 transition flex items-center gap-1">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 11.5a8.38 8.38 0 0 1-.9 3.8 8.5 8.5 0 0 1-7.6 4.7 8.38 8.38 0 0 1-3.8-.9L3 21l1.9-5.7a8.38 8.38 0 0 1-.9-3.8 8.5 8.5 0 0 1 4.7-7.6 8.38 8.38 0 0 1 3.8-.9h.5a8.48 8.48 0 0 1 8 8v.5z"></path></svg>
                                        {{ $userDetail->no_hp }}
                                    </a>
                                @else
                                    <p class="text-slate-700 font-medium">-</p>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- 2. Data Personal Detail -->
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
                <!-- Informasi Kelahiran & Fisik -->
                <div class="bg-white rounded-3xl shadow-sm border border-slate-100 overflow-hidden">
                    <div class="bg-slate-50 px-6 py-4 border-b border-slate-100">
                        <h3 class="font-bold text-slate-800 flex items-center gap-2">
                            <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 text-indigo-600" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 21.35l-1.45-1.32C5.4 15.36 2 12.28 2 8.5 2 5.42 4.42 3 7.5 3c1.74 0 3.41.81 4.5 2.09C13.09 3.81 14.76 3 16.5 3 19.58 3 22 5.42 22 8.5c0 3.78-3.4 6.86-8.55 11.54L12 21.35z"></path></svg>
                            Informasi Personal
                        </h3>
                    </div>
                    <div class="p-6 grid grid-cols-2 gap-6">
                        <div>
                            <span class="text-xs font-bold text-slate-400 uppercase tracking-widest block mb-1">Tempat Lahir</span>
                            <p class="text-slate-700 font-medium">{{ $userDetail->tempat_lahir ?? '-' }}</p>
                        </div>
                        <div>
                            <span class="text-xs font-bold text-slate-400 uppercase tracking-widest block mb-1">Tanggal Lahir</span>
                            <p class="text-slate-700 font-medium">{{ $userDetail->tanggal_lahir ? \Carbon\Carbon::parse($userDetail->tanggal_lahir)->translatedFormat('d F Y') : '-' }}</p>
                        </div>
                        <div>
                            <span class="text-xs font-bold text-slate-400 uppercase tracking-widest block mb-1">Jenis Kelamin</span>
                            <p class="text-slate-700 font-medium">{{ $userDetail->jenis_kelamin == 'L' ? 'Laki-laki' : ($userDetail->jenis_kelamin == 'P' ? 'Perempuan' : '-') }}</p>
                        </div>
                        <div>
                            <span class="text-xs font-bold text-slate-400 uppercase tracking-widest block mb-1">Agama</span>
                            <p class="text-slate-700 font-medium">{{ $userDetail->agama->nama ?? '-' }}</p>
                        </div>
                        <div>
                            <span class="text-xs font-bold text-slate-400 uppercase tracking-widest block mb-1">Status Perkawinan</span>
                            <p class="text-slate-700 font-medium">{{ str_replace('_', ' ', ucfirst($userDetail->status_perkawinan)) }}</p>
                        </div>
                        <div>
                            <span class="text-xs font-bold text-slate-400 uppercase tracking-widest block mb-1">Jumlah Tanggungan</span>
                            <p class="text-slate-700 font-medium">{{ $userDetail->jumlah_tanggungan ?? 0 }} Orang</p>
                        </div>
                    </div>
                </div>

                <!-- Alamat & Domisili -->
                <div class="bg-white rounded-3xl shadow-sm border border-slate-100 overflow-hidden">
                    <div class="bg-slate-50 px-6 py-4 border-b border-slate-100">
                        <h3 class="font-bold text-slate-800 flex items-center gap-2">
                            <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 text-indigo-600" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"></path><circle cx="12" cy="10" r="3"></circle></svg>
                            Alamat & Lokasi
                        </h3>
                    </div>
                    <div class="p-6 space-y-4">
                        <div>
                            <span class="text-xs font-bold text-slate-400 uppercase tracking-widest block mb-1">Alamat Sesuai KTP</span>
                            <p class="text-slate-700 font-medium leading-relaxed">{{ $userDetail->alamat_ktp ?? '-' }}</p>
                        </div>
                        <div class="grid grid-cols-2 gap-4 pt-2 border-t border-slate-50">
                            <div>
                                <span class="text-xs font-bold text-slate-400 uppercase tracking-widest block mb-1">Provinsi</span>
                                <p class="text-slate-700 font-medium">{{ $userDetail->provinsi ?? '-' }}</p>
                            </div>
                            <div>
                                <span class="text-xs font-bold text-slate-400 uppercase tracking-widest block mb-1">Kabupaten/Kota</span>
                                <p class="text-slate-700 font-medium">{{ $userDetail->kabupaten ?? '-' }}</p>
                            </div>
                        </div>
                        <div>
                            <span class="text-xs font-bold text-slate-400 uppercase tracking-widest block mb-1">Alamat Domisili</span>
                            <p class="text-slate-700 font-medium leading-relaxed">{{ $userDetail->alamat_domisili ?? $userDetail->alamat_ktp ?? '-' }}</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- 3. Informasi Finansial & Pajak -->
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
                <div class="bg-white rounded-3xl shadow-sm border border-slate-100 overflow-hidden">
                    <div class="bg-slate-50 px-6 py-4 border-b border-slate-100">
                        <h3 class="font-bold text-slate-800 flex items-center gap-2">
                            <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 text-indigo-600" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="2" y="5" width="20" height="14" rx="2"></rect><line x1="2" y1="10" x2="22" y2="10"></line></svg>
                            Informasi Finansial & Legal
                        </h3>
                    </div>
                    <div class="p-8 grid grid-cols-1 md:grid-cols-2 gap-8">
                        <div>
                            <span class="text-xs font-bold text-slate-400 uppercase tracking-widest block mb-1">Bank</span>
                            <p class="text-slate-700 font-bold">{{ $userDetail->bank->nama ?? '-' }}</p>
                        </div>
                        <div>
                            <span class="text-xs font-bold text-slate-400 uppercase tracking-widest block mb-1">Nomor Rekening</span>
                            <p class="text-slate-700 font-bold">{{ $userDetail->no_rekening ?? '-' }}</p>
                        </div>
                        <div>
                            <span class="text-xs font-bold text-slate-400 uppercase tracking-widest block mb-1">Nama di Rekening</span>
                            <p class="text-slate-700 font-medium">{{ $userDetail->nama_rekening ?? $userDetail->nama_lengkap }}</p>
                        </div>
                        <div>
                            <span class="text-xs font-bold text-slate-400 uppercase tracking-widest block mb-1">NPWP</span>
                            <p class="text-slate-700 font-medium">{{ $userDetail->npwp ?? '-' }}</p>
                            @if($userDetail->file_npwp)
                                <button type="button" @click="openFile('{{ Storage::url($userDetail->file_npwp) }}')" class="mt-1 text-indigo-600 hover:text-indigo-800 transition flex items-center gap-1 font-bold text-[10px] uppercase">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="w-3 h-3" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M13 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V9z"></path><polyline points="13 2 13 9 20 9"></polyline></svg>
                                    Lihat NPWP
                                </button>
                            @endif
                        </div>
                    </div>
                </div>

                <!-- Biometrik & Keamanan -->
                <div class="bg-white rounded-3xl shadow-sm border border-slate-100 overflow-hidden">
                    <div class="bg-slate-50 px-6 py-4 border-b border-slate-100">
                        <h3 class="font-bold text-slate-800 flex items-center gap-2">
                            <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 text-indigo-600" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"></path><circle cx="12" cy="7" r="4"></circle></svg>
                            Biometrik & Keamanan
                        </h3>
                    </div>
                    <div class="p-8">
                        <div class="flex items-center justify-between mb-6">
                            <div>
                                <span class="text-xs font-bold text-slate-400 uppercase tracking-widest block mb-1">Face Recognition</span>
                                @php
                                    $status = $userDetail->getFaceEnrollmentStatus();
                                @endphp
                                @if($status === 'active')
                                    <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-bold bg-green-100 text-green-700 uppercase">
                                        Aktif & Terverifikasi
                                    </span>
                                @elseif($status === 'not_enrolled')
                                    <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-bold bg-amber-100 text-amber-700 uppercase">
                                        Belum Terdaftar
                                    </span>
                                @else
                                    <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-bold bg-slate-100 text-slate-700 uppercase">
                                        Belum Disetujui
                                    </span>
                                @endif
                            </div>
                            <a href="{{ route('profil.face-enrollment') }}" class="px-4 py-2 bg-indigo-600 text-white font-bold rounded-xl text-xs hover:bg-indigo-700 transition">
                                {{ $status === 'active' ? 'Kelola Wajah' : 'Daftarkan Wajah' }}
                            </a>
                        </div>
                        <p class="text-xs text-slate-500 leading-relaxed italic">
                            Gunakan pemindaian wajah untuk absensi yang lebih cepat dan aman melalui perangkat mobile atau kios absensi.
                        </p>
                    </div>
                </div>
            </div>

            <!-- 4. Riwayat Karir & Akademik -->
            <div class="grid grid-cols-1 gap-8">
                <!-- Riwayat Jabatan -->
                <div class="bg-white rounded-3xl shadow-sm border border-slate-100 overflow-hidden">
                    <div class="bg-slate-50 px-6 py-4 border-b border-slate-100 flex justify-between items-center">
                        <h3 class="font-bold text-slate-800 flex items-center gap-2">
                            <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 text-indigo-600" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="2" y="7" width="20" height="14" rx="2" ry="2"></rect><path d="M16 21V5a2 2 0 0 0-2-2h-4a2 2 0 0 0-2 2v16"></path></svg>
                            Riwayat Jabatan
                        </h3>
                        <a href="{{ route('profil.riwayat', ['tab' => 'jabatan']) }}" class="text-xs font-bold text-indigo-600 hover:text-indigo-700 underline">Kelola Riwayat</a>
                    </div>
                    <div class="overflow-x-auto">
                        <table class="w-full text-left text-sm">
                            <thead>
                                <tr class="bg-slate-50/50 border-b border-slate-100">
                                    <th class="px-6 py-4 text-xs font-bold text-slate-400 uppercase tracking-widest">Jabatan</th>
                                    <th class="px-6 py-4 text-xs font-bold text-slate-400 uppercase tracking-widest">Unit Kerja / Fakultas</th>
                                    <th class="px-6 py-4 text-xs font-bold text-slate-400 uppercase tracking-widest">Periode</th>
                                    <th class="px-6 py-4 text-xs font-bold text-slate-400 uppercase tracking-widest">No. SK</th>
                                    <th class="px-6 py-4 text-xs font-bold text-slate-400 uppercase tracking-widest">Berkas</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-50">
                                @forelse($userDetail->riwayatJabatan as $jab)
                                    <tr class="hover:bg-slate-50/50 transition">
                                        <td class="px-6 py-4 font-bold text-slate-700">{{ $jab->jabatan->nama ?? '-' }}</td>
                                        <td class="px-6 py-4 text-slate-600">{{ $jab->unit_kerja_non_akademik ?? $jab->fakultas->nama ?? '-' }}</td>
                                        <td class="px-6 py-4 text-slate-600">{{ \Carbon\Carbon::parse($jab->tanggal_mulai)->format('M Y') }} - {{ $jab->tanggal_selesai ? \Carbon\Carbon::parse($jab->tanggal_selesai)->format('M Y') : 'Sekarang' }}</td>
                                        <td class="px-6 py-4 text-slate-400">{{ $jab->no_sk ?? '-' }}</td>
                                        <td class="px-6 py-4">
                                            @if($jab->file_sk)
                                                <button type="button" @click="openFile('{{ Storage::url($jab->file_sk) }}')" class="text-indigo-600 hover:text-indigo-800 transition flex items-center gap-1 font-bold text-xs">
                                                    <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M13 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V9z"></path><polyline points="13 2 13 9 20 9"></polyline></svg>
                                                    Lihat SK
                                                </button>
                                            @else
                                                <span class="text-slate-300 text-xs italic">Tidak ada</span>
                                            @endif
                                        </td>
                                    </tr>
                                @empty
                                    <tr><td colspan="4" class="px-6 py-10 text-center text-slate-400 italic">Belum ada riwayat jabatan.</td></tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>

                <!-- Riwayat Golongan -->
                <div class="bg-white rounded-3xl shadow-sm border border-slate-100 overflow-hidden">
                    <div class="bg-slate-50 px-6 py-4 border-b border-slate-100 flex justify-between items-center">
                        <h3 class="font-bold text-slate-800 flex items-center gap-2">
                            <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 text-indigo-600" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"></path></svg>
                            Riwayat Golongan / Pangkat
                        </h3>
                        <a href="{{ route('profil.riwayat', ['tab' => 'golongan']) }}" class="text-xs font-bold text-indigo-600 hover:text-indigo-700 underline">Kelola Riwayat</a>
                    </div>
                    <div class="overflow-x-auto">
                        <table class="w-full text-left text-sm">
                            <thead>
                                <tr class="bg-slate-50/50 border-b border-slate-100">
                                    <th class="px-6 py-4 text-xs font-bold text-slate-400 uppercase tracking-widest">Golongan / Ruang</th>
                                    <th class="px-6 py-4 text-xs font-bold text-slate-400 uppercase tracking-widest">Jenis Kenaikan</th>
                                    <th class="px-6 py-4 text-xs font-bold text-slate-400 uppercase tracking-widest">TMT Golongan</th>
                                    <th class="px-6 py-4 text-xs font-bold text-slate-400 uppercase tracking-widest">No. SK</th>
                                    <th class="px-6 py-4 text-xs font-bold text-slate-400 uppercase tracking-widest">Berkas</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-50">
                                @forelse($userDetail->riwayatGolongan as $gol)
                                    <tr class="hover:bg-slate-50/50 transition">
                                        <td class="px-6 py-4">
                                            <span class="font-bold text-slate-700">{{ $gol->golongan->nama }}</span>
                                            <span class="text-xs text-slate-400 block">{{ $gol->golongan->ruang }}</span>
                                        </td>
                                        <td class="px-6 py-4 text-slate-600 capitalize">{{ $gol->jenis_kenaikan }}</td>
                                        <td class="px-6 py-4 text-slate-600">{{ \Carbon\Carbon::parse($gol->tanggal_mulai)->translatedFormat('d F Y') }}</td>
                                        <td class="px-6 py-4 text-slate-400">{{ $gol->no_sk ?? '-' }}</td>
                                        <td class="px-6 py-4">
                                            @if($gol->file_sk)
                                                <button type="button" @click="openFile('{{ Storage::url($gol->file_sk) }}')" class="text-indigo-600 hover:text-indigo-800 transition flex items-center gap-1 font-bold text-xs">
                                                    <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M13 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V9z"></path><polyline points="13 2 13 9 20 9"></polyline></svg>
                                                    Lihat SK
                                                </button>
                                            @else
                                                <span class="text-slate-300 text-xs italic">Tidak ada</span>
                                            @endif
                                        </td>
                                    </tr>
                                @empty
                                    <tr><td colspan="4" class="px-6 py-10 text-center text-slate-400 italic">Belum ada riwayat golongan.</td></tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>

                <!-- Riwayat Pendidikan -->
                <div class="bg-white rounded-3xl shadow-sm border border-slate-100 overflow-hidden">
                    <div class="bg-slate-50 px-6 py-4 border-b border-slate-100 flex justify-between items-center">
                        <h3 class="font-bold text-slate-800 flex items-center gap-2">
                            <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 text-indigo-600" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M22 10v6M2 10l10-5 10 5-10 5z"></path><path d="M6 12v5c3 3 9 3 12 0v-5"></path></svg>
                            Riwayat Pendidikan
                        </h3>
                        <a href="{{ route('profil.riwayat', ['tab' => 'pendidikan']) }}" class="text-xs font-bold text-indigo-600 hover:text-indigo-700 underline">Kelola Riwayat</a>
                    </div>
                    <div class="overflow-x-auto">
                        <table class="w-full text-left text-sm">
                            <thead>
                                <tr class="bg-slate-50/50 border-b border-slate-100">
                                    <th class="px-6 py-4 text-xs font-bold text-slate-400 uppercase tracking-widest">Institusi / Sekolah</th>
                                    <th class="px-6 py-4 text-xs font-bold text-slate-400 uppercase tracking-widest">Jenjang / Gelar</th>
                                    <th class="px-6 py-4 text-xs font-bold text-slate-400 uppercase tracking-widest">Tahun Lulus</th>
                                    <th class="px-6 py-4 text-xs font-bold text-slate-400 uppercase tracking-widest">IPK</th>
                                    <th class="px-6 py-4 text-xs font-bold text-slate-400 uppercase tracking-widest">Berkas</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-50">
                                @forelse($userDetail->riwayatPendidikan as $edu)
                                    <tr class="hover:bg-slate-50/50 transition">
                                        <td class="px-6 py-4">
                                            <div class="font-bold text-slate-700">{{ $edu->nama_institusi }}</div>
                                            <div class="text-xs text-slate-400">{{ $edu->jurusan }}</div>
                                        </td>
                                        <td class="px-6 py-4">
                                            <span class="px-2 py-1 bg-slate-100 rounded text-xs font-bold text-slate-600">{{ $edu->gelar }}</span>
                                        </td>
                                        <td class="px-6 py-4 text-slate-600 font-medium">{{ $edu->tahun_lulus ?? '-' }}</td>
                                        <td class="px-6 py-4 text-slate-600 font-medium">{{ $edu->ipk ?? '-' }}</td>
                                        <td class="px-6 py-4">
                                            @if($edu->ijazah_file)
                                                <button type="button" @click="openFile('{{ Storage::url($edu->ijazah_file) }}')" class="text-indigo-600 hover:text-indigo-800 transition flex items-center gap-1 font-bold text-xs">
                                                    <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M13 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V9z"></path><polyline points="13 2 13 9 20 9"></polyline></svg>
                                                    Ijazah
                                                </button>
                                            @else
                                                <span class="text-slate-300 text-xs italic">Tidak ada</span>
                                            @endif
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="4" class="px-6 py-10 text-center text-slate-400 italic">Belum ada riwayat pendidikan yang tercatat.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>

                <!-- Riwayat Sertifikasi & Pelatihan -->
                <div class="bg-white rounded-3xl shadow-sm border border-slate-100 overflow-hidden">
                    <div class="bg-slate-50 px-6 py-4 border-b border-slate-100 flex justify-between items-center">
                        <h3 class="font-bold text-slate-800 flex items-center gap-2">
                            <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 text-indigo-600" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"></path><polyline points="22 4 12 14.01 9 11.01"></polyline></svg>
                            Sertifikasi & Keahlian
                        </h3>
                        <a href="{{ route('profil.riwayat', ['tab' => 'sertifikasi']) }}" class="text-xs font-bold text-indigo-600 hover:text-indigo-700 underline">Kelola</a>
                    </div>
                    <div class="overflow-x-auto">
                        <table class="w-full text-left text-sm">
                            <thead>
                                <tr class="bg-slate-50/50 border-b border-slate-100">
                                    <th class="px-6 py-4 text-xs font-bold text-slate-400 uppercase tracking-widest">Nama Sertifikasi</th>
                                    <th class="px-6 py-4 text-xs font-bold text-slate-400 uppercase tracking-widest">Penerbit</th>
                                    <th class="px-6 py-4 text-xs font-bold text-slate-400 uppercase tracking-widest">Berlaku Hingga</th>
                                    <th class="px-6 py-4 text-xs font-bold text-slate-400 uppercase tracking-widest">Berkas</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-50">
                                @forelse($userDetail->sertifikasi as $cert)
                                    <tr class="hover:bg-slate-50/50 transition">
                                        <td class="px-6 py-4 font-bold text-slate-700">{{ $cert->nama_sertifikasi }}</td>
                                        <td class="px-6 py-4 text-slate-600">{{ $cert->penerbit }}</td>
                                        <td class="px-6 py-4 text-slate-600">{{ $cert->tanggal_kadaluarsa ? \Carbon\Carbon::parse($cert->tanggal_kadaluarsa)->translatedFormat('d F Y') : 'Seumur Hidup' }}</td>
                                        <td class="px-6 py-4">
                                            @if($cert->file_sertifikat)
                                                <button type="button" @click="openFile('{{ Storage::url($cert->file_sertifikat) }}')" class="text-indigo-600 hover:text-indigo-800 transition flex items-center gap-1 font-bold text-xs">
                                                    <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M13 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V9z"></path><polyline points="13 2 13 9 20 9"></polyline></svg>
                                                    Sertifikat
                                                </button>
                                            @else
                                                <span class="text-slate-300 text-xs italic">Tidak ada</span>
                                            @endif
                                        </td>
                                    </tr>
                                @empty
                                    <tr><td colspan="3" class="px-6 py-10 text-center text-slate-400 italic">Belum ada data sertifikasi.</td></tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>

                <!-- Pengalaman Organisasi -->
                <div class="bg-white rounded-3xl shadow-sm border border-slate-100 overflow-hidden">
                    <div class="bg-slate-50 px-6 py-4 border-b border-slate-100 flex justify-between items-center">
                        <h3 class="font-bold text-slate-800 flex items-center gap-2">
                            <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 text-indigo-600" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"></path><circle cx="9" cy="7" r="4"></circle><path d="M23 21v-2a4 4 0 0 0-3-3.87"></path><path d="M16 3.13a4 4 0 0 1 0 7.75"></path></svg>
                            Pengalaman Organisasi
                        </h3>
                        <a href="{{ route('profil.riwayat', ['tab' => 'organisasi']) }}" class="text-xs font-bold text-indigo-600 hover:text-indigo-700 underline">Kelola</a>
                    </div>
                    <div class="overflow-x-auto">
                        <table class="w-full text-left text-sm">
                            <thead>
                                <tr class="bg-slate-50/50 border-b border-slate-100">
                                    <th class="px-6 py-4 text-xs font-bold text-slate-400 uppercase tracking-widest">Organisasi</th>
                                    <th class="px-6 py-4 text-xs font-bold text-slate-400 uppercase tracking-widest">Jabatan</th>
                                    <th class="px-6 py-4 text-xs font-bold text-slate-400 uppercase tracking-widest">Periode</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-50">
                                @forelse($userDetail->organisasi as $org)
                                    <tr class="hover:bg-slate-50/50 transition">
                                        <td class="px-6 py-4 font-bold text-slate-700">{{ $org->nama_organisasi }}</td>
                                        <td class="px-6 py-4 text-slate-600">{{ $org->jabatan }}</td>
                                        <td class="px-6 py-4 text-slate-600">{{ \Carbon\Carbon::parse($org->tanggal_mulai)->format('Y') }} - {{ $org->tanggal_selesai ? \Carbon\Carbon::parse($org->tanggal_selesai)->format('Y') : 'Sekarang' }}</td>
                                    </tr>
                                @empty
                                    <tr><td colspan="3" class="px-6 py-10 text-center text-slate-400 italic">Belum ada pengalaman organisasi.</td></tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>

                <!-- Penghargaan -->
                <div class="bg-white rounded-3xl shadow-sm border border-slate-100 overflow-hidden">
                    <div class="bg-slate-50 px-6 py-4 border-b border-slate-100 flex justify-between items-center">
                        <h3 class="font-bold text-slate-800 flex items-center gap-2">
                            <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 text-amber-500" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="8" r="7"></circle><polyline points="8.21 13.89 7 23 12 20 17 23 15.79 13.88"></polyline></svg>
                            Penghargaan & Prestasi
                        </h3>
                        <a href="{{ route('profil.riwayat', ['tab' => 'penghargaan']) }}" class="text-xs font-bold text-indigo-600 hover:text-indigo-700 underline">Kelola</a>
                    </div>
                    <div class="overflow-x-auto">
                        <table class="w-full text-left text-sm">
                            <thead>
                                <tr class="bg-slate-50/50 border-b border-slate-100">
                                    <th class="px-6 py-4 text-xs font-bold text-slate-400 uppercase tracking-widest">Nama Penghargaan</th>
                                    <th class="px-6 py-4 text-xs font-bold text-slate-400 uppercase tracking-widest">Pemberi</th>
                                    <th class="px-6 py-4 text-xs font-bold text-slate-400 uppercase tracking-widest">Tanggal</th>
                                    <th class="px-6 py-4 text-xs font-bold text-slate-400 uppercase tracking-widest">Berkas</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-50">
                                @forelse($userDetail->penghargaan as $award)
                                    <tr class="hover:bg-slate-50/50 transition">
                                        <td class="px-6 py-4 font-bold text-slate-700">{{ $award->nama }}</td>
                                        <td class="px-6 py-4 text-slate-600">{{ $award->pemberi }}</td>
                                        <td class="px-6 py-4 text-slate-600">{{ \Carbon\Carbon::parse($award->tanggal)->translatedFormat('d F Y') }}</td>
                                        <td class="px-6 py-4">
                                            @if($award->file_sk)
                                                <button type="button" @click="openFile('{{ Storage::url($award->file_sk) }}')" class="text-indigo-600 hover:text-indigo-800 transition flex items-center gap-1 font-bold text-xs">
                                                    <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M13 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V9z"></path><polyline points="13 2 13 9 20 9"></polyline></svg>
                                                    Lampiran
                                                </button>
                                            @else
                                                <span class="text-slate-300 text-xs italic">Tidak ada</span>
                                            @endif
                                        </td>
                                    </tr>
                                @empty
                                    <tr><td colspan="3" class="px-6 py-10 text-center text-slate-400 italic">Belum ada data penghargaan.</td></tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>

                <!-- Sanksi (Read-Only for user usually, but shown here) -->
                <div class="bg-white rounded-3xl shadow-sm border border-slate-100 overflow-hidden">
                    <div class="bg-slate-50 px-6 py-4 border-b border-slate-100">
                        <h3 class="font-bold text-slate-800 flex items-center gap-2">
                            <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 text-red-600" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M10.29 3.86L1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0z"></path><line x1="12" y1="9" x2="12" y2="13"></line><line x1="12" y1="17" x2="12.01" y2="17"></line></svg>
                            Sanksi Disiplin
                        </h3>
                    </div>
                    <div class="overflow-x-auto">
                        <table class="w-full text-left text-sm">
                            <thead>
                                <tr class="bg-slate-50/50 border-b border-slate-100">
                                    <th class="px-6 py-4 text-xs font-bold text-slate-400 uppercase tracking-widest">Jenis Sanksi</th>
                                    <th class="px-6 py-4 text-xs font-bold text-slate-400 uppercase tracking-widest">Alasan</th>
                                    <th class="px-6 py-4 text-xs font-bold text-slate-400 uppercase tracking-widest">Periode</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-50">
                                @forelse($userDetail->sanksi as $snk)
                                    <tr class="hover:bg-slate-50/50 transition">
                                        <td class="px-6 py-4">
                                            <span class="px-2 py-1 bg-red-50 text-red-700 text-xs font-bold rounded-lg uppercase">{{ str_replace('_', ' ', $snk->jenis) }}</span>
                                        </td>
                                        <td class="px-6 py-4 text-slate-600">{{ $snk->alasan }}</td>
                                        <td class="px-6 py-4 text-slate-600 text-xs">
                                            {{ \Carbon\Carbon::parse($snk->tanggal_mulai)->translatedFormat('d M Y') }} 
                                            @if($snk->tanggal_selesai) s/d {{ \Carbon\Carbon::parse($snk->tanggal_selesai)->translatedFormat('d M Y') }} @endif
                                        </td>
                                    </tr>
                                @empty
                                    <tr><td colspan="3" class="px-6 py-10 text-center text-slate-400 italic">Tidak ada catatan sanksi disiplin.</td></tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>

                <!-- 2 Column Data: Keluarga & Kontak Darurat -->
                <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
                    <!-- Data Keluarga -->
                    <div class="bg-white rounded-3xl shadow-sm border border-slate-100 overflow-hidden">
                        <div class="bg-slate-50 px-6 py-4 border-b border-slate-100 flex justify-between items-center">
                            <h3 class="font-bold text-slate-800 flex items-center gap-2">
                                <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 text-indigo-600" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"></path><circle cx="9" cy="7" r="4"></circle><path d="M23 21v-2a4 4 0 0 0-3-3.87"></path><path d="M16 3.13a4 4 0 0 1 0 7.75"></path></svg>
                                Data Keluarga
                            </h3>
                            <a href="{{ route('profil.riwayat', ['tab' => 'keluarga']) }}" class="text-xs font-bold text-indigo-600 hover:text-indigo-700 underline">Kelola</a>
                        </div>
                        <div class="overflow-x-auto">
                            <table class="w-full text-left text-sm">
                                <thead>
                                    <tr class="bg-slate-50/50 border-b border-slate-100">
                                        <th class="px-6 py-4 text-xs font-bold text-slate-400 uppercase tracking-widest">Nama Anggota</th>
                                        <th class="px-6 py-4 text-xs font-bold text-slate-400 uppercase tracking-widest">Hubungan</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-slate-50">
                                    @forelse($userDetail->keluarga as $fam)
                                        <tr class="hover:bg-slate-50/50 transition">
                                            <td class="px-6 py-4">
                                                <div class="font-bold text-slate-700">{{ $fam->nama }}</div>
                                                <div class="text-xs text-slate-400">{{ $fam->jenis_kelamin == 'L' ? 'Laki-laki' : 'Perempuan' }}</div>
                                            </td>
                                            <td class="px-6 py-4 text-slate-600 font-medium capitalize">{{ $fam->hubungan }}</td>
                                        </tr>
                                    @empty
                                        <tr><td colspan="2" class="px-6 py-10 text-center text-slate-400 italic">Belum ada data keluarga.</td></tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>

                    <!-- Kontak Darurat -->
                    <div class="bg-white rounded-3xl shadow-sm border border-slate-100 overflow-hidden">
                        <div class="bg-slate-50 px-6 py-4 border-b border-slate-100 flex justify-between items-center">
                            <h3 class="font-bold text-slate-800 flex items-center gap-2">
                                <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 text-indigo-600" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.79 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"></path></svg>
                                Kontak Darurat
                            </h3>
                            <a href="{{ route('profil.riwayat', ['tab' => 'kontak']) }}" class="text-xs font-bold text-indigo-600 hover:text-indigo-700 underline">Kelola</a>
                        </div>
                        <div class="overflow-x-auto">
                            <table class="w-full text-left text-sm">
                                <thead>
                                    <tr class="bg-slate-50/50 border-b border-slate-100">
                                        <th class="px-6 py-4 text-xs font-bold text-slate-400 uppercase tracking-widest">Nama / Hubungan</th>
                                        <th class="px-6 py-4 text-xs font-bold text-slate-400 uppercase tracking-widest">No. HP</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-slate-50">
                                    @forelse($userDetail->kontakDarurat as $kd)
                                        <tr class="hover:bg-slate-50/50 transition">
                                            <td class="px-6 py-4">
                                                <div class="font-bold text-slate-700">{{ $kd->nama }}</div>
                                                <div class="text-xs text-slate-400 capitalize">{{ $kd->hubungan }}</div>
                                            </td>
                                            <td class="px-6 py-4 text-slate-600 font-bold flex items-center gap-2">
                                                {{ $kd->no_hp }}
                                                <a href="https://wa.me/{{ str_starts_with(preg_replace('/[^0-9]/', '', $kd->no_hp), '0') ? '62' . substr(preg_replace('/[^0-9]/', '', $kd->no_hp), 1) : preg_replace('/[^0-9]/', '', $kd->no_hp) }}" target="_blank" class="text-emerald-600 hover:text-emerald-700 transition" title="Hubungi via WhatsApp">
                                                    <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 11.5a8.38 8.38 0 0 1-.9 3.8 8.5 8.5 0 0 1-7.6 4.7 8.38 8.38 0 0 1-3.8-.9L3 21l1.9-5.7a8.38 8.38 0 0 1-.9-3.8 8.5 8.5 0 0 1 4.7-7.6 8.38 8.38 0 0 1 3.8-.9h.5a8.48 8.48 0 0 1 8 8v.5z"></path></svg>
                                                </a>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr><td colspan="2" class="px-6 py-10 text-center text-slate-400 italic">Belum ada kontak darurat.</td></tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    @endif

    <!-- File Preview Modal (Teleported to Body to bypass parent transforms) -->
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
            
            <div class="bg-white rounded-none md:rounded-[2.5rem] shadow-2xl w-full max-w-5xl h-full md:h-auto md:max-h-[90vh] flex flex-col overflow-hidden relative"
                 @click.away="closeModal()">
                
                <!-- Modal Header -->
                <div class="p-5 md:p-8 border-b border-slate-100 flex justify-between items-center bg-white flex-shrink-0 sticky top-0 z-10">
                    <div class="flex items-center gap-4">
                        <div class="p-3 bg-indigo-50 rounded-2xl text-indigo-600">
                            <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path><polyline points="14 2 14 8 20 8"></polyline></svg>
                        </div>
                        <div>
                            <h3 class="font-black text-slate-800 text-lg">Pratinjau Berkas</h3>
                            <p class="text-xs text-slate-400 font-bold uppercase tracking-widest">Document Viewer Core</p>
                        </div>
                    </div>
                    <button @click="closeModal()" class="p-3 hover:bg-slate-100 rounded-2xl transition text-slate-400 hover:text-slate-600">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-7 h-7" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><line x1="18" y1="6" x2="6" y2="18"></line><line x1="6" y1="6" x2="18" y2="18"></line></svg>
                    </button>
                </div>

                <!-- Modal Body (Preview) -->
                <div class="flex-1 overflow-y-auto bg-slate-50 flex items-center justify-center p-4 md:p-10 min-h-0">
                    <template x-if="fileType === 'image'">
                        <div class="w-full h-full flex items-center justify-center">
                            <img :src="fileUrl" class="max-w-full max-h-full object-contain shadow-2xl rounded-lg">
                        </div>
                    </template>
                    <template x-if="fileType === 'pdf'">
                        <iframe :src="fileUrl" class="w-full h-full min-h-[60vh] md:min-h-[70vh] rounded-xl shadow-lg border-0 bg-white" frameborder="0"></iframe>
                    </template>
                    <template x-if="fileType === 'other'">
                        <div class="text-center p-20 bg-white rounded-3xl shadow-sm border border-slate-100">
                            <div class="w-24 h-24 bg-slate-50 rounded-full flex items-center justify-center mx-auto mb-6 text-slate-300">
                                <svg xmlns="http://www.w3.org/2000/svg" class="w-12 h-12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M13 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V9z"></path><polyline points="13 2 13 9 20 9"></polyline></svg>
                            </div>
                            <p class="text-slate-800 font-black text-xl mb-2">Pratinjau Terbatas</p>
                            <p class="text-slate-400 text-sm max-w-xs mx-auto">Kami tidak dapat menampilkan berkas ini secara langsung. Silakan gunakan tombol unduh di bawah.</p>
                        </div>
                    </template>
                </div>

                <!-- Modal Footer -->
                <div class="p-6 md:p-8 border-t border-slate-100 bg-white flex flex-col sm:flex-row gap-4 flex-shrink-0">
                    <a :href="fileUrl" download class="flex-1 bg-indigo-600 text-white font-black py-4 px-8 rounded-2xl shadow-xl shadow-indigo-100 hover:bg-indigo-700 transition-all flex items-center justify-center gap-3">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"></path><polyline points="7 10 12 15 17 10"></polyline><line x1="12" y1="15" x2="12" y2="3"></line></svg>
                        Unduh Berkas Lengkap
                    </a>
                    <button @click="closeModal()" class="sm:w-40 py-4 px-8 rounded-2xl font-bold text-slate-500 hover:bg-slate-50 transition border border-slate-200">
                        Tutup
                    </button>
                </div>
            </div>
        </div>
    </template>
</div>
