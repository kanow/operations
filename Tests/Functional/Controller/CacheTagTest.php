<?php

declare(strict_types=1);

namespace Kanow\Operations\Tests\Functional\Controller;

use Kanow\Operations\Controller\BaseController;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\Test;
use TYPO3\CMS\Core\Cache\Backend\Typo3DatabaseBackend;
use TYPO3\CMS\Core\Database\ConnectionPool;
use TYPO3\CMS\Core\DataHandling\DataHandler;
use TYPO3\CMS\Core\Localization\LanguageServiceFactory;
use TYPO3\CMS\Frontend\Page\CacheHashCalculator;
use TYPO3\TestingFramework\Core\Functional\Framework\Frontend\InternalRequest;
use TYPO3\TestingFramework\Core\Functional\FunctionalTestCase;

/**
 * The plugins tag the page cache with their records, so that hidden or changed records disappear
 * from cached pages, even if the core feature "frontend.cache.autoTagging" is disabled.
 */
#[CoversClass(BaseController::class)]
final class CacheTagTest extends FunctionalTestCase
{
    private const OPERATION_FIXTURES_PATH = __DIR__ . '/Fixtures/Database/OperationController/';

    private const LIST_PAGE_UID = 1;

    private const SHOW_PAGE_UID = 4;

    private const STATISTICS_PAGE_UID = 5;

    private const OPERATIONS_OF_2023 = '<th class="text-left">2023</th><td class="text-left">3</td>';

    protected array $testExtensionsToLoad = ['kanow/operations'];

    protected array $coreExtensionsToLoad = ['typo3/cms-fluid-styled-content'];

    protected array $pathsToLinkInTestInstance = [
        'typo3conf/ext/operations/Tests/Functional/Controller/Fixtures/Sites/' => 'typo3conf/sites',
    ];

    protected array $pathsToProvideInTestInstance = [
        'typo3conf/ext/operations/Resources/Public/Icons/tx_operations_operation.svg' => 'fileadmin/user_upload/operation.svg',
    ];

    protected array $configurationToUseInTestInstance = [
        'FE' => [
            'cacheHash' => [
                'enforceValidation' => false,
            ],
        ],
        'SYS' => [
            'features' => [
                'frontend.cache.autoTagging' => false,
            ],
            'caching' => [
                'cacheConfigurations' => [
                    'pages' => [
                        'backend' => Typo3DatabaseBackend::class,
                    ],
                ],
            ],
        ],
    ];

    protected function setUp(): void
    {
        parent::setUp();

        $this->importCSVDataSet(__DIR__ . '/Fixtures/Database/RootPage.csv');
    }

    /**
     * @param array<string, string|int> $queryParameters
     */
    private function renderPage(int $pageUid, array $queryParameters = []): string
    {
        $request = (new InternalRequest())->withPageId($pageUid)->withQueryParameters($queryParameters);
        $response = $this->executeFrontendSubRequest($request);

        self::assertSame(200, $response->getStatusCode());

        return (string)$response->getBody();
    }

    /**
     * @return list<string>
     */
    private function getPageCacheTags(): array
    {
        $rows = $this->get(ConnectionPool::class)->getConnectionForTable('cache_pages_tags')
            ->select(['tag'], 'cache_pages_tags')
            ->fetchFirstColumn();
        return array_values(array_unique(array_map(
            static fn(mixed $tag): string => is_scalar($tag) ? (string)$tag : '',
            $rows
        )));
    }

    private function hideRecord(string $table, int $uid): void
    {
        $this->importCSVDataSet(__DIR__ . '/Fixtures/Database/BackendUser.csv');
        $backendUser = $this->setUpBackendUser(1);
        $GLOBALS['LANG'] = $this->get(LanguageServiceFactory::class)->createFromUserPreferences($backendUser);

        $dataHandler = $this->get(DataHandler::class);
        $dataHandler->start([$table => [$uid => ['hidden' => 1]]], []);
        $dataHandler->process_datamap();
        self::assertSame([], $dataHandler->errorLog);
    }

    #[Test]
    public function operationListTagsThePageCacheWithTheOperationTable(): void
    {
        $this->importCSVDataSet(self::OPERATION_FIXTURES_PATH . 'Operations.csv');
        $this->importCSVDataSet(self::OPERATION_FIXTURES_PATH . 'ListContentElement.csv');

        $this->renderPage(self::LIST_PAGE_UID);

        self::assertContains('tx_operations_domain_model_operation', $this->getPageCacheTags());
    }

    #[Test]
    public function operationShowTagsThePageCacheWithTheShownOperation(): void
    {
        $this->importCSVDataSet(self::OPERATION_FIXTURES_PATH . 'ShowWithOperation.csv');

        $this->renderPage(self::SHOW_PAGE_UID, ['tx_operations_pi1[operation]' => 1]);

        self::assertContains('tx_operations_domain_model_operation_1', $this->getPageCacheTags());
    }

