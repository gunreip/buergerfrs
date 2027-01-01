# Aktionsbuttons der Translation Workbench

Bestand am 31.12.2026 nach Commit `4c568661`. Gezählt sind 135 aktive `flux:button.group`-Blöcke in 63 Blade-Dateien des Pakets. Eine Schleife oder ein mehrfach eingebundenes Partial zählt einmal. Wie oft eine Aktion im Browser erscheint, hängt von den Daten ab.

## Reihenfolge und Abnahme

Bei 114 Gruppen enthalten genau zwei Buttons denselben `wire:click`-Ausdruck einschließlich der Argumente. Für diese Paare gilt die erste passende Zeile der Tabelle. Die Einstufung beschreibt den Prüfbedarf vor der Umstellung auf `ui.common.action-button`.

| Klasse | Anzahl | Merkmal und Prüfung |
| --- | ---: | --- |
| A | 8 | Wie „Fundstelle bearbeiten“ mit `sm`, `outline`, Farbe, quadratischem Symbolteil und `class="size-5"` am Icon. Keine weiteren Bindungen. Tooltip und Aufruf am bisherigen Ort belassen. |
| B3 | 49 | Ladezustand oder Sperre. Ziel der Ladeanzeige, dynamische Deaktivierung und Tastaturzugang zum Tooltip prüfen. Bei `tabs/in-progress/automatic-workflow` tragen beide Buttons denselben `wire:key`. Diesen beim Zusammenführen nur einmal setzen. |
| B2 | 18 | Zusätzliche Attribute, Bedingungen oder Layoutvorgaben. Unter anderem volle Breite, ARIA, variable Farben und eigene Tooltips erhalten. |
| B1 | 39 | Übrige Paare mit abweichender Gestaltung. Größe, Standardfarbe, Icon und Abstände vergleichen. In `modals/finding-editor` bei Zeile 1573 ist das Icon als Attribut und im Inhalt gesetzt. |

Die übrigen 21 Gruppen wurden nach ihrer Funktion bewertet.

| Klasse | Anzahl | Merkmal und Prüfung |
| --- | ---: | --- |
| C | 15 | Ohne direkten Livewire-Klick am Paar. Sieben Formularaktionen, vier Alpine-Aktionen, zweimal Modal schließen, einmal Modal öffnen und einmal der reine Info-Tooltip „Affected findings“. Auslöser und Formularverhalten einzeln prüfen. |
| D | 3 | Drei Buttons mit derselben Aktion. Bei Vorgänger und Nachfolger ist die ID ein eigenes Segment. Bei den verknüpften Kandidaten steht rechts ein weiteres Icon. Darstellung vorab abstimmen. |
| E | 3 | Ausnehmen. Die Auswahl des Änderungsgrunds, der Vergleich zweier IDs mit gesperrtem Vorgänger und der Sprachflaggen-Trigger für Revisionen haben jeweils eine eigene Struktur. |

