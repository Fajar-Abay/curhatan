<?php

use App\Livewire\Chat;
use Livewire\Volt\Volt;
use App\Livewire\ChatBK;
use App\Livewire\CurhatAI;
use Laravel\Fortify\Features;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
})->name('home');

Route::get('dashboard', function () {
    return view('dashboard', [
        'totalMessages' => \App\Models\Message::count(),
        'totalGuru' => \App\Models\User::where('type', 'guru')->count(),
        'totalSiswa' => \App\Models\User::where('type', 'anonim')->count(),
        'recentActivities' => \App\Models\Message::with('pengirim')->latest()->take(5)->get(),
    ]);
})
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

Route::middleware(['auth'])->group(function () {
    Route::redirect('settings', 'settings/profile');

    Volt::route('settings/profile', 'settings.profile')->name('profile.edit');
    Volt::route('settings/password', 'settings.password')->name('user-password.edit');
    Volt::route('settings/appearance', 'settings.appearance')->name('appearance.edit');

    Volt::route('settings/two-factor', 'settings.two-factor')
        ->middleware(
            when(
                Features::canManageTwoFactorAuthentication()
                    && Features::optionEnabled(Features::twoFactorAuthentication(), 'confirmPassword'),
                ['password.confirm'],
                [],
            ),
        )
        ->name('two-factor.show');

    Route::middleware(['verified'])->group(function () {
        Route::get("/chat", Chat::class)->name("chat");
        Route::get('/curhat-ai', CurhatAI::class)->name('chatAi');
        Route::get("/chat-bk", ChatBK::class)->name("chatBK");
    });
    
    // Admin Routes
    Route::middleware(['admin'])->group(function () {
        Route::get('/admin/users', \App\Livewire\Admin\UserManagement::class)->name('admin.users');
    });
});

// Guest Routes
Route::middleware(['guest'])->group(function () {
    Route::get('/register/guru', \App\Livewire\Auth\RegisterGuru::class)->name('register.guru');
});


