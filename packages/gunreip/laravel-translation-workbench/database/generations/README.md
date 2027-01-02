# Versionierte Arbeitsgeneration

Neue Arbeitsgenerationen verwenden **Version 15**. Die Dateiprüfsummen der
vorherigen Versionen bleiben gültig. `verify()` prüft bestehende Schemata ab
Version 2 anhand ihrer jeweiligen Manifestdateien. Der explizite Befehl
`php artisan translation-workbench:upgrade-scan-schema --apply` ergänzt die
fehlenden Schemaänderungen. Ohne `--apply` prüft er nur den aktuellen Stand.

Version 4 ergänzt Indizes für die Zuordnungshistorie und die Scan-Bestätigung
je Fundstelle. Version 5 speichert Scan-Bestätigungen, Version 6 die
Verschiebungspaare. Version 7 ergänzt den GIN-Index
`workbench_publication_key_ids` für die letzte Veröffentlichung im Editor.
Der Aufbau kann Schreibzugriffe auf Veröffentlichungspläne kurz blockieren.
Die Workbench verwendet die Vorauswahl erst ab Version 7 mit vorhandenem
Index und prüft weiterhin Schlüssel und Sprache im selben Kontext.

Version 8 ergänzt zwei partielle Indizes für die Workflow-Zähler.
`workbench_latest_submission` unterstützt die Suche nach der letzten
Einreichung einer Revision. `workbench_active_key_links` liefert die aktiven
Zuordnungen eines Schlüssels in der Reihenfolge der Zuordnungs-IDs.
Die Abfragen bleiben mit Version 7 kompatibel. Für das explizite Upgrade
eine Schreibpause einplanen, da der Indexaufbau Schreibzugriffe auf
Ereignisse und Schlüsselzuordnungen bis zum Transaktionsende blockiert.

Version 9 speichert geprüfte Publikationskontexte. Für Pläne ohne
gespeicherten Kontext liest die Workbench weiterhin den Originalplan.

Version 10 ergänzt den partiellen Index `workbench_complete_rescan_time`
auf `translation_workbench_operations (completed_at)` für `complete_rescan`.
Mehrere Scans dürfen denselben Abschlusszeitpunkt haben. Die Prüfung
der entfernten IDs und der zeitunabhängige Rückfall bleiben unverändert.
Für das Upgrade eine Schreibpause einplanen. Der Indexaufbau blockiert
Schreibzugriffe auf die Operationstabelle bis zum Transaktionsende.

Version 11 ergänzt `translation_workbench_prepared_replacements` für die
Tab-Zähler. Das Upgrade blockiert Schreibzugriffe auf die Operationstabelle
bis zum Ende der Transaktion. Es übernimmt die vorbereiteten Ersetzungen
und richtet einen Trigger für neue Einträge ein. Bei fehlenden Einträgen
oder abweichender Prüfsumme lesen die Zähler den jeweiligen Originalbeleg.
Für frühere Versionen oder eine fehlende Tabelle gilt dieser Lesepfad
für alle Belege. Ob ein Lauf abgeschlossen ist, prüfen die Zähler
weiterhin direkt anhand der Operationen.

Version 12 speichert Reservierungen und bestätigte Quellcode-Nachweise in
`translation_workbench_evidence_state` und `translation_workbench_source_evidence`.
Bis ein neuer Satz vollständig vorliegt, bleibt der letzte veröffentlichte
Satz verfügbar.

Version 13 ergänzt den Index `workbench_findings_source_file` auf
`translation_workbench_findings (source_file_id)`. Die Dateivorschau liest
auch frühere Nachbarn einer Fundstelle. Der bestehende eindeutige Index
`current_finding_position` erfasst nur aktive Fundstellen und bleibt erhalten.
Für das explizite Upgrade eine Schreibpause einplanen. Der Indexaufbau
blockiert Schreibzugriffe auf die Findings bis zum Transaktionsende.
Die Vorschau funktioniert weiterhin mit Version 12.

Version 14 ergänzt `translation_workbench_publication_actors`. Das Upgrade
übernimmt den Benutzer aus jedem Veröffentlichungsplan mit gültigem Plan-Hash.
Ein Trigger ergänzt neue Zuordnungen in derselben Transaktion wie den Plan.
Während des Upgrades müssen Schreibzugriffe auf die Veröffentlichungsläufe
warten. Eine Schreibpause vermeidet Konflikte mit laufenden Veröffentlichungen.

