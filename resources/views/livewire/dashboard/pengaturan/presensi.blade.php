<div class="p-6">
    <!-- Header -->
    <div class="mb-8">
        <h1 class="text-2xl font-black text-slate-800 uppercase tracking-tighter">Pengaturan Presensi & Geofencing</h1>
        <p class="text-slate-500 text-sm mt-1">Kelola lokasi absensi dan pengaturan toleransi waktu.</p>
    </div>

    <!-- Global Settings Card -->
    <div class="bg-white rounded-3xl shadow-sm border border-slate-100 p-6 mb-6">
        <h2 class="text-lg font-bold text-slate-800 mb-4 flex items-center gap-2">
            <div class="w-8 h-8 rounded-lg bg-indigo-600 flex items-center justify-center">
                <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
            </div>
            Pengaturan Global
        </h2>
        
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div>
                <label class="block text-xs font-black text-slate-500 uppercase tracking-widest mb-2">Batas Toleransi Keterlambatan</label>
                <div class="relative">
                    <input type="number" wire:model="grace_period" class="w-full bg-slate-50 border-0 rounded-2xl px-4 py-3 text-sm focus:ring-2 focus:ring-indigo-500 transition-all" placeholder="15">
                    <span class="absolute right-4 top-1/2 -translate-y-1/2 text-xs font-bold text-slate-400">Menit</span>
                </div>
            </div>
            <div class="flex items-end">
                <button wire:click="save" class="w-full bg-indigo-600 text-white font-bold py-3 rounded-2xl hover:bg-indigo-700 transition-all shadow-lg shadow-indigo-600/20 text-sm flex items-center justify-center gap-2 group">
                    <svg class="w-4 h-4 group-hover:scale-110 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                    </svg>
                    Simpan Pengaturan Global
                </button>
            </div>
        </div>
    </div>

    <!-- Locations Management -->
    <div class="bg-white rounded-3xl shadow-sm border border-slate-100 p-6">
        <div class="flex items-center justify-between mb-6">
            <div>
                <h2 class="text-lg font-bold text-slate-800 flex items-center gap-2">
                    <div class="w-8 h-8 rounded-lg bg-emerald-600 flex items-center justify-center">
                        <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                        </svg>
                    </div>
                    Lokasi Absensi
                </h2>
                <p class="text-xs text-slate-500 mt-1">Kelola titik-titik lokasi yang diizinkan untuk absensi</p>
            </div>
            <button wire:click="openCreateModal" class="bg-emerald-600 text-white font-bold px-4 py-2 rounded-xl hover:bg-emerald-700 transition-all text-sm flex items-center gap-2">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                </svg>
                Tambah Lokasi
            </button>
        </div>

        @if(count($locations) > 0)
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead>
                    <tr class="border-b border-slate-100">
                        <th class="text-left py-3 px-4 text-xs font-black text-slate-500 uppercase tracking-wider">Nama Lokasi</th>
                        <th class="text-left py-3 px-4 text-xs font-black text-slate-500 uppercase tracking-wider">Koordinat</th>
                        <th class="text-center py-3 px-4 text-xs font-black text-slate-500 uppercase tracking-wider">Radius</th>
                        <th class="text-center py-3 px-4 text-xs font-black text-slate-500 uppercase tracking-wider">Status</th>
                        <th class="text-center py-3 px-4 text-xs font-black text-slate-500 uppercase tracking-wider">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($locations as $loc)
                    <tr class="border-b border-slate-50 hover:bg-slate-50 transition-colors">
                        <td class="py-3 px-4">
                            <div class="font-bold text-slate-800">{{ $loc->nama }}</div>
                            @if($loc->alamat)
                            <div class="text-xs text-slate-500 mt-1">{{ $loc->alamat }}</div>
                            @endif
                        </td>
                        <td class="py-3 px-4">
                            <div class="text-xs font-mono text-slate-600">
                                {{ number_format($loc->latitude, 6) }}, {{ number_format($loc->longitude, 6) }}
                            </div>
                        </td>
                        <td class="py-3 px-4 text-center">
                            <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-bold bg-blue-50 text-blue-700">
                                {{ $loc->radius }} m
                            </span>
                        </td>
                        <td class="py-3 px-4 text-center">
                            @if($loc->aktif)
                            <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-bold bg-emerald-50 text-emerald-700">
                                <svg class="w-3 h-3 mr-1" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                                </svg>
                                Aktif
                            </span>
                            @else
                            <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-bold bg-slate-100 text-slate-600">
                                Nonaktif
                            </span>
                            @endif
                        </td>
                        <td class="py-3 px-4">
                            <div class="flex items-center justify-center gap-2">
                                <button wire:click="openEditModal('{{ $loc->id }}')" class="p-2 text-blue-600 hover:bg-blue-50 rounded-lg transition-colors" title="Edit">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                                    </svg>
                                </button>
                                <button wire:click="deleteLocation('{{ $loc->id }}')" wire:confirm="Yakin ingin menghapus lokasi ini?" class="p-2 text-red-600 hover:bg-red-50 rounded-lg transition-colors" title="Hapus">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                                    </svg>
                                </button>
                            </div>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        @else
        <div class="text-center py-12">
            <svg class="w-16 h-16 mx-auto text-slate-300 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
            </svg>
            <p class="text-slate-500 font-medium">Belum ada lokasi absensi</p>
            <p class="text-slate-400 text-sm mt-1">Klik tombol "Tambah Lokasi" untuk menambahkan lokasi baru</p>
        </div>
        @endif
    </div>

    <!-- Modal for Create/Edit Location -->
    <div x-data="{ show: @entangle('showModal') }" 
         x-show="show" 
         x-cloak
         class="fixed inset-0 z-50 overflow-y-auto"
         style="display: none;">
        <div class="min-h-screen px-4 flex items-center justify-center">
            <div class="fixed inset-0 bg-black/50 backdrop-blur-sm transition-opacity" @click="show = false"></div>
            
            <div class="relative bg-white rounded-3xl shadow-2xl w-full max-w-4xl max-h-[90vh] overflow-y-auto">
                <div class="sticky top-0 bg-white border-b border-slate-100 px-6 py-4 flex items-center justify-between rounded-t-3xl">
                    <h3 class="text-xl font-black text-slate-800">
                        {{ $selectedLocationId ? 'Edit Lokasi' : 'Tambah Lokasi Baru' }}
                    </h3>
                    <button @click="show = false" class="text-slate-400 hover:text-slate-600 transition-colors">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                        </svg>
                    </button>
                </div>

                <div class="p-6">
                    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                        <!-- Form Fields -->
                        <div class="space-y-4">
                            <div>
                                <label class="block text-xs font-black text-slate-500 uppercase tracking-widest mb-2">Nama Lokasi *</label>
                                <input type="text" wire:model="loc_name" class="w-full bg-slate-50 border-0 rounded-2xl px-4 py-3 text-sm focus:ring-2 focus:ring-indigo-500 transition-all" placeholder="Contoh: Kampus Bangkinang">
                                @error('loc_name') <span class="text-xs text-red-600 mt-1">{{ $message }}</span> @enderror
                            </div>

                            <div>
                                <label class="block text-xs font-black text-slate-500 uppercase tracking-widest mb-2">Latitude *</label>
                                <input type="text" wire:model="loc_latitude" id="modal-lat" class="w-full bg-slate-50 border-0 rounded-2xl px-4 py-3 text-sm focus:ring-2 focus:ring-indigo-500 transition-all font-mono" placeholder="0.000000">
                                @error('loc_latitude') <span class="text-xs text-red-600 mt-1">{{ $message }}</span> @enderror
                            </div>

                            <div>
                                <label class="block text-xs font-black text-slate-500 uppercase tracking-widest mb-2">Longitude *</label>
                                <input type="text" wire:model="loc_longitude" id="modal-lng" class="w-full bg-slate-50 border-0 rounded-2xl px-4 py-3 text-sm focus:ring-2 focus:ring-indigo-500 transition-all font-mono" placeholder="0.000000">
                                @error('loc_longitude') <span class="text-xs text-red-600 mt-1">{{ $message }}</span> @enderror
                            </div>

                            <div>
                                <label class="block text-xs font-black text-slate-500 uppercase tracking-widest mb-2">Radius (meter) *</label>
                                <input type="number" wire:model="loc_radius" class="w-full bg-slate-50 border-0 rounded-2xl px-4 py-3 text-sm focus:ring-2 focus:ring-indigo-500 transition-all" placeholder="100">
                                @error('loc_radius') <span class="text-xs text-red-600 mt-1">{{ $message }}</span> @enderror
                            </div>

                            <div class="flex items-center gap-3 p-4 bg-slate-50 rounded-2xl">
                                <input type="checkbox" wire:model="loc_active" id="loc-active" class="w-5 h-5 text-indigo-600 rounded focus:ring-2 focus:ring-indigo-500">
                                <label for="loc-active" class="text-sm font-bold text-slate-700 cursor-pointer">Aktifkan lokasi ini</label>
                            </div>
                        </div>

                        <!-- Map -->
                        <div>
                            <label class="block text-xs font-black text-slate-500 uppercase tracking-widest mb-2">Pilih Lokasi di Peta</label>
                            <div id="location-modal-map" class="w-full h-[400px] rounded-2xl border-2 border-slate-100" wire:ignore></div>
                            <p class="text-xs text-slate-500 mt-2">
                                <svg class="w-3 h-3 inline mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                </svg>
                                Klik pada peta atau drag marker untuk menentukan koordinat
                            </p>
                        </div>
                    </div>

                    <div class="flex gap-3 mt-6 pt-6 border-t border-slate-100">
                        <button @click="show = false" class="flex-1 bg-slate-100 text-slate-700 font-bold py-3 rounded-2xl hover:bg-slate-200 transition-all">
                            Batal
                        </button>
                        <button wire:click="saveLocation" class="flex-1 bg-indigo-600 text-white font-bold py-3 rounded-2xl hover:bg-indigo-700 transition-all shadow-lg shadow-indigo-600/20">
                            {{ $selectedLocationId ? 'Update Lokasi' : 'Simpan Lokasi' }}
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Leaflet Assets -->
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" integrity="sha256-p4NxAoJBhIIN+hmNHrzRCf9tD/miZyoHS5obTRR9BMY=" crossorigin=""/>
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js" integrity="sha256-20nQCchB9co0qIjJZRGuk2/Z9VM+kNiyxNV1lvTlZBo=" crossorigin=""></script>

    <script>
        let modalMap, modalMarker, modalCircle;

        // Initialize modal map when modal opens
        document.addEventListener('livewire:init', () => {
            Livewire.on('open-location-modal', () => {
                setTimeout(() => {
                    initModalMap();
                }, 100);
            });
        });

        function initModalMap() {
            const mapEl = document.getElementById('location-modal-map');
            if (!mapEl) return;

            // Clear existing map
            if (modalMap) {
                modalMap.remove();
            }

            const lat = @this.loc_latitude || 0.334463;
            const lng = @this.loc_longitude || 101.025305;
            const radius = @this.loc_radius || 100;

            modalMap = L.map('location-modal-map').setView([lat, lng], 16);

            L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                attribution: '&copy; OpenStreetMap contributors'
            }).addTo(modalMap);

            modalMarker = L.marker([lat, lng], {
                draggable: true
            }).addTo(modalMap);

            modalCircle = L.circle([lat, lng], {
                color: '#10b981',
                fillColor: '#10b981',
                fillOpacity: 0.2,
                radius: radius
            }).addTo(modalMap);

            // Marker drag event
            modalMarker.on('dragend', function (e) {
                const pos = modalMarker.getLatLng();
                modalCircle.setLatLng(pos);
                updateModalInputs(pos.lat, pos.lng);
            });

            // Map click event
            modalMap.on('click', function (e) {
                modalMarker.setLatLng(e.latlng);
                modalCircle.setLatLng(e.latlng);
                updateModalInputs(e.latlng.lat, e.latlng.lng);
            });

            // Listen to radius changes
            Livewire.hook('commit', ({ component, succeed }) => {
                succeed(() => {
                    if (modalCircle && component.snapshot.data.loc_radius) {
                        modalCircle.setRadius(component.snapshot.data.loc_radius);
                    }
                });
            });
        }

        function updateModalInputs(lat, lng) {
            @this.set('loc_latitude', lat.toFixed(8));
            @this.set('loc_longitude', lng.toFixed(8));
        }
    </script>

    <style>
        [x-cloak] { display: none !important; }
        #location-modal-map { cursor: crosshair; }
        .leaflet-container { font-family: inherit; }
    </style>
</div>
