<?php

declare(strict_types=1);

namespace App;

use RuntimeException;

/**
 * Renders PHP templates from views/. A template is rendered first; its output is
 * then passed to the layout as $content. Templates must escape output with e().
 */
final class View
{
    public static function render(string $template, array $data = [], ?string $layout = null): void
    {
        $content = self::capture($template, $data);
        echo $layout === null ? $content : self::capture("layouts/$layout", $data + ['content' => $content]);
    }

    /** Render a template to a string. */
    public static function capture(string $template, array $data = []): string
    {
        $file = base_path("views/$template.php");
        if (!is_file($file)) {
            throw new RuntimeException("View not found: $template");
        }

        return (static function (string $__file, array $__data): string {
            extract($__data, EXTR_SKIP);
            ob_start();
            try {
                require $__file;
            } catch (\Throwable $e) {
                ob_end_clean();
                throw $e;
            }

            return (string) ob_get_clean();
        })($file, $data);
    }

    /** @var array<string, list<string>> */
    private static array $stacks = [];

    /** Let a template add something (e.g. a page script path) for the layout to output. */
    public static function push(string $stack, string $value): void
    {
        if (!in_array($value, self::$stacks[$stack] ?? [], true)) {
            self::$stacks[$stack][] = $value;
        }
    }

    /** @return list<string> */
    public static function stack(string $stack): array
    {
        return self::$stacks[$stack] ?? [];
    }

    /** Render a partial from views/partials/ inline. */
    public static function partial(string $name, array $data = []): string
    {
        return self::capture("partials/$name", $data);
    }
}
