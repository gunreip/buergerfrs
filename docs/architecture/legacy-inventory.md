# Verwendungsprüfung der Translation Workbench

[TODO 2 und 9](refactoring-roadmap.md) · [Einstiegspunkte](package-dependencies.md) · geprüft am 27.12.2026

**Ergebnis für 37 geprüfte Dateien** — 5 aktive Abhängigkeiten, 5 Audit-Werkzeuge, 4 Klassen mit ausschließlich nachgewiesener Testnutzung, 1 eingefrorene Referenz, 19 deaktivierte Einbindungen und 3 weitere Beispiele. Von den 19 deaktivierten Einbindungen wurden fünf Timeline-Views, der separate Raw-Data-Zeilenfilter und die Pipeline-Fortschrittsanzeige entfernt. 30 Dateien bleiben erhalten.

## Phase 9 · Gegenprüfung am 27.12.2026

Stand `af8dc776` einschließlich lokaler Arbeitskopie. Zu diesem Zeitpunkt existierten alle 37 Pfade. Die erneute Suche nach Klassennamen und qualifizierten View-Namen mit und ohne Blade-Kommentare bestätigt die sechs Gruppen. Der zusätzliche Testtreffer für `samples` stammt aus der Messvariable `$samples` in [source-replacement-groups.php](../../tests/Integration/TranslationWorkbench/source-replacement-groups.php). Er lädt keine View.

Der [DocumentationViewResolver](../../packages/gunreip/laravel-translation-workbench/src/Support/TwGraph/Documentation/DocumentationViewResolver.php) kann nummerierte Views dynamisch ermitteln. Der Master verwendet ihn für seine Abschnitte. Ob der Master selbst von außen geladen wird, bleibt offen. Die drei Beispiele, elf deaktivierte Beispiel-Views und die vier nur durch Tests belegten Klassen bleiben bis zur gesonderten TW-Graph- und Paketprüfung erhalten. Drei Schlüssel der deaktivierten Beispiel-Views haben jeweils nur eine aktive Zuordnung.

### Entfernte Timeline-Views

In [lazy-preview](../../packages/gunreip/laravel-translation-workbench/resources/views/livewire/raw-data/timeline-chains/lazy-preview.blade.php) und [graph-preview](../../packages/gunreip/laravel-translation-workbench/resources/views/livewire/raw-data/timeline-chains/graph-preview.blade.php) waren die folgenden fünf Includes auskommentiert. Aktiv sind die datengesteuerte Graph-Ansicht und die Datensatzdetails. Für die fünf entfernten Views wurde keine dynamische Einbindung im untersuchten Code gefunden. Externe Aufrufer sind damit nicht ausgeschlossen.

| View | Aktive Findings | Davon mit Key |
| --- | ---: | ---: |
| `canonical-focus` | 22 | 7 |
| `canonical-root` | 9 | 3 |
| `canonical-roots` | 10 | 3 |
| `graph-preview/tw-graph-authoring` | 16 | 0 |
| `samples` | 19 | 8 |
| Gesamt | 76 | 21 |

