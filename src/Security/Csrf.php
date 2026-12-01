<?php

declare(strict_types=1);

namespace App\Security;

use App\Http\HttpException;
use App\Support\Session;

/** Per-session CSRF token, checked on every state-changing request. */
final class Csrf
{
    public static function token(): string
    {
        $token = Session::get('_csrf_token');
        if (!is_string($token) || $token === '') {
            $token = bin2hex(random_bytes(32));
            Session::put('_csrf_token', $token);
        }

        return $token;
    }

    /**
     * Throws 403 unless the request carries the session's token (form field or
     * X-CSRF-Token header). 403 rather than the unofficial 419: Apache turns unknown codes into 500.
     */
    public static function verify(): void
    {
        $sent = $_POST['_token'] ?? $_SERVER['HTTP_X_CSRF_TOKEN'] ?? '';
        if (!is_string($sent) || !hash_equals(self::token(), $sent)) {
            throw new HttpException(403, 'نشست شما منقضی شده است. صفحه را دوباره بارگذاری کنید.');
        }
    }
}
