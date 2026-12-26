# Entscheidungen zur Paketpflege

[TODO](refactoring-roadmap.md) · [Zielbild](package-structure-target.md)

**26.12.2026 · Freigegeben** — Technische Inventur und fortlaufende Aufgabenliste im Repository. D1 ist für Findings abgestimmt. D2–D5 sind offen. Vor Umsetzung je Entscheidung Datum, Beschluss, Begründung und Nachweis ergänzen.

| ID | Status | Frage | Benötigter Nachweis |
| --- | --- | --- | --- |
| D1 | Beschlossen am 26.12.2026 | Findings als Vorlage mit `index`, `filters`, `actions` und `table`. Gemeinsame Scan-Aktionen bleiben in `shared`. | [Pilot Findings](package-structure-target.md#pilot-findings) trennt Aktionsleiste und Tabellenzeilen. Umsetzung abhängig von D2. |
| D2 | Offen | Wie erhalten wir Finding-Identität und Historie bei Pfadwechseln? | [Versuch und Rückweg](#pfadversuch-findings) durchgeführt. Über die Variante entscheiden. `CompleteRescanPlan` gruppiert nach Pfad und `CommittedSourceVersions` nutzt `--no-renames`. |
| D3 | Offen | Welche Beispiele und Altbestände sollen im Scan bleiben? | Auswirkungen je Bereich aus der [Inventur](package-inventory.md) ermitteln und Umgang mit bestehenden Zuordnungen festlegen. |
| D4 | Offen | Soll TW-Graph ein eigenes Paket werden? | Aufwand für Resolver, Routen, Styles und Historie gegen Nutzen abwägen. |
| D5 | Offen | Soll die Workbench unabhängig von der Host-App installierbar sein? | Benötigte App-Dienste, Flux und Konfiguration benennen und realistischen zweiten Einsatz prüfen. |

## Pfadversuch Findings

26.12.2026 · Ausgangspunkt `1ba82883` mit lokalen Blade-Änderungen. Die Entwicklungsdatenbank wurde nur gelesen. Für die Fälle vom 22.12. sind die aktiven Nachfolger #221 → #45315, #44993 → #45324 und #45013 → #45326 gespeichert. Beim letzten Fall ist die neue Position ausdrücklich bestätigt. Diese drei Vorgänger sind inzwischen obsolet.

### Aufbau

- Die konkrete Schaltfläche steht in `tabs/findings/table.blade.php` bei 19:20. Finding #44416 hat Vorgänger #44296 und Key #1989. Für diesen Key gab es bei der Prüfung keinen englischen Eintrag in `published_value_evidence`.
- Je Variante eine frische temporäre PostgreSQL-18-Instanz mit privatem Socket und eigenem Quellverzeichnis nach dem Muster von [source-replacement.php](../../tests/Integration/TranslationWorkbench/source-replacement.php) verwenden. Den temporären Server nach dem Versuch stoppen.
- `index.blade.php` und `table.blade.php` unter dem ursprünglichen Paketpfad kopieren. Englische Werte aus Kopien von `lang/en/ui.php` und `lang/en/translation-workbench.php` mit Schlüssel, Sprache, Pfad und SHA-256 als Scanbelege übergeben. Im Test einen gleichnamigen Key anlegen, ohne veröffentlichte Baseline-Zeile. Über `CompleteRescanWriter::prepare` und `apply` das kopierte Verzeichnis scannen. Dem Finding bei 19:20 anschließend den Test-Key zuordnen.
- Jeweils die ersten 24 Zeilen als `actions.blade.php` auslagern und die folgende Leerzeile entfernen. Scannen, unverändert wiederholen, Originaldateien wiederherstellen, Aktionsdatei entfernen und nochmals scannen. IDs unten sind lokale Test-IDs. Der Versuch prüft den Scan und die Verknüpfungen, keine Browserdarstellung.

### Ergebnis

| Variante und Lauf | Neu | Verschoben | Entfernt | Bestätigt | Finding der Schaltfläche |
| --- | ---: | ---: | ---: | ---: | --- |
| A · Leiste samt Übersetzungsaufruf aus dem Index einbinden | 1 | 60 | 1 | 3 | #4 obsolet, #65 bei 19:20 in actions ohne Vorgänger und Key |
| A · Wiederholung | 0 | 0 | 0 | 64 | #65 weiterhin ohne Key |
| A · Rückweg | 1 | 60 | 1 | 3 | #186 ohne Vorgänger und Key, `relocation_review` |
| B · Leiste am Tabellenanfang einbinden und Label übergeben | 0 | 61 | 0 | 3 | #4 → #65 bei 2:58 in table, Key erhalten |
| B · Wiederholung | 0 | 0 | 0 | 64 | #65 mit Key bestätigt |
| B · Rückweg | 0 | 61 | 0 | 3 | #65 → #126 bei 19:20, Key erhalten |

Bei A waren nach der Auslagerung alle drei Dateien `ready`. [CompleteRescanPlan](../../packages/gunreip/laravel-translation-workbench/src/Generation/CompleteRescanPlan.php) sucht dateiübergreifende Kandidaten nur für fehlende Quellpfade. Die Tabelle existiert weiterhin. [RescanCandidateRules](../../packages/gunreip/laravel-translation-workbench/src/Generation/RescanCandidateRules.php) meldete für den neuen Aufruf `key_assignment_review`. Beim Rückweg fehlte die Aktionsdatei, deshalb entstand ein Verschiebungshinweis. Auch dann blieb die historische Zuordnung geschlossen.

**Vorschlag für D2** — Für diesen Pilot B verwenden. `table.blade.php` übergibt beim Include den übersetzten `workflowLabel` nur für den Status `shared_candidates`, sonst `null`. Die Aktionsdatei zeigt das Label im bestehenden Button an. Vor der Übernahme insbesondere prüfen, ob der Translation Inspector den indirekt ausgegebenen Text noch zum richtigen Finding führt. Falls das fehlschlägt, die Leiste vorerst in der Tabelle belassen. Allgemeine Pfadwechsel bleiben offen.
