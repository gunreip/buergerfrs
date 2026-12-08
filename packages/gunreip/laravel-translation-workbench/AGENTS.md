# Translation Workbench

## Translation-Workflow Guardrails

- Neue übersetzbare UI-Texte als englische Quellliterale in statischen Übersetzungsaufrufen wie `__('Source text')` erfassen. Der Workbench-Scan erfasst die Fundstellen. Schlüsselvergabe, Übersetzung, Freigabe und Veröffentlichung erfolgen über die database-gestützte Translation Workbench. Neue Sprachdateien oder Einträge unter `lang/` dafür niemals von Hand anlegen. Die erlaubten Übersetzungsgruppen gelten für die Schlüsselvergabe und Veröffentlichung.
- Die Grundmenge der Translation-List basiert auf `translation_keys` als Work-Items, nicht auf vorhandenen `translation_values`.
- `Target Language` ist primär Fokus-/Bewertungskontext. Fehlende Übersetzungen (`missing`) für die gewählte Sprache müssen sichtbar und bearbeitbar bleiben; Sprachwechsel darf offene Fälle nicht ausblenden.
- Counter und Tabelle müssen immer aus derselben Filter- und Row-Menge berechnet werden.
- `Suggested Key` ist der einzige sichtbare Empfehlungskandidat in der Standard-UI. `Expected Key` gehört nicht in die Standard-UI.
- Key-Pflege (`native`, `dynamic`, no-key) und Übersetzungsarbeit (gekeyte Einträge pro Sprache) nicht stillschweigend vermischen. Wenn unterschiedliche Arbeitsmodi nötig sind, diese explizit benennen statt implizit über Filterlogik zu vermengen.
- `obsolete` ist Nebenworkflow für Review/Cleanup und darf den normalen Übersetzungsworkflow nicht dominieren.
- Vor Änderungen an Query-Semantik, Counterlogik, Suggested-Key-Regeln oder Translation-Commands zuerst `docs/key-rules-pattern.md` und die abgestimmten Workflow-Regeln prüfen; bei Abweichungen erneut fachlich abstimmen statt stillschweigend umbauen.

- Für Arbeiten an Translation-Workflow und Key-Semantik gelten die [Key-Regeln](../../../docs/key-rules.md) und [Key-Patterns](../../../docs/key-rules-pattern.md).
- `lang/.removed/` enthält Wiederherstellungsdaten des Workbench. Bestehende Dateien nur nach ausdrücklicher Freigabe löschen, verschieben oder ändern.
