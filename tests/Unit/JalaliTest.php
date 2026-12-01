<?php

declare(strict_types=1);

namespace Tests\Unit;

use App\Support\Jalali;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

final class JalaliTest extends TestCase
{
    public static function knownDates(): array
    {
        return [
            'Nowruz 1401' => [2022, 3, 21, [1401, 1, 1]],
            'Nowruz 1403' => [2024, 3, 20, [1403, 1, 1]],
            'Nowruz 1404' => [2025, 3, 21, [1404, 1, 1]],
            'end of 1403 (leap year)' => [2025, 3, 20, [1403, 12, 30]],
            'first day of month 7' => [2022, 9, 23, [1401, 7, 1]],
            'gregorian leap day' => [2024, 2, 29, [1402, 12, 10]],
        ];
    }

    #[DataProvider('knownDates')]
    public function testFromGregorian(int $y, int $m, int $d, array $expected): void
    {
        self::assertSame($expected, Jalali::fromGregorian($y, $m, $d));
    }

    public function testDateOnlyValuesAreNotShiftedByTimezone(): void
    {
        self::assertSame('1404/01/01', Jalali::format('2025-03-21'));
    }

    public function testUtcDatetimesAreShownInTheAppTimezone(): void
    {
        // 21:00 UTC on 20 March 2025 is already 21 March (Nowruz) in Tehran (UTC+3:30).
        self::assertSame('1404/01/01 00:30', Jalali::format('2025-03-20 21:00:00', true));
    }
}
