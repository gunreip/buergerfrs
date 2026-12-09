# Protokoll zur Flux-Tabellenumstellung

Das Inventar erfasst aktive `<flux:table>`-Aufrufe in den Projekt-Views einschließlich der TW-Graph-Beispiele. Auskommentierte Tabellen zählen nicht mit. Die Zeilennummern unter den Dateilinks beziehen sich auf den jeweiligen Stand der Arbeitskopie.

`app-table-scrollbar` gehört an `container:class` der Tabelle. `app-table-header-rounded` gehört an den vorhandenen `flux:table.columns`-Header. Höhenbegrenzungen, Overflow-Klassen, Sticky-Header, Paginierung und Blade-Kommentare bleiben erhalten. Abweichende Header-Farben behalten ihren bisherigen Farbwert.

| Bereich | Dateien | Tabellen |
| --- | ---: | ---: |
| Translation Workbench | 34 | 37 |
| BuergerFRS | 26 | 27 |
| Übrige Paket-Views | 42 | 67 |
| TW-Graph-Beispiele | 222 | 568 |
| Gesamt | 324 | 699 |

Eine abgehakte Tabelle wurde im Quellcode umgestellt. Die Layoutprüfung ist separat dokumentiert. Bei Tabellen ohne `flux:table.columns` bleibt der vorhandene Aufbau erhalten.

## Prüfungen und Sonderfälle

- [x] Alle 322 Blade-Dateien kompiliert und auf PHP-Syntax geprüft.
- [x] Mit gerenderten Flux-Testtabellen in Chromium bei 440 und 1280 px geprüft. Die Stichprobe deckt vertikales und horizontales Scrollen, Sticky-Header, abgerundete Ecken, einen Header mit eigener Hintergrundfarbe und eine Tabelle ohne Header ab.
- [x] Direkte Wrapper mit `overflow-hidden` oder automatischem Overflow behalten ihre Begrenzung. In diesen Wrappern liegt der Scrollbar-Abstand innerhalb des Wrappers, damit die Leiste an der Kante sichtbar bleibt.
- [x] In **Source issues** die vorhandene Schreibweise `max-h120` zu `max-h-120` korrigiert, damit die Höhenbegrenzung greift.
- [x] Vite-Build und Markdown-Prüfung abgeschlossen. Im breiteren Pest-Lauf waren 80 von 81 Tests erfolgreich. Der Workflow-Dokumentationstest findet zwei Befehlsnamen bereits auf dem Ausgangscommit nicht.
- [x] Alte `mr-3`-Abstände für die Scrollbar aus den letzten Spalten entfernt. Die Scan-Übersicht und die Admin-Übersetzungsliste auf das gemeinsame Layout umgestellt.
- [ ] Visuelle Einzelprüfung aller 699 Tabellen in ihren jeweiligen Seiten. Die Umstellungshäkchen unten stehen für die Quellcodeänderung. Die Browserprüfung oben ist eine Stichprobe.

## Translation Workbench

### [livewire/translation-workbench/modals/finding-editor.blade.php](../../packages/gunreip/laravel-translation-workbench/resources/views/livewire/translation-workbench/modals/finding-editor.blade.php)

- [x] Tabelle 1, Zeile 1428
- [x] Tabelle 2, Zeile 1544

### [livewire/translation-workbench/modals/publication-task.blade.php](../../packages/gunreip/laravel-translation-workbench/resources/views/livewire/translation-workbench/modals/publication-task.blade.php)

- [x] Tabelle 1, Zeile 38

### [livewire/translation-workbench/modals/publication.blade.php](../../packages/gunreip/laravel-translation-workbench/resources/views/livewire/translation-workbench/modals/publication.blade.php)

- [x] Tabelle 1, Zeile 139

### [livewire/translation-workbench/modals/review-batch.blade.php](../../packages/gunreip/laravel-translation-workbench/resources/views/livewire/translation-workbench/modals/review-batch.blade.php)

- [x] Tabelle 1, Zeile 35

### [livewire/translation-workbench/modals/run-scan.blade.php](../../packages/gunreip/laravel-translation-workbench/resources/views/livewire/translation-workbench/modals/run-scan.blade.php)

- [x] Tabelle 1, Zeile 265

### [livewire/translation-workbench/modals/shared-assignment-confirmation.blade.php](../../packages/gunreip/laravel-translation-workbench/resources/views/livewire/translation-workbench/modals/shared-assignment-confirmation.blade.php)

- [x] Tabelle 1, Zeile 42

### [livewire/translation-workbench/modals/shared-findings.blade.php](../../packages/gunreip/laravel-translation-workbench/resources/views/livewire/translation-workbench/modals/shared-findings.blade.php)

- [x] Tabelle 1, Zeile 134

### [livewire/translation-workbench/modals/source-preview.blade.php](../../packages/gunreip/laravel-translation-workbench/resources/views/livewire/translation-workbench/modals/source-preview.blade.php)

- [x] Tabelle 1, Zeile 133

### [livewire/translation-workbench/modals/source-run.blade.php](../../packages/gunreip/laravel-translation-workbench/resources/views/livewire/translation-workbench/modals/source-run.blade.php)

- [x] Tabelle 1, Zeile 119

### [livewire/translation-workbench/overview/publication-runs.blade.php](../../packages/gunreip/laravel-translation-workbench/resources/views/livewire/translation-workbench/overview/publication-runs.blade.php)

- [x] Tabelle 1, Zeile 19

### [livewire/translation-workbench/overview/scan-results.blade.php](../../packages/gunreip/laravel-translation-workbench/resources/views/livewire/translation-workbench/overview/scan-results.blade.php)

- [x] Tabelle 1, Zeile 90

### [livewire/translation-workbench/overview/source-runs.blade.php](../../packages/gunreip/laravel-translation-workbench/resources/views/livewire/translation-workbench/overview/source-runs.blade.php)

- [x] Tabelle 1, Zeile 17

### [livewire/translation-workbench/scan/preserved-findings.blade.php](../../packages/gunreip/laravel-translation-workbench/resources/views/livewire/translation-workbench/scan/preserved-findings.blade.php)

- [x] Tabelle 1, Zeile 11

### [livewire/translation-workbench/scan/results-table.blade.php](../../packages/gunreip/laravel-translation-workbench/resources/views/livewire/translation-workbench/scan/results-table.blade.php)

- [x] Tabelle 1, Zeile 187

### [livewire/translation-workbench/shared/source-batch-preview.blade.php](../../packages/gunreip/laravel-translation-workbench/resources/views/livewire/translation-workbench/shared/source-batch-preview.blade.php)

- [x] Tabelle 1, Zeile 20

### [livewire/translation-workbench/shared/source-batch-run.blade.php](../../packages/gunreip/laravel-translation-workbench/resources/views/livewire/translation-workbench/shared/source-batch-run.blade.php)

- [x] Tabelle 1, Zeile 69

### [livewire/translation-workbench/shared/work-table.blade.php](../../packages/gunreip/laravel-translation-workbench/resources/views/livewire/translation-workbench/shared/work-table.blade.php)

- [x] Tabelle 1, Zeile 14

### [livewire/translation-workbench/tabs/completed/table.blade.php](../../packages/gunreip/laravel-translation-workbench/resources/views/livewire/translation-workbench/tabs/completed/table.blade.php)

- [x] Tabelle 1, Zeile 6

### [livewire/translation-workbench/tabs/findings/table.blade.php](../../packages/gunreip/laravel-translation-workbench/resources/views/livewire/translation-workbench/tabs/findings/table.blade.php)

- [x] Tabelle 1, Zeile 6 · Vor Beginn bereits umgestellt

### [livewire/translation-workbench/tabs/publication/table.blade.php](../../packages/gunreip/laravel-translation-workbench/resources/views/livewire/translation-workbench/tabs/publication/table.blade.php)

- [x] Tabelle 1, Zeile 7

### [livewire/translation-workbench/tabs/published/table.blade.php](../../packages/gunreip/laravel-translation-workbench/resources/views/livewire/translation-workbench/tabs/published/table.blade.php)

- [x] Tabelle 1, Zeile 2

### [livewire/translation-workbench/tabs/review/table.blade.php](../../packages/gunreip/laravel-translation-workbench/resources/views/livewire/translation-workbench/tabs/review/table.blade.php)

- [x] Tabelle 1, Zeile 7

### [livewire/translation-workbench/tabs/source-issues/index.blade.php](../../packages/gunreip/laravel-translation-workbench/resources/views/livewire/translation-workbench/tabs/source-issues/index.blade.php)

- [x] Tabelle 1, Zeile 47

### [livewire/translation-workbench/tabs/source-replacement/group-check.blade.php](../../packages/gunreip/laravel-translation-workbench/resources/views/livewire/translation-workbench/tabs/source-replacement/group-check.blade.php)

- [x] Tabelle 1, Zeile 25

### [livewire/translation-workbench/tabs/source-replacement/table.blade.php](../../packages/gunreip/laravel-translation-workbench/resources/views/livewire/translation-workbench/tabs/source-replacement/table.blade.php)

- [x] Tabelle 1, Zeile 59

### [livewire/translation-workbench/tabs/source-usage/observed-values-table.blade.php](../../packages/gunreip/laravel-translation-workbench/resources/views/livewire/translation-workbench/tabs/source-usage/observed-values-table.blade.php)

- [x] Tabelle 1, Zeile 2

### [livewire/translation-workbench/tabs/source-usage/table.blade.php](../../packages/gunreip/laravel-translation-workbench/resources/views/livewire/translation-workbench/tabs/source-usage/table.blade.php)

- [x] Tabelle 1, Zeile 2 · Vor Beginn bereits umgestellt

### [livewire/translation-workbench/tabs/translation-files/archive.blade.php](../../packages/gunreip/laravel-translation-workbench/resources/views/livewire/translation-workbench/tabs/translation-files/archive.blade.php)

- [x] Tabelle 1, Zeile 182
- [x] Tabelle 2, Zeile 556 · Vor Beginn bereits umgestellt

### [livewire/translation-workbench/tabs/translation-files/index.blade.php](../../packages/gunreip/laravel-translation-workbench/resources/views/livewire/translation-workbench/tabs/translation-files/index.blade.php)

- [x] Tabelle 1, Zeile 243

### [livewire/translation-workbench/tabs/translation-files/migration.blade.php](../../packages/gunreip/laravel-translation-workbench/resources/views/livewire/translation-workbench/tabs/translation-files/migration.blade.php)

- [x] Tabelle 1, Zeile 80

### [livewire/translation-workbench/tabs/translation-files/packages.blade.php](../../packages/gunreip/laravel-translation-workbench/resources/views/livewire/translation-workbench/tabs/translation-files/packages.blade.php)

- [x] Tabelle 1, Zeile 75
- [x] Tabelle 2, Zeile 301

### [livewire/translation-workbench/tabs/translation-files/summary.blade.php](../../packages/gunreip/laravel-translation-workbench/resources/views/livewire/translation-workbench/tabs/translation-files/summary.blade.php)

- [x] Tabelle 1, Zeile 8

### [livewire/translation-workbench/tabs/translation-files/table.blade.php](../../packages/gunreip/laravel-translation-workbench/resources/views/livewire/translation-workbench/tabs/translation-files/table.blade.php)

- [x] Tabelle 1, Zeile 2

### [livewire/translation-workbench/tabs/translations/table.blade.php](../../packages/gunreip/laravel-translation-workbench/resources/views/livewire/translation-workbench/tabs/translations/table.blade.php)

- [x] Tabelle 1, Zeile 2

## BuergerFRS

### [resources/views/components/admin/partials/activity-log/table/⚡all.blade.php](../../resources/views/components/admin/partials/activity-log/table/⚡all.blade.php)

- [x] Tabelle 1, Zeile 50

### [resources/views/components/admin/partials/activity-log/table/⚡app.blade.php](../../resources/views/components/admin/partials/activity-log/table/⚡app.blade.php)

- [x] Tabelle 1, Zeile 10

### [resources/views/components/admin/partials/activity-log/table/⚡artisan.blade.php](../../resources/views/components/admin/partials/activity-log/table/⚡artisan.blade.php)

- [x] Tabelle 1, Zeile 50

### [resources/views/components/admin/partials/activity-log/table/⚡system.blade.php](../../resources/views/components/admin/partials/activity-log/table/⚡system.blade.php)

- [x] Tabelle 1, Zeile 50

### [resources/views/components/admin/partials/activity-log/⚡modal.blade.php](../../resources/views/components/admin/partials/activity-log/⚡modal.blade.php)

- [x] Tabelle 1, Zeile 285 · Ohne eigenen Header

### [resources/views/components/admin/partials/app-settings/⚡table-icon-registry.blade.php](../../resources/views/components/admin/partials/app-settings/⚡table-icon-registry.blade.php)

- [x] Tabelle 1, Zeile 13

### [resources/views/components/admin/partials/app-settings/⚡table-role-badges.blade.php](../../resources/views/components/admin/partials/app-settings/⚡table-role-badges.blade.php)

- [x] Tabelle 1, Zeile 13

### [resources/views/components/admin/partials/client-list/⚡table.blade.php](../../resources/views/components/admin/partials/client-list/⚡table.blade.php)

- [x] Tabelle 1, Zeile 13

### [resources/views/components/admin/partials/country-reference-list/⚡table.blade.php](../../resources/views/components/admin/partials/country-reference-list/⚡table.blade.php)

- [x] Tabelle 1, Zeile 12

### [resources/views/components/admin/partials/fallback-report-list/⚡table.blade.php](../../resources/views/components/admin/partials/fallback-report-list/⚡table.blade.php)

- [x] Tabelle 1, Zeile 17

### [resources/views/components/admin/partials/flag-reference-list/⚡table.blade.php](../../resources/views/components/admin/partials/flag-reference-list/⚡table.blade.php)

- [x] Tabelle 1, Zeile 11

### [resources/views/components/admin/partials/html-view-audit/⚡table.blade.php](../../resources/views/components/admin/partials/html-view-audit/⚡table.blade.php)

- [x] Tabelle 1, Zeile 19

### [resources/views/components/admin/partials/permission-list/⚡table-permissions.blade.php](../../resources/views/components/admin/partials/permission-list/⚡table-permissions.blade.php)

- [x] Tabelle 1, Zeile 13

### [resources/views/components/admin/partials/person-list/⚡table.blade.php](../../resources/views/components/admin/partials/person-list/⚡table.blade.php)

- [x] Tabelle 1, Zeile 14

### [resources/views/components/admin/partials/role-list/⚡table.blade.php](../../resources/views/components/admin/partials/role-list/⚡table.blade.php)

- [x] Tabelle 1, Zeile 13

### [resources/views/components/admin/partials/translation-lang-ballast/table/⚡table-action-files.blade.php](../../resources/views/components/admin/partials/translation-lang-ballast/table/⚡table-action-files.blade.php)

- [x] Tabelle 1, Zeile 4

### [resources/views/components/admin/partials/translation-lang-ballast/table/⚡table-lang-cleanup.blade.php](../../resources/views/components/admin/partials/translation-lang-ballast/table/⚡table-lang-cleanup.blade.php)

- [x] Tabelle 1, Zeile 4

### [resources/views/components/admin/partials/translation-list/⚡table.blade.php](../../resources/views/components/admin/partials/translation-list/⚡table.blade.php)

- [x] Tabelle 1, Zeile 101

### [resources/views/components/admin/partials/translation-statistics/language-details.blade.php](../../resources/views/components/admin/partials/translation-statistics/language-details.blade.php)

- [x] Tabelle 1, Zeile 16

