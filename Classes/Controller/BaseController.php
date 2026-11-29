<?php

declare(strict_types=1);

namespace Kanow\Operations\Controller;

use TYPO3\CMS\Core\Cache\CacheDataCollector;
use TYPO3\CMS\Core\Cache\CacheTag;
use TYPO3\CMS\Core\View\ViewInterface;
use TYPO3\CMS\Extbase\DomainObject\AbstractEntity;
use TYPO3\CMS\Extbase\Mvc\Controller\ActionController;

/***************************************************************
 *  Copyright notice
 *
 *  (c) 2015 Karsten Nowak <captnnowi@gmx.de>
 *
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

/**
 * @license http://www.gnu.org/licenses/gpl.html GNU General Public License, version 3 or later
 */
class BaseController extends ActionController
{
    /**
     * Initializes the view before invoking an action method.
     * Override this method to solve assign variables common for all actions
     * or prepare the view in another way before the action is called.
     */
    protected function initializeView(ViewInterface $view): void
    {
        $view->assign('contentObjectData', $this->request->getAttribute('currentContentObject')?->data ?? []);
    }

    /**
     * Tags the cached page with the records of a table, so that the page cache is flushed
     * whenever a record of the table is changed, hidden or deleted. This does not depend
     * on the core feature "frontend.cache.autoTagging".
     *
     * The DataHandler flushes the tags "<table>" and "<table>_<uid>" on every change of a record.
     * A list uses the tag "<table>", so that new records are shown as well.
     */
    protected function addCacheTagForTable(string $table): void
    {
        $this->getCacheDataCollector()?->addCacheTags(new CacheTag($table));
    }

    /**
     * Tags the cached page with a single record, see addCacheTagForTable().
     */
    protected function addCacheTagForRecord(string $table, AbstractEntity $record): void
    {
        $uid = $record->getUid();
        if ($uid !== null) {
            $this->getCacheDataCollector()?->addCacheTags(new CacheTag($table . '_' . $uid));
        }
    }

    private function getCacheDataCollector(): ?CacheDataCollector
    {
        $cacheDataCollector = $this->request->getAttribute('frontend.cache.collector');
        return $cacheDataCollector instanceof CacheDataCollector ? $cacheDataCollector : null;
    }
}
