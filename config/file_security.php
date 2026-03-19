<?php

return [
    'antivirus' => [
        'enabled' => env('FILE_SECURITY_ANTIVIRUS_ENABLED', true),
        'driver' => env('FILE_SECURITY_ANTIVIRUS_DRIVER', 'auto'),
        'binary' => env('FILE_SECURITY_ANTIVIRUS_BINARY'),
        'timeout' => (int) env('FILE_SECURITY_ANTIVIRUS_TIMEOUT', 90),
        'fail_closed' => env('FILE_SECURITY_ANTIVIRUS_FAIL_CLOSED', false),
    ],
];
