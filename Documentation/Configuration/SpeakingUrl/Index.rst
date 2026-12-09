.. ==================================================
.. FOR YOUR INFORMATION
.. --------------------------------------------------
.. -*- coding: utf-8 -*- with BOM.

.. include:: ../../Includes.txt

.. _speakingUrl:

=============
Speaking URLs
=============

The site set **Operations** (`kanow/operations`) contains a
:ref:`route enhancer <t3coreapi:routing-advanced-routing-configuration>` for
speaking URLs. It is active in every site that uses the site set, see
:ref:`Site set and settings <site-set>`. You do not need to add anything to
your site configuration.

The route enhancer creates URLs like these:

.. code-block:: text

   /operations/page-2
   /operations/operation/kitchen-fire
   /vehicles/vehicle/turntable-ladder
   /resources/resource/fire-hose

The page number of the list uses `page` as prefix, in German sites (locale
`de_DE`) `seite`. The single views use the field "URL segment" of the records.

The route enhancer is defined in the file
``Configuration/Sets/Operations/route-enhancers.yaml`` of the extension.

More information about routing in TYPO3:
:ref:`Routing <t3coreapi:routing-introduction>`.

Change the route enhancer
=========================

Your site configuration overrides the route enhancer of the site set. Use the
same key `OperationsPlugin`, e.g. to limit the route enhancer to the pages
with the plugins of `operations`:

.. code-block:: yaml
   :caption: config/sites/<identifier>/config.yaml

   routeEnhancers:
     OperationsPlugin:
       limitToPages: [5, 7, 9]

Values of the site configuration replace the values of the site set. Lists,
e.g. :yaml:`routes` or :yaml:`localeMap`, are appended to the lists of the
site set. To add the prefix for another language, add an entry to
:yaml:`localeMap`:

.. code-block:: yaml
   :caption: config/sites/<identifier>/config.yaml

   routeEnhancers:
     OperationsPlugin:
       aspects:
         localized_page:
           localeMap:
             - locale: 'fr_FR.*'
               value: 'page'

.. note::

   If your site configuration still imports a route enhancer for `operations`
   with the key `OperationsPlugin`, e.g. the file
   ``Configuration/Yaml/Routes/Operations.yaml`` of the site package
   `fire_department`, remove the import. Otherwise its routes are added a
   second time.

.. note::

   All content elements of `operations` use the parameter namespace
   `tx_operations_pi1`. Therefore the route enhancer uses
   :yaml:`namespace: tx_operations_pi1`.

Without site set
================

If you include the static TypoScript instead of the site set, the route
enhancer is not active. Copy the content of
``Configuration/Sets/Operations/route-enhancers.yaml`` to the
:yaml:`routeEnhancers` of your site configuration.
