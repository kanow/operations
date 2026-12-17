.. ==================================================
.. FOR YOUR INFORMATION
.. --------------------------------------------------
.. -*- coding: utf-8 -*- with BOM.

.. include:: ../Includes.txt


.. _changelog:

=========
Changelog
=========

..  TODO: Replace the headline with the final version number before the release.

TYPO3 14 (upcoming release)
===========================

TYPO3 14 compatibility.

Site settings
^^^^^^^^^^^^^

The site set "Operations" (`kanow/operations`) now defines site settings, e.g.
`operations.persistence.storagePid` and `operations.operationSinglePid`. They
replace the TypoScript constants and can be changed in the module
:guilabel:`Sites > Settings`. The old constants still work and have priority
over the site settings. See :ref:`Site set and settings <site-set>`.

Styles for the theme Camino
^^^^^^^^^^^^^^^^^^^^^^^^^^^

The new site set "Operations: styles for theme Camino"
(`kanow/operations-camino`) adds a stylesheet for the default templates, which
fits the TYPO3 default theme Camino. See
:ref:`Styles for the theme Camino <site-set-camino>`.

Route enhancer in the site set
^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^

The site set "Operations" now contains the route enhancer for speaking URLs
of the list pagination and the single views. Remove an imported route
enhancer for `operations` with the key `OperationsPlugin` from your site
configuration, e.g. ``EXT:fire_department/Configuration/Yaml/Routes/Operations.yaml``,
otherwise its routes are added a second time. See
:ref:`Speaking URLs <speakingUrl>`.

Icon for the folder with the data of operations
^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^

The field "Contains Plugin" of a folder now offers "Operations data". The
page tree shows such a folder with a red folder icon. See
:ref:`Suggested page tree <pagetree>`.

Security
^^^^^^^^

The map popups no longer interpret the operation title, teaser and location
as HTML. Before, markup stored in these fields was executed in the browser of
every visitor who opened a popup (stored Cross-Site Scripting). The fix is
also available in the releases 8.2.1, 8.0.6 and 6.0.1. See the
`security advisories <https://github.com/kanow/operations/security/advisories>`__
for details.

Breaking Change
^^^^^^^^^^^^^^^

The extension no longer includes jQuery. The scripts of the map and the
statistics now use plain JavaScript. The TypoScript constant
`plugin.tx_operations.jquery` and the site setting `operations.jquery` were
removed. Before, they loaded jQuery 2.0.3 from the Google CDN by default, a
version with known vulnerabilities. If your own scripts or templates need
jQuery, include it yourself, e.g. in your site package.

Chart.js for the statistics was updated from 2.7.0 to 2.9.4 (CVE-2020-7746).
The file `Resources/Public/Js/Chart.bundle.js` was replaced by
`Resources/Public/Js/Chart.js`, which does not contain moment.js anymore.
The bar chart of the statistics does not need it, and the bundled moment.js
versions have known vulnerabilities. If you use your own `Statistics`
template, change the path of the chart library to `Js/Chart.js`. If your own
chart script uses a time axis, include moment.js yourself before Chart.js.

The statistics are now cached. They only accept a filter
(`tx_operations_pi1[demand]`) from the URL, with the fields `begin` (year),
`type` and `category`. Your own links with such a filter still work if they
contain a valid `cHash`, e.g. created by :html:`<f:link.action>`. Forms sent
with the method POST no longer filter the statistics. See
:ref:`Filter the statistics with links <statistics-filter>`. The cached pages
are flushed if an operation or an operation type is changed. Operations that
are hidden or shown by their start or end time still need a cache lifetime or a
`config.cache` configuration.

Changed behaviour
^^^^^^^^^^^^^^^^^

Unknown, hidden or deleted records in the detail views of operations,
vehicles and resources now lead to the 404 page of the site. Before, the
plugin showed an error message. This is done by the TypoScript setting
`plugin.tx_operations.mvc.showPageNotFoundIfTargetNotFoundException = 1`,
which you can set to `0` to restore the old behaviour.

