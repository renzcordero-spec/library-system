<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Library Administrator Configuration
    |--------------------------------------------------------------------------
    */

    'admin_name' => env(
        'LIBRARY_ADMIN_NAME',
        'Library Administrator'
    ),

    'admin_email' => env('LIBRARY_ADMIN_EMAIL'),

    'admin_password' => env('LIBRARY_ADMIN_PASSWORD'),

    /*
    |--------------------------------------------------------------------------
    | Demonstration Data
    |--------------------------------------------------------------------------
    */

    'demo_enabled' => env('LIBRARY_DEMO_ENABLED', false),

];
