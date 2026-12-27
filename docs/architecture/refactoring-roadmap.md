# TODO · Translation Workbench aufräumen

Stand 27.12.2026 · Phasen 1–3, 4.1, 5, 6 und 7.1–7.3 abgeschlossen.

**Nächster Einstieg** — Phase 7.4 für Start, Statusabfrage und Abschluss des Scans abgrenzen. Beim nächsten Scan die sieben Verschiebungen nach `Concerns/ManagesSourceIssues.php` und die drei nach `Concerns/ManagesSharedCandidates.php` in der Vorschau prüfen. Außerdem die Nachfolge von #44416 in `tabs/findings/actions.blade.php` und die Zuordnung zu Key #1989 kontrollieren. Die Vorschau hat den Wechsel erkannt, aber keine Daten gespeichert.

Diese Liste ist der gemeinsame Arbeitsstand. Bei jeder Übergabe Datum und nächsten Schritt oben aktualisieren. Abhaken, sobald der Nachweis im verlinkten Dokument oder Commit steht. Bei Hindernissen Ursache und nächsten prüfbaren Schritt ergänzen. Fachliche Freigaben im [Entscheidungsprotokoll](refactoring-decisions.md) festhalten.

## 1 · Inventur

- [x] 1.1 [Dateibestand, identische Dateien und aktive Findings](package-inventory.md) zählen.
- [x] 1.2 [Ist-Struktur](package-structure-current.md) und [Einstiegspunkte und Befehle](package-dependencies.md) erfassen.
- [x] 1.3 [Statische Prüfliste](legacy-inventory.md) erstellen und bekannte indirekte Verwendungen belegen.
- [x] 1.4 [Zielbild](package-structure-target.md) zur Diskussion stellen.

## 2 · Verwendung prüfen

[Einzelnachweise und offene Nutzungsfragen](legacy-inventory.md) · Die Einstufung dokumentiert den heutigen Kenntnisstand.

- [x] 2.1 Für alle zehn PHP-Dateien Aufrufer, Tests und gegebenenfalls dynamische Auflösung dokumentieren. Profiling-Befehl und seine Abhängigkeit von `TranslationWorkbenchEntries` gesondert prüfen.
- [x] 2.2 Die 27 Views auf Einbindungen und dynamische Auflösung prüfen. Alle 14 Dokumentationsbeispiele isoliert rendern.
- [x] 2.3 Je Datei Nutzung als produktiv, Werkzeug, Beispiel, historisch oder ungeklärt belegen. Offene Fälle behalten. Entfernung separat freigeben lassen.

## 3 · Konventionen abstimmen

- [x] Zielstruktur und Namensregeln an einem Tab durchspielen. Entscheidung D1 festhalten.

## 4 · Pfadwechsel absichern

- [x] Stand der Vorschau vom 22.12. für #221, #44993 und #45013 erneut prüfen. Offene Fälle vor dem Vergleich kennzeichnen.
- [x] In isolierter Umgebung die Findings-Aktionsleiste in zwei Varianten auslagern und erneut scannen. IDs, Positionen, Historie, Key-Zuordnungen und Blockierungen vorher und nachher vergleichen. Rückweg testen.
- [x] D2 abstimmen. Markup und Übersetzungsaufruf bleiben zusammen.

## 4.1 · Cross-file relocation

- [x] Dateivergleich um eindeutige Verschiebungen mit Kontextbeleg ergänzen.
- [x] Key, Begründung und geprüfte Verwendung über belegte Nachfolger verfolgen.
- [x] Auslagerung, Wiederholung, Rückweg und Gegenbeispiele isoliert testen.
- [x] Fachliche Abnahme der Scanneränderung für Version 0.25.0.

## 5–9 · Umsetzung nach Freigabe

