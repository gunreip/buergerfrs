# Mögliches Zielbild

[TODO](refactoring-roadmap.md) · [Ist-Struktur](package-structure-current.md) · [Offene Entscheidungen](refactoring-decisions.md)

Stand 26.12.2026. Die Dateiaufteilung für Findings ist vereinbart. Die weiteren Bereiche sind Vorschläge. Vor einer Verschiebung den Pfadversuch aus Phase 4 abschließen.

## Blade

Den vorhandenen Einstieg `resources/views/livewire/translation-workbench` beibehalten. Als Pilot einen Tab mit Filter und Tabelle wählen.

| Ort | Regel für den Pilot |
| --- | --- |
| `tabs/<name>/` | `index.blade.php` als Einstieg. Filter, Tabelle und Aktionen bei Bedarf als `filters`, `table` und `actions` daneben. |
| `modals/<name>/` | Größere Modals mit ihren eigenen Teilansichten bündeln. Kleine Modals als einzelne Datei belassen. |
| `shared/` | Wiederverwendete Workbench-Elemente nach `actions`, `badges`, `filters`, `selectors` und `tables` ordnen, sobald mehrere Aufrufer belegt sind. |
| `resources/views/components/ui/common/` | Allgemeine Komponenten ohne fachliche Workbench-Abhängigkeit, etwa formatierte Tooltips. |

Bei Tooltip-Änderungen den tatsächlich sichtbaren Auslöser prüfen. Ein Flux-Toggle mit `display: contents` braucht einen messbaren Anker. Bei Button-Gruppen jeden Auslöser separat prüfen.

### Pilot Findings

Der Tab eignet sich als Vorlage, weil die drei wichtigsten Dateien schon am vorgesehenen Ort liegen. [tabs/index.blade.php](../../packages/gunreip/laravel-translation-workbench/resources/views/livewire/translation-workbench/tabs/index.blade.php#L284) lädt [findings/index.blade.php](../../packages/gunreip/laravel-translation-workbench/resources/views/livewire/translation-workbench/tabs/findings/index.blade.php). Dieser Einstieg bindet Filter und Tabelle ein.

| Heute | Vorschlag für D1 |
| --- | --- |
| `filters.blade.php` bindet ID, Suche, Status, Archiv, Zuordnung und Seitengröße. | Zusammenlassen und die Livewire-Bindungen beibehalten. |
| `table.blade.php` enthält in Zeilen 1–24 die Aktionsleiste, danach Tabelle und Zeilenaktionen. | Nur die Leiste als `findings/actions.blade.php` ausgliedern und vor der Tabelle im Einstieg laden. Zeilenaktionen bleiben an der Zeile. |
| `shared/scan-actions.blade.php` wird in Findings und Overview verwendet. | Bestehenden gemeinsamen Pfad erhalten. Weitere Unterordner erst bei konkretem Ordnungsbedarf einführen. |

Für die Abnahme zwischen `shared_candidates` und einem anderen Status wechseln. Nur bei `shared_candidates` dürfen beide Teile der Button-Gruppe `openLinkedCandidates` auslösen. Scan-Aktionen an beiden Aufruforten, Kompaktansicht, Sortierung und Finding-Editor prüfen. Auch ein ausgelagerter Block ändert Quellpositionen und benötigt deshalb den Vergleich aus Phase 4.

**Nach dem [Pfadversuch](refactoring-decisions.md#pfadversuch-findings)** ist die Einbindung über den Index zurückgestellt. Bei der getesteten Alternative bleibt der Übersetzungsaufruf in der Tabelle. Die Wahl der Einbindung ist Teil von D2.

## PHP

- `src/Livewire/{Workbench,RawData,Settings,Concerns}` für Komponenten und gemeinsame UI-Logik. Bestehende Aliase beim Pilot erhalten.
- `src/Domain` nach fachlicher Verantwortung gliedern. Kandidaten sind `Scanning`, `Findings`, `KeyAssignment`, `Translations`, `Review`, `Publication`, `SourceReplacement`, `SourceUsage`, `TranslationFiles` und `AutomaticWorkflow`. Nur Bereiche mit konkretem Bedarf anlegen.
- `src/Console/Commands` für Artisan-Einstiege. Signaturen und Pipeline-Aufrufe erhalten.
- `src/Support/Legacy` nur für abgegrenzte Übergangslösungen mit dokumentiertem Ablösekriterium.

## Optionale Trennung

Für `packages/gunreip/laravel-tw-graph` zuerst Resolver, Assets, Routen, Datenzugriffe und Tests zuordnen. Ein Adapter für die Workbench-Historie könnte in der Workbench bleiben. Scanbereiche für App, Workbench, Graph, Beispiele und Altbestand unabhängig von der Paketgrenze entscheiden.
