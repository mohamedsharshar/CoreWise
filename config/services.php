<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Third Party Services
    |--------------------------------------------------------------------------
    |
    | This file is for storing the credentials for third party services such
    | as Mailgun, Postmark, AWS and more. This file provides the de facto
    | location for this type of information, allowing packages to have
    | a conventional file to locate the various service credentials.
    |
    */

    'postmark' => [
        'key' => env('POSTMARK_API_KEY'),
    ],

    'resend' => [
        'key' => env('RESEND_API_KEY'),
    ],

    'ses' => [
        'key' => env('AWS_ACCESS_KEY_ID'),
        'secret' => env('AWS_SECRET_ACCESS_KEY'),
        'region' => env('AWS_DEFAULT_REGION', 'us-east-1'),
    ],

    'slack' => [
        'notifications' => [
            'bot_user_oauth_token' => env('SLACK_BOT_USER_OAUTH_TOKEN'),
            'channel' => env('SLACK_BOT_USER_DEFAULT_CHANNEL'),
        ],
    ],

    'google' => [
        'client_id' => env('GOOGLE_CLIENT_ID'),
        'client_secret' => env('GOOGLE_CLIENT_SECRET'),
        'redirect' => env('GOOGLE_REDIRECT_URI', env('APP_URL').'/auth/google/callback'),
    ],

    'github' => [
        'client_id' => env('GITHUB_CLIENT_ID'),
        'client_secret' => env('GITHUB_CLIENT_SECRET'),
        'redirect' => env('GITHUB_REDIRECT_URI', env('APP_URL').'/auth/github/callback'),
    ],

    'corewise_rag' => [
        'url' => env('COREWISE_RAG_API_URL'),
        'token' => env('COREWISE_RAG_API_TOKEN'),
        'timeout' => (int) env('COREWISE_RAG_API_TIMEOUT', 45),
    ],

    'n8n' => [
        'attendance_report_webhook' => env('N8N_ATTENDANCE_REPORT_WEBHOOK'),
        'automation_token' => env('N8N_AUTOMATION_TOKEN'),
        'payroll_webhook_url' => env('N8N_PAYROLL_WEBHOOK_URL', 'http://localhost:5678/webhook/payroll-approved'),
        'calculate_webhook_url' => env('N8N_CALCULATE_WEBHOOK_URL', 'http://localhost:5678/webhook/payroll/full-calculation'),
    ],

    'stripe' => [
        'key' => env('STRIPE_KEY'),
        'secret' => env('STRIPE_SECRET'),
        'webhook' => [
            'secret' => env('STRIPE_WEBHOOK_SECRET'),
            'tolerance' => env('STRIPE_WEBHOOK_TOLERANCE', 300),
        ],
        'prices' => [
            'starter_monthly' => env('STRIPE_PRICE_STARTER_MONTHLY', 'price_starter_m_dummy'),
            'starter_yearly' => env('STRIPE_PRICE_STARTER_YEARLY', 'price_starter_y_dummy'),
            'growth_monthly' => env('STRIPE_PRICE_GROWTH_MONTHLY', 'price_growth_m_dummy'),
            'growth_yearly' => env('STRIPE_PRICE_GROWTH_YEARLY', 'price_growth_y_dummy'),
            'enterprise_monthly' => env('STRIPE_PRICE_ENTERPRISE_MONTHLY', 'price_enterprise_m_dummy'),
            'enterprise_yearly' => env('STRIPE_PRICE_ENTERPRISE_YEARLY', 'price_enterprise_y_dummy'),
        ],
    ],

    'paymob' => [
        'api_key' => env('PAYMOB_API_KEY', 'dummy_api_key'),
        'integration_id' => env('PAYMOB_INTEGRATION_ID', 'dummy_integration_id'),
        'iframe_id' => env('PAYMOB_IFRAME_ID', 'dummy_iframe_id'),
        'hmac_secret' => env('PAYMOB_HMAC_SECRET', 'dummy_hmac'),
    ],

];
