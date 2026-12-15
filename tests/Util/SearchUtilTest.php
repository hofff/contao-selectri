<?php

declare(strict_types=1);

namespace Hofff\Contao\Selectri\Test\Util;

use Hofff\Contao\Selectri\Util\SearchUtil;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

use function array_values;

#[CoversClass(SearchUtil::class)]
final class SearchUtilTest extends TestCase
{
    /** @return iterable<string, array{string, list<string>}> */
    public static function queryProvider(): iterable
    {
        yield 'single word' => ['power', ['power']];
        yield 'whitespace separated' => ['power  factory', ['power', 'factory']];
        yield 'punctuation is a separator' => ['a,b;c-d', ['a', 'b', 'c', 'd']];
        yield 'umlauts are letters' => ['Größe Änderung', ['Größe', 'Änderung']];
        yield 'numbers are kept' => ['v2024 sp1', ['v2024', 'sp1']];
        yield 'only separators' => [' ,; ', []];
        yield 'empty' => ['', []];
    }

    /** @param list<string> $expected */
    #[DataProvider('queryProvider')]
    public function testParseKeywords(string $query, array $expected): void
    {
        self::assertSame($expected, array_values(SearchUtil::parseKeywords($query)));
    }
}
