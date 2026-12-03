.. include:: ../Includes.txt



.. _installation:

============
Installation
============


Ihr könnt die Extension auf verschiedene Arten installieren. Die empfohlene Methode ist eine Installation
unter der Verwendung von :ref:`Composer <t3start:installation-typo3>`.

.. code-block:: bash

   composer require kanow/operations

Die Extension mittels `git clone` direkt von github.com holen. Prüft hinterher ob ihr im richtigen Branch seid,
bzw. die richtige Version habt!

.. code-block:: bash

   git clone git@github.com:kanow/operations.git

Ihr könnt euch die Extension auch völlig "old school" als zip Datei direkt aus dem TER (TYPO3 Extensions Repository)
laden https://extensions.typo3.org/extension/operations/ und diese dann direkt im Extension Manager
im Backend hochladen.


Mehr Information wie man in TYPO3 Extensions installieren kann findet ihr auch in dem Bereich "Erste Schritte" in der
TYPO3 Dokumentation: :ref:`Erste Schritte <t3start:extensions_index>`. Diese dann in englisch.

.. note::

   In Composer basierten Installationen sind Extensions direkt nach der
   Installation aktiv.

Nach der Installation fügt ihr das Site Set von `operations` zu eurer Site
hinzu, siehe :ref:`Site Set und Einstellungen <site-set>`.

.. _update:

Update
======

Lest vor einem Update auf eine neue Hauptversion den
:ref:`Changelog <changelog>`. Dort stehen die Breaking Changes und das
geänderte Verhalten.

Beim Update auf Version 9 mit TYPO3 14 müsst ihr den Upgrade Wizard von
`operations` **vor** dem Datenbank-Update ausführen. Sonst schlägt das
Datenbank-Update der Dateifelder unter MySQL/MariaDB im Strict Mode und unter
PostgreSQL fehl, und der Befehl `extension:setup` meldet den Fehler nicht.

.. code-block:: bash

   composer update kanow/operations --with-all-dependencies
   vendor/bin/typo3 upgrade:run operations_fileFieldCounter
   vendor/bin/typo3 extension:setup
   vendor/bin/typo3 upgrade:run
   vendor/bin/typo3 cache:flush

Im Backend findet ihr den Upgrade Wizard „Operations: Prepare the file fields
for the database update“ im Modul :guilabel:`System > Upgrade` unter
„Upgrade Wizard“. Führt ihn vor „Analyze Database Structure“ im Modul
:guilabel:`System > Maintenance` aus.





