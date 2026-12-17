.. ==================================================
.. FOR YOUR INFORMATION
.. --------------------------------------------------
.. -*- coding: utf-8 -*- with BOM.

.. include:: ../../../Includes.txt

.. _plugin-statistics:

==========================
Statistik-Konfiguration
=======================


Einsatzstatistik(en) anzeigen
=============================

Erstellt einfach ein neues Inhaltselement vom Typ
"Operations statistics".
Wenn ihr wollt, könnt ihr noch eine Kategorieauswahl vornehmen und ihr solltet
die Anzahl der zurückliegenden Jahre einstellen.
Ich gehe davon aus, dass der SysOrdner mit den Einsatzdaten in den
:ref:`Site-Einstellungen <site-set>` bereits gesetzt wurde.
Wenn nicht, müsst ihr das natürlich auch noch im Inhaltselement einstellen.

Das Plugin zeigt euch im Frontend eine Statistik der Einsätze gruppiert nach
Jahr und Typ.

Die Einstellung "letzte Jahre" legt fest, wieviele Jahre rückwirkend für die
Statistik genutzt werden sollen.
Es ist die gleiche Einstellung wie bei der normalen Listenansicht.
Jahre in denen keine Einsätze stattfanden, werden ignoriert und nicht mit
ausgegeben.

.. _statistics-filter:

Statistik mit Links filtern
===========================

Links können die Statistik nach Jahr (`begin`), Einsatztyp (`type`) und
Kategorie (`category`) filtern. Die Extension gibt solche Links nicht selbst
aus. Ergänzt sie in eurem eigenen Template
``Operation/Statistics.fluid.html``, z. B. ein Menü mit allen Jahren:

.. code-block:: html

    <ul>
        <li><f:link.action action="statistics">Alle Jahre</f:link.action></li>
        <f:for each="{availableYears}" as="year">
            <li class="{f:if(condition: '{demand.begin} == {year}', then: 'active')}">
                <f:link.action action="statistics" arguments="{demand: {begin: year}}">{year}</f:link.action>
            </li>
        </f:for>
    </ul>

Dafür stehen im Template diese Variablen bereit:

*  `availableYears`: die Jahre ohne den Filter, begrenzt durch „letzte Jahre“
*  `types`: alle Einsatztypen, z. B. für Links mit :html:`{demand: {type: type.uid}}`
*  `demand`: der aktive Filter

Erzeugt die Links immer mit :html:`<f:link.action>`. Der ViewHelper ergänzt den
`cHash`, damit jede gefilterte Seite getrennt gecacht wird. Ein Formular mit der
Methode POST filtert die Statistik nicht.


JavaScript für Statistiken anpassen
===================================

Wenn ihr die Statistiken anpassen wollt, könnt ihr das mit einem eigenen JavaScript machen. Kopiert dazu die
Templatedatei ``Resources/Private/Templates/Operation/Statistics.fluid.html`` an einen Ort eurer Wahl
und passt den Pfad für das JavaScript hier an:

.. code-block:: html

    <!-- Chart-Bibliothek (Chart.js 2.9) -->
    <f:asset.script identifier="operationsChartLibrary" src="EXT:operations/Resources/Public/Js/Chart.js"/>
    <!-- Pfad zu eurer eigenen JavaScript-Datei -->
    <f:asset.script identifier="operationsChart" src="EXT:your_site_package/Resources/Public/JavaScript/MyChart.js"/>

Am besten nutzt ihr dafür ein eigenes :ref:`Site Package / Theme Extension <t3start:creating-a-site-package>`.

Ändert dann die Templatepfade wie hier beschrieben :ref:`Templates <fluid-template-files>` .


.. attention::

   Bitte nicht diese Tabelle mit den Daten aus dem Template entfernen!
   :html:`<table data-chart="operationsChart-{contentObjectData.uid}"
   class="operationsChart-{contentObjectData.uid} dataset">`
   Diese stellt die Daten für das Diagramm bereit. Wenn die Tabelle nicht
   angezeigt werden soll, blendet sie einfach durch CSS Angaben aus.

.. tip::

   Mit einem kleinen JavaScript kann man einen Umschalter bauen. Der blendet
   dann entweder das Diagramm oder die Tabelle ein. Das ist nützlich für
   Leute mit Sehbehinderungen.
