<div class="animate-fade-in-up">
    <!-- Profile Incomplete Alert -->
    @if ($isProfileIncomplete)
        <div
            class="bg-amber-50 border-l-4 border-amber-500 p-4 rounded-r-xl shadow-sm mb-8 flex flex-col sm:flex-row sm:items-start justify-between gap-4">
            <div class="flex items-start">
                <div class="flex-shrink-0">
                    <svg class="h-6 w-6 text-amber-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                    </svg>
                </div>
                <div class="ml-3">
                    <h3 class="text-sm font-bold text-amber-800">Profil Belum Lengkap</h3>
                    <div class="mt-1 text-sm text-amber-700 font-medium">
                        <p>Sistem mendeteksi bahwa data profil kepegawaian Anda belum terisi atau belum disinkronisasi
                            sepenuhnya. Silakan lengkapi profil Anda untuk dapat menggunakan seluruh fitur sistem SDM.
                        </p>
                    </div>
                </div>
            </div>
            <div class="sm:ml-4 flex-shrink-0">
                <a href="{{ route('profil') }}"
                    class="inline-block w-full sm:w-auto text-center bg-amber-100 hover:bg-amber-200 text-amber-800 px-4 py-2 rounded-lg text-sm font-bold transition-colors">
                    Lengkapi Sekarang
                </a>
            </div>
        </div>
    @endif

    <!-- Dashboard Header -->
    <div class="mb-8">
        <h2 class="text-2xl sm:text-3xl font-black text-slate-800 tracking-tight">Ringkasan Sistem</h2>
        <p class="text-slate-500 font-medium mt-1">Pantau statistik dan aktivitas kepegawaian Anda di sini.</p>
    </div>

    <!-- Stats Grid -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 sm:gap-6 mb-8">

        <!-- Stat Card 1 -->
        <div
            class="bg-white/80 backdrop-blur-xl border border-white/50 p-6 rounded-3xl shadow-lg shadow-slate-200/40 hover:-translate-y-1 transition-transform">
            <div class="flex items-center justify-between mb-4">
                <div class="w-12 h-12 rounded-2xl bg-indigo-50 text-indigo-600 flex items-center justify-center">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z">
                        </path>
                    </svg>
                </div>
            </div>
            <h3 class="text-slate-500 font-semibold text-sm mb-1">Total Pegawai</h3>
            <p class="text-3xl font-black text-slate-800">{{ $totalPegawai }}</p>
        </div>

        <!-- Stat Card 2 -->
        <div
            class="bg-white/80 backdrop-blur-xl border border-white/50 p-6 rounded-3xl shadow-lg shadow-slate-200/40 hover:-translate-y-1 transition-transform">
            <div class="flex items-center justify-between mb-4">
                <div class="w-12 h-12 rounded-2xl bg-purple-50 text-purple-600 flex items-center justify-center">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4">
                        </path>
                    </svg>
                </div>
            </div>
            <h3 class="text-slate-500 font-semibold text-sm mb-1">Fakultas</h3>
            <p class="text-3xl font-black text-slate-800">{{ $totalFakultas }}</p>
        </div>

        <!-- Stat Card 3 -->
        <div
            class="bg-white/80 backdrop-blur-xl border border-white/50 p-6 rounded-3xl shadow-lg shadow-slate-200/40 hover:-translate-y-1 transition-transform">
            <div class="flex items-center justify-between mb-4">
                <div class="w-12 h-12 rounded-2xl bg-cyan-50 text-cyan-600 flex items-center justify-center">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253">
                        </path>
                    </svg>
                </div>
            </div>
            <h3 class="text-slate-500 font-semibold text-sm mb-1">Program Studi</h3>
            <p class="text-3xl font-black text-slate-800">{{ $totalProdi }}</p>
        </div>

        <!-- Stat Card 4 -->
        <div
            class="bg-white/80 backdrop-blur-xl border border-white/50 p-6 rounded-3xl shadow-lg shadow-slate-200/40 hover:-translate-y-1 transition-transform">
            <div class="flex items-center justify-between mb-4">
                <div class="w-12 h-12 rounded-2xl bg-rose-50 text-rose-600 flex items-center justify-center">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z">
                        </path>
                    </svg>
                </div>
            </div>
            <h3 class="text-slate-500 font-semibold text-sm mb-1">Total Pengguna</h3>
            <p class="text-3xl font-black text-slate-800">{{ $totalUser }}</p>
        </div>
    </div>

    <!-- Info Banner (Role based) -->
    <div
        class="bg-gradient-to-r from-indigo-600 to-purple-600 rounded-3xl p-6 sm:p-8 text-white shadow-xl shadow-indigo-600/20 relative overflow-hidden mb-8">
        <div class="absolute top-0 right-0 -mr-8 -mt-8 w-32 h-32 bg-white/10 rounded-full blur-2xl"></div>
        <div class="relative z-10">
            @role('admin')
                <h3 class="text-2xl font-bold mb-2">Mode Administrator Aktif</h3>
                <p class="text-indigo-100 font-medium">Anda memiliki akses penuh ke seluruh modul sistem SDM UP, termasuk
                    manajemen pegawai, pengaturan master data, dan persetujuan presensi.</p>
            @endrole

            @role('dosen')
                <h3 class="text-2xl font-bold mb-2">Selamat Datang, Dosen!</h3>
                <p class="text-indigo-100 font-medium">Silakan pantau jadwal mengajar Anda, riwayat presensi harian,
                    pengajuan cuti, dan evaluasi kinerja Anda di sini.</p>
            @endrole

            @role('pegawai')
                <h3 class="text-2xl font-bold mb-2">Selamat Datang di Portal HR!</h3>
                <p class="text-indigo-100 font-medium">Gunakan dashboard ini untuk mengisi absensi harian, melihat slip
                    gaji, dan mengajukan layanan administrasi.</p>
            @endrole

            @if (!auth()->user()->hasAnyRole(['admin', 'dosen', 'pegawai']))
                <h3 class="text-2xl font-bold mb-2">Akun Belum Dikonfigurasi</h3>
                <p class="text-indigo-100 font-medium">Akun Anda belum memiliki Role. Silakan hubungi Administrator HR.
                </p>
            @endif
        </div>
    </div>
</div>
