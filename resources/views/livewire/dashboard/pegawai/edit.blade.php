<div class="animate-fade-in-up pb-20">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        document.addEventListener('livewire:initialized', () => {
             @this.on('alert', (event) => {
                 Swal.fire({
                     icon: event[0].type,
                     title: event[0].type === 'success' ? 'Berhasil!' : 'Info',
                     text: event[0].message,
                     confirmButtonColor: '#4f46e5'
                 });
             });
        });
    </script>

    <!-- Top Bar Navigation -->
    <div class="mb-10 flex flex-col md:flex-row md:items-center justify-between gap-6">
        <div>
            <div class="flex items-center gap-2 text-slate-400 mb-3">
                <a href="{{ route('admin.pegawai') }}" class="hover:text-indigo-600 transition text-xs font-bold uppercase tracking-wider text-slate-400">Manajemen Pegawai</a>
                <svg xmlns="http://www.w3.org/2000/svg" class="w-3 h-3 opacity-50" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3"><polyline points="9 18 15 12 9 6"></polyline></svg>
                <a href="{{ route('admin.pegawai.show', $user->id) }}" class="hover:text-indigo-600 transition text-xs font-bold uppercase tracking-wider text-slate-400">Profil Detail</a>
                <svg xmlns="http://www.w3.org/2000/svg" class="w-3 h-3 opacity-50" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3"><polyline points="9 18 15 12 9 6"></polyline></svg>
                <span class="text-slate-600 font-bold text-xs uppercase tracking-wider">Edit Data</span>
            </div>
            <h2 class="text-3xl font-black text-slate-800 tracking-tight flex items-center gap-3">
                Ubah Informasi Personil
            </h2>
        </div>
        <div class="flex items-center gap-3">
            <a href="{{ route('admin.pegawai.show', $user->id) }}" class="px-6 py-3 bg-white border-2 border-slate-100 text-slate-600 font-black rounded-2xl hover:border-slate-300 transition flex items-center gap-3 text-xs uppercase tracking-widest shadow-sm">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><line x1="19" y1="12" x2="5" y2="12"></line><polyline points="12 19 5 12 12 5"></polyline></svg>
                Batal
            </a>
            <button wire:click="save" class="px-6 py-3 bg-indigo-600 text-white font-black rounded-2xl hover:bg-indigo-700 transition flex items-center gap-3 text-xs uppercase tracking-widest shadow-lg shadow-indigo-100">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M19 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11l5 5v11a2 2 0 0 1-2 2z"></path><polyline points="17 21 17 13 7 13 7 21"></polyline><polyline points="7 3 7 8 15 8"></polyline></svg>
                Simpan Perubahan
            </button>
        </div>
    </div>

    <!-- Alert Messages (jika ada form errors) -->
    @if ($errors->any())
        <div class="mb-8 p-6 bg-red-50 border border-red-200 rounded-3xl text-red-600 flex items-start gap-4">
            <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6 shrink-0 mt-0.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"></circle><line x1="12" y1="8" x2="12" y2="12"></line><line x1="12" y1="16" x2="12.01" y2="16"></line></svg>
            <div>
                <h4 class="font-black text-sm uppercase tracking-widest mb-2">Terdapat Kesalahan</h4>
                <ul class="list-disc list-inside text-xs font-bold space-y-1">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        </div>
    @endif

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-10">
        
        <!-- Sidebar Info -->
        <div class="lg:col-span-4 space-y-8">
            <div class="bg-indigo-600 rounded-[3.5rem] shadow-lg shadow-indigo-200 overflow-hidden text-white relative">
                <div class="absolute top-0 right-0 p-10 opacity-10">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-32 h-32" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"></path></svg>
                </div>
                <div class="p-12 relative z-10">
                    <div class="w-20 h-20 bg-white rounded-[2rem] flex items-center justify-center text-indigo-600 mb-8 shadow-xl">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-10 h-10" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"></path><circle cx="12" cy="7" r="4"></circle></svg>
                    </div>
                    <h3 class="text-2xl font-black tracking-tight mb-2">Edit Mode</h3>
                    <p class="text-indigo-100 font-medium text-sm leading-relaxed mb-6">Anda sedang mengubah data personal. Harap pastikan setiap perubahan sesuai dengan data resmi.</p>
                    
                    <div class="pt-6 border-t border-indigo-500/50 space-y-4">
                        <div>
                            <span class="text-[9px] font-black text-indigo-200 uppercase tracking-widest block mb-1">ID Pengguna</span>
                            <span class="font-mono text-sm font-bold">{{ $username }}</span>
                        </div>
                        <div>
                            <span class="text-[9px] font-black text-indigo-200 uppercase tracking-widest block mb-1">Peran Utama</span>
                            <span class="text-sm font-bold uppercase tracking-wider">{{ $role }}</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Forms Content -->
        <div class="lg:col-span-8 space-y-8">
            <form wire:submit.prevent="save" class="space-y-8">
                <!-- Akun & Identitas Dasar -->
                <div class="bg-white rounded-[3.5rem] shadow-sm border border-slate-100 overflow-hidden">
                    <div class="px-10 py-8 border-b border-slate-50 flex items-center justify-between">
                        <h3 class="text-lg font-black text-slate-800 tracking-tight flex items-center gap-4">
                            <div class="w-10 h-10 rounded-xl bg-slate-50 text-slate-500 flex items-center justify-center">
                                <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 20h9"></path><path d="M16.5 3.5a2.121 2.121 0 0 1 3 3L7 19l-4 1 1-4L16.5 3.5z"></path></svg>
                            </div>
                            Akun Sistem & Identitas Utama
                        </h3>
                    </div>
                    <div class="p-10 md:p-12">
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                            <!-- Akun -->
                            <div>
                                <label class="block text-[10px] font-black text-slate-400 uppercase tracking-widest mb-2">Username / ID Login</label>
                                <input wire:model="username" type="text" class="w-full px-5 py-4 rounded-2xl bg-slate-50 border-transparent focus:bg-white focus:border-indigo-500 focus:ring-4 focus:ring-indigo-500/5 font-bold text-slate-600 text-sm outline-none transition-all">
                                @error('username') <span class="text-xs font-bold text-red-500 mt-1 block">{{ $message }}</span> @enderror
                            </div>
                            <div>
                                <label class="block text-[10px] font-black text-slate-400 uppercase tracking-widest mb-2">Email Akun</label>
                                <input wire:model="email" type="email" class="w-full px-5 py-4 rounded-2xl bg-slate-50 border-transparent focus:bg-white focus:border-indigo-500 focus:ring-4 focus:ring-indigo-500/5 font-bold text-slate-600 text-sm outline-none transition-all">
                                @error('email') <span class="text-xs font-bold text-red-500 mt-1 block">{{ $message }}</span> @enderror
                            </div>
                            <div class="md:col-span-2">
                                <label class="block text-[10px] font-black text-slate-400 uppercase tracking-widest mb-2">Nama Akun (Tampilan Sistem)</label>
                                <input wire:model="name" type="text" class="w-full px-5 py-4 rounded-2xl bg-slate-50 border-transparent focus:bg-white focus:border-indigo-500 focus:ring-4 focus:ring-indigo-500/5 font-bold text-slate-600 text-sm outline-none transition-all">
                                @error('name') <span class="text-xs font-bold text-red-500 mt-1 block">{{ $message }}</span> @enderror
                            </div>

                            <!-- Divider -->
                            <div class="md:col-span-2 border-t border-dashed border-slate-200 my-2"></div>

                            <!-- Personal -->
                            <div class="md:col-span-2">
                                <label class="block text-[10px] font-black text-slate-400 uppercase tracking-widest mb-2">Nama Lengkap (Sesuai KTP/Gelar)</label>
                                <input wire:model="nama_lengkap" type="text" class="w-full px-5 py-4 rounded-2xl bg-slate-50 border-transparent focus:bg-white focus:border-indigo-500 focus:ring-4 focus:ring-indigo-500/5 font-bold text-slate-600 text-sm outline-none transition-all">
                                @error('nama_lengkap') <span class="text-xs font-bold text-red-500 mt-1 block">{{ $message }}</span> @enderror
                            </div>
                            <div>
                                <label class="block text-[10px] font-black text-slate-400 uppercase tracking-widest mb-2">Nomor Induk Kependudukan (NIK)</label>
                                <input wire:model="nik" type="text" class="w-full px-5 py-4 rounded-2xl bg-slate-50 border-transparent focus:bg-white focus:border-indigo-500 focus:ring-4 focus:ring-indigo-500/5 font-bold text-slate-600 text-sm outline-none transition-all">
                                @error('nik') <span class="text-xs font-bold text-red-500 mt-1 block">{{ $message }}</span> @enderror
                            </div>
                            <div>
                                <label class="block text-[10px] font-black text-slate-400 uppercase tracking-widest mb-2">Nomor WhatsApp / HP</label>
                                <input wire:model="no_hp" type="text" class="w-full px-5 py-4 rounded-2xl bg-slate-50 border-transparent focus:bg-white focus:border-indigo-500 focus:ring-4 focus:ring-indigo-500/5 font-bold text-slate-600 text-sm outline-none transition-all">
                                @error('no_hp') <span class="text-xs font-bold text-red-500 mt-1 block">{{ $message }}</span> @enderror
                            </div>
                            <div>
                                <label class="block text-[10px] font-black text-slate-400 uppercase tracking-widest mb-2">Tempat Lahir</label>
                                <input wire:model="tempat_lahir" type="text" class="w-full px-5 py-4 rounded-2xl bg-slate-50 border-transparent focus:bg-white focus:border-indigo-500 focus:ring-4 focus:ring-indigo-500/5 font-bold text-slate-600 text-sm outline-none transition-all">
                                @error('tempat_lahir') <span class="text-xs font-bold text-red-500 mt-1 block">{{ $message }}</span> @enderror
                            </div>
                            <div>
                                <label class="block text-[10px] font-black text-slate-400 uppercase tracking-widest mb-2">Tanggal Lahir</label>
                                <input wire:model="tanggal_lahir" type="date" class="w-full px-5 py-4 rounded-2xl bg-slate-50 border-transparent focus:bg-white focus:border-indigo-500 focus:ring-4 focus:ring-indigo-500/5 font-bold text-slate-600 text-sm outline-none transition-all">
                                @error('tanggal_lahir') <span class="text-xs font-bold text-red-500 mt-1 block">{{ $message }}</span> @enderror
                            </div>
                            <div>
                                <label class="block text-[10px] font-black text-slate-400 uppercase tracking-widest mb-2">Jenis Kelamin</label>
                                <select wire:model="jenis_kelamin" class="w-full px-5 py-4 rounded-2xl bg-slate-50 border-transparent focus:bg-white focus:border-indigo-500 focus:ring-4 focus:ring-indigo-500/5 font-bold text-slate-600 text-sm outline-none cursor-pointer appearance-none transition-all">
                                    <option value="">Pilih Jenis Kelamin</option>
                                    <option value="L">Laki-Laki</option>
                                    <option value="P">Perempuan</option>
                                </select>
                                @error('jenis_kelamin') <span class="text-xs font-bold text-red-500 mt-1 block">{{ $message }}</span> @enderror
                            </div>
                            <div>
                                <label class="block text-[10px] font-black text-slate-400 uppercase tracking-widest mb-2">Agama</label>
                                <select wire:model="agama_id" class="w-full px-5 py-4 rounded-2xl bg-slate-50 border-transparent focus:bg-white focus:border-indigo-500 focus:ring-4 focus:ring-indigo-500/5 font-bold text-slate-600 text-sm outline-none cursor-pointer appearance-none transition-all">
                                    <option value="">Pilih Agama</option>
                                    @foreach($agamas as $agama)
                                        <option value="{{ $agama->id }}">{{ $agama->nama }}</option>
                                    @endforeach
                                </select>
                                @error('agama_id') <span class="text-xs font-bold text-red-500 mt-1 block">{{ $message }}</span> @enderror
                            </div>
                            
                            <div class="md:col-span-2 mt-2">
                                <label class="relative inline-flex items-center cursor-pointer">
                                    <input type="checkbox" wire:model="aktif" class="sr-only peer">
                                    <div class="w-11 h-6 bg-slate-200 peer-focus:outline-none rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-slate-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-emerald-500"></div>
                                    <span class="ml-3 text-sm font-bold text-slate-700">Status Akun Aktif (Dapat Login)</span>
                                </label>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Peran Struktural / Akademik -->
                <div class="bg-white rounded-[3.5rem] shadow-sm border border-slate-100 overflow-hidden">
                    <div class="px-10 py-8 border-b border-slate-50 flex items-center justify-between">
                        <h3 class="text-lg font-black text-slate-800 tracking-tight flex items-center gap-4">
                            <div class="w-10 h-10 rounded-xl bg-purple-50 text-purple-600 flex items-center justify-center">
                                <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M22 10v6M2 10l10-5 10 5-10 5z"></path><path d="M6 12v5c3 3 9 3 12 0v-5"></path></svg>
                            </div>
                            Penempatan Kerja ({{ ucfirst($role) }})
                        </h3>
                    </div>
                    <div class="p-10 md:p-12">
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                            @if($role == 'dosen')
                                <div class="md:col-span-2">
                                    <label class="block text-[10px] font-black text-slate-400 uppercase tracking-widest mb-2">NIDN / NIDK</label>
                                    <input wire:model="nidn" type="text" class="w-full px-5 py-4 rounded-2xl bg-slate-50 border-transparent focus:bg-white focus:border-indigo-500 focus:ring-4 focus:ring-indigo-500/5 font-bold text-slate-600 text-sm outline-none transition-all">
                                    @error('nidn') <span class="text-xs font-bold text-red-500 mt-1 block">{{ $message }}</span> @enderror
                                </div>
                                <div>
                                    <label class="block text-[10px] font-black text-slate-400 uppercase tracking-widest mb-2">Fakultas Utama</label>
                                    <select wire:model.live="fakultas_id" class="w-full px-5 py-4 rounded-2xl bg-slate-50 border-transparent focus:bg-white focus:border-indigo-500 focus:ring-4 focus:ring-indigo-500/5 font-bold text-slate-600 text-sm outline-none cursor-pointer appearance-none transition-all">
                                        <option value="">Pilih Fakultas</option>
                                        @foreach($fakultases as $fakultas)
                                            <option value="{{ $fakultas->id }}">{{ $fakultas->nama }}</option>
                                        @endforeach
                                    </select>
                                    @error('fakultas_id') <span class="text-xs font-bold text-red-500 mt-1 block">{{ $message }}</span> @enderror
                                </div>
                                <div>
                                    <label class="block text-[10px] font-black text-slate-400 uppercase tracking-widest mb-2">Homebase Program Studi</label>
                                    <select wire:model="prodi_id" class="w-full px-5 py-4 rounded-2xl bg-slate-50 border-transparent focus:bg-white focus:border-indigo-500 focus:ring-4 focus:ring-indigo-500/5 font-bold text-slate-600 text-sm outline-none cursor-pointer appearance-none transition-all">
                                        <option value="">Pilih Prodi</option>
                                        @foreach($prodis as $prodi)
                                            <option value="{{ $prodi->id }}">{{ $prodi->nama }} ({{ $prodi->jenjang }})</option>
                                        @endforeach
                                    </select>
                                    @error('prodi_id') <span class="text-xs font-bold text-red-500 mt-1 block">{{ $message }}</span> @enderror
                                </div>
                            @elseif($role == 'pegawai')
                                <div class="md:col-span-2">
                                    <label class="block text-[10px] font-black text-slate-400 uppercase tracking-widest mb-2">Nomor Induk Pegawai (NIP)</label>
                                    <input wire:model="nip" type="text" class="w-full px-5 py-4 rounded-2xl bg-slate-50 border-transparent focus:bg-white focus:border-indigo-500 focus:ring-4 focus:ring-indigo-500/5 font-bold text-slate-600 text-sm outline-none transition-all">
                                    @error('nip') <span class="text-xs font-bold text-red-500 mt-1 block">{{ $message }}</span> @enderror
                                </div>
                                <div>
                                    <label class="block text-[10px] font-black text-slate-400 uppercase tracking-widest mb-2">Unit Kerja</label>
                                    <input wire:model="unit_kerja" type="text" class="w-full px-5 py-4 rounded-2xl bg-slate-50 border-transparent focus:bg-white focus:border-indigo-500 focus:ring-4 focus:ring-indigo-500/5 font-bold text-slate-600 text-sm outline-none transition-all">
                                    @error('unit_kerja') <span class="text-xs font-bold text-red-500 mt-1 block">{{ $message }}</span> @enderror
                                </div>
                                <div>
                                    <label class="block text-[10px] font-black text-slate-400 uppercase tracking-widest mb-2">Divisi / Bagian</label>
                                    <input wire:model="divisi" type="text" class="w-full px-5 py-4 rounded-2xl bg-slate-50 border-transparent focus:bg-white focus:border-indigo-500 focus:ring-4 focus:ring-indigo-500/5 font-bold text-slate-600 text-sm outline-none transition-all">
                                    @error('divisi') <span class="text-xs font-bold text-red-500 mt-1 block">{{ $message }}</span> @enderror
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>
