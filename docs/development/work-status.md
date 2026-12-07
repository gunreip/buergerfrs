# Arbeitsstand

## Entwicklungsablauf einführen

- Die Arbeiten auf `feature/app-settings-workflow` fortführen. Die Integration seiner bestehenden Historie in `master` erfolgt nach Prüfung des gesamten Diffs, der aktuellen Remote-Regeln und der CI.
- Die Projektanweisungen sind in [AGENTS.md](../../AGENTS.md), [Projektkonventionen](project-conventions.md) und den [Workbench-Anweisungen](../../packages/gunreip/laravel-translation-workbench/AGENTS.md) gebündelt.
- Der [Entwicklungsablauf](lifecycle.md) dokumentiert die erlaubten Git-Operationen und die Freigabegrenzen.
- Die Pest-Feature-Suite hat 113 Tests bestanden. Der isolierte PostgreSQL-Integrationstest `work-in-progress.php` hat 118 Prüfungen bestanden. Die separate Wiederherstellungsprobe mit synthetischen Daten hat Datenbank, Sprachdatei und Archiv-Prüfsumme abgeglichen. Die Probe mit dem eigenen Archiv steht noch aus.
- Offen bleibt der Nachweis in einem neuen VS-Code-Remote-WSL-Chat. Die ersten Remote-CI-Läufe haben die Einrichtung bestätigt und sind wegen fehlender Flux-Pro-Secrets vor der Installation abgebrochen. Der Test für den Hinweis auf eine veraltete Quellzuordnung in `DynamicOptionConflictViewTest.php` schlägt bereits auf dem ursprünglichen Feature-Stand fehl. Vor der Integration nach `master` klären.
- Vorgeschlagene erste Vergleichspunkte aus der Historie sind `dde67ede5` für BuergerFRS 0.1.0, `243ed42a` für Workbench 0.8.1 und `25414d98` für TW-Graph 0.2.0. GitHub hatte beim lesenden Abgleich keine Tags. Die Commits vor dem ersten Versionsvorschlag bestätigen.
- Vor der Git-Ausnahme für `lang/.removed/` Sicherungsziel und Aufbewahrung festlegen und den in den [Operations](../operations.md#workbench-archiv) beschriebenen Restore-Probelauf durchführen.
