<div class="flex flex-col items-center justify-center min-h-[80vh] w-full animate-fade-in-up">
    <div class="w-full max-w-md bg-white/70 backdrop-blur-xl border border-white p-8 rounded-3xl shadow-2xl shadow-indigo-100/50 relative overflow-hidden">
        
        <!-- Decorative blur behind form -->
        <div class="absolute -top-20 -right-20 w-40 h-40 bg-purple-300/40 blur-[50px] rounded-full pointer-events-none"></div>
        <div class="absolute -bottom-20 -left-20 w-40 h-40 bg-indigo-300/40 blur-[50px] rounded-full pointer-events-none"></div>

        <div class="relative z-10">
            <div class="text-center mb-8">
                <div class="w-20 h-20 mx-auto bg-white rounded-full flex items-center justify-center shadow-lg shadow-indigo-500/20 mb-4 transform hover:scale-105 transition-transform">
                    <img src="{{ asset('images/logo_transparent.png') }}" alt="Logo UP" class="w-14 h-14 object-contain">
                </div>
                <h2 class="text-3xl font-extrabold text-slate-800 tracking-tight">Masuk Sistem</h2>
                <p class="text-sm text-slate-500 mt-2 font-medium">Gunakan Akun Universitas Pahlawan Anda</p>
            </div>

            <form wire:submit.prevent="authenticate" class="space-y-6">
                @if (session()->has('error'))
                    <div class="p-4 rounded-xl bg-red-50 border border-red-100 text-red-600 text-sm font-medium animate-pulse">
                        {{ session('error') }}
                    </div>
                @endif

                <div>
                    <label for="username" class="block text-sm font-bold text-slate-700 mb-2">Username / NIP / NIDN</label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                            <svg class="h-5 w-5 text-slate-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                            </svg>
                        </div>
                        <input wire:model="username" id="username" type="text" required class="block w-full pl-11 pr-4 py-3.5 bg-white/50 border border-slate-200 rounded-xl text-slate-800 focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition-all font-medium placeholder:font-normal" placeholder="Masukkan Username">
                    </div>
                    @error('username') <span class="text-red-500 text-xs font-medium mt-1">{{ $message }}</span> @enderror
                </div>

                <div>
                    <label for="password" class="block text-sm font-bold text-slate-700 mb-2">Password</label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                            <svg class="h-5 w-5 text-slate-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
                            </svg>
                        </div>
                        <input wire:model="password" id="password" type="password" required class="block w-full pl-11 pr-4 py-3.5 bg-white/50 border border-slate-200 rounded-xl text-slate-800 focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition-all font-medium placeholder:font-normal" placeholder="••••••••">
                    </div>
                    @error('password') <span class="text-red-500 text-xs font-medium mt-1">{{ $message }}</span> @enderror
                </div>

                <div class="flex items-center justify-between">
                    <div class="flex items-center">
                        <input wire:model="remember" id="remember" type="checkbox" class="h-4 w-4 text-indigo-600 focus:ring-indigo-500 border-slate-300 rounded text-indigo-600 transition-all">
                        <label for="remember" class="ml-2 block text-sm font-medium text-slate-600">
                            Ingat Saya
                        </label>
                    </div>
                    
                    <div class="text-sm">
                        <a href="#" class="font-bold text-indigo-600 hover:text-indigo-500 transition-colors">
                            Lupa Password?
                        </a>
                    </div>
                </div>

                <div>
                    <button type="submit" class="w-full flex justify-center py-3.5 px-4 border border-transparent rounded-xl shadow-lg shadow-indigo-600/30 text-base font-bold text-white bg-gradient-to-r from-indigo-600 to-purple-600 hover:from-indigo-700 hover:to-purple-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 hover:-translate-y-0.5 transition-all">
                        <span wire:loading.remove wire:target="authenticate">Masuk</span>
                        <span wire:loading wire:target="authenticate" class="flex items-center">
                            <svg class="animate-spin -ml-1 mr-3 h-5 w-5 text-white" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                            </svg>
                            Memproses...
                        </span>
                    </button>
                </div>
            </form>
            
            <div class="mt-8 text-center text-xs text-slate-500 font-medium">
                Sistem Terintegrasi API Universitas Pahlawan Tuanku Tambusai
            </div>
        </div>
    </div>
</div>
