<?php

return [
    
    /*
    |--------------------------------------------------------------------------
    | Message Encryption
    |--------------------------------------------------------------------------
    |
    | Enable or disable end-to-end encryption for messages
    |
    */
    'encryption_enabled' => env('CHAT_ENCRYPTION_ENABLED', true),

    /*
    |--------------------------------------------------------------------------
    | Notification Settings
    |--------------------------------------------------------------------------
    */
    'notifications_enabled' => env('CHAT_NOTIFICATIONS_ENABLED', true),
    
    /*
    |--------------------------------------------------------------------------
    | Performance Settings
    |--------------------------------------------------------------------------
    */
    'message_load_limit' => env('CHAT_MESSAGE_LIMIT', 50),
    'typing_indicator_delay' => env('CHAT_TYPING_DELAY', 1500), // milliseconds
    
];
