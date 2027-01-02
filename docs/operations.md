# Operations and Runbooks

## Local Development

```bash
composer setup
composer dev
```

`composer dev` starts the PHP server, database queue listener, Laravel Pail and Vite. Stop the combined process to stop all children.

## Database

SQLite is the default in `.env.example`. Other Laravel-supported connections can be configured through the standard `DB_*` variables.

Database-backed sessions, queues and cache are enabled by default, so migrations must be current:

```bash
php artisan migrate
```

Bootstrap local data and reference tables with:

```bash
php artisan project:bootstrap-data
```

## Queue and Scheduler

Local queue processing is included in `composer dev`. Production requires a supervised queue worker or Horizon process.

The scheduler in `routes/console.php` currently runs:

| Schedule | Command |
|---|---|
| Hourly | `project:db-health --fail-on-empty --quiet-ok` |
| Every ten minutes | `project:db-backup` |
| Hourly | `translation-workbench:prune-scan-cache` |
| Every 30 minutes | `translation-workbench:renew-source-evidence` |

Source evidence renewal runs in the background on the hour and half hour. Use `php artisan schedule:list` to check registration and the scheduler service or cron log to confirm actual invocations.

- Through schema 11, renewal requires a database cache and a completed regular scan. It shares the scan preparation lock and verifies missing groups and those due to expire within one hour. Only fully verified groups receive a new 24-hour lifetime.
- On schema 12, saving a regular scan reserves a ticket for preparation through the Laravel `background` connection. This runs in a separate PHP process outside Horizon. The scheduler checks for changed groups and recovers missed jobs. The cache lock is scoped to the scan and ticket. Only the latest ticket can publish. If a source file cannot be read, restore access before the next scheduled attempt. The previous batch remains available.
- From version 0.29.1, lists and tab counts on schema 12 read durable evidence. Before upgrading, back up the generation and refresh long-running workers with compatible code. Verify the target with `php artisan translation-workbench:upgrade-scan-schema` before and after applying `--apply`. Run `php artisan translation-workbench:renew-source-evidence` to prepare the existing scan. Check that the active ticket matches the requested ticket for that scan. Missing groups are checked directly on each request until preparation succeeds.
- Workbench 0.32.0 adds two partial indexes in schema 15. Pause writes to findings during the upgrade. Both index builds block writes until the transaction commits. Renew source evidence immediately afterwards and verify coverage as described below.

Production must call `php artisan schedule:run` every minute or run Laravel's scheduler worker.

### Source evidence after a schema upgrade

On schema 12 and later, run the following command from the application with the current source files. It reads the latest completed regular scan and compares expected file-group fingerprints with the active batch. It does not reserve tickets, renew evidence or run a scan.

```bash
php artisan translation-workbench:check-source-evidence
```

To identify missing groups, run `php artisan translation-workbench:check-source-evidence --details`. The command appends a sorted list of project-relative paths below the summary only when evidence is missing. Each affected file appears once. Extra stored fingerprints cannot be mapped back to paths. Both modes use the same exit codes.

| Exit code | Meaning | Action |
| --- | --- | --- |
| 0 | The latest scan has a published ticket and no missing groups. | Check whether the expected count makes sense. A separate message identifies an empty set. Extra groups alone do not indicate missing coverage. |
| 1 | Groups are missing or the latest scan has no published ticket yet. | Check for a running renewal. If needed, renew and check again. |
| 2 | The check could not establish coverage. | Check the schema, scan availability and file access. Retry if the target, scan or ticket changed. |

Ticket status and coverage are independent. A pending ticket may still have matching fingerprints from the previous batch. A published ticket may have missing groups. Matching fingerprints confirm reuse of existing evidence for the current inputs. This command does not parse the source again to validate individual calls.

For additional detail, run this read-only query on the verified Workbench database before and after renewal. It shows the last published batch and any outstanding request.

```sql
WITH latest AS (
    SELECT o.id
    FROM current_generation_v2.translation_workbench_operations o
    JOIN current_generation_v2.translation_workbench_scan_runs r ON r.id = o.id
    WHERE o.kind = 'complete_rescan' AND r.status = 'completed' AND o.completed_at IS NOT NULL
    ORDER BY o.completed_at DESC, o.id DESC
    LIMIT 1
)
SELECT g.generation, g.version, l.id AS latest_scan,
       s.requested_scan, s.requested_ticket, s.active_scan, s.active_ticket,
       (SELECT count(*) FROM current_generation_v2.translation_workbench_source_evidence e
        WHERE e.generation = g.generation AND e.ticket = s.active_ticket) AS stored_groups
FROM current_generation_v2.workbench_generation g
LEFT JOIN latest l ON true
LEFT JOIN current_generation_v2.translation_workbench_evidence_state s ON s.generation = g.generation;
```

- If `latest_scan` is null, there is no completed regular scan to prepare. If only `requested_scan` is null, no reservation exists for this generation.
- Compare both scan IDs with `latest_scan`. A missing active ticket or a difference between the requested and active tickets means preparation is outstanding. The previous batch can remain active. Check the worker and scheduler logs if this persists.
- Even when both scans and tickets match, `stored_groups` counts saved file groups only. A schema upgrade changes their fingerprints. The count can stay the same while every fingerprint changes.