The TypoScript setting `dontRespectStoragePage` did not work in previous
versions because of a wrong type comparison. Now it works as intended: with
`dontRespectStoragePage = 1` the operation list (including search and filter)
and the statistics ignore the storage page and use operations from **all**
pages.

If you set this option in your installation, check whether the output is
still as expected after the update.

.. code-block:: typoscript

   plugin.tx_operations {
      settings {
         dontRespectStoragePage = 1
      }
   }

The cached list action of the plugin "Operation list" no longer evaluates a
filter (`tx_operations_pi1[demand]`) or a page number from the request body.
Before, a filtered list could end up in the page cache and was then shown to
all visitors. Filtering is done by the search action only, which the filter
form already uses. Old links to the list action with a filter now show the
unfiltered list.

The list and detail plugins of operations, vehicles and resources add cache
tags for their records to the page cache. A changed, hidden or deleted record
now flushes the cached pages that show it, even if the core feature
`frontend.cache.autoTagging` is disabled (the default for installations that
were upgraded from versions before TYPO3 13.3). Records that are hidden or
shown by their start or end time still need a cache lifetime or a
`config.cache` configuration.

The detail views of operations, vehicles and resources only show records
from the configured storage page (record storage page of the plugin,
TypoScript constant or site setting `operations.persistence.storagePid`,
including `recursive`). Records from other pages, e.g. from the storage folder
of another site, now result in the 404 page. For operations, the setting
`dontRespectStoragePage = 1` disables this check. Without a configured storage
page, the detail views show records from all pages as before.

If the detail plugin uses a different storage page than the list plugin,
set the same storage page in both plugins.

The number of operations per page in the list view (field "Items per page"
of the plugin, site setting `operations.itemsPerPage`) had no effect since
version 8.0. The pagination always showed 10 operations, set by the
TypoScript setting `plugin.tx_operations.settings.paginate.itemsPerPage`.
Now the pagination uses the setting `itemsPerPage`, and the TypoScript setting
`paginate.itemsPerPage` was removed. If you changed it, use
`operations.itemsPerPage` instead.

The search in the list view only accepts the fields of the filter form (year,
type, category and search text). Before, a visitor could bypass the setting
`operations.limit` with a manipulated request. The search text is limited to
255 characters, and an invalid page number shows the first page instead of an
error.

The search in the list view is limited to 30 requests per minute and IP
address. If your website runs behind a reverse proxy, check its configuration
in TYPO3, otherwise all visitors share one limit. See
:ref:`Rate limit of the search <search-rate-limit>`.

Renamed language files
^^^^^^^^^^^^^^^^^^^^^^

The language files were renamed and all labels are referenced with the
translation domain syntax of TYPO3 14:

=====================  ================  =======================
Old file               New file          Translation domain
=====================  ================  =======================
`locallang.xlf`        `messages.xlf`    `operations.messages`
`locallang_db.xlf`     `db.xlf`          `operations.db`
`locallang_be.xlf`     `backend.xlf`     `operations.backend`
=====================  ================  =======================

The old files `locallang.xlf`, `locallang_db.xlf` and `locallang_be.xlf` are
still included in their old format. TYPO3 14 does not use them. They only keep
the translations for operations 8.x: the TYPO3 translation server ships one
language pack per extension for all versions, and TYPO3 13 and older cannot
read the new XLIFF 2.0 files. The old files will be removed once operations 8.x
is no longer supported.

Adjust your own references like
`LLL:EXT:operations/Resources/Private/Language/locallang.xlf:list.header`
to `operations.messages:list.header`. Entries in
`$GLOBALS['TYPO3_CONF_VARS']['LANG']['resourceOverrides']` need the new file
names. Labels overridden via TypoScript (`_LOCAL_LANG`) do not have to be
changed, except for the renamed and removed labels below.

