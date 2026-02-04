<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="dark">
    <head>
        @include('partials.head')
    </head>
    <body class="min-h-screen bg-white antialiased dark:bg-zinc-950 text-zinc-900 dark:text-zinc-100 selection:bg-blue-500 selection:text-white">
        <!-- Background Ornaments -->
        <div class="fixed inset-0 overflow-hidden pointer-events-none z-0">
            <div class="absolute -top-[10%] -left-[10%] w-[50%] h-[50%] bg-blue-500/10 dark:bg-blue-600/5 blur-[120px] rounded-full"></div>
            <div class="absolute -bottom-[10%] -right-[10%] w-[50%] h-[50%] bg-indigo-500/10 dark:bg-indigo-600/5 blur-[120px] rounded-full"></div>
            <!-- Grid Pattern -->
            <div class="absolute inset-0 opacity-[0.03] dark:opacity-[0.05]" style="background-image: radial-gradient(#4f46e5 0.5px, transparent 0.5px); background-size: 24px 24px;"></div>
        </div>

        <div class="relative z-10 flex min-h-screen flex-col items-center justify-center p-6 py-12 md:p-10">
            <div class="w-full max-w-md">
                <!-- Logo & Brand -->
                <a href="{{ route('home') }}" class="flex flex-col items-center gap-4 mb-10 group" wire:navigate>
                    <div class="size-14 bg-blue-600 rounded-2xl flex items-center justify-center shadow-2xl shadow-blue-500/20 group-hover:rotate-6 transition-transform">
                        <x-app-logo-icon class="size-8 text-white" />
                    </div>
                    <div class="flex flex-col items-center">
                        <span class="text-3xl font-black tracking-tighter">Skaneda Care</span>
                        <span class="text-[10px] font-black uppercase tracking-[0.3em] text-blue-600 dark:text-blue-400">SMKN 2 Sumedang</span>
                    </div>
                </a>

                <!-- Auth Card -->
                <div class="bg-white/50 dark:bg-zinc-900/50 backdrop-blur-3xl border border-zinc-200/50 dark:border-zinc-800/50 rounded-[2.5rem] p-8 md:p-12 shadow-[0_50px_100px_-20px_rgba(0,0,0,0.1)] dark:shadow-none animate-fadeIn">
                    {{ $slot }}
                </div>
                
                <!-- Simple Footer -->
                <p class="mt-8 text-center text-zinc-500 text-[10px] font-black uppercase tracking-widest opacity-50">
                    &copy; 2026 SMKN 2 - DIRANCANG UNTUK MASA DEPAN
                </p>
            </div>
        </div>
        @fluxScripts
    </body>
</html>
