<?php

namespace Hofff\Contao\Selectri\Util;

use Contao\BackendTemplate;
use Contao\FrontendTemplate;
use Contao\System;
use Contao\Template;

class ContaoUtil {

	/**
	 * @param string $tpl
	 * @param array $data
	 * @return string
	 */
	public static function renderTemplate($tpl, ?array $data = null) {
		// TL_MODE was removed in Contao 5
		$request = System::getContainer()->get('request_stack')->getCurrentRequest();
		$isFrontend = $request && System::getContainer()->get('contao.routing.scope_matcher')->isFrontendRequest($request);
		$class = $isFrontend ? FrontendTemplate::class : BackendTemplate::class;
		/* @var $tpl Template */
		$tpl = new $class($tpl);
		$data && $tpl->setData($data);
		return $tpl->parse();
	}

}
