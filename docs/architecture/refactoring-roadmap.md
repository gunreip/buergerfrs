# TODO · Translation Workbench aufräumen

Stand 26.12.2026 · Phasen 1–3 abgeschlossen · Phase 4 wartet auf D2.

**Nächster Einstieg** — [Pfadversuch Findings](refactoring-decisions.md#pfadversuch-findings) prüfen. Variante A verliert die Zuordnung. Für Variante B steht die Entscheidung zur Übergabe des Labels und danach die Inspector-Prüfung aus.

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
- [ ] D2 abstimmen. Bei Variante B im isolierten Pilot den Inspector, beide Button-Teile und den Statuswechsel prüfen.

## 5–9 · Umsetzung nach Freigabe

- [ ] 5 Gemeinsame Tooltips und Button-Gruppen an einem Beispiel vereinheitlichen. Hover, Fokus und deaktivierte Zustände prüfen.
- [ ] 6 Einen Blade-Tab nach D1 ordnen. Filter, Modals, Inspector und Scanvergleich prüfen.
- [ ] 7 Einen Livewire-Bereich abgrenzen. Aliase, öffentliche Aktionen und Zustandswechsel testen.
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