### [resources/views/components/admin/partials/translation-statistics/workbench.blade.php](../../resources/views/components/admin/partials/translation-statistics/workbench.blade.php)

- [x] Tabelle 1, Zeile 61
- [x] Tabelle 2, Zeile 150

### [resources/views/components/admin/partials/translation-statistics/⚡table.blade.php](../../resources/views/components/admin/partials/translation-statistics/⚡table.blade.php)

- [x] Tabelle 1, Zeile 29

### [resources/views/components/admin/partials/translation-sub-languages/⚡table.blade.php](../../resources/views/components/admin/partials/translation-sub-languages/⚡table.blade.php)

- [x] Tabelle 1, Zeile 41

### [resources/views/components/admin/partials/translation-sub-languages/⚡translations-table.blade.php](../../resources/views/components/admin/partials/translation-sub-languages/⚡translations-table.blade.php)

- [x] Tabelle 1, Zeile 90

### [resources/views/components/admin/partials/user-list/⚡table.blade.php](../../resources/views/components/admin/partials/user-list/⚡table.blade.php)

- [x] Tabelle 1, Zeile 17

### [resources/views/components/management/people/edit-person/sections/documents/⚡archive-modal.blade.php](../../resources/views/components/management/people/edit-person/sections/documents/⚡archive-modal.blade.php)

- [x] Tabelle 1, Zeile 70

### [resources/views/components/management/people/person-overview/⚡table.blade.php](../../resources/views/components/management/people/person-overview/⚡table.blade.php)

- [x] Tabelle 1, Zeile 10

## Übrige Paket-Views

### [livewire/entries/current-source-review.blade.php](../../packages/gunreip/laravel-translation-workbench/resources/views/livewire/entries/current-source-review.blade.php)

- [x] Tabelle 1, Zeile 43
- [x] Tabelle 2, Zeile 69
- [x] Tabelle 3, Zeile 78

### [livewire/entries/findings/cleanup-history.blade.php](../../packages/gunreip/laravel-translation-workbench/resources/views/livewire/entries/findings/cleanup-history.blade.php)

- [x] Tabelle 1, Zeile 29

### [livewire/entries/findings/export-report.blade.php](../../packages/gunreip/laravel-translation-workbench/resources/views/livewire/entries/findings/export-report.blade.php)

- [x] Tabelle 1, Zeile 102
- [x] Tabelle 2, Zeile 263
- [x] Tabelle 3, Zeile 391
- [x] Tabelle 4, Zeile 496
- [x] Tabelle 5, Zeile 619

### [livewire/entries/findings/lang-cleanup.blade.php](../../packages/gunreip/laravel-translation-workbench/resources/views/livewire/entries/findings/lang-cleanup.blade.php)

- [x] Tabelle 1, Zeile 81

### [livewire/entries/findings/last-run.blade.php](../../packages/gunreip/laravel-translation-workbench/resources/views/livewire/entries/findings/last-run.blade.php)

- [x] Tabelle 1, Zeile 73

### [livewire/entries/findings/review-last-edits.blade.php](../../packages/gunreip/laravel-translation-workbench/resources/views/livewire/entries/findings/review-last-edits.blade.php)

- [x] Tabelle 1, Zeile 19

### [livewire/entries/findings/scalar-review.blade.php](../../packages/gunreip/laravel-translation-workbench/resources/views/livewire/entries/findings/scalar-review.blade.php)

- [x] Tabelle 1, Zeile 226

### [livewire/entries/findings/shared-key-candidates.blade.php](../../packages/gunreip/laravel-translation-workbench/resources/views/livewire/entries/findings/shared-key-candidates.blade.php)

- [x] Tabelle 1, Zeile 17 · Eigene Header-Farbe

### [livewire/entries/findings/suspicious-keys.blade.php](../../packages/gunreip/laravel-translation-workbench/resources/views/livewire/entries/findings/suspicious-keys.blade.php)

- [x] Tabelle 1, Zeile 129

### [livewire/entries/findings/table-work-findings.blade.php](../../packages/gunreip/laravel-translation-workbench/resources/views/livewire/entries/findings/table-work-findings.blade.php)

- [x] Tabelle 1, Zeile 11 · Ohne eigenen Header

### [livewire/entries/modal-bulk-equalize-translation-key.blade.php](../../packages/gunreip/laravel-translation-workbench/resources/views/livewire/entries/modal-bulk-equalize-translation-key.blade.php)

- [x] Tabelle 1, Zeile 163

### [livewire/entries/modal-dynamic-review.blade.php](../../packages/gunreip/laravel-translation-workbench/resources/views/livewire/entries/modal-dynamic-review.blade.php)

- [x] Tabelle 1, Zeile 509

### [livewire/entries/modal-edit-dynamic-multi.blade.php](../../packages/gunreip/laravel-translation-workbench/resources/views/livewire/entries/modal-edit-dynamic-multi.blade.php)

- [x] Tabelle 1, Zeile 166

### [livewire/entries/modal-lang-cleanup-review.blade.php](../../packages/gunreip/laravel-translation-workbench/resources/views/livewire/entries/modal-lang-cleanup-review.blade.php)

- [x] Tabelle 1, Zeile 180

### [livewire/entries/modal-resolve-export-conflict.blade.php](../../packages/gunreip/laravel-translation-workbench/resources/views/livewire/entries/modal-resolve-export-conflict.blade.php)

- [x] Tabelle 1, Zeile 277 · Eigene Header-Farbe

### [livewire/entries/modal-scalar-transform-translation-key.blade.php](../../packages/gunreip/laravel-translation-workbench/resources/views/livewire/entries/modal-scalar-transform-translation-key.blade.php)

- [x] Tabelle 1, Zeile 128

### [livewire/entries/rescan-review-preview.blade.php](../../packages/gunreip/laravel-translation-workbench/resources/views/livewire/entries/rescan-review-preview.blade.php)

- [x] Tabelle 1, Zeile 30
- [x] Tabelle 2, Zeile 74
- [x] Tabelle 3, Zeile 135

### [livewire/entries/review/finding-lineage.blade.php](../../packages/gunreip/laravel-translation-workbench/resources/views/livewire/entries/review/finding-lineage.blade.php)

- [x] Tabelle 1, Zeile 8

### [livewire/entries/review/key-conflict-inspection.blade.php](../../packages/gunreip/laravel-translation-workbench/resources/views/livewire/entries/review/key-conflict-inspection.blade.php)

- [x] Tabelle 1, Zeile 169
- [x] Tabelle 2, Zeile 260
- [x] Tabelle 3, Zeile 383

### [livewire/entries/review/key-finding-assignment.blade.php](../../packages/gunreip/laravel-translation-workbench/resources/views/livewire/entries/review/key-finding-assignment.blade.php)

- [x] Tabelle 1, Zeile 125

### [livewire/entries/review/key-separation-preview.blade.php](../../packages/gunreip/laravel-translation-workbench/resources/views/livewire/entries/review/key-separation-preview.blade.php)

- [x] Tabelle 1, Zeile 10

### [livewire/entries/review/key-sources.blade.php](../../packages/gunreip/laravel-translation-workbench/resources/views/livewire/entries/review/key-sources.blade.php)

- [x] Tabelle 1, Zeile 46

### [livewire/entries/review/modal-key-ownership.blade.php](../../packages/gunreip/laravel-translation-workbench/resources/views/livewire/entries/review/modal-key-ownership.blade.php)

- [x] Tabelle 1, Zeile 18
- [x] Tabelle 2, Zeile 51
- [x] Tabelle 3, Zeile 61

### [livewire/entries/summary-card.blade.php](../../packages/gunreip/laravel-translation-workbench/resources/views/livewire/entries/summary-card.blade.php)

- [x] Tabelle 1, Zeile 15 · Ohne eigenen Header

### [livewire/entries/tabs/locales.blade.php](../../packages/gunreip/laravel-translation-workbench/resources/views/livewire/entries/tabs/locales.blade.php)

- [x] Tabelle 1, Zeile 3

### [livewire/entries/tabs/scanner-runs.blade.php](../../packages/gunreip/laravel-translation-workbench/resources/views/livewire/entries/tabs/scanner-runs.blade.php)

- [x] Tabelle 1, Zeile 29

### [livewire/raw-data/table-card.blade.php](../../packages/gunreip/laravel-translation-workbench/resources/views/livewire/raw-data/table-card.blade.php)

- [x] Tabelle 1, Zeile 125

### [livewire/raw-data/table-summary.blade.php](../../packages/gunreip/laravel-translation-workbench/resources/views/livewire/raw-data/table-summary.blade.php)

- [x] Tabelle 1, Zeile 18
- [x] Tabelle 2, Zeile 57
- [x] Tabelle 3, Zeile 95 · Ohne eigenen Header
- [x] Tabelle 4, Zeile 126
- [x] Tabelle 5, Zeile 176
- [x] Tabelle 6, Zeile 231 · Ohne eigenen Header
- [x] Tabelle 7, Zeile 252 · Ohne eigenen Header
- [x] Tabelle 8, Zeile 278

### [livewire/raw-data/timeline-chains/canonical-root.blade.php](../../packages/gunreip/laravel-translation-workbench/resources/views/livewire/raw-data/timeline-chains/canonical-root.blade.php)

- [x] Tabelle 1, Zeile 30

### [livewire/raw-data/timeline-chains/canonical-roots.blade.php](../../packages/gunreip/laravel-translation-workbench/resources/views/livewire/raw-data/timeline-chains/canonical-roots.blade.php)

- [x] Tabelle 1, Zeile 75

### [livewire/raw-data/timeline-chains/samples.blade.php](../../packages/gunreip/laravel-translation-workbench/resources/views/livewire/raw-data/timeline-chains/samples.blade.php)

- [x] Tabelle 1, Zeile 24

### [livewire/tw-graph/data-driven/dataset-detail-fields.blade.php](../../packages/gunreip/laravel-translation-workbench/resources/views/livewire/tw-graph/data-driven/dataset-detail-fields.blade.php)

- [x] Tabelle 1, Zeile 1 · Ohne eigenen Header

### [livewire/workflow/baseline-file-freshness.blade.php](../../packages/gunreip/laravel-translation-workbench/resources/views/livewire/workflow/baseline-file-freshness.blade.php)

- [x] Tabelle 1, Zeile 24

### [livewire/workflow/baseline-key-correction.blade.php](../../packages/gunreip/laravel-translation-workbench/resources/views/livewire/workflow/baseline-key-correction.blade.php)

- [x] Tabelle 1, Zeile 58

### [livewire/workflow/baseline-open-values.blade.php](../../packages/gunreip/laravel-translation-workbench/resources/views/livewire/workflow/baseline-open-values.blade.php)

- [x] Tabelle 1, Zeile 13

### [livewire/workflow/baseline-preview.blade.php](../../packages/gunreip/laravel-translation-workbench/resources/views/livewire/workflow/baseline-preview.blade.php)

- [x] Tabelle 1, Zeile 209
- [x] Tabelle 2, Zeile 420

### [livewire/workflow/baseline-proposed-source-changes.blade.php](../../packages/gunreip/laravel-translation-workbench/resources/views/livewire/workflow/baseline-proposed-source-changes.blade.php)

- [x] Tabelle 1, Zeile 33
- [x] Tabelle 2, Zeile 75

### [livewire/workflow/baseline-rehearsal-report.blade.php](../../packages/gunreip/laravel-translation-workbench/resources/views/livewire/workflow/baseline-rehearsal-report.blade.php)

- [x] Tabelle 1, Zeile 46

### [livewire/workflow/baseline-source-changes.blade.php](../../packages/gunreip/laravel-translation-workbench/resources/views/livewire/workflow/baseline-source-changes.blade.php)

- [x] Tabelle 1, Zeile 37
- [x] Tabelle 2, Zeile 98
- [x] Tabelle 3, Zeile 119

### [livewire/workflow/baseline-transfer-balance.blade.php](../../packages/gunreip/laravel-translation-workbench/resources/views/livewire/workflow/baseline-transfer-balance.blade.php)

- [x] Tabelle 1, Zeile 26

### [livewire/workflow/implementation-notes.blade.php](../../packages/gunreip/laravel-translation-workbench/resources/views/livewire/workflow/implementation-notes.blade.php)

- [x] Tabelle 1, Zeile 158

### [livewire/workflow/write-contract.blade.php](../../packages/gunreip/laravel-translation-workbench/resources/views/livewire/workflow/write-contract.blade.php)

- [x] Tabelle 1, Zeile 263
- [x] Tabelle 2, Zeile 422
- [x] Tabelle 3, Zeile 742

## TW-Graph-Beispiele

### [pages/tw-graph/samples/documentation/idea-to-paper/canvas/canvas-borders.blade.php](../../packages/gunreip/laravel-translation-workbench/resources/views/pages/tw-graph/samples/documentation/idea-to-paper/canvas/canvas-borders.blade.php)

- [x] Tabelle 1, Zeile 35

### [pages/tw-graph/samples/documentation/idea-to-paper/canvas/canvas-coordinates.blade.php](../../packages/gunreip/laravel-translation-workbench/resources/views/pages/tw-graph/samples/documentation/idea-to-paper/canvas/canvas-coordinates.blade.php)

- [x] Tabelle 1, Zeile 38 · Eigene Header-Farbe

### [pages/tw-graph/samples/documentation/idea-to-paper/canvas/canvas-default-trunk.blade.php](../../packages/gunreip/laravel-translation-workbench/resources/views/pages/tw-graph/samples/documentation/idea-to-paper/canvas/canvas-default-trunk.blade.php)

- [x] Tabelle 1, Zeile 39 · Eigene Header-Farbe
- [x] Tabelle 2, Zeile 116 · Eigene Header-Farbe

### [pages/tw-graph/samples/documentation/idea-to-paper/canvas/canvas-default.blade.php](../../packages/gunreip/laravel-translation-workbench/resources/views/pages/tw-graph/samples/documentation/idea-to-paper/canvas/canvas-default.blade.php)

- [x] Tabelle 1, Zeile 35 · Eigene Header-Farbe

### [pages/tw-graph/samples/documentation/idea-to-paper/canvas/canvas-height.blade.php](../../packages/gunreip/laravel-translation-workbench/resources/views/pages/tw-graph/samples/documentation/idea-to-paper/canvas/canvas-height.blade.php)

- [x] Tabelle 1, Zeile 73 · Eigene Header-Farbe

### [pages/tw-graph/samples/documentation/idea-to-paper/canvas/canvas-props-cap-length.blade.php](../../packages/gunreip/laravel-translation-workbench/resources/views/pages/tw-graph/samples/documentation/idea-to-paper/canvas/canvas-props-cap-length.blade.php)

- [x] Tabelle 1, Zeile 70 · Eigene Header-Farbe

### [pages/tw-graph/samples/documentation/idea-to-paper/canvas/canvas-props-line.blade.php](../../packages/gunreip/laravel-translation-workbench/resources/views/pages/tw-graph/samples/documentation/idea-to-paper/canvas/canvas-props-line.blade.php)

- [x] Tabelle 1, Zeile 71 · Eigene Header-Farbe

### [pages/tw-graph/samples/documentation/idea-to-paper/canvas/canvas-props-min-width.blade.php](../../packages/gunreip/laravel-translation-workbench/resources/views/pages/tw-graph/samples/documentation/idea-to-paper/canvas/canvas-props-min-width.blade.php)

- [x] Tabelle 1, Zeile 67 · Eigene Header-Farbe

### [pages/tw-graph/samples/documentation/idea-to-paper/canvas/canvas-props-node-size.blade.php](../../packages/gunreip/laravel-translation-workbench/resources/views/pages/tw-graph/samples/documentation/idea-to-paper/canvas/canvas-props-node-size.blade.php)