    #[Test]
    public function hiddenOperationDisappearsFromCachedListAndShowPages(): void
    {
        $this->importCSVDataSet(self::OPERATION_FIXTURES_PATH . 'Operations.csv');
        $this->importCSVDataSet(self::OPERATION_FIXTURES_PATH . 'ListContentElement.csv');
        $this->importCSVDataSet(self::OPERATION_FIXTURES_PATH . 'ShowPage.csv');

        self::assertStringContainsString('Kitchen fire', $this->renderPage(self::LIST_PAGE_UID));
        self::assertStringContainsString('Kitchen fire', $this->renderPage(self::SHOW_PAGE_UID, ['tx_operations_pi1[operation]' => 1]));

        $this->hideRecord('tx_operations_domain_model_operation', 1);

        self::assertStringNotContainsString('Kitchen fire', $this->renderPage(self::LIST_PAGE_UID));
        self::assertSame([], array_filter(
            $this->getPageCacheTags(),
            static fn(string $tag): bool => $tag === 'tx_operations_domain_model_operation_1'
        ));
    }

    #[Test]
    public function statisticsAreCachedAndTaggedWithTheOperationAndTypeTables(): void
    {
        $this->importCSVDataSet(self::OPERATION_FIXTURES_PATH . 'StatisticsOperations.csv');
        $this->importCSVDataSet(self::OPERATION_FIXTURES_PATH . 'StatisticsContentElement.csv');

        $this->renderPage(self::STATISTICS_PAGE_UID);

        $tags = $this->getPageCacheTags();
        self::assertContains('tx_operations_domain_model_operation', $tags);
        self::assertContains('tx_operations_domain_model_type', $tags);

        // A change without the DataHandler does not flush the cache
        $this->get(ConnectionPool::class)->getConnectionForTable('tx_operations_domain_model_operation')
            ->update('tx_operations_domain_model_operation', ['hidden' => 1], ['uid' => 1]);
        self::assertStringContainsString(self::OPERATIONS_OF_2023, $this->renderPage(self::STATISTICS_PAGE_UID));
    }

    #[Test]
    public function hiddenOperationDisappearsFromCachedStatistics(): void
    {
        $this->importCSVDataSet(self::OPERATION_FIXTURES_PATH . 'StatisticsOperations.csv');
        $this->importCSVDataSet(self::OPERATION_FIXTURES_PATH . 'StatisticsContentElement.csv');

        self::assertStringContainsString(self::OPERATIONS_OF_2023, $this->renderPage(self::STATISTICS_PAGE_UID));

        $this->hideRecord('tx_operations_domain_model_operation', 1);

        self::assertStringNotContainsString(self::OPERATIONS_OF_2023, $this->renderPage(self::STATISTICS_PAGE_UID));
    }

    #[Test]
    public function filteredStatisticsAreCachedSeparately(): void
    {
        $this->importCSVDataSet(self::OPERATION_FIXTURES_PATH . 'StatisticsOperations.csv');
        $this->importCSVDataSet(self::OPERATION_FIXTURES_PATH . 'StatisticsContentElement.csv');
        $queryParameters = ['tx_operations_pi1[demand][begin]' => 2022];
        $queryParameters['cHash'] = $this->get(CacheHashCalculator::class)->generateForParameters(
            http_build_query(['id' => self::STATISTICS_PAGE_UID] + $queryParameters)
        );

        self::assertStringNotContainsString(self::OPERATIONS_OF_2023, $this->renderPage(self::STATISTICS_PAGE_UID, $queryParameters));
        self::assertStringContainsString(self::OPERATIONS_OF_2023, $this->renderPage(self::STATISTICS_PAGE_UID));

        $cachedPages = $this->get(ConnectionPool::class)->getConnectionForTable('cache_pages')->count('*', 'cache_pages', []);
        self::assertSame(2, $cachedPages);
    }

    #[Test]
    public function vehicleListAndShowTagThePageCacheWithTheirRecords(): void
    {
        $this->importCSVDataSet(__DIR__ . '/Fixtures/Database/VehicleController/Vehicles.csv');

        $this->renderPage(self::LIST_PAGE_UID);
        $this->renderPage(self::SHOW_PAGE_UID, ['tx_operations_pi1[vehicle]' => 1]);

        $tags = $this->getPageCacheTags();
        self::assertContains('tx_operations_domain_model_vehicle', $tags);
        self::assertContains('tx_operations_domain_model_vehicle_1', $tags);
    }

    #[Test]
    public function resourceListAndShowTagThePageCacheWithTheirRecords(): void
    {
        $this->importCSVDataSet(__DIR__ . '/Fixtures/Database/ResourceController/Resources.csv');

        $this->renderPage(self::LIST_PAGE_UID);
        $this->renderPage(self::SHOW_PAGE_UID, ['tx_operations_pi1[resource]' => 1]);

        $tags = $this->getPageCacheTags();
        self::assertContains('tx_operations_domain_model_resource', $tags);
        self::assertContains('tx_operations_domain_model_resource_1', $tags);
    }
}
