<x-layouts.auth>
    <div class="flex flex-col gap-6">
        <x-auth-header :title="__('Log in to your account')" :description="__('Enter your email and password below to log in')" />

        <!-- Session Status -->
        <x-auth-session-status class="text-center" :status="session('status')" />

        <form method="POST" action="{{ route('login.store') }}" class="flex flex-col gap-8">
            @csrf

            <div class="space-y-6">
                <!-- Email Address -->
                <flux:input
                    name="email"
                    :label="__('Alamat Email')"
                    type="email"
                    required
                    autofocus
                    autocomplete="email"
                    placeholder="nama@smkn2.sch.id"
                    class="!bg-white/50 dark:!bg-zinc-800/50"
                />

                <!-- Password -->
                <div class="relative">
                    <flux:input
                        name="password"
                        :label="__('Kata Sandi')"
                        type="password"
                        required
                        autocomplete="current-password"
                        :placeholder="__('Masukkan kata sandi')"
                        viewable
                        class="!bg-white/50 dark:!bg-zinc-800/50"
                    />

                    @if (Route::has('password.request'))
                        <flux:link class="absolute top-0 text-[10px] font-black uppercase tracking-widest end-0 opacity-70 hover:opacity-100" :href="route('password.request')" wire:navigate>
                            {{ __('Lupa?') }}
                        </flux:link>
                    @endif
                </div>
            </div>

            <div class="flex items-center justify-between">
                <!-- Remember Me -->
                <flux:checkbox name="remember" :label="__('Ingat Saya')" :checked="old('remember')" class="text-xs font-bold" />
            </div>

            <div class="flex flex-col gap-4">
                <flux:button variant="primary" type="submit" class="w-full !h-14 !rounded-2xl !bg-blue-600 hover:!bg-blue-700 !text-white !font-black !text-lg !border-none shadow-xl shadow-blue-500/30" data-test="login-button">
                    {{ __('Masuk Sekarang') }}
                </flux:button>
            </div>
        </form>

        @if (Route::has('register'))
            <div class="space-x-1 text-xs font-black uppercase tracking-widest text-center rtl:space-x-reverse text-zinc-500">
                <span>{{ __('Belum punya akun?') }}</span>
                <flux:link :href="route('register')" class="!text-blue-600 dark:!text-blue-400" wire:navigate>{{ __('Daftar') }}</flux:link>
            </div>
        @endif
    </div>
</x-layouts.auth>
