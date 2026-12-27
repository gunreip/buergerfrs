# TODO · Translation Workbench aufräumen

Stand 27.12.2026 · Phasen 1–11 und die Scannerprüfung sind abgeschlossen. [Entscheidungen D1–D5](refactoring-decisions.md) dokumentiert.

Diese Liste ist der gemeinsame Arbeitsstand. Bei jeder Übergabe Datum und nächsten Schritt oben aktualisieren. Abhaken, sobald der Nachweis im verlinkten Dokument oder Commit steht. Bei Hindernissen Ursache und nächsten prüfbaren Schritt ergänzen. Fachliche Freigaben im [Entscheidungsprotokoll](refactoring-decisions.md) festhalten.

## 1 · Inventur

- [x] 1.1 [Dateibestand, identische Dateien und aktive Findings](package-inventory.md) zählen.
- [x] 1.2 [Ist-Struktur](package-structure-current.md) und [Einstiegspunkte und Befehle](package-dependencies.md) erfassen.
- [x] 1.3 [Statische Prüfliste](legacy-inventory.md) erstellen und bekannte indirekte Verwendungen belegen.
- [x] 1.4 [Zielbild](package-structure-target.md) zur Diskussion stellen.

## 2 · Verwendung prüfen

[Einzelnachweise und offene Nutzungsfragen](legacy-inventory.md) · Die Einstufung dokumentiert den heutigen Kenntnisstand.

- [x] 2.1 Für alle zehn PHP-Dateien Aufrufer, Tests und gegebenenfalls dynamische Auflösung dokumentieren. Profiling-Befehl und seine Abhängigkeit von `TranslationWorkbenchEntries` gesondert prüfen.
- [x] 2.2 Die 27 Views auf Einbindungen und dynamische Auflösung prüfen. Alle 14 Dokumentationsbeispiele isoliert rendern.
- [x] 2.3 Je Datei Nutzung als produktiv, Werkzeug, Beispiel, historisch oder ungeklärt belegen. Offene Fälle behalten. Entfernung separat freigeben lassen.

## 3 · Konventionen abstimmen

- [x] Zielstruktur und Namensregeln an einem Tab durchspielen. Entscheidung D1 festhalten.

## 4 · Pfadwechsel absichern

- [x] Stand der Vorschau vom 22.12. für #221, #44993 und #45013 erneut prüfen. Offene Fälle vor dem Vergleich kennzeichnen.
- [x] In isolierter Umgebung die Findings-Aktionsleiste in zwei Varianten auslagern und erneut scannen. IDs, Positionen, Historie, Key-Zuordnungen und Blockierungen vorher und nachher vergleichen. Rückweg testen.
- [x] D2 abstimmen. Markup und Übersetzungsaufruf bleiben zusammen.

## 4.1 · Cross-file relocation

- [x] Dateivergleich um eindeutige Verschiebungen mit Kontextbeleg ergänzen.
- [x] Key, Begründung und geprüfte Verwendung über belegte Nachfolger verfolgen.
- [x] Auslagerung, Wiederholung, Rückweg und Gegenbeispiele isoliert testen.
- [x] Fachliche Abnahme der Scanneränderung für Version 0.25.0.

## 5–9 · Umsetzung nach Freigabe

