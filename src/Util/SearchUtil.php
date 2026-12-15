<?php

namespace Hofff\Contao\Selectri\Util;

use function preg_split;

use const PREG_SPLIT_NO_EMPTY;

class SearchUtil
{
    /**
     * @param string $query
     *
     * @return array<string>
     */
    public static function parseKeywords($query)
    {
        // Unicode aware, otherwise umlauts would split a keyword
        return preg_split('/[^\pL\pN]+/iu', (string) $query, -1, PREG_SPLIT_NO_EMPTY) ?: [];
    }
}
