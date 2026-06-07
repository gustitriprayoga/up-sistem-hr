<div class="p-6 animate-fade-in-up">
    <!-- Header -->
    <div class="mb-8">
        <h1 class="text-3xl font-black text-slate-800 uppercase tracking-tighter">🎭 Pendaftaran Pengenalan Wajah</h1>
        <p class="text-slate-500 text-sm mt-1">Atur autentikasi biometrik untuk absensi yang aman</p>
    </div>


    <!-- Unregister service worker to prevent interference -->
    <script>
        if ('serviceWorker' in navigator) {
            navigator.serviceWorker.getRegistrations().then(function(registrations) {
                for(let registration of registrations) {
                    registration.unregister();
                }
            });
        }
    </script>

    <!-- Include face-api.js - LOCAL (bypasses tracking prevention) -->
    <script src="{{ asset('vendor/face-api/lib/face-api.min.js') }}"></script>
    <script src="{{ asset('js/face-recognition.js') }}"></script>
    
    <!-- IMMEDIATE DIAGNOSTIC TEST -->
    <script>
        console.log('🧪 DIAGNOSTIC: Checking script loading...');
        console.log('typeof faceapi:', typeof faceapi);
        console.log('typeof FaceRecognitionUtil:', typeof FaceRecognitionUtil);
        
        // Visual alert for immediate feedback
        setTimeout(function() {
            const status = 'faceapi: ' + (typeof faceapi) + '\n' + 
                          'FaceRecognitionUtil: ' + (typeof FaceRecognitionUtil);
            console.log('✅ FINAL CHECK:', status);
            
            if (typeof faceapi === 'undefined') {
                console.error('❌ face-api.js TIDAK LOAD!');
            }
            if (typeof FaceRecognitionUtil === 'undefined') {
                console.error('❌ FaceRecognitionUtil TIDAK LOAD!');
            }
        }, 500);
    </script>
    
    <!-- CHECK WHAT STEP WE'RE ON -->
    <script>
        console.log('📍 CURRENT STEP:', '{{ $step }}');
        console.log('📍 Is step enroll?:', '{{ $step }}' === 'enroll');
    </script>

    @if($step === 'consent')
        <!-- Consent Step -->
        <div class="bg-gradient-to-br from-blue-50 to-indigo-50 border border-blue-200 rounded-[2rem] p-8 mb-8">
            <div class="flex items-start gap-6">
                <div class="w-16 h-16 rounded-2xl bg-blue-600 flex items-center justify-center flex-shrink-0">
                    <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                </div>
                <div class="flex-1">
                    <h2 class="text-xl font-black text-blue-900 mb-3">Privasi & Perlindungan Data</h2>
                    <div class="space-y-3 text-sm text-blue-800 mb-6">
                        <p class="flex items-start gap-2">
                            <span class="text-blue-600 font-bold mt-1">✓</span>
                            <span>Data wajah Anda dienkripsi dan disimpan dengan aman</span>
                        </p>
                        <p class="flex items-start gap-2">
                            <span class="text-blue-600 font-bold mt-1">✓</span>
                            <span>Anda dapat menghapus data biometrik kapan saja (Hak untuk Dilupakan)</span>
                        </p>
                        <p class="flex items-start gap-2">
                            <span class="text-blue-600 font-bold mt-1">✓</span>
                            <span>Data wajah Anda tidak akan pernah dibagikan ke pihak ketiga</span>
                        </p>
                        <p class="flex items-start gap-2">
                            <span class="text-blue-600 font-bold mt-1">✓</span>
                            <span>Hanya digunakan untuk verifikasi absensi yang aman</span>
                        </p>
                    </div>

                    <div class="bg-white/60 rounded-lg p-4 mb-6">
                        <p class="text-xs text-slate-600 font-medium">
                            <span class="font-bold">Sesuai dengan:</span> UU Perlindungan Data Pribadi Indonesia (UU PDP)
                        </p>
                    </div>

                    <button wire:click="acceptConsent" class="w-full bg-gradient-to-r from-blue-600 to-indigo-600 hover:from-blue-700 hover:to-indigo-700 text-white rounded-xl font-bold py-3 px-6 transition-all shadow-lg shadow-blue-600/30">
                        Saya Mengerti & Setuju
                    </button>
                </div>
            </div>
        </div>

    @elseif($step === 'enroll')
        <!-- 5-STEP MULTI-ANGLE ENROLLMENT -->
        <div x-data="{
            currentStep: 1,
            totalSteps: 5,
            photos: [],
            stream: null,
            status: 'camera_off',
            message: 'Siapkan wajah Anda',
            showPreview: false,
            currentPhoto: null,
            
            stepInstructions: [
                { title: 'Langkah 1: Wajah Lurus', desc: 'Lihat langsung ke kamera dengan wajah lurus ke depan', icon: '😊' },
                { title: 'Langkah 2: Kepala Kiri', desc: 'Miringkan kepala sedikit ke kiri (20°)', icon: '😏' },
                { title: 'Langkah 3: Kepala Kanan', desc: 'Miringkan kepala sedikit ke kanan (20°)', icon: '🙂' },
                { title: 'Langkah 4: Lihat Atas', desc: 'Angkat dagu dan lihat sedikit ke atas', icon: '😌' },
                { title: 'Langkah 5: Lihat Bawah', desc: 'Tundukkan kepala dan lihat sedikit ke bawah', icon: '🤔' }
            ],
            
            get currentInstruction() {
                return this.stepInstructions[this.currentStep - 1];
            },
            
            get canCapture() {
                return this.status === 'camera_on' && !this.showPreview;
            },
            
            get canNext() {
                return this.showPreview && this.currentStep < this.totalSteps;
            },
            
            get canSubmit() {
                return this.photos.length === this.totalSteps;
            },
            
            async startCamera() {
                this.message = 'Mengakses kamera...';
                try {
                    this.stream = await navigator.mediaDevices.getUserMedia({ 
                        video: { facingMode: 'user', width: { ideal: 1280 }, height: { ideal: 720 } } 
                    });
                    this.$refs.video.srcObject = this.stream;
                    this.status = 'camera_on';
                    this.message = 'Kamera aktif! Ikuti instruksi untuk setiap langkah.';
                } catch (err) {
                    this.message = 'Gagal mengakses kamera: ' + err.message;
                    console.error(err);
                }
            },
            
            async capturePhoto() {
                if (!this.canCapture) return;
                
                this.status = 'processing';
                this.message = 'Mengambil foto...';
                
                const canvas = document.createElement('canvas');
                canvas.width = this.$refs.video.videoWidth;
                canvas.height = this.$refs.video.videoHeight;
                canvas.getContext('2d').drawImage(this.$refs.video, 0, 0);
                const dataUrl = canvas.toDataURL('image/jpeg', 0.8);
                
                this.currentPhoto = dataUrl;
                this.photos.push(dataUrl);
                this.showPreview = true;
                this.status = 'preview';
                this.message = 'Foto berhasil! Periksa hasilnya.';
            },
            
            nextStep() {
                if (!this.canNext) return;
                
                this.currentStep++;
                this.showPreview = false;
                this.currentPhoto = null;
                this.status = 'camera_on';
                this.message = 'Lanjut ke langkah berikutnya!';
            },
            
            retakePhoto() {
                this.photos.pop();
                this.showPreview = false;
                this.currentPhoto = null;
                this.status = 'camera_on';
                this.message = 'Ambil foto ulang untuk langkah ini.';
            },
            
            async submitAll() {
                if (!this.canSubmit) return;
                
                this.status = 'uploading';
                this.message = 'Mengirim ' + this.totalSteps + ' foto ke server...';
                
                try {
                    await @this.processEnrollment(this.photos);
                    this.message = 'Pendaftaran berhasil!';
                    this.stopCamera();
                } catch (err) {
                    this.message = 'Gagal mengirim: ' + err.message;
                    this.status = 'error';
                }
            },
            
            stopCamera() {
                if (this.stream) {
                    this.stream.getTracks().forEach(track => track.stop());
                    this.stream = null;
                    this.status = 'camera_off';
                }
            }
        }" class="bg-white rounded-[2rem] border border-slate-100 shadow-sm overflow-hidden">
            
            <!-- Progress Bar -->
            <div class="bg-gradient-to-r from-indigo-500 to-purple-600 p-6">
                <div class="flex items-center justify-between mb-3">
                    <h3 class="text-white font-black text-lg">Pendaftaran Multi-Sudut</h3>
                    <span class="bg-white/20 backdrop-blur-sm px-3 py-1 rounded-full text-white text-sm font-bold" x-text="'Langkah ' + currentStep + '/' + totalSteps"></span>
                </div>
                
                <!-- Progress Steps -->
                <div class="flex gap-2">
                    <template x-for="step in totalSteps" :key="step">
                        <div class="flex-1 h-2 rounded-full transition-all"
                             :class="step <= currentStep ? 'bg-white' : 'bg-white/30'">
                        </div>
                    </template>
                </div>
            </div>

            <div class="p-8">
                <!-- Current Step Instructions -->
                <div class="mb-6 p-6 bg-gradient-to-br from-blue-50 to-indigo-50 rounded-2xl border border-indigo-200">
                    <div class="flex items-start gap-4">
                        <div class="text-5xl" x-text="currentInstruction.icon"></div>
                        <div class="flex-1">
                            <h4 class="font-black text-slate-800 text-lg mb-2" x-text="currentInstruction.title"></h4>
                            <p class="text-slate-600 text-sm" x-text="currentInstruction.desc"></p>
                        </div>
                    </div>
                </div>

                <!-- Status Message -->
                <div class="mb-4 p-4 rounded-xl text-sm font-semibold text-center transition-all"
                     :class="{
                         'bg-blue-50 border border-blue-200 text-blue-700': status === 'camera_off',
                         'bg-emerald-50 border border-emerald-200 text-emerald-700': status === 'camera_on',
                         'bg-purple-50 border border-purple-200 text-purple-700': status === 'preview',
                         'bg-amber-50 border border-amber-200 text-amber-700': status === 'uploading'
                     }"
                     x-text="message">
                </div>

                <!-- Video/Preview Container -->
                <div class="relative w-full aspect-video bg-slate-900 rounded-2xl overflow-hidden mb-6 shadow-inner">
                    <!-- Live Camera Feed -->
                    <video x-ref="video" 
                           x-show="!showPreview"
                           autoplay 
                           playsinline 
                           class="w-full h-full object-cover scale-x-[-1]">
                    </video>
                    
                    <!-- Photo Preview -->
                    <div x-show="showPreview" 
                         class="w-full h-full flex items-center justify-center bg-black">
                        <img :src="currentPhoto" 
                             class="max-w-full max-h-full object-contain scale-x-[-1]"
                             alt="Preview">
                    </div>
                    
                    <!-- Camera Off Overlay -->
                    <div x-show="status === 'camera_off'" 
                         class="absolute inset-0 flex items-center justify-center bg-slate-800">
                        <div class="text-center text-white">
                            <svg class="w-16 h-16 mx-auto mb-4 opacity-50" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 10l4.553-2.276A1 1 0 0121 8.618v6.764a1 1 0 01-1.447.894L15 14M5 18h8a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v8a2 2 0 002 2z"/>
                            </svg>
                            <p class="text-sm opacity-75">Kamera belum aktif</p>
                        </div>
                    </div>
                </div>

                <!-- Action Buttons -->
                <div class="grid grid-cols-2 gap-4">
                    <!-- Start Camera Button -->
                    <button @click="startCamera" 
                            x-show="status === 'camera_off'" 
                            class="col-span-2 bg-indigo-600 hover:bg-indigo-700 text-white font-bold py-4 rounded-xl transition-all shadow-lg text-sm">
                        <svg class="w-5 h-5 inline mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14.752 11.168l-3.197-2.132A1 1 0 0010 9.87v4.263a1 1 0 001.555.832l3.197-2.132a1 1 0 000-1.664z"/>
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                        Nyalakan Kamera
                    </button>
                    
                    <!-- Capture Button -->
                    <button @click="capturePhoto" 
                            x-show="status === 'camera_on'" 
                            class="col-span-2 bg-emerald-600 hover:bg-emerald-700 text-white font-bold py-4 rounded-xl transition-all shadow-lg text-sm">
                        <svg class="w-5 h-5 inline mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 9a2 2 0 012-2h.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.07 4h3.86a2 2 0 011.664.89l.812 1.22A2 2 0 0018.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9z"/>
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 13a3 3 0 11-6 0 3 3 0 016 0z"/>
                        </svg>
                        Ambil Foto
                    </button>
                    
                    <!-- Retake Button (Preview Mode) -->
                    <button @click="retakePhoto" 
                            x-show="status === 'preview'" 
                            class="bg-slate-600 hover:bg-slate-700 text-white font-bold py-4 rounded-xl transition-all text-sm">
                        🔄 Foto Ulang
                    </button>
                    
                    <!-- Next Button (Steps 1-4) -->
                    <button @click="nextStep" 
                            x-show="status === 'preview' && currentStep < totalSteps" 
                            class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-4 rounded-xl transition-all text-sm">
                        Lanjut ➡️
                    </button>
                    
                    <!-- Submit Button (Step 5 or all photos ready) -->
                    <button @click="submitAll" 
                            x-show="status === 'preview' && currentStep === totalSteps" 
                            class="bg-gradient-to-r from-purple-600 to-indigo-600 hover:from-purple-700 hover:to-indigo-700 text-white font-bold py-4 rounded-xl transition-all shadow-lg text-sm">
                        ✅ Kirim Semua Foto
                    </button>
                </div>

                <!-- Captured Photos Thumbnails -->
                <div x-show="photos.length > 0" class="mt-6">
                    <h5 class="text-xs font-bold text-slate-500 uppercase tracking-wider mb-3">Foto yang Sudah Diambil:</h5>
                    <div class="grid grid-cols-5 gap-2">
                        <template x-for="(photo, index) in photos" :key="index">
                            <div class="relative aspect-square bg-slate-100 rounded-lg overflow-hidden border-2 border-emerald-500">
                                <img :src="photo" class="w-full h-full object-cover scale-x-[-1]" alt="">
                                <div class="absolute top-1 right-1 bg-emerald-500 text-white text-xs font-bold rounded-full w-5 h-5 flex items-center justify-center" x-text="index + 1"></div>
                            </div>
                        </template>
                    </div>
                </div>
            </div>
        </div>

    @elseif(false)
        {{-- LEGACY/DEAD camera markup kept inert. Real success UI is the @elseif($step === 'success') block below. --}}
        <div class="bg-white rounded-[2rem] border border-slate-100 overflow-hidden shadow-sm">
            <!-- Info Card -->
            <div class="bg-gradient-to-r from-amber-50 to-orange-50 border-b border-amber-200 p-6">
                <div class="flex items-start gap-4">
                    <div class="w-12 h-12 rounded-xl bg-amber-600 flex items-center justify-center flex-shrink-0">
                        <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14.828 14.828a4 4 0 01-5.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                    </div>
                    <div>
                        <h3 class="font-black text-slate-800 text-lg">Posisikan Wajah Anda</h3>
                        <p class="text-sm text-slate-600 mt-1">Lihat ke kamera dan pastikan pencahayaan baik. Wajah Anda harus terlihat jelas dalam kotak.</p>
                    </div>
                </div>
            </div>

            <!-- Camera Section -->
            <div class="p-8">
                <div class="bg-slate-900 rounded-2xl overflow-hidden mb-6">
                    <div class="relative w-full aspect-video bg-black flex items-center justify-center">
                        <video id="enrollVideo" 
                               class="w-full h-full object-cover" 
                               autoplay
                               playsinline
                               style="transform: scaleX(-1);">
                        </video>
                        <canvas id="enrollCanvas" 
                                class="absolute inset-0 w-full h-full"
                                style="transform: scaleX(-1);">
                        </canvas>
                        <div id="loadingOverlay" class="hidden absolute inset-0 bg-black/80 flex items-center justify-center">
                            <div class="text-center text-white">
                                <div class="animate-spin rounded-full h-12 w-12 border-b-2 border-white mx-auto mb-4"></div>
                                <p class="text-sm">Memuat model AI...</p>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <button id="startEnrollBtn" 
                            class="bg-blue-600 hover:bg-blue-700 text-white rounded-xl font-bold py-3 px-6 transition-all flex items-center justify-center gap-2">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14.752 11.168l-3.197-2.132A1 1 0 0010 9.87v4.263a1 1 0 001.555.832l3.197-2.132a1 1 0 000-1.664z"/>
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                        Nyalakan Kamera
                    </button>
                    <button id="captureEnrollBtn" 
                            disabled
                            class="bg-emerald-600 hover:bg-emerald-700 disabled:bg-slate-300 text-white rounded-xl font-bold py-3 px-6 transition-all flex items-center justify-center gap-2">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 9a2 2 0 012-2h.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.07 4h3.86a2 2 0 011.664.89l.812 1.22A2 2 0 0018.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9z"/>
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 13a3 3 0 11-6 0 3 3 0 016 0z"/>
                        </svg>
                        Tangkap & Kirim
                    </button>
                </div>

                <div id="enrollStatus" class="mt-6 p-4 bg-slate-50 rounded-xl text-sm text-slate-600 hidden">
                    <p>Memuat model...</p>
                </div>
            </div>
        </div>

    @elseif($step === 'success')
        <!-- Success Step: Enrolled Face Gallery + Re-enrollment -->
        <div class="bg-white border border-slate-100 rounded-[2rem] p-8 mb-8 shadow-sm">
            <!-- Header -->
            <div class="flex items-center gap-4 mb-8">
                <div class="w-14 h-14 rounded-2xl bg-emerald-600 flex items-center justify-center flex-shrink-0">
                    <svg class="w-7 h-7 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                    </svg>
                </div>
                <div>
                    <h2 class="text-xl font-black text-slate-800">Wajah Sudah Terdaftar</h2>
                    <p class="text-sm text-slate-500">{{ $enrollmentPhotos }} foto biometrik tersimpan untuk verifikasi absensi.</p>
                </div>
            </div>

            <!-- Photo Gallery -->
            @if(count($enrolledPhotos) > 0)
            <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-5 gap-3 mb-8">
                @foreach($enrolledPhotos as $index => $photo)
                <div class="relative aspect-square rounded-2xl overflow-hidden border border-slate-200">
                    <img src="{{ $photo }}" alt="Foto wajah {{ $index + 1 }}"
                         class="w-full h-full object-cover" style="transform: scaleX(-1);">
                    <div class="absolute top-2 left-2 bg-slate-900/70 text-white text-xs font-bold rounded-lg px-2 py-0.5">
                        {{ $index + 1 }}
                    </div>
                </div>
                @endforeach
            </div>
            @else
            <div class="bg-slate-50 rounded-2xl p-6 text-center text-slate-500 text-sm mb-8">
                Foto tersimpan namun tidak dapat ditampilkan. Hubungi admin jika ini keliru.
            </div>
            @endif

            <!-- Re-enrollment Actions -->
            <div class="border-t border-slate-100 pt-6">
                @if($isAdmin)
                    <div class="flex flex-col sm:flex-row gap-3">
                        <button wire:click="startReenrollment"
                                class="flex-1 bg-blue-600 hover:bg-blue-700 text-white rounded-xl font-bold py-3 px-6 transition-all">
                            Ambil Ulang Foto (Admin)
                        </button>
                        <button wire:click="resetEnrollment"
                                wire:confirm="Yakin ingin menghapus semua data wajah?"
                                class="flex-1 bg-rose-50 hover:bg-rose-100 text-rose-600 rounded-xl font-bold py-3 px-6 transition-all">
                            Hapus Data Wajah
                        </button>
                    </div>
                @elseif($lastRequestStatus === 'approved')
                    <div class="bg-emerald-50 border border-emerald-200 rounded-xl p-4 mb-4 text-sm text-emerald-700 font-semibold text-center">
                        Permintaan disetujui admin. Anda dapat mendaftar ulang sekarang.
                    </div>
                    <button wire:click="startReenrollment"
                            class="w-full bg-emerald-600 hover:bg-emerald-700 text-white rounded-xl font-bold py-3 px-6 transition-all">
                        Mulai Pendaftaran Ulang
                    </button>
                @elseif($hasPendingRequest)
                    <div class="bg-amber-50 border border-amber-200 rounded-xl p-4 text-sm text-amber-700 font-semibold text-center">
                        ⏳ Permintaan pendaftaran ulang Anda sedang menunggu persetujuan admin.
                    </div>
                @else
                    <div class="text-center" x-data
                         x-on:prompt-reenrollment-reason.window="Swal.fire({ title: 'Alasan Pendaftaran Ulang', input: 'textarea', inputPlaceholder: 'Jelaskan alasan Anda...', showCancelButton: true, confirmButtonText: 'Kirim', cancelButtonText: 'Batal' }).then(function(result){ if (result.isConfirmed) { $wire.submitReenrollmentRequest(result.value || ''); } })">
                        <p class="text-sm text-slate-500 mb-4">Ingin memperbarui data wajah? Ajukan permintaan ke admin terlebih dahulu.</p>
                        <button wire:click="requestReenrollment"
                                class="bg-slate-800 hover:bg-slate-900 text-white rounded-xl font-bold py-3 px-6 transition-all">
                            Ajukan Pendaftaran Ulang
                        </button>
                    </div>
                @endif
            </div>
        </div>
    @endif
