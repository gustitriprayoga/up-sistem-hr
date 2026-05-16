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
        });
    </script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <div class="mb-8 flex flex-col md:flex-row md:items-center justify-between gap-4">
        <div>
            <div class="flex items-center gap-2 text-slate-400 mb-2">
                <a href="{{ route('profil') }}" class="hover:text-indigo-600 transition">Profil Saya</a>
                <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="9 18 15 12 9 6"></polyline></svg>
                <span class="text-slate-600 font-bold">Edit Profil</span>
            </div>
            <h2 class="text-3xl font-black text-slate-800 tracking-tight">Edit Profil Kepegawaian</h2>
            <p class="text-slate-500 font-medium mt-1">Perbarui informasi profil Anda secara berkala untuk menjaga keakuratan data.</p>
        </div>
        <div>
            <a href="{{ route('profil') }}" class="px-5 py-2.5 bg-white border border-slate-200 text-slate-600 font-bold rounded-xl hover:bg-slate-50 transition flex items-center gap-2 text-sm shadow-sm">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><line x1="19" y1="12" x2="5" y2="12"></line><polyline points="12 19 5 12 12 5"></polyline></svg>
                Kembali ke Profil
            </a>
        </div>
    </div>

    <form wire:submit.prevent="simpanProfil">
        <!-- Section 1: Data Utama (API) -->
        <div class="mb-8 bg-white/80 backdrop-blur-xl border border-white/50 p-8 rounded-3xl shadow-xl shadow-slate-200/40">
            <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 mb-6">
                <div class="flex items-center gap-3">
                    <div class="p-2 bg-indigo-50 text-indigo-600 rounded-lg">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"></path><circle cx="9" cy="7" r="4"></circle><path d="M22 21v-2a4 4 0 0 0-3-3.87"></path><path d="M16 3.13a4 4 0 0 1 0 7.75"></path></svg>
                    </div>
                    <h3 class="text-xl font-bold text-slate-800">Data Utama (Sistem/API)</h3>
                </div>
                
                <button type="button" 
                    wire:click="syncWithApi" 
                    wire:loading.attr="disabled"
                    class="flex items-center justify-center gap-2 px-4 py-2 bg-white border border-slate-200 text-slate-700 text-sm font-bold rounded-xl hover:bg-slate-50 hover:border-slate-300 transition-all shadow-sm disabled:opacity-50 disabled:cursor-not-allowed group">
                    <div wire:loading.remove wire:target="syncWithApi" class="group-hover:rotate-180 transition-transform duration-500">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 2v6h-6"></path><path d="M3 12a9 9 0 0 1 15-6.7L21 8"></path><path d="M3 22v-6h6"></path><path d="M21 12a9 9 0 0 1-15 6.7L3 16"></path></svg>
                    </div>
                    <div wire:loading wire:target="syncWithApi" class="animate-spin">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="12" y1="2" x2="12" y2="6"></line><line x1="12" y1="18" x2="12" y2="22"></line><line x1="4.93" y1="4.93" x2="7.76" y2="7.76"></line><line x1="16.24" y1="16.24" x2="19.07" y2="19.07"></line><line x1="2" y1="12" x2="6" y2="12"></line><line x1="18" y1="12" x2="22" y2="12"></line><line x1="4.93" y1="19.07" x2="7.76" y2="16.24"></line><line x1="16.24" y1="7.76" x2="19.07" y2="4.93"></line></svg>
                    </div>
                    <span wire:loading.remove wire:target="syncWithApi">Sinkronkan dengan API</span>
                    <span wire:loading wire:target="syncWithApi">Menyinkronkan...</span>
                </button>
            </div>
            
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                <div>
                    <label class="block text-sm font-bold text-slate-700 mb-2">
                        Nama Lengkap
                        @if(!$nama) <span class="ml-1 text-[10px] bg-amber-100 text-amber-700 px-1.5 py-0.5 rounded-full uppercase tracking-tighter">Belum Lengkap</span> @endif
                    </label>
                    <input wire:model="nama" type="text" class="w-full px-4 py-3 rounded-xl bg-slate-100 border border-slate-200 text-slate-500 cursor-not-allowed" readonly>
                    @error('nama') <span class="text-red-500 text-xs mt-1">{{ $message }}</span> @enderror
                </div>
                @if($role == 'dosen')
                <div>
                    <label class="block text-sm font-bold text-slate-700 mb-2">NIDN</label>
                    <input wire:model="nidn" type="text" class="w-full px-4 py-3 rounded-xl bg-slate-100 border border-slate-200 text-slate-500 cursor-not-allowed" readonly>
                </div>
                @elseif($role == 'pegawai')
                <div>
                    <label class="block text-sm font-bold text-slate-700 mb-2">NIP</label>
                    <input wire:model="nip" type="text" class="w-full px-4 py-3 rounded-xl bg-slate-100 border border-slate-200 text-slate-500 cursor-not-allowed" readonly>
                </div>
                @elseif($role == 'mahasiswa')
                <div>
                    <label class="block text-sm font-bold text-slate-700 mb-2">NIM</label>
                    <input wire:model="nim" type="text" class="w-full px-4 py-3 rounded-xl bg-slate-100 border border-slate-200 text-slate-500 cursor-not-allowed" readonly>
                </div>
                @endif
                <div>
                    <label class="block text-sm font-bold text-slate-700 mb-2">Email Kampus</label>
                    <input wire:model="email_kampus" type="email" class="w-full px-4 py-3 rounded-xl bg-slate-100 border border-slate-200 text-slate-500 cursor-not-allowed" readonly>
                    @error('email_kampus') <span class="text-red-500 text-xs mt-1">{{ $message }}</span> @enderror
                </div>
            </div>
            <p class="mt-4 text-xs text-slate-400 italic font-medium">* Data di atas sinkron otomatis dengan sistem pusat dan tidak dapat diubah di sini.</p>
        </div>

        <!-- Section 2: Identitas Pribadi -->
        <div class="mb-8 bg-white/80 backdrop-blur-xl border border-white/50 p-8 rounded-3xl shadow-xl shadow-slate-200/40">
            <div class="flex items-center gap-3 mb-6">
                <div class="p-2 bg-emerald-50 text-emerald-600 rounded-lg">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"></path><circle cx="12" cy="7" r="4"></circle></svg>
                </div>
                <h3 class="text-xl font-bold text-slate-800">Identitas Pribadi</h3>
            </div>
            
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                <div>
                    <label class="block text-sm font-bold text-slate-700 mb-2">Nama Panggilan</label>
                    <input wire:model="nama_panggilan" type="text" class="w-full px-4 py-3 rounded-xl bg-slate-50 border border-slate-200 focus:bg-white focus:ring-2 focus:ring-indigo-500 transition-colors">
                </div>
                <div>
                    <label class="block text-sm font-bold text-slate-700 mb-2">
                        NIK (No. KTP) <span class="text-red-500">*</span>
                    </label>
                    <input wire:model="nik" type="text" maxlength="16" class="w-full px-4 py-3 rounded-xl bg-slate-50 border border-slate-200 focus:bg-white focus:ring-2 focus:ring-indigo-500 transition-colors">
                    @error('nik') <span class="text-red-500 text-xs mt-1">{{ $message }}</span> @enderror
                </div>
                <div>
                    <label class="block text-sm font-bold text-slate-700 mb-2">
                        Nomor Kartu Keluarga (KK) <span class="text-red-500">*</span>
                    </label>
                    <input wire:model="no_kk" type="text" maxlength="16" class="w-full px-4 py-3 rounded-xl bg-slate-50 border border-slate-200 focus:bg-white focus:ring-2 focus:ring-indigo-500 transition-colors">
                    @error('no_kk') <span class="text-red-500 text-xs mt-1">{{ $message }}</span> @enderror
                </div>
            </div>

            <!-- Dokumen KTP & KK -->
            <div class="mt-8 grid grid-cols-1 md:grid-cols-2 gap-6 p-6 bg-slate-50 rounded-2xl border border-slate-100">
                <div>
                    <label class="block text-sm font-bold text-slate-700 mb-2">Unggah Foto/Scan KTP <span class="text-red-500">*</span></label>
                    <input type="file" wire:model="file_ktp" class="w-full text-sm text-slate-500 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-xs file:font-bold file:bg-indigo-50 file:text-indigo-600 hover:file:bg-indigo-100">
                    <div wire:loading wire:target="file_ktp" class="mt-2 text-[10px] text-indigo-600 animate-pulse font-bold italic">Sedang mengunggah...</div>
                    @if($existing_file_ktp)
                        <div class="mt-2 flex items-center gap-2 text-[10px] text-emerald-600 font-bold">
                            <svg xmlns="http://www.w3.org/2000/svg" class="w-3 h-3" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3"><polyline points="20 6 9 17 4 12"></polyline></svg>
                            KTP sudah terunggah. <a href="{{ Storage::url($existing_file_ktp) }}" target="_blank" class="underline text-indigo-600 ml-1">Lihat</a>
                        </div>
                    @endif
                    @error('file_ktp') <span class="text-red-500 text-[10px] mt-1 font-bold">{{ $message }}</span> @enderror
                </div>
                <div>
                    <label class="block text-sm font-bold text-slate-700 mb-2">Unggah Foto/Scan KK <span class="text-red-500">*</span></label>
                    <input type="file" wire:model="file_kk" class="w-full text-sm text-slate-500 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-xs file:font-bold file:bg-indigo-50 file:text-indigo-600 hover:file:bg-indigo-100">
                    <div wire:loading wire:target="file_kk" class="mt-2 text-[10px] text-indigo-600 animate-pulse font-bold italic">Sedang mengunggah...</div>
                    @if($existing_file_kk)
                        <div class="mt-2 flex items-center gap-2 text-[10px] text-emerald-600 font-bold">
                            <svg xmlns="http://www.w3.org/2000/svg" class="w-3 h-3" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3"><polyline points="20 6 9 17 4 12"></polyline></svg>
                            KK sudah terunggah. <a href="{{ Storage::url($existing_file_kk) }}" target="_blank" class="underline text-indigo-600 ml-1">Lihat</a>
                        </div>
                    @endif
                    @error('file_kk') <span class="text-red-500 text-[10px] mt-1 font-bold">{{ $message }}</span> @enderror
                </div>
            </div>

            <div class="mt-8 grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                <div>
                    <label class="block text-sm font-bold text-slate-700 mb-2">
                        Tempat Lahir
                    </label>
                    <input wire:model="tempat_lahir" type="text" class="w-full px-4 py-3 rounded-xl bg-slate-50 border border-slate-200 focus:bg-white focus:ring-2 focus:ring-indigo-500 transition-colors">
                </div>
                <div>
                    <label class="block text-sm font-bold text-slate-700 mb-2">
                        Tanggal Lahir
                        @if(!$tanggal_lahir) <span class="ml-1 text-[10px] bg-amber-100 text-amber-700 px-1.5 py-0.5 rounded-full uppercase tracking-tighter">Belum Lengkap</span> @endif
                    </label>
                    <input wire:model="tanggal_lahir" type="date" class="w-full px-4 py-3 rounded-xl bg-slate-50 border border-slate-200 focus:bg-white focus:ring-2 focus:ring-indigo-500 transition-colors">
                </div>
                <div>
                    <label class="block text-sm font-bold text-slate-700 mb-2">
                        Jenis Kelamin
                        @if(!$jenis_kelamin) <span class="ml-1 text-[10px] bg-amber-100 text-amber-700 px-1.5 py-0.5 rounded-full uppercase tracking-tighter">Belum Lengkap</span> @endif
                    </label>
                    <select wire:model="jenis_kelamin" class="w-full px-4 py-3 rounded-xl bg-slate-50 border border-slate-200 focus:bg-white focus:ring-2 focus:ring-indigo-500 transition-colors">
                        <option value="">Pilih Jenis Kelamin</option>
                        <option value="L">Laki-laki</option>
                        <option value="P">Perempuan</option>
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-bold text-slate-700 mb-2">
                        Agama
                        @if(!$agama_id) <span class="ml-1 text-[10px] bg-amber-100 text-amber-700 px-1.5 py-0.5 rounded-full uppercase tracking-tighter">Belum Lengkap</span> @endif
                    </label>
                    <select wire:model="agama_id" class="w-full px-4 py-3 rounded-xl bg-slate-50 border border-slate-200 focus:bg-white focus:ring-2 focus:ring-indigo-500 transition-colors">
                        <option value="">Pilih Agama</option>
                        @foreach($agamas as $agama)
                            <option value="{{ $agama->id }}">{{ $agama->nama }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-bold text-slate-700 mb-2">Status Perkawinan</label>
                    <select wire:model="status_perkawinan" class="w-full px-4 py-3 rounded-xl bg-slate-50 border border-slate-200 focus:bg-white focus:ring-2 focus:ring-indigo-500 transition-colors">
                        <option value="">Pilih Status</option>
                        <option value="belum_kawin">Belum Kawin</option>
                        <option value="kawin">Kawin</option>
                        <option value="cerai_hidup">Cerai Hidup</option>
                        <option value="cerai_mati">Cerai Mati</option>
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-bold text-slate-700 mb-2">Jumlah Tanggungan</label>
                    <input wire:model="jumlah_tanggungan" type="number" min="0" class="w-full px-4 py-3 rounded-xl bg-slate-50 border border-slate-200 focus:bg-white focus:ring-2 focus:ring-indigo-500 transition-colors">
                </div>
            </div>
        </div>

        <!-- Section 3: Alamat & Kontak -->
        <div class="mb-8 bg-white/80 backdrop-blur-xl border border-white/50 p-8 rounded-3xl shadow-xl shadow-slate-200/40">
            <div class="flex items-center gap-3 mb-6">
                <div class="p-2 bg-sky-50 text-sky-600 rounded-lg">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"></path><circle cx="12" cy="10" r="3"></circle></svg>
                </div>
                <h3 class="text-xl font-bold text-slate-800">Alamat & Kontak</h3>
            </div>
            
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                <div>
                    <label class="block text-sm font-bold text-slate-700 mb-2">
                        No. HP (WhatsApp)
                        @if(!$no_hp) <span class="ml-1 text-[10px] bg-amber-100 text-amber-700 px-1.5 py-0.5 rounded-full uppercase tracking-tighter">Belum Lengkap</span> @endif
                    </label>
                    <input wire:model="no_hp" type="text" class="w-full px-4 py-3 rounded-xl bg-slate-50 border border-slate-200 focus:bg-white focus:ring-2 focus:ring-indigo-500 transition-colors">
                    @error('no_hp') <span class="text-red-500 text-xs mt-1">{{ $message }}</span> @enderror
                </div>
                <div>
                    <label class="block text-sm font-bold text-slate-700 mb-2">No. Telepon Rumah</label>
                    <input wire:model="no_telepon" type="text" class="w-full px-4 py-3 rounded-xl bg-slate-50 border border-slate-200 focus:bg-white focus:ring-2 focus:ring-indigo-500 transition-colors">
                    @error('no_telepon') <span class="text-red-500 text-xs mt-1">{{ $message }}</span> @enderror
                </div>
                <div>
                    <label class="block text-sm font-bold text-slate-700 mb-2">Email Personal</label>
                    <input wire:model="email" type="email" class="w-full px-4 py-3 rounded-xl bg-slate-50 border border-slate-200 focus:bg-white focus:ring-2 focus:ring-indigo-500 transition-colors">
                    @error('email') <span class="text-red-500 text-xs mt-1">{{ $message }}</span> @enderror
                </div>
                <div class="lg:col-span-3 md:col-span-2">
                    <label class="block text-sm font-bold text-slate-700 mb-2">
                        Alamat Lengkap (Sesuai KTP)
                        @if(!$alamat_ktp) <span class="ml-1 text-[10px] bg-amber-100 text-amber-700 px-1.5 py-0.5 rounded-full uppercase tracking-tighter">Belum Lengkap</span> @endif
                    </label>
                    <textarea wire:model="alamat_ktp" rows="2" class="w-full px-4 py-3 rounded-xl bg-slate-50 border border-slate-200 focus:bg-white focus:ring-2 focus:ring-indigo-500 transition-colors"></textarea>
                    @error('alamat_ktp') <span class="text-red-500 text-xs mt-1">{{ $message }}</span> @enderror
                </div>
                <div>
                    <label class="block text-sm font-bold text-slate-700 mb-2">Provinsi</label>
                    <select wire:model.live="provinsi_id" class="w-full px-4 py-3 rounded-xl bg-slate-50 border border-slate-200 focus:bg-white focus:ring-2 focus:ring-indigo-500 transition-colors">
                        <option value="">Pilih Provinsi</option>
                        @foreach($list_provinsi as $p)
                            <option value="{{ $p['id'] }}">{{ $p['name'] }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-bold text-slate-700 mb-2">Kabupaten/Kota</label>
                    <select wire:model.live="kabupaten_id" class="w-full px-4 py-3 rounded-xl bg-slate-50 border border-slate-200 focus:bg-white focus:ring-2 focus:ring-indigo-500 transition-colors" {{ empty($list_kabupaten) ? 'disabled' : '' }}>
                        <option value="">Pilih Kabupaten/Kota</option>
                        @foreach($list_kabupaten as $k)
                            <option value="{{ $k['id'] }}">{{ $k['name'] }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-bold text-slate-700 mb-2">Kecamatan</label>
                    <select wire:model.live="kecamatan_id" class="w-full px-4 py-3 rounded-xl bg-slate-50 border border-slate-200 focus:bg-white focus:ring-2 focus:ring-indigo-500 transition-colors" {{ empty($list_kecamatan) ? 'disabled' : '' }}>
                        <option value="">Pilih Kecamatan</option>
                        @foreach($list_kecamatan as $kc)
                            <option value="{{ $kc['id'] }}">{{ $kc['name'] }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-bold text-slate-700 mb-2">Kelurahan/Desa</label>
                    <select wire:model.live="kelurahan_id" class="w-full px-4 py-3 rounded-xl bg-slate-50 border border-slate-200 focus:bg-white focus:ring-2 focus:ring-indigo-500 transition-colors" {{ empty($list_kelurahan) ? 'disabled' : '' }}>
                        <option value="">Pilih Kelurahan/Desa</option>
                        @foreach($list_kelurahan as $kl)
                            <option value="{{ $kl['id'] }}">{{ $kl['name'] }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-bold text-slate-700 mb-2">Kode Pos</label>
                    <input wire:model="kode_pos" type="text" maxlength="5" class="w-full px-4 py-3 rounded-xl bg-slate-50 border border-slate-200 focus:bg-white focus:ring-2 focus:ring-indigo-500 transition-colors">
                </div>
                <div class="lg:col-span-3 md:col-span-2">
                    <label class="block text-sm font-bold text-slate-700 mb-2">Alamat Domisili (Jika berbeda dengan KTP)</label>
                    <textarea wire:model="alamat_domisili" rows="2" class="w-full px-4 py-3 rounded-xl bg-slate-50 border border-slate-200 focus:bg-white focus:ring-2 focus:ring-indigo-500 transition-colors"></textarea>
                </div>
            </div>
        </div>

        <!-- Section 4: Detail Peran ({{ ucfirst($role) }}) -->
        <div class="mb-8 bg-white/80 backdrop-blur-xl border border-white/50 p-8 rounded-3xl shadow-xl shadow-slate-200/40">
            <div class="flex items-center gap-3 mb-6">
                <div class="p-2 bg-orange-50 text-orange-600 rounded-lg">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="2" y="7" width="20" height="14" rx="2" ry="2"></rect><path d="M16 21V5a2 2 0 0 0-2-2h-4a2 2 0 0 0-2 2v16"></path></svg>
                </div>
                <h3 class="text-xl font-bold text-slate-800">Detail {{ ucfirst($role) }}</h3>
            </div>
            
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                @if($role == 'dosen')
                    <div>
                        <label class="block text-sm font-bold text-slate-700 mb-2">Fakultas</label>
                        <select wire:model.live="fakultas_id" class="w-full px-4 py-3 rounded-xl bg-slate-50 border border-slate-200 focus:bg-white focus:ring-2 focus:ring-indigo-500 transition-colors">
                            <option value="">Pilih Fakultas</option>
                            @foreach($fakultases as $fak)
                                <option value="{{ $fak->id }}">{{ $fak->nama }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm font-bold text-slate-700 mb-2">Program Studi</label>
                        <select wire:model="prodi_id" class="w-full px-4 py-3 rounded-xl bg-slate-50 border border-slate-200 focus:bg-white focus:ring-2 focus:ring-indigo-500 transition-colors" {{ !$fakultas_id ? 'disabled' : '' }}>
                            <option value="">Pilih Prodi</option>
                            @foreach($prodis as $prod)
                                <option value="{{ $prod->id }}">{{ $prod->nama }}</option>
                            @endforeach
                        </select>
                    </div>
                @elseif($role == 'pegawai')
                    <div>
                        <label class="block text-sm font-bold text-slate-700 mb-2">Jabatan Struktural</label>
                        <select wire:model="jabatan_struktural" class="w-full px-4 py-3 rounded-xl bg-slate-50 border border-slate-200 focus:bg-white focus:ring-2 focus:ring-indigo-500 transition-colors">
                            <option value="">Pilih Jabatan Struktural</option>
                            <option value="Tidak Ada">Tidak Ada</option>
                            @foreach($jabatans_struktural as $jab)
                                <option value="{{ $jab->nama }}">{{ $jab->nama }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm font-bold text-slate-700 mb-2">Jabatan Fungsional</label>
                        <select wire:model="jabatan_fungsional" class="w-full px-4 py-3 rounded-xl bg-slate-50 border border-slate-200 focus:bg-white focus:ring-2 focus:ring-indigo-500 transition-colors">
                            <option value="">Pilih Jabatan Fungsional</option>
                            <option value="Tidak Ada">Tidak Ada</option>
                            @foreach($jabatans_fungsional as $jab)
                                <option value="{{ $jab->nama }}">{{ $jab->nama }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm font-bold text-slate-700 mb-2">Unit Kerja</label>
                        <select wire:model="unit_kerja" class="w-full px-4 py-3 rounded-xl bg-slate-50 border border-slate-200 focus:bg-white focus:ring-2 focus:ring-indigo-500 transition-colors">
                            <option value="">Pilih Unit Kerja</option>
                            @foreach($list_unit_kerja as $unit)
                                <option value="{{ $unit }}">{{ $unit }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm font-bold text-slate-700 mb-2">Divisi</label>
                        <select wire:model="divisi" class="w-full px-4 py-3 rounded-xl bg-slate-50 border border-slate-200 focus:bg-white focus:ring-2 focus:ring-indigo-500 transition-colors">
                            <option value="">Pilih Divisi</option>
                            @foreach($list_divisi as $div)
                                <option value="{{ $div }}">{{ $div }}</option>
                            @endforeach
                        </select>
                    </div>
                @elseif($role == 'mahasiswa')
                    <div>
                        <label class="block text-sm font-bold text-slate-700 mb-2">Fakultas</label>
                        <select wire:model.live="fakultas_id" class="w-full px-4 py-3 rounded-xl bg-slate-50 border border-slate-200 focus:bg-white focus:ring-2 focus:ring-indigo-500 transition-colors">
                            <option value="">Pilih Fakultas</option>
                            @foreach($fakultases as $fak)
                                <option value="{{ $fak->id }}">{{ $fak->nama }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm font-bold text-slate-700 mb-2">Program Studi</label>
                        <select wire:model="prodi_id" class="w-full px-4 py-3 rounded-xl bg-slate-50 border border-slate-200 focus:bg-white focus:ring-2 focus:ring-indigo-500 transition-colors" {{ !$fakultas_id ? 'disabled' : '' }}>
                            <option value="">Pilih Prodi</option>
                            @foreach($prodis as $prod)
                                <option value="{{ $prod->id }}">{{ $prod->nama }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm font-bold text-slate-700 mb-2">Semester</label>
                        <input wire:model="semester" type="number" class="w-full px-4 py-3 rounded-xl bg-slate-50 border border-slate-200 focus:bg-white focus:ring-2 focus:ring-indigo-500 transition-colors">
                    </div>
                    <div>
                        <label class="block text-sm font-bold text-slate-700 mb-2">SKS</label>
                        <input wire:model="sks" type="number" class="w-full px-4 py-3 rounded-xl bg-slate-50 border border-slate-200 focus:bg-white focus:ring-2 focus:ring-indigo-500 transition-colors">
                    </div>
                    <div>
                        <label class="block text-sm font-bold text-slate-700 mb-2">Status</label>
                        <input wire:model="status_mahasiswa" type="text" class="w-full px-4 py-3 rounded-xl bg-slate-50 border border-slate-200 focus:bg-white focus:ring-2 focus:ring-indigo-500 transition-colors">
                    </div>
                @endif
            </div>
        </div>

        <!-- Section 5: Informasi Finansial & Jaminan -->
        <div class="mb-8 bg-white/80 backdrop-blur-xl border border-white/50 p-8 rounded-3xl shadow-xl shadow-slate-200/40">
            <div class="flex items-center gap-3 mb-6">
                <div class="p-2 bg-purple-50 text-purple-600 rounded-lg">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="12" y1="1" x2="12" y2="23"></line><path d="M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"></path></svg>
                </div>
                <h3 class="text-xl font-bold text-slate-800">Finansial & Jaminan</h3>
            </div>
            
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                <div>
                    <label class="block text-sm font-bold text-slate-700 mb-2">NPWP</label>
                    <input wire:model="npwp" type="text" class="w-full px-4 py-3 rounded-xl bg-slate-50 border border-slate-200 focus:bg-white focus:ring-2 focus:ring-indigo-500 transition-colors">
                    @error('npwp') <span class="text-red-500 text-xs mt-1">{{ $message }}</span> @enderror
                </div>
                <div>
                    <label class="block text-sm font-bold text-slate-700 mb-2">No. BPJS Kesehatan</label>
                    <input wire:model="bpjs_kes" type="text" class="w-full px-4 py-3 rounded-xl bg-slate-50 border border-slate-200 focus:bg-white focus:ring-2 focus:ring-indigo-500 transition-colors">
                    @error('bpjs_kes') <span class="text-red-500 text-xs mt-1">{{ $message }}</span> @enderror
                </div>
                <div>
                    <label class="block text-sm font-bold text-slate-700 mb-2">No. BPJS Ketenagakerjaan</label>
                    <input wire:model="bpjs_tk" type="text" class="w-full px-4 py-3 rounded-xl bg-slate-50 border border-slate-200 focus:bg-white focus:ring-2 focus:ring-indigo-500 transition-colors">
                    @error('bpjs_tk') <span class="text-red-500 text-xs mt-1">{{ $message }}</span> @enderror
                </div>
            </div>

            <!-- Dokumen Finansial -->
            <div class="mt-8 grid grid-cols-1 md:grid-cols-3 gap-6 p-6 bg-slate-50 rounded-2xl border border-slate-100">
                <div>
                    <label class="block text-sm font-bold text-slate-700 mb-2">Scan NPWP <span class="text-red-500">*</span></label>
                    <input type="file" wire:model="file_npwp" class="w-full text-sm text-slate-500 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-xs file:font-bold file:bg-indigo-50 file:text-indigo-600 hover:file:bg-indigo-100">
                    @if($existing_file_npwp)
                        <div class="mt-2 text-[10px] text-emerald-600 font-bold">Terunggah. <a href="{{ Storage::url($existing_file_npwp) }}" target="_blank" class="underline text-indigo-600">Lihat</a></div>
                    @endif
                    @error('file_npwp') <span class="text-red-500 text-[10px] mt-1 font-bold">{{ $message }}</span> @enderror
                </div>
                <div>
                    <label class="block text-sm font-bold text-slate-700 mb-2">Scan BPJS Kesehatan <span class="text-red-500">*</span></label>
                    <input type="file" wire:model="file_bpjs_kes" class="w-full text-sm text-slate-500 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-xs file:font-bold file:bg-indigo-50 file:text-indigo-600 hover:file:bg-indigo-100">
                    @if($existing_file_bpjs_kes)
                        <div class="mt-2 text-[10px] text-emerald-600 font-bold">Terunggah. <a href="{{ Storage::url($existing_file_bpjs_kes) }}" target="_blank" class="underline text-indigo-600">Lihat</a></div>
                    @endif
                    @error('file_bpjs_kes') <span class="text-red-500 text-[10px] mt-1 font-bold">{{ $message }}</span> @enderror
                </div>
                <div>
                    <label class="block text-sm font-bold text-slate-700 mb-2">Scan BPJS TK <span class="text-red-500">*</span></label>
                    <input type="file" wire:model="file_bpjs_tk" class="w-full text-sm text-slate-500 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-xs file:font-bold file:bg-indigo-50 file:text-indigo-600 hover:file:bg-indigo-100">
                    @if($existing_file_bpjs_tk)
                        <div class="mt-2 text-[10px] text-emerald-600 font-bold">Terunggah. <a href="{{ Storage::url($existing_file_bpjs_tk) }}" target="_blank" class="underline text-indigo-600">Lihat</a></div>
                    @endif
                    @error('file_bpjs_tk') <span class="text-red-500 text-[10px] mt-1 font-bold">{{ $message }}</span> @enderror
                </div>
            </div>

            <div class="mt-8 grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                <div>
                    <label class="block text-sm font-bold text-slate-700 mb-2">
                        Bank
                        @if(!$bank_id) <span class="ml-1 text-[10px] bg-amber-100 text-amber-700 px-1.5 py-0.5 rounded-full uppercase tracking-tighter">Belum Lengkap</span> @endif
                    </label>
                    <select wire:model="bank_id" class="w-full px-4 py-3 rounded-xl bg-slate-50 border border-slate-200 focus:bg-white focus:ring-2 focus:ring-indigo-500 transition-colors">
                        <option value="">Pilih Bank</option>
                        @foreach($banks as $bank)
                            <option value="{{ $bank->id }}">{{ $bank->nama }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-bold text-slate-700 mb-2">
                        Nomor Rekening
                        @if(!$no_rekening) <span class="ml-1 text-[10px] bg-amber-100 text-amber-700 px-1.5 py-0.5 rounded-full uppercase tracking-tighter">Belum Lengkap</span> @endif
                    </label>
                    <input wire:model="no_rekening" type="text" class="w-full px-4 py-3 rounded-xl bg-slate-50 border border-slate-200 focus:bg-white focus:ring-2 focus:ring-indigo-500 transition-colors">
                </div>
                <div>
                    <label class="block text-sm font-bold text-slate-700 mb-2">Nama Pemilik Rekening</label>
                    <input wire:model="nama_rekening" type="text" class="w-full px-4 py-3 rounded-xl bg-slate-50 border border-slate-200 focus:bg-white focus:ring-2 focus:ring-indigo-500 transition-colors">
                </div>
            </div>
        </div>

        <div class="mt-8 pt-8 border-t border-slate-200 flex justify-end">
            <button type="submit" wire:loading.attr="disabled" class="px-10 py-4 bg-indigo-600 text-white font-bold rounded-2xl shadow-xl shadow-indigo-200 hover:bg-indigo-700 hover:-translate-y-1 transition-all flex items-center gap-2">
                <span wire:loading.remove>Simpan Perubahan</span>
                <span wire:loading>Menyimpan...</span>
                <svg wire:loading.remove xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M19 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11l5 5v11a2 2 0 0 1-2 2z"></path><polyline points="17 21 17 13 7 13 7 21"></polyline><polyline points="7 3 7 8 15 8"></polyline></svg>
            </button>
        </div>
    </form>
</div>
