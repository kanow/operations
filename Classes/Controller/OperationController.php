<?php

/** @noinspection PhpFullyQualifiedNameUsageInspection */

namespace Kanow\Operations\Controller;

/***************************************************************
 *  Copyright notice
 *
 *  (c) 2013 Karsten Nowak <captnnowi@gmx.de>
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
use GeorgRinger\NumberedPagination\NumberedPagination;
use Kanow\Operations\Domain\Model\Category;
use Kanow\Operations\Domain\Model\Operation;
use Kanow\Operations\Domain\Model\OperationDemand;
use Kanow\Operations\Domain\Repository\CategoryRepository;
use Kanow\Operations\Domain\Repository\OperationRepository;
use Kanow\Operations\Domain\Repository\TypeRepository;
use Kanow\Operations\Service\CategoryService;
use Kanow\Operations\Utility\SqlUtility;
use Psr\Http\Message\ResponseInterface;
use TYPO3\CMS\Core\Database\Connection;
use TYPO3\CMS\Core\Database\ConnectionPool;
use TYPO3\CMS\Core\Pagination\SimplePagination;
use TYPO3\CMS\Core\Pagination\SlidingWindowPagination;
use TYPO3\CMS\Core\Site\Entity\Site;
use TYPO3\CMS\Core\Utility\GeneralUtility;
use TYPO3\CMS\Extbase\Attribute\RateLimit;
use TYPO3\CMS\Extbase\Configuration\ConfigurationManagerInterface;
use TYPO3\CMS\Extbase\Mvc\Exception\NoSuchArgumentException;
use TYPO3\CMS\Extbase\Pagination\QueryResultPaginator;
use TYPO3\CMS\Extbase\Persistence\Exception\InvalidQueryException;
use TYPO3\CMS\Extbase\Persistence\Generic\QueryResult;
use TYPO3\CMS\Extbase\Persistence\ObjectStorage;
use TYPO3\CMS\Extbase\Property\TypeConverter\PersistentObjectConverter;
use TYPO3\CMS\Extbase\Service\ExtensionService;

class OperationController extends BaseController
{
    /**
     * Whether a storage page was configured before the fallback to the current page
     */
    protected bool $storageConfigured = false;

    public function __construct(
        /**
         * operationRepository
         */
        private readonly OperationRepository $operationRepository,
        /**
         * typeRepository
         */
        private readonly TypeRepository $typeRepository,
        /**
         * categoryRepository
         */
        private readonly CategoryRepository $categoryRepository,
        /**
         * category service
         */
        private readonly CategoryService $categoryService,
        private readonly ConnectionPool $connectionPool,
        private readonly ExtensionService $extensionService
    ) {}

    /**
     * action list
     *
     * The list action is cached. It must therefore only depend on the plugin settings and on
     * arguments that are part of the cache identifier of the page (query parameters secured by
     * cHash). A demand from the visitor is handled by the non-cacheable search action only.
     *
     * @throws InvalidQueryException
     */
    public function listAction(): ResponseInterface
    {
        $demand = $this->createDemandObjectFromSettings(null);
        $operations = $this->operationRepository->findDemanded($demand, $this->settings);
        $this->addCacheTagForTable('tx_operations_domain_model_operation');
        $types = $this->typeRepository->findAll();
        $years = $this->generateYearsOfPluginOperations();

        if ((int)($this->settings['hidePagination'] ?? 0) !== 1) {
            $currentPage = $this->getCurrentPageFromQueryParameters();
            $paginationConfiguration = $this->settings['paginate'] ?? [];
            $itemsPerPage = $this->getItemsPerPage();
            $maximumNumberOfLinks = (int)($paginationConfiguration['maximumLinks'] ?? 0);
            $paginationClass = $paginationConfiguration['class'] ?? SlidingWindowPagination::class;

            $paginator = new QueryResultPaginator($operations, $currentPage, $itemsPerPage);
            $pagination = $this->getPagination($paginationClass, $maximumNumberOfLinks, $paginator);
            $this->view->assignMultiple([
                'pagination' => $pagination,
                'paginator' => $paginator,
            ]);
        }

        $this->view->assignMultiple([
            'types' =>  $types,
            'begin' => $years,
            'operations' =>  $operations,
            'categories' =>  $this->getOperationCategories(),
        ]);
        return $this->htmlResponse();
    }

    /**
     * action search
     *
     * Not cached and therefore limited per IP address. The links of the pagination call this
     * action as well. The limit can be changed in $GLOBALS['TYPO3_CONF_VARS']['SYS']['rateLimiter'].
     *
     * @throws InvalidQueryException
     * @throws NoSuchArgumentException
     */
    #[RateLimit(limit: 30, interval: '1 minute')]
    public function searchAction(?OperationDemand $demand = null, int $currentPage = 1): ResponseInterface
    {
        $demand = $this->createDemandObjectFromSettings($demand);
        /** @var OperationDemand $demand */
        $demanded = $this->operationRepository->findDemanded($demand, $this->settings);

        if ((int)($this->settings['hidePagination'] ?? 0) !== 1) {
            $currentPage = max(1, $currentPage);
            $paginationConfiguration = $this->settings['paginate'] ?? [];
            $itemsPerPage = $this->getItemsPerPage();
            $maximumNumberOfLinks = (int)($paginationConfiguration['maximumLinks'] ?? 0);
            $paginationClass = $paginationConfiguration['class'] ?? SlidingWindowPagination::class;

            $paginator = new QueryResultPaginator($demanded, $currentPage, $itemsPerPage);
            $pagination = $this->getPagination($paginationClass, $maximumNumberOfLinks, $paginator);
            $this->view->assignMultiple([
                'pagination' => $pagination,
                'paginator' => $paginator,
            ]);
        }

        $years = $this->generateYearsOfPluginOperations();
        $types = $this->typeRepository->findAll();

        $this->view->assignMultiple([
            'types' => $types,
            'begin' => $years,
            'demanded' => $demanded,
            'demand' => $demand,
            'categories' => $this->getOperationCategories(),
        ]);
        return $this->htmlResponse();
    }

    /**
     * Initializes the current action
     */
    protected function initializeAction(): void
    {
        $this->overrideFlexformSettings();
        $this->storagePidFallback();
        if ($this->arguments->hasArgument('demand')) {
            $propertyMappingConfiguration = $this->arguments->getArgument('demand')->getPropertyMappingConfiguration();
            // Only the fields of the filter form. A visitor must not change e.g. the limit.
            $propertyMappingConfiguration->allowProperties('begin', 'type', 'category', 'searchstring');
            $propertyMappingConfiguration->skipUnknownProperties();
            $propertyMappingConfiguration->setTypeConverterOption(PersistentObjectConverter::class, PersistentObjectConverter::CONFIGURATION_CREATION_ALLOWED, true);
        }
    }

    /**
     * action show
     */
    public function showAction(Operation $operation): ResponseInterface
    {
        if ((int)($this->settings['dontRespectStoragePage'] ?? 0) !== 1) {
            $this->ensureRecordIsInConfiguredStorage($this->operationRepository, $operation);
        }
        $this->addCacheTagForRecord('tx_operations_domain_model_operation', $operation);
        $this->view->assign('operation', $operation);
        return $this->htmlResponse();
    }

    /**
     * action for statistics
     *
     * The statistics action is cached. It must therefore only depend on the plugin settings and on
     * query parameters that are part of the cache identifier of the page, see listAction().
     *
     * @throws InvalidQueryException
     */
    public function statisticsAction(): ResponseInterface
    {
        $demand = $this->createDemandFromQueryParameters();
        $this->addCacheTagForTable('tx_operations_domain_model_operation');
        $this->addCacheTagForTable('tx_operations_domain_model_type');

        $operations = $this->operationRepository->findDemandedForStatistics($demand, $this->settings);
        $operationUids = $this->buildUidList($operations);

        // Without matching operations, the empty uid list must not lead to statistics of all operations
        $years = $operationUids === '' ? [] : $this->generateYears($operationUids);
        $types = $this->typeRepository->findAll()->toArray();

        $operationsGroupedByYearAndType = $this->operationRepository->countGroupedByYearAndType($years, $types, $operationUids);
        $operationsGroupedByYear = $this->operationRepository->countGroupedByYear($years, $operationUids);

        $this->view->assignMultiple(
            [
                'operationsGroupedByYearAndType' => $operationsGroupedByYearAndType,
                'operationsGroupedByYear' => $operationsGroupedByYear,
                'count' => $this->operationRepository->countDemandedForStatistics($demand, $this->settings),
                'years' => $years,
                'availableYears' => $this->generateYearsOfPluginOperations(),
                'types' => $types,
                'demand' => $demand,
            ]
        );
        return $this->htmlResponse();
    }

    /**
     * Items per page of the pagination: the setting of the plugin or the site setting, 10 if empty
     */
    protected function getItemsPerPage(): int
    {
        $itemsPerPage = (int)($this->settings['itemsPerPage'] ?? 0);
        return $itemsPerPage > 0 ? $itemsPerPage : 10;
    }

    /**
     * Reads the current page of the pagination from the query parameters of the plugin only.
     * Values from the request body are ignored, because they are not part of the page cache
     * identifier.
     */
    protected function getCurrentPageFromQueryParameters(): int
    {
        return max(1, $this->getIntegerOrNull($this->getPluginQueryParameters(), 'currentPage') ?? 1);
    }

    /**
     * Creates the filter of the statistics (year, type and category) from the query parameters of
     * the plugin only, see getCurrentPageFromQueryParameters().
     */
    protected function createDemandFromQueryParameters(): OperationDemand
    {
        $demand = $this->createDemandObjectFromSettings(null);
        $filter = $this->getPluginQueryParameters()['demand'] ?? null;
        if (is_array($filter)) {
            $demand->setBegin($this->getIntegerOrNull($filter, 'begin'));
            $demand->setType($this->getIntegerOrNull($filter, 'type'));
            $demand->setCategory($this->getIntegerOrNull($filter, 'category'));
        }
        return $demand;
    }

    /**
     * @param array<mixed> $values
     */
    private function getIntegerOrNull(array $values, string $key): ?int
    {
        $value = $values[$key] ?? null;
        return is_numeric($value) ? (int)$value : null;
    }

    /**
     * @return array<mixed>
     */
    private function getPluginQueryParameters(): array
    {
        $pluginNamespace = $this->extensionService->getPluginNamespace(
            $this->request->getControllerExtensionName(),
            $this->request->getPluginName()
        );
        $pluginParameters = $this->request->getQueryParams()[$pluginNamespace] ?? [];
        return is_array($pluginParameters) ? $pluginParameters : [];
    }

    /**
     * Update demand with current settings, if not exists it creates one
     */
    protected function createDemandObjectFromSettings(?OperationDemand $demand): OperationDemand
    {
        $demand ??= GeneralUtility::makeInstance(OperationDemand::class);
        return $demand;
    }

    /**
     * Get the years of all operations the plugin may show (storage page, categories from the
     * plugin settings, language and workspace), independent of a demand of the visitor.
     *
     * @return array<string, string>
     * @throws InvalidQueryException
     */
    protected function generateYearsOfPluginOperations(): array
    {
        $operations = $this->operationRepository->findDemandedForStatistics(
            GeneralUtility::makeInstance(OperationDemand::class),
            array_merge($this->settings, ['noLimitForStatistics' => 1])
        );
        return $this->generateYears($this->buildUidList($operations));
    }

    /**
     * Get the years. Only from defined operation uid list.
     * An empty uid list results in no years, never in the years of all operations.
     */
    protected function generateYears(string $operationUids): array
    {
        if ($operationUids === '') {
            return [];
        }
        $years = [];
        $lastYears = (int)($this->settings['lastYears'] ?? 0);
        $connection = $this->connectionPool;
        $queryBuilder = $connection->getQueryBuilderForTable('tx_operations_domain_model_operation');
        $connection = $connection->getConnectionForTable('tx_operations_domain_model_operation');
        $rows = $queryBuilder
            ->addSelectLiteral(SqlUtility::getSelectYearFromUnixTime($connection, 'begin') . ' AS year')
            ->from('tx_operations_domain_model_operation')
            ->where(
                $queryBuilder->expr()->in(
                    'uid',
                    $queryBuilder->createNamedParameter(GeneralUtility::intExplode(',', $operationUids, true), Connection::PARAM_INT_ARRAY)
                )
            )
            ->groupBy('year')
            ->orderBy('year', 'DESC')
            ->setMaxResults($lastYears > 0 ? $lastYears : null)
            ->executeQuery()
            ->fetchAllAssociative();
        foreach ($rows as $year) {
            $years[$year['year']] = (string)(int)($year['year']);
        }
        return $years;
    }

    /**
     * Get operation categories
     *
     * @return ObjectStorage|QueryResult|null $categories
     */
    protected function getOperationCategories(): ObjectStorage|QueryResult|null
    {
        $site = $this->request->getAttribute('site');
        $rootCategoryUid = $site instanceof Site ? (int)$site->getSettings()->get('operations.rootCategory', 0) : 0;
        $operationsRootCategory = $rootCategoryUid > 0 ? $this->categoryRepository->findByUid($rootCategoryUid) : null;
        if ($operationsRootCategory != null) {
            /** @var Category $operationsRootCategory */
            return $this->categoryService->findAllDescendants($operationsRootCategory);
        }
        return $this->categoryRepository->findAll();
    }

    /**
     * collect all uids from a result
     */
    protected function buildUidList(array $result): string
    {
        $uidList = [];
        foreach ($result as $item) {
            $uidList[] = $item['uid'];
        }
        return implode(',', $uidList);
    }

    /**
     * @return NumberedPagination|SimplePagination|SlidingWindowPagination|object
     */
    protected function getPagination(string $paginationClass, int $maximumNumberOfLinks, QueryResultPaginator $paginator): mixed
    {
        if (class_exists(NumberedPagination::class) && $paginationClass === NumberedPagination::class && $maximumNumberOfLinks) {
            $pagination = GeneralUtility::makeInstance(NumberedPagination::class, $paginator, $maximumNumberOfLinks);
        } elseif (class_exists(SlidingWindowPagination::class) && $paginationClass === SlidingWindowPagination::class && $maximumNumberOfLinks) {
            $pagination = GeneralUtility::makeInstance(SlidingWindowPagination::class, $paginator, $maximumNumberOfLinks);
        } elseif (class_exists($paginationClass)) {
            $pagination = GeneralUtility::makeInstance($paginationClass, $paginator);
        } else {
            $pagination = GeneralUtility::makeInstance(SimplePagination::class, $paginator);
        }
        return $pagination;
    }

    /**
     * overrides flexform settings with original typoscript values when
     * flexform value is empty and settings key is defined in
     * 'settings.overrideFlexformSettingsIfEmpty'
     */
    public function overrideFlexformSettings(): void
    {
        $originalSettings = $this->configurationManager->getConfiguration(
            ConfigurationManagerInterface::CONFIGURATION_TYPE_SETTINGS
        );
        $typoScriptSettings = $this->configurationManager->getConfiguration(
            ConfigurationManagerInterface::CONFIGURATION_TYPE_FRAMEWORK,
            'operations',
            'operations_list'
        );
        if (isset($typoScriptSettings['settings']['overrideFlexformSettingsIfEmpty'])) {
            $overrideIfEmpty = GeneralUtility::trimExplode(',', $typoScriptSettings['settings']['overrideFlexformSettingsIfEmpty'], true);
            foreach ($overrideIfEmpty as $settingToOverride) {
                // if flexform setting is empty and value is available in TS
                if ((!isset($originalSettings[$settingToOverride]) || empty($originalSettings[$settingToOverride]))
                    && isset($typoScriptSettings['settings'][$settingToOverride])) {
                    $originalSettings[$settingToOverride] = $typoScriptSettings['settings'][$settingToOverride];
                }
            }
            $this->settings = $originalSettings;
        }
    }

    /**
     * The fallback to the current page in storagePidFallback() does not count as configured storage.
     */
    protected function isStorageConfigured(): bool
    {
        return $this->storageConfigured;
    }

    /**
     * StoragePid fallback: TypoScript settings will be overridden by plugin date.
     * No flexform settings, field pages of tt_content will be used.
     */
    protected function storagePidFallback(): void
    {
        $configuration = $this->configurationManager->getConfiguration(
            ConfigurationManagerInterface::CONFIGURATION_TYPE_FRAMEWORK,
            'operations',
            'operations_pi1'
        );

        // The configuration of the current plugin includes the record storage page of the content element
        $this->storageConfigured = parent::isStorageConfigured();
        // Storage PID in plugin data (tt_content->pages) overrides storagePid from TypoScript
        if (!empty($configuration['persistence']['storagePid'])) {
            $pid['persistence']['storagePid'] = $configuration['persistence']['storagePid'];
            $this->configurationManager->setConfiguration(array_merge($configuration, $pid));
        }
        // Use current page as storagePid if neither set in TypoScript nor plugin data
        else {
            // Use current PID as storage PID
            $pid['persistence']['storagePid'] = $this->request->getAttribute('frontend.page.information')->getId();
            $this->configurationManager->setConfiguration(array_merge($configuration, $pid));
        }
    }
}
