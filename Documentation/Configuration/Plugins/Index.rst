.. ==================================================
.. FOR YOUR INFORMATION
.. --------------------------------------------------
.. -*- coding: utf-8 -*- with BOM.

.. include:: ../../Includes.txt

.. _plugins:

==========================
Plugins / Content Elements
==========================

There are different content elements for different views.
Depending on used content element you have different settings in the tab
"Plugin".

.. tip::

   You find description for those settings below the field title.

Most of these settings can also be set in the :ref:`site settings <site-set>`
or in TypoScript, but the settings in the content element always override
them.

.. tip::

   With that behaviour it's possible to set default settings in the site
   settings and override them in a content element for some pages, if
   necessary.

.. _different-content-types:

Different content types
=======================

.. container:: row m-0 p-0

   .. container:: col-md-12 pl-0 pr-6 py-6 m-0

      .. container:: card px-0 h-100

         .. rst-class:: card-header h3

            .. rubric:: Content elements for operations

         .. container:: card-body

            List view for operations

            Single View for operations

            :ref:`Statistic view for operations <plugin-statistics>`

   .. container:: col-md-12 pl-0 pr-6 py-6 m-0

      .. container:: card px-0 h-100

         .. rst-class:: card-header h3

            .. rubric:: Content elements for vehicles

         .. container:: card-body

            List view for vehicles

            Single View for vehicles

   .. container:: col-md-12 pl-0 pr-6 py-6 m-0

      .. container:: card px-0 h-100

         .. rst-class:: card-header h3

            .. rubric:: Content elements for resources

         .. container:: card-body

            List view for resources

            Single View for resources

.. _search-text:

Search text of the list view
============================

The search text of the filter form can have up to 255 characters. Longer texts
are cut off. The search looks for the whole text in the fields of the
TypoScript setting `plugin.tx_operations.settings.searchFields`.

.. _search-rate-limit:

Rate limit of the search
========================

The search and filter of the list view is not cached. To protect the server,
every IP address is limited to 30 requests per minute. Page links of a search
result count as well. If the limit is exceeded, the content element shows the
message "Too many requests. Please try again later." and the page is sent with
the HTTP status 429. The list without a filter is cached and not limited.

You can change the limit:

.. code-block:: php
   :caption: config/system/additional.php

   $GLOBALS['TYPO3_CONF_VARS']['SYS']['rateLimiter']['extbase-kanow-operations-controller-operationcontroller-searchaction'] = [
       'limit' => 60,
       'interval' => '1 minute',
   ];

With :php:`'policy' => 'no_limit'` you switch it off.

.. attention::

   If your website runs behind a reverse proxy or load balancer, configure
   :php:`$GLOBALS['TYPO3_CONF_VARS']['SYS']['reverseProxyIP']` and
   :php:`$GLOBALS['TYPO3_CONF_VARS']['SYS']['reverseProxyHeaderMultiValue']`.
   Otherwise TYPO3 sees the IP address of the proxy for all visitors, and they
   share one limit. See
   :ref:`Running TYPO3 behind a reverse proxy or load balancer <t3coreapi:reverse-proxy-setup>`.

.. toctree::
   :hidden:

   Statistics/Index
