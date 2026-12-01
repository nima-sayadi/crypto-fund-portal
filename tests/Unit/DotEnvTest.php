<?php

declare(strict_types=1);

namespace Tests\Unit;

use App\Support\DotEnv;
use PHPUnit\Framework\TestCase;

final class DotEnvTest extends TestCase
{
    public function testParsesQuotesCommentsAndReferences(): void
    {
        $file = tempnam(sys_get_temp_dir(), 'env');
        file_put_contents($file, implode("\n", [
            '# comment',
            'CFP_TEST_NAME=EMX',
            'CFP_TEST_QUOTED="Hello World"',
            "CFP_TEST_SINGLE='\${NOT_EXPANDED}'",
            'CFP_TEST_REF="${CFP_TEST_NAME} Portal"',
            'CFP_TEST_INLINE=value # trailing comment',
            'CFP_TEST_BOOL=false',
        ]));

        DotEnv::load($file);
        unlink($file);

        self::assertSame('EMX', env('CFP_TEST_NAME'));
        self::assertSame('Hello World', env('CFP_TEST_QUOTED'));
        self::assertSame('${NOT_EXPANDED}', env('CFP_TEST_SINGLE'));
        self::assertSame('EMX Portal', env('CFP_TEST_REF'));
        self::assertSame('value', env('CFP_TEST_INLINE'));
        self::assertFalse(env('CFP_TEST_BOOL'));
        self::assertSame('fallback', env('CFP_TEST_MISSING', 'fallback'));
    }
}
