
<div class="animate-fade-in-up">
    <!-- Header -->
    <div class="mb-8">
        <h2 class="text-2xl sm:text-3xl font-black text-slate-800 tracking-tight">Presensi Mandiri</h2>
        <p class="text-slate-500 font-medium mt-1">Lakukan absensi masuk dan pulang hari ini.</p>
    </div>

    @if($isLibur)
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
    @endif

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
                            @if($presensi && $presensi->latitude_masuk)
                                <p class="text-[10px] text-emerald-600 font-medium mt-1">Lokasi Tercatat</p>
                            @endif
                        </div>
                        <div class="p-6 rounded-2xl bg-rose-50 border border-rose-100">
                            <p class="text-rose-600 font-bold text-xs uppercase tracking-widest mb-2">Jam Pulang</p>
                            <p class="text-2xl font-black text-rose-800">{{ $presensi->jam_keluar ?? "--:--" }}</p>
                            @if($presensi && $presensi->latitude_keluar)
                                <p class="text-[10px] text-rose-600 font-medium mt-1">Lokasi Tercatat</p>
                            @endif
                        </div>
                    </div>
                </div>
            </div>

            <!-- Camera & Controls -->
            <div class="bg-white/80 backdrop-blur-xl border border-white/50 p-8 rounded-3xl shadow-xl shadow-slate-200/40">
                <h3 class="text-xl font-black text-slate-800 mb-6">Ambil Presensi</h3>
                
                <div class="space-y-6">
                    <div class="relative aspect-video bg-slate-900 rounded-2xl border-2 border-slate-200 flex flex-col items-center justify-center overflow-hidden shadow-inner">
                        <video id="webcam" autoplay playsinline class="w-full h-full object-cover hidden"></video>
                        <canvas id="canvas" class="hidden"></canvas>
                        
                        @if($foto)
                            <img src="{{ (is_string($foto) ? $foto : $foto->temporaryUrl()) }}" class="w-full h-full object-cover">
                        @else
                            <div id="placeholder" class="flex flex-col items-center text-slate-500 p-8 text-center">
                                <svg class="w-16 h-16 mb-4 opacity-20" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 9a2 2 0 012-2h.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.07 4h3.86a2 2 0 011.664.89l.812 1.22A2 2 0 0018.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 13a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                                <p class="font-bold text-sm">Klik "Aktifkan Kamera" untuk mengambil selfie</p>
                            </div>
                        @endif

                     <div class="absolute bottom-4 inset-x-0 flex justify-center gap-2">
                              <button type="button" x-on:click="window.startCamera()" id="btnStart" class="bg-white/90 hover:bg-white text-slate-800 px-4 py-2 rounded-xl text-xs font-black shadow-lg transition-all">
                                 Aktifkan Kamera
                              </button>
                              <button type="button" x-on:click="window.takeSnapshot()" id="btnSnap" class="hidden bg-indigo-600 hover:bg-indigo-700 text-white px-4 py-2 rounded-xl text-xs font-black shadow-lg transition-all">
                                 Ambil Foto
                              </button>
                         </div>
                    </div>
 
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        @if(!$presensi)
                            <button type="button" id="btnClockIn" onclick="window.handleClockIn()" class="w-full bg-emerald-600 text-white font-black py-4 px-6 rounded-2xl hover:bg-emerald-700 transition-all shadow-lg shadow-emerald-600/20 disabled:opacity-50 disabled:cursor-not-allowed">
                                <span id="btnClockInText">Konfirmasi Absen Masuk</span>
                            </button>
                        @elseif(!$presensi->jam_keluar)
                            <button type="button" id="btnClockOut" onclick="window.handleClockOut()" class="w-full bg-rose-600 text-white font-black py-4 px-6 rounded-2xl hover:bg-rose-700 transition-all shadow-lg shadow-rose-600/20 disabled:opacity-50 disabled:cursor-not-allowed">
                                <span id="btnClockOutText">Konfirmasi Absen Pulang</span>
                            </button>
                        @endif
                        
                        <button type="button" onclick="location.reload()" class="w-full bg-slate-200 text-slate-700 font-bold py-4 px-6 rounded-2xl hover:bg-slate-300 transition-all">
                            Reset Form
                        </button>
                    </div>
 
                    @error("foto") <span class="text-rose-500 text-xs font-bold">{{ $message }}</span> @enderror
                </div>
            </div>
        </div>
 
        <!-- Right Side -->
        <div class="space-y-8">
             <div class="bg-white/80 backdrop-blur-xl border border-white/50 p-8 rounded-3xl shadow-xl shadow-slate-200/40">
                <h3 class="text-xl font-black text-slate-800 mb-6">Informasi Jadwal</h3>
                @if($jadwal)
                    <div class="space-y-4">
                        @php
                            $namaShift = '-';
                            $jamKerja = '-';
                            $warna = 'slate';
                            
                            if (isset($jadwal->shift)) {
                                $namaShift = $jadwal->shift->nama;
                                $hours = $jadwal->shift->getHoursForDate(now());
                                $jamKerja = substr($hours['masuk'], 0, 5) . ' - ' . substr($hours['keluar'], 0, 5);
                                $warna = $jadwal->shift->warna ?? 'indigo';
                            } elseif (isset($jadwal->jadwalKerja)) {
                                $namaShift = $jadwal->jadwalKerja->nama;
                                $jamKerja = $jadwal->jadwalKerja->jam_masuk . ' - ' . $jadwal->jadwalKerja->jam_keluar;
                            }
                        @endphp

                        <div class="flex items-center justify-between py-3 border-b border-slate-100">
                            <span class="text-slate-500 font-bold text-sm">Shift</span>
                            <div class="flex items-center gap-2">
                                @if(isset($jadwal->shift))
                                    <div class="w-3 h-3 rounded-full" style="background-color: {{ $warna }}"></div>
                                @endif
                                <span class="text-slate-800 font-black">{{ $namaShift }}</span>
                            </div>
                        </div>
                        <div class="flex items-center justify-between py-3 border-b border-slate-100">
                            <span class="text-slate-500 font-bold text-sm">Jam Kerja</span>
                            <span class="text-slate-800 font-black">{{ $jamKerja }}</span>
                        </div>
                    </div>
                @else
                    <div class="py-12 text-center">
                         <svg class="w-12 h-12 text-slate-200 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                         <p class="text-slate-400 font-bold text-sm">Belum ada jadwal hari ini.</p>
                    </div>
                @endif
             </div>

             @if($isAdmin)
             <!-- Admin: Peta Lokasi yang Diizinkan -->
             <div class="bg-white/80 backdrop-blur-xl border border-white/50 p-8 rounded-3xl shadow-xl shadow-slate-200/40">
                 <div class="flex items-center justify-between mb-6">
                     <h3 class="text-xl font-black text-slate-800">Titik Lokasi yang Diizinkan</h3>
                     <span class="bg-amber-100 text-amber-700 text-xs font-bold px-3 py-1 rounded-full border border-amber-200">
                         👁️ Admin Only
                     </span>
                 </div>
                 
                 <div class="space-y-4">
                     <!-- Info Koordinat -->
                     <div class="bg-slate-50 rounded-2xl p-4 space-y-2">
                         <div class="flex items-center justify-between">
                             <span class="text-slate-500 font-bold text-sm">Latitude</span>
                             <span class="text-slate-800 font-mono font-black">{{ $campusLat }}</span>
                         </div>
                         <div class="flex items-center justify-between">
                             <span class="text-slate-500 font-bold text-sm">Longitude</span>
                             <span class="text-slate-800 font-mono font-black">{{ $campusLon }}</span>
                         </div>
                         <div class="flex items-center justify-between">
                             <span class="text-slate-500 font-bold text-sm">Radius</span>
                             <span class="text-emerald-600 font-black">{{ $radius }} meter</span>
                         </div>
                     </div>

                     <!-- Peta -->
                     <div class="relative rounded-2xl overflow-hidden border-2 border-slate-200" style="height: 300px;">
                         <div id="adminMap" class="w-full h-full bg-slate-100"></div>
                         <div class="absolute bottom-2 right-2 bg-white/90 backdrop-blur-sm px-3 py-1.5 rounded-lg text-xs font-bold text-slate-600 shadow-lg">
                             📍 Radius {{ $radius }}m
                         </div>
                     </div>

                     <!-- Tombol Update Lokasi -->
                     <div class="flex gap-2">
                         <button type="button" onclick="window.useCurrentLocation()" class="flex-1 bg-indigo-600 hover:bg-indigo-700 text-white font-bold py-3 px-4 rounded-xl transition-all shadow-lg shadow-indigo-600/20 text-sm">
                             📍 Gunakan Lokasi Saat Ini
                         </button>
                         <button type="button" onclick="window.copyCoordinates()" class="bg-slate-100 hover:bg-slate-200 text-slate-700 font-bold py-3 px-4 rounded-xl transition-all text-sm">
                             📋 Salin
                         </button>
                     </div>

                     <!-- Instruksi -->
                     <div class="bg-amber-50 border border-amber-200 rounded-xl p-4">
                         <p class="text-amber-800 text-xs font-medium">
                             <strong>💡 Tips:</strong> Klik tombol "Gunakan Lokasi Saat Ini" untuk mengatur koordinat kampus berdasarkan posisi Anda sekarang. Kemudian update di menu Pengaturan → Presensi.
                         </p>
                     </div>
                 </div>
             </div>
             @endif
 
             <div class="bg-indigo-600 rounded-3xl p-8 text-white shadow-xl shadow-indigo-600/20">
                <h4 class="text-lg font-bold mb-2">Instruksi Absensi</h4>
                <ul class="text-indigo-100 text-xs font-medium space-y-3 mb-6">
                    <li class="flex gap-2"><span>1.</span><span>Aktifkan kamera menggunakan tombol di atas.</span></li>
                    <li class="flex gap-2"><span>2.</span><span>Ambil foto selfie yang jelas (wajah terlihat).</span></li>
                    <li class="flex gap-2"><span>3.</span><span>Pastikan GPS aktif & izin lokasi diberikan.</span></li>
                    <li class="flex gap-2"><span>4.</span><span>Klik tombol konfirmasi untuk mengirim data.</span></li>
                </ul>
 
                <!-- Debug Location Helper -->
                <div class="pt-4 border-t border-indigo-400/30">
                    <div class="flex items-center justify-between mb-2">
                        <p class="text-[10px] font-black uppercase tracking-widest text-indigo-200">Koneksi & Lokasi:</p>
                        <template x-if="window.isSecureContext">
                            <span class="text-[9px] bg-emerald-500/20 text-emerald-200 px-2 py-0.5 rounded-full border border-emerald-500/30">SECURE (HTTPS)</span>
                        </template>
                        <template x-if="!window.isSecureContext">
                            <span class="text-[9px] bg-rose-500/20 text-rose-200 px-2 py-0.5 rounded-full border border-rose-500/30">UNSECURE (HTTP)</span>
                        </template>
                    </div>
                    <div class="bg-indigo-900/40 rounded-xl p-3 font-mono text-[10px] break-all">
                        <p>Lat: <span x-text="$wire.latitude || 'Mencari...'"></span></p>
                        <p>Lon: <span x-text="$wire.longitude || 'Mencari...'"></span></p>
                    </div>
                    <p class="mt-2 text-[9px] text-indigo-200 italic">*Akses kamera hanya aktif pada koneksi SECURE (HTTPS) atau localhost.</p>
                </div>
             </div>
        </div>
    </div>
 
    @script
    <script>
        let stream = null;
        const video = document.getElementById("webcam");
        const canvas = document.getElementById("canvas");
        const placeholder = document.getElementById("placeholder");
        const btnStart = document.getElementById("btnStart");
        const btnSnap = document.getElementById("btnSnap");
 
        window.startCamera = async function() {
            console.log("Memulai inisialisasi kamera...");
            
            if (!window.isSecureContext) {
                console.error("Bukan Secure Context (Bukan HTTPS/Localhost)");
                const msg = "Akses kamera ditolak karena koneksi tidak aman (Wajib HTTPS).";
                if (typeof Swal !== 'undefined') {
                    Swal.fire({ title: "Koneksi Tidak Aman!", text: msg, icon: "error" });
                } else {
                    alert(msg);
                }
                return;
            }
 
            if (!navigator.mediaDevices || !navigator.mediaDevices.getUserMedia) {
                console.error("MediaDevices API tidak didukung di browser ini.");
                alert("Browser Anda tidak mendukung akses kamera atau fitur ini diblokir.");
                return;
            }
 
            try {
                console.log("Meminta izin kamera...");
                stream = await navigator.mediaDevices.getUserMedia({ 
                    video: true, 
                    audio: false 
                });
                
                console.log("Izin diberikan, memasang stream ke video element...");
                video.srcObject = stream;
                
                video.onloadedmetadata = () => {
                    console.log("Metadata video dimuat, memulai pemutaran...");
                    video.play().then(() => {
                        console.log("Video berhasil diputar.");
                        video.classList.remove("hidden");
                        placeholder.classList.add("hidden");
                        btnStart.classList.add("hidden");
                        btnSnap.classList.remove("hidden");
                    }).catch(e => {
                        console.error("Gagal memutar video:", e);
                    });
                };
            } catch (err) {
                console.error("Error saat membuka kamera:", err);
                let msg = "Perangkat kamera tidak ditemukan atau izin akses ditolak.";
                if (err.name === "NotAllowedError") msg = "Izin kamera ditolak oleh user.";
                if (err.name === "NotFoundError") msg = "Kamera tidak ditemukan.";
                
                if (typeof Swal !== 'undefined') {
                    Swal.fire({ title: "Kamera Gagal!", text: msg + " (" + err.name + ")", icon: "error" });
                } else {
                    alert(msg);
                }
            }
        }
 
        window.takeSnapshot = function() {
            const context = canvas.getContext("2d");
            canvas.width = video.videoWidth;
            canvas.height = video.videoHeight;
            context.drawImage(video, 0, 0, canvas.width, canvas.height);
            
            canvas.toBlob(blob => {
                const file = new File([blob], "selfie.jpg", { type: "image/jpeg" });
                $wire.upload("foto", file, (uploadedFilename) => {
                    Swal.fire({
                        title: "Foto Berhasil Diambil!",
                        text: "Foto selfie Anda telah siap untuk diverifikasi.",
                        icon: "success",
                        timer: 2000,
                        showConfirmButton: false
                    });
                    window.stopCamera();
                });
            }, "image/jpeg");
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
 
        // Fungsi async untuk mendapatkan koordinat GPS
        window.getGPSCoordinates = function() {
            return new Promise((resolve, reject) => {
                if (!navigator.geolocation) {
                    reject(new Error("Browser tidak mendukung Geolocation API"));
                    return;
                }

                console.log("🌍 Memulai pengambilan koordinat GPS...");
                
                navigator.geolocation.getCurrentPosition(
                    (position) => {
                        const coords = {
                            latitude: position.coords.latitude,
                            longitude: position.coords.longitude,
                            accuracy: position.coords.accuracy
                        };
                        console.log("✅ GPS berhasil diambil:", coords);
                        
                        // Validasi accuracy - tolak jika terlalu buruk
                        const MAX_ACCURACY = 1000; // meter
                        if (coords.accuracy > MAX_ACCURACY) {
                            console.warn("⚠️ Accuracy GPS terlalu buruk:", coords.accuracy, "meter");
                            reject(new Error(
                                `Akurasi GPS terlalu rendah (${Math.round(coords.accuracy)} meter). ` +
                                `Untuk absensi yang akurat, diperlukan akurasi minimal ${MAX_ACCURACY} meter. ` +
                                `\n\nSaran:\n` +
                                `• Pindah ke area outdoor atau dekat jendela\n` +
                                `• Aktifkan "High Accuracy" mode di pengaturan lokasi\n` +
                                `• Gunakan smartphone dengan GPS (bukan laptop/desktop)\n` +
                                `• Tunggu beberapa saat hingga GPS mendapat sinyal yang lebih baik`
                            ));
                            return;
                        }
                        
                        resolve(coords);
                    },
                    (error) => {
                        console.error("❌ GPS gagal diambil:", error);
                        reject(error);
                    },
                    {
                        enableHighAccuracy: true,
                        timeout: 15000, // Increase timeout to 15s for better GPS lock
                        maximumAge: 0
                    }
                );
            });
        }

        // Handler untuk Clock In
        window.handleClockIn = async function() {
            const btn = document.getElementById("btnClockIn");
            const btnText = document.getElementById("btnClockInText");
            
            if (!btn || !btnText) return;
            
            // Disable button dan tampilkan loading
            btn.disabled = true;
            btnText.innerHTML = '⏳ Mengambil lokasi GPS...';
            
            try {
                // Tunggu GPS selesai diambil
                const coords = await window.getGPSCoordinates();
                
                console.log("📍 Koordinat GPS yang akan dikirim:", coords);
                console.log("   Latitude:", coords.latitude);
                console.log("   Longitude:", coords.longitude);
                console.log("   Accuracy:", coords.accuracy, "meter");
                
                // Validasi koordinat tidak boleh 0,0
                if (coords.latitude === 0 && coords.longitude === 0) {
                    throw new Error("Koordinat GPS tidak valid (0,0)");
                }
                
                // Set koordinat ke Livewire property
                await $wire.set("latitude", coords.latitude);
                await $wire.set("longitude", coords.longitude);
                
                // Verifikasi koordinat sudah ter-set dengan benar
                const verifyLat = $wire.get("latitude");
                const verifyLon = $wire.get("longitude");
                console.log("✅ Verifikasi koordinat di Livewire:");
                console.log("   Latitude:", verifyLat);
                console.log("   Longitude:", verifyLon);
                
                if (verifyLat !== coords.latitude || verifyLon !== coords.longitude) {
                    console.error("❌ Koordinat tidak ter-update dengan benar!");
                    console.error("   Expected:", coords.latitude, coords.longitude);
                    console.error("   Got:", verifyLat, verifyLon);
                    throw new Error("Koordinat tidak ter-update dengan benar di Livewire");
                }
                
                // Update button text
                btnText.innerHTML = '📍 Memproses presensi...';
                
                // Panggil method Livewire
                await $wire.call("clockIn");
                
            } catch (error) {
                console.error("❌ Error saat clock in:", error);
                
                let errorMsg = "Gagal mendapatkan lokasi GPS. Pastikan GPS aktif dan izin lokasi diberikan.";
                if (error.code === 1) errorMsg = "Izin lokasi ditolak. Silakan aktifkan izin lokasi di browser Anda.";
                if (error.code === 2) errorMsg = "Lokasi tidak tersedia. Pastikan GPS perangkat Anda aktif.";
                if (error.code === 3) errorMsg = "Waktu pengambilan lokasi habis. Silakan coba lagi.";
                if (error.message) errorMsg = error.message;
                
                Swal.fire({
                    title: "Gagal Mengambil Lokasi!",
                    text: errorMsg,
                    icon: "error",
                    confirmButtonColor: "#4f46e5"
                });
                
                // Reset button
                btn.disabled = false;
                btnText.innerHTML = 'Konfirmasi Absen Masuk';
            }
        }

        // Handler untuk Clock Out
        window.handleClockOut = async function() {
            const btn = document.getElementById("btnClockOut");
            const btnText = document.getElementById("btnClockOutText");
            
            if (!btn || !btnText) return;
            
            // Disable button dan tampilkan loading
            btn.disabled = true;
            btnText.innerHTML = '⏳ Mengambil lokasi GPS...';
            
            try {
                // Tunggu GPS selesai diambil
                const coords = await window.getGPSCoordinates();
                
                console.log("📍 Koordinat GPS yang akan dikirim (Clock Out):", coords);
                console.log("   Latitude:", coords.latitude);
                console.log("   Longitude:", coords.longitude);
                console.log("   Accuracy:", coords.accuracy, "meter");
                
                // Validasi koordinat tidak boleh 0,0
                if (coords.latitude === 0 && coords.longitude === 0) {
                    throw new Error("Koordinat GPS tidak valid (0,0)");
                }
                
                // Set koordinat ke Livewire property
                await $wire.set("latitude", coords.latitude);
                await $wire.set("longitude", coords.longitude);
                
                // Verifikasi koordinat sudah ter-set dengan benar
                const verifyLat = $wire.get("latitude");
                const verifyLon = $wire.get("longitude");
                console.log("✅ Verifikasi koordinat di Livewire:");
                console.log("   Latitude:", verifyLat);
                console.log("   Longitude:", verifyLon);
                
                if (verifyLat !== coords.latitude || verifyLon !== coords.longitude) {
                    console.error("❌ Koordinat tidak ter-update dengan benar!");
                    console.error("   Expected:", coords.latitude, coords.longitude);
                    console.error("   Got:", verifyLat, verifyLon);
                    throw new Error("Koordinat tidak ter-update dengan benar di Livewire");
                }
                
                // Update button text
                btnText.innerHTML = '📍 Memproses presensi...';
                
                // Panggil method Livewire
                await $wire.call("clockOut");
                
            } catch (error) {
                console.error("❌ Error saat clock out:", error);
                
                let errorMsg = "Gagal mendapatkan lokasi GPS. Pastikan GPS aktif dan izin lokasi diberikan.";
                if (error.code === 1) errorMsg = "Izin lokasi ditolak. Silakan aktifkan izin lokasi di browser Anda.";
                if (error.code === 2) errorMsg = "Lokasi tidak tersedia. Pastikan GPS perangkat Anda aktif.";
                if (error.code === 3) errorMsg = "Waktu pengambilan lokasi habis. Silakan coba lagi.";
                if (error.message) errorMsg = error.message;
                
                Swal.fire({
                    title: "Gagal Mengambil Lokasi!",
                    text: errorMsg,
                    icon: "error",
                    confirmButtonColor: "#4f46e5"
                });
                
                // Reset button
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

        // ============================================
        // ADMIN MAP FUNCTIONS (Hanya untuk Admin)
        // ============================================
        
        // Inisialisasi peta admin jika elemen ada
        const adminMapEl = document.getElementById("adminMap");
        if (adminMapEl) {
            // Load Leaflet CSS
            const leafletCSS = document.createElement('link');
            leafletCSS.rel = 'stylesheet';
            leafletCSS.href = 'https://unpkg.com/leaflet@1.9.4/dist/leaflet.css';
            leafletCSS.integrity = 'sha256-p4NxAoJBhIIN+hmNHrzRCf9tD/miZyoHS5obTRR9BMY=';
            leafletCSS.crossOrigin = '';
            document.head.appendChild(leafletCSS);

            // Load Leaflet JS
            const leafletJS = document.createElement('script');
            leafletJS.src = 'https://unpkg.com/leaflet@1.9.4/dist/leaflet.js';
            leafletJS.integrity = 'sha256-20nQCchB9co0qIjJZRGuk2/Z9VM+kNiyxNV1lvTlZBo=';
            leafletJS.crossOrigin = '';
            leafletJS.onload = function() {
                initAdminMap();
            };
            document.head.appendChild(leafletJS);
        }

        function initAdminMap() {
            const mapEl = document.getElementById("adminMap");
            if (!mapEl || !window.L) return;

            const campusLat = {{ $campusLat ?? 0 }};
            const campusLon = {{ $campusLon ?? 0 }};
            const radius = {{ $radius ?? 100 }};

            // Inisialisasi peta
            const map = L.map('adminMap').setView([campusLat, campusLon], 17);

            // Tambahkan tile layer (OpenStreetMap)
            L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                attribution: '© OpenStreetMap contributors'
            }).addTo(map);

            // Tambahkan marker untuk lokasi kampus
            const campusMarker = L.marker([campusLat, campusLon]).addTo(map);
            campusMarker.bindPopup('<b>📍 Lokasi Kampus</b><br>Koordinat: ' + campusLat + ', ' + campusLon).openPopup();

            // Tambahkan circle untuk radius yang diizinkan
            const campusCircle = L.circle([campusLat, campusLon], {
                color: '#10b981',
                fillColor: '#10b981',
                fillOpacity: 0.15,
                radius: radius
            }).addTo(map);

            // Simpan referensi ke window untuk akses global
            window.adminMapInstance = map;
            window.campusMarker = campusMarker;
            window.campusCircle = campusCircle;

            // Coba dapatkan lokasi user saat ini
            if (navigator.geolocation) {
                navigator.geolocation.getCurrentPosition(
                    (position) => {
                        const userLat = position.coords.latitude;
                        const userLon = position.coords.longitude;
                        
                        // Tambahkan marker untuk lokasi user
                        const userMarker = L.marker([userLat, userLon], {
                            icon: L.divIcon({
                                className: 'user-location-marker',
                                html: '<div style="background-color: #6366f1; width: 12px; height: 12px; border-radius: 50%; border: 2px solid white; box-shadow: 0 0 10px rgba(99, 102, 241, 0.5);"></div>',
                                iconSize: [12, 12],
                                iconAnchor: [6, 6]
                            })
                        }).addTo(map);
                        userMarker.bindPopup('<b>📍 Lokasi Anda</b><br>Koordinat: ' + userLat.toFixed(6) + ', ' + userLon.toFixed(6));

                        // Hitung jarak ke kampus
                        const distance = calculateDistanceHaversine(userLat, userLon, campusLat, campusLon);
                        console.log('Jarak dari lokasi Anda ke kampus:', distance.toFixed(2), 'meter');
                    },
                    (error) => {
                        console.log('Tidak dapat mengambil lokasi user:', error.message);
                    },
                    { enableHighAccuracy: true, timeout: 5000 }
                );
            }
        }

        // Fungsi Haversine untuk menghitung jarak (di JavaScript)
        function calculateDistanceHaversine(lat1, lon1, lat2, lon2) {
            const R = 6371000; // Radius bumi dalam meter
            const dLat = (lat2 - lat1) * Math.PI / 180;
            const dLon = (lon2 - lon1) * Math.PI / 180;
            const a = Math.sin(dLat/2) * Math.sin(dLat/2) +
                      Math.cos(lat1 * Math.PI / 180) * Math.cos(lat2 * Math.PI / 180) *
                      Math.sin(dLon/2) * Math.sin(dLon/2);
            const c = 2 * Math.atan2(Math.sqrt(a), Math.sqrt(1-a));
            return R * c;
        }

        // Fungsi untuk menggunakan lokasi saat ini
        window.useCurrentLocation = async function() {
            if (!navigator.geolocation) {
                Swal.fire({
                    title: "GPS Tidak Didukung!",
                    text: "Browser Anda tidak mendukung Geolocation API.",
                    icon: "error",
                    confirmButtonColor: "#4f46e5"
                });
                return;
            }

            Swal.fire({
                title: "Mengambil Lokasi...",
                text: "Mohon tunggu, sedang mengambil koordinat GPS Anda.",
                allowOutsideClick: false,
                didOpen: () => {
                    Swal.showLoading();
                }
            });

            try {
                const position = await new Promise((resolve, reject) => {
                    navigator.geolocation.getCurrentPosition(resolve, reject, {
                        enableHighAccuracy: true,
                        timeout: 15000,
                        maximumAge: 0
                    });
                });

                const newLat = position.coords.latitude;
                const newLon = position.coords.longitude;
                const accuracy = position.coords.accuracy;

                Swal.fire({
                    title: "Lokasi Ditemukan!",
                    html: `
                        <div class="text-left space-y-2">
                            <p><strong>Latitude:</strong> ${newLat.toFixed(6)}</p>
                            <p><strong>Longitude:</strong> ${newLon.toFixed(6)}</p>
                            <p><strong>Akurasi:</strong> ±${accuracy.toFixed(0)} meter</p>
                        </div>
                        <p class="text-xs text-slate-500 mt-4">
                            Salin koordinat ini dan update di menu Pengaturan → Presensi
                        </p>
                    `,
                    icon: "success",
                    confirmButtonColor: "#4f46e5",
                    showCancelButton: true,
                    cancelButtonText: "Tutup",
                    confirmButtonText: "📋 Salin Koordinat"
                }).then((result) => {
                    if (result.isConfirmed) {
                        window.copyCoordinates(newLat, newLon);
                    }
                });

                // Update peta jika ada
                if (window.adminMapInstance && window.campusMarker && window.campusCircle) {
                    window.campusMarker.setLatLng([newLat, newLon]);
                    window.campusCircle.setLatLng([newLat, newLon]);
                    window.adminMapInstance.setView([newLat, newLon], 17);
                }

            } catch (error) {
                let errorMsg = "Gagal mendapatkan lokasi GPS.";
                if (error.code === 1) errorMsg = "Izin lokasi ditolak. Silakan aktifkan izin lokasi di browser Anda.";
                if (error.code === 2) errorMsg = "Lokasi tidak tersedia. Pastikan GPS perangkat Anda aktif.";
                if (error.code === 3) errorMsg = "Waktu pengambilan lokasi habis. Silakan coba lagi.";

                Swal.fire({
                    title: "Gagal Mengambil Lokasi!",
                    text: errorMsg,
                    icon: "error",
                    confirmButtonColor: "#4f46e5"
                });
            }
        };

        // Fungsi untuk menyalin koordinat
        window.copyCoordinates = function(lat, lon) {
            const campusLat = lat || {{ $campusLat ?? 0 }};
            const campusLon = lon || {{ $campusLon ?? 0 }};
            const coordText = campusLat.toFixed(6) + ', ' + campusLon.toFixed(6);

            navigator.clipboard.writeText(coordText).then(() => {
                Swal.fire({
                    title: "Tersalin!",
                    text: "Koordinat " + coordText + " telah disalin ke clipboard.",
                    icon: "success",
                    confirmButtonColor: "#4f46e5",
                    timer: 2000,
                    timerProgressBar: true
                });
            }).catch(() => {
                // Fallback untuk browser lama
                const textArea = document.createElement("textarea");
                textArea.value = coordText;
                document.body.appendChild(textArea);
                textArea.select();
                document.execCommand("copy");
                document.body.removeChild(textArea);

                Swal.fire({
                    title: "Tersalin!",
                    text: "Koordinat " + coordText + " telah disalin ke clipboard.",
                    icon: "success",
                    confirmButtonColor: "#4f46e5",
                    timer: 2000,
                    timerProgressBar: true
                });
            });
        };
    </script>
    @endscript
</div>
