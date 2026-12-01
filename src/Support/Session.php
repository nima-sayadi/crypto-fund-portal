<?php

declare(strict_types=1);

namespace App\Support;

/**
 * Hardened PHP session: strict mode, HttpOnly + SameSite cookie, idle and absolute
 * timeouts, and one-time flash messages.
 */
final class Session
{
    public static function start(): void
    {
        if (session_status() === PHP_SESSION_ACTIVE) {
            return;
        }

        $secure = (bool) config('session.secure_cookie', true);

        ini_set('session.use_strict_mode', '1');
        ini_set('session.use_only_cookies', '1');
        ini_set('session.save_path', base_path('storage/sessions'));
        ini_set('session.gc_maxlifetime', (string) config('session.absolute_timeout', 21600));

        session_name($secure ? '__Host-cfp_session' : 'cfp_session');
        session_set_cookie_params([
            'lifetime' => 0,
            'path'     => '/',
            'secure'   => $secure,
            'httponly' => true,
            'samesite' => 'Lax',
        ]);
        session_start();

        self::enforceTimeouts();
    }

    private static function enforceTimeouts(): void
    {
        $now = time();
        $startedAt = $_SESSION['_started_at'] ?? $now;
        $lastSeen = $_SESSION['_last_seen'] ?? $now;

        $expired = ($now - $lastSeen) > (int) config('session.idle_timeout', 7200)
            || ($now - $startedAt) > (int) config('session.absolute_timeout', 21600);

        if ($expired) {
            $_SESSION = [];
            session_regenerate_id(true);
            $startedAt = $now;
        }

        $_SESSION['_started_at'] = $startedAt;
        $_SESSION['_last_seen'] = $now;
    }

    /** Issue a new session id (call after login) to prevent session fixation. */
    public static function regenerate(): void
    {
        session_regenerate_id(true);
        $_SESSION['_started_at'] = time();
    }

    public static function destroy(): void
    {
        $_SESSION = [];
        if (ini_get('session.use_cookies')) {
            $params = session_get_cookie_params();
            setcookie(session_name(), '', [
                'expires'  => time() - 3600,
                'path'     => $params['path'],
                'secure'   => $params['secure'],
                'httponly' => $params['httponly'],
                'samesite' => $params['samesite'],
            ]);
        }
        session_destroy();
    }

    public static function get(string $key, mixed $default = null): mixed
    {
        return $_SESSION[$key] ?? $default;
    }

    public static function put(string $key, mixed $value): void
    {
        $_SESSION[$key] = $value;
    }

    public static function forget(string $key): void
    {
        unset($_SESSION[$key]);
    }

    /** Store a message shown once on the next page (type: success|danger|warning|info). */
    public static function flash(string $type, string $message): void
    {
        $_SESSION['_flash'][] = ['type' => $type, 'message' => $message];
    }

    /** @return list<array{type:string,message:string}> */
    public static function pullFlashes(): array
    {
        $flashes = $_SESSION['_flash'] ?? [];
        unset($_SESSION['_flash']);

        return $flashes;
    }

    /** Remember submitted form values so a failed form can be re-filled. */
    public static function flashInput(array $input): void
    {
        unset($input['_token']);
        $_SESSION['_old_input'] = $input;
        $_SESSION['_old_input_fresh'] = true;
    }

    /** Called once per request: old input survives exactly one redirect. */
    public static function ageFlashInput(): void
    {
        if (!empty($_SESSION['_old_input_fresh'])) {
            unset($_SESSION['_old_input_fresh']);
        } else {
            unset($_SESSION['_old_input']);
        }
    }
}
