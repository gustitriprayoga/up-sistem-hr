<div class="animate-fade-in-up">
    <!-- Header -->
    <div class="mb-8 flex items-center justify-between">
        <div>
            <h2 class="text-3xl font-black text-slate-800 tracking-tight">Profil Saya</h2>
            <p class="text-slate-500 font-medium mt-1">Informasi lengkap data kepegawaian Anda.</p>
        </div>
        <a href="{{ route('profil.edit') }}" class="px-6 py-3 bg-indigo-600 text-white font-bold rounded-xl shadow-lg hover:bg-indigo-700 transition">
            Edit Profil
        </a>
    </div>

    @if(!$pegawai)
        <div class="bg-amber-50 border border-amber-200 p-6 rounded-3xl text-amber-800 font-medium">
            Data profil belum disinkronisasi. Silakan <a href="{{ route('profil.edit') }}" class="underline font-bold">Lengkapi Profil</a>.
        </div>
    @else
        <div class="bg-white p-8 rounded-3xl shadow-sm border border-slate-100 grid grid-cols-1 md:grid-cols-2 gap-8">
            <div>
                <h4 class="text-xs font-bold text-slate-400 uppercase tracking-widest mb-4">Identitas</h4>
                <div class="space-y-4">
                    <div class="flex justify-between border-b border-slate-100 pb-2">
                        <span class="text-slate-500 font-medium">NIP / NIDN</span>
                        <span class="font-bold text-slate-800">{{ $pegawai->nip ?? $pegawai->nidn ?? '-' }}</span>
                    </div>
                    <div class="flex justify-between border-b border-slate-100 pb-2">
                        <span class="text-slate-500 font-medium">Nama Lengkap</span>
                        <span class="font-bold text-slate-800">{{ $pegawai->nama_lengkap }}</span>
                    </div>
                    <div class="flex justify-between border-b border-slate-100 pb-2">
                        <span class="text-slate-500 font-medium">NIK</span>
                        <span class="font-bold text-slate-800">{{ $pegawai->nik ?? '-' }}</span>
                    </div>
                </div>
            </div>
            <div>
                <h4 class="text-xs font-bold text-slate-400 uppercase tracking-widest mb-4">Unit Kerja</h4>
                <div class="space-y-4">
                     <div class="flex justify-between border-b border-slate-100 pb-2">
                        <span class="text-slate-500 font-medium">Fakultas</span>
                        <span class="font-bold text-slate-800">{{ $pegawai->fakultas->nama ?? '-' }}</span>
                    </div>
                     <div class="flex justify-between border-b border-slate-100 pb-2">
                        <span class="text-slate-500 font-medium">Program Studi</span>
                        <span class="font-bold text-slate-800">{{ $pegawai->prodi->nama ?? '-' }}</span>
                    </div>
                </div>
            </div>
        </div>
    @endif
</div>
