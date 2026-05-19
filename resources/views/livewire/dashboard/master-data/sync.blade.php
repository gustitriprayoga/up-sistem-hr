
<div class="animate-fade-in-up">
    <!-- Header -->
    <div class="mb-8">
        <h2 class="text-2xl sm:text-3xl font-black text-slate-800 tracking-tight">Sinkronisasi Master Data</h2>
        <p class="text-slate-500 font-medium mt-1">Ambil referensi data terbaru dari server Sains UP secara otomatis.</p>
    </div>

    <!-- Info Card -->
    <div class="bg-indigo-600 rounded-3xl p-8 mb-8 text-white relative overflow-hidden shadow-xl shadow-indigo-600/20">
        <div class="relative z-10">
            <h3 class="text-xl font-black mb-2">Pusat Data Terpusat</h3>
            <p class="text-indigo-100 text-sm max-w-2xl">Fitur ini memungkinkan Anda untuk melakukan sinkronisasi referensi data seperti Fakultas, Program Studi, dan Jabatan Struktural langsung dari sistem pusat Sains. Pastikan koneksi internet stabil saat melakukan proses ini.</p>
        </div>
        <div class="absolute -right-10 -bottom-10 opacity-20">
            <svg class="w-64 h-64" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm-1 17.93c-3.95-.49-7-3.85-7-7.93 0-.62.08-1.21.21-1.79L9 15v1c0 1.1.9 2 2 2v1.93zm6.9-2.54c-.26-.81-1-1.39-1.9-1.39h-1v-3c0-.55-.45-1-1-1H8v-2h2c.55 0 1-.45 1-1V7h2c1.1 0 2-.9 2-2v-.41c2.93 1.19 5 4.06 5 7.41 0 2.08-.8 3.97-2.1 5.39z"/></svg>
        </div>
    </div>

    <!-- Sync Grid -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
        <!-- Fakultas -->
        <div class="bg-white rounded-3xl p-8 border border-slate-100 shadow-sm hover:shadow-md transition-all">
            <div class="w-12 h-12 rounded-2xl bg-amber-100 text-amber-600 flex items-center justify-center mb-6">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" /></svg>
            </div>
            <h4 class="text-lg font-black text-slate-800 mb-2">Data Fakultas</h4>
            <p class="text-slate-500 text-xs font-medium mb-8">Sinkronkan daftar fakultas terbaru yang terdaftar di Universitas.</p>
            <button wire:click="syncFakultas" wire:loading.attr="disabled" class="w-full bg-slate-100 hover:bg-amber-600 hover:text-white text-slate-700 font-black py-3 rounded-2xl transition-all flex items-center justify-center gap-2">
                <span wire:loading.remove wire:target="syncFakultas">Tarik Data</span>
                <span wire:loading wire:target="syncFakultas" class="animate-spin h-4 w-4 border-2 border-current border-t-transparent rounded-full"></span>
            </button>
        </div>

        <!-- Prodi -->
        <div class="bg-white rounded-3xl p-8 border border-slate-100 shadow-sm hover:shadow-md transition-all">
            <div class="w-12 h-12 rounded-2xl bg-indigo-100 text-indigo-600 flex items-center justify-center mb-6">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" /></svg>
            </div>
            <h4 class="text-lg font-black text-slate-800 mb-2">Program Studi</h4>
            <p class="text-slate-500 text-xs font-medium mb-8">Sinkronkan daftar program studi beserta relasi fakultasnya.</p>
            <button wire:click="syncProdi" wire:loading.attr="disabled" class="w-full bg-slate-100 hover:bg-indigo-600 hover:text-white text-slate-700 font-black py-3 rounded-2xl transition-all flex items-center justify-center gap-2">
                <span wire:loading.remove wire:target="syncProdi">Tarik Data</span>
                <span wire:loading wire:target="syncProdi" class="animate-spin h-4 w-4 border-2 border-current border-t-transparent rounded-full"></span>
            </button>
        </div>

        <!-- Jabatan -->
        <div class="bg-white rounded-3xl p-8 border border-slate-100 shadow-sm hover:shadow-md transition-all">
            <div class="w-12 h-12 rounded-2xl bg-emerald-100 text-emerald-600 flex items-center justify-center mb-6">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2-2v10a2 2 0 002 2z" /></svg>
            </div>
            <h4 class="text-lg font-black text-slate-800 mb-2">Data Jabatan</h4>
            <p class="text-slate-500 text-xs font-medium mb-8">Sinkronkan daftar jabatan fungsional dan struktural terbaru.</p>
            <button wire:click="syncJabatan" wire:loading.attr="disabled" class="w-full bg-slate-100 hover:bg-emerald-600 hover:text-white text-slate-700 font-black py-3 rounded-2xl transition-all flex items-center justify-center gap-2">
                <span wire:loading.remove wire:target="syncJabatan">Tarik Data</span>
                <span wire:loading wire:target="syncJabatan" class="animate-spin h-4 w-4 border-2 border-current border-t-transparent rounded-full"></span>
            </button>
        </div>
    </div>

    <!-- Status Section -->
    <div class="mt-12 bg-slate-50 rounded-3xl p-8 border border-dashed border-slate-200">
        <h5 class="text-sm font-black text-slate-600 mb-4 uppercase tracking-widest">Log Aktivitas Sesi Ini</h5>
        <div class="space-y-3">
            @forelse($results as $key => $msg)
                <div class="flex items-center gap-3 text-sm font-medium text-slate-700">
                    <div class="w-2 h-2 rounded-full bg-emerald-500"></div>
                    <span>{{ $msg }}</span>
                </div>
            @empty
                <p class="text-slate-400 text-sm font-medium italic">Belum ada aktivitas sinkronisasi.</p>
            @endforelse
        </div>
    </div>
</div>
