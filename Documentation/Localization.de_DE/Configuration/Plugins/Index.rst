.. ==================================================
.. FOR YOUR INFORMATION
.. --------------------------------------------------
.. -*- coding: utf-8 -*- with BOM.

.. include:: ../../Includes.txt

.. _plugins:

========================
Plugin / Inhaltselemente
========================

Die meisten wichtigen Einstellungen könnt ihr im Reiter Plugin vornehmen.

.. tip::

   Unterhalb des Titels für die Felder findet ihr Beschreibungen zu den
   einzelnen Einstellungen.

Die meisten dieser Einstellungen können auch in den
:ref:`Site-Einstellungen <site-set>` oder im TypoScript vorgenommen werden.
Die Einstellungen im Inhaltselement überschreiben diese aber immer.

.. tip::

   Dadurch könnt ihr in den Site-Einstellungen Standards definieren, die
   ihr bei Bedarf in den einzelnen Inhaltselementen überschreiben könnt.

.. _different-content-types:

Die verschiedenen Inhaltstypen
==============================

.. container:: row m-0 p-0

   .. container:: col-md-12 pl-0 pr-6 py-6 m-0

      .. container:: card px-0 h-100

         .. rst-class:: card-header h3

            .. rubric:: Inhaltstypen für Einsätze

         .. container:: card-body

            Listenansicht für die Einsätze

            Einzelansicht für die Einsätze

            :ref:`Statistiken für die Einsätze anzeigen <plugin-statistics>`

   .. container:: col-md-12 pl-0 pr-6 py-6 m-0

      .. container:: card px-0 h-100

         .. rst-class:: card-header h3

            .. rubric:: Inhaltstypen für Fahrzeuge

         .. container:: card-body

            Listenansicht für die Fahrzeuge

            Einzelansicht für die Fahrzeuge

   .. container:: col-md-12 pl-0 pr-6 py-6 m-0

      .. container:: card px-0 h-100

         .. rst-class:: card-header h3

            .. rubric:: Inhaltstypen für Hilfsmittel

         .. container:: card-body

            Listenansicht für die Hilfsmittel

            Einzelansicht für die Hilfsmittel

.. _search-text:

Suchtext der Listenansicht
==========================

Der Suchtext im Filterformular darf bis zu 255 Zeichen lang sein. Längere Texte
werden abgeschnitten. Die Suche sucht den gesamten Text in den Feldern der
TypoScript-Einstellung `plugin.tx_operations.settings.searchFields`.

.. _search-rate-limit:

Begrenzung der Suchanfragen
===========================

Die Suche und der Filter der Listenansicht werden nicht gecacht. Zum Schutz des
Servers sind pro IP-Adresse 30 Anfragen pro Minute erlaubt. Auch die
Seitenlinks eines Suchergebnisses zählen mit. Wird die Grenze überschritten,
zeigt das Inhaltselement eine Meldung wie „Too many requests. Please try again
later.“ an, und die Seite wird mit dem HTTP-Status 429 ausgeliefert. Die Liste
ohne Filter ist gecacht und nicht begrenzt.

Ihr könnt die Grenze ändern:

.. code-block:: php
   :caption: config/system/additional.php

   $GLOBALS['TYPO3_CONF_VARS']['SYS']['rateLimiter']['extbase-kanow-operations-controller-operationcontroller-searchaction'] = [
       'limit' => 60,
       'interval' => '1 minute',
   ];

Mit :php:`'policy' => 'no_limit'` schaltet ihr sie ab.

.. attention::

   Wenn eure Website hinter einem Reverse Proxy oder Load Balancer läuft,
   konfiguriert :php:`$GLOBALS['TYPO3_CONF_VARS']['SYS']['reverseProxyIP']` und
   :php:`$GLOBALS['TYPO3_CONF_VARS']['SYS']['reverseProxyHeaderMultiValue']`.
   Sonst sieht TYPO3 bei allen Besuchern die IP-Adresse des Proxys, und sie
   teilen sich eine gemeinsame Grenze. Mehr dazu in der TYPO3-Dokumentation
   (englisch):
   :ref:`TYPO3 hinter einem Reverse Proxy oder Load Balancer <t3coreapi:reverse-proxy-setup>`.

.. toctree::
   :hidden:

   Statistics/Index