- [x] Zuerst `tabs/findings/actions` mit `openLinkedCandidates` und `tabs/completed/table` mit `$parent.open` testen. Statusfilter „Shared candidates“, richtige Finding-ID und Rückkehr des Fokus prüfen.
- [x] Die übrigen sechs A-Gruppen prüfen. Bei `saveDraft` genau einen Aufruf in einer isolierten Testumgebung nachweisen.
- [x] B1 begonnen mit „Edit translations“ in Published und Translations sowie „Publication result“ in Published.
- [x] Drei Aktionen in `shared/source-batch-preview` zusammengeführt. Bei einer Blockade hat der Vergleich des blockierenden Findings Vorrang. Eine vorbereitete Operation bleibt unabhängig davon erreichbar.
- [x] Die drei kompakten Öffnen-Buttons in `publication-runs`, `scan-results` und `source-runs` umgestellt.
- [x] Die drei kompakten Aktionen in `shared/source-batch-run` und `scan/position-group` mit den bisherigen Icon-Größen umgestellt.
- [x] Alle fünf Aktionen in `scan/results-table` umgestellt. Die Ziele für Nutzungsentscheidungen, Quelldateien, übernommene Findings, Vorgänger und aktuelle Findings bleiben getrennt.
- [x] Drei B1-Aktionen in den [Scan-Modals](#scan-modals) umgestellt.
- [x] Drei B1-Aktionen in den [Veröffentlichungsmodals](#veröffentlichungsmodals) umgestellt.
- [x] Abbrechen und Zurück in [Short track](#short-track) umgestellt.
- [x] Drei Aktionen für [Quellcode-Ersetzungen](#quellcode-ersetzungen) umgestellt.
- [x] Die beiden Aktionen für [Archiv- und Paketdetails](#archiv--und-paketdetails) umgestellt.
- [x] Drei Aktionen in der [Sprachdateitabelle](#sprachdateitabelle) umgestellt.
- [x] Die beiden Aktionen für [Scan-Aufrufe und übernommene Findings](#scan-aufrufe-und-übernommene-findings) umgestellt.
- [x] Die Aktionen für [Belegte Positionen und vorbereitete Vorgänge](#belegte-positionen-und-vorbereitete-vorgänge) umgestellt.
- [x] Die letzten zwei B1-Gruppen in [Finding editor und Automatic workflow](#finding-editor-und-automatic-workflow) umgestellt.
- [x] B2 mit den drei Ansichten der [Archivdetails](#archivdetails) begonnen.
- [x] [Aktive Findings in der Dateimigration](#aktive-findings-in-der-dateimigration) umgestellt.
- [x] [Vorschau im automatischen Workflow](#vorschau-im-automatischen-workflow) umgestellt.
- [x] [Nutzungsentscheidungen in der Scan-Übersicht](#nutzungsentscheidungen-in-der-scan-übersicht) umgestellt.
- [x] [Konkurrierende Findings](#konkurrierende-findings) im Positionsvergleich umgestellt.
- [x] [Zurück zur Scan-Vorschau](#zurück-zur-scan-vorschau) umgestellt.
- [x] [Workflow status und Short track](#workflow-status-und-short-track) im Finding-Editor umgestellt.
- [x] [View matching findings](#view-matching-findings) im Finding-Editor umgestellt.
- [x] [Freigabe und Widerruf](#freigabe-und-widerruf) im Finding-Editor umgestellt.
- [x] [Sprachauswahl zur Veröffentlichung](#sprachauswahl-zur-veröffentlichung) im Finding-Editor umgestellt.
- [x] [Vorgänger und Nachfolger](#vorgänger-und-nachfolger) in der Finding-Historie umgestellt.
- [x] B2 mit den beiden [Auswahlaktionen in den Tabellenköpfen](#auswahlaktionen-in-den-tabellenköpfen) abgeschlossen.
- [x] B3 mit [Confirm assignment](#confirm-assignment) begonnen.
- [x] [Start automatic workflow](#start-automatic-workflow) umgestellt.
- [x] [Bestätigung der ausgewählten Findings](#bestätigung-der-ausgewählten-findings) umgestellt.
- [x] [Prepare publication preview](#prepare-publication-preview) umgestellt.
- [x] [Rückgabe und Freigabe im Review batch](#rückgabe-und-freigabe-im-review-batch) umgestellt.
- [x] [Confirm decision](#confirm-decision) im Modal Revision review umgestellt.
- [x] [Refresh storage summary](#refresh-storage-summary) im Modal Run scan umgestellt.
- [x] [Preview scan](#preview-scan) im Modal Run scan umgestellt.
- [x] [Save scan results to database](#save-scan-results-to-database) im Modal Run scan umgestellt.
- [x] [Workflow status in der Quellcodevorschau](#workflow-status-in-der-quellcodevorschau) umgestellt.
- [x] [Workflow status im Quellcodevergleich](#workflow-status-im-quellcodevergleich) umgestellt.
- [x] [Open scan position preview](#open-scan-position-preview) im Quellcodevergleich umgestellt.
- [x] [Source replacement preview](#source-replacement-preview) im Quellcodevergleich umgestellt.
- [x] [Apply decision](#apply-decision) im Quellcodevergleich umgestellt.
- [x] [Archive selected findings](#archive-selected-findings) umgestellt.
- [x] [Copy last segment](#copy-last-segment) im Modal Translation key umgestellt.
- [x] [Refresh source check](#refresh-source-check) in der Übersicht umgestellt.
- [x] [Refresh results](#refresh-results) in beiden Ansichten der Scan-Ergebnisse umgestellt.
- [x] [Confirm closure](#confirm-closure) für offene Dateivorgänge umgestellt.
- [x] [Confirm für abgeschlossene Vorgänge](#confirm-für-abgeschlossene-vorgänge) umgestellt.
- [x] [Submit saved drafts for review](#submit-saved-drafts-for-review) umgestellt.
- [x] [Continue working](#continue-working) für die Übersicht und den Tab In progress umgestellt.
- [x] [Run new scan im automatischen Workflow](#run-new-scan-im-automatischen-workflow) umgestellt.
- [x] [Check selection](#check-selection) im automatischen Workflow umgestellt.
- [x] [Prepare selected revisions](#prepare-selected-revisions) im Tabellenkopf umgestellt.
- [x] [Review und Publication](#review-und-publication) gemeinsam umgestellt (drei Aktionen).
- [x] [Sieben Aktionen für Quellcode-Ersetzungen](#sieben-aktionen-für-quellcode-ersetzungen) umgestellt.
- [x] [Vier Aktionen für Übersetzungsdateien](#vier-aktionen-für-übersetzungsdateien) umgestellt.
- [x] [Fünf Aktionen in den Finding-Modals](#fünf-aktionen-in-den-finding-modals) umgestellt.
- [x] [Letzte vier B3-Gruppen](#letzte-vier-b3-gruppen) gemeinsam umgestellt und geprüft.
- [x] [Sondergruppen](#sondergruppen) bewertet. Alle 15 C-Gruppen und die drei D-Gruppen umgestellt, die drei E-Gruppen beibehalten.
- [x] [Abschlussmessung](#abschlussmessung) mit gleichen Testdaten, Filtern und Seitengrößen durchgeführt.

## Stand nach Klasse A

Workbench 0.29.4 ersetzt alle acht A-Gruppen in sieben Views. Von den ursprünglich 135 Gruppen verbleiben 127, darunter 106 Paare mit identischem Livewire-Aufruf.

Die Livewire-Tests prüfen den Statuswechsel in Findings, die Übergabe der ID 101 in Completed und einen einzelnen Speicheraufruf für den Entwurf. Im isolierten Chromium-Test stimmten die Beschriftungen und Aktionsargumente aller acht gerenderten Beispiele überein. Klicks auf Symbol und Text sowie Enter und Leertaste lösten jeweils ein Ereignis aus. Escape gab den Fokus aus einem Testdialog zurück. Die Fokusrückgabe nach einem vollständigen Livewire-Update ist damit noch nicht geprüft.

## Erste Tabellen aus B1

In Workbench 0.29.5 bleiben 124 Gruppen, darunter 103 Paare mit identischem Livewire-Aufruf. Die ursprünglichen Zeilennummern unten beziehen sich weiterhin auf den Bestand vor Klasse A.

Im isolierten Chromium-Vergleich beider Tabellen mit dem App-Stylesheet waren die Icons mit dem bisherigen Attribut `size="5"` 24 Pixel breit. Die gemeinsame Klasse `size-5` ergibt 20 Pixel. Die drei Buttons waren jeweils 6 Pixel breiter und weiterhin 32 Pixel hoch. Tooltip-Texte, Beschriftungen und Aktionsargumente blieben gleich. Die Tests decken auch eine Veröffentlichung ohne aktives Finding ab. Dort bleibt das Veröffentlichungsergebnis erreichbar.

## Sammelvorschau der Quellcode-Ersetzung

Mit Workbench 0.29.6 verbleiben 121 Gruppen, davon 100 Paare mit identischem Livewire-Aufruf. Im isolierten Chromium-Vergleich wurden die drei Buttons in Hell und Dunkel jeweils 8 Pixel schmaler. Die Höhe blieb bei 32 Pixeln und die Icon-Größe bei 20 Pixeln. Klicks auf Symbol und Text, Enter und Leertaste erzeugten jeweils ein Klickereignis mit dem erwarteten Ziel. Der Blade-Test prüft die getrennten IDs für das ausgewählte Finding, das blockierende Finding und den vorbereiteten Lauf.

## Kompakte Buttons der Übersicht

Mit Workbench 0.29.7 verbleiben 118 Gruppen, davon 97 Paare mit identischem Livewire-Aufruf. Die Komponente gibt dem Icon explizit die Variante `outline`, damit es auch in einem `filled`-Button rendert. Bei `xs` ist der Trenner 24 Pixel hoch und hat rechts 8 Pixel Abstand. Die bisherigen Werte für `sm` bleiben erhalten.

Im isolierten Chromium-Test mit englischer Beschriftung „Open“ waren die drei Buttons in Hell und Dunkel vor und nach der Umstellung 85 × 24 Pixel groß. Der unveränderte `sm`-Trenner hätte bei `xs` oben und unten je 2 Pixel übergestanden. Nach Öffnen der Akkordeons erreichte Tab jede Aktion einmal. Icon, Text, Enter und Leertaste lösten jeweils ein Klickereignis aus. Die Blade-Tests prüfen die Bindungen einschließlich der getrennten Scan-Detailaktionen.

## Dateioperationen und Scanpositionen

Mit 0.29.8 verbleiben 115 Gruppen, darunter 94 Paare mit identischem Livewire-Aufruf. Über `icon-class` können Aufrufer Größe und Abstand des Symbols anpassen. Ohne Angabe bleibt `size-5 mx-2` aktiv.

Im isolierten Chromium-Vergleich in Hell und Dunkel blieb die Höhe bei 24 Pixeln. Die Dateioperation behielt ihr 20-Pixel-Icon und die Positionsaktionen ihre 16-Pixel-Icons. Die gefüllten Buttons wurden einen Pixel breiter, die Positionsauswahl zwei Pixel. Tab, Enter, Leertaste sowie Klicks auf Symbol und Text wurden für zwei Dateiläufe, zwei belegende Findings und eine freie Position geprüft. Die Blade-Tests prüfen die Ziel-IDs und schließen eine Auswahl der belegten Position aus.

## Scan-Ergebnistabelle

Mit Workbench 0.29.9 verbleiben 110 Gruppen, darunter 89 Paare mit identischem Livewire-Aufruf. Im isolierten Chromium-Vergleich in Hell und Dunkel blieben die Breiten, die Höhe von 32 Pixeln und die Icon-Größe von 24 Pixeln unverändert. Tab erreichte jede Aktion einmal. Enter, Leertaste sowie Klicks auf Symbol und Beschriftung lösten jeweils ein Ereignis mit dem erwarteten Ziel aus.

Die Blade-Tests vergleichen die gerenderten Aktionen pro Kategorie. Sie prüfen auch einen Pfad mit Apostroph, Anführungszeichen und kaufmännischem Und sowie das Ausblenden der Aktion für übernommene Findings bei Anzahl null.

## Scan-Modals

Seit Workbench 0.29.10 haben `showWorkflowScanResult`, `closePreservedFindings` und `saveScanUsage` jeweils ein Klickziel und einen Tabstopp. Die Bedingungen für die Anzeige bleiben erhalten. Im Paket verbleiben 107 Gruppen, darunter 86 Paare mit identischem Livewire-Aufruf.

Im isolierten Chromium-Vergleich in Hell und Dunkel blieben die Buttons 32 Pixel hoch und die Icons 24 Pixel groß. Der Button mit dem Auge ist durch den Abstand zum Rand und zur Trennlinie zwei Pixel breiter. Die anderen Breiten blieben gleich. Enter, Leertaste und Klicks auf Symbol und Text lösten jeweils ein Ereignis mit dem erwarteten Ziel aus.

## Veröffentlichungsmodals

Mit Workbench 0.29.11 haben `preparePublicationTask`, `previewClosure` und `closePublication` jeweils einen Tabstopp. Die Abschlussbestätigung erscheint weiterhin erst nach der Vorschau. Die separate Aktion `confirmPublication()` bleibt unverändert. Es verbleiben 104 Gruppen, darunter 83 Paare aus genau zwei Buttons mit identischem Livewire-Aufruf.

In Chromium waren die drei Buttons in Hell und Dunkel jeweils einen Pixel breiter. Höhe (32 Pixel) und Icon-Größe (20 Pixel) blieben gleich. Enter, Leertaste sowie Klicks auf Symbol und Text lösten im isolierten Vergleich jeweils ein Ereignis mit dem erwarteten Ziel aus.

## Short track

Seit Workbench 0.29.12 haben Abbrechen im Eingabeformular und Zurück in der Bestätigung jeweils einen Tabstopp. Beide behalten `type="button"`. Die separaten Submit-Aktionen für Prüfung und Speichern bleiben unverändert. Im Paket verbleiben 102 Gruppen, darunter 81 Paare aus genau zwei Buttons mit identischem Livewire-Aufruf.

Im isolierten Chromium-Vergleich in Hell und Dunkel lösten Enter, Leertaste sowie Klicks auf Symbol und Text jeweils die erwartete Aktion aus, ohne das Formular abzusenden. Abbrechen wurde zwei Pixel breiter, Zurück behielt seine Breite. Die Buttons bleiben 32 Pixel hoch, die Icons 20 Pixel groß.

## Quellcode-Ersetzungen

Mit Workbench 0.29.13 haben `prepareSource`, `applySource` und `closeSource` jeweils einen Tabstopp. Symbol und Text der Vorbereitung teilen sich einen formatierten Tooltip. Für die Flux-Größe `base` erhält die Trennlinie 36 Pixel Höhe und rechts 16 Pixel Abstand. Es verbleiben 99 Gruppen, darunter 78 Paare aus genau zwei Buttons mit identischem Livewire-Aufruf.

In isolierten Chromium-Seiten in Hell und Dunkel öffnete sich der Tooltip per Tab und Maus. Enter, Leertaste und Klicks auf Symbol und Text lösten jeweils ein Ereignis mit dem erwarteten Ziel aus. Die Vorbereitung wurde einen Pixel breiter. Die beiden Aktionen im Ausführungsdialog behielten ihre Maße einschließlich der unterschiedlichen Höhen von 32 und 40 Pixeln.

## Archiv- und Paketdetails

Mit Workbench 0.29.14 enthält jede Archivzeile mit ID einen Details-Button. Entfernte Einträge öffnen `removed`, entfernte Dateien `snapshot`. Zeilen ohne ID bleiben ohne Aktion. Bei Paketdateien erhält `openDetails` weiterhin nur die Datei-ID. Im Paket verbleiben 97 Gruppen, darunter 76 Paare aus genau zwei Buttons mit identischem Livewire-Aufruf.

In isolierten Chromium-Seiten in Hell und Dunkel waren beide Buttons zwei Pixel breiter. Die Höhe von 32 Pixeln und die Icon-Größe von 20 Pixeln blieben gleich. Tab erreichte jede Aktion einmal. Enter, Leertaste sowie Klicks auf Symbol und Text lösten jeweils ein Ereignis mit den bisherigen Argumenten aus.

## Sprachdateitabelle

Seit Workbench 0.29.15 verwenden Dateidetails, Prüfung der Entfernung und Migrationsprüfung den gemeinsamen Button. `icon-color` färbt nur das Symbol, damit der Papierkorb rot bleibt. Die Bedingungen für Entfernung und Migration sowie die separate Sortieraktion mit Ladesperre bleiben erhalten. Im Paket verbleiben 94 Gruppen, darunter 73 Paare aus genau zwei Buttons mit identischem Livewire-Aufruf.

In isolierten Chromium-Seiten in Hell und Dunkel wurden alle drei Buttons zwei Pixel breiter. Höhe, Icon-Größen und Farben blieben gleich. Tab erreichte jede Aktion einmal. Enter, Leertaste sowie Klicks auf Symbol und Text übergaben jeweils den bisherigen Aufruf einschließlich eines Dateipfads mit Apostroph.

## Scan-Aufrufe und übernommene Findings

In Workbench 0.29.16 erhält `openScanUsage` weiterhin den Index des erfassten Aufrufs, auch bei Index 0. Nur klassifizierbare Aufrufe zeigen den Button. Bei gespeicherter Entscheidung wechselt die Beschriftung zur Überprüfung. Übernommene Findings öffnen sich über ihre ID. Im Paket verbleiben 92 Gruppen, darunter 71 Paare aus genau zwei Buttons mit identischem Livewire-Aufruf.

In isolierten Chromium-Seiten in Hell und Dunkel blieben Breiten, Höhe (32 Pixel) und Symbolgrößen (20 und 24 Pixel) gleich. Tab erreichte jede Aktion einmal. Enter, Leertaste sowie Klicks auf Symbol und Text lösten jeweils ein Ereignis mit dem bisherigen Ziel aus.

## Belegte Positionen und vorbereitete Vorgänge

Seit Workbench 0.29.17 hat jedes Finding an derselben Position einen eigenen Button mit ID und Koordinate. Bei einem vorbereiteten Vorgang öffnet `openSourceRun` weiterhin den Lauf der jeweiligen Zeile. Der Quellcodevergleich bleibt separat erreichbar. Im Paket verbleiben 90 Gruppen, darunter 69 Paare aus genau zwei Buttons mit identischem Livewire-Aufruf.

In isolierten Chromium-Seiten in Hell und Dunkel wurde „Inspect finding“ zwei Pixel breiter. „Open prepared operation“ behielt seine Breite. Höhe und Symbolgrößen blieben gleich. Tab erreichte jede Aktion einmal. Enter, Leertaste sowie Klicks auf Symbol und Text lösten jeweils ein Ereignis mit dem bisherigen Ziel aus.

## Finding editor und Automatic workflow

Mit Workbench 0.29.18 sind alle 39 B1-Gruppen umgestellt. Im Paket verbleiben 88 Gruppen, darunter 67 Paare aus genau zwei Buttons mit identischem Livewire-Aufruf.

Jede verknüpfte Fundstelle hat einen Öffnen-Button mit einem Ordnersymbol. Der Test prüft auch die ID nach dem Seitenwechsel. Für `resumeAutomaticWorkflow` prüfen fünf Testfälle die Sichtbarkeit bei fehlendem Lauf, ausstehendem Scan sowie offenen, abgeschlossenen und blockierten Einträgen.

Im isolierten Chromium-Vergleich in Hell und Dunkel wurden beide Buttons zwei Pixel breiter. Die Höhe von 32 Pixeln und die Symbolgrößen von 20 und 24 Pixeln blieben gleich. Tab erreichte jede Aktion einmal. Enter, Leertaste sowie Klicks auf Symbol und Text lösten jeweils ein Ereignis mit dem bisherigen Ziel aus.

## Archivdetails

Mit Workbench 0.29.19 haben die Ansichten für entfernte Schlüssel, die archivierte Datei und den Vergleich jeweils einen Button. Nur die aktive Ansicht verwendet `filled` und `aria-pressed="true"`. Bei vollständig entfernten Dateien entfallen die entfernten Schlüssel als eigene Ansicht. Im Paket verbleiben 85 Gruppen, darunter 64 Paare aus genau zwei Buttons mit identischem Livewire-Aufruf.

In isolierten Chromium-Seiten in Hell und Dunkel blieben die Farben der aktiven und inaktiven Buttons auch beim Überfahren mit der Maus erhalten. Die Buttons bleiben 32 Pixel hoch und sind je nach Zustand ein bis zwei Pixel breiter. Die Korrektur von `size=5` zu `size-5` verkleinert das Dateisymbol von 24 auf 20 Pixel. Tab erreichte jede Aktion einmal. Enter, Leertaste sowie Klicks auf Symbol und Text lösten jeweils den bisherigen Aufruf aus.

## Aktive Findings in der Dateimigration

Seit Workbench 0.29.20 hat jede Zeile mit aktiven Findings einen Button für `openFileKeyFindings`. Die Zahl bleibt lokal formatiert, das `aria-label` nennt den jeweiligen Schlüssel. Bei null Findings steht weiterhin nur die Zahl. Im Paket verbleiben 84 Gruppen, darunter 63 Paare aus genau zwei Buttons mit identischem Livewire-Aufruf.

In isolierten Chromium-Seiten in Hell und Dunkel blieben Zahlenformat und Beschriftung auf Deutsch und Englisch erhalten. Der Button wurde zwei Pixel breiter. Tab erreichte ihn einmal. Enter, Leertaste sowie Klicks auf Symbol und Zahl lösten jeweils den bisherigen Aufruf aus, auch bei einem Schlüssel mit Apostroph und kaufmännischem Und.

## Vorschau im automatischen Workflow

Seit Workbench 0.29.21 gibt es pro Ergebnis mit Vorschau einen Button für `openAutomaticSourcePreview`. Ohne Vorschau entfällt die Aktion. Im Paket verbleiben 83 Gruppen, darunter 62 Paare aus genau zwei Buttons mit identischem Livewire-Aufruf.

In isolierten Chromium-Seiten in Hell und Dunkel blieben die linke Kante, die Hintergrundfarben der Variante `ghost` mit und ohne Mauszeiger sowie die Höhe von 32 Pixeln gleich. Der Button wurde einen Pixel breiter. Tab erreichte ihn einmal. Enter, Leertaste sowie Klicks auf Symbol und Text lösten jeweils den bisherigen Aufruf mit der Schlüssel-ID aus.

## Nutzungsentscheidungen in der Scan-Übersicht

Seit Workbench 0.29.22 öffnet ein einzelner Button die Nutzungsentscheidungen des jeweiligen Scans. Bei null Entscheidungen bleibt die Zahl ohne Button stehen. Im Paket verbleiben 82 Gruppen, darunter 61 Paare aus genau zwei Buttons mit identischem Livewire-Aufruf.

In isolierten Chromium-Seiten in Hell und Dunkel blieben Zahlenformat, zugängliche Beschriftung, Hover-Farbe und Symbolgröße von 24 Pixeln erhalten. Der Button wurde einen Pixel breiter. Tab erreichte ihn einmal. Enter, Leertaste sowie Klicks auf Symbol und Zahl lösten jeweils den bisherigen Aufruf mit Scan-ID und Kategorie aus.

## Konkurrierende Findings

Seit Workbench 0.29.23 öffnet `inspectCompetingSourceFinding` ein anderes, noch unbestätigtes Finding über einen einzelnen Button der Größe `xs`. Die bisherige Gruppe wertete `inset` nicht aus. Beim einzelnen Flux-Button würde es negative Außenabstände setzen und entfällt daher. Im Paket verbleiben 81 Gruppen, darunter 60 Paare aus genau zwei Buttons mit identischem Livewire-Aufruf.

In isolierten Chromium-Seiten in Hell und Dunkel blieben der Abstand zum Nachbarelement (8 Pixel), die Höhe (24 Pixel), die Symbolgröße (16 Pixel) und die Hover-Farbe erhalten. Der Button wurde zwei Pixel breiter. Tab erreichte ihn einmal. Enter, Leertaste sowie Klicks auf Symbol und Text lösten jeweils den bisherigen Aufruf mit der Finding-ID aus.

## Zurück zur Scan-Vorschau

Seit Workbench 0.29.24 hat `returnToScanPositions` im Quellcodevergleich nur einen Fokuspunkt. Der Button erscheint nur beim Einstieg über die Scan-Vorschau. In der Flex-Spalte des Callouts hält `self-start` den Button links auf seiner Inhaltsbreite. Im Paket verbleiben 80 Gruppen, darunter 59 Paare mit identischem Livewire-Aufruf.

In isolierten Chromium-Ansichten mit hellem und dunklem Farbschema blieben Höhe (32 px), oberer Abstand (12 px), Icon (20 px) und Hover-Farbe der Variante `ghost` erhalten. Mit der Trennlinie wuchs die Breite von 205 auf 206 px.

## Workflow status und Short track

Seit Workbench 0.29.25 haben `openWorkflowStatus` und `openShortTrack` im Finding-Editor je einen Fokuspunkt. Der Statusaufruf erhält weiterhin die ausgewählte Finding-ID. `canOpenShortTrack()` steuert die Sichtbarkeit des Kurzverfahrens. Im Paket verbleiben 78 Gruppen, darunter 57 Paare mit identischem Livewire-Aufruf.

In isolierten Chromium-Ansichten in Hell und Dunkel blieben die rechten Kanten, die Höhe (32 px), die Symbolgröße (20 px) und die Hover-Farben erhalten. Beide Buttons wurden zwei Pixel breiter. Enter, Leertaste und Klicks auf Symbol und Text lösten jeweils den bisherigen Aufruf aus.

## View matching findings

Seit Workbench 0.29.26 hat `openShared` im Finding-Editor einen Fokuspunkt. Ab zwei Fundstellen mit demselben Schlüssel zeigt der grüne Button deren Anzahl. Andernfalls erscheint er ab zwei Kandidaten in Blau ohne Zähler. Im Paket verbleiben 77 Gruppen, darunter 56 Paare mit identischem Livewire-Aufruf.

In isolierten Chromium-Ansichten in Hell und Dunkel blieben Beschriftung, Hover-Farbe, Höhe (32 px) und Symbolgröße (20 px) in beiden Varianten erhalten. Der Button wurde zwei Pixel breiter. Enter, Leertaste und Klicks auf Symbol und Text lösten jeweils den Aufruf mit der ausgewählten Finding-ID aus.

## Freigabe und Widerruf

Seit Workbench 0.29.27 haben `confirmReview(true)` und `confirmReview(false)` im Finding-Editor je einen Fokuspunkt. Der Widerruf erscheint weiterhin nur bei bestehender Freigabe. Der Freigabebutton nutzt die ganze Spaltenbreite. Sein Symbol bleibt links und der Text steht mittig im verbleibenden Platz. Im Paket verbleiben 75 Gruppen, darunter 54 Paare mit identischem Livewire-Aufruf.

In isolierten Chromium-Ansichten in Hell und Dunkel blieben Höhe (32 px), Symbolgröße (24 px) und Hover-Farben erhalten. Bei 320 px Spaltenbreite blieb die Freigabe 320 px breit, der Widerruf wuchs von 173 auf 175 px. Beide Tooltips öffneten sich mit Maus und Tab. Enter, Leertaste und Klicks auf Symbol und Text lösten jeweils den Aufruf mit dem bisherigen Argument aus.

## Sprachauswahl zur Veröffentlichung

Seit Workbench 0.29.28 hat `openPublicationSelection` im Finding-Editor einen Fokuspunkt. Die Sprachauswahl und die Review-Buttons teilen sich die Bedingung für aktive Findings. Der Playwright-Test erwartet einen eindeutigen Button. Im Paket verbleiben 74 Gruppen, darunter 53 Paare mit identischem Livewire-Aufruf.

In isolierten Chromium-Ansichten in Hell und Dunkel füllte der Button weiterhin die 320 px breite Testspalte aus. Die Höhe von 32 px, das 24 px große Symbol und die Hover-Farbe blieben erhalten. Der Tooltip öffnete sich mit Maus und Tab. Enter, Leertaste und Klicks auf Symbol und Text lösten jeweils den Aufruf zur Sprachauswahl aus.

## Vorgänger und Nachfolger

Seit Workbench 0.29.29 hat jede Finding-ID in der Historie einen Button mit einem Tooltip. Bei `icon-trailing` steht das Symbol hinter der Beschriftung. Die Komponente spiegelt auch den Abstand zum Trenner und den Innenabstand. Mehrere Paare stehen weiterhin zeilenweise untereinander. Im Paket verbleiben 72 Gruppen, darunter 51 Paare mit identischem Livewire-Aufruf.

In isolierten Chromium-Ansichten in Hell und Dunkel blieben die Höhe von 24 px, die 16 px großen Pfeile und die Hover-Farben erhalten. Bei fünfstelligen IDs blieb der Vorgänger gleich breit und der Nachfolger wurde einen Pixel breiter. Die Tooltips öffneten sich per Maus und Tab. Enter, Leertaste und Klicks auf Pfeil und ID lösten jeweils den Aufruf für die angezeigte Finding-ID aus.

## Auswahlaktionen in den Tabellenköpfen

Mit Workbench 0.29.30 sind alle 18 B2-Gruppen umgestellt. In `scalar-review` und `table-work-findings/header` teilen sich Symbol und Auswahlzähler einen Fokuspunkt. Ohne Auswahl entfällt die jeweilige Aktion. Bei der gemeinsamen Schlüsselzuordnung bestimmt `can_confirm` die Variante, Farbe und Pulsanimation. Die Art des Zielschlüssels bestimmt das Symbol und den Tooltip. Im Paket verbleiben 70 Gruppen, darunter 49 Paare mit identischem Livewire-Aufruf.

In isolierten Chromium-Ansichten in Hell und Dunkel blieben die Höhe von 24 px, die 16 px großen Symbole und die Tooltip-Texte erhalten. Bei zwei ausgewählten Einträgen änderte sich die Breite je nach Zustand um null bis drei Pixel. Maus und Tab öffneten den Tooltip. Enter, Leertaste und Klicks auf Symbol und Zahl lösten jeweils den bisherigen Aufruf aus.

## Confirm assignment

Seit Workbench 0.29.31 hat die Bestätigung der Schlüsselzuordnung einen Button. Bei unveränderter Zuordnung bleibt er gesperrt. Ohne Tooltip verhindert `:disabled-tooltip="false"` einen zusätzlichen Tabstopp. Bei Aktionen mit Tooltip bleibt die fokussierbare Hülle im gesperrten Zustand standardmäßig erhalten. Im Paket verbleiben 69 Gruppen, darunter 48 Paare mit identischem Livewire-Aufruf.

In isolierten Chromium-Seiten mit Livewire und verzögerten simulierten Antworten lösten Enter, Leertaste und Klicks auf Symbol und Text jeweils einen Aufruf von `assign` aus. Während der Anfrage blieben weitere Eingaben wirkungslos. Danach war der Button wieder bedienbar. Die Höhe blieb bei 32 px. Die Breite blieb im dunklen Modus gleich und nahm im hellen Modus um einen Pixel zu.

## Start automatic workflow

Seit Workbench 0.29.32 haben Symbol und Beschriftung einen gemeinsamen Fokuspunkt. Ohne Auswahl oder bei ausschließlich blockierten Schlüsseln bleibt der Button gesperrt. Ein ausführbarer Schlüssel genügt zum Start. Während der Startanfrage sperrt Livewire den Button über `wire:loading.attr` mit dem Ziel `startAutomaticWorkflow`. Im Paket verbleiben 68 Gruppen, darunter 47 Paare mit identischem Livewire-Aufruf.

In isolierten Chromium-Seiten mit verzögerten simulierten Livewire-Antworten lösten Enter, Leertaste und Klicks auf Symbol und Text jeweils genau eine Startanfrage aus. Weitere Eingaben während der Anfrage blieben wirkungslos. In Hell und Dunkel blieb der Button 40 px hoch und wurde zwei Pixel breiter.

## Bestätigung der ausgewählten Findings

Seit Workbench 0.29.33 hat `confirmLinkedCandidates` einen gemeinsamen Button für Symbol und Text. Alpine setzt `disabled` bei leerer Auswahl. Livewire setzt während der Bestätigung zusätzlich `inert`. So hebt das Ende der Anfrage die Sperre bei inzwischen leerer Auswahl nicht auf. Im Paket verbleiben 67 Gruppen, darunter 46 Paare mit identischem Livewire-Aufruf.

Der isolierte Chromium-Test für das Modal prüft die Einzel-, Gruppen- und Gesamtauswahl sowie eine Änderung während einer verzögerten Antwort. Die simulierte Anfrage enthielt nur die bestätigte ID. In Hell und Dunkel blieb die Höhe bei 32 px und die Breite nahm um zwei Pixel zu. Enter, Leertaste und Klicks auf Symbol und Text lösten jeweils eine Anfrage aus.

## Prepare publication preview

Seit Workbench 0.29.34 haben Symbol und Beschriftung der Veröffentlichungsvorschau einen gemeinsamen Fokuspunkt. Ohne ausgewählte Sprache bleibt der Button gesperrt. Während der Vorbereitung bindet Livewire die Sperre an `preparePublication`. Im Paket verbleiben 66 Gruppen, darunter 45 Paare mit identischem Livewire-Aufruf.

Der Livewire-Test prüft die Auswahl, das Abwählen der letzten Sprache und die erneute Auswahl. In isolierten Chromium-Seiten in Hell und Dunkel blieben Breite, Höhe (32 px), Symbolgröße (24 px) und Hover-Farbe erhalten. Enter, Leertaste sowie Klicks auf Symbol und Text lösten jeweils eine Vorschauanfrage aus. Weitere Eingaben während der simulierten Wartezeit blieben wirkungslos.

## Rückgabe und Freigabe im Review batch

Seit Workbench 0.29.35 haben Rückgabe und Freigabe jeweils einen Fokuspunkt. Beide Buttons verwenden `wire:target="decideReviewBatch"`, damit während einer laufenden Anfrage auch die andere Entscheidung gesperrt ist. Die Rückgabe übergibt `false`, die Freigabe `true`. Im Paket verbleiben 64 Gruppen, darunter 43 Paare mit identischem Livewire-Aufruf.

In isolierten Chromium-Seiten in Hell und Dunkel blieben die Höhe von 32 px, die 24 px großen Symbole und die Hover-Farben erhalten. Beide Buttons wurden einen Pixel breiter. Bei einer und zwei Revisionen lösten Enter, Leertaste sowie Klicks auf Symbol und Text jeweils eine Anfrage aus. Während der simulierten Wartezeit blieben beide Aktionen gesperrt.

## Confirm decision

Seit Workbench 0.29.36 teilen sich Symbol und Beschriftung der Review-Entscheidung einen Fokuspunkt. Bei Freigabe und Widerruf bleibt der Button ohne ausgewählte Sprache gesperrt. Livewire bindet die Ladesperre an `review`. Im Paket verbleiben 63 Gruppen, darunter 42 Paare mit identischem Livewire-Aufruf.

In isolierten Chromium-Seiten in Hell und Dunkel blieben Breite, Höhe (32 px), Symbolgröße (24 px) und Hover-Farbe erhalten. Enter, Leertaste sowie Klicks auf Symbol und Text lösten jeweils eine Anfrage aus. Während der simulierten Wartezeit blieben weitere Eingaben wirkungslos.

## Refresh storage summary

Seit Workbench 0.29.37 löst ein gemeinsamer Button `refreshScanStorage` aus. Im Testcase-Modus bleibt er gesperrt und wird per Tab übersprungen. Die Ladesperre gilt für die Aktualisierung der Speicherübersicht. Im Paket verbleiben 62 Gruppen, darunter 41 Paare mit identischem Livewire-Aufruf.

In isolierten Chromium-Ansichten in Hell und Dunkel blieben Höhe (32 px), Symbolgröße (20 px) und Hover-Farbe erhalten. Mit dem Standardabstand der Komponente wuchs die Breite von 237 auf 242 px. Klicks auf Symbol und Text, Enter und Leertaste lösten jeweils eine Aktion aus. Die simulierte Ladesperre verhinderte weitere Eingaben.

## Preview scan

Seit Workbench 0.29.38 haben Symbol und Text der Vorschau einen gemeinsamen Fokuspunkt. Flux bindet die Ladesperre an `startScanPreview`. Nach einer fertigen Vorschau lässt sich eine weitere Vorschau starten. Während des Speicherns verschwindet der Button. Im Paket verbleiben 61 Gruppen, darunter 40 Paare mit identischem Livewire-Aufruf.

In isolierten Chromium-Ansichten in Hell und Dunkel blieben Höhe (32 px), Symbolgröße (24 px) und Hover-Farbe erhalten. Die Breite stieg von 148 auf 150 px. Klicks auf Symbol und Text, Enter und Leertaste lösten jeweils eine Aktion aus. Die simulierte Ladesperre verhinderte weitere Eingaben.

## Save scan results to database

Seit Workbench 0.29.39 teilen sich Symbol und Text einen Fokuspunkt. Ohne Vorschau startet der Button `startScanAndSave`. Bei `preview_ready` und `changed` bestätigt er die vorliegende Vorschau mit `confirmScan`. Flux setzt das Ladeziel jeweils auf die aktive Aktion. Im Paket verbleiben 60 Gruppen, darunter 39 Paare mit identischem Livewire-Aufruf.

In isolierten Chromium-Ansichten in Hell und Dunkel blieben Höhe (32 px), Symbolgröße (24 px) und Hover-Farbe erhalten. Die Breite stieg von 267 auf 269 px. In beiden Zuständen lösten Klicks auf Symbol und Text, Enter und Leertaste jeweils eine Aktion aus. Die simulierte Ladesperre verhinderte weitere Eingaben.

## Workflow status in der Quellcodevorschau

Seit Workbench 0.29.40 teilen sich Symbol und Text einen Fokuspunkt. Die Einzelvorschau ruft `openWorkflowStatus` mit der Finding-ID auf, die Gruppenvorschau `openKeyWorkflowStatus` mit der Schlüssel-ID. Das Ladeziel folgt dem Aufruf. Im Paket verbleiben 59 Gruppen, darunter 38 Paare mit identischem Livewire-Aufruf.

In isolierten Chromium-Ansichten in Hell und Dunkel blieben Höhe (32 px), Symbolgröße (20 px) und Hover-Farbe erhalten. Die Breite sank von 183 auf 175 px. Klicks auf Symbol und Text, Enter und Leertaste lösten jeweils eine Aktion aus. Die simulierte Ladesperre verhinderte weitere Eingaben. Der Tooltip erschien bei Hover und Tab. Direkt nach dem Einblenden blieb der Fokus beim nächsten Tab sporadisch am Button. Nach 500 ms erreichte Tab in beiden Varianten das nächste Feld. Den offenen Fokuswechsel aus P8as.60 mit diesen beiden Zeitabständen weiter untersuchen.

## Workflow status im Quellcodevergleich

Seit Workbench 0.29.41 teilen sich Symbol und Text einen Fokuspunkt. Beim Wechsel von Finding #609 zu #711 im Test änderten sich Aufruf, Ladeziel und Tooltip auf die neue ID. Im Paket verbleiben 58 Gruppen, darunter 37 Paare mit identischem Livewire-Aufruf.

In isolierten Chromium-Ansichten in Hell und Dunkel blieben Höhe (32 px), Symbolgröße (20 px) und Hover-Farbe erhalten. Die Breite stieg von 169 auf 175 px. Klicks auf Symbol und Text, Enter und Leertaste lösten jeweils eine Aktion aus. Die simulierte Ladesperre verhinderte weitere Eingaben. Der Tooltip erschien bei Hover und Tab. Beim sofortigen zweiten Tab erreichte der Fokus in drei von vier Versuchen das nächste Feld, nach 500 ms in allen vier. Für P8as.60 den Fokusverlauf beim Öffnen des Popovers protokollieren.

## Open scan position preview

Seit Workbench 0.29.42 teilen sich Symbol und Text einen Fokuspunkt. Im Test öffnete `previewComparisonPositions` die Scan-Vorschau mit Finding #642 an erster Stelle. Beim Einstieg aus der Scan-Vorschau erscheint weiterhin nur die Rückkehraktion. Im Paket verbleiben 57 Gruppen, darunter 36 Paare mit identischem Livewire-Aufruf.

In isolierten Chromium-Ansichten in Hell und Dunkel blieben die rechte Ausrichtung, Höhe (32 px), Symbolgröße (20 px) und Hover-Farbe erhalten. Die Breite stieg von 370 auf 372 px. Klicks auf Symbol und Text, Enter und Leertaste lösten jeweils eine Aktion aus. Die simulierte Ladesperre verhinderte weitere Eingaben.

## Source replacement preview

Seit Workbench 0.29.43 teilen sich Symbol und Text einen Fokuspunkt. Im Test mit bestätigter Position zielten Aktion und Ladesperre auf `previewSelectedSource(99)`. Beim Einstieg über Source issues und bei ungeklärter Position blieb der Button ausgeblendet. Im Paket verbleiben 56 Gruppen, darunter 35 Paare mit identischem Livewire-Aufruf.

In isolierten Chromium-Ansichten in Hell und Dunkel blieben Höhe (40 px), Symbolgröße (20 px) und Hover-Farbe erhalten. Die Breite stieg von 274 auf 276 px. Der Tooltip erschien bei Hover und Tab. Klicks auf Symbol und Text, Enter und Leertaste lösten jeweils eine Aktion aus. Die simulierte Ladesperre verhinderte weitere Eingaben.

## Apply decision

Seit Workbench 0.29.44 teilen sich Symbol und Text einen Fokuspunkt. Bei einem und mehreren Treffern bleibt der Button bis zur gültigen Bestätigung gesperrt. Wird der Grund gelöscht oder die Zielposition gewechselt, ist eine erneute Bestätigung erforderlich. Im Paket verbleiben 55 Gruppen, darunter 34 Paare mit identischem Livewire-Aufruf.

In isolierten Chromium-Ansichten in Hell und Dunkel blieben Höhe (32 px), Symbolgröße (20 px) und Hover-Farbe erhalten. Die Breite stieg von 159 auf 161 px. Tab übersprang den gesperrten Button. Klicks auf Symbol und Text, Enter und Leertaste lösten im aktiven Zustand jeweils eine Aktion aus. Die simulierte Ladesperre verhinderte weitere Eingaben.

## Archive selected findings

Seit Workbench 0.29.45 teilen sich Symbol und Text einen Fokuspunkt. Alpine aktiviert die Archivierung erst bei gesetzter Bestätigung und einer Begründung mit 3 bis 2.000 Zeichen nach dem Entfernen äußerer Leerzeichen. Im Paket verbleiben 54 Gruppen, darunter 33 Paare mit identischem Livewire-Aufruf.

In isolierten Chromium-Ansichten in Hell und Dunkel blieben Höhe (32 px), Symbolgröße (20 px) und Hover-Farbe erhalten. Die Breite sank von 245 auf 237 px. Tab übersprang den gesperrten Button. Der Test prüfte beide Längengrenzen und fing Klicks auf Symbol und Text sowie Enter und Leertaste vor der Archivierung ab.

## Copy last segment

Seit Workbench 0.29.46 teilen sich Symbol und Text einen Fokuspunkt. Ohne vorgeschlagenen Schlüssel oder bei ungültigem Präfix bleibt der Button gesperrt. 14 Testfälle prüfen die Sperre und das übernommene Segment einschließlich automatisch erzeugter Suffixe. Im Paket verbleiben 53 Gruppen, darunter 32 Paare mit identischem Livewire-Aufruf.

In isolierten Chromium-Ansichten in Hell und Dunkel blieben Höhe (24 px), Symbolgröße (16 px) und Hover-Farbe erhalten. Die Breite stieg von 152 auf 153 px. Tab übersprang den gesperrten Button. Klicks auf Symbol und Text, Enter und Leertaste lösten jeweils eine Aktion aus, ohne das Formular abzusenden. Die simulierte Ladesperre verhinderte weitere Eingaben.

## Refresh source check

Seit Workbench 0.29.47 teilen sich Symbol und Text einen Fokuspunkt. Der Livewire-Test prüft den einmaligen Aufruf von `scanRequirementSummary(true)`. Meldet die erneute Prüfung keinen Scanbedarf mehr, verschwinden Hinweis und Button. Im Paket verbleiben 52 Gruppen, darunter 31 Paare mit identischem Livewire-Aufruf.

In isolierten Chromium-Ansichten in Hell und Dunkel blieben Höhe (32 px), Symbolgröße (20 px) und Hover-Farbe erhalten. Die Breite stieg von 206 auf 208 px. Der Tooltip erschien bei Hover und Tab. Klicks auf Symbol und Text, Enter und Leertaste lösten jeweils eine Aktion aus. Die simulierte Ladesperre verhinderte weitere Eingaben.

## Refresh results

Seit Workbench 0.29.48 nutzen beide Ansichten der Scan-Ergebnisse den gemeinsamen Aktionsbutton für `$refresh`. Der Livewire-Test prüft beide Einbindungen und das Nachladen eines gespeicherten Scans. Im Paket verbleiben 51 Gruppen, darunter 30 Paare mit identischem Livewire-Aufruf.

In Chromium war bei 390, 767, 768 und 1280 px in Hell und Dunkel jeweils genau ein Button sichtbar. Position, Größe (177 × 32 px), Symbolgröße (24 px) und Hover-Farbe blieben erhalten. Bei 390 und 1280 px lösten Klicks auf Symbol und Text, Enter und Leertaste jeweils eine Anfrage aus. Livewire sperrte den Button bis zur simulierten Antwort.

## Confirm closure

Seit Workbench 0.29.49 teilen sich Symbol und Text einen Fokuspunkt. Der Livewire-Test prüft mit einem simulierten Schreibdienst, dass der Vorgang ohne Begründung offen bleibt. Bei geschlossenem oder vollständig ausgeführtem Vorgang entfällt die Aktion. Im Paket verbleiben 50 Gruppen, darunter 29 Paare mit identischem Livewire-Aufruf.

In Chromium blieb der Button bei 390 und 1280 px in Hell und Dunkel rechtsbündig. Höhe (32 px), Symbolgröße (20 px) und Hover-Farbe blieben erhalten. Die Breite stieg von 166 auf 167 px. Klicks auf Symbol und Text, Enter und Leertaste lösten jeweils eine Anfrage aus. Bis zur simulierten Antwort verhinderte die Ladesperre weitere Anfragen.

## Confirm für abgeschlossene Vorgänge

Seit Workbench 0.29.50 teilen sich Symbol und Text einen Fokuspunkt. Nur der Benutzer, der den Vorgang gestartet hat, sieht nach vollständiger Ausführung die Aktion `acknowledgeSourceBatch`. Der Livewire-Test prüft auch den Hinweis auf den nächsten Scan und das Schließen des Modals. Im Paket verbleiben 49 Gruppen, darunter 28 Paare mit identischem Livewire-Aufruf.

In Chromium blieben bei 390 und 1280 px in Hell und Dunkel Höhe (32 px), Symbolgröße (20 px) und Hover-Farbe erhalten. Die Breite stieg von 111 auf 112 px. Klicks auf Symbol und Text, Enter und Leertaste lösten jeweils eine Anfrage aus. Bis zur simulierten Antwort verhinderte die Ladesperre weitere Anfragen.

## Submit saved drafts for review

Seit Workbench 0.29.51 prüft `canSubmit()` am gemeinsamen Button weiterhin die gespeicherten Revisionen, die Sprache und alle ausgewählten Varianten. Der Tooltip bleibt bei gesperrter Aktion per Tab und Maus erreichbar. Im Paket verbleiben 48 Gruppen, darunter 27 Paare mit identischem Livewire-Aufruf.

In Chromium bei 390 px in Dunkel und 1280 px in Hell blieb die Höhe bei 32 px. Die Breite stieg um 2 px. Änderungen am Ausgangs- oder Zieltext, ein Sprachwechsel und eine fehlende Variante sperrten die Aktion. Bei simuliertem Livewire-Zustand lösten Klicks auf Symbol und Text, Enter und Leertaste jeweils eine Aktion aus.

## Continue working

Seit Workbench 0.29.52 hat `resumeWork` in der Übersicht und im Tab In progress einen gemeinsamen Button. Ohne Finding bleibt er ohne zusätzlichen Tabstopp gesperrt. Abgeschlossene und archivierte Einträge zeigen den Workflow-Status, sofern keine Veröffentlichung oder Quellcode-Ersetzung offen ist. Im Paket verbleiben 47 Gruppen, darunter 26 Paare mit identischem Livewire-Aufruf.

In Chromium bei 390 px in Dunkel und 1280 px in Hell blieben Höhe (32 px) und Hover-Farbe gleich. Die Breite stieg von 180 auf 182 px. Tab erreichte die Aktion vom benachbarten Statusbutton aus. Klicks auf Pfeil und Text, Enter und Leertaste lösten bei simulierter Ladesperre jeweils eine Aktion aus.

## Run new scan im automatischen Workflow

Seit Workbench 0.29.53 rendert der Tab In progress bei `source_changed` oder `awaiting_scan` genau einen Button mit dem Livewire-Schlüssel `automatic-workflow-new-scan`. Während der Nachbearbeitung bleibt er gesperrt und erhält keinen Tabstopp. Im Paket verbleiben 46 Gruppen, darunter 25 Paare mit identischem Livewire-Aufruf.

In Chromium bei 390 px in Dunkel und 1280 px in Hell blieben Höhe (32 px) und Hover-Farbe gleich. Die Breite stieg von 154 auf 156 px. Klicks auf Symbol und Text, Enter und Leertaste lösten im isolierten Markup jeweils ein Klickereignis aus.

## Check selection

Seit Workbench 0.29.54 haben Symbol, Beschriftung und Auswahlzähler für `prepareAutomaticWorkflow` einen gemeinsamen Button. Ohne Auswahl bleibt er gesperrt und zeigt keinen Zähler. Der Livewire-Test prüft, dass nur Schlüssel der aktuellen Seite zählen und die Auswahl beim Seiten- oder Tabwechsel zurückgesetzt wird. Im Paket verbleiben 45 Gruppen, darunter 24 Paare mit identischem Livewire-Aufruf.

In Chromium bei 390 px in Dunkel und 1280 px in Hell blieben Höhe (32 px) und Hover-Farbe gleich. Bei drei ausgewählten Schlüsseln stieg die Breite von 190 auf 192 px. Klicks auf Symbol und Text, Enter und Leertaste lösten im isolierten Markup jeweils ein Klickereignis aus. Ohne Auswahl übersprang Tab den Button.

## Prepare selected revisions

Seit Workbench 0.29.55 hat die Sammelaktion im Tabellenkopf von Publication einen gemeinsamen Button. Ohne Auswahl zeigt er (0), bleibt neutral und ist gesperrt. Mit Auswahl wird er grün und zählt jede Revisions-ID einmal. Im Paket verbleiben 44 Gruppen, darunter 23 Paare mit identischem Livewire-Aufruf.

In Chromium bei 390 px in Dunkel und 1280 px in Hell blieben Höhe (32 px), Text- und Hintergrundfarben sowie die Hover-Farben erhalten. Die Breite stieg von 264 auf 265 px. Tab übersprang die gesperrte Aktion. Bei zwei ausgewählten Revisionen lösten Klicks auf Symbol und Text, Enter und Leertaste im isolierten Markup jeweils ein Klickereignis aus.

## Review und Publication

Workbench 0.29.56 bündelt „Prepare publication“, „Review revision“ und „Review selected revisions“. Der Tabellenkopf zählt eindeutige Revisionen. Bei Mehrfachauswahl bleiben Einzelaktionen außerhalb der Auswahl verfügbar. Die gesperrten Zeilenaktionen erklären im formatierten Tooltip, wie die Auswahl gemeinsam bearbeitet wird. Im Paket verbleiben 41 Gruppen, darunter 20 Paare mit identischem Livewire-Aufruf.

In Chromium bei 390 px in Dunkel und 1280 px in Hell blieben Höhe (32 px), Text-, Hintergrund- und Hover-Farben erhalten. Die beiden Review-Buttons wurden je 1 px breiter. Die Breite der Zeilenaktion in Publication blieb gleich. Tab erreichte die aktiven Buttons, die gesperrten Tooltip-Auslöser waren fokussierbar. Klicks auf Symbol und Text, Enter und Leertaste lösten im isolierten Markup jeweils ein Klickereignis aus.

## Sieben Aktionen für Quellcode-Ersetzungen

Workbench 0.29.57 bündelt Vorschau, Prüfung und Freigabe der Auswahl, den Vergleich im Prüfbericht sowie Scan, Vergleich und Vorschau in der Tabelle. Im Paket verbleiben 34 Gruppen, darunter 13 Paare mit identischem Livewire-Aufruf.

Beim Scan blieb zuvor `@js(...)` im gerenderten Alpine-Ausdruck stehen. Der Button reagierte im isolierten Browsercheck daher nicht auf die laufende Nachbearbeitung. Die Komponente erhält jetzt bei gesetztem Testtoken eine feste Sperre und sonst `followUpScanRunning`. Bei der Zeilenvorschau bleibt eine erkannte Verschiebung auch nach der Auswahl gesperrt.

In Chromium mit simulierten Zuständen bei 390 px in Dunkel und 1280 px in Hell blieben Höhe und Hover-Farben erhalten. Alle sieben Buttons wurden im Flex-Layout 2 px breiter. Tab, Klicks auf Symbol und Text, Enter und Leertaste wurden je Aktion geprüft. Beide gesperrten Zeilenaktionen behielten fokussierbare Tooltip-Auslöser.

## Vier Aktionen für Übersetzungsdateien

Workbench 0.29.58 bündelt das Öffnen und Bestätigen der Sortierung, die Prüfung der Eintragsentfernung und die Anzeige aktiver oder archivierter Fundstellen. Die Sortierbestätigung übernimmt mit `color=""` die Akzentfarbe der App. Ohne aktive oder archivierte Fundstellen bleibt die Anzeige gesperrt. Im Paket verbleiben 30 Gruppen, darunter neun Paare mit identischem Livewire-Aufruf.

In Chromium bei 390 px in Dunkel und 1280 px in Hell blieben Höhe, Hover- und Symbolfarben erhalten. Die Breite änderte sich um höchstens 2 px. Tab, Klicks auf Symbol und Text, Enter und Leertaste wurden im isolierten Markup geprüft. Bei simulierter Auswahl wurde die Prüfung der Entfernung erst mit aktivem Filter für ungenutzte Einträge und mindestens einem ausgewählten Schlüssel freigeschaltet.

## Fünf Aktionen in den Finding-Modals

Workbench 0.29.59 bündelt die Quellcode-Vorschau und die Prüfung der Schlüsselzuordnung im Editor, Prüfung und Bestätigung der gemeinsamen Zuordnung sowie das Kopieren des letzten Segments in Short track. Die Vorschau im Editor bleibt deaktiviert und behält ihr Fehlerziel. Für die gemeinsame Zuordnung gelten weiter eine nicht leere Auswahl und 3 bis 2000 Zeichen nach dem Trimmen. Im Paket verbleiben 25 Gruppen, darunter vier Paare mit identischem Livewire-Aufruf.

In isoliertem Chromium bei 390 px in Dunkel und 1280 px in Hell blieben Höhen, Farben und Sperren erhalten. Die Breiten nahmen um 1 bis 2 px zu. Tab übersprang gesperrte Aktionen. Bei aktiven Buttons erzeugten Klicks auf Symbol und Text, Enter und Leertaste jeweils ein Klickereignis.

- [x] [Shared findings](#shared-findings) aus dem Editor öffnen und auf schmalen Bildschirmen prüfen.

## Letzte vier B3-Gruppen

Workbench 0.29.60 bündelt die Archivauswahl, die Entscheidung zur Quellverwendung und den nächsten Schritt der normalen und der geteilten Timeline. Die Pfeile bleiben rechts bzw. links. Unter den 21 übrigen Gruppen gibt es keine mit genau zwei identischen `wire:click`-Aufrufen. Alle 114 Paare einschließlich der 49 B3-Gruppen sind umgestellt.

Im isolierten Chromium-Test bei 390 px in Dunkel und 1280 px in Hell blieben Höhen, Hover-Farben und Sperren erhalten. Die Breite änderte sich um maximal 2 px. Tab, Enter, Leertaste, Klicks auf Symbol und Text und beide Timeline-Tooltips wurden geprüft. Bei simulierter Entscheidung markiert Alpine die Aktion nur bei unveränderter Quelle, gültiger Auswahl und nicht leerer Begründung als bereit.

## Abschlussmessung

Verglichen wurden die Paketansichten aus `1c17f65a` und 0.29.60 mit demselben PHP-Code ohne lokale Layoutänderungen. Ein isolierter Pest-Lauf mit Livewire verwendete 50 feste Test-Findings, 25 pro Seite. Nach einem Aufwärmpaar folgten zehn Paare in wechselnder Reihenfolge. Gemessen wurden die dekodierten HTML-Fragmente, die Elemente im geparsten HTML und die Dauer des Livewire-Testaufrufs.

| Vorgang | Bytes vorher → nachher | Elemente vorher → nachher | Median vorher → nachher | schneller |
| --- | ---: | ---: | ---: | ---: |
| Seite 2 | 1.388.063 → 1.224.046 | 3.607 → 3.463 | 330,9 → 316,5 ms | 9/10 |
| Suche nach `Save` | 1.389.514 → 1.225.515 | 3.657 → 3.513 | 335,1 → 311,9 ms | 9/10 |
| Editor #11 | 284.003 → 255.563 | 843 → 821 | 71,3 → 68,9 ms | 8/10 |

Die Listen enthielten dieselben 25 IDs in derselben Reihenfolge. Die 13 vorgegebenen Zählerwerte wurden unverändert übertragen. Die HTML-Größe sank bei den Listen um rund 11,8 % und beim Editor um 10,0 %. Die Zeitbereiche überlappten. Datenzugriffe und Zähler waren simuliert. Die Messung erfasst weder PostgreSQL-Laufzeiten noch Netzwerk und Browser-Rendering und ist mit P8as.60 nur eingeschränkt vergleichbar.

## Fundstellen

Die Pfade beginnen unter `packages/gunreip/laravel-translation-workbench/resources/views/`. Für die erste Tabelle kommt `livewire/translation-workbench/` hinzu. Die Endung ist jeweils `.blade.php`. Jede Angabe nennt die Startzeile im genannten Commit und die Klasse.

| Ansicht | Zeile und Klasse |
| --- | --- |
| `modals/assignment-confirmation` | 112 B3 |
| `modals/assignment-reason` | 63 C |
| `modals/automatic-workflow-results` | 89 B2 |
| `modals/automatic-workflow` | 130 C, 146 B3 |
| `modals/change-reason` | 62 C |
| `modals/finding-editor` | 100 B2, 143 B2, 212 D, 242 D, 272 B3, 531 B3, 556 B2, 1213 E, 1256 A, 1289 A, 1374 B2, 1408 B2, 1441 B2, 1573 B1, 1708 B2, 1768 B2 |
| `modals/linked-candidates-accordion` | 101 C |
| `modals/linked-candidates` | 146 C, 162 B3 |
| `modals/publication-languages` | 48 B3 |
| `modals/publication-task` | 159 B1 |
| `modals/publication` | 463 B1, 483 C, 522 B1 |
| `modals/review-batch` | 134 B3, 155 B3 |
| `modals/revision-review` | 74 B3 |
| `modals/run-scan` | 126 B3, 354 B1, 388 B3, 409 B3 |
| `modals/scan-results` | 40 B1 |
| `modals/scan-usage` | 117 B1 |
| `modals/shared-assignment-confirmation` | 164 B3 |
| `modals/shared-findings` | 469 B3 |
| `modals/short-track` | 107 B3, 398 B1, 418 C, 533 B1, 553 C |
| `modals/source-comparison` | 56 B3, 186 B2, 206 B3, 231 B3, 697 A, 716 B3 |
| `modals/source-issue-archive` | 92 B3 |
| `modals/source-preview` | 29 B3, 281 B1 |
| `modals/source-run` | 213 B1, 253 B1, 280 E |
| `modals/translation-key` | 66 B3, 146 C |
| `modals/workflow-reason` | 85 C |
| `overview/index` | 65 A, 114 C, 155 B3 |
| `overview/publication-runs` | 80 B1 |
| `overview/scan-results` | 240 B2, 266 B1 |
| `overview/source-runs` | 96 B1 |
| `scan/captured-source` | 46 B1 |
| `scan/position-group` | 68 B2, 194 B1, 259 B1 |
| `scan/preserved-findings` | 47 B1 |
| `scan/results-table` | 323 B1, 343 B1, 361 B1, 379 B1, 398 B1 |
| `shared/linked-candidates` | 76 D |
| `shared/scan-refresh-button` | 1 B3 |
| `shared/source-batch-preview` | 225 B1, 244 B1, 264 B1 |
| `shared/source-batch-run` | 132 B1, 180 C, 232 B3, 268 B3 |
| `shared/source-position-inspect` | 3 B1 |
| `shared/submit-drafts` | 3 B3 |
| `shared/work-table` | 291 B3 |
| `tabs/completed/table` | 175 A |
| `tabs/findings/actions` | 3 A |
| `tabs/in-progress/automatic-workflow` | 4 C, 26 B3, 55 B1, 75 B3 |
| `tabs/publication/table` | 72 B3, 161 B3 |
| `tabs/published/table` | 215 B1, 243 B1 |
| `tabs/review/table` | 100 B3, 210 B3 |
| `tabs/source-issues/index` | 40 B3, 422 B1, 437 A |
| `tabs/source-replacement/group-check` | 69 B3 |
| `tabs/source-replacement/index` | 91 B3, 112 B3, 133 B3 |
| `tabs/source-replacement/table` | 35 B3, 460 B3, 491 B3 |
| `tabs/source-usage/decision-modal` | 92 B3 |
| `tabs/source-usage/table` | 144 A |
| `tabs/translation-files/archive` | 398 B1, 478 B2, 498 B2, 517 B2 |
| `tabs/translation-files/index` | 80 B3, 185 B3, 407 B3 |
| `tabs/translation-files/migration` | 148 B2 |
| `tabs/translation-files/packages` | 170 B1 |
| `tabs/translation-files/removal` | 140 C |
| `tabs/translation-files/table` | 246 B1, 266 B3, 292 B1, 311 B1 |
| `tabs/translations/table` | 174 E, 236 B1 |

### Weitere Paketansichten

| Ansicht | Zeile und Klasse |
| --- | --- |
| `components/ui/common/workflow-timeline` | 71 B3, 282 B3 |
| `livewire/entries/findings/scalar-review` | 285 B2 |
| `livewire/entries/findings/table-work-findings/header` | 165 B2 |
| `pages/tw-graph/partials/fail-summary` | 32 C |

## Sondergruppen

Mit Workbench 0.29.61 und TW-Graph 0.4.7 verwenden 132 der ursprünglich 135 Gruppen den gemeinsamen Aktionsbutton.

- Die sieben Formularaktionen behalten `type="submit"` und ihre jeweiligen Sperren. Der umgebende Formularhandler bleibt für das Absenden zuständig.
- Alpine steuert die Bestätigung von Veröffentlichung und Quellcode-Ersetzung, das erneute Laden der Findings und das Kopieren der TW-Graph-Fehlerübersicht. Die beiden Abbrechen-Aktionen und der Auslöser für die Workflow-Ergebnisse bleiben in ihren Flux-Modal-Komponenten. „Affected findings“ dient weiterhin nur als Tooltip-Auslöser.
- Für Vorgänger und Nachfolger enthält der Slot `trailing` die ID, für verknüpfte Kandidaten den rechten Pfeil. Alle drei Segmente gehören zu einem einzigen Fokusziel mit einem Livewire-Aufruf.
- Die drei verbleibenden Gruppen kombinieren eine Auswahl mit einem Symbol, einen gesperrten Vorgänger mit einem aktiven Nachfolger oder einen Sprachflaggen-Trigger mit Revisionsinformationen. Diese eigenen Strukturen bleiben erhalten.

Die isolierte Chromium-Prüfung bei 390 und 1280 Pixeln verwendete die gerenderten Blade-Blöcke mit Testdaten. Symbolklick, Enter und Leertaste lösten pro Formularaktion jeweils ein Submit-Ereignis aus. Geprüft wurden auch die Alpine-Sperren, das Ausblenden beim Nachladen, der Kopieraufruf und die drei nachgestellten Segmente. Die Messwerte oben beziehen sich weiterhin auf 0.29.60.

## Shared findings

In Workbench 0.29.62 fordert `openShared` einen vollständigen Renderdurchlauf an. Der Klick im Editor trägt die Livewire-Metadaten der Insel `findingEditor`. Ohne den vollständigen Durchlauf öffnete Flux das benachbarte Modal, dessen Inhalt außerhalb der Insel leer blieb. Das direkte Öffnen des Editors aus der Tabelle bleibt auf die Insel begrenzt.

Bei 390 px Fensterbreite benötigt das Modal jetzt 351 statt 819 px für seinen Inhalt. Nur die Tabelle scrollt horizontal. Die Zähler und die Beschriftung der Zuweisung können umbrechen. Im isolierten Chromium-Test bei 320, 390, 768, 1280 und 2000 px entsprachen Inhaltsbreite und sichtbare Breite des Dialogs einander. Mit aufgezeichneten Livewire-Testantworten öffnete ein Klick aus dem Editor zwei Zeilen. Escape ließ den Editor geöffnet.

## Weitere Dialoge aus dem Finding-Editor

Workbench 0.29.63 aktualisiert beim Öffnen eines Dialogs außerhalb der Insel `findingEditor` auch dessen Inhalt. Das gilt für Workflow-Status, Short Track, Schlüsselzuweisung, neuen Schlüssel, beide Begründungsdialoge, Quellcodevorschau, Freigabe und Widerruf, Sprachauswahl und Veröffentlichungsdetails. Freigabe und Widerruf verwenden denselben Dialog. Die Quellcodevorschau war bis einschließlich 0.29.63 im Editor deaktiviert.

Beim Ergänzen eines solchen Aufrufs nach erfolgreicher Prüfung des Zustands `forceRender()` aufrufen. Ein Livewire-Test mit `findingEditorIslandCall()` bildet die Metadaten des Editor-Klicks nach. Ein gewöhnlicher Testaufruf ohne diese Metadaten konnte den leeren Dialog verdecken. Die direkte Öffnung des Editors aus der Tabelle bleibt auf die Insel begrenzt.

Der isolierte Chromium-Test mit aufgezeichneten Livewire-Antworten bestätigte Inhalt und Rückkehr zum Editor per Escape für Workflow-Status, Short Track, Freigabe, Widerruf und Sprachauswahl. Die übrigen Aufrufe wurden serverseitig geprüft.

## Quellcodevorschau im Finding-Editor

Ab Workbench 0.29.64 öffnet „Inspect source replacement“ die Vorschau für das aktive Finding mit gespeicherter Schlüsselzuordnung. Ohne Schlüssel oder Verknüpfung und bei archivierten Findings entfällt der Button. Die Vorschau liest die konkrete Fundstelle. Eine Ersetzung erfordert weiterhin eine gesonderte Vorbereitung und Bestätigung.

Weicht die Auswahl vom gespeicherten Schlüssel einschließlich Namespace ab, sperren Editor und Server die Vorschau. Die gespeicherte Auswahl wiederherzustellen oder eine neue Zuordnung zu speichern gibt sie wieder frei. Der formatierte Tooltip erklärt den jeweiligen Zustand. Sein Livewire-Key berücksichtigt den Wechsel zwischen Button und fokussierbarer Hülle, damit Flux den Hinweis nach einem Wechsel am richtigen Element öffnet.

Im isolierten Chromium-Test mit Livewire-Testantworten wurden beide Tooltip-Zustände, die Rückkehr zur gespeicherten Auswahl und das Öffnen und Schließen der Vorschau geprüft.

## Gemeinsamer Workflow-Status

Seit Workbench 0.29.65 verwenden neun Tabellen und drei Dialoge `x-translation-workbench::ui.common.action-button-workflow`. Tabellen zeigen das Symbol, Dialoge mit `with-label` zusätzlich die Beschriftung über `ui.common.action-button`. Der formatierte Tooltip erklärt je nach `context` die Fundstelle, den Schlüssel, die Quellcodeverwendung oder die Vorschau. Die Sammelvorschau verwendet den Schlüsselkontext.

Die aufrufende View bestimmt weiterhin die Livewire-Aktion, die Sperren und die Farbe. Der Link zum Nachfolger im Workflow-Status bleibt eine eigene Aktion.

## Bestandsaufnahme der Icon-Buttons

Stand `caab9534`. Die 277 direkten `flux:button`-Tags im Paket enthalten auch beschriftete Aktionen, Gruppen und die internen Buttons der gemeinsamen Komponenten. Gezählt wird jede aktive Blade-Stelle einmal, unabhängig von Schleifen und Einbindungen. Die folgende Prüfung bezieht sich auf `resources/views/livewire/translation-workbench` und auf den Quelltext. Das tatsächliche Fokusverhalten muss im Browser geprüft werden.

- [x] 32 direkte Buttons gesichtet. Davon haben 13 sichtbaren Text oder eine ID. Vier weitere gehören zu den drei Sondergruppen unten.
- [x] Von den 15 übrigen Symbol- und Flaggenbuttons nutzen zwölf `ui.common.tooltip-content`. Drei verwenden einfache Flux-Tooltips. Die zwölf umfassen auch den Hinweis für nicht mehr verfügbare Quellen.

### Vorgeschlagene nächste Schritte

- [x] In `modals/shared-assignment-confirmation` die beiden Spaltenhinweise für Finding-ID und Zielschlüssel formatieren und den Symbolbuttons jeweils einen zugänglichen Namen geben. Öffnen per Klick und Tastatur prüfen.
- [x] In `modals/finding-editor` den Hinweis zum Leeren der Sprachvariante formatieren. Bei archivierten Findings soll der Hinweis erreichbar bleiben. Leeren darf weiterhin nur den Entwurf ändern.
- [x] In `tabs/findings/table` den fokussierbaren Hinweis auf eine fehlende Quelle aus dem mit `aria-hidden` ausgeblendeten Bereich holen und beschriften. Tastatur und Screenreader prüfen.
- [x] Für die Sprachflaggen in Review batch, Work table, Published und Translations einen gemeinsamen Auslöser prüfen. Die jeweiligen Revisionsdetails und Livewire-Keys erhalten.
- [x] [VS-Code-Links](#vs-code-links) in Findings, Source replacement und Publication mit `ui.common.vsc-link` verglichen.

### Sondergruppen

- [x] `tabs/translations/table` enthält vor der Flagge einen leeren Button mit identischem zugänglichem Namen. Prüfen, ob ein einzelner Flaggenbutton mit einem Tabstopp genügt.
- [x] In `modals/source-run` öffnen Pfeil und Nachfolger-ID über einen gemeinsamen Aktionsbutton das neue Finding. Die Vorgänger-ID bleibt gesperrt.
- [x] In `modals/finding-editor` steht das Kreissymbol als dekoratives Präfix direkt vor der Auswahl des Änderungsgrunds.

Seit Workbench 0.29.67 enthält das Paket keine `flux:button.group` mehr. Die drei Sondergruppen verwenden die Sprachflagge, den Aktionsbutton und das Flux-Eingabepräfix. Eine zusätzliche allgemeine Button-Komponente würde aktuell sehr unterschiedliche Aufgaben wie Navigation, Bearbeitung und reine Hinweise zusammenfassen.

## Sprachflaggen und Icon-Hinweise

Seit 0.29.66 bietet `ui.common.language-flag` pro Sprache einen fokussierbaren Auslöser ohne Button. Hover und Fokus öffnen den Hinweis ohne zusätzlichen Verzögerungstimer. Translations zeigt Sprache und gespeicherte Revisions-ID, Published zusätzlich den veröffentlichten Text. Review batch und Work table zeigen die Sprache. Die Datenabfragen bleiben unverändert.

Die beiden Spaltenhinweise der gemeinsamen Zuordnung sowie der Löschhinweis für Sprachvarianten sind formatiert. Der Hinweis bei fehlender Quelle hat einen zugänglichen Namen und liegt außerhalb von `aria-hidden`.

Der isolierte Chromium-Test bestätigte beide Revisionshinweise und den Fokuswechsel nach 500 ms Lesezeit. Bei Tab unmittelbar nach dem Einblenden trat der bekannte Fokuswechsel aus P8as.60 erneut auf. Eine Prüfung mit Screenreader steht aus.

## Fokuswechsel bei passiven Tooltips

BuergerFRS 0.6.2 behebt den schnellen Tab-Wechsel aus P8as.60 in der zentralen Flux-View. Bei sofortigem Tab konnte Flux beim Schließen eines Tooltips den Fokus auf den alten Auslöser zurücksetzen, bevor der verzögert registrierte Fokus-Listener aktiv war. Passive Hinweise schließen jetzt vor dem nativen Fokuswechsel. Tab, Umschalt+Tab, Escape und Fokusverlust brechen ausstehende Timer ab. Klickbare und interaktive Popover behalten ihre Fokussteuerung.

Der isolierte Chromium-Test `node tests/Js/tooltip-focus.browser.cjs` hält die Browseruhr während des ersten Wechsels an. Er prüft beide Richtungen, 500 ms Lesezeit, das Verlassen während der Verzögerung, Hover und das Schließen des klickbaren Hinweises mit Escape. Auch in der isolierten Translations-Tabelle erreichte Tab sofort die zweite Flagge und anschließend den Workflow-Button.

## VS-Code-Links

Am Stand `2a1dffc6` verwenden sieben Stellen in den aktuellen Workbench-Views sowie die Komponenten `path-preview` und `source-position-link` bereits `ui.common.vsc-link`. Drei Views bauen die WSL-URL selbst. Der isolierte Blade-Vergleich mit Leerzeichen, Raute und Umlaut im Pfad ergab fünf identische und zwei abweichende URLs.

| Ansicht | Ziel und Position | Zu erhaltende Besonderheiten |
| --- | --- | --- |
| Findings | Bei `9:4` identisch. Ohne Spalte endet die URL auf `:9`, ohne Zeile direkt auf dem Dateinamen. Die Komponente erzeugt dagegen `:9:1` bzw. `:1:1`. | Nur aktive Fundstellen mit Pfad verlinken. Der Tooltip zeigt die gekürzte Editor-URL. |
| Source replacement | Alle drei Positionen stimmen überein. Fehlende Angaben werden auf 1 gesetzt. | Warnung vor veralteter Scanposition und Pfadvorschau mit Suchmarkierungen erhalten. |
| Publication | Der absolute Sprachdateipfad aus `lang_path()` mit `:1:1` stimmt überein. Im Testbetrieb bestimmt die View den Sprachordner unter der Testwurzel. | Sprachdatei im Tooltip benennen und den Livewire-Key aus Lauf und Revision erhalten. |

- [x] Findings, Source replacement und Publication verwenden jetzt `ui.common.vsc-link`. Alle zehn direkten Aufrufe in `livewire/translation-workbench` nutzen damit dieselbe URL-Erzeugung.

Mit `optional-position` lässt Findings fehlende Positionsangaben weg. Ohne diese Option bleibt die Mindestposition `1:1`. Mit `preview-url` zeigt der Tooltip die gekürzte Zieladresse. Für eigene Pfadvorschauen steht der Standardslot zur Verfügung. Darin verhindern `:vsc="false"` und `:tooltip="false"` verschachtelte Links und Tooltips. Die aufrufende View bestimmt weiterhin, welche Sprachdatei geöffnet wird.

Zehn isoliert gerenderte Vergleichsfälle mit regulärer und separater Testwurzel bestätigten unveränderte Zieladressen, zugängliche Namen, Tooltip-Texte, Suchmarkierungen und Livewire-Keys. Die Tests prüfen außerdem das erneute Öffnen der Publication. Die interne Umstellung ändert das Produktverhalten nicht.

## Einzelaktionen und Datensatzauswahl

- [x] Workbench 0.29.68 nutzt den gemeinsamen Aktionsbutton für die Schlüsselzuordnung in Shared findings, die Positionsauswahl, beide Nachfolger-Links in Source issues, den Nachfolger im Workflow-Status, den Vergleich im Scan-Dialog, die Scan-Ergebnisse der automatischen Nachprüfung und die Entscheidung zur Quellverwendung. Die gewählte Position bleibt gesperrt.
- [x] Formatierte Tooltips erklären Vorgänger und Nachfolger im Editor, den Wechsel zur Historie in TW-Graph und das Kopieren von Code und Scan-Befehlen. Alpine führt das Kopieren über eine eigene Methode aus. Der Browsertest prüft beide Befehle mit simulierter Zwischenablage und kontrolliert, dass die Liste geöffnet bleibt.
- [x] TW-Graph 0.4.8 fasst in der Datensatzauswahl Symbol und Text für Laden, Zufallsauswahl und erneutes Laden zu jeweils einem Button zusammen. Nur Laden sendet das Formular ab. Alle drei Aktionen behalten die Ladesperre.
