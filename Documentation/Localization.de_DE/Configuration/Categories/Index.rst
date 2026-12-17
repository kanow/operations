.. ==================================================
.. FOR YOUR INFORMATION
.. --------------------------------------------------
.. -*- coding: utf-8 -*- with BOM.

.. include:: ../../Includes.txt

.. _configuration-categories:


==========================
Kategorien in "operations"
==========================

Kategorien nutzen
=================

Ihr könnt Kategorien nutzen um die Einsatzdaten zu strukturieren. Damit lassen sich Dinge wie: Haupt-Feuerwehrwache
und Unter-Feuerwehrwachen abbilden. Durch die Auswahl der verschiedenen Kategorien im Plugin
könnt ihr die Ausgabe im Frontend für die Liste oder die Statistiken entsprechend einschränken.

Wenn ihr keine Kategorien braucht, dann ignoriert sie einfach.

.. note::

   Momentan ist nur eine flache Hierarchie bei den Kategorien möglich. Das heißt, bei der Auswahl
   einer Elternkategorie werden die Kindkategorien nicht berücksichtigt. Es muss wirklich jede
   Kategorie explizit ausgewählt werden, wenn sie berücksichtigt werden soll.

.. tip::

   Nutzt die Site-Einstellung :yaml:`operations.rootCategory` (siehe :ref:`Site Set und Einstellungen <site-set>`),
   um die Anzeige der Kategorien bei den Datensätzen oder im Plugin für die jeweilige Webseite einzuschränken.
   Nützlich bei Multi-Domain Installationen.

