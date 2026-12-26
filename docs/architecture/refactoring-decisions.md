# Entscheidungen zur Paketpflege

[TODO](refactoring-roadmap.md) · [Zielbild](package-structure-target.md)

**26.12.2026 · Freigegeben** — Technische Inventur und fortlaufende Aufgabenliste im Repository. Die Einträge D1–D5 sind Vorschläge. Vor Umsetzung je Entscheidung Datum, Beschluss, Begründung und Nachweis ergänzen.

| ID | Status | Frage | Benötigter Nachweis |
| --- | --- | --- | --- |
| D1 | Offen | Welche Namen und Unterverzeichnisse verwenden wir? | Einen Tab mit heutigen Aufrufern und vorgeschlagener Ablage gegenüberstellen. |
| D2 | Offen | Wie erhalten wir Finding-Identität und Historie bei Pfadwechseln? | Isolierter Vorher-Nachher-Vergleich samt Rückweg. `CompleteRescanPlan` gruppiert nach Pfad und `CommittedSourceVersions` nutzt `--no-renames`. |
| D3 | Offen | Welche Beispiele und Altbestände sollen im Scan bleiben? | Auswirkungen je Bereich aus der [Inventur](package-inventory.md) ermitteln und Umgang mit bestehenden Zuordnungen festlegen. |
| D4 | Offen | Soll TW-Graph ein eigenes Paket werden? | Aufwand für Resolver, Routen, Styles und Historie gegen Nutzen abwägen. |
| D5 | Offen | Soll die Workbench unabhängig von der Host-App installierbar sein? | Benötigte App-Dienste, Flux und Konfiguration benennen und realistischen zweiten Einsatz prüfen. |
