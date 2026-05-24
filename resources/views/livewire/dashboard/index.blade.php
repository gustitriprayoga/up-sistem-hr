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
    <div class="mb-10">
        <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
            <div>
                <h2 class="text-3xl md:text-4xl font-black text-slate-800 tracking-tight">
                    @role('admin|pimpinan_hr') Dashboard Eksekutif @else Dashboard Personal @endrole
                </h2>
                <p class="text-slate-500 font-medium mt-1">
                    Selamat datang kembali, <span class="text-indigo-600 font-bold">{{ auth()->user()->name }}</span>.
                </p>
            </div>
            <div class="flex items-center gap-3 bg-white p-2 rounded-2xl shadow-sm border border-slate-100">
                <div class="w-10 h-10 rounded-xl bg-slate-50 flex items-center justify-center text-slate-400">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                    </svg>
                </div>
                <div class="pr-4">
                    <p class="text-[10px] font-black text-slate-400 uppercase tracking-widest leading-none">Hari Ini</p>
                    <p class="text-sm font-bold text-slate-700">{{ now()->translatedFormat('d F Y') }}</p>
                </div>
            </div>
        </div>
    </div>

    <!-- ROLE: ADMIN & PIMPINAN HR -->
    @role('admin|pimpinan_hr')
        <div class="space-y-8">
            <!-- Stats Grid -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                <!-- Kehadiran Realtime -->
                <div class="bg-white rounded-[2.5rem] p-8 border border-slate-100 shadow-xl shadow-slate-200/50 relative overflow-hidden group">
                    <div class="absolute -right-4 -top-4 w-24 h-24 bg-indigo-50 rounded-full opacity-50 group-hover:scale-110 transition-transform"></div>
                    <div class="relative z-10">
                        <div class="w-14 h-14 rounded-2xl bg-indigo-600 text-white flex items-center justify-center mb-6 shadow-lg shadow-indigo-200">
                            <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path>
                            </svg>
                        </div>
                        <p class="text-[11px] font-black text-slate-400 uppercase tracking-[0.2em] mb-2">Monitor Kehadiran</p>
                        <h3 class="text-4xl font-black text-slate-800">{{ $adminStats['hadir_hari_ini'] }}</h3>
                        <p class="text-slate-500 font-bold mt-1 text-sm">Pegawai hadir hari ini</p>
                    </div>
                </div>

                <!-- Terlambat -->
                <div class="bg-white rounded-[2.5rem] p-8 border border-slate-100 shadow-xl shadow-slate-200/50 relative overflow-hidden group">
                    <div class="absolute -right-4 -top-4 w-24 h-24 bg-amber-50 rounded-full opacity-50 group-hover:scale-110 transition-transform"></div>
                    <div class="relative z-10">
                        <div class="w-14 h-14 rounded-2xl bg-amber-500 text-white flex items-center justify-center mb-6 shadow-lg shadow-amber-200">
                            <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                            </svg>
                        </div>
                        <p class="text-[11px] font-black text-slate-400 uppercase tracking-[0.2em] mb-2">Anomali Waktu</p>
                        <h3 class="text-4xl font-black text-slate-800">{{ $adminStats['terlambat_hari_ini'] }}</h3>
                        <p class="text-slate-500 font-bold mt-1 text-sm">Pegawai terlambat masuk</p>
                    </div>
                </div>

                <!-- Organisasi -->
                <div class="bg-white rounded-[2.5rem] p-8 border border-slate-100 shadow-xl shadow-slate-200/50 relative overflow-hidden group">
                    <div class="absolute -right-4 -top-4 w-24 h-24 bg-rose-50 rounded-full opacity-50 group-hover:scale-110 transition-transform"></div>
                    <div class="relative z-10">
                        <div class="w-14 h-14 rounded-2xl bg-rose-500 text-white flex items-center justify-center mb-6 shadow-lg shadow-rose-200">
                            <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path>
                            </svg>
                        </div>
                        <p class="text-[11px] font-black text-slate-400 uppercase tracking-[0.2em] mb-2">Struktur Kerja</p>
                        <h3 class="text-4xl font-black text-slate-800">{{ $adminStats['total_unit'] }}</h3>
                        <p class="text-slate-500 font-bold mt-1 text-sm">Unit kerja aktif</p>
                    </div>
                </div>
            </div>

            <!-- Management Tools -->
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
                <div class="bg-slate-900 rounded-[3rem] p-10 text-white relative overflow-hidden">
                    <div class="absolute top-0 right-0 p-8 opacity-10">
                        <svg class="w-32 h-32" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M11.49 3.17c-.38-1.56-2.6-1.56-2.98 0a1.532 1.532 0 01-2.286.948c-1.372-.836-2.942.734-2.106 2.106.54.886.061 2.042-.947 2.287-1.561.379-1.561 2.6 0 2.978a1.532 1.532 0 01.947 2.287c-.836 1.372.734 2.942 2.106 2.106a1.532 1.532 0 012.287.947c.379 1.561 2.6 1.561 2.978 0a1.533 1.533 0 012.287-.947c1.372.836 2.942-.734 2.106-2.106a1.533 1.533 0 01.947-2.287c1.561-.379 1.561-2.6 0-2.978a1.532 1.532 0 01-.947-2.287c.836-1.372-.734-2.942-2.106-2.106a1.532 1.532 0 01-2.287-.947zM10 13a3 3 0 100-6 3 3 0 000 6z" clip-rule="evenodd"></path>
                        </svg>
                    </div>
                    <h4 class="text-2xl font-black mb-4">Administrasi Sistem</h4>
                    <p class="text-slate-400 mb-8 font-medium">Akses cepat ke konfigurasi utama dan sinkronisasi data dari sistem universitas.</p>
                    <div class="grid grid-cols-2 gap-4">
                        <a href="{{ route('admin.master.unit-kerja') }}" class="bg-white/10 hover:bg-white/20 p-4 rounded-2xl transition-colors border border-white/5">
                            <span class="block text-[10px] font-black uppercase tracking-widest text-slate-400">Manage</span>
                            <span class="font-bold">Unit Kerja</span>
                        </a>
                        <a href="{{ route('admin.pengaturan.presensi') }}" class="bg-white/10 hover:bg-white/20 p-4 rounded-2xl transition-colors border border-white/5">
                            <span class="block text-[10px] font-black uppercase tracking-widest text-slate-400">Config</span>
                            <span class="font-bold">Sistem HR</span>
                        </a>
                    </div>
                </div>

                <div class="bg-white rounded-[3rem] p-10 border border-slate-100 shadow-xl shadow-slate-200/50">
                    <h4 class="text-xl font-black text-slate-800 mb-6 flex items-center gap-2">
                        <span class="w-2 h-6 bg-indigo-600 rounded-full"></span>
                        Quick Access
                    </h4>
                    <div class="space-y-4">
                        <div class="flex items-center justify-between p-4 bg-slate-50 rounded-2xl border border-slate-100">
                            <div class="flex items-center gap-4">
                                <div class="w-10 h-10 rounded-xl bg-indigo-100 text-indigo-600 flex items-center justify-center">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01"></path></svg>
                                </div>
                                <span class="font-bold text-slate-700">Laporan Presensi</span>
                            </div>
                            <a href="{{ route('admin.presensi.monitoring') }}" class="text-indigo-600 font-black text-xs hover:underline">LIHAT</a>
                        </div>
                        <div class="flex items-center justify-between p-4 bg-slate-50 rounded-2xl border border-slate-100">
                            <div class="flex items-center gap-4">
                                <div class="w-10 h-10 rounded-xl bg-rose-100 text-rose-600 flex items-center justify-center">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                                </div>
                                <span class="font-bold text-slate-700">Payroll Engine</span>
                            </div>
                            <a href="{{ route('admin.payroll.proses') }}" class="text-rose-600 font-black text-xs hover:underline">BUKA</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    @endrole

    <!-- ROLE: KEUANGAN -->
    @role('keuangan')
        <div class="space-y-8">
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
                <!-- Total Anggaran -->
                <div class="bg-white rounded-[2rem] p-6 border border-slate-100 shadow-lg group">
                    <p class="text-[10px] font-black text-slate-400 uppercase tracking-widest mb-4">Total Anggaran (Locked)</p>
                    <h3 class="text-2xl font-black text-slate-800">Rp {{ number_format($financeStats['total_anggaran_last'], 0, ',', '.') }}</h3>
                    <div class="mt-4 flex items-center gap-2">
                        <span class="px-2 py-0.5 rounded text-[10px] font-bold bg-emerald-50 text-emerald-600 italic">Terakhir</span>
                    </div>
                </div>

                <!-- Pending Transfer -->
                <div class="bg-white rounded-[2rem] p-6 border border-slate-100 shadow-lg">
                    <p class="text-[10px] font-black text-slate-400 uppercase tracking-widest mb-4">Pending Transfer</p>
                    <h3 class="text-2xl font-black text-rose-600">{{ $financeStats['pending_transfers'] }} <span class="text-xs text-slate-400">Pegawai</span></h3>
                    <div class="mt-4 w-full bg-slate-100 h-1.5 rounded-full overflow-hidden">
                        @php
                            $total = $financeStats['pending_transfers'] + $financeStats['total_transferred'];
                            $percent = $total > 0 ? ($financeStats['total_transferred'] / $total) * 100 : 0;
                        @endphp
                        <div class="bg-rose-500 h-full transition-all duration-1000" style="width: {{ 100 - $percent }}%"></div>
                    </div>
                </div>

                <!-- Periode Aktif -->
                <div class="bg-white rounded-[2rem] p-6 border border-slate-100 shadow-lg">
                    <p class="text-[10px] font-black text-slate-400 uppercase tracking-widest mb-4">Periode Aktif</p>
                    <h3 class="text-2xl font-black text-indigo-600">{{ $financeStats['periode_aktif'] }}</h3>
                    <p class="text-[10px] font-bold text-slate-400 mt-2 italic">Status: OPEN</p>
                </div>

                <!-- Total Users -->
                <div class="bg-white rounded-[2rem] p-6 border border-slate-100 shadow-lg">
                    <p class="text-[10px] font-black text-slate-400 uppercase tracking-widest mb-4">User Terdaftar</p>
                    <h3 class="text-2xl font-black text-slate-800">{{ $totalUser }}</h3>
                    <p class="text-[10px] font-bold text-slate-400 mt-2 italic">Sistem Keuangan UP</p>
                </div>
            </div>

            <!-- Finance Notice -->
            <div class="bg-emerald-900 rounded-[3rem] p-10 text-white flex flex-col md:flex-row items-center gap-8">
                <div class="w-24 h-24 bg-white/10 rounded-full flex items-center justify-center flex-shrink-0">
                    <svg class="w-12 h-12" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"></path></svg>
                </div>
                <div>
                    <h4 class="text-2xl font-black mb-2">Keamanan Finansial</h4>
                    <p class="text-emerald-100 font-medium opacity-80 leading-relaxed">Seluruh proses kalkulasi pajak dan BPJS telah mengikuti regulasi terbaru. Pastikan untuk memeriksa detil gaji sebelum melakukan penguncian (Lock) periode payroll.</p>
                </div>
            </div>
        </div>
    @endrole

    <!-- ROLE: DOSEN & PEGAWAI -->
    @role('dosen|pegawai')
        <div class="space-y-8">
            <!-- Stats Grid -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
                <!-- Kehadiran -->
                <div class="bg-white rounded-3xl p-6 border border-slate-100 shadow-lg group hover:bg-indigo-600 transition-all duration-500">
                    <div class="flex items-center justify-between mb-4">
                        <div class="w-10 h-10 rounded-xl bg-indigo-50 text-indigo-600 flex items-center justify-center group-hover:bg-white/20 group-hover:text-white">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                        </div>
                        <span class="text-[10px] font-black text-indigo-600 group-hover:text-indigo-200 uppercase tracking-widest">Bulan Ini</span>
                    </div>
                    <h3 class="text-slate-500 group-hover:text-indigo-100 font-bold text-sm">Total Kehadiran</h3>
                    <p class="text-3xl font-black text-slate-800 group-hover:text-white mt-1">{{ $personalStats['hadir'] }} <span class="text-xs font-bold text-slate-400 group-hover:text-indigo-200 uppercase">Hari</span></p>
                </div>

                <!-- Terlambat -->
                <div class="bg-white rounded-3xl p-6 border border-slate-100 shadow-lg group hover:bg-amber-500 transition-all duration-500">
                    <div class="flex items-center justify-between mb-4">
                        <div class="w-10 h-10 rounded-xl bg-amber-50 text-amber-600 flex items-center justify-center group-hover:bg-white/20 group-hover:text-white">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                        </div>
                        <span class="text-[10px] font-black text-amber-600 group-hover:text-amber-100 uppercase tracking-widest">Pinalti</span>
                    </div>
                    <h3 class="text-slate-500 group-hover:text-amber-50 font-bold text-sm">Terlambat Masuk</h3>
                    <p class="text-3xl font-black text-slate-800 group-hover:text-white mt-1">{{ $personalStats['terlambat'] }} <span class="text-xs font-bold text-slate-400 group-hover:text-amber-100 uppercase">Kali</span></p>
                </div>

                <!-- Gaji -->
                <div class="bg-white rounded-3xl p-6 border border-slate-100 shadow-lg group hover:bg-rose-500 transition-all duration-500">
                    <div class="flex items-center justify-between mb-4">
                        <div class="w-10 h-10 rounded-xl bg-rose-50 text-rose-600 flex items-center justify-center group-hover:bg-white/20 group-hover:text-white">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                        </div>
                        <span class="text-[10px] font-black text-rose-600 group-hover:text-rose-100 uppercase tracking-widest">Terakhir</span>
                    </div>
                    <h3 class="text-slate-500 group-hover:text-rose-50 font-bold text-sm">Gaji Bersih</h3>
                    <p class="text-xl font-black text-slate-800 group-hover:text-white mt-1">Rp {{ number_format($personalStats['gaji_terakhir'], 0, ',', '.') }}</p>
                </div>

                <!-- Cuti -->
                <div class="bg-white rounded-3xl p-6 border border-slate-100 shadow-lg group hover:bg-slate-800 transition-all duration-500">
                    <div class="flex items-center justify-between mb-4">
                        <div class="w-10 h-10 rounded-xl bg-slate-50 text-slate-600 flex items-center justify-center group-hover:bg-white/20 group-hover:text-white">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                        </div>
                        <span class="text-[10px] font-black text-slate-600 group-hover:text-slate-300 uppercase tracking-widest">Tersedia</span>
                    </div>
                    <h3 class="text-slate-500 group-hover:text-slate-300 font-bold text-sm">Sisa Cuti</h3>
                    <p class="text-3xl font-black text-slate-800 group-hover:text-white mt-1">{{ $personalStats['sisa_cuti'] }} <span class="text-xs font-bold text-slate-400 group-hover:text-slate-300 uppercase">Hari</span></p>
                </div>
            </div>

            <!-- Welcome Banner -->
            <div class="bg-gradient-to-br from-indigo-700 via-indigo-600 to-indigo-800 rounded-[3rem] p-10 text-white relative overflow-hidden shadow-2xl shadow-indigo-200">
                <div class="absolute top-0 right-0 w-64 h-64 bg-white/5 rounded-full -mr-32 -mt-32 blur-3xl"></div>
                <div class="relative z-10">
                    <h4 class="text-3xl font-black mb-4">Halo, {{ auth()->user()->name }}!</h4>
                    <p class="text-indigo-100 font-medium max-w-2xl text-lg leading-relaxed">
                        @role('dosen')
                            Akses modul akademik, pantau perkembangan riset, dan kelola kehadiran mengajar Anda secara mandiri di sini.
                        @else
                            Pantau absensi harian, ajukan cuti, dan download slip gaji digital Anda dengan mudah melalui portal SDM ini.
                        @endrole
                    </p>
                    <div class="mt-10 flex gap-4">
                        <a href="{{ route('presensi') }}" class="px-8 py-3 bg-white text-indigo-700 rounded-2xl font-black text-sm hover:scale-105 transition-transform shadow-lg">PRESENSI SEKARANG</a>
                        <a href="{{ route('profil') }}" class="px-8 py-3 bg-white/10 text-white border border-white/20 rounded-2xl font-black text-sm hover:bg-white/20 transition-all">LIHAT PROFIL</a>
                    </div>
                </div>
            </div>
        </div>
    @endrole

    <!-- ROLE: MAHASISWA -->
    @role('mahasiswa')
        <div class="space-y-8">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <!-- Kehadiran -->
                <div class="bg-white rounded-[2rem] p-8 border border-slate-100 shadow-xl text-center">
                    <div class="w-16 h-16 rounded-full bg-emerald-50 text-emerald-600 flex items-center justify-center mx-auto mb-6">
                        <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                    </div>
                    <p class="text-[11px] font-black text-slate-400 uppercase tracking-[0.2em] mb-2">Total Kehadiran</p>
                    <h3 class="text-4xl font-black text-slate-800">{{ $mahasiswaStats['kehadiran_total'] }}</h3>
                    <p class="text-slate-500 font-bold mt-1 text-sm italic">Status: Aktif</p>
                </div>

                <!-- Akademik Placeholder -->
                <div class="bg-white rounded-[2rem] p-8 border border-slate-100 shadow-xl text-center">
                    <div class="w-16 h-16 rounded-full bg-blue-50 text-blue-600 flex items-center justify-center mx-auto mb-6">
                        <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path></svg>
                    </div>
                    <p class="text-[11px] font-black text-slate-400 uppercase tracking-[0.2em] mb-2">IPK Terakhir</p>
                    <h3 class="text-4xl font-black text-slate-800">{{ number_format($mahasiswaStats['ipk_terakhir'], 2) }}</h3>
                    <p class="text-slate-500 font-bold mt-1 text-sm italic">Lacak Akademik</p>
                </div>

                <!-- Assignment Placeholder -->
                <div class="bg-white rounded-[2rem] p-8 border border-slate-100 shadow-xl text-center">
                    <div class="w-16 h-16 rounded-full bg-amber-50 text-amber-600 flex items-center justify-center mx-auto mb-6">
                        <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path></svg>
                    </div>
                    <p class="text-[11px] font-black text-slate-400 uppercase tracking-[0.2em] mb-2">Tugas Pending</p>
                    <h3 class="text-4xl font-black text-slate-800">{{ $mahasiswaStats['tugas_pending'] }}</h3>
                    <p class="text-slate-500 font-bold mt-1 text-sm italic">Segera Selesaikan!</p>
                </div>
            </div>
        </div>
    @endrole

    <!-- Fallback for No Role -->
    @if (auth()->user()->roles->isEmpty())
        <div class="bg-white rounded-[3rem] p-12 text-center border-2 border-dashed border-slate-200">
            <div class="w-20 h-20 bg-rose-50 text-rose-500 flex items-center justify-center rounded-full mx-auto mb-6">
                <svg class="w-10 h-10" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path></svg>
            </div>
            <h3 class="text-2xl font-black text-slate-800 mb-2">Akun Belum Dikonfigurasi</h3>
            <p class="text-slate-500 font-medium max-w-sm mx-auto">Sistem tidak mendeteksi Role pada akun Anda. Mohon hubungi Administrator HR untuk penugasan Role agar fitur dapat terbuka.</p>
        </div>
    @endif
</div>
