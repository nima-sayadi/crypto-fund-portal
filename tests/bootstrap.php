<?php

declare(strict_types=1);

// Unit tests need no database or .env: load the autoloader and a minimal config.
require dirname(__DIR__) . '/vendor/autoload.php';

App\Support\Config::load(['timezone' => 'Asia/Tehran']);
bcscale(6);
