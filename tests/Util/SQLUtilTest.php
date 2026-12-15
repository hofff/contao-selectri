<?php

declare(strict_types=1);

namespace Hofff\Contao\Selectri\Test\Util;

use Contao\Database;
use Hofff\Contao\Selectri\Util\SQLUtil;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\TestCase;

use function in_array;

#[CoversClass(SQLUtil::class)]
final class SQLUtilTest extends TestCase
{
    public function testGetCleanedColumnsRemovesEmptyAndDuplicateValues(): void
    {
        self::assertSame(['id', 'name'], SQLUtil::getCleanedColumns(['id', '', 'name', 'id', null]));
        self::assertSame(['id'], SQLUtil::getCleanedColumns('id'));
        self::assertSame([], SQLUtil::getCleanedColumns(null));
    }

    public function testGenerateWildcards(): void
    {
        self::assertSame('?,?,?', SQLUtil::generateWildcards([1, 2, 3]));
        self::assertSame('?', SQLUtil::generateWildcards([1]));
        self::assertSame('', SQLUtil::generateWildcards([]));
    }

    public function testLabelFormatterPrefersNameColumn(): void
    {
        $formatter = SQLUtil::createLabelFormatter($this->database(['name', 'title']), 'tl_foo', 'id');

        self::assertSame('%s (ID %s)', $formatter->getFormat());
        self::assertSame(['name', 'id'], $formatter->getFields());
    }

    public function testLabelFormatterFallsBackToTitleColumn(): void
    {
        $formatter = SQLUtil::createLabelFormatter($this->database(['title']), 'tl_foo', 'id');

        self::assertSame(['title', 'id'], $formatter->getFields());
    }

    public function testLabelFormatterUsesKeyOnlyWithoutLabelColumn(): void
    {
        $formatter = SQLUtil::createLabelFormatter($this->database([]), 'tl_foo', 'id');

        self::assertSame('(ID %s)', $formatter->getFormat());
        self::assertSame(['id'], $formatter->getFields());
    }

    /** @param list<string> $existing */
    private function database(array $existing): Database
    {
        $database = $this->createMock(Database::class);
        $database->method('fieldExists')->willReturnCallback(
            static fn (string $field): bool => in_array($field, $existing, true)
        );

        return $database;
    }
}
