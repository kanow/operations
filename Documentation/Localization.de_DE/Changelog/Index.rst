.. ==================================================
.. FOR YOUR INFORMATION
.. --------------------------------------------------
.. -*- coding: utf-8 -*- with BOM.

.. include:: ../Includes.txt


.. _changelog:

==========
Änderungen
==========

..  TODO: Replace the headline with the final version number before the release.

TYPO3 14 (kommendes Release)
============================

Kompatibilität mit TYPO3 14.

Site-Einstellungen
^^^^^^^^^^^^^^^^^^

Das Site Set „Operations“ (`kanow/operations`) definiert jetzt
Site-Einstellungen, z. B. `operations.persistence.storagePid` und
`operations.operationSinglePid`. Sie ersetzen die TypoScript-Konstanten und
lassen sich im Modul :guilabel:`Sites > Settings` ändern. Die alten Konstanten
funktionieren weiterhin und haben Vorrang vor den Site-Einstellungen. Siehe
:ref:`Site Set und Einstellungen <site-set>`.

Styles für das Theme Camino
^^^^^^^^^^^^^^^^^^^^^^^^^^^

Das neue Site Set „Operations: styles for theme Camino“
(`kanow/operations-camino`) ergänzt ein Stylesheet für die Standard-Templates,
das zum TYPO3-Standard-Theme Camino passt. Siehe
:ref:`Styles für das Theme Camino <site-set-camino>`.

Route Enhancer im Site Set
^^^^^^^^^^^^^^^^^^^^^^^^^^

Das Site Set „Operations“ enthält jetzt den Route Enhancer für lesbare URLs
der Blätternavigation und der Einzelansichten. Entfernt einen importierten
Route Enhancer für `operations` mit dem Schlüssel `OperationsPlugin` aus
eurer Site-Konfiguration, z. B.
``EXT:fire_department/Configuration/Yaml/Routes/Operations.yaml``, sonst
werden dessen Routen ein zweites Mal angehängt. Siehe
:ref:`Lesbare URLs <speakingUrl>`.

Icon für den Ordner mit den Einsatzdaten
^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^

Das Feld „Enthält Plug-In“ eines Ordners bietet jetzt
„Operations data“ an. Der Seitenbaum zeigt einen solchen Ordner mit einem
roten Ordner-Icon an. Siehe :ref:`Empfohlener Seitenbaum <pagetree>`.

Sicherheit
^^^^^^^^^^

Die Popups der Karte interpretieren Titel, Teaser und Ort eines Einsatzes
nicht mehr als HTML. Bisher wurde in diesen Feldern gespeichertes Markup im
Browser jedes Besuchers ausgeführt, der ein Popup geöffnet hat (Stored
Cross-Site Scripting). Die Korrektur gibt es auch in den Releases 8.2.1, 8.0.6
und 6.0.1. Details stehen in den
`Security Advisories <https://github.com/kanow/operations/security/advisories>`__.

Breaking Change
^^^^^^^^^^^^^^^

Die Extension bindet kein jQuery mehr ein. Die Skripte für die Karte und die
Statistik verwenden jetzt reines JavaScript. Die TypoScript-Konstante
`plugin.tx_operations.jquery` und das Site Setting `operations.jquery` wurden
entfernt. Bisher luden sie standardmäßig jQuery 2.0.3 vom Google CDN, eine
Version mit bekannten Sicherheitslücken. Wenn eigene Skripte oder Templates
jQuery brauchen, muss es selbst eingebunden werden, z. B. im Sitepackage.

Chart.js für die Statistik wurde von 2.7.0 auf 2.9.4 aktualisiert
(CVE-2020-7746). Die Datei `Resources/Public/Js/Chart.bundle.js` wurde durch
`Resources/Public/Js/Chart.js` ersetzt, die kein moment.js mehr enthält. Das
Balkendiagramm der Statistik braucht es nicht, und die mitgelieferten
moment.js-Versionen haben bekannte Sicherheitslücken. Wer ein eigenes
`Statistics`-Template verwendet, muss den Pfad zur Chart-Bibliothek auf
`Js/Chart.js` ändern. Wenn ein eigenes Chart-Skript eine Zeitachse verwendet,
muss moment.js selbst vor Chart.js eingebunden werden.

