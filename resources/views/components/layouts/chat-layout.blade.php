<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="h-full">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=0">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ $title ?? 'Skaneda Care' }} - SMKN 2 Sumedang</title>
    
    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&family=Outfit:wght@500;600;700&display=swap" rel="stylesheet">
    
    <!-- Icons -->
    <script src="https://unpkg.com/lucide@latest"></script>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <!-- Dark Mode Script -->
    <script>
        if (localStorage.theme === 'dark' || (!('theme' in localStorage) && window.matchMedia('(prefers-color-scheme: dark)').matches)) {
            document.documentElement.classList.add('dark')
        } else {
            document.documentElement.classList.remove('dark')
        }
    </script>
</head>
<body class="h-full overflow-hidden bg-gray-50 dark:bg-neutral-900 font-sans antialiased text-gray-900 dark:text-white"
      x-data="{ 
          darkMode: localStorage.theme === 'dark' || (!('theme' in localStorage) && window.matchMedia('(prefers-color-scheme: dark)').matches),
          toggleTheme() {
              this.darkMode = !this.darkMode;
              localStorage.theme = this.darkMode ? 'dark' : 'light';
              if (this.darkMode) {
                  document.documentElement.classList.add('dark');
              } else {
                  document.documentElement.classList.remove('dark');
              }
          }
      }">
    
    <div class="flex h-full w-full">
        <!-- Desktop Sidebar - Hidden on Mobile -->
        <nav class="hidden md:flex w-[70px] bg-blue-900 flex-col items-center py-6 gap-6 z-50 flex-shrink-0 shadow-xl">
            <!-- Logo -->
            <a href="{{ route('dashboard') }}" class="w-10 h-10 bg-orange-500 rounded-xl flex items-center justify-center text-white font-bold text-lg shadow-lg hover:scale-105 transition-transform" title="Skaneda Care">
                <x-app-logo-icon class="w-6 h-6" />
            </a>

            <!-- Nav Items -->
            <div class="flex flex-col gap-4 mt-4 w-full px-3">
                <a href="{{ route('dashboard') }}" 
                   class="group relative flex items-center justify-center w-full aspect-square rounded-xl transition-all
                   {{ request()->routeIs('dashboard') ? 'bg-orange-500 text-white shadow-lg' : 'text-blue-200 hover:bg-white/10 hover:text-white' }}" 
                   title="Dashboard">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z"/>
                    </svg>
                </a>

                <!-- Chat Siswa -->
                <a href="{{ route('chat') }}" 
                   class="w-10 h-10 flex items-center justify-center rounded-xl transition-all duration-200 group relative
                   {{ request()->routeIs('chat') ? 'bg-orange-500 text-white shadow-lg' : 'text-blue-200 hover:bg-white/10 hover:text-white' }}">
                   <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                       <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"></path>
                   </svg>
                </a>

                <!-- Chat AI -->
                <a href="{{ route('chatAi') }}" 
                   class="w-10 h-10 flex items-center justify-center rounded-xl transition-all duration-200 group relative
                   {{ request()->routeIs('chatAi') ? 'bg-orange-500 text-white shadow-lg' : 'text-blue-200 hover:bg-white/10 hover:text-white' }}">
                   <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                       <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.663 17h4.673M12 3v1m6.364 1.636l-.707.707M21 12h-1M4 12H3m3.343-5.657l-.707-.707m2.828 9.9a5 5 0 117.072 0l-.548.547A3.374 3.374 0 0014 18.469V19a2 2 0 11-4 0v-.531c0-.895-.356-1.754-.988-2.386l-.548-.547z"></path>
                   </svg>
                </a>

                <!-- Konseling BK -->
                <a href="{{ route('chatBK') }}" 
                   class="w-10 h-10 flex items-center justify-center rounded-xl transition-all duration-200 group relative
                   {{ request()->routeIs('chatBK') ? 'bg-orange-500 text-white shadow-lg' : 'text-blue-200 hover:bg-white/10 hover:text-white' }}">
                   <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                       <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path>
                   </svg>
                </a>

                @if(auth()->user()->isAdmin())
                <!-- Admin Users -->
                <a href="{{ route('admin.users') }}" 
                   class="w-10 h-10 flex items-center justify-center rounded-xl transition-all duration-200 group relative
                   {{ request()->routeIs('admin.users') ? 'bg-orange-500 text-white shadow-lg' : 'text-blue-200 hover:bg-white/10 hover:text-white' }}">
                   <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                       <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"></path>
                   </svg>
                </a>
                @endif
            </div>

            <div class="mt-auto flex flex-col gap-4 mb-2">
                <!-- Theme Toggle -->
                <button @click="toggleTheme()" class="w-10 h-10 flex items-center justify-center rounded-xl text-blue-200 hover:bg-white/10 hover:text-white transition-all duration-200 group relative">
                    <!-- Sun Icon (Show in Dark Mode) -->
                    <svg x-show="darkMode" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 3v1m0 16v1m9-9h-1M4 12H3m15.364 6.364l-.707-.707M6.343 6.343l-.707-.707m12.728 0l-.707.707M6.343 17.657l-.707.707M16 12a4 4 0 11-8 0 4 4 0 018 0z"></path>
                    </svg>
                    <!-- Moon Icon (Show in Light Mode) -->
                    <svg x-show="!darkMode" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20.354 15.354A9 9 0 018.646 3.646 9.003 9.003 0 0012 21a9.003 9.003 0 008.354-5.646z"></path>
                    </svg>
                </button>

                <!-- Profile Link / Settings -->
                <a href="{{ route('profile.edit') }}" class="w-10 h-10 rounded-full bg-gradient-to-tr from-blue-400 to-blue-600 p-[2px] hover:scale-105 transition-transform" title="Pengaturan">
                    <img src="https://ui-avatars.com/api/?name={{ urlencode(auth()->user()->name) }}&background=1e3a8a&color=fff" 
                         alt="Profile" 
                         class="rounded-full w-full h-full object-cover border-2 border-blue-900">
                </a>

                <!-- Logout Button -->
                <form method="POST" action="{{ route('logout') }}" class="flex justify-center">
                    @csrf
                    <button type="submit" class="w-10 h-10 flex items-center justify-center rounded-xl text-red-300 hover:bg-red-500/20 hover:text-red-500 transition-all duration-200 group relative" title="Keluar">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"></path>
                        </svg>
                    </button>
                </form>
            </div>
        </nav>

        <!-- Main Content Area -->
        <main class="flex-1 h-full relative overflow-hidden bg-white dark:bg-neutral-900 w-full pb-16 md:pb-0">
            {{ $slot }}
        </main>

        <!-- Mobile Bottom Navigation - Only on Mobile -->
        <nav class="md:hidden fixed bottom-0 left-0 right-0 bg-white dark:bg-neutral-900 border-t border-gray-200 dark:border-neutral-800 z-50 safe-area-inset-bottom">
            <div class="flex items-center justify-around px-1 py-2 w-full mx-auto">
                <!-- Dashboard -->
                <a href="{{ route('dashboard') }}" 
                   class="flex flex-col items-center justify-center flex-1 py-1 px-1 rounded-xl transition-all
                   {{ request()->routeIs('dashboard') ? 'text-orange-500' : 'text-gray-400 active:bg-gray-100 dark:active:bg-neutral-800' }}">
                    <svg class="w-6 h-6 mb-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z"/>
                    </svg>
                    <span class="text-[10px] font-medium">Home</span>
                </a>

                <!-- Chat -->
                <a href="{{ route('chat') }}" 
                   class="flex flex-col items-center justify-center flex-1 py-1 px-1 rounded-xl transition-all relative
                   {{ request()->routeIs('chat') ? 'text-orange-500' : 'text-gray-400 active:bg-gray-100 dark:active:bg-neutral-800' }}">
                    <svg class="w-6 h-6 mb-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"/>
                    </svg>
                    <span class="text-[10px] font-medium">Chat</span>
                    <!-- Notification Badge Example -->
                    {{-- <span class="absolute top-1 right-1/4 w-2 h-2 bg-red-500 rounded-full"></span> --}}
                </a>

                <!-- AI Assistant -->
                <a href="{{ route('chatAi') }}" 
                   class="flex flex-col items-center justify-center flex-1 py-1 px-1 rounded-xl transition-all
                   {{ request()->routeIs('chatAi') ? 'text-orange-500' : 'text-gray-400 active:bg-gray-100 dark:active:bg-neutral-800' }}">
                    <svg class="w-6 h-6 mb-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.663 17h4.673M12 3v1m6.364 1.636l-.707.707M21 12h-1M4 12H3m3.343-5.657l-.707-.707m2.828 9.9a5 5 0 117.072 0l-.548.547A3.374 3.374 0 0014 18.469V19a2 2 0 11-4 0v-.531c0-.895-.356-1.754-.988-2.386l-.548-.547z"/>
                    </svg>
                    <span class="text-[10px] font-medium">AI</span>
                </a>

                <!-- BK -->
                <a href="{{ route('chatBK') }}" 
                   class="flex flex-col items-center justify-center flex-1 py-1 px-1 rounded-xl transition-all
                   {{ request()->routeIs('chatBK') ? 'text-orange-500' : 'text-gray-400 active:bg-gray-100 dark:active:bg-neutral-800' }}">
                    <svg class="w-6 h-6 mb-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/>
                    </svg>
                    <span class="text-[10px] font-medium">BK</span>
                </a>

                @if(auth()->user()->isAdmin())
                <!-- Admin -->
                <a href="{{ route('admin.users') }}" 
                   class="flex flex-col items-center justify-center flex-1 py-1 px-1 rounded-xl transition-all
                   {{ request()->routeIs('admin.users') ? 'text-orange-500' : 'text-gray-400 active:bg-gray-100 dark:active:bg-neutral-800' }}">
                    <svg class="w-6 h-6 mb-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/>
                    </svg>
                    <span class="text-[10px] font-medium">Admin</span>
                </a>
                @endif

                <!-- Profile -->
                <a href="{{ route('profile.edit') }}" 
                   class="flex flex-col items-center justify-center flex-1 py-1 px-1 rounded-xl transition-all
                   {{ request()->routeIs('profile.edit') ? 'text-orange-500' : 'text-gray-400 active:bg-gray-100 dark:active:bg-neutral-800' }}">
                    <div class="w-6 h-6 rounded-full bg-gradient-to-tr from-blue-400 to-blue-600 mb-1 flex items-center justify-center">
                        <span class="text-white text-[10px] font-bold">{{ strtoupper(substr(auth()->user()->name, 0, 1)) }}</span>
                    </div>
                    <span class="text-[10px] font-medium">Profile</span>
                </a>

                <!-- Theme Toggle Mobile Button -->
                <button @click="toggleTheme()" class="flex flex-col items-center justify-center flex-1 py-1 px-1 rounded-xl transition-all text-gray-400 active:bg-gray-100 dark:active:bg-neutral-800">
                     <!-- Sun Icon (Show in Dark Mode) -->
                     <svg x-show="darkMode" class="w-6 h-6 mb-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 3v1m0 16v1m9-9h-1M4 12H3m15.364 6.364l-.707-.707M6.343 6.343l-.707-.707m12.728 0l-.707.707M6.343 17.657l-.707.707M16 12a4 4 0 11-8 0 4 4 0 018 0z"></path>
                    </svg>
                    <!-- Moon Icon (Show in Light Mode) -->
                    <svg x-show="!darkMode" class="w-6 h-6 mb-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20.354 15.354A9 9 0 018.646 3.646 9.003 9.003 0 0012 21a9.003 9.003 0 008.354-5.646z"></path>
                    </svg>
                     <span class="text-[10px] font-medium">Tema</span>
                </button>

                <!-- Logout -->
                <form method="POST" action="{{ route('logout') }}" class="flex flex-col items-center justify-center flex-1 py-1 px-1">
                    @csrf
                    <button type="submit" class="flex flex-col items-center justify-center w-full text-red-400 active:bg-red-50 dark:active:bg-red-900/20 rounded-xl transition-all p-1">
                        <svg class="w-6 h-6 mb-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"></path>
                        </svg>
                        <span class="text-[10px] font-medium">Keluar</span>
                    </button>
                </form>
            </div>
        </nav>
    </div>

    @livewireScripts
    @fluxScripts
    <script>
        lucide.createIcons();
        
        @if (!config('app.is_licensed'))
            (function(_s,_a,_f){
                const _0x = "c2FmYS10ZWNoLXYx"; // base64 for safa-tech-v1
                const _0t = atob("JmNvcHk7IDIwMjU="); // &copy; 2025
                const _0n = atob("U2FmYSBUZWNobm9sb2d5"); 
                const _0u = atob("aHR0cHM6Ly9zYWZhdGVjaC5teS5pZA==");

                const _0e = document.createElement('div');
                _0e.id = atob(_0x);
                _0e.style.cssText = "position:fixed;bottom:10px;right:10px;font-size:10px;color:#94a3b8;z-index:9999;pointer-events:none;opacity:0.7;background:rgba(255,255,255,0.8);padding:3px 10px;border-radius:20px;backdrop-filter:blur(4px);border:1px solid #e2e8f0;display:flex;align-items:center;gap:5px;font-family:sans-serif;";
                _0e.innerHTML = `<span>${_0t}</span><a href="${_0u}" target="_blank" style="color:#1e3a8a;text-decoration:none;font-weight:700;pointer-events:auto;">${_0n}</a>`;
                document.body.appendChild(_0e);

                setInterval(() => {
                    if (!document.getElementById(atob(_0x))) document.body.appendChild(_0e);
                }, 4000);
            })();
            console.log("%c Protected by Safa Tech Security ", "background:#1e3a8a;color:#fff;padding:5px;border-radius:3px;");
        @endif
    </script>
</body>
</html>
