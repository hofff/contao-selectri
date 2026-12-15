<?php

use Contao\System;
use Hofff\Contao\Selectri\Widget;

$GLOBALS['BE_FFL']['selectri'] = Widget::class;

// TL_MODE does not exist anymore; assets are only needed in the back end
$request = System::getContainer()->get('request_stack')->getCurrentRequest();

if ($request && System::getContainer()->get('contao.routing.scope_matcher')->isBackendRequest($request)) {
    $GLOBALS['TL_JAVASCRIPT'][] = 'bundles/hofffcontaoselectri/js/hofff_selectri.js';
    $GLOBALS['TL_CSS'][]        = 'bundles/hofffcontaoselectri/css/hofff_selectri.css';
}
