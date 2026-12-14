<?php

namespace Hofff\Contao\Selectri\Util;

use Contao\Controller;
use Contao\Image;
use Hofff\Contao\Selectri\Model\Data;
use Hofff\Contao\Selectri\Model\Node;

use function strlen;
use function strpos;

class Icons
{
    /**
     * @var string
     */
    public const DEFAULT_ICON = 'iconPLAIN.gif';

    /** @var array */
    protected static $tableIcons = [
        'tl_article'                => 'articles.gif',
        'tl_calendar'               => 'bundles/contaocalendar/calendar.svg',
        'tl_faq_category'           => 'regular.gif',
        'tl_form'                   => 'form.gif',
        'tl_layout'                 => 'layout.gif',
        'tl_member'                 => 'member.gif',
        'tl_member_group'           => 'mgroup.gif',
        'tl_module'                 => 'modules.gif',
        'tl_news_archive'           => 'news.gif',
        'tl_newsletter_channel'     => 'regular.gif',
        'tl_newsletter_recipients'  => 'member.gif',
        'tl_search'                 => 'regular.gif',
        'tl_style'                  => 'iconCSS.gif',
        'tl_style_sheet'            => 'css.gif',
        'tl_task'                   => 'taskcenter.gif',
        'tl_user'                   => 'user.gif',
        'tl_user_group'             => 'group.gif',
    ];

    /** @var array */
    protected static $tableIconCallbacks = [
        'tl_page' => [
            [self::class, 'getPageIcon'],
            ['type', 'published', 'start', 'stop', 'hide', 'protected'],
        ],
    ];

    /**
     * @param string $table
     * @param string $icon
     *
     * @return void
     */
    public static function setTableIcon($table, $icon)
    {
        self::$tableIcons[$table] = $icon;
    }

    /**
     * @param string $table
     *
     * @return string|null
     */
    public static function getTableIcon($table)
    {
        return self::$tableIcons[$table];
    }

    /**
     * @return array<string, string>
     */
    public static function getTableIcons()
    {
        return self::$tableIcons;
    }

    /**
     * @param string        $table
     * @param callable      $callback
     * @param array<string> $columns
     *
     * @return void
     */
    public static function setTableIconCallback($table, $callback, ?array $columns = null)
    {
        self::$tableIconCallbacks[$table] = [$callback, (array) $columns];
    }

    /**
     * @param string $table
     *
     * @return callable
     */
    public static function getTableIconCallback($table)
    {
        return (array) self::$tableIconCallbacks[$table];
    }

    /**
     * @return array<string, callable>
     */
    public static function getTableIconCallbacks()
    {
        return self::$tableIconCallbacks;
    }

    /**
     * @param string|null $icon
     *
     * @return string
     */
    public static function getIconPath($icon = null)
    {
        strlen($icon) || $icon = self::DEFAULT_ICON;

        if (strpos($icon, '/') !== false) {
            return $icon;
        }

        // resolves the bundled svg icons of Contao 5
        return Image::getPath($icon);
    }

    /**
     * @param Node $node
     * @param Data $data
     *
     * @return string
     */
    public static function getPageIcon(Node $node, Data $data)
    {
        return self::getIconPath(Controller::getPageStatusIcon((object) $node->getData()));
    }
}
