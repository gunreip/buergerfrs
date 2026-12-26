# Bestand der Translation Workbench

[TODO](refactoring-roadmap.md) · 26.12.2026 · Paket `packages/gunreip/laravel-translation-workbench`

`git ls-tree -r a9e6434f -- packages/gunreip/laravel-translation-workbench` liefert 1.828 Dateien. Die [Struktur](package-structure-current.md) schlüsselt sie auf. Textsuchen und Zeilenzahlen beziehen sich auf den lokal bearbeiteten Arbeitsbaum. Änderungen anderer Aufgaben sind darin enthalten.

## Wiederholungen

Nach Git-Objekt-ID gruppiert gibt es 52 Gruppen mit insgesamt 116 bytegleichen Dateien. Alle liegen unter `code-examples` der TW-Graph-Beispiele. Beispiele wie `break-finally.c` und `break-finally-2.c` können getrennte Lehrschritte darstellen. Vor einer Zusammenlegung Referenzen der jeweiligen Seiten prüfen.

Wiederkehrende Blade-Muster lassen sich damit nur begrenzt beurteilen. Eine Textsuche nach öffnenden Paketkomponenten ergab 778 Treffer für `heading-counter`, 245 für `tooltip-content` und 161 für `details.item`. Kommentare können mitzählen. Für Phase 5 zuerst Varianten der Aufrufer vergleichen.

## Aktive Findings im Paket

Lesende Momentaufnahme aus PostgreSQL, Schema `current_generation_v2`. Gezählt sind aktive Findings nach gespeichertem Quellpfad. „Zugeordnet“ zählt jedes Finding mit mindestens einer aktuell gültigen Zuordnung einmal. Die Dateizahl umfasst nur gespeicherte Pfade mit aktiven Findings.

| Bereich | Pfade | Aktiv | Zugeordnet |
| --- | ---: | ---: | ---: |
| TW-Graph-Beispieldokumentation | 260 | 11.557 | 620 |
| Workbench-Views | 106 | 2.243 | 831 |
| Entries-Views | 59 | 1.954 | 471 |
| Raw-Data-Views | 186 | 718 | 285 |
| Generation | 11 | 113 | 48 |
| TranslationWorkbench.php | 1 | 114 | 41 |
| TranslationWorkbenchEntries.php | 1 | 434 | 23 |
| TranslationWorkbenchRawData.php | 1 | 42 | 9 |
| Übrige Pfade | 136 | 2.715 | 220 |
| **Gesamt** | **761** | **19.890** | **2.548** |

Die Beispieldokumentation stellt rund 58 % der aktiven Findings. Eine Änderung des Scanumfangs würde daher den Vergleich stark beeinflussen. Vor jedem Pfadversuch mit unverändertem Umfang neu zählen und einzelne Zuordnungen sichern.

<details>
<summary>Abfrage für den Vergleich</summary>

```sql
WITH active AS (SELECT f.id, substring(s.path from 48) AS file, EXISTS (SELECT 1
FROM current_generation_v2.translation_workbench_key_findings k WHERE k.finding_id=f.id AND k.valid_to IS NULL) linked
FROM current_generation_v2.translation_workbench_findings f
JOIN current_generation_v2.translation_workbench_source_files s ON s.id=f.source_file_id
WHERE f.status='active' AND s.path LIKE 'packages/gunreip/laravel-translation-workbench/%')
SELECT CASE
    WHEN file LIKE 'resources/views/pages/tw-graph/samples/documentation/%' THEN 'Graph docs'
    WHEN file LIKE 'resources/views/livewire/translation-workbench/%' THEN 'Workbench views'
    WHEN file LIKE 'resources/views/livewire/entries/%' THEN 'Entries views'
    WHEN file LIKE 'resources/views/livewire/raw-data/%' THEN 'Raw views'
    WHEN file LIKE 'src/Generation/%' THEN 'Generation'
    WHEN file IN ('src/Livewire/TranslationWorkbench.php','src/Livewire/TranslationWorkbenchEntries.php','src/Livewire/TranslationWorkbenchRawData.php') THEN file ELSE 'Rest' END AS area,count(distinct file) files,count(*) findings,count(*) filter(where linked) assigned
FROM active
GROUP BY 1 ORDER BY 1
```

</details>
