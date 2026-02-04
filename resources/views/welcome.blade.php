<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="dark">
    <head>
        @include('partials.head')
        <style>
            @keyframes fadeIn {
                from { opacity: 0; transform: translateY(20px); }
                to { opacity: 1; transform: translateY(0); }
            }
            .animate-fadeIn {
                animation: fadeIn 0.8s ease-out forwards;
            }
            .delay-150 { animation-delay: 0.15s; }
            .delay-300 { animation-delay: 0.3s; }
        </style>
    </head>
    <body class="antialiased bg-white dark:bg-zinc-950 text-zinc-900 dark:text-zinc-100 selection:bg-blue-500 selection:text-white overflow-x-hidden">
        <!-- Background Ornaments -->
        <div class="fixed inset-0 overflow-hidden pointer-events-none z-0">
            <div class="absolute -top-[10%] -left-[10%] w-[50%] h-[50%] bg-blue-500/10 dark:bg-blue-600/5 blur-[120px] rounded-full"></div>
            <div class="absolute -bottom-[10%] -right-[10%] w-[50%] h-[50%] bg-indigo-500/10 dark:bg-indigo-600/5 blur-[120px] rounded-full"></div>
            
            <!-- Grid Pattern -->
            <div class="absolute inset-0 opacity-[0.03] dark:opacity-[0.05]" style="background-image: radial-gradient(#4f46e5 0.5px, transparent 0.5px); background-size: 24px 24px;"></div>
        </div>

        <div class="relative z-10 min-h-screen flex flex-col">
            <!-- Navbar -->
            <nav class="px-6 py-6 flex items-center justify-between max-w-7xl mx-auto w-full">
                <div class="flex items-center gap-2 group cursor-pointer">
                    <div class="size-10 bg-blue-600 rounded-xl flex items-center justify-center shadow-lg shadow-blue-500/20 group-hover:rotate-6 transition-transform">
                        <x-app-logo-icon class="size-6 text-white" />
                    </div>
                    <span class="text-2xl font-black tracking-tight text-zinc-900 dark:text-white">Skaneda Care</span>
                </div>
                
                <div class="flex items-center gap-4">
                    @auth
                        <a href="{{ url('/dashboard') }}" class="text-sm font-bold hover:text-blue-600 dark:hover:text-blue-400 transition-colors uppercase tracking-widest">Dashboard</a>
                    @else
                        <a href="{{ route('login') }}" class="text-sm font-bold hover:text-blue-600 dark:hover:text-blue-400 transition-colors uppercase tracking-widest">Masuk</a>
                        <a href="{{ route('register.guru') }}" class="text-sm font-bold hover:text-blue-600 dark:hover:text-blue-400 transition-colors uppercase tracking-widest">Daftar Guru</a>
                        @if (Route::has('register'))
                            <a href="{{ route('register') }}" class="hidden sm:block bg-zinc-900 dark:bg-white text-white dark:text-zinc-900 px-8 py-3 rounded-full text-xs font-black uppercase tracking-widest transition-all hover:scale-105 active:scale-95 shadow-xl shadow-black/10 dark:shadow-white/5">Daftar Siswa</a>
                        @endif
                    @endauth
                </div>
            </nav>

            <!-- Hero Section -->
            <main class="flex-1 flex flex-col items-center justify-center px-6 text-center py-10">
                <div class="max-w-4xl space-y-10">
                    <div class="inline-flex items-center gap-2 px-4 py-1.5 rounded-full bg-blue-50 dark:bg-blue-900/20 border border-blue-100 dark:border-blue-800/50 text-blue-700 dark:text-blue-400 text-[10px] font-black uppercase tracking-[0.2em] animate-fadeIn">
                        <span class="relative flex h-2 w-2">
                            <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-blue-400 opacity-75"></span>
                            <span class="relative inline-flex rounded-full h-2 w-2 bg-blue-500"></span>
                        </span>
                        Aplikasi Konsultasi & Curhat SMKN 2
                    </div>

                    <h1 class="text-6xl md:text-8xl font-black tracking-tighter leading-[0.9] animate-fadeIn delay-150">
                        Suaramu <br> <span class="text-transparent bg-clip-text bg-gradient-to-r from-blue-600 to-indigo-600 dark:from-blue-400 dark:to-indigo-500">Berharga.</span>
                    </h1>

                    <p class="text-lg md:text-2xl text-zinc-500 dark:text-zinc-400 leading-relaxed max-w-2xl mx-auto font-medium animate-fadeIn delay-300">
                        Ruang aman digital untuk siswa SMKN 2. Bagikan ceritamu, akses bimbingan konseling, dan mengobrol dengan AI asisten kapan saja.
                    </p>

                    <div class="flex flex-col sm:flex-row items-center justify-center gap-4 pt-8 animate-fadeIn delay-300">
                        <a href="{{ auth()->check() ? route('chat') : route('register') }}" class="w-full sm:w-auto bg-blue-600 hover:bg-blue-700 text-white px-12 py-5 rounded-2xl text-lg font-black transition-all shadow-2xl shadow-blue-500/40 hover:-translate-y-1 active:scale-95">
                            Mulai Sekarang
                        </a>
                        <a href="#fitur" class="w-full sm:w-auto px-12 py-5 rounded-2xl text-lg font-black bg-zinc-100 dark:bg-zinc-900 hover:bg-zinc-200 dark:hover:bg-zinc-800 transition-all active:scale-95">
                            Lihat Fitur
                        </a>
                    </div>
                </div>

                <!-- App Preview Mockup -->
                <div class="mt-24 w-full max-w-5xl rounded-[2.5rem] border border-zinc-200/50 dark:border-zinc-800/50 bg-zinc-50/50 dark:bg-zinc-900/50 backdrop-blur-3xl p-3 shadow-[0_50px_100px_-20px_rgba(0,0,0,0.1)] dark:shadow-none animate-fadeIn delay-300">
                    <div class="aspect-[16/9] bg-white dark:bg-zinc-950 rounded-[2rem] flex items-center justify-center overflow-hidden relative group">
                        <!-- Mockup Chat Content -->
                        <div class="grid grid-cols-12 w-full h-full">
                             <div class="col-span-3 border-r border-zinc-100 dark:border-zinc-900 p-6 space-y-6 hidden lg:block">
                                 <div class="h-6 bg-zinc-100 dark:bg-zinc-900 rounded-full w-2/3"></div>
                                 @for($i=0;$i<5;$i++)
                                 <div class="flex items-center gap-4">
                                     <div class="size-12 bg-gradient-to-br from-blue-500 to-indigo-600 rounded-2xl"></div>
                                     <div class="space-y-2 flex-1">
                                         <div class="h-3 bg-zinc-100 dark:bg-zinc-900 rounded-full w-full"></div>
                                         <div class="h-2 bg-zinc-100 dark:bg-zinc-900 rounded-full w-1/2"></div>
                                     </div>
                                 </div>
                                 @endfor
                             </div>
                             <div class="col-span-12 lg:col-span-9 p-8 flex flex-col justify-end relative">
                                 <!-- Decorative background for mockup -->
                                 <div class="absolute inset-0 opacity-[0.02] pointer-events-none" style="background-image: radial-gradient(#6366f1 1px, transparent 1px); background-size: 20px 20px;"></div>
                                 
                                 <div class="space-y-4 max-w-md ml-auto animate-fadeIn delay-300">
                                     <div class="bg-blue-600 rounded-3xl rounded-tr-none p-5 text-white text-sm font-medium shadow-xl">“Pak, saya masih bingung mau ambil kuliah dimana. Apa ada saran khusus?”</div>
                                     <div class="text-[10px] text-zinc-400 font-bold px-2">TERBACA • 11:20</div>
                                 </div>
                                 <div class="space-y-4 max-w-lg mr-auto mt-6 animate-fadeIn delay-300">
                                      <div class="bg-zinc-100 dark:bg-zinc-800 rounded-3xl rounded-tl-none p-6 text-zinc-800 dark:text-zinc-200 text-sm font-medium border border-zinc-200 dark:border-zinc-700 shadow-sm leading-relaxed">
                                          “Tentu, kita sesuaikan dengan minat dan bakatmu di jurusan yang sekarang. Mari besok bertemu di ruang BK atau kita lanjut chat disini ya.”
                                      </div>
                                 </div>
                                 <div class="h-20 bg-zinc-50 dark:bg-zinc-900/50 rounded-[1.5rem] w-full mt-10 flex items-center px-6 justify-between border border-zinc-200/50 dark:border-zinc-800/50 backdrop-blur-md">
                                     <div class="text-zinc-400 text-sm font-bold uppercase tracking-widest">Ketik pesan...</div>
                                     <div class="size-10 bg-blue-600 rounded-full flex items-center justify-center text-white shadow-lg shadow-blue-500/40">
                                         <svg class="size-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M14 5l7 7m0 0l-7 7m7-7H3"></path></svg>
                                     </div>
                                 </div>
                             </div>
                        </div>
                    </div>
                </div>
            </main>

            <!-- Features -->
            <section id="fitur" class="py-32 px-6 max-w-7xl mx-auto w-full">
                <div class="text-center mb-24 space-y-4">
                    <h2 class="text-4xl md:text-6xl font-black tracking-tighter">Lebih Dari Sekadar Chat.</h2>
                    <p class="text-zinc-500 dark:text-zinc-400 text-lg font-medium max-w-xl mx-auto">Kami membangun tools untuk mendukung kesehatan mental dan akademik siswa.</p>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-3 gap-10">
                    <!-- Feature 1 -->
                    <div class="p-10 rounded-[2.5rem] bg-zinc-50/50 dark:bg-zinc-900/30 border border-zinc-100 dark:border-zinc-800/50 transition-all hover:-translate-y-2">
                        <div class="size-16 rounded-2xl bg-blue-600 flex items-center justify-center text-white mb-8 shadow-xl shadow-blue-500/20">
                            <svg class="size-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8h2a2 2 0 012 2v6a2 2 0 01-2 2h-2v4l-4-4H9a1.994 1.994 0 01-1.414-.586m0 0L11 14h4a2 2 0 002-2V6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2v4l.586-.586z"/></svg>
                        </div>
                        <h3 class="text-2xl font-black mb-4 tracking-tight">Real-time BK</h3>
                        <p class="text-zinc-500 dark:text-zinc-400 text-base leading-relaxed font-medium">Konsultasi dengan guru BK jadi lebih mudah, cepat, dan tidak kaku. Kapan saja, dimana saja.</p>
                    </div>

                    <!-- Feature 2 -->
                    <div class="p-10 rounded-[2.5rem] bg-zinc-50/50 dark:bg-zinc-900/30 border border-zinc-100 dark:border-zinc-800/50 transition-all hover:-translate-y-2">
                        <div class="size-16 rounded-2xl bg-indigo-600 flex items-center justify-center text-white mb-8 shadow-xl shadow-indigo-500/20">
                            <svg class="size-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/></svg>
                        </div>
                        <h3 class="text-2xl font-black mb-4 tracking-tight">AI Curhat Asisten</h3>
                        <p class="text-zinc-500 dark:text-zinc-400 text-base leading-relaxed font-medium">Bantu uraikan pikiranmu dengan bantuan AI yang empati dan selalu tersedia untuk mendengarkan.</p>
                    </div>

                    <!-- Feature 3 -->
                    <div class="p-10 rounded-[2.5rem] bg-zinc-50/50 dark:bg-zinc-900/30 border border-zinc-100 dark:border-zinc-800/50 transition-all hover:-translate-y-2">
                        <div class="size-16 rounded-2xl bg-blue-500 flex items-center justify-center text-white mb-8 shadow-xl shadow-blue-400/20">
                            <svg class="size-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>
                        </div>
                        <h3 class="text-2xl font-black mb-4 tracking-tight">Kerahasiaan Terjamin</h3>
                        <p class="text-zinc-500 dark:text-zinc-400 text-base leading-relaxed font-medium">Semua percakapan bersifat privat dan dienkripsi untuk keamanan data siswa.</p>
                    </div>
                </div>
            </section>

            <!-- Footer -->
            <footer class="py-16 border-t border-zinc-100 dark:border-zinc-900 px-6">
                <div class="max-w-7xl mx-auto flex flex-col md:flex-row items-center justify-between gap-8">
                     <div class="flex items-center gap-2">
                        <div class="size-8 bg-zinc-900 dark:bg-white rounded-lg flex items-center justify-center">
                            <x-app-logo-icon class="size-5 text-white dark:text-zinc-900" />
                        </div>
                        <span class="text-lg font-black tracking-tight">Curhatan</span>
                    </div>
                    <p class="text-zinc-500 text-xs font-bold uppercase tracking-widest">
                        &copy; 2026 SMKN 2 - DIRANCANG UNTUK MASA DEPAN.
                    </p>
                    <div class="flex items-center gap-6">
                         <a href="#" class="text-zinc-400 hover:text-zinc-900 dark:hover:text-white transition-colors"><svg class="size-5" fill="currentColor" viewBox="0 0 24 24"><path d="M24 4.557c-.883.392-1.832.656-2.828.775 1.017-.609 1.798-1.574 2.165-2.724-.951.564-2.005.974-3.127 1.195-.897-.957-2.178-1.555-3.594-1.555-3.179 0-5.515 2.966-4.797 6.045-4.091-.205-7.719-2.165-10.148-5.144-1.29 2.213-.669 5.108 1.523 6.574-.806-.026-1.566-.247-2.229-.616-.054 2.281 1.581 4.415 3.949 4.89-.693.188-1.452.232-2.224.084.626 1.956 2.444 3.379 4.6 3.419-2.07 1.623-4.678 2.348-7.29 2.04 2.179 1.397 4.768 2.212 7.548 2.212 9.142 0 14.307-7.721 13.995-14.646.962-.695 1.797-1.562 2.457-2.549z"/></svg></a>
                         <a href="#" class="text-zinc-400 hover:text-zinc-900 dark:hover:text-white transition-colors"><svg class="size-5" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zm0-2.163c-3.259 0-3.667.014-4.947.072-4.358.2-6.78 2.618-6.98 6.98-.059 1.281-.073 1.689-.073 4.948 0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98 1.281.058 1.689.072 4.948.072 3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98-1.281-.059-1.69-.073-4.949-.073zm0 5.838c-3.403 0-6.162 2.759-6.162 6.162s2.759 6.163 6.162 6.163 6.162-2.759 6.162-6.163-2.759-6.162-6.162-6.162zm0 10.162c-2.209 0-4-1.79-4-4 0-2.209 1.791-4 4-4s4 1.791 4 4c0 2.21-1.791 4-4 4zm6.406-11.845c-.796 0-1.441.645-1.441 1.44s.645 1.44 1.441 1.44c.795 0 1.439-.645 1.439-1.44s-.644-1.44-1.439-1.44z"/></svg></a>
                    </div>
                </div>
            </footer>
        </div>
    </body>
</html>