- [x] Tabelle 1, Zeile 70 · Eigene Header-Farbe

### [pages/tw-graph/samples/documentation/idea-to-paper/canvas/canvas-props-stem-length.blade.php](../../packages/gunreip/laravel-translation-workbench/resources/views/pages/tw-graph/samples/documentation/idea-to-paper/canvas/canvas-props-stem-length.blade.php)

- [x] Tabelle 1, Zeile 71 · Eigene Header-Farbe

### [pages/tw-graph/samples/documentation/idea-to-paper/flow/async-await/flow-async-await-basic.blade.php](../../packages/gunreip/laravel-translation-workbench/resources/views/pages/tw-graph/samples/documentation/idea-to-paper/flow/async-await/flow-async-await-basic.blade.php)

- [x] Tabelle 1, Zeile 65 · Eigene Header-Farbe

### [pages/tw-graph/samples/documentation/idea-to-paper/flow/async-await/flow-async-await-cancellation.blade.php](../../packages/gunreip/laravel-translation-workbench/resources/views/pages/tw-graph/samples/documentation/idea-to-paper/flow/async-await/flow-async-await-cancellation.blade.php)

- [x] Tabelle 1, Zeile 66 · Eigene Header-Farbe

### [pages/tw-graph/samples/documentation/idea-to-paper/flow/async-await/flow-async-await-concurrent.blade.php](../../packages/gunreip/laravel-translation-workbench/resources/views/pages/tw-graph/samples/documentation/idea-to-paper/flow/async-await/flow-async-await-concurrent.blade.php)

- [x] Tabelle 1, Zeile 65 · Eigene Header-Farbe

### [pages/tw-graph/samples/documentation/idea-to-paper/flow/async-await/flow-async-await-finally.blade.php](../../packages/gunreip/laravel-translation-workbench/resources/views/pages/tw-graph/samples/documentation/idea-to-paper/flow/async-await/flow-async-await-finally.blade.php)

- [x] Tabelle 1, Zeile 65 · Eigene Header-Farbe

### [pages/tw-graph/samples/documentation/idea-to-paper/flow/async-await/flow-async-await-first.blade.php](../../packages/gunreip/laravel-translation-workbench/resources/views/pages/tw-graph/samples/documentation/idea-to-paper/flow/async-await/flow-async-await-first.blade.php)

- [x] Tabelle 1, Zeile 97 · Eigene Header-Farbe

### [pages/tw-graph/samples/documentation/idea-to-paper/flow/async-await/flow-async-await-group-cleanup.blade.php](../../packages/gunreip/laravel-translation-workbench/resources/views/pages/tw-graph/samples/documentation/idea-to-paper/flow/async-await/flow-async-await-group-cleanup.blade.php)

- [x] Tabelle 1, Zeile 66 · Eigene Header-Farbe

### [pages/tw-graph/samples/documentation/idea-to-paper/flow/async-await/flow-async-await-limited.blade.php](../../packages/gunreip/laravel-translation-workbench/resources/views/pages/tw-graph/samples/documentation/idea-to-paper/flow/async-await/flow-async-await-limited.blade.php)

- [x] Tabelle 1, Zeile 66 · Eigene Header-Farbe

### [pages/tw-graph/samples/documentation/idea-to-paper/flow/async-await/flow-async-await-loop.blade.php](../../packages/gunreip/laravel-translation-workbench/resources/views/pages/tw-graph/samples/documentation/idea-to-paper/flow/async-await/flow-async-await-loop.blade.php)

- [x] Tabelle 1, Zeile 65 · Eigene Header-Farbe

### [pages/tw-graph/samples/documentation/idea-to-paper/flow/async-await/flow-async-await-partial.blade.php](../../packages/gunreip/laravel-translation-workbench/resources/views/pages/tw-graph/samples/documentation/idea-to-paper/flow/async-await/flow-async-await-partial.blade.php)

- [x] Tabelle 1, Zeile 66 · Eigene Header-Farbe

### [pages/tw-graph/samples/documentation/idea-to-paper/flow/async-await/flow-async-await-retry-deadline.blade.php](../../packages/gunreip/laravel-translation-workbench/resources/views/pages/tw-graph/samples/documentation/idea-to-paper/flow/async-await/flow-async-await-retry-deadline.blade.php)

- [x] Tabelle 1, Zeile 66 · Eigene Header-Farbe

### [pages/tw-graph/samples/documentation/idea-to-paper/flow/async-await/flow-async-await-retry.blade.php](../../packages/gunreip/laravel-translation-workbench/resources/views/pages/tw-graph/samples/documentation/idea-to-paper/flow/async-await/flow-async-await-retry.blade.php)

- [x] Tabelle 1, Zeile 66 · Eigene Header-Farbe

### [pages/tw-graph/samples/documentation/idea-to-paper/flow/async-await/flow-async-await-sequential.blade.php](../../packages/gunreip/laravel-translation-workbench/resources/views/pages/tw-graph/samples/documentation/idea-to-paper/flow/async-await/flow-async-await-sequential.blade.php)

- [x] Tabelle 1, Zeile 65 · Eigene Header-Farbe

### [pages/tw-graph/samples/documentation/idea-to-paper/flow/async-await/flow-async-await-stream.blade.php](../../packages/gunreip/laravel-translation-workbench/resources/views/pages/tw-graph/samples/documentation/idea-to-paper/flow/async-await/flow-async-await-stream.blade.php)

- [x] Tabelle 1, Zeile 66 · Eigene Header-Farbe

### [pages/tw-graph/samples/documentation/idea-to-paper/flow/async-await/flow-async-await-test.blade.php](../../packages/gunreip/laravel-translation-workbench/resources/views/pages/tw-graph/samples/documentation/idea-to-paper/flow/async-await/flow-async-await-test.blade.php)

- [x] Tabelle 1, Zeile 50 · Eigene Header-Farbe

### [pages/tw-graph/samples/documentation/idea-to-paper/flow/async-await/flow-async-await-timeout.blade.php](../../packages/gunreip/laravel-translation-workbench/resources/views/pages/tw-graph/samples/documentation/idea-to-paper/flow/async-await/flow-async-await-timeout.blade.php)

- [x] Tabelle 1, Zeile 66 · Eigene Header-Farbe

### [pages/tw-graph/samples/documentation/idea-to-paper/flow/async-await/index.blade.php](../../packages/gunreip/laravel-translation-workbench/resources/views/pages/tw-graph/samples/documentation/idea-to-paper/flow/async-await/index.blade.php)

- [x] Tabelle 1, Zeile 131

### [pages/tw-graph/samples/documentation/idea-to-paper/flow/break-continue/flow-break-finally-2.blade.php](../../packages/gunreip/laravel-translation-workbench/resources/views/pages/tw-graph/samples/documentation/idea-to-paper/flow/break-continue/flow-break-finally-2.blade.php)

- [x] Tabelle 1, Zeile 65 · Eigene Header-Farbe

### [pages/tw-graph/samples/documentation/idea-to-paper/flow/break-continue/flow-break-finally.blade.php](../../packages/gunreip/laravel-translation-workbench/resources/views/pages/tw-graph/samples/documentation/idea-to-paper/flow/break-continue/flow-break-finally.blade.php)

- [x] Tabelle 1, Zeile 65 · Eigene Header-Farbe

### [pages/tw-graph/samples/documentation/idea-to-paper/flow/break-continue/flow-break-nested.blade.php](../../packages/gunreip/laravel-translation-workbench/resources/views/pages/tw-graph/samples/documentation/idea-to-paper/flow/break-continue/flow-break-nested.blade.php)

- [x] Tabelle 1, Zeile 64 · Eigene Header-Farbe

### [pages/tw-graph/samples/documentation/idea-to-paper/flow/break-continue/flow-break-test.blade.php](../../packages/gunreip/laravel-translation-workbench/resources/views/pages/tw-graph/samples/documentation/idea-to-paper/flow/break-continue/flow-break-test.blade.php)

- [x] Tabelle 1, Zeile 49 · Eigene Header-Farbe

### [pages/tw-graph/samples/documentation/idea-to-paper/flow/break-continue/flow-break-while.blade.php](../../packages/gunreip/laravel-translation-workbench/resources/views/pages/tw-graph/samples/documentation/idea-to-paper/flow/break-continue/flow-break-while.blade.php)

- [x] Tabelle 1, Zeile 64 · Eigene Header-Farbe

### [pages/tw-graph/samples/documentation/idea-to-paper/flow/break-continue/flow-continue-finally-2.blade.php](../../packages/gunreip/laravel-translation-workbench/resources/views/pages/tw-graph/samples/documentation/idea-to-paper/flow/break-continue/flow-continue-finally-2.blade.php)

- [x] Tabelle 1, Zeile 65 · Eigene Header-Farbe

### [pages/tw-graph/samples/documentation/idea-to-paper/flow/break-continue/flow-continue-finally.blade.php](../../packages/gunreip/laravel-translation-workbench/resources/views/pages/tw-graph/samples/documentation/idea-to-paper/flow/break-continue/flow-continue-finally.blade.php)

- [x] Tabelle 1, Zeile 65 · Eigene Header-Farbe

### [pages/tw-graph/samples/documentation/idea-to-paper/flow/break-continue/flow-continue-for.blade.php](../../packages/gunreip/laravel-translation-workbench/resources/views/pages/tw-graph/samples/documentation/idea-to-paper/flow/break-continue/flow-continue-for.blade.php)

- [x] Tabelle 1, Zeile 64 · Eigene Header-Farbe

### [pages/tw-graph/samples/documentation/idea-to-paper/flow/break-continue/flow-continue-nested.blade.php](../../packages/gunreip/laravel-translation-workbench/resources/views/pages/tw-graph/samples/documentation/idea-to-paper/flow/break-continue/flow-continue-nested.blade.php)

- [x] Tabelle 1, Zeile 64 · Eigene Header-Farbe

### [pages/tw-graph/samples/documentation/idea-to-paper/flow/break-continue/flow-continue-test.blade.php](../../packages/gunreip/laravel-translation-workbench/resources/views/pages/tw-graph/samples/documentation/idea-to-paper/flow/break-continue/flow-continue-test.blade.php)

- [x] Tabelle 1, Zeile 49 · Eigene Header-Farbe

### [pages/tw-graph/samples/documentation/idea-to-paper/flow/break-continue/flow-continue-while.blade.php](../../packages/gunreip/laravel-translation-workbench/resources/views/pages/tw-graph/samples/documentation/idea-to-paper/flow/break-continue/flow-continue-while.blade.php)

- [x] Tabelle 1, Zeile 64 · Eigene Header-Farbe

### [pages/tw-graph/samples/documentation/idea-to-paper/flow/break-continue/index.blade.php](../../packages/gunreip/laravel-translation-workbench/resources/views/pages/tw-graph/samples/documentation/idea-to-paper/flow/break-continue/index.blade.php)

- [x] Tabelle 1, Zeile 101

### [pages/tw-graph/samples/documentation/idea-to-paper/flow/callback/flow-callback-basic.blade.php](../../packages/gunreip/laravel-translation-workbench/resources/views/pages/tw-graph/samples/documentation/idea-to-paper/flow/callback/flow-callback-basic.blade.php)

- [x] Tabelle 1, Zeile 65 · Eigene Header-Farbe

### [pages/tw-graph/samples/documentation/idea-to-paper/flow/callback/flow-callback-interchangeable.blade.php](../../packages/gunreip/laravel-translation-workbench/resources/views/pages/tw-graph/samples/documentation/idea-to-paper/flow/callback/flow-callback-interchangeable.blade.php)

- [x] Tabelle 1, Zeile 65 · Eigene Header-Farbe

### [pages/tw-graph/samples/documentation/idea-to-paper/flow/callback/flow-callback-loop.blade.php](../../packages/gunreip/laravel-translation-workbench/resources/views/pages/tw-graph/samples/documentation/idea-to-paper/flow/callback/flow-callback-loop.blade.php)

- [x] Tabelle 1, Zeile 65 · Eigene Header-Farbe

### [pages/tw-graph/samples/documentation/idea-to-paper/flow/callback/flow-callback-test.blade.php](../../packages/gunreip/laravel-translation-workbench/resources/views/pages/tw-graph/samples/documentation/idea-to-paper/flow/callback/flow-callback-test.blade.php)

- [x] Tabelle 1, Zeile 49 · Eigene Header-Farbe

### [pages/tw-graph/samples/documentation/idea-to-paper/flow/callback/index.blade.php](../../packages/gunreip/laravel-translation-workbench/resources/views/pages/tw-graph/samples/documentation/idea-to-paper/flow/callback/index.blade.php)

- [x] Tabelle 1, Zeile 43

### [pages/tw-graph/samples/documentation/idea-to-paper/flow/do-while/flow-do-while-basic.blade.php](../../packages/gunreip/laravel-translation-workbench/resources/views/pages/tw-graph/samples/documentation/idea-to-paper/flow/do-while/flow-do-while-basic.blade.php)

- [x] Tabelle 1, Zeile 64 · Eigene Header-Farbe

### [pages/tw-graph/samples/documentation/idea-to-paper/flow/do-while/flow-do-while-bounded-retry.blade.php](../../packages/gunreip/laravel-translation-workbench/resources/views/pages/tw-graph/samples/documentation/idea-to-paper/flow/do-while/flow-do-while-bounded-retry.blade.php)

- [x] Tabelle 1, Zeile 64 · Eigene Header-Farbe

### [pages/tw-graph/samples/documentation/idea-to-paper/flow/do-while/flow-do-while-multiple-actions.blade.php](../../packages/gunreip/laravel-translation-workbench/resources/views/pages/tw-graph/samples/documentation/idea-to-paper/flow/do-while/flow-do-while-multiple-actions.blade.php)

- [x] Tabelle 1, Zeile 64 · Eigene Header-Farbe

### [pages/tw-graph/samples/documentation/idea-to-paper/flow/flow-branch-steps.blade.php](../../packages/gunreip/laravel-translation-workbench/resources/views/pages/tw-graph/samples/documentation/idea-to-paper/flow/flow-branch-steps.blade.php)

- [x] Tabelle 1, Zeile 49 · Eigene Header-Farbe

### [pages/tw-graph/samples/documentation/idea-to-paper/flow/flow-start.blade.php](../../packages/gunreip/laravel-translation-workbench/resources/views/pages/tw-graph/samples/documentation/idea-to-paper/flow/flow-start.blade.php)

- [x] Tabelle 1, Zeile 49 · Eigene Header-Farbe

### [pages/tw-graph/samples/documentation/idea-to-paper/flow/flow-step.blade.php](../../packages/gunreip/laravel-translation-workbench/resources/views/pages/tw-graph/samples/documentation/idea-to-paper/flow/flow-step.blade.php)

- [x] Tabelle 1, Zeile 49 · Eigene Header-Farbe

### [pages/tw-graph/samples/documentation/idea-to-paper/flow/for/flow-for-action-sequence.blade.php](../../packages/gunreip/laravel-translation-workbench/resources/views/pages/tw-graph/samples/documentation/idea-to-paper/flow/for/flow-for-action-sequence.blade.php)

- [x] Tabelle 1, Zeile 64 · Eigene Header-Farbe

### [pages/tw-graph/samples/documentation/idea-to-paper/flow/for/flow-for-basic.blade.php](../../packages/gunreip/laravel-translation-workbench/resources/views/pages/tw-graph/samples/documentation/idea-to-paper/flow/for/flow-for-basic.blade.php)