Die Aufgabenliste und die Tab-Zähler prüfen Benutzer und Kontexte gemeinsam
anhand von Lauf-ID, Plan-Hash und Prüfsummen. Fehlt eine Zuordnung oder ist
sie ungültig, lesen sie den Originalplan dieses Laufs. Bei älteren Schemata
oder fehlenden Tabellen bleibt die bisherige Abfrage aktiv.

Version 15 ergänzt zwei partielle Indizes für aktive Findings.
`workbench_active_id` unterstützt die Abfrage von Anzahl und höchster ID.
`workbench_active_literal` beschleunigt die Suche nach Kandidaten mit
gleichem `COALESCE(raw_literal, suggested_literal)` per Hashindex.
Während des Indexaufbaus sind Schreibzugriffe auf die Findings bis zum
Transaktionsende blockiert. Für das Upgrade eine Schreibpause einplanen.

Nach dem Upgrade passen die gespeicherten Quellcode-Nachweise wegen der
neuen Versionsnummer im Fingerabdruck nicht mehr. Die Workbench prüft dann
die Dateien beim Listenaufbau erneut. Mit
`php artisan translation-workbench:renew-source-evidence` lassen sich die
Nachweise für den letzten abgeschlossenen Scan direkt erneuern. Anschließend
mit `php artisan translation-workbench:check-source-evidence` die vollständige
Abdeckung prüfen. Bei laufendem
Scheduler ist die Erneuerung alle 30 Minuten eingeplant.

`v1/` ist die zentrale PostgreSQL-Schemagrundlage der neuen Arbeitsgeneration.
Sie ist **nicht** als automatisch laufende Laravel-Migration registriert.
Die acht bisherigen SQL-Dateien wurden unverändert aus den Testhilfen
verschoben; damit bleiben ihre historischen Prüfsummen gültig. Kommentare
zum früheren Rehearsal-Einsatz dokumentieren ihre Herkunft.
`capture-ledger.sql` ersetzt die bisher in `StaticCaptureImporter` eingebetteten
DDL-Anweisungen. Alle aktiven PHP-Aufrufer verwenden diese Paketdateien.

## Einrichtung

`WorkingGenerationSchema::install()` benötigt ausdrücklich:

- eine PostgreSQL-PDO-Verbindung mit Exception-Modus;
- den erwarteten Datenbanknamen;
- einen noch nicht existierenden Schemanamen;
- eine neue, ausdrücklich übergebene Generations-UUID.

`public`, Systemschemata, vorhandene Schemata und eine bereits laufende
Transaktion werden abgewiesen. Es gibt keine Übernahme vorhandener Tabellen,
kein automatisches Upgrade und kein Löschen bestehender Daten. Das neue Schema,
seine Tabellen und der Generationsnachweis entstehen in einer Transaktion.
Der Suchpfad wird nur transaktionslokal gesetzt und danach wiederhergestellt.

Die Reihenfolge steht ausschließlich in `WorkingGenerationSchema`: Grundmodell,
Capture-Nachweise, Source-Rollen/-Argumente, vorhandene Key-Zuordnungen,
veröffentlichte Baseline, Korrekturvorschläge/-Anwendungen und Entwurfsimporte.
Die separate historische Evidenzablage (`evidence-staging.sql`) gehört nicht
zum aktiven Arbeitsschema.

## Prüfung

`verify()` prüft Generations-ID, Version, SQL-Dateiprüfsummen und den bei
Installation festgehaltenen Strukturfingerabdruck. Er umfasst:

- Tabellen/Relationen einschließlich Row-Security-Flags;
- Spalten mit Typen, Defaults, NULL-Regeln und Identity-Eigenschaften;
- Constraints und Validierungszustand;
- Indexdefinitionen und Gültigkeit;
- Triggerdefinitionen einschließlich Aktivierungszustand;
- Funktionsdefinitionen;
- Sequenzkonfiguration, nicht den laufenden Zählerstand.

Neue Daten, normale Sequenzfortschritte und spätere Transaktionen verändern
diesen Fingerabdruck nicht. Die Generationszeile ist über den vorhandenen
Immutable-Trigger gegen gewöhnliche Updates und Deletes geschützt.

Dies ist eine nachvollziehbare Prüfung gegen den Installationsstand, keine
Absicherung gegen Administratoren, die Nachweise und Schema gemeinsam
manipulieren können. Rollen-/Dateirechte, Extensions, Betriebskonfiguration und
Benutzerfreigaben sind nicht Bestandteil des Fingerabdrucks. Die Formatierung
der PostgreSQL-Katalogdefinitionen kann sich mit Serverversionen ändern; ein
Upgrade muss daher erneut geprüft werden, statt den gespeicherten Hash
automatisch anzugleichen.

## Noch keine produktive Umschaltung

