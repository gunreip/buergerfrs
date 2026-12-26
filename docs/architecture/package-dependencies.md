# Einstiegspunkte und Abhängigkeiten

[TODO](refactoring-roadmap.md) · [Prüfliste](legacy-inventory.md)

## Host-App

- [Composer der App](../../composer.json) bindet das Paket über PSR-4 ein. [bootstrap/providers.php](../../bootstrap/providers.php) registriert den [ServiceProvider](../../packages/gunreip/laravel-translation-workbench/src/TranslationWorkbenchServiceProvider.php) explizit. Er registriert 17 Livewire-Aliase.
- [Admin-Routen](../../routes/admin.php) verbinden Workbench, Workflow, Raw Data, Einstellungen und Graph-Seiten. [App-CSS](../../resources/css/app.css) bindet unter anderem die Paketstile für Tabs, Tabellen und TW-Graph ein.
- [Paket-Composer](../../packages/gunreip/laravel-translation-workbench/composer.json) nennt PHP ^8.2, Illuminate 11–13, Livewire 3/4 und PHP-Parser 5. Die Views verwenden Flux. In `src` importieren 19 Dateien Klassen der App, darunter `LocaleCode`, `AppGeneralSettings`, `Locale` und `InteractsWithUserSettings`. Bei einer Ausgliederung zuerst diese Schnittstellen prüfen.

## Verdeckte Verwendungen

