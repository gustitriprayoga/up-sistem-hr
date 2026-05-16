<div class="animate-fade-in-up pb-20" x-data="{
    showModal: false, 
    fileUrl: '', 
    fileType: '',
    openFile(url) {
        this.fileUrl = url;
        const ext = url.split('.').pop().toLowerCase();
        if (['jpg', 'jpeg', 'png', 'webp', 'gif'].includes(ext)) {
            this.fileType = 'image';
        } else if (ext === 'pdf') {
            this.fileType = 'pdf';
        } else {
            this.fileType = 'other';
        }
        this.showModal = true;
        document.body.classList.add('overflow-hidden');
    },
    closeModal() {
        this.showModal = false;
        document.body.classList.remove('overflow-hidden');
    }
}">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        document.addEventListener('livewire:initialized', () => {
             @this.on('alert', (event) => {
                 Swal.fire({
                     icon: event[0].type,
                     title: event[0].type === 'success' ? 'Berhasil!' : 'Gagal!',
                     text: event[0].message,
                     confirmButtonColor: '#4f46e5'
                 });
             });
        });

        function confirmDelete(model, id) {
            Swal.fire({
                title: 'Hapus data?',
                text: "Data yang dihapus tidak dapat dikembalikan!",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#4f46e5',
                cancelButtonColor: '#ef4444',
                confirmButtonText: 'Ya, hapus!',
                cancelButtonText: 'Batal'
            }).then((result) => {
                if (result.isConfirmed) {
                    @this.call('deleteData', model, id);
                }
            })
        }
    </script>

    <div class="mb-8 flex flex-col md:flex-row md:items-center justify-between gap-4">
        <div>
            <div class="flex items-center gap-2 text-slate-400 mb-2">
                <a href="{{ route('profil.detail') }}" class="hover:text-indigo-600 transition">Detail Profil</a>
                <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="9 18 15 12 9 6"></polyline></svg>
                <span class="text-slate-600 font-bold">Kelola Riwayat</span>
            </div>
            <h2 class="text-3xl font-black text-slate-800 tracking-tight">Manajemen Riwayat & Keluarga</h2>
        </div>
        <div>
            <a href="{{ route('profil.detail') }}" class="px-5 py-2.5 bg-white border border-slate-200 text-slate-600 font-bold rounded-xl hover:bg-slate-50 transition flex items-center gap-2 text-sm shadow-sm">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><line x1="19" y1="12" x2="5" y2="12"></line><polyline points="12 19 5 12 12 5"></polyline></svg>
                Kembali ke Detail
            </a>
        </div>
    </div>

    <!-- Tabs Navigation -->
    <div class="flex overflow-x-auto pb-4 mb-8 gap-2 no-scrollbar">
        @foreach([
            'pendidikan' => 'Pendidikan', 
            'jabatan' => 'Jabatan', 
            'golongan' => 'Golongan', 
            'keluarga' => 'Keluarga', 
            'kontak' => 'Kontak Darurat',
            'sertifikasi' => 'Sertifikasi',
            'organisasi' => 'Organisasi',
            'penghargaan' => 'Penghargaan'
        ] as $key => $label)
            <button type="button" 
                class="px-6 py-3 rounded-2xl font-bold transition-all whitespace-nowrap {{ $activeTab == $key ? 'bg-indigo-600 text-white shadow-lg shadow-indigo-200' : 'bg-white text-slate-500 border border-slate-100 hover:bg-slate-50' }}">
                {{ $label }}
            </button>
        @endforeach
    </div>

    <!-- Main Content -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">

        <!-- List Column -->
        <div class="lg:col-span-2 space-y-6">
            <div class="bg-white rounded-3xl shadow-sm border border-slate-100 overflow-hidden">
                <div class="p-6 border-b border-slate-50 flex justify-between items-center">
                    <h3 class="font-bold text-slate-800 capitalize">Daftar {{ $activeTab }}</h3>
                    <button wire:click="$set('isAdding', true)" class="px-4 py-2 bg-indigo-50 text-indigo-600 text-xs font-bold rounded-xl hover:bg-indigo-100 transition flex items-center gap-2">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3"><line x1="12" y1="5" x2="12" y2="19"></line><line x1="5" y1="12" x2="19" y2="12"></line></svg>
                        Tambah Baru
                    </button>
                </div>

                <div class="divide-y divide-slate-50">
                    @if($activeTab == 'pendidikan')
                        @forelse($listRiwayatPendidikan as $item)
                            <div class="p-6 hover:bg-slate-50/50 transition flex justify-between items-start">
                                <div>
                                    <h4 class="font-bold text-slate-800">{{ $item->nama_institusi }}</h4>
                                    <p class="text-sm text-slate-500">{{ $item->jurusan }} ({{ $item->gelar }})</p>
                                    <div class="mt-2 flex gap-4 text-xs font-medium text-slate-400">
                                        <span>Masuk: {{ $item->tahun_masuk ?? '-' }}</span>
                                        <span>Lulus: {{ $item->tahun_lulus ?? '-' }}</span>
                                        <span>IPK: {{ $item->ipk ?? '-' }}</span>
                                        @if($item->pendidikan_terakhir) <span class="bg-indigo-100 text-indigo-600 px-2 rounded-full text-[10px] py-0.5">Pendidikan Terakhir</span> @endif
                                    </div>
                                </div>
                                <div class="flex gap-2">
                                    @if($item->ijazah_file)
                                        <button type="button" @click="openFile('{{ Storage::url($item->ijazah_file) }}')" class="p-2 text-indigo-400 hover:text-indigo-600 transition" title="Lihat Ijazah"><svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M13 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V9z"></path><polyline points="13 2 13 9 20 9"></polyline></svg></button>
                                    @endif
                                    <button wire:click="editPendidikan('{{ $item->id }}')" class="p-2 text-slate-400 hover:text-indigo-600 transition"><svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"></path><path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"></path></svg></button>
                                    <button onclick="confirmDelete('RiwayatPendidikan', '{{ $item->id }}')" class="p-2 text-slate-400 hover:text-red-600 transition"><svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="3 6 5 3 21 3 21 6"></polyline><path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"></path></svg></button>
                                </div>
                            </div>
                        @empty
                            <div class="p-10 text-center text-slate-400 italic text-sm">Belum ada data riwayat pendidikan.</div>
                        @endforelse
                    @elseif($activeTab == 'jabatan')
                         @forelse($listRiwayatJabatan as $item)
                            <div class="p-6 hover:bg-slate-50/50 transition flex justify-between items-start">
                                <div>
                                    <h4 class="font-bold text-slate-800">{{ $item->jabatan->nama ?? '-' }}</h4>
                                    <p class="text-sm text-slate-500">{{ $item->unit_kerja_non_akademik ?? $item->fakultas->nama ?? '-' }}</p>
                                    <p class="text-xs text-slate-400 mt-1">{{ \Carbon\Carbon::parse($item->tanggal_mulai)->format('d M Y') }} - {{ $item->tanggal_selesai ? \Carbon\Carbon::parse($item->tanggal_selesai)->format('d M Y') : 'Sekarang' }}</p>
                                    @if($item->no_sk) <p class="text-[10px] text-slate-300 mt-1 uppercase font-bold tracking-wider">SK: {{ $item->no_sk }}</p> @endif
                                </div>
                                <div class="flex gap-2">
                                    @if($item->file_sk)
                                        <button type="button" @click="openFile('{{ Storage::url($item->file_sk) }}')" class="p-2 text-indigo-400 hover:text-indigo-600 transition" title="Lihat SK"><svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M13 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V9z"></path><polyline points="13 2 13 9 20 9"></polyline></svg></button>
                                    @endif
                                    <button wire:click="editJabatan('{{ $item->id }}')" class="p-2 text-slate-400 hover:text-indigo-600 transition"><svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"></path><path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"></path></svg></button>
                                    <button onclick="confirmDelete('RiwayatJabatan', '{{ $item->id }}')" class="p-2 text-slate-400 hover:text-red-600 transition"><svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="3 6 5 3 21 3 21 6"></polyline><path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"></path></svg></button>
                                </div>
                            </div>
                        @empty
                            <div class="p-10 text-center text-slate-400 italic text-sm">Belum ada data riwayat jabatan.</div>
                        @endforelse
                    @elseif($activeTab == 'golongan')
                         @forelse($listRiwayatGolongan as $item)
                            <div class="p-6 hover:bg-slate-50/50 transition flex justify-between items-start">
                                <div>
                                    <h4 class="font-bold text-slate-800">{{ $item->golongan->nama }}</h4>
                                    <p class="text-sm text-slate-500 capitalize">{{ $item->jenis_kenaikan }}</p>
                                    <p class="text-xs text-slate-400 mt-1">TMT: {{ \Carbon\Carbon::parse($item->tanggal_mulai)->translatedFormat('d F Y') }}</p>
                                </div>
                                <div class="flex gap-2">
                                    @if($item->file_sk)
                                        <button type="button" @click="openFile('{{ Storage::url($item->file_sk) }}')" class="p-2 text-indigo-400 hover:text-indigo-600 transition" title="Lihat SK"><svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M13 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V9z"></path><polyline points="13 2 13 9 20 9"></polyline></svg></button>
                                    @endif
                                    <button wire:click="editGolongan('{{ $item->id }}')" class="p-2 text-slate-400 hover:text-indigo-600 transition"><svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"></path><path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"></path></svg></button>
                                    <button onclick="confirmDelete('RiwayatGolongan', '{{ $item->id }}')" class="p-2 text-slate-400 hover:text-red-600 transition"><svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="3 6 5 3 21 3 21 6"></polyline><path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"></path></svg></button>
                                </div>
                            </div>
                        @empty
                            <div class="p-10 text-center text-slate-400 italic text-sm">Belum ada data riwayat golongan.</div>
                        @endforelse
                    @elseif($activeTab == 'keluarga')
                         @forelse($listKeluarga as $item)
                            <div class="p-6 hover:bg-slate-50/50 transition flex justify-between items-start">
                                <div>
                                    <div class="flex items-center gap-2">
                                        <h4 class="font-bold text-slate-800">{{ $item->nama }}</h4>
                                        @if($item->tanggungan) <span class="bg-emerald-50 text-emerald-600 text-[10px] px-2 py-0.5 rounded-full font-bold">Tanggungan</span> @endif
                                    </div>
                                    <p class="text-sm text-slate-500 capitalize">{{ str_replace('_', ' ', $item->hubungan) }} ({{ $item->jenis_kelamin }})</p>
                                    <p class="text-xs text-slate-400 mt-1">Lahir: {{ $item->tanggal_lahir ? \Carbon\Carbon::parse($item->tanggal_lahir)->translatedFormat('d F Y') : '-' }}</p>
                                    @if($item->nik) <p class="text-[10px] text-slate-300 mt-1 uppercase font-bold tracking-wider">NIK: {{ $item->nik }}</p> @endif
                                </div>
                                <div class="flex gap-2">
                                    <button wire:click="editKeluarga('{{ $item->id }}')" class="p-2 text-slate-400 hover:text-indigo-600 transition"><svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"></path><path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"></path></svg></button>
                                    <button onclick="confirmDelete('KeluargaUser', '{{ $item->id }}')" class="p-2 text-slate-400 hover:text-red-600 transition"><svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="3 6 5 3 21 3 21 6"></polyline><path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"></path></svg></button>
                                </div>
                            </div>
                        @empty
                            <div class="p-10 text-center text-slate-400 italic text-sm">Belum ada data keluarga.</div>
                        @endforelse
                    @elseif($activeTab == 'kontak')
                         @forelse($listKontak as $item)
                            <div class="p-6 hover:bg-slate-50/50 transition flex justify-between items-start">
                                <div>
                                    <h4 class="font-bold text-slate-800">{{ $item->nama }}</h4>
                                    <div class="flex items-center gap-2">
                                        <p class="text-sm text-slate-500">{{ $item->no_hp }}</p>
                                        <a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', $item->no_hp) }}" target="_blank" class="text-emerald-600 hover:text-emerald-700 transition" title="Hubungi via WhatsApp">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 11.5a8.38 8.38 0 0 1-.9 3.8 8.5 8.5 0 0 1-7.6 4.7 8.38 8.38 0 0 1-3.8-.9L3 21l1.9-5.7a8.38 8.38 0 0 1-.9-3.8 8.5 8.5 0 0 1 4.7-7.6 8.38 8.38 0 0 1 3.8-.9h.5a8.48 8.48 0 0 1 8 8v.5z"></path></svg>
                                        </a>
                                        <span class="text-xs text-slate-400">({{ $item->hubungan }})</span>
                                    </div>
                                    @if($item->alamat) <p class="text-xs text-slate-400 mt-1 italic">{{ $item->alamat }}</p> @endif
                                </div>
                                <div class="flex gap-2">
                                    <button wire:click="editKontak('{{ $item->id }}')" class="p-2 text-slate-400 hover:text-indigo-600 transition"><svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"></path><path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"></path></svg></button>
                                    <button onclick="confirmDelete('KontakDaruratUser', '{{ $item->id }}')" class="p-2 text-slate-400 hover:text-red-600 transition"><svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="3 6 5 3 21 3 21 6"></polyline><path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"></path></svg></button>
                                </div>
                            </div>
                        @empty
                            <div class="p-10 text-center text-slate-400 italic text-sm">Belum ada data kontak darurat.</div>
                        @endforelse
                    @elseif($activeTab == 'sertifikasi')
                         @forelse($listSertifikasi as $item)
                            <div class="p-6 hover:bg-slate-50/50 transition flex justify-between items-start">
                                <div>
                                    <h4 class="font-bold text-slate-800">{{ $item->nama_sertifikasi }}</h4>
                                    <p class="text-sm text-slate-500">{{ $item->penerbit }}</p>
                                    <p class="text-xs text-slate-400 mt-1">Terbit: {{ $item->tanggal_terbit ? \Carbon\Carbon::parse($item->tanggal_terbit)->translatedFormat('d M Y') : '-' }}</p>
                                </div>
                                <div class="flex gap-2">
                                    @if($item->file_sertifikat)
                                        <button type="button" @click="openFile('{{ Storage::url($item->file_sertifikat) }}')" class="p-2 text-indigo-400 hover:text-indigo-600 transition" title="Lihat Sertifikat"><svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M13 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V9z"></path><polyline points="13 2 13 9 20 9"></polyline></svg></button>
                                    @endif
                                    <button wire:click="editSertifikasi('{{ $item->id }}')" class="p-2 text-slate-400 hover:text-indigo-600 transition"><svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"></path><path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"></path></svg></button>
                                    <button onclick="confirmDelete('RiwayatSertifikasi', '{{ $item->id }}')" class="p-2 text-slate-400 hover:text-red-600 transition"><svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="3 6 5 3 21 3 21 6"></polyline><path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"></path></svg></button>
                                </div>
                            </div>
                        @empty
                            <div class="p-10 text-center text-slate-400 italic text-sm">Belum ada data sertifikasi.</div>
                        @endforelse
                    @elseif($activeTab == 'organisasi')
                         @forelse($listOrganisasi as $item)
                            <div class="p-6 hover:bg-slate-50/50 transition flex justify-between items-start">
                                <div>
                                    <h4 class="font-bold text-slate-800">{{ $item->nama_organisasi }}</h4>
                                    <p class="text-sm text-slate-500">{{ $item->jabatan }}</p>
                                    <p class="text-xs text-slate-400 mt-1">{{ \Carbon\Carbon::parse($item->tanggal_mulai)->format('d M Y') }} - {{ $item->tanggal_selesai ? \Carbon\Carbon::parse($item->tanggal_selesai)->format('d M Y') : 'Sekarang' }}</p>
                                </div>
                                <div class="flex gap-2">
                                    <button wire:click="editOrganisasi('{{ $item->id }}')" class="p-2 text-slate-400 hover:text-indigo-600 transition"><svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"></path><path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"></path></svg></button>
                                    <button onclick="confirmDelete('RiwayatOrganisasi', '{{ $item->id }}')" class="p-2 text-slate-400 hover:text-red-600 transition"><svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="3 6 5 3 21 3 21 6"></polyline><path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"></path></svg></button>
                                </div>
                            </div>
                        @empty
                            <div class="p-10 text-center text-slate-400 italic text-sm">Belum ada data organisasi.</div>
                        @endforelse
                    @elseif($activeTab == 'penghargaan')
                         @forelse($listPenghargaan as $item)
                            <div class="p-6 hover:bg-slate-50/50 transition flex justify-between items-start">
                                <div>
                                    <h4 class="font-bold text-slate-800">{{ $item->nama }}</h4>
                                    <p class="text-sm text-slate-500">{{ $item->pemberi }} ({{ $item->jenis }})</p>
                                    <p class="text-xs text-slate-400 mt-1">Tanggal: {{ $item->tanggal ? \Carbon\Carbon::parse($item->tanggal)->translatedFormat('d M Y') : '-' }}</p>
                                </div>
                                <div class="flex gap-2">
                                    @if($item->file_sk)
                                        <button type="button" @click="openFile('{{ Storage::url($item->file_sk) }}')" class="p-2 text-indigo-400 hover:text-indigo-600 transition" title="Lihat Bukti"><svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M13 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V9z"></path><polyline points="13 2 13 9 20 9"></polyline></svg></button>
                                    @endif
                                    <button wire:click="editPenghargaan('{{ $item->id }}')" class="p-2 text-slate-400 hover:text-indigo-600 transition"><svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"></path><path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"></path></svg></button>
                                    <button onclick="confirmDelete('Penghargaan', '{{ $item->id }}')" class="p-2 text-slate-400 hover:text-red-600 transition"><svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="3 6 5 3 21 3 21 6"></polyline><path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"></path></svg></button>
                                </div>
                            </div>
                        @empty
                            <div class="p-10 text-center text-slate-400 italic text-sm">Belum ada data penghargaan.</div>
                        @endforelse
                    @endif
                </div>
            </div>
        </div>

        <!-- Form Column -->
        <div class="lg:col-span-1">
            @if($isAdding)
                <div class="bg-white rounded-3xl shadow-xl border border-slate-100 p-8 sticky top-8">
                    <div class="flex items-center justify-between mb-6">
                        <h3 class="font-black text-slate-800">{{ $editingId ? 'Edit' : 'Tambah' }} {{ ucfirst($activeTab) }}</h3>
                        <button wire:click="resetForm" class="text-slate-400 hover:text-slate-600"><svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="18" y1="6" x2="6" y2="18"></line><line x1="6" y1="6" x2="18" y2="18"></line></svg></button>
                    </div>

                    <div class="space-y-4">
                        @if($activeTab == 'pendidikan')
                            <div>
                                <label class="block text-xs font-bold text-slate-400 uppercase tracking-widest mb-2">Jenjang</label>
                                <select wire:model="pendidikan_id" class="w-full px-4 py-3 rounded-xl bg-slate-50 border border-slate-200">
                                    <option value="">Pilih Jenjang</option>
                                    @foreach($pendidikans as $p) <option value="{{ $p->id }}">{{ $p->nama }}</option> @endforeach
                                </select>
                            </div>
                            <div>
                                <label class="block text-xs font-bold text-slate-400 uppercase tracking-widest mb-2">Nama Institusi</label>
                                <input wire:model="nama_institusi" type="text" class="w-full px-4 py-3 rounded-xl bg-slate-50 border border-slate-200">
                            </div>
                            <div>
                                <label class="block text-xs font-bold text-slate-400 uppercase tracking-widest mb-2">Jurusan</label>
                                <input wire:model="jurusan" type="text" class="w-full px-4 py-3 rounded-xl bg-slate-50 border border-slate-200">
                            </div>
                            <div>
                                <label class="block text-xs font-bold text-slate-400 uppercase tracking-widest mb-2">Gelar</label>
                                <input wire:model="gelar" type="text" class="w-full px-4 py-3 rounded-xl bg-slate-50 border border-slate-200">
                            </div>
                            <div class="grid grid-cols-2 gap-4">
                                <div>
                                    <label class="block text-[10px] font-bold text-slate-400 uppercase mb-1">Thn Masuk</label>
                                    <input wire:model="tahun_masuk" type="number" class="w-full px-4 py-3 rounded-xl bg-slate-50 border border-slate-200">
                                </div>
                                <div>
                                    <label class="block text-[10px] font-bold text-slate-400 uppercase mb-1">Thn Lulus</label>
                                    <input wire:model="tahun_lulus" type="number" class="w-full px-4 py-3 rounded-xl bg-slate-50 border border-slate-200">
                                </div>
                            </div>
                            <div>
                                <label class="block text-xs font-bold text-slate-400 uppercase tracking-widest mb-2">IPK</label>
                                <input wire:model="ipk" type="text" placeholder="0.00" class="w-full px-4 py-3 rounded-xl bg-slate-50 border border-slate-200">
                            </div>
                            <div class="flex items-center gap-3 bg-slate-50 p-4 rounded-xl border border-slate-100">
                                <input type="checkbox" wire:model="pendidikan_terakhir" id="pend_terakhir" class="w-5 h-5 rounded border-slate-300 text-indigo-600 focus:ring-indigo-500">
                                <label for="pend_terakhir" class="text-sm font-bold text-slate-600">Pendidikan Terakhir?</label>
                            </div>

                        @elseif($activeTab == 'jabatan')
                            <div>
                                <label class="block text-xs font-bold text-slate-400 uppercase tracking-widest mb-2">Jabatan</label>
                                <select wire:model="jabatan_id" class="w-full px-4 py-3 rounded-xl bg-slate-50 border border-slate-200">
                                    <option value="">Pilih Jabatan</option>
                                    @foreach($jabatans as $j) <option value="{{ $j->id }}">{{ $j->nama }}</option> @endforeach
                                </select>
                            </div>
                            <div>
                                <label class="block text-xs font-bold text-slate-400 uppercase tracking-widest mb-2">Fakultas (Opsional)</label>
                                <select wire:model="fakultas_id" class="w-full px-4 py-3 rounded-xl bg-slate-50 border border-slate-200">
                                    <option value="">Pilih Fakultas</option>
                                    @foreach($fakultases as $f) <option value="{{ $f->id }}">{{ $f->nama }}</option> @endforeach
                                </select>
                            </div>
                            <div>
                                <label class="block text-xs font-bold text-slate-400 uppercase tracking-widest mb-2">Prodi (Opsional)</label>
                                <select wire:model="prodi_id" class="w-full px-4 py-3 rounded-xl bg-slate-50 border border-slate-200">
                                    <option value="">Pilih Prodi</option>
                                    @foreach($prodis as $p) <option value="{{ $p->id }}">{{ $p->nama }}</option> @endforeach
                                </select>
                            </div>
                            <div>
                                <label class="block text-xs font-bold text-slate-400 uppercase tracking-widest mb-2">Unit Kerja (Non-Akademik)</label>
                                <input wire:model="unit_kerja_non_akademik" type="text" class="w-full px-4 py-3 rounded-xl bg-slate-50 border border-slate-200">
                            </div>
                            <div class="grid grid-cols-2 gap-4">
                                <div>
                                    <label class="block text-[10px] font-bold text-slate-400 uppercase mb-1">Tgl Mulai</label>
                                    <input wire:model="tanggal_mulai" type="date" class="w-full px-4 py-3 rounded-xl bg-slate-50 border border-slate-200">
                                </div>
                                <div>
                                    <label class="block text-[10px] font-bold text-slate-400 uppercase mb-1">Tgl Selesai</label>
                                    <input wire:model="tanggal_selesai" type="date" class="w-full px-4 py-3 rounded-xl bg-slate-50 border border-slate-200">
                                </div>
                            </div>
                            <div>
                                <label class="block text-xs font-bold text-slate-400 uppercase tracking-widest mb-2">Nomor SK</label>
                                <input wire:model="no_sk" type="text" class="w-full px-4 py-3 rounded-xl bg-slate-50 border border-slate-200">
                            </div>
                            <div>
                                <label class="block text-xs font-bold text-slate-400 uppercase tracking-widest mb-2">Tanggal SK</label>
                                <input wire:model="tanggal_sk" type="date" class="w-full px-4 py-3 rounded-xl bg-slate-50 border border-slate-200">
                            </div>
                            <textarea wire:model="keterangan" placeholder="Keterangan" class="w-full px-4 py-3 rounded-xl bg-slate-50 border border-slate-200"></textarea>

                        @elseif($activeTab == 'golongan')
                            <div>
                                <label class="block text-xs font-bold text-slate-400 uppercase tracking-widest mb-2">Golongan</label>
                                <select wire:model="golongan_id" class="w-full px-4 py-3 rounded-xl bg-slate-50 border border-slate-200">
                                    <option value="">Pilih Golongan</option>
                                    @foreach($golongans as $g) <option value="{{ $g->id }}">{{ $g->nama }}</option> @endforeach
                                </select>
                            </div>
                            <div>
                                <label class="block text-xs font-bold text-slate-400 uppercase tracking-widest mb-2">Jenis Kenaikan</label>
                                <select wire:model="jenis_kenaikan" class="w-full px-4 py-3 rounded-xl bg-slate-50 border border-slate-200">
                                    <option value="reguler">Reguler</option>
                                    <option value="pilihan">Pilihan</option>
                                    <option value="istimewa">Istimewa</option>
                                </select>
                            </div>
                            <div class="grid grid-cols-2 gap-4">
                                <div>
                                    <label class="block text-[10px] font-bold text-slate-400 uppercase mb-1">TMT Mulai</label>
                                    <input wire:model="tanggal_mulai" type="date" class="w-full px-4 py-3 rounded-xl bg-slate-50 border border-slate-200">
                                </div>
                                <div>
                                    <label class="block text-[10px] font-bold text-slate-400 uppercase mb-1">TMT Selesai</label>
                                    <input wire:model="tanggal_selesai" type="date" class="w-full px-4 py-3 rounded-xl bg-slate-50 border border-slate-200">
                                </div>
                            </div>
                            <div>
                                <label class="block text-xs font-bold text-slate-400 uppercase tracking-widest mb-2">Nomor SK</label>
                                <input wire:model="no_sk" type="text" class="w-full px-4 py-3 rounded-xl bg-slate-50 border border-slate-200">
                            </div>
                            <div>
                                <label class="block text-xs font-bold text-slate-400 uppercase tracking-widest mb-2">Tanggal SK</label>
                                <input wire:model="tanggal_sk" type="date" class="w-full px-4 py-3 rounded-xl bg-slate-50 border border-slate-200">
                            </div>

                        @elseif($activeTab == 'keluarga')
                            <div>
                                <label class="block text-xs font-bold text-slate-400 uppercase tracking-widest mb-2">Nama Lengkap</label>
                                <input wire:model="nama" type="text" class="w-full px-4 py-3 rounded-xl bg-slate-50 border border-slate-200">
                            </div>
                            <div>
                                <label class="block text-xs font-bold text-slate-400 uppercase tracking-widest mb-2">NIK (Opsional)</label>
                                <input wire:model="nik" type="text" class="w-full px-4 py-3 rounded-xl bg-slate-50 border border-slate-200">
                            </div>
                            <div>
                                <label class="block text-xs font-bold text-slate-400 uppercase tracking-widest mb-2">Hubungan</label>
                                <select wire:model="hubungan" class="w-full px-4 py-3 rounded-xl bg-slate-50 border border-slate-200">
                                    <option value="">Pilih Hubungan</option>
                                    <option value="suami">Suami</option>
                                    <option value="istri">Istri</option>
                                    <option value="anak">Anak</option>
                                    <option value="orang_tua">Orang Tua</option>
                                    <option value="mertua">Mertua</option>
                                </select>
                            </div>
                            <div>
                                <label class="block text-xs font-bold text-slate-400 uppercase tracking-widest mb-2">Jenis Kelamin</label>
                                <select wire:model="jenis_kelamin" class="w-full px-4 py-3 rounded-xl bg-slate-50 border border-slate-200">
                                    <option value="">Pilih Jenis Kelamin</option>
                                    <option value="L">Laki-laki</option>
                                    <option value="P">Perempuan</option>
                                </select>
                            </div>
                            <div>
                                <label class="block text-xs font-bold text-slate-400 uppercase tracking-widest mb-2">Tanggal Lahir</label>
                                <input wire:model="tanggal_lahir" type="date" class="w-full px-4 py-3 rounded-xl bg-slate-50 border border-slate-200">
                            </div>
                            <div>
                                <label class="block text-xs font-bold text-slate-400 uppercase tracking-widest mb-2">Pekerjaan</label>
                                <input wire:model="pekerjaan" type="text" class="w-full px-4 py-3 rounded-xl bg-slate-50 border border-slate-200">
                            </div>
                            <div class="flex items-center gap-3 bg-slate-50 p-4 rounded-xl border border-slate-100">
                                <input type="checkbox" wire:model="tanggungan" id="tanggungan" class="w-5 h-5 rounded border-slate-300 text-indigo-600 focus:ring-indigo-500">
                                <label for="tanggungan" class="text-sm font-bold text-slate-600">Menjadi Tanggungan?</label>
                            </div>

                        @elseif($activeTab == 'kontak')
                            <div>
                                <label class="block text-xs font-bold text-slate-400 uppercase tracking-widest mb-2">Nama Kontak</label>
                                <input wire:model="nama" type="text" class="w-full px-4 py-3 rounded-xl bg-slate-50 border border-slate-200">
                            </div>
                            <div>
                                <label class="block text-xs font-bold text-slate-400 uppercase tracking-widest mb-2">No HP</label>
                                <input wire:model="no_hp" type="text" class="w-full px-4 py-3 rounded-xl bg-slate-50 border border-slate-200">
                            </div>
                            <div>
                                <label class="block text-xs font-bold text-slate-400 uppercase tracking-widest mb-2">Hubungan</label>
                                <input wire:model="hubungan" type="text" placeholder="Misal: Ayah Kandung, Teman" class="w-full px-4 py-3 rounded-xl bg-slate-50 border border-slate-200">
                            </div>
                            <textarea wire:model="keterangan" placeholder="Alamat Lengkap" class="w-full px-4 py-3 rounded-xl bg-slate-50 border border-slate-200"></textarea>

                        @elseif($activeTab == 'sertifikasi')
                            <div>
                                <label class="block text-xs font-bold text-slate-400 uppercase tracking-widest mb-2">Nama Sertifikasi</label>
                                <input wire:model="nama" type="text" class="w-full px-4 py-3 rounded-xl bg-slate-50 border border-slate-200">
                            </div>
                            <div>
                                <label class="block text-xs font-bold text-slate-400 uppercase tracking-widest mb-2">Penerbit</label>
                                <input wire:model="penerbit" type="text" class="w-full px-4 py-3 rounded-xl bg-slate-50 border border-slate-200">
                            </div>
                            <div class="grid grid-cols-2 gap-4">
                                <div>
                                    <label class="block text-[10px] font-bold text-slate-400 uppercase mb-1">Tgl Terbit</label>
                                    <input wire:model="tanggal_terbit" type="date" class="w-full px-4 py-3 rounded-xl bg-slate-50 border border-slate-200">
                                </div>
                                <div>
                                    <label class="block text-[10px] font-bold text-slate-400 uppercase mb-1">Tgl Kadaluarsa</label>
                                    <input wire:model="tanggal_kadaluarsa" type="date" class="w-full px-4 py-3 rounded-xl bg-slate-50 border border-slate-200">
                                </div>
                            </div>
                            <div>
                                <label class="block text-xs font-bold text-slate-400 uppercase tracking-widest mb-2">Nomor Sertifikat</label>
                                <input wire:model="no_sertifikat" type="text" class="w-full px-4 py-3 rounded-xl bg-slate-50 border border-slate-200">
                            </div>

                        @elseif($activeTab == 'organisasi')
                            <div>
                                <label class="block text-xs font-bold text-slate-400 uppercase tracking-widest mb-2">Nama Organisasi</label>
                                <input wire:model="nama" type="text" class="w-full px-4 py-3 rounded-xl bg-slate-50 border border-slate-200">
                            </div>
                            <div>
                                <label class="block text-xs font-bold text-slate-400 uppercase tracking-widest mb-2">Jabatan</label>
                                <input wire:model="jabatan_organisasi" type="text" class="w-full px-4 py-3 rounded-xl bg-slate-50 border border-slate-200">
                            </div>
                            <div class="grid grid-cols-2 gap-4">
                                <div>
                                    <label class="block text-[10px] font-bold text-slate-400 uppercase mb-1">Tgl Mulai</label>
                                    <input wire:model="tanggal_mulai" type="date" class="w-full px-4 py-3 rounded-xl bg-slate-50 border border-slate-200">
                                </div>
                                <div>
                                    <label class="block text-[10px] font-bold text-slate-400 uppercase mb-1">Tgl Selesai</label>
                                    <input wire:model="tanggal_selesai" type="date" class="w-full px-4 py-3 rounded-xl bg-slate-50 border border-slate-200">
                                </div>
                            </div>
                            <textarea wire:model="keterangan" placeholder="Keterangan Tambahan" class="w-full px-4 py-3 rounded-xl bg-slate-50 border border-slate-200"></textarea>

                        @elseif($activeTab == 'penghargaan')
                            <div>
                                <label class="block text-xs font-bold text-slate-400 uppercase tracking-widest mb-2">Nama Penghargaan</label>
                                <input wire:model="nama" type="text" class="w-full px-4 py-3 rounded-xl bg-slate-50 border border-slate-200">
                            </div>
                            <div>
                                <label class="block text-xs font-bold text-slate-400 uppercase tracking-widest mb-2">Jenis Penghargaan</label>
                                <input wire:model="jenis_penghargaan" type="text" placeholder="Misal: Internasional, Nasional" class="w-full px-4 py-3 rounded-xl bg-slate-50 border border-slate-200">
                            </div>
                            <div>
                                <label class="block text-xs font-bold text-slate-400 uppercase tracking-widest mb-2">Instansi Pemberi</label>
                                <input wire:model="pemberi" type="text" class="w-full px-4 py-3 rounded-xl bg-slate-50 border border-slate-200">
                            </div>
                            <div>
                                <label class="block text-xs font-bold text-slate-400 uppercase tracking-widest mb-2">Tanggal Terima</label>
                                <input wire:model="tanggal_mulai" type="date" class="w-full px-4 py-3 rounded-xl bg-slate-50 border border-slate-200">
                            </div>
                            <textarea wire:model="keterangan" placeholder="Keterangan" class="w-full px-4 py-3 rounded-xl bg-slate-50 border border-slate-200"></textarea>
                        @endif

                        @if(in_array($activeTab, ['pendidikan', 'jabatan', 'golongan', 'sertifikasi', 'penghargaan']))
                            <div class="mt-4 p-4 bg-slate-50 rounded-2xl border border-slate-200">
                                <label class="block text-xs font-bold text-slate-400 uppercase tracking-widest mb-2">Upload File Bukti (PDF/JPG/PNG)</label>
                                <input type="file" wire:model="file_upload" class="w-full text-sm text-slate-500 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-xs file:font-bold file:bg-indigo-50 file:text-indigo-600 hover:file:bg-indigo-100">
                                <div wire:loading wire:target="file_upload" class="mt-2 text-[10px] text-indigo-600 animate-pulse font-bold italic">Sedang mengunggah...</div>
                                @if($existing_file)
                                    <div class="mt-3 flex items-center gap-2 text-[10px] text-indigo-600 font-bold bg-white p-2 rounded-lg border border-indigo-100">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="w-3 h-3" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M13 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V9z"></path><polyline points="13 2 13 9 20 9"></polyline></svg>
                                        <button type="button" @click="openFile('{{ Storage::url($existing_file) }}')" class="underline">Lihat file saat ini</button>
                                    </div>
                                @endif
                                @error('file_upload') <span class="text-red-500 text-[10px] mt-1 font-bold">{{ $message }}</span> @enderror
                            </div>
                        @endif

                        <button wire:click="saveData" wire:loading.attr="disabled" class="w-full py-4 bg-indigo-600 text-white font-bold rounded-2xl shadow-lg mt-4 transition hover:bg-indigo-700 disabled:opacity-50 disabled:cursor-not-allowed">
                            <span wire:loading.remove wire:target="saveData">Simpan Data {{ ucfirst($activeTab) }}</span>
                            <span wire:loading wire:target="saveData" class="flex items-center justify-center gap-2">
                                <svg class="animate-spin h-5 w-5 text-white" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path></svg>
                                Memproses...
                            </span>
                        </button>
                    </div>
                </div>
            @else

                <div class="bg-indigo-50 border-2 border-dashed border-indigo-200 rounded-3xl p-10 text-center flex flex-col items-center justify-center space-y-4 sticky top-8">
                    <div class="w-16 h-16 bg-white rounded-full flex items-center justify-center text-indigo-600 shadow-sm">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-8 h-8" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 20h9"></path><path d="M16.5 3.5a2.121 2.121 0 0 1 3 3L7 19l-4 1 1-4L16.5 3.5z"></path></svg>
                    </div>
                    <h3 class="font-bold text-indigo-900">Belum Ada Aksi</h3>
                    <p class="text-sm text-indigo-700/60">Pilih salah satu data untuk diubah atau klik tombol "Tambah Baru" untuk mengisi data riwayat.</p>
                </div>
            @endif

    <!-- File Preview Modal (Teleported to Body) -->
    <template x-teleport="body">
        <div x-show="showModal" 
             class="fixed inset-0 z-[9999] flex items-center justify-center p-0 md:p-10 bg-slate-950/90 backdrop-blur-md"
             x-transition:enter="transition ease-out duration-300"
             x-transition:enter-start="opacity-0 scale-95"
             x-transition:enter-end="opacity-100 scale-100"
             x-transition:leave="transition ease-in duration-200"
             x-transition:leave-start="opacity-100 scale-100"
             x-transition:leave-end="opacity-0 scale-95"
             style="display: none;">
            
            <div class="bg-white rounded-none md:rounded-[2.5rem] shadow-2xl w-full max-w-5xl h-full md:h-auto md:max-h-[90vh] flex flex-col overflow-hidden relative"
                 @click.away="closeModal()">
                
                <!-- Modal Header -->
                <div class="p-5 md:p-8 border-b border-slate-100 flex justify-between items-center bg-white flex-shrink-0 sticky top-0 z-10">
                    <div class="flex items-center gap-4">
                        <div class="p-3 bg-indigo-50 rounded-2xl text-indigo-600">
                            <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path><polyline points="14 2 14 8 20 8"></polyline></svg>
                        </div>
                        <div>
                            <h3 class="font-black text-slate-800 text-lg">Pratinjau Berkas</h3>
                            <p class="text-xs text-slate-400 font-bold uppercase tracking-widest">Document Viewer Core</p>
                        </div>
                    </div>
                    <button @click="closeModal()" class="p-3 hover:bg-slate-100 rounded-2xl transition text-slate-400 hover:text-slate-600">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-7 h-7" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><line x1="18" y1="6" x2="6" y2="18"></line><line x1="6" y1="6" x2="18" y2="18"></line></svg>
                    </button>
                </div>

                <!-- Modal Body (Preview) -->
                <div class="flex-1 overflow-y-auto bg-slate-50 flex items-center justify-center p-4 md:p-10 min-h-0">
                    <template x-if="fileType === 'image'">
                        <div class="w-full h-full flex items-center justify-center">
                            <img :src="fileUrl" class="max-w-full max-h-full object-contain shadow-2xl rounded-lg">
                        </div>
                    </template>
                    <template x-if="fileType === 'pdf'">
                        <iframe :src="fileUrl" class="w-full h-full min-h-[60vh] md:min-h-[70vh] rounded-xl shadow-lg border-0 bg-white" frameborder="0"></iframe>
                    </template>
                    <template x-if="fileType === 'other'">
                        <div class="text-center p-20 bg-white rounded-3xl shadow-sm border border-slate-100">
                            <div class="w-24 h-24 bg-slate-50 rounded-full flex items-center justify-center mx-auto mb-6 text-slate-300">
                                <svg xmlns="http://www.w3.org/2000/svg" class="w-12 h-12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M13 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V9z"></path><polyline points="13 2 13 9 20 9"></polyline></svg>
                            </div>
                            <p class="text-slate-800 font-black text-xl mb-2">Pratinjau Terbatas</p>
                            <p class="text-slate-400 text-sm max-w-xs mx-auto">Kami tidak dapat menampilkan berkas ini secara langsung. Silakan gunakan tombol unduh di bawah.</p>
                        </div>
                    </template>
                </div>

                <!-- Modal Footer -->
                <div class="p-6 md:p-8 border-t border-slate-100 bg-white flex flex-col sm:flex-row gap-4 flex-shrink-0">
                    <a :href="fileUrl" download class="flex-1 bg-indigo-600 text-white font-black py-4 px-8 rounded-2xl shadow-xl shadow-indigo-100 hover:bg-indigo-700 transition-all flex items-center justify-center gap-3">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"></path><polyline points="7 10 12 15 17 10"></polyline><line x1="12" y1="15" x2="12" y2="3"></line></svg>
                        Unduh Berkas Lengkap
                    </a>
                    <button @click="closeModal()" class="sm:w-40 py-4 px-8 rounded-2xl font-bold text-slate-500 hover:bg-slate-50 transition border border-slate-200">
                        Tutup
                    </button>
                </div>
            </div>
        </div>
    </template>
</div>
