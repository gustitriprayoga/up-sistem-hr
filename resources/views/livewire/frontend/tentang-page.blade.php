<div class="flex flex-col items-center justify-center py-10 w-full animate-fade-in-up">
    <!-- Header Section -->
    <div class="text-center max-w-3xl mx-auto relative z-10 mb-16">
        <h1 class="text-4xl md:text-6xl font-black tracking-tight text-slate-900 mb-6 drop-shadow-sm">
            Tentang <span class="bg-clip-text text-transparent bg-gradient-to-r from-indigo-600 to-purple-600">SDM
                UP</span>
        </h1>
        <p class="text-lg text-slate-600 font-medium leading-relaxed">
            Platform modern yang dirancang khusus untuk memenuhi kebutuhan manajemen sumber daya manusia di lingkungan
            Universitas Pahlawan Tuanku Tambusai, menggabungkan efisiensi operasional dengan kemudahan penggunaan.
        </p>
    </div>

    <!-- Main Content Container -->
    <div class="w-full max-w-6xl mx-auto grid grid-cols-1 lg:grid-cols-2 gap-12 items-center relative z-10">
        <!-- Visual/Graphic Side -->
        <div class="relative group perspective-1000">
            <div
                class="absolute -inset-4 bg-gradient-to-r from-indigo-500 to-purple-500 rounded-[2.5rem] blur-2xl opacity-40 group-hover:opacity-60 transition duration-500">
            </div>
            <div
                class="relative h-[400px] w-full rounded-3xl bg-white/40 backdrop-blur-2xl border border-white/50 shadow-2xl overflow-hidden flex flex-col items-center justify-center p-8 transform transition-transform duration-500 group-hover:rotate-y-6 group-hover:rotate-x-6">
                <div
                    class="w-24 h-24 rounded-3xl bg-white flex items-center justify-center shadow-xl shadow-indigo-500/20 mb-6 border border-slate-100">
                    <img src="{{ asset('images/logo_transparent.png') }}" alt="Logo UP"
                        class="w-16 h-16 object-contain">
                </div>
                <h3 class="text-2xl font-bold text-slate-800 mb-2 text-center">Inovasi Berkelanjutan</h3>
                <p class="text-slate-600 text-center font-medium max-w-sm">Membawa administrasi kampus ke era digital
                    dengan integrasi penuh antara dosen, tendik, dan sistem rektorat.</p>

                <!-- Floating Elements -->
                <div class="absolute top-10 left-10 w-12 h-12 bg-blue-100/50 backdrop-blur-md rounded-full animate-bounce"
                    style="animation-duration: 3s;"></div>
                <div class="absolute bottom-12 right-12 w-16 h-16 bg-purple-100/50 backdrop-blur-md rounded-xl rotate-12 animate-pulse"
                    style="animation-duration: 4s;"></div>
            </div>
        </div>

        <!-- Text Content Side -->
        <div class="flex flex-col space-y-8">
            <!-- Visi -->
            <div
                class="bg-white/60 backdrop-blur-xl p-8 rounded-3xl border border-white/80 shadow-lg shadow-indigo-100/50 transform transition hover:-translate-y-1">
                <div class="flex items-center mb-4">
                    <div
                        class="w-12 h-12 rounded-full bg-indigo-100 text-indigo-600 flex items-center justify-center mr-4">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z">
                            </path>
                        </svg>
                    </div>
                    <h3 class="text-2xl font-bold text-slate-800">Visi Kami</h3>
                </div>
                <p class="text-slate-600 font-medium leading-relaxed">
                    Menjadi tulang punggung digital yang memfasilitasi setiap aspek kepegawaian secara transparan, adil,
                    dan real-time, mendukung tercapainya visi Universitas Pahlawan yang unggul.
                </p>
            </div>

            <!-- Misi -->
            <div
                class="bg-white/60 backdrop-blur-xl p-8 rounded-3xl border border-white/80 shadow-lg shadow-purple-100/50 transform transition hover:-translate-y-1">
                <div class="flex items-center mb-4">
                    <div
                        class="w-12 h-12 rounded-full bg-purple-100 text-purple-600 flex items-center justify-center mr-4">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M13 10V3L4 14h7v7l9-11h-7z"></path>
                        </svg>
                    </div>
                    <h3 class="text-2xl font-bold text-slate-800">Cepat & Responsif</h3>
                </div>
                <p class="text-slate-600 font-medium leading-relaxed">
                    Dibangun dengan teknologi terdepan seperti Laravel dan Livewire, menjamin respons antarmuka yang
                    kilat dan pengalaman pengguna yang mulus tanpa hambatan memuat ulang halaman.
                </p>
            </div>
        </div>
    </div>

    <!-- Tech Stack Section -->
    <div class="w-full max-w-6xl mx-auto mt-24 text-center">
        <h4 class="text-sm font-bold text-slate-400 uppercase tracking-widest mb-8">Ditenagai Oleh Teknologi Terbaik
        </h4>
        <div class="flex flex-wrap justify-center gap-8 opacity-70">
            <span
                class="px-6 py-3 bg-white/50 backdrop-blur rounded-2xl border border-slate-200 font-semibold text-slate-700">Laravel
                11+</span>
            <span
                class="px-6 py-3 bg-white/50 backdrop-blur rounded-2xl border border-slate-200 font-semibold text-slate-700">Livewire
                3</span>
            <span
                class="px-6 py-3 bg-white/50 backdrop-blur rounded-2xl border border-slate-200 font-semibold text-slate-700">Tailwind
                CSS</span>
            <span
                class="px-6 py-3 bg-white/50 backdrop-blur rounded-2xl border border-slate-200 font-semibold text-slate-700">MySQL</span>
        </div>
    </div>
</div>