| Einstieg | Abhängigkeit |
| --- | --- |
| `translation-workbench.entries` | Registriert `TranslationWorkbench`. [ProfileTranslationWorkbenchFindings::runCase()](../../packages/gunreip/laravel-translation-workbench/src/Console/ProfileTranslationWorkbenchFindings.php#L122) lädt `TranslationWorkbenchEntries` über den Container, setzt Filter und ruft `findings()` per Reflection auf. Vor einer Ablösung prüfen, welche Abfrage das Profiling künftig messen soll. |
| Raw Data | `TranslationWorkbenchRawDataNew` und `TranslationWorkbenchRawDataChainPreview` erben beide von `TranslationWorkbenchRawData`. Der auskommentierte alte Alias ist kein Löschbeleg. |
| `CurrentSourceReview` | Rendert `livewire.entries.current-source-review`. |
| `TranslationWorkbenchWorkflow` | Startet mit `activeTab = legacy`. `workflow/index.blade.php` bindet die Legacy-Ansicht ein. |
| TW-Graph | `DocumentationViewResolver` nutzt nummerierte Dateien und einen festen Paketpfad. |

## Registrierte Artisan-Befehle

„Pipeline“ bezeichnet einen wörtlichen Eintrag im Befehlsplan von `RunTranslationWorkbench`. „Scheduler“ verweist auf [routes/console.php](../../routes/console.php). Für „Einzelprüfung“ sind weitere Aufrufer zu recherchieren. Die Inventur hat keinen dieser Befehle ausgeführt.

| Artisan-Befehl | Klasse | Aufruf |
| --- | --- | --- |
| `translation-workbench:apply-suspicious-key-restores` | [ApplySuspiciousKeyRestores](../../packages/gunreip/laravel-translation-workbench/src/Console/ApplySuspiciousKeyRestores.php) | Pipeline |
| `translation-workbench:apply-code-updates` | [ApplyTranslationWorkbenchCodeUpdates](../../packages/gunreip/laravel-translation-workbench/src/Console/ApplyTranslationWorkbenchCodeUpdates.php) | Pipeline |
| `translation-workbench:classify-dynamic-values` | [ClassifyDynamicValues](../../packages/gunreip/laravel-translation-workbench/src/Console/ClassifyDynamicValues.php) | Pipeline |
| `translation-workbench:classify-lang-node-types` | [ClassifyLangNodeTypes](../../packages/gunreip/laravel-translation-workbench/src/Console/ClassifyLangNodeTypes.php) | Pipeline |
| `translation-workbench:classify-timeline-event-noise` | [ClassifyTimelineEventNoise](../../packages/gunreip/laravel-translation-workbench/src/Console/ClassifyTimelineEventNoise.php) | Einzelprüfung |
| `translation-workbench:cleanup-excluded-paths` | [CleanupExcludedTranslationWorkbenchPaths](../../packages/gunreip/laravel-translation-workbench/src/Console/CleanupExcludedTranslationWorkbenchPaths.php) | Einzelprüfung |
| `translation-workbench:collect-timeline-chains` | [CollectTimelineChains](../../packages/gunreip/laravel-translation-workbench/src/Console/CollectTimelineChains.php) | Einzelprüfung |
| `translation-workbench:compare-values` | [CompareTranslationWorkbenchValues](../../packages/gunreip/laravel-translation-workbench/src/Console/CompareTranslationWorkbenchValues.php) | Einzelprüfung |
| `translation-workbench:detect-shared-key-candidates` | [DetectSharedKeyCandidates](../../packages/gunreip/laravel-translation-workbench/src/Console/DetectSharedKeyCandidates.php) | Pipeline |
| `translation-workbench:detect-suspicious-keyed-additions` | [DetectSuspiciousKeyedAdditions](../../packages/gunreip/laravel-translation-workbench/src/Console/DetectSuspiciousKeyedAdditions.php) | Pipeline |
| `translation-workbench:discover-dynamic-options` | [DiscoverDynamicOptions](../../packages/gunreip/laravel-translation-workbench/src/Console/DiscoverDynamicOptions.php) | Pipeline |
| `translation-workbench:discover-dynamic-source-candidates` | [DiscoverDynamicSourceCandidates](../../packages/gunreip/laravel-translation-workbench/src/Console/DiscoverDynamicSourceCandidates.php) | Pipeline |
| `translation-workbench:export-lang-files` | [ExportTranslationWorkbenchLangFiles](../../packages/gunreip/laravel-translation-workbench/src/Console/ExportTranslationWorkbenchLangFiles.php) | Pipeline |
| `translation-workbench:import-lang-values` | [ImportTranslationWorkbenchLangValues](../../packages/gunreip/laravel-translation-workbench/src/Console/ImportTranslationWorkbenchLangValues.php) | Pipeline |
| `translation-workbench:inventory-keys` | [InventoryTranslationWorkbenchKeys](../../packages/gunreip/laravel-translation-workbench/src/Console/InventoryTranslationWorkbenchKeys.php) | Pipeline |
| `translation-workbench:plan-code-updates` | [PlanTranslationWorkbenchCodeUpdates](../../packages/gunreip/laravel-translation-workbench/src/Console/PlanTranslationWorkbenchCodeUpdates.php) | Pipeline |
| `translation-workbench:profile-findings` | [ProfileTranslationWorkbenchFindings](../../packages/gunreip/laravel-translation-workbench/src/Console/ProfileTranslationWorkbenchFindings.php) | Einzelprüfung |
| `translation-workbench:prune-scan-cache` | [PruneScanCache](../../packages/gunreip/laravel-translation-workbench/src/Console/PruneScanCache.php) | Scheduler |
| `translation-workbench:reconcile-sources` | [ReconcileTranslationWorkbenchSources](../../packages/gunreip/laravel-translation-workbench/src/Console/ReconcileTranslationWorkbenchSources.php) | Einzelprüfung |
| `translation-workbench:resolve-unknown-dynamic-sources` | [ResolveUnknownDynamicSources](../../packages/gunreip/laravel-translation-workbench/src/Console/ResolveUnknownDynamicSources.php) | Pipeline |
| `translation:workbench` | [RunTranslationWorkbench](../../packages/gunreip/laravel-translation-workbench/src/Console/RunTranslationWorkbench.php) | Orchestrierung |
| `translation-workbench:generation-scan` | [ScanWorkingGeneration](../../packages/gunreip/laravel-translation-workbench/src/Console/ScanWorkingGeneration.php) | Einzelprüfung |
| `translation-workbench:sync-foundation` | [SyncTranslationWorkbenchFoundation](../../packages/gunreip/laravel-translation-workbench/src/Console/SyncTranslationWorkbenchFoundation.php) | Pipeline |
| `translation-workbench:upgrade-scan-schema` | [UpgradeScanSchema](../../packages/gunreip/laravel-translation-workbench/src/Console/UpgradeScanSchema.php) | Einzelprüfung |
