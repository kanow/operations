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
geänderte Verhalten und die nötigen Schritte, z. B. Upgrade Wizards.





