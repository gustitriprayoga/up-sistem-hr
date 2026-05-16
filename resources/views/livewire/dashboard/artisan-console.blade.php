<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>System Kernel - Console</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Fira+Code:wght@300;400;500;600;700&display=swap');
        body {
            font-family: 'Fira Code', monospace;
            background-color: #020617;
        }
        .terminal-glow {
            box-shadow: 0 0 20px rgba(99, 102, 241, 0.1);
        }
        .custom-scrollbar::-webkit-scrollbar {
            width: 4px;
        }
        .custom-scrollbar::-webkit-scrollbar-track {
            background: transparent;
        }
        .custom-scrollbar::-webkit-scrollbar-thumb {
            background-color: #334155;
            border-radius: 10px;
        }
    </style>
</head>
<body class="text-slate-300 min-h-screen flex flex-col p-4 md:p-8">
    
    <div class="max-w-6xl mx-auto w-full flex-1 flex flex-col">
        <!-- Kernel Header -->
        <div class="flex items-center justify-between mb-8 border-b border-slate-800 pb-4">
            <div class="flex items-center gap-4">
                <div class="w-3 h-3 rounded-full bg-red-500 animate-pulse"></div>
                <h1 class="text-xl font-bold tracking-tighter text-indigo-400">CORE_KERNEL_v1.0</h1>
            </div>
            <div class="text-[10px] uppercase tracking-[0.2em] text-slate-500 font-bold">
                Status: <span class="text-emerald-500">Authorized_Access</span>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-4 gap-8 flex-1">
            <!-- Command Module -->
            <div class="lg:col-span-1 space-y-8">
                <div>
                    <h3 class="text-xs font-black text-slate-500 uppercase tracking-widest mb-4">DB_OPERATIONS</h3>
                    <div class="flex flex-col gap-2">
                        <button wire:click="runCommand('migrate')" class="text-left px-4 py-2 border border-slate-800 rounded hover:bg-slate-800 hover:text-white transition-all text-sm group flex justify-between items-center">
                            <span>MIGRATE</span>
                            <span class="text-[10px] opacity-0 group-hover:opacity-100 transition-opacity">EXEC</span>
                        </button>
                        <button wire:click="runCommand('migrate:fresh', {'--seed': true})" 
                            onclick="confirm('WIPE ALL DATA AND RE-SEED?') || event.stopImmediatePropagation()"
                            class="text-left px-4 py-2 border border-red-900/30 text-red-400 rounded hover:bg-red-900/20 transition-all text-sm group flex justify-between items-center">
                            <span>FRESH_SEED</span>
                            <span class="text-[10px] opacity-0 group-hover:opacity-100 transition-opacity italic font-bold">DANGER</span>
                        </button>
                    </div>
                </div>

                <div>
                    <h3 class="text-xs font-black text-slate-500 uppercase tracking-widest mb-4">SYS_MAINTENANCE</h3>
                    <div class="flex flex-col gap-2">
                        <button wire:click="runCommand('optimize')" class="text-left px-4 py-2 border border-slate-800 rounded hover:bg-slate-800 hover:text-white transition-all text-sm">OPTIMIZE</button>
                        <button wire:click="runCommand('cache:clear')" class="text-left px-4 py-2 border border-slate-800 rounded hover:bg-slate-800 hover:text-white transition-all text-sm">CLEAR_CACHE</button>
                        <button wire:click="runCommand('view:clear')" class="text-left px-4 py-2 border border-slate-800 rounded hover:bg-slate-800 hover:text-white transition-all text-sm">CLEAR_VIEWS</button>
                    </div>
                </div>

                <div>
                    <h3 class="text-xs font-black text-slate-500 uppercase tracking-widest mb-4">INPUT_SHELL</h3>
                    <div class="relative">
                        <input type="text" wire:model="command" placeholder="artisan command..." 
                            class="w-full bg-slate-900 border border-slate-800 rounded px-4 py-2 text-sm focus:outline-none focus:border-indigo-500 text-indigo-400 placeholder:text-slate-700">
                        <button wire:click="runCustomCommand" class="absolute right-2 top-2 text-slate-600 hover:text-indigo-400 transition">
                            <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="9 18 15 12 9 6"></polyline></svg>
                        </button>
                    </div>
                </div>

                <div class="pt-8 mt-8 border-t border-slate-900">
                    <a href="{{ route('dashboard') }}" class="text-[10px] text-slate-600 hover:text-slate-400 flex items-center gap-2 transition-colors uppercase font-bold tracking-widest">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-3 h-3" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="19" y1="12" x2="5" y2="12"></line><polyline points="12 19 5 12 12 5"></polyline></svg>
                        Exit_Terminal
                    </a>
                </div>
            </div>

            <!-- Main Shell Output -->
            <div class="lg:col-span-3 flex flex-col">
                <div class="flex-1 bg-[#010409] border border-slate-800 rounded-lg overflow-hidden flex flex-col terminal-glow">
                    <div class="bg-slate-900/50 px-4 py-2 border-b border-slate-800 flex items-center justify-between">
                        <div class="flex gap-2">
                            <div class="w-2.5 h-2.3 rounded-full bg-slate-800"></div>
                            <div class="w-2.5 h-2.3 rounded-full bg-slate-800"></div>
                            <div class="w-2.5 h-2.3 rounded-full bg-slate-800"></div>
                        </div>
                        <span class="text-[10px] text-slate-600 font-mono tracking-widest">tty1 — active</span>
                        <button wire:click="$set('output', 'Terminal reset.')" class="text-[10px] text-slate-700 hover:text-slate-500">RESET</button>
                    </div>
                    <div class="flex-1 p-6 overflow-auto custom-scrollbar font-mono text-sm leading-relaxed">
                        <div wire:loading wire:target="runCommand, runCustomCommand" class="text-indigo-500 mb-4 animate-pulse">
                            [ PROCESSING_SYSTEM_REQUEST... ]
                        </div>
                        <pre class="whitespace-pre-wrap text-indigo-400/90 text-xs md:text-sm">{{ $output }}</pre>
                        <div class="h-4"></div>
                    </div>
                </div>
            </div>
        </div>
        
        <footer class="mt-8 text-center">
            <p class="text-[10px] text-slate-700 font-bold uppercase tracking-[0.4em]">Proprietary System — Unauthorized Duplication Prohibited</p>
        </footer>
    </div>

    <script>
        document.addEventListener('livewire:initialized', () => {
             @this.on('alert', (event) => {
                 // Subtle console logging instead of big popups
                 console.log('%c [SYS_LOG] ' + event[0].message, 'color: #818cf8; font-weight: bold;');
                 
                 // If failure, maybe a subtle indicator
                 if(event[0].type === 'error') {
                    Swal.fire({
                        toast: true,
                        position: 'top-end',
                        icon: 'error',
                        title: 'Execution Error',
                        background: '#020617',
                        color: '#f87171',
                        showConfirmButton: false,
                        timer: 3000
                    });
                 }
             });
        });
    </script>
</body>
</html>