Die Statistik wird jetzt gecacht. Sie nimmt einen Filter
(`tx_operations_pi1[demand]`) nur noch aus der URL an, mit den Feldern `begin`
(Jahr), `type` und `category`. Eigene Links mit einem solchen Filter
funktionieren weiterhin, wenn sie einen gültigen `cHash` enthalten, z. B. mit
:html:`<f:link.action>` erzeugt. Formulare mit der Methode POST filtern die
Statistik nicht mehr. Siehe
:ref:`Statistik mit Links filtern <statistics-filter>`. Der Cache der Seiten wird geleert, wenn ein Einsatz oder ein
Einsatztyp geändert wird. Einsätze, die über ihre Start- oder Stoppzeit ein-
oder ausgeblendet werden, brauchen weiterhin eine Cache-Lebensdauer oder eine
`config.cache` Konfiguration.

Geändertes Verhalten
^^^^^^^^^^^^^^^^^^^^

Unbekannte, versteckte oder gelöschte Datensätze in den Detailansichten für
Einsätze, Fahrzeuge und Hilfsmittel führen jetzt zur 404-Seite der Site.
Bisher zeigte das Plugin eine Fehlermeldung. Dafür sorgt die
TypoScript-Einstellung
`plugin.tx_operations.mvc.showPageNotFoundIfTargetNotFoundException = 1`.
Mit `0` lässt sich das alte Verhalten wiederherstellen.

Die TypoScript-Einstellung `dontRespectStoragePage` funktionierte in den
bisherigen Versionen wegen eines falschen Typvergleichs nicht. Jetzt
funktioniert sie wie vorgesehen: Mit `dontRespectStoragePage = 1` ignorieren
die Einsatzliste (einschließlich Suche und Filter) und die Statistik den
Speicherordner und verwenden Einsätze von **allen** Seiten.

Wer diese Option gesetzt hat, sollte nach dem Update prüfen, ob die Ausgabe
noch wie erwartet ist.

.. code-block:: typoscript

   plugin.tx_operations {
      settings {
         dontRespectStoragePage = 1
      }
   }

Die gecachte List-Action des Plugins „Operation list“ wertet keinen Filter
(`tx_operations_pi1[demand]`) und keine Seitenzahl aus dem Request-Body mehr
aus. Bisher konnte so eine gefilterte Liste im Seitencache landen, die dann
allen Besuchern angezeigt wurde. Gefiltert wird nur noch über die
Search-Action, die das Filterformular schon nutzt. Alte Links auf die
List-Action mit einem Filter zeigen jetzt die ungefilterte Liste.

Die Listen- und Detail-Plugins für Einsätze, Fahrzeuge und Hilfsmittel fügen
dem Seitencache Cache-Tags für ihre Datensätze hinzu. Ein geänderter,
versteckter oder gelöschter Datensatz leert jetzt die gecachten Seiten, die
ihn anzeigen, auch wenn das Core-Feature `frontend.cache.autoTagging`
deaktiviert ist (der Standard in Installationen, die von einer Version vor
TYPO3 13.3 aktualisiert wurden). Datensätze, die über ihre Start- oder
Stoppzeit ein- oder ausgeblendet werden, brauchen weiterhin eine
Cache-Lebensdauer oder eine `config.cache` Konfiguration.

Die Detailansichten für Einsätze, Fahrzeuge und Hilfsmittel zeigen nur noch
Datensätze aus dem konfigurierten Speicherordner (Datensatzsammlung des
Plugins, TypoScript-Konstante oder Site Setting
`operations.persistence.storagePid`, einschließlich `recursive`). Datensätze
von anderen Seiten, z. B. aus dem Speicherordner einer anderen Site, führen
jetzt zur 404-Seite. Für Einsätze schaltet die Einstellung
`dontRespectStoragePage = 1` diese Prüfung ab. Ohne konfigurierten
Speicherordner zeigen die Detailansichten wie bisher Datensätze von allen
Seiten.

Wenn das Detail-Plugin einen anderen Speicherordner verwendet als das
Listen-Plugin, sollte in beiden Plugins derselbe Speicherordner eingetragen
werden.

Die Anzahl der Einsätze pro Seite in der Listenansicht (Feld „Items per
page“ im Plugin, Site Setting `operations.itemsPerPage`) hatte seit Version
8.0 keine Wirkung. Die Blätternavigation zeigte immer 10 Einsätze, festgelegt
durch die TypoScript-Einstellung
`plugin.tx_operations.settings.paginate.itemsPerPage`. Jetzt verwendet die
Blätternavigation die Einstellung `itemsPerPage`, und die TypoScript-Einstellung
`paginate.itemsPerPage` wurde entfernt. Wer sie geändert hat, verwendet
stattdessen `operations.itemsPerPage`.

