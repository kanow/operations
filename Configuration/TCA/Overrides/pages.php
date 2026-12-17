<?php

declare(strict_types=1);

use TYPO3\CMS\Core\Schema\Struct\SelectItem;
use TYPO3\CMS\Core\Utility\ExtensionManagementUtility;

defined('TYPO3') || die();

// Folder for the data of operations: field "Contains Plugin" in the page properties of a folder
ExtensionManagementUtility::addTcaSelectItem('pages', 'module', new SelectItem(
    'select',
    'operations.backend:pages.module.operations',
    'operations',
    'apps-pagetree-folder-contains-operations'
));

// Page tree icon of such a folder: the IconFactory looks up "contains-<module>" in typeicon_classes.
// addTcaSelectItem() sets no type icon and addRecordType() only for the type field (doktype).
// The copy $tca and the is_array() checks are only needed for PHPStan (level 9): $GLOBALS['TCA'] is mixed,
// and ignore annotations in the code are not allowed in this project (ergebnis.noPhpstanIgnore).
// @todo Decide whether to replace this with the direct assignment
//       $GLOBALS['TCA']['pages']['ctrl']['typeicon_classes']['contains-operations'] = '...';
//       and an ignoreErrors entry for offsetAccess.nonOffsetAccessible in Configuration/TCA/Overrides
//       in Build/phpstan/phpstan.neon.
$tca = $GLOBALS['TCA'] ?? null;
if (is_array($tca) && is_array($tca['pages'] ?? null) && is_array($tca['pages']['ctrl'] ?? null)
    && is_array($tca['pages']['ctrl']['typeicon_classes'] ?? null)
) {
    $tca['pages']['ctrl']['typeicon_classes']['contains-operations'] = 'apps-pagetree-folder-contains-operations';
    $GLOBALS['TCA'] = $tca;
}
