<?php

declare(strict_types=1);

namespace Hofff\Contao\Selectri\Test\Model\Tree;

use Hofff\Contao\Selectri\Model\Tree\Tree;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\TestCase;

use function array_map;
use function array_values;

#[CoversClass(Tree::class)]
final class TreeTest extends TestCase
{
    /**
     * 0
     * |- 1
     * |  |- 3
     * |  `- 4
     * `- 2
     *    `- 5
     */
    private function tree(): Tree
    {
        $tree           = new Tree(0);
        $tree->children = [
            '0' => ['1' => '1', '2' => '2'],
            '1' => ['3' => '3', '4' => '4'],
            '2' => ['5' => '5'],
        ];

        return $tree;
    }

    /**
     * @param array<int|string> $keys
     *
     * @return list<string>
     */
    private static function strings(array $keys): array
    {
        return array_map('strval', array_values($keys));
    }

    public function testRootValueIsCastToString(): void
    {
        self::assertSame('0', $this->tree()->getRootValue());
    }

    public function testParentsAreDerivedFromChildren(): void
    {
        self::assertEquals(
            ['1' => '0', '2' => '0', '3' => '1', '4' => '1', '5' => '2'],
            $this->tree()->getParentsFromChildren()
        );
    }

    public function testPreorderFollowsTreeOrderNotInputOrder(): void
    {
        self::assertSame(['1', '3', '5'], self::strings($this->tree()->getPreorder([5, 3, 1])));
    }

    public function testPreorderOfNothingIsEmpty(): void
    {
        self::assertSame([], $this->tree()->getPreorder([]));
    }

    public function testPreorderUnnestSkipsDescendantsOfSelectedNodes(): void
    {
        self::assertSame(['1', '5'], self::strings($this->tree()->getPreorder([1, 3, 4, 5], true)));
    }

    public function testPreorderUnnestStopsAtSelectedRoot(): void
    {
        self::assertSame(['0'], self::strings($this->tree()->getPreorder([0, 1, 5], true)));
    }

    public function testDescendantsPreorder(): void
    {
        self::assertSame(['3', '4'], self::strings($this->tree()->getDescendantsPreorder([1])));
        self::assertSame(['2', '5'], self::strings($this->tree()->getDescendantsPreorder([2], true)));
        self::assertSame([], $this->tree()->getDescendantsPreorder([5]));
    }
}
