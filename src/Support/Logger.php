<?php

declare(strict_types=1);

namespace App\Support;

/** Appends lines to storage/logs/<channel>.log. */
final class Logger
{
    public static function error(string $message, array $context = []): void
    {
        self::write('app', 'ERROR', $message, $context);
    }

    public static function info(string $message, array $context = []): void
    {
        self::write('app', 'INFO', $message, $context);
    }

    public static function write(string $channel, string $level, string $message, array $context = []): void
    {
        $line = sprintf(
            "[%s] %s: %s%s\n",
            gmdate('Y-m-d H:i:s'),
            $level,
            $message,
            $context === [] ? '' : ' ' . json_encode($context, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES)
        );

        @file_put_contents(base_path("storage/logs/$channel.log"), $line, FILE_APPEND | LOCK_EX);
    }
}
