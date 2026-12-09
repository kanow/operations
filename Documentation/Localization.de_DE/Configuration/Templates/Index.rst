.. ==================================================
.. FOR YOUR INFORMATION
.. --------------------------------------------------
.. -*- coding: utf-8 -*- with BOM.

.. include:: ../../Includes.txt

.. _fluid-template-files:

==============================
Eigene Template Dateien nutzen
==============================


Falls ihr Änderungen an den Template Dateien vornehmen wollt, kopiert einfach
die Dateien welche ihr bearbeiten wollt in euer eigenes
:ref:`Site Package <t3start:creating-a-site-package>`. Beachtet dabei, dass die
Ordnerstruktur beibehalten werden muss. Hier gibt es dazu einige Erklärungen:
:ref:`Fluid Templates <t3sitepackage:fluid-templates>`.

Je nachdem welche Dateien ihr auslagern wollt, braucht ihr einen oder alle
drei der folgenden Ordner.

*Layouts*, *Templates* und *Partials*

Die Struktur wird euch in der Extension im Ordner ``Resources/Private``
vorgegeben

* ``Resources/Private/Layouts``
* ``Resources/Private/Templates``
* ``Resources/Private/Partials``

Ihr müsst nicht alle Dateien kopieren, kopiert einfach nur die,
die ihr ändern wollt.

.. note::

   Wenn ihr Dateien aus Unterordnern kopiert, müssen diese Unterordner auch in
   eurem Site Package vorhanden sein.
   Das heißt, die Datei ``Templates/Operation/List.fluid.html`` muss auch in
   einen Ordner ``Operation`` unterhalb von eurem Ordner ``Templates`` kopiert
   werden.

Dann müsst ihr noch in den :ref:`Site-Einstellungen <site-set>` die neuen
Pfade zu euren Templates in eurem
:ref:`Site Package <t3start:creating-a-site-package>` angeben.
Auf diese Weise könnt ihr einzelne Dateien ändern und habt bei Updates
wahrscheinlich weniger anzupassen.

Pfade in den Site-Einstellungen anpassen
""""""""""""""""""""""""""""""""""""""""
Setzt die Pfade im Modul :guilabel:`Sites > Settings` (Kategorie „Operations“)
oder in der Datei :file:`config/sites/<identifier>/settings.yaml`:

.. code-block:: yaml

   operations:
     view:
       templateRootPath: 'EXT:your_site_package/Resources/Private/Extensions/operations/Templates/'
       partialRootPath: 'EXT:your_site_package/Resources/Private/Extensions/operations/Partials/'
       layoutRootPath: 'EXT:your_site_package/Resources/Private/Extensions/operations/Layouts/'

Ohne Site Set nutzt ihr stattdessen die TypoScript-Konstanten
:typoscript:`plugin.tx_operations.view.templateRootPath`,
:typoscript:`partialRootPath` und :typoscript:`layoutRootPath`.

.. tip::

   Einstellungen, die von den Daten in der Datenbank abhängen, z. B. die Uid
   des Speicherordners, gehören in die Einstellungen der Site. Allgemeine
   Einstellungen wie die Template-Pfade könnt ihr auch im Site Set eures Site
   Packages setzen, dann sind sie in allen Umgebungen gleich.
