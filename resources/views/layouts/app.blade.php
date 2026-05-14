<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    @PwaHead
    <title>{{ $title ?? 'Sistem HR Universitas Pahlawan' }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body
    class="bg-slate-50 text-slate-900 font-sans antialiased min-h-screen selection:bg-indigo-500 selection:text-white flex flex-col">
    <div class="relative flex-grow flex flex-col">
        <!-- Background Shapes / Glassmorphism Base -->
        <div class="fixed inset-0 z-0 overflow-hidden pointer-events-none">
            <div
                class="absolute -top-[25%] -right-[10%] w-[800px] h-[800px] rounded-full bg-gradient-to-br from-indigo-300/40 to-purple-300/40 blur-[120px] mix-blend-multiply opacity-80 animate-blob">
            </div>
            <div
                class="absolute -bottom-[25%] -left-[10%] w-[600px] h-[600px] rounded-full bg-gradient-to-tr from-blue-300/40 to-cyan-300/40 blur-[120px] mix-blend-multiply opacity-80 animate-blob animation-delay-2000">
            </div>
            <div
                class="absolute top-[20%] left-[20%] w-[500px] h-[500px] rounded-full bg-gradient-to-r from-pink-300/30 to-rose-300/30 blur-[100px] mix-blend-multiply opacity-80 animate-blob animation-delay-4000">
            </div>
        </div>

        <!-- Header / Navigation -->
        <header
            class="relative z-20 bg-white/60 backdrop-blur-lg border-b border-white/50 sticky top-0 shadow-sm shadow-slate-200/50">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="flex justify-between items-center h-20">
                    <div class="flex items-center gap-3">
                        <img src="{{ asset('images/logo_transparent.png') }}" alt="Logo UP"
                            class="w-12 h-12 object-contain drop-shadow-md">
                        <span
                            class="font-extrabold text-2xl tracking-tight bg-clip-text text-transparent bg-gradient-to-r from-indigo-700 to-purple-700">Sistem
                            HR</span>
                    </div>
                    <nav class="hidden md:flex items-center space-x-10">
                        <a href="{{ route('home') }}"
                            class="text-sm font-semibold {{ request()->routeIs('home') ? 'text-indigo-600' : 'text-slate-700 hover:text-indigo-600' }} transition-colors">Beranda</a>
                        <a href="{{ route('tentang') }}"
                            class="text-sm font-semibold {{ request()->routeIs('tentang') ? 'text-indigo-600' : 'text-slate-700 hover:text-indigo-600' }} transition-colors">Tentang</a>
                        <a href="{{ route('bantuan') }}"
                            class="text-sm font-semibold {{ request()->routeIs('bantuan') ? 'text-indigo-600' : 'text-slate-700 hover:text-indigo-600' }} transition-colors">Pusat
                            Bantuan</a>
                    </nav>
                    <div class="flex items-center gap-4">
                        @auth
                            <a href="{{ route('dashboard') }}"
                                class="text-sm font-bold px-6 py-2.5 rounded-xl text-white bg-indigo-600 hover:bg-indigo-700 shadow-md shadow-indigo-600/20 transition-all hover:-translate-y-0.5">Dashboard</a>
                        @else
                            <a href="{{ route('login') }}"
                                class="text-sm font-bold px-6 py-2.5 rounded-xl text-white bg-indigo-600 hover:bg-indigo-700 shadow-md shadow-indigo-600/20 transition-all hover:-translate-y-0.5">Masuk</a>
                        @endauth
                    </div>
                </div>
            </div>
        </header>

        <!-- Main Content -->
        <main
            class="relative z-10 flex-grow flex flex-col justify-center w-full max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
            {{ $slot }}
        </main>

        <!-- Footer -->
        <footer class="relative z-20 bg-white/40 backdrop-blur-md border-t border-white/50 mt-auto">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6">
                <p class="text-center text-sm font-medium text-slate-500">
                    &copy; {{ date('Y') }} Universitas Pahlawan Tuanku Tambusai. All rights reserved.
                </p>
            </div>
        </footer>
    </div>
    @RegisterServiceWorkerScript
</body>

</html>