- [x] Tabelle 1, Zeile 64 · Eigene Header-Farbe

### [pages/tw-graph/samples/documentation/idea-to-paper/flow/for/flow-for-descending.blade.php](../../packages/gunreip/laravel-translation-workbench/resources/views/pages/tw-graph/samples/documentation/idea-to-paper/flow/for/flow-for-descending.blade.php)

- [x] Tabelle 1, Zeile 64 · Eigene Header-Farbe

### [pages/tw-graph/samples/documentation/idea-to-paper/flow/for/flow-for-if.blade.php](../../packages/gunreip/laravel-translation-workbench/resources/views/pages/tw-graph/samples/documentation/idea-to-paper/flow/for/flow-for-if.blade.php)

- [x] Tabelle 1, Zeile 64 · Eigene Header-Farbe

### [pages/tw-graph/samples/documentation/idea-to-paper/flow/for/flow-for-independent.blade.php](../../packages/gunreip/laravel-translation-workbench/resources/views/pages/tw-graph/samples/documentation/idea-to-paper/flow/for/flow-for-independent.blade.php)

- [x] Tabelle 1, Zeile 64 · Eigene Header-Farbe

### [pages/tw-graph/samples/documentation/idea-to-paper/flow/for/flow-for-mixed.blade.php](../../packages/gunreip/laravel-translation-workbench/resources/views/pages/tw-graph/samples/documentation/idea-to-paper/flow/for/flow-for-mixed.blade.php)

- [x] Tabelle 1, Zeile 64 · Eigene Header-Farbe

### [pages/tw-graph/samples/documentation/idea-to-paper/flow/for/flow-for-multiple-actions.blade.php](../../packages/gunreip/laravel-translation-workbench/resources/views/pages/tw-graph/samples/documentation/idea-to-paper/flow/for/flow-for-multiple-actions.blade.php)

- [x] Tabelle 1, Zeile 64 · Eigene Header-Farbe

### [pages/tw-graph/samples/documentation/idea-to-paper/flow/for/flow-for-nested.blade.php](../../packages/gunreip/laravel-translation-workbench/resources/views/pages/tw-graph/samples/documentation/idea-to-paper/flow/for/flow-for-nested.blade.php)

- [x] Tabelle 1, Zeile 64 · Eigene Header-Farbe

### [pages/tw-graph/samples/documentation/idea-to-paper/flow/for/flow-for-switch.blade.php](../../packages/gunreip/laravel-translation-workbench/resources/views/pages/tw-graph/samples/documentation/idea-to-paper/flow/for/flow-for-switch.blade.php)

- [x] Tabelle 1, Zeile 64 · Eigene Header-Farbe

### [pages/tw-graph/samples/documentation/idea-to-paper/flow/for/flow-for-test.blade.php](../../packages/gunreip/laravel-translation-workbench/resources/views/pages/tw-graph/samples/documentation/idea-to-paper/flow/for/flow-for-test.blade.php)

- [x] Tabelle 1, Zeile 18
- [x] Tabelle 2, Zeile 176 · Eigene Header-Farbe

### [pages/tw-graph/samples/documentation/idea-to-paper/flow/foreach/flow-foreach-collection.blade.php](../../packages/gunreip/laravel-translation-workbench/resources/views/pages/tw-graph/samples/documentation/idea-to-paper/flow/foreach/flow-foreach-collection.blade.php)

- [x] Tabelle 1, Zeile 64 · Eigene Header-Farbe

### [pages/tw-graph/samples/documentation/idea-to-paper/flow/foreach/flow-foreach-key-value.blade.php](../../packages/gunreip/laravel-translation-workbench/resources/views/pages/tw-graph/samples/documentation/idea-to-paper/flow/foreach/flow-foreach-key-value.blade.php)

- [x] Tabelle 1, Zeile 64 · Eigene Header-Farbe

### [pages/tw-graph/samples/documentation/idea-to-paper/flow/foreach/flow-foreach-nested.blade.php](../../packages/gunreip/laravel-translation-workbench/resources/views/pages/tw-graph/samples/documentation/idea-to-paper/flow/foreach/flow-foreach-nested.blade.php)

- [x] Tabelle 1, Zeile 64 · Eigene Header-Farbe

### [pages/tw-graph/samples/documentation/idea-to-paper/flow/function/flow-function-arguments.blade.php](../../packages/gunreip/laravel-translation-workbench/resources/views/pages/tw-graph/samples/documentation/idea-to-paper/flow/function/flow-function-arguments.blade.php)

- [x] Tabelle 1, Zeile 65 · Eigene Header-Farbe

### [pages/tw-graph/samples/documentation/idea-to-paper/flow/function/flow-function-basic.blade.php](../../packages/gunreip/laravel-translation-workbench/resources/views/pages/tw-graph/samples/documentation/idea-to-paper/flow/function/flow-function-basic.blade.php)

- [x] Tabelle 1, Zeile 65 · Eigene Header-Farbe

### [pages/tw-graph/samples/documentation/idea-to-paper/flow/function/flow-function-multiple.blade.php](../../packages/gunreip/laravel-translation-workbench/resources/views/pages/tw-graph/samples/documentation/idea-to-paper/flow/function/flow-function-multiple.blade.php)

- [x] Tabelle 1, Zeile 65 · Eigene Header-Farbe

### [pages/tw-graph/samples/documentation/idea-to-paper/flow/function/flow-function-nested.blade.php](../../packages/gunreip/laravel-translation-workbench/resources/views/pages/tw-graph/samples/documentation/idea-to-paper/flow/function/flow-function-nested.blade.php)

- [x] Tabelle 1, Zeile 65 · Eigene Header-Farbe

### [pages/tw-graph/samples/documentation/idea-to-paper/flow/function/flow-function-recursion.blade.php](../../packages/gunreip/laravel-translation-workbench/resources/views/pages/tw-graph/samples/documentation/idea-to-paper/flow/function/flow-function-recursion.blade.php)

- [x] Tabelle 1, Zeile 65 · Eigene Header-Farbe

### [pages/tw-graph/samples/documentation/idea-to-paper/flow/function/flow-function-test.blade.php](../../packages/gunreip/laravel-translation-workbench/resources/views/pages/tw-graph/samples/documentation/idea-to-paper/flow/function/flow-function-test.blade.php)

- [x] Tabelle 1, Zeile 49 · Eigene Header-Farbe

### [pages/tw-graph/samples/documentation/idea-to-paper/flow/function/flow-function-void.blade.php](../../packages/gunreip/laravel-translation-workbench/resources/views/pages/tw-graph/samples/documentation/idea-to-paper/flow/function/flow-function-void.blade.php)

- [x] Tabelle 1, Zeile 65 · Eigene Header-Farbe

### [pages/tw-graph/samples/documentation/idea-to-paper/flow/function/index.blade.php](../../packages/gunreip/laravel-translation-workbench/resources/views/pages/tw-graph/samples/documentation/idea-to-paper/flow/function/index.blade.php)

- [x] Tabelle 1, Zeile 67

### [pages/tw-graph/samples/documentation/idea-to-paper/flow/if/flow-decision.blade.php](../../packages/gunreip/laravel-translation-workbench/resources/views/pages/tw-graph/samples/documentation/idea-to-paper/flow/if/flow-decision.blade.php)

- [x] Tabelle 1, Zeile 37 · Eigene Header-Farbe

### [pages/tw-graph/samples/documentation/idea-to-paper/flow/if/flow-if-else.blade.php](../../packages/gunreip/laravel-translation-workbench/resources/views/pages/tw-graph/samples/documentation/idea-to-paper/flow/if/flow-if-else.blade.php)

- [x] Tabelle 1, Zeile 65 · Eigene Header-Farbe

### [pages/tw-graph/samples/documentation/idea-to-paper/flow/if/flow-if-elseif-multi.blade.php](../../packages/gunreip/laravel-translation-workbench/resources/views/pages/tw-graph/samples/documentation/idea-to-paper/flow/if/flow-if-elseif-multi.blade.php)

- [x] Tabelle 1, Zeile 65 · Eigene Header-Farbe

### [pages/tw-graph/samples/documentation/idea-to-paper/flow/if/flow-if-elseif.blade.php](../../packages/gunreip/laravel-translation-workbench/resources/views/pages/tw-graph/samples/documentation/idea-to-paper/flow/if/flow-if-elseif.blade.php)

- [x] Tabelle 1, Zeile 65 · Eigene Header-Farbe

### [pages/tw-graph/samples/documentation/idea-to-paper/flow/if/flow-if-nested-1.blade.php](../../packages/gunreip/laravel-translation-workbench/resources/views/pages/tw-graph/samples/documentation/idea-to-paper/flow/if/flow-if-nested-1.blade.php)

- [x] Tabelle 1, Zeile 65 · Eigene Header-Farbe

### [pages/tw-graph/samples/documentation/idea-to-paper/flow/if/flow-if-nested-2.blade.php](../../packages/gunreip/laravel-translation-workbench/resources/views/pages/tw-graph/samples/documentation/idea-to-paper/flow/if/flow-if-nested-2.blade.php)

- [x] Tabelle 1, Zeile 65 · Eigene Header-Farbe

### [pages/tw-graph/samples/documentation/idea-to-paper/flow/if/flow-if-nested-3.blade.php](../../packages/gunreip/laravel-translation-workbench/resources/views/pages/tw-graph/samples/documentation/idea-to-paper/flow/if/flow-if-nested-3.blade.php)

- [x] Tabelle 1, Zeile 65 · Eigene Header-Farbe

### [pages/tw-graph/samples/documentation/idea-to-paper/flow/if/flow-if-nested-4.blade.php](../../packages/gunreip/laravel-translation-workbench/resources/views/pages/tw-graph/samples/documentation/idea-to-paper/flow/if/flow-if-nested-4.blade.php)

- [x] Tabelle 1, Zeile 65 · Eigene Header-Farbe

### [pages/tw-graph/samples/documentation/idea-to-paper/flow/if/flow-if-nested-5.blade.php](../../packages/gunreip/laravel-translation-workbench/resources/views/pages/tw-graph/samples/documentation/idea-to-paper/flow/if/flow-if-nested-5.blade.php)

- [x] Tabelle 1, Zeile 65 · Eigene Header-Farbe

### [pages/tw-graph/samples/documentation/idea-to-paper/flow/if/flow-if-nested-6.blade.php](../../packages/gunreip/laravel-translation-workbench/resources/views/pages/tw-graph/samples/documentation/idea-to-paper/flow/if/flow-if-nested-6.blade.php)

- [x] Tabelle 1, Zeile 65 · Eigene Header-Farbe

### [pages/tw-graph/samples/documentation/idea-to-paper/flow/if/flow-if-nested-7.blade.php](../../packages/gunreip/laravel-translation-workbench/resources/views/pages/tw-graph/samples/documentation/idea-to-paper/flow/if/flow-if-nested-7.blade.php)

- [x] Tabelle 1, Zeile 65 · Eigene Header-Farbe

### [pages/tw-graph/samples/documentation/idea-to-paper/flow/if/flow-if-nested-8.blade.php](../../packages/gunreip/laravel-translation-workbench/resources/views/pages/tw-graph/samples/documentation/idea-to-paper/flow/if/flow-if-nested-8.blade.php)

- [x] Tabelle 1, Zeile 65 · Eigene Header-Farbe

### [pages/tw-graph/samples/documentation/idea-to-paper/flow/if/flow-if-nested-9.blade.php](../../packages/gunreip/laravel-translation-workbench/resources/views/pages/tw-graph/samples/documentation/idea-to-paper/flow/if/flow-if-nested-9.blade.php)

- [x] Tabelle 1, Zeile 65 · Eigene Header-Farbe

### [pages/tw-graph/samples/documentation/idea-to-paper/flow/if/flow-if-nested-test.blade.php](../../packages/gunreip/laravel-translation-workbench/resources/views/pages/tw-graph/samples/documentation/idea-to-paper/flow/if/flow-if-nested-test.blade.php)

- [x] Tabelle 1, Zeile 61 · Eigene Header-Farbe

### [pages/tw-graph/samples/documentation/idea-to-paper/flow/if/flow-if-simple.blade.php](../../packages/gunreip/laravel-translation-workbench/resources/views/pages/tw-graph/samples/documentation/idea-to-paper/flow/if/flow-if-simple.blade.php)

- [x] Tabelle 1, Zeile 65 · Eigene Header-Farbe

### [pages/tw-graph/samples/documentation/idea-to-paper/flow/if/flow-if-ternary.blade.php](../../packages/gunreip/laravel-translation-workbench/resources/views/pages/tw-graph/samples/documentation/idea-to-paper/flow/if/flow-if-ternary.blade.php)

- [x] Tabelle 1, Zeile 65 · Eigene Header-Farbe

### [pages/tw-graph/samples/documentation/idea-to-paper/flow/return/flow-return-finally.blade.php](../../packages/gunreip/laravel-translation-workbench/resources/views/pages/tw-graph/samples/documentation/idea-to-paper/flow/return/flow-return-finally.blade.php)

- [x] Tabelle 1, Zeile 65 · Eigene Header-Farbe

### [pages/tw-graph/samples/documentation/idea-to-paper/flow/return/flow-return-guard.blade.php](../../packages/gunreip/laravel-translation-workbench/resources/views/pages/tw-graph/samples/documentation/idea-to-paper/flow/return/flow-return-guard.blade.php)

- [x] Tabelle 1, Zeile 65 · Eigene Header-Farbe

### [pages/tw-graph/samples/documentation/idea-to-paper/flow/return/flow-return-loop.blade.php](../../packages/gunreip/laravel-translation-workbench/resources/views/pages/tw-graph/samples/documentation/idea-to-paper/flow/return/flow-return-loop.blade.php)

- [x] Tabelle 1, Zeile 65 · Eigene Header-Farbe

### [pages/tw-graph/samples/documentation/idea-to-paper/flow/return/flow-return-multiple-guards.blade.php](../../packages/gunreip/laravel-translation-workbench/resources/views/pages/tw-graph/samples/documentation/idea-to-paper/flow/return/flow-return-multiple-guards.blade.php)

- [x] Tabelle 1, Zeile 65 · Eigene Header-Farbe

### [pages/tw-graph/samples/documentation/idea-to-paper/flow/return/flow-return-nested.blade.php](../../packages/gunreip/laravel-translation-workbench/resources/views/pages/tw-graph/samples/documentation/idea-to-paper/flow/return/flow-return-nested.blade.php)

- [x] Tabelle 1, Zeile 65 · Eigene Header-Farbe

### [pages/tw-graph/samples/documentation/idea-to-paper/flow/return/flow-return-test.blade.php](../../packages/gunreip/laravel-translation-workbench/resources/views/pages/tw-graph/samples/documentation/idea-to-paper/flow/return/flow-return-test.blade.php)

- [x] Tabelle 1, Zeile 49 · Eigene Header-Farbe

### [pages/tw-graph/samples/documentation/idea-to-paper/flow/return/flow-return-void.blade.php](../../packages/gunreip/laravel-translation-workbench/resources/views/pages/tw-graph/samples/documentation/idea-to-paper/flow/return/flow-return-void.blade.php)

- [x] Tabelle 1, Zeile 65 · Eigene Header-Farbe

### [pages/tw-graph/samples/documentation/idea-to-paper/flow/return/index.blade.php](../../packages/gunreip/laravel-translation-workbench/resources/views/pages/tw-graph/samples/documentation/idea-to-paper/flow/return/index.blade.php)

- [x] Tabelle 1, Zeile 65

