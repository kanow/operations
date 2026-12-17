<?php

declare(strict_types=1);

namespace Kanow\Operations\Tests\Functional\Upgrades;

use Doctrine\DBAL\Schema\ColumnEditor;
use Doctrine\DBAL\Types\Types;
use Kanow\Operations\Upgrades\FileFieldColumns;
use Kanow\Operations\Upgrades\FileFieldCounterUpgradeWizard;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\Test;
use TYPO3\CMS\Core\Database\ConnectionPool;
use TYPO3\CMS\Core\Database\Schema\SchemaMigrator;
use TYPO3\CMS\Core\Database\Schema\SqlReader;
use TYPO3\CMS\Core\Upgrades\UpgradeWizardRegistry;
use TYPO3\CMS\Core\Utility\GeneralUtility;
use TYPO3\TestingFramework\Core\Functional\FunctionalTestCase;

#[CoversClass(FileFieldCounterUpgradeWizard::class)]
#[CoversClass(FileFieldColumns::class)]
final class FileFieldCounterUpgradeWizardTest extends FunctionalTestCase
{
    private const FIXTURES_PATH = __DIR__ . '/Fixtures/';

    protected array $testExtensionsToLoad = ['kanow/operations'];

    private FileFieldColumns $fileFieldColumns;

    private FileFieldCounterUpgradeWizard $subject;

    protected function setUp(): void
    {
        parent::setUp();

        $connectionPool = GeneralUtility::makeInstance(ConnectionPool::class);
        $this->fileFieldColumns = new FileFieldColumns($connectionPool);
        $this->subject = new FileFieldCounterUpgradeWizard($connectionPool, $this->fileFieldColumns);
    }

    /**
     * Restores the column type of the file fields before TYPO3 14: varchar(255) with the default ''.
     */
    private function useOldColumnType(): void
    {
        $this->changeFileFieldColumns(static function (ColumnEditor $editor): void {
            $editor->setTypeName(Types::STRING)->setLength(255)->setUnsigned(false)->setDefaultValue('');
        });
    }

    private function useCurrentColumnType(): void
    {
        $this->changeFileFieldColumns(static function (ColumnEditor $editor): void {
            $editor->setTypeName(Types::INTEGER)->setLength(null)->setUnsigned(true)->setDefaultValue(0);
        });
    }

    private function changeFileFieldColumns(callable $modification): void
    {
        foreach (FileFieldColumns::FILE_FIELDS as $table => $field) {
            $schemaManager = $this->getConnectionPool()->getConnectionForTable($table)->createSchemaManager();
            $oldTable = $schemaManager->introspectTableByUnquotedName($table);
            $newTable = $oldTable->edit()->modifyColumnByUnquotedName($field, $modification)->create();
            $schemaManager->alterTable($schemaManager->createComparator()->compareTables($oldTable, $newTable));
        }
    }

    /**
     * Imports records with the values of the old varchar columns. The CSV import casts the values to the
     * column types of the TCA schema, so the empty strings and the old file name are set afterwards.
     */
    private function importOldFileFields(): void
    {
        $this->importCSVDataSet(self::FIXTURES_PATH . 'OldFileFields.csv');
        $this->setRawFieldValue('tx_operations_domain_model_operation', 1, '');
        $this->setRawFieldValue('tx_operations_domain_model_operation', 2, '');
        $this->setRawFieldValue('tx_operations_domain_model_operation', 4, 'fire.jpg');
        $this->setRawFieldValue('tx_operations_domain_model_vehicle', 1, '');
        $this->setRawFieldValue('tx_operations_domain_model_resource', 1, '');
        $this->setRawFieldValue('tx_operations_domain_model_type', 1, '');
    }

    /**
     * @param non-empty-string $table
     */
    private function setRawFieldValue(string $table, int $uid, string $value): void
    {
        $connection = $this->getConnectionPool()->getConnectionForTable($table);
        $connection->executeStatement(
            'UPDATE ' . $connection->quoteIdentifier($table)
            . ' SET ' . $connection->quoteIdentifier(FileFieldColumns::FILE_FIELDS[$table]) . ' = ?'
            . ' WHERE ' . $connection->quoteIdentifier('uid') . ' = ?',
            [$value, $uid]
        );
        self::assertSame($value, $this->getFieldValue($table, $uid));
    }

    /**
     * @param non-empty-string $table
     */
    private function getFieldValue(string $table, int $uid): string
    {
        $value = $this->getConnectionPool()
            ->getConnectionForTable($table)
            ->select([FileFieldColumns::FILE_FIELDS[$table]], $table, ['uid' => $uid])
            ->fetchOne();
        self::assertIsScalar($value);

        return (string)$value;
    }

    /**
     * Runs the change statements of the TYPO3 database analyzer for the tables of the file fields, like the
     * "Database Analyzer" of the install tool or the command "extension:setup".
     */
    private function runDatabaseCompareForFileFields(): void
    {
        $selectedStatements = array_fill_keys(array_keys($this->findChangeStatementsForFileFields()), true);
        $errors = $this->get(SchemaMigrator::class)->migrate($this->getTableDefinitions(), $selectedStatements);

        self::assertSame([], array_filter($errors, static fn(string $error): bool => $error !== ''), 'The database compare failed.');
    }

