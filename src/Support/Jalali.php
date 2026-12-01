<?php

declare(strict_types=1);

namespace App\Support;

use DateTimeImmutable;
use DateTimeZone;

/**
 * Gregorian -> Jalali (Solar Hijri) conversion without the intl extension.
 * Uses the well-known arithmetic algorithm, valid for the modern era.
 */
final class Jalali
{
    /** @return array{0:int,1:int,2:int} [year, month, day] */
    public static function fromGregorian(int $gy, int $gm, int $gd): array
    {
        $daysBeforeMonth = [0, 31, 59, 90, 120, 151, 181, 212, 243, 273, 304, 334];
        $gy2 = $gm > 2 ? $gy + 1 : $gy;
        $days = 355666 + (365 * $gy) + intdiv($gy2 + 3, 4) - intdiv($gy2 + 99, 100)
            + intdiv($gy2 + 399, 400) + $gd + $daysBeforeMonth[$gm - 1];

        $jy = -1595 + (33 * intdiv($days, 12053));
        $days %= 12053;
        $jy += 4 * intdiv($days, 1461);
        $days %= 1461;

        if ($days > 365) {
            $jy += intdiv($days - 1, 365);
            $days = ($days - 1) % 365;
        }

        if ($days < 186) {
            return [$jy, 1 + intdiv($days, 31), 1 + ($days % 31)];
        }

        return [$jy, 7 + intdiv($days - 186, 30), 1 + (($days - 186) % 30)];
    }

    /**
     * Format a value as "YYYY/MM/DD" (optionally with " HH:MM").
     * A bare "Y-m-d" date is taken as-is; a "Y-m-d H:i:s" value is treated as UTC
     * and converted to the application timezone first.
     */
    public static function format(string $value, bool $withTime = false): string
    {
        $timezone = new DateTimeZone((string) config('timezone', 'Asia/Tehran'));

        if (preg_match('/^\d{4}-\d{2}-\d{2}$/', $value)) {
            $date = new DateTimeImmutable($value, $timezone);
            $withTime = false;
        } else {
            $date = (new DateTimeImmutable($value, new DateTimeZone('UTC')))->setTimezone($timezone);
        }

        [$y, $m, $d] = self::fromGregorian((int) $date->format('Y'), (int) $date->format('n'), (int) $date->format('j'));
        $result = sprintf('%04d/%02d/%02d', $y, $m, $d);

        return $withTime ? $result . ' ' . $date->format('H:i') : $result;
    }
}