### [pages/tw-graph/samples/documentation/idea-to-paper/flow/switch-case/flow-switch-case-action-sequence.blade.php](../../packages/gunreip/laravel-translation-workbench/resources/views/pages/tw-graph/samples/documentation/idea-to-paper/flow/switch-case/flow-switch-case-action-sequence.blade.php)

- [x] Tabelle 1, Zeile 70 · Eigene Header-Farbe

### [pages/tw-graph/samples/documentation/idea-to-paper/flow/switch-case/flow-switch-case-default.blade.php](../../packages/gunreip/laravel-translation-workbench/resources/views/pages/tw-graph/samples/documentation/idea-to-paper/flow/switch-case/flow-switch-case-default.blade.php)

- [x] Tabelle 1, Zeile 66 · Eigene Header-Farbe

### [pages/tw-graph/samples/documentation/idea-to-paper/flow/switch-case/flow-switch-case-fallthrough.blade.php](../../packages/gunreip/laravel-translation-workbench/resources/views/pages/tw-graph/samples/documentation/idea-to-paper/flow/switch-case/flow-switch-case-fallthrough.blade.php)

- [x] Tabelle 1, Zeile 67 · Eigene Header-Farbe

### [pages/tw-graph/samples/documentation/idea-to-paper/flow/switch-case/flow-switch-case-grouped-3.blade.php](../../packages/gunreip/laravel-translation-workbench/resources/views/pages/tw-graph/samples/documentation/idea-to-paper/flow/switch-case/flow-switch-case-grouped-3.blade.php)

- [x] Tabelle 1, Zeile 69 · Eigene Header-Farbe

### [pages/tw-graph/samples/documentation/idea-to-paper/flow/switch-case/flow-switch-case-grouped-multi.blade.php](../../packages/gunreip/laravel-translation-workbench/resources/views/pages/tw-graph/samples/documentation/idea-to-paper/flow/switch-case/flow-switch-case-grouped-multi.blade.php)

- [x] Tabelle 1, Zeile 68 · Eigene Header-Farbe

### [pages/tw-graph/samples/documentation/idea-to-paper/flow/switch-case/flow-switch-case-grouped.blade.php](../../packages/gunreip/laravel-translation-workbench/resources/views/pages/tw-graph/samples/documentation/idea-to-paper/flow/switch-case/flow-switch-case-grouped.blade.php)

- [x] Tabelle 1, Zeile 69 · Eigene Header-Farbe

### [pages/tw-graph/samples/documentation/idea-to-paper/flow/switch-case/flow-switch-case-nested-1.blade.php](../../packages/gunreip/laravel-translation-workbench/resources/views/pages/tw-graph/samples/documentation/idea-to-paper/flow/switch-case/flow-switch-case-nested-1.blade.php)

- [x] Tabelle 1, Zeile 68 · Eigene Header-Farbe

### [pages/tw-graph/samples/documentation/idea-to-paper/flow/switch-case/flow-switch-case-nested-2.blade.php](../../packages/gunreip/laravel-translation-workbench/resources/views/pages/tw-graph/samples/documentation/idea-to-paper/flow/switch-case/flow-switch-case-nested-2.blade.php)

- [x] Tabelle 1, Zeile 67 · Eigene Header-Farbe

### [pages/tw-graph/samples/documentation/idea-to-paper/flow/switch-case/flow-switch-case-nested.blade.php](../../packages/gunreip/laravel-translation-workbench/resources/views/pages/tw-graph/samples/documentation/idea-to-paper/flow/switch-case/flow-switch-case-nested.blade.php)

- [x] Tabelle 1, Zeile 67 · Eigene Header-Farbe

### [pages/tw-graph/samples/documentation/idea-to-paper/flow/switch-case/flow-switch-case-test.blade.php](../../packages/gunreip/laravel-translation-workbench/resources/views/pages/tw-graph/samples/documentation/idea-to-paper/flow/switch-case/flow-switch-case-test.blade.php)

- [x] Tabelle 1, Zeile 60 · Eigene Header-Farbe

### [pages/tw-graph/samples/documentation/idea-to-paper/flow/switch-case/flow-switch-case-two-nested-1.blade.php](../../packages/gunreip/laravel-translation-workbench/resources/views/pages/tw-graph/samples/documentation/idea-to-paper/flow/switch-case/flow-switch-case-two-nested-1.blade.php)

- [x] Tabelle 1, Zeile 67 · Eigene Header-Farbe

### [pages/tw-graph/samples/documentation/idea-to-paper/flow/switch-case/flow-switch-case-two-nested-2.blade.php](../../packages/gunreip/laravel-translation-workbench/resources/views/pages/tw-graph/samples/documentation/idea-to-paper/flow/switch-case/flow-switch-case-two-nested-2.blade.php)

- [x] Tabelle 1, Zeile 69 · Eigene Header-Farbe

### [pages/tw-graph/samples/documentation/idea-to-paper/flow/switch-case/flow-switch-case-two-nested-3.blade.php](../../packages/gunreip/laravel-translation-workbench/resources/views/pages/tw-graph/samples/documentation/idea-to-paper/flow/switch-case/flow-switch-case-two-nested-3.blade.php)

- [x] Tabelle 1, Zeile 67 · Eigene Header-Farbe

### [pages/tw-graph/samples/documentation/idea-to-paper/flow/switch-case/flow-switch-case-without-default.blade.php](../../packages/gunreip/laravel-translation-workbench/resources/views/pages/tw-graph/samples/documentation/idea-to-paper/flow/switch-case/flow-switch-case-without-default.blade.php)

- [x] Tabelle 1, Zeile 67 · Eigene Header-Farbe

### [pages/tw-graph/samples/documentation/idea-to-paper/flow/throw/flow-throw-catch.blade.php](../../packages/gunreip/laravel-translation-workbench/resources/views/pages/tw-graph/samples/documentation/idea-to-paper/flow/throw/flow-throw-catch.blade.php)

- [x] Tabelle 1, Zeile 65 · Eigene Header-Farbe

### [pages/tw-graph/samples/documentation/idea-to-paper/flow/throw/flow-throw-finally-exception.blade.php](../../packages/gunreip/laravel-translation-workbench/resources/views/pages/tw-graph/samples/documentation/idea-to-paper/flow/throw/flow-throw-finally-exception.blade.php)

- [x] Tabelle 1, Zeile 65 · Eigene Header-Farbe

### [pages/tw-graph/samples/documentation/idea-to-paper/flow/throw/flow-throw-finally-return.blade.php](../../packages/gunreip/laravel-translation-workbench/resources/views/pages/tw-graph/samples/documentation/idea-to-paper/flow/throw/flow-throw-finally-return.blade.php)

- [x] Tabelle 1, Zeile 65 · Eigene Header-Farbe

### [pages/tw-graph/samples/documentation/idea-to-paper/flow/throw/flow-throw-finally.blade.php](../../packages/gunreip/laravel-translation-workbench/resources/views/pages/tw-graph/samples/documentation/idea-to-paper/flow/throw/flow-throw-finally.blade.php)

- [x] Tabelle 1, Zeile 65 · Eigene Header-Farbe

### [pages/tw-graph/samples/documentation/idea-to-paper/flow/throw/flow-throw-foreach-catch.blade.php](../../packages/gunreip/laravel-translation-workbench/resources/views/pages/tw-graph/samples/documentation/idea-to-paper/flow/throw/flow-throw-foreach-catch.blade.php)

- [x] Tabelle 1, Zeile 65 · Eigene Header-Farbe

### [pages/tw-graph/samples/documentation/idea-to-paper/flow/throw/flow-throw-foreach.blade.php](../../packages/gunreip/laravel-translation-workbench/resources/views/pages/tw-graph/samples/documentation/idea-to-paper/flow/throw/flow-throw-foreach.blade.php)

- [x] Tabelle 1, Zeile 65 · Eigene Header-Farbe

### [pages/tw-graph/samples/documentation/idea-to-paper/flow/throw/flow-throw-propagation.blade.php](../../packages/gunreip/laravel-translation-workbench/resources/views/pages/tw-graph/samples/documentation/idea-to-paper/flow/throw/flow-throw-propagation.blade.php)

- [x] Tabelle 1, Zeile 65 · Eigene Header-Farbe

### [pages/tw-graph/samples/documentation/idea-to-paper/flow/throw/flow-throw-rethrow.blade.php](../../packages/gunreip/laravel-translation-workbench/resources/views/pages/tw-graph/samples/documentation/idea-to-paper/flow/throw/flow-throw-rethrow.blade.php)

- [x] Tabelle 1, Zeile 65 · Eigene Header-Farbe

### [pages/tw-graph/samples/documentation/idea-to-paper/flow/throw/flow-throw-return-finally.blade.php](../../packages/gunreip/laravel-translation-workbench/resources/views/pages/tw-graph/samples/documentation/idea-to-paper/flow/throw/flow-throw-return-finally.blade.php)

- [x] Tabelle 1, Zeile 65 · Eigene Header-Farbe

### [pages/tw-graph/samples/documentation/idea-to-paper/flow/throw/flow-throw-test.blade.php](../../packages/gunreip/laravel-translation-workbench/resources/views/pages/tw-graph/samples/documentation/idea-to-paper/flow/throw/flow-throw-test.blade.php)

- [x] Tabelle 1, Zeile 49 · Eigene Header-Farbe

### [pages/tw-graph/samples/documentation/idea-to-paper/flow/throw/flow-throw-unhandled.blade.php](../../packages/gunreip/laravel-translation-workbench/resources/views/pages/tw-graph/samples/documentation/idea-to-paper/flow/throw/flow-throw-unhandled.blade.php)

- [x] Tabelle 1, Zeile 65 · Eigene Header-Farbe

### [pages/tw-graph/samples/documentation/idea-to-paper/flow/throw/index.blade.php](../../packages/gunreip/laravel-translation-workbench/resources/views/pages/tw-graph/samples/documentation/idea-to-paper/flow/throw/index.blade.php)

- [x] Tabelle 1, Zeile 99

### [pages/tw-graph/samples/documentation/idea-to-paper/flow/try-catch/flow-try-catch-basic.blade.php](../../packages/gunreip/laravel-translation-workbench/resources/views/pages/tw-graph/samples/documentation/idea-to-paper/flow/try-catch/flow-try-catch-basic.blade.php)

- [x] Tabelle 1, Zeile 64 · Eigene Header-Farbe

### [pages/tw-graph/samples/documentation/idea-to-paper/flow/try-catch/flow-try-catch-finally.blade.php](../../packages/gunreip/laravel-translation-workbench/resources/views/pages/tw-graph/samples/documentation/idea-to-paper/flow/try-catch/flow-try-catch-finally.blade.php)

- [x] Tabelle 1, Zeile 64 · Eigene Header-Farbe

### [pages/tw-graph/samples/documentation/idea-to-paper/flow/try-catch/flow-try-catch-foreach-try.blade.php](../../packages/gunreip/laravel-translation-workbench/resources/views/pages/tw-graph/samples/documentation/idea-to-paper/flow/try-catch/flow-try-catch-foreach-try.blade.php)

- [x] Tabelle 1, Zeile 64 · Eigene Header-Farbe

### [pages/tw-graph/samples/documentation/idea-to-paper/flow/try-catch/flow-try-catch-if-try.blade.php](../../packages/gunreip/laravel-translation-workbench/resources/views/pages/tw-graph/samples/documentation/idea-to-paper/flow/try-catch/flow-try-catch-if-try.blade.php)

- [x] Tabelle 1, Zeile 64 · Eigene Header-Farbe

### [pages/tw-graph/samples/documentation/idea-to-paper/flow/try-catch/flow-try-catch-multiple.blade.php](../../packages/gunreip/laravel-translation-workbench/resources/views/pages/tw-graph/samples/documentation/idea-to-paper/flow/try-catch/flow-try-catch-multiple.blade.php)

- [x] Tabelle 1, Zeile 64 · Eigene Header-Farbe

### [pages/tw-graph/samples/documentation/idea-to-paper/flow/try-catch/flow-try-catch-try-foreach.blade.php](../../packages/gunreip/laravel-translation-workbench/resources/views/pages/tw-graph/samples/documentation/idea-to-paper/flow/try-catch/flow-try-catch-try-foreach.blade.php)

- [x] Tabelle 1, Zeile 64 · Eigene Header-Farbe

### [pages/tw-graph/samples/documentation/idea-to-paper/flow/try-catch/flow-try-catch-try-if-finally.blade.php](../../packages/gunreip/laravel-translation-workbench/resources/views/pages/tw-graph/samples/documentation/idea-to-paper/flow/try-catch/flow-try-catch-try-if-finally.blade.php)

- [x] Tabelle 1, Zeile 64 · Eigene Header-Farbe

### [pages/tw-graph/samples/documentation/idea-to-paper/flow/try-catch/flow-try-catch-while-try-finally.blade.php](../../packages/gunreip/laravel-translation-workbench/resources/views/pages/tw-graph/samples/documentation/idea-to-paper/flow/try-catch/flow-try-catch-while-try-finally.blade.php)

- [x] Tabelle 1, Zeile 64 · Eigene Header-Farbe

### [pages/tw-graph/samples/documentation/idea-to-paper/flow/while/flow-while-action-sequence.blade.php](../../packages/gunreip/laravel-translation-workbench/resources/views/pages/tw-graph/samples/documentation/idea-to-paper/flow/while/flow-while-action-sequence.blade.php)

- [x] Tabelle 1, Zeile 67 · Eigene Header-Farbe

### [pages/tw-graph/samples/documentation/idea-to-paper/flow/while/flow-while-basic.blade.php](../../packages/gunreip/laravel-translation-workbench/resources/views/pages/tw-graph/samples/documentation/idea-to-paper/flow/while/flow-while-basic.blade.php)

- [x] Tabelle 1, Zeile 66 · Eigene Header-Farbe

### [pages/tw-graph/samples/documentation/idea-to-paper/flow/while/flow-while-if.blade.php](../../packages/gunreip/laravel-translation-workbench/resources/views/pages/tw-graph/samples/documentation/idea-to-paper/flow/while/flow-while-if.blade.php)

- [x] Tabelle 1, Zeile 67 · Eigene Header-Farbe

### [pages/tw-graph/samples/documentation/idea-to-paper/flow/while/flow-while-independent.blade.php](../../packages/gunreip/laravel-translation-workbench/resources/views/pages/tw-graph/samples/documentation/idea-to-paper/flow/while/flow-while-independent.blade.php)

- [x] Tabelle 1, Zeile 67 · Eigene Header-Farbe

### [pages/tw-graph/samples/documentation/idea-to-paper/flow/while/flow-while-mixed.blade.php](../../packages/gunreip/laravel-translation-workbench/resources/views/pages/tw-graph/samples/documentation/idea-to-paper/flow/while/flow-while-mixed.blade.php)

- [x] Tabelle 1, Zeile 67 · Eigene Header-Farbe

### [pages/tw-graph/samples/documentation/idea-to-paper/flow/while/flow-while-multiple-actions.blade.php](../../packages/gunreip/laravel-translation-workbench/resources/views/pages/tw-graph/samples/documentation/idea-to-paper/flow/while/flow-while-multiple-actions.blade.php)

- [x] Tabelle 1, Zeile 68 · Eigene Header-Farbe

### [pages/tw-graph/samples/documentation/idea-to-paper/flow/while/flow-while-nested.blade.php](../../packages/gunreip/laravel-translation-workbench/resources/views/pages/tw-graph/samples/documentation/idea-to-paper/flow/while/flow-while-nested.blade.php)

- [x] Tabelle 1, Zeile 68 · Eigene Header-Farbe

