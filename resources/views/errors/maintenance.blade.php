<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mode Pemeliharaan - Universitas Pahlawan HR System</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Inter', sans-serif; }
        .animate-float {
            animation: float 6s ease-in-out infinite;
        }
        @keyframes float {
            0%, 100% { transform: translateY(0px); }
            50% { transform: translateY(-20px); }
        }
        .animate-pulse-slow {
            animation: pulse 3s cubic-bezier(0.4, 0, 0.6, 1) infinite;
        }
    </style>
</head>
<body class="min-h-screen bg-gradient-to-br from-slate-900 via-indigo-950 to-slate-900 flex items-center justify-center p-6">
    <div class="text-center max-w-xl">
        <!-- Animated Icon -->
        <div class="relative mb-8">
            <div class="w-32 h-32 mx-auto bg-gradient-to-br from-amber-400 to-orange-500 rounded-3xl flex items-center justify-center shadow-2xl shadow-amber-500/30 animate-float">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-16 h-16 text-white" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path d="M14.7 6.3a1 1 0 0 0 0 1.4l1.6 1.6a1 1 0 0 0 1.4 0l3.77-3.77a6 6 0 0 1-7.94 7.94l-6.91 6.91a2.12 2.12 0 0 1-3-3l6.91-6.91a6 6 0 0 1 7.94-7.94l-3.76 3.76z"></path>
                </svg>
            </div>
            <!-- Pulse rings -->
            <div class="absolute inset-0 flex items-center justify-center pointer-events-none">
                <div class="w-40 h-40 rounded-full border-2 border-amber-500/20 animate-ping"></div>
            </div>
        </div>

        <!-- Title -->
        <h1 class="text-4xl font-black text-white tracking-tight mb-4">
            Sistem Dalam<br>Pemeliharaan
        </h1>

        <!-- Message -->
        <p class="text-lg text-slate-300 font-medium mb-8 leading-relaxed">
            {{ $message ?? 'Sistem sedang dalam pemeliharaan. Silakan coba beberapa saat lagi.' }}
        </p>

        <!-- Status Card -->
        <div class="bg-white/10 backdrop-blur-md rounded-3xl p-6 mb-8 border border-white/10">
            <div class="flex items-center justify-center gap-3 mb-4">
                <div class="w-3 h-3 bg-amber-400 rounded-full animate-pulse"></div>
                <span class="text-amber-400 font-bold text-sm uppercase tracking-widest">Sedang Dikerjakan</span>
            </div>
            <p class="text-slate-400 text-sm">
                Tim teknis kami sedang melakukan pemeliharaan sistem untuk meningkatkan kualitas layanan.
            </p>
        </div>

        <!-- Footer Info -->
        <div class="flex items-center justify-center gap-6 text-slate-500 text-xs font-medium">
            <div class="flex items-center gap-2">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <circle cx="12" cy="12" r="10"></circle>
                    <polyline points="12 6 12 12 16 14"></polyline>
                </svg>
                <span>Estimasi: 30-60 Menit</span>
            </div>
            <div class="flex items-center gap-2">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"></path>
                </svg>
                <span>Hotline: (021) 123-4567</span>
            </div>
        </div>

        <!-- Logo -->
        <div class="mt-12 pt-8 border-t border-white/10">
            <p class="text-slate-500 text-xs font-medium mb-2">Universitas Pahlawan</p>
            <p class="text-slate-600 text-[10px]">Human Resource Information System</p>
        </div>
    </div>
</body>
</html>