After the upgrade, run `php artisan translation-workbench:renew-source-evidence`, then repeat `php artisan translation-workbench:check-source-evidence`. A successful renewal exit can also mean another worker holds the lock. If groups remain missing, check the affected files and scan results. Only fully verified groups enter the batch. See [P8as.152](architecture/performance-roadmap.md#p8as152--nachweisabdeckung-nach-schemawechseln) for the comparison and its limits.

## Backups and Safe Testing

Create a project database backup:

```bash
php artisan project:db-backup
```

Run Pest with an isolated in-memory SQLite database:

```bash
composer test
```

Use `composer test -- --filter=HighlightTest` for focused testing and `composer ci:check` for Pest, Pint and documentation checks. PostgreSQL-specific Workbench tests live in `tests/Integration/TranslationWorkbench/`. Select tests that start their own server and use dedicated fixtures. Browser tests that write data need an isolated application and login.

The legacy `project:test-safe` command snapshots and replaces the active PostgreSQL schema. Keep it out of automated testing. Use `RefreshDatabase` inside Pest for schema setup. A standalone Artisan migration command does not inherit Pest's database settings.

### Workbench-Archiv

`lang/.removed/` enthält Originaldateien oder vollständige Vorher-Stände der Sprachdateien. In `translation_workbench_operations` sind die Operation, der relative Archivpfad und die SHA-256-Prüfsumme verzeichnet. Der planmäßige Befehl `project:db-backup` sichert nur die Datenbank.

Unter **Translation files → Archive** zeigt die Workbench die Entfernungsbelege und die vorhandenen Sicherungen an. Die Ansicht zeigt fehlende Dateien, abweichende Prüfsummen und Sicherungen ohne Beleg. Für verifizierte Dateien stehen entfernte Schlüssel, der vollständige Vorher-Stand und der Vergleich mit der aktuellen Sprachdatei zur Verfügung. Die Ansicht arbeitet lesend.

Für eine Wiederherstellungsprobe zuerst Speicherort und Aufbewahrung vereinbaren. Im selben Sicherungsfenster Workbench-Schreiboperationen pausieren, Datenbank sichern und die aktiven Sprachdateien zusammen mit `lang/.removed/` kopieren. Commit-ID, Sicherungszeit und Prüfsummen im Sicherungssatz festhalten. In einer getrennten Umgebung Datenbank und Dateien gemeinsam wiederherstellen und die gespeicherten Archivpfade und Prüfsummen abgleichen. Erst nach erfolgreicher Probe den vorgeschlagenen Git-Ausschluss aktivieren. Vorhandene Archive bleiben am Originalpfad.

## Build and Deployment Checklist

1. Install production Composer dependencies and frontend dependencies.
2. Configure `.env`, Flux credentials and application secrets.
3. Run migrations.
4. Build frontend assets with `npm run build`.
5. Run `php artisan project:db-health --fail-on-empty`.
6. Start or restart queue/Horizon processes.
7. Ensure the scheduler is active.
8. Run relevant application and translation checks.
9. Refresh framework caches according to the deployment environment.

The project-wide maintenance pipeline is available through:

```bash
php artisan project:build
```

Inspect `php artisan project:build --help` and the command implementation before using it as an unattended production deployment script.

## Translation Operations

Normal workflow:

```bash
php artisan project:translations
```

Backfill missing translation-history baselines:

```bash
php artisan translations:backfill-audit-discovered-events --dry-run
php artisan translations:backfill-audit-discovered-events
```

Backfilled baselines are explicitly marked as historically incomplete because their field and usage details cannot be reconstructed perfectly.

### Quellcodepositionen in der Translation Workbench

Bei wiederholten Blade-Ausdrücken kann ein regulärer Scan einen eindeutig benannten Accordion-Block aus einer hash-verifizierten Quellversion mit dem aktuellen Block abgleichen. Der Ausdruck muss darin eindeutig vorkommen. Eine solche Verschiebung übernimmt die bestehende Zuordnung zum Übersetzungsschlüssel. Mehrdeutige Zuordnungen bleiben zur manuellen Prüfung offen.

Unter **Probleme im Source-Code** zeigt der Statusfilter standardmäßig offene Fälle. **Erledigt** zeigt gespeicherte manuelle Entscheidungen sowie durch einen Scan aufgelöste Fälle mit Zeitpunkt und, sofern vorhanden, der ID der Nachfolgefundstelle oder der beibehaltenen Fundstelle.

Nach einem HTTP-Timeout beim automatischen Arbeitsablauf die Workbench neu laden und unter **In Bearbeitung** den gespeicherten Lauf fortsetzen. Bereits verbuchte Veröffentlichungen bleiben erhalten. Die Workflow-Ergebnisse zeigen, ob die Quellcode-Ersetzung und der anschließende Scan abgeschlossen sind.

## Generated Documentation

```bash
composer docs:check
composer docs:phpdoc:public
```

`docs:check` validates maintained Markdown links and the Artisan command reference. PHPDoc output is generated locally and ignored by Git.

## Troubleshooting

- Use `php artisan project:db-health` for core table diagnostics.
- Inspect the Activity Log administration page for user and command activity.
- Use Laravel Pail, application logs, Telescope and Horizon according to the environment.
- Run individual commands with `--help` before applying maintenance or translation changes.
