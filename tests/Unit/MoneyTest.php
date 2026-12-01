<?php

declare(strict_types=1);

namespace Tests\Unit;

use App\Support\Money;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

final class MoneyTest extends TestCase
{
    public static function parseCases(): array
    {
        return [
            'integer'               => ['100', '100.000000'],
            'decimal'               => ['1.5', '1.500000'],
            'thousands separators'  => ['1,250,000.25', '1250000.250000'],
            'persian digits'        => ['۱۲٬۰۰۰', '12000.000000'],
            'surrounding spaces'    => [' 7 ', '7.000000'],
            'too many decimals'     => ['1.1234567', null],
            'negative'              => ['-5', null],
            'text'                  => ['abc', null],
            'empty'                 => ['', null],
            'scientific notation'   => ['1e5', null],
        ];
    }

    #[DataProvider('parseCases')]
    public function testParse(string $input, ?string $expected): void
    {
        self::assertSame($expected, Money::parse($input));
    }

    public function testParseUnitsAcceptsOnlyPositiveWholeNumbers(): void
    {
        self::assertSame(12, Money::parseUnits('12'));
        self::assertSame(12, Money::parseUnits('۱۲'));
        self::assertNull(Money::parseUnits('0'));
        self::assertNull(Money::parseUnits('1.5'));
        self::assertNull(Money::parseUnits('-3'));
        self::assertNull(Money::parseUnits(['1']));
    }

    public function testArithmeticIsExact(): void
    {
        self::assertSame('0.300000', Money::add('0.1', '0.2'));
        self::assertSame('260.000000', Money::add(Money::mul('20', 10), Money::mul('30', 2)));
        self::assertSame('11740.000000', Money::sub('12000', '260'));
        self::assertSame(-1, Money::compare('0.000001', '0.000002'));
    }

    public function testPercentChange(): void
    {
        self::assertSame('11.11', Money::percentChange('1000', '900'));
        self::assertSame('-10.00', Money::percentChange('90', '100'));
        self::assertSame('0.00', Money::percentChange('5', '5'));
        self::assertNull(Money::percentChange('5', '0'));
    }

    public function testFormat(): void
    {
        self::assertSame('1,234,567.5', Money::format('1234567.500000'));
        self::assertSame('1,000', Money::format('1000.000000'));
        self::assertSame('0', Money::format('0.000000'));
        self::assertSame('1.24', Money::format('1.235000', 2));
        self::assertSame('-1,500', Money::format('-1500'));
    }
}