### [pages/tw-graph/samples/documentation/idea-to-paper/flow/while/flow-while-switch.blade.php](../../packages/gunreip/laravel-translation-workbench/resources/views/pages/tw-graph/samples/documentation/idea-to-paper/flow/while/flow-while-switch.blade.php)

- [x] Tabelle 1, Zeile 67 · Eigene Header-Farbe

### [pages/tw-graph/samples/documentation/idea-to-paper/flow/while/flow-while-test.blade.php](../../packages/gunreip/laravel-translation-workbench/resources/views/pages/tw-graph/samples/documentation/idea-to-paper/flow/while/flow-while-test.blade.php)

- [x] Tabelle 1, Zeile 22
- [x] Tabelle 2, Zeile 196 · Eigene Header-Farbe

### [pages/tw-graph/samples/documentation/idea-to-paper/parts/parts-chain.blade.php](../../packages/gunreip/laravel-translation-workbench/resources/views/pages/tw-graph/samples/documentation/idea-to-paper/parts/parts-chain.blade.php)

- [x] Tabelle 1, Zeile 52 · Eigene Header-Farbe

### [pages/tw-graph/samples/documentation/idea-to-paper/parts/parts-end.blade.php](../../packages/gunreip/laravel-translation-workbench/resources/views/pages/tw-graph/samples/documentation/idea-to-paper/parts/parts-end.blade.php)

- [x] Tabelle 1, Zeile 100 · Eigene Header-Farbe

### [pages/tw-graph/samples/documentation/idea-to-paper/parts/parts-fusion.blade.php](../../packages/gunreip/laravel-translation-workbench/resources/views/pages/tw-graph/samples/documentation/idea-to-paper/parts/parts-fusion.blade.php)

- [x] Tabelle 1, Zeile 135 · Eigene Header-Farbe

### [pages/tw-graph/samples/documentation/idea-to-paper/parts/parts-sideways.blade.php](../../packages/gunreip/laravel-translation-workbench/resources/views/pages/tw-graph/samples/documentation/idea-to-paper/parts/parts-sideways.blade.php)

- [x] Tabelle 1, Zeile 68 · Eigene Header-Farbe

### [pages/tw-graph/samples/documentation/idea-to-paper/paths/paths-branch-extension.blade.php](../../packages/gunreip/laravel-translation-workbench/resources/views/pages/tw-graph/samples/documentation/idea-to-paper/paths/paths-branch-extension.blade.php)

- [x] Tabelle 1, Zeile 50 · Eigene Header-Farbe

### [pages/tw-graph/samples/documentation/idea-to-paper/paths/paths-branch-return-bridge.blade.php](../../packages/gunreip/laravel-translation-workbench/resources/views/pages/tw-graph/samples/documentation/idea-to-paper/paths/paths-branch-return-bridge.blade.php)

- [x] Tabelle 1, Zeile 50 · Eigene Header-Farbe

### [pages/tw-graph/samples/documentation/idea-to-paper/paths/paths-branch-return-extension.blade.php](../../packages/gunreip/laravel-translation-workbench/resources/views/pages/tw-graph/samples/documentation/idea-to-paper/paths/paths-branch-return-extension.blade.php)

- [x] Tabelle 1, Zeile 50 · Eigene Header-Farbe

### [pages/tw-graph/samples/documentation/idea-to-paper/paths/paths-branch-return.blade.php](../../packages/gunreip/laravel-translation-workbench/resources/views/pages/tw-graph/samples/documentation/idea-to-paper/paths/paths-branch-return.blade.php)

- [x] Tabelle 1, Zeile 50 · Eigene Header-Farbe

### [pages/tw-graph/samples/documentation/idea-to-paper/paths/paths-branch.blade.php](../../packages/gunreip/laravel-translation-workbench/resources/views/pages/tw-graph/samples/documentation/idea-to-paper/paths/paths-branch.blade.php)

- [x] Tabelle 1, Zeile 50 · Eigene Header-Farbe

### [pages/tw-graph/samples/documentation/idea-to-paper/paths/paths-merge-extension.blade.php](../../packages/gunreip/laravel-translation-workbench/resources/views/pages/tw-graph/samples/documentation/idea-to-paper/paths/paths-merge-extension.blade.php)

- [x] Tabelle 1, Zeile 50 · Eigene Header-Farbe

### [pages/tw-graph/samples/documentation/idea-to-paper/paths/paths-merge.blade.php](../../packages/gunreip/laravel-translation-workbench/resources/views/pages/tw-graph/samples/documentation/idea-to-paper/paths/paths-merge.blade.php)

- [x] Tabelle 1, Zeile 50 · Eigene Header-Farbe

### [pages/tw-graph/samples/documentation/idea-to-paper/paths/paths-stem-detour.blade.php](../../packages/gunreip/laravel-translation-workbench/resources/views/pages/tw-graph/samples/documentation/idea-to-paper/paths/paths-stem-detour.blade.php)

- [x] Tabelle 1, Zeile 70 · Eigene Header-Farbe

### [pages/tw-graph/samples/documentation/idea-to-paper/paths/paths-trunk.blade.php](../../packages/gunreip/laravel-translation-workbench/resources/views/pages/tw-graph/samples/documentation/idea-to-paper/paths/paths-trunk.blade.php)

- [x] Tabelle 1, Zeile 50 · Eigene Header-Farbe

### [pages/tw-graph/samples/documentation/idea-to-paper/primitives/primitives-arc.blade.php](../../packages/gunreip/laravel-translation-workbench/resources/views/pages/tw-graph/samples/documentation/idea-to-paper/primitives/primitives-arc.blade.php)

- [x] Tabelle 1, Zeile 189

### [pages/tw-graph/samples/documentation/idea-to-paper/primitives/primitives-connector.blade.php](../../packages/gunreip/laravel-translation-workbench/resources/views/pages/tw-graph/samples/documentation/idea-to-paper/primitives/primitives-connector.blade.php)

- [x] Tabelle 1, Zeile 176 · Eigene Header-Farbe

### [pages/tw-graph/samples/documentation/idea-to-paper/primitives/primitives-joint-arrow.blade.php](../../packages/gunreip/laravel-translation-workbench/resources/views/pages/tw-graph/samples/documentation/idea-to-paper/primitives/primitives-joint-arrow.blade.php)

- [x] Tabelle 1, Zeile 181 · Eigene Header-Farbe

### [pages/tw-graph/samples/documentation/idea-to-paper/primitives/primitives-line-jump.blade.php](../../packages/gunreip/laravel-translation-workbench/resources/views/pages/tw-graph/samples/documentation/idea-to-paper/primitives/primitives-line-jump.blade.php)

- [x] Tabelle 1, Zeile 118 · Eigene Header-Farbe

### [pages/tw-graph/samples/documentation/idea-to-paper/primitives/primitives-line.blade.php](../../packages/gunreip/laravel-translation-workbench/resources/views/pages/tw-graph/samples/documentation/idea-to-paper/primitives/primitives-line.blade.php)

- [x] Tabelle 1, Zeile 360 · Eigene Header-Farbe

### [pages/tw-graph/samples/documentation/idea-to-paper/primitives/primitives-node.blade.php](../../packages/gunreip/laravel-translation-workbench/resources/views/pages/tw-graph/samples/documentation/idea-to-paper/primitives/primitives-node.blade.php)

- [x] Tabelle 1, Zeile 117 · Eigene Header-Farbe

### [pages/tw-graph/samples/documentation/idea-to-paper/primitives/primitives-text-label.blade.php](../../packages/gunreip/laravel-translation-workbench/resources/views/pages/tw-graph/samples/documentation/idea-to-paper/primitives/primitives-text-label.blade.php)

- [x] Tabelle 1, Zeile 186 · Eigene Header-Farbe

### [pages/tw-graph/samples/documentation/idea-to-paper/props-and-connections/parts/chain.blade.php](../../packages/gunreip/laravel-translation-workbench/resources/views/pages/tw-graph/samples/documentation/idea-to-paper/props-and-connections/parts/chain.blade.php)

- [x] Tabelle 1, Zeile 11
- [x] Tabelle 2, Zeile 77
- [x] Tabelle 3, Zeile 122
- [x] Tabelle 4, Zeile 150
- [x] Tabelle 5, Zeile 238
- [x] Tabelle 6, Zeile 290
- [x] Tabelle 7, Zeile 384
- [x] Tabelle 8, Zeile 478
- [x] Tabelle 9, Zeile 563
- [x] Tabelle 10, Zeile 651
- [x] Tabelle 11, Zeile 703
- [x] Tabelle 12, Zeile 797
- [x] Tabelle 13, Zeile 894
- [x] Tabelle 14, Zeile 952
- [x] Tabelle 15, Zeile 1052
- [x] Tabelle 16, Zeile 1093

### [pages/tw-graph/samples/documentation/idea-to-paper/props-and-connections/parts/end.blade.php](../../packages/gunreip/laravel-translation-workbench/resources/views/pages/tw-graph/samples/documentation/idea-to-paper/props-and-connections/parts/end.blade.php)

- [x] Tabelle 1, Zeile 11
- [x] Tabelle 2, Zeile 102
- [x] Tabelle 3, Zeile 130
- [x] Tabelle 4, Zeile 233

### [pages/tw-graph/samples/documentation/idea-to-paper/props-and-connections/parts/fusion.blade.php](../../packages/gunreip/laravel-translation-workbench/resources/views/pages/tw-graph/samples/documentation/idea-to-paper/props-and-connections/parts/fusion.blade.php)

- [x] Tabelle 1, Zeile 11
- [x] Tabelle 2, Zeile 78
- [x] Tabelle 3, Zeile 111
- [x] Tabelle 4, Zeile 156

### [pages/tw-graph/samples/documentation/idea-to-paper/props-and-connections/parts/sideways.blade.php](../../packages/gunreip/laravel-translation-workbench/resources/views/pages/tw-graph/samples/documentation/idea-to-paper/props-and-connections/parts/sideways.blade.php)

- [x] Tabelle 1, Zeile 11
- [x] Tabelle 2, Zeile 198
- [x] Tabelle 3, Zeile 226
- [x] Tabelle 4, Zeile 288
- [x] Tabelle 5, Zeile 324
- [x] Tabelle 6, Zeile 358
- [x] Tabelle 7, Zeile 410
- [x] Tabelle 8, Zeile 504
- [x] Tabelle 9, Zeile 609

### [pages/tw-graph/samples/documentation/idea-to-paper/props-and-connections/parts/split.blade.php](../../packages/gunreip/laravel-translation-workbench/resources/views/pages/tw-graph/samples/documentation/idea-to-paper/props-and-connections/parts/split.blade.php)

- [x] Tabelle 1, Zeile 10
- [x] Tabelle 2, Zeile 81
- [x] Tabelle 3, Zeile 155

### [pages/tw-graph/samples/documentation/idea-to-paper/props-and-connections/parts/start.blade.php](../../packages/gunreip/laravel-translation-workbench/resources/views/pages/tw-graph/samples/documentation/idea-to-paper/props-and-connections/parts/start.blade.php)

- [x] Tabelle 1, Zeile 11
- [x] Tabelle 2, Zeile 144
- [x] Tabelle 3, Zeile 178
- [x] Tabelle 4, Zeile 206
- [x] Tabelle 5, Zeile 258
- [x] Tabelle 6, Zeile 352
- [x] Tabelle 7, Zeile 446
- [x] Tabelle 8, Zeile 539

### [pages/tw-graph/samples/documentation/idea-to-paper/props-and-connections/strang/branch-end.blade.php](../../packages/gunreip/laravel-translation-workbench/resources/views/pages/tw-graph/samples/documentation/idea-to-paper/props-and-connections/strang/branch-end.blade.php)

- [x] Tabelle 1, Zeile 11
- [x] Tabelle 2, Zeile 96
- [x] Tabelle 3, Zeile 124
- [x] Tabelle 4, Zeile 228

### [pages/tw-graph/samples/documentation/idea-to-paper/props-and-connections/strang/branch-left.blade.php](../../packages/gunreip/laravel-translation-workbench/resources/views/pages/tw-graph/samples/documentation/idea-to-paper/props-and-connections/strang/branch-left.blade.php)

- [x] Tabelle 1, Zeile 11
- [x] Tabelle 2, Zeile 126
- [x] Tabelle 3, Zeile 154
- [x] Tabelle 4, Zeile 181
- [x] Tabelle 5, Zeile 275
- [x] Tabelle 6, Zeile 372
- [x] Tabelle 7, Zeile 399
- [x] Tabelle 8, Zeile 426
- [x] Tabelle 9, Zeile 520
- [x] Tabelle 10, Zeile 620
- [x] Tabelle 11, Zeile 671
- [x] Tabelle 12, Zeile 762
- [x] Tabelle 13, Zeile 831
- [x] Tabelle 14, Zeile 858
- [x] Tabelle 15, Zeile 952
- [x] Tabelle 16, Zeile 1052
- [x] Tabelle 17, Zeile 1133
- [x] Tabelle 18, Zeile 1184
- [x] Tabelle 19, Zeile 1275
- [x] Tabelle 20, Zeile 1302
- [x] Tabelle 21, Zeile 1396
- [x] Tabelle 22, Zeile 1493
- [x] Tabelle 23, Zeile 1587
- [x] Tabelle 24, Zeile 1620
- [x] Tabelle 25, Zeile 1647
- [x] Tabelle 26, Zeile 1741
- [x] Tabelle 27, Zeile 1844
- [x] Tabelle 28, Zeile 1914

### [pages/tw-graph/samples/documentation/idea-to-paper/props-and-connections/strang/branch-right.blade.php](../../packages/gunreip/laravel-translation-workbench/resources/views/pages/tw-graph/samples/documentation/idea-to-paper/props-and-connections/strang/branch-right.blade.php)

- [x] Tabelle 1, Zeile 11
- [x] Tabelle 2, Zeile 126
- [x] Tabelle 3, Zeile 154
- [x] Tabelle 4, Zeile 181
- [x] Tabelle 5, Zeile 275
- [x] Tabelle 6, Zeile 372
- [x] Tabelle 7, Zeile 399
- [x] Tabelle 8, Zeile 426
- [x] Tabelle 9, Zeile 520
- [x] Tabelle 10, Zeile 620
- [x] Tabelle 11, Zeile 671
- [x] Tabelle 12, Zeile 762
- [x] Tabelle 13, Zeile 831
- [x] Tabelle 14, Zeile 858
- [x] Tabelle 15, Zeile 952
- [x] Tabelle 16, Zeile 1052
- [x] Tabelle 17, Zeile 1133
- [x] Tabelle 18, Zeile 1184
- [x] Tabelle 19, Zeile 1275
- [x] Tabelle 20, Zeile 1302
- [x] Tabelle 21, Zeile 1396
- [x] Tabelle 22, Zeile 1493
- [x] Tabelle 23, Zeile 1587
- [x] Tabelle 24, Zeile 1620
- [x] Tabelle 25, Zeile 1647
- [x] Tabelle 26, Zeile 1741
- [x] Tabelle 27, Zeile 1844
- [x] Tabelle 28, Zeile 1914

### [pages/tw-graph/samples/documentation/idea-to-paper/props-and-connections/strang/flow-if-else.blade.php](../../packages/gunreip/laravel-translation-workbench/resources/views/pages/tw-graph/samples/documentation/idea-to-paper/props-and-connections/strang/flow-if-else.blade.php)

