.. ==================================================
.. FOR YOUR INFORMATION
.. --------------------------------------------------
.. -*- coding: utf-8 -*- with BOM.

.. include:: ../../Includes.txt

.. _adddata:

========================
Daten im Backend anlegen
========================

Wenn ihr einen SysOrdner für die Einsatzdaten habt, könnt ihr anfangen diese anzulegen.
Ihr solltet mit den notwendigen Verknüpfungen (Einsatzart, Fahrzeuge, Hilfsmittel) anfangen,
da diese bei den Einsätzen später benötigt werden.


.. rst-class:: bignums


1. Geht zum Modul :guilabel:`Content > Records` und wählt im Seitenbaum den SysOrdner für die Einsatzdaten aus.

   .. image:: /Images/Backend/sysfolder-operations.png
      :alt: SysOrdner für die Einsatzdaten
      :class: with-shadow

   .. note::

      Ihr braucht die Übersetzung des SysOrdners nur wenn ihr die Webseite mehrsprachig aufbauen wollt und
      die Einsatzdaten übersetzt werden sollen.

   .. important::

      Ohne übersetzten SysOrdner könnt ihr die Einsatzdaten nicht übersetzen!

2. Klickt oben auf den Button :guilabel:`Neuen Datensatz erstellen`, um einen neuen Datensatz anzulegen.

   .. image:: /Images/Backend/button-createnew.png
      :alt: Button zum Anlegen für neue Datensätze
      :class: with-shadow

3. Jetzt wählt ihr den gewünschten Datensatztyp aus den ihr anlegen wollt.

   .. image:: /Images/Backend/choose-datatype.png
      :alt: Liste der Datentypen für Einsatzverwaltung
      :class: with-shadow

4. Wenn ihr mit Kategorien arbeiten wollt, legt diese auch an.

   .. image:: /Images/Backend/create-category.png
      :alt: Eine Kategorie anlegen
      :class: with-shadow

   .. tip::

      Legt zuerst eine Root-/Hauptkategorie an, die die Elternkategorie für alle Einsatzkategorien ist.
      Mit einer Einstellung in den Site-Einstellungen könnt ihr dann die sichtbaren Kategorien in den
      Plugins und bei den Einsatzdaten einschränken.

5. Setzt die Uid der Root-Kategorie in den Site-Einstellungen, um die Anzeige der Kategorien in den Datensätzen
   und den Plugins auf die Einsatzkategorien einzuschränken. Geht dazu zum Modul :guilabel:`Sites > Settings`,
   bearbeitet die Einstellungen eurer Site und setzt in der Kategorie „Operations“ die „Root category“.

   Die Einstellung wird in der Datei :file:`config/sites/<identifier>/settings.yaml` gespeichert:

   .. code-block:: yaml

      operations:
        rootCategory: 2

   .. tip::
      Fügt den Ordner :file:`config/sites/` eurer Versionsverwaltung hinzu, wenn ihr eine nutzt.

   Siehe auch :ref:`Site Set und Einstellungen <site-set>`.
