<div class="animate-fade-in-up pb-20">
    <script>
        document.addEventListener('livewire:initialized', () => {
             @this.on('alert', (event) => {
                 Swal.fire({
                     icon: event[0].type,
                     title: 'Berhasil!',
                     text: event[0].message,
                     confirmButtonColor: '#4f46e5'
                 });
             });
        });
    </script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <div class="mb-8">
        <h2 class="text-3xl font-black text-slate-800 tracking-tight">Edit Profil Kepegawaian</h2>
        <p class="text-slate-500 font-medium mt-1">Lengkapi data pribadi, akademik, dan informasi kontak Anda.</p>
    </div>

    <form wire:submit.prevent="simpanProfil" class="bg-white/80 backdrop-blur-xl border border-white/50 p-8 rounded-3xl shadow-xl shadow-slate-200/40">
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            <div>
                <label class="block text-sm font-bold text-slate-700 mb-2">NIP / NIDN *</label>
                <input wire:model="nip" type="text" class="w-full px-4 py-3 rounded-xl bg-slate-100 border border-slate-200 text-slate-500 cursor-not-allowed" readonly>
            </div>
            <div>
                <label class="block text-sm font-bold text-slate-700 mb-2">Nama Lengkap (Sesuai API) *</label>
                <input wire:model="nama" type="text" class="w-full px-4 py-3 rounded-xl bg-slate-100 border border-slate-200 text-slate-500 cursor-not-allowed" readonly>
            </div>
            <div>
                <label class="block text-sm font-bold text-slate-700 mb-2">Nama Panggilan</label>
                <input wire:model="nama_panggilan" type="text" class="w-full px-4 py-3 rounded-xl bg-slate-50 border border-slate-200 focus:bg-white focus:ring-2 focus:ring-indigo-500 transition-colors">
            </div>
            <div>
                <label class="block text-sm font-bold text-slate-700 mb-2">Email Kampus / Institusi</label>
                <input wire:model="email_kampus" type="email" class="w-full px-4 py-3 rounded-xl bg-slate-100 border border-slate-200 text-slate-500 cursor-not-allowed" readonly>
            </div>
            <!-- Tambahkan input lainnya sesuai kebutuhan -->
        </div>

        <div class="mt-8 pt-8 border-t border-slate-100 flex justify-end">
            <button type="submit" class="px-8 py-3 bg-indigo-600 text-white font-bold rounded-xl shadow-lg hover:bg-indigo-700 transition">
                Simpan Perubahan
            </button>
        </div>
    </form>
</div>
