# Verwendungsprüfung der Translation Workbench

[TODO 2 und 9](refactoring-roadmap.md) · [Einstiegspunkte](package-dependencies.md) · geprüft am 27.12.2026

**Ergebnis für 37 geprüfte Dateien** — 5 aktive Abhängigkeiten, 5 Audit-Werkzeuge, 4 Klassen mit ausschließlich nachgewiesener Testnutzung, 1 eingefrorene Referenz, 19 deaktivierte Einbindungen und 3 weitere Beispiele. Alle bleiben erhalten. Es gibt keine Löschfreigabe.

## Phase 9 · Gegenprüfung am 27.12.2026

Stand `af8dc776` einschließlich lokaler Arbeitskopie. Alle 37 Pfade existieren. Die erneute Suche nach Klassennamen und qualifizierten View-Namen mit und ohne Blade-Kommentare bestätigt die sechs Gruppen. Der zusätzliche Testtreffer für `samples` stammt aus der Messvariable `$samples` in [source-replacement-groups.php](../../tests/Integration/TranslationWorkbench/source-replacement-groups.php). Er lädt keine View.

Der [DocumentationViewResolver](../../packages/gunreip/laravel-translation-workbench/src/Support/TwGraph/Documentation/DocumentationViewResolver.php) kann nummerierte Views dynamisch ermitteln. Der Master verwendet ihn für seine Abschnitte. Ob der Master selbst von außen geladen wird, bleibt offen. Die drei Beispiele, elf deaktivierte Beispiel-Views und die vier nur durch Tests belegten Klassen bleiben bis zur gesonderten TW-Graph- und Paketprüfung erhalten. Drei Schlüssel der deaktivierten Beispiel-Views haben jeweils nur eine aktive Zuordnung.

### Vorschlag zur Freigabe

In [lazy-preview](../../packages/gunreip/laravel-translation-workbench/resources/views/livewire/raw-data/timeline-chains/lazy-preview.blade.php) und [graph-preview](../../packages/gunreip/laravel-translation-workbench/resources/views/livewire/raw-data/timeline-chains/graph-preview.blade.php) sind die folgenden fünf Includes auskommentiert. Aktiv sind die datengesteuerte Graph-Ansicht und die Datensatzdetails. Für die fünf alten Views wurde keine dynamische Einbindung im untersuchten Code gefunden. Externe Aufrufer sind damit nicht ausgeschlossen.

| View | Aktive Findings | Davon mit Key |
| --- | ---: | ---: |
| `canonical-focus` | 22 | 7 |
| `canonical-root` | 9 | 3 |
| `canonical-roots` | 10 | 3 |
| `graph-preview/tw-graph-authoring` | 16 | 0 |
| `samples` | 19 | 8 |
| Gesamt | 76 | 21 |

Lesender Abgleich mit dem aktiven lokalen Bestand. Jeder der 13 verschiedenen Schlüssel besitzt weitere aktive Findings außerhalb der fünf Views. Vor einer Löschung die externe Nutzung klären. Nach Freigabe auch die fünf kommentierten Includes und die ausschließlich von `canonical-focus` verwendeten Berechnungen von `$mainRelatedKeys`, `$mainEventSummary` und `$mainLangValueSummary` in `lazy-preview` entfernen. Die [Umstellungsdokumentation](../development/flux-table-umstellung.md) verlinkt frühere Tabellen. Verweise aktualisieren, die aktive Vorschau testen und vor dem Speichern die Scanvorschau mit dem dann aktuellen Bestand vergleichen.

Die drei übrigen deaktivierten Livewire-Views separat entscheiden. Für `pipeline-run-progress` liefert die Komponente noch Status und Aktualisierung. Für `source-line` existieren Filterzustand und SQL-Bedingung. Bei `shared-key-candidates` hält ein Kommentar die Entscheidung über die separate Inbox offen.

## Was die Suche ergeben hat

Die erste Suche überschrieb intern den Inhalt des [Paket-Renderers](../../packages/gunreip/laravel-translation-workbench/resources/views/components/ui/tw-graph.blade.php) mit der [gleichnamigen App-View](../../resources/views/components/ui/tw-graph.blade.php). Die korrigierte Suche verwendet getrennte Pfade. Damit bleiben neun PHP-Dateien und 23 Views ohne direkten Namenstreffer in der Anwendung. Die fünf korrigierten Einträge bleiben zur Nachvollziehbarkeit in der Tabelle.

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
| [resources/views/livewire/entries/findings/pipeline-run-progress.blade.php](../../packages/gunreip/laravel-translation-workbench/resources/views/livewire/entries/findings/pipeline-run-progress.blade.php) | 0 | Deaktiviert · entries/findings-table Z. 109 |
| [resources/views/livewire/entries/findings/shared-key-candidates.blade.php](../../packages/gunreip/laravel-translation-workbench/resources/views/livewire/entries/findings/shared-key-candidates.blade.php) | 1 | Deaktiviert · entries/findings-table Z. 387–390 nennt Work findings als Ersatz. Entscheidung zur Inbox offen |
| [resources/views/livewire/raw-data/filters/findings/source-line.blade.php](../../packages/gunreip/laravel-translation-workbench/resources/views/livewire/raw-data/filters/findings/source-line.blade.php) | 0 | Deaktiviert · raw-data/filters-findings Z. 25 |
| [resources/views/livewire/raw-data/timeline-chains/canonical-focus.blade.php](../../packages/gunreip/laravel-translation-workbench/resources/views/livewire/raw-data/timeline-chains/canonical-focus.blade.php) | 0 | Deaktiviert · lazy-preview Z. 18 |
| [resources/views/livewire/raw-data/timeline-chains/canonical-root.blade.php](../../packages/gunreip/laravel-translation-workbench/resources/views/livewire/raw-data/timeline-chains/canonical-root.blade.php) | 0 | Deaktiviert · lazy-preview Z. 15 |
| [resources/views/livewire/raw-data/timeline-chains/canonical-roots.blade.php](../../packages/gunreip/laravel-translation-workbench/resources/views/livewire/raw-data/timeline-chains/canonical-roots.blade.php) | 0 | Deaktiviert · lazy-preview Z. 16 |
| [resources/views/livewire/raw-data/timeline-chains/graph-preview/tw-graph-authoring.blade.php](../../packages/gunreip/laravel-translation-workbench/resources/views/livewire/raw-data/timeline-chains/graph-preview/tw-graph-authoring.blade.php) | 0 | Deaktiviert · graph-preview Z. 3 |
| [resources/views/livewire/raw-data/timeline-chains/samples.blade.php](../../packages/gunreip/laravel-translation-workbench/resources/views/livewire/raw-data/timeline-chains/samples.blade.php) | 52 | Deaktiviert · lazy-preview Z. 25 |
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
