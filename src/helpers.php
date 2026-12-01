<?php

declare(strict_types=1);

use App\Support\Config;
use App\Support\Jalali;
use App\Support\Money;
use App\Security\Csrf;
use App\Support\Session;

/**
 * Read an environment variable. "true"/"false"/"null"/"" are converted to their
 * PHP equivalents so that "APP_DEBUG=false" really means false.
 */
function env(string $key, mixed $default = null): mixed
{
    $value = $_ENV[$key] ?? $_SERVER[$key] ?? getenv($key);
    if ($value === false || $value === null) {
        return $default;
    }

    return match (strtolower((string) $value)) {
        'true'  => true,
        'false' => false,
        'null'  => null,
        ''      => $default,
        default => $value,
    };
}

/** Read a configuration value using dot notation, e.g. config('db.host'). */
function config(string $key, mixed $default = null): mixed
{
    return Config::get($key, $default);
}

/** Absolute path inside the project, e.g. base_path('storage/logs'). */
function base_path(string $path = ''): string
{
    return dirname(__DIR__) . ($path === '' ? '' : '/' . ltrim($path, '/'));
}

/** Escape a value for safe output in HTML (text and attribute context). */
function e(mixed $value): string
{
    return htmlspecialchars((string) ($value ?? ''), ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

/** Absolute URL path for a public asset, with a cache-busting version. */
function asset(string $path): string
{
    $path = '/assets/' . ltrim($path, '/');
    $file = base_path('public' . $path);

    return is_file($file) ? $path . '?v=' . filemtime($file) : $path;
}

/** Hidden form field carrying the CSRF token. */
function csrf_field(): string
{
    return '<input type="hidden" name="_token" value="' . e(Csrf::token()) . '">';
}

/** Send a redirect and stop. */
function redirect(string $to, int $status = 303): never
{
    header('Location: ' . $to, true, $status);
    exit;
}

/** Redirect back with a one-time flash message. */
function redirect_with(string $to, string $type, string $message): never
{
    Session::flash($type, $message);
    redirect($to);
}

/** Send a JSON response and stop. */
function json_response(array $data, int $status = 200): never
{
    http_response_code($status);
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode($data, JSON_UNESCAPED_UNICODE);
    exit;
}

/** Current UTC time formatted for a DATETIME column. */
function now_utc(): string
{
    return gmdate('Y-m-d H:i:s');
}

/** Today's date (Y-m-d) in the application timezone. */
function today_local(): string
{
    return (new DateTimeImmutable('now', new DateTimeZone(config('timezone'))))->format('Y-m-d');
}

/**
 * Format a UTC DATETIME (or a Y-m-d date) as a Jalali (Persian calendar) date
 * in the application timezone. Returns "-" for empty values.
 */
function jdate(?string $value, bool $withTime = false): string
{
    if ($value === null || $value === '') {
        return '-';
    }

    return Jalali::format($value, $withTime);
}

/** Format a decimal amount with thousands separators, trimming trailing zeros. */
function money(?string $amount, int $maxDecimals = 6): string
{
    return $amount === null || $amount === '' ? '-' : Money::format($amount, $maxDecimals);
}

/** Old form input from the previous (failed) submission. Supports "name[key]" fields. */
function old(string $key, string $default = ''): string
{
    $value = Session::get('_old_input', []);
    foreach (array_filter(preg_split('/[\[\]]+/', $key), 'strlen') as $segment) {
        if (!is_array($value) || !array_key_exists($segment, $value)) {
            return $default;
        }
        $value = $value[$segment];
    }

    return is_scalar($value) ? (string) $value : $default;
}

/** The client's IP address (REMOTE_ADDR; configure your proxy to set it correctly). */
function client_ip(): string
{
    return (string) ($_SERVER['REMOTE_ADDR'] ?? '0.0.0.0');
}
