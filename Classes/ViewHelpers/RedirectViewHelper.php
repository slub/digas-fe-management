<?php

namespace Slub\DigasFeManagement\ViewHelpers;

/***************************************************************
 *  Copyright notice
 *
 *  (c) 2020 SLUB Dresden <typo3@slub-dresden.de>
 *  All rights reserved
 *
 *  This script is part of the TYPO3 project. The TYPO3 project is
 *  free software; you can redistribute it and/or modify
 *  it under the terms of the GNU General Public License as published by
 *  the Free Software Foundation; either version 3 of the License, or
 *  (at your option) any later version.
 *
 *  The GNU General Public License can be found at
 *  http://www.gnu.org/copyleft/gpl.html.
 *
 *  This script is distributed in the hope that it will be useful,
 *  but WITHOUT ANY WARRANTY; without even the implied warranty of
 *  MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE.  See the
 *  GNU General Public License for more details.
 *
 *  This copyright notice MUST APPEAR in all copies of the script!
 ***************************************************************/

use TYPO3\CMS\Core\Utility\GeneralUtility;
use TYPO3\CMS\Fluid\ViewHelpers\Uri\PageViewHelper;
use TYPO3Fluid\Fluid\Core\ViewHelper\AbstractViewHelper;

/**
 * ViewHelper for redirect with parameters
 *
 * # Example: Basic example
 * # Look Uri/PageViewHelper for options
 * <code>
 * <digas:redirect pageUid="1" additionalParams="{foo: 'bar'}" />
 *
 * `/page/path/name.html?foo=bar`
 * </code>
 * <output>
 * redirects to page (with parameters)
 * </output>
 *
 * @package TYPO3
 */
class RedirectViewHelper extends AbstractViewHelper
{
    /**
     * Initialize arguments.
     * @see AbstractViewHelper::initializeArguments()
     *
     * @access public
     *
     * @return void
     */
    public function initializeArguments(): void
    {
        parent::initializeArguments();
        $this->registerArgument('pageUid', 'int', 'target PID');
        $this->registerArgument('additionalParams', 'array', 'query parameters to be attached to the resulting URI', false, []);
        $this->registerArgument('pageType', 'int', 'type of the target page. See typolink.parameter', false, 0);
        $this->registerArgument('noCache', 'bool', 'set this to disable caching for the target page. You should not need this.', false, false);
        $this->registerArgument('language', 'string', 'link to a specific language - defaults to the current language, use a language ID or "current" to enforce a specific language', false);
        $this->registerArgument('section', 'string', 'the anchor to be added to the URI', false, '');
        $this->registerArgument('linkAccessRestrictedPages', 'bool', 'If set, links pointing to access restricted pages will still link to the page even though the page cannot be accessed.', false, false);
        $this->registerArgument('absolute', 'bool', 'If set, the URI of the rendered link is absolute', false, false);
        $this->registerArgument('addQueryString', 'string', 'If set, the current query parameters will be kept in the URL. If set to "untrusted", then ALL query parameters will be added. Be aware, that this might lead to problems when the generated link is cached.', false, false);
        $this->registerArgument('argumentsToBeExcludedFromQueryString', 'array', 'arguments to be removed from the URI. Only active if $addQueryString = TRUE', false, []);
    }

    public function render(): string
    {
        // check if redirect contains kitodo gp-id and setCookie-param - redirect to set pageUid / set cookie for basket
        if (!empty($this->arguments['additionalParams']['setCookie']) && !empty($this->arguments['additionalParams']['gp-id'])) {
            // set cookie by request params
            self::setCookie($this->arguments['additionalParams']['gp-id']);

            // unset redirect parameters
            unset($this->arguments['additionalParams']['setCookie']);
            unset($this->arguments['additionalParams']['gp-id']);
        }

        if ($this->renderingContext === null) {
            throw new \LogicException('The rendering context is not set.');
        }

        $pageViewHelper = GeneralUtility::makeInstance(PageViewHelper::class);
        $pageViewHelper->setArguments($this->arguments);
        $pageViewHelper->setRenderingContext($this->renderingContext);
        $pageViewHelper->setRenderChildrenClosure($this->renderChildren(...));
        $uri = (string) $pageViewHelper->render();

        header("HTTP/1.1 303 See other");
        header("Location: $uri");
        exit();
    }

    /**
     * add gp-id to cookie 'dlf-requests'
     *
     * @param string $newKitodoRequestId
     *
     * @return void
     */
    protected static function setCookie(string $newKitodoRequestId): void
    {
        // get cookie 'dlf-requests'
        $kitodoRequestIds = $_COOKIE['dlf-requests'];
        $kitodoRequestIds = !empty($kitodoRequestIds) ? json_decode($kitodoRequestIds) : [];

        // add ID to cookie 'dlf-request' if ID is not already contained
        if (!in_array($newKitodoRequestId, $kitodoRequestIds)) {
            $kitodoRequestIds[] = $newKitodoRequestId;
            setcookie('dlf-requests', json_encode($kitodoRequestIds), 0, '/');
        }
    }
}
