# Paketstruktur heute

[TODO](refactoring-roadmap.md) · [Inventur](package-inventory.md) · [Zielbild](package-structure-target.md)

| Pfad | Dateien | Inhalt |
| --- | ---: | --- |
| `src` | 311 | Support 95, Foundation 60, Generation 58, Livewire 32, Console 26, Models 22, Scanner 14, View 2, Jobs 1, Provider 1 |
| `resources` | 1.426 | Views 1.416, CSS 4, Bilder 2, dev 2, ui-state 2 |
| `database` | 62 | 47 Migrationen und 15 Generationsdateien |
| `docs` | 23 | Davon 19 unter TW-Graph |
| `config` | 4 | Konfiguration |
| Paketwurzel | 2 | `AGENTS.md` und `composer.json` |

## Orientierung für UI-Arbeiten

Von 1.416 Dateien unter `resources/views` sind 813 Blade-Views. `pages` enthält 897 Dateien, davon 896 unter `tw-graph` einschließlich 882 Dateien in `samples/documentation`. Unter `components` liegen 106 Dateien, darunter 30 in `ui/common` und 71 in `ui/tw-graph`.

`livewire` enthält 413 Dateien. Davon liegen 190 in `raw-data`, 109 in `translation-workbench`, 69 in `entries`, 34 in `workflow`, sieben in `tw-graph` und vier direkt im Verzeichnis. Die 109 Workbench-Views verteilen sich auf `tabs` (46), `modals` (28), `shared` (20), `scan` (7), `overview` (6) und `page` (2).

## Größere Dateien im Arbeitsbaum

| Datei | Zeilen |
| --- | ---: |
| `src/Livewire/TranslationWorkbenchEntries.php` | 11.069 |
| `src/Livewire/TranslationWorkbenchRawData.php` | 5.877 |
| `resources/views/livewire/workflow/target-ui.blade.php` | 5.184 |
| `src/Support/TwGraph/DataDriven/TimelineChainGraphData/RenderPreviewBuilder.php` | 4.114 |
| `src/Livewire/TranslationWorkbench.php` | 3.412 |
| `src/Generation/GenerationEditor.php` | 2.575 |

Vor dem Aufteilen die [Aufrufer](package-dependencies.md) und die fachlich zusammengehörenden Aktionen prüfen. Tests liegen auch außerhalb des Pakets. `tests/Unit/TranslationWorkbench` enthält 65 Dateien, `tests/Unit/TwGraph` 114 und `tests/Integration/TranslationWorkbench` 22.
