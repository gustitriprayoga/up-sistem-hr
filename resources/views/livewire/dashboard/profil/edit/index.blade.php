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

    <div class="mb-8">
        <h2 class="text-3xl font-black text-slate-800 tracking-tight">Edit Profil Kepegawaian</h2>
        <p class="text-slate-500 font-medium mt-1">Perbarui informasi profil Anda secara berkala untuk menjaga keakuratan data.</p>
    </div>

    <form wire:submit.prevent="simpanProfil">
        <!-- Section 1: Data Utama (API) -->
        <div class="mb-8 bg-white/80 backdrop-blur-xl border border-white/50 p-8 rounded-3xl shadow-xl shadow-slate-200/40">
            <div class="flex items-center gap-3 mb-6">
                <div class="p-2 bg-indigo-50 text-indigo-600 rounded-lg">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"></path><circle cx="9" cy="7" r="4"></circle><path d="M22 21v-2a4 4 0 0 0-3-3.87"></path><path d="M16 3.13a4 4 0 0 1 0 7.75"></path></svg>
                </div>
                <h3 class="text-xl font-bold text-slate-800">Data Utama (Sistem/API)</h3>
            </div>
            
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                <div>
                    <label class="block text-sm font-bold text-slate-700 mb-2">Nama Lengkap</label>
                    <input wire:model="nama" type="text" class="w-full px-4 py-3 rounded-xl bg-slate-100 border border-slate-200 text-slate-500 cursor-not-allowed" readonly>
                    @error('nama') <span class="text-red-500 text-xs mt-1">{{ $message }}</span> @enderror
                </div>
                <div>
                    <label class="block text-sm font-bold text-slate-700 mb-2">NIP</label>
                    <input wire:model="nip" type="text" class="w-full px-4 py-3 rounded-xl bg-slate-100 border border-slate-200 text-slate-500 cursor-not-allowed" readonly>
                    @error('nip') <span class="text-red-500 text-xs mt-1">{{ $message }}</span> @enderror
                </div>
                <div>
                    <label class="block text-sm font-bold text-slate-700 mb-2">NIDN</label>
                    <input wire:model="nidn" type="text" class="w-full px-4 py-3 rounded-xl bg-slate-100 border border-slate-200 text-slate-500 cursor-not-allowed" readonly>
                    @error('nidn') <span class="text-red-500 text-xs mt-1">{{ $message }}</span> @enderror
                </div>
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
                    <label class="block text-sm font-bold text-slate-700 mb-2">NIK (No. KTP)</label>
                    <input wire:model="nik" type="text" maxlength="16" class="w-full px-4 py-3 rounded-xl bg-slate-50 border border-slate-200 focus:bg-white focus:ring-2 focus:ring-indigo-500 transition-colors">
                    @error('nik') <span class="text-red-500 text-xs mt-1">{{ $message }}</span> @enderror
                </div>
                <div>
                    <label class="block text-sm font-bold text-slate-700 mb-2">Tempat Lahir</label>
                    <input wire:model="tempat_lahir" type="text" class="w-full px-4 py-3 rounded-xl bg-slate-50 border border-slate-200 focus:bg-white focus:ring-2 focus:ring-indigo-500 transition-colors">
                </div>
                <div>
                    <label class="block text-sm font-bold text-slate-700 mb-2">Tanggal Lahir</label>
                    <input wire:model="tanggal_lahir" type="date" class="w-full px-4 py-3 rounded-xl bg-slate-50 border border-slate-200 focus:bg-white focus:ring-2 focus:ring-indigo-500 transition-colors">
                </div>
                <div>
                    <label class="block text-sm font-bold text-slate-700 mb-2">Jenis Kelamin</label>
                    <select wire:model="jenis_kelamin" class="w-full px-4 py-3 rounded-xl bg-slate-50 border border-slate-200 focus:bg-white focus:ring-2 focus:ring-indigo-500 transition-colors">
                        <option value="">Pilih Jenis Kelamin</option>
                        <option value="L">Laki-laki</option>
                        <option value="P">Perempuan</option>
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-bold text-slate-700 mb-2">Agama</label>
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
                        <option value="Belum Kawin">Belum Kawin</option>
                        <option value="Kawin">Kawin</option>
                        <option value="Cerai Hidup">Cerai Hidup</option>
                        <option value="Cerai Mati">Cerai Mati</option>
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
                    <label class="block text-sm font-bold text-slate-700 mb-2">No. HP (WhatsApp)</label>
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
                    <label class="block text-sm font-bold text-slate-700 mb-2">Alamat Lengkap (Sesuai KTP)</label>
                    <textarea wire:model="alamat_ktp" rows="2" class="w-full px-4 py-3 rounded-xl bg-slate-50 border border-slate-200 focus:bg-white focus:ring-2 focus:ring-indigo-500 transition-colors"></textarea>
                    @error('alamat_ktp') <span class="text-red-500 text-xs mt-1">{{ $message }}</span> @enderror
                </div>
                <div>
                    <label class="block text-sm font-bold text-slate-700 mb-2">Provinsi</label>
                    <div class="flex gap-2">
                        <input wire:model="provinsi_id" type="text" class="w-1/3 px-4 py-3 rounded-xl bg-slate-50 border border-slate-200 focus:bg-white focus:ring-2 focus:ring-indigo-500 transition-colors" placeholder="ID">
                        <input wire:model="provinsi" type="text" class="w-2/3 px-4 py-3 rounded-xl bg-slate-50 border border-slate-200 focus:bg-white focus:ring-2 focus:ring-indigo-500 transition-colors" placeholder="Nama Provinsi">
                    </div>
                </div>
                <div>
                    <label class="block text-sm font-bold text-slate-700 mb-2">Kabupaten/Kota</label>
                    <div class="flex gap-2">
                        <input wire:model="kabupaten_id" type="text" class="w-1/3 px-4 py-3 rounded-xl bg-slate-50 border border-slate-200 focus:bg-white focus:ring-2 focus:ring-indigo-500 transition-colors" placeholder="ID">
                        <input wire:model="kabupaten" type="text" class="w-2/3 px-4 py-3 rounded-xl bg-slate-50 border border-slate-200 focus:bg-white focus:ring-2 focus:ring-indigo-500 transition-colors" placeholder="Nama Kabupaten">
                    </div>
                </div>
                <div>
                    <label class="block text-sm font-bold text-slate-700 mb-2">Kecamatan</label>
                    <div class="flex gap-2">
                        <input wire:model="kecamatan_id" type="text" class="w-1/3 px-4 py-3 rounded-xl bg-slate-50 border border-slate-200 focus:bg-white focus:ring-2 focus:ring-indigo-500 transition-colors" placeholder="ID">
                        <input wire:model="kecamatan" type="text" class="w-2/3 px-4 py-3 rounded-xl bg-slate-50 border border-slate-200 focus:bg-white focus:ring-2 focus:ring-indigo-500 transition-colors" placeholder="Nama Kecamatan">
                    </div>
                </div>
                <div>
                    <label class="block text-sm font-bold text-slate-700 mb-2">Kelurahan/Desa</label>
                    <div class="flex gap-2">
                        <input wire:model="kelurahan_id" type="text" class="w-1/3 px-4 py-3 rounded-xl bg-slate-50 border border-slate-200 focus:bg-white focus:ring-2 focus:ring-indigo-500 transition-colors" placeholder="ID">
                        <input wire:model="kelurahan" type="text" class="w-2/3 px-4 py-3 rounded-xl bg-slate-50 border border-slate-200 focus:bg-white focus:ring-2 focus:ring-indigo-500 transition-colors" placeholder="Nama Kelurahan">
                    </div>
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

        <!-- Section 4: Detail Pekerjaan -->
        <div class="mb-8 bg-white/80 backdrop-blur-xl border border-white/50 p-8 rounded-3xl shadow-xl shadow-slate-200/40">
            <div class="flex items-center gap-3 mb-6">
                <div class="p-2 bg-orange-50 text-orange-600 rounded-lg">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="2" y="7" width="20" height="14" rx="2" ry="2"></rect><path d="M16 21V5a2 2 0 0 0-2-2h-4a2 2 0 0 0-2 2v16"></path></svg>
                </div>
                <h3 class="text-xl font-bold text-slate-800">Detail Pekerjaan</h3>
            </div>
            
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                <div>
                    <label class="block text-sm font-bold text-slate-700 mb-2">Jabatan</label>
                    <select wire:model="jabatan_id" class="w-full px-4 py-3 rounded-xl bg-slate-50 border border-slate-200 focus:bg-white focus:ring-2 focus:ring-indigo-500 transition-colors">
                        <option value="">Pilih Jabatan</option>
                        @foreach($jabatans as $jabatan)
                            <option value="{{ $jabatan->id }}">{{ $jabatan->nama }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-bold text-slate-700 mb-2">Golongan</label>
                    <select wire:model="golongan_id" class="w-full px-4 py-3 rounded-xl bg-slate-50 border border-slate-200 focus:bg-white focus:ring-2 focus:ring-indigo-500 transition-colors">
                        <option value="">Pilih Golongan</option>
                        @foreach($golongans as $golongan)
                            <option value="{{ $golongan->id }}">{{ $golongan->nama }} ({{ $golongan->kode }})</option>
                        @endforeach
                    </select>
                </div>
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
                    <label class="block text-sm font-bold text-slate-700 mb-2">Unit Kerja (Non-Akademik)</label>
                    <input wire:model="unit_kerja_non_akademik" type="text" class="w-full px-4 py-3 rounded-xl bg-slate-50 border border-slate-200 focus:bg-white focus:ring-2 focus:ring-indigo-500 transition-colors">
                </div>
                <div>
                    <label class="block text-sm font-bold text-slate-700 mb-2">Divisi / Bagian</label>
                    <input wire:model="divisi" type="text" class="w-full px-4 py-3 rounded-xl bg-slate-50 border border-slate-200 focus:bg-white focus:ring-2 focus:ring-indigo-500 transition-colors">
                </div>
                <div>
                    <label class="block text-sm font-bold text-slate-700 mb-2">Status Kepegawaian</label>
                    <select wire:model="status_kepegawaian_id" class="w-full px-4 py-3 rounded-xl bg-slate-50 border border-slate-200 focus:bg-white focus:ring-2 focus:ring-indigo-500 transition-colors">
                        <option value="">Pilih Status</option>
                        @foreach($status_pegawais as $status)
                            <option value="{{ $status->id }}">{{ $status->nama }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-bold text-slate-700 mb-2">Tanggal Masuk</label>
                    <input wire:model="tanggal_masuk" type="date" class="w-full px-4 py-3 rounded-xl bg-slate-50 border border-slate-200 focus:bg-white focus:ring-2 focus:ring-indigo-500 transition-colors">
                </div>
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
                <div>
                    <label class="block text-sm font-bold text-slate-700 mb-2">Bank</label>
                    <select wire:model="bank_id" class="w-full px-4 py-3 rounded-xl bg-slate-50 border border-slate-200 focus:bg-white focus:ring-2 focus:ring-indigo-500 transition-colors">
                        <option value="">Pilih Bank</option>
                        @foreach($banks as $bank)
                            <option value="{{ $bank->id }}">{{ $bank->nama }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-bold text-slate-700 mb-2">Nomor Rekening</label>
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