Die Suche in der Listenansicht nimmt nur noch die Felder des Filterformulars an
(Jahr, Typ, Kategorie und Suchtext). Bisher konnten Besucher die Einstellung
`operations.limit` mit einer manipulierten Anfrage umgehen. Der Suchtext ist auf
255 Zeichen begrenzt, und eine ungültige Seitenzahl zeigt die erste Seite
statt eines Fehlers.

Die Suche in der Listenansicht ist auf 30 Anfragen pro Minute und IP-Adresse
begrenzt. Wenn eure Website hinter einem Reverse Proxy läuft, prüft dessen
Konfiguration in TYPO3, sonst teilen sich alle Besucher eine Grenze. Siehe
:ref:`Begrenzung der Suchanfragen <search-rate-limit>`.

Umbenannte Sprachdateien
^^^^^^^^^^^^^^^^^^^^^^^^

Die Sprachdateien wurden umbenannt, und alle Labels werden mit der Syntax der
Übersetzungsdomänen von TYPO3 14 referenziert:

=====================  ================  =======================
Alte Datei             Neue Datei        Übersetzungsdomäne
=====================  ================  =======================
`locallang.xlf`        `messages.xlf`    `operations.messages`
`locallang_db.xlf`     `db.xlf`          `operations.db`
`locallang_be.xlf`     `backend.xlf`     `operations.backend`
=====================  ================  =======================

Die alten Dateien `locallang.xlf`, `locallang_db.xlf` und `locallang_be.xlf`
sind weiterhin im alten Format enthalten. TYPO3 14 verwendet sie nicht. Sie
erhalten nur die Übersetzungen für operations 8.x: Der Übersetzungsserver von
TYPO3 liefert ein Sprachpaket pro Extension für alle Versionen, und TYPO3 13
und älter können die neuen XLIFF-2.0-Dateien nicht lesen. Die alten Dateien
werden entfernt, sobald operations 8.x nicht mehr unterstützt wird.

Eigene Verweise wie
`LLL:EXT:operations/Resources/Private/Language/locallang.xlf:list.header`
müssen auf `operations.messages:list.header` angepasst werden. Einträge in
`$GLOBALS['TYPO3_CONF_VARS']['LANG']['resourceOverrides']` brauchen die neuen
Dateinamen. Per TypoScript überschriebene Labels (`_LOCAL_LANG`) müssen nicht
geändert werden, außer bei den unten genannten umbenannten und entfernten
Labels.

Nicht verwendete Labels, zum Beispiel `backToOperation`, `filter.labelYear`
und mehrere `tx_operations_domain_model_*` Labels in `messages.xlf`, wurden
entfernt. Wenn eigene Templates eines davon verwenden, muss das Label in einer
eigenen Sprachdatei bereitgestellt werden.

Die Labels `tx_operations_domain_model_resources.description` und
`tx_operations_domain_model_resources.media` in `messages.xlf` wurden in
`tx_operations_domain_model_resource.description` und
`tx_operations_domain_model_resource.media` umbenannt. Eigene Templates und
`_LOCAL_LANG`-Überschreibungen mit den alten Schlüsseln müssen angepasst
werden.

Die Labels `operationsFound` und `singleOperationFound` wurden durch das
einzelne Label `list.operationsFound` ersetzt. Es verwendet ICU MessageFormat
für die Pluralformen und enthält die Anzahl bereits. Ein eigenes
:file:`List/CountResult` Partial und `_LOCAL_LANG`-Überschreibungen müssen
angepasst werden:

.. code-block:: html

   <f:translate key="list.operationsFound" arguments="{count: count}" />

