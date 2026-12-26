# Mögliches Zielbild

[TODO](refactoring-roadmap.md) · [Ist-Struktur](package-structure-current.md) · [Offene Entscheidungen](refactoring-decisions.md)

Diskussionsstand vom 26.12.2026. Vor einer Verschiebung den Pfadversuch aus Phase 4 abschließen.

## Blade

Den vorhandenen Einstieg `resources/views/livewire/translation-workbench` beibehalten. Als Pilot einen Tab mit Filter und Tabelle wählen.

| Ort | Regel für den Pilot |
| --- | --- |
| `tabs/<name>/` | `index.blade.php` als Einstieg. Filter, Tabelle und Aktionen bei Bedarf als `filters`, `table` und `actions` daneben. |
| `modals/<name>/` | Größere Modals mit ihren eigenen Teilansichten bündeln. Kleine Modals als einzelne Datei belassen. |
| `shared/` | Wiederverwendete Workbench-Elemente nach `actions`, `badges`, `filters`, `selectors` und `tables` ordnen, sobald mehrere Aufrufer belegt sind. |
| `resources/views/components/ui/common/` | Allgemeine Komponenten ohne fachliche Workbench-Abhängigkeit, etwa formatierte Tooltips. |

Bei Tooltip-Änderungen den tatsächlich sichtbaren Auslöser prüfen. Ein Flux-Toggle mit `display: contents` braucht einen messbaren Anker. Bei Button-Gruppen jeden Auslöser separat prüfen.

## PHP

- `src/Livewire/{Workbench,RawData,Settings,Concerns}` für Komponenten und gemeinsame UI-Logik. Bestehende Aliase beim Pilot erhalten.
- `src/Domain` nach fachlicher Verantwortung gliedern. Kandidaten sind `Scanning`, `Findings`, `KeyAssignment`, `Translations`, `Review`, `Publication`, `SourceReplacement`, `SourceUsage`, `TranslationFiles` und `AutomaticWorkflow`. Nur Bereiche mit konkretem Bedarf anlegen.
- `src/Console/Commands` für Artisan-Einstiege. Signaturen und Pipeline-Aufrufe erhalten.
- `src/Support/Legacy` nur für abgegrenzte Übergangslösungen mit dokumentiertem Ablösekriterium.

## Optionale Trennung

Für `packages/gunreip/laravel-tw-graph` zuerst Resolver, Assets, Routen, Datenzugriffe und Tests zuordnen. Ein Adapter für die Workbench-Historie könnte in der Workbench bleiben. Scanbereiche für App, Workbench, Graph, Beispiele und Altbestand unabhängig von der Paketgrenze entscheiden.
