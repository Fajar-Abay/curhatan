<?php

return [
    
    /*
    |--------------------------------------------------------------------------
    | Application Theme - SMKN 2 Sumedang
    |--------------------------------------------------------------------------
    */
    
    'name' => env('APP_THEME_NAME', 'SMKN 2 Connect'),
    'tagline' => env('APP_THEME_TAGLINE', 'Platform Komunikasi Digital SMKN 2 Sumedang'),
    
    /*
    |--------------------------------------------------------------------------
    | Color Scheme
    |--------------------------------------------------------------------------
    | Primary: Navy Blue (profesional, kepercayaan)
    | Secondary: Orange (energi, semangat belajar)
    | Accent: Sky Blue (modern, fresh)
    */
    
    'colors' => [
        'primary' => [
            'light' => '#3b82f6',      // blue-500
            'DEFAULT' => '#1e3a8a',    // blue-900 (Navy)
            'dark' => '#1e293b',       // slate-800
        ],
        'secondary' => [
            'light' => '#fb923c',      // orange-400
            'DEFAULT' => '#f97316',    // orange-500
            'dark' => '#ea580c',       // orange-600
        ],
        'accent' => [
            'light' => '#38bdf8',      // sky-400
            'DEFAULT' => '#0ea5e9',    // sky-500
            'dark' => '#0284c7',       // sky-600
        ],
        'success' => '#10b981',        // green-500
        'warning' => '#f59e0b',        // amber-500
        'danger' => '#ef4444',         // red-500
    ],
    
    /*
    |--------------------------------------------------------------------------
    | Typography
    |--------------------------------------------------------------------------
    */
    
    'font' => [
        'sans' => ['Inter', 'system-ui', 'sans-serif'],
        'display' => ['Outfit', 'Inter', 'sans-serif'],
    ],
    
    /*
    |--------------------------------------------------------------------------
    | Branding
    |--------------------------------------------------------------------------
    */
    
    'school' => [
        'name' => 'SMKN 2 Sumedang',
        'short_name' => 'SMKN 2',
        'motto' => 'Unggul dalam Prestasi, Mulia dalam Budi Pekerti',
    ],
];
