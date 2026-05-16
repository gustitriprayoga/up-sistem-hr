<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title') - System Error</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap');
        body { font-family: 'Plus Jakarta Sans', sans-serif; }
    </style>
</head>
<body class="bg-slate-50 text-slate-900 min-h-screen flex items-center justify-center p-6 overflow-hidden">
    <div class="fixed inset-0 z-0 overflow-hidden pointer-events-none">
        <div class="absolute -top-[10%] -right-[5%] w-[400px] h-[400px] rounded-full bg-indigo-100/50 blur-[100px]"></div>
        <div class="absolute -bottom-[10%] -left-[5%] w-[400px] h-[400px] rounded-full bg-purple-100/50 blur-[100px]"></div>
    </div>

    <div class="max-w-lg w-full text-center relative z-10">
        <div class="mb-12 flex justify-center">
            @yield('visual')
        </div>
        
        <h1 class="text-7xl font-black text-slate-200 mb-4 tracking-tighter">@yield('code')</h1>
        <h2 class="text-3xl font-black text-slate-800 mb-3">@yield('title')</h2>
        <p class="text-slate-500 font-medium mb-10 leading-relaxed">
            @yield('message')
        </p>

        <a href="/" class="inline-flex items-center gap-2 px-8 py-4 bg-indigo-600 text-white font-bold rounded-2xl shadow-xl shadow-indigo-200 hover:bg-indigo-700 transition-all hover:-translate-y-1">
            <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><line x1="19" y1="12" x2="5" y2="12"></line><polyline points="12 19 5 12 12 5"></polyline></svg>
            Kembali ke Beranda
        </a>
    </div>
</body>
</html>