Lesender Abgleich mit dem aktiven lokalen Bestand. Jeder der 13 verschiedenen Schlüssel besitzt weitere aktive Findings außerhalb der fünf Views. Die Freigabe vom 27.12.2026 umfasste auch die fünf kommentierten Includes und die drei nur in `canonical-focus` benötigten Berechnungen in `lazy-preview`. Die Tabelle zeigt den Bestand vor der Entfernung bei `a77e4d6b`. [Scanvergleich](refactoring-roadmap.md#phase-9-scanvergleich)

## Phase 10.2.1 · Verbliebene Altbestände

Geprüft bei `72ba08bd` am 27.12.2026 nach dem gespeicherten Scan `052f9fd6-6a3d-4c1a-a577-6f6c8134cf2d`. Die 32 verbliebenen Pfade der Inventur wurden in einer lesenden Transaktion mit den aktiven Findings und offenen Key-Zuordnungen abgeglichen. Die drei folgenden Includes waren zum Prüfzeitpunkt auskommentiert. Externe Aufrufer lassen sich im Repository nicht ausschließen.

| Livewire-View | Aktiv | Mit Key | Empfehlung |
| --- | ---: | ---: | --- |
| `pipeline-run-progress` | 11 | 0 | Anzeige in Phase 10.2.2c entfernt. Hintergrundstart bleibt erhalten. |
| `shared-key-candidates` | 20 | 9 | Keine gleichwertige Abdeckung durch die Filter. Entscheidung über die Ansicht offen. |
| `source-line` | 2 | 1 | In Phase 10.2.2a entfernt. Key #1145 hat 18 weitere aktive Fundstellen. |

Keiner der zehn Keys würde seine letzte aktive Zuordnung verlieren. Die geringste Reserve hat #1798 mit einer weiteren Fundstelle in [cell-actions](../../packages/gunreip/laravel-translation-workbench/resources/views/livewire/entries/findings/table-work-findings/cell-actions.blade.php).

### Auswirkungen einer Entfernung

- **Pipeline.** In Phase 10.2.2c wurden die deaktivierte Fortschrittsanzeige, der auskommentierte Startbutton und die private Statusaufbereitung entfernt. Die [Altansicht](../../packages/gunreip/laravel-translation-workbench/src/Livewire/TranslationWorkbenchEntries.php) lädt beim Rendern keine Laufdaten samt Schritten mehr aus dem Tracker. Der [aktive Livewire-Alias](package-dependencies.md) führt zu `TranslationWorkbench`. Das Profiling ruft nur `findings()` auf.
  - „Last run“ liest weiterhin den JSON-Bericht über `pipelineRunReport()`. Der Hintergrundstart prüft selbst auf aktive Läufe. Öffentliche Aktionen und Prozessprüfung bleiben erhalten.
- **Inbox.** Die deaktivierte [Inbox](../../packages/gunreip/laravel-translation-workbench/resources/views/livewire/entries/findings/shared-key-candidates.blade.php) zeigt bis zu 100 gespeicherte offene Vorschläge für aktive Findings nach früheren Sammelentscheidungen. Die [Filter unter Work findings](../../packages/gunreip/laravel-translation-workbench/resources/views/livewire/entries/findings/table-work-filters.blade.php) ermitteln aktuell mehrfach vorkommende Literale mit unterschiedlichen Vorschlagsschlüsseln. [Vergleich der Finding-IDs](#vergleich-der-inbox-mit-work-findings).
- **Zeilennummer.** Der separate Filter entfällt. Alte Einstellungen für `findingsSourceLine` werden ignoriert. Der [Regressionstest](../../tests/Unit/TranslationWorkbench/RawDataFindingsTest.php) prüft, dass die Suche nach 42 die Zeile 42 und „Order 42“ findet, die Zeile 142 allein aber keinen Treffer liefert.

### Übrige 29 Pfade

Die elf deaktivierten Graph-Beispiele enthalten 555 aktive Findings mit acht Zuordnungen zu sieben Keys. Die einzigen aktiven Fundstellen von #1836 (`flow-for-test`, Finding #37293) sowie #1834 und #1833 (`flow-while-test`, Findings #37308 und #37309) liegen dort. Diese Beispiele im Scan behalten. Die drei weiteren Beispiele enthalten 40 aktive Findings mit einer Zuordnung. Die fünf aktiven Abhängigkeiten enthalten 15 Findings mit zwei Zuordnungen. Die fünf Werkzeuge, vier durch Tests belegten Klassen und die eingefrorene Referenz haben keine aktiven Findings. Ihre Nutzung ist in der Tabelle unten dokumentiert.

Zwei gezielte Läufe von [TranslationWorkflowTest](../../tests/Unit/TranslationWorkbench/TranslationWorkflowTest.php) prüften Pipeline-Berechtigungen, Refresh, unterbrochene Läufe sowie Shared-Vorschläge und Filter (10 Tests mit 53 Assertions und 14 Tests mit 121 Assertions). Sie prüfen keine Darstellung der drei deaktivierten Views. Der Scanumfang blieb unverändert. Keine weitere Entfernung freigegeben.

## Was die Suche ergeben hat

Die erste Suche überschrieb intern den Inhalt des [Paket-Renderers](../../packages/gunreip/laravel-translation-workbench/resources/views/components/ui/tw-graph.blade.php) mit der [gleichnamigen App-View](../../resources/views/components/ui/tw-graph.blade.php). Die korrigierte Suche verwendet getrennte Pfade. Damit blieben vor der Bereinigung neun PHP-Dateien und 23 Views ohne direkten Namenstreffer in der Anwendung. Die fünf korrigierten Einträge bleiben zur Nachvollziehbarkeit in der Tabelle.

- **Aktiv** bezeichnet Aufrufe im Paket-Renderer. [TwGraph::render()](../../packages/gunreip/laravel-translation-workbench/src/View/Components/TwGraph.php) lädt diese View.
- **Werkzeug** verweist auf [Audit-Skripte vom 15.10.2026](../audits/translation-workbench-2026-10-15). Diese wurden nur gelesen. Die vier Foundation-Klassen werden auch im [Workflow-Test](../../tests/Unit/TranslationWorkbench/TranslationWorkflowTest.php) verwendet.
- **Test** belegt einen Aufrufer unter [TwGraph](../../tests/Unit/TwGraph) oder [TranslationWorkbench](../../tests/Unit/TranslationWorkbench). Für diese Klassen vor einer Entfernung externe Verwendung und den Zweck der Tests klären.
- **Deaktiviert** bedeutet, dass die gefundene Einbindung in einem Blade-Kommentar steht. „Index“ meint die benachbarte `index.blade.php`. Die genannten Tests können die Ansicht direkt laden, ihre Existenz oder ihren Ausschluss prüfen.
- **Beispiel** umfasst auch den [Master-Graph](../../packages/gunreip/laravel-translation-workbench/resources/views/pages/tw-graph/samples/documentation/idea-to-paper/99-graph-master.blade.php). Er ruft den [Resolver](../../packages/gunreip/laravel-translation-workbench/src/Support/TwGraph/Documentation/DocumentationViewResolver.php) selbst auf. Das nummerierte Dateiformat allein belegt keinen Aufruf des Masters. Für ihn und `flow-decision` bleibt zu klären, ob sie künftig über die Oberfläche erreichbar sein sollen.

## Prüfverfahren

Ausgangspunkt waren die versionierten Paketpfade bei `a9e6434f`. Durchsucht wurden die lokalen PHP- und Blade-Inhalte des Pakets sowie `app`, `bootstrap`, `routes` und `resources/views` der App. Blade-Kommentare und eigenständige `//`-Kommentarzeilen wurden ausgeblendet. Gesucht wurden PHP-Kurznamen außerhalb der eigenen Datei sowie wörtliche View-Namen nach `translation-workbench::` einschließlich Komponenten- und Indexvarianten.

Die zweite Spalte zählt Dateien unter `tests` mit dem Basisnamen vor dem ersten Punkt als Teilzeichenfolge in PHP, Python, TypeScript und Shell. Kurze Namen können Zufallstreffer ergeben. Dynamische Referenzen können fehlen.

Zusätzlich wurden Namen und Dateistämme im Repository einschließlich Audit-Skripten und auskommentierten Aufrufen gesucht. Eine temporäre Pest-Prüfung mit `Tests\TestCase` hat jede der 14 unten gelisteten Views unter `pages/` in einem eigenen Test über `view($name)->render()` auf nichtleere Ausgabe geprüft. Alle 14 bestanden. Das prüft die direkte Darstellung unabhängig von der Tab-Auswahl. Die Prüfdatei wurde anschließend entfernt.

| Prüfpfad im Paket | Testdateien mit Namenstreffer | Verwendung und Beleg |
| --- | ---: | --- |
| [src/Foundation/TranslationWorkbenchOptionObservationTransition.php](../../packages/gunreip/laravel-translation-workbench/src/Foundation/TranslationWorkbenchOptionObservationTransition.php) | 1 | Werkzeug · preview-option-observation-transition.php und Workflow-Test Z. 3923 |
| [src/Foundation/TranslationWorkbenchOptionSourceConsolidation.php](../../packages/gunreip/laravel-translation-workbench/src/Foundation/TranslationWorkbenchOptionSourceConsolidation.php) | 1 | Werkzeug · consolidate-option-duplicates.php und Workflow-Test Z. 4022 |
| [src/Foundation/TranslationWorkbenchOptionSourceTransition.php](../../packages/gunreip/laravel-translation-workbench/src/Foundation/TranslationWorkbenchOptionSourceTransition.php) | 1 | Werkzeug · preview-option-source-transition.php und Workflow-Test Z. 3682 |
| [src/Foundation/TranslationWorkbenchRuntimeSuggestionRetirement.php](../../packages/gunreip/laravel-translation-workbench/src/Foundation/TranslationWorkbenchRuntimeSuggestionRetirement.php) | 1 | Werkzeug · retire-pending-runtime-links.php und Workflow-Test Z. 4458 |
| [src/Support/BaselineReviewCases.php](../../packages/gunreip/laravel-translation-workbench/src/Support/BaselineReviewCases.php) | 1 | Test · BaselineReviewCasesTest |
| [src/Support/KeyCorrectionApplication.php](../../packages/gunreip/laravel-translation-workbench/src/Support/KeyCorrectionApplication.php) | 0 | Werkzeug · rehearse-key-correction-application.php Z. 257, 376 |
| [src/Support/TwGraph/RenderContext.php](../../packages/gunreip/laravel-translation-workbench/src/Support/TwGraph/RenderContext.php) | 1 | Aktiv · Renderer Z. 40 ruft make() auf |
| [src/Support/TwGraphProtocol/GeometryBounds.php](../../packages/gunreip/laravel-translation-workbench/src/Support/TwGraphProtocol/GeometryBounds.php) | 1 | Test · GeometryBoundsTest |
| [src/Support/TwGraphProtocol/GeometryCache.php](../../packages/gunreip/laravel-translation-workbench/src/Support/TwGraphProtocol/GeometryCache.php) | 1 | Test · GeometryCacheTest |
| [src/Support/TwGraphProtocol/GeometryResolver.php](../../packages/gunreip/laravel-translation-workbench/src/Support/TwGraphProtocol/GeometryResolver.php) | 1 | Test · GeometryResolverTest |
| [resources/views/components/ui/tw-graph-protocol.blade.php](../../packages/gunreip/laravel-translation-workbench/resources/views/components/ui/tw-graph-protocol.blade.php) | 41 | Referenz · Renderer Z. 7–8 hält die frühere Implementierung ausdrücklich als Vergleich fest |
| [resources/views/components/ui/tw-graph/canvas-metrics.blade.php](../../packages/gunreip/laravel-translation-workbench/resources/views/components/ui/tw-graph/canvas-metrics.blade.php) | 0 | Aktiv · Renderer Z. 121 über view() |
| [resources/views/components/ui/tw-graph/layout-issues.blade.php](../../packages/gunreip/laravel-translation-workbench/resources/views/components/ui/tw-graph/layout-issues.blade.php) | 10 | Aktiv · Renderer Z. 135 bei Layoutproblemen |
| [resources/views/components/ui/tw-graph/line-jump-templates.blade.php](../../packages/gunreip/laravel-translation-workbench/resources/views/components/ui/tw-graph/line-jump-templates.blade.php) | 0 | Aktiv · Renderer Z. 85 |
| [resources/views/components/ui/tw-graph/return-colors.blade.php](../../packages/gunreip/laravel-translation-workbench/resources/views/components/ui/tw-graph/return-colors.blade.php) | 0 | Aktiv · Renderer Z. 86 |
| `resources/views/livewire/entries/findings/pipeline-run-progress.blade.php` | 0 | Entfernt in Phase 10.2.2c |
| [resources/views/livewire/entries/findings/shared-key-candidates.blade.php](../../packages/gunreip/laravel-translation-workbench/resources/views/livewire/entries/findings/shared-key-candidates.blade.php) | 1 | Deaktiviert · entries/findings-table nennt Work findings als Ersatz. Entscheidung zur Inbox offen |
| `resources/views/livewire/raw-data/filters/findings/source-line.blade.php` | 0 | Entfernt in Phase 10.2.2a |
| `resources/views/livewire/raw-data/timeline-chains/canonical-focus.blade.php` | 0 | Entfernt in Phase 9 |
| `resources/views/livewire/raw-data/timeline-chains/canonical-root.blade.php` | 0 | Entfernt in Phase 9 |
| `resources/views/livewire/raw-data/timeline-chains/canonical-roots.blade.php` | 0 | Entfernt in Phase 9 |
| `resources/views/livewire/raw-data/timeline-chains/graph-preview/tw-graph-authoring.blade.php` | 0 | Entfernt in Phase 9 |
| `resources/views/livewire/raw-data/timeline-chains/samples.blade.php` | 52 | Entfernt in Phase 9 |
| [resources/views/pages/tw-graph/samples/documentation/idea-to-paper/99-graph-master.blade.php](../../packages/gunreip/laravel-translation-workbench/resources/views/pages/tw-graph/samples/documentation/idea-to-paper/99-graph-master.blade.php) | 2 | Beispiel · DocumentationViewResolverTest Z. 70 und DocumentationSampleViewTest Z. 339 lesen den Quelltext. Einstieg ungeklärt |
| [resources/views/pages/tw-graph/samples/documentation/idea-to-paper/flow/async-await/flow-async-await-test.blade.php](../../packages/gunreip/laravel-translation-workbench/resources/views/pages/tw-graph/samples/documentation/idea-to-paper/flow/async-await/flow-async-await-test.blade.php) | 2 | Deaktiviert · Index Z. 123, AsyncAwaitViewTest |
| [resources/views/pages/tw-graph/samples/documentation/idea-to-paper/flow/break-continue/flow-break-test.blade.php](../../packages/gunreip/laravel-translation-workbench/resources/views/pages/tw-graph/samples/documentation/idea-to-paper/flow/break-continue/flow-break-test.blade.php) | 1 | Deaktiviert · Index Z. 93, BreakContinueViewTest |
| [resources/views/pages/tw-graph/samples/documentation/idea-to-paper/flow/break-continue/flow-continue-test.blade.php](../../packages/gunreip/laravel-translation-workbench/resources/views/pages/tw-graph/samples/documentation/idea-to-paper/flow/break-continue/flow-continue-test.blade.php) | 1 | Deaktiviert · Index Z. 63, BreakContinueViewTest |
| [resources/views/pages/tw-graph/samples/documentation/idea-to-paper/flow/callback/flow-callback-test.blade.php](../../packages/gunreip/laravel-translation-workbench/resources/views/pages/tw-graph/samples/documentation/idea-to-paper/flow/callback/flow-callback-test.blade.php) | 1 | Deaktiviert · Index Z. 35, CallbackViewTest |
| [resources/views/pages/tw-graph/samples/documentation/idea-to-paper/flow/for/flow-for-test.blade.php](../../packages/gunreip/laravel-translation-workbench/resources/views/pages/tw-graph/samples/documentation/idea-to-paper/flow/for/flow-for-test.blade.php) | 1 | Deaktiviert · Index Z. 86, ForViewTest |
| [resources/views/pages/tw-graph/samples/documentation/idea-to-paper/flow/function/flow-function-test.blade.php](../../packages/gunreip/laravel-translation-workbench/resources/views/pages/tw-graph/samples/documentation/idea-to-paper/flow/function/flow-function-test.blade.php) | 2 | Deaktiviert · Index Z. 59, FunctionViewTest |
| [resources/views/pages/tw-graph/samples/documentation/idea-to-paper/flow/if/flow-decision.blade.php](../../packages/gunreip/laravel-translation-workbench/resources/views/pages/tw-graph/samples/documentation/idea-to-paper/flow/if/flow-decision.blade.php) | 0 | Beispiel · strang-inventory.md verlinkt Codezeilen. Einstieg ungeklärt |
| [resources/views/pages/tw-graph/samples/documentation/idea-to-paper/flow/if/flow-if-nested-test.blade.php](../../packages/gunreip/laravel-translation-workbench/resources/views/pages/tw-graph/samples/documentation/idea-to-paper/flow/if/flow-if-nested-test.blade.php) | 5 | Deaktiviert · Index Z. 123, RootIdentifierViewTest |
| [resources/views/pages/tw-graph/samples/documentation/idea-to-paper/flow/switch-case/flow-switch-case-test.blade.php](../../packages/gunreip/laravel-translation-workbench/resources/views/pages/tw-graph/samples/documentation/idea-to-paper/flow/switch-case/flow-switch-case-test.blade.php) | 5 | Deaktiviert · Index Z. 115, SwitchCaseActionSequenceViewTest |
| [resources/views/pages/tw-graph/samples/documentation/idea-to-paper/flow/throw/flow-throw-test.blade.php](../../packages/gunreip/laravel-translation-workbench/resources/views/pages/tw-graph/samples/documentation/idea-to-paper/flow/throw/flow-throw-test.blade.php) | 1 | Deaktiviert · Index Z. 91, ThrowViewTest |
| [resources/views/pages/tw-graph/samples/documentation/idea-to-paper/flow/while/flow-while-test.blade.php](../../packages/gunreip/laravel-translation-workbench/resources/views/pages/tw-graph/samples/documentation/idea-to-paper/flow/while/flow-while-test.blade.php) | 3 | Deaktiviert · Index Z. 81, WhileViewTest |
| [resources/views/pages/tw-graph/samples/documentation/idea-to-paper/overview/overview-flow.blade.php](../../packages/gunreip/laravel-translation-workbench/resources/views/pages/tw-graph/samples/documentation/idea-to-paper/overview/overview-flow.blade.php) | 0 | Deaktiviert · Index Z. 5, laut Kommentar für später aufbewahrt |
| [resources/views/pages/tw-graph/samples/documentation/project-roadmap/05-hardcopys.blade.php](../../packages/gunreip/laravel-translation-workbench/resources/views/pages/tw-graph/samples/documentation/project-roadmap/05-hardcopys.blade.php) | 1 | Beispiel · DocumentationSampleViewTest Z. 287 prüft den Ausschluss aus dem Roadmap-Index |

## Prüflauf am 26.12.2026

`composer test -- tests/Unit/TwGraph tests/Unit/TranslationWorkbench/TranslationWorkflowTest.php tests/Unit/TranslationWorkbench/BaselineReviewCasesTest.php` ergab 2.739 bestandene Tests und einen Timeout eines PHP-Unterprozesses in `ReturnViewTest.php`. Bei der separaten Wiederholung mit `composer test -- tests/Unit/TwGraph/ReturnViewTest.php` bestanden alle 37 Tests mit unverändertem Fünf-Sekunden-Limit. Die Ursache des einmaligen Timeouts ist offen.


## Vergleich der Inbox mit Work findings

27.12.2026 · Isolierter SQLite-Vergleich mit der [Testfunktion sharedSuggestionFixture](../../tests/Unit/TranslationWorkbench/TranslationWorkflowTest.php) und zwei weiteren Dateien mit demselben neuen Literal. Die IDs gelten nur für diesen Versuch. #1 und #2 wurden gemeinsam bearbeitet. #3 kam später mit demselben Text hinzu. Für #4 und #5 gab es keine frühere gemeinsame Entscheidung.

| Zustand | Inbox | Shared candidates open | Shared candidates done |
| --- | --- | --- | --- |
| Vor der Erkennung | leer | 3, 4, 5 | 1, 2 |
| Nach der Erkennung | 3 | 3, 4, 5 | 1, 2 |
| Nach Stilllegung von #1 und #2 | 3 | 4, 5 | leer |
| Nach erneuter Erkennung | leer | 4, 5 | leer |

Die Inbox kann zwischen zwei Erkennungsläufen veraltete Vorschläge zeigen. Der Filter allein liefert weder den früheren gemeinsamen Schlüssel noch Konfidenz und Anzahl der zugehörigen Reviews. [Raw Data](../../packages/gunreip/laravel-translation-workbench/src/Livewire/TranslationWorkbenchRawDataNew.php) führt die Kandidatentabelle mit eigenen Filtern. Die Inbox bündelt diese Werte mit Quellpfad und Aktionen für Review und Timeline.

Empfehlung für D3 · Die deaktivierte Ansicht und ihre private Datenaufbereitung separat zur Entfernung freigeben, sofern diese kombinierte Ansicht entbehrlich ist. Kandidatentabelle, Erkennungsbefehl, Aktualisierung, Historie und Raw Data erhalten. Die aktive Workbench bleibt außerhalb dieses Schritts.