    /**
     * SQLite rebuilds a table with several statements, which do not all contain the field name,
     * so all change statements of the tables are used.
     *
     * @return array<string, string> SQL statements by their hash
     */
    private function findChangeStatementsForFileFields(): array
    {
        $changeStatements = [];
        foreach ($this->get(SchemaMigrator::class)->getUpdateSuggestions($this->getTableDefinitions()) as $suggestions) {
            $changeStatements += $suggestions['change'] ?? [];
        }
        $tablePattern = '/' . implode('|', array_keys(FileFieldColumns::FILE_FIELDS)) . '/';

        return array_filter($changeStatements, static fn(string $statement): bool => preg_match($tablePattern, $statement) === 1);
    }

    /**
     * @return array<int, string>
     */
    private function getTableDefinitions(): array
    {
        $sqlReader = $this->get(SqlReader::class);
        return $sqlReader->getCreateTableStatementArray($sqlReader->getTablesDefinitionString());
    }

    #[Test]
    public function wizardIsRegistered(): void
    {
        $wizard = $this->get(UpgradeWizardRegistry::class)->getUpgradeWizard('operations_fileFieldCounter');

        self::assertInstanceOf(FileFieldCounterUpgradeWizard::class, $wizard);
    }

    #[Test]
    public function wizardHasNoPrerequisitesSoItRunsBeforeTheDatabaseUpdate(): void
    {
        self::assertSame([], $this->subject->getPrerequisites());
    }

    #[Test]
    public function updateIsNotNecessaryForIntegerColumns(): void
    {
        $this->useCurrentColumnType();
        $this->importCSVDataSet(self::FIXTURES_PATH . 'CurrentFileFields.csv');

        self::assertFalse($this->subject->updateNecessary());
    }

    /**
     * On PostgreSQL, the wizard also changes the column type, so the update is necessary for every text column.
     */
    #[Test]
    public function updateIsOnlyNecessaryOnPostgreSqlForTextColumnsWithNumbers(): void
    {
        $this->useOldColumnType();
        $this->importCSVDataSet(self::FIXTURES_PATH . 'CurrentFileFields.csv');

        self::assertSame(
            $this->fileFieldColumns->isPostgreSql('tx_operations_domain_model_operation'),
            $this->subject->updateNecessary()
        );
    }

    #[Test]
    public function updateIsNecessaryForTextColumnsWithEmptyStrings(): void
    {
        $this->useOldColumnType();
        $this->importOldFileFields();

        self::assertTrue($this->subject->updateNecessary());
    }

    #[Test]
    public function executeUpdateSetsInvalidValuesToTheNumberOfFileReferences(): void
    {
        $this->useOldColumnType();
        $this->importOldFileFields();

        self::assertTrue($this->subject->executeUpdate());

        $operation = 'tx_operations_domain_model_operation';
        self::assertSame('0', $this->getFieldValue($operation, 1));
        // Deleted file references are not counted
        self::assertSame('2', $this->getFieldValue($operation, 2));
        // Valid counters are kept
        self::assertSame('1', $this->getFieldValue($operation, 3));
        self::assertSame('1', $this->getFieldValue($operation, 4));
        self::assertSame('1', $this->getFieldValue('tx_operations_domain_model_vehicle', 1));
        self::assertSame('0', $this->getFieldValue('tx_operations_domain_model_resource', 1));
        self::assertSame('1', $this->getFieldValue('tx_operations_domain_model_type', 1));
        self::assertSame('1', $this->getFieldValue('tx_operations_domain_model_type', 2));
        self::assertFalse($this->subject->updateNecessary());
    }

    #[Test]
    public function databaseCompareChangesTheColumnsToIntegerAfterTheUpdate(): void
    {
        $this->useOldColumnType();
        $this->importOldFileFields();

        $this->subject->executeUpdate();
        $this->runDatabaseCompareForFileFields();

        foreach (FileFieldColumns::FILE_FIELDS as $table => $field) {
            $column = $this->fileFieldColumns->getColumn($table, $field);
            self::assertNotNull($column);
            self::assertTrue($this->fileFieldColumns->isIntegerColumn($column), $table . '.' . $field . ' is not an integer column.');
        }
        self::assertSame('2', $this->getFieldValue('tx_operations_domain_model_operation', 2));
        self::assertSame('1', $this->getFieldValue('tx_operations_domain_model_operation', 4));
        self::assertFalse($this->subject->updateNecessary());
    }

    #[Test]
    public function databaseCompareHasNoChangesForTheFileFieldsAfterTheUpdate(): void
    {
        $this->useOldColumnType();
        $this->importOldFileFields();

        $this->subject->executeUpdate();
        $this->runDatabaseCompareForFileFields();

        self::assertSame([], $this->findChangeStatementsForFileFields());
    }
}
