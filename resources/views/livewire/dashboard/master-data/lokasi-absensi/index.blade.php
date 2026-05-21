<div class="p-6">
    <!-- Header -->
    <div class="mb-8 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h1 class="text-2xl font-black text-slate-800 uppercase tracking-tighter">Lokasi Absensi</h1>
            <p class="text-slate-500 text-sm mt-1">Kelola titik lokasi untuk validasi geofencing presensi.</p>
        </div>
        <button wire:click="openModal" class="bg-indigo-600 text-white font-bold py-3 px-6 rounded-2xl hover:bg-indigo-700 transition-all shadow-lg shadow-indigo-600/20 flex items-center gap-2">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"/></svg>
            Tambah Lokasi
        </button>
    </div>

    <!-- Search -->
    <div class="mb-6">
        <div class="relative">
            <input type="text" wire:model.live.debounce.300ms="search" placeholder="Cari lokasi..." class="w-full bg-white border border-slate-200 rounded-2xl px-5 py-4 pl-12 focus:ring-2 focus:ring-indigo-500 focus:border-transparent transition-all">
            <svg class="w-5 h-5 text-slate-400 absolute left-4 top-1/2 -translate-y-1/2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
        </div>
    </div>

    <!-- Stats Cards -->
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 mb-8">
        <div class="bg-white rounded-2xl p-5 border border-slate-100 shadow-sm">
            <div class="flex items-center gap-4">
                <div class="w-12 h-12 bg-indigo-100 rounded-xl flex items-center justify-center">
                    <svg class="w-6 h-6 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                </div>
                <div>
                    <p class="text-2xl font-black text-slate-800">{{ App\Models\LokasiAbsensi::count() }}</p>
                    <p class="text-xs text-slate-500 font-bold uppercase">Total Lokasi</p>
                </div>
            </div>
        </div>
        <div class="bg-white rounded-2xl p-5 border border-slate-100 shadow-sm">
            <div class="flex items-center gap-4">
                <div class="w-12 h-12 bg-emerald-100 rounded-xl flex items-center justify-center">
                    <svg class="w-6 h-6 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                </div>
                <div>
                    <p class="text-2xl font-black text-slate-800">{{ App\Models\LokasiAbsensi::where('aktif', true)->count() }}</p>
                    <p class="text-xs text-slate-500 font-bold uppercase">Aktif</p>
                </div>
            </div>
        </div>
        <div class="bg-white rounded-2xl p-5 border border-slate-100 shadow-sm">
            <div class="flex items-center gap-4">
                <div class="w-12 h-12 bg-rose-100 rounded-xl flex items-center justify-center">
                    <svg class="w-6 h-6 text-rose-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18.364 18.364A9 9 0 005.636 5.636m12.728 12.728A9 9 0 015.636 5.636m12.728 12.728L5.636 5.636"/></svg>
                </div>
                <div>
                    <p class="text-2xl font-black text-slate-800">{{ App\Models\LokasiAbsensi::where('aktif', false)->count() }}</p>
                    <p class="text-xs text-slate-500 font-bold uppercase">Nonaktif</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Data Table -->
    <div class="bg-white rounded-3xl shadow-sm border border-slate-100 overflow-hidden">
        @if($lokasiList->count() > 0)
            <div class="overflow-x-auto">
                <table class="w-full">
                    <thead class="bg-slate-50 border-b border-slate-100">
                        <tr>
                            <th class="px-6 py-4 text-left text-xs font-black text-slate-500 uppercase tracking-wider">Lokasi</th>
                            <th class="px-6 py-4 text-left text-xs font-black text-slate-500 uppercase tracking-wider">Koordinat</th>
                            <th class="px-6 py-4 text-left text-xs font-black text-slate-500 uppercase tracking-wider">Radius</th>
                            <th class="px-6 py-4 text-left text-xs font-black text-slate-500 uppercase tracking-wider">Pengaturan</th>
                            <th class="px-6 py-4 text-center text-xs font-black text-slate-500 uppercase tracking-wider">Status</th>
                            <th class="px-6 py-4 text-center text-xs font-black text-slate-500 uppercase tracking-wider">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @foreach($lokasiList as $lokasi)
                            <tr class="hover:bg-slate-50 transition-colors">
                                <td class="px-6 py-4">
                                    <div>
                                        <p class="font-bold text-slate-800">{{ $lokasi->nama }}</p>
                                        <p class="text-xs text-slate-500 mt-1">{{ Str::limit($lokasi->alamat, 50) }}</p>
                                    </div>
                                </td>
                                <td class="px-6 py-4">
                                    <code class="text-xs bg-slate-100 px-2 py-1 rounded-lg font-mono">{{ $lokasi->latitude }}, {{ $lokasi->longitude }}</code>
                                </td>
                                <td class="px-6 py-4">
                                    <span class="font-bold text-indigo-600">{{ $lokasi->radius }}m</span>
                                </td>
                                <td class="px-6 py-4">
                                    <div class="flex flex-col gap-1">
                                        @if($lokasi->jam_buka || $lokasi->jam_tutup)
                                            <span class="text-xs font-bold text-amber-600 bg-amber-50 px-2 py-1 rounded-md inline-block w-fit">
                                                ⏱ {{ $lokasi->jam_buka ? $lokasi->jam_buka->format('H:i') : 'Bebas' }} - {{ $lokasi->jam_tutup ? $lokasi->jam_tutup->format('H:i') : 'Bebas' }}
                                            </span>
                                        @else
                                            <span class="text-xs font-bold text-slate-500 bg-slate-100 px-2 py-1 rounded-md inline-block w-fit">⏱ 24 Jam</span>
                                        @endif
                                        
                                        @if($lokasi->berlaku_semua_unit)
                                            <span class="text-xs font-bold text-emerald-600 bg-emerald-50 px-2 py-1 rounded-md inline-block w-fit">🏢 Semua Unit</span>
                                        @else
                                            <span class="text-xs font-bold text-purple-600 bg-purple-50 px-2 py-1 rounded-md inline-block w-fit" title="{{ $lokasi->unitKerja->pluck('nama')->implode(', ') }}">
                                                🏢 {{ $lokasi->unitKerja->count() }} Unit Khusus
                                            </span>
                                        @endif
                                    </div>
                                </td>
                                <td class="px-6 py-4 text-center">
                                    <button wire:click="toggleAktif('{{ $lokasi->id }}')" class="px-3 py-1 rounded-full text-xs font-bold transition-all {{ $lokasi->aktif ? 'bg-emerald-100 text-emerald-700' : 'bg-slate-100 text-slate-500' }}">
                                        {{ $lokasi->aktif ? 'Aktif' : 'Nonaktif' }}
                                    </button>
                                </td>
                                <td class="px-6 py-4 text-center">
                                    <div class="flex items-center justify-center gap-2">
                                        <button wire:click="edit('{{ $lokasi->id }}')" class="p-2 rounded-lg hover:bg-indigo-50 text-indigo-600 transition-all" title="Edit">
                                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                                        </button>
                                        <button wire:click="delete('{{ $lokasi->id }}')" wire:confirm="Yakin ingin menghapus lokasi ini?" class="p-2 rounded-lg hover:bg-rose-50 text-rose-600 transition-all" title="Hapus">
                                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                        </button>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            <div class="px-6 py-4 border-t border-slate-100">
                {{ $lokasiList->links() }}
            </div>
        @else
            <div class="py-16 text-center">
                <svg class="w-16 h-16 text-slate-200 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/></svg>
                <p class="text-slate-400 font-bold">Belum ada lokasi absensi.</p>
                <p class="text-slate-400 text-sm mt-1">Klik tombol "Tambah Lokasi" untuk menambahkan.</p>
            </div>
        @endif
    </div>

    <!-- Modal -->
    @if($showModal)
    <div class="fixed inset-0 z-50 overflow-y-auto" wire:keydown.escape="closeModal">
        <div class="min-h-screen px-4 flex items-center justify-center">
            <div class="fixed inset-0 bg-black/50 backdrop-blur-sm transition-opacity" wire:click="closeModal"></div>
            
            <div class="relative bg-white rounded-3xl shadow-2xl w-full max-w-2xl max-h-[90vh] overflow-y-auto">
                <!-- Modal Header -->
                <div class="sticky top-0 bg-white border-b border-slate-100 px-6 py-4 rounded-t-3xl z-10">
                    <div class="flex items-center justify-between">
                        <h2 class="text-xl font-black text-slate-800">{{ $editMode ? 'Edit Lokasi' : 'Tambah Lokasi Baru' }}</h2>
                        <button wire:click="closeModal" class="p-2 rounded-lg hover:bg-slate-100 transition-all">
                            <svg class="w-5 h-5 text-slate-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                        </button>
                    </div>
                </div>

                <!-- Modal Body -->
                <div class="p-6 space-y-6">
                    <!-- Map -->
                    <div class="rounded-2xl overflow-hidden border-2 border-slate-200" style="height: 300px;">
                        <div id="lokasi-map" class="w-full h-full" wire:ignore></div>
                    </div>

                    <div class="bg-amber-50 border border-amber-200 rounded-xl p-4">
                        <p class="text-amber-800 text-xs font-medium">
                            <strong>💡 Tips:</strong> Klik pada peta untuk menentukan lokasi, atau geser marker ke posisi yang diinginkan.
                        </p>
                    </div>

                    <!-- Form -->
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div class="sm:col-span-2">
                            <label class="block text-xs font-black text-slate-500 uppercase tracking-widest mb-2">Nama Lokasi *</label>
                            <input type="text" wire:model="nama" class="w-full bg-slate-50 border-0 rounded-xl px-4 py-3 focus:ring-2 focus:ring-indigo-500" placeholder="Contoh: Kampus 1 - Bangkinang">
                            @error('nama') <span class="text-rose-500 text-xs font-bold">{{ $message }}</span> @enderror
                        </div>

                        <div class="sm:col-span-2">
                            <label class="block text-xs font-black text-slate-500 uppercase tracking-widest mb-2">Alamat</label>
                            <textarea wire:model="alamat" rows="2" class="w-full bg-slate-50 border-0 rounded-xl px-4 py-3 focus:ring-2 focus:ring-indigo-500" placeholder="Alamat lengkap lokasi"></textarea>
                        </div>

                        <div>
                            <label class="block text-xs font-black text-slate-500 uppercase tracking-widest mb-2">Latitude *</label>
                            <input type="text" wire:model.live="latitude" id="lat-input" class="w-full bg-slate-50 border-0 rounded-xl px-4 py-3 font-mono focus:ring-2 focus:ring-indigo-500" placeholder="0.000000">
                            @error('latitude') <span class="text-rose-500 text-xs font-bold">{{ $message }}</span> @enderror
                        </div>

                        <div>
                            <label class="block text-xs font-black text-slate-500 uppercase tracking-widest mb-2">Longitude *</label>
                            <input type="text" wire:model.live="longitude" id="lng-input" class="w-full bg-slate-50 border-0 rounded-xl px-4 py-3 font-mono focus:ring-2 focus:ring-indigo-500" placeholder="101.000000">
                            @error('longitude') <span class="text-rose-500 text-xs font-bold">{{ $message }}</span> @enderror
                        </div>

                        <div>
                            <label class="block text-xs font-black text-slate-500 uppercase tracking-widest mb-2 flex justify-between">
                                Radius (meter)
                                <span class="text-indigo-600 font-black">{{ $radius }}m</span>
                            </label>
                            <input type="range" wire:model.live="radius" min="10" max="1000" step="10" class="w-full h-2 bg-slate-100 rounded-lg appearance-none cursor-pointer accent-indigo-600">
                        </div>

                        <div>
                            <label class="block text-xs font-black text-slate-500 uppercase tracking-widest mb-2">Urutan</label>
                            <input type="number" wire:model="urutan" class="w-full bg-slate-50 border-0 rounded-xl px-4 py-3 focus:ring-2 focus:ring-indigo-500" placeholder="0">
                        </div>

                        <div class="sm:col-span-2 border-t border-slate-100 pt-4 mt-2">
                            <h4 class="text-sm font-black text-slate-800 uppercase tracking-widest mb-4">Pengaturan Lanjutan</h4>
                        </div>

                        <div>
                            <label class="block text-xs font-black text-slate-500 uppercase tracking-widest mb-2">Jam Buka (Opsional)</label>
                            <input type="time" wire:model="jam_buka" class="w-full bg-slate-50 border-0 rounded-xl px-4 py-3 focus:ring-2 focus:ring-indigo-500">
                            @error('jam_buka') <span class="text-rose-500 text-xs font-bold">{{ $message }}</span> @enderror
                        </div>

                        <div>
                            <label class="block text-xs font-black text-slate-500 uppercase tracking-widest mb-2">Jam Tutup (Opsional)</label>
                            <input type="time" wire:model="jam_tutup" class="w-full bg-slate-50 border-0 rounded-xl px-4 py-3 focus:ring-2 focus:ring-indigo-500">
                            @error('jam_tutup') <span class="text-rose-500 text-xs font-bold">{{ $message }}</span> @enderror
                        </div>

                        <div class="sm:col-span-2">
                            <label class="flex items-center gap-3 cursor-pointer">
                                <input type="checkbox" wire:model.live="berlaku_semua_unit" class="w-5 h-5 text-indigo-600 rounded border-slate-300 focus:ring-indigo-500">
                                <span class="text-sm font-bold text-slate-700">Berlaku untuk semua Unit Kerja</span>
                            </label>
                        </div>

                        @if(!$berlaku_semua_unit)
                        <div class="sm:col-span-2">
                            <label class="block text-xs font-black text-slate-500 uppercase tracking-widest mb-2">Pilih Unit Kerja Spesifik *</label>
                            <div class="bg-slate-50 border border-slate-200 rounded-xl p-4 max-h-48 overflow-y-auto custom-scrollbar">
                                <div class="space-y-2">
                                    @foreach($unitKerjaList as $unit)
                                    <label class="flex items-center gap-3 cursor-pointer">
                                        <input type="checkbox" wire:model="selectedUnits" value="{{ $unit->id }}" class="w-4 h-4 text-indigo-600 rounded border-slate-300 focus:ring-indigo-500">
                                        <span class="text-sm font-medium text-slate-700">{{ $unit->nama }}</span>
                                    </label>
                                    @endforeach
                                </div>
                            </div>
                            @error('selectedUnits') <span class="text-rose-500 text-xs font-bold">{{ $message }}</span> @enderror
                        </div>
                        @endif

                        <div class="sm:col-span-2 pt-2 border-t border-slate-100">
                            <label class="flex items-center gap-3 cursor-pointer">
                                <input type="checkbox" wire:model="aktif" class="w-5 h-5 text-emerald-500 rounded border-slate-300 focus:ring-emerald-500">
                                <span class="text-sm font-bold text-slate-700">Lokasi Aktif</span>
                            </label>
                        </div>
                    </div>
                </div>

                <!-- Modal Footer -->
                <div class="sticky bottom-0 bg-white border-t border-slate-100 px-6 py-4 rounded-b-3xl z-10">
                    <div class="flex items-center justify-end gap-3">
                        <button wire:click="closeModal" class="px-6 py-3 bg-slate-100 text-slate-700 font-bold rounded-xl hover:bg-slate-200 transition-all">
                            Batal
                        </button>
                        <button wire:click="save" class="px-6 py-3 bg-indigo-600 text-white font-bold rounded-xl hover:bg-indigo-700 transition-all shadow-lg shadow-indigo-600/20">
                            {{ $editMode ? 'Simpan Perubahan' : 'Tambah Lokasi' }}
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
        document.addEventListener('livewire:navigated', () => {
            initLokasiMap();
        });

        let lokasiMap, lokasiMarker, lokasiCircle;

        function initLokasiMap() {
            const mapEl = document.getElementById('lokasi-map');
            if (!mapEl || lokasiMap) return;

            const lat = @js($latitude) || 0.334463;
            const lng = @js($longitude) || 101.025305;
            const radius = @js($radius) || 200;

            lokasiMap = L.map('lokasi-map').setView([lat, lng], 15);

            L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                attribution: '&copy; OpenStreetMap contributors'
            }).addTo(lokasiMap);

            lokasiMarker = L.marker([lat, lng], { draggable: true }).addTo(lokasiMap);
            
            lokasiCircle = L.circle([lat, lng], {
                color: '#4f46e5',
                fillColor: '#4f46e5',
                fillOpacity: 0.2,
                radius: radius
            }).addTo(lokasiMap);

            // Marker drag event
            lokasiMarker.on('dragend', function(e) {
                const pos = lokasiMarker.getLatLng();
                lokasiCircle.setLatLng(pos);
                updateFormInputs(pos.lat, pos.lng);
            });

            // Map click event
            lokasiMap.on('click', function(e) {
                lokasiMarker.setLatLng(e.latlng);
                lokasiCircle.setLatLng(e.latlng);
                updateFormInputs(e.latlng.lat, e.latlng.lng);
            });
        }

        function updateFormInputs(lat, lng) {
            const latInput = document.getElementById('lat-input');
            const lngInput = document.getElementById('lng-input');
            if (latInput) latInput.value = lat.toFixed(8);
            if (lngInput) lngInput.value = lng.toFixed(8);
            
            // Trigger Livewire update
            @this.set('latitude', lat.toFixed(8));
            @this.set('longitude', lng.toFixed(8));
        }

        // Watch for radius changes
        document.addEventListener('livewire:init', () => {
            Livewire.hook('commit', ({ component, succeed }) => {
                succeed(() => {
                    if (component.name === 'dashboard.master-data.lokasi-absensi' && lokasiCircle) {
                        lokasiCircle.setRadius(component.snapshot.data.radius);
                    }
                })
            })
        })

        // Initialize on modal open
        const observer = new MutationObserver(() => {
            const mapEl = document.getElementById('lokasi-map');
            if (mapEl && !lokasiMap) {
                setTimeout(initLokasiMap, 100);
            }
        });
        
        observer.observe(document.body, { childList: true, subtree: true });
    </script>

    <style>
        #lokasi-map { cursor: crosshair; }
    </style>
    @endif
</div>
