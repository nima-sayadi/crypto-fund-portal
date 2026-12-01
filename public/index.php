<?php

declare(strict_types=1);

/*
 * Front controller: every request that is not a static file lands here.
 */

use App\Http\HttpException;
use App\Http\Router;
use App\Support\Logger;
use App\Support\Session;
use App\View;

// When running under "php -S", let the built-in server serve existing static files
// (but never PHP sources or dotfiles such as .htaccess).
if (PHP_SAPI === 'cli-server') {
    $file = __DIR__ . parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
    if ($file !== __DIR__ . '/' && is_file($file) && !str_ends_with($file, '.php') && !str_starts_with(basename($file), '.')) {
        return false;
    }
}

require dirname(__DIR__) . '/src/bootstrap.php';

header('X-Frame-Options: DENY');
header('X-Content-Type-Options: nosniff');
header('Referrer-Policy: same-origin');
header('Permissions-Policy: camera=(), microphone=(), geolocation=()');
// No inline scripts anywhere: page data is passed through data-* attributes or JSON blocks.
header("Content-Security-Policy: default-src 'self'; script-src 'self'; style-src 'self' 'unsafe-inline'; "
    . "img-src 'self' data: blob:; font-src 'self' data:; connect-src 'self'; object-src 'none'; "
    . "base-uri 'self'; form-action 'self'; frame-ancestors 'none'");
if (config('session.secure_cookie')) {
    header('Strict-Transport-Security: max-age=31536000; includeSubDomains');
}

try {
    Session::start();
    Session::ageFlashInput();

    $router = new Router();
    require base_path('config/routes.php');
    $router->dispatch($_SERVER['REQUEST_METHOD'] ?? 'GET', $_SERVER['REQUEST_URI'] ?? '/');
} catch (Throwable $e) {
    $status = $e instanceof HttpException ? $e->status : 500;
    if ($status === 500) {
        Logger::error($e->getMessage(), ['exception' => get_class($e), 'file' => $e->getFile() . ':' . $e->getLine()]);
    }

    $messages = [
        401 => 'لطفا دوباره وارد شوید.',
        403 => 'شما اجازه دسترسی به این صفحه را ندارید.',
        404 => 'صفحه مورد نظر شما یافت نشد.',
        405 => 'این درخواست مجاز نیست.',
        500 => 'خطایی در سرور رخ داد. لطفا بعدا تلاش کنید.',
    ];
    $message = ($e instanceof HttpException && $e->getMessage() !== '') ? $e->getMessage() : ($messages[$status] ?? $messages[500]);
    if ($status === 500 && config('debug')) {
        $message = get_class($e) . ': ' . $e->getMessage() . ' @ ' . $e->getFile() . ':' . $e->getLine();
    }

    if (!headers_sent()) {
        http_response_code($status);
    }
    if (str_contains((string) ($_SERVER['HTTP_ACCEPT'] ?? ''), 'application/json')) {
        if (!headers_sent()) {
            header('Content-Type: application/json; charset=utf-8');
        }
        echo json_encode(['ok' => false, 'message' => $message], JSON_UNESCAPED_UNICODE);
    } else {
        View::render('errors/error', ['title' => "خطای $status", 'status' => $status, 'message' => $message], 'auth');
    }
}
