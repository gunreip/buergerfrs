# Prüfliste für mögliche Altlasten

[TODO 2](refactoring-roadmap.md) · [Bekannte Abhängigkeiten](package-dependencies.md)

**Stand 26.12.2026** — 10 PHP-Dateien und 27 Blade-Views ohne direkten Namenstreffer in der statischen Suche. Für keine Datei ist die Entfernung freigegeben. Bei der Einzelprüfung jede Zeile um Nutzungsart, belegten Aufrufer oder Test und Entscheidung ergänzen.

## Bereits bekannte Hinweise

- `TranslationWorkbenchOptionObservationTransition` kommt im [Workflow-Test](../../tests/Unit/TranslationWorkbench/TranslationWorkflowTest.php) vor. Für `GeometryResolver` gibt es einen [eigenen Test](../../tests/Unit/TwGraph/GeometryResolverTest.php).
- Der [DocumentationViewResolver](../../packages/gunreip/laravel-translation-workbench/src/Support/TwGraph/Documentation/DocumentationViewResolver.php) sucht nach `[0-9][0-9]-*.blade.php` und behandelt den Canvas gesondert. [Resolver-Test](../../tests/Unit/TwGraph/DocumentationViewResolverTest.php) für `99-graph-master` prüfen.
- Unter `resources/views/livewire/translation-workbench` hatten alle 109 Views einen statischen Treffer. Ein Treffer allein belegt keine Erreichbarkeit zur Laufzeit.

## Suchverfahren

Ausgangspunkt waren die versionierten Paketpfade bei `a9e6434f`. Durchsucht wurden die lokalen PHP- und Blade-Inhalte des Pakets sowie `app`, `bootstrap`, `routes` und `resources/views` der App. Blade-Kommentare und eigenständige `//`-Kommentarzeilen wurden ausgeblendet. Gesucht wurden PHP-Kurznamen außerhalb der eigenen Datei sowie wörtliche View-Namen nach `translation-workbench::` einschließlich Komponenten- und Indexvarianten.

Die zweite Spalte zählt Dateien unter `tests` mit dem Basisnamen vor dem ersten Punkt als Teilzeichenfolge in PHP, Python, TypeScript und Shell. Kurze Namen können Zufallstreffer ergeben. Dynamische Referenzen können fehlen.

