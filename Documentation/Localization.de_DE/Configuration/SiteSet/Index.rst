.. ==================================================
.. FOR YOUR INFORMATION
.. --------------------------------------------------
.. -*- coding: utf-8 -*- with BOM.

.. include:: ../../Includes.txt

.. _site-set:
.. _typoscript-configuration:

=============================
Site Set und Einstellungen
=============================

`operations` bringt das :ref:`Site Set <t3coreapi:site-sets>`
**Operations** (`kanow/operations`) mit. Es enthält das TypoScript der
Extension und die Einstellungen, die ihr für jede Site anpassen könnt.

Site Set zur Site hinzufügen
============================

Fügt das Site Set als Abhängigkeit eurer Site hinzu. Das geht im Modul
:guilabel:`Sites > Setup` beim Bearbeiten der Site im Feld „Sets for this
Site“ oder direkt in der Datei :file:`config/sites/<identifier>/config.yaml`:

.. code-block:: yaml

   dependencies:
     - kanow/operations

Wenn ihr ein Site Package mit eigenem Site Set nutzt, könnt ihr
`kanow/operations` auch bei den Abhängigkeiten dieses Site Sets eintragen.

.. _site-set-camino:

Styles für das Theme Camino
---------------------------

Wenn eure Site Camino nutzt, das Standard-Theme von TYPO3 14
(`typo3/theme-camino`), nehmt stattdessen das Site Set **Operations: styles
for theme Camino** (`kanow/operations-camino`). Es bindet `kanow/operations`
ein und ergänzt ein Stylesheet für die Standard-Templates, das die Farben,
Schriften und Abstände von Camino verwendet. Die Farbschemata von Camino
gelten damit auch für `operations`.

.. code-block:: yaml

   dependencies:
     - typo3/theme-camino
     - kanow/operations-camino

Das Site Set setzt nur `operations.css`. Wenn ihr dort ein eigenes Stylesheet
eintragt, werden die Camino-Styles nicht eingebunden.

Notwendige Einstellungen
========================

Die Einstellungen könnt ihr im Modul :guilabel:`Sites > Settings` ändern. Die
Einstellungen von `operations` stehen in der Kategorie „Operations“.
Gespeichert werden sie in der Datei
:file:`config/sites/<identifier>/settings.yaml`.

Damit `operations` funktioniert, braucht ihr mindestens diese Einstellungen:

.. code-block:: yaml

   operations:
     persistence:
       # Uid des SysOrdners mit den Einsatzdaten
       storagePid: 45
     # Uids der Seiten mit den Einzelansichten
     operationSinglePid: 12
     vehicleSinglePid: 13
     resourceSinglePid: 14

.. tip::

   Ihr findet die Uid heraus, indem ihr mit dem Mauszeiger über dem Icon
   der jeweiligen Seite im Seitenbaum einen Moment verharrt.

Alle Einstellungen
==================

=========================================  ===================================================================
Einstellung                                Beschreibung
=========================================  ===================================================================
`operations.persistence.storagePid`        SysOrdner mit den Einsatzdaten (Standard-Speicherordner)
`operations.persistence.recursive`         Rekursionstiefe für den Speicherordner (Standard: `1`)
`operations.operationSinglePid`            Seite mit der Einzelansicht der Einsätze
`operations.vehicleSinglePid`              Seite mit der Einzelansicht der Fahrzeuge
`operations.resourceSinglePid`             Seite mit der Einzelansicht der Hilfsmittel
`operations.rootCategory`                  Uid der Root-Kategorie für die Einsätze, siehe
                                           :ref:`Kategorien <configuration-categories>`
`operations.view.templateRootPath`         Pfad zu euren eigenen Templates, siehe
                                           :ref:`Templates <fluid-template-files>`
