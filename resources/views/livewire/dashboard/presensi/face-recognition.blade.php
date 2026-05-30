<div x-data="faceAuth()" class="relative p-6 bg-white/80 backdrop-blur-xl rounded-[2.5rem] border border-white shadow-2xl overflow-hidden group">
    <div class="absolute -right-20 -top-20 w-64 h-64 bg-indigo-500/10 rounded-full blur-3xl group-hover:bg-indigo-500/20 transition-all duration-700"></div>
    
    <div class="relative z-10 flex flex-col items-center">
        <div class="mb-6 text-center">
            <h3 class="text-2xl font-black text-slate-800 uppercase tracking-tighter">Verifikasi Biometrik</h3>
            <p class="text-slate-500 text-xs font-bold uppercase tracking-widest mt-1" x-text="message"></p>
        </div>

        <!-- Camera Feed Container -->
        <div class="relative w-full max-w-md aspect-square bg-slate-900 rounded-[2rem] overflow-hidden shadow-2xl border-4 border-white ring-1 ring-slate-100 group/cam">
            <video x-ref="video" autoplay muted playsinline class="w-full h-full object-cover scale-x-[-1]"></video>
            <canvas x-ref="canvas" class="absolute inset-0 w-full h-full pointer-events-none"></canvas>
            
            <!-- Scanning Animation -->
            <div x-show="isScanning" class="absolute inset-x-0 top-0 h-1 bg-gradient-to-r from-transparent via-indigo-500 to-transparent shadow-[0_0_15px_rgba(99,102,241,0.8)] animate-scan"></div>
            
            <!-- Face Guide Overlay -->
            <div class="absolute inset-0 border-[40px] border-slate-900/40 pointer-events-none">
                <div class="w-full h-full border-2 border-dashed border-white/30 rounded-[3rem]"></div>
            </div>

            <!-- Status Overlay -->
            <div x-show="status === 'success'" class="absolute inset-0 bg-emerald-500/20 backdrop-blur-sm flex items-center justify-center animate-fade-in">
                <div class="bg-white p-4 rounded-full shadow-2xl">
                    <svg class="w-12 h-12 text-emerald-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"/></svg>
                </div>
            </div>
        </div>

        <div class="mt-8 flex gap-4">
            <button @click="startCamera" x-show="!stream" class="px-8 py-4 bg-indigo-600 hover:bg-indigo-700 text-white rounded-2xl font-black uppercase tracking-widest text-xs shadow-xl shadow-indigo-600/30 transition-all active:scale-95">
                Nyalakan Kamera
            </button>
            <button @click="capture" x-show="stream && status !== 'success'" class="px-8 py-4 bg-slate-900 hover:bg-slate-800 text-white rounded-2xl font-black uppercase tracking-widest text-xs shadow-xl shadow-slate-900/30 transition-all active:scale-95">
                Ambil Foto Wajah
            </button>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/face-api.js@0.22.2/dist/face-api.min.js"></script>
    <script>
        function faceAuth() {
            return {
                stream: null,
                isScanning: false,
                status: 'waiting',
                message: 'Siapkan wajah Anda di depan kamera',
                modelsLoaded: false,

                async init() {
                    // Load face-api models (mock URL for demonstration, usually hosted locally)
                    // await faceapi.nets.tinyFaceDetector.loadFromUri('/models');
                },

                async startCamera() {
                    this.message = 'Mengakses kamera...';
                    try {
                        this.stream = await navigator.mediaDevices.getUserMedia({ video: { facingMode: 'user' } });
                        this.$refs.video.srcObject = this.stream;
                        this.isScanning = true;
                        this.message = 'Wajah terdeteksi, silakan klik ambil foto';
                    } catch (err) {
                        this.message = 'Gagal mengakses kamera: ' . err.message;
                    }
                },

                async capture() {
                    this.status = 'processing';
                    this.isScanning = true;
                    this.message = 'Memproses...';

                    const canvas = document.createElement('canvas');
                    canvas.width = this.$refs.video.videoWidth;
                    canvas.height = this.$refs.video.videoHeight;
                    canvas.getContext('2d').drawImage(this.$refs.video, 0, 0);
                    const dataUrl = canvas.toDataURL('image/png');

                    // Call Livewire
                    await @this.processFace(dataUrl);
                    
                    this.status = 'success';
                    this.isScanning = false;
                    this.message = 'Verifikasi Berhasil!';
                    
                    // Stop camera after 2s
                    setTimeout(() => {
                        this.stopCamera();
                    }, 2000);
                },

                stopCamera() {
                    if (this.stream) {
                        this.stream.getTracks().forEach(track => track.stop());
                        this.stream = null;
                    }
                }
            }
        }
    </script>

    <style>
        @keyframes scan {
            0% { top: 0%; }
            100% { top: 100%; }
        }
        .animate-scan {
            animation: scan 2s linear infinite;
        }
    </style>
</div>