- [x] 5 Gemeinsame Tooltips und Button-Gruppen an einem Beispiel vereinheitlichen. Hover, Fokus und deaktivierte Zustände prüfen.
- [x] 6 Findings als Blade-Pilot nach D1 ordnen. Statusfilter, beide Button-Teile, Modal und Inspector mit Pest prüfen. [Scanvergleich](refactoring-decisions.md#findings-pilot) dokumentieren.
- [x] 7 Livewire-Bereiche einzeln abgrenzen. Je Schritt Alias, öffentliche Aktionen und Zustandswechsel prüfen.
  - [x] 7.1 [ManagesScanPositions](../../packages/gunreip/laravel-translation-workbench/src/Livewire/Concerns/ManagesScanPositions.php) übernimmt Positionsvorschau, Pagination und Wechsel zum Quellcodevergleich.
  - [x] 7.2 [ManagesSourceIssues](../../packages/gunreip/laravel-translation-workbench/src/Livewire/Concerns/ManagesSourceIssues.php) übernimmt Filter, seitenübergreifende Auswahl, Archivierung und Einstieg in den Quellcodevergleich.
  - [x] 7.3 [ManagesSharedCandidates](../../packages/gunreip/laravel-translation-workbench/src/Livewire/Concerns/ManagesSharedCandidates.php) übernimmt die manuelle Schlüsselzuordnung. Auswahl, Bestätigung und Rückkehr zum Editor mit ungespeichertem Entwurf sind geprüft.
  - [x] 7.4 [ManagesScanWorkflow](../../packages/gunreip/laravel-translation-workbench/src/Livewire/Concerns/ManagesScanWorkflow.php) übernimmt Start, Statusabfrage und Abschluss. Vorschau, Speichern, Zurücksetzen der Positionsauswahl und Öffnen des Ergebnisses sind geprüft.
  - [x] 7.4.1 [Dateiübergreifende Verschiebungen bei wiederholten Aufrufen](refactoring-decisions.md#mehrfach-verwendete-aufrufe) mit Workbench 0.25.2 abgeschlossen.
    - [x] Fehler isoliert reproduzieren, eindeutige Verschiebung erkennen und mehrdeutige Fälle absichern.
    - [x] Drei Zuordnungen in der lokalen Workbench wiederherstellen und prüfen.
    - [x] Fachlich abgenommen und Patchversion 0.25.2 gesetzt.
  - [x] 7.5 [ManagesPublication](../../packages/gunreip/laravel-translation-workbench/src/Livewire/Concerns/ManagesPublication.php) übernimmt Veröffentlichung und Abschluss einschließlich Reservierungen und Fehlerbehandlung.
  - [x] 7.6 Quellcode-Ersetzung
    - [x] [ManagesSourceReplacement](../../packages/gunreip/laravel-translation-workbench/src/Livewire/Concerns/ManagesSourceReplacement.php) auslagern und Gruppenauswahl, Vorschau und Bestätigung prüfen.
    - [x] [D2 für vollständige Gruppen](refactoring-decisions.md#gruppen-mit-identischen-aufrufen) erweitern und Scanvorschau prüfen.
    - [x] Fachlich abgenommen und mit Workbench 0.25.3 abgeschlossen.
- [x] 8 [Gruppenauswahl und Prüfung](refactoring-decisions.md#gruppenauswahl-für-die-quellcode-ersetzung) auslagern. Ergebnis, Abfragen und Laufzeit vergleichen.
- [x] 9 Nur belegte und freigegebene Altlasten entfernen.
  - [x] 9.1 Alle 37 Pfade erneut prüfen, dynamische Einbindungen untersuchen und aktive Findings abgleichen.
  - [x] 9.2 Externe Nutzung und Freigabe für fünf deaktivierte Timeline-Views klären.
  - [x] 9.3 Nach Freigabe Verweise aktualisieren, Tests und Scanvergleich wiederholen.

## 10–11 · Optional

- [x] 10 TW-Graph und Beispielinhalte getrennt bewerten. D3 und D4 entscheiden.
  - [x] 10.1 [Aktive Findings, exklusive Keys und technische Abhängigkeiten](package-inventory.md#phase-10) ermitteln.
  - [x] 10.2 D3 · Beispiele im Scan behalten. [Bereichsfilter](#bereichsfilter-im-tab-findings) mit Workbench 0.26.0 abgenommen.
  - [x] 10.2.1 D3 · 32 verbliebene Pfade geprüft. [Auswirkungen einer Entfernung](legacy-inventory.md#auswirkungen-einer-entfernung) dokumentiert.
  - [x] 10.2.2a D3 · Deaktivierten Zeilenfilter in Raw Data entfernt. 33 Tests mit 156 Assertions und Pint bestanden. Lesende Scanvorschau gegenüber dem Stand vor der Änderung mit 26 Verschiebungen, zwei entfallenen Findings und unverändert 50 Dateien zur Prüfung. Beide geänderten Dateien sind bereit.
  - [x] 10.2.2b D3 · [Pipeline-Anzeige und Statusabfrage untersucht](legacy-inventory.md#auswirkungen-einer-entfernung). Nur die Altansicht lud den Status.
  - [x] 10.2.2c D3 · Pipeline-Anzeige und private Statusaufbereitung entfernt. 775 Workflow-Tests mit 5.140 Assertions, Pint und Blade-Syntaxprüfung bestanden.
  - [x] 10.2.2d D3 · Workbench 0.26.1 erkennt `@include` als eigenen Blade-Kontext bei gleicher Anzahl und eindeutigen Rollen. Die lesende Vorschau ordnet alle 53 Verschiebungen in `entries/findings-table.blade.php` zu, darunter #471 (Tooltip 192 → 157), #474 (Tabtext 232 → 197), #489 und #491 (Platzhalter 361 → 326 und 381 → 346). Wieder 50 Dateien zur Prüfung. [Regressionstests](../../tests/Unit/TranslationWorkbench/WorkingScanWorkflowTest.php) sichern eindeutige und mehrdeutige Fälle ab. Kein Scan gespeichert.
  - [x] Nachkontrolle im gespeicherten Scan `ee9c4dbf-554d-4405-b51a-7d0b41092fd0` · Alle 53 Nachfolger aktiv, Ausdruck und Spalte unverändert. #471 → #46271, #474 → #46276, #489 → #46272 und #491 → #46278 an den erwarteten Zeilen. Beide entfernten Views und die vier Aufrufe der Statusmethode haben keine aktiven Findings mehr. Key #1145 hat 18 aktive Zuordnungen.
  - [x] 10.2.2e D3 · Inbox und Work findings in SQLite verglichen. 27 zugehörige Tests mit 240 Assertions bestanden.
  - [x] 10.2.2f D3 · Deaktivierte Inbox, Tab, Panel und private Datenaufbereitung entfernt. 798 Tests mit 5.323 Assertions, Pint und Blade-Syntaxprüfung bestanden. Lesende Vorschau mit 197 Verschiebungen, 20 entfallenen Findings und unverändert 50 Dateien zur Prüfung. Keine Speicherung.
  - [x] Nachkontrolle im gespeicherten Scan `988e0345-ce64-4a91-892d-45d0103d1ae7` · Die 20 Inbox-Findings sind obsolet. Alle 197 Nachfolger sind aktiv und haben denselben Ausdruck und dieselbe Spalte. Alle neun Keys werden weiter verwendet, #1798 einmal in `cell-actions.blade.php` in Zeile 56.
  - [x] 10.3a D4 · [Darstellung, Datenzugriff, Aufrufer und Scanpfade](package-inventory.md#d4--paketgrenze) geprüft.
  - [x] 10.3b D4 · [TW-Graph bleibt im Workbench-Paket](refactoring-decisions.md#d4--tw-graph-bleibt-im-workbench-paket).
- [x] 11 D5 · Eigenständigkeit der Workbench entschieden.
  - [x] 11.1 [Abhängigkeiten zur Host-App](package-dependencies.md#d5--eigenständigkeit) und technische Voraussetzungen geprüft.
  - [x] 11.2 [Internes Paket beibehalten](refactoring-decisions.md#d5--internes-laravel-paket). Installation in einer minimalen Test-App erst bei einem zweiten Einsatz prüfen.

## Scannerprüfung

- [x] Workbench 0.26.2 · Beim Vergleich der Reihenfolge zählt für bereits zugeordnete Aufrufe die in diesem Scan ermittelte Zielposition. Der [Regressionstest](../../tests/Unit/TranslationWorkbench/ShiftedSourceBlocksTest.php) prüft eine Verschiebung um zwei Zeilen sowie einen Widerspruch in der Reihenfolge.
- [x] In einer temporären Kopie von `TranslationWorkbenchEntries.php` erkannte die Vorschau #42693 auf Zeile 1903 und die bisher offenen #43028 und #43029 auf 1965 und 2025. Die Originaldatei blieb unverändert. Die vollständige lesende Vorschau bestätigte dort alle 430 Aufrufe und zählte insgesamt weiterhin 50 Dateien zur Prüfung. Es wurde kein Scan gespeichert.

## Verlauf

| Datum | Ergebnis | Offen |
| --- | --- | --- |
| 26.12.2026 | Inventur auf Basis von `a9e6434f` und lokalem Arbeitsstand dokumentiert | 2.1 · Verwendungen einzeln belegen |
| 26.12.2026 | 37 Dateien eingeordnet, fünf direkte Verwendungen nach Korrektur der Pfadsuche belegt, 14 Render-Proben bestanden | 3 · D1 am Tab Findings abstimmen |
| 26.12.2026 | D1 vereinbart, drei Nachfolger verifiziert, Auslagerung und Rückweg in zwei isolierten Datenbanken geprüft | 4 · D2 entscheiden |
| 26.12.2026 | D2 beschlossen, Phase 4.1 mit 454 PostgreSQL-Prüfungen und 14 Pest-Tests geprüft | Fachliche Abnahme vor dem Abschluss |
| 26.12.2026 | Scanneränderung abgenommen, Workbench 0.25.0 | Findings-Pilot |
| 26.12.2026 | Scanner 69efc6ee und Findings-Pilot mit 18 bestandenen Tests. Phase 6 vorgezogen. | Phase 5 abstimmen |
| 27.12.2026 | Phase 5 · Scan-Aktionen in Übersicht und Findings mit `ui.common.action-button-group`. 24 Pest-Tests bestanden. Chromium mit isoliertem Blade-HTML und Flux prüfte Hover über beide Teile, Tab-Fokus im aktiven und gesperrten Zustand sowie den Ablauf des letzten Scans. | Phase 7 abstimmen |
| 27.12.2026 | 7.1 · Alias `translation-workbench.entries` und vier öffentliche Methoden erhalten. Vor und nach der Auslagerung bestanden 19 Tests mit 209 Assertions einschließlich gesperrter Finding-ID, hervorgehobener Position, Seiten- und Pfadwechsel. | 7.2 · Source Issues |
| 27.12.2026 | 7.2 · Fünf Livewire-Tests mit 59 Assertions vor und nach der Auslagerung. 454 isolierte PostgreSQL-Prüfungen bestanden. Der Quellvergleich mit `a8612e5f` ergab 108 Aufrufe in der Komponente und sieben im Trait. Alle 115 Ausdrücke, Spalten und Dreizeilenfenster blieben erhalten. | Nachfolger im regulären Scan prüfen. 7.3 · Shared Candidates |
| 27.12.2026 | 7.3 · Vor und nach der Auslagerung bestanden 17 Tests mit 201 Assertions. Der Quellvergleich mit `2b7f158a` ergab 105 Aufrufe in der Komponente und drei im Trait. Alle 108 Ausdrücke, Spalten und Dreizeilenfenster blieben erhalten. | Nachfolger im regulären Scan prüfen. 7.4 · Scan-Workflow |
| 27.12.2026 | 7.4 · Vor und nach der Auslagerung bestanden 32 Tests mit 331 Assertions. Im Vergleich zu `e36cd7eb` bleiben 100 Übersetzungsaufrufe in der Komponente und fünf wechseln in den Trait. Alle 105 Ausdrücke, Spalten und Dreizeilenfenster blieben erhalten. | Nachfolger im regulären Scan prüfen. |
| 27.12.2026 | 7.4.1 · 19 Pest-Tests, 462 isolierte PostgreSQL-Prüfungen und Pint bestanden. Einzelne Vorläufe scheiterten unter anderem an Zeitstempeln mit `valid_to < valid_from`. Der vollständige Wiederholungslauf bestand ohne gelockerte Prüfungen. | 7.5 · Veröffentlichung |
| 27.12.2026 | 7.5 · 248 Livewire-Tests und sechs zusätzliche Schreibschutztests bestanden. Alle 139 Methoden und 125 öffentlichen Eigenschaften der Komponente einschließlich ihrer Attribute mit `19de8f26` abgeglichen. | Nachfolger im regulären Scan prüfen. 7.6 · Quellcode-Ersetzung |
| 27.12.2026 | 7.6 · 64 Livewire-Tests vor der Auslagerung, danach 69 einschließlich fünf Schreibschutztests. Alle 79 aktiven Aufrufe behalten ihr Dreizeilenfenster. 462 isolierte PostgreSQL-Prüfungen im zweiten Lauf bestanden, nachdem im ersten Lauf erneut ein Zeitstempel zurücksprang. | D2 für Gruppen erweitert. |
| 27.12.2026 | 7.6 · D2 mit 468 isolierten PostgreSQL-Prüfungen, 19 Scanner-Tests und Pint geprüft. | Phase 8 abstimmen |
| 27.12.2026 | 8 · 69 Livewire-Tests, fünf Tests zur Positionsprüfung, 476 isolierte PostgreSQL-Prüfungen und Pint bestanden. 100 Messpaare mit identischen Ergebnissen und fünf SQL-Abfragen pro Durchlauf. | 9 · Inventur aktualisieren |
| 27.12.2026 | 9.1 · Inventur aktualisiert. 99 Tests mit 1.594 Assertions für Dokumentationsansichten, Resolver, Geometrie und BaselineReviewCases bestanden. | 9.2 · Timeline-Views abstimmen |
| 27.12.2026 | 9.2–9.3 · [Fünf Timeline-Views entfernt](refactoring-decisions.md#timeline-views). 1.956 TW-Graph-Tests mit 153.069 Assertions bestanden. | [Scanvergleich](#phase-9-scanvergleich) bestätigt. |

## Scanprüfung am 27.12.2026

Der gespeicherte Lauf `f91e01b1-830b-42a8-8399-2dfd0aa871b5` um 05:55 Uhr liegt vor Phase 7.4. Die Prüfung erfolgte lesend.

- [x] Findings-Pilot · #45686 ist der aktive Nachfolger von #44416 in `tabs/findings/actions.blade.php` und behält Key #1989.
- [x] 7.2 und 7.3 · Sieben der zehn Aufrufe haben Vorgänger. #45761 behält Key #1586. Bei den übrigen sechs war bereits der Vorgänger ohne Zuordnung.
- [x] Drei neue Findings wurden ohne Vorgänger und Key angelegt. Ihre Zuordnungen wurden nach dem Abgleich von Scanvorschlag, Ausdruck, Kontextfenster und aktueller Quellposition über den Editor in einer Transaktion wiederhergestellt. Die ursprüngliche Scan-Historie bleibt erhalten.

| Trait | Früheres Finding | Neues Finding | Bisheriger Key |
| --- | ---: | ---: | ---: |
| ManagesSharedCandidates | #43633 | #45757 | #1715 |
| ManagesSourceIssues | #42467 | #45763 | #1716 |
| ManagesSourceIssues | #43694 | #45764 | #1631 |

Die Ereignisse `key_assigned` #12023, #12024 und #12025 dokumentieren die Reparatur für #45763, #45757 und #45764. Alle drei aktiven Key-Namen stimmen mit dem Quellcode überein.

Die schreibgeschützte Vorschau nach Phase 7.4 erkennt alle fünf Aufrufe in `Concerns/ManagesScanWorkflow.php` mit `cross_file_window`. Sie meldet insgesamt 104 Verschiebungen, 23.160 Bestätigungen, 50 Dateien zur Prüfung und keine Neuanlagen oder Entfernungen. Die fünf Keys sind #1647, #1565, #1555, #1558 und #1646.

Die Vorschau nach Phase 7.5 erkennt alle 17 aktiven Aufrufe in `Concerns/ManagesPublication.php` mit `cross_file_window`. Die Gesamtzahlen bleiben unverändert. Der gespeicherte Lauf `1555fb84-dd27-4ad1-b167-fab975638ba9` von 06:28 Uhr bestätigt 22 aktive Nachfolger für #45864–#45868 und #45828–#45844. Alle Ausdrücke stimmen überein. Sieben Zuordnungen blieben erhalten, davon zwei in der Veröffentlichung (#1601 und #1600). Die übrigen 15 Findings waren bereits ohne Key.

Die schreibgeschützte Vorschau für Phase 7.6 erkennt alle 13 Aufrufe in `ManagesSourceReplacement.php` als `cross_file_window`. #45941 und #45942 mit Key #1710 wechseln in die Zeilen 120 und 59. Die Datei ist `ready`. Insgesamt 23.182 Bestätigungen, 82 Verschiebungen, 50 Dateien zur Prüfung und keine Neuanlagen oder Entfernungen.

Der abgeschlossene Scan `becdc4b0-aa94-4867-8b3d-907744e589af` vom 27.12.2026 um 09:52 Uhr bestätigt alle 13 Nachfolger #45973–#45985 in `ManagesSourceReplacement.php`. Alle Vorgänger sind inaktiv. Alle Ausdrücke und zehn Key-Zuordnungen blieben erhalten. Drei Aufrufe waren bereits ohne Key. #45941 → #45973 (120:46) und #45942 → #45974 (59:55) verwenden weiterhin Key #1710.

## Phase 5 · Scan-Aktionen

In `shared/scan-actions.blade.php` bleibt die Gruppe der direkte Anker des formatierten Tooltips. Icon und Text lösen dieselbe Aktion aus. Sind beide gesperrt, erhält die Gruppe den Tab-Fokus für die Erklärung. Der Ablauf-Timer liegt außerhalb des Tooltips, damit beide ihr eigenes Alpine-Objekt haben. Mit der verzögerten Anzeige sprang der Tastaturfokus in Chromium zurück. Deshalb öffnen diese beiden Tooltips sofort.

## Phase 9 Scanvergleich

27.12.2026 · Die schreibgeschützte Vorschau vor und nach der Entfernung der [fünf Timeline-Views](legacy-inventory.md#entfernte-timeline-views) zeigt 23.255 bzw. 23.179 Bestätigungen. Genau 76 Findings entfallen. Alle fünf Dateien haben den Status `missing_confirmed`. Unverändert bleiben neun Verschiebungen, 50 Dateien zur Prüfung und null Neuanlagen. Die neun Tests für die aktive Vorschau bestanden jeweils mit 47 Assertions.

- [x] Der gespeicherte Scan `8bdfb9e1-3688-46d2-9965-6ca80cf71616` vom 27.12.2026 um 13:28:30 Uhr hat genau die 76 erwarteten Findings in den fünf Dateien auf `obsolete` gesetzt. Dort sind keine Findings mehr aktiv. Die 21 bisherigen Zuordnungen endeten mit dem Scan. Alle 13 Keys haben weiterhin jeweils 2 bis 90 aktive Zuordnungen.

## Zeitstempel in der isolierten Testumgebung

27.12.2026 · PostgreSQL 18 unter WSL2. Die [Tabellendefinition](../../packages/gunreip/laravel-translation-workbench/database/generations/v1/baseline.sql) setzt `valid_from` auf `now()` und verlangt `valid_to >= valid_from`. Beim Schließen verwenden [CompleteRescanWriter](../../packages/gunreip/laravel-translation-workbench/src/Generation/CompleteRescanWriter.php) und [CorrectedSourceReconciler](../../packages/gunreip/laravel-translation-workbench/src/Generation/CorrectedSourceReconciler.php) ebenfalls `now()`. Der Wert entspricht dem Transaktionsbeginn. Ein früheres Ende löst SQLSTATE 23514 aus. [BaselineOperation](../../packages/gunreip/laravel-translation-workbench/src/Generation/BaselineOperation.php) setzt die Datenbankoperation oder ihren Savepoint zurück.

Eine separate Probe ohne Laravel fragte auf einer Verbindung 1.200-mal nacheinander `SELECT now(), clock_timestamp()` im Autocommit ab. Parallel wurden Systemzeit und monotone Laufzeit gemessen. Dreimal sprangen beide Datenbankzeiten und die Systemzeit um rund 5,56 Sekunden zurück, während die monotone Uhr jeweils rund 17 ms voranschritt. Damit ist ein Auslöser unabhängig vom Workflow reproduziert. Der genaue Anlass der Uhrkorrektur und die Ursache einzelner älterer Fehler bleiben offen. Die lokale Entwicklungsdatenbank enthielt bei 6.625 abgeschlossenen Zuordnungen kein negatives Intervall.

Bei 600 weiteren Messpaaren lieferte Windows per PowerShell UTC-Zeitstempel. Während vier Rücksprüngen in WSL liefen Windows und die monotone Uhr jeweils um etwa 33 bis 39 ms weiter. Die WSL-Uhr lag zeitweise rund 5,57 Sekunden hinter Windows. Der in WSL aktive Dienst `systemd-timesyncd` meldete bei einer separaten Abfrage einen Offset von −5,583 Sekunden. Das passt zur Abweichung, belegt aber keine Verursachung. Die Journalabfrage zeigte keine zugehörigen Meldungen.

Auf diesem Rechner ging Windows gegenüber `time.windows.com` rund 5,56 Sekunden vor. Der Windows-Zeitdienst `W32Time` wurde auf automatischen Start gestellt, gestartet und synchronisiert. Auch danach korrigierte `systemd-timesyncd` in Ubuntu-24.04 die Uhr wiederholt, während Chrony in der WSL-Systemdistribution sie bereits über `PHC0` regelte. Nach dem Stopp des Ubuntu-Dienstes stabilisierte sich der Abstand zu Windows bei rund einer Millisekunde. Daraufhin wurde sein Autostart deaktiviert.

Die Wiederholung der 1.200 PostgreSQL-Messungen ergab keinen Rücksprung. Der isolierte Integrationstest `source-replacement.php` bestand vor und nach dem Deaktivieren des Autostarts jeweils alle 476 Prüfungen. Die Intervallprüfung bleibt unverändert.

Beim WSL-Neustart am 27.12.2026 um 12:42:59 Uhr blieb die Konfiguration erhalten. Ubuntu meldete für `systemd-timesyncd` den Zustand `inactive` und `disabled`, Chrony meldete `PHC0` und `Normal`. Der Windows-Zeitdienst lief mit automatischem Start. Bei 1.200 Messungen über rund 37 Sekunden gab es weder in PostgreSQL noch bei der WSL-Systemzeit Rücksprünge. Alle 476 isolierten Integrationsprüfungen bestanden erneut.

Falls die Zeitregelung wieder an Ubuntu zurückgegeben werden soll, lässt sich der Dienst mit `sudo systemctl enable --now systemd-timesyncd.service` reaktivieren. Zuvor sicherstellen, dass Chrony die Uhr nicht mehr parallel regelt.

## Bereichsfilter im Tab Findings

Am 27.12.2026 mit den sechs Optionen und ihren Icons abgenommen. Nach der Anpassung des Selects bestanden elf gezielte Livewire-Tests mit 130 Assertions. Der gespeicherte Scan `7e020e2c-0aef-4063-99c3-54825ad913bc` von 13:44 Uhr ist abgeschlossen. Die fünf in Phase 9 entfernten Dateien haben weiterhin keine aktiven Findings. Die folgenden Werte stammen aus einer lesenden Auswertung aller aktiven Findings vor Status-, Such- und Kompaktfiltern.

| Bereich | Aktive Findings | Mit Key |
| --- | ---: | ---: |
| App | 3.373 | 1.437 |
| Translation Workbench | 7.582 | 1.812 |
| TW-Graph | 628 | 95 |
| TW-Graph examples | 11.605 | 620 |
| **Alle Bereiche** | **23.188** | **3.964** |

Der gespeicherte Quellpfad bestimmt den Bereich. Außerhalb des Workbench-Pakets zählt der Pfad zur App. Im Paket hat `resources/views/pages/tw-graph/samples/` Vorrang. TW-Graph umfasst die Graph-Komponenten, Seiten und Livewire-Views, die Graph-Vorschau unter `raw-data/timeline-chains/graph-preview/` sowie die zugehörigen PHP-Klassen unter `src/Support/TwGraph`, `src/Livewire/TwGraph*` und `src/View/Components/TwGraph*`. Die übrigen Paketpfade zählen zur Workbench.

- [x] [Filterleiste](../../packages/gunreip/laravel-translation-workbench/resources/views/livewire/translation-workbench/tabs/findings/filters.blade.php) um „Source area“ zwischen Finding ID und Suche ergänzt. Standard „All areas“. „Exclude examples“ fasst App, Workbench und TW-Graph zusammen (11.583 aktive Findings).
- [x] [GenerationEditor::page](../../packages/gunreip/laravel-translation-workbench/src/Generation/GenerationEditor.php) filtert vor Kompaktgruppierung und Pagination. Bei Bereichswechsel beginnt die Liste auf Seite 1. Direkte Sprünge über Finding und Dateischlüssel setzen den Bereich zurück.
- [x] Shared Candidates werden bereichsübergreifend erkannt. Die automatische Zuordnung prüft den Bereich beim Öffnen und beim Speichern. Nur die bestätigte Auswahl geht an die Quellcode-Ersetzung. Bestehende Verknüpfungen bleiben sichtbar.
- [x] Status, Suche, Archiv, nicht zugeordnete Findings, kompakte Gruppen und bereichsübergreifende gemeinsame Keys isoliert geprüft. 260 Livewire-Tests mit 2.769 Assertions und 183 PostgreSQL-Prüfungen bestanden. Lesender Vergleich mit dem Bestand bestätigt alle sechs Filterwerte.
