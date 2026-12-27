# Entscheidungen zur Paketpflege

[TODO](refactoring-roadmap.md) · [Zielbild](package-structure-target.md)

**26.12.2026 · Freigegeben** — Technische Inventur und fortlaufende Aufgabenliste im Repository. D1 und D2 sind abgestimmt. D3–D5 sind offen. Vor Umsetzung je Entscheidung Datum, Beschluss, Begründung und Nachweis ergänzen.

| ID | Status | Frage | Benötigter Nachweis |
| --- | --- | --- | --- |
| D1 | Beschlossen am 26.12.2026 | Findings als Vorlage mit `index`, `filters`, `actions` und `table`. Gemeinsame Scan-Aktionen bleiben in `shared`. | [Pilot Findings](package-structure-target.md#pilot-findings) trennt Aktionsleiste und Tabellenzeilen. Umsetzung abhängig von D2. |
| D2 | Beschlossen am 26.12.2026 | Der übersetzbare Aufruf bleibt beim Markup. Der Scan prüft dateiübergreifende Verschiebungen nach dem Vergleich je Datei. | [Phase 4.1](#dateiübergreifende-verschiebungen) sichert den Pfadwechsel ohne zusätzliche Label-Parameter ab. |
| D3 | Beispiele behalten, drei deaktivierte Ansichten entfernt | Welche Beispiele und Altbestände sollen im Scan bleiben? | Auswirkungen je Bereich aus der [Inventur](package-inventory.md) ermitteln und Umgang mit bestehenden Zuordnungen festlegen. |
| D4 | Beschlossen am 27.12.2026 | TW-Graph bleibt im Workbench-Paket. | [Paketgrenze und Prüfergebnis](package-inventory.md#d4--paketgrenze) |
| D5 | Beschlossen am 27.12.2026 | Die Workbench bleibt ein internes Paket. | [Abhängigkeiten und Prüffälle](package-dependencies.md#d5--eigenständigkeit) |

## Pfadversuch Findings

26.12.2026 · Ausgangspunkt `1ba82883` mit lokalen Blade-Änderungen. Die Entwicklungsdatenbank wurde nur gelesen. Für die Fälle vom 22.12. sind die aktiven Nachfolger #221 → #45315, #44993 → #45324 und #45013 → #45326 gespeichert. Beim letzten Fall ist die neue Position ausdrücklich bestätigt. Diese drei Vorgänger sind inzwischen obsolet.

### Aufbau

- Die konkrete Schaltfläche steht in `tabs/findings/table.blade.php` bei 19:20. Finding #44416 hat Vorgänger #44296 und Key #1989. Für diesen Key gab es bei der Prüfung keinen englischen Eintrag in `published_value_evidence`.
- Je Variante eine frische temporäre PostgreSQL-18-Instanz mit privatem Socket und eigenem Quellverzeichnis nach dem Muster von [source-replacement.php](../../tests/Integration/TranslationWorkbench/source-replacement.php) verwenden. Den temporären Server nach dem Versuch stoppen.
- `index.blade.php` und `table.blade.php` unter dem ursprünglichen Paketpfad kopieren. Englische Werte aus Kopien von `lang/en/ui.php` und `lang/en/translation-workbench.php` mit Schlüssel, Sprache, Pfad und SHA-256 als Scanbelege übergeben. Im Test einen gleichnamigen Key anlegen, ohne veröffentlichte Baseline-Zeile. Über `CompleteRescanWriter::prepare` und `apply` das kopierte Verzeichnis scannen. Dem Finding bei 19:20 anschließend den Test-Key zuordnen.
- Jeweils die ersten 24 Zeilen als `actions.blade.php` auslagern und die folgende Leerzeile entfernen. Scannen, unverändert wiederholen, Originaldateien wiederherstellen, Aktionsdatei entfernen und nochmals scannen. IDs unten sind lokale Test-IDs. Der Versuch prüft den Scan und die Verknüpfungen, keine Browserdarstellung.

### Ergebnis

| Variante und Lauf | Neu | Verschoben | Entfernt | Bestätigt | Finding der Schaltfläche |
| --- | ---: | ---: | ---: | ---: | --- |
| A · Leiste samt Übersetzungsaufruf aus dem Index einbinden | 1 | 60 | 1 | 3 | #4 obsolet, #65 bei 19:20 in actions ohne Vorgänger und Key |
| A · Wiederholung | 0 | 0 | 0 | 64 | #65 weiterhin ohne Key |
| A · Rückweg | 1 | 60 | 1 | 3 | #186 ohne Vorgänger und Key, `relocation_review` |
| B · Leiste am Tabellenanfang einbinden und Label übergeben | 0 | 61 | 0 | 3 | #4 → #65 bei 2:58 in table, Key erhalten |
| B · Wiederholung | 0 | 0 | 0 | 64 | #65 mit Key bestätigt |
| B · Rückweg | 0 | 61 | 0 | 3 | #65 → #126 bei 19:20, Key erhalten |

Bei A waren nach der Auslagerung alle drei Dateien `ready`. [CompleteRescanPlan](../../packages/gunreip/laravel-translation-workbench/src/Generation/CompleteRescanPlan.php) sucht dateiübergreifende Kandidaten nur für fehlende Quellpfade. Die Tabelle existiert weiterhin. [RescanCandidateRules](../../packages/gunreip/laravel-translation-workbench/src/Generation/RescanCandidateRules.php) meldete für den neuen Aufruf `key_assignment_review`. Beim Rückweg fehlte die Aktionsdatei, deshalb entstand ein Verschiebungshinweis. Auch dann blieb die historische Zuordnung geschlossen.

## Dateiübergreifende Verschiebungen

**Entscheidung vom 26.12.2026** — Variante B entfällt. Sie würde die Platzierung von Übersetzungsaufrufen an den bisherigen Grenzen des Scanners ausrichten. Variante A bleibt das Ziel für die Views. Variante C ergänzt dafür die allgemeine Scanlogik.

### Vergleich im regulären Scan

1. Beide Pfade müssen zum selben Scan gehören. Zuerst ordnet der Scanner bestätigte und verschobene Aufrufe innerhalb jeder Datei zu.
2. [CrossFileRelocations](../../packages/gunreip/laravel-translation-workbench/src/Generation/CrossFileRelocations.php) vergleicht die verbleibenden Abgänge und Zugänge anhand des vollständigen Ausdrucks einschließlich aller Argumente. Ein einzelnes Paar oder eine [vollständig nachgewiesene Gruppe](#gruppen-mit-identischen-aufrufen) kann automatisch verknüpft werden. Jedes Paar muss die Dateigrenze überschreiten.
3. Der alte Pfad muss fehlerfrei geprüft oder sein Fehlen bestätigt sein. Das Ziel muss prüffrei sein. Der Scanner verlangt eine bestätigte Aufrufstelle, denselben Kontext, passende Blade-Attribute, unveränderte Literalwerte und ein identisches Dreizeilenfenster einschließlich Spalte mit mindestens einer nichtleeren Nachbarzeile. Ein vorhandener Key im Code braucht englische Sprachbelege und muss zu einer bestehenden Zuordnung passen.
4. Der [Writer](../../packages/gunreip/laravel-translation-workbench/src/Generation/CompleteRescanWriter.php) prüft den Plan beim Speichern erneut. Er gibt die alten Positionen vor dem Einfügen frei und schreibt für den Nachfolger eine neue ID mit Vorgänger, Key und Beleg `cross_file_window`. Die Historie der Begründung und die Zuordnung zu bereits geprüften Verwendungen verlangen den Beleg für genau dieses ID-Paar.

Bei gleicher Expression und fehlendem Nachweis meldet der Plan mögliche Ziele als `relocation_review`. Beim Speichern werden Abgang und Zugang dann wie bisher getrennt verarbeitet. Die Zuordnung wird dabei nicht über die Dateigrenze vererbt. Vor dem Speichern die Vorschau prüfen. Bei unterschiedlichen Argumenten entstehen getrennte Ausdrücke. Bereits abgeschlossene Scans werden nicht nachträglich korrigiert.

### Wiederholung des Pfadversuchs mit Variante C

Mit dem oben beschriebenen isolierten Aufbau lieferte Variante A nach der Scanneränderung folgende Ergebnisse.

| Lauf | Neu | Verschoben | Entfernt | Bestätigt | Test-Finding |
| --- | ---: | ---: | ---: | ---: | --- |
| Auslagerung | 0 | 61 | 0 | 3 | #4 → #65 in actions, Key erhalten |
| Wiederholung | 0 | 0 | 0 | 64 | #65 unverändert |
| Rückweg | 0 | 61 | 0 | 3 | #65 → #186 in table, Key erhalten |

Von den 61 Verschiebungen betraf eine den Dateiwechsel. Die übrigen 60 betrafen Zeilen in der Tabelle. Der [Integrationstest](../../tests/Integration/TranslationWorkbench/cross-file-relocations.php) läuft über `php tests/Integration/TranslationWorkbench/source-replacement.php` in einer temporären PostgreSQL-Instanz. Er prüft auch bestehende Zieldateien, Kopien, abweichenden Kontext, mehrere Quellen und Ziele, andere Argumente und widersprüchliche Keys.

## Findings-Pilot

Am 26.12.2026 wurde die Aktionsleiste einschließlich des statischen Übersetzungsaufrufs unverändert nach [actions.blade.php](../../packages/gunreip/laravel-translation-workbench/resources/views/livewire/translation-workbench/tabs/findings/actions.blade.php) verschoben. Der Einstieg bindet sie vor der Tabelle ein. Die Scan-Buttons bleiben in `shared/scan-actions.blade.php`.

- Der isolierte PostgreSQL-Versuch mit den tatsächlichen Views bestätigte die Ergebnisse aus Phase 4.1 einschließlich Rückweg und Wiederholung.
- Die schreibgeschützte Vorschau für die vier Findings-Views ordnete #44416 über `cross_file_window` der neuen Datei bei Zeile 19, Spalte 20 zu. Sie erkannte 60 weitere Positionswechsel in der Tabelle, keine Neuanlagen und keine Entfernungen. Alle vier Dateien hatten den Status `ready`.
- Die Livewire- und Inspector-Tests prüfen die statusabhängige Sichtbarkeit, beide Aktionsbindungen, das Öffnen des Modals und die Auswahl des passenden aktiven Findings im Editor. Der Inspector-Test verwendet isolierte Testdaten. Die Entwicklungsdatenbank erhält die neue Position erst mit einem gespeicherten Scan.

## Mehrfach verwendete Aufrufe

Phase 7.4.1 ergänzt D2. Bleibt nach der Auslagerung ein identischer Aufruf in der ursprünglichen Datei, kann der Vergleich innerhalb dieser Datei den ausgelagerten Aufruf als überzählig (`surplus`) markieren. Bisher verhinderte dieser Eintrag in der Positionsvorschau jede automatische Zuordnung über die Dateigrenze hinweg.

Ein solcher Aufruf darf dem eindeutigen Ziel folgen, wenn sein Dreizeilenfenster einschließlich Spalte im alten und im aktuellen Bestand jeweils genau einmal vorkommt. Die bisherigen Anforderungen von D2 an Ausdruck, Argumente, Kontext, Sprachbelege, Key und Dateistatus gelten weiterhin. Bei bestätigter Verschiebung entfällt der Eintrag als überzählig, damit der Writer dieselbe ID nur als Vorgänger der Verschiebung verarbeitet. Andere Positionsentscheidungen bleiben geschützt.

Der [Integrationstest](../../tests/Integration/TranslationWorkbench/cross-file-relocations.php) prüft den erhaltenen Aufruf, die übertragene Zuordnung mit Begründung und die Wiederholung. Gleiche historische Fenster, ein weiterhin vorhandenes Fenster und mehrere mögliche Ziele verlangen eine Prüfung. Die [drei bereits gespeicherten Fälle](refactoring-roadmap.md#scanprüfung-am-27122026) wurden separat zugeordnet.

## Gruppen mit identischen Aufrufen

27.12.2026 · Phase 7.6 erweitert D2. Für mehrere Abgänge mit demselben Ausdruck muss es gleich viele Zugänge geben. Jedes Dreizeilenfenster einschließlich Spalte muss im bisherigen und im aktuellen Bestand genau einmal vorkommen. Alle Paare müssen die bisherigen Prüfungen für Kontext, Datei, Position und Schlüssel bestehen. Der Scanner prüft die ganze Gruppe vor der ersten Änderung am Plan. Fehlt für ein Mitglied der Nachweis, bleibt die gesamte Gruppe zur Prüfung offen.

Der [Integrationstest](../../tests/Integration/TranslationWorkbench/cross-file-relocations.php) verschiebt zwei gleichlautende Aufrufe aus verschiedenen Dateien in umgekehrter Reihenfolge in dieselbe Zieldatei. Er prüft die Zielzeilen, die individuellen Zuordnungsgründe und den Wiederholungsscan. Ein doppeltes Ziel oder ein verändertes Kontextfenster verhindert auch die Übernahme des ansonsten eindeutigen Paars.

## Gruppenauswahl für die Quellcode-Ersetzung

27.12.2026 · Phase 8. [SourceReplacementGroups](../../packages/gunreip/laravel-translation-workbench/src/Generation/SourceReplacementGroups.php) bestimmt die offenen Findings eines veröffentlichten Schlüssels, prüft die Auswahl und ermittelt vor der Vorschau die aktuelle Zuordnung. Der Service prüft auch bereits ersetzte Aufrufe mit dem bisherigen dateibezogenen Cache. Der Writer nutzt dieselbe Ermittlung der offenen IDs. Die öffentlichen Einstiegspunkte im GenerationEditor bleiben erhalten. [ReadsFindingRows](../../packages/gunreip/laravel-translation-workbench/src/Generation/ReadsFindingRows.php) hält die gemeinsamen SQL-Joins und die Ausführung parametrisierter Abfragen an einer Stelle.

Der [Integrationstest](../../tests/Integration/TranslationWorkbench/source-replacement-groups.php) verwendet drei offene Fundstellen in zwei Dateien und einen bereits ersetzten Aufruf in einer dritten Datei. Er prüft auch die fehlende Veröffentlichung, eine veraltete Auswahl und die Vorschau. Der isolierte Lauf mit `php tests/Integration/TranslationWorkbench/source-replacement.php` gibt unter `group_profile` den Median aus 20 Durchläufen nach einem Aufwärmdurchlauf und die Anzahl vorbereiteter SQL-Anweisungen aus.

Einzelläufe ergaben 2,309 ms vor und 3,341 ms nach der Auslagerung. Für einen direkten Vergleich liefen der Editor aus `24745e51` und die neue Fassung anschließend im selben PHP-Prozess gegen denselben temporären PostgreSQL-Bestand. Bei 100 Messpaaren mit abwechselnder Reihenfolge waren Auswahl, Prüfergebnis ohne `checked_at` und SQL einschließlich Häufigkeit identisch. Auswahl und Prüfung zusammen benötigten jeweils fünf Abfragen. Der Median betrug 2,434 ms vorher und 2,372 ms nachher. Die kleine Stichprobe erlaubt keine Aussage über große Gruppen oder einen allgemeinen Geschwindigkeitsgewinn.

In Vorläufen traten erneut rückläufige Zeitstempel sowie ein Fehler bei der zeitlichen Auswahl manueller Entscheidungen auf. Der vollständige isolierte Prüflauf mit 476 Prüfungen bestand unverändert. Für den direkten Zeitvergleich wurde anschließend nur das Gruppenszenario ausgeführt.

## Timeline-Views

27.12.2026 · Für Phase 9 sind ausschließlich die [fünf deaktivierten Timeline-Views](legacy-inventory.md#entfernte-timeline-views) und ihre ungenutzten Verweise zur Entfernung freigegeben. Im Projekt gibt es keine aktiven Aufrufer. Eine Nutzung in externen Anwendungen lässt sich lokal nicht ausschließen. Die datengesteuerte Vorschau und die Datensatzdetails bleiben erhalten. D3 und D4 bleiben offen.

## D3 · Bereichsfilter für Findings

27.12.2026 · Mit Workbench 0.26.0 abgenommen. Für [TW-Graph-Beispiele](package-inventory.md#phase-10) bleibt der Scanumfang erhalten. Der [Bereichsfilter](refactoring-roadmap.md#bereichsfilter-im-tab-findings) beschränkt die angezeigten Findings sowie die neue Zuordnung und Quellcode-Ersetzung in „Automatic workflow shared candidates“. Die Eindeutigkeit des Zielschlüssels wird weiterhin über alle Bereiche geprüft. Die Behandlung weiterer Altbestände und D4 bleiben offen.

## D3 · Zeilenfilter in Raw Data

27.12.2026 · Der [deaktivierte Zeilenfilter](legacy-inventory.md#auswirkungen-einer-entfernung) entfällt samt Livewire-Zustand, Reset und separater SQL-Bedingung. Die aktive Freitextsuche bleibt unverändert. Damit entfällt eine Versionserhöhung. Die Entscheidung gilt ausschließlich für diesen Filter.

## D3 · Pipeline in der Altansicht

27.12.2026 · Die Freigabe umfasst die deaktivierte Fortschrittsanzeige, den auskommentierten Startbutton und die private Statusaufbereitung. „Last run“, öffentliche Aktionen und Prozessprüfung bleiben erhalten. Die aktive Workbench bleibt unverändert. Für diese interne Bereinigung entfällt eine Versionserhöhung.

## D3 · Shared-Key-Inbox der Altansicht

27.12.2026 · Nach dem [Vergleich der Ergebnismengen](legacy-inventory.md#vergleich-der-inbox-mit-work-findings) entfällt die deaktivierte Inbox einschließlich Tab, Panel und privater Abfrage. Die gespeicherten Vorschläge haben einen eigenen fachlichen Zweck. Erkennung, Aktualisierung, Historie und Raw Data bleiben erhalten. Die aktive Oberfläche und die Filter bleiben unverändert. Daher entfällt eine Versionserhöhung.

## D4 · TW-Graph bleibt im Workbench-Paket

27.12.2026 · Die gemeinsame Paketstruktur bleibt bestehen. Ein zweiter Einsatz ist bislang nicht belegt. Bei konkretem Bedarf zuerst die Darstellung mit einem unabhängigen Datensatz in einer minimalen Laravel-App prüfen. Datenaufbereitung und Zugriffsprüfung bleiben bei der Workbench. Die [Analyse](package-inventory.md#d4--paketgrenze) dokumentiert die Auswirkungen auf Aufrufer, Styles und Scanner.

## D5 · Internes Laravel-Paket

27.12.2026 · Die Workbench bleibt in BuergerFRS integriert. Ohne konkretes zweites Zielprojekt entfällt die eigenständige Installation in einer minimalen Laravel-App. Bei einem zweiten Einsatz die [Prüffälle zur Eigenständigkeit](package-dependencies.md#d5--eigenständigkeit) wieder aufnehmen. Eine unabhängige Installation ist bisher nicht nachgewiesen.
