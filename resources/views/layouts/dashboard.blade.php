<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    @PwaHead
    <title>{{ $title ?? 'Dashboard - SDM UP' }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body
    class="bg-slate-50 text-slate-900 font-sans antialiased min-h-screen selection:bg-indigo-500 selection:text-white flex overflow-hidden"
    x-data="{ sidebarOpen: false }">

    <!-- Mobile Sidebar Overlay -->
    <div x-show="sidebarOpen" class="fixed inset-0 z-20 bg-slate-900/50 backdrop-blur-sm md:hidden"
        x-transition:enter="transition-opacity ease-linear duration-300" x-transition:enter-start="opacity-0"   
        x-transition:enter-end="opacity-100" x-transition:leave="transition-opacity ease-linear duration-300"   
        x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0" @click="sidebarOpen = false"></div>

    <!-- Sidebar -->
    <aside :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full'"
        class="fixed md:static inset-y-0 left-0 w-72 bg-white border-r border-slate-200 flex flex-col z-30 h-screen transition-transform duration-300 shadow-xl shadow-slate-200/50 md:translate-x-0">
        <div class="h-20 flex items-center border-b border-slate-100 px-6 justify-between md:justify-start">    
            <a href="/dashboard" class="flex items-center gap-3">
                <img src="{{ asset('images/logo_transparent.png') }}" alt="Logo UP"
                    class="w-10 h-10 object-contain drop-shadow-sm">
                <span class="font-extrabold text-xl tracking-tight text-slate-800">SDM UP</span>
            </a>
            <!-- Mobile Sidebar Close Button -->
            <button @click="sidebarOpen = false"
                class="md:hidden text-slate-500 hover:text-slate-800 focus:outline-none">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12">
                    </path>
                </svg>
            </button>
        </div>

        <div class="flex-1 overflow-y-auto py-6 px-4 space-y-1 custom-scrollbar" 
             x-data="sidebarAccordion({{ auth()->user()->needsProfileCompletionCheck() ? 'true' : 'false' }})" 
             x-init="init()" 
             @scroll="saveScrollPosition($event.target.scrollTop)"
             x-ref="sidebarScroll">
            <!-- Umum -->
            <div class="text-[10px] font-black text-slate-400 uppercase tracking-[0.2em] mb-3 mt-2 px-4">Menu Utama</div>

            <a href="/dashboard"
                class="flex items-center px-4 py-3 {{ request()->routeIs('dashboard') ? 'bg-indigo-50 text-indigo-700 shadow-sm shadow-indigo-100' : 'text-slate-600 hover:bg-slate-50 hover:text-indigo-600' }} rounded-xl font-bold transition-all group">
                <svg class="w-5 h-5 mr-3 {{ request()->routeIs('dashboard') ? 'text-indigo-600' : 'text-slate-400 group-hover:text-indigo-600' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6">
                    </path>
                </svg>
                Dashboard
            </a>

            {{-- Hapus check if untuk menampilkan sidebar --}}
            {{-- @if(!auth()->user()->needsProfileCompletionCheck()) --}}
            
            <div class="space-y-1">
            <!-- Kepegawaian Section -->
            @hasanyrole('admin|pimpinan_hr')
                <button @click="isLocked ? checkLock($event) : toggleSection('kepegawaian')" 
                        class="w-full flex items-center justify-between px-4 py-2 mt-8 mb-3 text-[10px] font-black text-slate-600 hover:text-indigo-600 uppercase tracking-[0.2em] transition-colors rounded-lg hover:bg-slate-50">
                    <span>Kepegawaian</span>
                    <svg class="w-4 h-4 transition-transform duration-200" 
                         :class="sections.kepegawaian ? 'rotate-180' : ''"
                         fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                    </svg>
                </button>

                <div x-show="sections.kepegawaian" 
                     x-transition:enter="transition ease-out duration-200"
                     x-transition:enter-start="opacity-0 -translate-y-2"
                     x-transition:enter-end="opacity-100 translate-y-0"
                     x-transition:leave="transition ease-in duration-150"
                     x-transition:leave-start="opacity-100 translate-y-0"
                     x-transition:leave-end="opacity-0 -translate-y-2"
                     class="space-y-1">

                <a href="{{ route('admin.pegawai') }}" @click="isLocked ? checkLock($event) : ''"
                    class="flex items-center px-4 py-3 {{ request()->routeIs('admin.pegawai*') ? 'bg-indigo-50 text-indigo-600 shadow-sm shadow-indigo-100' : 'text-slate-600 hover:bg-slate-50 hover:text-indigo-600' }} rounded-xl font-bold transition-all group">
                    <svg class="w-5 h-5 mr-3 {{ request()->routeIs('admin.pegawai*') ? 'text-indigo-500' : 'text-slate-400 group-hover:text-indigo-500' }}" fill="none"
                        stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z">
                        </path>
                    </svg>
                    Data Pegawai
                </a>

                <a href="{{ route('admin.presensi.monitoring') }}" @click="isLocked ? checkLock($event) : ''"
                    class="flex items-center px-4 py-3 {{ request()->routeIs('admin.presensi.monitoring*') ? 'bg-indigo-50 text-indigo-600 shadow-sm shadow-indigo-100' : 'text-slate-600 hover:bg-slate-50 hover:text-indigo-600' }} rounded-xl font-bold transition-all group">
                    <svg class="w-5 h-5 mr-3 {{ request()->routeIs('admin.presensi.monitoring*') ? 'text-indigo-500' : 'text-slate-400 group-hover:text-indigo-500' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002 2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path>
                    </svg>
                    Monitoring Presensi
                </a>

                <a href="{{ route('admin.presensi.approval') }}" @click="isLocked ? checkLock($event) : ''"
                    class="flex items-center px-4 py-3 {{ request()->routeIs('admin.presensi.approval*') ? 'bg-indigo-50 text-indigo-600 shadow-sm shadow-indigo-100' : 'text-slate-600 hover:bg-slate-50 hover:text-indigo-600' }} rounded-xl font-bold transition-all group">
                    <svg class="w-5 h-5 mr-3 {{ request()->routeIs('admin.presensi.approval*') ? 'text-indigo-500' : 'text-slate-400 group-hover:text-indigo-500' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                    Approval Izin/Cuti
                </a>

                @php($pendingFaceRequests = \App\Models\FaceEnrollmentRequest::where('status', 'pending')->count())
                <a href="{{ route('admin.presensi.face-approval') }}" @click="isLocked ? checkLock($event) : ''"
                    class="flex items-center px-4 py-3 {{ request()->routeIs('admin.presensi.face-approval*') ? 'bg-indigo-50 text-indigo-600 shadow-sm shadow-indigo-100' : 'text-slate-600 hover:bg-slate-50 hover:text-indigo-600' }} rounded-xl font-bold transition-all group">
                    <svg class="w-5 h-5 mr-3 {{ request()->routeIs('admin.presensi.face-approval*') ? 'text-indigo-500' : 'text-slate-400 group-hover:text-indigo-500' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                    </svg>
                    <span class="flex-1">Approval Wajah</span>
                    @if($pendingFaceRequests > 0)
                        <span class="ml-2 bg-amber-400 text-amber-900 text-xs font-black rounded-full px-2 py-0.5">{{ $pendingFaceRequests }}</span>
                    @endif
                </a>

                <a href="{{ route('admin.presensi.rekap-unit') }}" @click="isLocked ? checkLock($event) : ''"
                    class="flex items-center px-4 py-3 {{ request()->routeIs('admin.presensi.rekap-unit*') ? 'bg-indigo-50 text-indigo-600 shadow-sm shadow-indigo-100' : 'text-slate-600 hover:bg-slate-50 hover:text-indigo-600' }} rounded-xl font-bold transition-all group">
                    <svg class="w-5 h-5 mr-3 {{ request()->routeIs('admin.presensi.rekap-unit*') ? 'text-indigo-500' : 'text-slate-400 group-hover:text-indigo-500' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                    </svg>
                    Rekap Per Unit
                </a>

                <a href="{{ route('admin.presensi.laporan-keterlambatan') }}" @click="isLocked ? checkLock($event) : ''"
                    class="flex items-center px-4 py-3 {{ request()->routeIs('admin.presensi.laporan-keterlambatan*') ? 'bg-indigo-50 text-indigo-600 shadow-sm shadow-indigo-100' : 'text-slate-600 hover:bg-slate-50 hover:text-indigo-600' }} rounded-xl font-bold transition-all group">
                    <svg class="w-5 h-5 mr-3 {{ request()->routeIs('admin.presensi.laporan-keterlambatan*') ? 'text-indigo-500' : 'text-slate-400 group-hover:text-indigo-500' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                    Laporan Keterlambatan
                </a>

                @role('admin')
                <a href="{{ route('admin.presensi.jadwal') }}" @click="isLocked ? checkLock($event) : ''"
                    class="flex items-center px-4 py-3 {{ request()->routeIs('admin.presensi.jadwal') ? 'bg-indigo-50 text-indigo-600 shadow-sm shadow-indigo-100' : 'text-slate-600 hover:bg-slate-50 hover:text-indigo-600' }} rounded-xl font-bold transition-all group">
                    <svg class="w-5 h-5 mr-3 {{ request()->routeIs('admin.presensi.jadwal') ? 'text-indigo-500' : 'text-slate-400 group-hover:text-indigo-500' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                    Master Jadwal Kerja
                </a>

                <a href="{{ route('admin.presensi.jadwal.pegawai') }}" @click="isLocked ? checkLock($event) : ''"
                    class="flex items-center px-4 py-3 {{ request()->routeIs('admin.presensi.jadwal.pegawai*') ? 'bg-indigo-50 text-indigo-600 shadow-sm shadow-indigo-100' : 'text-slate-600 hover:bg-slate-50 hover:text-indigo-600' }} rounded-xl font-bold transition-all group">
                    <svg class="w-5 h-5 mr-3 {{ request()->routeIs('admin.presensi.jadwal.pegawai*') ? 'text-indigo-500' : 'text-slate-400 group-hover:text-indigo-500' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path>
                    </svg>
                    Penugasan Shift
                </a>
                @endrole

                <a href="{{ route('coming-soon') }}"
                    class="flex items-center px-4 py-3 {{ request()->routeIs('laporan*') ? 'bg-indigo-50 text-indigo-600 shadow-sm shadow-indigo-100' : 'text-slate-600 hover:bg-slate-50 hover:text-indigo-600' }} rounded-xl font-bold transition-all group">
                    <svg class="w-5 h-5 mr-3 text-slate-400 group-hover:text-indigo-500" fill="none"
                        stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z">
                        </path>
                    </svg>
                    Laporan Kinerja
                </a>
                </div>

                <!-- Master Akademik Section -->
                @role('admin')
                <button @click="isLocked ? checkLock($event) : toggleSection('masterAkademik')" 
                        class="w-full flex items-center justify-between px-4 py-2 mt-8 mb-3 text-[10px] font-black text-slate-600 hover:text-indigo-600 uppercase tracking-[0.2em] transition-colors rounded-lg hover:bg-slate-50">
                    <span>Master Akademik</span>
                    <svg class="w-4 h-4 transition-transform duration-200" 
                         :class="sections.masterAkademik ? 'rotate-180' : ''"
                         fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                    </svg>
                </button>

                <div x-show="sections.masterAkademik" 
                     x-transition:enter="transition ease-out duration-200"
                     x-transition:enter-start="opacity-0 -translate-y-2"
                     x-transition:enter-end="opacity-100 translate-y-0"
                     x-transition:leave="transition ease-in duration-150"
                     x-transition:leave-start="opacity-100 translate-y-0"
                     x-transition:leave-end="opacity-0 -translate-y-2"
                     class="space-y-1">

                <a href="{{ route('admin.master.fakultas') }}"
                    class="flex items-center px-4 py-3 {{ request()->routeIs('admin.master.fakultas*') ? 'bg-indigo-50 text-indigo-600 shadow-sm shadow-indigo-100' : 'text-slate-600 hover:bg-slate-50 hover:text-indigo-600' }} rounded-xl font-bold transition-all group">
                    <svg class="w-5 h-5 mr-3 {{ request()->routeIs('admin.master.fakultas*') ? 'text-indigo-500' : 'text-slate-400 group-hover:text-indigo-500' }}" fill="none"
                        stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4">
                        </path>
                    </svg>
                    Master Fakultas
                </a>

                <a href="{{ route('admin.master.prodi') }}"
                    class="flex items-center px-4 py-3 {{ request()->routeIs('admin.master.prodi*') ? 'bg-indigo-50 text-indigo-600 shadow-sm shadow-indigo-100' : 'text-slate-600 hover:bg-slate-50 hover:text-indigo-600' }} rounded-xl font-bold transition-all group">
                    <svg class="w-5 h-5 mr-3 {{ request()->routeIs('admin.master.prodi*') ? 'text-indigo-500' : 'text-slate-400 group-hover:text-indigo-500' }}" fill="none"
                        stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253">
                        </path>
                    </svg>
                    Master Prodi
                </a>

                <a href="{{ route('admin.master.jabatan') }}"
                    class="flex items-center px-4 py-3 {{ request()->routeIs('admin.master.jabatan*') ? 'bg-indigo-50 text-indigo-600 shadow-sm shadow-indigo-100' : 'text-slate-600 hover:bg-slate-50 hover:text-indigo-600' }} rounded-xl font-bold transition-all group">
                    <svg class="w-5 h-5 mr-3 {{ request()->routeIs('admin.master.jabatan*') ? 'text-indigo-500' : 'text-slate-400 group-hover:text-indigo-500' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">       
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2-2v10a2 2 0 002 2z"></path>
                    </svg>
                    Master Jabatan
                </a>

                <a href="{{ route('admin.master.golongan') }}"
                    class="flex items-center px-4 py-3 {{ request()->routeIs('admin.master.golongan*') ? 'bg-indigo-50 text-indigo-600 shadow-sm shadow-indigo-100' : 'text-slate-600 hover:bg-slate-50 hover:text-indigo-600' }} rounded-xl font-bold transition-all group">
                    <svg class="w-5 h-5 mr-3 {{ request()->routeIs('admin.master.golongan*') ? 'text-indigo-500' : 'text-slate-400 group-hover:text-indigo-500' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">      
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 2v20M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"></path>
                    </svg>
                    Master Golongan
                </a>

                <a href="{{ route('admin.master.unit-kerja') }}"
                    class="flex items-center px-4 py-3 {{ request()->routeIs('admin.master.unit-kerja*') ? 'bg-indigo-50 text-indigo-600 shadow-sm shadow-indigo-100' : 'text-slate-600 hover:bg-slate-50 hover:text-indigo-600' }} rounded-xl font-bold transition-all group">
                    <svg class="w-5 h-5 mr-3 {{ request()->routeIs('admin.master.unit-kerja*') ? 'text-indigo-500' : 'text-slate-400 group-hover:text-indigo-500' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path>
                    </svg>
                    Unit Kerja
                </a>

                <a href="{{ route('admin.master.status-kepegawaian') }}"
                    class="flex items-center px-4 py-3 {{ request()->routeIs('admin.master.status-kepegawaian*') ? 'bg-indigo-50 text-indigo-600 shadow-sm shadow-indigo-100' : 'text-slate-600 hover:bg-slate-50 hover:text-indigo-600' }} rounded-xl font-bold transition-all group">
                    <svg class="w-5 h-5 mr-3 {{ request()->routeIs('admin.master.status-kepegawaian*') ? 'text-indigo-500' : 'text-slate-400 group-hover:text-indigo-500' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path>
                    </svg>
                    Status Kepegawaian
                </a>

                <a href="{{ route('admin.master.sync') }}"
                    class="flex items-center px-4 py-3 {{ request()->routeIs('admin.master.sync*') ? 'bg-indigo-50 text-indigo-600 shadow-sm shadow-indigo-100' : 'text-slate-600 hover:bg-slate-50 hover:text-indigo-600' }} rounded-xl font-bold transition-all group border-2 border-dashed border-indigo-100 mt-2">
                    <svg class="w-5 h-5 mr-3 {{ request()->routeIs('admin.master.sync*') ? 'text-indigo-500' : 'text-slate-400 group-hover:text-indigo-500' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">      
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"></path>
                    </svg>
                    Otomatisasi Data
                </a>
                </div>
                @endrole

                <!-- Payroll Section -->
                @hasanyrole('admin|keuangan')
                <button @click="isLocked ? checkLock($event) : toggleSection('payroll')" 
                        class="w-full flex items-center justify-between px-4 py-2 mt-8 mb-3 text-[10px] font-black text-slate-600 hover:text-indigo-600 uppercase tracking-[0.2em] transition-colors rounded-lg hover:bg-slate-50">
                    <span>Manajemen Gaji</span>
                    <svg class="w-4 h-4 transition-transform duration-200" 
                         :class="sections.payroll ? 'rotate-180' : ''"
                         fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                    </svg>
                </button>

                <div x-show="sections.payroll" 
                     x-transition:enter="transition ease-out duration-200"
                     x-transition:enter-start="opacity-0 -translate-y-2"
                     x-transition:enter-end="opacity-100 translate-y-0"
                     x-transition:leave="transition ease-in duration-150"
                     x-transition:leave-start="opacity-100 translate-y-0"
                     x-transition:leave-end="opacity-0 -translate-y-2"
                     class="space-y-1">

                    <a href="{{ route('admin.payroll.komponen') }}"
                        class="flex items-center px-4 py-3 {{ request()->routeIs('admin.payroll.komponen*') ? 'bg-indigo-50 text-indigo-600 shadow-sm shadow-indigo-100' : 'text-slate-600 hover:bg-slate-50 hover:text-indigo-600' }} rounded-xl font-bold transition-all group">
                        <svg class="w-5 h-5 mr-3 {{ request()->routeIs('admin.payroll.komponen*') ? 'text-indigo-500' : 'text-slate-400 group-hover:text-indigo-500' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"></path>
                        </svg>
                        Komponen Gaji
                    </a>

                    <a href="{{ route('admin.payroll.konfigurasi') }}"
                        class="flex items-center px-4 py-3 {{ request()->routeIs('admin.payroll.konfigurasi*') ? 'bg-indigo-50 text-indigo-600 shadow-sm shadow-indigo-100' : 'text-slate-600 hover:bg-slate-50 hover:text-indigo-600' }} rounded-xl font-bold transition-all group">
                        <svg class="w-5 h-5 mr-3 {{ request()->routeIs('admin.payroll.konfigurasi*') ? 'text-indigo-500' : 'text-slate-400 group-hover:text-indigo-500' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37a1.724 1.724 0 002.572-1.065z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                        </svg>
                        Konfigurasi Gaji
                    </a>

                    <a href="{{ route('admin.payroll.proses') }}"
                        class="flex items-center px-4 py-3 {{ request()->routeIs('admin.payroll.proses*') ? 'bg-indigo-50 text-indigo-600 shadow-sm shadow-indigo-100' : 'text-slate-600 hover:bg-slate-50 hover:text-indigo-600' }} rounded-xl font-bold transition-all group">
                        <svg class="w-5 h-5 mr-3 {{ request()->routeIs('admin.payroll.proses*') ? 'text-indigo-500' : 'text-slate-400 group-hover:text-indigo-500' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                        Proses Payroll
                    </a>
                </div>
                @endhasanyrole

                <!-- Sistem Section -->
                @role('admin')
                <button @click="isLocked ? checkLock($event) : toggleSection('pengaturanSistem')" 
                        class="w-full flex items-center justify-between px-4 py-2 mt-8 mb-3 text-[10px] font-black text-slate-600 hover:text-indigo-600 uppercase tracking-[0.2em] transition-colors rounded-lg hover:bg-slate-50">
                    <span>Pengaturan Sistem</span>
                    <svg class="w-4 h-4 transition-transform duration-200" 
                         :class="sections.pengaturanSistem ? 'rotate-180' : ''"
                         fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                    </svg>
                </button>

                <div x-show="sections.pengaturanSistem" 
                     x-transition:enter="transition ease-out duration-200"
                     x-transition:enter-start="opacity-0 -translate-y-2"
                     x-transition:enter-end="opacity-100 translate-y-0"
                     x-transition:leave="transition ease-in duration-150"
                     x-transition:leave-start="opacity-100 translate-y-0"
                     x-transition:leave-end="opacity-0 -translate-y-2"
                     class="space-y-1">

                <a href="{{ route('admin.pengaturan.role') }}"
                    class="flex items-center px-4 py-3 {{ request()->routeIs('admin.pengaturan.role*') ? 'bg-indigo-50 text-indigo-600 shadow-sm shadow-indigo-100' : 'text-slate-600 hover:bg-slate-50 hover:text-indigo-600' }} rounded-xl font-bold transition-all group">
                    <svg class="w-5 h-5 mr-3 {{ request()->routeIs('admin.pengaturan.role*') ? 'text-indigo-500' : 'text-slate-400 group-hover:text-indigo-500' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">      
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path>
                    </svg>
                    Manajemen Role
                </a>

                <a href="{{ route('admin.pengaturan.hak-akses') }}"
                    class="flex items-center px-4 py-3 {{ request()->routeIs('admin.pengaturan.hak-akses*') ? 'bg-indigo-50 text-indigo-600 shadow-sm shadow-indigo-100' : 'text-slate-600 hover:bg-slate-50 hover:text-indigo-600' }} rounded-xl font-bold transition-all group">
                    <svg class="w-5 h-5 mr-3 {{ request()->routeIs('admin.pengaturan.hak-akses*') ? 'text-indigo-500' : 'text-slate-400 group-hover:text-indigo-500' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24"> 
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 7a2 2 0 012 2m4 0a6 6 0 01-7.743 5.743L11 17H9v2H7v2H4a1 1 0 01-1-1v-2.586a1 1 0 01.293-.707l5.964-5.964A6 6 0 1121 9z"></path>
                    </svg>
                    Akses Pengguna
                </a>

                <a href="{{ route('admin.pengaturan.presensi') }}"
                    class="flex items-center px-4 py-3 {{ request()->routeIs('admin.pengaturan.presensi*') ? 'bg-indigo-50 text-indigo-600 shadow-sm shadow-indigo-100' : 'text-slate-600 hover:bg-slate-50 hover:text-indigo-600' }} rounded-xl font-bold transition-all group">
                    <svg class="w-5 h-5 mr-3 {{ request()->routeIs('admin.pengaturan.presensi*') ? 'text-indigo-500' : 'text-slate-400 group-hover:text-indigo-500' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24"> 
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                    </svg>
                    Pengaturan Presensi
                </a>

                <a href="{{ route('admin.pengaturan.maintenance') }}"
                    class="flex items-center px-4 py-3 {{ request()->routeIs('admin.pengaturan.maintenance*') ? 'bg-indigo-50 text-indigo-600 shadow-sm shadow-indigo-100' : 'text-slate-600 hover:bg-slate-50 hover:text-indigo-600' }} rounded-xl font-bold transition-all group">
                    <svg class="w-5 h-5 mr-3 {{ request()->routeIs('admin.pengaturan.maintenance*') ? 'text-indigo-500' : 'text-slate-400 group-hover:text-indigo-500' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.29 3.86L1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0z"></path>
                        <line x1="12" y1="9" x2="12" y2="13"></line>
                        <line x1="12" y1="17" x2="12.01" y2="17"></line>
                    </svg>
                    Mode Pemeliharaan
                </a>

                <a href="{{ route('admin.pengaturan.backup') }}"
                    class="flex items-center px-4 py-3 {{ request()->routeIs('admin.pengaturan.backup*') ? 'bg-indigo-50 text-indigo-600 shadow-sm shadow-indigo-100' : 'text-slate-600 hover:bg-slate-50 hover:text-indigo-600' }} rounded-xl font-bold transition-all group">
                    <svg class="w-5 h-5 mr-3 {{ request()->routeIs('admin.pengaturan.backup*') ? 'text-indigo-500' : 'text-slate-400 group-hover:text-indigo-500' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M9 19l3 3m0 0l3-3m-3 3v-6"></path>
                    </svg>
                    Backup & Restore
                </a>

                <a href="{{ route('admin.logs') }}"
                    class="flex items-center px-4 py-3 {{ request()->routeIs('admin.logs') ? 'bg-indigo-50 text-indigo-600 shadow-sm shadow-indigo-100' : 'text-slate-600 hover:bg-slate-50 hover:text-indigo-600' }} rounded-xl font-bold transition-all group">
                    <svg class="w-5 h-5 mr-3 {{ request()->routeIs('admin.logs') ? 'text-indigo-500' : 'text-slate-400 group-hover:text-indigo-500' }}" fill="none"
                        stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01">
                        </path>
                    </svg>
                    Log Aktivitas
                </a>

                <a href="{{ route('admin.security') }}"
                    class="flex items-center px-4 py-3 {{ request()->routeIs('admin.security') ? 'bg-indigo-50 text-indigo-700 shadow-sm shadow-indigo-100' : 'text-slate-600 hover:bg-slate-50 hover:text-indigo-600' }} rounded-xl font-bold transition-all group">
                    <svg class="w-5 h-5 mr-3 {{ request()->routeIs('admin.security') ? 'text-indigo-600' : 'text-slate-400 group-hover:text-indigo-600' }}" fill="none"
                        stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z">
                        </path>
                    </svg>
                    Security Dashboard
                </a>
                </div>
                @endrole

                <!-- Pengembangan & Kinerja -->
                @hasanyrole('admin|pimpinan_hr|dosen|pegawai')
                <button @click="toggleSection('kinerja')" 
                        class="w-full flex items-center justify-between px-4 py-2 mt-8 mb-3 text-[10px] font-black text-slate-600 hover:text-indigo-600 uppercase tracking-[0.2em] transition-colors rounded-lg hover:bg-slate-50">
                    <span>Kinerja & Kompetensi</span>
                    <svg class="w-4 h-4 transition-transform duration-200" :class="sections.kinerja ? 'rotate-180' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                    </svg>
                </button>
                <div x-show="sections.kinerja" class="space-y-1">
                    <a href="{{ route('admin.kinerja.skp') }}" class="flex items-center px-4 py-3 {{ request()->routeIs('admin.kinerja.skp') ? 'bg-indigo-50 text-indigo-700 shadow-sm' : 'text-slate-600 hover:bg-slate-50 hover:text-indigo-600' }} rounded-xl font-bold transition-all group">
                        <svg class="w-5 h-5 mr-3 text-slate-400 group-hover:text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/></svg>
                        Target SKP
                    </a>
                    <a href="{{ route('admin.kinerja.evaluasi') }}" class="flex items-center px-4 py-3 {{ request()->routeIs('admin.kinerja.evaluasi') ? 'bg-indigo-50 text-indigo-700 shadow-sm' : 'text-slate-600 hover:bg-slate-50 hover:text-indigo-600' }} rounded-xl font-bold transition-all group">
                        <svg class="w-5 h-5 mr-3 text-slate-400 group-hover:text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        Evaluasi Kinerja
                    </a>
                    <a href="{{ route('admin.pelatihan.katalog') }}" class="flex items-center px-4 py-3 {{ request()->routeIs('admin.pelatihan.katalog') ? 'bg-indigo-50 text-indigo-700 shadow-sm' : 'text-slate-600 hover:bg-slate-50 hover:text-indigo-600' }} rounded-xl font-bold transition-all group">
                        <svg class="w-5 h-5 mr-3 text-slate-400 group-hover:text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/></svg>
                        Katalog Pelatihan
                    </a>
                </div>
                @endhasanyrole

                <!-- Operasional Lanjutan -->
                @role('admin')
                <button @click="toggleSection('operasional')" 
                        class="w-full flex items-center justify-between px-4 py-2 mt-8 mb-3 text-[10px] font-black text-slate-600 hover:text-indigo-600 uppercase tracking-[0.2em] transition-colors rounded-lg hover:bg-slate-50">
                    <span>Manajemen Operasional</span>
                    <svg class="w-4 h-4 transition-transform duration-200" :class="sections.operasional ? 'rotate-180' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                    </svg>
                </button>
                <div x-show="sections.operasional" class="space-y-1">
                    <a href="{{ route('admin.akademik.beban-mengajar') }}" class="flex items-center px-4 py-3 {{ request()->routeIs('admin.akademik.beban-mengajar') ? 'bg-indigo-50 text-indigo-700 shadow-sm' : 'text-slate-600 hover:bg-slate-50 hover:text-indigo-600' }} rounded-xl font-bold transition-all group">
                        <svg class="w-5 h-5 mr-3 text-slate-400 group-hover:text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 14l9-5-9-5-9 5 9 5z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 14l6.16-3.422a12.083 12.083 0 01.665 6.479A11.952 11.052 0 0012 20.055a11.952 11.952 0 00-6.824-2.998 12.078 12.078 0 01.665-6.479L12 14z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 14l9-5-9-5-9 5 9 5zm0 0l6.16-3.422a12.083 12.083 0 01.665 6.479A11.952 11.952 0 0012 20.055a11.952 11.952 0 00-6.824-2.998 12.078 12.078 0 01.665-6.479L12 14z"/></svg>
                        Beban Mengajar
                    </a>
                    <a href="{{ route('admin.rekrutmen.lowongan') }}" class="flex items-center px-4 py-3 {{ request()->routeIs('admin.rekrutmen.lowongan') ? 'bg-indigo-50 text-indigo-700 shadow-sm' : 'text-slate-600 hover:bg-slate-50 hover:text-indigo-600' }} rounded-xl font-bold transition-all group">
                        <svg class="w-5 h-5 mr-3 text-slate-400 group-hover:text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2-2v10a2 2 0 002 2z"/></svg>
                        Lowongan Kerja
                    </a>
                    <a href="{{ route('admin.laporan.analytics') }}" class="flex items-center px-4 py-3 {{ request()->routeIs('admin.laporan.analytics') ? 'bg-indigo-50 text-indigo-700 shadow-sm' : 'text-slate-600 hover:bg-slate-50 hover:text-indigo-600' }} rounded-xl font-bold transition-all group border-2 border-indigo-100 border-dashed mt-2">
                        <svg class="w-5 h-5 mr-3 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 3.055A9.001 9.001 0 1020.945 13H11V3.055z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20.488 9H15V3.512A9.025 9.001 0 0120.488 9z"/></svg>
                        SDM Analytics (BI)
                    </a>
                </div>
                @endrole
            @endhasanyrole

            <!-- Khusus Dosen/Pegawai -->
            @hasanyrole('dosen|pegawai|admin')
                <button @click="isLocked ? checkLock($event) : toggleSection('layananMandiri')" 
                        class="w-full flex items-center justify-between px-4 py-2 mt-8 mb-3 text-[10px] font-black text-slate-600 hover:text-indigo-600 uppercase tracking-[0.2em] transition-colors rounded-lg hover:bg-slate-50">
                    <span>Layanan Mandiri</span>
                    <svg class="w-4 h-4 transition-transform duration-200" 
                         :class="sections.layananMandiri ? 'rotate-180' : ''"
                         fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                    </svg>
                </button>

                <div x-show="sections.layananMandiri" 
                     x-transition:enter="transition ease-out duration-200"
                     x-transition:enter-start="opacity-0 -translate-y-2"
                     x-transition:enter-end="opacity-100 translate-y-0"
                     x-transition:leave="transition ease-in duration-150"
                     x-transition:leave-start="opacity-100 translate-y-0"
                     x-transition:leave-end="opacity-0 -translate-y-2"
                     class="space-y-1">

                @if(\App\Models\Pengaturan::getValue('presensi_mode', 'manual') === 'face')
                <a href="{{ route('presensi.wajah') }}" @click="isLocked ? checkLock($event) : ''"
                    class="flex items-center px-4 py-3 {{ request()->routeIs('presensi.wajah') ? 'bg-indigo-50 text-indigo-700 shadow-sm shadow-indigo-100' : 'text-slate-600 hover:bg-slate-50 hover:text-indigo-600' }} rounded-xl font-bold transition-all group">
                    <svg class="w-5 h-5 mr-3 {{ request()->routeIs('presensi.wajah') ? 'text-indigo-600' : 'text-slate-400 group-hover:text-indigo-500' }}" fill="none"
                        stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M9 9h.01M15 9h.01M8 13a4 4 0 008 0M3 12a9 9 0 1118 0 9 9 0 01-18 0z"></path>
                    </svg>
                    Presensi Wajah
                    <span class="ml-auto text-[9px] bg-indigo-100 text-indigo-600 px-2 py-0.5 rounded-full font-black">FACE</span>
                </a>
                @else
                <a href="{{ route('presensi') }}" @click="isLocked ? checkLock($event) : ''"
                    class="flex items-center px-4 py-3 {{ request()->routeIs('presensi') ? 'bg-indigo-50 text-indigo-700 shadow-sm shadow-indigo-100' : 'text-slate-600 hover:bg-slate-50 hover:text-indigo-600' }} rounded-xl font-bold transition-all group">
                    <svg class="w-5 h-5 mr-3 {{ request()->routeIs('presensi') ? 'text-indigo-600' : 'text-slate-400 group-hover:text-indigo-500' }}" fill="none"
                        stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M3 9a2 2 0 012-2h.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.07 4h3.86a2 2 0 011.664.89l.812 1.22A2 2 0 0018.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9z"></path>
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 13a3 3 0 11-6 0 3 3 0 016 0z"></path>
                    </svg>
                    Presensi Mandiri
                </a>
                @endif

                <a href="{{ route('presensi.riwayat') }}" @click="isLocked ? checkLock($event) : ''"
                    class="flex items-center px-4 py-3 {{ request()->routeIs('presensi.riwayat*') ? 'bg-indigo-50 text-indigo-600 shadow-sm shadow-indigo-100' : 'text-slate-600 hover:bg-slate-50 hover:text-indigo-600' }} rounded-xl font-bold transition-all group">
                    <svg class="w-5 h-5 mr-3 {{ request()->routeIs('presensi.riwayat*') ? 'text-indigo-600' : 'text-slate-400 group-hover:text-indigo-500' }}" fill="none"
                        stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                    Riwayat Kehadiran
                </a>

                <a href="{{ route('presensi.izin') }}" @click="isLocked ? checkLock($event) : ''"
                    class="flex items-center px-4 py-3 {{ request()->routeIs('presensi.izin*') ? 'bg-indigo-50 text-indigo-600 shadow-sm shadow-indigo-100' : 'text-slate-600 hover:bg-slate-50 hover:text-indigo-600' }} rounded-xl font-bold transition-all group">
                    <svg class="w-5 h-5 mr-3 {{ request()->routeIs('presensi.izin*') ? 'text-indigo-600' : 'text-slate-400 group-hover:text-indigo-500' }}" fill="none"
                        stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                    </svg>
                    Pengajuan Izin
                </a>

                <a href="{{ route('coming-soon') }}" @click="isLocked ? checkLock($event) : ''"
                    class="flex items-center px-4 py-3 text-slate-600 hover:bg-slate-50 hover:text-indigo-600 rounded-xl font-bold transition-all group">
                    <svg class="w-5 h-5 mr-3 text-slate-400 group-hover:text-indigo-500" fill="none"
                        stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z">
                        </path>
                    </svg>
                    Pengajuan Cuti
                </a>

                <a href="{{ route('payroll.slip') }}" @click="isLocked ? checkLock($event) : ''"
                    class="flex items-center px-4 py-3 {{ request()->routeIs('payroll.slip*') ? 'bg-indigo-50 text-indigo-600 shadow-sm shadow-indigo-100' : 'text-slate-600 hover:bg-slate-50 hover:text-indigo-600' }} rounded-xl font-bold transition-all group">
                    <svg class="w-5 h-5 mr-3 {{ request()->routeIs('payroll.slip*') ? 'text-indigo-600' : 'text-slate-400 group-hover:text-indigo-500' }}" fill="none"
                        stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z">
                        </path>
                    </svg>
                    Slip Gaji
                </a>
                </div>
            @endhasanyrole

            @role('dosen')
                <div class="text-[10px] font-black text-slate-400 uppercase tracking-[0.2em] mb-3 mt-8 px-4">Akademik</div>
                <a href="{{ route('coming-soon') }}" @click="isLocked ? checkLock($event) : ''"
                    class="flex items-center px-4 py-3 text-slate-600 hover:bg-slate-50 hover:text-indigo-600 rounded-xl font-bold transition-all group">
                    <svg class="w-5 h-5 mr-3 text-slate-400 group-hover:text-indigo-500" fill="none"
                        stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253">
                        </path>
                    </svg>
                    Jadwal Mengajar
                </a>
            @endrole
            </div>
            {{-- @endif --}}
        </div>
    </aside>

    <!-- Main Content Area -->
    <div class="flex-1 flex flex-col h-screen overflow-hidden bg-slate-50">
        <!-- Top Navbar -->
        <header
            class="h-20 bg-white border-b border-slate-200 flex items-center justify-between px-4 sm:px-8 z-10 sticky top-0 shadow-sm shadow-slate-100">
            <div class="flex items-center gap-4">
                <!-- Hamburger Button (Mobile) -->
                <button @click="sidebarOpen = true"
                    class="md:hidden text-slate-500 hover:text-slate-800 focus:outline-none">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M4 6h16M4 12h16M4 18h16"></path>
                    </svg>
                </button>
                <h1 class="text-xl font-black text-slate-800 hidden sm:block">Welcome,
                    {{ auth()->user()->name ?? 'Pengguna' }}!</h1>
            </div>

            <div class="flex items-center gap-5">
                <!-- Role Badge -->
                <div
                    class="hidden sm:block px-3 py-1 bg-slate-100 text-slate-600 rounded-lg text-xs font-bold uppercase tracking-wider border border-slate-200">
                    @if (auth()->user()->hasRole('admin'))
                        Administrator
                    @elseif(auth()->user()->hasRole('dosen'))
                        Dosen
                    @elseif(auth()->user()->hasRole('pegawai'))
                        Pegawai
                    @else
                        No Role
                    @endif
                </div>

                <!-- Profile Dropdown (Alpine.js) -->
                <div x-data="{ open: false }" class="relative">
                    <button @click="open = !open" @click.away="open = false"
                        class="flex items-center gap-3 focus:outline-none">
                        <div
                            class="w-10 h-10 rounded-full bg-gradient-to-tr from-indigo-500 to-purple-600 shadow-md border-2 border-white flex items-center justify-center text-white font-bold transition-transform hover:scale-105">
                            {{ substr(auth()->user()->name ?? 'U', 0, 1) }}
                        </div>
                        <svg class="w-4 h-4 text-slate-400" fill="none" stroke="currentColor"
                            viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7">
                            </path>
                        </svg>
                    </button>

                    <div x-show="open" x-transition:enter="transition ease-out duration-100"
                        x-transition:enter-start="transform opacity-0 scale-95"
                        x-transition:enter-end="transform opacity-100 scale-100"
                        x-transition:leave="transition ease-in duration-75"
                        x-transition:leave-start="transform opacity-100 scale-100"
                        x-transition:leave-end="transform opacity-0 scale-95"
                        class="absolute right-0 mt-3 w-56 bg-white rounded-2xl shadow-xl shadow-slate-200/50 border border-slate-100 py-2 z-50"
                        style="display: none;">

                        <div class="px-4 py-3 border-b border-slate-100 mb-1">
                            <p class="text-sm font-bold text-slate-800">{{ auth()->user()->name ?? 'User' }}</p>
                            <p class="text-xs font-medium text-slate-500 truncate">
                                {{ auth()->user()->email ?? 'Email' }}</p>
                        </div>

                        <a href="{{ route('profil') }}"
                            class="block px-4 py-2 text-sm text-slate-600 hover:bg-slate-50 hover:text-indigo-600 font-medium transition-colors">
                            Profil Saya
                        </a>
                        <a href="{{ route('coming-soon') }}"
                            class="block px-4 py-2 text-sm text-slate-600 hover:bg-slate-50 hover:text-indigo-600 font-medium transition-colors">
                            Pengaturan
                        </a>

                        <div class="border-t border-slate-100 mt-1 pt-1">
                            <form action="{{ route('logout') }}" method="POST">
                                @csrf
                                <button type="submit"
                                    class="w-full text-left px-4 py-2 text-sm text-red-600 hover:bg-red-50 font-bold transition-colors">
                                    Keluar Sistem
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </header>

        <!-- Main Page Content -->
        <main class="flex-1 overflow-x-hidden overflow-y-auto p-4 sm:p-6 lg:p-8 relative bg-slate-50/50">       
            <!-- Decorative blur bg -->
            <div
                class="absolute top-0 right-0 w-[500px] h-[500px] bg-indigo-200/30 blur-[120px] rounded-full pointer-events-none -z-10">
            </div>
            <div
                class="absolute bottom-0 left-0 w-[500px] h-[500px] bg-purple-200/30 blur-[120px] rounded-full pointer-events-none -z-10">
            </div>

            <div class="w-full">
                {{ $slot }}
            </div>
        </main>
    </div>

    <style>
        .custom-scrollbar::-webkit-scrollbar {
            width: 6px;
        }

        .custom-scrollbar::-webkit-scrollbar-track {
            background: transparent;
        }

        .custom-scrollbar::-webkit-scrollbar-thumb {
            background-color: #e2e8f0;
            border-radius: 10px;
        }

        .custom-scrollbar:hover::-webkit-scrollbar-thumb {
            background-color: #cbd5e1;
        }
    </style>
    @RegisterServiceWorkerScript
    <script>
        window.addEventListener('swal', event => {
            const data = event.detail[0];
            Swal.fire({
                title: data.title,
                text: data.text,
                icon: data.icon,
                confirmButtonColor: '#4f46e5',
            });
        });

        // Alpine.js Component untuk Sidebar Accordion dengan Sticky Scroll
        document.addEventListener('alpine:init', () => {
            Alpine.data('sidebarAccordion', (isLockedStatus = false) => ({
                isLocked: isLockedStatus,
                sections: {
                        kepegawaian: localStorage.getItem('sidebar_section_kepegawaian') === 'true',
                        masterAkademik: localStorage.getItem('sidebar_section_masterAkademik') === 'true',
                        payroll: localStorage.getItem('sidebar_section_payroll') === 'true',
                        pengaturanSistem: localStorage.getItem('sidebar_section_pengaturanSistem') === 'true',
                        layananMandiri: localStorage.getItem('sidebar_section_layananMandiri') === 'true',
                        kinerja: localStorage.getItem('sidebar_section_kinerja') === 'true',
                        operasional: localStorage.getItem('sidebar_section_operasional') === 'true',
                    },
                
                init() {
                    // Load saved accordion states dari localStorage
                    const savedStates = localStorage.getItem('sidebarAccordionStates');
                    if (savedStates) {
                        this.sections = JSON.parse(savedStates);
                    }
                    
                    // Restore scroll position
                    this.$nextTick(() => {
                        const savedScroll = localStorage.getItem('sidebarScrollPosition');
                        if (savedScroll && this.$refs.sidebarScroll) {
                            this.$refs.sidebarScroll.scrollTop = parseInt(savedScroll);
                        }
                    });
                },

                checkLock(event) {
                    if (this.isLocked) {
                        event.preventDefault();
                        event.stopPropagation();
                        
                        Swal.fire({
                            title: 'Profil Belum Lengkap',
                            text: 'Silakan lengkapi profil Anda terlebih dahulu untuk dapat menggunakan seluruh fitur sistem SDM.',
                            icon: 'warning',
                            confirmButtonText: 'Lengkapi Profil Sekarang',
                            confirmButtonColor: '#4f46e5',
                            showCancelButton: true,
                            cancelButtonText: 'Nanti Saja',
                            customClass: {
                                popup: 'rounded-3xl',
                                confirmButton: 'rounded-xl px-6 py-3 font-bold',
                                cancelButton: 'rounded-xl px-6 py-3 font-bold'
                            }
                        }).then((result) => {
                            if (result.isConfirmed) {
                                // Arahkan ke dashboard atau section profil
                                window.location.href = '/dashboard';
                            }
                        });
                        return false;
                    }
                    return true;
                },
                
                toggleSection(section) {
                    if (this.isLocked) {
                        this.checkLock();
                        return;
                    }
                    this.sections[section] = !this.sections[section];
                    localStorage.setItem('sidebarAccordionStates', JSON.stringify(this.sections));
                },
                
                saveScrollPosition(scrollTop) {
                    localStorage.setItem('sidebarScrollPosition', scrollTop);
                }
            }));
        });
    </script>
</body>

</html>
