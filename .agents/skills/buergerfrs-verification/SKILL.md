---
name: buergerfrs-verification
description: Führt sichere Prüfungen für BuergerFRS-Änderungen aus und wählt zwischen Pest, Pint, Dokumentation und isolierten Workbench-Integrationsprüfungen.
---

# BuergerFRS prüfen

- Für gezielte Pest-Läufe verwende `composer test -- --filter=<Name>` oder übergib einen Testdateipfad. Für die Standardsuite verwende `composer test`. Laravel prüft vor dem Laden der Service Provider auf uncached Testing-Konfiguration mit SQLite In-Memory.
- Prüfe PHP-Formatierung mit `composer lint:check` und Dokumentation mit `composer docs:check`. `composer ci:check` bündelt diese Prüfungen und Pest.
- Verwende für PostgreSQL-spezifische Workbench-Szenarien die zusammen mit den betroffenen Funktionen gepflegten Skripte unter `tests/Integration/TranslationWorkbench/`. Prüfe vor dem Start, dass das Skript seinen eigenen temporären Server und Testdateien anlegt. Die Standard-Playwright-Konfiguration verbindet sich mit der lokalen Entwicklungsanwendung. Verwende für schreibende Browserprüfungen eine isolierte Anwendung mit eigener Authentifizierung.
- Der frühere Reset-Ablauf ist durch den isolierten Testpfad ersetzt. `project:test-safe` sichert und ersetzt das Schema der aktiven PostgreSQL-Verbindung. Der Befehl gehört nicht in automatische Prüfungen.
