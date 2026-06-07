
@assets
<script src="{{ asset('vendor/face-api/lib/face-api.min.js') }}"></script>
@endassets

<div class="animate-fade-in-up">
    <!-- Header -->
    <div class="mb-8">
        <h2 class="text-2xl sm:text-3xl font-black text-slate-800 tracking-tight">Presensi Wajah</h2>
        <p class="text-slate-500 font-medium mt-1">Verifikasi identitas dengan pengenalan wajah.</p>
    </div>

    @if(!$isEnrolled)
        <div class="bg-amber-50 border-l-4 border-amber-500 p-6 rounded-r-xl shadow-sm mb-8">
            <div class="flex items-start gap-4">
                <div class="flex-shrink-0">
                    <svg class="h-8 w-8 text-amber-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                    </svg>
                </div>
                <div>
                    <h3 class="text-lg font-bold text-amber-800 mb-2">Wajah Belum Terdaftar</h3>
                    <p class="text-amber-700 font-medium mb-4">{{ $enrollmentMessage }}</p>
                    <a href="{{ route('profil.face-enrollment') }}" class="inline-flex items-center gap-2 bg-amber-600 hover:bg-amber-700 text-white font-bold py-3 px-6 rounded-xl transition-all">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                        </svg>
                        Daftarkan Wajah Sekarang
                    </a>
                </div>
            </div>
        </div>
    @elseif($isLibur)
        <div class="bg-rose-50 border-l-4 border-rose-500 p-4 rounded-r-xl shadow-sm mb-8 flex items-center gap-4">
            <div class="flex-shrink-0">
                <svg class="h-6 w-6 text-rose-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                </svg>
            </div>
            <div>
                <h3 class="text-sm font-bold text-rose-800">Hari Libur: {{ $namaLibur }}</h3>
                <p class="text-sm text-rose-700 font-medium">Anda tidak perlu melakukan presensi hari ini.</p>
            </div>
        </div>
    @else
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            <!-- Status Card -->
            <div class="lg:col-span-2 space-y-8">
                <div class="bg-white/80 backdrop-blur-xl border border-white/50 p-8 rounded-3xl shadow-xl shadow-slate-200/40 relative overflow-hidden">
                    <div class="absolute top-0 right-0 p-8 opacity-5">
                        <svg class="w-32 h-32" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm0 18c-4.41 0-8-3.59-8-8s3.59-8 8-8 8 3.59 8 8-3.59 8-8 8zm.5-13H11v6l5.25 3.15.75-1.23-4.5-2.67z"/></svg>
                    </div>

                    <div class="relative z-10">
                        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-6 mb-8">
                            <div>
                                <p class="text-slate-500 font-bold text-sm uppercase tracking-wider mb-1">Status Hari Ini</p>
                                <h3 class="text-2xl font-black text-slate-800">
                                    {{ $presensi ? ($presensi->jam_keluar ? "Sudah Pulang" : "Sudah Masuk") : "Belum Presensi" }}
                                </h3>
                            </div>
                            <div class="text-right">
                                <p class="text-slate-500 font-bold text-sm uppercase tracking-wider mb-1">{{ $today->format("d F Y") }}</p>
                                <h3 class="text-2xl font-black text-indigo-600" id="clock">--:--:--</h3>
                            </div>
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                            <div class="p-6 rounded-2xl bg-emerald-50 border border-emerald-100 relative overflow-hidden">
                                <p class="text-emerald-600 font-bold text-xs uppercase tracking-widest mb-2">Jam Masuk</p>
                                <p class="text-2xl font-black text-emerald-800">{{ $presensi->jam_masuk ?? "--:--" }}</p>
                                @if($presensi && $presensi->status == 'terlambat')
                                    <span class="absolute top-4 right-4 bg-rose-500 text-white text-[10px] px-2 py-0.5 rounded-full font-black animate-pulse">
                                        TELAT {{ $presensi->terlambat }}m
                                    </span>
                                @elseif($presensi && $presensi->status == 'hadir')
                                    <span class="absolute top-4 right-4 bg-emerald-500 text-white text-[10px] px-2 py-0.5 rounded-full font-black">
                                        ON TIME
                                    </span>
                                @endif
                                @if($presensi && $presensi->metode == 'face_recognition')
                                    <p class="text-[10px] text-emerald-600 font-medium mt-1">✓ Verifikasi Wajah</p>
                                @endif
                            </div>
                            <div class="p-6 rounded-2xl bg-rose-50 border border-rose-100">
                                <p class="text-rose-600 font-bold text-xs uppercase tracking-widest mb-2">Jam Pulang</p>
                                <p class="text-2xl font-black text-rose-800">{{ $presensi->jam_keluar ?? "--:--" }}</p>
                                @if($presensi && $presensi->metode == 'face_recognition' && $presensi->jam_keluar)
                                    <p class="text-[10px] text-rose-600 font-medium mt-1">✓ Verifikasi Wajah</p>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Camera & Face Verification -->
                <div class="bg-white/80 backdrop-blur-xl border border-white/50 p-8 rounded-3xl shadow-xl shadow-slate-200/40">
                    <div class="flex items-center justify-between mb-6">
                        <h3 class="text-xl font-black text-slate-800">Verifikasi Wajah</h3>
                        @if($isEnrolled)
                            <span class="bg-emerald-100 text-emerald-700 text-xs font-bold px-3 py-1 rounded-full border border-emerald-200">
                                ✓ Terdaftar
                            </span>
                        @endif
                    </div>
                    
                    <div class="space-y-6">
                        <div class="relative aspect-video bg-slate-900 rounded-2xl border-2 border-slate-200 flex flex-col items-center justify-center overflow-hidden shadow-inner">
                            <video id="webcam" autoplay playsinline class="w-full h-full object-cover hidden"></video>
                            <canvas id="canvas" class="hidden"></canvas>

                            <!-- Hidden reference photos for face matching -->
                            <div id="refPhotos" class="hidden">
                                @foreach($enrolledPhotoUrls as $idx => $url)
                                    <img id="refPhoto{{ $idx }}" src="{{ $url }}" alt="ref">
                                @endforeach
                            </div>

                            <!-- Verification status badge -->
                            <div id="verifyBadge" class="hidden absolute top-3 left-3 z-20 px-3 py-1.5 rounded-full text-[11px] font-black shadow-lg"></div>
                            
                            <div id="placeholder" class="flex flex-col items-center text-slate-500 p-8 text-center">
                                <svg class="w-16 h-16 mb-4 opacity-20" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5.121 17.804A13.937 13.937 0 0112 16c2.5 0 4.847.655 6.879 1.804M15 10a3 3 0 11-6 0 3 3 0 016 0zm6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                                <p class="font-bold text-sm">Klik "Aktifkan Kamera" untuk verifikasi</p>
                            </div>

                         <div class="absolute bottom-4 inset-x-0 flex justify-center gap-2">
                              <button type="button" x-on:click="window.startCamera()" id="btnStart" class="bg-white/90 hover:bg-white text-slate-800 px-4 py-2 rounded-xl text-xs font-black shadow-lg transition-all">
                                 Aktifkan Kamera
                              </button>
                              <button type="button" x-on:click="window.takeSnapshot()" id="btnSnap" class="hidden bg-indigo-600 hover:bg-indigo-700 text-white px-4 py-2 rounded-xl text-xs font-black shadow-lg transition-all">
                                 Capture Wajah
                              </button>
                          </div>
                        </div>
 
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            @if(!$presensi)
                                <button type="button" id="btnClockIn" onclick="window.handleClockIn()" @disabled(!$faceVerified) class="w-full bg-emerald-600 text-white font-black py-4 px-6 rounded-2xl hover:bg-emerald-700 transition-all shadow-lg shadow-emerald-600/20 disabled:opacity-50 disabled:cursor-not-allowed">
                                    <span id="btnClockInText">Konfirmasi Absen Masuk</span>
                                </button>
                            @elseif(!$presensi->jam_keluar)
                                <button type="button" id="btnClockOut" onclick="window.handleClockOut()" @disabled(!$faceVerified) class="w-full bg-rose-600 text-white font-black py-4 px-6 rounded-2xl hover:bg-rose-700 transition-all shadow-lg shadow-rose-600/20 disabled:opacity-50 disabled:cursor-not-allowed">
                                    <span id="btnClockOutText">Konfirmasi Absen Pulang</span>
                                </button>
                            @endif
                            
                            <button type="button" onclick="location.reload()" class="w-full bg-slate-200 text-slate-700 font-bold py-4 px-6 rounded-2xl hover:bg-slate-300 transition-all">
                                Reset
                            </button>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Sidebar: Jadwal & Info -->
            <div class="space-y-8">
                <div class="bg-white/80 backdrop-blur-xl border border-white/50 p-8 rounded-3xl shadow-xl shadow-slate-200/40">
                    <h3 class="text-xl font-black text-slate-800 mb-6">Jadwal Hari Ini</h3>
                    @if($jadwal)
                        <div class="space-y-4">
                            @php
                                $namaShift = '-';
                                $jamKerja = '-';
                                
                                if (isset($jadwal->shift)) {
                                    $namaShift = $jadwal->shift->nama;
                                    $hours = $jadwal->shift->getHoursForDate(now());
                                    $jamKerja = substr($hours['masuk'], 0, 5) . ' - ' . substr($hours['keluar'], 0, 5);
                                } elseif (isset($jadwal->jadwalKerja)) {
                                    $namaShift = $jadwal->jadwalKerja->nama;
                                    $jamKerja = $jadwal->jadwalKerja->jam_masuk . ' - ' . $jadwal->jadwalKerja->jam_keluar;
                                }
                            @endphp

                            <div class="flex items-center justify-between py-3 border-b border-slate-100">
                                <span class="text-slate-500 font-bold text-sm">Shift</span>
                                <span class="text-slate-800 font-black">{{ $namaShift }}</span>
                            </div>
                            <div class="flex items-center justify-between py-3">
                                <span class="text-slate-500 font-bold text-sm">Jam Kerja</span>
                                <span class="text-slate-800 font-black">{{ $jamKerja }}</span>
                            </div>
                        </div>
                    @else
                        <div class="py-12 text-center">
                             <svg class="w-12 h-12 text-slate-200 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                             <p class="text-slate-400 font-bold text-sm">Belum ada jadwal.</p>
                        </div>
                    @endif
                </div>

                <div class="bg-indigo-600 rounded-3xl p-8 text-white shadow-xl shadow-indigo-600/20">
                    <h4 class="text-lg font-bold mb-2">Cara Presensi Wajah</h4>
                    <ul class="text-indigo-100 text-xs font-medium space-y-3 mb-6">
                        <li class="flex gap-2"><span>1.</span><span>Pastikan wajah sudah terdaftar.</span></li>
                        <li class="flex gap-2"><span>2.</span><span>Aktifkan kamera.</span></li>
                        <li class="flex gap-2"><span>3.</span><span>Capture wajah dengan jelas.</span></li>
                        <li class="flex gap-2"><span>4.</span><span>GPS akan otomatis terdeteksi.</span></li>
                        <li class="flex gap-2"><span>5.</span><span>Klik konfirmasi.</span></li>
                    </ul>

                    <div class="pt-4 border-t border-indigo-400/30">
                        <p class="text-[10px] font-black uppercase tracking-widest text-indigo-200 mb-2">Lokasi GPS:</p>
                        <div class="bg-indigo-900/40 rounded-xl p-3 font-mono text-[10px]">
                            <p>Lat: <span x-text="$wire.latitude || '-'"></span></p>
                            <p>Lon: <span x-text="$wire.longitude || '-'"></span></p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    @endif

    @script
    <script>
        let stream = null;
        const video = document.getElementById("webcam");
        const canvas = document.getElementById("canvas");
        const placeholder = document.getElementById("placeholder");
        const btnStart = document.getElementById("btnStart");
        const btnSnap = document.getElementById("btnSnap");
 
        window.startCamera = async function() {
            if (!window.isSecureContext) {
                Swal.fire({ title: "Koneksi Tidak Aman!", text: "Akses kamera ditolak (Wajib HTTPS).", icon: "error" });
                return;
            }
 
            if (!navigator.mediaDevices?.getUserMedia) {
                alert("Browser tidak mendukung akses kamera.");
                return;
            }
 
            try {
                stream = await navigator.mediaDevices.getUserMedia({ video: true, audio: false });
                video.srcObject = stream;
                
                video.onloadedmetadata = () => {
                    video.play().then(() => {
                        video.classList.remove("hidden");
                        placeholder.classList.add("hidden");
                        btnStart.classList.add("hidden");
                        btnSnap.classList.remove("hidden");
                    });
                };
            } catch (err) {
                let msg = "Kamera gagal diakses.";
                if (err.name === "NotAllowedError") msg = "Izin kamera ditolak.";
                if (err.name === "NotFoundError") msg = "Kamera tidak ditemukan.";
                Swal.fire({ title: "Error!", text: msg, icon: "error" });
            }
        }
 
        // Threshold dari pengaturan admin (default 0.6). Distance < threshold dianggap cocok.
        const MATCH_THRESHOLD = {{ $faceVerificationThreshold ?? 0.6 }};
        let modelsLoaded = false;

        async function ensureModels() {
            if (modelsLoaded) return;

            // Paksa backend CPU jika WebGL tidak tersedia di perangkat ini
            try {
                if (faceapi.tf) {
                    await faceapi.tf.setBackend('cpu');
                    await faceapi.tf.ready();
                    console.log('✅ TensorFlow backend aktif:', faceapi.tf.getBackend());
                }
            } catch (e) {
                console.warn('⚠️ Gagal mengatur backend CPU:', e);
            }

            const MODEL_URL = 'https://justadudewhohacks.github.io/face-api.js/models/';
            await Promise.all([
                faceapi.nets.tinyFaceDetector.loadFromUri(MODEL_URL),
                faceapi.nets.faceLandmark68Net.loadFromUri(MODEL_URL),
                faceapi.nets.faceRecognitionNet.loadFromUri(MODEL_URL),
            ]);
            modelsLoaded = true;
        }

        async function descriptorFromImageElement(imgEl) {
            const det = await faceapi
                .detectSingleFace(imgEl, new faceapi.TinyFaceDetectorOptions())
                .withFaceLandmarks()
                .withFaceDescriptor();
            return det ? det.descriptor : null;
        }

        function showBadge(text, ok) {
            const badge = document.getElementById('verifyBadge');
            if (!badge) return;
            badge.classList.remove('hidden');
            badge.textContent = text;
            badge.style.backgroundColor = ok ? '#059669' : '#dc2626';
            badge.style.color = '#ffffff';
        }

        window.takeSnapshot = async function() {
            // Ambil frame dari kamera
            const context = canvas.getContext("2d", { willReadFrequently: true });
            canvas.width = video.videoWidth;
            canvas.height = video.videoHeight;
            context.drawImage(video, 0, 0, canvas.width, canvas.height);
            const imageData = canvas.toDataURL("image/jpeg");

            // Loading indicator
            Swal.fire({
                title: 'Memverifikasi Wajah...',
                text: 'Mohon tunggu, AI sedang mencocokkan wajah Anda.',
                allowOutsideClick: false,
                didOpen: () => Swal.showLoading()
            });

            try {
                await ensureModels();

                // 1. Descriptor dari wajah live (capture)
                const liveDescriptor = await descriptorFromImageElement(canvas);
                if (!liveDescriptor) {
                    Swal.fire({
                        title: "Wajah Tidak Terdeteksi!",
                        text: "Pastikan wajah Anda terlihat jelas di kamera, lalu coba lagi.",
                        icon: "error"
                    });
                    return;
                }

                // 2. Bandingkan dengan tiap foto enrollment
                const refImages = document.querySelectorAll('#refPhotos img');
                if (refImages.length === 0) {
                    Swal.fire({
                        title: "Data Wajah Tidak Ditemukan!",
                        text: "Foto enrollment tidak tersedia. Silakan daftar ulang wajah Anda.",
                        icon: "error"
                    });
                    return;
                }

                // Helper: timeout agar 1 foto bermasalah tidak menggantung proses
                const withTimeout = (promise, ms) => Promise.race([
                    promise,
                    new Promise((_, rej) => setTimeout(() => rej(new Error('timeout')), ms))
                ]);

                let bestDistance = Infinity;
                let processedCount = 0;

                for (const refImg of refImages) {
                    const src = refImg.getAttribute('src');
                    if (!src) continue;
                    try {
                        // Fetch ulang gambar via face-api (lebih robust daripada elemen <img>)
                        const loadedImg = await withTimeout(faceapi.fetchImage(src), 12000);
                        const refDescriptor = await descriptorFromImageElement(loadedImg);
                        if (refDescriptor) {
                            processedCount++;
                            const distance = faceapi.euclideanDistance(liveDescriptor, refDescriptor);
                            console.log('  • Foto ref distance:', distance.toFixed(4), src.split('/').pop());
                            if (distance < bestDistance) bestDistance = distance;
                        }
                    } catch (e) {
                        console.warn('Gagal memproses foto referensi:', src, e.message || e);
                    }
                }

                if (processedCount === 0) {
                    Swal.fire({
                        title: "Gagal Memuat Foto Referensi!",
                        html: "Tidak ada foto enrollment yang bisa diproses.<br>Pastikan koneksi ke server stabil, lalu coba lagi.",
                        icon: "error"
                    });
                    return;
                }

                console.log('🔍 Best distance:', bestDistance, '| threshold:', MATCH_THRESHOLD);

                if (bestDistance <= MATCH_THRESHOLD) {
                    // Wajah COCOK
                    const confidence = Math.max(0, Math.round((1 - bestDistance) * 100));
                    $wire.set("fotoCapture", imageData);
                    await $wire.call("markFaceVerified");

                    showBadge('✓ Wajah Cocok (' + confidence + '%)', true);
                    window.stopCamera();

                    Swal.fire({
                        title: "Wajah Terverifikasi!",
                        html: "Wajah Anda cocok dengan data terdaftar.<br><b>Tingkat kemiripan: " + confidence + "%</b><br><br>Silakan klik tombol konfirmasi absen.",
                        icon: "success",
                        confirmButtonColor: "#059669"
                    });
                } else {
                    // Wajah TIDAK cocok
                    showBadge('✗ Wajah Tidak Cocok', false);
                    await $wire.call("resetFaceVerification");

                    Swal.fire({
                        title: "Wajah Tidak Cocok!",
                        html: "Wajah yang terdeteksi <b>tidak cocok</b> dengan data terdaftar.<br>Pastikan Anda adalah pemilik akun ini dan pencahayaan cukup, lalu coba lagi.",
                        icon: "error",
                        confirmButtonColor: "#dc2626"
                    });
                }
            } catch (err) {
                console.error('Face matching error:', err);
                Swal.fire({
                    title: "Verifikasi Gagal!",
                    text: "Terjadi kesalahan saat memproses wajah: " + (err.message || err),
                    icon: "error"
                });
            }
        }
 
        window.stopCamera = function() {
            if (stream) {
                stream.getTracks().forEach(track => track.stop());
                video.classList.add("hidden");
                btnSnap.classList.add("hidden");
                btnStart.classList.remove("hidden");
                placeholder.classList.remove("hidden");
            }
        }
 
        window.getGPSCoordinates = function() {
            return new Promise((resolve, reject) => {
                if (!navigator.geolocation) {
                    reject(new Error("Browser tidak mendukung GPS"));
                    return;
                }
                
                navigator.geolocation.getCurrentPosition(
                    (position) => {
                        const coords = {
                            latitude: position.coords.latitude,
                            longitude: position.coords.longitude,
                            accuracy: position.coords.accuracy
                        };
                        
                        if (coords.accuracy > 1000) {
                            reject(new Error(`Akurasi GPS terlalu rendah (${Math.round(coords.accuracy)}m). Pindah ke area outdoor.`));
                            return;
                        }
                        resolve(coords);
                    },
                    (error) => reject(error),
                    { enableHighAccuracy: true, timeout: 15000, maximumAge: 0 }
                );
            });
        }

        window.handleClockIn = async function() {
            if (!$wire.get("fotoCapture")) {
                Swal.fire({ title: "Foto Belum Diambil!", text: "Silakan capture wajah terlebih dahulu.", icon: "error" });
                return;
            }

            const btn = document.getElementById("btnClockIn");
            const btnText = document.getElementById("btnClockInText");
            
            if (!btn || !btnText) return;
            
            btn.disabled = true;
            btnText.innerHTML = '⏳ Mengambil GPS...';
            
            try {
                const coords = await window.getGPSCoordinates();
                
                if (coords.latitude === 0 && coords.longitude === 0) {
                    throw new Error("Koordinat GPS tidak valid (0,0)");
                }
                
                await $wire.set("latitude", coords.latitude);
                await $wire.set("longitude", coords.longitude);
                
                btnText.innerHTML = '📍 Memproses...';
                await $wire.call("clockIn");
                
            } catch (error) {
                let errorMsg = "Gagal mendapatkan GPS. Pastikan GPS aktif.";
                if (error.code === 1) errorMsg = "Izin lokasi ditolak.";
                if (error.code === 2) errorMsg = "Lokasi tidak tersedia.";
                if (error.code === 3) errorMsg = "Timeout GPS.";
                if (error.message) errorMsg = error.message;
                
                Swal.fire({ title: "Error GPS!", text: errorMsg, icon: "error" });
                
                btn.disabled = false;
                btnText.innerHTML = 'Konfirmasi Absen Masuk';
            }
        }

        window.handleClockOut = async function() {
            if (!$wire.get("fotoCapture")) {
                Swal.fire({ title: "Foto Belum Diambil!", text: "Silakan capture wajah terlebih dahulu.", icon: "error" });
                return;
            }

            const btn = document.getElementById("btnClockOut");
            const btnText = document.getElementById("btnClockOutText");
            
            if (!btn || !btnText) return;
            
            btn.disabled = true;
            btnText.innerHTML = '⏳ Mengambil GPS...';
            
            try {
                const coords = await window.getGPSCoordinates();
                
                if (coords.latitude === 0 && coords.longitude === 0) {
                    throw new Error("Koordinat GPS tidak valid");
                }
                
                await $wire.set("latitude", coords.latitude);
                await $wire.set("longitude", coords.longitude);
                
                btnText.innerHTML = '📍 Memproses...';
                await $wire.call("clockOut");
                
            } catch (error) {
                let errorMsg = "Gagal mendapatkan GPS.";
                if (error.code === 1) errorMsg = "Izin lokasi ditolak.";
                if (error.code === 2) errorMsg = "Lokasi tidak tersedia.";
                if (error.code === 3) errorMsg = "Timeout GPS.";
                if (error.message) errorMsg = error.message;
                
                Swal.fire({ title: "Error GPS!", text: errorMsg, icon: "error" });
                
                btn.disabled = false;
                btnText.innerHTML = 'Konfirmasi Absen Pulang';
            }
        }

        function updateClock() {
            const d = new Date();
            const time = d.getHours().toString().padStart(2, "0") + ":" + 
                         d.getMinutes().toString().padStart(2, "0") + ":" + 
                         d.getSeconds().toString().padStart(2, "0");
            const el = document.getElementById("clock");
            if (el) el.innerText = time;
        }
        setInterval(updateClock, 1000);
        updateClock();
    </script>
    @endscript
</div>
