.. ==================================================
.. FOR YOUR INFORMATION
.. --------------------------------------------------
.. -*- coding: utf-8 -*- with BOM.

.. include:: ../../Includes.txt

.. _speakingUrl:

=============
Lesbare URLs
=============

Das Site Set **Operations** (`kanow/operations`) enthält einen
:ref:`Route Enhancer <t3coreapi:routing-advanced-routing-configuration>` für
lesbare URLs. Er ist in jeder Site aktiv, die das Site Set verwendet, siehe
:ref:`Site Set und Einstellungen <site-set>`. In eurer Site-Konfiguration
müsst ihr nichts ergänzen.

Der Route Enhancer erzeugt URLs wie diese:

.. code-block:: text

   /einsaetze/seite-2
   /einsaetze/einsatz/kuechenbrand
   /fahrzeuge/fahrzeug/drehleiter
   /hilfsmittel/hilfsmittel/feuerloeschschlauch

Die Seitenzahl der Liste bekommt in deutschen Sites (Locale `de_DE`) das
Präfix `seite`, sonst `page`. Die Einzelansichten verwenden das Feld
„URL-Segment“ der Datensätze.

Der Route Enhancer ist in der Datei
``Configuration/Sets/Operations/route-enhancers.yaml`` der Extension
definiert.

Mehr Informationen zum Routing in TYPO3:
:ref:`Routing <t3coreapi:routing-introduction>`.

Route Enhancer anpassen
=======================

Eure Site-Konfiguration überschreibt den Route Enhancer des Site Sets.
Verwendet dafür denselben Schlüssel `OperationsPlugin`, z. B. um den Route
Enhancer auf die Seiten mit den Plugins von `operations` zu beschränken:

.. code-block:: yaml
   :caption: config/sites/<identifier>/config.yaml

   routeEnhancers:
     OperationsPlugin:
       limitToPages: [5, 7, 9]

Werte aus der Site-Konfiguration ersetzen die Werte des Site Sets. Listen,
z. B. :yaml:`routes` oder :yaml:`localeMap`, werden an die Listen des Site
Sets angehängt. Für das Präfix einer weiteren Sprache ergänzt ihr einen
Eintrag in :yaml:`localeMap`:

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

   Wenn eure Site-Konfiguration noch einen Route Enhancer für `operations`
   mit dem Schlüssel `OperationsPlugin` importiert, z. B. die Datei
   ``Configuration/Yaml/Routes/Operations.yaml`` des Site Packages
   `fire_department`, entfernt den Import. Sonst werden dessen Routen ein
   zweites Mal angehängt.

.. note::

   Alle Inhaltselemente von `operations` verwenden den Parameter-Namespace
   `tx_operations_pi1`. Deshalb verwendet der Route Enhancer
   :yaml:`namespace: tx_operations_pi1`.

Ohne Site Set
=============

Wenn ihr statt des Site Sets das statische TypoScript einbindet, ist der
Route Enhancer nicht aktiv. Kopiert dann den Inhalt der Datei
``Configuration/Sets/Operations/route-enhancers.yaml`` in die
:yaml:`routeEnhancers` eurer Site-Konfiguration.
