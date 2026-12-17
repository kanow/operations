.. ==================================================
.. FOR YOUR INFORMATION
.. --------------------------------------------------
.. -*- coding: utf-8 -*- with BOM.

.. include:: ../../Includes.txt

.. _site-set:
.. _typoscript-configuration:

=====================
Site set and settings
=====================

`operations` comes with the :ref:`site set <t3coreapi:site-sets>`
**Operations** (`kanow/operations`). It contains the TypoScript of the
extension and the settings, which you can change for each site.

Add the site set to your site
=============================

Add the site set as a dependency of your site. You can do this in the module
:guilabel:`Sites > Setup` when you edit the site, field "Sets for this Site",
or directly in the file :file:`config/sites/<identifier>/config.yaml`:

.. code-block:: yaml

   dependencies:
     - kanow/operations

If you use a site package with its own site set, you can also add
`kanow/operations` to the dependencies of that site set.

.. _site-set-camino:

Styles for the theme Camino
---------------------------

If your site uses Camino, the default theme of TYPO3 14
(`typo3/theme-camino`), use the site set **Operations: styles for theme
Camino** (`kanow/operations-camino`) instead. It includes `kanow/operations`
and adds a stylesheet for the default templates, which uses the colours,
fonts and spacing of Camino. The colour schemes of Camino apply to
`operations` as well.

.. code-block:: yaml

   dependencies:
     - typo3/theme-camino
     - kanow/operations-camino

The site set only sets `operations.css`. If you set your own stylesheet there,
the Camino styles are not included.

Necessary settings
==================

You can change the settings in the module :guilabel:`Sites > Settings`. The
settings of `operations` are in the category "Operations". They are stored in
the file :file:`config/sites/<identifier>/settings.yaml`.

To get `operations` working you need at least these settings:

.. code-block:: yaml

   operations:
     persistence:
       # Uid of the sysfolder with the data of operations
       storagePid: 45
     # Uids of the pages with the single views
     operationSinglePid: 12
     vehicleSinglePid: 13
     resourceSinglePid: 14

.. tip::

   You can find the uid (and other useful informations) of a page / sysfolder
   when you hover with your mouse over the icon before the text in the page
   tree.

All settings
============

.. list-table::
   :header-rows: 1
   :widths: 45 55

   *  -  Setting
      -  Description
   *  -  `operations.persistence.storagePid`
      -  Sysfolder with the data of operations (default storage page)
   *  -  `operations.persistence.recursive`
      -  Recursion level for the storage page (default: `1`)
   *  -  `operations.operationSinglePid`
      -  Page with the single view of operations
   *  -  `operations.vehicleSinglePid`
      -  Page with the single view of vehicles
   *  -  `operations.resourceSinglePid`
      -  Page with the single view of resources
   *  -  `operations.rootCategory`
      -  Uid of the root category of operations, see
         :ref:`Categories <configuration-categories>`
   *  -  `operations.view.templateRootPath`
      -  Path to your own templates, see :ref:`Templates <fluid-template-files>`
   *  -  `operations.view.partialRootPath`
      -  Path to your own partials
   *  -  `operations.view.layoutRootPath`
      -  Path to your own layouts
   *  -  `operations.css`
      -  CSS file of the extension, empty for no CSS
   *  -  `operations.itemsPerPage`
      -  Operations per page in the list view (default: `10`)
   *  -  `operations.limit`
      -  Maximum number of operations in the list view (default: `200`)
   *  -  `operations.lastYears`
      -  Number of years in the year filter and in the statistics (default: `5`)
   *  -  `operations.hideFilter`
      -  Hide the filter form in the list view
   *  -  `operations.hidePagination`
      -  Hide the pagination in the list view
   *  -  `operations.paginate.insertAbove`
      -  Show the pagination above the list
   *  -  `operations.paginate.insertBelow`
      -  Show the pagination below the list
   *  -  `operations.paginate.maximumLinks`
      -  Maximum number of page links in the pagination (default: `6`)
   *  -  `operations.showMediaInList`
      -  Show the first image of an operation in the list view
   *  -  `operations.increaseImage`
      -  Link images in the single view to the large image, e.g. for a lightbox
   *  -  `operations.listMediaWidth`
      -  Image width in the list view of operations (add `c` for cropping)
   *  -  `operations.listMediaHeight`
      -  Image height in the list view of operations (add `c` for cropping)
   *  -  `operations.singleMediaWidth`
      -  Image width in the single views of operations, vehicles and resources
         (add `c` for cropping)
   *  -  `operations.singleMediaHeight`
      -  Image height in the single views of operations, vehicles and resources
         (add `c` for cropping)
   *  -  `operations.list.vehicles.media.width`
      -  Image width in the list view of vehicles
   *  -  `operations.list.vehicles.media.height`
      -  Image height in the list view of vehicles
   *  -  `operations.list.vehicles.defaultImage.path`
      -  Path to the image for vehicles without an image in the list view
   *  -  `operations.list.resources.media.width`
      -  Image width in the list view of resources
   *  -  `operations.list.resources.media.height`
      -  Image height in the list view of resources
   *  -  `operations.list.resources.defaultImage.path`
      -  Path to the image for resources without an image in the list view

All settings with their types and default values are defined in the file
``Configuration/Sets/Operations/settings.definitions.yaml`` of the extension.

The settings in the content elements of the plugins override these settings,
see :ref:`Plugins / Content Elements <plugins>`.

TypoScript constants from older versions
========================================

Up to version 8, the settings were TypoScript constants like
:typoscript:`plugin.tx_operations.persistence.storagePid`. These constants still
work and have priority over the site settings. If you migrate to the site
settings, remove the old constants from your TypoScript, otherwise the site
settings have no effect.

Without site set
================

If your site does not use site sets, you can still include the static
TypoScript **Operations (operations)** in your TypoScript record
(module :guilabel:`Sites > TypoScript`, "Edit TypoScript Record", tab
"Advanced Options", field "Include TypoScript sets"). In this case the
settings above are not available. Set the TypoScript constants instead:

.. code-block:: typoscript

   plugin.tx_operations {
      persistence.storagePid = 45
      settings {
         operationSinglePid = 12
         vehicleSinglePid = 13
         resourceSinglePid = 14
      }
   }

Use either the site set or the static TypoScript, not both.

All TypoScript settings of `operations` are in the file
``Configuration/TypoScript/setup.typoscript``.
