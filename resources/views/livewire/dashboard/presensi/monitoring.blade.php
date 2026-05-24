
<div class="animate-fade-in-up">
    <!-- Header -->
    <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 mb-8">
        <div>
            <h2 class="text-2xl sm:text-3xl font-black text-slate-800 tracking-tight">Monitoring Presensi</h2>
            <p class="text-slate-500 font-medium mt-1">Pantau kehadiran pegawai secara real-time hari ini.</p>
        </div>
        <div class="flex gap-2">
            <input type="date" wire:model.live="date" class="bg-white border-slate-200 rounded-xl text-sm font-bold text-slate-700 shadow-sm focus:ring-indigo-500 focus:border-indigo-500">
            <button wire:click="exportCsv" class="bg-emerald-600 text-white px-4 py-2 rounded-xl text-sm font-bold shadow-lg shadow-emerald-600/20 hover:bg-emerald-700 transition-all flex items-center gap-2">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                </svg>
                Export CSV
            </button>
        </div>
    </div>

    <!-- Stats Grid -->
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4 mb-8">
        <div class="bg-white p-6 rounded-3xl border border-slate-100 shadow-sm">
            <p class="text-slate-500 text-xs font-bold uppercase tracking-widest mb-2">Total Pegawai</p>
            <h4 class="text-3xl font-black text-slate-800">{{ $stats['total'] }}</h4>
        </div>
        <div class="bg-emerald-50 p-6 rounded-3xl border border-emerald-100 shadow-sm">
            <p class="text-emerald-600 text-xs font-bold uppercase tracking-widest mb-2">Hadir Tepat Waktu</p>
            <h4 class="text-3xl font-black text-emerald-800">{{ $stats['hadir'] }}</h4>
        </div>
        <div class="bg-amber-50 p-6 rounded-3xl border border-amber-100 shadow-sm">
            <p class="text-amber-600 text-xs font-bold uppercase tracking-widest mb-2">Terlambat</p>
            <h4 class="text-3xl font-black text-amber-800">{{ $stats['terlambat'] }}</h4>
        </div>
        <div class="bg-rose-50 p-6 rounded-3xl border border-rose-100 shadow-sm">
            <p class="text-rose-600 text-xs font-bold uppercase tracking-widest mb-2">Alpha / Belum Absen</p>
            <h4 class="text-3xl font-black text-rose-800">{{ $stats['total'] - ($stats['hadir'] + $stats['terlambat'] + $stats['izin']) }}</h4>
        </div>
    </div>

    <!-- Main Content -->
    <div class="bg-white rounded-3xl border border-slate-100 shadow-xl overflow-hidden">
        <div class="p-6 border-b border-slate-100 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div class="relative w-full sm:w-64">
                <span class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                    <svg class="h-4 w-4 text-slate-400" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" /></svg>
                </span>
                <input type="text" wire:model.live="search" placeholder="Cari Nama / NIK..." class="pl-10 w-full bg-slate-50 border-transparent rounded-xl text-sm font-medium focus:bg-white focus:ring-indigo-500 focus:border-indigo-500 transition-all">
            </div>
            <div class="flex gap-2">
                <button class="text-xs font-bold text-slate-500 hover:text-indigo-600 px-3 py-1 rounded-lg">Semua</button>
                <button class="text-xs font-bold text-slate-500 hover:text-indigo-600 px-3 py-1 rounded-lg">Hadir</button>
                <button class="text-xs font-bold text-slate-500 hover:text-indigo-600 px-3 py-1 rounded-lg">Terlambat</button>
            </div>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left">
                <thead class="bg-slate-50 border-b border-slate-100">
                    <tr>
                        <th class="px-6 py-4 text-[10px] font-black uppercase tracking-widest text-slate-500">Pegawai</th>
                        <th class="px-6 py-4 text-[10px] font-black uppercase tracking-widest text-slate-500">Waktu Masuk</th>
                        <th class="px-6 py-4 text-[10px] font-black uppercase tracking-widest text-slate-500">Status</th>
                        <th class="px-6 py-4 text-[10px] font-black uppercase tracking-widest text-slate-500">Lokasi</th>
                        <th class="px-6 py-4 text-[10px] font-black uppercase tracking-widest text-slate-500 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-50">
                    @forelse($presensi as $item)
                        <tr class="hover:bg-slate-50/50 transition-all">
                            <td class="px-6 py-4">
                                <div class="flex items-center gap-3">
                                    <div class="w-10 h-10 rounded-xl bg-indigo-100 flex items-center justify-center text-indigo-700 font-black text-sm">
                                        {{ substr($item->userDetail->user->name, 0, 1) }}
                                    </div>
                                    <div>
                                        <p class="text-sm font-bold text-slate-800">{{ $item->userDetail->user->name }}</p>
                                        <p class="text-[10px] font-medium text-slate-500">{{ $item->userDetail->user->username }}</p>
                                    </div>
                                </div>
                            </td>
                            <td class="px-6 py-4">
                                <p class="text-sm font-black text-slate-700">{{ $item->jam_masuk }}</p>
                                @if($item->terlambat > 0)
                                    <p class="text-[10px] font-bold text-rose-500">Terlambat {{ $item->terlambat }} menit</p>
                                @endif
                            </td>
                            <td class="px-6 py-4">
                                @if(in_array($item->status, ['hadir', 'terlambat']))
                                    @if($item->status == 'hadir')
                                        <span class="px-3 py-1 rounded-full bg-emerald-100 text-emerald-700 text-[10px] font-black uppercase tracking-widest">Hadir</span>
                                    @else
                                        <span class="px-3 py-1 rounded-full bg-amber-100 text-amber-700 text-[10px] font-black uppercase tracking-widest">Terlambat</span>
                                    @endif
                                @else
                                    <span class="px-3 py-1 rounded-full bg-indigo-100 text-indigo-700 text-[10px] font-black uppercase tracking-widest">{{ $item->status }}</span>
                                @endif

                                @if(!$item->diverifikasi && in_array($item->status, ['izin', 'sakit', 'cuti', 'dinas_luar', 'wfh']))
                                    <span class="block mt-1 text-[8px] font-bold text-slate-400 uppercase tracking-tighter italic">Menunggu Verifikasi</span>
                                @elseif($item->diverifikasi)
                                    <span class="block mt-1 text-[8px] font-bold text-emerald-500 uppercase tracking-tighter">Verified</span>
                                @endif
                            </td>
                            <td class="px-6 py-4">
                                @if($item->lokasi)
                                    <span class="text-xs font-medium text-slate-600">{{ $item->lokasi->nama }}</span>
                                @else
                                    <span class="text-xs text-slate-400">-</span>
                                @endif
                            </td>
                            <td class="px-6 py-4 text-right">
                                <div class="flex items-center justify-end gap-2">
                                    <button wire:click="openDetailModal('{{ $item->id }}')" class="bg-indigo-600 text-white px-3 py-2 rounded-lg text-xs font-bold hover:bg-indigo-700 transition-all shadow-md shadow-indigo-600/20 flex items-center gap-1">
                                        <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                                        </svg>
                                        Detail
                                    </button>
                                    @if(!$item->diverifikasi && in_array($item->status, ['izin', 'sakit', 'cuti', 'dinas_luar', 'wfh']))
                                        <button wire:click="verify('{{ $item->id }}')" class="bg-emerald-600 text-white px-3 py-2 rounded-lg text-xs font-bold hover:bg-emerald-700 transition-all shadow-md shadow-emerald-600/20">
                                            Verifikasi
                                        </button>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-6 py-12 text-center">
                                <p class="text-slate-400 font-medium">Tidak ada data presensi pada tanggal ini.</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- Detail Modal -->
    @if($showDetailModal && $selectedPresensi)
    <div x-data="{ show: @entangle('showDetailModal') }" 
         x-show="show" 
         x-cloak
         class="fixed inset-0 z-50 overflow-y-auto"
         style="display: none;">
        <div class="min-h-screen px-4 flex items-center justify-center">
            <div class="fixed inset-0 bg-black/60 backdrop-blur-sm transition-opacity" @click="show = false"></div>
            
            <div class="relative bg-white rounded-3xl shadow-2xl w-full max-w-5xl max-h-[90vh] overflow-y-auto">
                <!-- Modal Header -->
                <div class="sticky top-0 bg-white border-b border-slate-100 px-6 py-4 flex items-center justify-between rounded-t-3xl z-10">
                    <div>
                        <h3 class="text-xl font-black text-slate-800">Detail Presensi</h3>
                        <p class="text-sm text-slate-500 mt-1">{{ $selectedPresensi->userDetail->user->name }} - {{ \Carbon\Carbon::parse($selectedPresensi->tanggal)->format('d M Y') }}</p>
                    </div>
                    <button wire:click="closeDetailModal" class="text-slate-400 hover:text-slate-600 transition-colors">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                        </svg>
                    </button>
                </div>

                <!-- Modal Body -->
                <div class="p-6">
                    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                        <!-- Left Column: Photo & Info -->
                        <div class="space-y-6">
                            <!-- Photo -->
                            <div class="bg-slate-50 rounded-2xl p-4 border border-slate-100">
                                <h4 class="text-sm font-black text-slate-700 mb-3 uppercase tracking-wider">Foto Presensi</h4>
                                @if($selectedPresensi->foto_masuk)
                                    <img src="{{ asset('storage/' . $selectedPresensi->foto_masuk) }}" 
                                         alt="Foto Presensi" 
                                         class="w-full h-auto rounded-xl shadow-lg border-2 border-white">
                                @else
                                    <div class="w-full h-64 bg-slate-200 rounded-xl flex items-center justify-center">
                                        <svg class="w-16 h-16 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 9a2 2 0 012-2h.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.07 4h3.86a2 2 0 011.664.89l.812 1.22A2 2 0 0018.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9z"/>
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 13a3 3 0 11-6 0 3 3 0 016 0z"/>
                                        </svg>
                                    </div>
                                    <p class="text-center text-sm text-slate-400 mt-2">Foto tidak tersedia</p>
                                @endif
                            </div>

                            <!-- Info Details -->
                            <div class="bg-slate-50 rounded-2xl p-4 border border-slate-100 space-y-3">
                                <h4 class="text-sm font-black text-slate-700 mb-3 uppercase tracking-wider">Informasi Presensi</h4>
                                
                                <div class="flex justify-between items-center py-2 border-b border-slate-200">
                                    <span class="text-xs font-bold text-slate-500 uppercase">Nama</span>
                                    <span class="text-sm font-bold text-slate-800">{{ $selectedPresensi->userDetail->user->name }}</span>
                                </div>

                                <div class="flex justify-between items-center py-2 border-b border-slate-200">
                                    <span class="text-xs font-bold text-slate-500 uppercase">NIK</span>
                                    <span class="text-sm font-mono font-bold text-slate-800">{{ $selectedPresensi->userDetail->user->username }}</span>
                                </div>

                                <div class="flex justify-between items-center py-2 border-b border-slate-200">
                                    <span class="text-xs font-bold text-slate-500 uppercase">Tanggal</span>
                                    <span class="text-sm font-bold text-slate-800">{{ \Carbon\Carbon::parse($selectedPresensi->tanggal)->format('d F Y') }}</span>
                                </div>

                                <div class="flex justify-between items-center py-2 border-b border-slate-200">
                                    <span class="text-xs font-bold text-slate-500 uppercase">Jam Masuk</span>
                                    <span class="text-sm font-bold text-slate-800">{{ $selectedPresensi->jam_masuk }}</span>
                                </div>

                                @if($selectedPresensi->jam_keluar)
                                <div class="flex justify-between items-center py-2 border-b border-slate-200">
                                    <span class="text-xs font-bold text-slate-500 uppercase">Jam Keluar</span>
                                    <span class="text-sm font-bold text-slate-800">{{ $selectedPresensi->jam_keluar }}</span>
                                </div>
                                @endif

                                <div class="flex justify-between items-center py-2 border-b border-slate-200">
                                    <span class="text-xs font-bold text-slate-500 uppercase">Status</span>
                                    @if($selectedPresensi->status == 'hadir')
                                        <span class="px-3 py-1 rounded-full bg-emerald-100 text-emerald-700 text-xs font-black uppercase">Hadir</span>
                                    @elseif($selectedPresensi->status == 'terlambat')
                                        <span class="px-3 py-1 rounded-full bg-amber-100 text-amber-700 text-xs font-black uppercase">Terlambat</span>
                                    @else
                                        <span class="px-3 py-1 rounded-full bg-indigo-100 text-indigo-700 text-xs font-black uppercase">{{ $selectedPresensi->status }}</span>
                                    @endif
                                </div>

                                @if($selectedPresensi->terlambat > 0)
                                <div class="flex justify-between items-center py-2 border-b border-slate-200">
                                    <span class="text-xs font-bold text-slate-500 uppercase">Keterlambatan</span>
                                    <span class="text-sm font-bold text-rose-600">{{ $selectedPresensi->terlambat }} menit</span>
                                </div>
                                @endif

                                @if($selectedPresensi->lokasi)
                                <div class="flex justify-between items-center py-2">
                                    <span class="text-xs font-bold text-slate-500 uppercase">Lokasi Absensi</span>
                                    <span class="text-sm font-bold text-slate-800">{{ $selectedPresensi->lokasi->nama }}</span>
                                </div>
                                @endif
                            </div>
                        </div>

                        <!-- Right Column: Map -->
                        <div class="space-y-4">
                            <div class="bg-slate-50 rounded-2xl p-4 border border-slate-100">
                                <h4 class="text-sm font-black text-slate-700 mb-3 uppercase tracking-wider">Lokasi GPS</h4>
                                <div id="detail-map-{{ $selectedPresensi->id }}" class="w-full h-[500px] rounded-xl border-2 border-white shadow-lg" wire:ignore></div>
                                
                                <div class="mt-4 space-y-2">
                                    <div class="flex items-center justify-between text-xs">
                                        <span class="font-bold text-slate-500">Latitude:</span>
                                        <span class="font-mono font-bold text-slate-800">{{ number_format($selectedPresensi->latitude_masuk, 8) }}</span>
                                    </div>
                                    <div class="flex items-center justify-between text-xs">
                                        <span class="font-bold text-slate-500">Longitude:</span>
                                        <span class="font-mono font-bold text-slate-800">{{ number_format($selectedPresensi->longitude_masuk, 8) }}</span>
                                    </div>
                                    <a href="https://www.google.com/maps?q={{ $selectedPresensi->latitude_masuk }},{{ $selectedPresensi->longitude_masuk }}" 
                                       target="_blank" 
                                       class="mt-3 w-full bg-blue-600 text-white px-4 py-2 rounded-xl text-sm font-bold hover:bg-blue-700 transition-all flex items-center justify-center gap-2">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/>
                                        </svg>
                                        Buka di Google Maps
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Leaflet for Detail Map -->
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" integrity="sha256-p4NxAoJBhIIN+hmNHrzRCf9tD/miZyoHS5obTRR9BMY=" crossorigin=""/>
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js" integrity="sha256-20nQCchB9co0qIjJZRGuk2/Z9VM+kNiyxNV1lvTlZBo=" crossorigin=""></script>

    <script>
        document.addEventListener('livewire:init', () => {
            Livewire.on('open-detail-map', (data) => {
                setTimeout(() => {
                    initDetailMap(data[0]);
                }, 100);
            });
        });

        // Watch for modal opening
        @if($showDetailModal && $selectedPresensi)
            setTimeout(() => {
                initDetailMap({
                    id: '{{ $selectedPresensi->id }}',
                    lat: {{ $selectedPresensi->latitude_masuk }},
                    lng: {{ $selectedPresensi->longitude_masuk }},
                    name: '{{ $selectedPresensi->userDetail->user->name }}',
                    @if($selectedPresensi->lokasi)
                    lokasiLat: {{ $selectedPresensi->lokasi->latitude }},
                    lokasiLng: {{ $selectedPresensi->lokasi->longitude }},
                    lokasiRadius: {{ $selectedPresensi->lokasi->radius }},
                    lokasiNama: '{{ $selectedPresensi->lokasi->nama }}'
                    @endif
                });
            }, 200);
        @endif

        function initDetailMap(data) {
            const mapEl = document.getElementById('detail-map-' + data.id);
            if (!mapEl) return;

            // Clear existing map
            if (mapEl._leaflet_id) {
                mapEl._leaflet_id = null;
                mapEl.innerHTML = '';
            }

            const map = L.map('detail-map-' + data.id).setView([data.lat, data.lng], 17);

            L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                attribution: '&copy; OpenStreetMap contributors'
            }).addTo(map);

            // User marker (red)
            const userIcon = L.divIcon({
                className: 'custom-marker',
                html: '<div style="background-color: #ef4444; width: 30px; height: 30px; border-radius: 50%; border: 3px solid white; box-shadow: 0 2px 8px rgba(0,0,0,0.3);"></div>',
                iconSize: [30, 30],
                iconAnchor: [15, 15]
            });

            L.marker([data.lat, data.lng], { icon: userIcon })
                .addTo(map)
                .bindPopup('<b>' + data.name + '</b><br>Lokasi Presensi');

            // Location marker and circle (if exists)
            if (data.lokasiLat && data.lokasiLng) {
                const locationIcon = L.divIcon({
                    className: 'custom-marker',
                    html: '<div style="background-color: #10b981; width: 30px; height: 30px; border-radius: 50%; border: 3px solid white; box-shadow: 0 2px 8px rgba(0,0,0,0.3);"></div>',
                    iconSize: [30, 30],
                    iconAnchor: [15, 15]
                });

                L.marker([data.lokasiLat, data.lokasiLng], { icon: locationIcon })
                    .addTo(map)
                    .bindPopup('<b>' + data.lokasiNama + '</b><br>Lokasi Terdaftar');

                L.circle([data.lokasiLat, data.lokasiLng], {
                    color: '#10b981',
                    fillColor: '#10b981',
                    fillOpacity: 0.1,
                    radius: data.lokasiRadius
                }).addTo(map);

                // Fit bounds to show both markers
                const bounds = L.latLngBounds([
                    [data.lat, data.lng],
                    [data.lokasiLat, data.lokasiLng]
                ]);
                map.fitBounds(bounds, { padding: [50, 50] });
            }
        }
    </script>

    <style>
        [x-cloak] { display: none !important; }
    </style>
    @endif
</div>
