<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Demo Mode
    |--------------------------------------------------------------------------
    |
    | When enabled, the admin panel becomes read-only. Users can browse data
    | but cannot create, update, delete, or save any changes.
    |
    | Set DEMO_MODE=true in .env or enable is_demo_mode in general settings.
    |
    */

    'enabled' => env('DEMO_MODE', false),

    'message' => 'ডেমো মোড সক্রিয় — শুধু দেখা যাবে, কোনো পরিবর্তন করা যাবে না।',

    'popup_title' => 'ডেমো মোড সক্রিয়',

    'popup_message' => 'ডেমো মোডে কোনো পরিবর্তন, আপডেট, ব্যাকআপ বা অন্য কোনো কাজ করা যাবে না। আপনি শুধুমাত্র দেখতে পারবেন।',

    'admin_email' => env('DEMO_ADMIN_EMAIL', 'info@creativedesign.com.bd'),

    'admin_password' => env('DEMO_ADMIN_PASSWORD', '12345678'),

    'user_email' => env('DEMO_USER_EMAIL', 'creativedesign.com.bd@gmail.com'),

    'user_password' => env('DEMO_USER_PASSWORD', '12345678'),

];