Unused labels, for example `backToOperation`, `filter.labelYear` and several
`tx_operations_domain_model_*` labels in `messages.xlf`, were removed. If your
own templates use one of them, provide the label in your own language file.

The labels `tx_operations_domain_model_resources.description` and
`tx_operations_domain_model_resources.media` in `messages.xlf` were renamed to
`tx_operations_domain_model_resource.description` and
`tx_operations_domain_model_resource.media`. Adjust your own templates and
`_LOCAL_LANG` overrides if they use the old keys.

The labels `operationsFound` and `singleOperationFound` were replaced by the
single label `list.operationsFound`, which uses ICU MessageFormat for the
plural forms and already contains the number. Adjust your own
:file:`List/CountResult` partial and `_LOCAL_LANG` overrides:

.. code-block:: html

   <f:translate key="list.operationsFound" arguments="{count: count}" />

.. code-block:: typoscript

   plugin.tx_operations._LOCAL_LANG.de {
      list.operationsFound = {count, plural, one {# Einsatz gefunden} other {# Einsätze gefunden}}
   }

Database update
^^^^^^^^^^^^^^^

Most database columns are now created automatically from TCA. The database
analyzer changes the columns `media` (operation, vehicle, resource) and
`image` (type) from `varchar(255)` to `int unsigned`, as for every TCA field of
type `file`.

This change fails on MySQL/MariaDB in strict mode if one of these columns
contains an empty string ("Truncated incorrect INTEGER value"), and on
PostgreSQL in any case, because PostgreSQL cannot convert the column type
automatically. The command `extension:setup` does not report this error, so
the columns can stay unchanged unnoticed.

Run the upgrade wizard "Operations: Prepare the file fields for the database
update" **before** the database update. It sets the values of these columns
to the number of file references of the record. On PostgreSQL, it also
changes the column type. If the database update was already done and failed
for these columns, run the wizard and then the database update again.

On the command line, the update looks like this:

.. code-block:: bash

   composer update kanow/operations --with-all-dependencies
   vendor/bin/typo3 upgrade:run operations_fileFieldCounter
   vendor/bin/typo3 extension:setup
   vendor/bin/typo3 upgrade:run
   vendor/bin/typo3 cache:flush

In the backend, you find the upgrade wizard in the module
:guilabel:`System > Upgrade` in "Upgrade Wizard". Run it before "Analyze
Database Structure" in the module :guilabel:`System > Maintenance`.

8.2.3
=====

The number of operations per page in the list view (field "Items per page"
of the plugin, TypoScript constant
`plugin.tx_operations.settings.itemsPerPage`) had no effect since version
8.0. The pagination always showed 10 operations, set by the TypoScript
setting `plugin.tx_operations.settings.paginate.itemsPerPage`. Now the
pagination uses the setting `itemsPerPage`, and the TypoScript setting
`paginate.itemsPerPage` was removed. If you changed it, use the constant
`plugin.tx_operations.settings.itemsPerPage` or the field of the plugin
instead.

The search in the list view no longer fails with an error 500 if the year, type
or category is sent with an empty value. An empty value now means no filter,
like `0`.

The search only accepts the fields of the filter form (year, type, category and
search text). Before, a visitor could bypass the setting
`plugin.tx_operations.settings.limit` with a manipulated request. An invalid
page number shows the first page instead of an error.

The list, search and detail view no longer write PHP warnings to the log if the
site setting `operations.rootCategory` is missing or an operation has no type.

In TYPO3 13, at least version 13.4.2 is required now. In 13.4.0 and 13.4.1, the
pagination of the list view fails because of a bug in the core.

8.2.2
=====

Bugfix release with several security related fixes. All users should update.

In TYPO3 12, all plugins of versions 8.2.0 and 8.2.1 failed with a
`TypeError` in `BaseController::initializeView()`. They work again.

The cached list action of the plugin "Operation list" no longer evaluates a
filter (`tx_operations_pi1[demand]`) or a page number from the request body.
Before, a filtered list could end up in the page cache and was then shown to
all visitors. Filtering is done by the search action only, which the filter
form already uses. Old links to the list action with a filter now show the
unfiltered list.

The list and detail plugins of operations, vehicles and resources add cache
tags for their records to the page cache. A changed, hidden or deleted record
now flushes the cached pages that show it. In TYPO3 12 there is no automatic
tagging at all, in TYPO3 13 the core feature `frontend.cache.autoTagging` is
disabled in installations that were upgraded from versions before TYPO3 13.3.
Records that are hidden or shown by their start or end time still need a cache
lifetime or a `config.cache` configuration.

The detail views of operations, vehicles and resources only show records
from the configured storage page (record storage page of the plugin or
TypoScript constant `plugin.tx_operations.persistence.storagePid`, including
`recursive`). Records from other pages, e.g. from the storage folder of
another site, now result in the 404 page. For operations, the setting
`dontRespectStoragePage = 1` disables this check. Without a configured storage
page, the detail views show records from all pages as before.

If the detail plugin uses a different storage page than the list plugin,
set the same storage page in both plugins.

The default of the TypoScript constant `plugin.tx_operations.jquery` changed
from jQuery 2.0.3 to jQuery 3.7.1 (from the Google CDN), because the old
version has known vulnerabilities. The JavaScript of the extension works with
both versions. If you set your own jQuery version, nothing changes.

8.2.1
=====

Security release: the map popups no longer interpret the operation title,
teaser and location as HTML. Before, markup stored in these fields was
executed in the browser of every visitor who opened a popup (stored
Cross-Site Scripting). All users should update. See the
`security advisories <https://github.com/kanow/operations/security/advisories>`__
for details.

8.2.0
=====

Some small improvements on code quality checks and support now postgres and
sqlite db systems.

8.1.0
=====

TYPO3 13 compatibility

Update to 8.0.0
===============

This version brings TYPO3 12 compatibility and retains compatibility with
TYPO3 11. So `operations` currently runs with both LTS versions of TYPO3.

The hard dependency to Georg Ringer's `numbered_pagination` has been removed.
There was no 12 compatible version of it available. Maybe there won't be one,
because the TYPO3 core has now its own solution.
For TYPO3 11 installations this means that you have to take care of the
installation of the `numbered_pagination` by yourself.
Depending on the TYPO3 version, `operations` selects either the
`NumberedPagination` class (if exists) or the newer `SlidingWindowPagination` class.
If neither is available, then `SimplePagination` is used.
In TypoScript there is the possibility to override this and using another
pagination class.

.. code-block:: typoscript

   plugin.tx_operations {
      settings {
         paginate {
            class = Vendor/YourOwn/PaginationClass
         }
      }
   }


Breaking Change
^^^^^^^^^^^^^^^

Instead of the old "SwitchableControllerActions" in the plugins now real
content elements are used. There is an "Migrate old plugins"
:ref:`Upgrade Wizard <t3coreapi:postupgradetasks>` which must be
executed after installing the update. This converts old plugins into the
new content elements. Corresponding settings should be applied.

If the single view for the operations was not on an extra page, with the
extra action, manually adjustments may be necessary.

Update to 7.1.0
===============

*  Before this update you always had a limit for operations data. That is not useful in statistics view.
   Now there is no limit by default for statistics. You can deactivate this to get back the old behaviour
   with the TypoScript setting `noLimitForStatistics = 0`.

*  Now the extension "numbered_pagination" by georg ringer is used for the pagination. Check the TypoScript settings and
   Fluid Templates/Partials for changes. The extension will be installed automatically on composer based TYPO3
   installations. If you have a non composer installation you have to install the extension by yourself manually before
   updating operations.

*  The colors in operation type are now excluded on translations. You dont have to set a color for the translation.

Update to 7.0.0
===============

This version is only running on TYPO3 11. In that version I fixed some small bugs and switch to some new features
of TYPO3 11.

Changing of category relations
^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^

Database table for category relations was changed.
There is an :ref:`Upgrade Wizard <t3coreapi:postupgradetasks>` of operations to migrate old category relations
automatically to the new table.
In this version `sys_category_mm` table is used and the old relation table should be removed.

.. attention::

   Don't delete the table `tx_operations_operation_category_mm` before data was migrated to
   `sys_category_mm` table.


Breaking Change
^^^^^^^^^^^^^^^

Extension setting for ``rootCategory`` is moved to Site Configuration! Related setting in TypoScript and Page TS-Config
was completely removed.
To restrict the categories in plugin/operation/filter view many code was needed. With TYPO3 11 this is
not longer necessary because of the new TCA type "category" with "startingpoints" and using values from
:ref:`Site Configuration <t3coreapi:sitehandling-basics>` to define that startingpoints.
Therefore I switched to set this rootCategory in :ref:`Site Config <t3coreapi:sitehandling-basics>`.

Example code for your :ref:`Site Configuration <t3coreapi:sitehandling-basics>`:

.. code-block:: yaml

    settings:
     operations:
       rootCategory: 2

If you are using default templates, then you shouldn't have problems with the other changes. Please check your site
after updating the Extension.

Update to 6.x
===============

Bugfix and maintenance release.
Attention, Breaking Changes in this version! The new Pagination API of TYPO3 10 is used.
The old Fluid Pagination Widget was removed. TypoScript setting `maxNumberOfLinks`
not longer necessary and therefore removed.
If you use the original template files for List and Search Action from operations version 5.1.x, then nothing should
to do for you. If not, check if you changed one of the following files and have a look at the changes in original files:

* Resources/Private/Templates/Operation/List.html
* Resources/Private/Templates/Operation/Search.html
* Resources/Private/Partials/List/Pagination.html

If you configured the current page of pagination in the url (in the site configuration) you have to change the
configuration for the page argument. It's not longer that `@widget` stuff. Have a look at the
:ref:`Speaking url example page in manual <speakingUrl>`.


Slug behaviour was changed to `unique`. With an updated TYPO3 version it is now possible to use the sysfolder with
operations data outside of the page tree. You can use one folder for multiple Sites in the same TYPO3 Instance.
If you need uniqueInSite for your page, then you can switch that behaviour in the BE module "Settings" -> Extension Configuration.

Update to 5.1.0
===============

Fix exception in list view of operations. Stand out just in TYPO3 10.

Improve translation handling with excluding some fields they don't need to be translated. Catgeories, resources, vehicles, lat and long, assistance, type, onlEld are the same in all languages.

Of course data for categories, resources, vehicles, assistance and type can be translated. Then translated field values are shown. Probably this depends on your language settings for sys_language_mode and sys_language_overlay.


.. note::
   I've tested translations with the following settings in my site configuration.
    * default language: german (0), second language: english (1)
    * Connected mode for translations.

   .. code-block:: yaml

       fallbackType: strict
       fallbacks: '0,1'

   With those settings the translated relations (resources,vehicles,…) of the operation were shown in frontend if they are translated. Otherwise default language were used. In search form (type, categories), only translated values are shown. If those properties are not translated, then they won't be shown in the form.

Update to 5.0.0
===============

TYPO3 10 compatibility.

Update to 4.0.0
===============

Complete refactoring of the templates to prepare it for using with the TYPO3 Site Package for `fire department <https://extensions.typo3.org/extension/fire_department>`_. With this package all views becomes default styles. Check frontend views.

Update to 3.2.2
===============

Fix error if concatenation for JS and CSS files is activated in TYPO3.

Update to 3.2.0
===============

Categories
^^^^^^^^^^

Now you can use categories to organize your operations. With those feature you can create a structure with a main fire department and sub departments. Show only operations from the main department or a single sub department in frontend.

There is only a **flat** category handling. That means, if you select a category, no child categories are respected. Only the selected category.
Set a root category in PageTS-Config to restrict the displayed categories in operation plugin in backend.

.. code-block:: typoscript

    tx_operations {
        categoryRootId = 4
    }

Additional link field on vehicles and resources
^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^

You can define new link targets for every single vehicles or resources data. Maybe another page in your project or an external link. By default it will be respected in list view of vehicles and resources and in that short list in the operation single view.

Some little bugfixes, code improvements.

Update to 3.1.0
===============

Some little bugfixes. Add a new plugin to display statistics in frontend.

Update to 3.0.0 from a version below
====================================

Setting for storagePid (sysfolder)
^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^

Configuring the storagePid has changed. The old flexform setting `storageFolder` is not longer used. The TypoScript setting `persistence.storagePid` is the proper setting. In plugin element the core feature "Record storage Page [pages]" is used to override those setting in TypoScript. Now it's working correct with an general storagePid in TypoScript setup and overriding those value on a special page with the plugin setting. If you use the RecordStoragePage field in plugin element, the recursive setting from plugin is active. If not, then the recursive setting from TypoScript is active.

.. code-block:: typoscript

    plugin.tx_operations {
        persistence {
            storagePid = 99
            recursive = 2
        }
    }

It's recommend to set this in constant editor, not directly in TypoScript setup.


Settings for images
^^^^^^^^^^^^^^^^^^^

Many settings for images are changed into `media` settings. They are renamed as follows::

    settings.listImgWidth -> settings.listMediaWidth
    settings.showImgInList -> settings.showMediaInList

Have a look at the new TypoScript setup in `configuration/TypoScript/setup.txt`.

Database migration for images to media
^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^

Please backup your database before execute the following commands! There is no warranty for correct working!

.. code-block:: sql
    :linenos:

    UPDATE tx_operations_domain_model_operation LEFT JOIN sys_file_reference ON sys_file_reference.uid_foreign=tx_operations_domain_model_operation.uid AND sys_file_reference.tablenames='tx_operations_domain_model_operation' AND sys_file_reference.fieldname='image' SET tx_operations_domain_model_operation.media=tx_operations_domain_model_operation.image, tx_operations_domain_model_operation.image=0, sys_file_reference.fieldname='media' WHERE tx_operations_domain_model_operation.image > 0;

    UPDATE tx_operations_domain_model_vehicle LEFT JOIN sys_file_reference ON sys_file_reference.uid_foreign=tx_operations_domain_model_vehicle.uid AND sys_file_reference.tablenames='tx_operations_domain_model_vehicle' AND sys_file_reference.fieldname='image' SET tx_operations_domain_model_vehicle.media=tx_operations_domain_model_vehicle.image, tx_operations_domain_model_vehicle.image=0, sys_file_reference.fieldname='media' WHERE tx_operations_domain_model_vehicle.image > 0;

    UPDATE tx_operations_domain_model_resource LEFT JOIN sys_file_reference ON sys_file_reference.uid_foreign=tx_operations_domain_model_resource.uid AND sys_file_reference.tablenames='tx_operations_domain_model_resource' AND sys_file_reference.fieldname='image' SET tx_operations_domain_model_resource.media=tx_operations_domain_model_resource.image, tx_operations_domain_model_resource.image=0, sys_file_reference.fieldname='media' WHERE tx_operations_domain_model_resource.image > 0;


Detailed changelog with git log
===============================

Clone the github repository and use following command to get a detailed list of the commits. Replace the version number in the command (2.0.2) with the number of version you are using before updating.

`git log 2.0.2..HEAD --abbrev-commit --pretty='%ad %s (Commit %h by %an)' --date=short`

Replace the word *HEAD* with another version, if you want to see the commits between this two versions.

.. tip::

    I try to mark commits with breaking changes with [!!!]. That will help to inform you about problems after updating `operations`.
