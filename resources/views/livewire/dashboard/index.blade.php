<div class="animate-fade-in-up">
    <!-- Profile Incomplete Alert -->
    @if(auth()->user()->pegawai_id === null)
    <div class="bg-amber-50 border-l-4 border-amber-500 p-4 rounded-r-xl shadow-sm mb-8 flex items-start justify-between">
        <div class="flex items-start">
            <div class="flex-shrink-0">
                <svg class="h-6 w-6 text-amber-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
                </svg>
            </div>
            <div class="ml-3">
                <h3 class="text-sm font-bold text-amber-800">Profil Belum Lengkap</h3>
                <div class="mt-1 text-sm text-amber-700 font-medium">
                    <p>Sistem mendeteksi bahwa data profil kepegawaian Anda belum terisi atau belum disinkronisasi sepenuhnya. Silakan lengkapi profil Anda untuk dapat menggunakan seluruh fitur sistem HR.</p>
                </div>
            </div>
        </div>
        <div class="ml-4 flex-shrink-0 flex">
            <a href="{{ route('profil') }}" class="bg-amber-100 hover:bg-amber-200 text-amber-800 px-4 py-2 rounded-lg text-sm font-bold transition-colors">
                Lengkapi Sekarang
            </a>
        </div>
    </div>
    @endif

    <!-- Dashboard Header -->
    <div class="mb-8">
        <h2 class="text-3xl font-black text-slate-800 tracking-tight">Ringkasan Sistem</h2>
        <p class="text-slate-500 font-medium mt-1">Pantau statistik dan aktivitas kepegawaian Anda di sini.</p>
    </div>

    <!-- Stats Grid -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
        
        <!-- Stat Card 1 -->
        <div class="bg-white/80 backdrop-blur-xl border border-white/50 p-6 rounded-3xl shadow-lg shadow-slate-200/40 hover:-translate-y-1 transition-transform">
            <div class="flex items-center justify-between mb-4">
                <div class="w-12 h-12 rounded-2xl bg-indigo-50 text-indigo-600 flex items-center justify-center">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path></svg>
                </div>
                <span class="text-xs font-bold text-green-500 bg-green-50 px-2 py-1 rounded-lg">+12%</span>
            </div>
            <h3 class="text-slate-500 font-semibold text-sm mb-1">Total Pegawai</h3>
            <p class="text-3xl font-black text-slate-800">452</p>
        </div>

        <!-- Stat Card 2 -->
        <div class="bg-white/80 backdrop-blur-xl border border-white/50 p-6 rounded-3xl shadow-lg shadow-slate-200/40 hover:-translate-y-1 transition-transform">
            <div class="flex items-center justify-between mb-4">
                <div class="w-12 h-12 rounded-2xl bg-purple-50 text-purple-600 flex items-center justify-center">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                </div>
                <span class="text-xs font-bold text-slate-400 bg-slate-100 px-2 py-1 rounded-lg">Bulan Ini</span>
            </div>
            <h3 class="text-slate-500 font-semibold text-sm mb-1">Kehadiran (Rata-rata)</h3>
            <p class="text-3xl font-black text-slate-800">96.8%</p>
        </div>

        <!-- Stat Card 3 -->
        <div class="bg-white/80 backdrop-blur-xl border border-white/50 p-6 rounded-3xl shadow-lg shadow-slate-200/40 hover:-translate-y-1 transition-transform">
            <div class="flex items-center justify-between mb-4">
                <div class="w-12 h-12 rounded-2xl bg-cyan-50 text-cyan-600 flex items-center justify-center">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                </div>
                <span class="text-xs font-bold text-amber-500 bg-amber-50 px-2 py-1 rounded-lg">Menunggu</span>
            </div>
            <h3 class="text-slate-500 font-semibold text-sm mb-1">Cuti Diajukan</h3>
            <p class="text-3xl font-black text-slate-800">14</p>
        </div>

        <!-- Stat Card 4 -->
        <div class="bg-white/80 backdrop-blur-xl border border-white/50 p-6 rounded-3xl shadow-lg shadow-slate-200/40 hover:-translate-y-1 transition-transform">
            <div class="flex items-center justify-between mb-4">
                <div class="w-12 h-12 rounded-2xl bg-rose-50 text-rose-600 flex items-center justify-center">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path></svg>
                </div>
            </div>
            <h3 class="text-slate-500 font-semibold text-sm mb-1">Status Sistem</h3>
            <p class="text-xl font-black text-slate-800 mt-2">Optimal</p>
        </div>
    </div>

    <!-- Info Banner (Role based) -->
    <div class="bg-gradient-to-r from-indigo-600 to-purple-600 rounded-3xl p-8 text-white shadow-xl shadow-indigo-600/20 relative overflow-hidden mb-8">
        <div class="absolute top-0 right-0 -mr-8 -mt-8 w-32 h-32 bg-white/10 rounded-full blur-2xl"></div>
        <div class="relative z-10">
            @role('admin')
                <h3 class="text-2xl font-bold mb-2">Mode Administrator Aktif</h3>
                <p class="text-indigo-100 font-medium">Anda memiliki akses penuh ke seluruh modul sistem HR, termasuk manajemen pegawai, pengaturan master data, dan persetujuan presensi.</p>
            @endrole

            @role('dosen')
                <h3 class="text-2xl font-bold mb-2">Selamat Datang, Dosen!</h3>
                <p class="text-indigo-100 font-medium">Silakan pantau jadwal mengajar Anda, riwayat presensi harian, pengajuan cuti, dan evaluasi kinerja Anda di sini.</p>
            @endrole

            @role('pegawai')
                <h3 class="text-2xl font-bold mb-2">Selamat Datang di Portal HR!</h3>
                <p class="text-indigo-100 font-medium">Gunakan dashboard ini untuk mengisi absensi harian, melihat slip gaji, dan mengajukan layanan administrasi.</p>
            @endrole
            
            @if(!auth()->user()->hasAnyRole(['admin', 'dosen', 'pegawai']))
                <h3 class="text-2xl font-bold mb-2">Akun Belum Dikonfigurasi</h3>
                <p class="text-indigo-100 font-medium">Akun Anda belum memiliki Role. Silakan hubungi Administrator HR.</p>
            @endif
        </div>
    </div>
</div>
