<?php

declare(strict_types=1);

/*
 * Application configuration. Every value comes from the environment (.env);
 * the second argument of env() is the default used when the variable is unset.
 */
return [
    'name'     => env('APP_NAME', 'EMX'),
    'env'      => env('APP_ENV', 'production'),
    'debug'    => (bool) env('APP_DEBUG', false),
    'url'      => rtrim((string) env('APP_URL', 'http://localhost:8000'), '/'),
    'timezone' => env('APP_TIMEZONE', 'Asia/Tehran'),
    'key'      => env('APP_KEY', ''),
    'faq_url'  => env('FAQ_URL', ''),

    'db' => [
        'host'     => env('DB_HOST', '127.0.0.1'),
        'port'     => (int) env('DB_PORT', 3306),
        'database' => env('DB_DATABASE', 'crypto_fund_portal'),
        'username' => env('DB_USERNAME', 'root'),
        'password' => env('DB_PASSWORD', ''),
    ],

    'mail' => [
        'driver'       => env('MAIL_DRIVER', 'log'),
        'host'         => env('MAIL_HOST', ''),
        'port'         => (int) env('MAIL_PORT', 587),
        'encryption'   => env('MAIL_ENCRYPTION', 'tls'),
        'username'     => env('MAIL_USERNAME', ''),
        'password'     => env('MAIL_PASSWORD', ''),
        'from_address' => env('MAIL_FROM_ADDRESS', 'no-reply@example.com'),
        'from_name'    => env('MAIL_FROM_NAME', 'EMX'),
    ],

    'session' => [
        'idle_timeout'     => (int) env('SESSION_IDLE_TIMEOUT', 7200),
        'absolute_timeout' => (int) env('SESSION_ABSOLUTE_TIMEOUT', 21600),
        'secure_cookie'    => (bool) env('SESSION_SECURE_COOKIE', true),
    ],

    'login' => [
        'code_length'         => 6,
        'code_ttl'            => 600,  // seconds a login code stays valid
        'resend_cooldown'     => 60,   // seconds between two codes for the same email
        'max_attempts'        => 5,    // wrong guesses allowed per code
        'max_codes_per_hour'  => 5,    // per email address
        'max_codes_per_ip'    => 20,   // per IP address, per hour
    ],

    'uploads' => [
        'max_kb' => (int) env('UPLOAD_MAX_KB', 5120),
        // Allowed MIME types (detected from file content, not the name) => stored extension.
        'receipt_types' => [
            'image/jpeg'      => 'jpg',
            'image/png'       => 'png',
            'image/webp'      => 'webp',
            'application/pdf' => 'pdf',
        ],
        'attachment_types' => [
            'image/jpeg'      => 'jpg',
            'image/png'       => 'png',
            'image/webp'      => 'webp',
            'application/pdf' => 'pdf',
            'text/plain'      => 'txt',
            'application/zip' => 'zip',
        ],
    ],

    // Blockchain networks accepted for deposit and payout wallets.
    'networks' => ['TRC20', 'ERC20', 'BEP20'],

    // Largest number of units a single order may request.
    'max_units_per_order' => 1000000,
];
