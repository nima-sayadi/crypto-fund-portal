<?php

declare(strict_types=1);

namespace App\Http;

use App\Security\Auth;
use App\Security\Csrf;

/**
 * Small method + path router. Path parameters are written as {name} and match
 * one URL segment; {id}-style names ending in "id"/"Id" must be numeric.
 *
 * Access levels: public, guest (logged-out only), user, user_or_admin (any
 * logged-in account), admin, super_admin.
 * Every POST route is CSRF-checked.
 */
final class Router
{
    /** @var list<array{method:string,regex:string,handler:array,access:string}> */
    private array $routes = [];

    public function get(string $path, array $handler, string $access = 'public'): void
    {
        $this->add('GET', $path, $handler, $access);
    }

    public function post(string $path, array $handler, string $access = 'public'): void
    {
        $this->add('POST', $path, $handler, $access);
    }

    private function add(string $method, string $path, array $handler, string $access): void
    {
        $regex = preg_replace_callback(
            '/\{(\w+)\}/',
            static fn (array $m): string => preg_match('/(id|Id)$/', $m[1])
                ? "(?P<{$m[1]}>\\d+)"
                : "(?P<{$m[1]}>[A-Za-z0-9._-]+)",
            rtrim($path, '/') ?: '/'
        );

        $this->routes[] = ['method' => $method, 'regex' => "#^$regex$#", 'handler' => $handler, 'access' => $access];
    }

    public function dispatch(string $method, string $uri): void
    {
        $path = rawurldecode(parse_url($uri, PHP_URL_PATH) ?: '/');
        $path = rtrim($path, '/') ?: '/';
        $methodAllowed = false;

        foreach ($this->routes as $route) {
            if (!preg_match($route['regex'], $path, $matches)) {
                continue;
            }
            if ($route['method'] !== $method) {
                $methodAllowed = true;
                continue;
            }

            $this->authorize($route['access']);
            if ($method === 'POST') {
                Csrf::verify();
            }

            $params = array_filter($matches, 'is_string', ARRAY_FILTER_USE_KEY);
            $params = array_map(static fn (string $v): string|int => ctype_digit($v) ? (int) $v : $v, $params);

            [$class, $action] = $route['handler'];
            (new $class())->$action(...$params);

            return;
        }

        throw new HttpException($methodAllowed ? 405 : 404);
    }

    private function authorize(string $access): void
    {
        if ($access === 'public') {
            return;
        }

        $user = Auth::user();

        if ($access === 'guest') {
            if ($user !== null) {
                redirect(Auth::homeFor($user));
            }

            return;
        }

        if ($user === null) {
            if ($this->wantsJson()) {
                throw new HttpException(401, 'لطفا دوباره وارد شوید.');
            }
            redirect('/');
        }

        $allowed = match ($access) {
            'user'          => $user['role'] === 'user',
            'user_or_admin' => true,
            'admin'       => in_array($user['role'], ['admin', 'super_admin'], true),
            'super_admin' => $user['role'] === 'super_admin',
            default       => false,
        };

        if (!$allowed) {
            throw new HttpException(403);
        }
    }

    private function wantsJson(): bool
    {
        return str_contains((string) ($_SERVER['HTTP_ACCEPT'] ?? ''), 'application/json');
    }
}
