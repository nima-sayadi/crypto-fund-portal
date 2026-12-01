<?php

declare(strict_types=1);

/*
 * Shared bootstrap for the web front controller and CLI scripts:
 * autoloading, environment, configuration and timezone.
 */

use App\Support\Config;
use App\Support\DotEnv;

$autoload = dirname(__DIR__) . '/vendor/autoload.php';
if (!is_file($autoload)) {
    http_response_code(500);
    exit("Dependencies are missing. Run: composer install --no-dev\n");
}
require $autoload;

DotEnv::load(base_path('.env'));
Config::load(require base_path('config/app.php'));

date_default_timezone_set('UTC');
mb_internal_encoding('UTF-8');
bcscale(6);

if ((string) config('key') === '' || strlen((string) config('key')) < 32) {
    throw new RuntimeException('APP_KEY is missing or too short. See .env.example.');
}
