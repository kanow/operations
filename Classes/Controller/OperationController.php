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
use Psr\Http\Message\ServerRequestInterface;
use Psr\Log\LoggerAwareInterface;
use TYPO3\CMS\Core\Database\Connection;
use TYPO3\CMS\Core\Database\ConnectionPool;
use TYPO3\CMS\Core\Database\Query\QueryBuilder;
use TYPO3\CMS\Core\Pagination\SimplePagination;
use TYPO3\CMS\Core\Pagination\SlidingWindowPagination;
use TYPO3\CMS\Core\SingletonInterface;
use TYPO3\CMS\Core\Utility\GeneralUtility;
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

    /**
     * operationRepository
     */
    private OperationRepository $operationRepository;

    /**
     * typeRepository
     */
    private TypeRepository $typeRepository;

    /**
     * categoryRepository
     */
    private CategoryRepository $categoryRepository;

    /**
     * category service
     */
    private CategoryService $categoryService;

    private ExtensionService $extensionService;

    public function __construct(
        \Kanow\Operations\Domain\Repository\OperationRepository $operationRepository,
        \Kanow\Operations\Domain\Repository\TypeRepository $typeRepository,
        \Kanow\Operations\Domain\Repository\CategoryRepository $categoryRepository,
        \Kanow\Operations\Service\CategoryService $categoryService,
        ExtensionService $extensionService
    ) {
        $this->operationRepository = $operationRepository;
        $this->typeRepository = $typeRepository;
        $this->categoryRepository = $categoryRepository;
        $this->categoryService = $categoryService;
        $this->extensionService = $extensionService;
    }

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

        if ($this->settings['hidePagination'] != 1) {
            $currentPage = $this->getCurrentPageFromQueryParameters();
            $paginationConfiguration = $this->settings['paginate'] ?? [];
            $itemsPerPage = $this->getItemsPerPage();
            $maximumNumberOfLinks = (int)($paginationConfiguration['maximumLinks'] ?? 0);
            /* @todo use new core pagination in TYPO3 12 by default, if this is available.
             only use SimplePagination as fallback in TYPO3 11 */
            $paginationClass = $paginationConfiguration['class'] ?? SimplePagination::class;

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
     * @param OperationDemand|null $demand
     * @param int $currentPage
     * @throws InvalidQueryException
     * @throws NoSuchArgumentException
     */
    public function searchAction(?OperationDemand $demand = null, int $currentPage = 1): ResponseInterface
    {
        $demand = $this->createDemandObjectFromSettings($demand);
        /** @var OperationDemand $demand */
        $demanded = $this->operationRepository->findDemanded($demand, $this->settings);

        if ($this->settings['hidePagination'] != 1) {
            $currentPage = $this->request->hasArgument('currentPage') ? $this->request->getArgument('currentPage') : $currentPage;
            $paginationConfiguration = $this->settings['paginate'] ?? [];
            $itemsPerPage = $this->getItemsPerPage();
            $maximumNumberOfLinks = (int)($paginationConfiguration['maximumLinks'] ?? 0);
            /* @todo use new core pagination in TYPO3 12 by default, if this is available.
            only use SimplePagination as fallback in TYPO3 11 */
            $paginationClass = $paginationConfiguration['class'] ?? SimplePagination::class;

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
    public function initializeAction(): void
    {
        $this->overrideFlexformSettings();
        $this->storagePidFallback();
        if ($this->arguments->hasArgument('demand')) {
            $propertyMappingConfiguration = $this->arguments->getArgument('demand')->getPropertyMappingConfiguration();
            $propertyMappingConfiguration->allowAllProperties();
            $propertyMappingConfiguration->setTypeConverterOption(PersistentObjectConverter::class, PersistentObjectConverter::CONFIGURATION_CREATION_ALLOWED, true);
        }
    }

    /**
     * action show
     *
     * @param Operation $operation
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
     * @param OperationDemand|null $demand
     * @throws InvalidQueryException
     */
    public function statisticsAction(?OperationDemand $demand = null): ResponseInterface
    {
        $demand = $this->createDemandObjectFromSettings($demand);

        /** @var OperationDemand $demand */
        $operations = $this->operationRepository->findDemandedForStatistics($demand, $this->settings);
        $operationUids = $this->buildUidList($operations);

        $years = $this->generateYears($operationUids);
        $types = $this->typeRepository->findAll()->toArray();

        $operationsGroupedByYearAndType = $this->operationRepository->countGroupedByYearAndType($years, $types, $operationUids);
        $operationsGroupedByYear = $this->operationRepository->countGroupedByYear($years, $operationUids);

        $this->view->assignMultiple(
            [
                'operationsGroupedByYearAndType' => $operationsGroupedByYearAndType,
                'operationsGroupedByYear' => $operationsGroupedByYear,
                'count' => $this->operationRepository->countDemandedForStatistics($demand, $this->settings),
                'years' => $years,
            ]
        );
        return $this->htmlResponse();
    }

    /**
     * Items per page of the pagination: the setting of the plugin or the TypoScript constant, 10 if empty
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
        $pluginNamespace = $this->extensionService->getPluginNamespace(
            $this->request->getControllerExtensionName(),
            $this->request->getPluginName()
        );
        $pluginParameters = $this->request->getQueryParams()[$pluginNamespace] ?? [];
        $currentPage = is_array($pluginParameters) ? ($pluginParameters['currentPage'] ?? 1) : 1;
        return is_numeric($currentPage) ? max(1, (int)$currentPage) : 1;
    }

    /**
     * Update demand with current settings, if not exists it creates one
     *
     * @param ?OperationDemand $demand
     * @return OperationDemand
     */
    protected function createDemandObjectFromSettings(?OperationDemand $demand): OperationDemand
    {
        if (is_null($demand)) {
            $demand = GeneralUtility::makeInstance(OperationDemand::class);
        }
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
        $lastYears = $this->settings['lastYears'];
        $connection = GeneralUtility::makeInstance(ConnectionPool::class);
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
            ->setMaxResults($lastYears)
            ->executeQuery()
            ->fetchAllAssociative();
        foreach ($rows as $year) {
            $years[$year['year']] = (string) intval($year['year']);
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
        $site = $this->getRequest()->getAttribute('site');
        $configuration = $site->getConfiguration();
        $operationsRootCategory = $this->categoryRepository->findByUid((int)$configuration['settings']['operations']['rootCategory']);
        if ($operationsRootCategory != null) {
            /** @var Category $operationsRootCategory */
            $categories = $this->categoryService->findAllDescendants($operationsRootCategory);
        } else {
            $categories = $this->categoryRepository->findAll();
        }
        return $categories;
    }

    /**
     * collect all uids from a result
     *
     * @param array $result
     * @return string
     */
    protected function buildUidList(array $result): string
    {
        $uidList = [];
        foreach ($result as $item) {
            $uidList[] = $item['uid'];
        }
        $uidList = implode(',', $uidList);
        return $uidList;
    }

    /**
     * @return ServerRequestInterface
     */
    protected function getRequest(): ServerRequestInterface
    {
        return $GLOBALS['TYPO3_REQUEST'];
    }

    /**
     * @param string $paginationClass
     * @param int $maximumNumberOfLinks
     * @param QueryResultPaginator $paginator
     * @return NumberedPagination|mixed|LoggerAwareInterface|string|SimplePagination|SlidingWindowPagination|SingletonInterface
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
        if ($configuration['persistence']['storagePid']) {
            $pid['persistence']['storagePid'] = $configuration['persistence']['storagePid'];
            $this->configurationManager->setConfiguration(array_merge($configuration, $pid));
        }
        // Use current page as storagePid if neither set in TypoScript nor plugin data
        elseif (!$configuration['persistence']['storagePid']) {
            // Use current PID as storage PID
            $pid['persistence']['storagePid'] = $GLOBALS['TSFE']->id;
            $this->configurationManager->setConfiguration(array_merge($configuration, $pid));
        }
    }
}