- [x] 5 Gemeinsame Tooltips und Button-Gruppen an einem Beispiel vereinheitlichen. Hover, Fokus und deaktivierte Zustände prüfen.
- [x] 6 Findings als Blade-Pilot nach D1 ordnen. Statusfilter, beide Button-Teile, Modal und Inspector mit Pest prüfen. [Scanvergleich](refactoring-decisions.md#findings-pilot) dokumentieren.
- [ ] 7 Livewire-Bereiche einzeln abgrenzen. Je Schritt Alias, öffentliche Aktionen und Zustandswechsel prüfen.
  - [x] 7.1 [ManagesScanPositions](../../packages/gunreip/laravel-translation-workbench/src/Livewire/Concerns/ManagesScanPositions.php) übernimmt Positionsvorschau, Pagination und Wechsel zum Quellcodevergleich.
  - [x] 7.2 [ManagesSourceIssues](../../packages/gunreip/laravel-translation-workbench/src/Livewire/Concerns/ManagesSourceIssues.php) übernimmt Filter, seitenübergreifende Auswahl, Archivierung und Einstieg in den Quellcodevergleich.
  - [x] 7.3 [ManagesSharedCandidates](../../packages/gunreip/laravel-translation-workbench/src/Livewire/Concerns/ManagesSharedCandidates.php) übernimmt die manuelle Schlüsselzuordnung. Auswahl, Bestätigung und Rückkehr zum Editor mit ungespeichertem Entwurf sind geprüft.
  - [ ] 7.4 `ManagesScanWorkflow` für Start, Statusabfrage und Abschluss. Vorschau, Speichern und Zurücksetzen der Positionsauswahl prüfen.
  - [ ] 7.5 `ManagesPublication` für Veröffentlichung und Abschluss. Reservierungen und Fehlerfälle prüfen.
  - [ ] 7.6 `ManagesSourceReplacement` für Vorschau und Ersetzung. Gruppenauswahl und Bestätigung prüfen.
- [ ] 8 Einen fachlichen Service herauslösen. Ergebnis und Laufzeit des Workflows vergleichen.
- [ ] 9 Nur belegte und freigegebene Altlasten entfernen. Tests und Scanvergleich wiederholen.

## 10–11 · Optional

- [ ] 10 TW-Graph und Beispielinhalte getrennt bewerten. D3 und D4 entscheiden.
- [ ] 11 Abhängigkeiten zur Host-App prüfen und D5 entscheiden. Bei gewünschter Eigenständigkeit Installation in einer minimalen Test-App prüfen.

## Verlauf

| Datum | Ergebnis | Offen |
| --- | --- | --- |
| 26.12.2026 | Inventur auf Basis von `a9e6434f` und lokalem Arbeitsstand dokumentiert | 2.1 · Verwendungen einzeln belegen |
| 26.12.2026 | 37 Dateien eingeordnet, fünf direkte Verwendungen nach Korrektur der Pfadsuche belegt, 14 Render-Proben bestanden | 3 · D1 am Tab Findings abstimmen |
| 26.12.2026 | D1 vereinbart, drei Nachfolger verifiziert, Auslagerung und Rückweg in zwei isolierten Datenbanken geprüft | 4 · D2 entscheiden |
| 26.12.2026 | D2 beschlossen, Phase 4.1 mit 454 PostgreSQL-Prüfungen und 14 Pest-Tests geprüft | Fachliche Abnahme vor dem Abschluss |
| 26.12.2026 | Scanneränderung abgenommen, Workbench 0.25.0 | Findings-Pilot |
| 26.12.2026 | Scanner 69efc6ee und Findings-Pilot mit 18 bestandenen Tests. Phase 6 vorgezogen. | Phase 5 abstimmen |
| 27.12.2026 | Phase 5 · Scan-Aktionen in Übersicht und Findings mit `ui.common.action-button-group`. 24 Pest-Tests bestanden. Chromium mit isoliertem Blade-HTML und Flux prüfte Hover über beide Teile, Tab-Fokus im aktiven und gesperrten Zustand sowie den Ablauf des letzten Scans. | Phase 7 abstimmen |
| 27.12.2026 | 7.1 · Alias `translation-workbench.entries` und vier öffentliche Methoden erhalten. Vor und nach der Auslagerung bestanden 19 Tests mit 209 Assertions einschließlich gesperrter Finding-ID, hervorgehobener Position, Seiten- und Pfadwechsel. | 7.2 · Source Issues |
| 27.12.2026 | 7.2 · Fünf Livewire-Tests mit 59 Assertions vor und nach der Auslagerung. 454 isolierte PostgreSQL-Prüfungen bestanden. Der Quellvergleich mit `a8612e5f` ergab 108 Aufrufe in der Komponente und sieben im Trait. Alle 115 Ausdrücke, Spalten und Dreizeilenfenster blieben erhalten. | Nachfolger im regulären Scan prüfen. 7.3 · Shared Candidates |
| 27.12.2026 | 7.3 · Vor und nach der Auslagerung bestanden 17 Tests mit 201 Assertions. Der Quellvergleich mit `2b7f158a` ergab 105 Aufrufe in der Komponente und drei im Trait. Alle 108 Ausdrücke, Spalten und Dreizeilenfenster blieben erhalten. | Nachfolger im regulären Scan prüfen. 7.4 · Scan-Workflow |

## Phase 5 · Scan-Aktionen

In `shared/scan-actions.blade.php` bleibt die Gruppe der direkte Anker des formatierten Tooltips. Icon und Text lösen dieselbe Aktion aus. Sind beide gesperrt, erhält die Gruppe den Tab-Fokus für die Erklärung. Der Ablauf-Timer liegt außerhalb des Tooltips, damit beide ihr eigenes Alpine-Objekt haben. Mit der verzögerten Anzeige sprang der Tastaturfokus in Chromium zurück. Deshalb öffnen diese beiden Tooltips sofort.