| Prüfpfad im Paket | Testdateien mit Namenstreffer |
| --- | ---: |
| [src/Foundation/TranslationWorkbenchOptionObservationTransition.php](../../packages/gunreip/laravel-translation-workbench/src/Foundation/TranslationWorkbenchOptionObservationTransition.php) | 1 |
| [src/Foundation/TranslationWorkbenchOptionSourceConsolidation.php](../../packages/gunreip/laravel-translation-workbench/src/Foundation/TranslationWorkbenchOptionSourceConsolidation.php) | 1 |
| [src/Foundation/TranslationWorkbenchOptionSourceTransition.php](../../packages/gunreip/laravel-translation-workbench/src/Foundation/TranslationWorkbenchOptionSourceTransition.php) | 1 |
| [src/Foundation/TranslationWorkbenchRuntimeSuggestionRetirement.php](../../packages/gunreip/laravel-translation-workbench/src/Foundation/TranslationWorkbenchRuntimeSuggestionRetirement.php) | 1 |
| [src/Support/BaselineReviewCases.php](../../packages/gunreip/laravel-translation-workbench/src/Support/BaselineReviewCases.php) | 1 |
| [src/Support/KeyCorrectionApplication.php](../../packages/gunreip/laravel-translation-workbench/src/Support/KeyCorrectionApplication.php) | 0 |
| [src/Support/TwGraph/RenderContext.php](../../packages/gunreip/laravel-translation-workbench/src/Support/TwGraph/RenderContext.php) | 1 |
| [src/Support/TwGraphProtocol/GeometryBounds.php](../../packages/gunreip/laravel-translation-workbench/src/Support/TwGraphProtocol/GeometryBounds.php) | 1 |
| [src/Support/TwGraphProtocol/GeometryCache.php](../../packages/gunreip/laravel-translation-workbench/src/Support/TwGraphProtocol/GeometryCache.php) | 1 |
| [src/Support/TwGraphProtocol/GeometryResolver.php](../../packages/gunreip/laravel-translation-workbench/src/Support/TwGraphProtocol/GeometryResolver.php) | 1 |
| [resources/views/components/ui/tw-graph-protocol.blade.php](../../packages/gunreip/laravel-translation-workbench/resources/views/components/ui/tw-graph-protocol.blade.php) | 41 |
| [resources/views/components/ui/tw-graph/canvas-metrics.blade.php](../../packages/gunreip/laravel-translation-workbench/resources/views/components/ui/tw-graph/canvas-metrics.blade.php) | 0 |
| [resources/views/components/ui/tw-graph/layout-issues.blade.php](../../packages/gunreip/laravel-translation-workbench/resources/views/components/ui/tw-graph/layout-issues.blade.php) | 10 |
| [resources/views/components/ui/tw-graph/line-jump-templates.blade.php](../../packages/gunreip/laravel-translation-workbench/resources/views/components/ui/tw-graph/line-jump-templates.blade.php) | 0 |
| [resources/views/components/ui/tw-graph/return-colors.blade.php](../../packages/gunreip/laravel-translation-workbench/resources/views/components/ui/tw-graph/return-colors.blade.php) | 0 |
| [resources/views/livewire/entries/findings/pipeline-run-progress.blade.php](../../packages/gunreip/laravel-translation-workbench/resources/views/livewire/entries/findings/pipeline-run-progress.blade.php) | 0 |
| [resources/views/livewire/entries/findings/shared-key-candidates.blade.php](../../packages/gunreip/laravel-translation-workbench/resources/views/livewire/entries/findings/shared-key-candidates.blade.php) | 1 |
| [resources/views/livewire/raw-data/filters/findings/source-line.blade.php](../../packages/gunreip/laravel-translation-workbench/resources/views/livewire/raw-data/filters/findings/source-line.blade.php) | 0 |
| [resources/views/livewire/raw-data/timeline-chains/canonical-focus.blade.php](../../packages/gunreip/laravel-translation-workbench/resources/views/livewire/raw-data/timeline-chains/canonical-focus.blade.php) | 0 |
| [resources/views/livewire/raw-data/timeline-chains/canonical-root.blade.php](../../packages/gunreip/laravel-translation-workbench/resources/views/livewire/raw-data/timeline-chains/canonical-root.blade.php) | 0 |
| [resources/views/livewire/raw-data/timeline-chains/canonical-roots.blade.php](../../packages/gunreip/laravel-translation-workbench/resources/views/livewire/raw-data/timeline-chains/canonical-roots.blade.php) | 0 |
| [resources/views/livewire/raw-data/timeline-chains/graph-preview/tw-graph-authoring.blade.php](../../packages/gunreip/laravel-translation-workbench/resources/views/livewire/raw-data/timeline-chains/graph-preview/tw-graph-authoring.blade.php) | 0 |
| [resources/views/livewire/raw-data/timeline-chains/samples.blade.php](../../packages/gunreip/laravel-translation-workbench/resources/views/livewire/raw-data/timeline-chains/samples.blade.php) | 51 |
| [resources/views/pages/tw-graph/samples/documentation/idea-to-paper/99-graph-master.blade.php](../../packages/gunreip/laravel-translation-workbench/resources/views/pages/tw-graph/samples/documentation/idea-to-paper/99-graph-master.blade.php) | 2 |
| [resources/views/pages/tw-graph/samples/documentation/idea-to-paper/flow/async-await/flow-async-await-test.blade.php](../../packages/gunreip/laravel-translation-workbench/resources/views/pages/tw-graph/samples/documentation/idea-to-paper/flow/async-await/flow-async-await-test.blade.php) | 2 |
| [resources/views/pages/tw-graph/samples/documentation/idea-to-paper/flow/break-continue/flow-break-test.blade.php](../../packages/gunreip/laravel-translation-workbench/resources/views/pages/tw-graph/samples/documentation/idea-to-paper/flow/break-continue/flow-break-test.blade.php) | 1 |
| [resources/views/pages/tw-graph/samples/documentation/idea-to-paper/flow/break-continue/flow-continue-test.blade.php](../../packages/gunreip/laravel-translation-workbench/resources/views/pages/tw-graph/samples/documentation/idea-to-paper/flow/break-continue/flow-continue-test.blade.php) | 1 |
| [resources/views/pages/tw-graph/samples/documentation/idea-to-paper/flow/callback/flow-callback-test.blade.php](../../packages/gunreip/laravel-translation-workbench/resources/views/pages/tw-graph/samples/documentation/idea-to-paper/flow/callback/flow-callback-test.blade.php) | 1 |
| [resources/views/pages/tw-graph/samples/documentation/idea-to-paper/flow/for/flow-for-test.blade.php](../../packages/gunreip/laravel-translation-workbench/resources/views/pages/tw-graph/samples/documentation/idea-to-paper/flow/for/flow-for-test.blade.php) | 1 |
| [resources/views/pages/tw-graph/samples/documentation/idea-to-paper/flow/function/flow-function-test.blade.php](../../packages/gunreip/laravel-translation-workbench/resources/views/pages/tw-graph/samples/documentation/idea-to-paper/flow/function/flow-function-test.blade.php) | 2 |
| [resources/views/pages/tw-graph/samples/documentation/idea-to-paper/flow/if/flow-decision.blade.php](../../packages/gunreip/laravel-translation-workbench/resources/views/pages/tw-graph/samples/documentation/idea-to-paper/flow/if/flow-decision.blade.php) | 0 |
| [resources/views/pages/tw-graph/samples/documentation/idea-to-paper/flow/if/flow-if-nested-test.blade.php](../../packages/gunreip/laravel-translation-workbench/resources/views/pages/tw-graph/samples/documentation/idea-to-paper/flow/if/flow-if-nested-test.blade.php) | 5 |
| [resources/views/pages/tw-graph/samples/documentation/idea-to-paper/flow/switch-case/flow-switch-case-test.blade.php](../../packages/gunreip/laravel-translation-workbench/resources/views/pages/tw-graph/samples/documentation/idea-to-paper/flow/switch-case/flow-switch-case-test.blade.php) | 5 |
| [resources/views/pages/tw-graph/samples/documentation/idea-to-paper/flow/throw/flow-throw-test.blade.php](../../packages/gunreip/laravel-translation-workbench/resources/views/pages/tw-graph/samples/documentation/idea-to-paper/flow/throw/flow-throw-test.blade.php) | 1 |
| [resources/views/pages/tw-graph/samples/documentation/idea-to-paper/flow/while/flow-while-test.blade.php](../../packages/gunreip/laravel-translation-workbench/resources/views/pages/tw-graph/samples/documentation/idea-to-paper/flow/while/flow-while-test.blade.php) | 3 |
| [resources/views/pages/tw-graph/samples/documentation/idea-to-paper/overview/overview-flow.blade.php](../../packages/gunreip/laravel-translation-workbench/resources/views/pages/tw-graph/samples/documentation/idea-to-paper/overview/overview-flow.blade.php) | 0 |
| [resources/views/pages/tw-graph/samples/documentation/project-roadmap/05-hardcopys.blade.php](../../packages/gunreip/laravel-translation-workbench/resources/views/pages/tw-graph/samples/documentation/project-roadmap/05-hardcopys.blade.php) | 1 |
