<?php

namespace Kanow\Operations\Controller;

use TYPO3\CMS\Core\Cache\CacheDataCollector;
use TYPO3\CMS\Core\Cache\CacheTag;
use TYPO3\CMS\Core\Http\PropagateResponseException;
use TYPO3\CMS\Core\Utility\GeneralUtility;
use TYPO3\CMS\Core\View\ViewInterface;
use TYPO3\CMS\Extbase\Configuration\ConfigurationManagerInterface;
use TYPO3\CMS\Extbase\DomainObject\AbstractEntity;
use TYPO3\CMS\Extbase\Mvc\Controller\ActionController;
use TYPO3\CMS\Extbase\Persistence\Repository;
use TYPO3\CMS\Frontend\Controller\ErrorController;
use TYPO3\CMS\Frontend\Controller\TypoScriptFrontendController;
use TYPO3Fluid\Fluid\View\ViewInterface as FluidViewInterface;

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
     *
     * TYPO3 13 passes a TYPO3\CMS\Core\View\ViewInterface, TYPO3 12 a TYPO3Fluid\Fluid\View\ViewInterface.
     */
    protected function initializeView(ViewInterface|FluidViewInterface $view): void
    {
        $view->assign('contentObjectData', $this->request->getAttribute('currentContentObject')->data);
    }

    /**
     * Tags the cached page with the records of a table, so that the page cache is flushed
     * whenever a record of the table is changed, hidden or deleted. This does not depend
     * on the core feature "frontend.cache.autoTagging" (TYPO3 13.3+), which does not exist in TYPO3 12.
     *
     * The DataHandler flushes the tags "<table>" and "<table>_<uid>" on every change of a record.
     * A list uses the tag "<table>", so that new records are shown as well.
     */
    protected function addCacheTagForTable(string $table): void
    {
        $this->addCacheTag($table);
    }

    /**
     * Tags the cached page with a single record, see addCacheTagForTable().
     */
    protected function addCacheTagForRecord(string $table, AbstractEntity $record): void
    {
        $uid = $record->getUid();
        if ($uid !== null) {
            $this->addCacheTag($table . '_' . $uid);
        }
    }

    /**
     * Shows the 404 page if a storage page is configured and the record of a detail view is not
     * stored there. The record is resolved by its uid by the Extbase property mapper, which
     * ignores the storage page. Without this check, a detail plugin would show any record of the
     * table, e.g. from the storage folder of another site.
     *
     * Without a configured storage page, all records are shown as before.
     *
     * @param Repository<covariant AbstractEntity> $repository
     * @throws PropagateResponseException
     */
    protected function ensureRecordIsInConfiguredStorage(Repository $repository, AbstractEntity $record): void
    {
        if (!$this->isStorageConfigured()) {
            return;
        }
        $query = $repository->createQuery();
        $query->matching($query->equals('uid', (int)$record->getUid()));
        if ($query->execute()->count() === 0) {
            throw new PropagateResponseException(
                GeneralUtility::makeInstance(ErrorController::class)->pageNotFoundAction(
                    $this->request,
                    'The requested record is not available on this page.'
                ),
                1796032800
            );
        }
    }

    /**
     * A storage page is configured in the plugin (record storage page) or in TypoScript.
     */
    protected function isStorageConfigured(): bool
    {
        $configuration = $this->configurationManager->getConfiguration(
            ConfigurationManagerInterface::CONFIGURATION_TYPE_FRAMEWORK
        );
        return $this->containsStoragePid((string)($configuration['persistence']['storagePid'] ?? ''));
    }

    /**
     * An empty value or 0 means no storage page.
     */
    protected function containsStoragePid(string $storagePids): bool
    {
        return array_filter(GeneralUtility::intExplode(',', $storagePids, true), static fn(int $pid): bool => $pid > 0) !== [];
    }

    /**
     * TYPO3 13.3+ collects the cache tags in the request attribute "frontend.cache.collector".
     * TYPO3 12 (and 13 before 13.3) only knows the cache tags of the TypoScriptFrontendController.
     */
    private function addCacheTag(string $tag): void
    {
        $cacheDataCollector = $this->request->getAttribute('frontend.cache.collector');
        if ($cacheDataCollector instanceof CacheDataCollector) {
            $cacheDataCollector->addCacheTags(new CacheTag($tag));
            return;
        }
        $typoScriptFrontendController = $GLOBALS['TSFE'] ?? null;
        if ($typoScriptFrontendController instanceof TypoScriptFrontendController) {
            $typoScriptFrontendController->addCacheTags([$tag]);
        }
    }
}
