<div>
    <div class="text-center mb-8">
        <h1 class="text-3xl font-black tracking-tight">Registrasi Guru</h1>
        <p class="mt-2 text-sm text-zinc-600 dark:text-zinc-400">
            Daftar sebagai guru BK/konselor
        </p>
    </div>

    @if (session()->has('success'))
        <div class="mb-6 p-4 bg-green-100 dark:bg-green-900/30 border border-green-400 dark:border-green-700 text-green-700 dark:text-green-300 rounded-xl">
            <div class="flex items-center gap-2">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
                <span>{{ session('success') }}</span>
            </div>
        </div>
    @endif

    @if (session()->has('error'))
        <div class="mb-6 p-4 bg-red-100 dark:bg-red-900/30 border border-red-400 dark:border-red-700 text-red-700 dark:text-red-300 rounded-xl">
            <div class="flex items-center gap-2">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
                <span>{{ session('error') }}</span>
            </div>
        </div>
    @endif

    <form wire:submit.prevent="register" class="space-y-6">
        <div>
            <label for="name" class="block text-sm font-semibold mb-2">
                Nama Lengkap
            </label>
            <input type="text" 
                   id="name"
                   wire:model="name" 
                   class="w-full px-4 py-3 bg-white dark:bg-zinc-800 border border-zinc-300 dark:border-zinc-700 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-transparent transition"
                   placeholder="Masukkan nama lengkap">
            @error('name') 
                <p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="email" class="block text-sm font-semibold mb-2">
                Email
            </label>
            <input type="email" 
                   id="email"
                   wire:model="email" 
                   class="w-full px-4 py-3 bg-white dark:bg-zinc-800 border border-zinc-300 dark:border-zinc-700 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-transparent transition"
                   placeholder="nama@example.com">
            @error('email') 
                <p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="password" class="block text-sm font-semibold mb-2">
                Password
            </label>
            <input type="password" 
                   id="password"
                   wire:model="password" 
                   class="w-full px-4 py-3 bg-white dark:bg-zinc-800 border border-zinc-300 dark:border-zinc-700 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-transparent transition"
                   placeholder="Minimal 8 karakter">
            @error('password') 
                <p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="password_confirmation" class="block text-sm font-semibold mb-2">
                Konfirmasi Password
            </label>
            <input type="password" 
                   id="password_confirmation"
                   wire:model="password_confirmation" 
                   class="w-full px-4 py-3 bg-white dark:bg-zinc-800 border border-zinc-300 dark:border-zinc-700 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-transparent transition"
                   placeholder="Ulangi password">
        </div>

        <div class="flex items-start">
            <div class="flex items-center h-5">
                <input type="checkbox" 
                       id="agree_terms"
                       wire:model="agree_terms" 
                       class="w-4 h-4 text-blue-600 bg-white dark:bg-zinc-800 border-zinc-300 dark:border-zinc-700 rounded focus:ring-2 focus:ring-blue-500">
            </div>
            <label for="agree_terms" class="ml-2 text-sm text-zinc-600 dark:text-zinc-400">
                Saya menyetujui <a href="#" class="text-blue-600 dark:text-blue-400 hover:underline">syarat dan ketentuan</a> yang berlaku
            </label>
        </div>
        @error('agree_terms') 
            <p class="text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
        @enderror

        <div class="bg-yellow-50 dark:bg-yellow-900/20 border border-yellow-200 dark:border-yellow-800 rounded-xl p-4">
            <div class="flex gap-3">
                <svg class="w-5 h-5 text-yellow-600 dark:text-yellow-400 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
                <div class="text-sm text-yellow-800 dark:text-yellow-200">
                    <p class="font-semibold mb-1">Perhatian!</p>
                    <p>Akun Anda akan menunggu persetujuan dari admin sebelum dapat digunakan. Anda akan menerima notifikasi via email setelah akun disetujui.</p>
                </div>
            </div>
        </div>

        <button type="submit" 
                class="w-full bg-blue-600 hover:bg-blue-700 text-white font-semibold py-3 px-4 rounded-xl transition shadow-lg shadow-blue-500/30 hover:shadow-blue-500/50">
            Daftar Sekarang
        </button>
    </form>

    <div class="mt-6 text-center">
        <p class="text-sm text-zinc-600 dark:text-zinc-400">
            Sudah punya akun? 
            <a href="{{ route('login') }}" wire:navigate class="text-blue-600 dark:text-blue-400 hover:underline font-semibold">
                Login di sini
            </a>
        </p>
    </div>
</div>
