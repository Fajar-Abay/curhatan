<x-layouts.chat-layout :title="__('Dashboard')">
    <div class="h-full overflow-y-auto p-4 md:p-8 custom-scrollbar">
        <div class="flex flex-col gap-6 max-w-7xl mx-auto">

        {{-- Welcome Banner --}}
        <div class="relative overflow-hidden p-8 bg-gradient-to-br from-blue-900 via-blue-800 to-blue-900 text-white rounded-2xl shadow-2xl">
            <!-- Decorative Pattern -->
            <div class="absolute top-0 right-0 w-64 h-64 bg-orange-500/10 rounded-full -mr-32 -mt-32"></div>
            <div class="absolute bottom-0 left-0 w-96 h-96 bg-sky-500/5 rounded-full -ml-48 -mb-48"></div>
            
            <div class="relative z-10 flex items-center gap-6">
                <div class="hidden md:flex w-20 h-20 bg-orange-500 rounded-2xl items-center justify-center shadow-lg">
                    <i data-lucide="graduation-cap" class="w-12 h-12 text-white"></i>
                </div>
                <div class="flex-1">
                    <div class="flex items-center gap-2 mb-2">
                        <div class="px-3 py-1 bg-orange-500 rounded-full text-xs font-semibold">
                            SMKN 2 SUMEDANG
                        </div>
                    </div>
                    <h1 class="text-3xl md:text-4xl font-bold mb-2">Selamat Datang, {{ auth()->user()->name }}!</h1>
                    <p class="text-blue-100 text-lg">{{ config('theme.school.motto', 'Platform Komunikasi Digital') }}</p>
                </div>
                <div class="hidden lg:flex items-center gap-2 text-sm bg-white/10 backdrop-blur-sm px-4 py-3 rounded-xl">
                    <i data-lucide="calendar" class="w-4 h-4"></i>
                    <span>{{ now()->translatedFormat('l, d F Y') }}</span>
                </div>
            </div>
        </div>

        {{-- Stats Cards --}}
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            <!-- Total Pesan -->
            <div class="group relative overflow-hidden bg-white dark:bg-neutral-900 rounded-2xl shadow-sm hover:shadow-xl transition-all duration-300 border border-gray-100 dark:border-neutral-800">
                <div class="absolute top-0 right-0 w-32 h-32 bg-gradient-to-br from-blue-500/10 to-transparent rounded-full -mr-16 -mt-16"></div>
                <div class="relative p-6">
                    <div class="flex items-center justify-between mb-4">
                        <span class="text-sm font-medium text-gray-600 dark:text-neutral-400">Total Pesan</span>
                        <div class="w-12 h-12 bg-blue-100 dark:bg-blue-900/30 rounded-xl flex items-center justify-center group-hover:scale-110 transition-transform">
                            <i data-lucide="message-circle" class="w-6 h-6 text-blue-600 dark:text-blue-400"></i>
                        </div>
                    </div>
                    <div class="text-3xl font-bold text-gray-900 dark:text-white mb-2">128</div>
                    <div class="flex items-center gap-2 text-sm text-green-600 dark:text-green-400">
                        <i data-lucide="trending-up" class="w-4 h-4"></i>
                        <span>+12% dari minggu lalu</span>
                    </div>
                </div>
                <div class="h-1.5 bg-gray-100 dark:bg-neutral-800">
                    <div class="h-full bg-gradient-to-r from-blue-500 to-blue-600 w-3/4 rounded-r-full"></div>
                </div>
            </div>

            <!-- Guru Terdaftar -->
            <div class="group relative overflow-hidden bg-white dark:bg-neutral-900 rounded-2xl shadow-sm hover:shadow-xl transition-all duration-300 border border-gray-100 dark:border-neutral-800">
                <div class="absolute top-0 right-0 w-32 h-32 bg-gradient-to-br from-green-500/10 to-transparent rounded-full -mr-16 -mt-16"></div>
                <div class="relative p-6">
                    <div class="flex items-center justify-between mb-4">
                        <span class="text-sm font-medium text-gray-600 dark:text-neutral-400">Guru Aktif</span>
                        <div class="w-12 h-12 bg-green-100 dark:bg-green-900/30 rounded-xl flex items-center justify-center group-hover:scale-110 transition-transform">
                            <i data-lucide="users" class="w-6 h-6 text-green-600 dark:text-green-400"></i>
                        </div>
                    </div>
                    <div class="text-3xl font-bold text-gray-900 dark:text-white mb-2">8</div>
                    <div class="flex items-center gap-2 text-sm text-gray-600 dark:text-neutral-400">
                        <span>Online sekarang</span>
                    </div>
                </div>
                <div class="h-1.5 bg-gray-100 dark:bg-neutral-800">
                    <div class="h-full bg-gradient-to-r from-green-500 to-green-600 w-1/2 rounded-r-full"></div>
                </div>
            </div>

            <!-- Siswa Terdaftar -->
            <div class="group relative overflow-hidden bg-white dark:bg-neutral-900 rounded-2xl shadow-sm hover:shadow-xl transition-all duration-300 border border-gray-100 dark:border-neutral-800">
                <div class="absolute top-0 right-0 w-32 h-32 bg-gradient-to-br from-orange-500/10 to-transparent rounded-full -mr-16 -mt-16"></div>
                <div class="relative p-6">
                    <div class="flex items-center justify-between mb-4">
                        <span class="text-sm font-medium text-gray-600 dark:text-neutral-400">Siswa Aktif</span>
                        <div class="w-12 h-12 bg-orange-100 dark:bg-orange-900/30 rounded-xl flex items-center justify-center group-hover:scale-110 transition-transform">
                            <i data-lucide="graduation-cap" class="w-6 h-6 text-orange-600 dark:text-orange-400"></i>
                        </div>
                    </div>
                    <div class="text-3xl font-bold text-gray-900 dark:text-white mb-2">30</div>
                    <div class="flex items-center gap-2 text-sm text-orange-600 dark:text-orange-400">
                        <i data-lucide="trending-up" class="w-4 h-4"></i>
                        <span>+5 siswa baru</span>
                    </div>
                </div>
                <div class="h-1.5 bg-gray-100 dark:bg-neutral-800">
                    <div class="h-full bg-gradient-to-r from-orange-500 to-orange-600 w-3/5 rounded-r-full"></div>
                </div>
            </div>
        </div>

        {{-- Quick Actions --}}
        <div class="bg-white dark:bg-neutral-900 rounded-2xl shadow-sm p-6 border border-gray-100 dark:border-neutral-800">
            <h2 class="font-bold text-xl mb-6 text-gray-900 dark:text-white flex items-center gap-2">
                <i data-lucide="zap" class="w-6 h-6 text-orange-500"></i>
                Akses Cepat
            </h2>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                <a href="{{ route('chat') }}" class="group p-6 rounded-xl bg-gradient-to-br from-blue-50 to-blue-100/50 dark:from-blue-900/20 dark:to-blue-800/10 border-2 border-blue-200 dark:border-blue-800 hover:border-blue-400 dark:hover:border-blue-600 transition-all duration-300 hover:shadow-lg hover:scale-105">
                    <div class="w-14 h-14 bg-blue-600 rounded-2xl flex items-center justify-center mb-4 group-hover:scale-110 transition-transform shadow-lg">
                        <i data-lucide="message-square" class="w-7 h-7 text-white"></i>
                    </div>
                    <div class="font-bold text-lg text-gray-900 dark:text-white mb-1">Chat Real-time</div>
                    <div class="text-sm text-gray-600 dark:text-neutral-400">Komunikasi langsung dengan guru atau teman</div>
                </a>

                <a href="{{ route('chatBK') }}" class="group p-6 rounded-xl bg-gradient-to-br from-purple-50 to-purple-100/50 dark:from-purple-900/20 dark:to-purple-800/10 border-2 border-purple-200 dark:border-purple-800 hover:border-purple-400 dark:hover:border-purple-600 transition-all duration-300 hover:shadow-lg hover:scale-105">
                    <div class="w-14 h-14 bg-purple-600 rounded-2xl flex items-center justify-center mb-4 group-hover:scale-110 transition-transform shadow-lg">
                        <i data-lucide="heart-handshake" class="w-7 h-7 text-white"></i>
                    </div>
                    <div class="font-bold text-lg text-gray-900 dark:text-white mb-1">Konseling BK</div>
                    <div class="text-sm text-gray-600 dark:text-neutral-400">Curhat dengan guru BK secara privat</div>
                </a>

                <a href="{{ route('chatAi') }}" class="group p-6 rounded-xl bg-gradient-to-br from-orange-50 to-orange-100/50 dark:from-orange-900/20 dark:to-orange-800/10 border-2 border-orange-200 dark:border-orange-800 hover:border-orange-400 dark:hover:border-orange-600 transition-all duration-300 hover:shadow-lg hover:scale-105">
                    <div class="w-14 h-14 bg-orange-600 rounded-2xl flex items-center justify-center mb-4 group-hover:scale-110 transition-transform shadow-lg">
                        <i data-lucide="sparkles" class="w-7 h-7 text-white"></i>
                    </div>
                    <div class="font-bold text-lg text-gray-900 dark:text-white mb-1">AI Assistant</div>
                    <div class="text-sm text-gray-600 dark:text-neutral-400">Tanya AI untuk bantuan belajar</div>
                </a>
            </div>
        </div>

        {{-- Recent Activity --}}
        <div class="bg-white dark:bg-neutral-900 rounded-2xl shadow-sm p-6 border border-gray-100 dark:border-neutral-800">
            <div class="flex items-center justify-between mb-6">
                <h2 class="font-bold text-xl text-gray-900 dark:text-white flex items-center gap-2">
                    <i data-lucide="clock" class="w-6 h-6 text-blue-600"></i>
                    Aktivitas Terbaru
                </h2>
                <button class="text-sm text-blue-600 hover:text-blue-700 dark:text-blue-400 font-medium flex items-center gap-1">
                    Lihat Semua
                    <i data-lucide="arrow-right" class="w-4 h-4"></i>
                </button>
            </div>
            <div class="space-y-4">
                <div class="flex items-start gap-4 p-4 bg-gray-50 dark:bg-neutral-800 rounded-xl hover:bg-gray-100 dark:hover:bg-neutral-700 transition-colors">
                    <div class="w-10 h-10 bg-gradient-to-br from-blue-500 to-blue-600 rounded-full flex items-center justify-center text-white font-bold flex-shrink-0 shadow">
                        GB
                    </div>
                    <div class="flex-1 min-w-0">
                        <div class="font-semibold text-gray-900 dark:text-white">Guru Budi</div>
                        <div class="text-sm text-gray-600 dark:text-neutral-400 mt-0.5">&quot;Jangan lupa tugas dikumpulkan besok ya!&quot;</div>
                        <div class="text-xs text-gray-500 dark:text-neutral-500 mt-1">5 menit yang lalu</div>
                    </div>
                    <div class="w-2 h-2 bg-blue-500 rounded-full mt-2"></div>
                </div>
                <div class="flex items-start gap-4 p-4 bg-gray-50 dark:bg-neutral-800 rounded-xl hover:bg-gray-100 dark:hover:bg-neutral-700 transition-colors">
                    <div class="w-10 h-10 bg-gradient-to-br from-orange-500 to-orange-600 rounded-full flex items-center justify-center text-white font-bold flex-shrink-0 shadow">
                        SA
                    </div>
                    <div class="flex-1 min-w-0">
                        <div class="font-semibold text-gray-900 dark:text-white">Siswa Aulia</div>
                        <div class="text-sm text-gray-600 dark:text-neutral-400 mt-0.5">&quot;Bu, izin bertanya terkait materi kemarin...&quot;</div>
                        <div class="text-xs text-gray-500 dark:text-neutral-500 mt-1">12 menit yang lalu</div>
                    </div>
                </div>
                <div class="flex items-start gap-4 p-4 bg-gray-50 dark:bg-neutral-800 rounded-xl hover:bg-gray-100 dark:hover:bg-neutral-700 transition-colors">
                    <div class="w-10 h-10 bg-gradient-to-br from-purple-500 to-purple-600 rounded-full flex items-center justify-center text-white font-bold flex-shrink-0 shadow">
                        AI
                    </div>
                    <div class="flex-1 min-w-0">
                        <div class="font-semibold text-gray-900 dark:text-white">AI Assistant</div>
                        <div class="text-sm text-gray-600 dark:text-neutral-400 mt-0.5">Berhasil menjawab pertanyaan matematika</div>
                        <div class="text-xs text-gray-500 dark:text-neutral-500 mt-1">1 jam yang lalu</div>
                    </div>
                </div>
            </div>
        </div>

    </div>

    <script>
        lucide.createIcons()
    </script>
        </div>
    </div>
</x-layouts.chat-layout>
