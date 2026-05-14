<div class="animate-fade-in-up">
    <!-- Header -->
    <div class="mb-8">
        <h2 class="text-3xl font-black text-slate-800 tracking-tight">Profil Kepegawaian</h2>
        <p class="text-slate-500 font-medium mt-1">Lengkapi data pribadi dan informasi kontak Anda.</p>
    </div>

    @if (session()->has('success'))
        <div class="bg-green-50 border-l-4 border-green-500 p-4 rounded-r-xl shadow-sm mb-8 flex items-center">
            <svg class="h-6 w-6 text-green-500 mr-3" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
            </svg>
            <p class="text-sm font-bold text-green-800">{{ session('success') }}</p>
        </div>
    @endif

    <div class="bg-white/80 backdrop-blur-xl border border-white/50 rounded-3xl shadow-xl shadow-slate-200/40 overflow-hidden">
        <div class="p-8 border-b border-slate-100 flex items-center gap-6">
            <div class="w-24 h-24 rounded-full bg-gradient-to-tr from-indigo-500 to-purple-600 shadow-lg border-4 border-white flex items-center justify-center text-white font-black text-3xl">
                {{ substr($nama_lengkap ?? 'U', 0, 1) }}
            </div>
            <div>
                <h3 class="text-2xl font-bold text-slate-800">{{ $nama_lengkap ?? auth()->user()->name }}</h3>
                <p class="text-indigo-600 font-medium">{{ auth()->user()->email }}</p>
                <div class="mt-2 flex gap-2">
                    <span class="px-3 py-1 bg-slate-100 text-slate-600 rounded-lg text-xs font-bold uppercase tracking-wider border border-slate-200">
                        {{ auth()->user()->roles->pluck('name')->implode(', ') }}
                    </span>
                </div>
            </div>
        </div>

        <form wire:submit.prevent="simpanProfil" class="p-8">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                <!-- Data Pribadi -->
                <div class="space-y-6">
                    <h4 class="text-lg font-bold text-slate-800 border-b border-slate-100 pb-2 mb-4">Informasi Dasar</h4>
                    
                    <div>
                        <label class="block text-sm font-bold text-slate-700 mb-2">Nama Lengkap *</label>
                        <input wire:model="nama_lengkap" type="text" class="w-full px-4 py-3 rounded-xl bg-slate-50 border border-slate-200 focus:bg-white focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition-colors">
                        @error('nama_lengkap') <span class="text-red-500 text-xs font-medium">{{ $message }}</span> @enderror
                    </div>

                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-bold text-slate-700 mb-2">NIK</label>
                            <input wire:model="nik" type="text" class="w-full px-4 py-3 rounded-xl bg-slate-50 border border-slate-200 focus:bg-white focus:ring-2 focus:ring-indigo-500 transition-colors">
                            @error('nik') <span class="text-red-500 text-xs font-medium">{{ $message }}</span> @enderror
                        </div>
                        <div>
                            <label class="block text-sm font-bold text-slate-700 mb-2">NIDN (Khusus Dosen)</label>
                            <input wire:model="nidn" type="text" class="w-full px-4 py-3 rounded-xl bg-slate-50 border border-slate-200 focus:bg-white focus:ring-2 focus:ring-indigo-500 transition-colors">
                            @error('nidn') <span class="text-red-500 text-xs font-medium">{{ $message }}</span> @enderror
                        </div>
                    </div>

                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-bold text-slate-700 mb-2">Tempat Lahir</label>
                            <input wire:model="tempat_lahir" type="text" class="w-full px-4 py-3 rounded-xl bg-slate-50 border border-slate-200 focus:bg-white focus:ring-2 focus:ring-indigo-500 transition-colors">
                        </div>
                        <div>
                            <label class="block text-sm font-bold text-slate-700 mb-2">Tanggal Lahir</label>
                            <input wire:model="tanggal_lahir" type="date" class="w-full px-4 py-3 rounded-xl bg-slate-50 border border-slate-200 focus:bg-white focus:ring-2 focus:ring-indigo-500 transition-colors">
                        </div>
                    </div>

                    <div>
                        <label class="block text-sm font-bold text-slate-700 mb-2">Jenis Kelamin</label>
                        <select wire:model="jenis_kelamin" class="w-full px-4 py-3 rounded-xl bg-slate-50 border border-slate-200 focus:bg-white focus:ring-2 focus:ring-indigo-500 transition-colors">
                            <option value="">Pilih Jenis Kelamin</option>
                            <option value="L">Laki-laki</option>
                            <option value="P">Perempuan</option>
                        </select>
                    </div>
                </div>

                <!-- Kontak & Alamat -->
                <div class="space-y-6">
                    <h4 class="text-lg font-bold text-slate-800 border-b border-slate-100 pb-2 mb-4">Kontak & Alamat</h4>
                    
                    <div>
                        <label class="block text-sm font-bold text-slate-700 mb-2">Nomor HP/WhatsApp</label>
                        <input wire:model="no_hp" type="text" class="w-full px-4 py-3 rounded-xl bg-slate-50 border border-slate-200 focus:bg-white focus:ring-2 focus:ring-indigo-500 transition-colors" placeholder="08...">
                    </div>

                    <div>
                        <label class="block text-sm font-bold text-slate-700 mb-2">Alamat Domisili</label>
                        <textarea wire:model="alamat_domisili" rows="4" class="w-full px-4 py-3 rounded-xl bg-slate-50 border border-slate-200 focus:bg-white focus:ring-2 focus:ring-indigo-500 transition-colors resize-none"></textarea>
                    </div>
                </div>
            </div>

            <div class="mt-8 pt-8 border-t border-slate-100 flex justify-end">
                <button type="submit" class="inline-flex justify-center items-center px-8 py-3.5 rounded-xl text-white font-bold bg-indigo-600 hover:bg-indigo-700 shadow-lg shadow-indigo-600/30 transition-all hover:-translate-y-0.5">
                    <span wire:loading.remove wire:target="simpanProfil">Simpan Profil</span>
                    <span wire:loading wire:target="simpanProfil">Menyimpan...</span>
                </button>
            </div>
        </form>
    </div>
</div>
