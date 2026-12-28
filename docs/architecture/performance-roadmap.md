# Translation Workbench – Performance

Stand 28.12.2026 · Ausgangscommit `0208ae20acb376937007a18f86f5dba6190958e3` auf `feature/app-settings-workflow`. Workbench 0.26.4, TW-Graph 0.4.6, BuergerFRS 0.6.1. Der Commit sichert die versionierten Dateien. Datenbank, lokale Konfiguration und generierte Berichte haben einen eigenen Lebenszyklus.

- [x] Ausgangsstand pushen und prüfen. 3.683 Pest-Tests, 164.784 Assertions, Pint, 97 Markdown-Dateien und GitHub Static checks erfolgreich.
- [x] P1 · Backend-Lesezeiten der Workbench erfassen.
- [x] P2 · Ausführungspläne und vorhandene Indizes der teuersten Abfragen prüfen.
- [ ] P3 · Nach Freigabe den Nachweis entfernter Fundstellen in der gemeinsamen SQL-Abfrage optimieren. Zuerst die unten beschriebenen Grenzfälle isoliert prüfen.
- [ ] P4 · Mehrfachberechnungen zwischen Findings, Übersicht und Zählern erfassen und soweit fachlich identisch zusammenführen.
- [ ] P5 · Cache-Treffer, konkurrierende Neuberechnungen und Invalidierung nach Änderungen prüfen.
- [ ] P6 · Verbleibende Kosten gegen Aufwand und Aktualitätsrisiko von Views, Funktionen oder vorberechneten Zuständen abwägen.
- [ ] P7 · Livewire und Browser getrennt messen. Anzahl der Requests, übertragene Daten, Renderzeit und Zeit bis zur Bedienbarkeit erfassen.
- [ ] P8 · Vergleichsläufe, Regressionstests und Abnahme. Angestrebte Zeiten für Offen und Modale unter 500 ms, Filter und Pagination unter 300 ms, Tab-Zähler ohne Cache unter 1 s und mit Cache unter 100 ms.

## P1 · Lokale Stichprobe

PostgreSQL 18.7, Schema `current_generation_v2`, PHP CLI, Laravel mit prozesslokalem Array-Cache. Leseabfragen über die Workbench-Dienste, keine gespeicherten Scans. Zwei Messungen in Millisekunden je Aufruf inklusive PHP-Arbeit, ohne Browser und Livewire. Standardmäßig Seite 1, 25 Einträge, leere Suche, Zielsprache de wo anwendbar. Die Zeilen messen einzelne Aufrufe und können sich inhaltlich überschneiden. Zwei Stichproben erlauben keine Aussage über Perzentile oder Lastbetrieb.

| Leseweg | Lauf 1 | Lauf 2 |
|---|---:|---:|
| Tab-Zähler, alle Benutzer, Cache fehlt | 31.726 | 27.848 |
| Tab-Zähler, unmittelbar erneut | 69 | 73 |
| Scan-Hinweis | 101 | 99 |
| Findings offen, 20.227 Treffer | 10.152 | 8.645 |
| Offen, Seite 2 | 8.565 | 8.645 |
| Offen, nur unzugewiesen | 1.164 | 1.163 |
| Offen, Suche nach Save | 1.401 | 1.355 |
| Alle, 46.652 Treffer inklusive Archiv | 55 | 56 |
| Shared candidates | 220 | 216 |
| Workflow-Status der sichtbaren offenen Findings | 8 | 7 |
| Shared-Zusammenfassungen dieser Seite | 29 | 28 |
| Editor, inspect des ersten offenen Findings | 473 | 477 |
| In progress, alle Benutzer, 0 Treffer | 9.681 | 9.674 |
| In progress, letzter Ereignisakteur, 0 Treffer | 9.868 | 9.839 |
| Übersicht, letzte Arbeiten desselben Akteurs | 9.841 | 9.852 |
| Letzte Scans | 461 | 386 |
| Translations | 8.132 | 8.268 |
| Review | 492 | 484 |
| Publication | 108 | 110 |
| Published | 877 | 881 |
| Source replacement | 9.151 | 9.169 |
| Completed | 9.177 | 9.130 |
| Source issues | 1.533 | 1.490 |
| Source usage, Snapshot und offene Fälle | 4 | 7 |
| Translation files, Inventar | 225 | 198 |