- [x] Tabelle 1, Zeile 11
- [x] Tabelle 2, Zeile 230
- [x] Tabelle 3, Zeile 258
- [x] Tabelle 4, Zeile 346
- [x] Tabelle 5, Zeile 421
- [x] Tabelle 6, Zeile 455
- [x] Tabelle 7, Zeile 492
- [x] Tabelle 8, Zeile 585
- [x] Tabelle 9, Zeile 622
- [x] Tabelle 10, Zeile 643
- [x] Tabelle 11, Zeile 670
- [x] Tabelle 12, Zeile 764
- [x] Tabelle 13, Zeile 864
- [x] Tabelle 14, Zeile 891
- [x] Tabelle 15, Zeile 985
- [x] Tabelle 16, Zeile 1082
- [x] Tabelle 17, Zeile 1109
- [x] Tabelle 18, Zeile 1203
- [x] Tabelle 19, Zeile 1311

### [pages/tw-graph/samples/documentation/idea-to-paper/props-and-connections/strang/flow-if-elseif-multi.blade.php](../../packages/gunreip/laravel-translation-workbench/resources/views/pages/tw-graph/samples/documentation/idea-to-paper/props-and-connections/strang/flow-if-elseif-multi.blade.php)

- [x] Tabelle 1, Zeile 11
- [x] Tabelle 2, Zeile 156
- [x] Tabelle 3, Zeile 184
- [x] Tabelle 4, Zeile 272
- [x] Tabelle 5, Zeile 347
- [x] Tabelle 6, Zeile 381
- [x] Tabelle 7, Zeile 418
- [x] Tabelle 8, Zeile 469
- [x] Tabelle 9, Zeile 563
- [x] Tabelle 10, Zeile 638
- [x] Tabelle 11, Zeile 672
- [x] Tabelle 12, Zeile 712
- [x] Tabelle 13, Zeile 799
- [x] Tabelle 14, Zeile 836
- [x] Tabelle 15, Zeile 857
- [x] Tabelle 16, Zeile 884
- [x] Tabelle 17, Zeile 978
- [x] Tabelle 18, Zeile 1092

### [pages/tw-graph/samples/documentation/idea-to-paper/props-and-connections/strang/flow-if-elseif.blade.php](../../packages/gunreip/laravel-translation-workbench/resources/views/pages/tw-graph/samples/documentation/idea-to-paper/props-and-connections/strang/flow-if-elseif.blade.php)

- [x] Tabelle 1, Zeile 11
- [x] Tabelle 2, Zeile 156
- [x] Tabelle 3, Zeile 184
- [x] Tabelle 4, Zeile 272
- [x] Tabelle 5, Zeile 341
- [x] Tabelle 6, Zeile 375
- [x] Tabelle 7, Zeile 412
- [x] Tabelle 8, Zeile 457
- [x] Tabelle 9, Zeile 551
- [x] Tabelle 10, Zeile 626
- [x] Tabelle 11, Zeile 660
- [x] Tabelle 12, Zeile 700
- [x] Tabelle 13, Zeile 787
- [x] Tabelle 14, Zeile 824
- [x] Tabelle 15, Zeile 845
- [x] Tabelle 16, Zeile 872
- [x] Tabelle 17, Zeile 966
- [x] Tabelle 18, Zeile 1080

### [pages/tw-graph/samples/documentation/idea-to-paper/props-and-connections/strang/flow-if-ternary.blade.php](../../packages/gunreip/laravel-translation-workbench/resources/views/pages/tw-graph/samples/documentation/idea-to-paper/props-and-connections/strang/flow-if-ternary.blade.php)

- [x] Tabelle 1, Zeile 11
- [x] Tabelle 2, Zeile 192
- [x] Tabelle 3, Zeile 220
- [x] Tabelle 4, Zeile 241
- [x] Tabelle 5, Zeile 268
- [x] Tabelle 6, Zeile 362
- [x] Tabelle 7, Zeile 462
- [x] Tabelle 8, Zeile 550
- [x] Tabelle 9, Zeile 625
- [x] Tabelle 10, Zeile 659
- [x] Tabelle 11, Zeile 696
- [x] Tabelle 12, Zeile 783
- [x] Tabelle 13, Zeile 831

### [pages/tw-graph/samples/documentation/idea-to-paper/props-and-connections/strang/flow-if.blade.php](../../packages/gunreip/laravel-translation-workbench/resources/views/pages/tw-graph/samples/documentation/idea-to-paper/props-and-connections/strang/flow-if.blade.php)

- [x] Tabelle 1, Zeile 11
- [x] Tabelle 2, Zeile 193
- [x] Tabelle 3, Zeile 221
- [x] Tabelle 4, Zeile 308
- [x] Tabelle 5, Zeile 345
- [x] Tabelle 6, Zeile 366
- [x] Tabelle 7, Zeile 393
- [x] Tabelle 8, Zeile 487
- [x] Tabelle 9, Zeile 587
- [x] Tabelle 10, Zeile 675
- [x] Tabelle 11, Zeile 750
- [x] Tabelle 12, Zeile 784
- [x] Tabelle 13, Zeile 832

### [pages/tw-graph/samples/documentation/idea-to-paper/props-and-connections/strang/flow-start.blade.php](../../packages/gunreip/laravel-translation-workbench/resources/views/pages/tw-graph/samples/documentation/idea-to-paper/props-and-connections/strang/flow-start.blade.php)

- [x] Tabelle 1, Zeile 11
- [x] Tabelle 2, Zeile 132
- [x] Tabelle 3, Zeile 160
- [x] Tabelle 4, Zeile 212
- [x] Tabelle 5, Zeile 294
- [x] Tabelle 6, Zeile 321
- [x] Tabelle 7, Zeile 415
- [x] Tabelle 8, Zeile 512
- [x] Tabelle 9, Zeile 606
- [x] Tabelle 10, Zeile 711

### [pages/tw-graph/samples/documentation/idea-to-paper/props-and-connections/strang/flow-step.blade.php](../../packages/gunreip/laravel-translation-workbench/resources/views/pages/tw-graph/samples/documentation/idea-to-paper/props-and-connections/strang/flow-step.blade.php)

- [x] Tabelle 1, Zeile 11
- [x] Tabelle 2, Zeile 145
- [x] Tabelle 3, Zeile 173
- [x] Tabelle 4, Zeile 261
- [x] Tabelle 5, Zeile 282
- [x] Tabelle 6, Zeile 309
- [x] Tabelle 7, Zeile 409
- [x] Tabelle 8, Zeile 526

### [pages/tw-graph/samples/documentation/idea-to-paper/props-and-connections/strang/flow-switch-case.blade.php](../../packages/gunreip/laravel-translation-workbench/resources/views/pages/tw-graph/samples/documentation/idea-to-paper/props-and-connections/strang/flow-switch-case.blade.php)

- [x] Tabelle 1, Zeile 21
- [x] Tabelle 2, Zeile 131
- [x] Tabelle 3, Zeile 159
- [x] Tabelle 4, Zeile 259
- [x] Tabelle 5, Zeile 348
- [x] Tabelle 6, Zeile 456
- [x] Tabelle 7, Zeile 512
- [x] Tabelle 8, Zeile 627
- [x] Tabelle 9, Zeile 721
- [x] Tabelle 10, Zeile 760
- [x] Tabelle 11, Zeile 869
- [x] Tabelle 12, Zeile 994
- [x] Tabelle 13, Zeile 1102
- [x] Tabelle 14, Zeile 1208
- [x] Tabelle 15, Zeile 1259
- [x] Tabelle 16, Zeile 1354

### [pages/tw-graph/samples/documentation/idea-to-paper/props-and-connections/strang/flow-while.blade.php](../../packages/gunreip/laravel-translation-workbench/resources/views/pages/tw-graph/samples/documentation/idea-to-paper/props-and-connections/strang/flow-while.blade.php)

- [x] Tabelle 1, Zeile 10
- [x] Tabelle 2, Zeile 69
- [x] Tabelle 3, Zeile 93
- [x] Tabelle 4, Zeile 180
- [x] Tabelle 5, Zeile 285
- [x] Tabelle 6, Zeile 372

### [pages/tw-graph/samples/documentation/idea-to-paper/props-and-connections/strang/merge-left.blade.php](../../packages/gunreip/laravel-translation-workbench/resources/views/pages/tw-graph/samples/documentation/idea-to-paper/props-and-connections/strang/merge-left.blade.php)

- [x] Tabelle 1, Zeile 11
- [x] Tabelle 2, Zeile 217
- [x] Tabelle 3, Zeile 245
- [x] Tabelle 4, Zeile 327
- [x] Tabelle 5, Zeile 354
- [x] Tabelle 6, Zeile 448
- [x] Tabelle 7, Zeile 547
- [x] Tabelle 8, Zeile 629
- [x] Tabelle 9, Zeile 656
- [x] Tabelle 10, Zeile 750
- [x] Tabelle 11, Zeile 847
- [x] Tabelle 12, Zeile 887
- [x] Tabelle 13, Zeile 909
- [x] Tabelle 14, Zeile 978
- [x] Tabelle 15, Zeile 1005
- [x] Tabelle 16, Zeile 1099
- [x] Tabelle 17, Zeile 1199
- [x] Tabelle 18, Zeile 1221
- [x] Tabelle 19, Zeile 1236
- [x] Tabelle 20, Zeile 1263
- [x] Tabelle 21, Zeile 1290
- [x] Tabelle 22, Zeile 1384
- [x] Tabelle 23, Zeile 1487
- [x] Tabelle 24, Zeile 1502
- [x] Tabelle 25, Zeile 1529
- [x] Tabelle 26, Zeile 1556
- [x] Tabelle 27, Zeile 1650
- [x] Tabelle 28, Zeile 1753
- [x] Tabelle 29, Zeile 1775
- [x] Tabelle 30, Zeile 1790
- [x] Tabelle 31, Zeile 1817
- [x] Tabelle 32, Zeile 1911
- [x] Tabelle 33, Zeile 2010
- [x] Tabelle 34, Zeile 2093

### [pages/tw-graph/samples/documentation/idea-to-paper/props-and-connections/strang/merge-right.blade.php](../../packages/gunreip/laravel-translation-workbench/resources/views/pages/tw-graph/samples/documentation/idea-to-paper/props-and-connections/strang/merge-right.blade.php)

- [x] Tabelle 1, Zeile 11
- [x] Tabelle 2, Zeile 217
- [x] Tabelle 3, Zeile 245
- [x] Tabelle 4, Zeile 327
- [x] Tabelle 5, Zeile 354
- [x] Tabelle 6, Zeile 448
- [x] Tabelle 7, Zeile 547
- [x] Tabelle 8, Zeile 629
- [x] Tabelle 9, Zeile 656
- [x] Tabelle 10, Zeile 750
- [x] Tabelle 11, Zeile 847
- [x] Tabelle 12, Zeile 887
- [x] Tabelle 13, Zeile 909
- [x] Tabelle 14, Zeile 978
- [x] Tabelle 15, Zeile 1005
- [x] Tabelle 16, Zeile 1099
- [x] Tabelle 17, Zeile 1199
- [x] Tabelle 18, Zeile 1221
- [x] Tabelle 19, Zeile 1236
- [x] Tabelle 20, Zeile 1263
- [x] Tabelle 21, Zeile 1290
- [x] Tabelle 22, Zeile 1384
- [x] Tabelle 23, Zeile 1487
- [x] Tabelle 24, Zeile 1502
- [x] Tabelle 25, Zeile 1529
- [x] Tabelle 26, Zeile 1556
- [x] Tabelle 27, Zeile 1650
- [x] Tabelle 28, Zeile 1753
- [x] Tabelle 29, Zeile 1775
- [x] Tabelle 30, Zeile 1790
- [x] Tabelle 31, Zeile 1817
- [x] Tabelle 32, Zeile 1911
- [x] Tabelle 33, Zeile 2010
- [x] Tabelle 34, Zeile 2093

### [pages/tw-graph/samples/documentation/idea-to-paper/props-and-connections/strang/rekey-source-left.blade.php](../../packages/gunreip/laravel-translation-workbench/resources/views/pages/tw-graph/samples/documentation/idea-to-paper/props-and-connections/strang/rekey-source-left.blade.php)

- [x] Tabelle 1, Zeile 11
- [x] Tabelle 2, Zeile 132
- [x] Tabelle 3, Zeile 160
- [x] Tabelle 4, Zeile 242
- [x] Tabelle 5, Zeile 269
- [x] Tabelle 6, Zeile 363
- [x] Tabelle 7, Zeile 460
- [x] Tabelle 8, Zeile 542
- [x] Tabelle 9, Zeile 569
- [x] Tabelle 10, Zeile 663
- [x] Tabelle 11, Zeile 760
- [x] Tabelle 12, Zeile 800
- [x] Tabelle 13, Zeile 869
- [x] Tabelle 14, Zeile 896
- [x] Tabelle 15, Zeile 990
- [x] Tabelle 16, Zeile 1090
- [x] Tabelle 17, Zeile 1134

### [pages/tw-graph/samples/documentation/idea-to-paper/props-and-connections/strang/rekey-source-right.blade.php](../../packages/gunreip/laravel-translation-workbench/resources/views/pages/tw-graph/samples/documentation/idea-to-paper/props-and-connections/strang/rekey-source-right.blade.php)

- [x] Tabelle 1, Zeile 11
- [x] Tabelle 2, Zeile 132
- [x] Tabelle 3, Zeile 160
- [x] Tabelle 4, Zeile 242
- [x] Tabelle 5, Zeile 269
- [x] Tabelle 6, Zeile 363
- [x] Tabelle 7, Zeile 460
- [x] Tabelle 8, Zeile 542
- [x] Tabelle 9, Zeile 569
- [x] Tabelle 10, Zeile 663
- [x] Tabelle 11, Zeile 760
- [x] Tabelle 12, Zeile 800
- [x] Tabelle 13, Zeile 869
- [x] Tabelle 14, Zeile 896
- [x] Tabelle 15, Zeile 990
- [x] Tabelle 16, Zeile 1090
- [x] Tabelle 17, Zeile 1134

### [pages/tw-graph/samples/documentation/idea-to-paper/props-and-connections/strang/rekey-target-left.blade.php](../../packages/gunreip/laravel-translation-workbench/resources/views/pages/tw-graph/samples/documentation/idea-to-paper/props-and-connections/strang/rekey-target-left.blade.php)

- [x] Tabelle 1, Zeile 11
- [x] Tabelle 2, Zeile 114
- [x] Tabelle 3, Zeile 142
- [x] Tabelle 4, Zeile 211
- [x] Tabelle 5, Zeile 238
- [x] Tabelle 6, Zeile 332
- [x] Tabelle 7, Zeile 432
- [x] Tabelle 8, Zeile 526
- [x] Tabelle 9, Zeile 553
- [x] Tabelle 10, Zeile 647
- [x] Tabelle 11, Zeile 754

### [pages/tw-graph/samples/documentation/idea-to-paper/props-and-connections/strang/rekey-target-right.blade.php](../../packages/gunreip/laravel-translation-workbench/resources/views/pages/tw-graph/samples/documentation/idea-to-paper/props-and-connections/strang/rekey-target-right.blade.php)

- [x] Tabelle 1, Zeile 11
- [x] Tabelle 2, Zeile 114
- [x] Tabelle 3, Zeile 142
- [x] Tabelle 4, Zeile 211
- [x] Tabelle 5, Zeile 238
- [x] Tabelle 6, Zeile 332
- [x] Tabelle 7, Zeile 432
- [x] Tabelle 8, Zeile 526
- [x] Tabelle 9, Zeile 553
- [x] Tabelle 10, Zeile 647
- [x] Tabelle 11, Zeile 754

