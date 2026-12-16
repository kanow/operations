<?php

declare(strict_types=1);

namespace Kanow\Operations\Tests\Functional\Controller;

use Kanow\Operations\Controller\OperationController;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\Test;
use TYPO3\CMS\Core\Cache\CacheManager;
use TYPO3\TestingFramework\Core\Functional\Framework\Frontend\InternalRequest;
use TYPO3\TestingFramework\Core\Functional\FunctionalTestCase;

/**
 * The rate limit of the search action can be changed with the documented identifier.
 */
#[CoversClass(OperationController::class)]
final class SearchRateLimitConfigurationTest extends FunctionalTestCase
{
    protected array $testExtensionsToLoad = ['kanow/operations'];

    protected array $coreExtensionsToLoad = ['typo3/cms-fluid-styled-content'];

    protected array $pathsToLinkInTestInstance = [
        'typo3conf/ext/operations/Tests/Functional/Controller/Fixtures/Sites/' => 'typo3conf/sites',
    ];

    protected array $configurationToUseInTestInstance = [
        'FE' => [
            'cacheHash' => [
                'enforceValidation' => false,
            ],
        ],
        'SYS' => [
            'rateLimiter' => [
                'extbase-kanow-operations-controller-operationcontroller-searchaction' => [
                    'limit' => 2,
                ],
            ],
        ],
    ];

    #[Test]
    public function limitOfTheSearchActionCanBeConfigured(): void
    {
        $this->get(CacheManager::class)->getCache('ratelimiter')->flush();
        $this->importCSVDataSet(__DIR__ . '/Fixtures/Database/RootPage.csv');
        $this->importCSVDataSet(__DIR__ . '/Fixtures/Database/OperationController/ListContentElement.csv');

        self::assertSame(200, $this->getStatusCodeOfSearch());
        self::assertSame(200, $this->getStatusCodeOfSearch());
        self::assertSame(429, $this->getStatusCodeOfSearch());
    }

    private function getStatusCodeOfSearch(): int
    {
        $request = (new InternalRequest())->withPageId(1)->withQueryParameters([
            'tx_operations_pi1[controller]' => 'Operation',
            'tx_operations_pi1[action]' => 'search',
        ]);
        return $this->executeFrontendSubRequest($request)->getStatusCode();
    }
}
