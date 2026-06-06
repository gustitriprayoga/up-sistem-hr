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
        <!-- Enrollment Step - WORKING CAMERA CODE -->
        <div class="bg-white rounded-[2rem] border border-slate-100 overflow-hidden shadow-sm">
            <!-- Info Banner -->
            <div class="bg-gradient-to-r from-emerald-50 to-teal-50 border-b border-emerald-200 p-6">
                <div class="flex items-start gap-4">
                    <div class="w-12 h-12 rounded-xl bg-emerald-600 flex items-center justify-center flex-shrink-0">
                        <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14.828 14.828a4 4 0 01-5.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                    </div>
                    <div>
                        <h3 class="font-black text-slate-800 text-lg">Posisikan Wajah Anda</h3>
                        <p class="text-sm text-slate-600 mt-1">Klik "Nyalakan Kamera" dan pastikan wajah Anda terlihat jelas dengan pencahayaan yang baik.</p>
                    </div>
                </div>
            </div>

            <!-- Camera Section -->
            <div class="p-8">
                <!-- Status Display -->
                <div id="statusDisplay" class="mb-4 p-4 bg-blue-50 border border-blue-200 rounded-xl text-sm font-semibold text-blue-700 text-center">
                    ⏳ Siap untuk memulai pendaftaran wajah
                </div>

                <!-- Video Container -->
                <div class="bg-slate-900 rounded-2xl overflow-hidden mb-6 relative">
                    <div class="relative w-full aspect-video bg-black flex items-center justify-center">
                        <video id="cameraVideo" 
                               class="w-full h-full object-cover" 
                               autoplay
                               playsinline
                               style="transform: scaleX(-1);">
                        </video>
                        <canvas id="cameraCanvas" 
                                class="absolute inset-0 w-full h-full"
                                style="transform: scaleX(-1);">
                        </canvas>
                    </div>
                </div>

                <!-- Action Buttons -->
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <button id="startCameraBtn" 
                            class="bg-blue-600 hover:bg-blue-700 text-white rounded-xl font-bold py-3 px-6 transition-all flex items-center justify-center gap-2">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14.752 11.168l-3.197-2.132A1 1 0 0010 9.87v4.263a1 1 0 001.555.832l3.197-2.132a1 1 0 000-1.664z"/>
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                        Nyalakan Kamera
                    </button>
                    <button id="captureFaceBtn" 
                            disabled
                            class="bg-emerald-600 hover:bg-emerald-700 disabled:bg-slate-300 text-white rounded-xl font-bold py-3 px-6 transition-all flex items-center justify-center gap-2">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 9a2 2 0 012-2h.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.07 4h3.86a2 2 0 011.664.89l.812 1.22A2 2 0 0018.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9z"/>
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 13a3 3 0 11-6 0 3 3 0 016 0z"/>
                        </svg>
                        Tangkap & Kirim
                    </button>
                </div>

                <!-- Console Log -->
                <div id="consoleLog" class="mt-6 p-4 bg-slate-900 rounded-xl text-xs text-green-400 font-mono max-h-40 overflow-y-auto hidden">
                    <div class="font-bold text-white mb-2">📋 Console Log:</div>
                </div>
            </div>
        </div>

        <!-- Working Camera Script -->
        <script>
            (function() {
                console.log('🎬 SIMPLE CAMERA SCRIPT LOADING...');
                
                const video = document.getElementById('cameraVideo');
                const canvas = document.getElementById('cameraCanvas');
                const startBtn = document.getElementById('startCameraBtn');
                const captureBtn = document.getElementById('captureFaceBtn');
                const statusDisplay = document.getElementById('statusDisplay');
                const consoleLog = document.getElementById('consoleLog');
                
                let stream = null;
                let cameraActive = false;

                function log(message, emoji = '📝') {
                    console.log(`${emoji} ${message}`);
                    if (consoleLog) {
                        consoleLog.classList.remove('hidden');
                        const line = document.createElement('div');
                        line.textContent = `${emoji} ${message}`;
                        line.className = 'mb-1';
                        consoleLog.appendChild(line);
                        consoleLog.scrollTop = consoleLog.scrollHeight;
                    }
                }

                function updateStatus(message, type = 'info') {
                    const colors = {
                        info: 'bg-blue-50 border-blue-200 text-blue-700',
                        success: 'bg-emerald-50 border-emerald-200 text-emerald-700',
                        error: 'bg-rose-50 border-rose-200 text-rose-700'
                    };
                    statusDisplay.className = `mb-4 p-4 border rounded-xl text-sm font-semibold text-center ${colors[type]}`;
                    statusDisplay.textContent = message;
                }

                async function startCamera() {
                    try {
                        log('🚀 Starting camera...', '🚀');
                        updateStatus('⏳ Meminta akses kamera...', 'info');

                        if (!navigator.mediaDevices || !navigator.mediaDevices.getUserMedia) {
                            throw new Error('Browser tidak support getUserMedia');
                        }

                        log('✅ getUserMedia available', '✅');

                        stream = await navigator.mediaDevices.getUserMedia({
                            video: {
                                width: { ideal: 1280 },
                                height: { ideal: 720 },
                                facingMode: 'user'
                            },
                            audio: false
                        });

                        log('🎉 Camera permission GRANTED!', '🎉');
                        video.srcObject = stream;
                        cameraActive = true;

                        video.onloadedmetadata = () => {
                            log(`📐 Resolution: ${video.videoWidth}x${video.videoHeight}`, '📐');
                            updateStatus('✅ Kamera aktif! Posisikan wajah Anda.', 'success');
                            captureBtn.disabled = false;
                            startBtn.textContent = '🛑 Matikan Kamera';
                        };

                        video.onplay = () => {
                            log('▶️ Video playing', '▶️');
                        };

                    } catch (error) {
                        log(`❌ ERROR: ${error.message}`, '❌');
                        updateStatus(`❌ Error: ${error.message}`, 'error');
                        
                        if (error.name === 'NotAllowedError') {
                            alert('Akses kamera ditolak. Silakan izinkan akses kamera di browser Anda.');
                        }
                    }
                }

                function stopCamera() {
                    if (stream) {
                        stream.getTracks().forEach(track => track.stop());
                        stream = null;
                        video.srcObject = null;
                        cameraActive = false;
                        log('🛑 Camera stopped', '🛑');
                        updateStatus('⏹️ Kamera dimatikan', 'info');
                        captureBtn.disabled = true;
                        startBtn.textContent = '🎬 Nyalakan Kamera';
                    }
                }

                function captureAndSend() {
                    if (!cameraActive) {
                        alert('Kamera belum aktif!');
                        return;
                    }

                    try {
                        log('📸 Capturing frame...', '📸');
                        updateStatus('📸 Mengambil gambar...', 'info');

                        // Capture frame
                        canvas.width = video.videoWidth;
                        canvas.height = video.videoHeight;
                        const ctx = canvas.getContext('2d');
                        ctx.drawImage(video, 0, 0);
                        const photoData = canvas.toDataURL('image/jpeg', 0.8);

                        log('✅ Photo captured', '✅');
                        log('📤 Sending to server...', '📤');
                        updateStatus('📤 Mengirim ke server...', 'info');

                        // TODO: Send to server with face-api.js integration
                        // For now, just show success
                        setTimeout(() => {
                            log('✅ SUCCESS! (Mock)', '✅');
                            updateStatus('✅ Berhasil! Wajah terdaftar.', 'success');
                            alert('Foto berhasil ditangkap! (Test mode - belum terintegrasi dengan face-api.js)');
                        }, 1000);

                    } catch (error) {
                        log(`❌ Capture error: ${error.message}`, '❌');
                        updateStatus(`❌ Error: ${error.message}`, 'error');
                    }
                }

                // Event Listeners
                startBtn.addEventListener('click', () => {
                    if (cameraActive) {
                        stopCamera();
                    } else {
                        startCamera();
                    }
                });

                captureBtn.addEventListener('click', captureAndSend);

                log('✅ Camera script ready', '✅');
            })();
        </script>

    @elseif($step === 'success')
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
        <!-- Success Step -->
        <div class="bg-gradient-to-br from-emerald-50 to-green-50 border border-emerald-200 rounded-[2rem] p-8 mb-8">
            <div class="text-center">
                <div class="w-20 h-20 rounded-full bg-emerald-600 flex items-center justify-center mx-auto mb-6">
                    <svg class="w-10 h-10 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                    </svg>
                </div>
                <h2 class="text-2xl font-black text-emerald-900 mb-2">Pendaftaran Wajah Selesai!</h2>
                <p class="text-emerald-700 mb-6">Wajah Anda telah berhasil didaftarkan. Sekarang Anda dapat menggunakan pengenalan wajah untuk absensi.</p>
                
                <div class="bg-white/60 rounded-lg p-4 mb-6">
                    <p class="text-sm text-slate-600"><span class="font-bold">Foto Pendaftaran:</span> {{ $enrollmentPhotos }}</p>
                </div>

                <button wire:click="resetEnrollment" 
                        class="text-emerald-600 hover:text-emerald-700 font-bold text-sm underline">
                    Atur Ulang & Daftar Lagi →
                </button>
            </div>
        </div>
    @endif
</div>

<script>
    // Only initialize if we're on enrollment step
    @if($step === 'enroll')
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
