<div class="animate-fade-in-up pb-20">
    <!-- Header -->
    <div class="mb-8 flex items-center justify-between">
        <div>
            <div class="flex items-center gap-2 text-slate-400 mb-2">
                <a href="{{ route('profil') }}" class="hover:text-indigo-600 transition">Profil Saya</a>
                <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="9 18 15 12 9 6"></polyline></svg>
                <span class="text-slate-600 font-bold">Detail Lengkap</span>
            </div>
            <h2 class="text-3xl font-black text-slate-800 tracking-tight">Detail Profil Lengkap</h2>
        </div>
        <div class="flex gap-3">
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
                            <div>
                                <span class="text-xs font-bold text-slate-400 uppercase tracking-widest block mb-1">NIK (Nomor Induk Kependudukan)</span>
                                <p class="text-slate-700 font-medium">{{ $userDetail->nik ?? '-' }}</p>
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
                                <p class="text-slate-700 font-medium">{{ $userDetail->no_hp ?? '-' }}</p>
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
            <div class="bg-white rounded-3xl shadow-sm border border-slate-100 overflow-hidden">
                <div class="bg-slate-50 px-6 py-4 border-b border-slate-100">
                    <h3 class="font-bold text-slate-800 flex items-center gap-2">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 text-indigo-600" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="2" y="5" width="20" height="14" rx="2"></rect><line x1="2" y1="10" x2="22" y2="10"></line></svg>
                        Informasi Finansial & Legal
                    </h3>
                </div>
                <div class="p-8 grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8">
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
                    </div>
                    <div>
                        <span class="text-xs font-bold text-slate-400 uppercase tracking-widest block mb-1">BPJS Kesehatan</span>
                        <p class="text-slate-700 font-medium">{{ $userDetail->bpjs_kes ?? '-' }}</p>
                    </div>
                    <div>
                        <span class="text-xs font-bold text-slate-400 uppercase tracking-widest block mb-1">BPJS Ketenagakerjaan</span>
                        <p class="text-slate-700 font-medium">{{ $userDetail->bpjs_tk ?? '-' }}</p>
                    </div>
                </div>
            </div>

            <!-- 4. Riwayat & Data Tambahan (Tabs Style if needed, but for now lists) -->
            <div class="grid grid-cols-1 gap-8">
                <!-- Riwayat Pendidikan -->
                <div class="bg-white rounded-3xl shadow-sm border border-slate-100 overflow-hidden">
                    <div class="bg-slate-50 px-6 py-4 border-b border-slate-100 flex justify-between items-center">
                        <h3 class="font-bold text-slate-800 flex items-center gap-2">
                            <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 text-indigo-600" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M22 10v6M2 10l10-5 10 5-10 5z"></path><path d="M6 12v5c3 3 9 3 12 0v-5"></path></svg>
                            Riwayat Pendidikan
                        </h3>
                    </div>
                    <div class="overflow-x-auto">
                        <table class="w-full text-left">
                            <thead>
                                <tr class="bg-slate-50/50 border-b border-slate-100">
                                    <th class="px-6 py-4 text-xs font-bold text-slate-400 uppercase tracking-widest">Institusi / Sekolah</th>
                                    <th class="px-6 py-4 text-xs font-bold text-slate-400 uppercase tracking-widest">Jenjang / Gelar</th>
                                    <th class="px-6 py-4 text-xs font-bold text-slate-400 uppercase tracking-widest">Tahun Lulus</th>
                                    <th class="px-6 py-4 text-xs font-bold text-slate-400 uppercase tracking-widest">IPK</th>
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

                <!-- Data Keluarga -->
                <div class="bg-white rounded-3xl shadow-sm border border-slate-100 overflow-hidden">
                    <div class="bg-slate-50 px-6 py-4 border-b border-slate-100">
                        <h3 class="font-bold text-slate-800 flex items-center gap-2">
                            <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 text-indigo-600" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"></path><circle cx="9" cy="7" r="4"></circle><path d="M23 21v-2a4 4 0 0 0-3-3.87"></path><path d="M16 3.13a4 4 0 0 1 0 7.75"></path></svg>
                            Data Keluarga
                        </h3>
                    </div>
                    <div class="overflow-x-auto">
                        <table class="w-full text-left">
                            <thead>
                                <tr class="bg-slate-50/50 border-b border-slate-100">
                                    <th class="px-6 py-4 text-xs font-bold text-slate-400 uppercase tracking-widest">Nama Anggota</th>
                                    <th class="px-6 py-4 text-xs font-bold text-slate-400 uppercase tracking-widest">Hubungan</th>
                                    <th class="px-6 py-4 text-xs font-bold text-slate-400 uppercase tracking-widest">Jenis Kelamin</th>
                                    <th class="px-6 py-4 text-xs font-bold text-slate-400 uppercase tracking-widest">Pekerjaan</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-50">
                                @forelse($userDetail->keluarga as $fam)
                                    <tr class="hover:bg-slate-50/50 transition">
                                        <td class="px-6 py-4">
                                            <div class="font-bold text-slate-700">{{ $fam->nama }}</div>
                                            <div class="text-xs text-slate-400">NIK: {{ $fam->nik ?? '-' }}</div>
                                        </td>
                                        <td class="px-6 py-4 text-slate-600 font-medium capitalize">{{ $fam->hubungan }}</td>
                                        <td class="px-6 py-4 text-slate-600 font-medium">{{ $fam->jenis_kelamin == 'L' ? 'Laki-laki' : 'Perempuan' }}</td>
                                        <td class="px-6 py-4 text-slate-600 font-medium">{{ $fam->pekerjaan ?? '-' }}</td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="4" class="px-6 py-10 text-center text-slate-400 italic">Belum ada data keluarga yang tercatat.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    @endif
</div>
