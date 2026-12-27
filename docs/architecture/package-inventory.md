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

## Phase 10

Lesender Abgleich nach dem [Scan vom 27.12.2026](refactoring-roadmap.md#phase-9-scanvergleich) bei `92a5ee13`. Im Paket sind 19.815 Findings aktiv. Die Tabelle grenzt die Beispiele über `resources/views/pages/tw-graph/samples/` ab. Gezählt sind Pfade mit aktiven Findings und Zuordnungen mit offenem Gültigkeitsintervall.

| Bereich | Pfade | Aktive Findings | Davon mit Key | Verschiedene Keys |
| --- | ---: | ---: | ---: | ---: |
| Unterverzeichnis `documentation/` | 260 | 11.557 | 620 | 39 |
| Übrige Beispiele | 7 | 48 | 0 | 0 |
| Rest des Pakets | 495 | 8.210 | 1.907 | 535 |

### D3 · Scanumfang

Von den 39 Keys haben 24 ausschließlich aktive Zuordnungen in den Beispielen (442 Findings). Weitere 15 werden auch außerhalb der Beispiele verwendet (178 Findings innerhalb der Beispiele). Für diese Unterscheidung wurden alle aktiven Findings der Arbeitsgeneration berücksichtigt, einschließlich der Host-App.

Die [Dokumentationskomponente](../../packages/gunreip/laravel-translation-workbench/src/Livewire/TwGraphDocumentation.php) lädt die Beispielansicht für „Idea to Paper“. Die [Admin-Routen](../../routes/admin.php) öffnen außerdem sechs Beispielseiten direkt. Ein pauschaler Ausschluss beträfe damit sichtbare Oberflächen. Ich empfehle, den Scan vollständig zu lassen und bei Bedarf die Beispiele in der Findings-Liste separat filterbar zu machen. Die Auswirkung eines geänderten Scanumfangs auf vorhandene Zuordnungen wurde hier nicht simuliert.

### D4 · Paketgrenze

Der [Service Provider](../../packages/gunreip/laravel-translation-workbench/src/TranslationWorkbenchServiceProvider.php) registriert die Blade-Komponente, Livewire-Aliase und Graph-Konfigurationen. Der [Resolver](../../packages/gunreip/laravel-translation-workbench/src/Support/TwGraph/Documentation/DocumentationViewResolver.php) setzt den Paketpfad voraus. Die Host-App liefert Routen und [CSS-Import](../../resources/css/app.css). Die [Finding-Historie](../../packages/gunreip/laravel-translation-workbench/src/Livewire/TwGraphWorkingFindingHistory.php) verwendet Workbench-Zugriffsprüfung, Sprachwahl und GenerationEditor.

**Empfehlung vom 27.12.2026** · TW-Graph vorerst im Workbench-Paket belassen. Im Repository gibt es bereits fachlich unterschiedliche Beispiele, aber keinen nachgewiesenen zweiten Paketnutzer. Bei einer eigenständigen Verwendung zuerst den Renderer mit einem unabhängigen Datensatz erproben.

| Bereich | Befund | Konsequenz für eine spätere Trennung |
| --- | --- | --- |
| Darstellung | [TwGraph](../../packages/gunreip/laravel-translation-workbench/src/View/Components/TwGraph.php) rendert eine View im Workbench-Namensraum. [RenderContext](../../packages/gunreip/laravel-translation-workbench/src/Support/TwGraph/RenderContext.php) und mehrere Blade-Komponenten verwenden die Workbench-Farbpalette. [Defaults](../../packages/gunreip/laravel-translation-workbench/src/Support/TwGraph/Defaults.php) liest zwei Konfigurationsgruppen. | Komponenten, Layout, Farbauflösung, Styles und Standardwerte zusammen prüfen. Das eigenständige Paket darf keine Rückabhängigkeit zur Workbench benötigen. |
| Daten und Berechtigungen | Die Finding-Historie prüft den Zugang. [MergeOutcomes](../../packages/gunreip/laravel-translation-workbench/src/Support/TwGraph/DataDriven/TimelineChainGraphData/MergeOutcomes.php) greift auf Tabellen zu. [LocaleResolver](../../packages/gunreip/laravel-translation-workbench/src/Support/TwGraph/DataDriven/TimelineChainGraphData/LocaleResolver.php) verwendet Klassen der Host-App. | Zugriff, Sprachwahl und Zusammenstellung der Daten in der Workbench belassen. Der Renderer erhält die aufbereiteten Daten. |
| Aufrufer | 231 Blade-Dateien mit öffnendem Graph-Tag im Quelltext einschließlich Beispielcode, davon 206 unter `pages/tw-graph`, 21 im Workflow, zwei in den Graph-Livewire-Views und eine in Raw Data. Eine weitere liegt unter `components/ui`. Die App definiert neun [Admin-Routen](../../routes/admin.php). | Vor einer Umstellung View-Namen, Dokumentationsauflösung, Routen und Styles prüfen. Die Dateizahl misst statische Verweise, keine Aufrufe zur Laufzeit. |
| Scan | [FindingSourceArea](../../packages/gunreip/laravel-translation-workbench/src/Generation/FindingSourceArea.php) ordnet Pfade außerhalb des bisherigen Pakets der App zu. | Vor einem Umzug die Zuordnung für beide Paketpfade klären. Sonst könnten erfasste Beispiele im Filter „Exclude examples“ erscheinen. Scanvorschau, Finding-Nachfolger und Key-Zuordnungen vergleichen. |

**Prüfstand** · 88 Tests mit 482 Assertions zu Darstellung, Konfiguration, Routen, Dokumentationsauflösung, Datensätzen und Historie bestanden in der Host-App. Ein eigenständiges Paket wurde nicht installiert. Bei konkretem Bedarf in einer minimalen Laravel-App ohne Workbench-Tabellen einen Graphen mit Startpunkt, Verbindung und Beschriftung rendern und die Darstellung mit der eingebetteten Variante vergleichen.
