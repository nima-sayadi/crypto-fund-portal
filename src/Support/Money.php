<?php

declare(strict_types=1);

namespace App\Support;

/**
 * Exact decimal arithmetic for USDT amounts and NAVs (bcmath, 6 decimal places).
 * Values are passed around as numeric strings such as "1234.500000".
 */
final class Money
{
    public const SCALE = 6;

    /**
     * Parse user input into a normalised non-negative decimal string, or null when
     * invalid. Accepts thousands separators and Persian/Arabic digits.
     */
    public static function parse(mixed $input): ?string
    {
        if (!is_scalar($input)) {
            return null;
        }

        $value = str_replace([',', '٬', ' '], '', self::latinDigits(trim((string) $input)));
        $value = str_replace('٫', '.', $value);

        if (!preg_match('/^\d{1,14}(\.\d{1,6})?$/', $value)) {
            return null;
        }

        return bcadd($value, '0', self::SCALE);
    }

    /** Parse a positive whole number (e.g. a unit count), or null when invalid. */
    public static function parseUnits(mixed $input): ?int
    {
        if (!is_scalar($input)) {
            return null;
        }

        $value = str_replace([',', '٬', ' '], '', self::latinDigits(trim((string) $input)));
        if (!preg_match('/^\d{1,9}$/', $value) || (int) $value < 1) {
            return null;
        }

        return (int) $value;
    }

    public static function add(string $a, string $b): string
    {
        return bcadd($a, $b, self::SCALE);
    }

    public static function sub(string $a, string $b): string
    {
        return bcsub($a, $b, self::SCALE);
    }

    public static function mul(string $a, string|int $b): string
    {
        return bcmul($a, (string) $b, self::SCALE);
    }

    public static function compare(string $a, string $b): int
    {
        return bccomp($a, $b, self::SCALE);
    }

    /** Percentage change from $previous to $current, rounded to 2 decimals; null if $previous is zero. */
    public static function percentChange(string $current, string $previous): ?string
    {
        if (bccomp($previous, '0', self::SCALE) === 0) {
            return null;
        }

        $ratio = bcdiv(bcmul($current, '100', 10), $previous, 10);

        return self::round(bcsub($ratio, '100', 10), 2);
    }

    /** Round half away from zero to $scale decimals. */
    public static function round(string $value, int $scale): string
    {
        $half = '0.' . str_repeat('0', $scale) . '5';
        $value = str_starts_with($value, '-') ? bcsub($value, $half, $scale + 1) : bcadd($value, $half, $scale + 1);

        return bcadd($value, '0', $scale);
    }

    /** Human-readable amount: thousands separators, at most $maxDecimals, trailing zeros removed. */
    public static function format(string $value, int $maxDecimals = self::SCALE): string
    {
        $value = self::round($value, $maxDecimals);
        $negative = str_starts_with($value, '-');
        $value = ltrim($value, '-');

        [$int, $fraction] = array_pad(explode('.', $value, 2), 2, '');
        $int = self::groupThousands($int);
        $fraction = rtrim($fraction, '0');

        $result = $fraction === '' ? $int : "$int.$fraction";

        return ($negative && $result !== '0') ? "-$result" : $result;
    }

    private static function groupThousands(string $digits): string
    {
        $digits = ltrim($digits, '0');
        if ($digits === '') {
            return '0';
        }

        return strrev(implode(',', str_split(strrev($digits), 3)));
    }

    private static function latinDigits(string $value): string
    {
        return strtr($value, [
            '۰' => '0', '۱' => '1', '۲' => '2', '۳' => '3', '۴' => '4',
            '۵' => '5', '۶' => '6', '۷' => '7', '۸' => '8', '۹' => '9',
            '٠' => '0', '١' => '1', '٢' => '2', '٣' => '3', '٤' => '4',
            '٥' => '5', '٦' => '6', '٧' => '7', '٨' => '8', '٩' => '9',
        ]);
    }
}