Eine erfolgreiche leere Installation enthält keine Baseline, Findings oder
Übersetzungen. Die explizite Datenbankbindung der Key-Korrektur verlangt
weiterhin passende Baseline-/Herkunftsnachweise. Installation, Übernahme der
Nachweise und fachliche Freigabe sind getrennte Schritte. Es gibt noch keinen
UI- oder Artisan-Einstieg, der dieses Schema in der Anwendungsdatenbank anlegt.

Die Generalprobe installiert Version 1 in einem eigenen Schema innerhalb ihres
temporären Clusters und prüft Strukturabweichungen. Das wiederhergestellte
Baseline-Schema bleibt dabei unverändert; es wird nicht nachträglich als neue
Generation registriert.

## Ausgewählte Übernahmeprobe

Die Generalprobe befüllt dieses frische Schema inzwischen anschließend mit
den ausdrücklich ausgewählten Nachweisen **eines strukturell blockierten
Keys**. `SelectedGenerationTransfer` bleibt ein isolierter Testadapter, kein
produktiver Importdienst oder allgemeiner Migrationsweg.

Neue Datei-/Finding-Identitäten werden von der Zieldatenbank vergeben.
Der gespeicherte Übernahmeplan und die Finding-Provenienz halten ursprüngliche
Baseline, Quellschema, Finding-ID, Scan-ID und Provenienz fest. Ein neuer
Baseline-Hash kennzeichnet den ausgewählten Teilbestand; er wird nicht als
vollständige Kopie des ursprünglichen Bestands ausgegeben.

Der Capture-Lauf ist ausdrücklich als `evidence_transfer_not_new_scan`
gekennzeichnet. Er behauptet keinen neuen Scannerlauf gegen die Anwendung.
Rohfelder, SuggestedKey und Textnachweise bleiben unverändert. History,
Reviews, aktive Key-Zuordnungen und bearbeitete Revisionen werden nicht
importiert. Erst die anschließende bewusste Testkorrektur erzeugt neue
Verknüpfungen und einen neuen History-Eintrag.

Ein Fehler während der Übernahme rollt ihre Tabellenänderungen zurück.
Sequenznummern können dabei PostgreSQL-üblich verbraucht werden; sie werden
nicht zurückgesetzt. Ein bereits befülltes Zielschema wird abgewiesen.

Diese Teilprobe prüft noch nicht sämtliche Key-Namenskonflikte des vollständigen
Bestands: Der synthetische Test-Zielkey wurde zuvor gegen den vollständigen
Ausgangsbestand geprüft. Aus der Teilprobe folgt keine Freigabe für beliebige
Key-Korrekturen oder eine Übernahme aller offenen Kandidaten. Der nächste
Ausbau muss den vollständigen Namensraum sowie die übrigen Übernahmekategorien
ausdrücklich berücksichtigen.

## Ergänzung in Version 2: vollständiger Namensbestand

`baseline_name_inventories` hält den vollständigen belegten Namensbestand
der ausgewählten Ausgangsbaseline fest: veröffentlichte Key-Namen sowie
aktive benannte Keys, jeweils mit Namespace. Liste, Anzahl, SHA-256 und
ursprünglicher Baseline-Hash sind von aktiven Übersetzungsdaten getrennt.
Die Tabelle ist gegen gewöhnliche Updates/Deletes geschützt.

Die Teilübernahme übernimmt dieses Inventar vollständig, ohne deshalb die
zugehörigen Findings, Werte oder Reviews zu aktivieren. Vor der Übernahme
wird der aktuelle Namensbestand erneut mit dem festgehaltenen verglichen.
Fehlende, beschädigte oder inzwischen abweichende Evidenz blockiert.

Vorschau und DB-Prüfung berücksichtigen das Inventar sowie die aktiven
Zielnamen. Exakter Name, vorhandener skalarer Elternpfad und vorhandene
Kindpfade blockieren. Segmentgrenzen und Namespaces bleiben erhalten:
`ui.controls.type` ist nicht `ui.controls.types`, und ein Name in einem
Package-Namespace belegt nicht automatisch denselben globalen Namen.
Der Inventar-Hash geht in den Vorschlagskontext und dessen Fingerprint ein.

Der Generalprobenstand vom 20. Oktober prüft 972 Namen und 387 ausgewählte
Findings. Damit ist die zuvor beschriebene Namensraumgrenze dieser Teilprobe
für den gesicherten Stand geschlossen. Neue Namen außerhalb der gespeicherten
Ausgangsbaseline und einer überprüften aktiven Generation werden dadurch
nicht automatisch entdeckt; dafür bleibt der aktuelle Scan-/Abgleichweg nötig.