`operations.view.partialRootPath`          Pfad zu euren eigenen Partials
`operations.view.layoutRootPath`           Pfad zu euren eigenen Layouts
`operations.css`                           CSS-Datei der Extension, leer für kein CSS
`operations.itemsPerPage`                  Einsätze pro Seite in der Listenansicht (Standard: `10`)
`operations.limit`                         Maximale Anzahl der Einsätze in der Listenansicht
                                           (Standard: `200`)
`operations.lastYears`                     Anzahl der Jahre im Jahresfilter und in der Statistik
                                           (Standard: `5`)
`operations.hideFilter`                    Filterformular in der Listenansicht ausblenden
`operations.hidePagination`                Blätternavigation in der Listenansicht ausblenden
`operations.paginate.insertAbove`          Blätternavigation oberhalb der Liste anzeigen
`operations.paginate.insertBelow`          Blätternavigation unterhalb der Liste anzeigen
`operations.paginate.maximumLinks`         Maximale Anzahl der Seitenlinks in der Blätternavigation
                                           (Standard: `6`)
`operations.showMediaInList`               Erstes Bild eines Einsatzes in der Listenansicht anzeigen
`operations.increaseImage`                 Bilder in der Einzelansicht mit dem großen Bild verlinken,
                                           z. B. für eine Lightbox
`operations.listMediaWidth`,               Bildgröße in der Listenansicht der Einsätze (`c` zum
`operations.listMediaHeight`               Zuschneiden anhängen)
`operations.singleMediaWidth`,             Bildgröße in den Einzelansichten von Einsätzen, Fahrzeugen und
`operations.singleMediaHeight`             Hilfsmitteln (`c` zum Zuschneiden anhängen)
`operations.list.vehicles.media.width`,    Bildgröße in der Listenansicht der Fahrzeuge
`operations.list.vehicles.media.height`
`operations.list.resources.media.width`,   Bildgröße in der Listenansicht der Hilfsmittel
`operations.list.resources.media.height`
`operations.list.vehicles.defaultImage`    Bild für Fahrzeuge ohne Bild in der Listenansicht
`.path`
`operations.list.resources.defaultImage`   Bild für Hilfsmittel ohne Bild in der Listenansicht
`.path`
=========================================  ===================================================================

Alle Einstellungen mit Typ und Standardwert sind in der Datei
``Configuration/Sets/Operations/settings.definitions.yaml`` der Extension
definiert.

Die Einstellungen in den Inhaltselementen der Plugins überschreiben diese
Einstellungen, siehe :ref:`Plugin / Inhaltselemente <plugins>`.

TypoScript-Konstanten aus älteren Versionen
===========================================

Bis Version 8 waren die Einstellungen TypoScript-Konstanten wie
:typoscript:`plugin.tx_operations.persistence.storagePid`. Diese Konstanten
funktionieren weiterhin und haben Vorrang vor den Site-Einstellungen. Wenn ihr
auf die Site-Einstellungen umstellt, entfernt die alten Konstanten aus eurem
TypoScript, sonst wirken die Site-Einstellungen nicht.

Ohne Site Set
=============

Wenn eure Site keine Site Sets nutzt, könnt ihr weiterhin das statische
TypoScript **Operations (operations)** in eurem TypoScript-Datensatz einbinden
(Modul :guilabel:`Sites > TypoScript`, „Edit TypoScript Record“, Reiter
„Advanced Options“, Feld „Include TypoScript sets“). Die Einstellungen oben
stehen dann nicht zur Verfügung. Setzt stattdessen die TypoScript-Konstanten:

.. code-block:: typoscript

   plugin.tx_operations {
      persistence.storagePid = 45
      settings {
         operationSinglePid = 12
         vehicleSinglePid = 13
         resourceSinglePid = 14
      }
   }

Nutzt entweder das Site Set oder das statische TypoScript, nicht beides.

Alle TypoScript-Einstellungen von `operations` stehen in der Datei
``Configuration/TypoScript/setup.typoscript``.
