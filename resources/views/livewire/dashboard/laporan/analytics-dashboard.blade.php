<div class="p-6 animate-fade-in-up">
    <!-- Header -->
    <div class="mb-8">
        <h1 class="text-2xl sm:text-3xl font-black text-slate-800 uppercase tracking-tighter">SDM Analytics Dashboard</h1>
        <p class="text-slate-500 text-sm mt-1">Wawasan visual data sumber daya manusia Universitas Pahlawan.</p>
    </div>

    <!-- Quick Stats -->
    <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8">
        <div class="bg-indigo-600 p-6 rounded-[2rem] text-white shadow-xl shadow-indigo-600/20 relative overflow-hidden">
            <div class="relative z-10">
                <span class="text-[10px] font-black uppercase tracking-widest opacity-60">Total Pegawai Aktif</span>
                <div class="text-3xl font-black italic mt-1">{{ $totalPegawai }}</div>
            </div>
            <div class="absolute -right-4 -bottom-4 w-24 h-24 bg-white/10 rounded-full blur-2xl"></div>
        </div>
        <div class="bg-white p-6 rounded-[2rem] border border-slate-100 shadow-sm">
            <span class="text-[10px] font-black text-slate-400 uppercase tracking-widest block mb-1">Rasio Kehadiran</span>
            <div class="text-3xl font-black text-emerald-500 italic">94.5%</div>
        </div>
        <div class="bg-white p-6 rounded-[2rem] border border-slate-100 shadow-sm">
            <span class="text-[10px] font-black text-slate-400 uppercase tracking-widest block mb-1">Lowongan Aktif</span>
            <div class="text-3xl font-black text-amber-500 italic">8</div>
        </div>
        <div class="bg-white p-6 rounded-[2rem] border border-slate-100 shadow-sm">
            <span class="text-[10px] font-black text-slate-400 uppercase tracking-widest block mb-1">Total Pelatihan</span>
            <div class="text-3xl font-black text-indigo-600 italic">12</div>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
        <!-- Chart 1: Pegawai per Unit -->
        <div class="bg-white p-8 rounded-[2.5rem] border border-slate-100 shadow-sm">
            <div class="flex items-center justify-between mb-8">
                <h3 class="text-sm font-black text-slate-800 uppercase tracking-widest">Distribusi Pegawai per Unit</h3>
                <div class="w-10 h-10 rounded-xl bg-slate-50 flex items-center justify-center text-slate-400">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 3.055A9.001 9.001 0 1020.945 13H11V3.055z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20.488 9H15V3.512A9.025 9.001 0 0120.488 9z"/></svg>
                </div>
            </div>
            <div class="h-64 relative">
                <canvas id="pegawaiUnitChart"></canvas>
            </div>
        </div>

        <!-- Chart 2: Tren Absensi -->
        <div class="bg-white p-8 rounded-[2.5rem] border border-slate-100 shadow-sm">
            <div class="flex items-center justify-between mb-8">
                <h3 class="text-sm font-black text-slate-800 uppercase tracking-widest">Tren Kehadiran (7 Hari Terakhir)</h3>
                <div class="w-10 h-10 rounded-xl bg-slate-50 flex items-center justify-center text-slate-400">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 12l3-3 3 3 4-4M8 21l4-4 4 4M3 4h18M4 4h16v12a1 1 0 01-1 1H5a1 1 0 01-1-1V4z"/></svg>
                </div>
            </div>
            <div class="h-64 relative">
                <canvas id="absensiChart"></canvas>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        document.addEventListener('livewire:initialized', () => {
            // Chart Pegawai Unit
            const ctxUnit = document.getElementById('pegawaiUnitChart').getContext('2d');
            new Chart(ctxUnit, {
                type: 'bar',
                data: {
                    labels: @json($pegawaiPerUnit->pluck('nama')),
                    datasets: [{
                        label: 'Jumlah Pegawai',
                        data: @json($pegawaiPerUnit->pluck('user_details_count')),
                        backgroundColor: 'rgba(99, 102, 241, 0.8)',
                        borderRadius: 12,
                        barThickness: 30
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: { legend: { display: false } },
                    scales: { y: { beginAtZero: true, grid: { display: false } }, x: { grid: { display: false } } }
                }
            });

            // Chart Absensi
            const ctxAbsen = document.getElementById('absensiChart').getContext('2d');
            new Chart(ctxAbsen, {
                type: 'line',
                data: {
                    labels: @json($trenAbsensi->pluck('date')),
                    datasets: [{
                        label: 'Total Absensi',
                        data: @json($trenAbsensi->pluck('total')),
                        borderColor: 'rgb(16, 185, 129)',
                        tension: 0.4,
                        fill: true,
                        backgroundColor: 'rgba(16, 185, 129, 0.1)'
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: { legend: { display: false } },
                    scales: { y: { beginAtZero: true, grid: { display: false } }, x: { grid: { display: false } } }
                }
            });
        });
    </script>
</div>