Die Zähler wurden separat mit leerem Anwendungs-Cache und direktem Wiederholungsaufruf geprüft. PostgreSQL- und Betriebssystem-Caches wurden nicht geleert. Bei einem Vergleich dieselben Filter und Trefferzahlen prüfen und den jeweiligen Datenstand festhalten.

## P2 · Gemeinsame Ursache

`EXPLAIN (ANALYZE, BUFFERS, FORMAT JSON)` zeigt in drei Plänen denselben zeitaufwendigen Nested Loop. [ReviewUsageContinuity](../../packages/gunreip/laravel-translation-workbench/src/Generation/ReviewUsageContinuity.php) prüft beim Nachverfolgen früherer Verwendungen, ob ein vollständiger Scan die jeweilige ID in seinem JSONB-Feld `removed` enthält. Bei 1.031 Schleifendurchläufen entfielen darauf jeweils ungefähr 5,9 Sekunden. [GenerationEditor](../../packages/gunreip/laravel-translation-workbench/src/Generation/GenerationEditor.php) benötigt diese Prüfung für den Abschlussstatus bereits vor der Pagination. [WorkInProgress](../../packages/gunreip/laravel-translation-workbench/src/Generation/WorkInProgress.php) und die Übersetzungsliste nutzen dieselben Review-Regeln.

Auszug aus `pg_indexes` im aktiven Schema. Operationen haben nur den Primärschlüssel. Für Reviews existiert bereits ein Index auf `(revision_id, id DESC)`, für Findings einer auf `predecessor_id`. Für aktive Verknüpfungen gibt es einen Index auf `finding_id`, jedoch keinen mit führender `key_id`. Für Events fehlt ein gezielter Index auf die eingereichte Revision in `details`. Diese beiden Nebenpfade erst nach P3 erneut messen. Es wurden keine Indizes angelegt.

### Vergleich im selben schreibgeschützten Snapshot

Jeweils die Originalabfrage und danach eine nur im Messprozess umgeschriebene Variante mit denselben Parametern ausführen. Die Variante liest die JSONB-Arrayelemente aus abgeschlossenen Scanoperationen vom Typ `complete_rescan` unabhängig von der einzelnen Fundstelle und prüft die Mitgliedschaft mit `to_jsonb(f.id) IN (...)`. Nur Arrays werden expandiert. Numerische IDs bleiben von Textwerten unterscheidbar. Alle übrigen Bedingungen bleiben erhalten.

| SQL-Abfrage | Original | Variante | Exakt gleiche zurückgegebene Zeilen |
|---|---:|---:|---:|
| workflowStates für Abschlussprüfung, includePending=false | 8.045 ms | 2.042 ms | 1.031 |
| WorkInProgress::countOpen, alle Benutzer | 9.694 ms | 3.742 ms | 1 Zählwert |
| translationTasks, Hauptabfrage inkl. Gesamtzahl | 8.204 ms | 2.272 ms | 25 |

Das sind Einzelmessungen der SQL-Abfragen. Die Gleichheit der ersten Seite und eines leeren Zählers belegt noch keine vollständige Äquivalenz. Vor Übernahme in P3 mehrere Seiten und nicht leere Aufgabenlisten auf einer isolierten PostgreSQL-Instanz vergleichen. Fehlende, leere und doppelte Entfernungsnachweise, andere Operationsarten, veränderte Verknüpfungen, verschobene Nachfolger und widerrufene Freigaben abdecken. Die gemeinsamen Filter für Zähler und Tabelle und die Prüfungen vor Schreibaktionen müssen erhalten bleiben.
