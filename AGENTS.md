# BuergerFRS

- Lies zu Beginn [Arbeitsstand](docs/development/work-status.md) und [Projektkonventionen](docs/development/project-conventions.md). Prüfe Branch, HEAD und Arbeitsbaum vor jeder Umsetzung.
- Lies bei Arbeiten am Translation-Workflow oder an dessen UI, Queries, Listen und Commands die [Workbench-Anweisungen](packages/gunreip/laravel-translation-workbench/AGENTS.md), auch wenn die betroffenen Dateien außerhalb des Pakets liegen.
- Stimme komplexe Änderungen, fachliche Workflow-Anpassungen, UI-/UX-Entscheidungen und wiederholt fehlgeschlagene Ansätze vor der Umsetzung fachlich ab. Ein Auftrag zur Analyse oder Vorab-Kontext erteilt keine Umsetzungsfreigabe.
- Verwende `composer test` für isolierte Pest-Tests und `composer lint:check` für Pint. Die Standardprüfungen dürfen die Entwicklungsdatenbank weder migrieren noch zurücksetzen. Verwende dafür weder `migrate:fresh` noch `project:test-safe`. Gezielte PostgreSQL-Integration und Browserprüfungen benötigen eine separate Testumgebung.
- Prüfe nach der Umsetzung den Diff, die relevanten Tests und den gestagten Diff. Zeitpunkte und Grenzen für Commit, Push, Branch und Release stehen im [Entwicklungsablauf](docs/development/lifecycle.md).
- Halte fachliche Beschlüsse und Übergaben im Repository fest. Dokumentiere bei offenen Schritten die konkrete Ursache und den nächsten überprüfbaren Schritt.
