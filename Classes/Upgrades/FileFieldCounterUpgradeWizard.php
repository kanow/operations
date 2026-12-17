<?php

declare(strict_types=1);

namespace Kanow\Operations\Upgrades;

use TYPO3\CMS\Core\Attribute\UpgradeWizard;
use TYPO3\CMS\Core\Database\Connection;
use TYPO3\CMS\Core\Database\ConnectionPool;
use TYPO3\CMS\Core\Upgrades\UpgradeWizardInterface;

/***************************************************************
 *  Copyright notice
 *
 *  (c) 2026 Karsten Nowak <captnnowi@gmx.de>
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
 * Prepares the file fields for the change of their database column from varchar(255) to int unsigned.
 *
 * Up to version 8, the columns "media" (operation, vehicle, resource) and "image" (type) were varchar
 * fields with the default value ''. Since TYPO3 14, the columns are created from the TCA type "file" as
 * integer columns, which hold the number of file references. On MySQL/MariaDB in strict mode, the change
 * of the column fails if it contains an empty string or another value that is not a number.
 *
 * This wizard must run before the database schema is updated, so it does not require an updated schema.
 * It only changes columns that are not of an integer type yet, and sets every value that is not a number
 * to the number of file references of the record.
 *
 * PostgreSQL cannot change a varchar column to integer without an explicit cast, which the database
 * analyzer does not add. On PostgreSQL, the wizard therefore also changes the column type itself.
 */
#[UpgradeWizard('operations_fileFieldCounter')]
final readonly class FileFieldCounterUpgradeWizard implements UpgradeWizardInterface
{
    public function __construct(
        private ConnectionPool $connectionPool,
        private FileFieldColumns $fileFieldColumns
    ) {}

    public function getTitle(): string
    {
        return 'Operations: Prepare the file fields for the database update';
    }

    public function getDescription(): string
    {
        return 'The database columns "media" of operations, vehicles and resources and "image" of types are changed'
            . ' from text to integer. This fails on MySQL/MariaDB in strict mode if a column contains an empty string.'
            . ' This wizard sets these values to the number of file references. On PostgreSQL, which cannot change'
            . ' these columns automatically, it also changes the column type. Run it before the database update,'
            . ' and run the database update again afterwards if it failed before.';
    }

    public function updateNecessary(): bool
    {
        return $this->findFieldsToUpdate() !== [];
    }

    public function executeUpdate(): bool
    {
        foreach ($this->findFieldsToUpdate() as $table => $field) {
            $this->updateField($table, $field);
        }
        return true;
    }

    /**
     * No prerequisites: the wizard must work with the old database schema.
     *
     * @return string[]
     */
    public function getPrerequisites(): array
    {
        return [];
    }

    /**
     * @return array<non-empty-string, non-empty-string> table => field
     */
    private function findFieldsToUpdate(): array
    {
        return array_filter(
            FileFieldColumns::FILE_FIELDS,
            fn(string $field, string $table): bool => $this->fieldNeedsUpdate($table, $field),
            ARRAY_FILTER_USE_BOTH
        );
    }

    /**
     * @param non-empty-string $table
     */
    private function fieldNeedsUpdate(string $table, string $field): bool
    {
        if (!$this->fileFieldColumns->isTextColumn($table, $field)) {
            return false;
        }
        return $this->fileFieldColumns->isPostgreSql($table) || $this->findRecordsWithInvalidCounter($table, $field) !== [];
    }

    /**
     * @param non-empty-string $table
     */
    private function updateField(string $table, string $field): void
    {
        $connection = $this->connectionPool->getConnectionForTable($table);
        foreach ($this->findRecordsWithInvalidCounter($table, $field) as $uid) {
            $connection->update(
                $table,
                [$field => (string)$this->countFileReferences($table, $field, $uid)],
                ['uid' => $uid],
                [$field => Connection::PARAM_STR]
            );
        }
        if ($this->fileFieldColumns->isPostgreSql($table)) {
            $this->fileFieldColumns->changeColumnToIntegerOnPostgreSql($table, $field);
        }
    }

    /**
     * Finds the records whose file field does not contain a number, also deleted and hidden ones.
     *
     * @return list<int> uids of the records
     */
    private function findRecordsWithInvalidCounter(string $table, string $field): array
    {
        $queryBuilder = $this->connectionPool->getQueryBuilderForTable($table);
        $queryBuilder->getRestrictions()->removeAll();
        $rows = $queryBuilder
            ->select('uid', $field)
            ->from($table)
            ->executeQuery()
            ->fetchAllAssociative();

        $invalidRows = array_filter($rows, fn(array $row): bool => !$this->isCounter($row[$field] ?? null));
        return array_map(static fn(mixed $uid): int => is_numeric($uid) ? (int)$uid : 0, array_column($invalidRows, 'uid'));
    }

    private function isCounter(mixed $value): bool
    {
        return is_string($value) ? ctype_digit($value) : is_int($value);
    }

    private function countFileReferences(string $table, string $field, int $uid): int
    {
        $queryBuilder = $this->connectionPool->getQueryBuilderForTable('sys_file_reference');
        $queryBuilder->getRestrictions()->removeAll();
        $count = $queryBuilder
            ->count('uid')
            ->from('sys_file_reference')
            ->where(
                $queryBuilder->expr()->eq('tablenames', $queryBuilder->createNamedParameter($table)),
                $queryBuilder->expr()->eq('fieldname', $queryBuilder->createNamedParameter($field)),
                $queryBuilder->expr()->eq('uid_foreign', $queryBuilder->createNamedParameter($uid, Connection::PARAM_INT)),
                $queryBuilder->expr()->eq('deleted', $queryBuilder->createNamedParameter(0, Connection::PARAM_INT))
            )
            ->executeQuery()
            ->fetchOne();
        return is_numeric($count) ? (int)$count : 0;
    }
}
