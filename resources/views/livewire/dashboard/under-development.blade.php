<div class="min-h-[70vh] flex flex-col items-center justify-center text-center p-4 overflow-hidden relative">
    <!-- Decorative background -->
    <div class="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 w-[500px] h-[500px] bg-indigo-50 rounded-full blur-[100px] -z-10"></div>

    <div class="mb-12 relative">
        <!-- Main Animated SVG -->
        <div class="flex items-center justify-center">
            <svg xmlns="http://www.w3.org/2000/svg" class="w-48 h-48 text-indigo-600 animate-spin-slow" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="0.5" stroke-linecap="round" stroke-linejoin="round" style="animation-duration: 10s;">
                <path d="M12.22 2h-.44a2 2 0 0 0-2 2v.18a2 2 0 0 1-1 1.73l-.43.58a2 2 0 0 1-1.73 1H6.44a2 2 0 0 0-2 2v.44a2 2 0 0 0 2 2h.18a2 2 0 0 1 1.73 1l.58.43a2 2 0 0 1 1 1.73v.18a2 2 0 0 0 2 2h.44a2 2 0 0 0 2-2v-.18a2 2 0 0 1 1-1.73l.43-.58a2 2 0 0 1 1.73-1h.18a2 2 0 0 0 2-2v-.44a2 2 0 0 0-2-2h-.18a2 2 0 0 1-1.73-1l-.58-.43a2 2 0 0 1-1-1.73V4a2 2 0 0 0-2-2z"></path>
                <circle cx="12" cy="12" r="3"></circle>
            </svg>
            <svg xmlns="http://www.w3.org/2000/svg" class="w-24 h-24 text-indigo-400 absolute -top-2 -right-2 animate-spin-slow" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1" stroke-linecap="round" stroke-linejoin="round" style="animation-duration: 6s; animation-direction: reverse;">
                <path d="M12.22 2h-.44a2 2 0 0 0-2 2v.18a2 2 0 0 1-1 1.73l-.43.58a2 2 0 0 1-1.73 1H6.44a2 2 0 0 0-2 2v.44a2 2 0 0 0 2 2h.18a2 2 0 0 1 1.73 1l.58.43a2 2 0 0 1 1 1.73v.18a2 2 0 0 0 2 2h.44a2 2 0 0 0 2-2v-.18a2 2 0 0 1 1-1.73l.43-.58a2 2 0 0 1 1.73-1h.18a2 2 0 0 0 2-2v-.44a2 2 0 0 0-2-2h-.18a2 2 0 0 1-1.73-1l-.58-.43a2 2 0 0 1-1-1.73V4a2 2 0 0 0-2-2z"></path>
            </svg>
        </div>
        
        <!-- Construction Icon Overlay -->
        <div class="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 bg-white p-4 rounded-3xl shadow-xl border border-slate-100 animate-bounce">
            <svg xmlns="http://www.w3.org/2000/svg" class="w-12 h-12 text-indigo-600" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <rect x="2" y="14" width="20" height="8" rx="2"></rect>
                <path d="M5 14V4a2 2 0 0 1 2-2h10a2 2 0 0 1 2 2v10"></path>
                <path d="M9 2v12"></path>
                <path d="M15 2v12"></path>
            </svg>
        </div>
    </div>

    <style>
        @keyframes spin-slow {
            from { transform: rotate(0deg); }
            to { transform: rotate(360deg); }
        }
        .animate-spin-slow {
            animation: spin-slow linear infinite;
        }
    </style>

    <h2 class="text-3xl font-black text-slate-800 tracking-tight mb-3">Halaman Sedang Dikembangkan</h2>
    <p class="text-slate-500 font-medium max-w-lg mx-auto leading-relaxed">
        Mohon maaf, fitur ini masih dalam tahap pengerjaan oleh tim developer kami untuk memberikan pengalaman terbaik bagi Anda. Silakan kembali lagi nanti!
    </p>

    <div class="mt-10">
        <a href="{{ route('dashboard') }}" class="px-8 py-3 bg-indigo-600 text-white font-bold rounded-2xl shadow-xl shadow-indigo-200 hover:bg-indigo-700 transition-all flex items-center gap-2 mx-auto">
            <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="19" y1="12" x2="5" y2="12"></line><polyline points="12 19 5 12 12 5"></polyline></svg>
            Kembali ke Dashboard
        </a>
    </div>
</div>