</div>

<script>
    // Only initialize if we're on enrollment step
    @if(false) {{-- Legacy enroll script disabled: enroll step now uses Alpine.js --}}
    console.log('🔍 DEBUG: Step is enroll, initializing JavaScript...');
    
    // Fix timing issue: DOM might already be loaded
    function initializeFaceRecognition() {
        console.log('✅ Initializing Face Recognition...');
        
        console.log('📦 Checking FaceRecognitionUtil:', typeof FaceRecognitionUtil);
        console.log('📦 Checking faceapi:', typeof faceapi);
        
        const faceUtil = new FaceRecognitionUtil();
        console.log('✅ FaceRecognitionUtil instantiated');
        
        const startBtn = document.getElementById('startEnrollBtn');
        const captureBtn = document.getElementById('captureEnrollBtn');
        const video = document.getElementById('enrollVideo');
        const canvas = document.getElementById('enrollCanvas');
        const statusDiv = document.getElementById('enrollStatus');
        const loadingOverlay = document.getElementById('loadingOverlay');
        
        console.log('🔘 Start button:', startBtn);
        console.log('🔘 Capture button:', captureBtn);
        console.log('📹 Video element:', video);
        
        let currentDetection = null;
        
        // ============================================
        // 🧪 AUTO-START CAMERA FOR TESTING (BYPASS BUTTON)
        // ============================================
        console.log('🧪 AUTO-STARTING camera for testing...');
        
        (async function autoStartCamera() {
            try {
                statusDiv.classList.remove('hidden');
                statusDiv.innerHTML = '<p class="text-blue-600">🧪 AUTO-TEST: Memuat model AI...</p>';
                loadingOverlay.classList.remove('hidden');
                
                console.log('⏳ Loading face-api models...');
                await faceUtil.loadModels();
                console.log('✅ Models loaded!');
                
                statusDiv.innerHTML = '<p class="text-blue-600">🧪 AUTO-TEST: Menyalakan kamera...</p>';
                
                console.log('📹 Starting camera...');
                await faceUtil.startCamera(video);
                console.log('✅ Camera started!');
                
                loadingOverlay.classList.add('hidden');
                statusDiv.innerHTML = '<p class="text-emerald-600">✅ AUTO-TEST BERHASIL! Kamera aktif. Posisikan wajah Anda.</p>';
                
                // Start detection loop
                console.log('🔍 Starting detection loop...');
                await faceUtil.startDetectionLoop(video, canvas, (detection) => {
                    currentDetection = detection;
                    if (detection) {
                        captureBtn.disabled = false;
                        captureBtn.classList.remove('disabled:bg-slate-300');
                    }
                });
                
                console.log('✅ AUTO-START COMPLETE!');
            } catch (error) {
                console.error('❌ AUTO-START ERROR:', error);
                loadingOverlay.classList.add('hidden');
                statusDiv.innerHTML = `<p class="text-rose-600">❌ Error: ${error.message}</p>`;
            }
        })();
        // ============================================
        
        console.log('🔗 Attaching click handler to start button...');
        startBtn.addEventListener('click', async () => {
            console.log('🎯 BUTTON CLICKED! Starting camera initialization...');
            try {
                statusDiv.classList.remove('hidden');
                statusDiv.innerHTML = '<p>Memuat model AI...</p>';
                loadingOverlay.classList.remove('hidden');
                
                await faceUtil.loadModels();
                statusDiv.innerHTML = '<p>Menyalakan kamera...</p>';
                
                await faceUtil.startCamera(video);
                loadingOverlay.classList.add('hidden');
                statusDiv.innerHTML = '<p class="text-emerald-600">✓ Kamera siap. Posisikan wajah Anda dalam kotak.</p>';
                
                // Start detection loop
                await faceUtil.startDetectionLoop(video, canvas, (detection) => {
                    currentDetection = detection;
                    if (detection) {
                        captureBtn.disabled = false;
                        captureBtn.classList.remove('disabled:bg-slate-300');
                    }
                });
                
                startBtn.disabled = true;
                startBtn.classList.add('opacity-50');
            } catch (error) {
                loadingOverlay.classList.add('hidden');
                statusDiv.innerHTML = `<p class="text-rose-600">Error: ${error.message}</p>`;
            }
        });
        
        captureBtn.addEventListener('click', async () => {
            if (!currentDetection) {
                alert('Wajah tidak terdeteksi. Silakan posisikan wajah Anda dengan benar.');
                return;
            }
            
            try {
                captureBtn.disabled = true;
                statusDiv.innerHTML = '<p>Mengirim pendaftaran...</p>';
                
                const photo = faceUtil.captureFrame(video, canvas);
                const descriptor = faceUtil.extractDescriptor(currentDetection);
                
                const result = await faceUtil.enrollFace(descriptor, photo);
                
                if (result.success) {
                    faceUtil.stopCamera(video);
                    statusDiv.innerHTML = '<p class="text-emerald-600">✓ Pendaftaran berhasil!</p>';
                    setTimeout(() => {
                        window.location.reload();
                    }, 2000);
                } else {
                    throw new Error(result.message || 'Pendaftaran gagal');
                }
            } catch (error) {
                statusDiv.innerHTML = `<p class="text-rose-600">Error: ${error.message}</p>`;
                captureBtn.disabled = false;
            }
        });
    }
    
    // Execute immediately if DOM already loaded, otherwise wait
    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', initializeFaceRecognition);
    } else {
        initializeFaceRecognition();
    }
    @endif
</script>
