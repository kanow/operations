<?php

declare(strict_types=1);

namespace Kanow\Operations\Upgrades;

use Doctrine\DBAL\Platforms\PostgreSQLPlatform;
use Doctrine\DBAL\Schema\Column;
use Doctrine\DBAL\Types\BigIntType;
use Doctrine\DBAL\Types\IntegerType;
use Doctrine\DBAL\Types\SmallIntType;
use TYPO3\CMS\Core\Database\ConnectionPool;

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
 * Reads and changes the database columns of the file fields for {@see FileFieldCounterUpgradeWizard}.
 *
 * The columns are read from the database directly and not from the cached schema information of TYPO3,
 * because the wizard runs while the database schema is being updated.
 *
 * @internal
 */
final readonly class FileFieldColumns
{
    /**
     * Table => file field
     *
     * @var array<non-empty-string, non-empty-string>
     */
    public const FILE_FIELDS = [
        'tx_operations_domain_model_operation' => 'media',
        'tx_operations_domain_model_vehicle' => 'media',
        'tx_operations_domain_model_resource' => 'media',
        'tx_operations_domain_model_type' => 'image',
    ];

    public function __construct(
        private ConnectionPool $connectionPool
    ) {}

    /**
     * @param non-empty-string $table
     */
    public function getColumn(string $table, string $field): ?Column
    {
        $schemaManager = $this->connectionPool->getConnectionForTable($table)->createSchemaManager();
        if (!$schemaManager->tablesExist([$table])) {
            return null;
        }
        foreach ($schemaManager->introspectTableColumnsByUnquotedName($table) as $column) {
            if (strtolower($column->getObjectName()->getIdentifier()->getValue()) === strtolower($field)) {
                return $column;
            }
        }
        return null;
    }

    /**
     * The column still has the type before TYPO3 14 (varchar). Missing tables and columns are not text columns.
     *
     * @param non-empty-string $table
     */
    public function isTextColumn(string $table, string $field): bool
    {
        $column = $this->getColumn($table, $field);
        return $column instanceof Column && !$this->isIntegerColumn($column);
    }

    public function isIntegerColumn(Column $column): bool
    {
        $type = $column->getType();
        return $type instanceof IntegerType || $type instanceof SmallIntType || $type instanceof BigIntType;
    }

    public function isPostgreSql(string $table): bool
    {
        return $this->connectionPool->getConnectionForTable($table)->getDatabasePlatform() instanceof PostgreSQLPlatform;
    }

    /**
     * Changes the column like the database analyzer would do, but with the cast that PostgreSQL needs.
     * All values must be numbers already. The old default '' cannot be cast, so it is replaced by 0.
     */
    public function changeColumnToIntegerOnPostgreSql(string $table, string $field): void
    {
        $connection = $this->connectionPool->getConnectionForTable($table);
        $quotedTable = $connection->quoteIdentifier($table);
        $quotedField = $connection->quoteIdentifier($field);
        $connection->executeStatement(
            'ALTER TABLE ' . $quotedTable
            . ' ALTER COLUMN ' . $quotedField . ' DROP DEFAULT,'
            . ' ALTER COLUMN ' . $quotedField . ' TYPE INTEGER USING ' . $quotedField . '::integer,'
            . ' ALTER COLUMN ' . $quotedField . ' SET DEFAULT 0,'
            . ' ALTER COLUMN ' . $quotedField . ' SET NOT NULL'
        );
    }
}
