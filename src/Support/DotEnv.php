<?php

declare(strict_types=1);

namespace App\Support;

/**
 * Minimal .env loader: KEY=value lines, # comments, optional single or double
 * quotes, and ${OTHER_KEY} references to variables defined earlier.
 * Real environment variables always win over the file.
 */
final class DotEnv
{
    public static function load(string $file): void
    {
        if (!is_readable($file)) {
            return;
        }

        foreach (file($file, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES) as $line) {
            $line = trim($line);
            if ($line === '' || str_starts_with($line, '#') || !str_contains($line, '=')) {
                continue;
            }

            [$name, $value] = array_map('trim', explode('=', $line, 2));
            if (getenv($name) !== false) {
                continue;
            }

            $value = self::parseValue($value);
            $_ENV[$name] = $value;
            putenv("$name=$value");
        }
    }

    private static function parseValue(string $value): string
    {
        $quote = $value[0] ?? '';
        if (($quote === '"' || $quote === "'") && str_ends_with($value, $quote) && strlen($value) >= 2) {
            $value = substr($value, 1, -1);
            if ($quote === "'") {
                return $value;
            }
        } else {
            // Strip an inline comment from an unquoted value.
            $value = trim(preg_replace('/\s+#.*$/', '', $value));
        }

        return preg_replace_callback(
            '/\$\{([A-Z0-9_]+)\}/',
            static fn (array $m): string => (string) ($_ENV[$m[1]] ?? getenv($m[1]) ?: ''),
            $value
        );
    }
}
