<?php

declare(strict_types=1);

namespace Kanow\Operations\Tests\Functional\Controller;

use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Test;
use TYPO3\TestingFramework\Core\Functional\Framework\Frontend\InternalRequest;
use TYPO3\TestingFramework\Core\Functional\FunctionalTestCase;

/**
 * Renders the search action of the list plugin in the frontend.
 */
final class SearchActionTest extends FunctionalTestCase
{
    protected array $coreExtensionsToLoad = ['typo3/cms-fluid-styled-content'];

    protected array $testExtensionsToLoad = [
        'typo3conf/ext/operations',
    ];

    protected array $pathsToLinkInTestInstance = [
        'typo3conf/ext/operations/Tests/Functional/Controller/Fixtures/Sites' => 'typo3conf/sites',
    ];

    protected array $configurationToUseInTestInstance = [
        'FE' => [
            'cacheHash' => [
                'enforceValidation' => false,
            ],
        ],
    ];

    protected function setUp(): void
    {
        parent::setUp();
        $this->importCSVDataSet(__DIR__ . '/Fixtures/OperationList.csv');
        $this->setUpFrontendRootPage(1, [
            'constants' => [
                'EXT:fluid_styled_content/Configuration/TypoScript/constants.typoscript',
                'EXT:operations/Configuration/TypoScript/constants.typoscript',
            ],
            'setup' => [
                'EXT:fluid_styled_content/Configuration/TypoScript/setup.typoscript',
                'EXT:operations/Configuration/TypoScript/setup.typoscript',
                'EXT:operations/Tests/Functional/Controller/Fixtures/Page.typoscript',
            ],
        ]);
    }

    #[Test]
    public function searchActionFiltersBySearchstring(): void
    {
        $html = $this->renderSearch(['tx_operations_pi1[demand][searchstring]' => 'fire']);

        self::assertStringContainsString('Kitchen fire', $html);
        self::assertStringContainsString('Chimney fire', $html);
        self::assertStringNotContainsString('Car accident', $html);
    }

    #[Test]
    public function searchActionIgnoresTheLimitOfTheVisitor(): void
    {
        $html = $this->renderSearch(['tx_operations_pi1[demand][limit]' => 1]);

        self::assertMatchesRegularExpression('/\b3\s+operations found/', $html);
    }

    /**
     * @return array<string, array{int}>
     */
    public static function invalidPageNumbers(): array
    {
        return ['zero' => [0], 'negative' => [-1]];
    }

    #[Test]
    #[DataProvider('invalidPageNumbers')]
    public function searchActionWithInvalidPageNumberRendersFirstPage(int $currentPage): void
    {
        $html = $this->renderSearch(['tx_operations_pi1[currentPage]' => $currentPage]);

        self::assertStringContainsString('Kitchen fire', $html);
    }

    /**
     * @param array<string, string|int> $queryParameters
     */
    private function renderSearch(array $queryParameters): string
    {
        $request = (new InternalRequest())->withPageId(1)->withQueryParameters([
            'tx_operations_pi1[controller]' => 'Operation',
            'tx_operations_pi1[action]' => 'search',
            ...$queryParameters,
        ]);
        $response = $this->executeFrontendSubRequest($request);
        self::assertSame(200, $response->getStatusCode());

        return (string)$response->getBody();
    }
}
