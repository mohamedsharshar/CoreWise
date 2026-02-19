<?php

return [
    /*
    |--------------------------------------------------------------------------
    | N8N Database Connection
    |--------------------------------------------------------------------------
    |
    | تكوين الاتصال بقاعدة بيانات n8n
    |
    */
    
    'connection' => [
        'host' => env('N8N_DB_HOST', 'localhost'),
        'port' => env('N8N_DB_PORT', '3306'),
        'database' => env('N8N_DB_DATABASE', 'my_n8n'),
        'username' => env('N8N_DB_USERNAME', 'root'),
        'password' => env('N8N_DB_PASSWORD', ''),
    ],
];
