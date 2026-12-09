.. ==================================================
.. FOR YOUR INFORMATION
.. --------------------------------------------------
.. -*- coding: utf-8 -*- with BOM.

.. include:: ../../Includes.txt

.. _pagetree:

======================
Empfohlener Seitenbaum
======================

Hier hab ich für euch ein Beispiel für einen Seitenbaum einer Feuerwehr
Webseite.
Das ist nur ein Vorschlag den ihr nutzen könnt falls ihr überhaupt keine Idee habt wie ihr anfangen sollt.
Den könnt ihr natürlich an eure Anforderungen anpassen. Für `operations` solltet ihr aber mindestens einen
SysOrdner für die Einsatzdaten sowie eine List- und Einzelansicht für die Einsätze haben.

Der News/Meldungen Ordner hier in den Screenshots ist einfach nur in meiner
Entwicklungsumgebung enthalten und für den laufenden Betrieb der Extension
nicht notwendig.

Ihr solltet den Seitenbaum anlegen, bevor ihr mit der Konfiguration der
Einstellungen beginnt. Oft braucht ihr Uid Angaben von Seiten die wichtig sind und die ihr
dann eventuell erst einmal anlegen müsst.
Das macht es unnötig kompliziert.

.. image:: /Images/Backend/pagetree.png
   :alt: Beispiel Seitenbaum für eine Feuerwehr Webseite mit Einsätzen
   :class: with-shadow

.. tip::

   Wählt im SysOrdner im Feld „Enthält Plug-In“ den
   Eintrag „Operations data“ aus (Seiteneigenschaften, Reiter „Verhalten“).
   Der Seitenbaum zeigt den Ordner dann mit einem roten Ordner-Icon an.

.. note::

   Die Seiten für die Einzelansichten sollten nicht im Menü zu sehen sein.
   Das könnt ihr in den Seiteneigenschaften im Reiter „Zugriff“ mit dem Schalter
   „Page enabled in menus“ (Seite in Menüs aktiviert) steuern.


.. image:: /Images/Backend/disable-pageinmenu.png
   :alt: Schalter um Seiten im Menü zu verbergen
   :class: with-shadow