.. code-block:: typoscript

   plugin.tx_operations._LOCAL_LANG.de {
      list.operationsFound = {count, plural, one {# Einsatz gefunden} other {# Einsätze gefunden}}
   }

Datenbank-Update
^^^^^^^^^^^^^^^^

Die meisten Datenbankspalten werden jetzt automatisch aus dem TCA erzeugt. Der
Datenbank-Analyzer ändert die Spalten `media` (Einsatz, Fahrzeug, Hilfsmittel)
und `image` (Einsatzart) von `varchar(255)` auf `int unsigned`, wie bei jedem
TCA-Feld vom Typ `file`.

Diese Änderung schlägt unter MySQL/MariaDB im Strict Mode fehl, wenn eine
dieser Spalten einen leeren String enthält („Truncated incorrect INTEGER
value“), und unter PostgreSQL in jedem Fall, weil PostgreSQL den Spaltentyp
nicht automatisch umwandeln kann. Der Befehl `extension:setup` meldet diesen
Fehler nicht, die Spalten können also unbemerkt unverändert bleiben.

Der Upgrade Wizard „Operations: Prepare the file fields for the database
update“ muss deshalb **vor** dem Datenbank-Update ausgeführt werden. Er setzt
die Werte dieser Spalten auf die Anzahl der Dateireferenzen des Datensatzes.
Unter PostgreSQL ändert er außerdem den Spaltentyp. Wenn das Datenbank-Update
schon gelaufen und für diese Spalten fehlgeschlagen ist, den Wizard ausführen
und danach das Datenbank-Update noch einmal.

Auf der Kommandozeile sieht das Update so aus:

.. code-block:: bash

   composer update kanow/operations --with-all-dependencies
   vendor/bin/typo3 upgrade:run operations_fileFieldCounter
   vendor/bin/typo3 extension:setup
   vendor/bin/typo3 upgrade:run
   vendor/bin/typo3 cache:flush

Im Backend findet ihr den Upgrade Wizard im Modul :guilabel:`System > Upgrade`
unter „Upgrade Wizard“. Führt ihn vor „Analyze Database Structure“ im Modul
:guilabel:`System > Maintenance` aus.

8.2.3
=====

Die Anzahl der Einsätze pro Seite in der Listenansicht (Feld „Items per
page“ im Plugin, TypoScript-Konstante
`plugin.tx_operations.settings.itemsPerPage`) hatte seit Version 8.0 keine
Wirkung. Die Blätternavigation zeigte immer 10 Einsätze, festgelegt durch die
TypoScript-Einstellung `plugin.tx_operations.settings.paginate.itemsPerPage`.
Jetzt verwendet die Blätternavigation die Einstellung `itemsPerPage`, und die
TypoScript-Einstellung `paginate.itemsPerPage` wurde entfernt. Wer sie
geändert hat, verwendet stattdessen die Konstante
`plugin.tx_operations.settings.itemsPerPage` oder das Feld im Plugin.

Die Suche in der Listenansicht bricht nicht mehr mit einem Fehler 500 ab, wenn
Jahr, Typ oder Kategorie mit leerem Wert gesendet werden. Ein leerer Wert
bedeutet jetzt wie `0`, dass nicht gefiltert wird.

Die Suche nimmt nur noch die Felder des Filterformulars an (Jahr, Typ, Kategorie
und Suchtext). Bisher konnten Besucher die Einstellung
`plugin.tx_operations.settings.limit` mit einer manipulierten Anfrage umgehen.
Eine ungültige Seitenzahl zeigt die erste Seite statt eines Fehlers.

Listenansicht, Suche und Detailansicht schreiben keine PHP-Warnungen mehr ins
Log, wenn die Site-Einstellung `operations.rootCategory` fehlt oder ein Einsatz
keinen Typ hat.

In TYPO3 13 ist jetzt mindestens Version 13.4.2 nötig. In 13.4.0 und 13.4.1
bricht die Blätternavigation der Listenansicht wegen eines Fehlers im Core ab.

8.2.2
=====

Bugfix-Release mit mehreren sicherheitsrelevanten Korrekturen. Alle Nutzer
sollten updaten.

In TYPO3 12 brachen in den Versionen 8.2.0 und 8.2.1 alle Plugins mit einem
`TypeError` in `BaseController::initializeView()` ab. Sie funktionieren
wieder.

Die gecachte List-Action des Plugins „Operation list view“ wertet keinen
Filter (`tx_operations_pi1[demand]`) und keine Seitenzahl aus dem Request-Body
mehr aus. Bisher konnte so eine gefilterte Liste im Seitencache landen, die
dann allen Besuchern angezeigt wurde. Gefiltert wird nur noch über die
Search-Action, die das Filterformular schon nutzt. Alte Links auf die
List-Action mit einem Filter zeigen jetzt die ungefilterte Liste.

Die Listen- und Detail-Plugins für Einsätze, Fahrzeuge und Hilfsmittel fügen
dem Seitencache Cache-Tags für ihre Datensätze hinzu. Ein geänderter,
versteckter oder gelöschter Datensatz leert jetzt die gecachten Seiten, die
ihn anzeigen. TYPO3 12 setzt solche Tags überhaupt nicht automatisch, und in
TYPO3 13 ist das Core-Feature `frontend.cache.autoTagging` in Installationen
deaktiviert, die von einer Version vor TYPO3 13.3 aktualisiert wurden.
Datensätze, die über ihre Start- oder Stoppzeit ein- oder ausgeblendet werden,
brauchen weiterhin eine Cache-Lebensdauer oder eine `config.cache`
Konfiguration.

Die Detailansichten für Einsätze, Fahrzeuge und Hilfsmittel zeigen nur noch
Datensätze aus dem konfigurierten Speicherordner (Datensatzsammlung des
Plugins oder TypoScript-Konstante `plugin.tx_operations.persistence.storagePid`,
einschließlich `recursive`). Datensätze von anderen Seiten, z. B. aus dem
Speicherordner einer anderen Site, führen jetzt zur 404-Seite. Für Einsätze
schaltet die Einstellung `dontRespectStoragePage = 1` diese Prüfung ab. Ohne
konfigurierten Speicherordner zeigen die Detailansichten wie bisher
Datensätze von allen Seiten.

Wenn das Detail-Plugin einen anderen Speicherordner verwendet als das
Listen-Plugin, sollte in beiden Plugins derselbe Speicherordner eingetragen
werden.

Der Standardwert der TypoScript-Konstante `plugin.tx_operations.jquery` ist
jetzt jQuery 3.7.1 statt 2.0.3 (vom Google CDN), weil die alte Version
bekannte Sicherheitslücken hat. Das JavaScript der Extension funktioniert mit
beiden Versionen. Wer eine eigene jQuery-Version eingetragen hat, für den
ändert sich nichts.

8.2.1
=====

Sicherheitsupdate: Die Popups der Karte interpretieren Titel, Teaser und Ort
eines Einsatzes nicht mehr als HTML. Bisher wurde in diesen Feldern
gespeichertes Markup im Browser jedes Besuchers ausgeführt, der ein Popup
geöffnet hat (Stored Cross-Site Scripting). Alle Nutzer sollten updaten.
Details stehen in den
`Security Advisories <https://github.com/kanow/operations/security/advisories>`__.

8.2.0
=====

Kleinere Verbesserungen bei den Code-Qualitätsprüfungen und Unterstützung der
Datenbanksysteme PostgreSQL und SQLite.

8.1.0
=====

Kompatibilität mit TYPO3 13.

Update to 8.0.0
===============

Diese Version bringt TYPO3 12 Kompatibilität mit und behält die Kompatibilität
zu TYPO3 11. `operations` läuft aktuell also mit beiden LTS Versionen von
TYPO3.

Die feste Abhängigkeit zu Georg Ringers `numbered_pagination` wurde aufgelöst,
da es zum aktuellen Zeitpunkt der Entwicklung noch keine 12er kompatible
Version davon gab. Wird es vielleicht auch gar nicht geben, da der TYPO3 Kern
mittlerweile eine eigene Lösung mitbringt.
Für TYPO3 11 Installationen bedeutet dies, dass man selbst darauf achten muss,
dass die Extension `numbered_pagination` installiert ist.
`operations` wählt abhängig von der TYPO3 Version entweder die
`NumberedPagination` Klasse (wenn vorhanden) oder die neuere `SlidingWindowPagination` aus.
Wenn keins von beiden verfügbar ist, wird dann die `SimplePagination` genutzt.
Im TypoScript gibt es die Möglichkeit diese genutzte Klasse zu überschreiben
und eine andere Klasse für die Paginierung zu verwenden.

.. code-block:: typoscript

   plugin.tx_operations {
      settings {
         paginate {
            class = Vendor/YourOwn/PaginationClass
         }
      }
   }


Wichtige Änderung
^^^^^^^^^^^^^^^^^

Statt der alten "SwitchableControllerActions" in den Plugins werden jetzt
echte Inhaltselemente verwendet. Es gibt einen "Migrate old plugins"
:ref:`Upgrade Assistenten <t3coreapi:postupgradetasks>` der nach
der Installation ausgeführt werden muss. Damit werden alte Plugins in die
neuen Inhaltselemente umgewandelt. Entsprechende Einstellungen sollten mit
übernommen werden.

Falls die Einzelansicht für der Einsätze nicht auf einer extra Seite, mit der
extra Action dafür genutzt wurde, sind eventuell manuelle Anpassungen nötig.

Update to 7.1.0
===============

*  Vor dem Update gab es immer ein Limit bei den Einsatzdaten. Auch für die Statistiken.
   Das ist da aber eher nicht sinnvoll.
   Jetzt gibt es erstmal kein Limit für die Statistikdaten. Ihr könnte das aber deaktivieren um das alte Verhalten
   wieder zu haben. Deaktiviert das einfach mit dem TypoScript setting `noLimitForStatistics = 0`.

*  Die Extension "numbered_pagination" von Georg Ringer wird jetzt für die Paginierung der Liste verwendet. Die ist
   komfortabler und zeigt nicht immer alle Seiten an sondern nur einen bestimmten Teil. Schaut ins TypoScript
   und nach euren Fluid Templates/Partials für die Änderungen. Die Extension wird bei Composer basierten Installationen
   einfach mit installiert. Bei nicht Composer basierten Installationen müsst ihr die Extension extra installieren.

*  Die Farbe bei der Einsatzart ist nun bei Übersetzungen ausgenommen. Damit ist es nicht mehr notwendig die Farbe
   extra bei der Übersetzung anzugeben.

Update auf 7.0.0
================

Diese Version läuft nur noch unter TYPO3 11. In dieser Version wurden ein paar kleine Bugs behoben und auf verschiedene neue
TYPO3 11 Features umgestellt.

Änderung der Kategorie Verknüpfung
^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^

Die Datenbanktabelle für die Verknüpfungen der Kategorien mit den Einsätzen wurde umgestellt.
Es gibt einen :ref:`Upgrade Wizard <t3coreapi:postupgradetasks>` mit dem ihr die Verknüpfungen automatisch
in die neue Tabelle schreiben könnt.
Es wird jetzt die Tabelle genutzt, die auch von TYPO3 als Standard für MM Verknüpfungen von Kategorien vorgesehen ist.

.. attention::

   Wichtig! Die Tabelle `tx_operations_operation_category_mm` darf nicht entfernt/geleert werden
   bevor der Upgrade Wizard alle Relationen in die neue Tabelle `sys_category_mm` kopiert hat.


Breaking Change
^^^^^^^^^^^^^^^

Die Einstellung in den "Extension Settings" für die ``rootCategory``, bei der ihr die Uid der obersten Kategorie
für die Einsätze angeben konntet, wurde verschoben. Das zugehörige TypoScript Setting, sowie die Möglichkeit
das in den Seiteneigenschaften per Page TS zu setzen wurde komplett entfernt.

Diese Einstellung muss jetzt in der :ref:`Site Configuration <t3coreapi:sitehandling-basics>`
vorgenommen werden. Durch diese Änderung wird einiges an Code eingespart und die neuen Möglichketen
von TYPO3 11 genutzt.

Folgendes muss in eurer :ref:`Site Configuration <t3coreapi:sitehandling-basics>` ergänzt werden:

.. code-block:: yaml

    settings:
     operations:
       rootCategory: 2

Wenn ihr die Standard Template Dateien aus der Extension nutzt, solltet ihr keine weiteren Probleme
durch das Update haben. Hoffe ich zumindest ;-).

Update to 6.x
=============

In dieser Version wurden kleine und große Fehler behoben und Wartungsarbeiten vorgenommen.

Achtung, Breaking Change! Neue Pagination API von TYPO3 wird benutzt. Die alte Fluid Widget Pagination wurde entfernt.

Das TypoScript Setting `maxNumberOfLinks` wird nicht länger benutzt und daher ebenfalls entfernt.
Wenn ihr die Standard Templates von operations benutzt, solltet ihr nichts weiter tun müssen.
Wenn nicht, prüft bitte eure ausgelagerten Templates und führt die Änderungen nach. Folgende Dateien müsst ihr prüfen:

* Resources/Private/Templates/Operation/List.html
* Resources/Private/Templates/Operation/Search.html
* Resources/Private/Partials/List/Pagination.html

Falls ihr die Ausgabe der aktuellen Seite der PAgination in der Url konfiguroert habt müsst ihr diese anpassen.
Das alte @widget Zeug wird nicht mehr genutzt. Schaut einfach mal auf die :ref:`Beispielkonfiguration für schöne Url's<speakingUrl>`.

Das Verhalten bei der Überprüfung der path_segment Felder (slug) wurde umgestellt auf `unique`. Damit kann man jetzt
den Sysordner mit den Daten auch außerhalb seiner Root-Seite haben. Die Einzelansicht funktioniert damit jetzt auch.
Installationen mit mehreren Seiten die sich einen solchen Sysordner teilen hatten bisher ein Problem. Mit einer
aktuellen TYPO3 Version sollte das jetzt alles laufen.
Falls ihr jedoch den anderen Fall braucht, könnt ihr das in der Extension Konfiguration im BE Modul Einstellungen
ändern.

Update to 5.1.0
===============

Fehlerbehebung für eine Exception in der List Ansicht in TYPO3 10 auf.

Die Übersetzungen der Einsätze im Backend zeigen jetzt nur die für eine Übersetzung notwendigen Felder an. Kategorien, Hilfsmittel,
Fahrzeuge, Unterstützung, Koordinaten, Typ, Einsatzleitdienst sind nicht sprachabhängig.

Natürlich können die Datensätze für Kategorien, Hilfsmittel, Fahrzeuge, Unterstützung und Typ selbst weiterhin übersetzt werden. Je nachdem wie die Einstellungen für
`sys_language_mode` und `sys_language_overlay` gesetzt sind, gibt es einen Fallback falls keine Überstezung für die aktueller Sprache existiert.



.. note::
   Beispiel für Einstellungen bezüglich der Sprachen in der Site-Config
    * Standardsprache: deutsch (0), zweite Sprache: english (1)
    * Connected mode für Übersetzungen (Übersetzung hat einen Elterndatensatz)

   .. code-block:: yaml

       fallbackType: strict
       fallbacks: '0,1'

   Mit diesen Einstellungen wird werden die übersetzten Verknüpfungen (Hilfsmittel, Fahrzeuge,…) im Frontend ausgegeben
   wenn sie übersetzt sind. Wenn nicht wird die Standardsprache benutzt.
   Im Suchformular (Typ, Kategorien) werden nur übersetzte Daten angezeigt. Wenn diese Datensätze nicht übersetzt sind,
   werden sie nicht angezeigt.

Update to 5.0.0
===============

TYPO3 10 Kompatibilität.

Update to 4.0.0
===============

Komplettumbau der Template Dateien um das Site-Package `fire department <https://extensions.typo3.org/extension/fire_department>`_ ganz einfach zu nutzen. Damit kann man jetzt einfach Standard-Styles verwenden.


Update auf 3.2.2
================

Behebt einen Fehler wenn Concatenation für JS und CSS Dateien im TYPO3 aktiviert ist.

Update auf 3.2.0
================

Kategorien
^^^^^^^^^^

Ihr könnt nun Kategorien zur Einteilung der Einsatzdaten benutzen. Damit könnt ihr die Einsatzdaten für Haupt- und Unterwachen strukturieren und die Listen auch entsprechend im Frontend ausgeben.

Momentan ist nur eine flache Hierachie bei den Kategorien möglich. Verschachtelungen / Unterkategorien werden bei der Ausgabe nicht beachtet. Das heißt, wenn eine Kategorie im Flexform für die Anzeige ausgewählt ist, kommen nur Einsätze mit dieser Kategorie raus. Zugewiesene Kind-Kategorien haben da keine Auswirkungen.

Ihr habt die Möglichkeit im Page TS-Config eine Root-Kategorie (ID) festzulegen. Damit kann man die Kategorieliste bzw. deren Startpunkt im Flexform des Operation Plugins einschränken.

.. code-block:: typoscript

    tx_operations {
        categoryRootId = 4
    }

Extra Linkfeld bei Fahrzeugen und Hilfsmitteln
^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^

Außerdem kann man jetzt bei den Daten für Fahrzeuge und Hilfsmittel einen extra Link angeben, der die Einzelansicht ersetzen kann. Damit kann man statt der automatischen Verlinkung auf die Fahrzeugeinzelansicht einfach eine andere Seite als Ziel angeben. Auch ein externer Link ist möglich. Die Templates für die Listansicht der Fahrzeuge und Hilfsmittel sowie die kleine Liste in der Einsatz-Einzelansicht wurden dahingehend angepasst.

Und auch in dieser Version kleinere Fehlerbehebungen.

Update auf 3.1.0
================

Kleinere Fehlerbehebungen. Neuer Plugintyp für Statistiken Anzeige im Frontend.

Update auf 3.0.0
================

Änderung der Einstellung für Ordner mit Datensätzen (Sysordner)
^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^

Die Konfiguration für den Speicherort/SysOrdner im Backend der Einsatzdaten hat sich geändert. Die alte Einstellung `storageFolder` wir nicht mehr genutzt. Die neue Einstellung  ist: `persistence.storagePid` im TypoScript. Im Plugin stellt ihr nun mit der Standardeinstellung von TYPO3 `Datensatzsammlung` ein. Mit dieser Änderung funktioniert jetzt auch die Überschreibung der Angabe der `storagePid` im TypoScript mit der im Plugin eingestellten Einstellung.
Wenn die Einstellung `Datensatzsammlung` im Plugin genutzt wird, greift auch die Plugin-Einstellung für das Recursive Level.

.. code-block:: typoscript

    plugin.tx_operations {
        persistence {
            storagePid = 99
            recursive = 2
        }
    }

.. tip::

    Setzt diese Einstellung als generelle Einstellung in den Konstanten bzw. im Konstanten Editor von TYPO3.


Änderung der Einstellungen für Bilder
^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^

Einige Einstellungen für Bilder wurden umbenannt in `media`. Sie wurden wie folgt umbenannt::

    settings.listImgWidth -> settings.listMediaWidth
    settings.showImgInList -> settings.showMediaInList

Schaut euch einfach mal das TypoScript in `configuration/TypoScript/setup.txt` an. Dort findet ihr die Änderungen.

Datenbankmigration des Felds `images` nach `media`
^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^

Achtung, bitte unbedingt die Datenbanktabellen von `operations` einmal vorher sichern. Ich übernehme keine Garantie
für die Richtigkeit dieser SQL Anweisungen.

Die nachfolgenden SQL Anweisungen schreiben die Angaben von image nach media in den `operations` Datenbanktabellen
und die Feldnamen in der sys_file_reference Tabelle um.

.. code-block:: sql

    UPDATE tx_operations_domain_model_operation LEFT JOIN sys_file_reference ON sys_file_reference.uid_foreign=tx_operations_domain_model_operation.uid AND sys_file_reference.tablenames='tx_operations_domain_model_operation' AND sys_file_reference.fieldname='image' SET tx_operations_domain_model_operation.media=tx_operations_domain_model_operation.image, tx_operations_domain_model_operation.image=0, sys_file_reference.fieldname='media' WHERE tx_operations_domain_model_operation.image > 0;

    UPDATE tx_operations_domain_model_vehicle LEFT JOIN sys_file_reference ON sys_file_reference.uid_foreign=tx_operations_domain_model_vehicle.uid AND sys_file_reference.tablenames='tx_operations_domain_model_vehicle' AND sys_file_reference.fieldname='image' SET tx_operations_domain_model_vehicle.media=tx_operations_domain_model_vehicle.image, tx_operations_domain_model_vehicle.image=0, sys_file_reference.fieldname='media' WHERE tx_operations_domain_model_vehicle.image > 0;

    UPDATE tx_operations_domain_model_resource LEFT JOIN sys_file_reference ON sys_file_reference.uid_foreign=tx_operations_domain_model_resource.uid AND sys_file_reference.tablenames='tx_operations_domain_model_resource' AND sys_file_reference.fieldname='image' SET tx_operations_domain_model_resource.media=tx_operations_domain_model_resource.image, tx_operations_domain_model_resource.image=0, sys_file_reference.fieldname='media' WHERE tx_operations_domain_model_resource.image > 0;


Ausführliche Liste mit Hilfe des Git-Logs
=========================================

Klont das Github Repository von 'operations' und nutzt das folgende Kommando um eine Lsite der Commits zu bekommen. Ersetzt die Versionsnummer in dem Beispiel mit der Nummer der Version die ihr momentan benutzt.

`git log 2.0.2..HEAD --abbrev-commit --pretty='%ad %s (Commit %h by %an)' --date=short`

Wenn ihr das Wort *HEAD* mit einer Versionsnummer ersetzt, könnt ihr die Commits zwischen zwei Versionen anzeigen lassen.

.. tip::

    Ich versuche Commits mit "Breaking Changes" immer mit [!!!] zu kennzeichnen. Das hilft bei der Orientierung ob beim Update etwas kaputt gehen kann.
