<?php

declare(strict_types=1);

namespace App\Security;

use App\Database;
use App\Support\Session;

/**
 * The logged-in user. Only the user id lives in the session; the record (and so
 * the role) is re-read from the database on every request, so removing an admin
 * takes effect immediately.
 */
final class Auth
{
    private static ?array $user = null;
    private static bool $loaded = false;

    public static function login(int $userId): void
    {
        Session::regenerate();
        Session::put('user_id', $userId);
        self::$loaded = false;
    }

    public static function logout(): void
    {
        Session::destroy();
        self::$user = null;
        self::$loaded = true;
    }

    public static function user(): ?array
    {
        if (!self::$loaded) {
            $id = Session::get('user_id');
            self::$user = is_int($id)
                ? Database::connection()->first('SELECT * FROM users WHERE id = ?', [$id])
                : null;
            self::$loaded = true;
        }

        return self::$user;
    }

    public static function id(): int
    {
        return (int) (self::user()['id'] ?? 0);
    }

    public static function isAdmin(): bool
    {
        return in_array(self::user()['role'] ?? null, ['admin', 'super_admin'], true);
    }

    public static function isSuperAdmin(): bool
    {
        return (self::user()['role'] ?? null) === 'super_admin';
    }

    public static function homeFor(array $user): string
    {
        return $user['role'] === 'user' ? '/dashboard' : '/admin';
    }
}