### [pages/tw-graph/samples/documentation/idea-to-paper/props-and-connections/strang/trunk.blade.php](../../packages/gunreip/laravel-translation-workbench/resources/views/pages/tw-graph/samples/documentation/idea-to-paper/props-and-connections/strang/trunk.blade.php)

- [x] Tabelle 1, Zeile 11
- [x] Tabelle 2, Zeile 156
- [x] Tabelle 3, Zeile 184
- [x] Tabelle 4, Zeile 241
- [x] Tabelle 5, Zeile 280
- [x] Tabelle 6, Zeile 374
- [x] Tabelle 7, Zeile 468
- [x] Tabelle 8, Zeile 562
- [x] Tabelle 9, Zeile 662
- [x] Tabelle 10, Zeile 689
- [x] Tabelle 11, Zeile 783
- [x] Tabelle 12, Zeile 880
- [x] Tabelle 13, Zeile 962
- [x] Tabelle 14, Zeile 1056
- [x] Tabelle 15, Zeile 1083
- [x] Tabelle 16, Zeile 1177
- [x] Tabelle 17, Zeile 1286

### [pages/tw-graph/samples/documentation/idea-to-paper/segments/segments-arc.blade.php](../../packages/gunreip/laravel-translation-workbench/resources/views/pages/tw-graph/samples/documentation/idea-to-paper/segments/segments-arc.blade.php)

- [x] Tabelle 1, Zeile 160 · Eigene Header-Farbe

### [pages/tw-graph/samples/documentation/idea-to-paper/segments/segments-fusion.blade.php](../../packages/gunreip/laravel-translation-workbench/resources/views/pages/tw-graph/samples/documentation/idea-to-paper/segments/segments-fusion.blade.php)

- [x] Tabelle 1, Zeile 136 · Eigene Header-Farbe

### [pages/tw-graph/samples/documentation/idea-to-paper/segments/segments-labels.blade.php](../../packages/gunreip/laravel-translation-workbench/resources/views/pages/tw-graph/samples/documentation/idea-to-paper/segments/segments-labels.blade.php)

- [x] Tabelle 1, Zeile 126 · Eigene Header-Farbe
- [x] Tabelle 2, Zeile 237 · Eigene Header-Farbe
- [x] Tabelle 3, Zeile 370 · Eigene Header-Farbe

### [pages/tw-graph/samples/documentation/idea-to-paper/segments/segments-path.blade.php](../../packages/gunreip/laravel-translation-workbench/resources/views/pages/tw-graph/samples/documentation/idea-to-paper/segments/segments-path.blade.php)

- [x] Tabelle 1, Zeile 94 · Eigene Header-Farbe

### [pages/tw-graph/samples/documentation/idea-to-paper/segments/segments-start-end.blade.php](../../packages/gunreip/laravel-translation-workbench/resources/views/pages/tw-graph/samples/documentation/idea-to-paper/segments/segments-start-end.blade.php)

- [x] Tabelle 1, Zeile 93 · Eigene Header-Farbe

### [pages/tw-graph/samples/documentation/idea-to-paper/segments/segments-stem-compressed.blade.php](../../packages/gunreip/laravel-translation-workbench/resources/views/pages/tw-graph/samples/documentation/idea-to-paper/segments/segments-stem-compressed.blade.php)

- [x] Tabelle 1, Zeile 55 · Eigene Header-Farbe

### [pages/tw-graph/samples/documentation/idea-to-paper/segments/segments-step.blade.php](../../packages/gunreip/laravel-translation-workbench/resources/views/pages/tw-graph/samples/documentation/idea-to-paper/segments/segments-step.blade.php)

- [x] Tabelle 1, Zeile 94 · Eigene Header-Farbe

### [pages/tw-graph/samples/documentation/idea-to-paper/strang/branch/branch-continuation.blade.php](../../packages/gunreip/laravel-translation-workbench/resources/views/pages/tw-graph/samples/documentation/idea-to-paper/strang/branch/branch-continuation.blade.php)

- [x] Tabelle 1, Zeile 43 · Eigene Header-Farbe

### [pages/tw-graph/samples/documentation/idea-to-paper/strang/branch/branch-default.blade.php](../../packages/gunreip/laravel-translation-workbench/resources/views/pages/tw-graph/samples/documentation/idea-to-paper/strang/branch/branch-default.blade.php)

- [x] Tabelle 1, Zeile 36 · Eigene Header-Farbe

### [pages/tw-graph/samples/documentation/idea-to-paper/strang/branch/branch-mismatch.blade.php](../../packages/gunreip/laravel-translation-workbench/resources/views/pages/tw-graph/samples/documentation/idea-to-paper/strang/branch/branch-mismatch.blade.php)

- [x] Tabelle 1, Zeile 36 · Eigene Header-Farbe

### [pages/tw-graph/samples/documentation/idea-to-paper/strang/branch/branch-offset.blade.php](../../packages/gunreip/laravel-translation-workbench/resources/views/pages/tw-graph/samples/documentation/idea-to-paper/strang/branch/branch-offset.blade.php)

- [x] Tabelle 1, Zeile 43 · Eigene Header-Farbe

### [pages/tw-graph/samples/documentation/idea-to-paper/strang/branch/branch-return.blade.php](../../packages/gunreip/laravel-translation-workbench/resources/views/pages/tw-graph/samples/documentation/idea-to-paper/strang/branch/branch-return.blade.php)

- [x] Tabelle 1, Zeile 43 · Eigene Header-Farbe

### [pages/tw-graph/samples/documentation/idea-to-paper/strang/branch/branch-step.blade.php](../../packages/gunreip/laravel-translation-workbench/resources/views/pages/tw-graph/samples/documentation/idea-to-paper/strang/branch/branch-step.blade.php)

- [x] Tabelle 1, Zeile 43 · Eigene Header-Farbe

### [pages/tw-graph/samples/documentation/idea-to-paper/strang/merge/merge-aggregated.blade.php](../../packages/gunreip/laravel-translation-workbench/resources/views/pages/tw-graph/samples/documentation/idea-to-paper/strang/merge/merge-aggregated.blade.php)

- [x] Tabelle 1, Zeile 44 · Eigene Header-Farbe

### [pages/tw-graph/samples/documentation/idea-to-paper/strang/merge/merge-default.blade.php](../../packages/gunreip/laravel-translation-workbench/resources/views/pages/tw-graph/samples/documentation/idea-to-paper/strang/merge/merge-default.blade.php)

- [x] Tabelle 1, Zeile 44 · Eigene Header-Farbe

### [pages/tw-graph/samples/documentation/idea-to-paper/strang/merge/merge-extension.blade.php](../../packages/gunreip/laravel-translation-workbench/resources/views/pages/tw-graph/samples/documentation/idea-to-paper/strang/merge/merge-extension.blade.php)

- [x] Tabelle 1, Zeile 44 · Eigene Header-Farbe

### [pages/tw-graph/samples/documentation/idea-to-paper/strang/merge/merge-mismatch.blade.php](../../packages/gunreip/laravel-translation-workbench/resources/views/pages/tw-graph/samples/documentation/idea-to-paper/strang/merge/merge-mismatch.blade.php)

- [x] Tabelle 1, Zeile 44 · Eigene Header-Farbe

### [pages/tw-graph/samples/documentation/idea-to-paper/strang/merge/merge-start.blade.php](../../packages/gunreip/laravel-translation-workbench/resources/views/pages/tw-graph/samples/documentation/idea-to-paper/strang/merge/merge-start.blade.php)

- [x] Tabelle 1, Zeile 44 · Eigene Header-Farbe

### [pages/tw-graph/samples/documentation/idea-to-paper/strang/rekey/rekey-compressed.blade.php](../../packages/gunreip/laravel-translation-workbench/resources/views/pages/tw-graph/samples/documentation/idea-to-paper/strang/rekey/rekey-compressed.blade.php)

- [x] Tabelle 1, Zeile 36 · Eigene Header-Farbe

### [pages/tw-graph/samples/documentation/idea-to-paper/strang/rekey/rekey-default.blade.php](../../packages/gunreip/laravel-translation-workbench/resources/views/pages/tw-graph/samples/documentation/idea-to-paper/strang/rekey/rekey-default.blade.php)

- [x] Tabelle 1, Zeile 36 · Eigene Header-Farbe

### [pages/tw-graph/samples/documentation/idea-to-paper/strang/rekey/rekey-source.blade.php](../../packages/gunreip/laravel-translation-workbench/resources/views/pages/tw-graph/samples/documentation/idea-to-paper/strang/rekey/rekey-source.blade.php)

- [x] Tabelle 1, Zeile 36 · Eigene Header-Farbe

### [pages/tw-graph/samples/documentation/idea-to-paper/strang/rekey/rekey-target.blade.php](../../packages/gunreip/laravel-translation-workbench/resources/views/pages/tw-graph/samples/documentation/idea-to-paper/strang/rekey/rekey-target.blade.php)

- [x] Tabelle 1, Zeile 36 · Eigene Header-Farbe

### [pages/tw-graph/samples/documentation/idea-to-paper/strang/trunk/trunk-default.blade.php](../../packages/gunreip/laravel-translation-workbench/resources/views/pages/tw-graph/samples/documentation/idea-to-paper/strang/trunk/trunk-default.blade.php)

- [x] Tabelle 1, Zeile 38 · Eigene Header-Farbe

### [pages/tw-graph/samples/documentation/idea-to-paper/strang/trunk/trunk-direction.blade.php](../../packages/gunreip/laravel-translation-workbench/resources/views/pages/tw-graph/samples/documentation/idea-to-paper/strang/trunk/trunk-direction.blade.php)

- [x] Tabelle 1, Zeile 38 · Eigene Header-Farbe

### [pages/tw-graph/samples/documentation/idea-to-paper/strang/trunk/trunk-end-cap.blade.php](../../packages/gunreip/laravel-translation-workbench/resources/views/pages/tw-graph/samples/documentation/idea-to-paper/strang/trunk/trunk-end-cap.blade.php)

- [x] Tabelle 1, Zeile 43 · Eigene Header-Farbe

### [pages/tw-graph/samples/documentation/idea-to-paper/strang/trunk/trunk-end-color.blade.php](../../packages/gunreip/laravel-translation-workbench/resources/views/pages/tw-graph/samples/documentation/idea-to-paper/strang/trunk/trunk-end-color.blade.php)

- [x] Tabelle 1, Zeile 43 · Eigene Header-Farbe

### [pages/tw-graph/samples/documentation/idea-to-paper/strang/trunk/trunk-end-default.blade.php](../../packages/gunreip/laravel-translation-workbench/resources/views/pages/tw-graph/samples/documentation/idea-to-paper/strang/trunk/trunk-end-default.blade.php)

- [x] Tabelle 1, Zeile 43 · Eigene Header-Farbe

### [pages/tw-graph/samples/documentation/idea-to-paper/strang/trunk/trunk-end-long-end.blade.php](../../packages/gunreip/laravel-translation-workbench/resources/views/pages/tw-graph/samples/documentation/idea-to-paper/strang/trunk/trunk-end-long-end.blade.php)

- [x] Tabelle 1, Zeile 43 · Eigene Header-Farbe

### [pages/tw-graph/samples/documentation/idea-to-paper/strang/trunk/trunk-end-overview.blade.php](../../packages/gunreip/laravel-translation-workbench/resources/views/pages/tw-graph/samples/documentation/idea-to-paper/strang/trunk/trunk-end-overview.blade.php)

- [x] Tabelle 1, Zeile 45 · Eigene Header-Farbe

### [pages/tw-graph/samples/documentation/idea-to-paper/strang/trunk/trunk-end-wide-label.blade.php](../../packages/gunreip/laravel-translation-workbench/resources/views/pages/tw-graph/samples/documentation/idea-to-paper/strang/trunk/trunk-end-wide-label.blade.php)

- [x] Tabelle 1, Zeile 43 · Eigene Header-Farbe

### [pages/tw-graph/samples/documentation/idea-to-paper/strang/trunk/trunk-start-colors.blade.php](../../packages/gunreip/laravel-translation-workbench/resources/views/pages/tw-graph/samples/documentation/idea-to-paper/strang/trunk/trunk-start-colors.blade.php)

- [x] Tabelle 1, Zeile 32 · Eigene Header-Farbe

### [pages/tw-graph/samples/documentation/idea-to-paper/strang/trunk/trunk-start-compare.blade.php](../../packages/gunreip/laravel-translation-workbench/resources/views/pages/tw-graph/samples/documentation/idea-to-paper/strang/trunk/trunk-start-compare.blade.php)

- [x] Tabelle 1, Zeile 51 · Eigene Header-Farbe

### [pages/tw-graph/samples/documentation/idea-to-paper/strang/trunk/trunk-start-default.blade.php](../../packages/gunreip/laravel-translation-workbench/resources/views/pages/tw-graph/samples/documentation/idea-to-paper/strang/trunk/trunk-start-default.blade.php)

- [x] Tabelle 1, Zeile 43 · Eigene Header-Farbe

### [pages/tw-graph/samples/documentation/idea-to-paper/strang/trunk/trunk-start-long-start.blade.php](../../packages/gunreip/laravel-translation-workbench/resources/views/pages/tw-graph/samples/documentation/idea-to-paper/strang/trunk/trunk-start-long-start.blade.php)

- [x] Tabelle 1, Zeile 43 · Eigene Header-Farbe

### [pages/tw-graph/samples/documentation/idea-to-paper/strang/trunk/trunk-start-overview.blade.php](../../packages/gunreip/laravel-translation-workbench/resources/views/pages/tw-graph/samples/documentation/idea-to-paper/strang/trunk/trunk-start-overview.blade.php)

- [x] Tabelle 1, Zeile 51 · Eigene Header-Farbe

### [pages/tw-graph/samples/documentation/idea-to-paper/strang/trunk/trunk-start-shift.blade.php](../../packages/gunreip/laravel-translation-workbench/resources/views/pages/tw-graph/samples/documentation/idea-to-paper/strang/trunk/trunk-start-shift.blade.php)

- [x] Tabelle 1, Zeile 60 · Eigene Header-Farbe

### [pages/tw-graph/samples/documentation/idea-to-paper/strang/trunk/trunk-start-spacing.blade.php](../../packages/gunreip/laravel-translation-workbench/resources/views/pages/tw-graph/samples/documentation/idea-to-paper/strang/trunk/trunk-start-spacing.blade.php)

- [x] Tabelle 1, Zeile 32 · Eigene Header-Farbe

### [pages/tw-graph/samples/documentation/idea-to-paper/strang/trunk/trunk-start-wide-labels.blade.php](../../packages/gunreip/laravel-translation-workbench/resources/views/pages/tw-graph/samples/documentation/idea-to-paper/strang/trunk/trunk-start-wide-labels.blade.php)

- [x] Tabelle 1, Zeile 32 · Eigene Header-Farbe

### [pages/tw-graph/samples/documentation/idea-to-paper/strang/trunk/trunk-stem-count.blade.php](../../packages/gunreip/laravel-translation-workbench/resources/views/pages/tw-graph/samples/documentation/idea-to-paper/strang/trunk/trunk-stem-count.blade.php)

- [x] Tabelle 1, Zeile 38 · Eigene Header-Farbe

### [pages/tw-graph/samples/documentation/idea-to-paper/strang/trunk/trunk-stem-lengths.blade.php](../../packages/gunreip/laravel-translation-workbench/resources/views/pages/tw-graph/samples/documentation/idea-to-paper/strang/trunk/trunk-stem-lengths.blade.php)

- [x] Tabelle 1, Zeile 38 · Eigene Header-Farbe
