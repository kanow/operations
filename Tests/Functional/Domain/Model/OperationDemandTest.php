<?php

declare(strict_types=1);

namespace Kanow\Operations\Tests\Functional\Domain\Model;

use Kanow\Operations\Domain\Model\OperationDemand;
use PHPUnit\Framework\Attributes\Test;
use TYPO3\CMS\Extbase\Property\PropertyMapper;
use TYPO3\CMS\Extbase\Property\PropertyMappingConfiguration;
use TYPO3\CMS\Extbase\Property\TypeConverter\PersistentObjectConverter;
use TYPO3\TestingFramework\Core\Functional\FunctionalTestCase;

final class OperationDemandTest extends FunctionalTestCase
{
    protected array $testExtensionsToLoad = [
        'typo3conf/ext/operations',
    ];

    #[Test]
    public function emptyRequestValuesAreMappedToNoFilter(): void
    {
        $demand = $this->mapRequestValues([
            'begin' => '',
            'type' => '',
            'category' => '',
            'onlyEld' => '',
            'searchstring' => '',
        ]);

        self::assertSame(0, $demand->getBegin());
        self::assertNull($demand->getType());
        self::assertNull($demand->getCategory());
        self::assertSame(0, $demand->getOnlyEld());
        self::assertSame('', $demand->getSearchstring());
    }

    #[Test]
    public function filledRequestValuesAreMappedToTheFilter(): void
    {
        $demand = $this->mapRequestValues(['begin' => '2022', 'type' => '2', 'category' => '']);

        self::assertSame(2022, $demand->getBegin());
        self::assertSame(2, $demand->getType());
        self::assertNull($demand->getCategory());
    }

    /**
     * Maps the values like OperationController::initializeAction() configures it for the argument "demand"
     *
     * @param array<string, string> $values
     */
    private function mapRequestValues(array $values): OperationDemand
    {
        $configuration = new PropertyMappingConfiguration();
        $configuration->allowAllProperties();
        $configuration->setTypeConverterOption(
            PersistentObjectConverter::class,
            (string)PersistentObjectConverter::CONFIGURATION_CREATION_ALLOWED,
            true
        );
        $demand = $this->get(PropertyMapper::class)->convert($values, OperationDemand::class, $configuration);
        self::assertInstanceOf(OperationDemand::class, $demand);

        return $demand;
    }
}
