# Translation Workbench – Performance

Stand 28.12.2026 · Ausgangscommit `0208ae20acb376937007a18f86f5dba6190958e3` auf `feature/app-settings-workflow`. Workbench 0.26.4, TW-Graph 0.4.6, BuergerFRS 0.6.1. Der Commit sichert die versionierten Dateien. Datenbank, lokale Konfiguration und generierte Berichte haben einen eigenen Lebenszyklus.

- [x] Ausgangsstand pushen und prüfen. 3.683 Pest-Tests, 164.784 Assertions, Pint, 97 Markdown-Dateien und GitHub Static checks erfolgreich.
- [x] P1 · Backend-Lesezeiten der Workbench erfassen.
- [x] P2 · Ausführungspläne und vorhandene Indizes der teuersten Abfragen prüfen.
- [x] P3 · Nachweis entfernter Fundstellen in der gemeinsamen SQL-Abfrage optimiert und geprüft.
- [x] P4 · Mehrfachberechnungen zwischen Findings, Übersicht und Zählern erfassen und soweit fachlich identisch zusammenführen.
  - [x] P4a · Gemeinsame Workflow-Zähler in einer SQL-Abfrage berechnen.
  - [x] P4b · Übersicht und eigene Aufgabenliste aus derselben Aufgabenmenge laden.
- [x] P5 · Cache-Treffer, konkurrierende Neuberechnungen und Invalidierung nach Änderungen prüfen.
- [x] P6 · Verbleibende Kosten gegen Aufwand und Aktualitätsrisiko von Views, Funktionen oder vorberechneten Zuständen abwägen.
- [x] P7 · Livewire und Browser getrennt messen. Anzahl der Requests, übertragene Daten, Renderzeit und Zeit bis zur Bedienbarkeit erfassen.
- [x] P7a · Hintergrundprüfung des Scan-Hinweises vom Listenaufbau trennen und im Browser nachmessen.
- [x] P7b · Abschlussprüfung, Trefferzahl und Seitenabfrage für offene Findings getrennt messen.
- [x] P7c · Filter für unzugewiesene Findings über die Join-Spalte auswerten und die Freigabeprüfung untersuchen.
- [x] P7d · Freigaben auf benötigte Schlüssel begrenzen und identische Nachfolgerprüfungen zusammenfassen.
- [x] P7e · Grundaufwand der Freigabeprüfung messen und Varianten für die Veröffentlichungen vergleichen.
- [x] P7f · Veröffentlichungen in der Zustandsabfrage gemeinsam auswerten und Publikationspläne einmal je Lauf einlesen.
- [x] P7g · Wiederholte Tabellendurchläufe beim Einstieg in die Nachfolgerprüfung untersuchen.
- [x] P7h · Nachfolgerprüfung über die Link-ID starten und die vollständige Findings-Abfrage vergleichen.
- [x] P7i · Aufwand der Entfernungsnachweise messen und gezielte Suche mit Rückfall prüfen.
- [x] P7j · Gezielte Entfernungsprüfung mit zeitunabhängiger Rückfallprüfung und Begrenzung für große Gruppen umsetzen.
- [x] P7k · Offene Liste erneut aufschlüsseln und die Suche nach Scanbestätigungen vergleichen.
- [x] P7l · Acht jüngste Scans vorprüfen und ältere Bestätigungen für verbleibende Findings absichern.
- [x] P7m · Quellstellenprüfung und Wiederverwendung des Datenbankcaches über Prozessgrenzen messen.
- [x] P7n · Blade-Analyse nach Dateien und PHP-Fragmenten aufschlüsseln und kleinere Tokenfenster vergleichen.
- [x] P7o · Startfenster für Blade-Ausdrücke verkleinern, Grenzfälle prüfen und vollständige Quellstellenprüfung vergleichen.
- [x] P7p · PHP-Fragmente bei Bedarf analysieren und die Ergebnisse in beiden Abfragereihenfolgen vergleichen.
- [x] P7q · Gesamtdauer der offenen Liste mit PostgreSQL-Cache vergleichen und den nächsten Engpass bestimmen.
- [x] P7r · Veröffentlichungen pro Sprachwert zusammenfassen und Workflow-Status und Seiten gegen den Bestand prüfen.
- [x] P7s · Rekursive Nachfolgerprüfung und Kosten wiederholter Scan-Nachweise vergleichen.
- [x] P7t · Indizierte Verschiebungsnachweise in isolierter Kopie messen und fehlende und widersprüchliche Belege testen.
- [x] P7u · Verschiebungspaare in Schema 6 automatisch ableiten, schützen und mit der vollständigen Findings-Abfrage prüfen.
- [x] P8a · Schema 6 aktivieren, Scan-Nachweise und Listen vergleichen, langsame Tab-Zähler eingrenzen.
- [x] P8b · Letzten passenden Scan vor dem Lesen der Review-Daten auswählen und Workflow-Zähler messen.
- [x] P8c · Verschiebungsindex für die Workflow-Zähler nutzen und Benutzerfilter sowie offene Revisionen prüfen.
- [x] P8d · Aktuelle Veröffentlichungen für die Workflow-Zähler einmal ermitteln und je Ziel und Revision prüfen.
- [x] P8e · Kosten von `last_work` je Ereignisquelle und Benutzerfilter messen und Lesevarianten vergleichen.
- [x] P8f · Veröffentlichungspläne für die letzte Bearbeitung gemeinsam lesen und die Benutzerfilter prüfen.
- [x] P8g · Planauswahl und JSON-Typprüfung getrennt messen und einmaligen Zugriff auf das JSON-Dokument prüfen.
- [x] P8h · JSON-Ergebnisse vorbereiteter Ersetzungen einmal lesen und alle Tab-Zähler vergleichen.
- [x] P8i · Aufwand offener Quellcode-Ersetzungen messen und die gemeinsame Auswertung mit der letzten Bearbeitung vergleichen.
- [x] P8j · Vorbereitete Ersetzungen gemeinsam auswerten, offene Vorgänge über Benutzer hinweg prüfen und Einzelabfragen messen.
- [x] P8k · Editorabfragen nach Schlüsselzuordnung messen und die vier Prüfungen der Scan-Historie mit einmaligem JSON-Zugriff vergleichen.
- [x] P8l · Scan-Historie mit einmaligem JSON-Zugriff laden, die jüngsten 50 Einträge prüfen und das spätere Laden der Historie bewerten.
- [x] P8m · Historie beim ersten Aufklappen laden und nach Änderungen aktualisieren.
- [x] P8n · Kosten der letzten Veröffentlichung im Finding-Editor messen und zwei GIN-Indizes isoliert vergleichen.
- [x] P8o · Schlüsselindex und Vorauswahl in Schema 7 implementieren, Upgrades und Schreibkosten prüfen und die Editorabfrage messen.
- [x] P8p · Schema 7 lokal aktivieren, Katalog prüfen und die Editorantworten und Laufzeiten vergleichen.
- [x] P8q · Klick bis zum sichtbaren Finding-Editor in Chromium messen und die Kosten der Liste eingrenzen.
- [x] P8r · Für Tabellenzeilen ohne Schlüssel die Abfrage der Workflow-Zustände vermeiden und leere, gemischte und vollständig zugeordnete Seiten vergleichen.
- [x] P8s · Bei aktiven Zeilen mit Schlüssel die Kosten der Freigabeprüfung mit und ohne Verschiebungsindex isoliert vergleichen.
- [x] P8t · Beide indizierten Prüfungen in workflowStates() einsetzen und den bisherigen Pfad für ältere Schemas absichern.
- [x] P8u · Beim Öffnen des Editors die Kosten der erneuten Listendarstellung und die Größe der Livewire-Antwort isoliert messen.
- [x] P8v · In einer isolierten Livewire-Variante nur den Editor beim direkten Öffnen aktualisieren und die Aktualität der Liste prüfen.
- [x] P8w · Editor-Island für einzelne direkte Aufrufe umsetzen und die Aktualisierung von Liste und Tab-Zählern im Browser absichern.
- [x] P8x · Direkte Editoraufrufe im vollständigen App-Layout mit aktiven Tab-Zählern messen.
- [x] P8y · Bei den Tab-Zählern SQL-Zeit, Cache-Zugriffe und übrige HTTP-Laufzeit getrennt messen.
- [x] P8z · Für die Sprachdateizähler eine reine Existenzabfrage mit der bisherigen Nutzungsauswertung vergleichen.
- [x] P8aa · Aktive Namen für die Sprachdateizähler per UNION ermitteln und die Übereinstimmung mit der Detailansicht absichern.
- [x] P8ab · Den PostgreSQL-Ausführungsplan der fünf gemeinsamen Workflow-Zähler mit und ohne Benutzerfilter untersuchen.
- [x] P8ac · Auf einer isolierten Datenkopie zwei partielle Indizes einzeln und gemeinsam gegen den Ausgangsstand messen.
- [x] P8ad · Beide Indizes in Schema 8 aufnehmen und Neuinstallation sowie Upgrade von Schema 7 isoliert prüfen.
- [x] P8ae · Entwicklungsdatenbank auf Schema 8 aktualisieren, Katalog und alle Zähler prüfen und die Laufzeiten vergleichen.
- [x] P8af · Mehrfachabfragen veröffentlichter Fundstellen beim Neuaufbau der Tab-Zähler messen und eine gemeinsame Auswahl isoliert vergleichen.
- [x] P8ag · Die Auswahl veröffentlichter Fundstellen je Abruf gemeinsam nutzen und die getrennten Cache-Laufzeiten absichern.
- [x] P8ah · Nach dem regulären Scan die beiden verschobenen Fundstellen prüfen und den Zeitanteil der fünf Workflow-Zähler erneut messen.
- [x] P8ai · Den JIT-Vergleich für persönliche Filter und den gesamten Neuaufbau wiederholen und die Begrenzung auf eine Abfrage prüfen.
- [x] P8aj · JIT nur für die gemeinsame Abfrage der fünf Workflow-Zähler aussetzen und Transaktionsgrenzen sowie persönliche Filter absichern.
- [x] P8ak · Mehrfaches Lesen der Publikationspläne in der Zählerabfrage messen und eine gemeinsame Auswertung isoliert vergleichen.
- [x] P8al · Die Publikationskontexte für die fünf Workflow-Zähler gemeinsam auswerten und die getrennten Auswahlregeln absichern.
- [x] P8am · Restlaufzeit des Neuaufbaus nach P8al aufschlüsseln und die Kosten wiederholter Publikationsabfragen zwischen den Teilberechnungen messen.
- [x] P8an · Gemeinsame Publikationsdaten für Fundstellen und Sprachzustände beim vollständigen Neuaufbau isoliert vergleichen.
- [x] P8ao · Die Publikationsdaten im Zählerabruf gemeinsam verwenden, Regressionstests ergänzen und die Laufzeiten erneut prüfen.
- [x] P8ap · Nach dem regulären Scan die neuen Positionen von #46861 und #46862 bestätigen und die Tab-Zähler ohne die beiden Vorschauprüfungen erneut messen.
- [x] P8aq · Die übrigen P8-Ziele für die offene Liste, Modale, Filter und Seitenwechsel mit dem aktuellen Stand abgleichen und Messlücken benennen.
- [x] P8ar · Im Workflow-Status die kompakte Scanbestätigung mit historischem Rückgriff und den Verzicht auf ungenutzte Historie isoliert prüfen.
- [x] P8ar.1 · Die geprüfte Variante in den Workflow-Status übernehmen, die Rückgriffe dauerhaft testen und erneut messen.
- [x] P8ar.2 · Nach dem regulären Scan die Bestätigung von #46870 und #46871 sowie die beiden Workflow-Schritte für Quelle und Scan prüfen.
- [x] P8as · Für Suche und Seitenwechsel die wiederholte Abschlussprüfung und die Statusabfrage der sichtbaren Zeilen untersuchen.
- [x] P8as.1 · Die Publikationsdaten für offene Findings innerhalb eines Listenabrufs gemeinsam verwenden. ID-Filter und Sonderfälle getrennt prüfen.
- [x] P8as.2 · 22 Fundstellen bestätigt und Seitenwechsel mit PostgreSQL-Cache geprüft. Der bestehende Cache-Schlüssel kann Änderungen übersehen.
- [x] P8as.3 · Vorab extrahierte Publikationskontexte isoliert geprüft. Die Abfrage der vier Felder sank von rund 131 auf unter 5 ms.
- [x] P8as.4 · Vollständigkeit, Inhaltsprüfung und Rückgriff auf den Originalplan isoliert geprüft. Die offene Liste lag mit Prüfungen bei 203–207 ms.
- [x] P8as.5 · Schema 9 für Publikationskontexte umgesetzt und isoliert geprüft. Die Abfrage der vier Felder sank von 132,6 auf 7,9 ms.
- [x] P8as.6 · Schema 9 lokal aktiviert. Alle sechs Listenfälle und 13 Tab-Zähler stimmen überein.
- [x] P8as.7 · Beide Nachfolger bestätigt. Den Aufwand bei leerem, gefülltem und abgelaufenem Datenbank-Cache über mehrere PHP-Prozesse gemessen.
- [x] P8as.8 · Dateinachweise beim Datenbank-Cache in Gruppen zu 64 lesen. Cache-Zustände, Dateiänderungen, Filter und Array-Cache geprüft.
- [x] P8as.9 · Dateinachweise nach einem erfolgreichen regulären Scan im Hintergrund vorbereiten.
- [x] P8as.10 · Treffer und Laufzeit nach dem regulären Scan vor und nach Ablauf der Dateinachweise messen.
- [x] P8as.11 · Bei fehlenden Dateinachweisen den Aufwand für Dateizugriffe, Positionsberechnung und Parser isoliert messen.
- [x] P8as.12 · Isoliert prüfen, ob eine gemeinsame Dateifassung mit Zeilenanfängen und Hash pro Dateigruppe die Prüfung beschleunigt. Änderungen während der Prüfung und identische Ergebnisse absichern.
- [x] P8as.13 · Lesende Nachweise bei mehreren Fundstellen gemeinsam prüfen und bei erkannter Dateiänderung die betroffene Gruppe verwerfen.
- [x] P8as.14 · Die verbleibende Zeit für die Erkennung von Blade-Bereichen aufschlüsseln und häufige Mehrfacharbeit messen.
- [x] P8as.15 · Vorprüfung in CopiedSourceContext übernehmen. Verschachtelte Öffnungen, Attributbereiche und Dateiwechsel testen und die Listenzeit erneut messen.
- [x] P8as.16 · Isoliert messen, ob sich die Suche nach `@endphp` auf kürzere Abschnitte begrenzen lässt. Zeichenketten, Kommentare und fehlende Endmarken berücksichtigen.
- [x] P8as.17 · Die kürzere Suche für Blade-PHP-Blöcke übernehmen. Den Rückgriff auf den gesamten Dateirest und fehlende Endmarken mit Regressionstests absichern und erneut messen.
- [x] P8as.18 · Die offene Liste mit leerem und gefülltem Datenbank-Cache erneut messen. Den verbleibenden Aufwand für Abfragen und Dateiprüfung getrennt bewerten.
- [x] P8as.19 · Den PostgreSQL-Ausführungsplan von `readWorkflowStates()` für die offene Liste untersuchen. Aufwand für Freigaben, Publikationsdaten und Sprachwerte getrennt ermitteln.
- [x] P8as.20 · Auf einer isolierten PostgreSQL-Kopie einen partiellen Index auf `completed_at` für `complete_rescan` mit dem Original vergleichen. Laufzeit, Plan, Ergebnisgleichheit und Rückfallprüfung kontrollieren.
- [x] P8as.21 · Den partiellen Zeitindex für das nächste Workbench-Schema vorbereiten. Neuaufbau, Upgrade, Schema-Prüfung und Rückfallfälle isoliert testen.
- [x] P8as.22 · Nach Freigabe Schema 10 lokal aktivieren. Vorher und nachher Plan, Ergebniszeilen und Zeiten der offenen Liste vergleichen.
- [x] P8as.23 · Unter Schema 10 die rekursive Nachfolgerprüfung in Startmenge, Übergänge und Belegprüfungen aufschlüsseln. Wiederholte Zugriffe und mögliche Einsparungen messen.
- [x] P8as.24 · Nach Abstimmung die erste Zuordnung direkt lesen und Schlüssel sowie Gültigkeitsende in der Rekursion weitergeben. Beide Belegpfade und die Aufrufer isoliert prüfen.
- [x] P8as.25 · Schreibgeschützt messen, ob das bereits mitgeführte Gültigkeitsende auch bei der abschließenden Prüfung aktiver und entfernter Verwendungen erneute Zugriffe erspart.
- [x] P8as.26 · Nach Abstimmung die beiden abschließenden Zuordnungsabfragen durch das mitgeführte Gültigkeitsende ersetzen und offene Links früh aus der Entfernungsprüfung ausschließen. Grenzfälle, Listen und Tab-Zähler vergleichen.
- [x] P8as.27 · Gesamtzahl und Seitenabfrage der offenen Findings schreibgeschützt untersuchen. Gemeinsame Arbeit im Plan ermitteln und eine gemeinsame Auswahl auch bei Suche, späteren und leeren Seiten vergleichen.
- [x] P8as.28 · Nach Abstimmung die gefilterten IDs und Sortierspalten für Zählung und Seite der offenen Findings gemeinsam verwenden. Seitengrenzen, Filter, Sortierungen, Einzeltreffer und Listenzeit prüfen.
- [x] P8as.29 · Nach einem regulären Scan die Bestätigungen für #46897 und #46898 kontrollieren. Die offene Liste mit leerem und vorbereitetem Datenbank-Cache erneut messen und den Aufwand für fehlende Dateinachweise aufschlüsseln.
- [x] P8as.30 · Schreibgeschützt prüfen, welche Nachweise des regulären Scans dieselben Garantien wie die erneute Kontextprüfung liefern. Abdeckung, Ausschlussfälle und Listenzeit bei leerem Cache messen.
- [x] P8as.31 · Nach Abstimmung die Lebensdauer der vollständigen Dateinachweise untersuchen. Längere Gültigkeit im bestehenden Cache mit separaten Nachweisen vergleichen. Regelwechsel, Zielwechsel, Bereinigung und Kosten der Vorbereitung prüfen.
- [x] P8as.32 · Nach Abstimmung vollständige Dateinachweise 24 Stunden im bestehenden Cache halten, an Ziel und Prüfversion binden und abgelaufene Einträge gezielt bereinigen. Ablauf, Zielwechsel, Dateiänderungen, Aufräumjob und Rückfall auf die vollständige Prüfung testen.
- [x] P8as.33 · Die P8-Ziele für Liste, Filter, Folgeseite, Finding-Editor und Tab-Zähler mit Workbench 0.26.47 zusammenhängend nachmessen. Fehlende und vorbereitete Dateinachweise getrennt ausweisen.
- [x] P8as.34 · Prüfen, ob beim parallelen Start der offenen Liste und der isolierten Tab-Zähler dieselben fehlenden Dateinachweise mehrfach aufgebaut werden. Gegen die sequenzielle Ausführung vergleichen und die Zahl der geprüften Dateigruppen je Abruf messen.
- [x] P8as.35 · Im Leseversuch die beiden Durchläufe der Dateinachweise innerhalb von `tabCounts()` getrennt messen. Prüfen, wann sich das Ergebnis innerhalb desselben Aufrufs sicher teilen lässt. Cache-Treffer für Source Issues und Änderungen während der Prüfung berücksichtigen.
- [x] P8as.36 · Die gesamte Zählerberechnung nach Teilschritten messen. Bei vorbereiteten Dateinachweisen die größten verbleibenden Kosten für die erste Berechnung und die direkte Wiederholung bestimmen.
- [x] P8as.37 · Im Leseversuch die fünf benötigten Felder aus vorbereiteten Quellcode-Ersetzungen separat bereitstellen. Laufzeit der Workflow-Abfrage und aller Zähler vergleichen. Benutzerfilter, offene Vorgänge, fehlende Felder und Rückfall auf Originaldaten prüfen.
- [x] P8as.38 · Auf einem isolierten PostgreSQL-Server die abgeleiteten Felder in einer echten Tabelle testen. Übernahme, neue Einträge, Rollback, Speicher, Schreibkosten und Leseplan mit Rückfall auf Originaldaten prüfen. Vor einer Schemaänderung gesondert abstimmen.
- [x] P8as.39 · Schema 11 für vorbereitete Ersetzungen im Paket implementieren. Neuinstallation, Upgrade, Rollback und Zähler mit und ohne Tabelle isoliert prüfen. Die Umstellung der Entwicklungsdatenbank separat abstimmen.
- [x] P8as.40 · Die Entwicklungsdatenbank in einer Schreibpause auf Schema 11 aktualisieren. Katalog, abgeleitete Zeilen und alle 13 Zähler samt Laufzeiten vor und nach dem Upgrade prüfen.
- [x] P8as.41 · Die offene Liste und alle Tab-Zähler mit Schema 11 bei fehlenden Dateinachweisen erneut gemeinsam messen. Erste Berechnung und Wiederholung mit den P8-Zielen vergleichen.
- [x] P8as.42 · Die aktuelle Abdeckung der Dateinachweise schreibgeschützt prüfen und mit einem separaten Cache messen, wie sich teilweise fehlende Nachweise auf die offene Liste auswirken. Anzahl und Prüfaufwand der fehlenden Gruppen getrennt betrachten.
- [x] P8as.43 · Im isolierten Cache einen gemeinsamen Ablauf der Nachweise simulieren. Prüfen, wann der bestehende Hintergrundjob die Nachweise erneut aufbaut und wie sich eine gezielte Vorbereitung vor dem Ablauf auf Listenzeit und Prüfaufwand auswirkt. Änderungen an Dateien und Zuordnungen berücksichtigen.
- [x] P8as.44 · Die gezielte Erneuerung als eigenen geplanten Aufruf des Hintergrundjobs umsetzen. Scheduler-Verfügbarkeit prüfen. Nur aktuelle, fällige oder fehlende Gruppen prüfen, parallele Läufe verhindern und den regulären Prüfweg bei Ausfällen beibehalten.
- [x] P8as.45 · Nach dem nächsten regulären Scan die Bestätigungen für #46906 und #46907 prüfen und den nächsten geplanten Erneuerungslauf kontrollieren.
- [x] P8as.46 · Liste, Filter, Folgeseite, Editor und alle 13 Tab-Zähler nach dem Scan mit Workbench 0.27.0 erneut messen und mit P8as.33 vergleichen.
- [x] P8as.47 · Zeitanteile bei leerem Cache für die beiden direkten Seitenabrufe und die erste Zählerabfrage messen.
- [x] P8as.48 · Gespeicherte Scankontexte mit der aktuellen Prüfung vergleichen und Grenzen der Wiederverwendung bestimmen.
- [x] P8as.49 · Dauerhafte Nachweise bei leerem Anwendungscache isoliert mit beiden bisherigen Varianten vergleichen und Grenzfälle prüfen.
- [x] P8as.50 · Atomaren Austausch, überholte Aufträge, Bereinigung und Rückfall auf die strenge Prüfung isoliert testen.
- [x] P8as.51 · Integrationsplan für Scanabschluss, Queue, Scheduler und Kompatibilität mit Schema 11 ausarbeiten.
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

## P3 · Entfernungsnachweise einmal auswerten

Die gemeinsame Review-Prüfung verwendet die in P2 gemessene Variante. Im Ausführungsplan für Abschlussprüfung und Aufgabenzähler expandierte PostgreSQL jeweils einmal 494 Einträge aus 517 vollständigen Scans in rund 135 ms. Keine neuen Indizes, Tabellen oder Anwendungs-Caches. Die fachlichen Regeln bleiben gleich, daher keine Versionsänderung.

Im selben schreibgeschützten Snapshot lieferten bisherige und neue SQL-Abfragen identische Zeilen einschließlich Reihenfolge. Die Abschlussprüfung mit 1.031 Zeilen sank von 8.363 auf 2.096 ms, der Aufgabenzähler von 10.005 auf 3.788 ms. Die beiden Übersetzungsseiten mit jeweils 25 Zeilen benötigten 2.285 und 2.294 ms gegenüber 8.305 und 8.255 ms.

Ein weiterer Backend-Lauf mit den Einstellungen aus P1 ergab folgende Zeiten. Die Zähler liefen zuerst mit leerem Anwendungs-Cache.

| Leseweg | Dauer in ms |
|---|---:|
| Tab-Zähler ohne Cache | 11.634 |
| Tab-Zähler, unmittelbar erneut | 68 |
| Offen, 20.227 Treffer, Seite 1 | 2.641 |
| Offen, Seite 2 | 2.658 |
| In progress, alle Benutzer, 0 Treffer | 3.743 |
| Translations, 617 Treffer | 2.263 |
| Source replacement | 3.188 |
| Completed | 3.177 |

Die isolierte PostgreSQL-Aufgabenliste bestand vor und nach dem Umbau dieselben 194 Prüfungen einschließlich 13 offener Aufgaben über zwei Seiten, Zählerabgleich, fehlerhafter oder mehrfacher Entfernungsnachweise und widerrufener Freigaben. Editor und Quellcodeersetzung bestanden anschließend weitere 621 Prüfungen. Die Entwicklungsdatenbank wurde nur gelesen.

**Nächster Schritt P4** – Die Ziele für Offen und ungecachte Zähler bleiben verfehlt. Pro Request erfassen, wo die rekursive Nachfolgerprüfung (`usage_walk`) und die Ermittlung der letzten Arbeit (`last_work`) mehrfach laufen. Vor einer Zusammenführung Zielsprache, Benutzerfilter, offene Freigaben und Datenstand vergleichen. Schreibaktionen müssen weiterhin frisch prüfen.

## P4a · Gemeinsame Tab-Zähler

`TabCounters` läuft als isolierter Livewire-Request. Die Findings-Seite und die Übersicht teilen mit ihm keinen lokalen PHP-Zustand. Innerhalb des Zähler-Requests nutzt [WorkInProgress](../../packages/gunreip/laravel-translation-workbench/src/Generation/WorkInProgress.php) die bereits ermittelten ausstehenden Reviews, Freigaben und Veröffentlichungen für fünf Zähler. Nur „In progress“ hängt vom Benutzer ab. Die Statistik bleibt unabhängig von der Aufgabenliste. Keine Änderung der fachlichen Regeln, Versionen oder Cache-Laufzeiten.

Im selben schreibgeschützten Snapshot ergaben fünf Einzelabfragen und die gemeinsame Abfrage identische Zahlen für In progress (0), Translations (617), Review (0), Publication (0) und Published (1.062). Für alle Benutzer sank die Dauer von 6.924 auf 4.204 ms, für den letzten Ereignisakteur von 7.131 auf 4.372 ms. Sechs zusätzliche Vergleiche mit den jeweiligen Tabellen auf isoliertem PostgreSQL prüfen auch nicht leere Listen, andere Benutzer und einen Sprachwechsel.

Der gesamte Zähleraufruf benötigte mit leerem Array-Cache 10.337 ms und direkt danach 66 ms. In einer getrennten Messung benötigte Source issues allein 3.403 ms, der anschließende Zähleraufruf 7.992 ms. Bei der Abschlussprüfung kamen 1.029 statt der 1.031 Zeilen aus P3 zurück. Der Quellstand hat sich geändert. Für den direkten Vergleich gilt daher die Messung der fünf Zähler im selben Snapshot.

## P4b · Übersicht und eigene Aufgabenliste

Bei geöffneter Übersicht und aktivem Tab In progress mit eigenen Aufgaben berechnet PostgreSQL die Aufgaben für denselben Benutzer und dieselbe Zielsprache einmal. Die Übersicht erhält die letzten fünf Aufgaben einschließlich abgeschlossener und archivierter Einträge. Nur für die Tabelle gelten Offen-Filter, Suche, Schlüssel-ID, Finding-ID und Pagination. Bei allen Benutzern bleibt die Übersicht auf die eigene Arbeit beschränkt und wird separat geladen. Bei geschlossener Übersicht entfällt die Abfrage der letzten Arbeiten.

Im selben schreibgeschützten Snapshot sank die Dauer beider Backend-Aufrufe zusammen ohne Suche von 8.579 auf 3.951 ms und bei einer Suche ohne Treffer von 5.276 auf 4.119 ms. Beide Vergleiche ergaben dieselben fünf letzten Aufgaben und eine leere Tabelle. Auf isoliertem PostgreSQL wurden außerdem nicht leere Seiten, Archivierung, Suchfilter und IDs gegen die Einzelabfragen geprüft. Das interne Refactoring lässt die fachlichen Regeln und Versionen unverändert.

## P5 · Cache für Tab-Zähler und Source issues

Workbench 0.26.5. [WorkflowReadCache](../../packages/gunreip/laravel-translation-workbench/src/Generation/WorkflowReadCache.php) berücksichtigt Datenbank, Schema, letztes Ereignis, letzte Operation, Quell- und Sprachverzeichnis sowie Testkennung. Die Tab-Zähler unterscheiden zusätzlich Zielsprache und Benutzer. Die Liste der aktiven zugeordneten Quellpfade bleibt je Datenstand bis zu fünf Minuten im Cache. Jeder Abruf prüft den Inhalt dieser Dateien per SHA-256. So werden auch gleich lange Änderungen bei unverändertem Zeitstempel beim nächsten Abruf erkannt. Externe Änderungen an Sprachdateien sind von dieser Inhaltsprüfung ausgenommen.

Die Anzeigeeinträge laufen weiterhin nach 30 Sekunden ab. Der Zähler für Source issues wird aus demselben Eintrag wie die Liste abgeleitet und erhält keine zweite Laufzeit. Bei einem Cache mit Sperren prüft der wartende Prozess nach dem Sperrerwerb erneut, ob bereits ein Ergebnis vorliegt. Die Sperre läuft spätestens nach 60 Sekunden aus. Nach 15 Sekunden Wartezeit darf ein Prozess bei weiterhin fehlendem Ergebnis selbst rechnen. Schreibprüfungen bleiben unverändert.

### Parallelmessung

Zwei gleichzeitig gestartete PHP-Prozesse auf demselben lokalen Datenstand mit eigenem gemeinsamem temporärem Dateicache und schreibgeschütztem PostgreSQL-Zugriff. Zuerst Source issues und danach Tab-Zähler mit bereits gefülltem Source-issues-Cache. Gemessen wurden vorbereitete PDO-Aufrufe über execute, ohne direkte query-Aufrufe und Zugriffe des Cache-Treibers.

| Aufruf | Vorher je Prozess | Nachher je Prozess | Dauer beider Einzelaufrufe danach |
|---|---:|---:|---:|
| Source issues | 18 / 18 | 18 / 0 | 3.402 / 3.551 ms |
| Tab-Zähler | 118 / 118 | 118 / 0 | 7.703 / 7.852 ms |

Die zweite Anfrage wartet auf die erste. Der Gewinn liegt in der vermiedenen Datenbankarbeit. Bei erneuten Abrufen lagen die Tab-Zähler mit 695 geprüften Quellpfaden bei 87–91 ms gegenüber rund 80 ms zuvor. Die Zeiten sind Einzelmessungen. Die isolierte PostgreSQL-Integration prüft mit dem Laravel-Datenbankcache außerdem getrennte Benutzer und Sprachen, Dateiänderung und Wiederherstellung, Scan, Zuordnungsereignis und Freigabe der Sperren.

## P6 · PostgreSQL-Varianten im Vergleich

**Empfehlung** – Die Freigabe vor Schreibaktionen weiterhin unmittelbar prüfen. Für häufige Lesezugriffe ist die Zuordnung von Bearbeitungsereignissen zu Schlüsseln der erste Kandidat für eine Vorberechnung. In P7 vor einer möglichen Schemaänderung die Häufigkeit und den Anteil an der Wartezeit im Browser ermitteln. Die Messung ändert weder das Anwendungsschema noch die Versionen.

### Messaufbau

Ausgangsstand `e60862aa`, Workbench 0.26.5. Pro Versuch neun Tabellen aus einem schreibgeschützten PostgreSQL-Snapshot in eine eigene temporäre PostgreSQL-18-Instanz mit lokalem Unix-Socket kopiert. Spaltentypen und Indizes übernommen und Statistiken mit `ANALYZE` erzeugt. Die Kopien enthielten 46.652 Findings, 10.786 Verknüpfungen, 1.233 Schlüsselnamen, 12.059 Ereignisse, 10.899 Operationen, 526 Publikationsläufe, 1.211 Reviews, 1.081 Revisionen und 1.069 Sprachplätze. Die Kopien ohne Schreibtrigger dienten nur der Leseanalyse und wurden danach entfernt.

Verglichen wurden [ReviewWorklist::APPROVED](../../packages/gunreip/laravel-translation-workbench/src/Generation/ReviewWorklist.php) und der Abschnitt bis einschließlich `last_work` aus [WorkInProgress::tasks](../../packages/gunreip/laravel-translation-workbench/src/Generation/WorkInProgress.php) für alle Benutzer. Jeweils dieselbe Abfrage direkt, als View, als SQL-Funktion (`STABLE`, Rückgabetyp der View) und als materialisierte View mit eindeutigem Index auf Revision bzw. Schlüssel. Nach einem Referenzlauf alle Zeilen in zwei Durchgängen mit umgekehrter Reihenfolge abgerufen und nach ID sortiert strikt verglichen. Alle vier Varianten lieferten dieselben Zeilen. Zeiten in Millisekunden einschließlich PDO-Abruf, ohne Livewire, Browser oder andere Teile des jeweiligen Tabs.

| Teilabfrage | Direkt | View | SQL-Funktion | Materialisierte View |
|---|---:|---:|---:|---:|
| Freigaben, 1.031 Zeilen | 1.568 / 1.588 | 1.573 / 1.563 | 1.564 / 1.571 | 1,30 / 0,73 |
| Letzte Bearbeitung, 535 Zeilen | 831 / 822 | 825 / 819 | 811 / 833 | 0,79 / 0,56 |

View und SQL-Funktion könnten die SQL-Definition zentralisieren. In diesen Messungen blieb die Rechenzeit nahezu gleich. Der zusätzliche Aufwand für Installation und Versionswechsel je Workbench-Schema lohnt sich allein für die Laufzeit kaum.

### Aktualität und Kosten

| Materialisierte View | Aufbau mit Index | REFRESH | REFRESH CONCURRENTLY nach Änderung |
|---|---:|---:|---:|
| Freigaben | 1.584 ms | 1.579 ms | 1.573 ms |
| Letzte Bearbeitung | 828 ms | 828 ms | 817 ms |

In der Kopie wurde einmal die jüngste Freigabe einer Revision auf widerrufen gesetzt und einmal ein neueres Zuordnungsereignis hinzugefügt. Beide materialisierten Views lieferten bis zum Refresh den alten Stand. Danach stimmten die Ergebnisse wieder mit der direkten Abfrage überein. Gemessen wurde die Dauer der Aktualisierung ohne konkurrierende Leser. Ein vollständiger Refresh beider Views nach jeder Änderung würde in dieser Stichprobe seriell rund 2,4 Sekunden kosten.

### Persönliche und globale Aufgaben

Ein zweiter Versuch speicherte die 9.941 Ereignis-Schlüssel-Zuordnungen aus `event_keys` vor der Auswahl der letzten Bearbeitung. Für den einzigen vorhandenen Bearbeiter ergaben sich zunächst dieselben 535 Schlüssel. Nach einer simulierten Bearbeitung durch einen zweiten Benutzer fehlte beim nachträglichen Filtern der global letzten Bearbeitungen ein Schlüssel. Mit Benutzerfilter **vor** der Auswahl der letzten Bearbeitung blieben persönliche und globale Liste jeweils exakt gleich zur Direktabfrage. Persönlich dauerte die Abfrage direkt 1.017 / 1.010 ms und mit vorbereiteten Zuordnungen 2,92 / 2,94 ms, der vollständige Refresh 817 ms.

Für einen späteren Prototyp Ereignis, Schlüssel, Akteur und Zeitpunkt einschließlich vorbereiteter Vorgänge erhalten. Neue Einträge transaktionsgebunden ergänzen und einen vollständigen Neuaufbau mit Ergebnisvergleich vorsehen. Nach Scan, Verschiebung, Zuordnung oder Widerruf müssen aktuelle Verknüpfungen, Nachfolger und Freigaben weiterhin live geprüft werden. Externe Dateiänderungen erzeugen kein verlässliches Datenbankereignis. Die Inhaltsprüfung aus P5 bleibt erforderlich.

## P7 · Was beim Öffnen der Workbench passiert

**Befund** – Beim Start von Findings sendet Chromium einen GET und anschließend einen gemeinsamen Livewire-POST für `refreshCounts` und `refreshScanFreshness`. Trotz `#[Isolate]` auf `TabCounters` standen beide Komponenten im selben Request. Der Scan-Hinweis löst eine zweite Ausgabe der gesamten Hauptkomponente aus. Das erklärt, warum selbst bei warmem Zählercache noch mehrere Sekunden vergehen.

### Seitenstart mit geschlossener Übersicht

Zeiten in ms ab Navigation für die beiden Browserereignisse. Serverzeiten je Anfrage in ms. Die Größen beziehen sich auf die Antwortkörper in dezimalen MB ohne statische Ressourcen.

| Seite | GET Server | GET MB | Erster Tab bedienbar | POST Server | POST MB | Zählerereignis |
|---|---:|---:|---:|---:|---:|---:|
| Findings offen, Cache geleert | 4.736 | 2,41 | 5.177 | 12.934 | 1,54 | 18.111 |
| Findings offen, direkt erneut | 2.989 | 2,41 | 3.354 | 3.100 | 1,54 | 6.449 |
| In progress, persönlich, direkt danach | 4.195 | 1,55 | 4.455 | 4.256 | 0,65 | 8.663 |

Ein weiterer Kaltlauf nach Ablauf des Zählercaches ergab 2.992 ms für den GET und 12.337 ms für den POST. Danach wurden beide Methoden einzeln auf derselben Findings-Seite aufgerufen.

| Livewire-Aufruf | Server ms | PostgreSQL ms | Hauptansicht ms | Bytes |
|---|---:|---:|---:|---:|
| Beide, kalt | 12.337 | 11.805 | 112 | 1.543.650 |
| Beide, warm im ersten Vergleich | 3.100 | 2.793 | 113 | 1.543.650 |
| Nur Zähler, warm | 124 | 75 | 0 | 1.050 |
| Nur Scan-Hinweis | 2.896 | 2.631 | 107 | 1.542.628 |

### In progress im laufenden Browser

Pro Zeile ein POST für die Änderung. Beim Wechsel der Zuständigkeit folgt jeweils ein separater POST für die Zähler. Die Zeiten der Zusatzanfrage sind in der letzten Spalte separat ausgewiesen.

| Änderung | Server ms | PostgreSQL ms | Hauptansicht ms | MB | Tab wieder bedienbar nach ms | Zähler-POST ms |
|---|---:|---:|---:|---:|---:|---:|
| Persönlich, Übersicht öffnen | 8.659 | 6.199 | 706 | 8,30 | 9.519 | – |
| Auf alle wechseln, Übersicht offen | 12.665 | 10.323 | 673 | 8,31 | 13.147 | 9.579 |
| Alle, Übersicht schließen | 4.199 | 4.077 | 52 | 0,65 | 4.345 | – |
| Auf persönlich wechseln, Übersicht zu | 4.509 | 4.428 | 51 | 0,65 | 4.614 | 7.494 |

### Messgrenzen

Stand `c539fae7`, Workbench 0.26.5. Playwright mit Chromium 159, 1440 × 1000, de, lokale PHP-8.5-Testinstanz mit vier CLI-Server-Workern. Separater PostgreSQL-18-Cluster mit kopierten Workbench-Tabellen und Indizes, vereinfachtem Schema, synthetischem Admin und eigenem Datenbankcache. Persönliche und globale Aufgaben zeigten jeweils null offene Einträge. Nur der Anwendungscache wurde vor dem ersten Aufruf geleert. Browser-Routing beschränkte Zugriffe auf die Testinstanz und deaktivierte den HTTP-Cache. Beim Findings-Kontrolllauf kamen zu GET und POST zehn Ressourcen für Schriften, CSS und JavaScript hinzu.

Playwright prüfte den ersten Tab nach Livewire-Initialisierung bzw. nach Abschluss von `$set` per Probeklick ohne Auslösung. Das Zählerereignis misst den Empfang vor dem nächsten Bildaufbau. Größen aus `decodedBodySize` ohne Header. Serverzeit bis zur Antworterstellung, PostgreSQL über protokollierte Statement-Zeiten je Request, Hauptansicht über den Livewire-Render-Hook nach Aufbau der View-Daten. Die Zeiten können sich überschneiden. Einzelmessungen erlauben keine Aussage über Lastbetrieb.

## P7a · Scan-Hinweis und Listenaufbau

Beim Laden liefert die Workbench bereits den Scanstatus. Die neue Livewire-Komponente `ScanStatus` prüft die Zusammenfassung danach bei Fokus, Rückkehr zum Tab und im Minutentakt. Bei einer Änderung aktualisiert sie die Hauptansicht über `scan-status-changed`. Die Schaltflächen überwachen weiterhin die Altersgrenze. Der Scan-Dialog prüft den aktuellen Dateibestand beim Öffnen. Bei einem gespeicherten Scan wird die Prüfung erneuert.

### Vergleich mit P7

Erneute Einzelmessung mit Chromium 159 und separater PostgreSQL-Kopie nach dem Aufbau aus P7. Zeiten in ms. Die beiden ersten Zeitspalten beginnen mit der Navigation. Die letzten Spalten zeigen die Serverzeit und die Größe der nachgeladenen Livewire-Antwort. Die Tests liefen teilweise parallel zur Messung. Die Werte sind Richtwerte.

| Seite | Tab bedienbar | Zählerereignis | POST vorher | POST jetzt | Bytes jetzt |
|---|---:|---:|---:|---:|---:|
| Findings offen, Cache geleert | 5.060 | 14.842 | 12.934 | 9.844 | 1.052 |
| Findings offen, direkt erneut | 3.412 | 3.455 | 3.100 | 121 | 1.052 |
| In progress, persönlich | 4.481 | 4.566 | 4.256 | 133 | 1.052 |

Der Browser schickte nach jedem GET nur `refreshCounts`. Der Render-Hook der Hauptansicht wurde dabei nie aufgerufen. Ein Fokuswechsel ohne Änderung benötigte 46 ms und 872 Bytes. Nach Änderung des letzten Scanzeitpunkts in der Testkopie löste der Statusabruf genau einen zusätzlichen Listenaufbau aus. Danach ließ sich der Dialog für einen neuen Scan öffnen.

Die Hauptanfrage für Findings dauerte warm weiterhin 3.034 ms. Das Öffnen der Übersicht bei persönlichen Aufgaben kostete 8.536 ms und 8,30 MB. Der Wechsel zu allen Aufgaben bei geöffneter Übersicht benötigte 12.561 ms und 8,31 MB. Schließen und Rückkehr zur persönlichen Ansicht kosteten 4.117 und 4.471 ms. Die separaten Zählerabrufe nach dem Wechsel der Zuständigkeit dauerten 9.612 und 7.520 ms.

## P7b · Trefferzahl und erste Seite

Stand `6f05cadf`, Workbench 0.26.6, PostgreSQL, Generation `current_generation_v2` mit Schema-Version 4. Messung von [GenerationEditor::page](../../packages/gunreip/laravel-translation-workbench/src/Generation/GenerationEditor.php) mit PHP CLI, Array-Cache, Zielsprache de, ID absteigend und 25 Einträgen pro Seite. Die Messreihe lief in einer schreibgeschützten Transaktion mit `REPEATABLE READ`. Die Zeit für SQL umfasst den PDO-Aufruf `execute`. Gesamtzeit inklusive PHP und verschachtelter Findings, ohne Livewire und Browser. Zeiten in ms, gerundet.

| Aufruf | Treffer | Vor dem Zählen | COUNT | Seitenabfrage | Gesamt |
|---|---:|---:|---:|---:|---:|
| Offen, Seite 1, leerer Array-Cache | 20.262 | 4.272 | 29 | 31 | 4.334 |
| Offen, Seite 1, Wiederholung | 20.262 | 2.759 | 26 | 30 | 2.816 |
| Offen, Seite 2 | 20.262 | 2.729 | 29 | 32 | 2.792 |
| Offen, nur unzugewiesen | 19.205 | 0 | 35 | 1.141 | 1.177 |
| Offen, Suche nach Save | 336 | 1.310 | 59 | 58 | 1.428 |
| Offen, Seite 1, abschließend | 20.262 | 2.759 | 29 | 31 | 2.820 |

### Offen

Die Abschlussprüfung vor der Pagination beanspruchte warm rund 98 % der Gesamtdauer. Sie schließt erledigte Findings aus derselben Grundmenge für Trefferzahl und Liste aus. Die erste Seite blieb über alle drei Aufrufe identisch.

- Die Vorauswahl von 2.933 Kandidaten dauerte 309 ms. Bis zur nächsten SQL-Abfrage vergingen beim ersten Aufruf 1.545 ms, bei Wiederholung 21 ms. In diesem Abschnitt liegen das Einlesen der Ergebnisse und die Prüfung der Quellstellen mit inhaltsabhängigem Cache.
- Für 2.921 verifizierte Fundstellen ermittelte die Workbench 1.799 Scanläufe. 113 Abfragen mit jeweils bis zu 16 Läufen bestätigten 2.898 Positionen. Die SQL-Zeit einschließlich der Suche nach Läufen betrug warm 317 ms. Der [Arbeitsstand zu Schema 5](../development/work-status.md#translation-workbench--kompakte-scanbestätigungen) beschreibt den separaten Versuch mit kompakten Bestätigungen. Das aktive Schema blieb unverändert.
- `workflowStates(..., includePending: false)` benötigte 2.085 ms für 995 Ergebniszeilen. Im Ausführungsplan wurde die rekursive Nachfolgermenge `usage_walk` 1.065-mal gelesen. Die Prüfung der Freigaben muss auch Widerrufe und zwischenzeitlich geänderte Zuordnungen berücksichtigen.

In einem Vergleich mit denselben Parametern lieferten die Wiederverwendung der aktuellen Veröffentlichungen in einer gemeinsamen CTE, die explizite Materialisierung der Freigaben und die Kombination jeweils dieselben 995 Zeilen. Zwei Durchgänge in umgekehrter Reihenfolge ergaben 1.993 bis 2.140 ms gegenüber 2.063 bis 2.074 ms im Original. Daraus ergibt sich kein verlässlicher Vorteil.

### Nur unzugewiesen

Hier entfällt die Abschlussprüfung. PostgreSQL schätzte für `l.key_id IS NULL` nur eine Zeile. Tatsächlich blieben 19.205 Zeilen übrig. Der Plan durchlief die Tabellen der Quelldateien und Schlüsselnamen jeweils 19.205-mal vor dem Sortieren.

Im zweiten schreibgeschützten Snapshot wurde ausschließlich im Messprozess `l.finding_id IS NULL` als Alternative geprüft. Der LEFT JOIN verbindet aktive Zuordnungen über `l.finding_id = f.id`. Laut [Schema](../../packages/gunreip/laravel-translation-workbench/database/generations/v1/baseline.sql) und geprüftem Datenbankkatalog sind beide Spalten einer Zuordnung zwingend belegt. Beide Bedingungen erkennen daher das Fehlen einer aktiven Zuordnung. Mit der Join-Spalte plante PostgreSQL einen Anti Join über den Index der aktiven Zuordnungen.

| SQL, zwei Durchgänge in ms | Original | Vergleich |
|---|---:|---:|
| Trefferzahl | 35,6 / 34,7 | 24,2 / 23,8 |
| Erste 25 | 1.115,3 / 1.112,3 | 18,2 / 14,6 |
| Zweite 25 | 1.119,1 / 1.116,5 | 13,1 / 13,4 |
| Letzte 5 | 1.126,7 / 1.169,6 | 61,1 / 51,4 |
| Alle Zeilen ohne LIMIT | 78,5 / 71,1 | 80,4 / 81,1 |

Trefferzahl, Seiten und sämtliche 19.205 Zeilen einschließlich Reihenfolge stimmten überein. Ohne LIMIT ergab sich kein Zeitgewinn. Die Messung änderte weder Produktcode noch Schema.

## P7c · Nur unzugewiesene Findings und Freigabeprüfung

Workbench 0.26.7 verwendet in [GenerationEditor::page](../../packages/gunreip/laravel-translation-workbench/src/Generation/GenerationEditor.php) für den Filter `l.finding_id IS NULL`. Damit kann PostgreSQL den in P7b gemessenen Anti Join planen. Die Bedingung gilt für die Trefferzahl und die Seitenabfrage. Das Schema bleibt unverändert.

Der vollständige Repository-Aufruf einschließlich Zählung und verschachtelter Findings benötigte im schreibgeschützten Vergleich mit den P7b-Filtern bei 19.205 Treffern auf Seite 1 zunächst 77 ms und bei Wiederholung 36 ms. Seite 2 benötigte 31 ms, die letzte Seite mit fünf Treffern 127 ms. In P7b dauerte Seite 1 mit dem alten Filter 1.177 ms. Diese Einzelmessungen umfassen keine Browser- oder Livewire-Zeiten.

Der [isolierte PostgreSQL-Test](../../tests/Integration/TranslationWorkbench/work-in-progress.php) prüft nun über zwei Seiten in beiden Sortierrichtungen, dass die Suche frühere und fehlende Zuordnungen einschließt sowie aktive Zuordnungen und abweichende Texte auslässt. 227 Integrationsprüfungen und sieben gezielte Pest-Tests mit 55 Assertions bestanden.

### Freigaben für die normale offene Liste

Im selben schreibgeschützten Snapshot wurden drei Varianten von `workflowStates(..., includePending: false)` ausschließlich im Messprozess verglichen. Die erste gruppiert alle aktiven Zuordnungen einmal je Schlüssel und verknüpft sie mit den Freigaben. Die zweite sucht die aktive Zuordnung am Ende der Nachfolgerkette über eine laterale Unterabfrage nach ID. Die dritte kombiniert beide Verfahren. Zeiten in ms bei zwei Durchgängen mit umgekehrter Reihenfolge.

| Variante | Ohne Suche, 995 Zeilen | Suche nach Save, 39 Zeilen |
|---|---:|---:|
| Original | 2.055 / 2.037 | 775 / 771 |
| Gruppierung | 1.764 / 1.754 | 794 / 803 |
| Laterale Abfrage | 2.014 / 2.044 | 778 / 777 |
| Kombination | 1.767 / 1.755 | 817 / 792 |

Alle Ergebniszeilen stimmten einschließlich Reihenfolge überein. Die Gruppierung spart ohne Suche rund 14 %, belastet aber die kleinere Auswahl. Die produktive Freigabeprüfung bleibt unverändert.

## P7d · Freigaben der offenen Findings

Workbench 0.26.8 begrenzt in `workflowStates(..., includePending: false)` die Freigabeprüfung auf die angefragten Schlüssel. Zu jedem Schlüssel zählen weiterhin alle aktiven Verknüpfungen, auch außerhalb der Suche. Nur bei gleichem Schlüssel und identischer Liste der geprüften Verwendungen wird die Nachfolgerkette einmal gemeinsam aufgelöst. Die letzte Entscheidung und die Veröffentlichung gelten weiterhin je Revision.

Vergleich mit `f717da03` im selben schreibgeschützten PostgreSQL-Snapshot, Zielsprache Deutsch, Seite 1. Reihenfolge alt, neu, neu, alt. Die Zeiten betreffen die SQL-Abfrage der Workflow-Zustände in Millisekunden. Die Anzahl rekursiver Durchläufe stammt aus einem separaten `EXPLAIN ANALYZE`.

| Suche | Statuszeilen | Alt | Neu | Rekursive Durchläufe alt → neu |
|---|---:|---:|---:|---:|
| Ohne | 995 | 2.134 / 2.052 | 1.258 / 1.226 | 1.065 → 498 |
| Save | 39 | 776 / 787 | 749 / 744 | 39 → 19 |

Alle Statuszeilen einschließlich Reihenfolge sowie die vollständigen paginierten Ergebnisse stimmten überein. Bei der kleinen Auswahl schwankten die Zeiten in einer weiteren Messung zwischen 771 und 858 ms über beide Varianten. Ein stabiler Zeitgewinn für diese Suche ist damit offen. Eine reine Einschränkung der Schlüssel ohne Gruppierung wurde verworfen, weil sie bei „Save“ rund 2,7 s benötigte.

Die isolierten PostgreSQL-Tests prüfen verschobene Nachfolger, fehlende und bestätigte Entfernungen, zusätzliche Verwendungen und den Widerruf in nur einer Sprache. Die Entwicklungsdaten für Findings blieben unverändert.

## P7e · Kosten der Veröffentlichungen in der Freigabeprüfung

Ausgangsstand `072d9c49`, Workbench 0.26.8, Filter wie in P7d. Alle SQL-Varianten liefen ausschließlich im Messprozess. Jeder Vergleich nutzte eine schreibgeschützte PostgreSQL-Transaktion mit `REPEATABLE READ`. Die Zeiten beziehen sich auf die Zustandsabfrage und enthalten keine UI-Zeiten.

### Ausführungspläne

Bei „Save“ entfielen in `EXPLAIN (ANALYZE, BUFFERS)` 294 und 286 von insgesamt 744 ms auf zwei Berechnungen der letzten Veröffentlichungen. Ohne Suche waren es 287 und 290 von 1.277 ms. [GenerationEditor](../../packages/gunreip/laravel-translation-workbench/src/Generation/GenerationEditor.php) benötigt die Daten für den Sprachstatus, [ReviewWorklist](../../packages/gunreip/laravel-translation-workbench/src/Generation/ReviewWorklist.php) für zusätzliche Verwendungen. Die Abfrage verarbeitet in beiden Fällen 525 Publikationsläufe. Der Plan liegt als Text vor. PostgreSQL wandelt ihn für die Kontexte und das Zielverzeichnis wiederholt in JSONB um.

### Varianten

Zeiten in ms, jeweils zwei Durchgänge in umgekehrter Reihenfolge. Die erste Messreihe trennt den Nutzen der Wiederverwendung und der vorgezogenen Extraktion. Die zweite vergleicht zwei Varianten mit nur einer JSONB-Konvertierung pro Lauf.

| Reihe | Variante | Ohne Suche, 995 Zeilen | Save, 39 Zeilen |
|---|---|---:|---:|
| 1 | Original | 1.205 / 1.200 | 747 / 745 |
| 1 | Veröffentlichungen einmal als gemeinsame CTE | 930 / 918 | 457 / 464 |
| 1 | Verzeichnis und Kontexte vorab je Lauf extrahieren | 1.012 / 1.005 | 560 / 560 |
| 1 | Beide Maßnahmen | 816 / 811 | 365 / 359 |
| 2 | Original | 1.213 / 1.192 | 732 / 758 |
| 2 | Gemeinsame CTE und JSONB je Lauf in weiterer CTE | 771 / 763 | 308 / 305 |
| 2 | Gemeinsame CTE und JSONB je Lauf per LATERAL | 749 / 754 | 296 / 294 |

Alle Statuszeilen einschließlich Reihenfolge stimmten je Vergleich überein. Ein separater Vergleich aller Spalten der 1.062 Veröffentlichungen in stabiler Sortierung ergab für die laterale Variante ebenfalls identische Ergebnisse. Die Wiederverwendung allein brachte bei P7b keinen verlässlichen Vorteil. Im aktuellen Plan nach P7d ist der Gewinn in beiden Auswahlgrößen messbar.

### Empfehlung

In der offenen Liste die Spalten `key_id`, `locale`, `revision` und `working_state` einmal als materialisierte CTE bereitstellen. In [PublishedWorklist](../../packages/gunreip/laravel-translation-workbench/src/Generation/PublishedWorklist.php) wurde dafür im Versuch `CROSS JOIN LATERAL (SELECT p.plan::jsonb AS doc OFFSET 0) parsed` vor der Aufteilung der Kontexte eingesetzt. Das Verzeichnis und die Kontexte stammen aus demselben Dokument. Weiterhin zuerst die letzte Veröffentlichung je Ziel über alle Schlüssel ermitteln, damit frühere Revisionen bei einer Suche nicht wieder erscheinen.

## P7f · Gemeinsame Veröffentlichungsdaten

Workbench 0.26.9 übernimmt die laterale Variante aus P7e in `PublishedWorklist::CURRENT_PUBLICATIONS`. Damit profitieren auch die Abfragen für Scanner, Zähler, Veröffentlichungen und Quellcode-Ersetzung von der einmaligen JSONB-Konvertierung. Beide Varianten von `GenerationEditor::workflowStates()` teilen die vier benötigten Spalten innerhalb derselben SQL-Anweisung zwischen Freigabe und Sprachstatus. Andere Freigabeabfragen bleiben eigenständig. Schema und Cache bleiben unverändert.

Vergleich mit `996eac88` in einem schreibgeschützten PostgreSQL-Snapshot nach einem Aufwärmlauf, Reihenfolge alt, neu, neu, alt. Zeiten in ms, Seite 1, Zielsprache Deutsch. `page()` beinhaltet Zählung und verschachtelte Findings. Die Zustandsabfrage wurde separat erneut ausgeführt. Livewire und Browser sind nicht enthalten.

| Messung | Alt | Neu |
|---|---:|---:|
| Ohne Suche, page() | 2.265 / 2.332 | 1.515 / 1.558 |
| Ohne Suche, 995 Statuszeilen | 1.435 / 1.397 | 861 / 881 |
| Save, page() | 1.489 / 1.449 | 720 / 679 |
| Save, 39 Statuszeilen | 850 / 901 | 338 / 343 |

Der Vergleich bestätigte identische paginierte Ergebnisse, Statuszeilen und alle Spalten der 1.062 Veröffentlichungen. Für „Save“ stimmte auch der Status einschließlich ausstehender Reviews überein. Die isolierten PostgreSQL-Tests für Arbeitsliste, Editor und Quellcode-Ersetzung enthalten jetzt auch einen Fall mit zwei Zielverzeichnissen, zwei Sprachen und einer erneuten Veröffentlichung in nur einem Verzeichnis. Jede Sprache liefert genau einen Workflow-Status.

## P7g · Einstieg in die Nachfolgerprüfung

Stand `afb6f836`, Workbench 0.26.9. Im nichtrekursiven Teil von [ReviewUsageContinuity::WALK](../../packages/gunreip/laravel-translation-workbench/src/Generation/ReviewUsageContinuity.php) wählte PostgreSQL einen Hash Join. Für jede geprüfte Verwendungsliste durchsuchte es zunächst die Tabelle `translation_workbench_key_findings` nach `key_id`. Erst danach folgte der Abgleich mit den Einträgen aus `jsonb_array_elements(review_usages)`. Ohne Suche kosteten diese 498 Durchläufe allein 125 ms und 46.314 Puffertreffer. Bei „Save“ waren es 19 Durchläufe mit knapp 5 ms. Die rekursiven Schritte für alte und neue Verknüpfungen nutzten bereits Indizes.

### Vergleich im Messprozess

Schreibgeschützte PostgreSQL-Transaktionen mit `REPEATABLE READ`, Filter wie P7f. Zeiten der Zustandsabfrage in ms bei zwei Durchgängen mit umgekehrter Reihenfolge. Alle Varianten lieferten dieselben Statuszeilen in derselben Reihenfolge.

| Variante | Ohne Suche, 995 Zeilen | Save, 39 Zeilen |
|---|---:|---:|
| Original | 764 / 753 | 295 / 295 |
| Einstieg über Link-ID | 623 / 624 | 291 / 294 |
| Vollständig identische Verwendungslisten direkt übernehmen | 754 / 756 | 297 / 289 |
| Kombination | 618 / 624 | 294 / 290 |

Der Versuch mit Link-ID sucht pro JSON-Eintrag mittels `JOIN LATERAL` die Zeile über `id=(u->>'link')::bigint`. `OFFSET 0` hält die Suche im Testplan separat. Die Bedingungen für Finding und Schlüssel bleiben am Join erhalten. Alle 498 beziehungsweise 19 Nachfolgerprüfungen liefen weiter. Nur der einmalige sequenzielle Durchlauf für die aktiven Verknüpfungen blieb bestehen. Ein zweiter Vergleich bestätigte ohne Suche 2.893 Zugriffe auf den vorhandenen Primärschlüssel mit 8.768 Puffertreffern.

Die eigenständige Freigabeabfrage lieferte dieselben 1.031 Zeilen nach Sortierung und benötigte 1.269 / 1.260 statt 1.573 / 1.538 ms. Die Abfrage ausstehender Reviews lieferte auf beiden Wegen null Zeilen bei rund 490 ms. Positive Fälle sind daher separat zu testen.

**Empfehlung** – Nur den Einstieg über die Link-ID übernehmen. Der Direktvergleich sparte lediglich 10 von 498 beziehungsweise 1 von 19 Prüfungen. Bei der kleinen Suche ist kein verlässlicher Zeitgewinn erkennbar. Schema und Produktcode blieben im Versuch unverändert.

## P7h · Direkter Zugriff über die Link-ID

Workbench 0.26.10 verwendet in `ReviewUsageContinuity::WALK` die laterale Abfrage aus P7g. Der Join prüft weiterhin die Finding-ID und den Schlüssel. Die rekursiven Schritte und die Anforderungen an die Nachweise bleiben unverändert.

Vergleich mit `a5887960` in einem schreibgeschützten PostgreSQL-Snapshot nach einem Aufwärmlauf. Seite 1, Zielsprache Deutsch, Reihenfolge alt, neu, neu, alt. Zeiten in ms. Die separat wiederholte Zustandsabfrage ist bereits in `page()` enthalten. Livewire und Browser sind ausgenommen.

| Messung | Alt | Neu |
|---|---:|---:|
| Ohne Suche, page() | 1.482 / 1.441 | 1.287 / 1.247 |
| Ohne Suche, 995 Statuszeilen | 839 / 837 | 664 / 675 |
| Save, page() | 681 / 645 | 613 / 634 |
| Save, 39 Statuszeilen | 304 / 318 | 295 / 311 |

Paginierte Ergebnisse und Statuszeilen einschließlich Reihenfolge stimmten überein. Ohne Suche benötigte `page()` im Mittel rund 13 % weniger Zeit. Bei „Save“ reichen zwei Messungen für eine belastbare Aussage zum kleineren Unterschied nicht aus.

Der Ausführungsplan bestätigt weiterhin 498 beziehungsweise 19 rekursive Prüfungen. Die wiederholten sequenziellen Tabellendurchläufe beim Einstieg entfallen. PostgreSQL nutzte den vorhandenen Primärschlüssel 2.893 beziehungsweise 27 Mal. Ein gemeinsamer Durchlauf für die aktiven Verknüpfungen bleibt erhalten.

Der isolierte PostgreSQL-Test prüft unveränderte Links sowie unpassende Finding- und Schlüssel-IDs mit und ohne Einschränkung auf einen Workflow-Lauf. Zudem bestätigt er ausstehende Reviews in beiden Sprachen.

## P7i · Entfernungsnachweise gezielt lesen

Stand `75fee65a`, Workbench 0.26.10. Nur Messungen in schreibgeschützten PostgreSQL-Transaktionen mit `REPEATABLE READ`. Die Filter entsprechen P7h. Die Zeiten betreffen einzelne SQL-Abfragen, keine Seitenaufrufe.

### Befund

Die Lösung aus P3 liest 494 Einträge aus 517 vollständigen Scans einmal je betroffener Abfrage. Das dauerte in beiden Auswahlgrößen rund 135 ms. Eine vorgezogene Prüfung auf Stilllegung, Grund und Ende der Verknüpfung allein half kaum. Auch bei „Save“ benötigen zwei Verwendungen einen Nachweis, ohne Suche sind es 47. Sobald eine davon geprüft wird, baut PostgreSQL die gesamte Nachweismenge auf.

Die einmalige Extraktion von `scan.result->'removed'` per `LATERAL` mit `OFFSET 0` für Typprüfung und Array-Auswertung senkte die Zeit für diese Menge auf rund 69 ms. Die Zustandsabfrage benötigte damit ohne Suche 553 / 549 ms und bei „Save“ 228 / 226 ms. Eine Sammelabfrage über alle Stilllegungszeitpunkte wurde nach rund 11 s ohne Suche verworfen.

### Gezielte Suche mit vollständiger Rückfallprüfung

[CompleteRescanWriter](../../packages/gunreip/laravel-translation-workbench/src/Generation/CompleteRescanWriter.php) setzt `retired_at` mit `now()`. [BaselineOperation](../../packages/gunreip/laravel-translation-workbench/src/Generation/BaselineOperation.php) speichert den Beleg in derselben Transaktion mit dem Standardwert `now()` für `completed_at`. Der Versuch verwendet die Zeitgleichheit nur zur Vorauswahl.

1. Per `CASE` zuerst Status, Stilllegungsgrund und `retired_at = valid_to` prüfen.
2. Unter den vollständigen Scans mit `completed_at = retired_at` nach der numerischen Finding-ID als unmittelbarem Element des Arrays `removed` suchen.
3. Fehlt der Treffer, die bisherige zeitunabhängige Prüfung mit einmaliger Array-Extraktion ausführen. Doppelte Belege zählen weiterhin nur einmal.

Zeit in ms, jeweils zwei Durchgänge in umgekehrter Reihenfolge. Die letzte Spalte simuliert abweichende Zeitstempel durch eine um 100 Jahre verschobene Vorauswahl im Messprozess. Laut Ausführungsplan gab es dabei keine Zeitstempeltreffer.

| SQL-Abfrage | Original | Gezielt | Rückfall erzwungen |
|---|---:|---:|---:|
| Ohne Suche, 995 Zeilen | 631 / 621 | 513 / 506 | 584 / 583 |
| Save, 39 Zeilen | 289 / 297 | 158 / 161 | 226 / 222 |
| Freigaben, 1.031 Zeilen | 1.261 / 1.272 | 1.173 / 1.164 | 1.263 / 1.279 |
| Ausstehende Reviews, 0 Zeilen | 488 / 488 | 485 / 490 | 498 / 488 |

Die Statuszeilen einschließlich Reihenfolge sowie die separat sortierten Review-Ergebnisse stimmten überein. Bei den regulären Messungen blieb die vollständige Rückfallprüfung ungenutzt. Bei den leeren Reviews wurde kein Entfernungsnachweis gelesen. Die gezielte Variante sucht pro betroffener Verwendung in den Operationsdaten. Bei den Freigaben waren das 95 Suchen. Bei vielen Entfernungen kann dieser Aufwand die Ersparnis aufzehren.

## P7j · Entfernungsnachweise für kleine und große Gruppen

Workbench 0.26.11 nutzt die Vorauswahl aus P7i für bis zu 32 mögliche Entfernungen je geprüfter Verwendungsliste. Bei einem fehlenden Treffer prüft die Abfrage die numerische ID in allen vollständigen Scans. Größere Gruppen verwenden direkt die vollständige Nachweismenge. Die Grenze betrifft nur den Abfrageweg. Alle Entfernungen müssen belegt sein.

### Größenvergleich im isolierten PostgreSQL

Die zusätzliche Messung nutzte die Testdaten aus `work-in-progress.php` mit einem verbleibenden aktiven Link, 1.000 stillgelegten Verknüpfungen, überlappenden Nachweisen sowie 10.899 weiteren Operationen, darunter 517 vollständige Scans mit synthetischen Ergebnissen. Median aus drei Durchläufen in ms je Aufruf von `resolveUsages()`.

| Entfernungen | Bisher | Unbegrenzte Einzelsuche | Mit Grenze 32 |
|---:|---:|---:|---:|
| 1 | 12,7 | 2,5 | 2,4 |
| 16 | 12,8 | 3,6 | 3,8 |
| 32 | 13,2 | 5,2 | 4,8 |
| 128 | 13,7 | 14,1 | 8,6 |
| 1.000 | 15,3 | 183,2 | 10,6 |

32 war die größte getestete Gruppe mit deutlichem Vorteil für die Einzelsuche. Der genaue Übergang hängt von den Daten ab. Bei vielen kleinen Gruppen werden weiterhin mehrere zeitbezogene Abfragen ausgeführt. Die Regressionstests decken abweichende und gleiche Zeitstempel, verschachtelte IDs, einen fehlenden Beleg und überlappende Nachweise ab.

### Vergleich der offenen Liste

Schreibgeschützter PostgreSQL-Snapshot, Vergleich mit `013166bc`, Seite 1, Deutsch, ein Aufwärmlauf, anschließend alt, neu, neu, alt. Zeiten in ms. Die Zustandsabfrage wurde separat wiederholt. Die Messung von `page()` beinhaltet Zählung und verschachtelte Findings, jedoch keine Livewire- oder Browserzeiten.

| Messung | Alt | Neu |
|---|---:|---:|
| Ohne Suche, page() | 1.183 / 1.179 | 1.092 / 1.076 |
| Ohne Suche, 995 Statuszeilen | 641 / 621 | 534 / 530 |
| Save, page() | 650 / 590 | 456 / 459 |
| Save, 39 Statuszeilen | 284 / 289 | 149 / 151 |

Die Seiten und Statuszeilen stimmten einschließlich Reihenfolge überein. Die Pläne zeigten 47 beziehungsweise zwei gezielte Suchen. Die zeitunabhängige Prüfung wurde in diesen beiden Fällen nicht benötigt.

## P7k · Scanbestätigungen für die offene Liste

Stand `d5c9748a`, Workbench 0.26.11. Messungen mit einer temporär instrumentierten Kopie von `GenerationEditor` in schreibgeschützten PostgreSQL-Transaktionen mit `REPEATABLE READ`. Seite 1, 25 Einträge, Zielsprache Deutsch, ohne archivierte Findings. Die Zeiten in ms enthalten PHP und Datenbankzugriffe, keine Livewire- oder Browserzeiten. Produktcode und Schema blieben unverändert.

### Zeitanteile von page()

| Abschnitt | Ohne Suche, erster Aufruf | Ohne Suche, warm | Save, warm |
|---|---:|---:|---:|
| Vorauswahl | 185 | 146 / 144 | 157 / 151 |
| Quellstellen prüfen | 1.637 | 18 / 18 | 1 / 1 |
| Scanläufe ermitteln | 382 | 69 / 69 | 2 / 2 |
| Scanbestätigungen prüfen | 299 | 267 / 265 | 52 / 48 |
| Abschlussstatus und Sprachbelege | 614 | 536 / 545 | 172 / 170 |
| Treffer zählen | 29 | 30 / 30 | 62 / 60 |
| Seite und verschachtelte Findings | 36 | 33 / 33 | 63 / 62 |
| Gesamt | 3.182 | 1.098 / 1.104 | 507 / 492 |

Die Quellstellenprüfung dominierte den ersten Aufruf mit leerem prozesslokalem Cache. Warm war der Abschlussstatus der größte Posten. Für 2.921 verifizierte Findings ermittelte die Abfrage 1.799 Scanläufe. Das erste Paket von 16 Läufen bestätigte 2.898 IDs. Die übrigen 112 Pakete bestätigten keine weitere. Bei „Save“ bestätigte das erste Paket 25 von 28 IDs, die weiteren 26 Pakete blieben ohne Treffer.

### Paketgröße und Reihenfolge

Bei unveränderter Vorauswahl reduzierten Pakete von 64 Läufen die reine Bestätigungsphase inklusive Laufsuche von 338 / 357 auf 290 / 310 ms. Bei „Save“ stieg die Zeit von 51 / 51 auf 119 / 122 ms. Alle Läufe in einem Paket benötigten ohne Suche 1.940 / 1.571 ms. Größere Pakete verarbeiten mehr Inventare, bevor bereits bestätigte IDs entfallen.

Der zweite Versuch prüfte zunächst die jüngsten abgeschlossenen Läufe in der bestehenden Reihenfolge nach Zeit und ID. Erst für die verbliebenen IDs wurden alle zugehörigen abgeschlossenen Läufe ermittelt. Bereits geprüfte Läufe entfielen. Der historische Vergleich in Paketen zu 16 blieb erhalten. Abfragezahlen enthalten die Suche nach Läufen. Reihenfolge nach Aufwärmen jeweils Original, ein Lauf, acht Läufe, acht Läufe, ein Lauf, Original.

| Auswahl | Vorab geprüfte Läufe | Abfragen | Bestätigungen inkl. Laufsuche in ms | page() in ms |
|---|---:|---:|---:|---:|
| Offen | 0 | 114 | 326 / 318 | 1.099 / 1.085 |
| Offen | 1 | 11 | 146 / 138 | 920 / 871 |
| Offen | 8 | 5 | 152 / 147 | 901 / 900 |
| Save | 0 | 28 | 45 / 49 | 451 / 457 |
| Save | 1 | 4 | 17 / 16 | 429 / 424 |
| Save | 8 | 4 | 16 / 18 | 418 / 437 |

Die bestätigten ID-Mengen und die paginierten Ergebnisse einschließlich Reihenfolge stimmten je Filter überein. Offen ergab 20.262 Treffer, „Save“ 336. Nach acht jüngsten Läufen blieben 32 beziehungsweise drei ältere Läufe zu prüfen. Die Zeiten für einen und acht Läufe lagen nahe beieinander. Acht Läufe erforderten bei der offenen Liste weniger Abfragen.

## P7l · Vorprüfung der acht jüngsten Scans

Workbench 0.26.12 prüft in `GenerationEditor::scanConfirmedFindingIds()` die acht jüngsten abgeschlossenen Läufe zuerst. Nur für verbleibende Findings ermittelt die Workbench die zugehörigen Läufe und überspringt bereits geprüfte Scans. Beide Wege verwenden dieselbe Prüfung für Scanmodus, Pfad, Dateihash und Finding-ID. Die kompakte Bestätigung hat weiterhin Vorrang, sofern verfügbar. Für unbeteiligte jüngste Läufe können zwei zusätzliche Abfragen anfallen.

Vergleich mit `a68254b4` im selben schreibgeschützten PostgreSQL-Snapshot nach einem Aufwärmlauf je Filter. Seite 1 mit 25 Einträgen, Deutsch, ohne archivierte Findings. Reihenfolge alt, neu, neu, alt. Zeiten in ms ohne Livewire und Browser. Die Scanzeit reicht vom Beginn der ersten Laufsuche bis zur Ausführung der letzten Bestätigungsabfrage und ist in `page()` enthalten.

| Auswahl | Scanabfragen alt → neu | Scanzeit alt | Scanzeit neu | page() alt | page() neu |
|---|---:|---:|---:|---:|---:|
| Offen | 114 → 5 | 323 / 313 | 140 / 146 | 1.079 / 1.053 | 904 / 930 |
| Save | 28 → 4 | 47 / 46 | 16 / 16 | 454 / 459 | 425 / 422 |

Die bestätigten ID-Mengen (2.898 und 25), Trefferzahlen (20.262 und 336) und vollständigen ersten Seiten einschließlich Reihenfolge stimmten überein. Der isolierte PostgreSQL-Test prüft ältere Nachweise hinter acht unbeteiligten Scans, gemischte Treffer ohne Duplikate, zurückgesetzte Dateien mit abweichender kompakter Bestätigung und einen passenden Dateihash ohne bestätigte Finding-ID.

## P7m · Quellstellenprüfung über mehrere PHP-Prozesse

Messung auf `12ce18cf` mit temporär instrumentierten Klassen, schreibgeschütztem PostgreSQL-Snapshot je PHP-CLI-Prozess und separatem PostgreSQL-Cache über einen lokalen Unix-Socket. Wie bei P7l jeweils Seite 1 mit 25 Einträgen für Deutsch ohne archivierte Findings. Die Zeiten in ms enthalten weder HTTP noch Livewire oder Browser. P7k hatte einen prozesslokalen Array-Cache. Die lokale App verwendet den Laravel-Datenbankcache.

| Auswahl und Prozess | Treffer / Dateigruppen | Einzeln geprüfte Findings | Cache lesen | Quellstellen insgesamt | page() |
|---|---:|---:|---:|---:|---:|
| Offen A, Cache leer | 0 / 627 | 2.933 | 4,8 | 1.601 | 2.999 |
| Offen A, wiederholt | 624 / 627 | 12 | 70,2 | 88 | 965 |
| Offen B, neuer Prozess | 624 / 627 | 12 | 72,4 | 90 | 988 |
| Save B, Filterwechsel | 1 / 16 | 27 | 0,6 | 62 | 495 |
| Save C, neuer Prozess | 16 / 16 | 0 | 0,7 | 1,2 | 428 |
| Offen D, Ablauf simuliert | 0 / 627 | 2.933 | 11,5 | 1.577 | 2.476 |

Je Auswahl waren die Prüfsummen der vollständigen ersten Seite und der sortierten Prüfergebnisse stabil. Offen ergab 20.262 Treffer und 2.921 verifizierte Quellstellen, Save 336 und 28. Der Schlüssel in `SourceReplacementGroups` enthält Pfad, Dateihash und die nach ID sortierten Kandidaten. Ein Filter kann die Kandidaten einer Datei ändern. Nur vollständig bestätigte Gruppen mit passendem Hash werden für 300 Sekunden gespeichert. Drei Gruppen wurden bei Offen nicht gespeichert und wurden bei jedem Aufruf erneut untersucht.

Bei leerem Cache brauchte `CopiedSourceContext::check()` 1.272 ms von 1.601 ms. Darin steckten 51 ms für die Dateiidentität. Außerhalb dieser Prüfung entfielen 12 ms auf das Einlesen, 32 ms auf Zeilen und Positionen, 56 ms auf das Parsen einzelner Ausdrücke und 128 ms auf Gruppen-, Inhalts- und abschließende Dateihashes. Nach künstlichem Ablauf im Testcache dauerte die Kontextprüfung 1.243 ms. Davon entfielen 953 ms auf Blade und 555 ms auf den PHP-Parser für alle Kontexte. Diese Zeiten überschneiden sich, weil Blade ebenfalls PHP parst.

Bei gefülltem Cache sucht Laravels `DatabaseStore::many()` jeden Schlüssel per `firstWhere` in den geladenen Zeilen. Ein temporärer Vergleich bei Offen reduzierte die Lesezeit mit 64 Schlüsseln je Abfrage von 70 / 75 auf 17 / 14 ms bei gleichen Ergebnissen. Dafür waren zehn statt einer Abfrage nötig. Der Vorteil hängt von der Datenbanklatenz ab. Die Zielzeiten von P8 bleiben offen.

## P7n · Aufwand der Blade-Kontextprüfung

Grundlage war `34be0d6a` mit der Auswahl Offen aus P7m. Ein schreibgeschützter PostgreSQL-Snapshot lieferte die Kandidaten. Der CLI-Vergleich verwendete die eingelesenen Blade-Dateien und alle Positionen, an denen der gespeicherte Ausdruck noch exakt stand. Pro Datei und Durchgang entstand eine neue Instanz von `CopiedSourceContext`. Die Zeiten für `check()` enthalten die Identitätsprüfung und die Suche nach der Position. Datenbank, Dateizugriff und Ergebnisvergleich lagen außerhalb der Messung.

Die 590 Dateien enthielten 2.711 Prüfpositionen. Die teuersten Dateien im ersten instrumentierten Durchgang waren folgende.

| Datei | Regionen | Prüfpositionen | Zeit in ms |
|---|---:|---:|---:|
| `workflow/target-ui.blade.php` | 406 | 6 | 40,3 |
| `graph-preview/tw-graph-data-driven.blade.php` | 456 | 16 | 28,0 |
| `strang/merge-left.blade.php` | 438 | 36 | 24,9 |
| `strang/merge-right.blade.php` | 438 | 36 | 24,4 |

Von 1.013 ms in `blade()` entfielen 582 ms auf 27.056 PHP-Fragmente (im Mittel 21,5 µs je Fragment, davon 15,2 µs im Parser), 175 ms auf 18.890 Suchen nach Ausdrucksenden und 88 ms auf 66.134 Prüfungen bereits erfasster Bereiche. Ein zweiter Durchgang trennte die Fragmente nach enthaltenen Prüfpositionen. 2.608 Fragmente enthielten mindestens eine Position (63 ms), 24.448 keine (523 ms). Diese 523 ms sind keine garantierte Einsparung. Die Regionsgrenzen und die Zuordnung von Komponentenattributen müssen auch für spätere Aufrufe korrekt bleiben.

Temporäre Kopien änderten ausschließlich die anfängliche Fenstergröße in `close()`. Bei fehlendem Abschluss verdoppelt sich das Fenster weiterhin bis zum Dateiende. Nach Aufwärmen und Instrumentierung liefen die Varianten in der Reihenfolge 1.024, 128, 256, 256, 128, 1.024 Byte.

| Startfenster in Byte | Gesamtdauer aller check()-Aufrufe in ms |
|---|---:|
| 1.024 (Bestand) | 1.032 / 1.016 |
| 128 | 919 / 895 |
| 256 | 930 / 929 |

Alle Rückgaben und die Prüfsummen der vollständigen Regionsdaten stimmten mit dem Original überein (30.257 Regionen, 19.648 Einträge in den Aufruflisten). Das Ergebnis gilt für den gemessenen Bestand. Die temporären Varianten wurden nicht in die Workbench übernommen.

## P7o · Kleineres Startfenster für Blade-Ausdrücke

Workbench 0.26.13 beginnt die Suche nach dem Ende eines Blade-Ausdrucks in `CopiedSourceContext::close()` mit 128 statt 1.024 Byte. Fehlt der Abschluss, verdoppelt sich das Fenster wie bisher bis zum Dateiende. 36 zusätzliche Prüfungen decken die Bytepositionen 127 bis 129 und 255 bis 257 für normale und unmaskierte Ausgaben, Strings, Kommentare und verschachtelte Aufrufe ab.

Vergleich von `SourceReplacementGroups::verifiedAssignedOccurrences()` mit `8623dbd0` für die Auswahl Offen aus P7m. Beide Varianten erhielten dieselben 2.933 Kandidaten aus einem schreibgeschützten PostgreSQL-Snapshot. Nach einem Aufwärmpaar folgten alt, neu, neu, alt, neu, alt, alt, neu. Vor jedem Durchgang wurde der isolierte Array-Cache geleert und anschließend direkt ein zweites Mal gemessen. Alle Aufrufe lieferten dieselben 2.921 verifizierten Einträge einschließlich Pfad, Hash und Reihenfolge.

| Startfenster | Leerer Cache in ms | Mittel in ms | Gefüllter Array-Cache in ms |
|---|---|---:|---|
| 1.024 Byte | 1.615 / 1.707 / 1.649 / 1.638 | 1.652 | 20,8 / 21,4 / 18,1 / 19,7 |
| 128 Byte | 1.457 / 1.496 / 1.563 / 1.511 | 1.507 | 18,7 / 18,9 / 19,5 / 19,0 |

Bei leerem Cache sank die mittlere Prüfzeit um 145 ms (8,8 %). Die Messung umfasst die Quellstellenprüfung inklusive Dateizugriff. Die Laufzeit der gesamten Seite und der Datenbankcache aus P7m wurden hier nicht gemessen.

## P7p · PHP-Analyse beim ersten Zugriff

Workbench 0.26.14 erfasst in `CopiedSourceContext` weiterhin alle Blade-Regionen in Quellreihenfolge. Die Grenzen verhindern, dass beispielsweise ein String im PHP-Block eine weitere Blade-Region öffnet. Erst beim ersten Zugriff auf eine PHP-Region ermittelt die Prüfung Aufrufe, Ausschlüsse und statische Array-Schlüssel. Das Ergebnis ersetzt das gespeicherte Fragment. Ändert sich Pfad oder Dateiinhalt, verwirft die Instanz alle Regionen. Auch bei einer fehlerhaften Direktive bleibt das Analyseergebnis für wiederholte Zugriffe erhalten.

Vergleich mit `aada7607` im Messaufbau von P7o. Beide Varianten erhielten dieselben 2.933 Kandidaten der Auswahl Offen aus einem schreibgeschützten Snapshot. Nach einem Aufwärmpaar folgten alt, neu, neu, alt, neu, alt, alt, neu. Alle Aufrufe von `verifiedAssignedOccurrences()` lieferten dieselben 2.921 verifizierten Einträge einschließlich Pfad, Hash und Reihenfolge.

| PHP-Analyse | Leerer Array-Cache in ms | Mittel in ms | Gefüllter Array-Cache in ms |
|---|---|---:|---|
| Alle Regionen | 1.517 / 1.538 / 1.520 / 1.496 | 1.518 | 20,0 / 19,6 / 19,6 / 19,9 |
| Bei Bedarf | 999 / 996 / 1.017 / 981 | 998 | 18,6 / 19,6 / 19,5 / 19,4 |

Bei leerem Cache sank die Prüfzeit im Mittel um 520 ms (34,2 %). Die Messung betrifft die Quellstellenprüfung allein. Die Zeit für die vollständige Liste bleibt separat zu prüfen.

Für den zusätzlichen Kontextvergleich wurden alle 591 Blade-Dateien der Kandidaten berücksichtigt, auch wenn der gespeicherte Ausdruck an der alten Position fehlte. Aus den Regionen des bisherigen Codes ergaben sich 96.181 unterschiedliche Positionen aus Regionsanfängen, 19.675 Aufruf-Einträgen und Anfängen ausgeschlossener Bereiche. Alle Rückgaben stimmten bei aufsteigender und absteigender Abfrage und jeweils einer Wiederholung überein. Die Unit-Tests zählen außerdem Parser-Aufrufe und prüfen Änderungen am Dateiinhalt, Komponentenattribute und fehlerhafte Direktiven.

## P7q · Findings-Liste nach den Blade-Optimierungen

Vergleich von `8623dbd0` vor P7o und `b73c85c5` nach P7p. Temporär instrumentierte Klassen lasen denselben schreibgeschützten PostgreSQL-Snapshot. Gemessen wurde `GenerationEditor::page()->toArray()` für Offen, Seite 1 mit 25 Einträgen, Deutsch, ohne archivierte Findings. Die Zeiten enthalten weder Livewire-Rendering noch HTTP oder Browser. Nach einem Aufwärmpaar pro Auswahl folgten alt, neu, neu, alt. Vor jedem Paar wurde nur der separate PostgreSQL-Testcache geleert. „Leer“ bezeichnet den Laravel-Cache. Datenbankpuffer und Dateisystem blieben warm.

| Auswahl | Cache | Vorher in ms | Nachher in ms |
|---|---|---:|---:|
| Offen | leer | 2.446,5 / 2.453,6 | 1.861,2 / 1.844,8 |
| Offen | gefüllt | 958,8 / 959,9 | 954,6 / 951,8 |
| Save | leer | 491,1 / 486,3 | 464,7 / 473,6 |
| Save | gefüllt | 430,3 / 413,5 | 422,2 / 424,1 |

Alle ersten Seiten einschließlich Reihenfolge und Trefferzahlen (20.262 / 336) sowie die Mengen der verifizierten (2.921 / 28), scanbestätigten und abgeschlossenen Findings (je 2.898 / 25) stimmten pro Auswahl überein. Offen benötigte bei leerem Cache im Mittel 597 ms weniger (24,4 %). Bei gefülltem Cache blieb die Gesamtdauer für beide Auswahlen praktisch gleich. Die Zielzeiten von P8 sind noch offen.

### Zeitanteile bei gefülltem Cache nach P7p

| Abschnitt | Offen in ms | Save in ms |
|---|---:|---:|
| Vorauswahl | 146,7 / 140,6 | 140,9 / 143,4 |
| Quellstellen prüfen | 88,7 / 89,5 | 1,2 / 1,4 |
| Scanbestätigungen | 142,7 / 139,2 | 16,5 / 15,9 |
| Zuordnungen nach Schlüssel gruppieren und Workflow-Status ermitteln | 504,3 / 506,3 | 150,8 / 153,9 |
| Sprachbelege laden und Abschluss ermitteln | 10,8 / 12,6 | 0,6 / 0,5 |
| Treffer zählen | 29,2 / 29,7 | 55,3 / 54,7 |
| Seite und verschachtelte Findings | 32,2 / 33,9 | 56,7 / 54,1 |

Separate Ausführungspläne mit `EXPLAIN (ANALYZE, BUFFERS)` für `workflowStates(..., includePending: false)` zeigten bei Offen 496 Schlüssel und 995 Statuszeilen. PostgreSQL durchlief die 1.062 Zeilen von `published` 995-mal und verwarf 1.055.695 Kombinationen im Join. Auch `usage_walk` wurde 498-mal durchsucht. Bei Save gab es 19 Schlüssel und 39 Statuszeilen, aber weiterhin 1.062 Veröffentlichungszeilen. Die Planzeiten sind wegen der zusätzlichen Instrumentierung separat zu bewerten.

## P7r · Veröffentlichungen je Sprachwert

Workbench 0.26.15 verknüpft in `GenerationEditor::workflowStates()` die aktuellen Veröffentlichungen einmal mit den skalaren Sprachwerten und gruppiert nach deren Primärschlüssel. Der Left Join erhält Sprachwerte ohne Veröffentlichung. Mehrere Veröffentlichungsziele liefern weiterhin genau eine Statuszeile je Finding und Sprache. Die bisherige Bestimmung der jüngsten Veröffentlichung je Verzeichnis, Namespace, Name und Sprache sowie die Prüfungen für Freigaben bleiben unverändert.

Der Plan für Offen las die 1.069 zusammengefassten Sprachwerte einmal. Im Bestand durchlief er die 1.062 Veröffentlichungszeilen 995-mal. Eine zusätzliche Einschränkung auf die angefragten Schlüssel führte im Versuch zu einem langsameren Plan. Die neue Abfrage berücksichtigt daher beim Gruppieren alle skalaren Sprachwerte. Bei stark wachsender Zahl unveröffentlichter Werte den Aufwand erneut prüfen.

### Vergleich mit 3d8d465f

Vier Messungen je Variante im selben schreibgeschützten Snapshot, Reihenfolge neu, alt, alt, neu, alt, neu, neu, alt. Mittelwerte für die Statusabfrage ohne ausstehende Freigaben in ms.

| Auswahl | Schlüssel | Statuszeilen | Vorher | Nachher |
|---|---:|---:|---:|---:|
| Offen | 496 | 995 | 531,7 | 485,0 |
| Save | 19 | 39 | 158,7 | 157,2 |

Die Statuszeilen einschließlich Reihenfolge stimmten auch für Einzelabfragen und mit ausstehenden Freigaben überein. In einem separaten Vergleich nach P7q mit isoliertem PostgreSQL-Cache ergaben beide Varianten identische erste und zweite Seiten mit 20.262 bzw. 336 Treffern. Mittelwerte aus zwei Durchgängen je Variante für `page()->toArray()` in ms, jeweils vorher → nachher.

| Auswahl | Seite 1, leer | Seite 1, gefüllt | Seite 2, gefüllt |
|---|---:|---:|---:|
| Offen | 1.926 → 1.906 | 997 → 980 | 999 → 969 |
| Save | 485 → 506 | 451 → 449 | 448 → 466 |

Die Statusabfrage für Offen benötigte im Mittel 8,8 % weniger Zeit. Bei Save ist kein durchgängiger Vorteil erkennbar. Für die gesamte Liste bleiben die Zielzeiten von P8 offen. Der isolierte PostgreSQL-Test prüft zusätzlich fehlende Veröffentlichungsbelege und die Revisionszuordnung bei mehreren Zielen.

## P7s · Historische Verknüpfungen und Scan-Nachweise

Stand `be9d1c7b`, Workbench 0.26.15. Die 498 Rekursionen für Offen gehören zu 498 unterschiedlichen Kombinationen aus Schlüssel und geprüften Verknüpfungen bei 496 Schlüsseln. Nur zehn Kombinationen stimmen direkt mit den heutigen aktiven Verknüpfungen überein. Die Sprachen teilen sich bereits die Prüfung, wenn ihre Nachweise identisch sind.

Im Ausführungsplan erzeugte `usage_walk` aus 2.893 Startzeilen und 4.467 bestätigten Übergängen insgesamt 7.360 Zeilen. Die Rekursion dauerte 292 ms, davon 283 ms für die Folgeschritte. Die zusammengefasste Variante führte die Rekursion einmal mit einer eigenen Gruppen-ID je Prüfstand aus. Sie lieferte dieselben 7.360 Zeilen und benötigte 285 ms. Die Zahl der gelesenen Pufferblöcke der Rekursion blieb bei 123.967 Treffern.

| Bestätigte Übergänge | Offen | Save |
|---|---:|---:|
| Vollständiger Scan | 2.298 aus 174 Scans | 129 aus 63 Scans |
| Quellcode-Ersetzung | 2.142 aus 1.403 Vorgängen | 26 aus 20 Vorgängen |
| Positionsentscheidung | 27 aus 27 Vorgängen | 4 aus 4 Vorgängen |

Bei Offen entfielen 1.303 Übergänge auf Scans mit mindestens 100 Einträgen in `moved`. Der größte beteiligte Scan enthielt 1.274 Einträge. Als weitere Variante wurde die allgemeine Prüfung eines Verschiebungspaars durch eine einmalige Extraktion von `moved` pro vollständigem Scan und einen Abgleich von Scan-ID, Vorgänger und Nachfolger ersetzt. Die zusätzlichen Nachweise für Dateiwechsel und Formatierung blieben erhalten.

### Statusabfrage ohne ausstehende Freigaben

Temporäre SELECT-Varianten im selben schreibgeschützten PostgreSQL-Snapshot je Vergleich. Kandidaten wie in P7r. Zeiten in ms einschließlich Abruf der Statuszeilen, ohne Seitenaufbau. Je Auswahl wurden die Varianten in der Reihenfolge A B C C B A A C B gemessen.

| Variante | Offen, 995 Zeilen | Save, 39 Zeilen |
|---|---:|---:|
| A · Bestand | 463,8 / 461,1 / 472,7 | 154,8 / 155,5 / 158,6 |
| B · Gemeinsame Rekursion | 467,8 / 461,4 / 464,4 | 168,3 / 166,5 / 173,8 |
| C · Verschiebungspaare aller Scans | 393,8 / 385,6 / 387,8 | 228,6 / 225,7 / 225,1 |

Statuszeilen und Reihenfolge stimmten überein. Ein separater Vergleich der aufgelösten Verknüpfungen ergab für alle 498 bzw. 19 Prüfstände identische Ergebnisse. Keine dieser Gruppen lieferte NULL. Fehlende oder widersprüchliche Nachweise brauchen vor einer Umsetzung eigene Regressionstests.

Die gemeinsame Rekursion brachte keinen messbaren Vorteil. Die vollständige Extraktion sparte bei Offen im Mittel 77 ms und kostete bei Save zusätzlich 70 ms. Beide Varianten bleiben außerhalb des Produktcodes.

## P7t · Indizierte Verschiebungspaare im isolierten Versuch

Stand `f29e837b`, Workbench 0.26.15. Neun benötigte Tabellen samt Indizes aus demselben schreibgeschützten Snapshot wie die Referenzabfragen wurden in eine temporäre PostgreSQL-18-Instanz ohne Netzwerkzugriff übernommen. Die Kopie enthielt keine Fremdschlüssel oder Trigger. Die ursprüngliche Statusabfrage lieferte dort für Offen und Save dieselben Zeilen in gleicher Reihenfolge wie im Ausgangssystem. Die Testinstanz und die Kopie wurden nach der Messung entfernt.

Die Versuchstabelle hatte einen zusammengesetzten Primärschlüssel aus Scan-UUID, Vorgänger-ID und Nachfolger-ID. Sie enthielt nur Paare aus `complete_rescan` mit zwei positiven JSON-Zahlen in ganzzahliger Schreibweise bis 18 Stellen. Doppelte Paare wurden ignoriert. Die Testabfrage ersetzte allein die allgemeine Paarprüfung in `usage_walk` durch einen Indexzugriff mit Rückgriff auf das bisherige JSON bei fehlendem Treffer. Die weiteren Prüfungen für Dateiwechsel, Formatierung, Schlüssel und zeitliche Kontinuität blieben erhalten. Eine fehlende Tabelle war kein Testfall.

### Statusabfrage ohne ausstehende Freigaben

Mittelwerte in ms aus vier Läufen je Variante, Reihenfolge A B B A B A A B. A prüft JSON direkt, B verwendet die Versuchstabelle. Die Zeiten umfassen SQL und Abruf der Ergebniszeilen. Die gesamte Findings-Seite wurde hier nicht gemessen.

| Indexbestand | Offen A | Offen B | Save A | Save B |
|---|---:|---:|---:|---:|
| 19.971 Paare aus 299 Scans | 465,0 | 228,2 | 152,2 | 138,7 |
| 10.849 Paare aus 161 der jüngsten 259 Scans | 466,4 | 249,0 | 150,5 | 141,3 |
| Leer | 465,7 | 466,2 | 150,5 | 154,1 |

Alle 995 bzw. 39 Statuszeilen einschließlich Reihenfolge sowie die aufgelösten Verknüpfungen aller 498 bzw. 19 Prüfstände blieben in allen drei Fällen identisch. Bei vollständigem Bestand zeigte der Plan 2.298 bzw. 129 Index-Only-Scans. Damit sank die Zeit für die Statusabfrage um rund 51 % bzw. 9 %.

### Aufwand und Grenzen

- Der vollständige Aufbau inklusive Pflege des vorhandenen Primärschlüssels dauerte 140 bis 160 ms. Tabelle und Index belegten zusammen 2.752.512 Byte (2,63 MiB), davon 1.523.712 Byte für den Index.
- Die zusätzliche Einfügeanweisung benötigte nach einem Aufwärmlauf für 1, 34 und 1.274 Paare jeweils 0,18–0,20 ms, 0,31–0,48 ms und 5,50–6,29 ms. Gemessen wurde in zurückgerollten Transaktionen ohne Commit und ohne Kosten für produktive Schutzmechanismen.
- Ein synthetischer Vergleich über zwei Scan-IDs und alle Kombinationen von zwölf Vorgänger- und Nachfolger-IDs bestätigte 288 Ergebnisse vor und 288 nach Entfernung eines Indexeintrags. Auch numerische Strings, Duplikate und die Schreibweise 8.0 waren enthalten. Der erneute Aufbau fügte keine Duplikate hinzu.
- Ein absichtlich nachträglich geleerter JSON-Beleg bei erhaltenem Indexeintrag führte zu einer falschen Bestätigung. In der Arbeitsdatenbank ist der Trigger `immutable_operation` aktiv und verhindert Änderungen und Löschungen der Originalbelege. Der Versuch zeigt, warum auch positive Indexeinträge ausschließlich aus dem passenden Beleg stammen dürfen.

## P7u · Automatische Ableitung der Verschiebungspaare

Schema-Version 6 ergänzt [scan-movements.sql](../../packages/gunreip/laravel-translation-workbench/database/generations/v6/scan-movements.sql). PostgreSQL übernimmt beim Upgrade historische Paare und bei jedem neuen `complete_rescan` die Paare in derselben Transaktion wie den Beleg. Der Primärschlüssel umfasst Scan, Vorgänger und Nachfolger. Ein Trigger prüft jede Einfügung gegen den unveränderlichen Beleg. Änderungen, Löschungen und TRUNCATE werden abgewiesen. Die wiederholbare Funktion `tw_backfill_scan_movements()` liefert die Anzahl ergänzter Paare.

Die Findings-Liste verwendet den Index für die allgemeine Paarprüfung. Bei älteren Generationen, fehlender Tabelle oder fehlendem Treffer greift die bisherige JSON-Prüfung. Das gilt auch für Zahlen außerhalb des indizierten Formats (positive Ganzzahlen mit bis zu 18 Stellen). Die zusätzlichen Belege für Dateiwechsel und reine Formatierungsänderungen sowie die Prüfungen von Verknüpfungen und Freigaben bleiben erhalten.

### Messung vom 29. Dezember 2026

Private PostgreSQL-18-Kopie der Generation `current_generation_v2`. Das Upgrade von 4 auf 6 einschließlich Version 5 dauerte 4,24 s und erfasste 19.971 Paare. Die Wiederholung nach der Tabellenpflege dauerte 12 ms bei unveränderter Paarzahl. Beim Upgrade werden Schreibzugriffe auf die betroffenen Tabellen vorübergehend blockiert.

Vergleich von `GenerationEditor::page` aus `50e0d20b` und der neuen Implementierung auf derselben Kopie mit Schema 6. Status Offen, ohne archivierte Einträge, de, Seite 1 mit 25 Einträgen, ID absteigend, PHP CLI mit Array-Cache. Je Variante ein Aufwärmlauf und fünf gewertete Aufrufe in wechselnder Reihenfolge. Die vollständigen Paginator-Ausgaben stimmten jeweils überein. Mediane in Millisekunden ohne Livewire und Browser.

| Suche | Treffer | JSON | Index | JSON nach VACUUM ANALYZE | Index nach VACUUM ANALYZE |
| --- | ---: | ---: | ---: | ---: | ---: |
| Leer | 20.262 | 949,4 | 681,6 | 893,3 | 652,0 |
| Save | 336 | 411,3 | 390,9 | 410,0 | 395,7 |

Die offene Liste war in beiden Reihen rund 27 bis 28 % schneller. Beim Suchbegriff Save lag der Unterschied bei rund 3 bis 5 %. Während der Messung liefen auch lokale Tests. Die kleinen Stichproben erlauben keine Aussage über Lastbetrieb.

## P8a · Abnahme des Upgrades und verbleibende Wartezeiten

Am 29. Dezember 2026 wurde die Entwicklungsgeneration `current_generation_v2` mit dem Artisan-Upgrade von Version 4 auf 6 angehoben und der Katalog erneut geprüft. Bei beiden Prüfungen vor dem Upgrade lagen keine konkurrierenden Schreibsperren auf den geprüften Scan-, Operations- und Findings-Tabellen vor. Vor und nach dem Upgrade blieben 2.571 Scan-Läufe, 10.900.452 Scan-Zuordnungen, 46.685 Findings und 10.900 Operationen erhalten. Die unabhängige Berechnung über Vorgängerketten ergab für alle 45.852 Bestätigungen identische Zähler und letzte Zeitpunkte. Kein indizierbares Paar fehlte unter den 20.004 Verschiebungsnachweisen.

Stand `40bf0afa`, PHP CLI, PostgreSQL, pro Messreihe eine schreibgeschützte Transaktion mit REPEATABLE READ. Seite 1, 25 Einträge, Offen, ohne archivierte Einträge, ID absteigend, de. Je ein Aufwärmlauf und fünf Messungen. Mediane in ms, ohne Livewire und Browser. Die SQL-Spalten messen PDO execute, die Gesamtzeit enthält auch PHP und Paginator-Ausgabe. Einzelmediane sind nicht additiv.

| Suche | Schema | Gesamt | Kandidaten | Scan-Nachweise | Workflow-Status | Anzahl und Seite |
| --- | ---: | ---: | ---: | ---: | ---: | ---: |
| Leer | 4 | 833,8 | 139,3 | 0,8 + 80,1 | 517,3 | 59,3 |
| Leer | 6 | 465,5 | 140,2 | 4,8 | 228,3 | 56,9 |
| Save | 4 | 420,8 | 140,9 | 0,7 + 9,2 | 153,8 | 109,8 |
| Save | 6 | 390,5 | 143,3 | 0,3 | 137,9 | 106,1 |

Die Prüfsummen der vollständigen ersten Seiten samt Gesamtzahlen (20.227 bzw. 333) und sämtliche Tab-Zähler stimmten vor und nach dem Upgrade überein. Das Ziel für Offen ist in dieser Messung erreicht. Die Suche liegt weiterhin über 300 ms.

### Tab-Zähler und Source issues

Drei weitere Messpaare auf Schema 6 mit prozesslokalem Array-Cache, de und ohne Benutzerfilter ergaben im Median 5.843 ms bei leerem und 81 ms bei gefülltem Cache. Alle drei Paare lieferten jeweils identische Zähler. Die gemeinsame Abfrage in `WorkInProgress::tabCounts` beanspruchte 3.524 ms, die Auswahl der letzten Scan-Reviews in `GenerationEditor::cachedSourceIssues` weitere 1.295 ms.

Der PostgreSQL-Plan der zweiten Abfrage führt vor LIMIT einen Hash Join mit 518 Zeilen aus. Im schreibgeschützten Versuch wurde zuerst nur die ID des neuesten passenden Scans materialisiert (gleicher Join, gleiche Sortierung nach completed_at und ID), anschließend dessen Reviews. Vier Aufrufe je Variante ergaben 1.133–1.174 ms gegenüber 4–7 ms. Aktuell gab es keine Treffer. Bei sechs zusätzlichen Stichproben mit OFFSET 0, 5, 50, 100, 200 und 350 ohne Aktivfilter stimmten die vollständigen Ergebniszeilen einschließlich Reihenfolge überein. Die letzte Stichprobe enthielt 199 Zeilen. Die Variante ist noch nicht im Anwendungscode.

## P8b · Reviews des letzten Scans

Workbench 0.26.17. In `GenerationEditor::cachedSourceIssues` wählt PostgreSQL zuerst die neueste Operation vom Typ `complete_rescan` mit zugehörigem Scan aus. Erst danach wird das Feld `reviews` aus diesem einen Snapshot gelesen. Bei Zeitgleichheit gewinnt weiterhin die höhere UUID. Die isolierte PostgreSQL-Prüfung umfasst fehlende Scans, eine neuere Operation ohne Scan, gleichzeitige Scans mit abweichenden Gründen sowie den Abgleich von Liste und Zähler.

Drei Messpaare wie in P8a, Schema 6, de, ohne Benutzerfilter. Die SQL-Abfrage der letzten Reviews dauerte im Median 6,4 ms (P8a 1.295 ms). Alle Tab-Zähler zusammen benötigten 4.482 ms mit leerem und 88 ms mit gefülltem Array-Cache. Die alte und neue SQL-Abfrage lieferten im selben Snapshot identische Ergebnisse. Source issues und Source replacement standen auf null. Die Dateiänderung erfordert für #46673 und #46674 eine erneute Scan-Bestätigung. Deshalb zeigten die Zähler 20.229 offene und 2.931 abgeschlossene Findings. Die gespeicherten Hashes entsprachen dem Stand vor der Änderung.

### Versuch für die Workflow-Zähler

`WorkInProgress::tabCounts` beanspruchte allein 3.613 ms im Median. In einer separaten schreibgeschützten Transaktion wurden für ausstehende und genehmigte Revisionen beide Vorkommen von `ReviewUsageContinuity::RESOLVED` versuchsweise durch `INDEXED_RESOLVED` ersetzt. Nach je einem Aufwärmlauf und drei gewerteten Aufrufen je Variante sank der Median von 3.470 auf 2.857 ms (rund 18 %). Alle fünf Zähler waren gleich. In Bearbeitung, Prüfung und Veröffentlichung waren leer. Der Versuch deckt daher die Fälle mit tatsächlich wartenden Revisionen noch nicht ab.

## P8c · Verschiebungsindex für Workflow-Zähler

Workbench 0.26.18. Nur die gemeinsame Abfrage der fünf Zähler in `WorkInProgress::tabCounts` verwendet für Einreichungen und Freigaben den Verschiebungsindex der Generation 6. Fehlt ein Paar, bleibt der ursprüngliche JSON-Beleg maßgeblich. Bei älteren Generationen oder fehlender Tabelle gelten die bisherigen Abfragen. Die SQL-Texte für die eigenständigen Listen blieben identisch.

Im isolierten PostgreSQL-Test wurden Verschiebungen mit zwei eingereichten und anschließend zwei genehmigten Sprachrevisionen geprüft. Für zwei Benutzer und die Gesamtansicht stimmten alle fünf Zähler mit den jeweiligen Listen überein. Auch bei entfernter Indexzeile und fehlender Tabelle blieben die Werte erhalten. Die Upgrade-Tests prüfen die Zähler vor dem Upgrade der Generationen 2 bis 5.

Der reguläre Scan bestätigte #46673 und #46674 an den bisherigen Positionen mit passendem Datei-Hash und jeweils 115 Bestätigungen. Source issues und Source replacement standen auf null.

### Vergleich vom 29. Dezember 2026

Schreibgeschützte PostgreSQL-Transaktion mit REPEATABLE READ, Schema 6, de, alle Benutzer. Vergleich gegen `2d00afe9` nach je einem Aufwärmlauf und drei gewerteten Aufrufen je Variante. Der Median der fünf Workflow-Zähler sank von 3.571 auf 2.876 ms (rund 19 %). Alle Aufrufe ergaben 617 Übersetzungen, 1.062 Veröffentlichungen im Tab Published und jeweils null für In progress, Review und Publication.

Drei weitere Messpaare für sämtliche Tab-Zähler mit prozesslokalem Array-Cache ergaben im Median 3.731 ms bei leerem und 87 ms bei gefülltem Cache. Der erste kalte Aufruf dauerte 4.761 ms. Die Zielzeit von einer Sekunde bei leerem Cache bleibt offen.

### Versuch zur gemeinsamen Auswertung der Veröffentlichungen

Die Abfrage berechnet die aktuellen Veröffentlichungen für die Freigabeprüfung und für den Veröffentlichungsstand zweimal. Eine schreibgeschützte Variante mit einem gemeinsamen materialisierten Zwischenergebnis benötigte im Median 2.712 statt 2.845 ms bei gleichen Zählern. Die Prüfung aller abgeschlossenen Veröffentlichungen in `UNPUBLISHED` blieb separat. Diese Variante ist noch nicht im Anwendungscode.

## P8d · Aktuelle Veröffentlichungen gemeinsam auswerten

Workbench 0.26.19. Die fünf Tab-Zähler in `WorkInProgress::tabCounts` verwenden dieselbe Ergebnismenge für die Freigabeprüfung, den Sprachstatus und die Anzahl der veröffentlichten Einträge. `current_publications` enthält Schlüssel-ID, Sprache, Revision und Arbeitsstatus. Jede aktuelle Veröffentlichung je Ziel bleibt erhalten. Nur Zeilen mit `working_state=0` bestätigen die aktuelle Revision. `UNPUBLISHED` prüft weiterhin die gesamte abgeschlossene Veröffentlichungshistorie.

Die isolierten PostgreSQL-Tests vergleichen die Zähler mit den Einzellisten unter anderem vor der Veröffentlichung, nach einer erneuten Veröffentlichung in zwei Sprachen und zwei Zielverzeichnissen, nach einer Entwurfsänderung und bei widerrufener Freigabe.

### Vergleich vom 29. Dezember 2026

Schreibgeschützte PostgreSQL-Transaktion mit REPEATABLE READ, Schema 6, de, alle Benutzer. Vergleich gegen `75ff524e`, je Variante ein Aufwärmlauf und drei gewertete Aufrufe in wechselnder Reihenfolge. Der Median der fünf Workflow-Zähler sank von 2.903 auf 2.503 ms (rund 14 %). Alle Aufrufe ergaben 617 Übersetzungen und 1.062 Einträge im Tab Published. In progress, Review und Publication waren leer.

Drei weitere Messpaare für sämtliche Tab-Zähler mit prozesslokalem Array-Cache ergaben im Median 3.410 ms bei leerem und 88 ms bei gefülltem Cache. Im ersten Messpaar waren es 4.461 und 112 ms. Die Zielzeit von einer Sekunde bei leerem Cache bleibt offen.

### Versuch zur Reihenfolge der Einreichungsprüfung

Eine schreibgeschützte Variante prüfte per CASE zuerst, ob eine spätere Freigabe oder ein Widerruf vorlag, und erst danach die Nachfolger der Fundstellen. Bei identischen Zählern stieg der Median von 2.470 auf 2.824 ms. Diese Variante wurde verworfen.

## P8e · Letzte Bearbeitung nach Ereignisquelle und Benutzerfilter

Am 29. Dezember 2026 auf Stand `e4c9d92d`, Workbench 0.26.19, PostgreSQL-Schema 6. Reine Leseversuche mit PHP CLI und Zielsprache de. Jede Messreihe lief in einer eigenen schreibgeschützten REPEATABLE-READ-Transaktion. Alle 535 letzten Bearbeitungen gehörten demselben Benutzer. Verglichen wurden die Gesamtansicht, dieser Benutzer und eine synthetische Benutzer-ID ohne Treffer. Eine Verteilung über mehrere aktive Benutzer lässt sich daraus nicht ableiten.

### Ausführungsplan der fünf Workflow-Zähler

Je ein EXPLAIN ANALYZE mit BUFFERS. Zeiten in ms einschließlich der jeweiligen Unterknoten. Die fünf Zweige von `event_keys` sind Teil von `last_work`. Materialisierung und Abruf der manuellen Ereignisse können sich überschneiden.

| Teil | Alle | Aktiver Benutzer | Ohne Treffer |
| --- | ---: | ---: | ---: |
| Manuelle Ereignisse lesen | 1,4 | 1,1 | 0,7 |
| Direkte Schlüssel | 4,3 | 3,3 | 0,7 |
| Revisionen | 4,0 | 3,5 | ≤ 0,1 |
| Ereignisse mit Veröffentlichungsplan | 186,7 | 180,8 | ≤ 0,1 |
| Vorbereitete Veröffentlichungen | 300,2 | 409,3 | 100,9 |
| Vorbereitete Quellcode-Ersetzungen | 366,8 | 471,7 | 252,9 |
| Gesamtes last_work | 869,7 | 1.076,5 | 355,3 |

Ohne Filter liefern die beiden Veröffentlichungszweige jeweils 1.066 Zeilen aus 526 Plänen. Die vorbereiteten Ersetzungen liefern 1.861 Zeilen. Der Benutzerfilter verlangt zusätzliche Zugriffe auf die Benutzerkennung im JSON. Die beiden direkten Ereigniszweige sind im Vergleich günstig.

### Vergleich der Lesevarianten

Für die Veröffentlichungen wurde der Plan je Lauf einmal nach JSONB konvertiert und eine gemeinsame Ergebnismenge aus Lauf-ID, Benutzer und Schlüssel für beide Zweige gebildet. Für die Ersetzungen las `jsonb_to_record` die Felder `actor` und `preview` zusammen. Alle 1.861 geprüften Ergebnisse waren JSON-Objekte.

Mediane in ms nach einem Aufwärmlauf und drei gewerteten Aufrufen je Variante in wechselnder Folge. Gemessen wurde bis einschließlich `last_work` mit sortiertem PDO-Abruf. Schlüssel, Ereignis-ID, Zeitpunkt und Benutzer waren in sämtlichen Zeilen identisch.

| Filter | Bisher | Nur Pläne | Nur Ersetzungen | Beides |
| --- | ---: | ---: | ---: | ---: |
| Alle | 835 | 507 | 607 | 269 |
| Aktiver Benutzer | 1.046 | 610 | 710 | 273 |
| Ohne Treffer | 370 | 393 | 245 | 265 |

Bei der vollständigen Abfrage der fünf Workflow-Zähler ergab die kombinierte Variante in einer eigenen Messreihe mit gleichem Ablauf folgende Mediane. Alle Ergebnisse stimmten überein. In progress, Review und Publication waren leer, Translations enthielt 617 und Published 1.062 Einträge. Andere Tab-Zähler, Livewire und Browser sind hier nicht enthalten.

| Filter | Bisher | Kombiniert |
| --- | ---: | ---: |
| Alle | 2.465 | 2.013 |
| Aktiver Benutzer | 2.933 | 2.157 |
| Ohne Treffer | 1.726 | 1.624 |

### Grenzen und nächster Schritt

Das Schema schreibt für `result` keinen JSON-Objekttyp vor. Die bisherigen JSON-Operatoren tolerieren andere Formen, während `jsonb_to_record` bei skalaren Werten scheitern kann. Eine weitere Variante beschränkte die Pläne auf referenzierte Läufe und prüfte den Objekttyp vor der Extraktion. Bei identischen Zeilen sank die Zeit für `last_work` von 858 auf 401 ms bzw. von 1.061 auf 399 ms. Ohne Treffer stieg sie von 362 auf 389 ms. Die beiden zusätzlichen Maßnahmen wurden zusammen gemessen.

**Umsetzung** – Siehe P8f.

## P8f · Gemeinsame Auswertung für die letzte Bearbeitung

Workbench 0.26.20 liest in `WorkInProgress::tasks` für `last_work` die Kontexte jedes referenzierten Veröffentlichungsplans einmal. Das manuelle Ereignis behält seinen eigenen Benutzer und Zeitpunkt. Für die Vorbereitung zählen weiterhin der Benutzer aus dem Plan und die Abschlusszeit der Operation. Für vorbereitete Ersetzungen liest PostgreSQL Benutzer und Vorschau zusammen mit `jsonb_to_record`. Nur JSON-Objekte werden übergeben. So bleiben Ergebnisse ohne verwertbare Vorschau wie bisher unberücksichtigt.

Vergleich mit `86b1f761` am 29. Dezember 2026 auf Schema 6, Zielsprache de. Je Messreihe eine schreibgeschützte Transaktion mit REPEATABLE READ, je Variante ein Aufwärmlauf und drei gewertete Aufrufe in wechselnder Folge. Die fünf Workflow-Zähler und die sortierten Zeilen von `last_work` stimmten für alle drei Filter überein. Alle 535 letzten Bearbeitungen im lokalen Bestand gehörten einem Benutzer.

| Fünf Workflow-Zähler, Median in ms | Vorher | Nachher |
| --- | ---: | ---: |
| Alle | 2.478 | 2.066 |
| Aktiver Benutzer | 2.797 | 2.098 |
| Ohne Treffer | 1.738 | 1.825 |

Der Filter ohne Treffer benötigte rund 5 % mehr Zeit. In der isolierten PostgreSQL-Prüfung deckt `work-in-progress.php` getrennte Benutzer für Vorbereitung, Veröffentlichung und Ersetzung sowie fehlende Vorschauen und abweichende JSON-Typen ab. Die Prüfung gleicht die Zähler auch mit den Listen ab.

Für alle Tab-Zähler zusammen ohne Benutzerfilter sank der Median bei leerem Anwendungscache von 3.793 auf 3.319 ms, bei gefülltem Cache von 98 auf 96 ms. Die Ergebnisse waren identisch. Parallel lief die Pest-Prüfung. Die Zeiten sind innerhalb dieser Messreihe vergleichbar.

## P8g · Kosten der Planauswahl und der JSON-Typprüfung

Schreibgeschützte Messung vom 29. Dezember 2026 auf `88977a9f`, Schema 6, Zielsprache de. Pro Messreihe eine REPEATABLE-READ-Transaktion. Nach einem Aufwärmlauf je Variante wechselte die Reihenfolge bei jeder Wiederholung. Alle 535 letzten Bearbeitungen gehörten demselben Benutzer. Der Filter ohne Treffer verwendete die synthetische ID −1.

### Vergleich bis einschließlich last_work

Mediane in ms aus fünf Durchläufen mit sortiertem PDO-Abruf. Die Spalte „Ohne Planauswahl“ lässt den Join auf die referenzierten Lauf-IDs weg. „Ohne Typprüfung“ übergibt das Ergebnis direkt an `jsonb_to_record`. Das war als Kontrollmessung möglich, weil alle 1.861 vorbereiteten Ersetzungen im Snapshot JSON-Objekte enthielten. Das Schema garantiert diese Form nicht.

| Filter | P8d | P8f | Ohne Planauswahl | Ohne Typprüfung | Ohne beides | Einmaliger Zugriff |
| --- | ---: | ---: | ---: | ---: | ---: | ---: |
| Alle | 878 | 399 | 398 | 291 | 289 | 296 |
| Aktiver Benutzer | 1.107 | 409 | 408 | 293 | 286 | 279 |
| Ohne Treffer | 380 | 417 | 414 | 285 | 283 | 291 |

Die Planauswahl veränderte die Mediane bei aktiver Typprüfung um höchstens 3 ms. Der zusätzliche Zugriff auf `result` für die Typprüfung kostete in dieser Messung rund 108 bis 131 ms. Bei einem Benutzer ohne Treffer kompensieren die Einsparungen gegenüber P8d diesen Aufwand nur teilweise.

Die Versuchsabfrage behält die Planauswahl bei. Sie liest das vollständige Dokument mit `CROSS JOIN LATERAL (SELECT o.result #> '{}' AS doc OFFSET 0) r` und verwendet `r.doc->>'actor'` sowie `r.doc->'preview'->>'key_id'`. Der leere Pfad liefert das gesamte JSON-Dokument. Die Unterabfrage hält diesen Zugriff von den beiden Feldzugriffen getrennt. Damit entfällt die Voraussetzung von `jsonb_to_record`, dass ein Objekt vorliegt.

Beim Filter ohne Treffer zeigte EXPLAIN ANALYZE mit BUFFERS für die Extraktion bei 1.861 Aufrufen 23.242 Puffertreffer und 266 ms unter P8f, mit einmaligem Zugriff 11.621 Puffertreffer und 141 ms. Das sind Zugriffe auf bereits gepufferte Blöcke. Alle Varianten lieferten dieselben sortierten Zeilen. Bei 14 zusätzlichen JSON-Beispielen einschließlich Skalaren, Arrays, JSON-null sowie fehlenden und abweichenden Vorschaufeldern stimmten beide Feldwerte mit den ursprünglichen JSON-Operatoren überein.

### Vollständige Abfrage der fünf Workflow-Zähler

Die erste Reihe verglich drei Varianten mit je drei gewerteten Aufrufen. Die zweite Reihe verglich nur P8f und den einmaligen Zugriff mit je fünf gewerteten Aufrufen. Alle fünf Zähler stimmten in jedem Vergleich überein. Mediane in ms.

| Filter | P8d (1) | P8f (1) | Versuch (1) | P8f (2) | Versuch (2) |
| --- | ---: | ---: | ---: | ---: | ---: |
| Alle | 2.497 | 2.033 | 1.940 | 2.284 | 2.140 |
| Aktiver Benutzer | 3.107 | 2.365 | 2.365 | 2.268 | 2.182 |
| Ohne Treffer | 2.023 | 2.115 | 1.922 | 1.968 | 1.841 |

Ohne Treffer lag der Median in beiden Reihen niedriger als bei P8f. In der ersten Reihe gab es beim aktiven Benutzer kaum einen Unterschied. Die Laufzeiten streuen stärker als bei der getrennten Messung von `last_work`. In der zweiten Reihe lagen die Zeiten ohne Treffer bei 1.851 bis 2.194 ms für P8f und bei 1.793 bis 1.975 ms für den Versuch. Daraus lässt sich keine feste Ersparnis pro Aufruf ableiten.

## P8h · Einmaliger Zugriff auf vorbereitete Ersetzungen

Workbench 0.26.21 verwendet in `WorkInProgress::tasks` für die letzte Bearbeitung den in P8g geprüften leeren JSON-Pfad. Benutzer und Schlüssel werden aus demselben Dokument gelesen. Die Auswahl der Veröffentlichungspläne bleibt unverändert. Der isolierte PostgreSQL-Test `work-in-progress.php` prüft 16 Ergebnisformen, darunter numerische und als Text gespeicherte IDs, fehlende Vorschauen, JSON-Nullwerte, Skalare und Arrays. Er gleicht für die beteiligten Benutzer die offenen Aufgaben mit der Liste und die zuletzt bearbeiteten Schlüssel mit dem erwarteten Schlüssel ab.

Am 29. Dezember 2026 wurden die Abfragen auf Stand `20715b72` mit der neuen Fassung verglichen. Jede Reihe lief vor den Pest-Tests in einer schreibgeschützten REPEATABLE-READ-Transaktion auf Schema 6 mit Zielsprache de. Nach je einem Aufwärmlauf wechselte die Reihenfolge der Varianten.

Alle 13 Tab-Zähler ohne Benutzerfilter blieben gleich. Über fünf gewertete Aufrufe je Variante sank der Median mit leerem Anwendungscache von 3.116 auf 2.800 ms und mit gefülltem Cache von 87 auf 85 ms. Die einzelnen Messwerte bei leerem Cache lagen zwischen 2.849 und 3.381 ms bzw. zwischen 2.740 und 3.098 ms. Der Vergleich umfasst die Zählerabfrage einschließlich der Cache-Zugriffe. Die Ladezeit im Browser wurde nicht gemessen.

Die getrennte Messreihe für die fünf Workflow-Zähler ergab folgende Mediane in ms aus drei gewerteten Aufrufen je Variante. Die Zähler und die sortierten Zeilen von `last_work` waren jeweils identisch. Alle 535 letzten Bearbeitungen im lokalen Bestand gehörten einem Benutzer. Für den Filter ohne Treffer wurde die ID −1 verwendet.

| Benutzerfilter | 0.26.20 | 0.26.21 |
| --- | ---: | ---: |
| Alle | 2.127 | 1.979 |
| Aktiver Benutzer | 2.075 | 1.940 |
| Ohne Treffer | 1.752 | 1.638 |

## P8i · Offene Quellcode-Ersetzungen und letzte Bearbeitung

Schreibgeschützter Vergleich am 29. Dezember 2026 auf `783fcfce`, Workbench 0.26.21, Schema 6, Zielsprache de. Jede Messreihe lief in einer eigenen REPEATABLE-READ-Transaktion. Alle 535 letzten Bearbeitungen im Bestand gehörten einem Benutzer. Unter 1.861 vorbereiteten Quellcode-Ersetzungen gab es keinen offenen Vorgang.

### Versuchsabfrage

`WorkInProgress::tasks` liest die vorbereiteten Ersetzungen für `event_keys` und `open_source_runs` getrennt. Im Versuch stellt eine materialisierte CTE für beide den Zeitpunkt, den Benutzer, die Schlüssel-ID, die Batch-ID oder ersatzweise die Vorgangs-ID sowie die Abschluss-ID bereit. Sie speichert nur diese Felder. Der Benutzerfilter greift erst in `event_keys`. Für jeden Schlüssel ermittelt `open_source_runs` weiterhin über alle Benutzer hinweg den jüngsten Vorgang ohne zugehörigen Abschluss.

EXPLAIN ANALYZE mit BUFFERS ergab für `open_source_runs` ohne Filter 272 ms und beim aktiven Benutzer 318 ms. Trotz 535 Nachschlagevorgängen wurde die CTE je Abfrage nur einmal ausgeführt. Im Versuch benötigte dieser Teil 2 bis 3 ms, nachdem die gemeinsame CTE bereits beim Ermitteln der letzten Bearbeitung gelesen worden war. Deren Aufbau benötigte 150 bis 158 ms. Die Zeiten der verschachtelten Planknoten überschneiden sich. Beim Benutzer ohne Treffer führte PostgreSQL `open_source_runs` in beiden Varianten gar nicht aus.

### Fünf Workflow-Zähler

Mediane in ms nach einem Aufwärmlauf und fünf gewerteten Aufrufen je Variante in wechselnder Reihenfolge. Alle Zähler stimmten bei jedem Vergleich überein.

| Benutzerfilter | 0.26.21 | Gemeinsame Auswertung | Differenz in ms |
| --- | ---: | ---: | ---: |
| Alle | 1.999 | 1.718 | −281 |
| Aktiver Benutzer | 1.959 | 1.700 | −259 |
| Ohne Treffer | 1.802 | 1.771 | −31 |

Ohne Treffer überlappten die Messbereiche von 1.767 bis 1.834 ms und 1.764 bis 1.804 ms. Für diesen Fall lässt sich keine verlässliche Ersparnis ableiten. Die Messung umfasst die fünf Workflow-Zähler. Die übrigen Tab-Zähler und Browserzeiten sind ausgenommen.

### Ergebnisgleichheit und Grenzen

Die vollständigen Aufgabenzeilen waren in beiden Varianten identisch, jeweils 535 ohne Filter und beim aktiven Benutzer sowie null bei der synthetischen ID −1. Ein zusätzlicher SQL-Vergleich mit sieben künstlichen Vorbereitungen und einem Abschluss prüfte vier Schlüssel, zwei beteiligte Benutzer und einen unbeteiligten Benutzer. Auch bei persönlicher Filterung blieb der jüngste offene Vorgang eines anderen Benutzers sichtbar. Ein neuerer abgeschlossener Vorgang verdrängte den älteren offenen Vorgang nicht. Batch-ID, Rückgriff auf die Vorgangs-ID und ein vollständig abgeschlossener Schlüssel stimmten überein.

## P8j · Gemeinsame Auswertung vorbereiteter Ersetzungen

Workbench 0.26.22 liest die vorbereiteten Quellcode-Ersetzungen in `WorkInProgress::tasks` einmal pro Abfrage. Die materialisierte CTE `prepared_source` stellt die fünf benötigten Felder für die persönliche Bearbeitung und die offenen Vorgänge bereit. Der Benutzerfilter gilt bei diesen Ersetzungen nur für die Bearbeitungshistorie. Für die Wiederaufnahme einer Aufgabe bleibt der jüngste offene Vorgang am Schlüssel maßgeblich.

Der isolierte PostgreSQL-Test `work-in-progress.php` prüft einen offenen Einzelvorgang, einen neueren Batch eines zweiten Benutzers und einen noch jüngeren abgeschlossenen Vorgang. Beide Beteiligten sehen den offenen Batch in ihrer persönlichen Arbeit. Ein unbeteiligter Benutzer erhält keine Aufgabe. Nach Abschluss des Batches wird wieder der ältere Einzelvorgang angeboten.

### Vergleich mit 0.26.21

Schreibgeschützte Messreihen am 29. Dezember 2026 vor dem Pest-Lauf auf PostgreSQL-Schema 6, Zielsprache de, Vergleichsstand `3addb33b`. Je Variante ein Aufwärmlauf und danach wechselnde Reihenfolge. Die Tabelle zeigt Mediane in ms. Die Zahl der Aufrufe gilt je Variante ohne Aufwärmlauf.

| Abfrage | Aufrufe | 0.26.21 | 0.26.22 |
| --- | ---: | ---: | ---: |
| Alle 13 Tab-Zähler ohne Filter, leerer Anwendungscache | 5 | 2.810 | 2.524 |
| Alle 13 Tab-Zähler ohne Filter, gefüllter Anwendungscache | 5 | 87 | 81 |
| Fünf Workflow-Zähler ohne Filter | 3 | 1.903 | 1.654 |
| Fünf Workflow-Zähler für den aktiven Benutzer | 3 | 1.939 | 1.706 |
| Fünf Workflow-Zähler ohne Treffer | 3 | 1.615 | 1.598 |
| Einzelaufgabe über `workItem()` | 5 | 674 | 428 |
| Editordaten über `inspect()` | 5 | 487 | 485 |

Alle Zähler, die sortierten Zeilen von `last_work` und die Ergebnisse der Einzelabfragen waren identisch. Alle 535 letzten Bearbeitungen gehörten demselben Benutzer. Der Filter ohne Treffer verwendete die ID −1. Die geringe Differenz ohne Treffer liegt im Bereich der Messschwankungen.

Für die Einzelabfragen wurde ein Schlüssel mit 366 aktiven Verknüpfungen und das zugehörige aktive Finding mit der höchsten ID verwendet. `workItem()` ruft beim Wiederaufnehmen einer Aufgabe die geänderte Abfrage auf. Das direkte Laden der Editordaten über `inspect()` verwendet einen eigenen, unveränderten Abfrageweg und je Aufruf eine eigene Lesetransaktion. Die Messung erfasst keine Browserzeiten.

## P8k · Abfragen beim Öffnen eines Findings

Am 29. Dezember 2026 wurde `GenerationEditor::inspect()` auf Stand `c1cc8bd8` mit einer temporären Variante von `findingHistory()` verglichen. Workbench 0.26.22, PostgreSQL-Schema 6, Zielsprache de, 519 vollständige Scans. Jeder Editoraufruf verwendete eine eigene schreibgeschützte REPEATABLE-READ-Transaktion.

### Stichprobe und Messung

Je ein aktives Finding der drei am häufigsten verknüpften Schlüssel (366, 98 und 89 aktive Verknüpfungen), die drei höchsten aktiven Finding-IDs mit einem nur einmal aktiv verknüpften Schlüssel und die drei höchsten aktiven Finding-IDs ohne Zuordnung. Bei geteilten Schlüsseln wurde jeweils die höchste aktive Finding-ID verwendet. Je Finding und Variante ein Aufwärmlauf und fünf gewertete Aufrufe in wechselnder Reihenfolge. Die Tabelle zeigt Mediane aus je 15 Aufrufen in ms. Die SQL-Zeiten umfassen die Ausführung über PDO. Die Gesamtzeit umfasst zusätzlich unter anderem Abruf und Aufbereitung der Daten. Die Mediane sind nicht additiv.

| Messgröße | Geteilt | Einzeln | Ohne Schlüssel |
| --- | ---: | ---: | ---: |
| Anzahl vorbereiteter SQL-Aufrufe | 15 | 15 | 6 |
| Finding und Zuordnung | 2 | 2 | 2 |
| Ereignishistorie | 109 | 110 | 108 |
| Scan-Historie | 289 | 286 | 283 |
| Letzte Veröffentlichung für die Sprache | 106 | 107 | 106 |
| Gesamtzeit bisher | 544 | 525 | 500 |
| Scan-Historie im Versuch | 77 | 78 | 78 |
| Gesamtzeit im Versuch | 321 | 321 | 298 |

### Ursache und Versuch

Die Scan-Historie prüft das JSON-Ergebnis jeder Operation vom Typ `complete_rescan` auf Erstellung, Entfernung und Verschiebung als Vorgänger oder Nachfolger. Der Versuch stellt das Dokument mit `CROSS JOIN LATERAL (SELECT o.result #> '{}' AS doc OFFSET 0) r` einmal bereit. Alle vier Bedingungen verwenden `r.doc`. Rückgabefelder, Sortierung und Begrenzung auf 50 Einträge bleiben gleich. Beim ersten geteilten Schlüssel zeigte EXPLAIN ANALYZE mit BUFFERS für die Scan-Historie 22.488 Puffertreffer in der bisherigen Abfrage und 5.937 im Versuch.

Die vollständigen Editordaten waren in allen 54 Paarvergleichen identisch. Eine zusätzliche schreibgeschützte Stichprobe verglich die Historie mit jeweils einem realen Beispiel für jede der vier Trefferarten. Auch dort stimmten die Einträge überein. Gemessen wurde die PHP-Methode ohne Livewire und Browser. Die Ergebnisse sind eine lokale Stichprobe.

## P8l · Scan-Historie im Finding-Editor

Workbench 0.26.23 wertet das JSON eines vollständigen Scans für Erstellung, Entfernung, Vorgänger und Nachfolger über denselben Ausdruck aus. Der Editor lädt die Historie weiterhin beim Öffnen. Die isolierte PostgreSQL-Prüfung in `source-replacement.php` deckt die vier Trefferarten und unbeteiligte Findings ab. Ein zusätzlicher Test kombiniert 51 Scan-Einträge mit einem neueren manuellen Ereignis und prüft die Reihenfolge der jüngsten 50 Einträge über beide Quellen hinweg.

### Messung und Versuch zum späteren Laden

Schreibgeschützter Vergleich mit `8a16f509` am 29. Dezember 2026 auf Schema 6, Zielsprache de. Auswahl wie bei P8k mit je drei Findings pro Gruppe. Die geteilten Schlüssel hatten 366, 98 und 89 aktive Verknüpfungen. Nach je einem Aufwärmlauf wurden fünf Aufrufe je Finding und Variante gewertet. Mediane in ms für `inspect()` ohne Livewire und Browser.

| Messgröße | Geteilt | Einzeln | Ohne Schlüssel |
| --- | ---: | ---: | ---: |
| Scan-Historie in 0.26.22 | 275 | 269 | 271 |
| Scan-Historie in 0.26.23 | 73 | 73 | 73 |
| Gesamte Methode in 0.26.22 | 516 | 498 | 483 |
| Gesamte Methode in 0.26.23 | 296 | 303 | 283 |
| Versuch ohne Ereignis- und Scan-Historie | 118 | 121 | 104 |

Alle 54 Vergleiche einschließlich der Aufwärmläufe lieferten in beiden Versionen identische Editordaten. Eine temporäre Variante ließ `findingHistory()` ganz aus. Alle übrigen Felder stimmten überein. Das spart beim Öffnen in der Stichprobe rund 180 ms zusätzlich. Die Dauer einer späteren Livewire-Anfrage wurde nicht gemessen.

## P8m · Historie beim ersten Aufklappen

Workbench 0.26.24 lädt beim Öffnen mit `inspectForEditor()` alle bisherigen Editordaten außer der Historie. Die letzte Veröffentlichung bleibt für den direkt sichtbaren Button verfügbar. Auch bei Sprachvarianten, beim Kopieren und bei der Prüfung der Entwürfe entfällt die Historie. Der vollständige Aufruf `inspect()` bleibt erhalten.

Beim ersten Öffnen von „Recent working history“ lädt `recentHistory()` den aktuellen Schlüssel und beide Ereignisquellen im selben schreibgeschützten Snapshot. Währenddessen erscheint ein Ladeindikator. Auch eine leere Liste bleibt bis zum Wechsel oder erneuten Laden des Findings gespeichert. Nach Änderungen aktualisiert der Editor die offene Historie und verwirft die geschlossene. Bei einer Shared-Zuordnung bleiben ungespeicherte Eingaben und Revisionsstände erhalten. Externe Änderungen erscheinen nach erneutem Öffnen des Editors und Abrufen der Historie.

Schreibgeschützter Vergleich mit jeweils drei Findings pro Gruppe für `de`, einem Aufwärmdurchlauf und fünf Messdurchläufen. Mediane in Millisekunden je Methodenaufruf ohne Livewire und Browser.

| Finding | Vollständig | Öffnen | Erstes Aufklappen |
| --- | ---: | ---: | ---: |
| Geteilter Schlüssel | 383 | 156 | 224 |
| Einzelner Schlüssel | 380 | 154 | 223 |
| Ohne Schlüssel | 357 | 129 | 227 |

In allen Vergleichen waren die nachgeladenen Daten zusammen mit den Editordaten identisch zum vollständigen Aufruf. Beim Öffnen entfielen beide Historienabfragen. Der isolierte PostgreSQL-Test bestand 538 Prüfungen einschließlich der Grenze von 50 Ereignissen.

## P8n · Letzte Veröffentlichung im Finding-Editor

Die letzte Veröffentlichung ist im Editor direkt sichtbar. Die Abfrage in `GenerationEditor::inspectFinding()` prüft für Schlüssel und Sprache denselben Eintrag in `contexts` und liefert ID und Status des neuesten Laufs nach `completed_at`. PostgreSQL wandelt dafür die als Text abgelegten Pläne in JSONB um. Auch ohne zugeordneten Schlüssel durchsucht die bisherige Abfrage den Bestand mit einer JSON-Null als Schlüssel-ID.

### Isolierter Vergleich vom 29. Dezember 2026

Schema 6 blieb unverändert. Die Entwicklungsverbindung war schreibgeschützt. Für den Versuch wurden 526 Pläne mit ID, Status und zugehörigem Zeitstempel in temporäre Tabellen eines separaten PostgreSQL-18-Servers übernommen. Die Operationstabelle enthielt nur die zugehörigen Operationen. Je Variante und Finding aus P8m ein Aufwärmlauf und fünf gewertete Aufrufe für `de`. Mediane in ms für die einzelne Abfrage einschließlich PDO-Abruf.

| Variante | Geteilt | Einzeln | Ohne Schlüssel | Indexgröße |
| --- | ---: | ---: | ---: | ---: |
| Bisher | 101,74 | 102,37 | 102,41 | – |
| GIN auf dem gesamten Plan | 101,61 | 101,25 | 101,38 | 1.104 KiB |
| GIN auf Schlüssel-IDs mit Vorauswahl | 0,40 | 0,24 | 0,04 | 40 KiB |

Beide Indizes verwendeten `jsonb_path_ops`. Beim ersten geteilten Schlüssel zeigte EXPLAIN ANALYZE mit dem vollständigen Index weiterhin einen sequenziellen Scan. Die eingeschränkte Variante nutzte einen Bitmap Index Scan. Der Indexausdruck war `jsonb_path_query_array(plan::jsonb, '$.contexts[*].context.key_id')`. Die zusätzliche Bedingung prüfte diesen Ausdruck mit `@> jsonb_build_array((?::jsonb #> '{contexts,0,context,key_id}'))` gegen denselben Suchparameter. Die bisherige Prüfung des vollständigen Kontexts blieb erhalten, damit Schlüssel und Sprache aus demselben Eintrag stammen. Reihenfolge und Begrenzung blieben gleich.

Alle neun Ergebnisse stimmten je Variante mit dem Editor überein, auch bei einer Zusatzprüfung mit generischem Plan für die Vorauswahl. Ein separater Vergleich mit vorhandenen Plänen und fünf künstlichen mehrsprachigen Plänen prüfte unter anderem JSON-Null, Zahl, Zeichenkette, Array und Wahrheitswert als Schlüssel-ID. Von 1.607 Plan-Suchwert-Paaren erfüllten 1.076 die bisherige Bedingung. Die Vorauswahl verlor keinen dieser Treffer.

### Prüfauftrag für P8o

Für P8o zuerst das Schema-Upgrade und die geänderte Abfrage zusammen abstimmen. Ohne passenden Index kann die Vorauswahl zusätzliche JSON-Konvertierungen verursachen. Vor einer Aktivierung im Entwicklungsbestand in einer isolierten Datenbank Neuinstallation und Upgrade, Schreibkosten, mehrere Läufe je Schlüssel, fehlende Zuordnung, unterschiedliche Sprachen und den Ausführungsplan mit realistischen Tabellengrößen prüfen. Die Zeiten oben beschreiben nur die Veröffentlichungsabfrage. Die gesamte Ladezeit des Editors nach einer Umstellung ist noch offen.

## P8o · Veröffentlichungsindex in Schema 7

Workbench 0.26.25 führt den [GIN-Index für Schlüssel-IDs](../../packages/gunreip/laravel-translation-workbench/database/generations/v7/publication-key-index.sql) ein. `GenerationEditor::latestPublication()` prüft die Verfügbarkeit im aktuellen Schema. Ab Version 7 mit Index übergibt die Vorauswahl die Schlüssel-ID als JSON-Array. Die vollständige Bedingung prüft weiterhin Schlüssel und Sprache im selben Kontext. Reihenfolge und Statusauswahl bleiben erhalten. Ältere Schemata verwenden die bisherige Abfrage.

### Isolierter Vergleich vom 29. Dezember 2026

PostgreSQL 18, zwei isolierte Schemata mit je 526 kopierten Veröffentlichungsplänen und den zugehörigen Zeitstempeln. Die neun künstlichen Findings entsprechen den Schlüssel-IDs aus P8m. Die übrigen Daten der Entwicklungsumgebung wie Revisionen und Verknüpfungen wurden nicht kopiert. Ein Aufwärmdurchlauf und fünf gewertete Durchläufe in wechselnder Reihenfolge. Mediane in ms für `de` ohne Livewire und Browser.

| Finding | Veröffentlichung vorher | Veröffentlichung mit Index | Editor vorher | Editor mit Index |
| --- | ---: | ---: | ---: | ---: |
| Geteilt | 101,88 | 0,62 | 105,26 | 3,57 |
| Einzeln | 102,59 | 0,50 | 105,36 | 3,23 |
| Ohne Schlüssel | 102,35 | 0,22 | 103,44 | 1,46 |

Alle Editordaten waren paarweise identisch. EXPLAIN ANALYZE zeigte beim ersten geteilten Schlüssel nach VACUUM ANALYZE einen Bitmap Index Scan statt des sequenziellen Scans. Das Einfügen aller 526 Pläne in einer Transaktion benötigte im Median 790,53 ms ohne und 847,14 ms mit Index. Die Mehrkosten betrugen rund 7,2 % oder rechnerisch 0,11 ms je Plan. Der Versuch misst das Einfügen der Pläne ohne den übrigen Veröffentlichungsablauf.

Die isolierten PostgreSQL-Prüfungen umfassten Neuinstallation, Upgrades von Version 2 bis 6, Katalogprüfung und erneuten Aufruf des Upgrades. 594 Prüfungen für Quellcode-Ersetzung und Schema, 145 für den Editor und 293 für laufende Arbeiten waren erfolgreich. Die Testfälle unterscheiden mehrere Läufe je Schlüssel, unterschiedliche Sprachen desselben Schlüssels, gemischte Kontexte und Findings ohne Zuordnung.

### Lokaler Ausgangsstand

Die schreibgeschützte Vergleichsmessung der neun Findings aus P8m auf Schema 6 ergab 124,03 ms für geteilte Schlüssel, 129,14 ms für einzelne Schlüssel und 107,79 ms ohne Zuordnung. Davon entfielen rund 104 ms auf die Veröffentlichung.

## P8p · Lokale Aktivierung von Schema 7

Am 29. Dezember 2026 wurde `buergerfrs / current_generation_v2` mit dem [Upgrade-Befehl](../../packages/gunreip/laravel-translation-workbench/database/generations/README.md) von Version 6 auf 7 aktualisiert. Die Katalog- und Manifestprüfung war vor und nach dem Upgrade erfolgreich. Die Anzahl der Findings (46.685), Revisionen (1.081) und Veröffentlichungspläne (526) blieb gleich.

Unmittelbar vor und nach dem Upgrade wurde `GenerationEditor::inspectForEditor()` für `de` schreibgeschützt gemessen. Je Finding ein Aufwärmlauf und fünf gewertete Aufrufe, je Gruppe der Median aus 15 Messungen in ms. Die Editorzeit enthält die Veröffentlichungsabfrage. Livewire und Browser sind ausgenommen.

| Gruppe und Finding-IDs | Editor vorher | Editor nachher | Veröffentlichung vorher | Veröffentlichung nachher |
| --- | ---: | ---: | ---: | ---: |
| Geteilt · 40222, 44651, 46588 | 119,59 | 22,76 | 100,63 | 0,85 |
| Einzeln · 46685, 46682, 46681 | 121,25 | 23,02 | 99,70 | 0,53 |
| Ohne Schlüssel · 46680, 46679, 46678 | 103,38 | 3,00 | 100,31 | 0,22 |

Die gemeinsame Prüfsumme über alle 54 serialisierten Editorantworten einschließlich der Aufwärmläufe war identisch. Für Finding 40222 zeigte EXPLAIN ANALYZE vor dem Upgrade einen sequenziellen Scan und danach einen Bitmap Index Scan über `workbench_publication_key_ids`.

## P8q · Vom Klick zum sichtbaren Finding-Editor

Der reguläre Scan vom 29. Dezember 2026 um 16:00:23 Uhr bestätigte 23.060 Findings und erfasste 100 Verschiebungen, keine neuen oder entfernten Findings und 50 Dateien zur Prüfung. Messstand war Workbench 0.26.25 mit Schema 7 nach diesem Scan.

### Messaufbau

Eine temporäre PostgreSQL-18-Instanz enthielt nur das kopierte Workbench-Schema. Die Messung las diese Kopie schreibgeschützt. Playwright klickte in Chromium bei 1920 × 1080 auf den beschrifteten Edit-Button. Eine lokale Testverbindung leitete den Aufruf an die Livewire-Testkomponente weiter und lieferte deren JSON-Antwort an den Browser. Die Messung endete im Folgeframe, nachdem der geöffnete Dialog mit Inhalt und messbarer Breite vorhanden war. Sie wartet keine Animation ab.

Je Variante ein Aufwärmlauf und fünf gewertete Aufrufe mit neuer Seite. Angegeben sind getrennt berechnete Mediane in ms. Die Livewire-Zeit umfasst den Aufruf, die Datenbeschaffung und das Rendern. Die SQL-Spalte erfasst vorbereitete PDO-Aufrufe der Workbench-Verbindung. Die View-Zeit stammt aus dem Livewire-Render-Hook. Die letzte Zeitspalte beginnt nach Empfang der Antwort. Die Größe ist die unkomprimierte JSON-Antwort in dezimalen MB.

| Finding und Filter | Klick bis sichtbar | Livewire gesamt | open() | SQL | View | Nach Empfang | MB |
| --- | ---: | ---: | ---: | ---: | ---: | ---: | ---: |
| #46776 · Offen, 25 Zeilen | 1.291 | 1.052 | 8 | 520 | 477 | 210 | 1,68 |
| #46776 · Offen, nach ID gefiltert | 575 | 400 | 8 | 188 | 201 | 158 | 0,88 |
| #40222 · Aktiv, nach ID gefiltert, geteilter Schlüssel | 724 | 503 | 28 | 225 | 260 | 198 | 1,15 |

Der Versuch verwendete die Workbench-Komponente mit Livewire, Flux und kompiliertem App-CSS, Testbenutzer, simulierten Zugriffs- und Spracheinstellungen (de ohne Untersprachen) und deaktiviertem initialem Abruf der Tab-Zähler. App-Layout, Middleware, regulärer Webserver und Netzwerk fehlen. Die lokale Testverbindung verursacht eigenen Aufwand. Die Zahlen dienen dem Vergleich innerhalb dieses Aufbaus. Testserver und Datenkopie wurden entfernt.

### Befund und nächster Schritt

Das Öffnen aktualisiert auch die Liste. Bei identischem Finding und ID-Filter sank die Gesamtzeit um 716 ms. Der Filter verändert sowohl die SQL-Arbeit als auch die Zahl der gerenderten Zeilen. Auf der offenen ersten Seite entfielen 280 ms auf Abfragen aus `workflowStates()` und 159 ms auf die Kandidatenabfrage in `sourceCompletion()`. Alle 25 angezeigten Zeilen hatten keinen Schlüssel. Die direkte Prüfung von `workflowStates()` für diese 25 IDs lieferte keine Zustände.

Für P8r in `TranslationWorkbench::render()` nur die an `workflowStates()` übergebenen IDs auf aktive Zeilen mit Schlüssel begrenzen. Die vollständige ID-Liste für die Shared-Zusammenfassungen bleibt erhalten. Die separate Auswertung für den Offen-Filter muss erhalten bleiben. Tabellenzeilen, Zähler und angezeigte Zustände vor und nach der Änderung vergleichen. Danach die wiederholte Darstellung der Liste beim Öffnen separat bewerten.

## P8r · Workflow-Zustände für aktive Zeilen mit Schlüssel

Workbench 0.26.26 übergibt beim Rendern der Findings nur aktive Zeilen mit Schlüssel an `workflowStates()`. Ohne solche Zeilen entfällt der Aufruf. Die Shared-Zusammenfassungen erhalten weiterhin alle IDs der Seite. Der Offen-Filter prüft die Zustände wie bisher separat.

Vier Livewire-Tests prüfen die übergebenen IDs für leere, unzugeordnete, gemischte und vollständig zugeordnete Seiten. Der gemischte Fall enthält auch eine archivierte Zeile mit Schlüssel.

### Messung am 29. Dezember 2026

Isolierter Aufbau wie bei P8q mit PostgreSQL-Kopie und Chromium. Je Filter und Version ein Aufwärmlauf und fünf gewertete Aufrufe in wechselnder Reihenfolge. Die erste offene Seite enthielt jetzt 13 zugeordnete und 12 freie Zeilen. Der Vergleich erfolgt deshalb paarweise innerhalb von P8r. Die Spalte SQL zählt die vorbereiteten Aufrufe auf der Workbench-Verbindung und zeigt deren Gesamtdauer. Alle Zeiten sind Mediane in ms.

| Finding und Filter | SQL vorher | SQL nachher | Klick bis sichtbar vorher | Klick bis sichtbar nachher |
| --- | ---: | ---: | ---: | ---: |
| #46776 · Offen, 25 gemischte Zeilen | 22 / 1.040 | 22 / 1.039 | 1.972 | 2.023 |
| #46776 · Offen, nur unzugeordnet, 25 Zeilen | 15 / 71 | 14 / 71 | 950 | 893 |
| #46776 · Offen, nach ID gefiltert | 16 / 189 | 15 / 41 | 614 | 499 |
| #40222 · Aktiv, nach ID gefiltert, geteilter Schlüssel | 24 / 264 | 24 / 241 | 893 | 829 |

Alle 48 Aufrufe lieferten je Filter identische Zeilen, Gesamtzahl, Workflow-Zustände, Shared-Zusammenfassungen und Editorkontext. Die Messung lief nach Abschluss der Tests. Beim Vorlauf parallel zu Pest schwankten die Klickzeiten teils in die Gegenrichtung. Nur für die freie Einzelzeile war der Zeitgewinn in beiden Reihen deutlich. Für 25 freie Zeilen entfiel eine Abfrage von rund 6 ms. Testserver und Datenkopie wurden entfernt.

Auf der gemischten Seite dauerten die Abfragen aus `workflowStates()` einschließlich Offen-Filter weiterhin rund 786 ms. Für P8s die Abfrage mit `includePending=true` separat messen und mit `INDEXED_APPROVED_FOR_WORKFLOW` vergleichen. Dabei die Zustände pro Finding und Sprache einschließlich ausstehender Reviews prüfen.

## P8s · Verschiebungsindex für Freigaben und ausstehende Reviews

Der reguläre Scan vom 29. Dezember 2026 um 17:16 Uhr bestätigte 23.160 Findings ohne neue, verschobene oder entfernte Findings. Die ersten 25 offenen Zeilen für Deutsch hatten alle keinen Schlüssel. P8r überspringt dort die direkte Statusabfrage.

### Versuchsaufbau

Auf einer isolierten PostgreSQL-18-Kopie von Schema 7 wurde die SQL-Abfrage aus `GenerationEditor::workflowStates()` mit `includePending=true` schreibgeschützt ausgeführt. Als Varianten dienten `INDEXED_APPROVED_FOR_WORKFLOW`, `INDEXED_PENDING` und beide zusammen. Gemessen wurde die Zeit vom Vorbereiten der Abfrage bis zum Abrufen aller Zeilen, ohne Offen-Filter, Rendering oder Browser.

Verglichen wurden je ein Finding mit geteiltem Schlüssel (366 aktive Verknüpfungen) und eigenem Schlüssel sowie die 13 und 25 aktiven zugeordneten Findings mit den höchsten IDs. Die 13 IDs bilden die Gruppengröße aus P8r nach. Die damalige gemischte Seite hat sich seit dem Scan verändert.

### Ergebnisse

Je Zelle stehen die Mediane der beiden Messreihen in ms. Pro Variante und Reihe gab es einen Aufwärmlauf und fünf gewertete Aufrufe. Die Reihenfolge wechselte nach jedem Durchgang und die zweite Reihe startete in umgekehrter Reihenfolge.

| Auswahl | Bisher | Nur Freigaben | Nur ausstehende Reviews | Beide |
| --- | ---: | ---: | ---: | ---: |
| Geteilter Schlüssel | 168 / 160 | 169 / 160 | 168 / 159 | 170 / 161 |
| Eigener Schlüssel | 170 / 159 | 161 / 150 | 160 / 151 | 152 / 144 |
| 13 Findings | 444 / 429 | 328 / 314 | 334 / 325 | 208 / 205 |
| 25 Findings | 699 / 670 | 487 / 471 | 464 / 456 | 259 / 246 |

Alle vier Varianten lieferten bei jeder Auswahl identische sortierte Ergebniszeilen. Ohne ID-Einschränkung stimmten alle 5.940 veröffentlichten Sprachzustände überein. Zwei zusätzliche SQL-Simulationen prüften die übrigen Zustände. Ohne gültige Veröffentlichungen ergaben sich 4.170 Freigaben und 1.770 Entwürfe. Mit Einreichungen und ausgeblendeten Review-Entscheidungen ergaben sich 4.168 ausstehende Reviews und 1.772 Entwürfe. Auch diese Ergebnisse waren in allen Varianten gleich. Testserver und Kopie wurden entfernt.

### Empfehlung

Bei 25 zugeordneten Findings sank die SQL-Zeit mit beiden indizierten Prüfungen um rund 63 %. Beim einzelnen Finding mit geteiltem Schlüssel blieb die Zeit praktisch gleich. Für P8t beide Prüfungen bei vorhandenem Verschiebungsindex aktivieren, den bisherigen Pfad für ältere Schemas erhalten und die Anzeige bei offenen Reviews sowie nach Verschiebungen prüfen. Die Klickzeit auf gemischten Seiten anschließend separat messen.

## P8t · Workflow-Zustände mit Verschiebungsindex

Workbench 0.26.27 prüft in `GenerationEditor::workflowStates()` bei nicht leerer Auswahl einmal, ob das aktive Schema Verschiebungen unterstützt. Ab Schema 6 mit vorhandener Tabelle nutzen ausstehende Reviews und Freigaben den Verschiebungsindex. Fehlt ein Paar, bleibt der Scan-Beleg maßgeblich. Bei älteren Schemas oder fehlender Tabelle gelten die bisherigen Abfragen. Die auf ausgewählte Schlüssel begrenzte Prüfung ohne ausstehende Reviews bleibt unverändert.

Der PostgreSQL-Test für die Arbeitsliste prüft für Deutsch und Englisch, dass nach einer Verschiebung nur der Nachfolger den Status `review` bzw. `approved` erhält. Beide Zustände bleiben auch bei fehlendem Paar und fehlender Tabelle erhalten. Die Integrationsläufe für Arbeitsliste und Quellcode-Ersetzung bestanden 299 und 594 Prüfungen.

### Messung am 29. Dezember 2026

Isolierter Chromium-Aufbau wie bei P8q mit dem Scan von 17:16 Uhr. Verglichen wurden die bisherige und die neue Version von `GenerationEditor` auf derselben Datenkopie. Der Filter „Aktiv“ erlaubt den Vergleich einer gemischten Seite mit einer vollständig zugeordneten Seite. Die Zeit vom Klick bis zum sichtbaren Editor umfasst den Livewire-Aufruf und die Darstellung im Browser. Die SQL-Zeit umfasst die vorbereiteten Workbench-Abfragen. Die zusätzliche Schemaprüfung über PDO::query ist in der Klickzeit enthalten.

Je Auswahl und Version ein Aufwärmlauf und fünf gewertete Aufrufe in wechselnder Reihenfolge. Alle Zeiten sind Mediane in ms. Seite 22 wurde direkt über den Seitenparameter geladen, da ein vorab simulierter Seitenwechsel im Testaufbau keinen initialen Livewire-Snapshot lieferte.

| Finding und Auswahl | SQL vorher | SQL nachher | Klick vorher | Klick nachher | View nachher |
| --- | ---: | ---: | ---: | ---: | ---: |
| #46776 · Aktiv, Seite 1, 13 von 25 zugeordnet | 552 | 289 | 1.379 | 1.128 | 514 |
| #46120 · Aktiv, Seite 22, alle 25 zugeordnet | 440 | 294 | 1.353 | 1.274 | 593 |
| #40222 · Aktiv, ID-Filter, geteilter Schlüssel | 222 | 233 | 729 | 715 | 274 |

Die 36 gültigen Aufrufe lieferten je Auswahl identische Tabellenzeilen, Gesamtzahlen, Workflow-Zustände, Shared-Zusammenfassungen und Editordaten. Seite 22 enthält andere IDs als die 25 neuesten zugeordneten Findings in P8s. Beim einzelnen geteilten Schlüssel ist kein klarer Vorteil erkennbar. Testserver und Datenkopie wurden entfernt.

Die Antworten für Seite 1 und 22 umfassten weiterhin 1,83 und 2,20 MB unkomprimiert. Für P8u die Renderzeit und den Anteil der Liste an der Antwort beim Öffnen separat bestimmen. Das Ziel von 500 ms bis zum sichtbaren Editor bleibt offen.

## P8u · Kosten der erneuten Listendarstellung

Der Scan vom 29. Dezember 2026 um 18:49 Uhr bestätigte 23.151 Findings und verschob neun. Auf der ersten aktiven Seite hatten 14 der 25 Zeilen einen Schlüssel. Die Vergleichswerte stammen aus demselben Scan.

### Versuch

Im isolierten Chromium-Aufbau aus P8t wurde die Zeit in den Blade-Views für die Tabelle und den gesamten Findings-Bereich einschließlich Filtern und Aktionen gemessen. In der Vergleichsvariante blieb der initiale Bereich über `wire:ignore` im Browser stehen. Eine temporäre View ließ seinen Inhalt beim Öffnen des Editors in der Antwort weg. Die Datenbeschaffung lief unverändert weiter. Die Differenz der unkomprimierten JSON-Antworten zeigt die Größe des eingesparten Markups einschließlich JSON-Escaping.

Je Variante und Auswahl gab es einen Aufwärmlauf und fünf gewertete Aufrufe in wechselnder Reihenfolge. Die Zeiten sind Mediane in ms. Die Tabellenzeit ist in der Bereichszeit enthalten. Die Wertepaare zeigen zuerst die vollständige Ausgabe und dann die Variante ohne erneute Listendarstellung.

| Auswahl unter Aktiv | Tabelle | Bereich | View gesamt | SQL | Antwort in MB | Klick bis sichtbar |
| --- | ---: | ---: | ---: | ---: | ---: | ---: |
| #46776 · Seite 1, 14 von 25 zugeordnet | 281 | 319 | 475 / 165 | 301 / 299 | 1,82 / 0,68 | 1.075 / 671 |
| #46120 · Seite 22, alle 25 zugeordnet | 345 | 382 | 612 / 224 | 324 / 311 | 2,18 / 0,92 | 1.293 / 787 |
| #40222 · ID-Filter, geteilter Schlüssel | 18 | 58 | 274 / 220 | 233 / 218 | 1,15 / 0,95 | 735 / 658 |

Bei allen 36 Aufrufen waren die IDs der Schaltflächen zum Öffnen vor und nach dem Klick in gleicher Reihenfolge vorhanden. Zeilen, Gesamtzahl, Workflow-Zustände, Shared-Zusammenfassungen und Editorkontext waren je Auswahl identisch. Die Zahl der vorbereiteten Workbench-Abfragen blieb je Auswahl gleich (15, 24 und 24). Testserver und Kopie wurden entfernt.

### Folgerung

Auf den beiden Seiten mit 25 Findings entfielen 88 bis 90 % der Renderzeit des Findings-Bereichs auf die Tabelle. Der Verzicht auf die erneute Listendarstellung sparte 404 bzw. 506 ms bis zum sichtbaren Editor. Das Ziel von 500 ms bleibt offen.

Ein dauerhaftes `wire:ignore` würde auch notwendige Aktualisierungen verhindern. Der Versuch prüfte ausschließlich das Öffnen. Für P8v isoliert prüfen, ob eine Livewire Island beim direkten Öffnen nur den Editor aktualisieren und dabei auch die Listenabfragen einsparen kann. Speichern, Neuzuordnung, Schließen, Filter, Seitenwechsel und gleichzeitig eintreffende Aktualisierungen müssen weiterhin die richtigen Zeilen und Zähler zeigen.

## P8v · Finding-Editor als Livewire Island

### Isolierter Versuch

Eine temporäre Kopie der Komponente und der Modal-View kapselte den Finding-Editor als benannte Livewire Island mit `always: true`. Beim direkten Öffnen erzeugte `renderIsland()` das Fragment, `skipRender()` unterdrückte die vollständige Ansicht. Das Modal erhielt Sprachen, Flaggen und Shared-Zusammenfassung für das gewählte Finding separat. Bei regulären Aktualisierungen wurde auch der Editor neu gerendert.

Chromium und PostgreSQL-Kopie wie bei P8u. Je Auswahl und Variante ein Aufwärmlauf und fünf gewertete Aufrufe in wechselnder Reihenfolge. Die Wertepaare zeigen die vollständige Ansicht und die Island. Zeiten sind Mediane in ms, Größen unkomprimierte JSON-Antworten in dezimalen kB.

| Auswahl unter Aktiv | Klick bis sichtbar | Livewire | SQL | Vorbereitete Abfragen | Antwort in kB |
| --- | ---: | ---: | ---: | ---: | ---: |
| #46776 · Seite 1, 14 von 25 zugeordnet | 1.108 / 215 | 817 / 83 | 297 / 27 | 15 / 8 | 1.818 / 187 |
| #46120 · Seite 22, alle 25 zugeordnet | 1.343 / 350 | 979 / 156 | 329 / 36 | 24 / 17 | 2.176 / 422 |
| #40222 · ID-Filter, geteilter Schlüssel | 735 / 306 | 521 / 150 | 226 / 42 | 24 / 17 | 1.151 / 449 |

Alle 36 Öffnungen ergaben je Auswahl denselben sichtbaren Modaltext und Editorkontext. Die IDs der Öffnen-Schaltflächen blieben in gleicher Reihenfolge. Die Island sparte unter anderem die Seitenabfrage und die Workflow-Zustände der Liste ein. Alle drei Mediane lagen im isolierten Aufbau unter 500 ms. Der Browserlauf verwendete ein simuliertes Livewire-Backend mit echter Komponente, deaktiviertem Zählerstart und direktem Aufruf. Er misst weder die vollständige Anwendung noch die nachträglich ergänzte Prüfung auf gebündelte Aktionen.

### Grenzen und Folgeschritt

- Bei einem gebündelten Wechsel des ID-Filters auf #40222 und Öffnen von #46776 blieb im ersten Versuch die alte Liste sichtbar. Im Livewire-Test lieferte eine Beschränkung auf genau einen Aufruf ohne weitere Feldänderungen für diesen Fall die korrekte vollständige Ansicht. Auch zwei Aktionen im selben Paket nutzten die vollständige Ansicht. Zeitlich überlappende separate Browseranfragen sind noch offen.
- Die Livewire-Tests bestätigten Schließen auf Seite 22, ID-Filter mit passender Gesamtzahl, Schlüsselwechsel mit neuem Grund, Entwurf und erneutes Öffnen. Die Zeile zeigte den neuen Schlüssel und den Entwurfsstatus. Alle Schreibvorgänge liefen ausschließlich in der temporären Kopie. Testserver und Kopie wurden entfernt.
- Im Test stieg der Zähler für „In Bearbeitung“ von 1 auf 2 und stimmte mit der Arbeitsliste überein. „Übersetzungen“ stieg von 618 auf 619. Die bestehenden Aktionen `assign()` und `saveDraft()` sendeten kein `workbench-tab-counts-invalidated`. Die separate Zählerkomponente fragt alle 60 Sekunden ab. Eine sofortige Anzeige ist damit offen.

Für P8w die Island auf direktes Öffnen aus der Findings-Tabelle begrenzen. Für andere Einstiegspunkte, gebündelte Aktionen und Änderungen den regulären Renderweg beibehalten. Gemeinsame Editordaten zentral bereitstellen. Nach erfolgreicher Zuordnung und Speicherung die Zähleraktualisierung auslösen und im Browser einschließlich konkurrierender Antworten prüfen.

## P8w · Direkter Aufruf aus der Findings-Tabelle

Workbench 0.26.28 rendert beim direkten Öffnen aus der Findings-Tabelle die Island `findingEditor`. Die vollständige Ansicht und die Island verwenden dieselbe Datenaufbereitung für das Modal. Beim vollständigen Rendern stehen die Shared-Zusammenfassungen der Seite bereits zur Verfügung. Beim direkten Aufruf benötigt der Editor nur die Zusammenfassung des gewählten Findings.

Der schnelle Weg gilt für genau eine Komponente und einen einzelnen Tabellenaufruf ohne weitere Änderungen. Eine Ausnahme ist das von Flux bis zum nächsten Klick aufgeschobene Schließen des Editors (`editorOpen=false`). Filteränderungen, mehrere Aktionen, fehlende Island und andere Einstiegspunkte behalten die vollständige Ausgabe. Nach erfolgreicher Zuordnung oder Entwurfsspeicherung löst `workbench-tab-counts-invalidated` die separate Zählerabfrage aus.

### Funktionsprüfung

Im isolierten Chromium-Test gingen die Anfragen des Livewire-Clients über den Laravel-Testaufbau an die Update-Route. Die Zählerkomponente war aktiv. Geschrieben wurde nur in eine private PostgreSQL-Kopie.

- Bei einer verzögerten Filterantwort wartete Livewire mit dem Öffnen bis zur Antwort. Die Tabelle zeigte das gefilterte Finding #40222 und der Editor öffnete das angeklickte Finding #46776. Für gebündelte Aktionen überprüfen Pest-Tests die vollständige Ausgabe.
- Nach Schließen und erneutem Öffnen lieferte der Server wieder nur das Editorfragment. Zuordnung, Schlüsselwechsel und Entwurf aktualisierten die Zeile. Nach erneutem Öffnen waren der zweite Schlüssel und der gespeicherte Entwurf sichtbar.
- Eine vor der Zuordnung gestartete Zählerantwort traf erst nach der Zuordnung ein. Anschließend startete die neue Abfrage. Der Zähler für „In Bearbeitung“ wechselte von 1 auf 2. Die Aktualisierung beginnt ohne Warten auf das 60-Sekunden-Intervall. Die Abfrage selbst dauerte im Test mehrere Sekunden.

### Vergleich am 29. Dezember 2026

Wie bei P8v wurden beide Renderwege im isolierten Chromium-Aufbau abwechselnd gemessen, je Auswahl und Variante mit einem Aufwärmlauf und fünf gewerteten Aufrufen. Die Vergleichsvariante nutzte dieselbe Version mit vollständigem Renderweg. Die Zählerinitialisierung war für diesen Zeitvergleich deaktiviert. Parallel liefen Pest-Tests. Die beiden Testzuordnungen erhöhten die Zahl der zugeordneten Zeilen auf Seite 1 auf 16.

| Auswahl unter Aktiv | Klick bis sichtbar vollständig / Island (Median in ms) | Vorbereitete Abfragen | Antwort in kB |
| --- | ---: | ---: | ---: |
| #46776 · Seite 1 | 1.137 / 227 | 15 / 8 | 1.860 / 187 |
| #46120 · Seite 22 | 1.338 / 344 | 24 / 17 | 2.204 / 422 |
| #40222 · ID-Filter | 741 / 283 | 24 / 17 | 1.178 / 449 |

Bei allen 36 Aufrufen stimmten der sichtbare Modaltext und der Editorkontext je Auswahl überein. Die IDs der Öffnen-Schaltflächen blieben in gleicher Reihenfolge. Alle drei Mediane unterschritten im isolierten Aufbau 500 ms. Die Messung im vollständigen App-Layout mit aktiven Zählern folgt in P8x.

## P8x · Finding-Editor im vollständigen App-Layout

Der reguläre Scan vom 29. Dezember 2026 um 20:19 Uhr bestätigte 23.095 Findings und verschob 65. Es kamen keine Findings hinzu und keine entfielen.

Chromium (1920 × 1080) rief die Admin-Route über einen lokalen PHP-Testserver mit vier Workern auf. Der Versuch verwendete das vollständige App-Layout mit Sidebar, kompilierten Assets, Middleware und aktiven Tab-Zählern. Die Workbench lief schreibgeschützt auf einer privaten PostgreSQL-Kopie mit synthetischem Super-Admin, deutscher Oberfläche, deaktiviertem Inspector und ohne Untersprachen. Die Anmeldung wurde im Testaufbau vorgegeben. Der Entwicklungs-Webserver und dessen TLS-Konfiguration waren nicht Teil der Messung.

### Vom Klick bis zum sichtbaren Editor

Nach abgeschlossener erster Zählerabfrage je Auswahl ein Aufwärmlauf und fünf gewertete Aufrufe. Chromium klickte den Tabellenbutton, wartete auf das sichtbare Modal mit Inhalt und schloss es jeweils mit Escape.

| Auswahl | Median in ms | Spanne in ms |
| --- | ---: | ---: |
| #46850 · Offen, Seite 1 | 207 | 201–216 |
| #46835 · Aktiv, Seite 1 | 216 | 205–254 |
| #46120 · Aktiv, Seite 22 | 274 | 263–282 |
| #40222 · Aktiv, ID-Filter | 268 | 264–279 |

Alle 20 gewerteten Aufrufe lieferten ein Island-Fragment und zeigten die erwartete Finding-ID. Nach dem Schließen blieben die IDs der Tabellenzeilen und ihre Reihenfolge erhalten. Der Editor erreichte das Ziel unter 500 ms in allen vier Fällen.

### Öffnen während der Zählerabfrage

Bei fünf weiteren Seitenaufrufen mit jeweils leerem Laravel-Dateicache öffnete Chromium #46850, während die erste Zählerabfrage noch lief. Die PostgreSQL-Puffer blieben erhalten. Der Editor war nach 217–269 ms sichtbar (Median 229 ms). Bei allen fünf Aufrufen zeigte der Findings-Zähler anschließend 20.227 an.

| HTTP-Anfrage | Median in ms | Spanne in ms |
| --- | ---: | ---: |
| Tab-Zähler mit leerem Cache | 2.563 | 2.501–2.627 |
| Editor parallel zur ersten Zählerabfrage | 106 | 96–113 |
| Tab-Zähler bei direkter Wiederholung | 119 | 117–122 |

Beide Zählerabrufe überschritten die Zielzeiten von 1.000 bzw. 100 ms. Für P8y die Zeitanteile der SQL-Abfragen und Cache-Zugriffe innerhalb der HTTP-Anfragen messen, um die Ursache einzugrenzen. Der isolierte PostgreSQL-Server wurde anschließend gestoppt und die temporäre Kopie entfernt.

## P8y · Laufzeit der Tab-Zähler

Nach einem Aufwärmlauf fünf Serien mit je drei HTTP-Aufrufen von `TabCounters::refreshCounts` über Livewire. Jede Serie begann mit einem eigenen leeren Laravel-Dateicache. Auf die direkte Wiederholung folgte ein Abruf nach gezielter Entfernung von `tw-tab-counts` und `tw-source-issues`. Damit ließ sich der Ablauf dieser beiden 30-Sekunden-Einträge bei weiterhin vorhandenen Dateiprüfungen nachstellen.

Der lokale PHP-Testserver verwendete eine schreibgeschützte PostgreSQL-Kopie mit Schema 7, Ziel de und ohne Benutzerfilter. Admin-Rolle und Spracheinstellungen waren simuliert. Die Testseite lud nur die Zählerkomponente. In P8x konnte bereits der Aufbau der Findings-Seite einzelne Cache-Einträge füllen. Die PostgreSQL-Puffer blieben in beiden Versuchen erhalten.

### Mediane in Millisekunden

| Cache vor dem Abruf | HTTP gesamt | PDO | Dateicache | Übrige Zeit |
| --- | ---: | ---: | ---: | ---: |
| Leer | 3.658 | 2.417 | 107 | 1.119 |
| Direkte Wiederholung | 109 | 70 | 1 | 37 |
| Nur beide Zählereinträge fehlen | 2.469 | 2.369 | 12 | 85 |

Gemessen wurden die HTTP-Zeit am lokalen Client, PDO-Aufrufe für prepare, query und execute sowie get, put, add und forget im FileStore. Die Differenz pro Anfrage enthält unter anderem Datenübernahme, PHP-Verarbeitung, Dateiprüfungen und HTTP-Overhead. Die Spaltenmediane können sich daher leicht von der Gesamtsumme unterscheiden. Alle 15 Antworten enthielten dieselben 13 Werte, darunter 20.227 offene Findings, 2.933 abgeschlossene Findings und sechs Sprachdateien mit Abweichungen.

### Ursachen und nächste Prüfung

- Die gemeinsame SQL-Abfrage der fünf Workflow-Zähler in `WorkInProgress::tabCounts` benötigte 1.624 ms bei leerem Cache und 1.603 ms beim Neuaufbau der beiden Zählereinträge. Sie überschreitet allein das Ziel von einer Sekunde.
- Die Prüfung zugeordneter Fundstellen in `verifiedAssignedOccurrences` dauerte einschließlich Cache-Zugriffen 1.148 ms bei 627 erstmals geprüften Dateigruppen und 46 ms bei vorhandenen Dateinachweisen. Diese Zeiten sind in der Tabelle bereits enthalten.
- Bei direkter Wiederholung entfielen 60 ms auf die SQL-Abfrage in `TranslationFileInventory::sourceUsage` und 14 ms auf die Prüfung der Quellpfade und Dateihashes in `WorkflowReadCache`. Die Sprachdateiprüfung nach der SQL-Auswertung benötigte rund 2 ms.

Für P8z zunächst isoliert messen, ob die Menge der aktiv verwendeten Namen für `statusCounts` genügt. Dabei zugeordnete Schlüssel und erfasste Literale einschließlich Namensräumen, Überschneidungen und archivierten Findings prüfen. Die Detailansicht benötigt weiterhin genaue Anzahlen. Alle 13 Zähler und die HTTP-Laufzeiten vergleichen. Anschließend die gemeinsame Workflow-Abfrage separat untersuchen.

## P8z · Aktive Namen für die Sprachdateizähler

Für die Abweichungsprüfung in `TranslationFileInventory::statusCounts` genügt die Information, ob ein Name aktiv verwendet wird. Zwei temporäre Varianten lasen die aktuell zugeordneten Namen einschließlich Namespace sowie die erfassten Literale aktiver Findings. Bei `UNION` entfernt PostgreSQL doppelte Namen. Bei `UNION ALL` liefert PostgreSQL alle Treffer. Beide Varianten bauen daraus mit `array_fill_keys` eine Menge in PHP auf. Die Detailansicht behielt die bisherige Zählung pro Status und Finding-ID.

### Ergebnisse bei gefülltem Cache

Zwei Serien auf einer schreibgeschützten PostgreSQL-Kopie mit Schema 7. Wie in P8y liefen nur die Livewire-Zähler mit Ziel de, simuliertem Admin und ohne Benutzerfilter. Pro Serie ein Aufwärmabruf je Variante und anschließend jeweils 18 Messungen in wechselnder Reihenfolge. Die Nutzungszeit umfasst SQL, Datenübernahme und Aufbau der PHP-Liste. Die Tabelle zeigt je Serie den Median in Millisekunden. Der zusätzliche PHP-Spitzenverbrauch stammt aus einer separaten Stichprobe beim Auslesen der Namen.

| Variante | HTTP Serie 1 | HTTP Serie 2 | Nutzung Serie 1 | Nutzung Serie 2 | PHP-Spitze in MiB |
| --- | ---: | ---: | ---: | ---: | ---: |
| Bisherige Zählung | 88,44 | 90,09 | 48,41 | 49,76 | 9,77 |
| UNION | 72,66 | 73,30 | 33,14 | 32,95 | 1,93 |
| UNION ALL | 71,01 | 72,68 | 31,25 | 33,68 | 4,06 |

Alle 108 gewerteten Aufrufe lieferten dieselben 13 Zähler und lagen unter 100 ms. Auch die bisherige Abfrage erreichte in diesen Serien das Ziel. Der Vergleich innerhalb derselben Serie ergibt für `UNION` rund 16 bis 17 ms Zeitgewinn. Die 109 ms aus P8y stammen aus einem anderen Lauf mit zusätzlicher Instrumentierung.

Alle Varianten lieferten dieselben 10.384 aktiven Namen und identische Details für 28 Sprachdateien, sechs davon mit Abweichungen. Eine zusätzliche SQL-Stichprobe mit acht Findings prüfte mehrfach verwendete Namen, Überschneidungen zwischen Literal und Zuordnung, Namespaces, abgelaufene Zuordnungen und Namen, archivierte Findings sowie die Zeichenfolgen `0` und `001`.

Für P8aa empfiehlt sich `UNION`. Der zusätzliche PHP-Speicherbedarf lag unter der Hälfte von `UNION ALL` bei weniger als 2 ms Unterschied im HTTP-Median. Vor der Übernahme die gemeinsame Auswahl der beiden Namensquellen und die Tests für die Detailzählung abstimmen. Die rund 1,6 s der gemeinsamen Workflow-Abfrage aus P8y bleiben separat zu untersuchen.

## P8aa · Sprachdateizähler mit aktiven Namen

Workbench 0.26.29 verwendet für Zähler und Detailansicht dieselben Quellen in `TranslationFileInventory::usageSql`. Die Zähler lesen mit `UNION` nur die Namen aus aktiven Zuordnungen und Literalen. Für die Detailansicht bleiben Finding-ID und Status erhalten. So zählt ein Finding mit identischem Literal und zugeordnetem Namen nur einmal pro Schlüssel. Archivierte Findings erscheinen weiterhin separat.

In einer schreibgeschützten PostgreSQL-Transaktion wurden die alte und neue Fassung von `statusCounts` mit aufgewärmtem Array-Cache jeweils zwölfmal in wechselnder Reihenfolge gemessen. Der Median sank von 56,17 auf 35,43 ms (rund 37 %). Diese Messung umfasst ausschließlich die Sprachdateizähler. Die vollständigen HTTP-Zeiten der Versuchsvarianten stehen in P8z.

Alle 13 Tab-Zähler stimmten beim Neuaufbau und beim direkten Wiederholungsabruf mit der Vorversion überein. Die Detaildaten aller 28 Dateien blieben identisch. Beide Fassungen lieferten 28 erlaubte Dateien, keine Warnungen und sechs Dateien mit Abweichungen. Der neue Pest-Test prüft auch Namensräume und abgelaufene Zuordnungen. Der isolierte PostgreSQL-Test vergleicht den Abweichungszähler mit den tatsächlich ungenutzten Schlüsseln in der Detailansicht.

Als Nächstes in P8ab die gemeinsame SQL-Abfrage in `WorkInProgress::tabCounts` mit `EXPLAIN (ANALYZE, BUFFERS)` messen. Ohne Benutzerfilter, mit einem aktiven Benutzer und mit einem Benutzer ohne Treffer die teuersten Teilabfragen vergleichen und die fünf Zähler als Referenz festhalten.

## P8ab · Ausführungspläne der Workflow-Zähler

Am 30. Dezember 2026 auf Stand `3721b694` mit PostgreSQL 18.7, 4 MiB work_mem und Zielsprache de. Die Messung von `WorkInProgress::tabCounts` lief in einer schreibgeschützten REPEATABLE-READ-Transaktion ohne Anwendungscache. Je Filter ein Aufwärmlauf, fünf gewertete Aufrufe in wechselnder Reihenfolge und anschließend drei separate Pläne mit `EXPLAIN (ANALYZE, BUFFERS, FORMAT JSON)`.

Alle 535 letzten Bearbeitungen gehörten demselben Benutzer. Die ID −1 simulierte einen Filter ohne Treffer. Nur „In progress“ hängt vom Benutzer ab und war im gesamten Bestand leer. Alle Aufrufe ergaben 0 in Bearbeitung, 617 Übersetzungen, 0 in Prüfung, 0 zur Veröffentlichung und 1.062 veröffentlicht. Die Stichprobe belegt keine Trennung mehrerer aktiver Benutzer.

| Filter | Aufruf Median (ms) | Spanne (ms) | Letzte Einreichung (ms) | Aktive Zuordnungen (ms) |
| --- | ---: | ---: | ---: | ---: |
| Alle | 1.680 | 1.671–1.684 | 408 | 267 |
| Aktiver Benutzer | 1.678 | 1.670–1.686 | 397 | 261 |
| Ohne Treffer | 1.605 | 1.597–1.620 | 399 | 257 |

Die letzten beiden Spalten sind Planwerte einzelner Scan-Knoten, jeweils die mittlere Zeit pro Schleife multipliziert mit der Schleifenzahl, dann der Median der drei Pläne. Die Instrumentierung verursacht Mehraufwand. Die Werte sind keine Prognose der erzielbaren Ersparnis.

### Wiederholte Zugriffe

- In `pending` sucht PostgreSQL 1.081-mal die letzte Einreichung einer Revision über den Primärschlüssel der Ereignisse. Pro Suche verwirft der Filter im Mittel 4.734 Zeilen. Der Scan verzeichnet 423.106 Puffertreffer.
- In `approved` durchsucht PostgreSQL für den Abgleich der aktiven Fundstellen 1.031-mal die gesamte Tabelle `translation_workbench_key_findings`. Pro Durchlauf verwirft der Filter im Mittel 10.841 Zeilen. Der Scan verzeichnet 95.883 Puffertreffer.
- Beide Zugriffsmuster bleiben bei allen drei Filtern gleich. Die Knoten melden jeweils null gelesene Blöcke außerhalb des PostgreSQL-Puffers. Die vorhandenen Indizes beginnen bei Ereignissen mit ID oder Vorgangs-ID und bei Zuordnungen mit ID oder Finding-ID.

### Nächster Vergleich

Für P8ac auf einer privaten Kopie den Ausgangsstand, jeden Index einzeln und beide gemeinsam vergleichen. Kandidaten sind ein Index auf `(details->>'revision', id DESC)` für `event_type='revision_submitted'` und ein Index auf `(key_id, id)` für `valid_to IS NULL` mit `finding_id` als zusätzlicher Rückgabespalte. Nach ANALYZE dieselben Filter und Planwerte sowie die Indexgrößen prüfen. Neben den fünf Zählern die Revisionsmengen von `pending` und `approved` vergleichen. Schema 7 bleibt bis zur Entscheidung unverändert.

## P8ac · Indexvergleich für die Workflow-Zähler

Am 30. Dezember 2026 auf Stand `47c24b4b` mit PostgreSQL 18.7 und Zielsprache de. Eine private Kopie des Schemas 7 diente für alle vier Varianten. Jede Variante lief nach ANALYZE in einer eigenen Transaktion, die anschließend zurückgerollt wurde. Je Variante und Filter ein Aufwärmlauf, fünf gewertete Aufrufe von `WorkInProgress::tabCounts` in wechselnder Filterreihenfolge und drei separate Ausführungspläne mit ANALYZE und BUFFERS.

### Mediane der fünf Workflow-Zähler in Millisekunden

| Variante | Alle | Aktiver Benutzer | Ohne Treffer |
| --- | ---: | ---: | ---: |
| Ausgangsstand | 1.547 | 1.548 | 1.471 |
| Nur Einreichungen | 1.090 | 1.078 | 1.020 |
| Nur Zuordnungen | 1.377 | 1.364 | 1.308 |
| Beide Indizes | 904 | 885 | 832 |

Mit beiden Indizes lagen alle 15 gewerteten Aufrufe zwischen 819 und 910 ms (nach außen gerundet). Ohne Filter sank der Median um rund 42 %. Die Messung umfasst die gemeinsame Abfrage der fünf Workflow-Zähler. Für die gesamte HTTP-Anfrage aller 13 Tab-Zähler bleibt das Ziel unter einer Sekunde offen.

### Zugriffswege und Platzbedarf

- Der partielle Index auf `translation_workbench_events ((details->>'revision'), id DESC) WHERE event_type='revision_submitted'` belegte 56 KiB. Bei den 1.081 Suchen sank die Zahl der Puffertreffer ohne Benutzerfilter von 447.367 auf 3.229.
- Der partielle Index auf `translation_workbench_key_findings (key_id, id) INCLUDE (finding_id) WHERE valid_to IS NULL` belegte 176 KiB. Bei den 1.031 Abgleichen der Zuordnungen sank die Zahl der Puffertreffer von 101.038 auf 2.085. PostgreSQL wechselte vom Bitmap Heap Scan über `current_assignment` zum Index Only Scan. In P8ab verwendete der Entwicklungsserver hier einen sequenziellen Scan. Die Zeitvergleiche beziehen sich deshalb ausschließlich auf die Kopie.

### Gleichheit und Empfehlung

Alle 60 gewerteten Aufrufe ergaben die Referenzwerte aus P8ab. Für alle zwölf Kombinationen aus Variante und Filter stimmten die sortierten Revisionslisten exakt überein (0 ausstehend, 1.031 genehmigt). Die 535 letzten Bearbeitungen stammten von einem Benutzer. Eine temporäre Fassung von `work-in-progress.php` mit beiden Indizes bestand auf einem eigenen PostgreSQL-Server alle 299 Prüfungen, darunter offene Einreichungen und mehrere Benutzer.

Für P8ad beide Indizes gemeinsam in Schema 8 vorsehen. Neuinstallation, Upgrade von 7 und Katalogprüfung isoliert absichern und die Zähler erneut vergleichen. Die Entwicklungsdatenbank blieb auf Schema 7. Die Messung erfasst keine laufenden Schreibkosten.

## P8ad · Workflow-Indizes in Schema 8

Workbench 0.26.30 ergänzt beide partiellen Indizes über `v8/workflow-counter-indexes.sql`. Die bisherigen SQL-Dateien bleiben unverändert. PostgreSQL wählt die Indizes selbst aus. Die Zählerabfrage läuft weiterhin auf Schema 7.

Der isolierte Test `source-replacement.php` vergleicht den verifizierten Katalog nach jedem Upgrade von Version 2 bis 7 mit einer Neuinstallation im selben Schema. Er prüft auch Zähler, Editordaten und den erneuten Upgrade-Aufruf. Alle 624 Prüfungen und die 299 Prüfungen aus `work-in-progress.php` bestanden.

### Upgrade einer privaten Kopie von Schema 7

Auf der PostgreSQL-Kopie mit den vorhandenen Daten wurde das Upgrade über `WorkingGenerationSchema::upgrade` ausgeführt. Die Katalogprüfung bestätigte Version 8, eine Wiederholung meldete keine Änderung. Alle 13 Zähler blieben gleich. Nach dem Upgrade lief ANALYZE für die beiden betroffenen Tabellen.

Mediane in Millisekunden für de ohne Benutzerfilter, je ein Aufwärmlauf und fünf Messungen pro Version. Gemessen wurden die PHP-Methoden mit Array-Cache. Beim Neuaufbau erhielt jeder Durchlauf einen eigenen Cache-Schlüssel für die Zähler. Die Dateinachweise blieben verfügbar. Der direkte Wiederholungsabruf verwendete denselben Schlüssel.

| Messung | Schema 7 | Schema 8 |
| --- | ---: | ---: |
| Fünf Workflow-Zähler | 1.546 | 907 |
| Alle 13 Tab-Zähler beim Neuaufbau | 2.361 | 1.704 |
| Alle 13 Tab-Zähler bei Wiederholung | 57 | 60 |

Für den Neuaufbau aller Tab-Zähler bleibt das Ziel unter einer Sekunde offen. Die Messung enthält keine HTTP-Laufzeit. Die schreibgeschützte Vorschau bestätigte für die Entwicklungsdatenbank weiterhin Schema 7. Für P8ae das explizite Upgrade in einer Schreibpause abstimmen. Während des Indexaufbaus können Schreibzugriffe auf Ereignisse und Schlüsselzuordnungen warten.

## P8ae · Schema 8 auf der Entwicklungsdatenbank

Am 30. Dezember 2026 wurde `buergerfrs.current_generation_v2` mit Workbench 0.26.30 auf Stand `52ecc983` über `translation-workbench:upgrade-scan-schema --apply` von Version 7 auf 8 aktualisiert. Die Vorprüfung unmittelbar vor dem Upgrade zeigte keine konkurrierenden Sperren. Die Sperrwartezeit war auf 1,5 Sekunden begrenzt.

Die Katalog- und Manifestprüfung bestätigte Version 8 bei gleicher Generations-ID. Beide Indizes sind gültig und im Ausführungsplan der fünf Workflow-Zähler sichtbar. `workbench_latest_submission` belegt 56 KiB und `workbench_active_key_links` 176 KiB. Zeilenzahl und höchste ID blieben bei Findings, Zuordnungen, Ereignissen, Wertrevisionen und Reviews gleich.

### Laufzeiten auf der Entwicklungsdatenbank

Je Version ein Aufwärmlauf und fünf Messungen mit Zielsprache de ohne Benutzerfilter in einer schreibgeschützten Transaktion. Wie in P8ad wurden die PHP-Methoden mit Array-Cache gemessen. Der Neuaufbau verwendete pro Durchlauf einen eigenen Zählerschlüssel mit bereits vorhandenen Dateinachweisen. Der Wiederholungsabruf verwendete denselben Schlüssel. Die Tabelle zeigt Mediane in Millisekunden ohne HTTP-Laufzeit.

| Messung | Schema 7 | Schema 8 |
| --- | ---: | ---: |
| Fünf Workflow-Zähler | 1.644 | 908 |
| Alle 13 Tab-Zähler beim Neuaufbau | 2.459 | 1.740 |
| Alle 13 Tab-Zähler bei Wiederholung | 64 | 64 |

Alle 13 Werte stimmten vor und nach dem Upgrade überein, darunter 20.227 offene und 2.933 abgeschlossene Findings. Die fünf Workflow-Zähler lagen in allen fünf Messungen mit Schema 8 unter einer Sekunde (896–919 ms). Der Neuaufbau aller 13 Zähler braucht weiter mehr als eine Sekunde.

Für P8af die Kosten von `HAS_PUBLICATION` in `sourceCompletion`, der separaten Gesamtzahl und `cachedSourceIssues` messen. Eine gemeinsame Auswahl innerhalb eines Abrufs isoliert vergleichen. Dabei die engere Kandidatenauswahl für den Abschluss und die getrennten Cache-Laufzeiten der Zähler und Quellcodeprobleme berücksichtigen.

## P8af · Veröffentlichte Fundstellen einmal je Abruf laden

Am 30. Dezember 2026 zwei temporäre Varianten von `GenerationEditor::tabCounts` auf Basis von `6c837f33` verglichen. Die Entwicklungsdatenbank mit Schema 8 wurde unter PostgreSQL schreibgeschützt mit `REPEATABLE READ` gelesen. Gemessen wurde die PHP-Laufzeit ohne HTTP für `de` ohne Benutzerfilter, mit isoliertem Array-Cache und bereits gefülltem Cache für Dateiprüfungen. Nach je einem Aufwärmdurchlauf folgten sechs Runden mit wechselnder Reihenfolge der Varianten. Pro Runde wurden beide Caches neu aufgebaut, erneut abgerufen und anschließend einzeln geleert.

| Zustand beim Abruf | Bisher, Median in ms | Gemeinsame Auswahl, Median in ms |
| --- | ---: | ---: |
| Tab-Zähler und Quellcodeprobleme fehlen | 1.733 | 1.461 |
| Beide vorhanden | 64 | 63 |
| Nur Quellcodeprobleme fehlen | 227 | 227 |
| Nur Tab-Zähler fehlen | 1.543 | 1.401 |

Beim gemeinsamen Neuaufbau kosteten die drei Abfragen mit `HAS_PUBLICATION` einschließlich Ergebnisabruf im Median 141 ms für `sourceCompletion`, 138 ms für die Gesamtzahl und 144 ms für `cachedSourceIssues`. Die Variante lud alle veröffentlichten Fundstellen einmal in 144 ms, zählte die Zeilen und berücksichtigte für den Abschluss nur Zeilen mit `raw_source_code_literal === full_name` und leerem Namespace. Die Quellcodeprüfung konnte dieselben Zeilen innerhalb des Abrufs verwenden. Fehlten nur die Quellcodeprobleme, lud sie die Daten weiterhin selbst. Bei zwei Cache-Treffern entfiel die Auswahl in beiden Varianten.

Der Neuaufbau wurde um 272 ms (15,7 %) schneller. Der zusätzliche PHP-Spitzenspeicher stieg im Median von 6,35 auf 6,41 MiB. Das Ziel von unter einer Sekunde bleibt offen. Alle 13 Zähler und die IDs der 2.933 abgeschlossenen Fundstellen stimmten überein. Im Entwicklungsbestand waren alle 2.933 betroffenen Fundstellen abgeschlossen.

In getrennten PostgreSQL-18-Testclustern bestanden beide Varianten je 303 Prüfungen der temporär erweiterten Integration `work-in-progress.php`. Eine Änderung bei gleicher Dateigröße und gleichem Zeitstempel senkte den Abschlusszähler von eins auf null. Beide Varianten meldeten dieselbe Fundstelle als Quellcodeproblem und zählten eine ausstehende Ersetzung. Auch das getrennte Leeren der Caches und die Wiederherstellung wurden geprüft.

Für P8ag die gemeinsame Auswahl auf einen Abruf begrenzen. Die eigenständige Aktualisierung von `tw-source-issues` und `tw-tab-counts` erhalten. Abfragezahlen bei leeren und gemischten Ergebnissen sowie die Filter für Namespace und Literal testen. Bei konkurrierenden Abrufen die Aktualität der Daten nach dem Erwerb der Sperre prüfen. Parallelzugriffe waren kein Teil dieser Messung.

## P8ag · Gemeinsame Auswahl im GenerationEditor

Workbench 0.26.31 lädt die aktiven Fundstellen veröffentlichter Schlüssel beim Neuaufbau der Tab-Zähler einmal. Fehlen auch die Quellcodeprobleme, übernimmt deren Berechnung die Abfrage nach dem Warten auf die Cache-Sperre. Der Abschluss verwendet die vorhandene Prüfung von Literal und Namespace. Die Gesamtzahl umfasst weiterhin alle ausgewählten Zeilen. Beide Caches behalten ihre eigenen Schlüssel und Laufzeiten. Die Zeilen bleiben nur während des Abrufs im Speicher.

Der isolierte PostgreSQL-Test `work-in-progress.php` bestand 311 Prüfungen. Bei zwei Cache-Treffern entfällt die Abfrage, bei einem oder zwei fehlenden Einträgen läuft sie einmal. Der Test deckt gemischte Fundstellen und Namespaces ab. Ein Trigger simuliert beim Erwerb der Sperre das Ausscheiden der letzten Fundstelle. Beide Berechnungen sehen dann die leere Auswahl. Ein paralleler Lasttest steht damit noch aus.

Am 30. Dezember 2026 wurden der Stand `5313c677` und die neue Abfrage mit denselben lokalen Quelldateien unter Schema 8 verglichen. Die schreibgeschützte PostgreSQL-Sitzung ließ eigene Vorschau-Transaktionen zu. Nach einem Aufwärmdurchlauf je Variante folgten sechs Durchläufe in wechselnder Reihenfolge mit isoliertem Array-Cache, warmen Dateiprüfungen, Zielsprache `de` und ohne Benutzerfilter. Alle 13 Zähler und beide Problemlisten stimmten überein. Die PHP-Laufzeit ohne HTTP sank beim gemeinsamen Neuaufbau im Median von 1.815 auf 1.514 ms (16,6 %).

Gegenüber P8af sind in `GenerationEditor.php` die Aufrufe für #46787 und #46788 von 1536 und 1588 auf 1545 und 1597 gerückt. Beide Varianten melden deshalb 2.931 abgeschlossene Fundstellen und zwei Positionsprobleme. Nach dem nächsten regulären Scan die Zuordnung und die Zähler erneut prüfen. Für das Ziel unter einer Sekunde anschließend den verbleibenden Anteil der fünf Workflow-Zähler messen.

## P8ah · Scanbestätigung und Zeitanteil der Workflow-Zähler

Der reguläre Scan `e55bd93a-3948-4fc3-88e9-4c81d8b661eb` vom 30. Dezember 2026 um 05:44 Uhr (MEZ) erfasste in `GenerationEditor.php` die aktiven Nachfolger #46861 (1545:40, zuvor #46787) und #46862 (1597:48, zuvor #46788). Beide behalten Schlüssel #1956. Der Datei-Hash stimmt mit dem Scan überein. Die Vorgänger sind inaktiv. Die Zähler zeigen 20.227 offene und 2.933 abgeschlossene Fundstellen, keine ausstehenden Ersetzungen und keine Quellcodeprobleme.

Auf Stand `6f15c369` umschloss eine temporäre Zeitmessung den Aufruf von `WorkInProgress::tabCounts` in `GenerationEditor::tabCounts`. Nach einem Aufwärmdurchlauf folgten acht Paare aus Neuaufbau und Wiederholung mit isoliertem Array-Cache, warmen Dateiprüfungen, Zielsprache `de` und ohne Benutzerfilter. Die PostgreSQL-Sitzung war schreibgeschützt. Alle 13 Werte blieben gleich.

| PHP-Laufzeit ohne HTTP | Median in ms |
| --- | ---: |
| Neuaufbau aller 13 Zähler | 1.487 |
| Davon fünf Workflow-Zähler | 922 |
| Übrige Zeit je Durchlauf | 559 |
| Wiederholung mit gefülltem Cache | 68 |

Der Median der pro Durchlauf berechneten Anteile beträgt 62,5 %. Bei Cache-Treffern entfiel der Workflow-Aufruf. Die Mediane wurden getrennt berechnet.

Ein einzelner Ausführungsplan mit `EXPLAIN (ANALYZE, BUFFERS)` wies 166 ms für die JIT-Kompilierung aus. In einer separaten schreibgeschützten Transaktion mit `REPEATABLE READ` wurden nur die fünf Zähler nach je einem Aufwärmdurchlauf sechsmal pro Variante in wechselnder Reihenfolge gemessen. Mit `SET LOCAL jit=on` lag der Median bei 917 ms, mit `SET LOCAL jit=off` bei 766 ms. Alle fünf Werte waren identisch. Die Transaktion wurde zurückgerollt. Anwendung und Serverkonfiguration blieben unverändert.

Der gemessene Vorteil von rund 151 ms allein reicht für das Ziel unter einer Sekunde nicht aus. In P8ai den gesamten Neuaufbau und persönliche Filter vergleichen. Vor einer Umsetzung prüfen, wie sich die Wirkung auf genau diese Abfrage begrenzen lässt, auch innerhalb bestehender Transaktionen.

## P8ai · JIT nur für die fünf Workflow-Zähler aussetzen

Am 30. Dezember 2026 auf Stand `3fc8ca20` die bisherige Abfrage mit einer temporären Variante verglichen. Diese führte nur `WorkInProgress::tabCounts` mit `SET LOCAL jit=off` in einer eigenen Transaktion aus und beendete sie nach dem Lesen per Rollback. Die Zeit dafür ist in den Messwerten enthalten. Die übrigen Abfragen liefen mit der ursprünglichen Einstellung.

Die PostgreSQL-Sitzung war schreibgeschützt. Jeder Filter und jede Variante erhielt einen Aufwärmlauf und sechs Messungen mit wechselnder Reihenfolge. Pro Messung wurde der Zähler-Cache neu aufgebaut und sofort erneut abgefragt. Die Dateiprüfungen blieben im isolierten Array-Cache. Die Tabelle zeigt Mediane der PHP-Laufzeit in Millisekunden für `de` ohne HTTP.

| Filter | Fünf Zähler bisher | Fünf ohne JIT | Alle 13 bisher | Alle 13 mit Änderung | Wiederholung bisher / geändert |
| --- | ---: | ---: | ---: | ---: | ---: |
| Alle | 899,3 | 764,3 | 1.439,4 | 1.304,5 | 66,3 / 65,9 |
| Benutzer mit Bearbeitungen | 912,4 | 764,0 | 1.454,2 | 1.300,8 | 67,5 / 66,1 |
| Ohne Treffer | 847,8 | 703,9 | 1.384,8 | 1.245,9 | 67,2 / 66,8 |

Alle 13 Werte stimmten je Filter bei allen 36 gewerteten Paaren aus Neuaufbau und Wiederholung überein. Bei Cache-Treffern entfiel die gemeinsame Abfrage. Alle 535 letzten Bearbeitungen entfielen auf einen Benutzer. Die ID −1 simulierte einen Filter ohne Treffer. „In progress“ war durchgehend leer.

### Transaktionsgrenzen

In einer getrennten schreibgeschützten Sitzung bestanden zwölf Kombinationen aus eigener oder bereits laufender Transaktion, anfänglich ein- oder ausgeschaltetem JIT und drei Ausgängen (Erfolg, SQL-Fehler, PHP-Ausnahme). Innerhalb einer laufenden Transaktion setzte die Variante vor `SET LOCAL` einen Savepoint. Im `finally` folgten `ROLLBACK TO SAVEPOINT` und `RELEASE SAVEPOINT`. Ohne äußere Transaktion wurde die eigene Transaktion zurückgerollt. In allen Fällen blieb die vorherige Einstellung erhalten. Der aufrufende Code konnte seine Transaktion und einen bereits vorhandenen gleichnamigen Savepoint weiterverwenden. Beide Fehler erreichten den Aufrufer.

Für P8aj die Änderung auf die einzelne Leseabfrage begrenzen. Die isolierte PostgreSQL-Integration soll zusätzlich offene Aufgaben mehrerer Benutzer, den Erhalt vorheriger Änderungen in der äußeren Transaktion und die Fehlerpfade prüfen. Auf diesem Datenstand bleibt der Neuaufbau auch mit der Änderung über einer Sekunde. Anwendung und Serverkonfiguration wurden in P8ai nicht geändert.

## P8aj · JIT für die Workflow-Zähler

Workbench 0.26.32 setzt in `WorkInProgress::tabCounts` die PostgreSQL-JIT-Kompilierung ausschließlich für die gemeinsame Leseabfrage der fünf Workflow-Zähler aus. Vor der Abfrage setzt `SET LOCAL jit=off` die Einstellung innerhalb einer eigenen Transaktion oder nach einem Savepoint. Nach dem Lesen und bei Fehlern nimmt die Methode die lokale Änderung per Rollback zurück. In einer laufenden Transaktion bleibt der Aufrufer für alle vorherigen Änderungen zuständig.

Der isolierte PostgreSQL-18-Test `work-in-progress.php` bestand 358 Prüfungen. Die persönlichen Zähler stimmen für zwei Benutzer mit je einer offenen Aufgabe, einen Benutzer ohne Aufgaben und die Gesamtansicht mit ihren Listen überein. Die Prüfungen für Erfolg, SQL-Fehler und PHP-Ausnahme decken beide JIT-Ausgangswerte mit und ohne äußere Transaktion ab. Frühere Schreibzugriffe blieben sichtbar und konnten anschließend durch den Aufrufer zurückgerollt werden.

Direkter Vergleich mit `14bc8f8e` am 30. Dezember 2026 unter denselben Messbedingungen wie P8ai. Die Mediane in Millisekunden enthalten die Transaktionskosten. Während der Messung lief auch die lokale Pest-Prüfung.

| Filter | Fünf bisher | Fünf jetzt | Alle 13 bisher | Alle 13 jetzt | Wiederholung jetzt |
| --- | ---: | ---: | ---: | ---: | ---: |
| Alle | 932,7 | 787,4 | 1.497,7 | 1.346,0 | 68,1 |
| Benutzer mit Bearbeitungen | 940,9 | 790,1 | 1.501,4 | 1.357,0 | 69,0 |
| Ohne Treffer | 872,5 | 729,6 | 1.435,4 | 1.299,9 | 69,5 |

Alle 13 Zähler stimmten je Filter überein. Bei Cache-Treffern entfiel die gemeinsame Abfrage. Das Ziel von unter einer Sekunde beim Neuaufbau bleibt offen. Für P8ak prüfen, wie oft die Abfrage dieselben Publikationspläne in JSONB umwandelt und ihre Kontexte liest. Beim isolierten Vergleich die unterschiedlichen Mengen für die Bearbeitungshistorie, aktuelle Veröffentlichungen je Ziel und die vollständige Veröffentlichungshistorie beibehalten.

## P8ak · Publikationskontexte einmal auswerten

Am 30. Dezember 2026 auf Stand `e9933be1` die bisherige Abfrage und eine temporäre Variante verglichen. Der PostgreSQL-Ausführungsplan ohne Benutzerfilter zeigte 526 Aufrufe von `jsonb_array_elements` für die Bearbeitungshistorie, 525 für die aktuellen Veröffentlichungen und 525 für den Abgleich genehmigter Revisionen mit der Veröffentlichungshistorie. Dieselben 525 abgeschlossenen Läufe gehörten zu allen drei Mengen.

Die Variante liest die Pläne der abgeschlossenen Läufe und der für die Bearbeitung benötigten Läufe in einer materialisierten CTE. Sie extrahiert Verzeichnis, Benutzer und Kontext und kennzeichnet die für die Bearbeitung ausgewählten Läufe. Die drei Verbraucher behalten ihre eigenen Filter. Die Zahl der Aufrufe für diese drei Mengen sank von 1.576 auf 526. Die separate Prüfung offener Publikationen blieb unverändert. In dieser Stichprobe musste sie keinen Kontext auslesen.

### Laufzeiten

Schreibgeschützte PostgreSQL-Sitzung, Zielsprache `de`, isolierter Array-Cache, warme Dateiprüfungen. Nach je einem Aufwärmlauf folgten sechs Messungen pro Variante und Filter mit wechselnder Reihenfolge. Die Tabelle zeigt Mediane der PHP-Laufzeiten in Millisekunden ohne HTTP. Für den Neuaufbau erhielten beide Zähler-Caches jeweils einen neuen Schlüssel.

| Filter | Fünf bisher | Fünf gemeinsam | Alle 13 bisher | Alle 13 gemeinsam | Wiederholung bisher / gemeinsam |
| --- | ---: | ---: | ---: | ---: | ---: |
| Alle | 795,1 | 560,1 | 1.360,3 | 1.130,7 | 68,4 / 68,5 |
| Benutzer mit Bearbeitungen | 798,2 | 561,4 | 1.363,2 | 1.137,8 | 68,1 / 68,6 |
| Ohne Treffer | 732,4 | 490,6 | 1.301,0 | 1.050,7 | 69,3 / 68,2 |

### Gleichheit und Grenzen

Alle 13 Zähler stimmten je Filter überein. Im selben schreibgeschützten Snapshot wurden zusätzlich die sortierten Zeilen einschließlich Duplikaten verglichen. Beide Varianten lieferten je Filter dieselben 1.066 Einträge in `publication_keys`, 1.062 aktuellen Veröffentlichungen, 1.065 historischen Kontextkombinationen aus Revision, Name und Namespace sowie keine unveröffentlichten genehmigten Revisionen. Auch die letzten Bearbeitungen stimmten überein (535 für alle und den einzigen beteiligten Benutzer, null für den Filter ohne Treffer). Die temporäre Variante bestand alle 358 Prüfungen von `work-in-progress.php` in einem eigenen PostgreSQL-18-Cluster.

Für P8al die gemeinsame Auswahl auf den Zählerpfad begrenzen. Aktuelle Veröffentlichungen je Ziel brauchen weiterhin das passende Ereignis und einen skalaren Kontext. Für die Veröffentlichungshistorie zählen alle abgeschlossenen Läufe. Die Bearbeitungshistorie muss auch vorbereitete Läufe berücksichtigen. Diese Unterschiede mit gezielten Testdaten absichern und die getrennte Prüfung offener Läufe beibehalten. Das Ziel unter einer Sekunde bleibt offen.

## P8al · Gemeinsame Publikationskontexte

Workbench 0.26.33 liest die Publikationskontexte für die fünf gemeinsamen Workflow-Zähler einmal in der materialisierten CTE `publication_contexts`. Die persönliche Historie verwendet die für die Bearbeitung ausgewählten Läufe. Für die aktuellen skalaren Veröffentlichungen je Ziel zählt weiterhin das Veröffentlichungsereignis. Der Abgleich genehmigter Revisionen mit der Historie prüft alle abgeschlossenen Läufe auf Revision, vollständigen Namen und Namespace. Offene Publikationen werden separat geprüft. Die eigenständigen Listen behalten ihre eigenen Datenquellen.

### Vergleich mit 0.26.32

Am 30. Dezember 2026 mit `b80152b5` unter den Bedingungen von P8ak verglichen. Je Filter und Variante ein Aufwärmlauf und sechs Messungen in wechselnder Reihenfolge, Zielsprache `de`, isolierter Array-Cache und warme Dateiprüfungen. Mediane in Millisekunden ohne HTTP. Parallel lief die lokale Pest-Prüfung.

| Filter | Fünf bisher | Fünf jetzt | Alle 13 bisher | Alle 13 jetzt | Wiederholung jetzt |
| --- | ---: | ---: | ---: | ---: | ---: |
| Alle | 776,4 | 547,8 | 1.327,4 | 1.103,5 | 67,4 |
| Benutzer mit Bearbeitungen | 777,4 | 543,3 | 1.334,1 | 1.094,8 | 68,6 |
| Ohne Treffer | 719,6 | 484,3 | 1.274,3 | 1.035,3 | 67,9 |

Der Ausführungsplan ohne Filter bestätigt 526 statt 1.576 Aufrufe von `jsonb_array_elements` für die drei Auswertungen. Alle 13 Zähler und die in P8ak verglichenen Zwischenzeilen blieben gleich. Die eigenständige Veröffentlichungsliste lieferte dieselben 1.062 Zeilen. Die Liste zur Veröffentlichung war leer. Alle 535 letzten Bearbeitungen entfielen auf einen Benutzer.

Die isolierten PostgreSQL-Tests bestanden 364 Prüfungen in `work-in-progress.php` und 146 in `generation-editor.php`. Neue Fälle prüfen die persönliche Aufgabe aus einer Vorbereitung, einen abgeschlossenen Lauf ohne Veröffentlichungsereignis sowie einen nicht skalaren Kontext mit Ereignis. Die Zähler werden mit den zugehörigen Listen verglichen.

Bei Cache-Treffern ist das Ziel unter 100 ms erreicht. Für den Neuaufbau fehlen ohne Filter noch rund 104 ms bis zur Sekundengrenze. In P8am die verbleibenden Zeitanteile getrennt messen und prüfen, wo verschiedene Teilabfragen desselben Abrufs erneut Publikationen lesen.

## P8am · Publikationszugriffe beim Neuaufbau

Am 30. Dezember 2026 auf Stand `9f4adf48` mit Workbench 0.26.33 die PHP-Laufzeit ohne HTTP gemessen. Eine temporäre Kopie von `GenerationEditor` erfasste die Teilzeiten. PostgreSQL lief für die Messung schreibgeschützt. Zielsprache war `de` ohne Benutzerfilter. Nach einem Aufwärmlauf folgten acht Paare aus Neuaufbau und direkter Wiederholung mit isoliertem Array-Cache. Die Dateiprüfungen waren aufgewärmt.

| Teil des Neuaufbaus | Median in ms |
| --- | ---: |
| Cache-Schlüssel einschließlich Datei-Hashes | 39,0 |
| Quellcodeprobleme einschließlich Auswahl der veröffentlichten Fundstellen | 170,5 |
| Abschlussprüfung einschließlich Sprachzuständen | 270,0 |
| Anzahl aktiver Fundstellen | 20,4 |
| Fünf Workflow-Zähler | 550,0 |
| Quellcodeverwendung | 1,9 |
| Übrige Cache-Verwaltung | 0,5 |
| Sprachdateizähler | 53,5 |
| Gesamter Neuaufbau | 1.107,5 |
| Wiederholung mit Cache | 68,7 |

Die Mediane sind unabhängig berechnet. Alle 13 Zähler stimmten in allen Durchläufen überein. Die Auswahl der veröffentlichten Fundstellen beanspruchte innerhalb der Quellcodeprüfung 145,2 ms, die Ermittlung der Sprachzustände innerhalb der Abschlussprüfung 232,9 ms.

### Wiederholte Arbeit

Die Ausführungspläne zeigten je 525 Aufrufe von `jsonb_array_elements` für die Publikationspläne in `publishedSourceRows` und `workflowStates`. Die fünf Workflow-Zähler benötigten 526 Aufrufe einschließlich der für die persönliche Bearbeitung benötigten Läufe. Bei gefüllten Caches entfielen alle drei Abfragen. Die eigenständige Auswahl aktueller Veröffentlichungen und die CTE der Workflow-Zähler lieferten im selben Snapshot dieselben 1.062 Zeilen zu 530 Schlüsseln. Verglichen wurden Schlüssel-ID, Sprache, Revision und Arbeitsstatus einschließlich mehrfacher Zeilen.

### Isolierter Kostenvergleich

In einer schreibgeschützten Transaktion mit `REPEATABLE READ` wurden die beiden Abfragen für Fundstellen und Sprachzustände direkt wiederholt. Die Variante lud die vier Spalten einmal, kodierte sie in PHP als JSON (66.844 Bytes) und übergab sie beiden Abfragen per Parameter an `jsonb_to_recordset`. Nach einem Aufwärmlauf folgten acht Messungen in wechselnder Reihenfolge einschließlich PDO-Abruf. Die sortierten Ergebnisse waren in allen Fällen identisch (2.933 Fundstellen und 1.031 Sprachzustände).

| Teilmessung | Bisher in ms | Gemeinsam in ms |
| --- | ---: | ---: |
| Publikationsdaten separat laden und kodieren | entfällt | 133,4 |
| Fundstellen | 145,6 | 12,3 |
| Sprachzustände | 230,8 | 98,9 |
| Beide Abfragen einschließlich Bereitstellung | 376,2 | 244,4 |

Der gemessene Vorteil von rund 132 ms gilt für diese Teilmessung. Die fünf Workflow-Zähler blieben eigenständig. Die Messung belegt noch keine Gesamtlaufzeit unter einer Sekunde.

Für P8an die Variante in einer temporären Kopie über alle 13 Zähler messen. Die Daten nur innerhalb eines Abrufs nach dem Erwerb der jeweiligen Sperren verwenden. Bei ausschließlich fehlenden Quellcodeproblemen die bisherige Einzelabfrage erhalten. Leere und gemischte Ergebnisse, mehrere Veröffentlichungsziele, persönliche Filter, getrennte Cache-Abläufe und den zusätzlichen PHP-Spitzenspeicher prüfen.

## P8an · Vollständiger Neuaufbau mit gemeinsamen Publikationsdaten

Am 30. Dezember 2026 auf Stand `c1c07766` die beiden Abfragewege in einer temporären Kopie von `GenerationEditor` verglichen. Die Variante lädt Schlüssel-ID, Sprache, Revision und Arbeitsstatus einmal nach dem Erwerb der benötigten Cache-Sperren. Sie übergibt die Zeilen als JSON-Parameter an die Fundstellenauswahl und die Ermittlung der Sprachzustände. Die Daten gelten nur für diesen Aufruf. Die fünf Workflow-Zähler bleiben eigenständig.

Schreibgeschützte PostgreSQL-Sitzung, Zielsprache `de`, isolierter Array-Cache und warme Dateiprüfungen. Je Filter und Variante ein Aufwärmlauf und sechs gewertete Durchläufe mit wechselnder Reihenfolge. Jeder Durchlauf umfasste vier Abrufe. Nach dem Neuaufbau und dem direkten Cache-Treffer wurde zuerst nur der Eintrag für Quellcodeprobleme und danach nur der für Tab-Zähler entfernt. Alle 13 Zähler stimmten je Filter in allen 144 gewerteten Abrufen überein.

### PHP-Laufzeit ohne HTTP

Mediane in Millisekunden. In jeder Zelle steht zuerst der bisherige Wert, dann der Wert der Variante.

| Filter | Beide fehlen | Beide vorhanden | Nur Quellcodeprobleme fehlen | Nur Tab-Zähler fehlen |
| --- | ---: | ---: | ---: | ---: |
| Alle | 1.103 / 986 | 67 / 68 | 233 / 240 | 1.038 / 935 |
| Benutzer mit Bearbeitungen | 1.081 / 980 | 68 / 67 | 230 / 234 | 1.031 / 905 |
| Ohne Treffer | 1.036 / 901 | 67 / 68 | 233 / 236 | 993 / 870 |

Die Variante blieb beim vollständigen Neuaufbau in 15 von 18 Messungen unter einer Sekunde. Ohne Filter waren es fünf von sechs (945–1.026 ms), mit Benutzerfilter vier von sechs (928–1.011 ms) und ohne Treffer sechs von sechs (874–940 ms). Alle 535 letzten Bearbeitungen gehörten demselben Benutzer. „In progress“ war leer. Die Messung belegt keine garantierte Antwortzeit unter Last.

### Speicher und Abfragegrenzen

Der zusätzliche PHP-Spitzenspeicher pro Abruf stieg beim Neuaufbau von 6,343 auf 6,409 MiB und bei ausschließlich fehlenden Tab-Zählern von 6,218 auf 6,284 MiB. Bei zwei Cache-Treffern (1,927 MiB) und ausschließlich fehlenden Quellcodeproblemen (4,175 MiB) blieb er gleich. Gemessen wurde der Anstieg gegenüber dem belegten PHP-Speicher unmittelbar vor dem Aufruf.

Beim Neuaufbau der Tab-Zähler sank die Zahl der SQL-Abfragen mit Zugriff auf die Publikationspläne von drei auf zwei. Bei ausschließlich fehlenden Quellcodeproblemen blieb es bei einer direkten Abfrage ohne JSON-Übergabe. Die Zeitspannen beider Varianten überlappten hier. Bei zwei Cache-Treffern entfiel der Zugriff vollständig.

Beide Varianten bestanden je 374 Prüfungen einer temporär erweiterten Fassung von `work-in-progress.php` in getrennten PostgreSQL-18-Clustern. Die protokollierten Ergebnisse waren identisch. Geprüft wurden unter anderem leere Publikationsdaten, gemischte Fundstellen, mehrere Ziele derselben Veröffentlichung, unterschiedliche Benutzer und Änderungen beim Erwerb der Sperre.

Für P8ao die gemeinsame Auswahl auf den Neuaufbau der Tab-Zähler begrenzen. Die eigenständige Quellcodeprüfung und die öffentlichen Methoden für andere Aufrufer unverändert halten. Die Abfragezahlen und die Ergebnisgleichheit dauerhaft testen. Nach Umsetzung erneut prüfen, wie oft die Sekundengrenze eingehalten wird.

## P8ao · Gemeinsame Publikationsdaten im Zählerabruf

Workbench 0.26.34 verwendet beim Neuaufbau der Tab-Zähler dieselbe Auswahl aktueller Veröffentlichungen für die aktiven Fundstellen und deren Sprachzustände. Die Auswahl entsteht nach Erwerb der benötigten Cache-Sperren und gilt nur für diesen Aufruf. Die fünf Workflow-Zähler lesen die Publikationspläne eigenständig. Fehlen ausschließlich die Quellcodeprobleme, bleibt es bei der direkten Abfrage.

Der PostgreSQL-Test `work-in-progress.php` prüft die Zahl der Zugriffe auf Publikationspläne und die Wiederverwendung der Daten in allen vier Cache-Zuständen. Er prüft auch leere Veröffentlichungen, mehrere Zielverzeichnisse für dieselbe Revision und die Übereinstimmung mit der persönlichen Liste. Die beiden isolierten Skripte für Arbeitsliste und Editor bestanden 384 und 146 Prüfungen.

### Messung vor dem nächsten Scan

Am 30. Dezember 2026 mit demselben Verfahren wie in P8an gegen `24c3e94e` gemessen. Beide Varianten lasen denselben aktuellen Quellcode. In `GenerationEditor.php` verschoben sich #46861 von Zeile 1545 auf 1577 und #46862 von 1597 auf 1629. Beim Aufbau der Quellcodeprobleme prüfen beide Varianten deshalb zwei zusätzliche Freigaben. Damit sinkt die Zahl der Abfragen mit Zugriff auf Publikationspläne beim vollständigen Neuaufbau von fünf auf vier, bei bereits vorliegenden Quellcodeproblemen von drei auf zwei.

Mediane der PHP-Laufzeit ohne HTTP in Millisekunden, jeweils bisheriger und neuer Stand. Während der Messung lief auch die isolierte Pest-Prüfung.

| Filter | Beide fehlen | Beide vorhanden | Nur Quellcodeprobleme fehlen | Nur Tab-Zähler fehlen |
| --- | ---: | ---: | ---: | ---: |
| Alle | 1.141 / 1.030 | 69 / 70 | 267 / 268 | 1.064 / 950 |
| Benutzer mit Bearbeitungen | 1.129 / 999 | 69 / 68 | 265 / 267 | 1.094 / 933 |
| Ohne Treffer | 1.096 / 949 | 69 / 70 | 268 / 264 | 1.013 / 885 |

Alle 13 Zähler stimmten je Filter in allen 144 gewerteten Abrufen überein. Alle 535 letzten Bearbeitungen entfielen auf einen Benutzer, „In progress“ war leer. Der zusätzliche PHP-Spitzenspeicher beim Neuaufbau stieg von 6,344 auf 6,410 MiB.

Beim vollständigen Neuaufbau blieben 10 von 18 Abrufen unter einer Sekunde, zuvor keiner. Ohne Filter waren es zwei von sechs. Waren die Quellcodeprobleme bereits im Cache, blieben alle 18 Neuaufbauten der Tab-Zähler unter einer Sekunde. Mit beiden Cache-Einträgen lagen alle Abrufe unter 81 ms.

Für P8ap nach „Run new scan“ die aktuellen Fundstellen und die Bestätigung beider Aufrufe prüfen. Danach die Messreihe ohne parallelen Testlauf wiederholen und die Sekundengrenze erneut bewerten.

## P8ap · Tab-Zähler nach dem regulären Scan

Der reguläre Scan `54e3478d-c106-4616-bcd0-d90526607b81` vom 30. Dezember 2026 bestätigte in `GenerationEditor.php` die Nachfolger #46870 (1577:40 für #46861) und #46871 (1629:48 für #46862). Beide sind aktiv, mit Schlüssel #1956 verknüpft und für den aktuellen Datei-Hash bestätigt. Die Vorgänger sind inaktiv. Quellcodeprobleme und ausstehende Ersetzungen sanken jeweils von zwei auf null, abgeschlossene Fundstellen stiegen von 2.931 auf 2.933.

Vergleich von `24c3e94e` und `87591a79` auf demselben Scanstand nach dem Verfahren aus P8an, ohne parallelen Testlauf. PostgreSQL war für die Messung schreibgeschützt. Je Filter und Variante ein Aufwärmlauf und sechs Messungen in wechselnder Reihenfolge. Die Tabelle zeigt die Mediane der PHP-Laufzeit ohne HTTP in Millisekunden, jeweils vorher und nachher.

| Filter | Beide fehlen | Beide vorhanden | Nur Quellcodeprobleme fehlen | Nur Tab-Zähler fehlen |
| --- | ---: | ---: | ---: | ---: |
| Alle | 1.111 / 952 | 67 / 66 | 231 / 234 | 1.036 / 907 |
| Benutzer mit Bearbeitungen | 1.087 / 958 | 67 / 68 | 231 / 236 | 1.024 / 918 |
| Ohne Treffer | 1.020 / 889 | 67 / 67 | 232 / 232 | 964 / 837 |

Alle 13 Zähler stimmten je Filter in allen 144 Abrufen überein. Beim vollständigen Neuaufbau sank die Zahl der Zugriffe auf Publikationspläne von drei auf zwei. Alle 18 vollständigen Neuaufbauten der neuen Version lagen unter einer Sekunde (874–982 ms), zuvor keiner. Alle 18 direkten Cache-Treffer blieben unter 72 ms. Damit sind beide Zeitziele für diese Stichprobe erreicht.

Fehlten nur die Tab-Zähler, dauerte ein Abruf mit Benutzerfilter 1.089 ms. Die übrigen 17 blieben unter einer Sekunde. Alle 535 letzten Bearbeitungen gehörten einem Benutzer und „In progress“ war leer. Die Messung erlaubt keine Aussage über parallele Zugriffe. Gegenüber P8ao änderten sich sowohl der Scanstand als auch die Testlast.

## P8aq · Findings und Modale nach dem Scan

Am 30. Dezember 2026 auf `09f5d90f` mit Workbench 0.26.34 gemessen. PHP CLI, schreibgeschützte PostgreSQL-Sitzung, Array-Cache, Zielsprache de. Auf einen Aufwärmlauf folgten fünf Messungen je Fall mit wechselnder Reihenfolge der Listen. Ereignisstand und letzte Operation blieben gleich. Die Prüfsummen der Ergebnisse je Fall waren stabil. Die Seiten 1 und 2 hatten weder bei leerer Suche noch bei „Save“ gemeinsame IDs.

### Liste und sichtbare Zeilen

25 Zeilen, ID absteigend, ohne Archiv. Mediane in ms. Die Gesamtzeit umfasst `page`, die Workflow-Zustände aktiver verknüpfter Zeilen und die Shared-Zusammenfassungen gemäß der Auswahl in Livewire. Einzelmediane sind nicht additiv. Die Ziele gelten hier als Vergleichswerte für das Backend.

| Auswahl | Treffer | page | Workflow | Shared | Gesamt | Ziel |
| --- | ---: | ---: | ---: | ---: | ---: | ---: |
| Offen, Seite 1 | 20.227 | 459 | – | 21 | 480 | < 500 |
| Offen, Seite 2 | 20.227 | 460 | – | 20 | 478 | < 300 |
| Offen, Seite 22 | 20.227 | 479 | – | 21 | 506 | < 300 |
| Offen, Save | 333 | 404 | – | 24 | 431 | < 300 |
| Offen, Save, Seite 2 | 333 | 400 | 137 | 25 | 564 | < 300 |
| Offen, nur unzugewiesen | 19.205 | 36 | – | 25 | 61 | < 300 |
| Offen, ID #46850 | 1 | 2 | – | 23 | 26 | < 300 |
| Shared candidates | 12.001 | 168 | – | 25 | 193 | < 300 |
| Aktiv, Seite 1 | 23.160 | 49 | 167 | 26 | 241 | < 300 |
| Aktiv, Seite 22 | 23.160 | 38 | 162 | 27 | 227 | < 300 |

„Offen“ lag beim ersten Aufruf des Prozesses bei 1.621 ms und danach bei 473–515 ms. Vier von fünf gewerteten Aufrufen blieben unter 500 ms. Zum Vergleich mit P8a lag allein `page` bei 459 statt 466 ms, mit „Save“ bei 404 statt 391 ms. Die SQL-Ausführung innerhalb von `sourceCompletion` beanspruchte auf den drei offenen Seiten jeweils 380–383 ms im Median, bei „Save“ 282–288 ms. Auf der zweiten Suchseite kamen sechs verknüpfte Zeilen hinzu. Für P8as die Abschlussmenge bei gleichem Filter über mehrere Seiten vergleichen und deren Aktualität bei Änderungen an Dateien, Scans, Zuordnungen und Veröffentlichungen absichern.

### Daten für die Modale

Mediane in ms. Die drei Spalten messen eigenständige Methoden. Bei Shared / UI candidates wurde nur die erste Seite der Gruppe geladen.

| Finding | inspectForEditor | workflowOverview | sharedFindings |
| --- | ---: | ---: | ---: |
| #46877 ohne Zuordnung | 3 | 361 | 76 |
| #40222 mit Schlüssel #1955 | 19 | 1.340 | 91 |
| #46120 mit Schlüssel #1838 | 13 | 1.333 | 55 |

In drei weiteren Messungen nach dem Aufwärmen beanspruchte die Scanbestätigung in `workflowOverview` für die beiden verknüpften Findings 811–829 ms pro Aufruf. Bei allen drei Findings lud `inspect` die Historie für 175–190 ms, obwohl die Übersicht sie nicht ausgibt. Für P8ar zuerst die Gleichheit der Workflow-Schritte bei aktuellen und früher bestätigten Dateifassungen, fehlenden Bestätigungen und älteren Schemas prüfen. Die Historie muss beim gezielten Aufruf weiter verfügbar sein.

### Offene Messungen

P8x belegte für den Finding-Editor 207–274 ms vom Klick bis zum sichtbaren Inhalt im isolierten Browser. Dieser ältere Wert und die aktuellen PHP-Zeiten messen unterschiedliche Abschnitte. Für die Abnahme fehlen aktuelle Browserzeiten im vollständigen Layout für Listenaufbau, Suche, Seitenwechsel, Editor, Workflow-Status und Shared / UI candidates einschließlich Rendern und Übertragung. Auch die HTTP-Zeiten der Tab-Zähler aus P8x sind nach P8ap noch erneut zu prüfen.

## P8ar · Workflow-Status im isolierten Vergleich

Am 30. Dezember 2026 auf `50d402d1` die bestehende Methode `workflowOverview` mit zwei temporären Varianten verglichen. Die erste lädt den englischen Kontext über `inspectForEditor` ohne Historie. Die zweite prüft zusätzlich bei bereits gesetztem Schlüssel die Kombination aus Finding-ID, Pfad und aktuellem Datei-Hash über die vorhandenen Bestätigungsmethoden der offenen Liste. Die Quellcodevorschau bleibt unverändert.

Schreibgeschützte PostgreSQL-Sitzung, PHP CLI, Zielsprache de, Array-Cache. Je Finding und Variante ein Aufwärmlauf und sechs Messungen mit wechselnder Reihenfolge. Mediane in Millisekunden ohne HTTP und Rendering.

| Finding | Bisher | Ohne Historie | Ohne Historie und mit kompakter Bestätigung |
| --- | ---: | ---: | ---: |
| #46877 ohne Zuordnung | 349 | 158 | 158 |
| #40222 mit Schlüssel #1955 | 1.313 | 1.142 | 338 |
| #46120 mit Schlüssel #1838 | 1.310 | 1.130 | 306 |

Alle 54 gewerteten Aufrufe lieferten je Finding identische vollständige Übersichten einschließlich aller sieben Schritte. In der zweiten Variante lagen alle 18 Zeiten unter 343 ms. Bei den beiden verknüpften Findings sank der Median der SQL-Ausführung für die Bestätigung von 797 bzw. 810 ms auf jeweils unter 0,3 ms. Diese Zahlen gelten für Treffer in der kompakten Tabelle. Die Dauer des historischen Rückgriffs auf großen Beständen bleibt offen.

### Rückgriff und Grenzen

Auf einem separaten PostgreSQL-18-Server stimmten Original und zweite Variante in sieben Fällen überein. Geprüft wurden ein fehlender kompakter Eintrag mit vorhandenem Scannachweis, eine aktuelle Bestätigung, eine unbestätigte Änderung, die anschließend bestätigte neue Fassung sowie die Wiederherstellung der alten Fassung nach neun neueren Scans. Für den älteren Abfrageweg wurden zusätzlich ein Versionsstand 4 und eine nicht verfügbare Bestätigungstabelle simuliert. Die wiederhergestellte Fassung blieb bestätigt und eine weitere Änderung blieb offen. Das war kein vollständiger Test auf einer historischen Installation.

Für P8ar.1 den vorhandenen Weg der offenen Liste gemeinsam nutzen. Ab Schema 5 zuerst die kompakte Bestätigung prüfen. Bei abweichendem oder fehlendem Hash sowie vor Schema 5 die historischen Nachweise berücksichtigen. Den gezielten Abruf der Historie beibehalten. Die Variante ist bisher nur im Versuch aktiv. Die Zeit vom Klick bis zum sichtbaren Modal bleibt Teil der Browserabnahme.

## P8ar.1 · Scanbestätigung im Workflow-Status

Workbench 0.26.35 lädt den Kontext für den Workflow-Status ohne Historie. Der gezielte Historienabruf bleibt verfügbar. Die offene Liste und der Workflow-Status verwenden dieselbe Schema-Prüfung. Bei passendem Bestätigungseintrag genügt der Vergleich von Finding-ID und aktuellem Datei-Hash. Fehlt der Nachweis, werden die letzten acht Scans und bei Bedarf ältere Nachweise für das Finding geprüft. Vor Schema 5 greift direkt dieser historische Weg.

Am 30. Dezember 2026 mit `2d4d52f3` verglichen. Schreibgeschützte PostgreSQL-Sitzung, PHP CLI, Zielsprache de, Array-Cache. Je Finding und Version ein Aufwärmlauf und sechs Messungen in wechselnder Reihenfolge ohne parallelen Testlauf. Die Zeiten umfassen den Backend-Aufruf ohne HTTP und Rendering.

| Finding | Median vorher in ms | Median jetzt in ms | Spanne jetzt in ms |
| --- | ---: | ---: | ---: |
| #46877 ohne Zuordnung | 348 | 161 | 159–164 |
| #40222 mit Schlüssel #1955 | 1.344 | 340 | 337–346 |
| #46120 mit Schlüssel #1838 | 1.334 | 311 | 303–315 |

Alle 36 gewerteten Aufrufe lieferten je Finding identische Übersichten mit allen sieben Schritten. Der Median der SQL-Zeit für die beiden kompakten Bestätigungen lag jeweils unter 0,3 ms. Die Zeit bis zum sichtbaren Modal bleibt separat zu messen.

Bei #46870 und #46871 fehlte die Bestätigung für die geänderte Datei. In einer zweiten Reihe mit parallelem Pest-Lauf sank der Median von 2.643 auf 342 ms und von 2.633 auf 351 ms. Nach einem Aufwärmlauf je Kombination stimmten alle zwölf gewerteten Übersichten mit dem bisherigen Stand überein. Für beide Findings lag je ein Scanbeleg vor. Für lange Historien lässt sich daraus keine Obergrenze ableiten.

Der PostgreSQL-Test `work-in-progress.php` enthält 25 zusätzliche Prüfungen. Sie erfassen den gezielten Historienabruf und die Zugriffe auf Scan-Inventare bei fehlendem Eintrag, aktueller Bestätigung, geänderter Datei, Wiederherstellung nach neun neueren Scans und simuliertem Versionsstand 4. Die beiden isolierten PostgreSQL-Skripte für Arbeitsliste und Editor bestanden 409 und 146 Prüfungen.

Die Änderung in `GenerationEditor.php` ließ #46870 und #46871 an den Positionen 1577:40 und 1629:48. Beide nutzen Schlüssel #1956. Wegen des neuen Datei-Hashes war jeweils nur der Scan-Schritt offen. Quellcodeprobleme und ausstehende Ersetzungen blieben bei null. Für P8ar.2 nach dem regulären Scan die beiden Bestätigungen erneut prüfen.

## P8ar.2 · Prüfung nach dem regulären Scan

Der Scan `d05fc611-0ec4-4bb1-b012-c86615d93506` vom 30. Dezember 2026 um 11:18 Uhr bestätigte #46870 an 1577:40 und #46871 an 1629:48 in `GenerationEditor.php`. Beide sind aktiv, mit #1956 verknüpft und für den aktuellen Datei-Hash bestätigt. Alle sieben Schritte beider Workflow-Übersichten sind erfüllt. Die Zahl der abgeschlossenen Findings stieg wieder auf 2.933. Quellcodeprobleme und ausstehende Ersetzungen blieben bei null.

## P8as · Publikationsdaten bei Suche und Seitenwechsel

Auf `eebccbc0` zwei temporäre Varianten der offenen Liste mit der bisherigen Abfrage verglichen. Beide laden Schlüssel-ID, Sprache, Revision und Arbeitsstatus einmal für die Auswahl veröffentlichter Fundstellen, die Abschlussprüfung und die Statusabfrage der sichtbaren Zeilen. Die zweite Variante verwendet zusätzlich den bestehenden 30-Sekunden-Cache `WorkflowReadCache` für diese vier Felder. Beide prüfen Quellcode, Scanbestätigungen und Sprachdateinachweise pro Abruf erneut. Die fertigen Trefferlisten werden nicht gespeichert.

### Messung am 30. Dezember 2026

Schreibgeschützte PostgreSQL-Sitzung, PHP CLI, Array-Cache, de, 25 Zeilen, ID absteigend, ohne Archiv. Die Zeit umfasst wie in P8aq die Liste, Workflow-Zustände und Shared-Zusammenfassungen. Mediane in ms nach einem Aufwärmlauf und fünf Messungen je Fall und Variante. Die ersten drei Messspalten stammen aus einem Vergleich mit wechselnder Reihenfolge. Die letzte Spalte stammt aus einer zweiten Messreihe mit neuem Cache-Bereich je Abruf einschließlich Pfadliste.

| Offen | Bisher | Gemeinsam je Abruf | Cache-Treffer | Cache leer |
| --- | ---: | ---: | ---: | ---: |
| Seite 1 | 457 | 328 | 212 | 375 |
| Seite 2 | 451 | 329 | 218 | 366 |
| Seite 22 | 458 | 332 | 214 | 371 |
| Save, Seite 1 | 388 | 260 | 141 | 306 |
| Save, Seite 2 | 527 | 266 | 152 | 309 |
| ID #46850 | 18 | 150 | 33 | 182 |

In allen 90 gewerteten Abrufen der ersten Reihe stimmten Trefferzahlen, vollständige Seiten einschließlich Reihenfolge, sichtbare Workflow-Zustände und Shared-Zusammenfassungen je Fall überein. Vor der Pagination war die ausgeschlossene Menge je Filter identisch. Bei leerer Suche waren es 2.933 abgeschlossene Findings auf allen drei Seiten, bei „Save“ 28 auf beiden Seiten. Die sichtbaren Zeilen unterschieden sich erwartungsgemäß. Auf der zweiten Suchseite sank die Statusabfrage für sechs verknüpfte Zeilen von 136 auf 8 ms. Die ID-Suche nach dem unzugewiesenen Finding profitiert vom bisherigen gezielten Zugriff.

Auf einem isolierten PostgreSQL-Server bestätigten neun Fälle mit temporärem Datenbank-Cache dieselben Zeilen, Trefferzahlen, Abschlussentscheidung für das Test-Finding und Workflow-Zustände. Geprüft wurden Erstabruf, Wiederholung, Veröffentlichung in ein weiteres Ziel, gleich große Dateiänderung bei gleicher Änderungszeit, Wiederherstellung, Scan, Zuordnungsereignis, Aufhebung einer Verknüpfung und erneuter Abruf. Änderungen am Quelltext und neue Ereignisse oder Operationen führten zur Neuberechnung. Die Laufzeiten in der Tabelle enthalten keine HTTP- oder Browserzeiten.

### Empfehlung

Für P8as.1 zunächst die gemeinsame Auswertung pro Listenabruf umsetzen. Die Publikationsdaten explizit auf die betreffende Seite und deren sichtbare Zeilen begrenzen. Die bisherigen Wege für ID-Filter, nur unzugewiesene Findings und andere Status beibehalten. Vor der Übernahme weitere Filter, leere Trefferlisten, unterschiedliche Zielsprachen und geänderte Sprachdateien prüfen.

Mit dieser Variante blieben alle zehn Suchabrufe unter 300 ms. Die ungefilterten Seitenwechsel verfehlten das Ziel noch um rund 30 ms. Bei Cache-Treffern erreichten sie es, bei leerem Cache kostete der Aufbau zusätzliche Zeit. Für P8as.2 deshalb die tatsächlichen Cache-Kosten, Ablauf, parallele Änderungen, Testmodus und Trennung der Datenbankgenerationen prüfen. Die Messung rechtfertigt noch keine dauerhafte Zwischenspeicherung.

## P8as.1 · Gemeinsame Publikationsdaten für offene Findings

Workbench 0.26.36 lädt die aktuellen Veröffentlichungen einmal je Abruf von „Offen“ ohne ID-Filter und ohne „Nur unzugewiesen“. Fundstellenauswahl, Abschlussprüfung und Workflow-Zustände der sichtbaren verknüpften Zeilen verwenden dieselben vier Felder aus P8as. Die Daten gelten nur für diesen Aufruf. Der Paginator `FindingPage` liefert die berechneten Zustände an Livewire. Auch ein leeres Ergebnis verhindert eine zweite Abfrage. Bei ID-Suche, anderen Status und „Nur unzugewiesen“ bleibt die bisherige Abfrage erhalten.

### Vergleich vor dem regulären Scan

Am 30. Dezember 2026 mit `596e2f55` verglichen. Beide Versionen lasen denselben aktuellen Quellcode und Datenbestand. Schreibgeschützte PostgreSQL-Sitzung, PHP CLI, de, 25 Zeilen, ID absteigend, ohne Archiv. Ein Aufwärmlauf und fünf Messungen je Fall und Version in wechselnder Reihenfolge ohne parallelen Testlauf. Die Zeiten umfassen Liste, sichtbare Workflow-Zustände und Shared-Zusammenfassungen ohne HTTP und Rendering.

| Auswahl | Treffer | Verknüpfte Zeilen | Median vorher in ms | Median jetzt in ms | Spanne jetzt in ms |
| --- | ---: | ---: | ---: | ---: | ---: |
| Offen, Seite 1 | 20.249 | 14 | 617 | 372 | 355–377 |
| Offen, Seite 2 | 20.249 | 4 | 606 | 345 | 340–358 |
| Offen, Seite 22 | 20.249 | 0 | 457 | 334 | 330–357 |
| Save, Seite 1 | 336 | 3 | 539 | 280 | 275–303 |
| Save, Seite 2 | 336 | 6 | 529 | 274 | 268–292 |
| ID #46850 | 1 | 0 | 17 | 18 | 17–19 |

Die Vergleichswerte für Trefferzahl, Zeilen samt Reihenfolge, Zustände und Shared-Zusammenfassungen stimmten bei allen 60 gewerteten Abrufen überein. Neun von zehn Suchabrufen blieben unter 300 ms. Die ungefilterten Seitenwechsel liegen noch über dem Ziel. Weitere 15 Vergleiche bestätigten Trefferzahl, aktuelle Seite, Zeilen und Zustände unter anderem für Textoptionen, Quellbereiche, andere Sortierung und Zielsprache, leere Trefferlisten, direkte IDs, Archiv und kompakte Liste.

Die beiden isolierten PostgreSQL-Skripte bestanden 427 und 146 Prüfungen. Die zusätzlichen Fälle prüfen die Abfragezahlen, den Wechsel der Zielsprache, unveränderte Direktzugriffe, geschlossene Veröffentlichungen und Änderungen an Quell- und Sprachdateien. Livewire-Tests decken leere und gefüllte Zustände auf der Seite ab.

Vor dem nächsten Scan warteten 20 Fundstellen in `TranslationWorkbench.php` auf die Bestätigung der geänderten Datei. In `GenerationEditor.php` verschoben sich die Aufrufe von #46870 und #46871 nach 1586:40 und 1638:48. Die Workbench zeigte zwei Quellcodeprobleme und 2.911 abgeschlossene Findings. Für P8as.2 nach „Run new scan“ die Zuordnungen und Bestätigungen prüfen und die Messreihe auf der aktualisierten offenen Liste wiederholen.

## P8as.2 · Seitenwechsel mit Datenbank-Cache

Der Scan `7db31386-69cf-4894-8f13-7b3ab0ba87bc` vom 30.12.2026 um 11:58 Uhr erfasste alle 20 verknüpften Fundstellen in `TranslationWorkbench.php` und beide Nachfolger in `GenerationEditor.php`. Aus #46870 wurde #46879 bei 1586:40 und aus #46871 wurde #46880 bei 1638:48. Beide behalten Schlüssel #1956. Bei allen 22 stimmten Bestätigung, Scan-Hash und Datei überein und alle sieben Schritte waren für Deutsch abgeschlossen. Die Workbench zählte 20.227 offene und 2.933 abgeschlossene Findings, keine Quellcodeprobleme und keine ausstehende Ersetzung.

Gemessen wurden Liste, Workflow-Zustände und Shared-Zusammenfassungen für Deutsch ohne Archiv, jeweils fünfmal nach einer Aufwärmrunde in wechselnder Reihenfolge. Die Tabelle zeigt Mediane in Millisekunden ohne Browser und Livewire-Rendering. Die Workbench-Daten wurden schreibgeschützt gelesen. Eine temporäre Editor-Kopie nutzte für die vier Publikationsfelder den `WorkflowReadCache` mit Laravels Datenbanktreiber in einem eigenen PostgreSQL-18-Cluster. Pro Runde wurde ein Testtoken vorgewärmt. Für jeden Neuaufbau gab es ein frisches Token, sodass auch die Pfadliste neu geladen wurde.

| Abruf | Vor P8as.1 | 0.26.36 | Cache-Treffer | Neuaufbau |
|---|---:|---:|---:|---:|
| Offen, Seite 1 | 526 | 400 | 289 | 437 |
| Offen, Seite 2 | 534 | 400 | 283 | 455 |
| Offen, Seite 22 | 528 | 403 | 284 | 446 |
| Save, Seite 1 | 385 | 253 | 139 | 301 |
| Save, Seite 2 | 534 | 267 | 150 | 307 |
| ID #46850 ohne Cache | 18 | 17 | 17 | 17 |

Bei allen 120 gewerteten Abrufen stimmten Trefferzahl, Seite, Zeilenfolge, Workflow-Zustände und Shared-Zusammenfassungen überein. „Save“ lieferte 333 Treffer, davon sechs verknüpfte Zeilen auf Seite 2. Die drei ungefilterten Seiten enthielten keine verknüpften Zeilen. Mit warmem Cache blieben 13 von 15 ungefilterten Abrufen unter 300 ms. Der Neuaufbau kostete gegenüber 0.26.36 rund 37–55 ms zusätzlich. Die Trefferquote im Betrieb ist unbekannt.

### Entscheidung

Die Publikationsdaten bleiben auf einen Abruf begrenzt. Zwei PostgreSQL-Sitzungen mit vereinfachten Tabellen und echtem `WorkflowReadCache` zeigten eine Lücke im Cache-Schlüssel. A schrieb das erste Ereignis, B danach das zweite und schloss zuerst ab. B speicherte ein sichtbares Ereignis im Cache. Nach dem Commit von A waren zwei sichtbar, aber höchste Ereignis-ID und zuletzt abgeschlossene Operation blieben gleich. Der Cache lieferte weiterhin eins. Ein separates Testtoken, ein simulierter Zeitsprung um 31 Sekunden und ein neues Ereignis führten jeweils zur Neuberechnung. Ein isolierter Wechsel der Generations-UUID bei sonst identischen Merkmalen blieb unerkannt. Der Versuch prüft den Cache-Schlüssel. Ob ein konkreter Publikationsablauf diese Reihenfolge zulässt, hängt von seinen Sperren ab.

Für P8as.3 die Kosten des JSON-Auslesens isolieren und `PublishedWorklist::CURRENT_FROM_CONTEXTS` mit zuvor extrahierten Kontexten vergleichen. Auch Aufbaukosten messen und die Ergebnisse nach Änderungen an Namen, Revisionen und Veröffentlichungen mit `CURRENT_PUBLICATIONS` abgleichen.

## P8as.3 · Vorab extrahierte Publikationskontexte

Zwei isolierte Messreihen mit PostgreSQL 18 und `C.UTF-8` ergaben für die vier Felder von `GenerationEditor::currentPublicationsJson()` rund 126 ms Ersparnis je Abruf. Die Messung umfasst SQL und das Abholen der Zeilen über PDO. Die Laufzeit der gesamten Findings-Liste mit dieser Variante ist noch offen.

Je Reihe diente ein schreibgeschützter Snapshot als Referenz. 526 Pläne mit 53.865.009 Zeichen ergaben 1.066 Kontexte und 1.062 Ergebniszeilen. Ein eigener temporärer Cluster enthielt nur die benötigten Daten in vereinfachten Tabellen. Die Vergleichsabfrage nutzte `PublishedWorklist::CURRENT_PUBLICATIONS`. Für die Variante mit `CURRENT_FROM_CONTEXTS` wurden Lauf-ID, Verzeichnis und das JSONB-Objekt `context` einmal je Eintrag aus `plan::jsonb` extrahiert. Der Join über die Lauf-ID las den aktuellen Status. Ereignisreihenfolge, aktive Namen und Revisionen wurden bei jedem Abruf neu ausgewertet.

| Median in ms | Reihe 1 | Reihe 2 |
|---|---:|---:|
| Alle Kontexte aufbauen, Lauf-ID indizieren und ANALYZE ausführen | 133,7 | 133,5 |
| Originalpläne bei jedem Abruf auslesen | 130,8 | 131,2 |
| Vorab extrahierte Kontexte abfragen | 4,8 | 4,7 |

Nach je einer Aufwärmrunde wurden sieben Neuaufbauten und zehn Abrufe pro Variante in wechselnder Reihenfolge gewertet. Die temporäre Kontexttabelle belegte inklusive Index 1.122.304 Byte. Ein einzelner synthetischer Plan mit einem Kontext benötigte für die zusätzliche Extraktion und das Einfügen 0,29 bzw. 0,23 ms. Dauerhafte Speicherung, Protokollierung und Commit-Kosten sind darin nicht enthalten.

Alle 40 gewerteten Ergebnisse stimmten nach Sortierung einschließlich Mehrfachvorkommen für `key_id`, `locale`, `revision` und `working_state` mit der Referenz überein. Beide Abfragen reagierten gleich auf Umbenennung, Rollback, Revisionswechsel und eine neuere Veröffentlichung am selben Ziel. Die zweite Reihe prüfte zusätzlich die Kombinationen aus Laufstatus und Ereignis. Erst `complete` zusammen mit `revisions_published` ließ den neuen Stand erscheinen. Er blieb nach dem Commit sichtbar.

### Grenze und nächster Versuch

Nach absichtlichem Entfernen des neuen Kontexts wich die Variante vom Original ab. Ein bloßer Join kann dann eine ältere Veröffentlichung zeigen. Für P8as.4 im isolierten Cluster die Planidentität und die erwartete Anzahl der Einträge je Lauf prüfen. Eindeutige Positionen je Lauf sollen doppelte Einträge verhindern. Bei fehlendem Nachweis, geändertem Plan oder unvollständiger Menge alle Kontexte dieses Laufs direkt aus dem Plan lesen. Auch leere Pläne, parallele Veröffentlichungen und Rollback prüfen. Anschließend die gesamte Liste aus P8as.2 einschließlich Suche und Direkt-ID vergleichen. Produktivschema und Workbench bleiben bis zur fachlichen Abstimmung unverändert.

## P8as.4 · Vollständigkeit und Rückgriff auf den Originalplan

Der Versuch speicherte pro Lauf eine Zeile mit Lauf-ID als Primärschlüssel, `plan_hash`, Verzeichnis, erwarteter Anzahl und einem JSONB-Array der Kontexte in Originalreihenfolge. Die Position ergibt sich aus dem Array. Beim Aufbau wurde der Hash des Originalplans geprüft. Ein Trigger entfernte die Zeile bei Änderungen an Plan oder Hash. Die zweite Messreihe prüfte zusätzlich bei jedem Abruf die gespeicherte SHA-256-Prüfsumme über Verzeichnis und Array. Nur geprüfte Zeilen mit passender Lauf-ID, Planidentität, Arraytyp und Anzahl wurden verwendet. Für alle übrigen Läufe lieferte derselbe SQL-Befehl ausschließlich die Kontexte aus dem jeweiligen Originalplan.

Beide Versuche verwendeten 526 Pläne und 1.066 Kontexte. Die Publikationsabfrage dauerte ohne Inhaltsprüfung rund 4 ms, mit Inhaltsprüfung rund 7 ms. Der einmalige Aufbau mit Inhaltsprüfung dauerte 194 ms und belegte einschließlich Index 770.048 Byte in einer Tabelle ohne WAL-Protokollierung. Die Kosten einer dauerhaften Speicherung mit Transaktionsprotokoll sind noch offen.

### Listenmessung mit Inhaltsprüfung

| Abruf | 0.26.36, Median in ms | Versuch, Median in ms | Versuch, Spanne in ms |
|---|---:|---:|---:|
| Offen, Seite 1 | 330,2 | 207,2 | 205–208 |
| Offen, Seite 2 | 333,6 | 204,7 | 201–208 |
| Offen, Seite 22 | 331,5 | 202,6 | 200–209 |
| Save, Seite 1 | 257,9 | 135,7 | 132–140 |
| Save, Seite 2 | 266,9 | 144,5 | 140–145 |
| Direkt-ID #46850 | 17,2 | 17,6 | 17–19 |

Gemessen wurden Liste, Workflow-Zustände und Shared-Zusammenfassungen für Deutsch ohne Archiv, fünfmal nach einer Aufwärmrunde in wechselnder Reihenfolge. Die Listenabfragen liefen auf einem schreibgeschützten Snapshot. Eine temporäre Editor-Kopie bezog nur die vier Publikationsfelder aus einem separaten PostgreSQL-18-Cluster mit vereinfachten Tabellen aus demselben Snapshot. Die Direkt-ID behielt ihren bisherigen Abfrageweg. Browser, Livewire-Rendering und der erste kalte Aufruf sind in den Zahlen nicht enthalten.

Bei allen 120 gewerteten Abrufen beider Reihen stimmten Trefferzahl, Seite, Zeilen samt Reihenfolge, Zustände und Shared-Zusammenfassungen mit der jeweiligen Referenz überein. „Offen“ ergab 20.227 Treffer und „Save“ 333. Die drei offenen Seiten enthielten keine verknüpften Zeilen, die zweite Suchseite sechs.

### Fehlerfälle und Umsetzungsvorschlag

Der Vergleich mit der Originalabfrage bestand bei fehlenden, verkürzten, verlängerten und falsch typisierten Daten, abweichendem Hash, Planänderung, Rollback, leerem Plan sowie vollständig leerer Hilfstabelle. Die Inhaltsprüfung erfasste auch eine ausgetauschte Revision bei gleicher Anzahl und ein verändertes Verzeichnis. Eine zweite Sitzung schrieb eine neue Veröffentlichung ohne vorbereitete Kontexte. Vor dem Commit blieb der alte Stand sichtbar, danach lieferte der Rückgriff sofort die neue Revision.

Für P8as.5 nach Abstimmung eine dauerhaft protokollierte Tabelle im isolierten Workbench-Schema prüfen. Vorhandene Pläne beim Upgrade übernehmen und neue Kontexte in der Transaktion des Publikationslaufs anlegen. Den bisherigen Leseweg bei älterem Schema erhalten. Vor einem Einsatz die Pflege bei parallelem Aufbau und Planänderungen, Rollback, Upgrade und wiederholter Ausführung mit echten Workbench-Schreibpfaden prüfen. Anschließend beide Abfragen auf derselben Datenbankverbindung vergleichen. Die Entwicklungsdatenbank wurde nicht migriert.

## P8as.5 · Publikationskontexte in Schema 9

Workbench 0.26.37 speichert je Publikationslauf eine abgeleitete Zeile in `translation_workbench_publication_contexts`. Beim expliziten Upgrade sperrt PostgreSQL Schreibzugriffe auf die Lauf-Tabelle, übernimmt vorhandene Pläne mit passendem SHA-256-Hash und installiert einen Trigger für neue Pläne. Der Trigger läuft in derselben Transaktion wie das Einfügen. Der bestehende Schutz vor Änderungen am Originalplan und seinem Hash bleibt erhalten.

`GenerationEditor::currentPublicationsJson()` nutzt die neue Abfrage für die offene Liste und beim Neuaufbau der Tab-Zähler. Sie prüft pro Lauf Planidentität, Arraytyp, Anzahl und Prüfsumme über Verzeichnis und Inhalte. Fehlt ein gültiger Eintrag, liest sie den gesamten betroffenen Lauf aus dem Originalplan. Status, Publikationsereignisse, Namen und Revisionen stammen weiterhin aus den aktuellen Tabellen. Ältere Schemas verwenden die bisherige Abfrage.

Die isolierten PostgreSQL-Tests prüften Neuinstallation, Upgrades von Version 2 bis 8 mit Katalogvergleich, wiederholtes Upgrade, echte Publikationsvorbereitung, leere Pläne, beschädigte Daten, Sichtbarkeit aus einer zweiten Verbindung und Rollback. `source-replacement.php`, `work-in-progress.php` und `generation-editor.php` bestanden 672, 439 und 146 Prüfungen. Bei einer offenen Veröffentlichung brach der Test das Upgrade über ein kurzes Sperrzeitlimit ab. Schema 8 blieb gültig und beim erneuten Upgrade wurde der inzwischen gespeicherte Plan übernommen. Zusätzlich bestanden alle 1.447 Workbench-Unit-Tests mit 10.267 Assertions.

### Messung und lokale Aktivierung

Auf einer isolierten PostgreSQL-18-Kopie der benötigten Spalten mit vereinfachten Tabellen wurde die SQL-Datei für Schema 9 einschließlich Commit in 232 ms ausgeführt. Die regulär protokollierte Tabelle belegte mit Index 736 KiB für 526 Läufe und 1.066 Kontexte. Die beiden Abfragen der vier Publikationsfelder liefen abwechselnd auf derselben Verbindung. Nach einer Aufwärmrunde lagen die Mediane aus je zehn Abrufen bei 132,6 ms für die Originalpläne und 7,9 ms mit Inhaltsprüfung. Alle 20 Ergebnisse stimmten einschließlich Mehrfachvorkommen mit der schreibgeschützten Referenz überein. Das sind Teilabfragen ohne Schemaprüfung und ohne Rendering.

Die lokale Arbeitsgeneration bleibt bis zur Freigabe auf Schema 8. Für P8as.6 zuerst die Generation mit `php artisan translation-workbench:upgrade-scan-schema` prüfen und dieselben sechs Listenfälle wie in P8as.4 sowie die 13 Tab-Zähler erfassen. Nach Freigabe mit `--apply` aktualisieren, Katalog und Übernahme prüfen, anschließend alle Vergleichswerte mit demselben Datenstand erneut erheben. Ein regulärer Quellcode-Scan führt kein Schema-Upgrade aus.

## P8as.6 · Lokale Aktivierung von Schema 9

Am 30.12.2026 wurde `buergerfrs / current_generation_v2` mit `php artisan translation-workbench:upgrade-scan-schema --apply` von Schema 8 auf 9 aktualisiert. Der Befehl ohne `--apply` bestätigte vor und nach dem Upgrade Version, Manifest und Katalog. Für alle 526 Läufe stimmten Plan-Hash, Verzeichnis, Anzahl, Inhalte und Prüfsumme mit der erneuten Extraktion überein. Die 1.066 Kontexte belegen einschließlich Index 736 KiB. Auch die vier Publikationsfelder ergaben mit und ohne Kontexttabelle dieselbe Ergebnismenge einschließlich Mehrfachvorkommen.

| Abruf | Schema 8, Median in ms | Schema 9, Median in ms |
|---|---:|---:|
| Offen, Seite 1 | 345,6 | 224,4 |
| Offen, Seite 2 | 339,0 | 215,1 |
| Offen, Seite 22 | 347,8 | 214,8 |
| Save, Seite 1 | 267,3 | 145,7 |
| Save, Seite 2 | 274,7 | 147,8 |
| Direkt-ID #46850 | 20,0 | 18,2 |
| Tab-Zähler neu aufbauen | 969,9 | 837,0 |
| Tab-Zähler aus dem Cache | 68,1 | 66,0 |

Je Schema liefen die Listen mit Ziel Deutsch ohne Archiv auf einem schreibgeschützten Snapshot in wechselnder Reihenfolge. Nach einer Aufwärmrunde wurden jeweils fünf Abrufe einschließlich Workflow-Zuständen und Shared-Zusammenfassungen gemessen. Alle 60 gewerteten Ergebnisse stimmten bei Gesamtzahl, Seite, Zeilen und Reihenfolge, Zuständen und Zusammenfassungen überein. Alle 15 gewerteten ungefilterten Abrufe unter Schema 9 blieben unter 245 ms. Der erste Aufruf der offenen Liste je Prozess benötigte dagegen 1.443 ms bzw. 1.189 ms. Das sind Einzelmessungen ohne Livewire-Rendering und Browser.

Für die Zähler wurden je Schema nach einer Aufwärmrunde drei Paare mit frischem Token und anschließendem Wiederabruf im prozesslokalen Array-Cache gemessen. Alle 13 Zähler blieben gleich. Die Workbench zeigte 20.229 offene und 2.931 abgeschlossene Findings. Die Suche nach „Save“ ergab 333 Treffer.

Bereits unter Schema 8 meldeten #46879 und #46880 verschobene Quellpositionen in `GenerationEditor.php`. Beide Meldungen blieben nach dem Upgrade identisch. Die Aufrufe stehen jetzt bei 1589:40 und 1641:48. Für den Vergleich blieb der Scan-Stand unverändert. Nach dem nächsten regulären Scan Zuordnung zu Schlüssel #1956, Bestätigungen und Workflow-Schritte beider Nachfolger prüfen.

## P8as.7 · Erster Listenabruf und Dateinachweise

Der Scan `5d57237b-3e34-44f3-9899-2226ac4c5f19` vom 30.12.2026 um 12:52 Uhr bestätigte die Nachfolger in `GenerationEditor.php`. Aus #46879 wurde #46888 bei 1589:40 und aus #46880 wurde #46889 bei 1641:48. Beide gehören zu Schlüssel #1956. Scan, Bestätigung und Datei-Hash stimmten überein, alle sieben Schritte waren für Deutsch abgeschlossen. Die Workbench zählte 20.227 offene und 2.933 abgeschlossene Findings, keine Quellcodeprobleme und keine ausstehende Ersetzung.

### Was den ersten Aufruf verzögert

Unter Schema 9 wurden die erste offene Seite für Deutsch ohne Archiv, ihre Workflow-Zustände und Shared-Zusammenfassungen gemessen. Die Messung begann vor `page()`, nach dem Start von Laravel und dem Verbindungsaufbau. HTTP, Livewire-Rendering und Browser sind ausgeklammert. Temporär instrumentierte PHP-Klassen lasen pro Prozess einen schreibgeschützten Snapshot. Der Laravel-Datenbank-Cache lief auf einem separaten lokalen PostgreSQL-18-Cluster über Unix-Socket. Die Werte aus P8as.6 verwendeten den schnelleren Array-Cache.

| Zustand, je fünf Abrufe | Cache-Treffer | Quellstellenprüfung gesamt, ms | Liste gesamt, ms |
|---|---:|---:|---:|
| Leerer Cache | 0 / 627 | 983,9 | 1.194,6 |
| Wiederholung im selben Prozess | 627 / 627 | 85,0 | 298,2 |
| Neuer Prozess mit gefülltem Cache | 627 / 627 | 87,6 | 304,5 |
| Neuer Prozess nach simuliertem Ablauf | 0 / 627 | 987,7 | 1.207,4 |

Bei leerem Cache prüfte die Workbench alle 2.933 zugeordneten Fundstellen einzeln. Davon entfielen im Median 396,5 ms auf die Kontextprüfung in Blade und 272,8 ms auf die in PHP. Die Ergebnisse pro Datei werden bei vollständiger Bestätigung 300 Sekunden gespeichert. Ein neuer PHP-Prozess konnte alle 627 Einträge wiederverwenden. Für den Ablaufversuch wurden nur im separaten Testcache die Ablaufzeiten zurückgesetzt.

### Lesen vorhandener Nachweise

Laravels `DatabaseStore::many()` sucht jeden angeforderten Schlüssel mit `firstWhere` in den geladenen Zeilen. Eine zweite Reihe verglich vier Gruppengrößen in wechselnder Reihenfolge bei gefülltem Cache, jeweils mit vier neuen Prozessen. Alle Zeiten sind Mediane.

| Schlüssel pro Abfrage | Abfragen | Cache lesen, ms | Liste gesamt, ms |
|---|---:|---:|---:|
| 627 | 1 | 71,0 | 301,7 |
| 128 | 5 | 19,3 | 245,9 |
| 64 | 10 | 13,7 | 237,5 |
| 32 | 20 | 11,9 | 237,3 |

Bei einem gezielt entfernten Eintrag mit zwei Fundstellen wurden nur diese beiden erneut geprüft. Mit Gruppen zu 64 dauerte die Liste dann 237,6 ms. Über alle 49 Abrufe beider Reihen stimmten die Prüfsummen für Listendaten und verifizierte Fundstellen überein.

Für P8as.8 empfehlen sich lokal Gruppen zu 64. Sie erreichten praktisch dieselbe Listenzeit wie 32 bei halb so vielen Abfragen. Bei höherer Datenbanklatenz können zusätzliche Abfragen teurer sein. Die Änderung würde nur vorhandene Nachweise schneller laden. Für den vollständigen Neuaufbau bleibt separat zu prüfen, ob sich die Arbeit nach einem Scan vorziehen lässt, ohne die Prüfung geänderter Dateien zu umgehen.

## P8as.8 · Dateinachweise in Gruppen lesen

Workbench 0.26.38 begrenzt in `SourceReplacementGroups::verifiedAssignedOccurrences()` ausschließlich die Lesezugriffe auf Laravels `DatabaseStore` auf 64 Schlüssel je Aufruf. Andere Treiber erhalten weiterhin alle Schlüssel auf einmal. Cache-Schlüssel, Datei- und Positionsprüfungen, Rückgabereihenfolge, gemeinsames Schreiben und die Laufzeit von 300 Sekunden bleiben gleich.

### Vergleich mit c25ec290

Vier Durchgänge mit wechselnder Reihenfolge, je Abruf ein neuer PHP-Prozess mit schreibgeschützter Workbench und gemeinsamem isoliertem PostgreSQL-Cache. Gemessen wurden Seite 1 für Deutsch ohne Archiv, Workflow-Zustände und Shared-Zusammenfassungen. Die Zeiten sind Mediane in Millisekunden ohne Laravel-Start, HTTP oder Rendering.

| Abruf | Treffer je Dateigruppe | Bisher | 0.26.38 |
|---|---:|---:|---:|
| Offen, leer | 0 / 627 | 1.206,8 | 1.246,2 |
| Offen, gefüllt | 627 / 627 | 309,1 | 250,6 |
| Offen, ein Eintrag entfernt | 626 / 627 | 310,6 | 253,5 |
| Save nach Offen | 1 / 16 | 205,9 | 209,7 |
| Save wiederholt | 16 / 16 | 149,8 | 161,2 |

Mit 627 Treffern sank die reine Cache-Lesezeit von 72,0 auf 13,6 ms bei zehn statt einer Abfrage. Bei leerem Cache stieg sie von 2,3 auf 4,4 ms. Die übrige Differenz der Gesamtlaufzeit lässt sich aus vier Durchgängen nicht eindeutig zuordnen. Bei „Save“ blieb es bei einem Lesezugriff. Durch den Filter ändern sich die Kandidaten pro Datei und damit die Cache-Schlüssel.

### Vorbereitung nach einem Scan

Ein separater Prozess las im Versuch die aktuellen Publikationsdaten und die zugehörigen aktiven Fundstellen über die bestehende Auswahl für die Tab-Zähler. Anschließend prüfte er sie mit `verifiedAssignedOccurrences()`. Das dauerte bei leerem Cache im Median 1.020 ms für 2.933 Fundstellen. Alle vier folgenden Listenabrufe fanden 627 von 627 Einträgen und brauchten im Median 253 ms. Über alle 44 Listenabrufe beider Versuche stimmten die Prüfsummen je Auswahl überein. Dazu kamen vier Vorbereitungsläufe. Der Versuch verwendete den gespeicherten Stand nach dem Scan und löste keinen neuen Scan aus.

Für P8as.9 bietet sich eine separate Hintergrundaufgabe nach dem Speichern des erfolgreichen Abschlussstatus in `RunWorkbenchScan` an. Nur bei tatsächlich gespeichertem regulärem Scan und passender Arbeitsgeneration starten. Vorschau, geänderte Vorschau, Fehler und Testdaten ausschließen. Doppelte Arbeit bei parallelen Abrufen und Fehler im Hintergrund prüfen. Ein Fehlschlag darf den Scanstatus nicht ändern. Die Liste muss jederzeit auch ohne vorbereitete Einträge funktionieren. Eine längere Gültigkeit würde zusätzlich eine zuverlässige Trennung bei Änderungen der Prüfregeln erfordern.

45 gezielte Pest-Tests mit 271 Assertions, 439 isolierte PostgreSQL-Prüfungen und Pint bestanden. Die neuen Tests prüfen die Grenze bei 64, mehrere Gruppen samt Rest, Teiltreffer und eine geänderte Datei mit Datenbank- und Array-Cache.

## P8as.9 · Dateinachweise nach dem Scan vorbereiten

Workbench 0.26.39 stellt nach dem Speichern des Abschlussstatus und der Freigabe der Workersperre einen eigenen Auftrag auf die Verbindung `background`. Bei bestätigten Vorschauen zählt die gespeicherte Scan-ID. Vorschauen, geänderte Vorschauen und fehlgeschlagene Scans lösen keinen Auftrag aus. Der Auftrag prüft das reguläre Schema, das vollständige Scanziel einschließlich Generation und die ID des letzten abgeschlossenen regulären Scans.

Eine nicht blockierende Sperre pro Scan verhindert parallele Vorbereitungen desselben Laufs. Listen warten nie auf diese Sperre. Treffen sie vor Abschluss ein, können sie dieselben Dateien selbst prüfen. Beide Wege verwenden dieselben Cache-Schlüssel mit Dateihash und Fundstellen sowie unverändert 300 Sekunden Gültigkeit. Ein Fehler beim Einreihen wird gemeldet. Auch bei einem Fehler im Folgeprozess bleibt der gespeicherte Scanstatus erhalten.

49 gezielte Pest-Tests mit 301 Assertions, 442 isolierte PostgreSQL-Prüfungen und Pint bestanden. Ein separater Versuch mit SQLite im Arbeitsspeicher bestätigte den Start zweier aufeinanderfolgender Laravel-Hintergrundprozesse. Für P8as.10 steht die Messung nach einem echten regulären Scan noch aus. Den ersten Abruf möglichst innerhalb der fünf Minuten erfassen und die Ergebnis-IDs mit dem späteren Abruf vergleichen.

## P8as.10 · Dateinachweise nach dem regulären Scan

Der reguläre Scan `e9773dca-3402-4252-9514-be88695c27b2` endete am 30. Dezember 2026 um 13:16:54 Uhr MEZ mit Workbench 0.26.39. Die erste Stichprobe nach 86 Sekunden fand alle 627 Dateigruppen in 265 ms. Die Ablaufzeiten der tatsächlich angefragten Schlüssel zeigen drei Gruppen. Bei 300 Sekunden Gültigkeit waren 320 Einträge schon vor Scanende vorhanden. 306 kamen rund drei Sekunden danach hinzu, ein weiterer rund 21 Sekunden danach. Der Cache protokolliert den schreibenden Prozess nicht. Der Anteil des Hintergrundjobs lässt sich deshalb nicht von parallelen Listenabrufen trennen.

Je Zeitfenster fünf neue PHP-Prozesse, jeweils Seite 1 der offenen Findings für Deutsch ohne Archiv mit Workflow-Zuständen und Shared-Zusammenfassungen. Beide PostgreSQL-Verbindungen waren schreibgeschützt. Die Messung unterdrückte das Löschen und Nachfüllen abgelaufener Einträge, damit jeder Abruf den gleichen Ausgangszustand vorfand. Zeiten in Millisekunden ohne Laravel-Start, HTTP, Rendering und Cache-Schreibkosten. Die Cache-Lesezeit ist in der Listenzeit enthalten.

| Sekunden nach Scanende | Treffer | Liste Median | Liste Min–Max | Cache lesen Median |
|---|---:|---:|---:|---:|
| 103–105 | 627 / 627 | 254,7 | 246,5–261,6 | 14,4 |
| 274–279 | 307 / 627 | 732,9 | 722,6–1.093,8 | 12,8 |
| 332–338 | 0 / 627 | 1.191,4 | 1.179,3–1.202,6 | 5,9 |

Alle 15 Abrufe ergaben 20.227 offene Findings, dieselben 25 IDs in derselben Reihenfolge und dieselbe Prüfsumme über Gesamtzahl, Zeilen, Workflow-Zustände und Shared-Zusammenfassungen. Der vollständige Cache spart hier rund 937 ms. Im Normalbetrieb füllt der erste Abruf fehlende Nachweise wieder auf.

Als nächster Versuch bietet sich an, die Kosten der erneuten Dateiprüfung aufzuschlüsseln. Insbesondere liest `SourceReplacementPreview::inspect()` dieselbe Datei für jede Fundstelle erneut und bestimmt jeweils den Zeilenanfang. Vor Änderungen zunächst isoliert messen, wie viel davon gegenüber der Parserlaufzeit ins Gewicht fällt. Die fünf Minuten Gültigkeit bleiben unverändert.

## P8as.11 · Kosten der Dateiprüfung ohne Cache

Stand `29489b43`, Scan wie in P8as.10. Sechs Paare mit wechselnder Reihenfolge, je Abruf ein neuer PHP-Prozess, schreibgeschützte Workbench und leerer Array-Cache. Gleiche Auswahl wie in P8as.10. Die unveränderte Liste brauchte im Median 1.211,8 ms, die temporär mit Zeitmessung versehenen Kopien 1.210,2 ms. Alle zwölf Abrufe ergaben 20.227 offene Findings, dieselbe Ergebnisprüfsumme wie P8as.10 und identische Dateinachweise für 2.933 Fundstellen in 627 Dateien.

Bei den sechs instrumentierten Abrufen dauerte die Prüfung aller Dateigruppen im Median 970,2 ms. Die vorgelagerte Pfad- und Hashprüfung für die Cache-Schlüssel kostete weitere 13,7 ms. Die Tabelle zeigt Mediane der aufsummierten Zeiten in Millisekunden. Die Spalten werden separat berechnet.

| Arbeit innerhalb der Dateigruppen | Erste Fundstelle je Datei (627) | Weitere Fundstellen (2.306) | Alle |
|---|---:|---:|---:|
| Pfad auflösen | 6,8 | 19,9 | 26,5 |
| Datei lesen und auf leeren Inhalt prüfen | 4,0 | 10,3 | 14,2 |
| Zeilen aufteilen, Byteposition und Ausdruck prüfen | 5,0 | 28,9 | 33,8 |
| Aufrufkontext prüfen, einschließlich Kontext-Hash | 578,9 | 100,8 | 679,3 |
| Einzelnen Ausdruck für die Ersetzung parsen | 29,3 | 21,0 | 50,1 |
| Ergebnis mit Datei-Hash aufbauen | 5,6 | 47,6 | 53,3 |

Innerhalb der Kontextprüfung entfielen 260,8 ms auf die Erkennung der Blade-Bereiche, 255,1 ms auf das Parsen der PHP-Bereiche, 46,0 ms auf deren Tokenisierung, 47,2 ms auf die Auswertung der Syntaxbäume und 52,5 ms auf die Hashberechnung für die Kontextidentität. Diese Zeiten sind in den 679,3 ms enthalten. Die Blade-Bereiche wurden bereits nur einmal je Blade-Datei ermittelt.

Bei den weiteren Fundstellen kosteten Pfadauflösung, Einlesen, Positionsprüfung und die beiden Abschnitte mit Hashberechnung zusammen 153,9 ms. Davon lässt sich nur ein Teil einsparen. Für P8as.12 zunächst in einer temporären Kopie pro Dateigruppe dieselben Bytes, Zeilenanfänge und denselben Hash verwenden. Die einzelne Fundstelle weiterhin vollständig prüfen. Bei zwischenzeitlicher Dateiänderung dürfen keine veralteten Nachweise übernommen werden. Mit dem Original auch bei veränderten Dateien vergleichen. Die Gültigkeitsdauer und die schreibenden Ersetzungspfade bleiben unverändert.

## P8as.12 · Gemeinsame Dateifassung im isolierten Versuch

Stand `ea8f8786`, derselbe Scan und dieselbe offene Liste wie in P8as.11. Acht Vergleichspaare mit wechselnder Reihenfolge, je Abruf ein neuer PHP-Prozess mit leerem Array-Cache und schreibgeschützter Workbench. Nur temporäre Kopien der PHP-Klassen wurden verändert. Gemessen wurde die erste Listenabfrage einschließlich Workflow-Zuständen und Shared-Zusammenfassungen ohne Prozessstart, HTTP oder Rendering.

| Variante | Median | Min–Max | PHP-Spitzenspeicher |
|---|---:|---:|---:|
| Original | 1.167,8 ms | 1.157,0–1.226,8 ms | 87,5 MiB |
| Gemeinsame Dateifassung | 958,3 ms | 928,5–1.066,5 ms | 87,8 MiB |

Alle 16 Abrufe lieferten 20.227 offene Findings, identische Prüfsummen für die erste Seite und identische Cache-Schlüssel und Nachweise für 2.933 Fundstellen in 627 Dateien. Die Variante war in allen acht Paaren schneller. Die Differenz der Mediane betrug 209,5 ms (17,9 %), der Median der paarweisen Einsparungen 220,0 ms.

Die Variante bereitete für Gruppen mit mehreren Fundstellen bei einem Cache-Fehlschlag einmal Dateiinhalt, Zeilenanfänge und SHA-256 vor. Der Kontextvergleich verwendete Pfad und identische Bytes. Jede Fundstelle behielt ihre Positions-, Ausdrucks- und Aufrufprüfung. Am Gruppenende prüfte die Variante den Pfad erneut und verglich die aktuellen Bytes mit dem geprüften Inhalt. Das ersetzt auch die abschließende erneute Dateihashprüfung je Fundstelle. Diese war in den 153,9 ms aus P8as.11 nicht enthalten. Die Messung erfasst alle Änderungen gemeinsam.

### Änderungen zwischen zwei Fundstellen

Temporäre PHP- und Blade-Dateien mit je zwei Aufrufen, CRLF und mehrbyteigen Zeichen lieferten im unveränderten Zustand dieselben Nachweise. Bei vorher geändertem ersten Aufruf oder falscher erster Spalte bestätigten beide Varianten nur den zweiten Aufruf. Nach Wiederherstellung wurden wieder beide Aufrufe bestätigt.

Bei Änderung des ersten Aufrufs, angehängtem Zeilenumbruch oder Entfernen der Datei unmittelbar nach der ersten Einzelprüfung lieferte das Original noch einen Nachweis mit altem Dateihash. Die Variante verwarf die betroffene Gruppe. Keine der beiden Varianten speicherte in diesen Fällen Nachweise im Cache. Die Abschlussprüfung sperrt die Datei nicht gegen spätere Änderungen.

Für P8as.13 vorab abstimmen, ob bei einer während der Prüfung erkannten Änderung die ganze Gruppe bis zum nächsten Abruf unbestätigt bleiben soll. Die Optimierung auf die lesende Gruppenprüfung begrenzen. Einzelvorschauen, schreibende Pfade, Cache-Treffer und die Gültigkeit von 300 Sekunden beibehalten.

## P8as.13 · Gemeinsame Prüfung der Dateinachweise

Workbench 0.26.40 nutzt bei fehlendem Cache-Eintrag und mehreren passenden Fundstellen eine gemeinsame Dateifassung. Die Prüfung vergleicht den SHA-256-Wert mit dem für die Cache-Suche gelesenen Wert und berechnet die Zeilenanfänge einmal. Der Kontextparser vergleicht Pfad und Inhalt direkt. Einzelvorschau und Gruppenprüfung verwenden dieselben Regeln zur Prüfung von Schlüssel, Position, Ausdruck und aktivem Aufruf. Die Gruppe braucht keine einzelnen Ersetzungspläne.

Eine ungültige Position lässt andere bestätigte Fundstellen derselben Fassung bestehen. Nur vollständig bestätigte Gruppen gelangen in den Cache. Vor der Rückgabe prüft die Gruppe den Pfad und liest die Datei erneut. Bei abweichendem Inhalt oder fehlender Datei verwirft sie sämtliche Nachweise dieser Datei für diesen Abruf. Spätere Änderungen bleiben möglich. Einzelvorschauen und Ersetzungen behalten ihre eigene Abschlussprüfung. Cache-Schlüssel, Trefferpfad und 300 Sekunden Gültigkeit bleiben erhalten.

Acht Vergleichspaare gegen `6a694ac0` mit wechselnder Reihenfolge und der Messmethode aus P8as.12. Ohne Cache sank der Median von 1.192,7 auf 908,6 ms (23,8 %). Die neue Fassung war in allen acht Paaren schneller. Der PHP-Spitzenspeicher stieg um rund 0,5 MiB. Alle 16 Abrufe lieferten 20.227 offene Findings, identische Prüfsummen für die erste Seite und dieselben Nachweise für 2.933 Fundstellen in 627 Dateien.

51 gezielte Pest-Tests mit 325 Assertions, 442 isolierte PostgreSQL-Prüfungen zur Arbeitsliste, 672 zur Ersetzung und Pint bestanden. PHP- und Blade-Tests ändern, erweitern und entfernen eine Datei zwischen zwei Fundstellen und prüfen anschließend die Wiederherstellung.

## P8as.14 · Aufwand der Blade-Erkennung

Stand `781b4613`, Scan und offene Liste wie in P8as.13. Die Workbench wurde schreibgeschützt abgefragt. Jeder Abruf lief in einem eigenen PHP-Prozess mit leerem Array-Cache. Nur temporäre Kopien von `CopiedSourceContext` enthielten Messpunkte oder die Vorprüfung.

### Zeit und Mehrfacharbeit

Sechs Durchgänge je Messart ergaben im Median 900,4 ms für die unveränderte Liste. Mit einer Zeitmessung um `blade()` entfielen 252,3 ms auf 591 Blade-Dateien. Die detaillierte Messung erhöhte diesen Wert auf 275,9 ms. Die folgenden Einzelwerte dienen der Einordnung. Sie überlappen sich teilweise, da beispielsweise die Attributprüfung ebenfalls `close()` aufruft.

| Arbeit | Aufrufe je Liste | Median in ms |
|---|---:|---:|
| Öffnungen per regulärem Ausdruck suchen | 591 | 9,0 |
| Bereits erfasste Bereiche prüfen | 66.154 | 76,4 |
| PHP-Blöcke ab `@php` erkennen | 504 | 61,3 |
| Ausdrucksenden und Klammern suchen | 18.909 | 59,6 |
| Komponenten und Attribute auswerten | 43.438 | 34,9 |

Zwei separate Zählläufe ergaben je 5.083.062 Vergleiche in `covered()`. Nur 161 Öffnungen lagen in einem bereits erfassten Bereich. Die zehn aufwendigsten Dateien verursachten 51,7 % der Vergleiche. Bei den 504 PHP-Blöcken tokenisierte die Erkennung 12.353.105 Bytes ab der jeweiligen Öffnung bis zum Dateiende. Bis einschließlich der erkannten `@endphp` waren es 455.703 Bytes. Bei `close()` wiederholten sich dagegen nur 37 Kombinationen aus Startposition und Trennzeichen.

### Versuch mit dem größten bisher erfassten Bereichsende

Die Öffnungen kommen in Quellreihenfolge. Vor jeder Öffnung berücksichtigt die Variante alle seit dem letzten Schritt hinzugekommenen Bereiche. Liegt die Öffnung am größten bisher erfassten Ende oder dahinter, kann kein bisheriger Bereich sie enthalten. Davor bleibt die genaue Prüfung erforderlich, etwa bei Lücken zwischen gebundenen Attributen. Die Reihenfolge der gespeicherten Bereiche bleibt gleich.

In zwei Kontrollläufen lief die Originalprüfung bei jeder Öffnung mit. Die Regel hätte je 65.711 Aufrufe und 5.062.822 Vergleiche (99,6 %) ohne abweichende Entscheidung übersprungen. In sechs weiteren Vergleichspaaren mit wechselnder Reihenfolge war die temporäre Variante jedes Mal schneller.

| Median in ms | Original | Vorprüfung |
|---|---:|---:|
| Blade-Erkennung | 254,6 | 177,2 |
| Offene Liste ohne Cache | 890,6 | 803,6 |

Alle 34 Abrufe lieferten 20.227 offene Findings, identische Prüfsummen für die erste Seite und dieselben Cache-Schlüssel und Nachweise für 2.933 Fundstellen in 627 Dateien. Die Listenzeit sank im Paarvergleich um 9,8 % bezogen auf die Mediane. Ein Effekt bei gefülltem Cache wurde nicht gemessen. Für P8as.15 bietet sich die Vorprüfung an. Die Suche nach `@endphp` bleibt ein eigener Untersuchungspunkt, weil Zeichenketten und Kommentare das Trennzeichen enthalten können.

## P8as.15 · Vorprüfung der Blade-Bereiche

Workbench 0.26.41 merkt sich in `CopiedSourceContext::blade()` für eine Dateifassung das größte Ende aller bisher erfassten Bereiche. Jeder neue Bereich trägt nur einmal zu diesem Maximum bei. Ab dieser Grenze entfällt die Suche in den bisherigen Bereichen. Vor der Grenze prüft `covered()` weiterhin jede Öffnung genau. Damit bleiben auch Ausdrücke in den Lücken zwischen gebundenen Attributen sichtbar.

Acht Vergleichspaare gegen `50096e64` mit wechselnder Reihenfolge, je Abruf ein neuer PHP-Prozess mit leerem Array-Cache und schreibgeschützter Workbench. Wie in P8as.14 wurde die offene Liste einschließlich Workflow-Zuständen und Shared-Zusammenfassungen gemessen. In allen acht Paaren war die neue Fassung schneller. Der Median sank von 931,3 auf 831,7 ms (10,7 %). Alle 16 Abrufe ergaben 20.227 offene Findings, identische Prüfsummen für die erste Seite und dieselben Cache-Schlüssel und Nachweise für 2.933 Fundstellen in 627 Dateien.

Die neuen Regressionstests bestanden vor und nach der Änderung. Sie prüfen gebundene Attribute mit einem normalen Blade-Ausdruck dazwischen, verschachtelte Marker in Zeichenketten und Kommentaren, direkt angrenzende Bereiche sowie Datei- und Inhaltswechsel.

## P8as.16 · Kürzere Suche nach dem PHP-Blockende

Stand `690fe9a2`. Eine temporäre Kopie von `CopiedSourceContext` sucht ab dem Blockanfang die erste Zeichenfolge `@endphp`. Fehlt sie, bleibt der Block wie bisher ohne registriertes Ende. Andernfalls tokenisiert die Variante den Abschnitt bis einschließlich dieser Zeichenfolge. Nur ein freies `@` an der passenden Position gilt wie bisher als Endmarke. Erkennt der Tokenizer dort keine Endmarke und folgen weitere Bytes, wiederholt die Variante die bisherige Prüfung ab Blockanfang bis zum Dateiende. Dadurch bleibt der Kontext etwa bei Kommentaren und Zeichenketten erhalten.

Acht Vergleichspaare mit wechselnder Reihenfolge auf demselben Scan wie P8as.15, schreibgeschützte Workbench und je Abruf ein neuer PHP-Prozess mit leerem Array-Cache. Beide Varianten erfassten Zeit und Grenzen der Blocksuche. Die Bytezahlen zählen den an den Tokenizer übergebenen Quelltext ohne das künstliche PHP-Präfix.

| Messwert je Abruf | Original | Versuch |
|---|---:|---:|
| Verarbeitete Bytes für 504 Blöcke | 12.353.105 | 455.703 |
| Blocksuche im Median | 61,4 ms | 5,2 ms |
| Offene Liste im Median | 848,3 ms | 765,6 ms |

Die Variante war in allen acht Paaren schneller. Die Listenzeit sank um 9,7 % bezogen auf die Mediane. Die gemessene Blocksuche erklärt rund 56 ms der Differenz. Der übrige Zeitgewinn lässt sich der Änderung nicht eindeutig zuordnen. Bei den 504 Blöcken war kein zweiter Durchgang nötig. Alle 16 Abrufe lieferten identische Blockgrenzen, 20.227 offene Findings, dieselbe Prüfsumme der ersten Seite und dieselben Cache-Schlüssel und Nachweise für 2.933 Fundstellen in 627 Dateien.

Zusätzlich stimmten die vollständigen erkannten Bereiche in 1.518 Blade-Dateien unter `resources` und `packages` mit insgesamt 1.551 PHP-Blöcken überein. 42 synthetische Fälle verglichen die Bereiche und prüften die erwarteten Blockzahlen und Endpositionen. Dazu gehörten falsche Endmarken in Zeichenketten, Heredoc, Nowdoc und Kommentaren, verschachtelte Aufrufe, lange und aufeinanderfolgende Blöcke sowie fehlende Endmarken. Anwendungscode und Cache blieben unverändert.

## P8as.17 · Blockenden in Blade-Dateien prüfen

Workbench 0.26.42 prüft in `CopiedSourceContext` zunächst nur den Abschnitt bis einschließlich des ersten möglichen `@endphp`. Liegt die Zeichenfolge etwa in einem Kommentar und folgen weitere Bytes, startet die Tokenisierung erneut am Blockanfang und berücksichtigt den gesamten Dateirest. Ohne gültige Endmarke bleibt der Block unbestätigt. Die Erkennung von Inline-PHP bleibt unverändert.

Acht Vergleichspaare gegen `a498f60b` in wechselnder Reihenfolge, je Abruf ein eigener PHP-Prozess mit leerem Array-Cache und schreibgeschützter Workbench. Wie in P8as.16 wurde die offene Liste einschließlich Workflow-Zuständen und Shared-Zusammenfassungen gemessen. In allen acht Paaren war die neue Fassung schneller. Der Median sank von 826,2 auf 762,0 ms (7,8 %). Alle 16 Abrufe lieferten 20.227 offene Findings, identische Prüfsummen für die erste Seite und dieselben Cache-Schlüssel und Nachweise für 2.933 Fundstellen in 627 Dateien.

Der Vergleich aller erkannten Bereiche mit dem Original ergab in 1.518 Blade-Dateien mit 1.551 PHP-Blöcken und 42 synthetischen Fällen keine Abweichung. Die neuen Regressionstests bestanden vor und nach der Änderung. Sie prüfen aufeinanderfolgende Blöcke, benachbarte Blade-Ausgaben, verschachtelte Aufrufe, Zeichenketten, Heredoc, Nowdoc, Kommentare und fehlende Endmarken.

## P8as.18 · Offene Liste mit Datenbank-Cache

Stand `8d06abe4`, Workbench 0.26.42, Scan `e9773dca-3402-4252-9514-be88695c27b2`. Gemessen wurde Seite 1 der offenen Findings für Deutsch ohne Archiv einschließlich Workflow-Zuständen und Shared-Zusammenfassungen. Die Zeiten umfassen weder den Laravel-Start noch HTTP oder Rendering.

Je acht Paare mit unverändertem Code und mit temporären Messpunkten in wechselnder Reihenfolge. Jeder Abruf lief in einem eigenen PHP-Prozess mit schreibgeschützter Workbench. Ein eigener temporärer PostgreSQL-Server über einen lokalen Unix-Socket diente als Cache. Pro Paar verwendete der erste Abruf ein neues Schlüsselpräfix, der zweite dieselben Einträge. Leer und gefüllt beziehen sich auf die Dateinachweise. Datenbankpuffer und Dateisystem-Cache wurden nicht geleert.

| Median in ms | Leer | Gefüllt |
|---|---:|---:|
| Liste ohne zusätzliche Messpunkte | 765,7 | 242,7 |
| Liste mit Messpunkten | 773,2 | 247,6 |
| Workbench-Abfragen über PDO execute | 189,7 | 193,5 |
| Dateien gruppieren, Hashes und Cache-Schlüssel bilden | 16,9 | 16,5 |
| Cache lesen | 3,5 | 13,3 |
| Fehlende Nachweise prüfen | 526,9 | 0,0 |
| Cache schreiben | 12,6 | 0,0 |
| Übrige Zeit einschließlich Ergebnisaufbereitung | 19,2 | 22,2 |

Die Einzelzeiten sind separat berechnete Mediane der instrumentierten Läufe. Die PDO-Zeit umfasst die Aufrufe von `PDOStatement::execute()` einschließlich Kommunikation mit PostgreSQL. Die Cache-Zeiten enthalten auch die Verarbeitung durch den Laravel-Datenbanktreiber. Alle 32 Abrufe ergaben 20.227 offene Findings, dieselbe Prüfsumme der ersten Seite und identische Inhalte für 627 Cache-Einträge. Die zehn Cache-Lesezugriffe je instrumentiertem Abruf ergaben zuerst 0 und anschließend 627 Treffer. Die Workbench lud jeweils 2.933 Fundstellen zur Prüfung.

Ohne vorbereitete Nachweise dominierte die Dateiprüfung. Bei gefülltem Cache entfielen rund 78 % der gemessenen Listenzeit auf zehn Workbench-Abfragen. Davon beanspruchte allein `readWorkflowStates()` in `completedSourceFindings()` 97,9 ms für 1.031 Ergebniszeilen. Die Abfragen für die Gesamtzahl und die 25 Zeilen der Seite benötigten 22,0 und 23,7 ms, die Kandidatengruppen für die Shared-Zusammenfassungen 16,7 ms.

Für P8as.19 zuerst den Ausführungsplan der Workflow-Abfrage mit den tatsächlichen Parametern prüfen. Die Messung belegt bislang nur die Dauer der gesamten Abfrage. Welchen Anteil die Freigabeprüfung oder die Gruppierung der Sprachwerte hat, ist offen.

## P8as.19 · Ausführungsplan der Workflow-Zustände

Stand `ba5afe01`, PostgreSQL 18.7, Scan wie in P8as.18. Die offene Liste für Deutsch lieferte die tatsächliche Abfrage von `readWorkflowStates()` für `completedSourceFindings()` einschließlich der 514 Finding-IDs und 1.062 Publikationszeilen. Messung in einer schreibgeschützten Transaktion mit konstantem Datenstand, nach einer Aufwärmrunde acht Runden mit wechselnder Reihenfolge. Die regulären Aufrufe lieferten dieselben 1.031 Zeilen in derselben Reihenfolge, alle mit Status `published`. Andere Statusverteilungen wurden hier nicht gemessen.

Die reguläre PDO-Ausführung dauerte im Median 95,4 ms. `EXPLAIN (ANALYZE, BUFFERS, TIMING OFF)` ergab 2,8 ms Planung und 95,6 ms Ausführung. Mit Zeitmessung je Knoten stieg die Ausführungszeit auf 101,7 ms. Je Plan gab es 213.600 Zugriffe auf bereits gepufferte Blöcke, keine nachgeladenen Blöcke und keine temporären Schreibblöcke.

| Planteil | Zeilen bzw. Aufrufe | Median in ms |
|---|---:|---:|
| Publikationsdaten aus JSON lesen | 1.062 Zeilen | 0,2 |
| Sprachwerte gruppieren (`scalar_slots`) | 1.069 Zeilen | 0,7 |
| Freigaben zuordnen | 1.031 Zeilen | 97,4 |
| Verwendungslisten auflösen (`resolved`) | 516 Listen | 91,3 |
| Nachfolger verfolgen (`usage_walk`) | 516 Aufrufe | 46,7 |
| Entfernungen prüfen | 516 Aufrufe | 27,1 |
| Operationsdaten nach Scanzeitpunkt durchsuchen | 47 Aufrufe | 15,7 |

Die Zeiten enthalten untergeordnete Knoten und sind nicht addierbar. Bei wiederholten Aufrufen wurde die gerundete Zeit pro Aufruf mit der Schleifenzahl multipliziert. PostgreSQL schätzte für die Freigabezuordnung eine Zeile und für `resolved` fünf. Ob diese Unterschätzung einen schlechteren Plan verursacht, bleibt offen.

Die gezielte Entfernungsprüfung aus P7j durchlief `translation_workbench_operations` 47 Mal sequenziell. Auf diesen Knoten entfielen 16.699 Pufferzugriffe. Die zeitunabhängige Rückfallprüfung wurde in diesem Lauf nicht benötigt. Die Tabelle enthält 10.911 Operationen, davon 529 vollständige Scans mit 529 verschiedenen Abschlusszeitpunkten. Es existiert nur der Primärschlüssel auf `id`.

Für P8as.20 zuerst einen nicht eindeutigen Index auf `completed_at` mit der Bedingung `kind='complete_rescan'` isoliert messen. Der Index zielt auf die 15,7 ms der sequenziellen Suche. Der rekursive Nachweis der Nachfolger bleibt ein eigener Aufwand. Die Rückfallprüfung bei fehlender zeitlicher Übereinstimmung und die Behandlung mehrerer Scans zum selben Zeitpunkt müssen erhalten bleiben. Die Entwicklungsdatenbank blieb unverändert.

## P8as.20 · Partieller Index für Scanzeitpunkte

Für den Scan aus P8as.19 las eine schreibgeschützte Transaktion die acht beteiligten Tabellen, die Abfrage und ihre Parameter für 514 Findings und 1.062 Publikationszeilen. Eine temporäre PostgreSQL-18.7-Instanz übernahm Spaltentypen, Daten, Primärschlüssel und Indizes. Nach `ANALYZE` stimmten alle 1.031 Zeilen einschließlich ihrer Reihenfolge mit der Originalabfrage überein.

Auf der Kopie kam ein nicht eindeutiger B-Tree auf `translation_workbench_operations (completed_at) WHERE kind='complete_rescan'` mit 32 KiB hinzu. Acht Messpaare wechselten die Reihenfolge der Varianten. Vor jeder Messung lief die Abfrage einmal zum Aufwärmen. Der Indexaufbau lag außerhalb der Messung. Die Tabelle zeigt Mediane für die Abfrage und separat erhobene Werte aus `EXPLAIN (ANALYZE, BUFFERS, TIMING ON)`.

| Messgröße | Ohne zusätzlichen Index | Mit partiellem Index |
| --- | ---: | ---: |
| PDO einschließlich Abruf aller Zeilen | 106,3 ms | 89,2 ms |
| Ausführung mit Planmessung | 130,7 ms | 113,5 ms |
| 47 Suchen nach Scanzeitpunkt | 16,8 ms | ca. 0,05 ms |
| Puffertreffer dieser Suchen | 16.699 | 141 |

PostgreSQL ersetzte alle 47 sequenziellen Suchen durch Indexzugriffe. Die Knotenzeiten beruhen auf gerundeten Mittelwerten je Aufruf. Die Ersparnis von rund 16 % betrifft die einzelne Abfrage auf der Kopie. Ladezeit der Seite und Schreibkosten wurden nicht gemessen.

In allen Varianten lieferten beide Pläne dieselben geordneten Ergebnisse. Drei Änderungen auf der Kopie prüften die Grenzen jeweils mit und ohne erneutes `ANALYZE`.

- Für jeden Scan kam ein zweiter Scan mit gleichem Zeitpunkt und leerer Entfernungsliste hinzu. Der Index blieb in Gebrauch und das Ergebnis unverändert.
- Alle Scanzeitpunkte wurden auf einen fremden Zeitpunkt gesetzt. Die zeitunabhängige Prüfung lief einmal und lieferte das ursprüngliche Ergebnis.
- Ohne `removed` in den Scanbelegen änderten sich die Ergebniswerte trotz gleicher Zeilenzahl. Die Zeit allein genügte damit nicht als Nachweis.

In den letzten beiden Fällen wählte PostgreSQL auch mit Index eine sequenzielle Suche. Die Messung belegt hier die Ergebnisgleichheit, keinen Laufzeitgewinn. Die temporären Instanzen wurden entfernt. Das Entwicklungsschema blieb unverändert. Für P8as.21 empfiehlt sich die Aufnahme des Index über den regulären Schemaweg. Die rekursive Nachfolgerprüfung bleibt separat zu untersuchen.

## P8as.21 · Scanzeitpunkt in Schema 10

Workbench 0.26.43 ergänzt `workbench_complete_rescan_time` über das Schema-Manifest. PostgreSQL wählt den partiellen Index selbst. Der SQL-Text der Workflow-Abfrage bleibt unverändert. Mehrere Scans mit demselben Abschlusszeitpunkt sind zulässig.

Auf temporären PostgreSQL-Instanzen prüfte `source-replacement.php` den Neuaufbau und die Upgrades von Version 2 bis 9. Die Kataloge entsprachen jeweils dem Neuaufbau. Ein erneutes Upgrade änderte nichts. Die Prüfung umfasst Indexspalte, Bedingung, Gültigkeit und fehlende Eindeutigkeitsvorgabe sowie den Vergleich von Findings, Workflow-Zuständen und Zählern. `work-in-progress.php` prüfte unter anderem gleichzeitige Scans, abweichende Zeitpunkte, ungültige Entfernungsbelege und große Gruppen.

Die schreibgeschützte lokale Katalogprüfung bestätigte Schema 9. Vor dem expliziten Upgrade eine Schreibpause einplanen, da der Indexaufbau Schreibzugriffe auf die Operationstabelle blockiert. Für P8as.22 denselben Scanstand und dieselben Filter vor und nach dem Upgrade verwenden. Den Effekt auf die Listenzeit getrennt von der Workflow-Abfrage messen.

## P8as.22 · Lokale Aktivierung von Schema 10

Das explizite Upgrade der lokalen Arbeitsgeneration `current_generation_v2` von Version 9 auf 10 ist abgeschlossen. Die anschließende schreibgeschützte Prüfung bestätigte Manifest und Katalog. Der gültige, einsatzbereite Index `workbench_complete_rescan_time` belegt 32 KiB.

Vor und nach dem Upgrade lief dieselbe Messreihe auf Scan `e9773dca-3402-4252-9514-be88695c27b2`. Je Schema folgten auf einen Aufwärmlauf zwölf PHP-Prozesse mit jeweils einer schreibgeschützten Transaktion. Jeder Prozess lud die erste offene Seite für `de` ohne Suche und Archiv zweimal einschließlich Workflow-Zuständen und Shared-Zusammenfassungen. Leer und gefüllt beziehen sich auf den prozesslokalen Array-Cache. Die Messung umfasst weder HTTP noch die Darstellung im Browser.

| Median | Schema 9 | Schema 10 |
| --- | ---: | ---: |
| Liste mit leerem Cache | 751,1 ms | 727,2 ms |
| Liste mit gefülltem Cache | 214,1 ms | 188,9 ms |
| Separat ausgeführte Workflow-Abfrage mit Abruf aller Zeilen | 96,3 ms | 80,1 ms |
| 47 Suchen nach Scanzeitpunkt im Ausführungsplan | 15,6 ms | ca. 0,05 ms |
| Puffertreffer der 47 Suchen | 16.699 | 141 |

Die Abfragezeit sank um rund 17 %. In allen zwölf Plänen ersetzte der Index die sequenziellen Suchen. Die Knotenzeiten aus `EXPLAIN (ANALYZE, BUFFERS, TIMING ON)` sind wegen der Rundung je Schleife Näherungen. Der zeitunabhängige Rückfall war in dieser Stichprobe nie nötig. Die Listenmessungen erfolgten nacheinander. Ihre Differenz lässt sich daher nicht vollständig dem Index zuschreiben.

Die Vergleichsprüfsummen für SQL, Parameter und alle 1.031 geordneten Workflow-Zeilen zu 514 Findings stimmten überein. Das galt auch für die 20.227 Treffer als Gesamtzahl, die 25 Zeilen der ersten Seite, ihre Zustände und Shared-Zusammenfassungen. Ein neuer Scan war nicht erforderlich. P8as.23 untersucht den verbleibenden Aufwand von `usage_walk` aus P8as.19.

## P8as.23 · Rekursive Nachfolgerprüfung

Auf Schema 10 mit dem Scan aus P8as.22 lieferte die offene Liste für `de` wieder 514 Finding-IDs für die Workflow-Abfrage. In einer schreibgeschützten PostgreSQL-Transaktion wurden das Original und drei Versuchsabfragen nach einem Aufwärmdurchgang je zwölfmal in wechselnder Folge ausgeführt. Die Gesamtzeit umfasst Vorbereitung und Abruf aller Ergebniszeilen. Die Zeiten der Rekursion stammen aus separaten Messungen mit `EXPLAIN (ANALYZE, BUFFERS, TIMING ON)`.

| Variante | Abfrage im Median | Rekursion im Median | Puffertreffer der Rekursion |
| --- | ---: | ---: | ---: |
| Original | 79,6 ms | 47,5 ms | 120.311 |
| Erste Zuordnung direkt lesen | 75,2 ms | 41,3 ms | 105.566 |
| Schlüssel und Gültigkeitsende weitergeben | 74,9 ms | 41,3 ms | 99.420 |
| Beide Änderungen | 70,9 ms | 36,6 ms | 84.675 |

Für 516 verschiedene Kombinationen aus Schlüssel und Verwendungsliste benötigte die Startmenge mit 2.914 Zuordnungen rund 6,7 ms. Auf die 5.068 Übergänge entfielen im Original rund 40,3 ms. Darunter waren 2.876 Übergänge aus 190 vollständigen Scans, 2.163 aus 1.421 Quellcode-Ersetzungen und 29 aus 29 Positionsentscheidungen. Die Operationstabelle wurde 5.068-mal über den Primärschlüssel gelesen (15.204 Puffertreffer), der Verschiebungsindex 2.876-mal (5.818 Puffertreffer). Die zugehörigen Indexknoten lagen bei rund 5,1 und 2,9 ms. Die JSON-Prüfungen sind Teil der Join-Bedingungen. Ihre Zeit ist nicht separat ausgewiesen. Knotenzeiten sind wegen gerundeter Werte pro Schleife Näherungen und nicht addierbar.

- Die direkte Suche liest pro Nachfolger über `workbench_finding_link_history` die Zeile mit der kleinsten Zuordnungs-ID mittels `JOIN LATERAL` und `ORDER BY id LIMIT 1`. Erst danach prüft sie Schlüssel und Beginn der Gültigkeit. Ein späterer passender Link darf eine unpassende Erstzuordnung nicht ersetzen.
- Die zweite Variante übernimmt `key_id` und `valid_to` aus der bereits gelesenen Zuordnung in `usage_walk`. Damit entfallen 5.068 erneute Zugriffe auf `old_link`. PostgreSQL suchte nur noch für 5.115 beendete Zuordnungen nach Nachfolgern statt für alle 7.982 Einträge. Die Anzahl der Belegprüfungen blieb gleich.

Alle Varianten lieferten dieselben 7.982 nach Schlüssel, Verwendungsliste, Zuordnung und Finding sortierten Zeilen der Rekursion und dieselben 1.031 geordneten Workflow-Zeilen. Die kombinierte Variante sparte in dieser Abfrage rund 11 %. Die Messung gilt für den vorliegenden Datenstand und umfasst keine Seitenlaufzeit. Produktcode und Schema blieben unverändert.

Für P8as.24 die Kombination in `ReviewUsageContinuity` für die Pfade mit und ohne Verschiebungsindex prüfen. Insbesondere spätere Neuzuordnungen, abweichende Zeitpunkte, fehlende Belege, mehrstufige Ketten und die Einschränkung auf Workflow-Batches testen. Ergebnisse und Laufzeiten der offenen Liste sowie der Tab-Zähler vergleichen.

## P8as.24 · Erste Zuordnung und Gültigkeit in der Rekursion

Workbench 0.26.44 übernimmt beide Änderungen aus P8as.23 in `ReviewUsageContinuity`. Die Rekursion führt Schlüssel und Gültigkeitsende bei jedem Übergang mit. Die Nachfolgersuche liest zuerst die Zuordnung mit der kleinsten ID und prüft erst dann Schlüssel und Anfangszeitpunkt. Die Belegprüfung mit und ohne Verschiebungsindex sowie die Einschränkung auf Workflow-Batches bleiben erhalten. Schema 10 bleibt unverändert.

Der Integrationstest `work-in-progress.php` verfolgt zwei Ersetzungen mit verschiedenen Übergangszeitpunkten. Beide Belegpfade erreichen dieselbe aktive Zuordnung. Eine falsche Erstzuordnung mit später passendem Schlüssel in derselben Transaktion, ein verspäteter Beginn und jeweils ein fehlender Workflow-Batch verhindern die Übernahme. Die isolierten PostgreSQL-Prüfungen für Arbeitslisten, Quellcode-Ersetzung, Editor und Positionsentscheidungen bestanden mit zusammen 1.313 Prüfungen.

Auf Scan `e9773dca-3402-4252-9514-be88695c27b2` wurden alte und neue Klasse schreibgeschützt paarweise mit wechselnder Reihenfolge verglichen. Nach einem Aufwärmpaar folgten zwölf Paare mit je einem eigenen PHP-Prozess pro Variante. Die Liste umfasst die erste offene Seite für `de` ohne Archiv, einschließlich Workflow-Zuständen und Shared-Zusammenfassungen. Der prozesslokale Array-Cache war beim ersten Abruf leer und beim zweiten gefüllt. Die Tab-Zähler wurden anschließend einmal pro Prozess ohne Benutzerfilter ermittelt. Parallel lief die Unit-Suite. Für den Vergleich gelten die Mediane innerhalb dieser Messreihe.

| Messgröße | 0.26.43 | 0.26.44 | Schnellere Paare für 0.26.44 |
| --- | ---: | ---: | ---: |
| Liste mit leerem Cache | 816,0 ms | 803,9 ms | 10 von 12 |
| Liste mit gefülltem Cache | 231,8 ms | 219,5 ms | 10 von 12 |
| Separate Workflow-Abfrage einschließlich Abruf | 86,4 ms | 76,8 ms | 12 von 12 |
| 13 Tab-Zähler | 868,5 ms | 839,8 ms | 12 von 12 |

Alle 7.982 sortierten Rekursionszeilen und 1.031 geordneten Workflow-Ergebnisse stimmten überein. Die Gesamtzahl von 20.227 Findings, die 25 Zeilen der ersten Seite mit ihren Zuständen und Zusammenfassungen sowie alle Tab-Zähler blieben gleich. Die Abfrage sparte rund 11 %, die Liste mit gefülltem Cache rund 5 %. Für P8as.25 die verbleibenden Zugriffe auf die Zuordnungstabelle am Ende der Rekursion getrennt prüfen.

## P8as.25 · Gültigkeitsende bei aktiven und entfernten Verwendungen

Auf Schema 10 mit Workbench 0.26.44 und Scan `e9773dca-3402-4252-9514-be88695c27b2` wurde die Workflow-Abfrage der ersten offenen Seite für `de` ohne Filter und mit der Suche nach „Save“ untersucht. Pro Filter liefen fünf Varianten in einer schreibgeschützten Transaktion mit je einem Aufwärmdurchgang und 20 Messungen in wechselnder Reihenfolge. Die Mediane enthalten Vorbereitung und Abruf aller Zeilen. Die Puffertreffer stammen aus separaten Ausführungsplänen für die Auflösung der Verwendungslisten einschließlich Rekursion.

| Gültigkeitsende aus `usage_walk` verwenden | Offen (ms) | Puffertreffer offen | Save (ms) | Puffertreffer Save |
| --- | ---: | ---: | ---: | ---: |
| Bisherige Abfrage | 70,41 | 142.467 | 8,61 | 4.437 |
| Nur für aktive Verwendungen | 64,32 | 118.338 | 8,31 | 3.753 |
| Nur für entfernte Verwendungen | 69,73 | 142.326 | 8,55 | 4.431 |
| Für beide Prüfungen | 64,84 | 118.197 | 8,47 | 3.747 |
| Beide Prüfungen und frühe Eingrenzung auf beendete Zuordnungen | 63,74 | 109.596 | 8,28 | 3.669 |

Bei aktiven Verwendungen ersetzt `w.valid_to IS NULL` die erneute Suche nach der Zuordnung. Ohne Suchfilter entfielen 7.982 Indexzugriffe mit 24.129 Puffertreffern. Die Prüfung des aktiven Finding-Status blieb erhalten.

Bei Entfernungen ersetzte `f.retired_at=retired.valid_to` allein nur 47 Zugriffe. Erst das zusätzliche `retired.valid_to IS NOT NULL` reduzierte die Zahl der geprüften Findings von 7.982 auf 5.115. Die 2.867 offenen Zuordnungen konnten vor der Suche ausgeschlossen werden. Status, Zeitgleichheit, zulässige Gründe und der Nachweis der entfernten ID blieben erforderlich.

Die letzte Variante war in 18 von 20 Durchgängen ohne Filter und 14 von 20 mit „Save“ schneller als das Original. Ohne Filter sank die Abfragezeit im Median um rund 9,5 %. Bei „Save“ lag der Unterschied unter 0,4 ms. Alle Varianten lieferten dieselben 516 bzw. 20 aufgelösten Verwendungslisten und 1.031 bzw. 41 geordneten Workflow-Zeilen. Die Laufzeit der gesamten Seite wurde nicht gemessen.

Produktcode und Schema blieben unverändert. Für P8as.26 die letzte Variante in beiden Belegpfaden prüfen. Insbesondere beendete Links an aktiven Findings, offene Links an archivierten Findings, abweichende Zeitpunkte sowie fehlende und doppelte Entfernungsbelege abdecken.

## P8as.26 · Gültigkeitsende aus der Nachfolgerprüfung übernehmen

Workbench 0.26.45 verwendet in `ReviewUsageContinuity` das Gültigkeitsende der jeweiligen Zuordnung aus `usage_walk`. Damit entfallen zwei erneute Zugriffe auf die Zuordnungstabelle. Aktiv zählt eine Verwendung nur bei aktivem Finding und offener Zuordnung. Für eine Entfernung kommen nur beendete Zuordnungen infrage. Archivierungszeitpunkt und Gültigkeitsende müssen übereinstimmen. Zulässiger Grund und Entfernungsbeleg bleiben erforderlich.

Der Integrationstest vergleicht die Auflösung mit und ohne Verschiebungsindex. Ein Entfernungsbeleg genügt weder bei einem aktiven Finding mit beendeter Zuordnung noch bei einem archivierten Finding mit offener Zuordnung oder abweichendem Endzeitpunkt. Fehlende, ungültige und wiederholte Belege sind in beiden Pfaden geprüft. Die vier isolierten PostgreSQL-Läufe für Arbeitslisten, Quellcode-Ersetzung, Editor und Positionsentscheidungen bestanden mit 1.333 Prüfungen.

Auf Schema 10 und Scan `e9773dca-3402-4252-9514-be88695c27b2` folgten auf ein Aufwärmpaar zwölf Messpaare mit wechselnder Reihenfolge und eigenem PHP-Prozess je Variante. Die schreibgeschützte Messung umfasste die erste offene Seite für `de` ohne Archiv, einschließlich Workflow-Zuständen und Shared-Zusammenfassungen. Der Array-Cache war beim ersten Abruf leer und beim zweiten gefüllt. Danach folgten die Tab-Zähler ohne Benutzerfilter und die Suche nach „Save“. Die Workflow-Abfragen wurden zusätzlich separat einschließlich Ergebnisabruf gemessen. Die Unit-Suite lief parallel.

| Median in ms | 0.26.44 | 0.26.45 | Schnellere Paare für 0.26.45 |
| --- | ---: | ---: | ---: |
| Liste mit leerem Cache | 775,0 | 766,3 | 7 von 12 |
| Liste mit gefülltem Cache | 212,9 | 207,6 | 8 von 12 |
| Workflow-Abfrage ohne Filter | 72,7 | 65,5 | 12 von 12 |
| 13 Tab-Zähler | 804,3 | 778,5 | 10 von 12 |
| Liste mit „Save“ | 209,2 | 209,4 | 7 von 12 |
| Workflow-Abfrage mit „Save“ | 9,15 | 8,96 | 9 von 12 |

Die Workflow-Abfrage ohne Filter benötigte rund 9,9 % weniger Zeit. Bei der gesamten Liste war der Unterschied kleiner, mit „Save“ praktisch null. Die Puffertreffer für die Auflösung der Verwendungslisten sanken ohne Filter von 142.467 auf 109.596 und mit „Save“ von 4.437 auf 3.669. Die 516 bzw. 20 Verwendungslisten, 1.031 bzw. 41 Workflow-Zeilen, Trefferzahlen (20.227 bzw. 333), ersten Seiten und alle Tab-Zähler stimmten überein.

Für P8as.27 die getrennten Abfragen von Gesamtzahl und Seiteninhalt in `GenerationEditor::page()` untersuchen. P8as.18 maß dafür zusammen rund 46 ms. Eine gemeinsame Auswahl muss auch bei einem Offset hinter dem letzten Treffer die korrekte Gesamtzahl liefern.

## P8as.27 · Gesamtzahl und Seiteninhalt der offenen Findings

Auf Schema 10 mit Workbench 0.26.45 und Scan `e9773dca-3402-4252-9514-be88695c27b2` wurden die beiden SQL-Abfragen aus `GenerationEditor::page()` samt Parametern für „Offen“ und Zielsprache `de` schreibgeschützt verglichen. Für die erste Seite las PostgreSQL zweimal die Findings, Quelldateien, aktiven Zuordnungen und Schlüsselnamen. Beide Pläne werteten auch die 2.933 ausgeschlossenen IDs aus. Allein die Zählung dauerte im Median 23,46 ms, bei „Save“ 47,31 ms.

Nach einem Aufwärmdurchgang folgten pro Fall zwölf Durchgänge in wechselnder Reihenfolge. Die Mediane in ms umfassen nur Zählung und Seitenabfrage einschließlich Vorbereitung, Abruf und gegebenenfalls Rückfall. Dateiprüfung, Workflow, verschachtelte Findings, Shared-Zusammenfassungen und Darstellung liegen außerhalb der Messung.

| Fall, absteigend, 25 pro Seite | Getrennt | Schmale CTE | ID-Array | Fensterfunktion |
| --- | ---: | ---: | ---: | ---: |
| Offen, Seite 1 | 50,65 | 26,21 | 25,43 | 35,32 |
| Offen, Seite 22 | 40,35 | 21,37 | 19,42 | 30,14 |
| Save, Seite 1 | 95,51 | 48,29 | 48,73 | 48,31 |
| Save, Seite 2 | 94,89 | 47,81 | 48,13 | 48,05 |
| Offen, Seite 99.999 angefordert | 71,63 | 21,30 | 19,21 | 134,12 |
| Keine Suchtreffer, Seite 2 angefordert | 91,75 | 46,41 | 47,12 | 92,36 |
| Nach Quelldatei | 39,49 | 23,22 | 25,85 | 31,43 |
| Nach Schlüssel | 37,97 | 21,08 | 23,05 | 29,87 |
| Eine Finding-ID mit Treffer | 0,79 | 0,84 | 0,88 | 0,44 |
| Eine Finding-ID ohne Treffer | 0,69 | 0,76 | 0,79 | 0,38 |

- Die materialisierte CTE speichert ID und benötigte Sortierspalten der gefilterten Treffer einmal. Die Zählung liefert die Grenze für den Offset. Bei null Treffern gilt Seite 1, sonst ist der größte Offset `((total - 1) / perPage) * perPage` mit Ganzzahldivision. Nur die ausgewählten IDs erhalten anschließend die vollständigen Details. Die äußere Abfrage wiederholt die Sortierung einschließlich NULL-Reihenfolge und ID als letztem Kriterium.
- `array_agg` sammelt alle IDs in sortierter Reihenfolge und entnimmt daraus den Seitenausschnitt. Das war bei ID-Sortierung etwas schneller, erfordert aber das vollständige sortierte Array und war bei Quelle und Schlüssel langsamer als die CTE.
- `count(*) OVER ()` zählt auf den vollständigen Zeilen. Auf der ersten offenen Seite schrieb PostgreSQL 1.000 temporäre Blöcke. Bei leerer Folgeseite fehlte die Gesamtzahl. Der Versuch zählte dann separat und lud bei Bedarf die letzte Seite nach.

Alle Varianten stimmten in Gesamtzahl, vollständigen SQL-Zeilen und Reihenfolge überein. Zwölf absteigende Fälle umfassten zusätzlich Ausdruck und vorgeschlagenen Schlüssel mit „Save“. Fünf aufsteigende Kontrollfälle mit vier Durchgängen deckten alle Sortierungen und die Seitengrößen 10, 25, 50 und 100 ab. Von 20.227 offenen Findings blieben auf Seite 810 zwei Zeilen. Von 333 Treffern für „Save“ blieben bei zehn pro Seite auf Seite 34 drei Zeilen.

Für P8as.28 empfiehlt sich die schmale CTE. Sie spart auf Seite 1 ohne Filter 48 % und bei „Save“ 49 % der beiden Abfragen. Die Suche nach einer einzelnen ID liegt mit beiden Ansätzen unter 1 ms. Dafür rechtfertigt die Messung keinen zusätzlichen Sonderweg. Bei aufsteigender Sortierung nach vorgeschlagenem Schlüssel schrieb auch die CTE 448 temporäre Blöcke. Diesen Fall beim Vergleich der gesamten Liste erneut prüfen. Kompaktansichten und weitere Status waren nicht Teil des Versuchs. Produktcode und Schema blieben unverändert.

## P8as.28 · Gemeinsame Auswahl der offenen Findings

Workbench 0.26.46 ermittelt in `GenerationEditor::page()` für den Status `open` die passenden IDs und Sortierspalten einmal. Aus dieser Menge berechnet PostgreSQL Gesamtzahl und Seitenindex. Es begrenzt den Seitenindex vor der Multiplikation mit der Seitengröße und lädt die Details der ausgewählten IDs in der gleichen Sortierung. Bei null Treffern bleibt Seite 1 ausgewählt. Die internen Felder für Gesamtzahl und Seitenindex bleiben außerhalb der zurückgegebenen Finding-Daten. Die übrigen Status verwenden weiterhin getrennte Abfragen.

Der isolierte Editortest verglich bei 30 unveröffentlichten Findings alle fünf Sortierungen in beiden Richtungen mit der aktiven Liste. Geprüft wurden Seitenanfang, Folgeseite, übergroße Anforderungen bis `PHP_INT_MAX`, vollständige und angebrochene letzte Seiten, leere Trefferlisten, Einzel-ID und exakter Schlüssel. Die vier PostgreSQL-Integrationstests für Editor, Arbeitslisten, Quellcode-Ersetzung und Positionsentscheidungen bestanden mit 1.367 Prüfungen.

Auf Schema 10 mit Scan `e9773dca-3402-4252-9514-be88695c27b2` liefen nach einem Aufwärmpaar zwölf schreibgeschützte Messpaare mit wechselnder Reihenfolge in getrennten PHP-Prozessen. Beide Klassen prüften dieselben aktuellen Quelldateien. Gemessen wurde die Liste für `de` ohne Archiv einschließlich Workflow-Zuständen und Shared-Zusammenfassungen, ohne HTTP oder Rendering. Nach zwei Aufrufen der ersten Seite mit zunächst leerem Array-Cache folgten Tab-Zähler, Suche und weitere Seiten. Parallel liefen die Unit-Suite und zeitweise Integrationstests.

| Median in ms | 0.26.45 | 0.26.46 | Schnellere Paare für 0.26.46 |
| --- | ---: | ---: | ---: |
| Erste Seite, leerer Cache | 883,2 | 862,6 | 9 von 12 |
| Erste Seite, gefüllter Cache | 244,3 | 213,0 | 11 von 12 |
| Suche nach „Save“ | 238,9 | 176,3 | 12 von 12 |
| Seite 22 | 244,2 | 209,9 | 11 von 12 |
| Zu hohe Seitennummer | 289,0 | 217,0 | 12 von 12 |
| Suche ohne Treffer | 156,7 | 90,3 | 12 von 12 |
| Vorgeschlagener Schlüssel aufsteigend | 252,4 | 228,0 | 10 von 12 |
| Quelldatei absteigend | 235,9 | 215,9 | 11 von 12 |

Bei Sortierung nach vorgeschlagenem Schlüssel schrieb die neue Abfrage im Kontrollplan 448 temporäre Blöcke, die bisherigen Abfragen keine. Die Listenzeit sank trotzdem um rund 10 %. Die erste Seite mit gefülltem Cache war rund 13 % schneller, die Suche nach „Save“ rund 26 %. Mit leerem Cache bleibt die Liste über dem Ziel von 500 ms.

Alle verglichenen Listen, Seitenzahlen, Workflow-Ergebnisse und 13 Tab-Zähler stimmten überein. Neun weitere Vergleiche bestätigten unter anderem Seitengrößen 10, 50 und 100, Einzel-IDs, nicht zugewiesene Findings und Wortsuche. Beide Klassen lieferten 20.229 offene Findings und 333 Treffer für „Save“. Der Vergleich der alten und der aktuellen Dateifassung von `GenerationEditor.php` ergab für #46897 und #46898 nur mit der alten Fassung gültige Scanbestätigungen. Das erklärt den Anstieg um zwei seit P8as.27. Die Entwicklungsdatenbank blieb unverändert. Nach dem nächsten regulären Scan die beiden Fundstellen erneut prüfen.

## P8as.29 · Dateiprüfung nach dem Scan

Stand `dc1a56f6`, Workbench 0.26.46, Scan `d7fb9725-12e7-4f9b-934d-66bd1c05cdf0`. In `GenerationEditor.php` folgten #46906 (1612:40) und #46907 (1664:48) auf #46897 und #46898. Die Vorgänger sind veraltet. Beide Nachfolger sind aktiv, scanbestätigt und abgeschlossen. Die Zahl der offenen Findings sank wieder von 20.229 auf 20.227.

Wie in P8as.18 liefen je acht Paare mit Originalcode und temporären Messpunkten in wechselnder Reihenfolge. Jeder Abruf verwendete einen eigenen PHP-Prozess, eine schreibgeschützte Workbench und einen separaten PostgreSQL-Server für den Cache. Jedes Paar begann mit einem leeren Schlüsselpräfix. Gemessen wurde die erste Seite für Deutsch ohne Archiv einschließlich Workflow-Zuständen und Shared-Zusammenfassungen, ohne Anwendungsstart, HTTP und Rendering. Alle 32 Abrufe ergaben dieselbe Prüfsumme der Liste und dieselben 627 Cache-Einträge für 2.933 Fundstellen.

| Median in ms | Cache leer | Cache gefüllt |
| --- | ---: | ---: |
| Liste im Original | 755,2 | 202,1 |
| Liste mit Messpunkten | 760,6 | 203,9 |
| Neun Workbench-Abfragen über PDO execute | 148,0 | 149,3 |
| Gruppierung, Datei-Hashes und Cache-Schlüssel | 16,9 | 17,6 |
| Cache lesen | 3,7 | 14,1 |
| Fehlende Nachweise prüfen | 552,0 | 0,0 |
| Cache schreiben | 12,5 | 0,0 |
| Übrige Zeit | 19,6 | 23,1 |

Von der Nachweisprüfung entfielen 470,1 ms auf den Quellkontext, 33,2 ms auf das separate Parsen der Aufrufe und 48,3 ms auf übrige Arbeiten. Innerhalb der Kontextprüfung benötigten 36 PHP-Dateien 268,2 ms, davon 187,9 ms für den Parser. Die Erkennung der Bereiche in 591 Blade-Dateien dauerte 123,0 ms und die Analyse von 2.613 eingebetteten PHP-Bereichen 70,9 ms. Alle Mediane sind separat berechnet.

Für das Ziel von 500 ms fehlen beim ersten Abruf rund 255 ms. In P8as.30 prüfen, ob der Scan für unveränderte Dateien einen aktiven Aufruf an exakt derselben Position mit demselben Ausdruck und Schlüssel belegt. Datei-Hash, aktuelle Zuordnung und Gültigkeit der Prüfregeln berücksichtigen. Bei fehlenden oder widersprüchlichen Belegen die vollständige Prüfung beibehalten. Eine Scanbestätigung allein belegt die Gleichwertigkeit noch nicht.

## P8as.30 · Wiederverwendung geprüfter Dateinachweise

Stand `4e24135f`, Scan wie in P8as.29. Alle 2.933 geprüften Findings in 627 Dateien sind direkt im letzten regulären Scan erfasst. Der Hash der jeweiligen Datei stimmt mit der letzten Bestätigung überein.

Die Tabelle `translation_workbench_finding_confirmations` enthält keine Version der Prüfregeln und keine Bindung an die Schlüsselzuordnung. Auch die Prüfungen unterscheiden sich. Zum Beispiel lässt `CopiedSourceCapture::capture()` beim ersten Stringargument einen Parameternamen zu, während `SourceReplacementPreview::inspectCall()` ihn ablehnt. Daher die Scanbestätigung allein nicht als Ersatz für die vollständige Prüfung verwenden.

### Leseversuch

Der vorhandene Aufruf `warmSourceEvidence()` prüfte vorab alle Dateigruppen mit leerem Cache. Nur die 627 dadurch erzeugten Cache-Schlüssel wurden als positive Nachweise mit Scan-ID und einer Testversion der Regeln in einer separaten Tabelle des temporären PostgreSQL-Servers hinterlegt. Der Schlüssel umfasst den absoluten Pfad, den aktuellen Datei-Hash und die sortierten Finding-Daten einschließlich Position, Ausdruck und Schlüsselverknüpfung. Bei einem Cache-Fehlschlag prüfte eine temporäre PHP-Kopie diese Nachweise in Gruppen von bis zu 64 Schlüsseln. Bei fehlender Übereinstimmung lief die bisherige Prüfung. Die Workbench blieb schreibgeschützt.

Je acht Durchgänge pro Variante in wechselnder Reihenfolge, Messumfang wie P8as.29. Leer und gefüllt beziehen sich auf den kurzlebigen Anwendungscache. Die einmalige Vorbereitung der separaten Nachweise ist in den Listenzeiten nicht enthalten.

| Median der ersten Seite | Cache leer | Cache gefüllt |
| --- | ---: | ---: |
| Workbench 0.26.46 | 731,7 ms | 199,0 ms |
| Mit vorbereiteten Nachweisen | 205,1 ms | 197,0 ms |

Zwei Einzelkontrollen mit leerem Cache ergaben 739,7 ms bei anderer Regelversion (kein Treffer) und 314,8 ms bei 60 fehlenden Nachweisen (567 Treffer). Alle 34 Abrufe lieferten 20.227 offene Findings, identische Prüfsummen für die erste Seite einschließlich Workflow-Zuständen und Shared-Zusammenfassungen sowie identische Inhalte der 627 Cache-Einträge.

Die Messung zeigt den Nutzen über die bisherigen 300 Sekunden hinaus verfügbarer Nachweise. Sie belegt keinen Vorteil einer zusätzlichen Tabelle gegenüber länger gültigen Cache-Einträgen. Ohne vorherige Prüfung bleibt der Aufwand bestehen. Vor einer Umsetzung insbesondere die Bindung an die Arbeitsgeneration und die Prüfregeln sowie das Verhalten bei Änderungen während der Prüfung klären.

## P8as.31 · Gültigkeit der Dateinachweise

Stand `8a1af670`, Scan und Listenauswahl wie in P8as.30. Acht Durchgänge pro Variante in getrennten PHP-Prozessen, je ein neues Cache-Präfix und wechselnde Reihenfolge der beiden reinen Cache-Varianten. Die Workbench wurde nur gelesen. Ein temporärer PostgreSQL-Server hielt Cache und Vergleichstabelle. Nach der Vorbereitung durch `warmSourceEvidence()` wurden die Ablaufzeiten der Cache-Einträge um eine Stunde zurückgesetzt. Die Tabelle blieb erhalten. Danach folgten zwei Listenabrufe.

| Median in ms | Vorbereitung | Nach simulierter Stunde | Direkt danach |
| --- | ---: | ---: | ---: |
| 5 Minuten | 601,9 | 763,4 | 194,5 |
| 24 Stunden | 593,4 | 196,7 | 197,4 |
| 5 Minuten mit separater Nachweistabelle | 611,5 | 247,2 | 197,8 |

Alle Varianten verwendeten in temporären Kopien zusätzlich Datenbankname, Schema, Arbeitsgeneration und Prüfversion im Cache-Schlüssel. Die Tabellenvariante übernahm nach der Vorbereitung die Schlüssel mit Scan-ID und Version. Beim ersten Abruf nach einer Stunde trafen alle 627 länger gültigen Cache-Einträge. Die Tabellenvariante musste alle 627 aus der Tabelle rekonstruieren. Ohne diese beiden Möglichkeiten war die vollständige Prüfung nötig. Bei leerem Cache ohne Vorbereitung und nach Ablauf von 24 Stunden bleibt dieser Aufwand bestehen.

Drei Einzelkontrollen mit simulierter anderer Generation, anderer Prüfversion oder abgelaufenen 24 Stunden ergaben jeweils null Cache-Treffer und 723 bis 755 ms. Alle 51 Abrufe lieferten 20.227 offene Findings und dieselbe Prüfsumme der ersten Seite mit Workflow-Zuständen und Shared-Zusammenfassungen. Neun Prüfungen mit temporärer PHP-Datei und Array-Cache bestätigten unter anderem das Verhalten bei verändertem Dateiinhalt, Position, Ausdruck, Schlüssel und Link sowie nach Wiederherstellung der Datei.

### Empfehlung

Die vorhandenen vollständigen Nachweise 24 Stunden ab dem Schreiben behalten. Die Messung belegt den Vorteil gegenüber fünf Minuten nach einer Stunde. Die konkrete Tagesfrist ist ein Vorschlag. Die zusätzliche Tabelle bietet im gemessenen Szenario keinen Zeitvorteil. Bei unbekanntem Ziel keine zielübergreifende Wiederverwendung zulassen. Bei Änderungen der Prüfregeln die Version des Schlüssels erhöhen. Datei-Hash und Zuordnung weiterhin bei jedem Abruf vergleichen. Scanbestätigung und Prüfung vor Schreibvorgängen bleiben eigenständig.

627 Einträge belegten im Versuch 793.078 Bytes für Schlüssel und Werte ohne Tabellen- oder Indexkosten. Nach zwei simulierten Wechseln lagen 1.881 Einträge unter demselben Testpräfix. Der Datenbanktreiber entfernt beim Lesen abgelaufene angefragte Schlüssel. Er erreicht dabei keine aufgegebenen Schlüssel. Der stündliche Befehl `translation-workbench:prune-scan-cache` erfasst bisher nur `workbench-ui-scan:`. Die Bereinigung gezielt um abgelaufene alte und neue Dateinachweise unter dem konfigurierten Cache-Präfix ergänzen. Aktive Einträge, fremde Präfixe und gespeicherte Scans müssen erhalten bleiben.

## P8as.32 · Tagesfrist für vollständige Dateinachweise

Workbench 0.26.47 hält vollständig geprüfte Dateigruppen ab dem Schreiben 24 Stunden im vorhandenen Cache. Ein Treffer verlängert die Frist nicht. Die Anwendung prüft weiterhin den Dateipfad, den aktuellen Hash und die sortierten Finding-Daten einschließlich Position, Ausdruck und Schlüsselverknüpfung. Der Schlüssel enthält zusätzlich Datenbank, Schema, Arbeitsgeneration und Schemaversion. Ohne vollständige Zielangabe erfolgt die Einzelprüfung ohne Cache. Bei geänderten Prüfregeln die Version in `SourceReplacementGroups::EVIDENCE_PREFIX` erhöhen und bisherige Präfixe für die Bereinigung berücksichtigen.

Der stündliche Befehl `translation-workbench:prune-scan-cache` entfernt im konfigurierten Datenbankcache zusätzlich abgelaufene Einträge mit `tw-verified-assigned-v1:` und `tw-verified-assigned-v2:`. Die Größenangabe für temporäre Scan-Daten im Modal bleibt auf `workbench-ui-scan:` begrenzt. Ein isolierter PostgreSQL-Test mit 16 Einträgen und dem Präfix `ä_%_` entfernte beim ersten Aufruf die drei erwarteten abgelaufenen Einträge und beim zweiten keinen. Alle übrigen Schlüssel blieben erhalten.

### Vergleich mit 6d325e54

Scan und Messumfang wie P8as.31. Je acht Durchgänge in wechselnder Reihenfolge mit separatem PostgreSQL-Cache und schreibgeschützter Workbench während der laufenden Testsuite. Der Zeitversatz betrifft nur die Ablaufzeiten im Testcache.

| Median in ms | 0.26.46 | 0.26.47 |
| --- | ---: | ---: |
| Vorbereitung nach dem Scan | 618,4 | 617,9 |
| Erste Seite nach simulierter Stunde | 781,0 | 210,3 |
| Direkt danach | 206,1 | 209,6 |

Nach einer Stunde waren bei 0.26.47 alle 627 Gruppen verfügbar. Die Vorversion musste alle Gruppen erneut prüfen. Ein zusätzlicher Abruf nach Ablauf der Tagesfrist benötigte 804,9 ms und erneuerte alle 627 Gruppen. Alle 33 Listenabrufe lieferten 20.227 offene Findings, identische Prüfsummen für die erste Seite und identische Nachweise. Ohne vorbereitete Nachweise bleibt das Ziel von 500 ms offen. Die Umstellung auf das neue Präfix erfordert einmalig die vollständige Prüfung.

## P8as.33 · Vergleich der P8-Ziele

Stand `f39dc8f9`, Workbench 0.26.47, Schema 10, Scan `d7fb9725-12e7-4f9b-934d-66bd1c05cdf0`. Schreibgeschützte Workbench und eigener temporärer PostgreSQL-Cache. Je Variante ein Aufwärmlauf und sechs gewertete Durchgänge in wechselnder Reihenfolge. Deutsch, ohne Archiv und Benutzerfilter, 25 Findings pro Seite. Gemessen wurden die Datenzugriffe einschließlich Workflow-Zuständen und Shared-Zusammenfassungen, ohne Anwendungsstart, HTTP, Livewire-Rendering oder Browser. Die Datenbankpuffer und der Dateisystem-Cache wurden nicht geleert.

Jede Listenabfrage und die erste Zählerabfrage erhielten einen eigenen Cache-Bereich. Darin fehlten entweder alle Einträge oder es lagen ausschließlich die 627 durch `warmSourceEvidence()` vorbereiteten Dateinachweise vor. Nur die direkte Wiederholung der Zähler nutzte auch die kurzzeitig gespeicherten Zählerwerte. Alle Zeiten sind Mediane in ms.

| Vorgang | Ohne Nachweise | Mit Nachweisen | Ziel unter |
| --- | ---: | ---: | ---: |
| Offen, Seite 1 | 746,0 | 195,0 | 500 |
| Suche „Save“ | 152,5 | 146,9 | 300 |
| Nur nicht zugewiesen | 51,0 | 50,1 | 300 |
| Offen, Seite 2 direkt | 715,2 | 183,7 | 300 |
| 13 Tab-Zähler erstmals | 1.418,8 | 873,3 | 1.000 |
| 13 Tab-Zähler erneut | 76,1 | 75,6 | 100 |
| Editor ohne Zuordnung | 2,6 | 2,8 | 500 |
| Editor mit einzeln genutztem Schlüssel | 17,4 | 17,6 | 500 |
| Editor mit geteiltem Schlüssel | 15,8 | 15,7 | 500 |

Für den Editor wurden über `inspectForEditor()` je drei aktive Findings pro Gruppe ausgewertet. Die geteilten Schlüssel hatten 366, 98 und 89 Verknüpfungen. Der langsamste Einzelabruf lag bei 159,2 ms. Bei #46588 mit 89 Verknüpfungen dauerte das Öffnen im Median 145,5 ms mit vorbereiteten Nachweisen. Eine zusätzliche Messung der PDO-Aufrufe ordnete 139,4 ms einer Abfrage in `approvalIsCurrent()` zu. Die Anzahl der Verknüpfungen allein erklärt die Laufzeit nicht.

### Gemeinsamer Cache und offene Ziele

In einer zweiten Reihe mit gemeinsamem Cache pro Durchgang dauerte die erste Seite ohne Vorbereitung 742,8 ms. Nach der Suche „Save“ brauchte Seite 2 noch 185,7 ms. Nach dem Filter für nicht zugewiesene Findings benötigten die Zähler 881,1 ms und direkt danach 74,2 ms. Ein direkter Einstieg auf Seite 2 ohne Nachweise und ein Seitenwechsel nach Seite 1 haben damit unterschiedliche Kosten.

Alle 21 Durchgänge einschließlich Aufwärmläufen lieferten dieselben Prüfsummen je Liste, Editor und Zählerstand. Die 20.227 offenen Findings entsprachen dem Tab-Zähler. Seite 1 und 2 hatten keine gemeinsamen IDs. Die Suche ergab 333 und der Filter für nicht zugewiesene Findings 19.205 Treffer.

Mit vorbereiteten Dateinachweisen erreichen alle gemessenen Mediane die P8-Ziele. Ohne Nachweise überschreiten die offene Liste, der direkte Aufruf von Seite 2 und die erste Zählerberechnung ihre Ziele. Die isolierte Livewire-Komponente `TabCounters` kann die Zähler separat anfordern. Die bisherigen Zeiten dürfen daher nicht zu einer Seitenladezeit addiert werden. Für P8as.34 den parallelen Start bei gemeinsamem Cache untersuchen.

## P8as.34 · Überlappende Abrufe von Liste und Tab-Zählern

Stand `06fe37fb`, Workbench 0.26.47, Scan und Auswahl wie in P8as.33. Pro Paar zwei PHP-Prozesse mit getrennten schreibgeschützten Workbench-Transaktionen und gemeinsamem Präfix in einem temporären PostgreSQL-Cache. Je Szenario ein Aufwärmpaar und sechs Messpaare. Bei parallelem Start betrug der Abstand höchstens 0,6 ms. Bei sequenzieller Ausführung starteten die Zähler nach der Liste. Für die vorbereitete Variante lief zuvor `warmSourceEvidence()`. Die Zählerwerte selbst waren anfangs in allen Varianten ungefüllt.

| Median in ms | Liste | Zähler | Bis beide fertig | PHP-CPU beider Prozesse |
| --- | ---: | ---: | ---: | ---: |
| Leer, nacheinander | 751,5 | 916,9 | 1.666,3 | 710,5 |
| Leer, parallel | 778,8 | 1.491,6 | 1.491,6 | 1.299,2 |
| Nachweise vorbereitet, parallel | 216,2 | 911,2 | 911,4 | 183,2 |

Die gemeinsame Dauer reicht vom ersten Messbeginn bis zum letzten Ende. Die CPU-Zeit umfasst Benutzer- und Systemzeit der PHP-Prozesse ohne PostgreSQL. HTTP, Browser und Rendering sind ausgeklammert. Alle 21 Paare lieferten dieselben Prüfsummen wie P8as.33 für Seite 1 mit Workflow-Zuständen und Shared-Zusammenfassungen sowie alle 13 Zähler. Die Liste und der Findings-Zähler ergaben jeweils 20.227.

Die Messung erfasste fehlende Schlüssel und die anschließend geschriebenen vollständigen Dateigruppen im Datenbank-Cache. Bei leerem Cache und parallelem Start prüften und schrieben beide Prozesse dieselben 627 Gruppen mit 2.933 Findings. Der erste Lesezugriff der Zähler lag im Median 503 ms vor dem Schreibbeginn der Liste. Bei sequenziellem Start schrieb allein die Liste 627 Gruppen. Mit vorbereiteten Nachweisen schrieb keiner der beiden Prozesse eine Gruppe.

Die Liste wird beim regulären Einstieg in Findings serverseitig aufgebaut. Die separate Komponente fordert die Zähler über `wire:init` erst nach dem Rendern an. Der parallele Versuch zeigt daher eine mögliche Überschneidung etwa bei getrennten Anfragen, keine gemessene Häufigkeit im Browser. Trotz rund 83 % mehr PHP-CPU-Zeit endete das parallele Paar mit leerem Cache rund 175 ms früher als das sequenzielle. Aus diesem Versuch ergibt sich kein Grund für eine globale Sperre.

Auch bei sequenzieller Ausführung las die erste Zählerberechnung 1.254 Dateinachweise. Bei leeren Zähler- und Source-Issues-Caches rufen `cachedSourceIssues()` und `sourceCompletionForRows()` jeweils `verifiedAssignedOccurrences()` auf. Der zweite Durchlauf fand alle 627 Gruppen im Cache. Für P8as.35 die Kosten dieser erneuten Hash- und Cache-Prüfung messen, bevor über eine gemeinsame Auswertung entschieden wird.

## P8as.35 · Dateinachweise innerhalb der Zählerberechnung

Stand `b42fa330`, Workbench 0.26.47, Scan und Auswahl wie in P8as.33. Schreibgeschützte Workbench und eigener temporärer PostgreSQL-Cache. Je Szenario ein Aufwärmpaar und sechs Messpaare mit wechselnder Reihenfolge in getrennten PHP-Prozessen. Temporäre Kopien enthielten Messpunkte um beide Aufrufe von `verifiedAssignedOccurrences()`. Alle 42 Berechnungen und ihre direkten Wiederholungen lieferten dieselben 13 Zählerwerte wie P8as.33.

Der Versuch hielt das erste Ergebnis nur für die laufende Berechnung vor. Die zweite Verwendung erforderte identische Eingabezeilen, vollständige Bestätigung aller 2.933 Findings und eine erneute Pfad- und SHA-256-Prüfung für alle 627 Dateien. Andernfalls lief der bestehende Prüfweg. Beide Aufrufe verwendeten dieselbe Arbeitsgeneration und dieselbe veröffentlichte Auswahl. Die Hash-Prüfung kann spätere Änderungen nicht ausschließen.

| Mediane in ms | Erster Durchlauf bisher | Zweiter bisher | Zweiter im Versuch | Alle Zähler bisher | Alle Zähler im Versuch |
| --- | ---: | ---: | ---: | ---: | ---: |
| Cache leer | 591,4 | 29,8 | 12,8 | 1.458,3 | 1.438,5 |
| Dateinachweise vorbereitet | 30,0 | 29,0 | 13,2 | 895,6 | 887,2 |
| Zusätzlich Source Issues im Cache | entfällt | 29,6 | 29,1 | 818,0 | 814,5 |

Bei vorbereiteten Source Issues fehlte das erste Ergebnis. Beide Varianten prüften die Nachweise genau einmal. Die Zeitdifferenz in dieser Zeile ist daher kein Gewinn durch Wiederverwendung. Bei der direkten Wiederholung mit gespeicherten Zählern entfielen beide Durchläufe. Die Mediane lagen zwischen 74 und 78 ms.

Sieben Kontrollen an einer temporären PHP-Datei verglichen den Versuch mit einer erneuten Prüfung. Nur bei unveränderten Daten wurde das Ergebnis übernommen. Bei geänderten Bytes, entfernter Datei, anderer Verknüpfung, anderer Position, unvollständiger erster Prüfung und fehlendem ersten Ergebnis griff die reguläre Prüfung.

Der zweite Durchlauf sparte bei vorbereiteten Nachweisen rund 16 ms. Insgesamt lag der Median nur 8,4 ms niedriger, bei leerem Cache 19,8 ms. In beiden Szenarien war der Versuch in fünf von sechs Paaren schneller. Das Ziel von einer Sekunde bei leerem Cache bleibt verfehlt. Empfehlung für P8as.36 ist daher, die übrigen Kosten aufzuschlüsseln und den bisherigen Prüfweg vorerst beizubehalten.

## P8as.36 · Laufzeit der 13 Tab-Zähler

Stand `c66441d7`, Workbench 0.26.47, Schema 10, Scan `d7fb9725-12e7-4f9b-934d-66bd1c05cdf0`. Zielsprache Deutsch, kein Benutzerfilter. Je ein Aufwärmpaar und acht gewertete Paare mit wechselnder Reihenfolge von Original und temporären PHP-Kopien mit Messpunkten. Jeder Prozess nutzte eine schreibgeschützte Workbench und einen eigenen Bereich im temporären PostgreSQL-Cache. Nur die 627 Dateinachweise waren anfangs vorbereitet. Die direkte Wiederholung lief im selben Prozess. Alle 18 Erstberechnungen und 18 Wiederholungen ergaben dieselben 13 Werte wie P8as.35.

| Median in ms | Erste Berechnung | Direkte Wiederholung |
| --- | ---: | ---: |
| Gesamt im Original | 924,84 | 76,39 |
| Gesamt mit Messpunkten | 917,07 | 77,57 |
| Datenbankstand und Pfadliste | 32,85 | 1,86 |
| Aktuelle Datei-Hashes für den Cache | 14,64 | 13,49 |
| Source Issues ohne Publikationen und Dateinachweise | 15,55 | – |
| Publikationen und zugehörige Findings | 21,90 | – |
| Dateinachweise für Source Issues | 30,81 | – |
| Dateinachweise für Abschlussprüfung | 30,13 | – |
| Scanbestätigungen | 7,17 | – |
| Abgeschlossene Findings | 84,73 | – |
| Aktive Findings zählen und Differenzen bilden | 21,64 | – |
| Fünf Workflow-Zähler gemeinsam | 494,96 | – |
| Entscheidungen zur Quellverwendung | 8,81 | – |
| Verwendete Schlüssel und Literale für Sprachdateien | 54,18 | 53,26 |
| Sprachdateien und Abgleich | 82,84 | 7,96 |
| Übrige Cache-Zugriffe und Rückgabe | 9,17 | 0,79 |

Die Mediane sind je Abschnitt separat berechnet. Die fünf Zähler für In Bearbeitung, Übersetzungen, Prüfung, Veröffentlichung und Veröffentlicht teilen sich eine SQL-Abfrage in `WorkInProgress::tabCounts()`. Allein ihr PDO-Aufruf benötigte 493,66 ms. Bei der direkten Wiederholung entfiel diese Abfrage. Rund 69 % der verbleibenden Zeit beanspruchte die Abfrage aktiver Schlüsselnamen und Literale samt Aufbau der Suchmenge in `TranslationFileInventory::statusCounts()`. Die einzelnen Sprachdateien profitierten vom inzwischen gefüllten Inventar-Cache.

Ein zusätzlicher Ausführungsplan mit den tatsächlichen Parametern und deaktiviertem JIT ergab 521,7 ms am Wurzelknoten. In `last_work` (300,2 ms) stecken unter anderem die Publikationskontexte (136,3 ms, 1.066 Zeilen) und `prepared_source` (145,4 ms, 1.861 Zeilen). Die Freigabeprüfung `approved` benötigte 133,9 ms. Diese Planzeiten sind eine Einzelmessung und überlappen sich.

Für P8as.37 zuerst die Extraktion aus `source_replacement_prepared` untersuchen. Für den Vergleich werden Zeitpunkt, Benutzer, Schlüssel, Lauf und Abschlussstatus benötigt. Der Benutzerfilter gilt für die persönliche Bearbeitung, offene Vorgänge gelten benutzerübergreifend. Für die spätere Prüfung der Publikationskontexte beachten, dass die abgeleiteten Daten aus Schema 9 den Benutzer des Plans nicht separat enthalten. Beim wiederholten Abruf bleibt die Verwendungssuche der Sprachdateien ein eigener Ansatzpunkt.

## P8as.37 · Vorbereitete Quellcode-Ersetzungen in der Zählerabfrage

Stand `2e75ed05`, Workbench 0.26.47, Schema 10, Scan und Auswahl wie in P8as.36. Der Leseversuch änderte nur temporäre PHP-Kopien. Je Variante ein Aufwärmlauf und acht Messpaare mit wechselnder Reihenfolge, eigenem PHP-Prozess, schreibgeschützter Workbench und getrennten Bereichen eines temporären PostgreSQL-Caches. Die 627 Dateinachweise lagen vor. Die Tab-Zähler wurden jeweils neu berechnet.

Die Operation liefert ID und Zeitpunkt weiterhin direkt. Vor dem Messbeginn wurden Benutzer, Schlüssel, Lauf und ID des Abschlussvorgangs einmal aus den unveränderlichen Ergebnissen extrahiert. Fehlt die Batch-ID oder ist sie null, gilt wie bisher die Operations-ID als Lauf. Die Versuchsabfrage erhielt die vier Felder mit ID und Prüfsumme über einen JSON-Parameter (468.852 Bytes). Die gemessene Zeit enthält die Übergabe, das Einlesen mit `jsonb_to_recordset`, die Prüfung und den Rückfall auf Originaldaten. Ob der Abschlussvorgang existiert, wurde weiterhin live ermittelt.

| Median in ms | Original | Versuch | Ersparnis |
| --- | ---: | ---: | ---: |
| Gemeinsame SQL-Abfrage der fünf Workflow-Zähler | 474,4 | 350,7 | 26 % |
| Alle 13 Tab-Zähler | 877,6 | 755,9 | 14 % |

Die Variante war bei beiden Messgrößen in acht von acht Paaren schneller. Alle 18 Ergebnisse stimmten mit P8as.36 überein. Das separate Erzeugen des Parameters vor jedem Versuch dauerte im Median 145,5 ms. Ein vollständiger Neuaufbau bei jedem Abruf würde die gemessene Ersparnis aufzehren. Der Versuch simuliert bereits vorhandene Daten und misst keine dauerhafte Tabelle.

### Gegenprüfungen

Ohne Filter, beim einzigen erfassten Benutzer und bei einem Benutzer ohne Treffer stimmten die fünf Zähler sowie die sortierten Ergebnisse von `prepared_source`, `last_work` und `open_source_runs` überein. Geprüft wurden alle 1.861 vorbereiteten Vorgänge, 535 letzte Bearbeitungen (beim Benutzer ohne Treffer null) und keine offenen Läufe im aktuellen Bestand. Je Filter wurden 1.861, 1.857 oder null abgeleitete Zeilen akzeptiert. Eine entfernte Zeile, ein veränderter Schlüssel, ein fehlender Lauf und eine falsche Prüfsumme führten gezielt zum Lesen der Originaldaten.

Die temporäre Variante bestand 472 isolierte PostgreSQL-Prüfungen zur Arbeitsliste einschließlich offener Vorgänge über Benutzergrenzen hinweg und des Rückfalls auf einen älteren offenen Lauf nach Abschluss eines neueren. Sieben synthetische JSON-Fälle ergaben dieselben extrahierten Felder bei fehlenden Werten, null und unterschiedlichen Datentypen. Das belegt die Gleichheit der Extraktion, nicht die Gültigkeit beliebiger Werte für nachfolgende Typumwandlungen.

Für P8as.38 eine abgeleitete Zeile je vorbereiteter Operation mit eindeutiger ID auf einem temporären Server prüfen. Die erstmalige Übernahme und das Schreiben neuer Einträge in derselben Transaktion getrennt messen. Die Auswertung offener Vorgänge muss unabhängig vom persönlichen Benutzerfilter bleiben. Die Entwicklungsdatenbank bleibt auf Schema 10.

## P8as.38 · Abgeleitete Tabelle für vorbereitete Ersetzungen

Auf zwei frischen isolierten PostgreSQL-18-Servern jeweils 1.861 vorbereitete Ersetzungen und die IDs der zugehörigen Abschlüsse aus dem schreibgeschützten Zugriff übernommen. Alle Vorgänge waren abgeschlossen. Für die Abschlüsse genügten Platzhalter mit der jeweiligen ID. Beide temporären Server wurden nach dem Versuch entfernt.

Der Prototyp sperrt die Operationstabelle während der Einrichtung mit `SHARE ROW EXCLUSIVE`, übernimmt den Bestand und installiert in derselben Transaktion einen `AFTER INSERT`-Trigger. Die Operations-ID ist Primär- und Fremdschlüssel der neuen Tabelle. Sie enthält Benutzer, Schlüssel-ID, Lauf (Batch oder eigene ID), Abschluss-ID und eine SHA-256-Prüfsumme über ID und abgeleitete Werte. Zeitstempel und Abschlussstatus kommen weiterhin aus den Operationen. Die Abfrage liest bei fehlenden Zeilen oder unpassender Prüfsumme die Originalfelder aus JSON. Die Prüfsumme erkennt keine gemeinsam mit ihr geänderten Werte.

### Messungen

Nach Aufwärmen zehn Messpaare mit wechselnder Reihenfolge je Server. Die Lesezeit umfasst SQL und PDO-Abruf aller vorbereiteten Vorgänge mit Abschlussstatus. Die Sammeltests schreiben jeweils 100 Operationen und rollen die Transaktion außerhalb der Messung zurück. Beim zweiten Durchlauf zusätzlich je 100 Einzeltransaktionen mit Commit in wechselnder Reihenfolge gemessen.

| Messgröße | Ohne Tabelle bzw. Trigger | Mit Ableitung |
| --- | ---: | ---: |
| Lesen im Median, erster Lauf | 133,58 ms | 7,26 ms |
| Lesen im Median, zweiter Lauf | 130,22 ms | 6,76 ms |
| Shared buffer hits im Leseplan, beide Läufe | 11.785 | 5.757 |
| 100 Inserts im Median, erster Lauf | 9,31 ms | 17,25 ms |
| 100 Inserts im Median, zweiter Lauf | 9,40 ms | 17,92 ms |
| Einzeltransaktion im Median | 2,01 ms | 2,23 ms |
| Einzeltransaktion im 95. Perzentil | 3,25 ms | 3,40 ms |

Einrichtung einschließlich Übernahme dauerte 150,51 bzw. 148,72 ms. Die Tabelle belegte 416 KiB einschließlich 80 KiB Index. Beide Lesepläne schrieben keine temporären Blöcke. Der Zeitgewinn von rund 95 % gilt nur für die Teilabfrage. Die Laufzeit aller 13 Zähler und die Sperrdauer unter konkurrierender Last sind mit der echten Tabelle noch offen.

### Gegenprüfungen und Entscheidung

Die sortierten Ergebnisse blieben auch nach Entfernen einer abgeleiteten Zeile und Ändern eines Benutzerwerts ohne Anpassung der Prüfsumme identisch. Eine zweite Verbindung sah vor dem Commit keinen der beiden neuen Einträge, nach dem Commit beide. Ein Rollback entfernte beide. Die temporär angepasste Zählerabfrage bestand im isolierten Test der Arbeitsliste alle 472 Prüfungen einschließlich Benutzerfiltern und offener Läufe.

Der Lesevorteil bei rund 0,22 ms zusätzlicher medianer Dauer pro Einzeltransaktion spricht für die Umsetzung in P8as.39. Danach alle 13 Zähler mit dem bisherigen Pfad vergleichen. Produktcode und Entwicklungsdatenbank bleiben bis zur jeweiligen Freigabe unverändert.

## P8as.39 · Schema 11 für vorbereitete Ersetzungen

Workbench 0.26.48 übernimmt beim expliziten Upgrade die vorbereiteten Quellcode-Ersetzungen in `translation_workbench_prepared_replacements`. Ein Trigger erfasst neue Vorgänge in derselben Transaktion. Die Tab-Zähler nutzen die abgeleiteten Felder nur ab Version 11 mit vorhandener Tabelle. Bei einer fehlenden Zeile oder ungültigen Prüfsumme lesen sie den Originalbeleg. Der Abschlussabgleich bleibt aktuell und unabhängig vom Benutzerfilter. Für die übrigen Abfragen bleibt der bisherige Lesepfad erhalten.

### Vergleich aller 13 Tab-Zähler

Isolierte PostgreSQL-18-Kopie der Arbeitsgeneration aus Schema 10, danach explizites Upgrade und Katalogprüfung. Die Übernahme von 1.861 vorbereiteten Vorgängen einschließlich Upgrade dauerte rund 257 ms. Eine temporäre Sicht meldete für den Vergleich innerhalb einer zurückgerollten Transaktion Version 10. Die Messung prüfte vor jedem Abruf, welcher Lesepfad aktiv war.

Für Deutsch ohne Benutzerfilter je ein Aufwärmlauf und acht Messpaare mit wechselnder Reihenfolge. Der Zählercache war jeweils leer, 627 Einträge für geprüfte Quellcode-Zuordnungen waren vorgewärmt.

| Lesepfad | Minimum | Median | Maximum |
| --- | ---: | ---: | ---: |
| Originalbelege | 1.367 ms | 1.406 ms | 1.433 ms |
| Schema 11 | 662 ms | 675 ms | 687 ms |

Alle 13 Ergebnisse waren in jedem Durchlauf identisch. Auf der Kopie sank die mediane Laufzeit um rund 52 %. Der bisherige Lesepfad war auf der wiederhergestellten Kopie langsamer als in P8as.37 auf der Entwicklungsdatenbank. Die Differenz blieb auch mit der ursprünglichen SQL-Struktur bestehen. Der lokale Zeitgewinn ist noch offen.

Die isolierten Integrationstests bestanden 763 Prüfungen für Quellcode-Ersetzungen und 472 für die Arbeitsliste. Darunter sind Neuinstallation, Upgrades ab Version 2, konkurrierende Schreibvorgänge, Rollback, fehlende Tabelle, fehlende Zeile, fehlerhafte Prüfsumme und benutzerübergreifende offene Vorgänge. Für P8as.40 eine Schreibpause einplanen, da das Upgrade Schreibzugriffe auf die Operationstabelle bis zum Commit blockiert.

## P8as.40 · Lokale Aktivierung von Schema 11

Das freigegebene Upgrade der Entwicklungsdatenbank von Schema 10 auf 11 ist abgeschlossen. Die Katalogprüfung vor und nach dem Upgrade war erfolgreich. Alle 1.861 vorbereiteten Ersetzungen hatten genau eine abgeleitete Zeile. Benutzer, Schlüssel, Lauf und Abschluss-ID stimmten mit den Originalbelegen überein. Alle Prüfsummen waren gültig. Die Tabelle belegte einschließlich Index 424 KiB.

Für Deutsch ohne Benutzerfilter je ein Aufwärmlauf und acht Messungen vor und nach dem Upgrade. Jeder erste Abruf startete mit leerem Zählercache und 627 vorbereiteten Dateinachweisen in einem separaten PostgreSQL-Cache. Die direkte Wiederholung nutzte denselben Cache. Die Messungen lasen die Entwicklungsdatenbank schreibgeschützt. Alle 13 Zähler, Generation, letzter Scan, Anzahl und letzter Stand der Operationen und Ereignisse blieben gleich.

| Alle 13 Tab-Zähler | Schema 10 Median | Schema 11 Median | Schema 11 Min.–Max. |
| --- | ---: | ---: | ---: |
| Erster Abruf | 872,5 ms | 708,5 ms | 667,5–740,1 ms |
| Direkte Wiederholung | 73,5 ms | 65,6 ms | 57,9–74,2 ms |

Der erste Abruf dauerte lokal rund 19 % kürzer. Beide Mediane liegen unter den P8-Zielen. Die direkte Wiederholung nutzt den Zählercache und erlaubt keine Aussage zum Effekt der neuen SQL-Abfrage. Die 52 % aus P8as.39 gelten nur für die isolierte Kopie. Offen bleibt die gemeinsame Messung mit der Liste ohne vorbereitete Dateinachweise.

## P8as.41 · Gemeinsamer Start mit Schema 11

Stand `f773a92f`, Workbench 0.26.48. Wie in P8as.34 liefen Liste und Zähler in getrennten PHP-Prozessen mit schreibgeschützten Workbench-Transaktionen. Jedes Paar begann mit einem leeren Bereich in einem temporären PostgreSQL-Cache. Die direkte Wiederholung verwendete denselben Bereich aus zwei neuen Prozessen. Je Startart ein Aufwärmpaar und acht Messpaare mit wechselnder Reihenfolge. Die Zeiten umfassen die serverseitige Berechnung ohne HTTP, Livewire-Rendering und Browser. Der Datenbank- und Betriebssystemcache blieb unangetastet.

| Median in ms | Liste | 13 Zähler | Bis beide fertig | PHP-CPU zusammen |
| --- | ---: | ---: | ---: | ---: |
| Nacheinander, leer | 768,2 | 730,0 | 1.497,2 | 750,9 |
| Nacheinander, Wiederholung | 195,2 | 63,5 | 257,5 | 79,1 |
| Parallel, leer | 796,2 | 1.338,9 | 1.339,0 | 1.369,4 |
| Parallel, Wiederholung | 195,6 | 64,0 | 195,9 | 80,4 |

Beim regulären Einstieg lädt die Liste zuerst. Die isolierte Komponente startet die Zähler über `wire:init` nach dem Rendern. Die gemeinsame Messzeit reicht vom Start der Liste bis zum Ende der Zähler ohne die dazwischenliegende Browserphase. Bei leerem Cache schrieb nur die Liste die 627 Dateinachweise. Die Zähler fanden bei beiden Durchläufen je 627 Treffer. In allen acht Messungen überschritt die Liste das Ziel von 500 ms, während die Zähler unter einer Sekunde blieben. Die Wiederholungen erfüllten beide Ziele von 500 bzw. 100 ms.

Beim parallelen Versuch lagen die Starts höchstens 0,7 ms auseinander. Beide Prozesse prüften und schrieben bei leerem Cache jedes Mal dieselben 627 Gruppen mit 2.933 Findings. Die gemeinsame Dauer sank gegenüber der sequenziellen Berechnung um 158 ms, die PHP-CPU-Zeit stieg um 82 %. Die Liste wurde dabei im Median 28 ms später fertig. Ein paralleler Start empfiehlt sich für den regulären Einstieg daher nicht.

Alle 36 Paare einschließlich Aufwärmen und Wiederholungen stimmten mit den Prüfsummen aus P8as.33 überein. Verglichen wurden der Scan, die erste offene Seite für Deutsch mit Workflow-Zuständen und Shared-Zusammenfassungen sowie alle 13 Zähler. Liste und Findings-Zähler ergaben jeweils 20.227.

Nach einem erfolgreichen gespeicherten Scan stößt `RunWorkbenchScan` die Vorbereitung der Dateinachweise im Hintergrund an. Wie viele davon beim nächsten Einstieg tatsächlich fehlen, zeigt der Versuch mit leerem Cache nicht. P8as.42 soll die lokale Abdeckung und die Kosten eines teilweisen Neuaufbaus klären.

## P8as.42 · Teilweise fehlende Dateinachweise

Stand `fae654ed`, Workbench 0.26.48, Schema 11. Am 31. Dezember 2026 um 05:04 Uhr MEZ stimmten alle 627 lokal benötigten Cache-Einträge mit den frisch geprüften Nachweisen für 2.933 Findings überein. Alle hatten dieselbe Restlaufzeit von 86.063 Sekunden. Damit können viele Einträge gleichzeitig ablaufen. Die Stichprobe zeigt weder die Häufigkeit solcher Lücken noch die durchschnittliche Abdeckung im Alltag.

### Erste offene Seite für Deutsch

Drei vollständige Prüfungen in einer temporären, um Zeitmessung ergänzten PHP-Kopie bestimmten den medianen Prüfaufwand je Datei. Die folgenden Abrufe verwendeten den unveränderten Paketcode in eigenen PHP-Prozessen. Pro Abruf enthielt ein separater PostgreSQL-Cache nur die jeweils vorgesehenen Nachweise. Anwendungscache und Arbeitsgeneration wurden ausschließlich gelesen.

Je Szenario ein Aufwärmlauf und acht Messungen in wechselnder Reihenfolge. Die Zufallsgruppen wurden pro Runde neu gezogen. Die Zeit umfasst die erste offene Seite mit Workflow-Zuständen und Shared-Zusammenfassungen, ohne Tab-Zähler, HTTP und Rendering.

| Fehlende Dateigruppen | Median in ms | Min.–Max. in ms | Unter 500 ms |
| --- | ---: | ---: | ---: |
| Keine | 184,2 | 178,1–189,1 | 8/8 |
| 32 mit geringstem Prüfaufwand | 192,9 | 187,6–202,0 | 8/8 |
| 32 zufällig | 214,8 | 207,3–256,2 | 8/8 |
| 32 mit höchstem Prüfaufwand | 470,1 | 455,3–481,4 | 8/8 |
| 5 mit höchstem Prüfaufwand | 368,6 | 354,1–470,6 | 8/8 |
| Alle 36 PHP-Dateien ohne Blade | 457,5 | 451,7–491,0 | 8/8 |
| 157 zufällig | 330,3 | 285,8–458,0 | 8/8 |
| 314 zufällig | 522,0 | 425,4–564,2 | 2/8 |
| Alle 627 | 720,0 | 700,8–761,7 | 0/8 |

Alle 81 Abrufe lieferten 20.227 offene Findings und dieselbe Prüfsumme wie P8as.41. Jeder Abruf ergänzte genau die ausgelassenen Gruppen. Die fünf aufwendigsten Dateien waren `TranslationWorkbenchEntries.php`, `TranslationWorkbenchRawData.php`, `GenerationEditor.php`, `TranslationList.php` und `TranslationWorkbench.php`. Auf sie entfielen nur 55 Findings, aber ihr alleiniger Ausfall verlängerte den Median um 184,4 ms.

Der Anteil fehlender Gruppen allein reicht zur Vorhersage der Listenzeit nicht aus. Besonders relevant ist ein gemeinsamer Ablauf der teuren Gruppen. P8as.43 soll den bestehenden Hintergrundjob vor und nach diesem Zeitpunkt im isolierten Cache untersuchen, bevor über Änderungen an der Laufzeit oder Vorbereitung entschieden wird.

## P8as.43 · Dateinachweise vor Ablauf erneuern

Stand `bc579df5`, Workbench 0.26.48, Schema 11. Nach einem erfolgreichen gespeicherten Scan startet `RunWorkbenchScan` den Job `WarmWorkbenchSourceEvidence`. Er ergänzt fehlende Nachweise und übernimmt gültige Treffer ohne neue Prüfung oder Verlängerung. Der stündliche Aufräumbefehl entfernt abgelaufene Einträge. Eine regelmäßige Erneuerung ist bisher nicht eingerichtet.

### Versuch

Die Arbeitsgeneration blieb schreibgeschützt. Ein separater PostgreSQL-Cache enthielt 627 vollständig geprüfte Gruppen mit 2.933 Findings. Für fällige Gruppen waren 30 Minuten Restlaufzeit gesetzt, für frische Gruppen zwölf Stunden. Zum Simulieren von 31 Minuten wurden ausschließlich die Ablaufzeiten im Testcache verschoben. Der Versuch behandelte beim Job gültige Treffer mit höchstens einer Stunde Restlaufzeit wie fehlende Nachweise. Der normale Prüfweg schrieb nur vollständig bestätigte Gruppen neu. Die bisherigen Werte blieben während der Prüfung verfügbar.

Je Szenario ein Aufwärmlauf und acht Messungen in wechselnder Reihenfolge. Job und Liste liefen in getrennten PHP-Prozessen. Der Job lief direkt über `handle()` einschließlich Zielprüfung und Sperre. Die Liste startete nach dem simulierten Ablauf und nach Abschluss eines etwaigen Jobs. Zeiten ohne Wartezeit in der Queue, Browser oder Rendering.

| Szenario | Job Median in ms | Liste Median in ms | Neu geprüfte Gruppen im Job / in der Liste |
| --- | ---: | ---: | ---: |
| Kein Job | – | 755,0 | 0 / 627 |
| Bestehender Job vor Ablauf | 66,4 | 754,3 | 0 / 627 |
| Bestehender Job nach Ablauf | 639,6 | 183,7 | 627 / 0 |
| Gezielte Erneuerung vor Ablauf | 621,9 | 186,2 | 627 / 0 |
| Nur 157 Gruppen fällig | 297,2 | 186,1 | 157 / 0 |
| Alle Gruppen frisch | 70,8 | 187,7 | 0 / 0 |

Alle 54 Listenabrufe einschließlich Aufwärmen ergaben 20.227 offene Findings und dieselbe Prüfsumme wie P8as.41. Nach jedem Abruf stimmten alle 627 gültigen Cache-Werte mit den Ausgangsnachweisen überein. Im gemischten Fall prüfte der Job 741 Findings in 157 Gruppen neu. Sieben Kontrollen an einer temporären PHP-Datei ergaben dasselbe Resultat wie die direkte Prüfung bei unverändertem Inhalt, Änderung vor oder nach der Erneuerung, entfernter Datei, neuer Link-ID, verschobener Position und anderem Schlüssel.

### Empfehlung

Die gezielte Erneuerung verlagerte die Prüfzeit aus dem ersten Listenabruf. Ein Start erst nach Ablauf lässt eine Lücke, in der ein Benutzer die Prüfung selbst auslösen kann. Für P8as.44 einen separaten Aufruf alle 30 Minuten mit einer Stunde Vorlauf für den Datenbank-Cache vorsehen. Der Scheduler muss dafür laufen. Keine pauschale Verlängerung der Gültigkeit. Schlägt die Vorbereitung fehl oder pausiert der Rechner länger, bleibt die vollständige Prüfung beim Abruf erhalten. Die Messung belegt keine tatsächliche Scheduler-Ausführung oder gleichzeitige Zugriffe während des Jobs.

## P8as.44 · Geplante Erneuerung der Dateinachweise

Workbench 0.27.0 ergänzt `translation-workbench:renew-source-evidence`. Laravel startet den Befehl zur vollen und halben Stunde im Hintergrund. Der Scheduler verhindert überlappende Aufrufe. Die Vorbereitung nach einem Scan und die Erneuerung teilen sich außerdem die Sperre pro Scan. Ohne Datenbank-Cache oder abgeschlossenen regulären Scan entfällt die Erneuerung.

Der geplante Lauf berücksichtigt nur aktuelle Gruppen. Für Treffer mit höchstens einer Stunde Restlaufzeit erzwingt er dieselbe Prüfung wie für fehlende Nachweise. Erst nach vollständiger Prüfung ersetzt er den Eintrag für 24 Stunden. Die Liste und der bisherige Job nach einem Scan verlängern Treffer weiterhin nicht. Bei einem verpassten Termin bleibt die Prüfung beim Abruf erhalten.

### Prüfung

Der lokale Cron-Dienst war aktiv. Das Journal bestätigte minütliche Aufrufe von `schedule:run` für das Projekt. `schedule:list` zeigte den neuen Termin. Der erste reguläre Start des neuen Befehls wurde noch nicht beobachtet.

35 gezielte Unit-Tests und 477 isolierte PostgreSQL-Prüfungen bestanden. Zusätzlich wurde der registrierte Artisan-Befehl direkt mit schreibgeschützter Arbeitsgeneration und temporärem PostgreSQL-Cache ausgeführt. Pro Szenario ein Aufwärmlauf und drei Messungen. Alle zwölf Listenabrufe ergaben dieselbe erste Seite wie der bisherige Paketcode auf demselben Dateistand. Nach dem simulierten Ablauf fehlte kein Nachweis.

| Fällige Gruppen | Erneuerte Gruppen | Befehl im Median | Liste im Median |
| --- | ---: | ---: | ---: |
| 0 | 0 | 111,9 ms | 216,2 ms |
| 157 | 157 | 356,4 ms | 218,6 ms |
| 627 | 627 | 692,7 ms | 220,7 ms |

Die Liste enthielt 20.229 offene Findings. Für #46906 und #46907 stimmt der zuletzt bestätigte Datei-Hash noch mit der vorherigen Fassung von `GenerationEditor.php` überein. Beide Aufrufe sind im aktuellen Quellcode verifizierbar. Die Erneuerung ersetzt keine Scan-Bestätigung.

## P8as.45 · Scanbestätigung und regulärer Erneuerungslauf

Stand `cc0ec76c`, Workbench 0.27.0, Schema 11. Der reguläre Scan `0dee367e-ba26-422b-b6bc-95f1c9c708ce` vom 31. Dezember 2026 um 05:38:08 Uhr MEZ bestätigte #46906 und #46907. Beide Datei-Hashes stimmen mit der aktuellen `GenerationEditor.php` überein. Beide Findings sind für Deutsch abgeschlossen. Die offene Liste und der Findings-Zähler ergaben 20.227. Von 2.933 verifizierten Findings wartete keines mehr auf die Scan-Bestätigung.

Für 05:30 Uhr belegte das Cron-Journal nur den Scheduler-Start. Beim nächsten regulären Termin wurde der Ablauf direkt beobachtet. `schedule:run` startete um 06:00:01 Uhr. Nach dem Backup und der Cache-Bereinigung lief `translation-workbench:renew-source-evidence` um 06:01:53 Uhr. Laravel übergab um 06:01:54 Uhr den Exitcode 0 an `schedule:finish` für die zugehörige Sperre.

Vor und nach dem Lauf stimmten alle 627 Cache-Einträge mit den frisch geprüften Nachweisen für 2.933 Findings überein. Keine Gruppe lag innerhalb der letzten Stunde ihrer Gültigkeit. Alle Ablaufzeiten blieben unverändert. Damit sind der reguläre Start und der Fall ohne fällige Einträge belegt. Die Erneuerung fälliger Gruppen wurde in P8as.44 isoliert geprüft. Die Entwicklungsdatenbank wurde bei der Kontrolle nur gelesen.

## P8as.46 · Vergleich mit Workbench 0.27.0

Stand `b87574b3`, Schema 11, Scan aus P8as.45. Wie in P8as.33 wurde die Arbeitsgeneration schreibgeschützt abgefragt. Ein eigener temporärer PostgreSQL-Server hielt ausschließlich den Testcache. Gemessen wurden die Datenzugriffe für Deutsch mit 25 Findings pro Seite ohne Archiv oder Benutzerfilter. Anwendungsstart, HTTP, Livewire und Browser sind ausgeklammert. Datenbankpuffer und Dateisystem-Cache blieben erhalten.

Pro Variante gab es einen Aufwärmlauf und sechs gewertete Durchgänge. Für die ersten beiden Varianten erhielt jeder Listenabruf und jede erste Zählerabfrage einen eigenen Cache-Bereich, leer oder nur mit vorbereiteten Dateinachweisen. Die Wiederholung nutzte zusätzlich die gespeicherten Zähler. Alle Zeiten sind Mediane in Millisekunden. Die Vergleichsspalte enthält die früheren Werte mit Nachweisen.

| Vorgang | 0.26.47 mit Nachweisen | 0.27.0 ohne Nachweise | 0.27.0 mit Nachweisen | Ziel unter |
| --- | ---: | ---: | ---: | ---: |
| Offen, Seite 1 | 195,0 | 723,3 | 173,1 | 500 |
| Suche „Save“ | 146,9 | 128,8 | 122,4 | 300 |
| Nur nicht zugewiesen | 50,1 | 34,4 | 33,1 | 300 |
| Offen, Seite 2 direkt | 183,7 | 697,8 | 169,5 | 300 |
| 13 Tab-Zähler erstmals | 873,3 | 1.249,1 | 695,8 | 1.000 |
| 13 Tab-Zähler erneut | 75,6 | 55,1 | 55,7 | 100 |
| Editor ohne Zuordnung | 2,8 | 2,7 | 2,6 | 500 |
| Editor mit einzeln genutztem Schlüssel | 17,6 | 17,8 | 18,0 | 500 |
| Editor mit geteiltem Schlüssel | 15,7 | 15,6 | 15,5 | 500 |

Die dritte Variante startete mit einem leeren gemeinsamen Cache je Durchgang. Auf Seite 1 (729,5 ms) folgten die Suche „Save“ (128,4 ms), Seite 2 (167,2 ms), der Filter für nicht zugewiesene Findings (32,4 ms) und die Zähler (696,4 und 56,1 ms). Nur der erste Abruf überschritt sein Ziel.

Die Prüfsummen aller Listen, Zähler und neun Editorabrufe stimmten in allen 21 Durchgängen und mit dem Referenzlauf aus P8as.33 überein. Es gab 20.227 offene Findings, 333 Treffer für „Save“ und 19.205 ohne Zuordnung. Beide Seiten waren überschneidungsfrei. Pro Editorgruppe wurden drei Findings geprüft. Der langsamste gewertete Einzelabruf war #46588 mit 151,3 ms.

Mit vorbereiteten Nachweisen blieben alle sechs Durchgänge innerhalb der Ziele. Ohne Nachweise verfehlten Seite 1, Seite 2 direkt und die erstmalige Zählerabfrage jeweils sechsmal das Ziel. P8 bleibt offen. Als Nächstes bei leerem Cache für diese drei Abrufe die Zeit für Dateiprüfung, Datenbankzugriffe und Speichern der Nachweise getrennt erfassen. Die Messung erlaubt keine Aussage zur gesamten Wartezeit im Browser.

## P8as.47 · Zeitanteile bei leerem Cache

Stand `c822287c`, Workbench 0.27.0, Schema 11. Gleicher Scan und Messaufbau wie P8as.46. Temporäre Klassenkopien mit Messpunkten und ein eigener PostgreSQL-Cache ließen den Projektcode und die Arbeitsgeneration unverändert. Je Variante ein Aufwärmlauf und sechs gewertete Durchgänge. Alle geprüften Ergebnisse stimmten mit der Referenz aus P8as.46 überein.

| Median in ms | Seite 1 | Seite 2 direkt | 13 Zähler erstmals |
| --- | ---: | ---: | ---: |
| Gesamt ohne Nachweise | 720,8 | 698,5 | 1.242,0 |
| Workbench, Ausführung über PDOStatement::execute | 133,3 | 121,0 | 427,9 |
| Dateipfade, Hashes und Cache-Schlüssel | 16,6 | 15,7 | 32,2 |
| Nachweise aus dem Cache lesen | 3,8 | 2,8 | 17,0 |
| Fundstellen im Quellcode prüfen | 530,6 | 524,0 | 536,8 |
| Nachweise im Cache speichern | 13,9 | 13,4 | 12,4 |
| Übrige Zeit | 19,3 | 17,4 | 209,6 |
| Gesamt mit vorbereiteten Nachweisen | 175,7 | 166,9 | 691,3 |

Die übrige Zeit enthält unter anderem das Vorbereiten und Auslesen von Abfragen sowie die weitere Verarbeitung in PHP. Die PDO-Zeile erfasst nur die Ausführung vorbereiteter Workbench-Anweisungen. Die Cache-Zeiten enthalten die zugehörigen PostgreSQL-Zugriffe. Die Mediane wurden separat gebildet und addieren sich daher nur näherungsweise zum Gesamtwert.

Pro Abruf ohne Nachweise prüfte die Workbench 2.933 Aufrufe in 241 Dateien mit einer und 386 Dateien mit mehreren Fundstellen. Die Zähler lasen die Nachweise zweimal und prüften die Aufrufe nur einmal. Die Kontextprüfung in `CopiedSourceContext::check()` beanspruchte innerhalb der Quellcodeprüfung 451,6 ms, 444,6 ms beziehungsweise 458,0 ms. Mit vorbereiteten Nachweisen entfielen diese Prüfungen und das Schreiben. Die Hash-Prüfung blieb erhalten.

Eine zweite Messreihe für Seite 1 mit weiteren Messpunkten ergab 461,7 ms für die Kontextprüfung. Davon entfielen 123,3 ms auf die Ermittlung der Blade-Bereiche und 330,1 ms auf die Analyse von 2.649 PHP-Bereichen. In diesen 330,1 ms waren 180,0 ms für das Parsen von 36 PHP-Dateien und 51,9 ms für das Parsen von 2.613 Blade-Abschnitten enthalten.

Den größten Teil der Mehrzeit erklärt die erneute Kontextprüfung. Selbst der vollständige Wegfall des Speicherns würde keines der drei offenen Ziele erreichen. Als Nächstes prüfen, welche Kontextinformationen der reguläre Scan bereits für dieselbe Dateifassung und Aufrufposition liefert und wann eine erneute Prüfung zwingend bleibt. Vor einer Änderung die Übereinstimmung bei geänderten Dateien, Zuordnungen und Parserregeln prüfen.

## P8as.48 · Aussagekraft der Scandaten

Stand `b3d838b7`, Workbench 0.27.0, Schema 11. Für den regulären Scan `0dee367e-ba26-422b-b6bc-95f1c9c708ce` wurden die veröffentlichten Zuordnungen schreibgeschützt mit leerem Array-Cache geprüft. Für jedes verifizierte Finding wurden die Datei erneut gelesen, Hash und Ausdruck an der Byteposition verglichen und der Kontext mit `CopiedSourceContext::check()` neu bestimmt. Alle 2.933 Findings waren auch bestätigt und abgeschlossen. Die Stichprobe enthält nur positive Fälle.

| Übereinstimmung mit dem aktuellen Quellcode | Findings | Vollständige Dateigruppen | Findings in diesen Gruppen |
| --- | ---: | ---: | ---: |
| Letzter Scan mit Finding-ID, Pfad und Datei-Hash | 2.933 | 627 | 2.933 |
| Ursprünglicher Kontexttyp und bestätigter Aufruf | 2.933 | 627 | 2.933 |
| Sämtliche ursprünglichen Kontextfelder | 2.852 | 574 | 2.557 |
| Ursprünglicher Datei-Hash | 1.261 | 282 | 438 |
| Ursprünglicher Datei-Hash und sämtliche Kontextfelder | 1.249 | 274 | 424 |

Eine vollständige Gruppe umfasst alle hier geprüften Findings einer Datei. Bei 81 Findings enthält der aktuelle Kontext zusätzlich den Blade-Attributnamen, bei vier davon auch die Modellbindung. Ein anderer ursprünglicher Datei-Hash kann durch Änderungen außerhalb des Aufrufs entstehen.

### Grenzen der Wiederverwendung

- `CopiedSourceCapture::capture()` erfasst Pfad, Datei-Hash, Byteposition, Ausdruck, Kontext und Literal. `CompleteRescanWriter` speichert die Aufnahme neuer Findings in der Provenienz. Bei unveränderten Findings verknüpft er die ID mit dem Scan. Dessen Inventar enthält die Dateifassung. Die ursprüngliche Aufnahme bleibt historisch.
- `CompleteRescanPlan::compare()` kann eine exakte Position auch bei Prüfbedarf bestätigen. `SourceReplacementPreview::inspectCall()` prüft zusätzlich die unterstützte Aufrufform und den aktuellen Schlüsselnamen. Beispielsweise akzeptiert die Erfassung ein statisches benanntes erstes Argument, während die Ersetzungsprüfung es ablehnt. Auch die Behandlung von `@js` unterscheidet sich.
- `GenerationEditor::sourceCompletionForRows()` trennt Quellcodeprüfung, Scanbestätigung und Abschluss. Diese Entscheidungen müssen getrennt bleiben. Ein neuer Scan darf die historischen Aufnahmedaten nicht überschreiben.

### Vorschlag für den nächsten Versuch

Den vorhandenen Hintergrundjob `WarmWorkbenchSourceEvidence` als Ausgangspunkt verwenden. In einer isolierten PostgreSQL-Instanz einen dauerhaften Nachweis pro vollständig geprüfter Gruppe mit dem bisherigen Cache vergleichen. Nur positive Ergebnisse der strengen Prüfung übernehmen. Ein Treffer setzt dieselbe Generation, Prüfversion, denselben aufgelösten Pfad, einen frisch ermittelten Datei-Hash und dieselben sortierten Finding-Daten einschließlich Position, Ausdruck, Link-ID und Schlüssel voraus. Bei jeder Abweichung oder fehlendem Nachweis vollständig prüfen. Die unmittelbaren Prüfungen vor Schreibzugriffen bleiben bestehen.

Vor einer Schemaentscheidung die Ergebnisse für unveränderte und geänderte Dateien, neu verlinkte Findings, geänderte Prüfregeln und unvollständige Gruppen vergleichen. Mit geleertem Anwendungscache die beiden Seiten und alle 13 Zähler erneut messen. Für diese Analyse wurde kein dauerhafter Speicher eingerichtet.

## P8as.49 · Isolierter Vergleich dauerhafter Dateinachweise

Stand `12740135`, Workbench 0.27.0, Schema 11. Scan und Messumfang wie P8as.46, ohne Editor. Die Arbeitsgeneration wurde nur gelesen. Eine temporäre Kopie von `SourceReplacementGroups` verwendete eine separate Tabelle in einer eigenen PostgreSQL-Instanz. Ein eigener PHP-Prozess führte vorab `warmSourceEvidence()` aus. Die Tabelle enthielt danach 627 Fingerabdrücke für vollständig verifizierte Dateigruppen. Der Testserver wurde nach dem Versuch entfernt.

Der Primärschlüssel entspricht dem bisherigen Nachweisschlüssel aus Prüfversion, Datenbank, Schema, Generation, Schemaversion, aufgelöstem Pfad, frischem Datei-Hash und den nach ID sortierten Finding-Daten samt Zuordnung. Eine Sammelabfrage sucht die Fingerabdrücke. Bei Treffern entstehen ID, Pfad und Hash aus den aktuellen Daten. Bei Abweichungen läuft die vollständige Prüfung. Nur die Vorbereitung schreibt Nachweise. Der Prototyp liest die Tabelle direkt, ohne vorgeschaltete Suche im Anwendungscache.

### Laufzeiten

Je Variante ein Aufwärmlauf und sechs gewertete Durchgänge. Mediane in ms. Die erste und dritte Variante starteten je Listenabruf und erster Zählerabfrage mit einem leeren Anwendungscache. Die mittlere Variante enthielt nur vorbereitete Dateinachweise im bisherigen Cache. Die direkte Wiederholung durfte die Zählerwerte wiederverwenden.

| Vorgang | Ohne Nachweise | Bisheriger Cache vorbereitet | Separate Tabelle |
| --- | ---: | ---: | ---: |
| Offen, Seite 1 | 724,7 | 174,0 | 176,2 |
| Offen, Seite 2 direkt | 712,1 | 168,5 | 157,2 |
| 13 Tab-Zähler erstmals | 1.247,6 | 695,8 | 672,9 |
| 13 Tab-Zähler erneut | 54,3 | 54,9 | 55,4 |
| Suche „Save“ | 130,7 | 128,1 | 128,3 |
| Nur nicht zugewiesen | 34,8 | 32,4 | 32,8 |

Alle 21 Durchgänge stimmten bei Listen, Zählern und Prüfsummen mit P8as.46 überein. Mit der separaten Tabelle blieben alle sechs gewerteten Durchgänge innerhalb der Ziele. Beide Seiten fanden jeweils 627 Gruppen, die Zähler zweimal 627. Bei „Save“ passte nur eine von 16 Gruppen. Die übrigen 15 wurden erneut geprüft. Der Filter ohne Zuordnung benötigte keine Nachweise.

### Gegenproben und Entscheidung

Zwei Aufrufe in einer temporären PHP-Datei ergaben nach der Vorbereitung einen Treffer. Elf Änderungen lösten jeweils die erneute Prüfung aus. Geprüft wurden eine Teilmenge, andere Link-ID, andere Schlüssel-ID, Zeile, Spalte, Ausdruck, Schlüsselname, zusätzliche Leerzeile, auskommentierte Aufrufe, eine teilweise gültige Gruppe und eine ältere Prüfversion. Die Ergebnisse entsprachen jeweils dem direkten Prüfweg. Für die teilweise gültige Gruppe wurde nur der gültige Aufruf zurückgegeben und kein weiterer Nachweis gespeichert.

Der Vorteil liegt im Erhalt der Nachweise bei leerem Anwendungscache. Eine generelle Beschleunigung gegenüber dem vorbereiteten Cache ist aus den Messungen nicht ableitbar. Ohne vorherige erfolgreiche Vorbereitung bleiben die Kosten der vollständigen Prüfung. Gemessen wurden Datenzugriffe ohne Browser und ohne gleichzeitigen Austausch der Nachweise.

Vor einer Umsetzung den Lebenszyklus für einen einzigen aktiven Nachweisbestand je Arbeitsgeneration festlegen. Vollständige Vorbereitung, atomarer Austausch, Schutz vor verspäteten Jobs, Bereinigung und Rückfall auf die strenge Prüfung bei fehlender Tabelle oder ungültigen Nachweisen sind noch zu testen. Die Schemaentscheidung steht aus.

## P8as.50 · Austausch und Ausfall der Dateinachweise

Stand `8489cfd6`, Workbench 0.27.0. Der Versuch verwendete einen temporären PostgreSQL-18-Server mit getrennten PDO-Verbindungen, zwei synthetischen Generationen und je 627 Testeinträgen. Für die inhaltlichen Gegenproben dienten zwei Aufrufe in einer temporären PHP-Datei und die bestehende Methode `SourceReplacementPreview::verifiedFileOccurrences()`. Die Entwicklungsdatenbank blieb unberührt.

### Verfahren im Versuch

Eine Steuerzeile je Generation hält die aktuelle Scan-ID, die zuletzt vergebene Auftragsnummer und die aktive Auftragsnummer. Die Nummer wird bei Beauftragung vergeben, damit ein spät gestarteter Job seine ursprüngliche Reihenfolge behält. Die Vorbereitung läuft außerhalb des Austauschs. Zur Veröffentlichung aktualisiert der Schreiber die Steuerzeile nur bei passender Generation, Scan-ID und letzter Auftragsnummer. Ein bereits veröffentlichter Auftrag scheidet aus. In derselben Transaktion löscht er nur die Einträge dieser Generation und fügt den vorbereiteten Bestand ein. Leser prüfen aktive Auftragsnummer und Fingerabdruck in einer Abfrage.

| Gegenprobe | Beobachtung |
| --- | --- |
| Nach dem Löschen und nach 300 von 627 neuen Einträgen | Andere Leser sahen jeweils alle alten Einträge. |
| Nach Commit | Eine neue Abfrage sah den neuen Bestand. Eine laufende Repeatable-Read-Transaktion behielt den alten bis zum Transaktionsende. |
| Konkurrierende Schreiber | Die Steuerzeile sperrte die konkurrierende Vergabe bis zum gesetzten Testlimit von 250 ms. |
| Alter Scan, überholter Auftrag desselben Scans und doppelte Ausführung | Der Austausch wurde abgewiesen, auch wenn der neuere Auftrag noch nicht veröffentlicht war. |
| Doppelter Primärschlüssel oder Verbindungsabbruch während des Schreibens | Der vorherige vollständige Bestand blieb sichtbar. |
| Erfolgreicher leerer Bestand und zwölf weitere Wechsel | Die leere Übergabe entfernte alle Einträge der Zielgeneration. Nach jedem vollen Wechsel waren exakt 627 Einträge sichtbar. Die zweite Generation blieb unverändert. |
| Fehlender oder falscher Fingerabdruck, neue Link-ID, veränderte Datei | Die strenge Prüfung lieferte dieselben IDs wie der direkte Prüfweg. Nach Änderung eines Aufrufs blieb nur das zweite Finding gültig. |
| Fehlende Tabelle oder Sperrzeitüberschreitung beim Lesen | Ein Rollback zum Savepoint erlaubte die strenge Prüfung und weitere Abfragen in derselben Transaktion. |

### Folgerungen für die Schemaentscheidung

Ein aktiver Bestand pro Generation genügt im Versuch. Der Zähler für Aufträge muss mit dem Abschluss des maßgeblichen Scans koordiniert werden. Die Veröffentlichung darf nur nach erfolgreicher vollständiger Vorbereitung beginnen. Ein Abbruch darf keinen leeren Bestand veröffentlichen. Bei einer erneuten Ausführung nach Fehler ist die zuletzt vergebene Nummer maßgeblich. Eine überholte Aufgabe darf auch nach einem Fehler ihres Nachfolgers nicht nachrücken.

Der Rückfall wurde für fehlende Treffer und gezielt für die PostgreSQL-Fehler `42P01` und `55P03` beim optionalen Lesen geprüft. Ein Ausfall der gesamten Workbench-Verbindung ist damit nicht abgedeckt. Die Bereinigung betrifft sichtbare Zeilen, die physische Speicherfreigabe wurde nicht gemessen. Der Versuch simulierte Scanwechsel und Auftragsvergabe. Die Einbindung in Scanabschluss, Scheduler und Queue sowie die Kompatibilität mit Schema 11 sind vor der Produktivübernahme noch zu prüfen.

## P8as.51 · Integrationsplan für Schema 12

Stand `ec2b9756`, Workbench 0.27.0. Entwurf zur Abstimmung. P8as.49 und P8as.50 belegen die isolierten Versuche. Die folgenden Änderungen sind noch nicht implementiert.

### Schema und Zuständigkeiten

- `WorkingGenerationSchema` um `v12/source-evidence.sql` in `UPGRADE_FILES` ergänzen. Neuanlage und explizites Upgrade verwenden dieselbe Datei. Bestehende SQL-Dateien, Scanbelege und Findings bleiben unverändert. Manifest und Katalog wie bisher prüfen. Kein automatisches Upgrade beim Lesen.
- Eine Steuerzeile je Generation hält die zuletzt beauftragte Scan-ID und Auftragsnummer sowie die aktive Scan-ID und Nummer. Diese Paare dürfen während der Vorbereitung verschieden sein. Eine zweite Tabelle enthält nur Generation, aktive Auftragsnummer und Fingerabdruck mit eindeutigem Schlüssel je Generation und Fingerabdruck. Ein fehlender Bestand ist ein gültiger Startzustand.
- Ein gemeinsamer Dienst für die Arbeitsgeneration übernimmt Reservierung, Sammelabfrage und Austausch. `SourceReplacementGroups` bleibt für Gruppierung, Prüfung und Fingerabdruck zuständig. Für beide Speicherwege dieselbe Prüfversion und dieselben sortierten Daten verwenden. Bei Änderungen der Prüfregeln die Version erhöhen. Keine zusätzlichen Übersetzungen, Quelltexte oder Scanfenster speichern.

### Scanabschluss und Queue

1. Direktspeicherung und bestätigte Vorschau laufen in `WorkingScanService::save()` zusammen. Nach erfolgreicher Rückkehr von `CompleteRescanWriter::apply()` und Commit von `BaselineOperation` den Auftrag in einer eigenen kurzen Transaktion auf derselben Arbeitsverbindung reservieren, solange `locked()` noch die reguläre Scansperre hält. Keine Reservierung für Vorschau, geänderten Plan, fehlgeschlagenen Scan oder automatische Teilbestätigung. Eine Wiederholung derselben Scanoperation erhält keine neue Nummer.
2. Die Nummer getrennt vom gespeicherten Scanergebnis an `RunWorkbenchScan` zurückgeben. Wie bisher nach der Statusablage und Freigabe der Workersperre auf der Verbindung `background` starten. Ein Fehler bei Reservierung oder Versand wird gemeldet. Der gespeicherte Scan behält seinen Abschlussstatus. Der Scheduler kann eine ausgebliebene Vorbereitung nachholen.
3. `WarmWorkbenchSourceEvidence` erhält die Nummer bereits beim Versand. Eine optionale Eigenschaft mit Standardwert null erlaubt das Lesen älterer Jobs. Unter Schema 12 dürfen Jobs ohne Nummer keine neue Nummer selbst beschaffen. Vor der Arbeit das vollständige Ziel einschließlich Root, Pfaden, Generation und Schemaversion sowie Scan und Nummer prüfen. Eine Sperre pro Auftrag verhindert doppelte Arbeit. Eine Sperre nur pro Scan könnte einen neueren Auftrag desselben Scans unterdrücken.
4. Über die von `GenerationEditor::warmSourceEvidence()` verwendete Auswahl die vollständigen veröffentlichten Gruppen ermitteln. Die Prüfung läuft außerhalb der Austauschtransaktion. Nur vollständige positive Nachweise übernehmen. Bei abgebrochener Ermittlung des Bestands keinen Austausch beginnen. Ein erfolgreich ermittelter leerer Bestand darf den bisherigen ersetzen.

### Austausch und Erneuerung

- Reservierung durch den Scheduler und Veröffentlichung müssen mit dem regulären Scanabschluss serialisiert werden. Als ersten Versuch in einer kurzen Transaktion `LOCK TABLE translation_workbench_scan_runs IN SHARE MODE NOWAIT` vor der Steuerzeile testen. Das kollidiert mit der bestehenden Sperre `SHARE ROW EXCLUSIVE` in `CompleteRescanWriter::apply()`. Bei Konflikt zurückrollen und später nachholen. Sperrdauer und Auswirkungen auf andere Schreiber vor Übernahme messen. Keine Dateiprüfung unter dieser Sperre.
- Nach Sperrerwerb den letzten abgeschlossenen regulären Scan mit der bestehenden Reihenfolge aus `latestCompletedScanId()` neu ermitteln. Zielidentität, Scan, letzte Nummer und noch nicht aktive Nummer beim Austausch abgleichen. Nur bei erfolgreichem Vergleich alte Gruppen dieser Generation löschen, neue gebündelt einfügen und aktive Kennung im selben Commit setzen. Bei Fehler bleibt der alte Bestand sichtbar. Eine erneute Ausführung einer überholten Nummer bleibt wirkungslos.
- Den bestehenden Halb-Stunden-Termin in `routes/console.php` beibehalten. In `RenewSourceEvidence` für die reguläre Arbeitsgeneration mit Schema 12 die Abhängigkeit von `DatabaseStore` aufheben. Im bereits gestarteten Hintergrundprozess denselben Job direkt ausführen. Ohne regulären Scan nichts tun. Bei unverändertem, vollständigem Bestand keine neue Nummer und keine Schreibvorgänge. Fehlende, abweichende oder weggefallene Gruppen und ausgebliebene Aufträge berücksichtigen. Vor einer erneuten Reservierung kontrollieren, ob sich die beobachtete Auftragsnummer inzwischen geändert hat. Einen aktuell laufenden Job überspringen, einen verwaisten Auftrag beim Folgetermin mit neuer Nummer ersetzen.

### Lesen und Kompatibilität

Schema 11 behält Datenbankcache, Ablaufzeiten und Erneuerung unverändert. Für Schema 12 liest eine Sammelabfrage die aktiven Fingerabdrücke. Ohne Treffer, etwa bei einer Teilgruppe aus der Suche, vollständig prüfen. Listenaufrufe schreiben keine Nachweise. Explizite Diagnose über `onUnverified`, Scanbestätigung und unmittelbare Prüfungen vor Dateiänderungen bleiben unabhängig. Kein zweiter Nachweiscache für Schema 12.

Bei optionalen Lesezugriffen innerhalb einer Transaktion einen Savepoint verwenden. Fehlende Tabelle und Sperrzeitüberschreitung wie in P8as.50 behandeln, sonst Fehler weitergeben. Die vorhandene Manifest- und Katalogprüfung darf dadurch nicht umgangen werden. Ein beschädigtes Schema bleibt ein Fehler. Vor dem Upgrade alle Prozesse auf kompatiblen Code bringen. Älterer Code mit maximaler Version 11 lehnt Schema 12 ab.

### Vorgeschlagene Umsetzung und Abnahme

- [x] P8as.52 · Speicher und SQL-Datei mit isolierter Neuanlage und Upgrade von 11 auf 12 prüfen. Manifest, Katalog, parallele Leser, Sperrkonflikte, Rollback und überholte Aufträge als wiederholbare Integrationstests absichern.
- [x] P8as.53 · Beide Speicherwege des Scans, Queue und Scheduler anbinden. Ausgebliebenen Versand, verwaiste Jobs, konkurrierende Erneuerung und Zielwechsel prüfen.
- [x] P8as.54 · Lesen aktivieren und Ergebnisse unter Schema 11 und 12 vergleichen. P8as.49 einschließlich Suche, leerem Anwendungscache und allen 13 Zählern wiederholen. Erst nach Abnahme über die lokale Aktivierung entscheiden.

## P8as.52 · Speicher und Upgrade für Schema 12

Workbench 0.28.0. `WorkingGenerationSchema` kennt die zusätzliche SQL-Datei `v12/source-evidence.sql`. Neue Generationen beginnen mit leeren Nachweistabellen. Das Upgrade bestehender Generationen bleibt explizit. Die lokale Arbeitsgeneration wurde nicht aktualisiert. Die neuen Tabellen werden im laufenden Workflow noch nicht befüllt oder abgefragt.

`SourceEvidenceStore` reserviert Auftragsnummern nur für die angegebene Generation und den letzten abgeschlossenen regulären Scan. Eine Erneuerung muss die zuletzt beobachtete Nummer angeben. Der atomare Austausch prüft diese Nummer und die Scan-ID erneut. Ein auf den Commit verschobener Fremdschlüssel bindet jeden Fingerabdruck an den aktiven Auftrag. Eine fehlgeschlagene Veröffentlichung erhält den vorherigen Bestand. Der Aufrufer darf eine leere Liste nur nach erfolgreicher vollständiger Vorbereitung veröffentlichen.

Reservierung und Austausch verlangen eine eigene Transaktion. Bei einem konkurrierenden regulären Scan weicht der Schreiber über `SHARE MODE NOWAIT` aus. Für weitere Sperren gilt innerhalb der Schreibtransaktion ein Limit von 250 ms. Die optionale Sammelabfrage fordert `ACCESS SHARE` auf beiden Nachweistabellen ohne Wartezeit an. Fehlende Tabellen und Sperrkonflikte liefern keine Treffer. Ein Savepoint schützt dabei die äußere Transaktion. Andere Fehler werden weitergegeben.

### Isolierte Prüfung

`php tests/Integration/TranslationWorkbench/source-replacement.php` startete einen eigenen PostgreSQL-18-Server. 825 Prüfungen bestanden. Für die Ausgangsversionen 2 bis 11 stimmten Manifest und Katalog nach dem Upgrade mit einer Neuanlage überein. Das wiederholte Upgrade blieb wirkungslos. Der Test vergleicht auch die bestehenden Zähler, Listeneinträge und Editordaten.

Die zusätzlichen Fälle in `source-evidence.php` verwenden getrennte Verbindungen im von Schema 11 aktualisierten Testbestand. Geprüft sind unter anderem parallele Leser, ein laufender Scan, gesperrte Steuerzeile, verspätete Aufträge, Rücknahme bei doppeltem Fingerabdruck, fehlende Tabelle, schreibgeschützte Transaktion und leerer Bestand. Zwölf weitere Wechsel mit je 627 synthetischen Fingerabdrücken dauerten für den vollständigen Aufruf von `publish()` im Median 10,99 ms und maximal 12,8 ms. Darin ist der Commit enthalten. Die Messung liefert eine obere Grenze für die Sperrdauer in diesen Durchgängen.

Als Nächstes in P8as.53 Reservierung und Veröffentlichung an die Hintergrundverarbeitung anbinden. Vor dem lokalen Upgrade auch P8as.54 abschließen und die Aktivierung abstimmen.

## P8as.53 · Auftragsvergabe und Erneuerung

Workbench 0.29.0. Ab Schema 12 reserviert `WorkingScanService::save()` nach dem Commit eines regulären Scans die Auftragsnummer unter der bestehenden Scansperre. Direktspeicherung, bestätigte Vorschau und der Terminalbefehl mit `--apply` verwenden dieselbe Reservierung. Die Nummer wird separat vom Scanbeleg übergeben. Vorschauen und geänderte Pläne lösen keinen Auftrag aus. Fehler bei der Reservierung oder beim Versand ändern den gespeicherten Scanstatus nicht.

`WarmWorkbenchSourceEvidence` überprüft das Scan-Ziel und sperrt pro Scan und Nummer. Der Editor prüft vor der Vorbereitung den offenen Auftrag und den letzten abgeschlossenen Scan. Der Speicher prüft die Berechtigung zum Austausch erneut in der Schreibtransaktion. Die Vorbereitung nutzt dieselben Fingerabdrücke und Prüfregeln wie der bisherige Cache. Bei nicht lesbarer Quelldatei bricht die Ermittlung des Bestands ab. Geänderte Aufrufe werden neu geprüft und nur vollständig verifizierte Dateigruppen übernommen.

Der bestehende Halb-Stunden-Termin holt fehlende Reservierungen nach und ersetzt offene Aufträge ohne aktive Sperre. Ein unveränderter vollständiger Bestand benötigt keine neue Nummer. Die zweite Abfrage nach Erwerb der Sperre berücksichtigt einen zwischenzeitlichen Abschluss. Für Schema 11 bleiben Cache und Erneuerungsfrist erhalten. Die lokale Arbeitsgeneration wurde nicht aktualisiert. Die Listen und Zähler lesen weiterhin aus dem bisherigen Cache.

### Prüfung

- `work-in-progress.php` bestand 490 Prüfungen auf dem isolierten PostgreSQL-Server. Eine zusätzliche leere Testgeneration prüfte die tatsächliche Reservierung bei Vorschau, Bestätigung und direkter Speicherung. Weitere Fälle decken verlorenen Versand, laufende und verspätete Jobs, geänderte und fehlende Quelldateien sowie Wiederherstellung ab.
- `source-replacement.php` bestand 825 Prüfungen einschließlich Upgrade, Sperren und Austausch.
- 95 gezielte Pest-Tests mit 608 Assertions prüften unter anderem die serialisierte Jobübergabe und beide Scheduler-Pfade. Der Versand wurde mit einer Test-Queue geprüft. Ein realer Schema-12-Schedulerlauf auf der lokalen Arbeitsgeneration steht bis zur Aktivierung aus.

P8as.54 soll die Lesewege an den Bestand anbinden und die Ergebnisse einschließlich Teilgruppen und fehlender Nachweise mit Schema 11 vergleichen. Erst danach die lokale Aktivierung abstimmen.

## P8as.54 · Lesewege im Vergleich

Workbench 0.29.1 liest ab Schema 12 die aktiven Fingerabdrücke gebündelt. Jede Dateigruppe muss einschließlich Dateiinhalt, Positionen und Zuordnungen übereinstimmen. Fehlt der Nachweis, prüft die Workbench die Gruppe direkt und übernimmt nur bestätigte Fundstellen. Listen und Zähler schreiben dabei keine Nachweise. Diagnose und Prüfung vor der Ersetzung verwenden keine dauerhaften Nachweise. Schema 11 behält seinen bisherigen Cache.

Zwei isolierte PostgreSQL-Kopien von Scan `0dee367e-ba26-422b-b6bc-95f1c9c708ce`, davon eine auf Schema 12 aktualisiert. Pro Variante ein Aufwärmlauf und sechs Messungen in eigenen PHP-Prozessen. Jede Operation außer der Zählerwiederholung bekam einen eigenen Datenbankcache. Bei vorbereitetem Schema 11 enthielt dieser nur die Dateinachweise. Bei vorbereitetem Schema 12 lagen 627 Gruppen in der Arbeitsgeneration. Gemessen wurden die Serveraufrufe ohne Browser, Rendering und Vorbereitung.

| Median in ms | 11 leer | 11 vorbereitet | 12 leer | 12 vorbereitet | 12 vorbereitet Min.–Max. |
| --- | ---: | ---: | ---: | ---: | ---: |
| Offen | 871,3 | 252,0 | 822,5 | 287,3 | 246,9–337,0 |
| Suche `Save` | 148,5 | 156,8 | 132,3 | 161,8 | 151,3–179,5 |
| Seite 2 | 822,8 | 220,7 | 745,6 | 228,4 | 218,5–245,2 |
| Ohne Zuordnung | 43,9 | 48,5 | 35,8 | 50,7 | 48,2–55,5 |
| 13 Zähler | 1525,0 | 808,3 | 1863,8 | 849,9 | 788,9–923,6 |
| Zähler wiederholt | 65,2 | 70,2 | 58,8 | 69,7 | 64,9–94,9 |

Alle 28 Läufe ergaben identische Listen einschließlich Workflow-Status und Shared-Zusammenfassungen, 13 Zähler und neun Editoransichten. Es gab 20.229 offene Findings, 333 Treffer für `Save`, 19.205 ohne Zuordnung und 2.931 abgeschlossene Findings. Die Editormediane mit vorbereitetem Schema 12 lagen bei 3,3 ms ohne Zuordnung, 22,2 ms bei einfacher und 19,1 ms bei geteilter Nutzung. Der höchste Einzelwert war 230,3 ms.

Mit vorbereiteten Nachweisen erreicht Schema 12 auch nach Verlust des Anwendungscaches die Zeitziele. Der warme Cache von Schema 11 war im Median beim Öffnen um 35,3 ms schneller. Ohne Vorbereitung verfehlen beide Varianten die Ziele für Öffnen, Blättern und den ersten Zählerabruf. Bei Schema 12 bleibt dieser Aufwand bis zur erfolgreichen Vorbereitung bestehen. Die Integration prüft zusätzlich Teilgruppen, verschobene Aufrufe, geänderte Dateien, leeren Bestand und fehlende Tabelle.

- [x] P8as.55 · Nach Freigabe die lokale Arbeitsgeneration aktualisieren, Vorbereitung kontrollieren und Liste sowie Zähler mit leerem Anwendungscache erneut messen.

## P8as.55 · Lokale Aktivierung

Nach Freigabe am 31.12.2026 mit Workbench 0.29.1 den lokalen Horizon-Worker erneuert, die Arbeitsgeneration privat gesichert und das Archiv vollständig ausgelesen. `translation-workbench:upgrade-scan-schema --apply` hat `current_generation_v2` von 11 auf 12 aktualisiert. Die anschließende Schemaprüfung war erfolgreich. Anzahl und Gesamtprüfsumme aller 46.913 Findings blieben gleich. Für den Scan aus P8as.54 hat `translation-workbench:renew-source-evidence` 627 Dateigruppen unter Auftrag 1 aktiviert. Ein zweiter Aufruf beließ es bei Auftrag 1. Der Halb-Stunden-Termin ist registriert.

Je Schema ein Aufwärmlauf und sechs Messungen auf der lokalen Arbeitsgeneration mit lesender Verbindung. Der Anwendungscache lag je Aufruf in separaten temporären PostgreSQL-Tabellen mit eigenem Präfix je Operation. Nur die Zählerwiederholung verwendete dasselbe Präfix. Der reguläre Cache blieb erhalten. Alle 14 Läufe stimmten bei Listen, Workflow-Status, Shared-Zusammenfassungen, 13 Zählern und neun Editoransichten überein.

| Serverzeit im Median | Schema 11 | Schema 12 vorbereitet |
| --- | ---: | ---: |
| Offen | 759,0 ms | 199,9 ms |
| Seite 2 | 711,7 ms | 164,5 ms |
| Suche `Save` | 132,9 ms | 136,1 ms |
| Ohne Zuordnung | 32,7 ms | 32,7 ms |
| 13 Zähler | 1.224,0 ms | 622,0 ms |
| Zähler wiederholt | 57,0 ms | 55,2 ms |

Die Messung erfasst den Einstieg mit leerem Anwendungscache. Für den Vergleich mit warmem Cache siehe P8as.54. Browser und Rendering sind ausgeklammert. Die automatische Vorbereitung nach einem regulären Scan wird in P8as.56 geprüft.

## P8as.56 · Automatische Vorbereitung nach dem Scan

- [x] Regulären Scan unter Schema 12 speichern und die automatische Aktivierung des neuen Auftrags ohne manuelle Erneuerung prüfen.

Am 31.12.2026 bestätigte der reguläre CLI-Scan `3ea92951-6e9d-4fbc-b5d4-da3aafb3cbb2` 23.160 Findings. Keine Neuanlagen, Verschiebungen oder Entfernungen. 50 Dateien blieben zur Prüfung markiert. Unmittelbar nach dem Speichern war Auftrag 2 angefordert und Auftrag 1 mit 627 Gruppen aktiv. Bei der Kontrolle vier Sekunden später gehörten angeforderter und aktiver Auftrag 2 zum neuen Scan. Alle 627 Gruppen waren verfügbar. Die Nachweisprüfung läuft über Laravels Queue-Verbindung `background` in einem eigenen PHP-Prozess. CLI und UI verwenden dafür beide `WarmWorkbenchSourceEvidence::afterScan()`. Der Browserablauf wurde hier nicht geprüft.

Der Scan bestätigte die geänderte Datei `GenerationEditor.php`. Die beiden zugeordneten Findings #46906 und #46907 sind in der Abschlussliste für Deutsch nachgewiesen. Offen sank von 20.229 auf 20.227, abgeschlossen stieg von 2.931 auf 2.933. Die übrigen elf Zähler und neun Editoransichten blieben gleich. Mit dem Messverfahren aus P8as.55 lagen die Mediane für Öffnen und Seite 2 bei 179,3 und 164,3 ms, für die Zähler bei 638,9 ms und beim erneuten Abruf bei 56,7 ms.

## P8as.57 · Wartezeiten in Chromium

- [x] Einstieg, Tab-Zähler, Blättern, Suche und Finding-Editor im Browser messen.

Stand `29a4ea60`, Workbench 0.29.1. Isolierte PostgreSQL-Kopie des Scans aus P8as.56 mit 627 vorbereiteten Gruppen und identischem Quellpfad. Synthetisches Admin-Konto, Deutsch, 25 Findings, Inspector aus. Playwright mit Chromium ohne Fenster bei 1440 × 1000, PHP-Entwicklungsserver mit OPcache auf Loopback, lokale Build-Artefakte, Debug und Telescope aus. Sechs Paare mit getrenntem Anwendungscache je Paar, jeweils zuerst leer und dann wiederverwendet. Jeder Durchgang hatte einen neuen Browserkontext. Die Messung bildet weder den lokalen HTTPS-Server noch Firefox exakt ab.

Die Werte sind Mediane in ms. Für die Darstellung dienen zwei aufeinanderfolgende Animationsframes nach Livewire-Initialisierung, Zählerereignis, Wechsel der ersten Zeile oder Öffnen des Editor-Dialogs als Näherung. Die Browserzeit ab Antwortende umfasst auch Livewire, Alpine und das Warten auf die Frames. PHP umfasst den Request bis zur fertigen Antwort. Die darin enthaltenen Spalten für SQL (PDO-Ausführung der Arbeitsgeneration) und Livewire-Render-Hook sind keine zusätzlichen Zeiten. Der Render-Hook umfasst die View-Ausgabe einschließlich Blade und gegebenenfalls verschachtelter Komponenten.

| Vorgang | Gesamt leer | Gesamt warm | PHP warm | davon SQL | davon Render-Hook | ab Antwortende warm |
| --- | ---: | ---: | ---: | ---: | ---: | ---: |
| Navigation bis Livewire-Initialisierung und Frames | 731 | 658 | 368 | 158 | 112 | 279 |
| Zähler ab eigenem Request | 676 | 127 | 94 | 9 | – | 29 |
| Klick auf Seite 2 | 553 | 571 | 375 | 191 | 117 | 171 |
| Eingabe von `Save` bis Ergebnis | 985 | 988 | 326 | 135 | 121 | 139 |
| Klick auf Bearbeiten für #46842 | 209 | 219 | 86 | 39 | – | 111 |

Der erste sichtbare Inhalt erschien nach 512 bzw. 442 ms (First Contentful Paint). Von der Navigation bis zu den nachgeladenen Zählern vergingen 1.395 bzw. 784 ms. Die Suche wartete in beiden Varianten rund 508 ms bis zum Request, passend zum konfigurierten Debounce von 500 ms. Alle zwölf Läufe lieferten identische 13 Zähler und dieselben ersten Findings beim Einstieg (#46913), nach dem Blättern (#46825) und nach der Suche (#46842).

Ein separater Lauf zerlegte die Livewire-Antworten. Auf Seite 2 entfielen von 1.453.101 HTML-Bytes 815.550 auf die Tabelle und 381.347 auf 23 Dialoge. Die Suche lieferte 1.470.361 HTML-Bytes mit demselben Dialogumfang. Der Transfer auf Loopback dauerte beim Blättern im Median unter 2 ms. Aus der Größe allein lässt sich keine Zeitersparnis ableiten. Der Editor öffnete ohne vollständige HTML-Ausgabe der Komponente.

- [x] P8as.58 · Nach Abstimmung isoliert vergleichen, ob das Auslassen unveränderter Dialoge bei Suche und Pagination die Render- und Browserzeit senkt. Identische Zeilen, Zähler, Editorzugriff, Fokus und Schließen der Dialoge prüfen. Den Such-Debounce für den Vergleich konstant halten.

## P8as.58 · Dialoge bei Listenänderungen

Stand `a8b088a5`, isolierte Chromium-Umgebung und Messpunkte wie in P8as.57. Zehn Paare bei warmem Anwendungscache, abwechselnd A/B und B/A. A ist die bestehende Ansicht. Nur in der temporären Ansicht B umschloss eine zusätzliche Livewire-Insel das Include `modals.index`. Bei einem einzelnen `gotoPage` für `findingsPage` oder einem einzelnen `$commit` mit ausschließlich `search` übersprang sie die Dialogausgabe. Der Such-Debounce blieb bei 500 ms. Keine Änderung am Produkt.

| Vorgang | Median A | Median B | Median der paarweisen Ersparnis | B schneller |
| --- | ---: | ---: | ---: | ---: |
| Seite 2 | 557,5 ms | 512,9 ms | 47,6 ms | 10/10 |
| Suche nach `Save` | 991,6 ms | 961,7 ms | 31,0 ms | 9/10 |
| Editor #46842 | 207,1 ms | 205,4 ms | −1,9 ms | 4/10 |

Die dekodierte Livewire-Antwort schrumpfte jeweils um 398.697 Bytes, beim Blättern von 1.511.775 auf 1.113.078 und bei der Suche von 1.529.899 auf 1.131.202 Bytes. Im paarweisen Median sparte der Render-Hook 18,8 bzw. 19,0 ms. Vom Antwortende bis zur Darstellung waren es 10,6 bzw. 5,3 ms. Der Editor zeigte keinen stabilen Vorteil.

Alle 20 Durchgänge lieferten dieselben 13 Zähler und dieselben IDs und sichtbaren Texte für jeweils 25 Zeilen beim Einstieg, nach dem Blättern und nach der Suche. Alle 23 Dialogelemente blieben verbunden. Nach dem Blättern lag der Fokus auf dem Dokument, nach der Suche im Eingabefeld. Der Editor zeigte #46842. Escape gab den Fokus an dessen Bearbeiten-Button zurück.

Zusätzliche Tastaturtests bestätigten in beiden Varianten das erneute Öffnen per Enter und die Fokusrückgabe beim Schließen per X. Auch 800 ms nach dem Öffnen war der Fokus auf dem Dokument. Tab führte zum Workflow-Status im Dialog. Bei wiederholter Bedienung meldete Chromium in beiden Varianten gelegentlich ausstehende ResizeObserver-Benachrichtigungen. Der isolierte Server lehnte die Weiterleitung an `/_boost/browser-logs` mit HTTP 404 ab. Die zwanzig Zeitmessungen zeigten keine HTTP- oder Playwright-Seitenfehler.

Die Insel allein erreicht das Ziel für den Seitenwechsel nicht. Vor einer Übernahme müssten kombinierte Updates, offene Dialoge und kontextabhängige Inhalte geprüft werden. Der Versuch deckt nur die beiden einzelnen Listenaktionen ab.

- [x] P8as.59 · Nach Abstimmung den Anteil wiederholter Zeileninhalte und Tooltips an Renderzeit und Browserarbeit isoliert messen. Darstellung, Bedienung und Suchverzögerung im Produkt beibehalten.

## P8as.59 · Tabellenzeilen und Tooltips

Stand `cee18e86`, Scan aus P8as.56, isolierte Chromium-Umgebung und Zeitpunkte wie in P8as.57. Nach einem Aufwärmdurchgang je Variante liefen acht Blöcke mit warmem Anwendungscache in den Reihenfolgen ABDC, BCAD, CDBA und DACB, jeweils zweimal. Der Tabellenkopf, die 23 Dialoge, die Datenabfragen und die Suchverzögerung von 500 ms blieben erhalten. Alle Varianten außer A waren temporäre Messansichten.

| Variante | Seite 2 | Suche `Save` | Antwort Seite 2 | Antwort Suche |
| --- | ---: | ---: | ---: | ---: |
| A · aktuelle Ansicht | 557 ms | 997 ms | 1.511.773 B | 1.529.897 B |
| B · ohne direkt in der Zeile definierte Tooltips | 522 ms | 962 ms | 1.355.498 B | 1.373.611 B |
| C · zusätzlich ohne Tooltips der eingebundenen Komponenten | 511 ms | 965 ms | 1.309.852 B | 1.317.597 B |
| D · nur Finding-ID in einer Zelle je Zeile | 402 ms | 837 ms | 694.570 B | 694.292 B |

Mediane der Gesamtzeiten und dekodierten Livewire-Antworten. Die folgende Tabelle vergleicht jeweils zwei Varianten innerhalb desselben Blocks. Die Mediane der paarweisen Differenzen sind unabhängig voneinander berechnet und daher nicht addierbar.

| Einsparung | Gesamt | Render-Hook | Ab Antwortende bis Darstellung |
| --- | ---: | ---: | ---: |
| A → C, Seite 2 | 57,5 ms | 22,5 ms | 41,1 ms |
| A → C, Suche | 30,8 ms | 21,6 ms | 22,4 ms |
| C → D, Seite 2 | 110,8 ms | 49,6 ms | 52,9 ms |
| C → D, Suche | 124,5 ms | 54,2 ms | 60,9 ms |

C war gegenüber A beim Blättern in sieben von acht Blöcken schneller, bei der Suche in allen acht. Selbst D blieb beim Blättern über 300 ms. Alle 32 Läufe ergaben dieselben 13 Zähler und dieselben 25 IDs in gleicher Reihenfolge je Ansicht. A, B und C stimmten auch beim sichtbaren Zeilentext überein. Das Suchfeld behielt den Fokus. Keine HTTP- oder Playwright-Seitenfehler. B bis D schränken Funktionen ein und dienen allein zur Kostenschätzung.

In einem separaten Durchgang zählte `tbody [data-flux-tooltip]` auch die als Dropdown gerenderten Tooltips. Auf Seite 2 waren es 152 (75 Hover, 77 anklickbar), bei der Suche 158 (79 je Art), dazu jeweils acht im Tabellenkopf. Die Hinweise für „Nicht zugewiesen“ und „Arbeitsablauf-Status“ erschienen jeweils 25-mal. Die Aktionsspalte belegte in beiden Ansichten rund 419 kB des serialisierten Zell-HTML, ohne Zeilentooltips noch 334 kB. Das sind DOM-Größen nach Initialisierung, keine Übertragungsgrößen und kein direkter Zeitnachweis.

Die formatierten Tooltips beibehalten. In der Aktionsspalte rufen Symbol und Text von „Finding edit“ aktuell dieselbe Methode über zwei Buttons auf. Ein gemeinsamer Button könnte Markup und einen doppelten Tabstopp einsparen. Vor einer Umsetzung sind Darstellung und Tastaturbedienung abzustimmen.

- [x] P8as.60 · Nach Abstimmung einen gemeinsamen Bearbeiten-Button isoliert vergleichen. Geteilte Optik, Tooltip, Fokus, Öffnen und Schließen sowie Zeiten und Antwortgröße prüfen.

## P8as.60 · Gemeinsamer Bearbeiten-Button

Stand `9065f3b1`, isolierte Chromium-Umgebung aus P8as.57, 25 Findings, warmer Anwendungscache. A verwendet die bisherige Gruppe. Nur in der temporären Ansicht B enthielt ein einzelner Flux-Button das dekorative Symbol, eine Trennlinie in Rahmenfarbe und den Text. Der formatierte Tooltip und der Aufruf `open(id, true)` blieben erhalten. Zehn Paare in wechselnder Reihenfolge. Nach einem Prozessabbruch nach drei vollständigen Paaren wurden die sieben übrigen Paare mit der nächsten Reihenfolge fortgesetzt.

| Vorgang | Median A | Median B | B schneller | Antwort A → B in Bytes |
| --- | ---: | ---: | ---: | ---: |
| Seite 2 | 558,2 ms | 542,5 ms | 6/10 | 1.511.773 → 1.369.448 |
| Suche nach `Save` | 982,4 ms | 967,7 ms | 8/10 | 1.529.897 → 1.387.572 |
| Editor #46842 | 200,5 ms | 190,9 ms | 7/10 | 189.567 → 189.567 |

Die dekodierten Listenantworten schrumpften um je 142.325 Bytes. Der Tabellenkörper enthielt 125 Elemente weniger. Die Zeitbereiche überlappten bei allen Aktionen. Alle 20 Durchgänge ergaben identische Zeilen und 13 Zähler. Escape gab den Fokus an den Auslöser zurück.

Im separaten Bedienungstest für #46913 waren beide Varianten in Hell und Dunkel 206 × 32 CSS-Pixel groß. Die Ruheansichten unterschieden sich jeweils in 33 Pixeln am Trenner. Bei B reagiert die gesamte Fläche gemeinsam auf Hover. Symbol, Text, Enter und Leertaste öffneten das richtige Finding. Escape und X schlossen es wieder. Ein beschrifteter Button ersetzte die beiden Tabstopps. In beiden Varianten erschien der richtige Tooltip über beiden Teilflächen und verzögert bei Tastaturfokus. Nach 700 ms war er noch verborgen, nach 1,6 s sichtbar. Bei bereits sichtbarem Tooltip blieb der Fokus beim ersten weiteren Tab in beiden Varianten zunächst am Auslöser. Die bekannte ResizeObserver-Meldung trat bei beiden auf.

Empfehlung zur Abstimmung wegen des einzelnen beschrifteten Fokusziels und des kleineren HTML-Umfangs. Der Zeitgewinn allein ist gering. Die Produktansicht ist unverändert.

## P8as.61 · Sichtprüfung in der Findings-Tabelle

- [x] Nur in der Findings-Tabelle Symbol und Beschriftung zu einem Button zusammenfassen. Die bisherige Gruppe war für den Vergleich auskommentiert.
- [x] Die Livewire-Prüfung zählt genau eine Bearbeiten-Aktion für das Test-Finding. Im isolierten Chromium-Vergleich blieben beide Varianten in Hell und Dunkel 206 × 32 CSS-Pixel groß. In Ruhe änderten sich jeweils 33 Pixel am Trenner. Der formatierte Tooltip zeigte über beiden Flächen die richtige ID.
- [x] Gemeinsame Hover-Fläche abgenommen, Trenner auf `flux:separator` mit Textfarbe und 25 % Deckkraft umgestellt und Original entfernt.

## P8as.62 · Gemeinsamer Aktionsbutton

- [x] `ui.common.action-button` aus der abgenommenen Fassung extrahieren und in der Findings-Tabelle einsetzen. Der formatierte Tooltip bleibt beim Aufrufer.
- [x] Isolierter Playwright-Vergleich der gerenderten Blade-Ausgaben vor und nach der Extraktion mit dem App-Stylesheet. Alle vier Ausschnitte waren pixelgleich (Hell und Dunkel, jeweils in Ruhe und bei Hover).
- [x] „Open last scan“ und „Run new scan“ in Übersicht und Findings migriert und `action-button-group` entfernt. Für deaktivierte Aktionen übernimmt ein beschriftetes Element den Tastaturfokus und die Mausereignisse.
- [x] Isoliertes Chromium mit Flux und Livewire prüfte Tab und Hover über Icon und Text bei aktiven Aktionen, abgelaufenem Scan, laufendem Folgescan und Ablauf während der Sitzung. Escape nach 150 ms und Tab nach dem Schließen funktionierten.
- [ ] Den bereits in P8as.60 beobachteten Fokuswechsel separat untersuchen. Bei Escape unmittelbar nach Erscheinen des Tooltips und sofortigem Tab blieb der Fokus sporadisch am Auslöser. Mit stabil eingeblendetem Tooltip vergleichen.
- [x] Weitere Gruppen nach Aktion prüfen. Die [Bestandsaufnahme](workbench-action-buttons.md) erfasst 135 Gruppen in 63 Dateien, davon 114 Paare mit identischem Livewire-Aufruf.
- [x] Alle acht Aktionen der Klasse A ab Workbench 0.29.4 umgestellt. Die 14 gezielten Tests mit 215 Assertions bestanden. Im isolierten Browservergleich waren die acht HTML-Fragmente zusammen 46.659 Bytes kleiner. Der Vergleich umfasst jeweils ein Exemplar pro Aktion und keine vollständige Listenantwort.
- [x] B1 mit drei Aktionen in Published und Translations begonnen. Der [Vergleich der ersten Tabellen](workbench-action-buttons.md#erste-tabellen-aus-b1) dokumentiert die Änderungen bei Icon-Größe und Breite.
- [x] Drei weitere B1-Gruppen in der [Sammelvorschau](workbench-action-buttons.md#sammelvorschau-der-quellcode-ersetzung) umgestellt und die Ziele geprüft.
- [x] Drei [kompakte Buttons der Übersicht](workbench-action-buttons.md#kompakte-buttons-der-übersicht) mit unveränderten Außenmaßen umgestellt.
- [x] Drei weitere kompakte Aktionen für [Dateioperationen und Scanpositionen](workbench-action-buttons.md#dateioperationen-und-scanpositionen) umgestellt und geprüft.
- [x] Die fünf Aktionen der [Scan-Ergebnistabelle](workbench-action-buttons.md#scan-ergebnistabelle) umgestellt und die Ziele je Kategorie geprüft.
- [x] Drei Aktionen in den [Scan-Modals](workbench-action-buttons.md#scan-modals) umgestellt und geprüft.
- [x] Drei Aktionen in den [Veröffentlichungsmodals](workbench-action-buttons.md#veröffentlichungsmodals) umgestellt und geprüft.
- [x] Abbrechen und Zurück in [Short track](workbench-action-buttons.md#short-track) umgestellt und geprüft.
- [x] Drei Aktionen für [Quellcode-Ersetzungen](workbench-action-buttons.md#quellcode-ersetzungen) umgestellt und geprüft.
- [x] Die Buttons für [Archiv- und Paketdetails](workbench-action-buttons.md#archiv--und-paketdetails) umgestellt und geprüft.
- [x] Drei Aktionen in der [Sprachdateitabelle](workbench-action-buttons.md#sprachdateitabelle) umgestellt und geprüft.
- [x] Die Buttons für [Scan-Aufrufe und übernommene Findings](workbench-action-buttons.md#scan-aufrufe-und-übernommene-findings) umgestellt und geprüft.
- [x] Die Buttons für [belegte Positionen und vorbereitete Vorgänge](workbench-action-buttons.md#belegte-positionen-und-vorbereitete-vorgänge) umgestellt und geprüft.
- [x] Mit [Finding editor und Automatic workflow](workbench-action-buttons.md#finding-editor-und-automatic-workflow) alle 39 B1-Gruppen umgestellt.
- [x] B2 mit den drei Ansichten der [Archivdetails](workbench-action-buttons.md#archivdetails) begonnen.
- [x] [Aktive Findings in der Dateimigration](workbench-action-buttons.md#aktive-findings-in-der-dateimigration) umgestellt und geprüft.
- [x] [Vorschau im automatischen Workflow](workbench-action-buttons.md#vorschau-im-automatischen-workflow) umgestellt und geprüft.
- [x] [Nutzungsentscheidungen in der Scan-Übersicht](workbench-action-buttons.md#nutzungsentscheidungen-in-der-scan-übersicht) umgestellt und geprüft.
- [x] [Konkurrierende Findings](workbench-action-buttons.md#konkurrierende-findings) im Positionsvergleich umgestellt und geprüft.
- [x] [Zurück zur Scan-Vorschau](workbench-action-buttons.md#zurück-zur-scan-vorschau) auf einen Aktionsbutton umgestellt.
- [x] [Workflow status und Short track](workbench-action-buttons.md#workflow-status-und-short-track) im Finding-Editor umgestellt.
- [x] [View matching findings](workbench-action-buttons.md#view-matching-findings) im Finding-Editor umgestellt.
- [x] [Freigabe und Widerruf](workbench-action-buttons.md#freigabe-und-widerruf) im Finding-Editor umgestellt.
- [x] [Sprachauswahl zur Veröffentlichung](workbench-action-buttons.md#sprachauswahl-zur-veröffentlichung) im Finding-Editor umgestellt.
- [x] [Vorgänger und Nachfolger](workbench-action-buttons.md#vorgänger-und-nachfolger) in der Finding-Historie umgestellt.
- [x] B2 mit den [Auswahlaktionen in den Tabellenköpfen](workbench-action-buttons.md#auswahlaktionen-in-den-tabellenköpfen) abgeschlossen.
- [x] B3 mit [Confirm assignment](workbench-action-buttons.md#confirm-assignment) begonnen.
- [x] [Start automatic workflow](workbench-action-buttons.md#start-automatic-workflow) umgestellt.
- [x] [Bestätigung der ausgewählten Findings](workbench-action-buttons.md#bestätigung-der-ausgewählten-findings) umgestellt.
- [x] [Prepare publication preview](workbench-action-buttons.md#prepare-publication-preview) umgestellt.
- [x] [Rückgabe und Freigabe im Review batch](workbench-action-buttons.md#rückgabe-und-freigabe-im-review-batch) umgestellt.
- [x] [Confirm decision](workbench-action-buttons.md#confirm-decision) im Modal Revision review umgestellt.
- [x] [Refresh storage summary](workbench-action-buttons.md#refresh-storage-summary) im Modal Run scan umgestellt.
- [x] [Preview scan](workbench-action-buttons.md#preview-scan) im Modal Run scan umgestellt.
- [x] [Save scan results to database](workbench-action-buttons.md#save-scan-results-to-database) im Modal Run scan umgestellt.
- [x] [Workflow status in der Quellcodevorschau](workbench-action-buttons.md#workflow-status-in-der-quellcodevorschau) umgestellt.
- [x] [Workflow status im Quellcodevergleich](workbench-action-buttons.md#workflow-status-im-quellcodevergleich) umgestellt.
- [x] [Open scan position preview](workbench-action-buttons.md#open-scan-position-preview) im Quellcodevergleich umgestellt.
- [x] [Source replacement preview](workbench-action-buttons.md#source-replacement-preview) im Quellcodevergleich umgestellt.
- [x] [Apply decision](workbench-action-buttons.md#apply-decision) im Quellcodevergleich umgestellt.
- [x] [Archive selected findings](workbench-action-buttons.md#archive-selected-findings) umgestellt.
- [x] [Copy last segment](workbench-action-buttons.md#copy-last-segment) im Modal Translation key umgestellt.
- [x] [Refresh source check](workbench-action-buttons.md#refresh-source-check) in der Übersicht umgestellt.
- [x] [Refresh results](workbench-action-buttons.md#refresh-results) in beiden Ansichten der Scan-Ergebnisse umgestellt.
- [x] [Confirm closure](workbench-action-buttons.md#confirm-closure) für offene Dateivorgänge umgestellt.
- [x] [Confirm für abgeschlossene Vorgänge](workbench-action-buttons.md#confirm-für-abgeschlossene-vorgänge) umgestellt.
- [x] [Submit saved drafts for review](workbench-action-buttons.md#submit-saved-drafts-for-review) mit Prüfung der gespeicherten Entwürfe umgestellt.
- [x] [Continue working](workbench-action-buttons.md#continue-working) in der gemeinsamen Arbeitstabelle umgestellt.
- [x] [Run new scan im automatischen Workflow](workbench-action-buttons.md#run-new-scan-im-automatischen-workflow) umgestellt.
- [x] [Check selection](workbench-action-buttons.md#check-selection) mit Auswahlzähler und Sperre umgestellt.
- [x] [Prepare selected revisions](workbench-action-buttons.md#prepare-selected-revisions) mit Auswahlzähler und dynamischer Farbe umgestellt.
- [x] [Review und Publication](workbench-action-buttons.md#review-und-publication) mit den gemeinsamen Auswahlregeln geprüft und drei Aktionen umgestellt.
- [x] [Sieben Aktionen für Quellcode-Ersetzungen](workbench-action-buttons.md#sieben-aktionen-für-quellcode-ersetzungen) samt Scan-Sperre geprüft.
- [x] [Vier Aktionen für Übersetzungsdateien](workbench-action-buttons.md#vier-aktionen-für-übersetzungsdateien) gemeinsam umgestellt.
- [x] [Fünf Aktionen in den Finding-Modals](workbench-action-buttons.md#fünf-aktionen-in-den-finding-modals) gemeinsam umgestellt.
- [x] Die letzten vier Aktionen in Source issues, Source usage und der Workflow-Timeline umgestellt. Alle 49 B3-Gruppen sind abgeschlossen.
- [x] [Abschlussmessung](workbench-action-buttons.md#abschlussmessung) mit identischen Testdaten und zehn Messpaaren. Die HTML-Antworten für Seite 2 und Suche enthalten jeweils 144 Elemente weniger.
- [x] [Sondergruppen](workbench-action-buttons.md#sondergruppen) abgeschlossen. 18 weitere Aktionen zusammengeführt, drei eigenständige Gruppen beibehalten.

## P8as.63 · Erneute Performance-Bestandsaufnahme

- [x] Findings nach der Button-Umstellung im Arbeitsbaum auf Basis von `0510acc9` mit Workbench 0.29.68 messen.
- [x] Wiederholte Tooltip-Inhalte und Alpine-Definitionen getrennt bewerten.
- [ ] P8as.64 · Die Renderzeit der Tabellenzeilen nach Komponenten aufschlüsseln. Zunächst mit gleicher Datenmenge und aktivem PHP-OPcache gegenprüfen.

### Messaufbau

Die frühere PostgreSQL-Kopie aus P8as.59 stand nicht mehr zur Verfügung. Der isolierte PostgreSQL-18-Cluster enthielt 20.000 aktive, nicht zugewiesene Findings in einer Datei. Ungerade IDs enthielten „Save“, gerade „Example“, jeweils mit ihrer ID. Der Test verwendete den echten GenerationEditor, simulierte Berechtigungen und Sprachkonfiguration sowie 25 Einträge pro Seite. Nach einem Warmlauf folgten acht Durchgänge mit Seite 2, Suche nach „Save“ und Öffnen von #19999. Die Mediane gelten für diesen Testbestand. Für einen Zeitvergleich mit früheren Scans oder eine Abnahme der produktiven Antwortzeiten fehlen identische Bedingungen.

| Livewire-Aktion | Pest-Aufruf | Render-Hook | PDO execute | Aufrufe | HTML in Byte | Nachgebildetes Antwort-JSON in Byte |
| --- | ---: | ---: | ---: | ---: | ---: | ---: |
| Seite 2 | 402,1 ms | 296,6 ms | 19,2 ms | 9 | 1.256.729 | 1.312.000 |
| Suche | 405,7 ms | 302,6 ms | 21,1 ms | 9 | 1.257.207 | 1.312.543 |
| Finding edit | 45,4 ms | separat nicht erfasst | 5,6 ms | 8 | 122.332 | 136.600 |

Der Pest-Aufruf enthält Testaufwand. Die Zeiten überlappen sich. Der Render-Hook erfasst die vollständige Livewire-Ansicht einschließlich darin ausgelöster Abfragen. Das Editor-Fragment läuft außerhalb dieses Hooks. Das JSON enthält Snapshot und Effects ohne HTTP-Kompression.

### Tooltip-Anteil und Browser

Auf Seite 2 haben 110 Tooltips 84 unterschiedliche innere HTML-Inhalte. Selbst eine perfekte Wiederverwendung identischer Inhalte spart hier höchstens 9.383 Byte. Von 169 x-data-Attributen entfallen 110 auf zwei nahezu gleiche Tooltip-Definitionen mit 0 oder 1.000 ms Verzögerung.

Variante A verwendet das aufgezeichnete HTML. Variante B registriert die beiden Definitionen einmal über Alpine.data und verweist im HTML auf ihre Namen. Die Anzahl der Initialisierungen bleibt gleich. Seite 2 schrumpft um 179.514 Byte auf 1.077.215 Byte. Mit gzip Stufe 6 sinkt der HTML-Umfang von 56.613 auf 52.013 Byte. Der einmalige JavaScript-Code ist dabei ausgeklammert.

Chromium spielte die Antworten lokal in acht Messpaaren mit wechselnder Reihenfolge ab. Gemessen wurde ab Freigabe der Antwort bis zwei Animationsframes nach Erscheinen der erwarteten ersten Zeile oder des offenen Dialogs. Serverzeit, Suchverzögerung und das separate Nachladen der Tab-Zähler sind ausgeklammert.

| Aktion | A | B | Messpaare mit schnellerem B |
| --- | ---: | ---: | ---: |
| Seite 2 | 150,4 ms | 148,2 ms | 6 von 8 |
| Suche | 139,6 ms | 128,7 ms | 5 von 8 |
| Finding edit | 61,0 ms | 61,4 ms | 3 von 8 |

Alle 16 Durchgänge zeigten 25 Finding-Zeilen und öffneten den Editor zu #19999. Escape schloss ihn jeweils wieder. Es gab keine JavaScript- oder ResizeObserver-Fehlermeldungen. Der frühere sporadische Fehler bleibt offen, da hier pro Seite nur einmal geöffnet und geschlossen wurde. Für die Reproduktion mehrfach im selben Dokument per Enter öffnen und abwechselnd per X und Escape schließen.

Der kleinere HTML-Umfang ist nachweisbar. Der wechselhafte Zeitgewinn rechtfertigt derzeit keinen appweiten Umbau der Tooltips. Die nächste Messung sollte die rund 300 ms im Render-Hook der Liste erklären. Für eine Verlagerung weiterer Logik nach PostgreSQL liefert dieser Test keinen Anhaltspunkt.

## P8as.64 · Renderzeit der Findings-Tabelle

- [x] Die Messung aus P8as.63 mit ein- und ausgeschaltetem CLI-OPcache wiederholen.
- [x] Tabellenzeilen und ihre Komponenten mit aktivem OPcache getrennt messen.
- [ ] P8as.65 · Bei Seite 2 und Suche bestimmen, welche Bereiche außerhalb der Tabelle unverändert mitgeliefert werden. Vor einem Umbau prüfen, wie viel HTML und Browserzeit sich durch eine kleinere Livewire-Antwort einsparen ließen.

### Vergleich im Testprozess

Auf Basis von `da4fd5d9` liefen drei isolierte Pest-Messreihen mit jeweils eigenem PostgreSQL-18-Cluster und dem Aufbau aus P8as.63. Jede Reihe enthielt einen Warmlauf und zehn gewertete Durchgänge. Zwei Reihen verwendeten die unveränderte Ansicht. In der dritten erfasste eine temporäre Kopie der Tabellenansicht mit hrtime die Dauer einzelner Abschnitte. Der Test prüfte den OPcache-Status im jeweiligen PHP-Prozess. Die lokale PHP-FPM-Konfiguration meldet aktivierten OPcache. Die Messwerte stammen aus der CLI und enthalten keine Browserzeit.

| Median im Livewire-Render-Hook | Seite 2 | Suche |
| --- | ---: | ---: |
| CLI ohne OPcache | 297,5 ms | 301,5 ms |
| CLI mit OPcache | 81,8 ms | 83,6 ms |
| Mit OPcache und Zeitmessung in der Tabelle | 84,1 ms | 84,1 ms |

Alle drei Varianten lieferten bei der abschließenden Kontrolle dieselben 25 IDs in derselben Reihenfolge und gleich große HTML-Fragmente mit 1.256.729 bzw. 1.257.207 Byte. Die rund 300 ms aus P8as.63 hängen wesentlich von der CLI-Konfiguration ab. Für künftige Vergleiche mit dem Webbetrieb den OPcache im Messprozess ausdrücklich aktivieren.

### Aufteilung mit OPcache

| Abschnitt für 25 Findings | Seite 2 | Suche |
| --- | ---: | ---: |
| Gesamte Tabellenansicht einschließlich Pagination | 52,1 ms | 50,7 ms |
| Davon alle Datenzeilen | 49,7 ms | 48,6 ms |
| Aktionsspalte | 18,3 ms | 17,9 ms |
| VS-Code-Link samt Zelle | 8,3 ms | 8,0 ms |
| Übersetzungsschlüssel | 6,0 ms | 5,9 ms |
| Status | 4,9 ms | 4,9 ms |
| Erfasster Ausdruck | 3,1 ms | 3,2 ms |
| Quellpfad | 3,0 ms | 3,1 ms |
| Vorgeschlagener Schlüssel | 2,5 ms | 2,4 ms |
| Finding-ID | 2,2 ms | 2,2 ms |

Die Aktionsspalte beansprucht rund 37 % der Zeilenzeit. Auf Seite 2 entfallen 8,0 ms auf Workflow status und 9,7 ms auf Edit finding einschließlich Tooltip. Darin stecken 6,8 ms für den Button und 2,2 ms für den Tooltip-Inhalt. Die Zeiten sind inklusive der jeweiligen Unterkomponenten gemessen. Die Testdaten enthalten ausschließlich unzugewiesene Findings. Der zusätzliche Verlauf bei zugewiesenen Schlüsseln ist daher nicht erfasst.

Ein Umbau der beiden Buttons hätte selbst bei vollständigem Wegfall ihrer Renderkosten nur begrenzten Einfluss. Der Browser benötigte in P8as.63 für die vollständige Antwort rund 140 bis 150 ms. Deshalb prüfen wir als Nächstes den Umfang der aktualisierten Ansicht.

## P8as.65 · Unveränderte Bereiche der Findings-Antwort

- [x] HTML der Livewire-Antworten aus P8as.64 nach Bereichen vergleichen und die Browserzeit für ein kleineres Fragment messen.
- [ ] P8as.66 · In einer isolierten Serverprobe prüfen, ob sich die Dialoge wie in P8as.58 bei einzelnen Listenaktionen auslassen lassen. Editor, Workflow status, offene Dialoge, kombinierte Updates und Tabwechsel mit vollständigem Renderweg vergleichen.

### Übertragene Bereiche

Die unveränderte Variante aus P8as.64 liefert beim Blättern und bei der Suche folgende HTML-Größen in Byte. Die Grenzen des Testfragments liegen innerhalb des Findings-Tab-Panels. Es umfasst Überschrift, Trefferzahl, Filter, Aktionen, Tabelle und Pagination.

| Bereich | Seite 2 | Suche nach Save |
| --- | ---: | ---: |
| Bis zum Inhalt des Findings-Panels | 106.801 | 106.801 |
| Panel vor dem table-Element | 120.710 | 120.710 |
| Tabellenanfang einschließlich Kopf | 28.124 | 28.124 |
| Tabellenkörper | 624.630 | 625.369 |
| Rest des Panels einschließlich Pagination | 14.924 | 14.663 |
| Bis zum ersten Dialog | 3.194 | 3.194 |
| Ab dem ersten der 23 Dialoge bis zum Ende | 358.346 | 358.346 |
| Gesamtes HTML | 1.256.729 | 1.257.207 |

Alle 468.341 Byte außerhalb des Panelinhalts sind zwischen beiden Folgeantworten bytegleich. Gegenüber dem Erstaufruf weicht der Anfang unter anderem durch den Livewire-Snapshot und eingebettete Kindkomponenten ab. Die Dialogausgabe stimmt in allen drei Ansichten überein. Im Panel ändert sich trotz gleicher Länge des ersten Abschnitts die Trefferzahl von 20.000 auf 10.000. Ein Austausch allein der Tabellenzeilen würde diese Änderung verlieren.

### Isolierter Browservergleich

Chromium spielte lokal die gespeicherten Livewire-Antworten ab. Variante A erhielt das vollständige HTML, B den Panelinhalt als Livewire-Island mit zusätzlichen 181 Byte Markierungen. Das spart netto 468.160 Byte je Aktualisierung, rund 37 %. Bei gzip Stufe 6 schrumpft das HTML von Seite 2 von 56.365 auf 24.342 Byte, bei der Suche von 56.265 auf 24.251 Byte. Dies sind Modellwerte ohne Snapshot und HTTP-Header.

Nach einem Warmpaar folgten zehn Messpaare mit wechselnder Reihenfolge. Gemessen wurde ab Freigabe der lokalen Antwort bis zwei Animationsframes nach Erscheinen der erwarteten ersten Zeile. Server, Netz, Suchverzögerung und das separate Nachladen der Tab-Zähler sind ausgeklammert.

| Aktion | Median A | Median B | Median der paarweisen Ersparnis | B schneller |
| --- | ---: | ---: | ---: | ---: |
| Seite 2 | 165,3 ms | 143,4 ms | 36,6 ms | 9/10 |
| Suche | 153,1 ms | 124,8 ms | 32,6 ms | 10/10 |

Alle 20 gewerteten Durchgänge bestätigten beide Trefferzahlen, die 25 erwarteten Suchergebnisse in Reihenfolge und das Öffnen und Schließen des Editors per Escape. Es gab keine JavaScript- oder ResizeObserver-Fehlermeldungen.

### Grenze des Versuchs

Ein zusätzliches Messpaar prüfte die Anfragen. In B erhielten auch Aufrufe von `open` automatisch das Island-Ziel der Liste. Die Simulation lieferte dafür in beiden Varianten ausdrücklich die aufgezeichnete Editor-Antwort. Beide zeigten #19999, behielten 23 Dialoge und gaben den Fokus an den Bearbeiten-Button zurück. Wie der Server die geänderten Metadaten behandelt, bleibt offen.

Die Dialoge machen rund 77 % des unveränderten Bereichs aus. Deshalb zuerst das gezielte Auslassen der Dialogausgabe bei einzelnen Listenaktionen aus P8as.58 prüfen. So bleiben die Auslöser der Modals außerhalb einer neuen Listen-Island. Der Browsergewinn dieser engeren Variante muss separat gemessen werden.

## P8as.66 · Dialogausgabe bei einzelnen Listenaktionen

- [x] Dialoge in einer temporären Ansicht bei einzelnen Seitenwechseln und der Suche auslassen.
- [x] Antworten für Editor, Workflow status, offene Dialoge, kombinierte Änderungen und Tabwechsel mit der regulären Ansicht vergleichen.

### Serverprobe

Grundlage war der Arbeitsbaum zu `3660c564` mit dem isolierten Testbestand aus P8as.64. A verwendete die bestehende Ansicht. B umschloss nur das Include `modals.index` mit einer zusätzlichen Livewire-Island. Das innere Fragment `findingEditor` blieb bestehen. Die Auslöser in der Tabelle lagen außerhalb der neuen Island.

B übersprang die Dialogausgabe im Tab Findings nur bei einer Komponente, einem einzelnen Aufruf und geschlossenen Dialogen. Geprüft wurden `gotoPage` für `findingsPage` ohne weitere Änderungen sowie `$commit` ausschließlich mit `search`. In beiden Fällen blieben die vorhandenen Dialoge im Browser erhalten.

Je Variante ein Warmlauf und zehn gewertete Durchgänge mit CLI-OPcache und eigenem PostgreSQL-18-Cluster. Die Serverreihen liefen nacheinander. Zeiten sind Mediane des Livewire-Render-Hooks.

| Aktion | A | B | HTML A in Byte | HTML B in Byte |
| --- | ---: | ---: | ---: | ---: |
| Seite 2 | 89,6 ms | 68,5 ms | 1.256.729 | 898.567 |
| Suche nach Save | 91,6 ms | 71,7 ms | 1.257.207 | 899.045 |

Pro Folgeantwort entfallen 358.162 Byte HTML. Die neun gemessenen SQL-Aufrufe bleiben gleich. Beim ersten Laden kostet die zusätzliche Island 268 Byte HTML. Das separat gelieferte Editor-Fragment hat in beiden Varianten 122.332 Byte.

Bei offenem Editor und Seitenwechsel, offenem Workflow status und Suche, gleichzeitigem Schließen und Suchen, zwei gebündelten Seitenwechseln sowie dem Wechsel zu Translations und zurück enthielten beide Antworten alle 23 Dialoge. Tab, Suche, Pagination, Öffnungszustände von Editor und Workflow status sowie die Reihenfolge der Finding-IDs stimmten im Vergleich der aufgezeichneten Antworten überein.

### Browserprobe

Chromium spielte die jeweiligen Serverantworten in wechselnder Reihenfolge lokal ab. Auf ein Warmpaar folgten zehn Messpaare. Wie in P8as.65 beginnt die Messung mit der Freigabe der Antwort und endet zwei Animationsframes nach dem erwarteten DOM-Wechsel. Die Browserwerte enthalten weder Server- noch Netzzeit. Das Nachladen der separaten Tab-Zähler war deaktiviert.

| Aktion | Median A | Median B | Median der paarweisen Ersparnis | B schneller |
| --- | ---: | ---: | ---: | ---: |
| Seite 2 | 156,1 ms | 149,8 ms | 11,9 ms | 8/10 |
| Suche nach Save | 149,2 ms | 139,8 ms | 16,7 ms | 8/10 |
| Editor | 71,3 ms | 68,7 ms | 0,3 ms | 5/10 |

In allen 20 gewerteten Durchgängen stimmten die Trefferzahlen und die 25 Suchergebnisse. Nach dem Öffnen und Schließen von #19999 per Escape waren alle 23 ursprünglichen Dialogelemente verbunden. Der Fokus lag wieder auf dem Bearbeiten-Button. Workflow status ließ sich danach für dasselbe Finding öffnen und schließen. Es gab keine JavaScript- oder ResizeObserver-Fehlermeldungen.

### Auswirkung auf Dialogaktionen

Ein zusätzliches Server- und Browserpaar prüfte den Weg vom Editor über Workflow status und Continue zurück zum Editor. Die Browseranfragen bestätigten die im Servertest verwendeten Island-Ziele. In beiden Varianten ging die erste Aktion an `findingEditor`. Für `continueWorkflow` setzte Livewire nur in B die zusätzliche Dialog-Island als Ziel. Beide Varianten zeigten danach wieder den Editor für #19999.

Das Ergebnis gilt für den unzugewiesenen Testfall. Bei Aktionen, die auch den Tab, die Tabelle oder Zähler ändern, könnte eine implizite Aktualisierung nur der Dialoge die übrige Ansicht veralten lassen. Die Probe belegt weder die Aktualisierung dieser Bereiche nach Schreibvorgängen noch einen durchgängigen Zeitgewinn im Livebetrieb.

- [ ] P8as.67 · Vor einer Übernahme in die Workbench die impliziten Island-Ziele prüfen. In der isolierten Testumgebung mindestens einen Continue-Schritt mit Tabwechsel und eine Änderung mit sichtbarer Tabellenaktualisierung gegen die vollständige Ansicht testen. Bei abweichendem Verhalten die Optimierung auf einen Weg ohne geänderte Dialogziele begrenzen.

## P8as.67 · Dialogaktionen mit Tabwechsel und Schlüsselzuweisung

- [x] Continue mit Wechsel zu Publication prüfen.
- [x] Eine neue Zuordnung speichern und Datenbank, Tabellenzeile sowie Zählerantwort vergleichen.
- [x] Die zusätzliche Dialog-Island aus P8as.66 verwerfen und eine Alternative ohne geänderte Aktionsziele isoliert prüfen.

### Befund

Die zusätzliche Island um alle Dialoge ist für die Übernahme ungeeignet. Bei der Bestätigung der Schlüsselzuweisung von #19999 war der neue Schlüssel im temporären PostgreSQL-Cluster bereits gespeichert. Danach scheiterte die Livewire-Antwort beim Rendern von `assignment-reason` mit `Undefined variable $translationFlagCountries`. Die Probe fing die Ausnahme zur anschließenden Datenbankprüfung ab. Der erfolgreiche Datenbanknachweis allein wäre hier irreführend.

Chromium bestätigte, dass `assign` in dieser Variante automatisch das Ziel `probeDialogs` erhält. Beim separaten Rendern fehlten Daten der übergeordneten Ansicht. Auch `continueWorkflow` erhielt das zusätzliche Ziel. Der Wechsel zu Publication gelang, die Antwort enthielt aber neben der vollständigen Ansicht ein weiteres Dialogfragment. Beide Befunde betreffen ausschließlich die temporäre Variante.

### Vergleich ohne zusätzliche Island

Grundlage war der Arbeitsbaum zu `93d13d37` mit 20.000 synthetischen Findings in isolierten PostgreSQL-18-Clustern. Die Alternative behielt die Bedingungen aus P8as.66 bei. Bei einzelnen Listenaktionen lieferte der Server einen markierten, leeren Container mit stabilem Schlüssel. Ein auf diesen Container begrenzter Livewire-Hook für `morph.updating` übersprang den Austausch mit `skip()`. Bei anderen Aktionen lieferte der Server die Dialoge regulär. Die bestehende Island `findingEditor` blieb erhalten.

| HTML in Byte | Referenz | Alternative |
| --- | ---: | ---: |
| Seite 2 | 1.256.655 | 898.534 |
| Suche nach Save | 1.257.133 | 899.012 |
| Continue zu Publication | 678.940 | 679.094 |
| Zuordnung speichern | 1.509.360 | 1.509.514 |

Die beiden Listenaktionen sparen jeweils 358.121 Byte HTML. Bei vollständigen Antworten kostet der Container 154 Byte. Die Zeitwerte der verworfenen Island aus P8as.66 lassen sich auf diese Variante nicht übertragen.

### Funktionsprüfung

Pest prüfte beide Varianten mit je zwölf Assertions. Chromium spielte die aufgezeichneten Serverantworten lokal ab. Die Prüfung deckte zwei konkrete Abläufe ab.

- Für #19998 lagen freigegebene Revisionen in Englisch und Deutsch vor. Workflow status und Continue wechselten zu Publication. Dort war `ui.test.ready` sichtbar.
- Nach Seite 2 und Suche nach Save wurde #19999 über den Editor mit `ui.test.unique_probe` verknüpft. Die Testumgebung setzte Schlüssel und Grund über Livewire. Nach Bestätigung und Escape war der Schlüssel in der Tabelle sichtbar. Die Datenbank bestätigte die Zuordnung. Beide Varianten lösten die Zähleraktualisierung aus und lieferten identische Werte für alle 13 Zählerfelder.

In beiden Abläufen entsprachen die Livewire-Ziele der Referenz. Alle 23 ursprünglichen Dialogelemente blieben verbunden. Die abschließenden Browserprüfungen meldeten keine JavaScript-Fehler.

- [ ] P8as.68 · Vor einer Übernahme den Ausfall des Hooks absichern. Nur bei bestätigter Unterstützung im Browser darf die Antwort Dialoge auslassen. Ohne Bestätigung muss die vollständige Ausgabe erhalten bleiben. Die Alternative mit und ohne Hook sowie nach Navigation und bei kombinierten Updates prüfen und ihre Render- und Browserzeiten separat messen.

## P8as.68 · Dialoge nur bei bestätigter Browserunterstützung auslassen

- [x] Fehlende, veraltete und ungültige Bestätigungen sowie kombinierte Änderungen prüfen.
- [x] Livewire-Navigation mit und ohne Hook im isolierten Browser prüfen.
- [x] Renderzeit und Browserzeit der Alternative aus P8as.67 getrennt messen.

### Rückfall auf die vollständige Ausgabe

Die Testvariante registriert zuerst den Hook für `morph.updating`. Erst danach ergänzt sie über `Livewire.interceptAction` die Metadaten von `gotoPage` und `$commit` um `preserveWorkbenchDialogs: v1`. Sie prüft dabei, ob die Komponente mit dem Dokument verbunden ist, der markierte Bereich Dialoge enthält und darin kein Dialog geöffnet ist. Die Bestätigung gilt für den einzelnen Aufruf und wird weder in der Sitzung noch im Komponentenstatus gespeichert.

Der Server prüft zusätzlich die Bedingungen aus P8as.66. Nur ein einzelner Seitenwechsel über `gotoPage` für `findingsPage` ohne andere Änderungen oder ein einzelner Suchauftrag ausschließlich mit `search` im Tab Findings darf bei geschlossenen Dialogen die Ausgabe auslassen. Der Browser behält dann den bestehenden Bereich per `skip()`. Die Bestätigung dient ausschließlich der Darstellung.

Ohne Bestätigung, mit `v0` oder einem booleschen Wert lieferte der Server alle 23 Dialoge. Dasselbe galt bei zwei Seitenwechseln in einer Anfrage, gleichzeitigem Seitenwechsel und Suchen, offenem Editor, offenem Workflow status sowie beim Tabwechsel und der Rückkehr. Der nächste erlaubte Einzelaufruf mit `v1` konnte den Bereich wieder auslassen.

### Servermessung

Arbeitsbaum zu `11c16057`, gleicher synthetischer Bestand wie in P8as.64, eigener PostgreSQL-18-Cluster je Variante und aktiver CLI-OPcache. Referenz und bestätigte Variante liefen nacheinander mit je einem Warmlauf und zehn gewerteten Durchgängen. Die Variante ohne Hook diente der Funktionsprüfung. Die drei Pest-Läufe bestanden mit insgesamt 173 Assertions.

| Aktion | Render-Hook der Referenz | Mit Bestätigung | HTML der Referenz | Mit Bestätigung | Ohne Bestätigung |
| --- | ---: | ---: | ---: | ---: | ---: |
| Seite 2 | 90,2 ms | 69,1 ms | 1.256.733 Byte | 898.538 Byte | 1.256.887 Byte |
| Suche nach Save | 92,6 ms | 71,4 ms | 1.257.211 Byte | 899.016 Byte | 1.257.365 Byte |

Die bestätigte Variante sparte in beiden Fällen 358.195 Byte HTML. Die vollständige Ausgabe mit Container kostete 154 Byte zusätzlich. Alle Varianten benötigten für jede der beiden Listenaktionen neun SQL-Aufrufe. Im Vergleich von zwölf aufgezeichneten Antworten stimmten die Reihenfolge der Finding-IDs sowie Tab, Suche, Pagination, ausgewähltes Finding und Öffnungszustände von Editor und Workflow status überein.

### Browsermessung

Chromium spielte lokal die passenden Serverantworten ab. Die Probe kontrollierte die Bestätigung in den ausgehenden Listenaufrufen. Nach einem Wechsel per Livewire-Navigation auf eine andere Seite und zurück funktionierten beide Fälle. Mit Hook blieb der Dialogbereich beim Blättern und Suchen zweimal erhalten, ohne Hook wurde er zweimal vollständig aktualisiert. Alle 23 ursprünglichen Dialogelemente blieben verbunden.

Die separate Zeitmessung umfasste ein Warmpaar und zehn Messpaare mit wechselnder Reihenfolge. Gemessen wurde ab lokaler Antwortfreigabe bis zwei Animationsframes nach dem erwarteten DOM-Wechsel. Netz, Server, Suchverzögerung und das separate Nachladen der Tab-Zähler sind ausgeklammert.

| Aktion | Median Referenz | Median mit Hook | Median der paarweisen Ersparnis | Mit Hook schneller |
| --- | ---: | ---: | ---: | ---: |
| Seite 2 | 159,9 ms | 148,3 ms | 6,6 ms | 7/10 |
| Suche nach Save | 146,4 ms | 143,2 ms | 3,8 ms | 8/10 |
| Editor | 64,7 ms | 65,5 ms | −0,5 ms | 2/10 |

Alle 20 gewerteten Durchgänge bestätigten 25 Suchergebnisse, Editor und Workflow status für #19999, die Fokusrückgabe nach Escape und 23 verbundene Dialogelemente. Die abschließenden Läufe meldeten keine JavaScript- oder ResizeObserver-Fehler.

Die zuverlässigsten Vorteile der Probe liegen im HTML-Umfang und in der serverseitigen Renderzeit. Der Browsergewinn fällt kleiner aus und schwankt. Die Probe prüft einen fehlenden Hook beim Start. Sie simuliert keinen Ausfall zwischen Anforderung und Verarbeitung derselben Antwort.

- [x] P8as.69 · Nach Abstimmung die Optimierung auf die beiden geprüften Einzelaktionen der Workbench begrenzen. Die Registrierung und deren Lebensdauer zusammenhalten, bei fehlender Unterstützung vollständig rendern und die Rückfallfälle mit dauerhaften Tests absichern.

## P8as.69 · Dialoge bei Findings-Listenaktionen erhalten

Workbench 0.29.69 übernimmt die in P8as.68 geprüfte Variante. Der Workbench-eigene Alpine-Controller registriert den Livewire-Hook und entfernt ihn beim Abbau der Ansicht zusammen mit der Aktionsüberwachung. Die Bestätigung gilt nur für die aktuelle Komponente und den einzelnen Aufruf. Der Hook überspringt ausschließlich den markierten Dialogbereich dieser Workbench. Die Ziele der Dialogaktionen und die bestehende Editor-Island bleiben unverändert.

- [x] Nur bei einzelnem `gotoPage` für `findingsPage` oder einem einzelnen Such-Commit mit `search` die vorhandenen Dialoge behalten. Ohne aktuelle Bestätigung, bei geöffneten Dialogen und kombinierten Änderungen vollständig rendern.
- [x] Zwei dauerhafte Pest-Tests für die erlaubten Listenaktionen, eine fremde Pagination, fehlende und veraltete Bestätigungen, gebündelte Änderungen und den offenen Editor ergänzen.
- [x] Die integrierte Ansicht mit isoliertem PostgreSQL-Testbestand und lokaler Wiedergabe der Livewire-Antworten in Chromium prüfen. Nach Navigation blieben mit und ohne verfügbaren Hook alle 23 Dialogelemente verbunden. Editor und Workflow status zeigten #19999 und Escape gab den Fokus zurück.
- [x] Im Testbestand führte Continue für #19998 zum richtigen Eintrag in Publication. Die neue Schlüsselzuweisung für #19999 erschien nach dem Schließen des Editors in der Tabelle. Die separate Zählerantwort enthielt alle 13 Felder.

Die beiden bestätigten Listenantworten enthielten 899.397 und 899.875 Byte HTML. Die Zeitwerte aus P8as.68 gelten für die isolierte Probe. Die Übernahme ändert weder SQL-Abfragen noch die Suchverzögerung.


## P8as.70 · Gesamtmessung nach der Dialogoptimierung

- [x] Alle elf Tabs, den Einstieg mit Zählern, den Seitenwechsel, die Suche und den Editor im Browser messen.

### Messbedingungen

Workbench 0.29.69 auf Basis von `31f20cfa` mit den lokalen Ansichtsänderungen im Arbeitsbaum. Die Messung verwendete eine isolierte PostgreSQL-18-Kopie der Generation aus Scan `e9c965e5-d584-4579-b86a-9c268787f63c` und einen synthetischen Super-Admin. Das übrige App-Schema wurde ohne Nutzdaten übernommen. Der erste Diagnoselauf ohne die lokale Snapshot-Datei für Source usage ist ausgeschlossen. In der gewerteten Serie waren alle 13 Zählerfelder belegt.

Chromium mit 1.440 × 1.000 Pixeln, Deutsch, dunkles Design, Inspector aus, 25 Findings pro Seite, lokaler PHP-Testserver mit OPcache. Je Serie ein Warmlauf und fünf gewertete Durchgänge. Die Werte sind Mediane der jeweiligen Spalten. Gemessen wurde bis zwei Animationsframes nach dem DOM-Wechsel. Die PDO-Zeit umfasst die erfassten execute-Aufrufe auf der Workbench-Verbindung und ist in der PHP-Zeit enthalten. Antwortgrößen sind dekodierte HTTP-Nutzdaten. Der Test erlaubt keinen direkten Vorher-nachher-Vergleich mit dem synthetischen Bestand aus P8as.69.

### Wechsel zwischen den Tabs

Klicks in Menüfolge, beginnend im Tab Findings. Der letzte Wert zeigt die Rückkehr aus Translation files. Die Dauer umfasst den Klick bis zur Darstellung des neuen Panels.

| Tab | Gesamt (ms) | PHP (ms) | PDO (ms) | PDO-Aufrufe | Antwort (kB) | Ab Antwortende (ms) |
| --- | ---: | ---: | ---: | ---: | ---: | ---: |
| In progress | 692 | 598 | 520 | 11 | 619 | 77 |
| Translations | 1388 | 1282 | 1165 | 12 | 1032 | 89 |
| Review | 192 | 122 | 44 | 11 | 608 | 55 |
| Publication | 302 | 227 | 151 | 11 | 600 | 57 |
| Published | 607 | 478 | 344 | 12 | 1342 | 119 |
| Source code replacement | 1345 | 1151 | 938 | 28 | 1656 | 169 |
| Source issues | 956 | 815 | 529 | 19 | 1141 | 116 |
| Completed | 1214 | 1076 | 912 | 23 | 1339 | 116 |
| Source usage | 246 | 140 | 38 | 10 | 862 | 73 |
| Translation files | 596 | 433 | 157 | 12 | 1302 | 132 |
| Findings | 660 | 499 | 298 | 26 | 1469 | 132 |

### Findings und Einstieg

| Vorgang | Gesamt (ms) | PHP (ms) | PDO (ms) | PDO-Aufrufe | Antwort (kB) | Ab Antwortende (ms) |
| --- | ---: | ---: | ---: | ---: | ---: | ---: |
| Einstieg bis Livewire-Initialisierung | 757 | 465 | 247 | 26 | 2443 | 273 |
| Tab-Zähler ab eigenem Request | 136 | 102 | 8 | 7 | 1 | 28 |
| Seite 2 | 572 | 428 | 274 | 26 | 1070 | 134 |
| Suche nach Save einschließlich 500 ms Verzögerung | 935 | 298 | 152 | 21 | 1072 | 115 |
| Editor #48902 | 219 | 91 | 44 | 15 | 165 | 105 |

Vom Navigationsbeginn bis zu den vollständigen Zählern vergingen im Median 890 ms. In allen fünf Durchgängen stimmten die Zähler und die Reihenfolge der Finding-IDs pro Ansicht überein. Alle 23 Dialogelemente blieben beim Blättern und Suchen verbunden. Der Editor zeigte #48902 und ließ sich per Escape schließen.

### Engpässe und nächste Messung

1. **Translations** benötigte bei 618 Aufgaben 1.388 ms. Ein separater PostgreSQL-Plan der ersten Seite mit 25 Ergebnissen, ohne Filter und nach Schlüssel-ID absteigend, benötigte 1.035 ms. Davon entfielen rund 1.010 ms auf die Ermittlung der fortgeschrittenen Revisionen in `progressed`. Darin lief die rekursive Nachfolgerprüfung `usage_walk` 1.069-mal und beanspruchte laut Plan insgesamt rund 805 ms. Die Zeiten sind ineinander enthalten. Der Plan wurde getrennt von den Browserläufen erhoben.
2. **Source code replacement und Completed** benötigen beide mehr als eine Sekunde. Eine separate Aufzeichnung der Aufrufe über 25 ms zeigt gemeinsame Kosten in `sourceCompletion`, `confirmedIdsInScans`, `readWorkflowStates` und `sourceReplacementPage`. Beide Tabs gemeinsam untersuchen.
3. **Source issues** zeigte bei 24 Einträgen zwei deutlich langsamere Wechsel. Drei Aufrufe dauerten 924 bis 956 ms bei je 19 PDO-Aufrufen. Zwei dauerten 1.867 und 1.882 ms bei je 254 PDO-Aufrufen. Das Muster passt zur 30-Sekunden-Laufzeit des Workflow-Caches. Den Zusammenhang mit einem Neuaufbau noch gezielt nachweisen.
4. **In progress** benötigte trotz leerer Liste 692 ms. In der separaten Diagnose fiel vor allem die Abfrage in `WorkInProgress::lists` auf.

- [x] P8as.71 · In einer isolierten Kopie die bestehende Abfrage in `GenerationEditor::translationTasks` mit der bereits bei den Workflow-Zählern genutzten indexgestützten Nachfolgerprüfung vergleichen. Vor einer Übernahme alle Schlüssel, Finding-Anzahlen, repräsentativen IDs, Reihenfolge, Filter und Seitengrenzen abgleichen. Auch den Rückfall bei fehlendem Index prüfen.

## P8as.71 · Nachfolgerprüfung für Translations

Auf einer isolierten PostgreSQL-18-Kopie des Scans `e9c965e5-d584-4579-b86a-9c268787f63c` (Schema 12, Ticket 66) führte ein temporärer PDO-Adapter dieselbe Methode `GenerationEditor::translationTasks` mit zwei SQL-Varianten aus. Die Vergleichsvariante prüfte bei jedem Aufruf `WorkingGenerationSchema::hasScanMovements` und ersetzte bei vorhandener Verschiebungstabelle ausschließlich `ReviewWorklist::PROGRESSED` durch `INDEXED_PENDING UNION INDEXED_APPROVED`. Damit bleibt die bisherige Prüfung veröffentlichter Revisionen erhalten. Die Variante `INDEXED_APPROVED_FOR_WORKFLOW` der Zähler setzt einen anderen Abfragekontext voraus.

Die erste Seite mit 25 Aufgaben ohne Filter und absteigender Schlüssel-ID benötigte nach einem Warmlauf bei fünf Messpaaren mit wechselnder Reihenfolge im Median **1.025 ms bisher und 278 ms mit Index**. Das entspricht rund 73 % weniger Zeit. Gemessen wurde die gesamte PHP-Methode einschließlich Sprachrevisionen und Paginator. Der vollständige Tab-Wechsel steht noch aus.

Die Zwischenmenge `progressed` enthielt jeweils 1.029 Revisionen. Der beidseitige Abgleich mit `EXCEPT ALL` ergab keine Differenz.

Alle 618 Schlüssel über 25 Seiten stimmten einschließlich Reihenfolge, Finding-Anzahl, repräsentativer Finding-ID, Sprachrevisionen und Paginierung überein. Weitere Vergleichspaare deckten alle drei Sortierungen in beiden Richtungen auf Seite 2, Seitengrößen von 10 bis 100, Seiten außerhalb des gültigen Bereichs, Textsuche, Großschreibung, ganze Wörter, Schlüssel-ID und kombinierte Filter ab. Bei vorübergehend umbenannter Verschiebungstabelle verwendete der Adapter erfolgreich die bisherige Abfrage. Die Änderung in der Kopie wurde zurückgerollt.

- [x] P8as.72 · Nach Freigabe die indexgestützte Variante mit Rückfall in `translationTasks` übernehmen, die Gleichheit im PostgreSQL-Integrationstest absichern und den Wechsel zu Translations unter den Bedingungen von P8as.70 nachmessen.

## P8as.72 · Translations mit Verschiebungsindex

Workbench 0.29.70 verwendet für die Aufgabenliste und den Translations-Zähler in `workflowQueueCounts` dieselbe Auswahl zwischen `INDEXED_PROGRESSED` und `PROGRESSED`. Fehlt die Verschiebungstabelle, greift die bisherige Abfrage. Fehlt nur ein Paar, prüft die indexgestützte Abfrage weiterhin den Scanbeleg. Der PostgreSQL-Test `work-in-progress.php` vergleicht die Zeilen und Zähler in allen drei Fällen für verschobene Findings in Review und Publication.

### Browsermessung

Für den direkten Vergleich liefen beide Fassungen von `GenerationEditor` auf derselben isolierten Kopie von Ticket 66 mit den lokalen Ansichtsänderungen. Gegenüber P8as.70 hatten sich einzelne Zähler verändert, darunter Findings von 20.266 auf 20.268. Deshalb wurde auch der bisherige Editor aus `0d762692` erneut gemessen. Je ein Warmlauf und fünf gewertete Chromium-Durchgänge unter den Bedingungen von P8as.70 mit dem Weg Findings → In progress → Translations.

| Median beim Wechsel zu Translations | Bisher | Mit Index |
| --- | ---: | ---: |
| Klick bis Darstellung | 1.431 ms | 611 ms |
| PHP insgesamt | 1.322 ms | 485 ms |
| Darin gemessene PDO-Zeit | 1.215 ms | 378 ms |
| Ab Antwortende | 86 ms | 96 ms |

Der Tab-Wechsel dauerte rund 57 % weniger lang. Die 13 Zähler stimmten in beiden Serien überein. Translations zeigte jeweils 25 Zeilen bei 618 Aufgaben. Die Antwort umfasste jeweils 1.031.780 Bytes. Es traten keine Browser- oder HTTP-Fehler auf.

- [x] P8as.73 · Die gemeinsamen Abfragen von Source code replacement und Completed auf einer isolierten Kopie einzeln messen. Für den teuersten gemeinsamen Aufruf den PostgreSQL-Plan und die erforderliche Ergebnismenge prüfen.

## P8as.73 · Gemeinsame Abfragen für Source code replacement und Completed

Workbench 0.29.70 auf Basis von `b30f96b2` mit lokalen Änderungen im Arbeitsbaum. Die Messung verwendete eine isolierte PostgreSQL-18-Kopie, Schema 12, Scan `e9c965e5-d584-4579-b86a-9c268787f63c`. Beide Aufrufe von `GenerationEditor::sourceReplacementPage` liefen in einer gemeinsamen schreibgeschützten Transaktion mit Repeatable Read. Erste Seite, 25 Zeilen, Finding-ID aufsteigend, Ziel de, keine Filter. Nach einem Warmlauf je Tab folgten fünf Messpaare mit wechselnder Reihenfolge. Die erste Seite blieb je Tab vollständig identisch. Die Gesamtzahlen betrugen 29 und 2.871.

### Mediane in Millisekunden

| Messung | Source code replacement | Completed |
| --- | ---: | ---: |
| Tabellenmethode insgesamt | 1.476 | 1.448 |
| Darin gemessene PDO-execute-Aufrufe | 785 | 775 |
| Kandidaten ermitteln | 138 | 138 |
| Scanläufe auswählen | 6 | 6 |
| Bestätigungen in drei Abfragen prüfen | 141 | 143 |
| Workflow-Status ermitteln | 206 | 206 |
| Verknüpfte Sprachnachweise lesen | 1 | 1 |
| Gesamtzahl separat ermitteln | 138 | entfällt |
| Seite laden | 138 | 145 |
| Veröffentlichte Übersetzungen der Seite laden | entfällt | 131 |

Die einzelnen Zeilen zeigen ausgewählte SQL-Aufrufe. Die Methodenzeit enthält auch Dateiprüfungen und PHP-Verarbeitung im CLI-Prozess. Sie ist keine Browserzeit. Die getrennten Ausführungspläne sind in den Medianen nicht enthalten.

### Wo sich Arbeit wiederholt

Die teuerste gemeinsame Einzelabfrage ist `readWorkflowStates`. Im separaten PostgreSQL-Plan entfielen von 209 ms rund 132 ms auf `current_publications`. Von 1.066 aktuellen Veröffentlichungszeilen gehörten 1.005 zu den 501 angefragten Schlüsseln. Die Methode prüft bereits nur ein repräsentatives Finding pro Schlüssel. Die 25 sichtbaren Zeilen stehen erst nach der Abschlussprüfung fest.

In beiden Tabs verarbeiten vier Abfragen jeweils dieselben 527 Veröffentlichungspläne. Das betrifft Kandidaten, Workflow-Status, Seitenauswahl und entweder die Gesamtzahl oder die Übersetzungen. Allein das Umwandeln der Pläne in JSONB benötigte laut Einzelplänen jeweils rund 100 ms. Die vorhandene Variante `PublishedWorklist::CURRENT_WITH_VERIFIED_CONTEXTS` lieferte beim beidseitigen Vergleich mit `CURRENT_PUBLICATIONS` per `EXCEPT ALL` auf dieser Kopie keine Abweichung.

- [x] P8as.74 · Auf der isolierten Kopie die bisherigen vier Abfragen mit einer einmaligen Ermittlung der Veröffentlichungen pro Tabellenaufruf vergleichen. Für Completed auch Namen, Namensräume und Werte für Suche und Anzeige berücksichtigen. Gleiche Ergebnisse für Filter, Seitengrenzen, fehlende oder ungültige Kontexte und zwischenzeitlich geänderte Schlüssel prüfen. Den zusätzlichen Speicherbedarf messen.

## P8as.74 · Veröffentlichungsstand pro Tabellenaufruf

Verglichen wurden Workbench 0.29.70 auf Basis von `c054df22` und eine temporäre Kopie von `GenerationEditor` außerhalb des Projekts. Die Kopie ermittelt die aktuellen Veröffentlichungen einmal über `CURRENT_WITH_VERIFIED_CONTEXTS` mit Rückfall auf die ursprünglichen Pläne. PostgreSQL liefert die benötigten Felder als JSON. Die nachfolgenden Abfragen lesen diese Daten über `jsonb_to_recordset`. Source code replacement benötigt Schlüssel-ID, Sprache, Revision und Arbeitsstatus. Completed benötigt zusätzlich den veröffentlichten und den aktuellen Namen mit Namensraum sowie den Wert. Separate Freigabeprüfungen für die Vorschau bleiben unverändert.

### Erste Seite ohne Filter

Isolierte PostgreSQL-18-Kopie, Schema 12, 25 Zeilen, Finding-ID aufsteigend, Ziel de. Ein Warmlauf und fünf Messpaare mit wechselnder Reihenfolge pro Tab in einer Transaktion mit Repeatable Read. Die Mediane beziehen sich auf die PHP-Methode `sourceReplacementPage` im CLI-Prozess. Die PDO-Zeit ist in der Methodenzeit enthalten. Der PHP-Spitzenbedarf ist der Anstieg ab Methodenstart nach Zurücksetzen des Spitzenwerts. PostgreSQL-Speicher und Browserzeiten sind hier nicht erfasst.

| Tab | Methode bisher | Vergleich | PDO bisher | Vergleich PDO | Zusätzlicher PHP-Spitzenbedarf |
| --- | ---: | ---: | ---: | ---: | ---: |
| Source code replacement | 1.518 ms | 990 ms | 799 ms | 269 ms | 70.144 Bytes |
| Completed | 1.507 ms | 976 ms | 794 ms | 260 ms | 332.416 Bytes |

Die vier Abfragen der Tabellen nutzen dieselbe Momentaufnahme. Auf der ersten Seite von Source code replacement blieb ein weiterer Zugriff für die Freigabeprüfung bestehen. Der zusätzliche PHP-Speicher hängt von Anzahl und Länge der Veröffentlichungen ab. Die Momentaufnahmen waren 70.295 und 333.034 Bytes groß.

### Ergebnisgleichheit und Grenzen

Alle 29 zusätzlichen Vergleichspaare stimmten bei vollständigen Zeilen, Gesamtzahl, Seitenangaben und den Angaben zum Scanbedarf überein. Geprüft wurden unter anderem zweite und letzte Seite, leere Trefferlisten, kombinierte ID-Filter, Quell- und Übersetzungssuche mit Großschreibung und ganzen Wörtern sowie ausstehende Scanbestätigungen. Bei fehlender Kontexttabelle, gelöschten Kontexten, ungültiger Struktur und falscher Prüfsumme blieb das ursprüngliche Ergebnis erhalten. Geänderte Namen und Namensräume änderten die Listen in beiden Varianten gleich. Alle simulierten Änderungen in der Testkopie wurden zurückgerollt.

Bei syntaktisch ungültiger Finding-ID stieg die Laufzeit im Einzelversuch von rund 3 auf 13 bzw. 15 ms, weil die Vergleichsfassung die Veröffentlichungen vor der Filterprüfung lädt. Die Transaktion simulierte keine parallele Veröffentlichung während eines Seitenaufrufs.

- [x] P8as.75 · Nach Freigabe den Veröffentlichungsstand pro Tabellenaufruf einmal laden, ungültige IDs vorher abfangen und die bisherigen Freigabeprüfungen beibehalten. Die Rückfälle und Filter im PostgreSQL-Integrationstest absichern und beide Tab-Wechsel im Browser vergleichen.

## P8as.75 · Veröffentlichungsstand in beiden Tabellen wiederverwenden

Workbench 0.29.71 lädt den aktuellen Veröffentlichungsstand einmal pro Aufruf von `sourceReplacementPage`. Die vier Tabellenabfragen verwenden dieselben Daten. Completed erhält zusätzlich die veröffentlichten und aktuellen Namen, Namensräume und Übersetzungswerte für Filter und Anzeige. Bei fehlenden oder ungültigen Kontexten bleiben die ursprünglichen Veröffentlichungspläne maßgeblich. Ungültige IDs liefern eine leere erste Seite vor dem Laden der Veröffentlichungen. Die eigenständige Freigabeprüfung für die Quellcode-Vorschau bleibt erhalten.

### Browsermessung

Chromium mit 1.440 × 1.000 Pixeln, Deutsch, dunkles Design, Inspector aus, lokale Ansichtsänderungen und isolierte PostgreSQL-18-Kopie. Pro Fassung ein Warmlauf und fünf gewertete Durchgänge in wechselnder Reihenfolge. Derselbe Testserver lud den bisherigen `GenerationEditor` aus `07757903` oder die neue Fassung. Der Weg führte von Findings über Source code replacement zu Completed. Gemessen wurde vom Klick bis zwei Animationsframes nach dem DOM-Wechsel. Alle Zeitangaben sind Mediane.

| Tab | Klick bisher | Klick jetzt | PHP bisher → jetzt | PDO bisher → jetzt | PDO-Aufrufe bisher → jetzt |
| --- | ---: | ---: | ---: | ---: | ---: |
| Source code replacement | 1.353 ms | 778 ms | 1.168 → 567 ms | 946 → 345 ms | 28 → 29 |
| Completed | 1.261 ms | 678 ms | 1.115 → 528 ms | 935 → 337 ms | 23 → 24 |

Die separate Abfrage des Veröffentlichungsstands erhöht die Zahl der gemessenen PDO-Aufrufe um eins. Die gesamte PDO-Zeit sank in beiden Tabs um rund 600 ms. Alle 13 Zähler und der sichtbare Text pro Tab blieben gleich. Beide Seiten zeigten 25 Zeilen bei insgesamt 29 bzw. 2.871 Einträgen. Es traten keine Browser- oder HTTP-Fehler auf.

Alle 29 Vergleichspaare aus P8as.74 ergaben mit der finalen Implementierung dieselben Zeilen, Gesamtzahlen, Seitenangaben und Scanmerkmale wie der bisherige Editor. Bei ungültigen IDs entfielen die Datenbankzugriffe. Der PostgreSQL-Integrationstest prüft zusätzlich die Anzahl der Plan- und Snapshot-Abfragen, kombinierte Filter sowie fehlende, ungültige und nicht verfügbare Veröffentlichungskontexte.

- [x] P8as.76 · Die Ausreißer im Tab Source issues aus P8as.70 untersuchen. Seitenaufrufe mit gefülltem Cache und beim Neuaufbau auf derselben isolierten Kopie vergleichen und die zusätzlichen Datenbankaufrufe ihren Aufrufern zuordnen.

## P8as.76 · Cache und Freigabeprüfungen in Source issues

Workbench 0.29.71 auf Basis von `376e9d4c` mit lokalen Ansichtsänderungen. Chromium wechselte auf derselben isolierten PostgreSQL-18-Kopie von Findings zu Source issues. Nach einem Warmlauf pro Variante folgten fünf Messpaare mit wechselnder Reihenfolge. Vor dem Klick wurde entweder der vorhandene Listeneintrag verwendet oder ausschließlich dessen Ablaufzeit in der Testkopie zurückgesetzt. Laravel-Cache-Ereignisse und die Aufrufer der PDO-Abfragen wurden im Testserver protokolliert. Die Instrumentierung verursacht selbst etwas Aufwand.

| Median | Cache-Treffer | Neuaufbau |
| --- | ---: | ---: |
| Klick bis Darstellung | 1.049 ms | 2.028 ms |
| PHP insgesamt | 878 ms | 1.877 ms |
| Darin gemessene PDO-Zeit | 549 ms | 1.465 ms |
| PDO-Aufrufe | 22 | 274 |

Die Zahl der Fälle ist seit P8as.70 von 24 auf 26 gestiegen. Die damaligen 19 und 254 Aufrufe lassen sich daher nur mit dem damaligen Bestand vergleichen. Im aktuellen Bestand verursacht der Neuaufbau von `tw-source-issues` in jedem Messpaar 252 zusätzliche Aufrufe.

| Zusätzliche Arbeit | Aufrufe | Median der PDO-Zeit pro Neuaufbau |
| --- | ---: | ---: |
| Scan, veröffentlichte Fundstellen und Quellnachweise | 4 | 178 ms |
| Gruppen und Scanpositionen für 22 Schlüssel | 66 | 72 ms |
| Finding-, Revisions- und Review-Daten für 26 Findings | 156 | 48 ms |
| Freigabestatus über `ReviewWorklist::APPROVED` | 26 | 624 ms |

`GenerationEditor::cachedSourceIssues` ruft für jeden Schlüssel `SourceReplacementWriter::previewBatch` auf. Die Einzelprüfung führt über `inspectFinding` und `findingRevisionReview` zu `BaselineRevisionReviewer::approvalIsCurrent`. Bei geänderten Verwendungen fragt diese Methode den Freigabestatus pro Revision ab. Die beiden Aufrufe von `RevisionReviewContext::snapshot` pro Finding sind in den 156 Zugriffen enthalten.

Bei einem Cache-Treffer beanspruchten `GenerationDatabase::languageEvidence` im Median 385 ms und die sechs Aufrufe von `CompleteRescanWriter::findings` zusammen 131 ms. Beide gehören zur Scanvorschau über `describeSourceIssueScanMoves` und laufen unabhängig vom Cache der Problemliste.

### Kontrolle nach natürlichem Ablauf

Nach 32 Sekunden Wartezeit vor dem Klick wurden sowohl die Problemliste als auch `tw-source-location-summary` neu aufgebaut. Der Tab-Wechsel dauerte 2.126 ms bei 276 Aufrufen. Die zwei weiteren Abfragen kamen von `scanRequirementSummary`. Das trat auch in einem der fünf gezielten Neuaufbauten auf. Der anschließende Wechsel mit beiden Cache-Treffern benötigte 1.031 ms bei 22 Aufrufen. In allen 14 Durchgängen blieben die 13 Zähler und der sichtbare Text der ersten Seite mit 25 Zeilen gleich. Es gab keine Browser- oder HTTP-Fehler.

- [x] P8as.77 · Auf der isolierten Kopie prüfen, ob eine gemeinsame Freigabeabfrage für die reine Anzeige die Einzelabfragen ersetzen kann. Pro Revision den Status und pro Finding die Blocker und betroffenen IDs vergleichen, auch nach Verschiebungen und geänderten Zuordnungen. Freigabeprüfungen für schreibende Aktionen unverändert lassen. Die Scanvorschau bei Cache-Treffern separat untersuchen.

## P8as.77 · Gemeinsame Freigabeabfrage für Source issues

Workbench 0.29.71 auf Basis von `7aabcc71`, isolierte PostgreSQL-18-Kopie und lokale Quelldateien. Eine temporäre Vergleichsfassung außerhalb des Projekts ermittelte die Freigaben für alle Schlüssel der Vorschau mit `INDEXED_APPROVED_FOR_FINDINGS` und den geprüften Veröffentlichungskontexten. Sie ersetzte ausschließlich die abschließende Einzelabfrage bei geänderten Verwendungen. Die bisherigen Prüfungen von Revision, Entscheidung und Kontext liefen weiterhin pro Finding. Die Vergleichsfassung wurde nur zum Lesen der Problemliste eingesetzt.

### Neuaufbau der Liste

Je ein Warmlauf und fünf Messpaare mit wechselnder Reihenfolge und leerem Array-Cache. Die regulären Lesetransaktionen der Finding-Vorschau blieben erhalten. Ein erster Probelauf mit kollidierender äußerer Transaktion erreichte keine Freigabeprüfung und wurde ausgeschlossen. Die Mediane messen `GenerationEditor::sourceIssues` im CLI-Prozess ohne Browser, Livewire und anschließende Scanvorschau.

| Messwert | Bisher | Gebündelt |
| --- | ---: | ---: |
| Neuaufbau insgesamt | 905 ms | 351 ms |
| Darin gemessene PDO-Zeit | 805 ms | 254 ms |
| Darin SQL für die Freigabe bei geänderten Verwendungen | 564 ms | 15 ms |
| Gemessene PDO-Aufrufe | 252 | 227 |
| Davon Freigabeabfragen bei geänderten Verwendungen | 26 | 1 |

### Ergebnisvergleich

Alle Messpaare ergaben für 26 Findings mit 22 verschiedenen englischen Revisionen identische Freigaben, vollständige Vorschauzeilen, Blocker und betroffene IDs. Die Gruppierung berücksichtigte auch Verwendungen außerhalb der sichtbaren Seite.

In der Testkopie wurde ein bereits verschobenes, ursprünglich geprüftes Finding erneut mit Scanbeleg verschoben. Alle 22 Freigaben blieben erhalten, auch ohne Verschiebungstabelle. Nach der Zuordnung des Nachfolgers zu einem anderen Schlüssel verlor die ursprüngliche Revision in beiden Varianten ihre Freigabe. 21 von 22 blieben gültig. Auch ohne Tabelle für Veröffentlichungskontexte stimmten beide Varianten überein. Alle vier Szenarien verglichen jeweils die vollständigen Vorschauen und Problemlisten für 27 Findings.

- [x] P8as.78 · Nach Freigabe die gemeinsame Abfrage nur für die Anzeige beim Neuaufbau von Source issues einsetzen. Ergebnisse auf den aktuellen Aufruf beschränken, bei zwischenzeitlichen Änderungen die Gültigkeit absichern und die Einzelprüfung für schreibende Aktionen beibehalten. PostgreSQL-Tests und den Browservergleich aus P8as.76 wiederholen. Die Scanvorschau bei Cache-Treffern bleibt ein eigener Messpunkt.

## P8as.78 · Gebündelte Freigaben für Source issues

Workbench 0.29.72 bündelt beim Neuaufbau der Problemliste die Freigabeprüfung für geänderte Verwendungen. Der Editor lädt die Findings gemeinsam und ermittelt Revision und Prüfstand einmal pro Schlüssel. Die Daten gelten nur für diese Vorschau. Die eigene schreibgeschützte Transaktion mit wiederholbarem Lesestand endet vor den Dateiprüfungen. In einer bereits offenen Transaktion bleiben die Freigabeprüfungen einzeln. Die Vorschau prüft die Gruppenzugehörigkeit erneut. Bei einer geänderten Gruppe greift die bisherige Wiederholung mit aktuellen IDs. Schreibende Aktionen behalten ihre Einzelprüfungen.

### Wechsel von Findings zu Source issues

Chromium und die isolierte PostgreSQL-Kopie wie in P8as.76, mit denselben lokalen Ansichtsänderungen in beiden Varianten. Vergleich gegen den Stand vor der Änderung auf Basis von `c56196e4`. Nach dem Warmlauf je fünf Messpaare in wechselnder Reihenfolge. Die Instrumentierung protokollierte Cache-Zugriffe und PDO-Aufrufe.

| Median | Neuaufbau vorher | Neuaufbau jetzt | Cache-Treffer vorher | Cache-Treffer jetzt |
| --- | ---: | ---: | ---: | ---: |
| Klick bis Darstellung | 2.043 ms | 1.413 ms | 1.096 ms | 1.062 ms |
| PHP insgesamt | 1.882 ms | 1.269 ms | 952 ms | 908 ms |
| Darin gemessene PDO-Zeit | 1.434 ms | 818 ms | 559 ms | 551 ms |
| PDO-Aufrufe | 274 | 204 | 22 | 22 |
| Freigabeabfragen für geänderte Verwendungen | 26 | 1 | 0 | 0 |

Beim Neuaufbau dauerte die Darstellung rund 31 % kürzer. Ein zusätzliches Messpaar nach 32 Sekunden Wartezeit bestätigte den Effekt bei regulärem Cache-Ablauf mit 2.143 gegenüber 1.547 ms. Bei Cache-Treffern bleibt der Abfrageumfang gleich. Alle 28 Wechsel lieferten dieselben 25 sichtbaren Zeilen und 13 Tab-Zähler ohne Browserfehler.

Der direkte Vergleich mit Einzelprüfungen ergab identische Freigaben, Vorschauzeilen, Blocker und betroffene IDs für 26 Findings und nach Verschiebung für 27 Findings. Die Verschiebung erhielt alle 22 Freigaben. Die anschließende Neuzuordnung entzog genau eine Freigabe. Auch die Vergleiche ohne Verschiebungstabelle bzw. ohne Veröffentlichungskontexte stimmten überein.

- [x] P8as.79 · Bei Cache-Treffern die Scanvorschau aus P8as.76 getrennt messen. Welche Daten laden `GenerationDatabase::languageEvidence` und die sechs Aufrufe von `CompleteRescanWriter::findings` mehrfach? Zunächst nur analysieren und die Anforderungen an die Aktualität festhalten.

## P8as.79 · Scanvorschau bei Cache-Treffern

Analyse auf Basis von `bf2304e4` mit Workbench 0.29.72. In den fünf gemessenen Chromium-Wechseln mit Cache-Treffer aus P8as.78 entfielen im Median 382 ms auf die Abfrage der englischen Veröffentlichungen und 134 ms auf sechs Finding-Abfragen. Die drei Abfragen der Scanentscheidungen kosteten zusammen 3 ms. Die Aufzeichnung umfasst die ausgeführten vorbereiteten Statements. Das Lesen des Importbestands über `PDO::query` und die Prüfung der Sprachdateien sind in den 382 ms nicht enthalten.

### Warum sechs Abfragen nötig erscheinen

Auf einer isolierten PostgreSQL-18-Kopie ergaben die ersten 25 von 26 Fällen 25 eindeutige Verschiebungen in drei Dateien. `describeSourceIssueScanMoves` teilt die englischen Nachweise innerhalb des Aufrufs und berechnet pro betroffenem Pfad nur einen Plan. `previewFile` vergleicht den erwarteten Datei-Hash und liest die Findings vor und nach der Planung. Eine Änderung verwirft die Vorschau. Ein Cache für die zweite Lesung würde diesen Schutz aushebeln.

| Datei | Historische und aktive Zeilen | Aktive Zeilen pro Lesung |
| --- | ---: | ---: |
| translation-workbench.blade.php | 109 | 19 |
| GenerationEditor.php | 194 | 9 |
| TranslationWorkbench.php | 5.737 | 69 |

Laut `EXPLAIN ANALYZE` durchsucht jede Lesung alle 48.919 Findings. Der Nachbarschaftsvergleich benötigt auch ausgeschiedene Zeilen desselben Dateistands. Ein späterer Indexversuch auf `source_file_id` müsste die gesamte Historie berücksichtigen und den Aufwand beim Schreiben mitmessen.

### Veröffentlichungspläne

Die aktuelle Abfrage verarbeitet 527 Pläne für die Veröffentlichungskontexte. Für 531 englische Ergebnisse wertet sie die Pläne erneut für das Verzeichnis und die Dateiliste aus. Zwei reine Lesevarianten liefen außerhalb des Projekts auf derselben Kopie. Nach einem Warmlauf folgten fünf Durchgänge mit wechselnder Reihenfolge. Gemessen wurde die einzelne Abfrage einschließlich Ergebnisabruf.

| Variante | Median |
| --- | ---: |
| Bestehende Abfrage | 343 ms |
| Verifizierte Kontexte mit bisheriger Verzeichnis- und Dateiprüfung | 213 ms |
| Abgeschlossene Pläne einmal je Abfrage als JSONB einlesen und gemeinsam nutzen | 170 ms |

Alle drei Varianten lieferten dieselben 531 Zeilen einschließlich Mehrfachvorkommen nach Sortierung. Die schnellste Variante verwarf beim Verknüpfen trotzdem 279.306 Zeilenpaare. Für größere Bestände ist der Ausführungsplan zu prüfen. Aus den SQL-Zeiten lässt sich noch keine gemessene Verbesserung des Tab-Wechsels ableiten.

Beim Optimieren müssen die jüngste abgeschlossene Veröffentlichung pro Ziel, aktueller Schlüsselname, Namensraum, Verzeichnis und Dateieintrag erhalten bleiben. Eine neuere Arbeitsrevision allein entwertet den veröffentlichten Text nicht. `CurrentLanguageEvidence` muss Import und Veröffentlichung weiterhin mit dem aktuellen englischen Dateiinhalt abgleichen und mehrdeutige Nachweise verwerfen. Auch reguläre Scans verwenden diese Methode.

- [x] P8as.80 · Auf der Testkopie die einmalige Aufbereitung der Pläne mit einer gezielten Zuordnung über die Lauf-ID vergleichen. Bei größerer Historie die Zahl der Zwischenzeilen und temporäre Schreibzugriffe prüfen. Vollständige Sprachnachweise und Scanvorschläge einschließlich geänderter Sprachdateien vergleichen, bevor Produktcode geändert wird.

## P8as.80 · Sprachnachweise bei längerer Veröffentlichungshistorie

Analyse mit Workbench 0.29.72 auf Basis von `050c80c9`. Für die weitere Arbeit empfiehlt sich die gezielte Abfrage der Dateinamen. Das in P8as.79 getestete Zwischenspeichern aller vollständigen Pläne wurde bei längerer Historie langsamer als die bestehende Abfrage.

### Messung

Auf einer isolierten PostgreSQL-18-Kopie mit 4 MB `work_mem` wurden die 527 abgeschlossenen Läufe um neun ältere Kopien je Lauf mit eigenen IDs, Ereignissen und Kontexten in temporären Tabellen ergänzt. Die Zahl der aktuellen Ziele blieb konstant. Die Simulation untersucht damit den Einfluss der Historie bei unverändertem Schlüsselbestand. Zwei Messreihen mit je einem Warmlauf und fünf Durchgängen in wechselnder Reihenfolge verglichen die SQL-Zeit einschließlich Ergebnisabruf. Alle Ergebnisse enthielten nach Sortierung dieselben 531 Zeilen einschließlich Mehrfachvorkommen.

| Reihe und Abfrage | Median bei 527 Läufen | Median bei 5.270 Läufen | Temporär geschriebene Blöcke bei 527 / 5.270 |
| --- | ---: | ---: | ---: |
| A · Bestand | 339 ms | 1.425 ms | 0 / 0 |
| A · Alle abgeschlossenen Pläne als JSONB vorhalten | 163 ms | 1.705 ms | 13.450 / 169.482 |
| A · Nur benötigte Pläne als JSONB vorhalten | 147 ms | 219 ms | 6.370 / 7.064 |
| B · Bestand | 352 ms | 1.436 ms | 0 / 0 |
| B · Nur benötigte Lauf-IDs und Dateinamen vorhalten | 143 ms | 190 ms | 0 / 694 |

Die Blockzahlen stammen aus separaten Messungen mit `EXPLAIN (ANALYZE, BUFFERS)`. Bei 527 Läufen verwarf der Join mit allen Plänen 279.306 Zeilenpaare, mit gezielt ausgewählten vollständigen Plänen noch 194.706. Bei der Dateinamensvariante meldeten die Join-Filter in beiden Größen keine verworfenen Paare. Die Messung betrifft ausschließlich die Veröffentlichungsabfrage. Für den Tab-Wechsel steht die Browserprüfung aus.

### Abfrage und Aktualität

Die Variante B ermittelt über `CURRENT_WITH_VERIFIED_CONTEXTS` die aktuellen englischen Ziele ohne Namensraum mit `working_state <> 2`. Sie liest für die unterschiedlichen Lauf-IDs den Plan per Lateral-Abfrage, prüft das Sprachverzeichnis und gibt über `jsonb_object_keys` nur die Dateinamen mit Lauf-ID weiter. Der Join prüft Lauf-ID und den aus der Schlüsselgruppe abgeleiteten Pfad. Die Zwischenergebnisse gelten für ein SQL-Statement. Importbestand und Prüfung der aktuellen Sprachdateien durch `CurrentLanguageEvidence` bleiben erhalten.

Für die erste Seite von Source issues wurden alle Sprachnachweise einschließlich Herkunft und Dateihash sowie die vollständigen Vorschaupläne und `actionablePositions` der drei betroffenen Quelldateien verglichen. Bestand, Variante B und die Variante mit `CURRENT_PUBLICATIONS` für ältere Schemata stimmten in jedem Szenario überein. Die Positionszahlen umfassen die ganzen Dateien.

| Szenario in der Testkopie | Englische Nachweise | Positionen |
| --- | ---: | ---: |
| Unverändert | 1.148 | 81 |
| 200 geänderte Werte in einer gültigen englischen Sprachdatei | 948 | 68 |
| Syntaktisch ungültige Sprachdatei | 712 | 55 |
| Wiederhergestellte Datei und 200 ungültige Kontextprüfsummen | 1.148 | 81 |

- [x] P8as.81 · Nach Freigabe Variante B in `GenerationDatabase::languageEvidence` einsetzen. Rückfall bei fehlender Kontexttabelle und ungültigen Kontexten, geänderte Sprachdateien und reguläre Scans in PostgreSQL absichern. Anschließend den Tab-Wechsel wie in P8as.78 nachmessen. Den Indexversuch für die Finding-Abfragen separat behandeln.

## P8as.81 · Gezielt geladene Dateinamen für englische Sprachnachweise

Workbench 0.29.73 verwendet in `GenerationDatabase::languageEvidence` die Dateinamensabfrage aus P8as.80. Für die aktuellen englischen Ziele werden die unterschiedlichen Lauf-IDs ermittelt. Aus den zugehörigen Veröffentlichungsplänen gelangen nur die IDs und Dateinamen des passenden Sprachverzeichnisses in die Zuordnung. Ohne Kontexttabelle liest die Workbench die ursprünglichen Pläne. Bei unvollständigen oder ungültigen Kontexten greift der Rückfall je Lauf. Import und Prüfung der aktuellen Dateiinhalte bleiben erhalten.

### Wechsel von Findings zu Source issues

Chromium mit isolierter PostgreSQL-18-Kopie, identischen lokalen Ansichtsänderungen und getrennten Caches für den Stand aus `a07d10ac` und die neue Abfrage. Wie in P8as.78 folgten nach dem Warmlauf fünf Messpaare in wechselnder Reihenfolge. Die PDO-Zeiten umfassen die instrumentierten vorbereiteten Statements. Der zusätzliche Schematest per `PDO::query` ist in der PHP- und Browserzeit enthalten.

| Median | Cache-Treffer vorher | Cache-Treffer jetzt | Neuaufbau vorher | Neuaufbau jetzt |
| --- | ---: | ---: | ---: | ---: |
| Klick bis Darstellung | 1.086 ms | 845 ms | 1.472 ms | 1.195 ms |
| PHP insgesamt | 931 ms | 696 ms | 1.315 ms | 1.037 ms |
| Gemessene PDO-Zeit | 564 ms | 325 ms | 852 ms | 616 ms |
| Davon englische Veröffentlichungen | 396 ms | 163 ms | 395 ms | 157 ms |
| Vorbereitete Aufrufe | 22 | 22 | 204 | 204 |

Die Darstellung benötigte bei Cache-Treffern rund 22 % und beim Neuaufbau rund 19 % weniger Zeit.
Nach 32 Sekunden Wartezeit bestätigte ein einzelnes weiteres Messpaar den Effekt beim regulären Cache-Ablauf mit 1.509 gegenüber 1.335 ms. Alle 28 Wechsel lieferten dieselben 25 sichtbaren Zeilen und 13 Tab-Zähler ohne Browserfehler. Der direkte Vergleich bestätigte alle 1.148 Sprachnachweise und die vollständigen Vorschaupläne der drei betroffenen Dateien.

Die PostgreSQL-Integration prüft zusätzlich den regulären Scan mit veröffentlichtem Wert und Herkunft, die fehlende Kontexttabelle, beschädigte Kontexte und einen neueren Beleg ohne passenden Dateieintrag. Ein älterer Beleg oder eine Veröffentlichung in einem anderen Verzeichnis darf diesen Eintrag nicht ersetzen.

- [x] P8as.82 · Auf einer isolierten Kopie einen Index auf `translation_workbench_findings.source_file_id` für alle Status testen. Beide Lesungen pro Datei beibehalten, vollständige Pläne vergleichen und Größe sowie Schreibaufwand bei Scans messen. Die sechs Abfragen kosteten bei Cache-Treffern weiterhin rund 125 ms. Zunächst keine Schemaänderung im Projekt.

## P8as.82 · Index für dateibezogene Finding-Abfragen

Analyse mit Workbench 0.29.73 auf Basis von `0e6ec183d`. Auf der isolierten PostgreSQL-18-Kopie belegte ein B-Tree über `translation_workbench_findings(source_file_id)` bei 48.919 Findings 376 KiB. Der Aufbau dauerte einmalig 15 ms. Der bestehende eindeutige Positionsindex erfasst nur aktive Findings. Die Vorschau braucht auch frühere Nachbarn desselben Dateistands.

### Lesen

Zwei Messreihen mit je einem Warmlauf und zehn Paaren in wechselnder Reihenfolge. Für die Vergleichsmessung ohne Index wurde der Testindex innerhalb einer Transaktion entfernt und anschließend per Rollback wiederhergestellt. Die Messzeiten schließen diese Schritte aus. Pro Datei blieben beide Lesungen vor und nach der Planung erhalten.

| Median | Ohne Index | Mit Index | Wiederholung ohne | Wiederholung mit |
| --- | ---: | ---: | ---: | ---: |
| Sechs vorbereitete Finding-Abfragen | 63 ms | 37 ms | 71 ms | 37 ms |
| Drei vollständige Dateivorschauen mit bereitgestellten Sprachnachweisen | 200 ms | 170 ms | 211 ms | 175 ms |
| Vorschau der Verschiebungen einschließlich Sprachnachweisen | 352 ms | 320 ms | 373 ms | 326 ms |

Alle vollständigen Dateipläne und die 25 Verschiebungsvorschläge der ersten Seite stimmten überein. PostgreSQL wählte bei allen drei Dateien den Index. Laut `EXPLAIN ANALYZE` sank der Blockzugriff beim Lesen der Findings von jeweils 9.035 Blöcken auf 45, 77 und 1.635 für die Dateien mit 109, 194 und 5.737 historischen und aktiven Zeilen. Die Zeiten sind direkte PHP-Messungen. Sie lassen sich wegen unterschiedlicher Instrumentierung und Cache-Zustände nur innerhalb der jeweiligen Reihe vergleichen. Ein Browservergleich steht aus.

### Schreiben

In frischen Testschemata erfasste der reguläre Scan je 501 Übersetzungsaufrufe aus zwei Testdateien. Pro Variante folgten auf einen Warmlauf zehn Durchgänge mit wechselnder Reihenfolge. Gemessen wurde jeweils `CompleteRescanWriter::apply` einschließlich Commit. Die Vorbereitung blieb außerhalb der Messung. Alle 88 Aufrufe einschließlich Warmläufen lieferten die erwarteten Anzahlen.

| Median | Ohne Index | Mit Index |
| --- | ---: | ---: |
| 1.002 neue Findings | 291,1 ms | 291,6 ms |
| 1.002 Bestätigungen | 129,9 ms | 130,3 ms |
| 501 Verschiebungen und 501 Bestätigungen | 239,6 ms | 242,5 ms |
| 501 Archivierungen und 501 Bestätigungen | 96,9 ms | 95,6 ms |
| Gesamtdauer der vier Schritte je Durchgang | 764,9 ms | 770,6 ms |

Die Differenzen je Messpaar lagen zwischen −26 und +28 ms. Ein stabiler Zeitnachteil war in dieser Stichprobe nicht erkennbar. Das über die WAL-Position gemessene Protokollvolumen der vier Schritte stieg im Median von 6.125.468 auf 6.263.932 Bytes, rund 2,3 %. Die Schreibmessung betrifft den synthetischen Bestand.

- [x] P8as.83 · Nach Freigabe den vollständigen Index als Schema 13 mit Installations-, Upgrade- und Katalogprüfungen umsetzen. Den Tab-Wechsel auf einer isolierten Kopie vergleichen. Das Upgrade der Entwicklungsdatenbank separat abstimmen.

## P8as.83 · Schema 13 und Dateivorschau im Browser

Workbench 0.29.74 ergänzt den vollständigen Index `workbench_findings_source_file` auf `translation_workbench_findings (source_file_id)`. Der vorhandene partielle Eindeutigkeitsindex für aktive Positionen bleibt bestehen. Schema 12 bleibt lesbar. Die PostgreSQL-Integration vergleicht Neuinstallation und Upgrades von Version 2 bis 12 einschließlich Wiederholung, Manifest und Katalog. Ein konkurrierender Schreibzugriff blockierte den Aufbau wie erwartet. Nach dem erzwungenen Timeout war Schema 12 unverändert prüfbar. Die Katalogprüfung erkannte auch einen nachträglich entfernten Index.

### Übergang zwischen den Versionen

Zwei isolierte PostgreSQL-18-Server starteten mit demselben kopierten Datenverzeichnis. Nur die zweite Kopie erhielt das Upgrade. Der Index belegte 376 KiB. Für beide Kopien verwendete Chromium denselben Code und getrennte Caches. Wie in P8as.81 folgten pro Reihe nach einem Warmlauf fünf Messpaare mit wechselnder Reihenfolge.

Der Fingerabdruck der Quellcode-Nachweise enthält die Schema-Version. Vor der Erneuerung passten unter Schema 12 noch 624 von 627 Dateigruppen, unter Schema 13 keine. Die Workbench prüfte diese Dateien beim Neuaufbau erneut. Der Median stieg dadurch von 1.185 auf 1.800 ms. Ein einzelnes Messpaar nach 32 Sekunden Wartezeit ergab 1.205 gegenüber 1.737 ms. Bei Cache-Treffern sank der Median schon vor der Erneuerung von 865 auf 772 ms.

### Vergleich nach Erneuerung

Über `reserveEvidenceRenewal` und `prepareSourceEvidence` standen wieder auf beiden Kopien 624 passende Nachweise zur Verfügung. Die übrigen drei Dateigruppen durchliefen weiterhin die Einzelprüfung.

| Median | Cache-Treffer v12 | Cache-Treffer v13 | Neuaufbau v12 | Neuaufbau v13 |
| --- | ---: | ---: | ---: | ---: |
| Klick bis Darstellung | 813 ms | 745 ms | 1.175 ms | 1.111 ms |
| PHP insgesamt | 654 ms | 590 ms | 1.029 ms | 955 ms |
| Sechs Finding-Abfragen | 113 ms | 45 ms | 118 ms | 46 ms |

Alle 52 Wechsel aus beiden Messreihen lieferten dieselben 25 sichtbaren Zeilen und 13 Tab-Zähler ohne Browserfehler. Vor und nach der Erneuerung stimmten die vollständigen Vorschaupläne der drei Quelldateien zwischen den Schemata überein.

- [x] P8as.84 · Entwicklungsdatenbank mit dem [Upgrade-Befehl](../../packages/gunreip/laravel-translation-workbench/database/generations/README.md) auf Schema 13 aktualisiert, Quellcode-Nachweise erneuert und Ergebnis geprüft.

## P8as.84 · Schema 13 in der Entwicklungsdatenbank

Nach der Freigabe zeigte die Vorprüfung keine konkurrierenden Schreibsperren. Der Upgrade-Befehl aktualisierte `buergerfrs / current_generation_v2` von Schema 12 auf 13. Direkt danach erneuerte `translation-workbench:renew-source-evidence` die Quellcode-Nachweise.

- Die Katalogprüfung bestätigte Schema 13. Der B-Baum-Index `workbench_findings_source_file` auf `source_file_id` ist gültig und einsatzbereit (376 KiB).
- Generation, letzter abgeschlossener Scan und Prüfsumme über alle 48.919 Findings blieben gleich. Davon sind 23.139 aktiv.
- Die gespeicherten Nachweise stimmten vor und nach dem Upgrade exakt mit der Prüfung am Quellcode überein. Ticket 70 ist abgeschlossen. 624 von 627 Dateigruppen sind vollständig bestätigt. Für `translation-workbench.blade.php`, `GenerationEditor.php` und `TranslationWorkbench.php` bleibt wie zuvor die Einzelprüfung erforderlich.

## P8as.85 · Drei Dateigruppen mit verschobenen Aufrufen

Schreibgeschützte Prüfung auf Schema 13 mit Scan `e9c965e5-d584-4579-b86a-9c268787f63c` und Ticket 70. Die 26 offenen Quellcode-Probleme entsprechen genau den 26 veralteten Positionen unter den 27 geprüften Aufrufen. Die Scan-Vorschau der Workbench lieferte für alle 26 eine eindeutige Verschiebung, auch bei mehrfach vorkommenden Ausdrücken.

| Datei | Verschobene Aufrufe | Zeilenversatz | Bestätigt mit Vorschaupositionen |
| --- | ---: | --- | ---: |
| translation-workbench.blade.php | 4 | dreimal +11, einmal +12 | 5 von 5 |
| GenerationEditor.php | 2 | zweimal +82 | 2 von 2 |
| TranslationWorkbench.php | 20 | jeweils +30 | 20 von 20 |

Für die Gegenprobe wurden nur Zeile und Spalte in einer Arbeitsspeicherkopie durch die Vorschaupositionen ersetzt. Die erneute Prüfung mit `SourceReplacementGroups::verifyFile` bestätigte alle 27 Aufrufe. Die Datenbank blieb unverändert. Ein vollständiger Nachweis setzt voraus, dass jeder Aufruf der Gruppe zum aktuellen Dateiinhalt passt.

Die drei Dateiprüfungen zusammen dauerten nach einem Warmlauf im Median 0,535 ms (15 Durchgänge, 0,511 bis 0,587 ms, ohne Aufbau der Gruppen). Die separate Berechnung der Verschiebungsvorschläge für alle 26 Fälle dauerte einmalig gemessen 347 ms. Das ist keine Browserlaufzeit. Ein zusätzlicher Cache für unvollständige Nachweise lohnt sich bei diesem Befund kaum.

- [x] P8as.86 · Nach einem regulären gespeicherten Scan die Nachfolger der 26 Findings, die offenen Quellcode-Probleme und die Nachweise der drei Dateien erneut prüfen. Weitere Änderungen am Arbeitsbaum getrennt bewerten.

## P8as.86 · Kontrolle nach dem gespeicherten Scan

Der Scan `d095067b-b16a-4c06-bbd1-73613f47e6ef` bestätigte alle 26 Verschiebungen aus P8as.85 mit den erwarteten Zeilenversätzen. Jeder Vorgänger hat den Status `obsolete` und genau einen aktiven Nachfolger in derselben Datei. Ausdruck und verknüpfter Übersetzungsschlüssel blieben jeweils gleich.

| Datei | Nachfolger aus P8as.85 | Weitere Nachfolger |
| --- | ---: | ---: |
| translation-workbench.blade.php | 4 | 3 |
| GenerationEditor.php | 2 | 7 |
| TranslationWorkbench.php | 20 | 45 |

Alle 81 neu erfassten Findings hatten einen Vorgänger. Auch bei den 55 weiteren Paaren blieb der Ausdruck unverändert. Die ungefilterte Liste der Quellcode-Probleme war leer. Ticket 72 war abgeschlossen. Die unabhängige Prüfung am aktuellen Quellcode bestätigte exakt die 627 gespeicherten Dateigruppen. Damit entfällt für diesen Stand die erneute Prüfung der drei Gruppen beim Lesen.

## P8as.87 · Gesamtmessung nach dem Scan

Workbench 0.29.74 auf Stand `3a627e45f` einschließlich der lokalen Ansichtsänderungen. Die isolierte PostgreSQL-18-Kopie enthielt Schema 13 mit Scan `d095067b-b16a-4c06-bbd1-73613f47e6ef` und Ticket 72. Die Testanwendung nutzte einen synthetischen Super-Admin, eigenen Speicher und Datenbank-Cache sowie einen lokalen PHP-Server mit OPcache. Chromium lief auf Deutsch mit dunklem Design bei 1.440 × 1.000 Pixeln und ausgeschaltetem Inspector.

Nach einem Warmlauf folgten fünf Durchgänge mit jeweils neuem Browserkontext und gemeinsamem Server-Cache. Jeder Durchgang begann auf Findings mit 25 Einträgen pro Seite und wechselte in Menüfolge durch alle Tabs zurück zu Findings. Alle 66 Wechsel lieferten je eine Livewire-Antwort und ein sichtbares Panel ohne HTTP- oder JavaScript-Fehler. Die 13 Zähler blieben gleich. Die Textprüfsummen je Tab stimmten in den fünf gewerteten Durchgängen überein.

### Mediane je Spalte

Vom Navigationsbeginn bis zur Livewire-Initialisierung vergingen 664 ms, bis zur Anzeige aller Zähler 815 ms. Gesamt misst vom Klick bis zum zweiten Animationsframe nach dem Livewire-Update. PDO erfasst die Ausführung der Statements auf der Workbench-Verbindung und ist in PHP enthalten. Die letzte Spalte misst ab Antwortende bis zur Darstellung. Die Antwortgröße ist unkomprimiert.

| Tab | Zähler | Gesamt (ms) | PHP (ms) | PDO (ms) | PDO-Aufrufe | Antwort (kB) | Ab Antwortende (ms) |
| --- | ---: | ---: | ---: | ---: | ---: | ---: | ---: |
| In progress | 0 | 690 | 610 | 526 | 11 | 600 | 60 |
| Translations | 618 | 560 | 448 | 341 | 12 | 1013 | 86 |
| Review | 0 | 186 | 118 | 41 | 11 | 589 | 51 |
| Publication | 0 | 321 | 230 | 153 | 11 | 582 | 77 |
| Published | 1066 | 631 | 479 | 340 | 12 | 1324 | 118 |
| Source code replacement | 3 | 460 | 353 | 218 | 26 | 715 | 74 |
| Source issues | 0 | 206 | 137 | 32 | 10 | 606 | 56 |
| Completed | 2898 | 512 | 377 | 199 | 21 | 1321 | 106 |
| Source usage | 59 | 252 | 131 | 33 | 10 | 844 | 80 |
| Translation files | 28 | 547 | 422 | 153 | 12 | 1284 | 112 |
| Findings | 20241 | 543 | 395 | 215 | 21 | 1403 | 113 |
### Einordnung

Gegenüber P8as.70 sank die Dauer bei Translations von 1.388 auf 560 ms bei weiterhin 618 Aufgaben. Source issues enthält inzwischen keine Fälle mehr. Der geänderte Datenbestand und die lokalen Änderungen begrenzen die Vergleichbarkeit der beiden Messreihen.

In progress lag trotz leerer Liste zwischen 627 und 700 ms. In drei separaten Diagnosedurchgängen benötigte die Listenabfrage in `WorkInProgress::lists` 500, 461 und 503 ms. Das waren jeweils rund 93 % der gemessenen PDO-Zeit. Die Einzelursache innerhalb der Abfrage ist noch offen.

- [x] P8as.88 · Den PostgreSQL-Ausführungsplan von `WorkInProgress::lists` auf einer isolierten Kopie auswerten. Den teuersten Teil mit leerer und gefüllter Aufgabenliste prüfen und die Ergebnisse vor einer Änderung vergleichen.

## P8as.88 · Ausführungsplan der Aufgabenliste

Auf einer isolierten PostgreSQL-18-Kopie von Schema 13 mit Ticket 72 wurde das SQL aus `WorkInProgress::lists` samt Parametern über PDO erfasst. Der Fingerabdruck `0cd077df1a` entspricht der Aufzeichnung aus P8as.87. Zielsprache Deutsch, erste Seite mit bis zu 25 Aufgaben, keine Suche oder ID-Filter, keine zusätzliche Liste der letzten Bearbeitungen.

### Warum die leere Liste Zeit kostet

Beim Testbenutzer ohne Bearbeitungen lieferte `last_work` keine Schlüssel. Trotzdem bereitete PostgreSQL 1.070 Einträge aus Veröffentlichungen (135 ms) und 1.863 vorbereitete Quellcode-Ersetzungen (130 ms) auf. Der einzelne Plan mit `EXPLAIN (ANALYZE, BUFFERS)` wies außerdem 131 ms für die JIT-Kompilierung aus. Die rekursive Nachfolgerprüfung wurde hier übersprungen.

Bei aufgehobenem Benutzerfilter ermittelte `last_work` 537 Schlüssel. Eine Aufgabe blieb offen. Die rekursive Prüfung `usage_walk` lief 1.069 Mal mit durchschnittlich 0,781 ms, insgesamt rund 835 ms. Der aufwendige Teil prüft die Nachfolger anhand der JSON-Belege früherer Operationen. Mit persönlichem Filter für den Benutzer mit den meisten Ereignissen ergab sich ein ähnliches Bild.

### Vergleich im Arbeitsspeicher

Variante A ersetzt beide Nachfolgerprüfungen durch `ReviewUsageContinuity::INDEXED_RESOLVED`. Variante B verwendet zusätzlich die bereits bei den Zählern eingesetzte Projektion aus `preparedSource(true)` mit Prüfsumme und Rückfall auf die Operationsbelege. Der Produktcode blieb unverändert. Je Filter und Variante ein Warmlauf und sechs Messungen mit wechselnder Reihenfolge. Die Mediane umfassen Vorbereitung, Ausführung und Abruf der Ergebniszeilen über PDO.

| Benutzerfilter | Offene Aufgaben | Original (ms) | A (ms) | B (ms) |
| --- | ---: | ---: | ---: | ---: |
| Persönlich ohne Bearbeitungen | 0 | 418,9 | 411,8 | 290,4 |
| Alle | 1 | 1.636,4 | 877,8 | 750,6 |
| Persönlich mit Bearbeitungen | 1 | 1.619,2 | 853,6 | 745,3 |

In allen 54 gewerteten Abfragen stimmten die vollständigen Ergebniszeilen je Filter überein. Variante B sparte gegenüber dem Original rund 31 % bei leerer und 54 % bei gefüllter Liste. Die Zeiten betreffen nur die Abfrage. Die Kopie enthält nur eine offene Aufgabe und deckt damit weder größere Seiten noch die Paginierung ab.

- [x] P8as.89 · Nach Freigabe Variante B für die Aufgabenliste mit den vorhandenen Schemaprüfungen umsetzen. Ältere Schemata, fehlende Nachweise, persönliche und gemeinsame Aufgaben, Filter und mehrere Seiten isoliert prüfen. Anschließend den Tab-Wechsel im Browser nachmessen.

## P8as.89 · Indexgestützte Aufgabenliste

Workbench 0.29.75 nutzt in `WorkInProgress::lists` die verfügbaren Verschiebungsnachweise für Review und Freigabe sowie die geprüfte Projektion vorbereiteter Quellcode-Ersetzungen. Die Liste behält ihre eigene Prüfung veröffentlichter Revisionen. Fehlt eine Tabelle oder ein passender Nachweis, liest die Abfrage den ursprünglichen Beleg. Das gilt auch bei abweichender Prüfsumme der Projektion. Das Datenbankschema bleibt unverändert.

### Ergebnisvergleich

Der isolierte PostgreSQL-Test `work-in-progress.php` bestand 573 Prüfungen. Darunter waren verschobene Findings in Review und Publication, fehlende Nachweise und Tabellen, eine fehlerhafte Prüfsumme sowie der Vergleich mit dem simulierten Lesepfad von Schema 5. Die persönliche Liste mit 13 Aufgaben auf zwei Seiten und die gefilterte zweite Seite für alle Benutzer lieferten jeweils identische Zeilen und Gesamtzahlen.

Die Browsermessung verglich den bisherigen Stand aus `7a887d193` mit der neuen Klasse auf derselben isolierten PostgreSQL-18-Kopie von Ticket 72. Beide Fassungen verwendeten die lokalen Ansichtsänderungen und getrennte Cache-Präfixe. Je ein Warmlauf und fünf gewertete Durchgänge in wechselnder Reihenfolge wie bei P8as.87. Der Testbenutzer hatte keine eigenen Aufgaben. Alle zwölf Wechsel von Findings zu In progress lieferten dieselben sichtbaren Texte und 13 Zähler ohne Browserfehler.

| Median in ms | Bisher | Neu |
| --- | ---: | ---: |
| Klick bis Darstellung | 702 | 543 |
| PHP insgesamt | 607 | 445 |
| PDO-Ausführungszeit der Workbench | 532 | 366 |

Für die gefüllten Listen wurde separat die vollständige Methode `lists` mit deutscher Zielsprache auf der ersten Seite ohne Suchfilter verglichen. Bei jeweils einer offenen Aufgabe sank der Median der fünf Messpaare für alle Benutzer von 1.701 auf 780 ms und für die persönliche Auswahl von 1.665 auf 763 ms. Alle Ergebniszeilen und Gesamtzahlen stimmten überein.

- [x] P8as.90 · Auf einer isolierten Kopie prüfen, welchen Anteil die JIT-Kompilierung nach der Umstellung hat. Die unveränderte Listenabfrage mit PostgreSQL-Voreinstellung und transaktionslokal deaktiviertem JIT für leere und gefüllte Listen vergleichen.

## P8as.90 · JIT-Kosten der Aufgabenliste

Workbench 0.29.75 auf Stand `08758e376`, isolierte PostgreSQL-18.7-Kopie mit Schema 13 und Ticket 72 aus P8as.89. Die Sitzung war schreibgeschützt. JIT war verfügbar und mit `jit_above_cost = 100000` eingeschaltet.

Je Auswahl ein Warmlauf pro Variante und acht Messpaare mit wechselnder Reihenfolge. Gemessen wurde die unveränderte Methode `WorkInProgress::lists` für die erste Seite mit bis zu 25 Aufgaben ohne Suchfilter und ohne letzte Bearbeitungen. Die Vergleichszeit enthält auch Beginn und Rücknahme der eigenen Transaktion mit `SET LOCAL jit=off`. Nach jedem Aufruf wurde geprüft, dass keine Transaktion offen und JIT wieder eingeschaltet war.

| Auswahl | Offene Aufgaben | Mit JIT (ms) | Ohne JIT (ms) | Ersparnis |
| --- | ---: | ---: | ---: | ---: |
| Deutsch, persönlich ohne Bearbeitungen | 0 | 280,6 | 147,3 | 47,5 % |
| Deutsch, alle | 1 | 733,1 | 595,4 | 18,8 % |
| Deutsch, persönlich mit Bearbeitungen | 1 | 753,7 | 596,6 | 20,8 % |
| Französisch, alle | 514 | 742,0 | 596,9 | 19,5 % |

Die Tabelle zeigt Mediane für den Datenabruf. In allen 32 Paaren war die Variante ohne JIT schneller. Je Auswahl stimmten SQL, Parameter, Gesamtzahl, Seitenzahl und die zurückgegebenen Zeilen samt Reihenfolge überein. Bei Französisch wurden die ersten 25 von 514 Aufgaben verglichen.

Separate Ausführungspläne mit `EXPLAIN (ANALYZE, BUFFERS)` zeigten geschätzte Kosten von über 410.000 und damit deutlich über der JIT-Schwelle. Bei der leeren Liste entfielen 137 von 274 ms auf die Kompilierung, bei den gefüllten Listen 144 bis 151 von 779 bis 818 ms. Die Anwendung und die PostgreSQL-Konfiguration blieben unverändert.

- [x] P8as.91 · Nach Freigabe JIT für die Listenabfrage lokal aussetzen. Die Transaktionslogik der Workflow-Zähler gemeinsam nutzen. Bestehende Transaktionen und JIT-Einstellungen auch bei Fehlern erhalten, Filter und Seitenwechsel prüfen und die Wirkung im Browser messen.

## P8as.91 · Lokale JIT-Einstellung für Aufgaben und Zähler

Workbench 0.29.76 verwendet in `WorkInProgress` für die paginierte Liste und die gemeinsame Zählerabfrage dieselbe Methode `readWithoutJit`. Sie liest das Ergebnis vollständig, bevor sie die eigene Transaktion zurücknimmt. Innerhalb einer bestehenden Transaktion setzt sie einen Savepoint und kehrt nach der Abfrage zu ihm zurück. Dadurch bleiben frühere Änderungen des Aufrufers und dessen JIT-Einstellung erhalten. Die SQL-Auswahl der Aufgaben bleibt gleich.

Die 615 Prüfungen von `work-in-progress.php` decken für beide Abfragen Erfolg, SQL-Fehler und PHP-Ausnahmen mit anfänglich ein- und ausgeschaltetem JIT ab, jeweils mit und ohne äußere Transaktion.

Auf der isolierten PostgreSQL-18-Kopie von Ticket 72 stimmten beim Vergleich mit `05bed7691` alle 514 französischen Aufgaben über sechs Seiten einschließlich ihrer Reihenfolge überein. Jede Schlüssel-ID erschien genau einmal. Seite 99 führte in beiden Fassungen auf Seite 6 mit 14 Aufgaben. Die Suche nach `workbench` ergab dieselben 493 Treffer und eine identische erste Seite.

### Wechsel von Findings zu In progress

Chromium wie in P8as.89 mit den lokalen Ansichtsänderungen, getrennten Cache-Präfixen und wechselnder Reihenfolge. Je Auswahl und Fassung ein Warmlauf und fünf gewertete Wechsel. Die Auswahl aller Benutzer erfolgte über Livewire vor dem gemessenen Klick. Alle 24 Wechsel zeigten je Auswahl identische Texte und 13 übereinstimmende Zähler ohne Browserfehler.

| Median in ms | Persönlich, leer, bisher | Persönlich, leer, neu | Alle, eine Aufgabe, bisher | Alle, eine Aufgabe, neu |
| --- | ---: | ---: | ---: | ---: |
| Klick bis Darstellung | 525,5 | 359,0 | 1.054,0 | 874,5 |
| PHP insgesamt | 445,6 | 276,2 | 967,1 | 790,6 |
| PDO-Ausführungszeit der Workbench | 368,0 | 195,8 | 877,8 | 697,9 |

- [x] P8as.92 · Den Ausführungsplan nach der JIT-Umstellung erneut messen und prüfen, ob sich die Auswertung der Veröffentlichungskontexte in der Aufgabenliste beschleunigen lässt. Persönliche und gemeinsame Auswahl sowie offene Veröffentlichungsvorgänge vergleichen.

## P8as.92 · Veröffentlichungskontexte der Aufgabenliste

Auf einer isolierten PostgreSQL-18-Kopie von Schema 13 mit Ticket 72 wurde das SQL aus `WorkInProgress::lists` von Workbench 0.29.76 mit zwei temporären Varianten verglichen. Zielsprache Deutsch, erste Seite mit bis zu 25 Aufgaben, ohne Suchfilter oder letzte Bearbeitungen. JIT war wie in P8as.91 lokal ausgeschaltet. Je Auswahl und Variante ein Warmlauf und sechs Messungen mit wechselnder Reihenfolge. Die Mediane umfassen Vorbereitung, Ausführung und Abruf über PDO.

| Auswahl | Offene Aufgaben | Original (ms) | A (ms) | B (ms) |
| --- | ---: | ---: | ---: | ---: |
| Persönlich ohne Bearbeitungen | 0 | 150,5 | 148,2 | 20,9 |
| Alle | 1 | 591,4 | 326,5 | 202,3 |
| Persönlich mit Bearbeitungen | 1 | 611,9 | 333,9 | 201,0 |

### Wo die Zeit bleibt

Der Originalplan für alle Benutzer wertete 528 Pläne für die Bearbeitungshistorie und zweimal je 527 abgeschlossene Pläne für die aktuellen Veröffentlichungen und die Freigabeprüfung aus. Bei der leeren Liste entfielen die beiden zusätzlichen Auswertungen. Allein `publication_keys` benötigte dort 139 ms.

- **A** nutzt die vorhandene gemeinsame Auswertung der Workflow-Zähler einschließlich `INDEXED_APPROVED_FOR_WORKFLOW`. Die Historie erhält nur die ausgewählten Läufe. Für den aktuellen Veröffentlichungsstand stehen weiterhin alle abgeschlossenen Läufe zur Verfügung. A benötigt keine Schemaänderung und spart bei den gefüllten Listen rund 45 %.
- **B** ergänzt A um die geprüften Kontexte aus Schema 9 und eine temporäre Tabelle für die im Plan gespeicherte Benutzer-ID mit Lauf-ID, Plan-Hash und Prüfsumme. Damit sank der Aufwand für `publication_keys` bei der leeren Liste auf 7 ms. Der einmalige Aufbau der zusätzlichen Tabelle einschließlich Index und Statistik dauerte separat gemessen 200 ms. Für einen dauerhaften Einsatz müsste die Datenbank die Zuordnung beim Anlegen eines Laufs mitführen. Die Messung berücksichtigt diese Schreibkosten nicht.

### Gegenprüfungen

Alle 54 gewerteten Listenabfragen lieferten je Auswahl identische Zeilen. Der zusätzliche Vergleich der sortierten Zwischenergebnisse einschließlich Duplikaten bestätigte 1.070 Schlüsselzuordnungen, 1.066 aktuelle Veröffentlichungen und 1.029 Freigaben. Die persönliche und die gemeinsame Liste mit Bearbeitungen enthielten jeweils 537 Aufgaben vor dem Offen-Filter.

Die Kopie enthielt 527 abgeschlossene und einen geschlossenen Lauf. Drei zusätzliche Läufe eines anderen Benutzers wurden in der Abfrage für `prepared`, `writing` und `interrupted` simuliert. Alle Varianten ordneten den drei betroffenen Aufgaben jeweils denselben offenen Lauf zu. Die persönliche Liste ohne Bearbeitungen blieb leer. Bei B ergaben eine fehlende Zuordnung, eine ungültige Prüfsumme, ein abweichender Plan-Hash und eine vollständig leere Zusatztabelle jeweils die Originalergebnisse für den Benutzer mit Bearbeitungen.

- [x] P8as.93 · Nach Freigabe A für die Aufgabenliste umsetzen. Den Rückfall für ältere Schemata, die Freigabeprüfung, offene Läufe und die Seiteninhalte isoliert prüfen. Den Tab-Wechsel im Browser nachmessen. B separat anhand von Lesegewinn, Schreibkosten und Upgrade-Aufwand bewerten.

## P8as.93 · Gemeinsame Auswertung der Veröffentlichungspläne

Workbench 0.29.77 verwendet für die Aufgabenliste und die Workflow-Zähler dieselbe SQL-Auswahl. Innerhalb einer Listenabfrage werden die Veröffentlichungskontexte einmal aufbereitet. Die Bearbeitungshistorie berücksichtigt die ausgewählten Läufe. Für den aktuellen Veröffentlichungsstand und die Freigabeprüfung stehen alle abgeschlossenen Läufe zur Verfügung. Beide Prüfungen verwenden dieselben aktuellen Veröffentlichungen. Einzelabfragen und Datenbankschema bleiben unverändert.

### Gegenprüfungen

Die 629 Prüfungen von `work-in-progress.php` umfassen unter anderem den simulierten Lesepfad von Schema 5, fehlende Verschiebungsnachweise sowie offene Veröffentlichungen. Ein vorbereiteter, laufender oder unterbrochener Vorgang blieb für den ursprünglichen Bearbeiter, den Vorbereiter und die gemeinsame Ansicht sichtbar. Eine unbeteiligte Person erhielt dadurch keine persönliche Aufgabe.

Auf der isolierten PostgreSQL-18-Kopie von Ticket 72 stimmten gegenüber `51900a3da` alle 514 französischen Aufgaben über sechs Seiten, die Begrenzung auf die letzte Seite und die erste Seite der 493 Treffer für `workbench` überein. Für die deutsche Auswahl wurden die Zwischenergebnisse auch mit drei simulierten offenen Läufen verglichen. Identisch waren 1.070 Schlüsselzuordnungen, 1.066 aktuelle Veröffentlichungen, 1.029 Freigaben und je nach Benutzerfilter 537 oder null Aufgaben vor der Einschränkung auf offene Vorgänge.

### Browsermessung

Chromium unter den Bedingungen aus P8as.91 mit den lokalen Ansichtsänderungen und getrennten Cache-Präfixen. Je Auswahl und Fassung ein Warmlauf und fünf gewertete Wechsel in wechselnder Reihenfolge. Alle 24 Wechsel von Findings zu In progress lieferten je Auswahl identische sichtbare Texte und 13 Zähler ohne Browserfehler.

| Median in ms | Persönlich, leer, bisher | Persönlich, leer, neu | Alle, eine Aufgabe, bisher | Alle, eine Aufgabe, neu |
| --- | ---: | ---: | ---: | ---: |
| Klick bis Darstellung | 365,6 | 371,3 | 877,6 | 589,4 |
| PHP insgesamt | 280,4 | 278,7 | 790,1 | 493,2 |
| PDO-Ausführungszeit der Workbench | 201,6 | 199,8 | 708,7 | 408,8 |

Die gemeinsame Ansicht war in allen fünf Messpaaren schneller. Der Median sank um 33 %. Bei der leeren Liste entfielen schon vorher die beiden zusätzlichen Auswertungen. Hier lag der Median um 5,7 ms höher.

- [x] P8as.94 · Variante B auf einer isolierten Kopie bewerten. Den zusätzlichen Lesegewinn gegenüber A den Schreibkosten je Veröffentlichung und dem Aufwand für das Nachtragen der Benutzerzuordnung gegenüberstellen. Vor einer Schemaänderung gesondert abstimmen.

## P8as.94 · Kosten der Benutzerzuordnung

Variante B lohnt sich für die Liste *In progress*. Auf einer isolierten PostgreSQL-18-Kopie von Ticket 72 sparte sie gegenüber A (`6d560a679`) pro Listenabfrage 121 bis 131 ms. Der Prototyp speicherte den Benutzer aus dem unveränderlichen Veröffentlichungsplan separat mit Lauf-ID, Plan-Hash und Prüfsumme. So konnte die Abfrage die vorhandenen Veröffentlichungskontexte nutzen, ohne jeden vollständigen Plan erneut zu lesen.

| Erste Seite, Median in ms | A | B |
| --- | ---: | ---: |
| Deutsch, persönlich leer | 142,7 | 20,2 |
| Deutsch, alle, eine Aufgabe | 361,4 | 230,9 |
| Deutsch, persönlich, eine Aufgabe | 355,2 | 234,3 |
| Französisch, alle, 25 Zeilen | 366,3 | 237,7 |

Gemessen wurde die Listenabfrage über PDO einschließlich Abruf der Zeilen bei deaktiviertem JIT. Nach einem Warmlauf folgten sechs Messpaare mit wechselnder Reihenfolge. Die Zeilen waren jeweils identisch. Auch die Zwischenergebnisse für drei Benutzerfilter mit und ohne drei simulierte offene Läufe stimmten überein. Bei 264 gelöschten und 264 verfälschten Zuordnungen lieferte der Rückgriff auf die Originalpläne dieselben deutschen Listen.

### Schreiben und Upgrade

- Für den Schreibvergleich wurde jeder achte der 528 nach Plangröße und ID sortierten Pläne unter neuer Lauf-ID eingefügt. Der bisherige Kontext-Trigger blieb aktiv. Mit zusätzlichem Trigger stieg der Median für 66 Pläne von 43,3 auf 60,4 ms, umgerechnet 0,26 ms mehr pro Plan. Das WAL-Volumen stieg um rund 17 KiB pro Durchgang. Die Transaktionen wurden anschließend zurückgerollt.
- Tabelle mit Fremdschlüssel und Primärschlüssel anlegen, 528 Zuordnungen nachtragen und Trigger einrichten dauerte im Median 186,6 ms. Die Tabelle belegte einschließlich Index 152 KiB, das Upgrade erzeugte rund 199 KiB WAL. Die Sperre SHARE ROW EXCLUSIVE erlaubt normale Lesezugriffe und blockiert Schreibzugriffe auf die Lauftabelle bis zum Transaktionsende.
- Beide Messungen umfassen sechs gewertete Durchgänge nach einem Warmlauf, ohne konkurrierende Zugriffe und ohne Commit. Wartezeit auf die Sperre, vollständiges Schema-Upgrade und sichtbare Browserzeit bleiben offen.

- [x] P8as.95 · Nach gesonderter Freigabe Variante B für Schema 14 umsetzen. Upgrade von Schema 13 und Neuinstallation isoliert prüfen, parallele Veröffentlichungen und Rückgriff auf Originalpläne testen und die Browserzeit mit P8as.93 vergleichen.

## P8as.95 · Schema 14 und Aufgabenliste im Browser

Workbench 0.29.78 nutzt Variante B für *In progress* und die gemeinsamen Tab-Zähler. Schema 14 speichert die Benutzerzuordnung je Veröffentlichung neben den Kontexten aus Schema 9. Die Abfrage prüft beide Zuordnungen zusammen und greift bei Abweichungen für den betroffenen Lauf auf den Plan zurück. Ohne die Tabellen bleibt Variante A aktiv.

Das explizite Upgrade einschließlich Vorprüfung von Schema 13 auf 14 benötigte auf der isolierten PostgreSQL-18-Kopie von Ticket 72 einmalig 225 ms ohne Konkurrenz. Die anschließende Katalogprüfung bestätigte Schema 14. Alle 528 Läufe erhielten eine Zuordnung. Der Vergleich mit 0.29.77 bestätigte alle 514 französischen Aufgaben auf sechs Seiten, die Begrenzung auf Seite sechs und die erste Seite der 493 Suchtreffer für `workbench`.

Die PostgreSQL-Integration prüft die Neuinstallation und Upgrades von Version 2 bis 13. Ein konkurrierender Schreibzugriff erzwang einen Sperrtimeout. Das vorherige Schema blieb prüfbar, der erneute Versuch erfasste den inzwischen bestätigten Plan. Auch bei fehlenden oder beschädigten Zuordnungen blieben persönliche Aufgaben und Zähler korrekt.

### Browsermessung

Chromium wie in P8as.93 mit getrennten Cache-Präfixen und lokalen Ansichtsänderungen. Beide Abfragen liefen auf derselben auf Schema 14 aktualisierten Testkopie. Je Auswahl und Fassung ein Warmlauf und fünf gewertete Wechsel in wechselnder Reihenfolge. Alle 24 Wechsel von Findings zu In progress lieferten je Auswahl identische sichtbare Texte und 13 Zähler ohne Browserfehler.

| Median in ms | Persönlich, leer, A | Persönlich, leer, B | Alle, eine Aufgabe, A | Alle, eine Aufgabe, B |
| --- | ---: | ---: | ---: | ---: |
| Klick bis Darstellung | 372,4 | 239,6 | 576,1 | 425,4 |
| PHP insgesamt | 279,7 | 141,8 | 494,2 | 350,2 |
| PDO-Ausführungszeit der Workbench | 197,3 | 61,0 | 411,1 | 269,4 |

Der Median sank bei der leeren Liste um 36 % und bei der gemeinsamen Liste um 26 %. Bei der leeren Liste war einer von fünf Wechseln mit B langsamer. Die Zeiten erfassen den Tabwechsel nach dem Laden von Findings.

- [x] P8as.96 · Nach gesonderter Freigabe die Entwicklungsdatenbank in einer Schreibpause von Schema 13 auf 14 aktualisieren. Vorher und nachher Katalog, Findings und Veröffentlichungen vergleichen, Quellcode-Nachweise erneuern und Zähler prüfen.

## P8as.96 · Schema 14 in der Entwicklungsdatenbank

Die Vorprüfung ergab keine konkurrierenden Schreibsperren und keine offenen Veröffentlichungsläufe. Das freigegebene Upgrade von `buergerfrs / current_generation_v2` mit `translation-workbench:upgrade-scan-schema --apply` ist abgeschlossen. Die Katalogprüfung bestätigte Schema 14.

- Generation und Scan `d095067b-b16a-4c06-bbd1-73613f47e6ef` blieben gleich. Die Prüfsummen über alle 49.000 Findings (23.139 aktiv) und 528 Veröffentlichungsläufe stimmen mit dem Stand vor dem Upgrade überein.
- Alle 528 Benutzerzuordnungen stimmen mit den Originalplänen überein. Plan-Hashes und Prüfsummen der Zuordnungen sind gültig.
- `translation-workbench:renew-source-evidence` schloss Ticket 73 ab. Wie bei Ticket 72 entsprechen die gespeicherten Nachweise für alle 627 Dateigruppen der direkten Quellcodeprüfung.
- Für Deutsch blieben alle 13 Tab-Zähler bei jeder der drei Auswahlen gleich. *In progress* zeigt eine gemeinsame Aufgabe, eine Aufgabe beim geprüften Benutzer und keine beim leeren Benutzerfilter. *Findings* zeigt 20.241 Einträge, *Source issues* steht auf null.

- [x] P8as.97 · Auf einer isolierten Kopie mit Schema 14 die Tab-Zähler mit kaltem und warmem Cache gegen die P8-Ziele von 1.000 und 100 ms prüfen.

## P8as.97 · Tab-Zähler mit Schema 14

Alle 60 gewerteten Aufrufe von `GenerationEditor::tabCounts` blieben unter den P8-Zielen von 1.000 ms bei leerem und 100 ms bei gefülltem Anwendungscache. Alle 13 Zähler stimmten einschließlich der Aufwärmläufe bei allen 66 Aufrufen mit den Vergleichswerten der jeweiligen Auswahl aus P8as.96 überein.

| Auswahl für Deutsch | Leer, Median (ms) | Leer, Maximum (ms) | Gefüllt, Median (ms) | Gefüllt, Maximum (ms) |
| --- | ---: | ---: | ---: | ---: |
| Alle, eine Aufgabe | 578,6 | 695,5 | 61,7 | 68,5 |
| Persönlich, eine Aufgabe | 594,1 | 693,9 | 63,9 | 71,7 |
| Persönlich, keine Aufgabe | 525,4 | 625,5 | 62,6 | 77,8 |

Workbench 0.29.78 auf einer isolierten PostgreSQL-18-Kopie mit Schema 14 und Ticket 73. Pro Auswahl ein Aufwärmpaar und zehn gewertete Paare in rotierender Reihenfolge. Jeder Aufruf lief in einem eigenen PHP-Prozess. Jedes Paar begann mit einem eigenen leeren Bereich im Laravel-Datenbankcache. Laravel bestätigte für Pfadliste, Tab-Zähler und Quellcode-Probleme jeweils den ersten Fehlzugriff und den anschließenden Treffer.

Die dauerhaften Quellcode-Nachweise, PostgreSQL-Puffer und der Dateisystem-Cache blieben erhalten. Die Zeiten umfassen die Berechnung oder den Abruf aller Zähler ohne Anwendungsstart, HTTP, Livewire und Browserdarstellung.

- [x] P8as.98 · Den Tab *Published* auf einer isolierten Kopie erneut messen. In P8as.87 dauerte der Wechsel 631 ms. SQL, PHP und Browser getrennt betrachten und den größten Zeitanteil vor einer Änderung eingrenzen.

## P8as.98 · Zeitanteile im Tab Published

Der Wechsel von *Publication* zu *Published* dauerte im Median 649,8 ms (623,6 bis 663,0 ms). In `PublishedWorklist::page` ermitteln die Trefferzählung und der Seitenabruf jeweils aus den vollständigen Plänen die letzte Veröffentlichung je Ziel. Zusammen beanspruchten sie im Median 92,2 % der gemessenen PDO-Zeit.

| Messbereich | Median in ms |
| --- | ---: |
| PHP insgesamt | 485,9 |
| Davon PDO-Ausführung auf der Workbench-Verbindung | 349,1 |
| Davon Trefferzählung | 159,8 |
| Davon Abruf der ersten 25 Zeilen | 162,0 |
| PHP ohne gemessene PDO-Ausführung | 137,6 |
| Antwortende bis Darstellung | 135,8 |

Die Mediane wurden je Messbereich einzeln berechnet. Die Browserzeit umfasst auch die Anforderung und Übertragung der Antwort (1.324 kB unkomprimiert). Der Messaufbau entspricht P8as.87 mit Workbench 0.29.78 und den lokalen Ansichtsänderungen auf einer isolierten PostgreSQL-18-Kopie mit Schema 14 und Ticket 73. Jeder neue Chromium-Kontext startete auf Findings und wechselte über Publication zu Published. Nach einem Warmlauf folgten sechs gewertete Durchgänge. Alle sieben zeigten dieselben 25 Zeilen, denselben sichtbaren Text und dieselben 13 Zähler bei 1.066 Veröffentlichungen, ohne HTTP- oder JavaScript-Fehler.

### Vergleich der beiden SQL-Abfragen

Eine temporäre Kopie von `PublishedWorklist` verwendete für beide Abfragen `CURRENT_WITH_VERIFIED_CONTEXTS` statt `CURRENT_PUBLICATIONS`. Gemessen wurde nur die PDO-Ausführung der beiden Statements für Seite eins mit 25 Zeilen, ohne Livewire und Browser. Nach einem Warmpaar folgten acht Paare mit wechselnder Reihenfolge in derselben schreibgeschützten Transaktion.

| Median in ms | Vollständige Pläne | Geprüfte Kontexte |
| --- | ---: | ---: |
| Trefferzählung | 136,1 | 7,4 |
| Seitenabruf | 142,5 | 14,5 |
| Summe je Durchgang | 277,3 | 21,8 |

Die SQL-Zeit sank um 92 %. Gesamtzahl, Seitenzahl und vollständige Zeilen einschließlich Reihenfolge stimmten überein. 16 weitere Vergleiche deckten alle 1.066 Einträge auf elf Seiten, eine zu hohe Seitenzahl, Textsuche, leere Trefferliste und zwei Sprachfilter mit anderer Sortierung ab. Die Browserwirkung der Alternative ist offen.

- [x] P8as.99 · Nach Freigabe die geprüften Kontexte für Trefferzahl und Seitenabruf in Published verwenden. Den bisherigen Weg für ältere Schemata und fehlende Tabellen erhalten, den Rückgriff bei ungültigen Kontexten testen und den Tabwechsel erneut in Chromium messen.

## P8as.99 · Geprüfte Veröffentlichungskontexte in Published

Workbench 0.29.79 verwendet in `PublishedWorklist::page` dieselbe geprüfte Datenquelle für die Trefferzahl und den Seitenabruf. Ab Schema 9 mit verfügbarer Kontexttabelle liest die Workbench die gespeicherten Kontexte. Für fehlende oder ungültige Einträge liest sie den vollständigen Plan des jeweiligen Laufs. Bei älteren Schemata oder fehlender Tabelle bleibt die bisherige Abfrage aktiv.

Die PostgreSQL-Integration prüft beide Abfragen, Schema 8, eine nicht verfügbare Tabelle und sieben Fälle mit fehlenden oder beschädigten Kontexten. Der direkte Vergleich mit 0.29.78 auf der isolierten PostgreSQL-18-Kopie von Ticket 73 bestätigte die erste Seite und alle 16 weiteren Fälle aus P8as.98 einschließlich aller 1.066 Einträge auf elf Seiten.

### Browservergleich

Chromium wie in P8as.98 mit den lokalen Ansichtsänderungen und getrennten Cache-Präfixen. Auf ein Warmpaar folgten sechs Messpaare mit wechselnder Reihenfolge. Alle 14 Wechsel von Publication zu Published zeigten die gleichen 25 Zeilen, identische sichtbare Texte und 13 übereinstimmende Zähler ohne HTTP- oder JavaScript-Fehler.

| Median in ms | 0.29.78 | 0.29.79 |
| --- | ---: | ---: |
| Klick bis Darstellung | 634,9 | 356,7 |
| PHP insgesamt | 468,5 | 185,8 |
| PDO-Ausführung auf der Workbench-Verbindung | 344,1 | 55,0 |
| Trefferzählung | 156,5 | 13,3 |
| Abruf der ersten 25 Zeilen | 161,9 | 16,7 |
| Antwortende bis Darstellung | 142,1 | 148,8 |

Der Tabwechsel war in allen sechs Messpaaren schneller. Der Median sank um 44 %. Die unkomprimierte Antwort blieb mit 1.323.640 Bytes gleich groß.

- [x] P8as.100 · Den Tab Translations auf Schema 14 erneut messen. In P8as.87 dauerte der Wechsel 560 ms. Die teuersten Abfragen ermitteln und prüfen, ob sie ebenfalls vollständige Veröffentlichungspläne lesen.

## P8as.100 · Veröffentlichungspläne im Tab Translations

`GenerationEditor::translationTasks` ermittelt Trefferzahl und Seiteninhalt gemeinsam. Diese Abfrage beanspruchte im Median 93,4 % der gemessenen PDO-Zeit. Über `translationProgress` und `ReviewWorklist::INDEXED_PROGRESSED` prüft sie auch, ob eine freigegebene Revision aktuell veröffentlicht ist. Dazu liest sie die vollständigen Veröffentlichungspläne. Der Ausführungsplan zeigte 527 Durchläufe für die Aufbereitung der Pläne.

Eine temporäre Kopie von `GenerationEditor` verwendete für diese Prüfung `PublishedWorklist::CURRENT_WITH_VERIFIED_CONTEXTS` mit `ReviewWorklist::INDEXED_APPROVED_FOR_WORKFLOW`. Die Prüfung ausstehender Einreichungen blieb gleich. Der Anwendungscode wurde nicht geändert.

### Browservergleich

Workbench 0.29.79 auf Stand `ac921cee7` mit lokalen Ansichtsänderungen, isolierter PostgreSQL-18-Kopie, Schema 14 und Ticket 73. Wie in P8as.99 getrennte Cache-Präfixe, ein Warmpaar und sechs Messpaare mit wechselnder Reihenfolge. Jeder neue Chromium-Kontext startete auf Findings und wechselte über In progress zu Translations. Alle 14 Wechsel zu Translations zeigten dieselben 25 Zeilen, identische sichtbare Texte und 13 übereinstimmende Zähler ohne HTTP- oder JavaScript-Fehler.

| Median in ms | Vollständige Pläne | Geprüfte Kontexte |
| --- | ---: | ---: |
| Klick bis Darstellung | 555,6 | 411,8 |
| PHP insgesamt | 442,1 | 296,9 |
| PDO-Ausführung auf der Workbench-Verbindung | 343,8 | 199,2 |
| Trefferzahl und Seiteninhalt | 321,2 | 176,0 |
| Sprachen der sichtbaren Schlüssel | 0,4 | 0,4 |
| Antwortende bis Darstellung | 95,8 | 105,4 |

Mit geprüften Kontexten war der Wechsel in allen sechs Messpaaren schneller. Der Median sank um 26 %. Die Antwortgröße blieb bei 1.013.372 Bytes. Die Listenabfrage bleibt der größte gemessene Einzelposten.

### Ergebnisvergleich

In einer schreibgeschützten Transaktion sank die reine PDO-Ausführungszeit der Listenabfrage für Seite eins mit 25 Einträgen von 294,7 auf 153,9 ms (Median aus acht Messpaaren nach einem Warmpaar). Trefferzahl, aktuelle Seite und vollständige Zeilen einschließlich Sprachzuordnungen und Reihenfolge waren identisch. 14 weitere Vergleiche prüften alle 618 Schlüssel über sieben Seiten, eine zu hohe Seitenzahl, Textsuche, leere Trefferliste, Schlüssel-ID, Groß- und Kleinschreibung mit Ganzwortsuche sowie Sortierung nach Name und Fundstellenzahl.

- [x] P8as.101 · Nach Freigabe die geprüften Veröffentlichungskontexte in Translations verwenden. Auch den gemeinsamen Aufrufer `workflowQueueCounts` prüfen. Ältere Schemata, fehlende oder beschädigte Kontexte und die Übereinstimmung von Liste und Zählern absichern. Browservergleich wiederholen.

## P8as.101 · Geprüfte Veröffentlichungskontexte in Translations

Workbench 0.29.80 nutzt für die Aufgabenliste und den Translations-Zähler in `workflowQueueCounts` dieselbe Fortschrittsabfrage. `ReviewWorklist::progressed` prüft Freigaben mit den gespeicherten Veröffentlichungskontexten. Bei unvollständigen oder ungültigen Daten liest die Abfrage den Originalplan des betroffenen Laufs. Vor Schema 9 oder ohne Kontexttabelle bleibt die bisherige Abfrage aktiv. Die Auswahl der Nachweise für verschobene Fundstellen bleibt davon unabhängig.

Die PostgreSQL-Integration vergleicht Liste, Workflow-Zähler und Tab-Zähler mit gültigen Kontexten, Schema 8, fehlender Tabelle sowie sieben Fällen fehlender oder beschädigter Einträge. Auf der isolierten PostgreSQL-18-Kopie von Ticket 73 bestätigte der Vergleich mit 0.29.79 alle 618 Schlüssel über sieben Seiten, die weiteren Filter-, Sortier- und Seitenfälle aus P8as.100 und den Workflow-Zähler.

### Browservergleich

Chromium wie in P8as.100 mit getrennten Caches und den lokalen Ansichtsänderungen. Ein Warmpaar und sechs Messpaare mit wechselnder Reihenfolge. Alle 14 Wechsel von In progress zu Translations zeigten dieselben 25 Zeilen, identische sichtbare Texte und 13 übereinstimmende Zähler ohne HTTP- oder JavaScript-Fehler.

| Median in ms | 0.29.79 | 0.29.80 |
| --- | ---: | ---: |
| Klick bis Darstellung | 556,5 | 419,7 |
| PHP insgesamt | 432,2 | 308,2 |
| PDO-Ausführung auf der Workbench-Verbindung | 331,8 | 201,7 |
| Trefferzahl und Seiteninhalt | 309,3 | 178,5 |
| Antwortende bis Darstellung | 111,4 | 100,3 |

Der Wechsel war in allen sechs Messpaaren schneller. Der Median sank um 25 %. Fünf der sechs neuen Messwerte lagen unter 500 ms, der langsamste bei 537 ms.

### Scan-Bestätigung

Beide Fassungen lasen denselben aktuellen Quellcode. In `GenerationEditor.php` stimmen die Aufrufe für #48928 und #48929 weiterhin mit den gespeicherten Zeilen 1694 und 1746 überein. Die Bestätigungen enthalten noch die bisherige Dateiprüfsumme. Gegenüber P8as.100 stehen daher zwei weitere Findings offen und zwei weniger unter Completed. Source issues bleibt bei null.

- [x] P8as.102 · Nach dem nächsten gespeicherten regulären Scan die neuen Bestätigungen für #48928 und #48929 sowie Findings, Completed und Source issues prüfen.

## P8as.102 · Scan-Bestätigung für GenerationEditor

Der gespeicherte reguläre Scan `413a6401-c8cb-44fb-bc66-8fdf8d721479` bestätigte #48928 in Zeile 1694 und #48929 in Zeile 1746 von `GenerationEditor.php`. Beide Fundstellen sind weiterhin aktiv und mit Schlüssel #1956 verknüpft. Bei beiden stimmen der erfasste Aufruf und die bestätigte Dateiprüfsumme mit dem aktuellen Quellcode überein. Die deutsche Completed-Liste lieferte je ID genau den erwarteten Eintrag. Der Scan legte keine neuen Findings an.

| Tab | Vor dem Scan | Nach dem Scan |
| --- | ---: | ---: |
| Findings | 20.243 | 20.241 |
| Completed | 2.896 | 2.898 |
| Source issues | 0 | 0 |

Alle übrigen Tab-Zähler der deutschen Vergleichsansicht blieben gegenüber P8as.101 gleich. Ticket 74 ist abgeschlossen. Die gespeicherten Nachweise aller 627 Dateigruppen stimmen mit der direkten Quellcodeprüfung überein.

- [x] P8as.103 · Auf einer isolierten Kopie des neuen Scans die Browsermessung aus P8as.87 für alle Tabs wiederholen. Die Verbesserungen bei In progress, Published und Translations im Gesamtlauf prüfen und den nächsten Engpass bestimmen.

## P8as.103 · Gesamtmessung mit Schema 14

Die Summe der elf Wechsel pro Durchgang sank im Median von 4.910 auf 4.138 ms (−15,7 %). Die größten Gewinne zeigen In progress (−470 ms), Published (−295 ms) und Translations (−148 ms). Die summierte PDO-Zeit sank im Median von 2.268 auf 1.504 ms. Der Vergleich mit P8as.87 umfasst verschiedene Versionen und Scans. Er isoliert die Wirkung einzelner Änderungen nicht.

Workbench 0.29.80 auf `d91455bde` einschließlich lokaler Ansichtsänderungen, isolierte PostgreSQL-18-Kopie mit Ticket 74 und Scan `413a6401-c8cb-44fb-bc66-8fdf8d721479`. Gleicher Ablauf wie bei P8as.87 mit einem Warmlauf und fünf gewerteten Durchgängen in Chromium. Alle 66 Wechsel lieferten je eine Livewire-Antwort und ein sichtbares Panel ohne HTTP- oder JavaScript-Fehler. Die 13 Zähler entsprechen P8as.87. Die Textprüfsummen je Tab blieben in den fünf Messungen gleich.

Vom Navigationsbeginn bis zur Livewire-Initialisierung vergingen 661 ms, bis zu den Zählern 786 ms. Die Tabelle zeigt Mediane je Spalte. Gesamt reicht vom Klick bis zum zweiten Animationsframe nach dem Update. PHP enthält die PDO-Zeit der Workbench-Verbindung.

| Tab | Zähler | P8as.87 (ms) | Gesamt (ms) | PHP (ms) | PDO (ms) | PDO-Aufrufe | Antwort (kB) | Ab Antwortende (ms) |
| --- | ---: | ---: | ---: | ---: | ---: | ---: | ---: | ---: |
| In progress | 0 | 690 | 220 | 136 | 62 | 11 | 600 | 57 |
| Translations | 618 | 560 | 412 | 305 | 201 | 12 | 1013 | 90 |
| Review | 0 | 186 | 194 | 112 | 37 | 11 | 589 | 62 |
| Publication | 0 | 321 | 296 | 228 | 154 | 11 | 582 | 51 |
| Published | 1066 | 631 | 336 | 188 | 57 | 12 | 1324 | 122 |
| Source code replacement | 3 | 460 | 524 | 420 | 295 | 26 | 715 | 68 |
| Source issues | 0 | 206 | 207 | 124 | 29 | 10 | 606 | 71 |
| Completed | 2898 | 512 | 606 | 448 | 280 | 21 | 1321 | 123 |
| Source usage | 59 | 252 | 234 | 122 | 30 | 10 | 844 | 75 |
| Translation files | 28 | 547 | 544 | 416 | 158 | 12 | 1284 | 112 |
| Findings | 20241 | 543 | 546 | 387 | 209 | 21 | 1403 | 124 |

Completed stieg um 94 ms, Source code replacement um 64 ms. Die PDO-Zeit stieg dort von 199 auf 280 bzw. von 218 auf 295 ms. In drei separaten Diagnosedurchgängen mit Aufrufprotokoll waren dieselben zwei Abfragen im Pfad `GenerationEditor::sourceCompletionForRows` am teuersten. `confirmedIdsInScans` benötigte im Median 112 bzw. 109 ms, `readWorkflowStates` 93 bzw. 81 ms. Diese Zeiten zeigen, wo sich eine Plananalyse lohnt. Die Ursache des Anstiegs bleibt offen.

- [x] P8as.104 · Für Completed und Source code replacement die Eingabemengen und PostgreSQL-Ausführungspläne von `confirmedIdsInScans` und `readWorkflowStates` auf der isolierten Kopie vergleichen. Prüfen, welcher Aufwand von der Anzahl der Scans oder Kandidaten abhängt.

## P8as.104 · Scanblöcke und Workflow-Zustände

Auf Stand `f0d713dde` mit lokalen Ansichtsänderungen lief derselbe Chromium-Ablauf wie in P8as.103 gegen eine eigene PostgreSQL-18-Kopie von Ticket 74. Completed und Source code replacement übergaben trotz unterschiedlicher Tab-Zähler dieselben 2.901 Kandidaten aus 627 Dateien und dieselben acht Scan-IDs. Beide prüften danach je einen Vertreter für 514 Schlüssel mit 1.066 Publikationszeilen. Die Tabellen zeigen Mediane in ms aus fünf Ausführungen nach Warmlauf mit `EXPLAIN (ANALYZE, BUFFERS, TIMING OFF)`. Die Teilmengen sind jeweils die ersten Einträge der erfassten Parameter. Bei den Workflow-Zuständen blieb die Publikationsmenge vollständig.

| confirmedIdsInScans · Completed | 1 Scan | 2 Scans | 4 Scans | 8 Scans |
| --- | ---: | ---: | ---: | ---: |
| 1 Kandidat | 1,75 | 3,20 | 6,55 | 6,20 |
| 25 Kandidaten | 1,65 | 3,41 | 6,93 | 6,84 |
| 2.901 Kandidaten | 8,27 | 14,42 | 23,50 | 24,50 |

Von 2.641 abgeschlossenen Läufen reichte der erste Achterblock. Vier Läufe waren reguläre Scans, vier reine Verschiebungsbestätigungen. PostgreSQL entfaltete vier Inventare mit jeweils 2.100 Einträgen und prüfte den Index der Scan-Findings 11.538-mal. Der jüngste Scan allein lieferte dieselben 2.901 IDs. Bei sechs zusätzlichen PDO-Messungen in wechselnder Reihenfolge sank der Median einschließlich Abruf von 27,4 auf 11,3 ms. Der ältere Suchpfad wurde hier nie benötigt. Wie teuer er bei fehlenden Bestätigungen wird, bleibt offen.

| readWorkflowStates | 1 Schlüssel | 25 Schlüssel | 514 Schlüssel |
| --- | ---: | ---: | ---: |
| Completed | 1,02 | 13,77 | 83,04 |
| Source code replacement | 1,05 | 13,54 | 82,98 |

Bei 514 Schlüsseln kamen jeweils 1.031 Zustandszeilen zurück. Im Completed-Plan verwarf der Join für die Reviews 548.435 Kombinationen. Die rekursive Prüfung untersuchte 5.755 Verknüpfungen mit Vorgängern. Der jeweilige Zeitanteil ist noch offen.

Im Browserdurchgang dauerte die Scan-Abfrage 32 ms bei Completed und 49 ms bei Source code replacement. Die 112 bzw. 109 ms aus P8as.103 ließen sich nicht reproduzieren. Die frühere Verlangsamung lässt sich damit nicht allein durch die Länge der Historie erklären.

- [x] P8as.105 · Auf der isolierten Kopie die Kosten von Review-Join und rekursiver Prüfung in readWorkflowStates getrennt messen. Eine Abfragevariante am teuersten Teil mit vollständigem Zeilenvergleich für beide Tabs prüfen.

## P8as.105 · Review-Join und rekursive Prüfung

Auf einer isolierten PostgreSQL-18-Kopie von Ticket 74 wurden die in P8as.104 erfassten SELECTs und Bindungen beider Tabs schreibgeschützt wiederholt. Stand `e4233192c`, Schema 14. Alle Zeiten sind PDO-Mediane einschließlich Abruf in ms nach einem Warmlauf und acht Messungen mit wechselnder Reihenfolge. Die Varianten blieben außerhalb des Produktcodes.

Die separat bis zur jeweiligen Stufe ausgeführten Abfragen mit abschließendem `count(*)` benötigten für Source code replacement und Completed kumulativ 6,88 und 7,99 ms für 514 aktive Schlüssel, 17,99 und 19,20 ms bis zu 1.031 Reviews sowie 76,68 und 75,59 ms bis zu 516 aufgelösten Review-Kontexten. Die letzte Stufe einschließlich Gruppierung und rekursiver Prüfung trägt damit den größten Anteil. Die Teilabfragen können andere Pläne als die Gesamtabfrage verwenden.

| Vollständige Abfrage für 514 Schlüssel | Source code replacement | Completed |
| --- | ---: | ---: |
| Ausgangsstand | 81,51 | 84,07 |
| Aktive Schlüssel vor der Review-Suche mit skalaren Slots verknüpfen | 72,37 | 73,56 |
| Finding-Daten im rekursiven Durchlauf wiederverwenden | 73,06 | 75,94 |
| Beide Änderungen | 63,34 | 65,87 |

- Eine materialisierte Auswahl der skalaren Slots allein ließ die 548.435 verworfenen Kombinationen bestehen. Erst der materialisierte Join von `active_links` und skalaren Slots vor der lateralen Review-Suche verwendete im untersuchten Plan einen Hash Join und vermied diese Kombinationen.
- `usage_walk` führt Status, Stilllegungszeit und -grund sowie die Quellfelder der bereits gelesenen Findings mit. Damit können die Vorgänger-, Entfernungs- und Aktivitätsprüfungen diese Daten direkt verwenden. Die kombinierte Variante reduzierte die Puffertreffer im Plan von Source code replacement von 139.635 auf 99.390. Beide Pläne schrieben keine temporären Blöcke.
- Alle 1.031 geordneten Ergebniszeilen je Tab stimmten in sämtlichen Spalten mit dem jeweiligen Ausgangsstand überein. Das galt auch beim Vergleich der kombinierten Variante mit den ersten 1, 25 und 100 Schlüsseln je Tab (2, 50 und 203 Ergebniszeilen). Die Publikationsmenge blieb unverändert. Andere Datenstände und weitere Nutzer der gemeinsamen SQL-Bausteine sind noch ungeprüft.

Bei 1 und 25 Schlüsseln lagen die Mediane beider Varianten unter 5 bzw. 18 ms. Bei den ersten 100 Schlüsseln dauerte bereits der Ausgangsstand 164,91 bzw. 168,69 ms, die Kombination 163,68 bzw. 165,86 ms. Weshalb diese Teilmenge länger braucht als alle 514 Schlüssel, ist offen.

- [x] P8as.106 · Vor einer Übernahme die Pläne für 25, 100 und 514 Schlüssel vergleichen. Den teuren Schritt bei 100 Schlüsseln lokalisieren und mit weiteren gleich großen Teilmengen prüfen, ob der Aufwand an der Auswahl oder am Ausführungsplan liegt.

## P8as.106 · Wiederholter Review-Join bei 100 Schlüsseln

Alle fünf disjunkten 100er-Gruppen zeigten in beiden Tabs dasselbe Problem. PostgreSQL wählte für den letzten Join mit den Freigaben einen Nested Loop. Bei der ersten Gruppe schätzte der Plan eine äußere Zeile und erhielt 203. Der innere Join zwischen Reviews, aufgelösten Kontexten und aktiven Verwendungen lief dadurch 203-mal, in den übrigen Gruppen je 200-mal. Die rekursive Auflösung selbst war bereits materialisiert. Wiederholt wurde die Verknüpfung ihrer Ergebnisse.

Bei 25 Schlüsseln lief der innere Join 50-mal über kleinere Mengen. Bei 514 Schlüsseln verwendete der äußere Hash Join die Freigaben einmal für 1.031 Zeilen. Die Auswahl beeinflusst die Dauer innerhalb der Gruppen. Den Sprung gegenüber der Gesamtmenge erklärt der wiederholte Join.

### Vergleich auf Ticket 74

Isolierte PostgreSQL-18-Kopie, Schema 14, Stand `ac4a9798e`. Die SELECTs aus P8as.104 liefen in einer schreibgeschützten Transaktion mit unveränderten Publikationsdaten. Die Gruppen enthalten die ersten 25, die ersten 500 in fünf aufeinanderfolgenden Blöcken oder alle 514 Schlüssel in der erfassten Reihenfolge. PDO-Mediane einschließlich Abruf in ms aus sechs Messungen nach Warmlauf mit wechselnder Reihenfolge. Die Spannen zeigen das Minimum und Maximum der fünf Gruppenmediane. Separate Pläne mit EXPLAIN ANALYZE gingen nicht in die Mediane ein.

| Tab | Schlüssel | Ausgangsstand | approved materialisiert | Zusätzlich beide Änderungen aus P8as.105 |
| --- | ---: | ---: | ---: | ---: |
| Source code replacement | 25 | 16,80 | 8,80 | 7,72 |
| Source code replacement | 100 | 118,17–163,40 | 11,15–25,04 | 9,42–21,94 |
| Source code replacement | 514 | 72,82 | 72,87 | 62,67 |
| Completed | 25 | 17,55 | 9,73 | 8,64 |
| Completed | 100 | 119,03–169,33 | 11,72–26,52 | 10,58–23,47 |
| Completed | 514 | 71,42 | 72,06 | 63,65 |

Mit `approved AS MATERIALIZED` berechnet PostgreSQL die Freigaben einmal pro Statement. Der äußere Join kann weiterhin mehrfach die fertigen Revisions-IDs lesen. Alle 14 Vergleiche je Variante bestätigten sämtliche Spalten und die Reihenfolge. Die Kombination aus P8as.105 allein lag in einem separaten Durchgang bei 20–37 ms für die 100er-Gruppen, gegenüber rund 164–166 ms für die erste Gruppe in P8as.105. Auf die damalige Planwahl ist daher kein Verlass.

Die kleine Änderung an `approved` lässt sich auf den untersuchten Pfad in `readWorkflowStates` begrenzen. Die Änderungen an den gemeinsamen Review-Bausteinen aus P8as.105 benötigen eine eigene Prüfung. Die Messung betrifft SQL und PDO, die Browserwirkung ist offen.

- [x] P8as.107 · Nach Abstimmung die Materialisierung von approved im untersuchten Findings-Pfad von readWorkflowStates umsetzen. Pending- und weitere Review-Pfade unverändert lassen. Ergebnisse und Plan auf isoliertem PostgreSQL prüfen und die Browserzeiten für beide Tabs vergleichen.

## P8as.107 · Freigaben einmal pro Abfrage

Workbench 0.29.81 setzt in `GenerationEditor::readWorkflowStates` für die indizierte Findings-Abfrage mit Publikationssnapshot und ohne Pending `approved AS MATERIALIZED`. Die übrigen Pfade behalten ihren bisherigen SQL-Text. Die weitergehenden Varianten aus P8as.105 bleiben offen.

### Abnahme auf Ticket 74

Isolierte PostgreSQL-18-Kopie, Schema 14. Ausgangsstand `6b5480aca` und geänderte Klasse auf demselben lokalen Dateistand mit identischen Ansichten. Die in Chromium erfassten Statements unterschieden sich nur durch die Materialisierung. Für beide Tabs wurden je 25 Schlüssel, fünf disjunkte 100er-Gruppen, die aktuellen 513 Schlüssel und die 514 aus P8as.106 geprüft. Bei allen 16 Vergleichen waren sämtliche Ergebniszeilen einschließlich Reihenfolge identisch. EXPLAIN ANALYZE zeigte jeweils einen Durchlauf von `CTE approved`.

| PDO-Mediane in ms | Source code replacement vorher | Nachher | Completed vorher | Nachher |
| --- | ---: | ---: | ---: | ---: |
| 25 Schlüssel | 15,80 | 8,31 | 17,89 | 9,77 |
| 100 Schlüssel, Spanne der fünf Mediane | 117,06–159,62 | 10,85–24,46 | 118,51–167,91 | 11,98–27,36 |
| 513 Schlüssel | 76,77 | 76,12 | 80,92 | 80,09 |
| 514 Schlüssel | 77,71 | 76,62 | 80,42 | 80,11 |

Je sechs Messungen nach Warmlauf mit wechselnder Reihenfolge. Im Browser wechselte jeder neue Chromium-Kontext von Findings zu Source code replacement und dann zu Completed. Alle 28 Wechsel einschließlich Warmlauf zeigten ein sichtbares Panel mit je einer Livewire-Antwort ohne HTTP- oder JavaScript-Fehler. Die 13 Zähler und die Paneltexte je Tab stimmten in den gewerteten Läufen überein.

Die Browsermediane stiegen von 537 auf 543 ms und von 591 auf 600 ms. Die Änderungen liegen innerhalb der Streuung. Bei den aktuell 513 Schlüsseln ist kein Geschwindigkeitsgewinn im Browser belegt. Der Vorteil liegt in der Vermeidung des wiederholten Review-Joins bei Teilmengen.

Die beiden eingefügten Zeilen in GenerationEditor.php verschieben #48928 und #48929 von 1694 und 1746 auf 1696 und 1748. Die gespeicherten Dateihashes passen nicht mehr. Deshalb zeigen beide Varianten vor dem nächsten Scan 2 Source issues, 5 Source code replacement und 2.896 Completed.

- [x] P8as.108 · Nach dem nächsten regulären Run new scan die neuen Positionen, Dateihashes und den Abschluss von #48928 und #48929 sowie die Tab-Zähler prüfen.

## P8as.108 · Scanbestätigung über Nachfolger

Der reguläre Scan `fb2511ed-9186-426c-9543-79664a62f050` hat auf Schema 14 neun aktive Nachfolger in `GenerationEditor.php` angelegt. Für alle neun Paare stimmen Verschiebungsnachweis, Aufruf, Zeile und Spalte mit dem Quellcode überein. Die beiden in P8as.107 beobachteten Findings sind über ihre Nachfolger abgeschlossen.

| Vorgänger (obsolete) | Nachfolger (aktiv) | Zeile vorher | Zeile danach | Spalte | Schlüssel |
| --- | --- | ---: | ---: | ---: | --- |
| #48928 | #49002 | 1694 | 1696 | 40 | #1956 |
| #48929 | #49003 | 1746 | 1748 | 48 | #1956 |

Für beide Nachfolger stimmen die Dateiprüfsumme und die Bestätigung durch den letzten Scan. Die deutsche Completed-Liste lieferte pro Nachfolger genau den erwarteten Treffer und für die Vorgänger keinen. Ticket 75 ist abgeschlossen. Die gespeicherten Nachweise aller 627 Dateigruppen stimmen mit der direkten Quellcodeprüfung überein.

| Tab | Vor dem Scan | Nach dem Scan |
| --- | ---: | ---: |
| Findings | 20.243 | 20.241 |
| Source code replacement | 5 | 3 |
| Source issues | 2 | 0 |
| Completed | 2.896 | 2.898 |

Alle übrigen Zähler der deutschen Vergleichsansicht blieben gegenüber P8as.107 gleich.

- [x] P8as.109 · Auf einer isolierten Kopie von Ticket 75 die beiden weitergehenden SQL-Varianten aus P8as.105 einzeln und gemeinsam gegen Workbench 0.29.81 messen. Die vollständigen Ergebnisse beider Tabs und die weiteren Nutzer der gemeinsamen Review-Bausteine prüfen, bevor über eine Übernahme entschieden wird.

## P8as.109 · Gemeinsame Review-Abfragen nach Ticket 75

Workbench 0.29.81 auf `fe4254a7f`, Schema 14. Chromium erfasste die SELECTs und Bindungen auf einer isolierten PostgreSQL-18-Kopie von Ticket 75. Die Freigaben bleiben wie in P8as.107 materialisiert. Die beiden Varianten aus P8as.105 wurden ausschließlich in temporären Dateien geprüft.

| Variante für 514 Schlüssel | Source code replacement (ms) | Completed (ms) |
| --- | ---: | ---: |
| 0.29.81 | 80,17 | 82,20 |
| Aktive Schlüssel und skalare Slots vor der Review-Suche verknüpfen | 69,87 | 73,37 |
| Finding-Daten im rekursiven Durchlauf wiederverwenden | 70,98 | 73,82 |
| Beide Änderungen | 61,70 | 63,80 |

PDO-Mediane einschließlich Abruf nach einem Warmlauf und acht Messungen mit wechselnder Reihenfolge. Die 1.031 geordneten Zeilen je Tab stimmten vollständig überein. Das galt auch für den ersten Schlüssel, die ersten 25 und fünf disjunkte Gruppen mit je 100 Schlüsseln. Insgesamt waren alle 48 Vergleiche der drei Varianten mit dem Ausgangsstand erfolgreich.

Der vorgezogene Hash Join vermied bei 514 Schlüsseln 548.435 verworfene Kombinationen je Tab. Die Wiederverwendung der Finding-Daten verminderte vor allem die Pufferzugriffe. Zusammen sanken die Puffertreffer von 143.833 bzw. 143.780 auf jeweils 100.611. Die Pläne schrieben keine temporären Blöcke. Bei den 100er-Gruppen brachte der vorgezogene Join allein keinen konsistenten Gewinn. Die Kombination benötigte dort 9,57–23,61 ms gegenüber 10,65–26,24 ms.

### Weitere Nutzer und Grenzen

- `ReviewWorklist::FINDING_REVIEWS` betrifft auch `GenerationEditor::sourceIssueApprovals`. Da keine Source Issues offen waren, wurde die Abfrage separat für die 514 Schlüssel ausgeführt. Mit und ohne Verschiebungsindex lieferten alle Varianten dieselben 1.029 Revisionen.
- `ReviewUsageContinuity` wird auch für ausstehende und freigegebene Reviews sowie durch `AutomaticWorkflow`, `BaselineRevisionReviewer` und `SourceReplacementWriter` verwendet. Mit deaktiviertem JIT ergab die Wiederverwendung bei sechs weiteren erfassten SELECTs dieselben Zeilenmengen einschließlich Duplikaten. Findings lieferte 1.031 Zeilen und Translations 25. In progress, Review, Publication und die einzelne Freigabeprüfung des Baseline-Reviewers lieferten leere Ergebnisse.
- Die Kombination bestand mit temporär geladenen Klassen die isolierten PostgreSQL-Tests `work-in-progress.php` (663 Prüfungen) und `source-replacement.php` (922 Prüfungen). Der SQL-Vergleich belegt keine Beschleunigung der vollständigen Tabwechsel.

- [x] P8as.110 · Nach Abstimmung beide Änderungen in ReviewWorklist und ReviewUsageContinuity übernehmen. Die Nachweise für Verschiebung, Entfernung und Neuzuordnung unverändert prüfen. Die Integrationsprüfungen mit den eingebauten Klassen wiederholen und die Browserzeiten für beide Tabs direkt vergleichen.

## P8as.110 · Review-Abfragen mit vorgezogenem Join und Finding-Daten

Workbench 0.29.82 verknüpft in `ReviewWorklist::FINDING_REVIEWS` die aktiven Schlüssel mit den skalaren Slots vor der Suche nach dem letzten Review. In `ReviewUsageContinuity` führt der rekursive Durchlauf die benötigten Quellfelder sowie Status und Stilllegungsdaten jedes Findings mit. Die Prüfungen der Verschiebungs- und Entfernungsnachweise sowie der ersten Zuordnung eines Nachfolgers bleiben erhalten.

### Direkter Vergleich mit 0.29.81

Isolierte PostgreSQL-18-Kopie von Ticket 75, Schema 14. Ausgangsstand `f0e9f3742` und neue Klassen auf demselben lokalen Dateistand. Die Tabelle zeigt Mediane in ms. Die SQL-Spalten betreffen nur `readWorkflowStates` mit 514 Schlüsseln, die Browserspalten den gesamten Wechsel vom Klick bis zum zweiten Animationsframe nach dem Livewire-Update.

| Tab | SQL vorher | SQL nachher | Browser vorher | Browser nachher |
| --- | ---: | ---: | ---: | ---: |
| Source code replacement | 79,00 | 60,10 | 445,6 | 443,5 |
| Completed | 77,95 | 62,05 | 535,9 | 520,1 |

Die in Chromium erfassten SELECTs liefen mit identischen Bindungen in einer schreibgeschützten Transaktion. Nach Warmlauf folgten acht PDO-Messungen einschließlich Abruf in wechselnder Reihenfolge. Alle 16 Vergleiche mit 1, 25, fünf Gruppen zu je 100 und allen 514 Schlüsseln bestätigten identische Spaltenwerte und Reihenfolge, darunter jeweils 1.031 Zeilen bei voller Auswahl. Die Pläne zeigen bei 514 Schlüsseln einen Hash Join anstelle der 548.435 verworfenen Kombinationen. Die Puffertreffer sanken von 136.253 bzw. 136.200 auf jeweils 95.943.

Chromium wechselte aus Findings über Source code replacement zu Completed. Pro Version gab es einen Warmlauf und zehn gewertete Durchgänge in frischen Browserkontexten mit wechselnder Versionsreihenfolge. Alle 44 Wechsel hatten genau eine Livewire-Antwort und ein sichtbares Panel ohne HTTP- oder JavaScript-Fehler. Die 13 Zähler und die Paneltexte der gewerteten Läufe stimmten überein. Source issues blieb auf null. Die Browserwerte streuen stärker als die Differenz der Mediane, insbesondere bei Source code replacement.

- [x] P8as.111 · Im Tab Translation files die Inventarabfrage und die PHP-Verarbeitung getrennt messen. Mit P8as.103 vergleichen und prüfen, welcher Teil des Tabwechsels den größten Aufwand verursacht.

## P8as.111 · Ladezeit von Translation files

Der Wechsel zu Translation files dauerte im Median 542 ms gegenüber 544 ms in P8as.103. Das Inventar beanspruchte 254 ms. Davon entfielen im Median 239 ms auf zwei Datenbankaufrufe zusammen. Diese Zeit ist in der PHP-Laufzeit enthalten.

Workbench 0.29.82 auf `f70e98d9d` mit lokalen Ansichtsänderungen, isolierte PostgreSQL-18-Kopie von Ticket 75. Wie in P8as.103 durchlief Chromium nach einem Warmlauf fünfmal alle elf Tabs in Menüfolge. Alle 66 Wechsel lieferten je eine Livewire-Antwort und ein sichtbares Panel ohne HTTP- oder JavaScript-Fehler. Die 13 Zähler blieben stabil und die Textprüfsummen von Translation files stimmten in den fünf Messungen überein.

| Abschnitt | P8as.103 (ms) | P8as.111 (ms) |
| --- | ---: | ---: |
| Klick bis zur Darstellung | 544 | 542 |
| PHP insgesamt | 416 | 423 |
| Davon 12 vorbereitete Workbench-Statements | 158 | 160 |
| Ab Antwortende bis zur Darstellung | 112 | 114 |

Die bisherige PDO-Messung umfasst nur `PDOStatement::execute()`. Die direkte Abfrage in `sourceUsage()` über `PDO::query()` war darin nicht enthalten. Die neue Messung erfasst sie separat. Alle Mediane sind je Abschnitt berechnet und daher nicht exakt addierbar.

### Inventar und Ausführungspläne

- `recordedFileStates()` benötigte 130,6 ms für die Abfrage der Publikations- und Dateivorgänge. Die Verarbeitung der 1.112 Zeilen in PHP dauerte 0,5 ms. Ein separater PostgreSQL-Plan zeigte 114,4 von 117,8 ms beim Lesen der 528 Publikationsläufe mit dem Filter auf `plan::jsonb->>'directory'`. Für alle 528 Läufe stimmten Plan-Hash, Kontextprüfung und Verzeichnis mit dem gespeicherten Plan überein.
- `sourceUsage()` benötigte 112,4 ms einschließlich Abruf von 14.590 Gruppen und weitere 2,6 ms für deren Zuordnung in PHP. PostgreSQL las die Findings zweimal. Nach der Deduplizierung sortierte es 49.009 Zeilen mit temporären Dateien. Ein separater PDO-Vergleich über acht Läufe nach Warmlauf ergab 87,6 ms für die Abfrage und 1,0 ms für `fetchAll()`.
- Dateiprüfung, Cache und Aufbau der Schlüsseleinträge zusammen dauerten 10,6 ms mit 28 Cache-Treffern je Lauf. Die übrige Aufbereitung nach dem Inventar benötigte 1,2 ms. Außerhalb von `translationFileData()` verbrachte der Server 166 ms einschließlich weiterer Abfragen und Rendering.

- [x] P8as.112 · In einer isolierten Kopie prüfen, ob recordedFileStates die Verzeichnisse aus verifizierten Publikationskontexten schneller liest. Bei fehlenden oder ungültigen Kontexten auf den Plan zurückgreifen. Die Reihenfolge sämtlicher Vorgänge, Dateihashes, Sortierzeitpunkte und Inventarergebnisse mit dem Ausgangsstand vergleichen.

## P8as.112 · Publikationsverzeichnisse aus verifizierten Kontexten

Die isolierte SQL-Variante halbierte die Zeit für das vollständige Inventar. Ausgangsstand `a94acfc58`, Workbench 0.29.82, PostgreSQL 18 mit Schema 14 und Ticket 75. Die Messung lief schreibgeschützt außerhalb von Livewire mit lokalem Array-Cache. Die Werte sind keine Browserzeiten und nur innerhalb dieser Messreihe direkt vergleichbar.

| Abschnitt | Bisher (ms) | Variante (ms) |
| --- | ---: | ---: |
| Datei- und Publikationsvorgänge einschließlich Abruf | 103,15 | 6,82 |
| Gesamtes Inventar einschließlich dieser Abfrage | 189,74 | 94,23 |

Mediane aus zehn Messungen nach Warmlauf mit wechselnder Reihenfolge. Die Variante enthält jeweils die Prüfung mit `WorkingGenerationSchema::hasPublicationContexts()`. Das vollständige Inventar benötigte bisher 184,5–193,0 ms und mit der Variante 88,5–98,2 ms.

### Prüfung der Rückfalllogik

Die Variante übernimmt die Kontextprüfung aus `PublishedWorklist`. Sie prüft Arraytyp, Anzahl und Prüfsumme über Verzeichnis und Einträge. Ein LEFT JOIN verbindet den verifizierten Kontext über Lauf-ID und Plan-Hash. Nur bei fehlendem Treffer liest CASE das Verzeichnis aus dem ursprünglichen Plan. Die Prüfung auf den Treffer erfolgt über die ID, da das Verzeichnis selbst null sein darf. Die übrigen Dateivorgänge und die Sortierung nach Abschlusszeit und ID bleiben unverändert.

- Alle 1.112 Vorgänge einschließlich Reihenfolge, die 58 Dateihashes, die zwei gespeicherten Sortiernachweise und alle Felder der 28 Inventareinträge stimmten überein.
- Das galt auch mit einem fehlenden Kontext, leerer Kontextmenge, geändertem Verzeichnis mit alter Prüfsumme, abweichendem Plan-Hash, falscher Eintragszahl und einem Objekt anstelle des Arrays. Die Testabfragen simulierten diese Fälle ohne Datenänderungen.
- Im aktuellen Inventar war kein Sortierzeitpunkt sichtbar. Zwei zusätzliche Vergleiche mit jeweils einem simulierten Sortiervorgang bestätigten die Anzeige bei passendem Dateihash und das Ausblenden bei veraltetem Hash.

- [x] P8as.113 · Nach Abstimmung die Variante in TranslationFileInventory::recordedFileStates übernehmen. Bei fehlender Kontexttabelle oder älterem Schema die bisherige Abfrage beibehalten. Rückfallfälle mit isolierten Integrationstests absichern und den Tabwechsel in Chromium direkt vergleichen.

## P8as.113 · Publikationsverzeichnisse im Dateiinventar

Workbench 0.29.83 nutzt für `TranslationFileInventory::recordedFileStates` ab PostgreSQL-Generationsschema 9 dieselbe Kontextprüfung wie `PublishedWorklist`. Bei fehlender Tabelle oder älterem Schema bleibt die bisherige Abfrage aktiv. Fehlt für Lauf-ID und Plan-Hash ein gültiger Kontext, liest die Abfrage das Verzeichnis für diesen Lauf aus dem Originalplan. Ein verifiziertes Verzeichnis mit dem Wert NULL bleibt NULL.

Der isolierte PostgreSQL-Test prüft die fehlende Tabelle, einen fehlenden Eintrag, eine veraltete Prüfsumme, einen abweichenden Plan-Hash, eine falsche Eintragszahl, ungültige Einträge und ein verifiziertes NULL-Verzeichnis. Auf der isolierten Kopie von Ticket 75 stimmten alle 1.112 Vorgänge in gleicher Reihenfolge, 58 Dateihashes, zwei Sortiernachweise und alle Felder der 28 Dateien mit der bisherigen Abfrage überein.

In Chromium wechselten wir von Findings zu Translation files mit wechselnder Reihenfolge der beiden Varianten. Nach je einem Aufwärmlauf sank der Median aus je zehn Messungen von 570,9 auf 431,7 ms (rund 24 %). Der PHP-Anteil sank von 392,9 auf 265,6 ms. Alle 22 Wechsel ergaben einen sichtbaren Tab mit gleichen Zählern und je einer Livewire-Anfrage ohne Browserfehler. In den Messläufen waren auch Tabtext und Zeilenzahl identisch. Die Werte gelten für die lokale Testkopie.

- [x] P8as.114 · Die Abfrage in `TranslationFileInventory::sourceUsage` isoliert messen und Alternativen für die beiden Zugriffswege und die Sortierung vergleichen. Aktive und archivierte Findings getrennt zählen und doppelte Treffer über Zuordnung und Literal ausschließen.

## P8as.114 · Nutzung der Übersetzungsschlüssel im Dateiinventar

Die schnellste Variante E liest die Findings einmal. Sie verbindet die aktuelle Zuordnung und den aktuellen Schlüsselnamen per LEFT JOIN. PostgreSQL gibt über `unnest` das Literal und nur bei vorhandenem, abweichendem Namen zusätzlich den vollständigen Schlüssel aus. Anschließend genügt `count(*)` je Name und Status. Die partiellen eindeutigen Indizes `current_assignment` und `current_key_identity` sichern höchstens einen aktuellen Treffer pro Finding. Die separate Abfrage für die Tab-Zähler blieb unverändert.

Isolierte PostgreSQL-18-Kopie, Schema 14, Ticket 75, Stand `86f962a28`, 4 MiB work_mem. Die Tabelle enthielt 23.139 aktive und 25.870 archivierte Findings. Bei 3.923 Treffern waren Literal und Schlüssel gleich. Median aus je zehn wechselnd angeordneten Durchläufen nach Warmlauf, einschließlich PDO-Abruf, ohne PHP-Zuordnung und Rendering.

| Variante | Standard (ms) | Ohne parallele Worker (ms) |
| --- | ---: | ---: |
| A · UNION und count(DISTINCT id) wie bisher | 81,43 | 84,79 |
| B · UNION und count(*) | 52,63 | 51,37 |
| C · UNION ALL und count(DISTINCT id) | 70,89 | 70,76 |
| D · UNION ALL mit Ausschluss identischer Namen im Zuordnungszweig und count(*) | 40,33 | 39,33 |
| E · Ein Durchlauf mit LEFT JOIN und unnest | 31,84 | 38,22 |

Bei A sortierte PostgreSQL nach der Deduplizierung nochmals mit 3.760 KiB temporärem Speicher auf Platte. E nutzte zwei parallele Worker und sortierte im Speicher. Ohne Worker genügte eine Hash-Aggregation. Alle Varianten lieferten dieselben 14.590 Gruppen und Zahlen. Ein zusätzlicher SQL-Test mit neun Findings deckte abweichende Namen, Namespaces, historische Zuordnungen und Namen, NULL, Leerstring und beide Status ab. Auch dort stimmten alle acht Gruppen überein.

Die Kopie enthält ein leeres Literal und kein NULL-Literal. PHP bildet NULL und Leerstring auf denselben Array-Schlüssel ab. Bei gleichzeitigem Auftreten könnte die Ergebnisreihenfolge damit den Wert beeinflussen. Bei der Umsetzung explizit prüfen, dass NULL keinen gültigen leeren Namen überschreibt.

- [x] P8as.115 · Nach Abstimmung Variante E für die PostgreSQL-Detailabfrage umsetzen. Den bisherigen Pfad für SQLite und die Tab-Zähler erhalten. Sonderfälle mit isolierten Tests absichern und vollständiges Inventar sowie Tabwechsel in Chromium vergleichen.

## P8as.115 · Ein Durchlauf für die Schlüsselverwendung

Workbench 0.29.84 setzt Variante E aus P8as.114 für die PostgreSQL-Detailabfrage um. SQLite behält die bisherige SQL-Abfrage. Die PHP-Zuordnung überspringt NULL, damit eine fehlende Angabe keinen leeren Namen überschreibt. Die Abfrage der Tab-Zähler bleibt unverändert.

Der isolierte PostgreSQL-Test prüft aktive und archivierte Findings, identische und abweichende Namen, Namespaces, abgelaufene Zuordnungen und Namen sowie fehlende und leere Literale. Auf der isolierten PostgreSQL-18-Kopie von Ticket 75 stimmten alle 14.590 Gruppen nach Name und Status sowie alle Felder der 28 Dateien mit dem Ausgangsstand `ff4dbcaac` überein. Das gilt auch für die 1.112 Vorgänge in gleicher Reihenfolge, 58 Dateihashes und zwei Sortiernachweise.

| Median aus je zehn Messungen nach Warmlauf | Vorher (ms) | Nachher (ms) |
| --- | ---: | ---: |
| Schlüsselverwendung einschließlich PHP-Zuordnung | 85,07 | 33,85 |
| Vollständiges Inventar | 93,25 | 41,27 |
| PHP beim Tabwechsel | 290,7 | 228,4 |
| Klick bis zur Darstellung in Chromium | 469,4 | 401,1 |

Die ersten beiden Messreihen liefen separat mit lokalem Array-Cache. In Chromium wechselte die Reihenfolge der Varianten pro Runde. Der Wechsel von Findings zu Translation files dauerte im Median rund 15 % kürzer. Alle 22 Wechsel im vollständigen Vergleich lieferten je eine Livewire-Antwort und ein sichtbares Panel ohne HTTP- oder JavaScript-Fehler. Die 13 Zähler blieben gleich. In den Messläufen stimmten Textprüfsumme und Zeilenzahl überein. Für die isolierte Umgebung muss der zur Generation gehörende UI-Snapshot vor dem ersten Aufruf vorliegen, damit der Zähler für Source usage vollständig ist.

- [x] P8as.116 · Alle elf Tabs unter denselben Bedingungen wie in P8as.111 erneut messen. Zähler und sichtbare Inhalte kontrollieren und den nächsten Schwerpunkt anhand von PHP- und Browserzeiten auswählen.

## P8as.116 · Vergleich aller elf Tabs nach der Inventaroptimierung

Translation files sank im Median von 542 auf 375 ms (−31 %). Die PHP-Laufzeit sank dort von 423 auf 232 ms. Die Summe der elf Wechsel pro Runde sank im Median von 3.994 auf 3.811 ms (−4,6 %). Nur Findings und Completed lagen in allen fünf Messungen über 500 ms.

Workbench 0.29.84 auf `5e7f5ae83` mit lokalen Ansichtsänderungen, isolierte PostgreSQL-18-Kopie von Ticket 75. Wie bei P8as.111 wechselte Chromium nach einem Warmlauf fünfmal in Menüfolge von Findings durch alle Tabs zurück zu Findings. Alle 66 Wechsel lieferten je eine Livewire-Antwort und ein sichtbares Panel ohne HTTP- oder JavaScript-Fehler. Die 13 Zähler und die Textprüfsummen aller elf Panels stimmten in den Messrunden mit P8as.111 überein.

Die Tabelle zeigt Mediane je Spalte. Gesamt reicht vom Klick bis zum zweiten Animationsframe nach dem Update. PHP enthält die gemessenen Aufrufe von `PDOStatement::execute()` der Workbench-Verbindung. Direkte Aufrufe von `PDO::query()` wie die Nutzungsabfrage fehlen in der PDO-Spalte. Der Vergleich mit den gespeicherten Messungen aus P8as.111 umfasst beide Inventaränderungen und Schwankungen zwischen Läufen. Die Einzelvergleiche stehen in P8as.113 und P8as.115.

| Tab | Zähler | P8as.111 (ms) | Gesamt (ms) | PHP (ms) | PDO (ms) | PDO-Aufrufe | Antwort (kB) | Ab Antwortende (ms) |
| --- | ---: | ---: | ---: | ---: | ---: | ---: | ---: | ---: |
| In progress | 0 | 222 | 222 | 136 | 59 | 11 | 600 | 66 |
| Translations | 618 | 400 | 416 | 298 | 189 | 12 | 1013 | 111 |
| Review | 0 | 191 | 178 | 111 | 35 | 11 | 589 | 53 |
| Publication | 0 | 291 | 310 | 232 | 157 | 11 | 582 | 71 |
| Published | 1066 | 325 | 322 | 198 | 62 | 12 | 1324 | 98 |
| Source code replacement | 3 | 424 | 437 | 335 | 202 | 26 | 715 | 60 |
| Source issues | 0 | 209 | 226 | 135 | 32 | 10 | 606 | 73 |
| Completed | 2898 | 511 | 532 | 372 | 192 | 21 | 1321 | 129 |
| Source usage | 59 | 244 | 251 | 132 | 32 | 10 | 844 | 88 |
| Translation files | 28 | 542 | 375 | 232 | 36 | 12 | 1284 | 124 |
| Findings | 20241 | 541 | 537 | 382 | 185 | 21 | 1402 | 120 |

In drei zusätzlichen Diagnosepaaren Completed → Findings benötigte `GenerationEditor::readWorkflowStates` aus `completedSourceFindings` im Median 72 bzw. 78 ms. Die SQL-Texte waren identisch. Ob auch die Eingaben und Nachweise gleich sind, ist offen. Bei Completed war `confirmedIdsInScans` mit 113 ms noch teurer. Angesichts der Schwankungen aus P8as.104 sollte diese Zeit getrennt geprüft werden.

- [x] P8as.117 · Für Findings und Completed die Eingaben und Ergebnisse von readWorkflowStates vergleichen. Prüfen, welche Zustände completedSourceFindings benötigt und ob eine gezieltere Abfrage dieselben abgeschlossenen IDs liefert. Den Zeitanteil von confirmedIdsInScans separat ausweisen.

## P8as.117 · Workflow-Zustände und Scanbestätigung

Die drei Diagnosepaare Completed → Findings auf Stand `1cb9630f4` (Workbench 0.29.84, lokale Ansichtsänderungen, isolierte PostgreSQL-18-Kopie von Ticket 75) zeigten dieselben 2.901 Kandidaten, dieselbe Menge bestätigter IDs und dieselben 2.898 abgeschlossenen IDs in gleicher Reihenfolge. Die Bestätigungen selbst kamen in unterschiedlicher Reihenfolge zurück. Die 514 Vertreter für die Workflow-Abfrage waren identisch. Completed lädt für die Anzeige zusätzlich Namen und Werte. Die 1.066 Publikationszeilen stimmten in den vier verwendeten Feldern Schlüssel-ID, Locale, Revision und Arbeitszustand überein.

### Workflow-Abfrage

Beide Abfragen ergaben dieselben 1.031 Zeilen mit 1.029 veröffentlichten Zuständen und zwei Entwürfen. `completedSourceFindings` benötigt für die Zuordnung Finding-ID, Locale und Zustand. Es ergänzt fehlende Sprachen aus Dateinachweisen, verlangt Englisch und die Zielsprache und prüft alle vorhandenen Sprachen. Ein Vorfilter auf veröffentlichte Zeilen würde Entwürfe verbergen.

| SQL einschließlich PDO-Abruf, Median aus neun wechselnden Läufen nach Warmlauf | Completed (ms) | Findings (ms) |
| --- | ---: | ---: |
| A · Bisherige Abfrage | 65,22 | 63,59 |
| B · Nur benötigte Spalten und bool_or für aktuelle Publikation | 66,65 | 61,33 |
| C · Wie B mit direktem Vergleich identischer, nicht leerer Verwendungslisten vor der rekursiven Prüfung | 65,44 | 59,92 |

Die Varianten lieferten dieselben benötigten Felder und im PHP-Vergleich jeweils alle 2.898 abgeschlossenen IDs in derselben Reihenfolge. C sparte nur sieben von 516 rekursiven Prüfungen. Die Messung rechtfertigt keinen zusätzlichen Abfragepfad.

### Scanbestätigung

Findings prüft zuerst die aktuelle Bestätigung für Finding-ID und Dateihash und sucht nur für verbleibende Fälle in der Historie. Completed und Source code replacement starten auf dem gemeinsamen Listenpfad direkt mit der Historie. Auf denselben 2.901 verifizierten Vorkommen benötigten die Methoden einschließlich PHP im Median 5,72 bzw. 105,32 ms (je zehn wechselnde Läufe nach Warmlauf). Bei den drei Browserdiagnosen lag die reine Ausführungszeit der jeweiligen SQL-Anweisung bei 6,1 bzw. 37,7 ms. Die Kosten der Historie schwanken wie in P8as.104.

Eine temporäre PHP-Kopie nutzte für beide Listen die bereits vorhandene Option `compactConfirmations: true`. Chromium wechselte von Findings über Source code replacement zu Completed. Je Variante gab es eine Aufwärmrunde und fünf Messrunden in wechselnder Reihenfolge. Die Werte sind innerhalb dieser Reihe vergleichbar.

| Tab | Bisher (ms) | Mit aktueller Bestätigung zuerst (ms) | PHP bisher (ms) | PHP Variante (ms) |
| --- | ---: | ---: | ---: | ---: |
| Source code replacement | 501 | 373 | 391 | 273 |
| Completed | 595 | 480 | 441 | 314 |

Alle 24 Wechsel lieferten je eine Livewire-Antwort und ein sichtbares Panel ohne HTTP- oder JavaScript-Fehler. Die Zähler blieben gleich. Textprüfsummen und Zeilenzahlen stimmten je Tab in allen Messrunden überein. Alle Kandidaten hatten hier eine Bestätigung. Der Rückfall bei fehlendem oder abweichendem Nachweis erfordert eigene Tests.

- [x] P8as.118 · Nach Abstimmung die bestehende Prüfung der aktuellen Bestätigung in sourceReplacementPage für beide Listen nutzen. Fehlende Bestätigung, abweichenden Hash, Rückkehr zu einer früheren Dateifassung und ältere Schemas isoliert prüfen. Zähler, wartende und abgeschlossene IDs sowie Browserzeiten vergleichen.

## P8as.118 · Aktuelle Scanbestätigungen für beide Quellcodelisten

Workbench 0.29.85 prüft in Source code replacement und Completed zunächst Finding-ID und Dateihash wie in Findings und den Tab-Zählern. Alle Aufrufer der gemeinsamen Listenlogik nutzen damit denselben Weg. Der private Schalter entfällt. Nur für verbleibende Vorkommen wird die Historie geprüft. Vor Schema 5 übernimmt sie die gesamte Prüfung.

Die isolierten Integrationstests prüfen für beide Listen die Inventarzugriffe bei passender, fehlender und abweichender Bestätigung. Sie decken auch frühere Dateifassungen, nie gescannte Inhalte und ältere Schemas ohne Bestätigungstabelle ab. Beide PostgreSQL-Skripte bestanden mit 675 und 926 Prüfungen.

Vergleich mit `16a94085f` auf derselben isolierten PostgreSQL-18-Kopie von Ticket 75 und demselben geänderten Quellbaum. Beide Fassungen lieferten dieselben 2.899 bestätigten, 2.896 abgeschlossenen, drei offenen und zwei wartenden IDs. In Chromium wechselte die Reihenfolge der Varianten nach jeder Runde. Alle 24 Wechsel lieferten je eine Livewire-Antwort und ein sichtbares Panel ohne HTTP- oder JavaScript-Fehler. Die Zähler stimmten überein, ebenso die Textprüfsummen und Zeilenzahlen je Tab in den Messrunden.

| Median aus je fünf Messungen nach Warmlauf | Bisher (ms) | Neu (ms) | PHP bisher (ms) | PHP neu (ms) |
| --- | ---: | ---: | ---: | ---: |
| Source code replacement | 494 | 450 | 374 | 350 |
| Completed | 553 | 546 | 409 | 397 |

Anders als in P8as.117 müssen beide Listen bei #49002 und #49003 auf die Historie zurückgreifen. Die Aufrufe in `GenerationEditor.php` stehen weiterhin in Zeile 1696 und 1748, der neue Dateihash ist noch unbestätigt. Die Messbereiche überlappen sich. Für Completed ist hier kein belastbarer Zeitgewinn erkennbar.

- [x] P8as.119 · Nach dem nächsten gespeicherten regulären Scan die Bestätigungen für #49002 und #49003, die Zähler und die wartenden IDs prüfen. Den Browservergleich für beide Listen mit vollständigen Bestätigungen wiederholen.

## P8as.119 · Listen nach der Scanbestätigung

Der gespeicherte reguläre Scan `77e00395-6891-43c3-990f-4ef2faa6e990` (Ticket 76) bestätigte #49002 in Zeile 1696, Spalte 40 und #49003 in Zeile 1748, Spalte 48 von `GenerationEditor.php`. Beide sind aktiv und abgeschlossen. Aufruf, Position, letzte Scan-ID und Dateihash stimmen überein. Beide haben je 150 Bestätigungen.

Für alle 2.901 verifizierten Vorkommen passte die aktuelle Bestätigung. Der Rückgriff auf die Historie entfiel. Der bisherige und der neue Listenweg lieferten auf der isolierten PostgreSQL-18-Kopie identische ID-Mengen für bestätigte, wartende, offene und abgeschlossene Findings.

| Zähler | Ticket 75 nach Codeänderung | Ticket 76 |
| --- | ---: | ---: |
| Findings | 20.243 | 20.241 |
| Completed | 2.896 | 2.898 |
| Warten auf Scanbestätigung | 2 | 0 |
| Source code replacement | 3 | 3 |
| Source issues | 0 | 0 |

### Browservergleich auf Ticket 76

Chromium verglich `16a94085f` und `d735c6a64` mit identischem Quellbaum und lokalen Ansichtsänderungen. Je Variante folgten auf eine Aufwärmrunde fünf Messrunden von Findings über Source code replacement zu Completed. Die Reihenfolge der Varianten wechselte. Alle 24 Tabwechsel lieferten je eine Livewire-Antwort und ein sichtbares Panel ohne HTTP- oder JavaScript-Fehler. Die 13 Zähler blieben gleich. Textprüfsummen und Zeilenzahlen stimmten je Tab in allen Messrunden überein.

| Median | Bisher (ms) | Neu (ms) | PHP bisher (ms) | PHP neu (ms) |
| --- | ---: | ---: | ---: | ---: |
| Source code replacement | 470 | 405 | 373 | 301 |
| Completed | 557 | 516 | 404 | 349 |

Source code replacement blieb in allen fünf Messungen unter 500 ms. Completed erreichte das Ziel einmal (478 bis 575 ms). Die Zeit ab Antwortende betrug dort im Median 125 ms bei rund 1,32 MB unkomprimierter Livewire-Antwort. Die Messung zeigt noch nicht, welche Teile der Antwort die Darstellung verzögern.

- [x] P8as.120 · Bei Completed und Findings die Livewire-Antwort nach Tabelle, Dialogen und übrigen Inhalten aufschlüsseln. Die Zeit nach Antwortende bis zur Darstellung getrennt nach DOM-Aktualisierung und den folgenden Animationsframes messen. Mit den bisherigen Messungen für Filter und Pagination vergleichen.

## P8as.120 · Livewire-Antworten und Darstellung

In der isolierten PostgreSQL-18-Kopie blieb der letzte gespeicherte reguläre Scan Ticket 76 vom 1. Januar 2027, 20:52:59 Uhr. Alle 2.901 aktuellen Bestätigungen passten, darunter #49002 und #49003. Keine ID wartete auf Scanbestätigung. Workbench 0.29.85 auf `c0fc26891` mit lokalen Ansichtsänderungen, Chromium bei 1.440 × 1.000 Pixeln und 25 Zeilen je Seite. Nach einer Aufwärmrunde folgten fünf Messrunden mit je einem neuen Browserkontext und warmem Servercache. Ausgehend von Findings folgten Completed, Findings, Seite 2 und die Suche nach Save. Jede der 24 Aktionen ergab eine Livewire-Antwort und ein sichtbares Panel ohne HTTP- oder JavaScript-Fehler. Die 13 Zähler beim Einstieg und die Textprüfsummen je Aktion waren stabil.

### Umfang in Byte

Die Tabelle zeigt die erste gewertete Runde. Die drei rechten Spalten zerlegen das entpackte HTML der Komponenten. Die dekodierte HTTP-Antwort enthält zusätzlich JSON-Escaping, Snapshots und weitere Livewire-Daten.

| Aktion | HTTP | HTML | Tabelle | Dialogbereich | Übriges HTML |
| --- | ---: | ---: | ---: | ---: | ---: |
| Completed | 1.320.502 | 1.267.001 | 700.015 | 358.518 | 208.468 |
| Findings | 1.402.708 | 1.342.848 | 739.012 | 358.518 | 245.318 |
| Seite 2 | 1.030.460 | 982.701 | 736.965 | 157 | 245.579 |
| Suche nach Save | 1.040.221 | 991.943 | 746.479 | 157 | 245.307 |

Die 23 Dialoge im markierten Bereich waren zwischen den Tabwechseln bytegleich. Blättern und Suche erhielten wie in P8as.69 nur den Platzhalter. Die Aktionszellen beanspruchten 417.996 Byte bei Completed und 310.550 Byte bei Findings. Darin steckten jeweils 50 identische Alpine-Definitionen für Tooltips mit zusammen 82.250 Byte. P8as.63 zeigte beim Auslagern solcher Definitionen nur wechselhafte Zeitgewinne.

### Zeiten in Millisekunden

Mediane pro Spalte sind nicht exakt addierbar. Gesamt beginnt mit Klick oder Eingabe. Die Suche enthält 500 ms Verzögerung und dauerte ab Anfragebeginn 423 ms. Nach dem Antwortende folgen die Zeit bis zum Livewire-Hook `morph`, die DOM-Aktualisierung bis `morphed` und die Abstände zu den nächsten zwei Animationsframes. Der zweite Frame ist ein Näherungswert für die Darstellung.

| Aktion | Gesamt | PHP | Ab Antwortende | Bis morph | DOM | Zum 1. Frame | 1. bis 2. Frame |
| --- | ---: | ---: | ---: | ---: | ---: | ---: | ---: |
| Completed | 480 | 320 | 132 | 19 | 66 | 33 | 14 |
| Findings | 524 | 384 | 125 | 20 | 65 | 32 | 6 |
| Seite 2 | 482 | 332 | 126 | 17 | 55 | 31 | 21 |
| Suche nach Save | 931 | 309 | 110 | 17 | 51 | 30 | 10 |

P8as.70 maß für Seite 2 insgesamt 572 ms und ab Antwortende 134 ms, für die Suche 935 und 115 ms. Die frühere Messung verwendete einen anderen Scan und eine andere Version. Die geringere Gesamtzeit für Seite 2 fällt überwiegend auf PHP. Auch ohne Dialogausgabe bleibt die Browserzeit beim Blättern ähnlich hoch wie beim Tabwechsel. Ob das Beibehalten der Dialoge bei reinen Tabwechseln Zeit spart, lässt sich nur im direkten Vergleich derselben Aktion prüfen.

- [x] P8as.121 · Auf einer isolierten Kopie reine Wechsel zwischen Findings und Completed mit vollständiger und ausgelassener Dialogausgabe vergleichen. Nur bei geschlossenen Dialogen und bestätigtem Hook testen. Dialogzustand, Editor, Workflow status und Fokus nach dem Wechsel prüfen. Für offene Dialoge, kombinierte Aktionen und fehlende Hook-Bestätigung die vollständige Ausgabe kontrollieren.

## P8as.121 · Dialoge bei reinen Tabwechseln beibehalten

Die isolierte Variante B war in allen acht Messpaaren je Richtung schneller. Sie behielt die 23 geschlossenen Dialoge bei einem reinen Wechsel zwischen Findings und Completed mit bestätigtem Browser-Hook bei. A lieferte das vollständige HTML. Die dekodierte Livewire-Antwort schrumpfte jeweils um 369.116 Byte, davon 358.361 Byte entpacktes HTML.

| Ziel | Gesamt A → B (ms) | PHP A → B (ms) | Ab Antwortende A → B (ms) | Antwort A → B (Byte) |
| --- | ---: | ---: | ---: | ---: |
| Completed | 492,1 → 457,5 | 336,8 → 311,0 | 133,7 → 115,6 | 1.320.502 → 951.386 |
| Findings | 545,1 → 487,2 | 379,7 → 340,4 | 142,6 → 119,2 | 1.402.708 → 1.033.592 |

Workbench 0.29.85 auf `e493b44cc` mit lokalen Ansichtsänderungen. Die isolierte PostgreSQL-18-Kopie enthielt weiterhin Ticket 76 mit 2.901 aktuellen Bestätigungen und keiner wartenden ID. Chromium wechselte je Browserkontext von Findings zu Completed und zurück. Nach einem Warmlauf pro Variante folgten acht Paare mit wechselnder Reihenfolge. Die Tabelle zeigt Mediane. Bei B blieben acht Wechsel zu Completed und sieben zu Findings unter 500 ms. Alle 36 Wechsel hatten je eine Livewire-Antwort, ein sichtbares Panel und 23 weiterhin verbundene Dialogelemente. Die Zähler, Textprüfsummen und Zeilenzahlen je Tab stimmten überein. Es gab keine HTTP- oder JavaScript-Fehler.

### Abgrenzung und Bedienung

- Beim Rückweg zu Findings sendet Livewire zusätzlich einen leeren `$commit` der reaktiven `translation-workbench.source-replacement-table`. Die Probe prüfte den vorherigen Tab, die Kind-ID im Snapshot der Workbench, den Komponentennamen und das Fehlen weiterer Änderungen, Parameter und Metadaten im Kindaufruf. Ein pauschales Zulassen gebündelter Aktionen wäre zu weitgehend.
- Ohne Bestätigung des Hooks und bei gleichzeitiger Suche trotz bestätigtem Hook lieferten beide Richtungen die vollständigen 23 Dialoge. Auch ein programmatischer Wechsel bei geöffnetem Workflow status lieferte die vollständige Ausgabe.
- In beiden Varianten öffneten Workflow status und Finding edit per Enter den richtigen Eintrag (#35 in Completed und #49009 in Findings). Escape schloss den Dialog und gab den Fokus an den Auslöser zurück. Ein separater Tastaturtest zeigte in beiden Varianten nach 300 und 1.100 ms `document.body` als aktives Element. Erst Tab setzte den Fokus auf einen Button im Dialog. Dieser Befund besteht bereits in A.

- [x] P8as.122 · Nach Abstimmung die Optimierung auf reine Wechsel zwischen Findings und Completed begrenzen. Den leeren Kindaufruf eng prüfen, alle anderen Kombinationen vollständig rendern und Rückfallfälle durch Tests sichern. Browserzeiten und Bedienung mit dem eingebauten Code erneut prüfen.
- [ ] Fokus beim Öffnen von Workflow status und Finding edit separat untersuchen und das gewünschte erste Fokusziel abstimmen.

## P8as.122 · Geschlossene Dialoge beim Tabwechsel

Workbench 0.29.86 behält die Dialoge bei reinen Wechseln zwischen Findings und Completed im Browser. Voraussetzung sind die Bestätigung des Browser-Hooks, die passende Workbench-ID und der jeweilige Ausgangstab im Snapshot. Beim Verlassen von Completed darf Livewire zusätzlich genau einen leeren Commit der zugehörigen SourceReplacementTable senden. Eine weitere Aktion, ein offener Dialog oder ein gleichzeitiger Filterwechsel führt zur vollständigen Ausgabe.

### Chromium-Vergleich

Isolierte PostgreSQL-18-Kopie mit Ticket 76, lokale Ansichtsänderungen in beiden Varianten, 25 Zeilen, 1.440 × 1.000 Pixel. Nach einem Warmlauf je Variante folgten acht Paare mit wechselnder Reihenfolge. Die Zeiten sind Mediane bis zum zweiten Bildaufbau nach dem Livewire-Update.

| Ziel | Bisher | 0.29.86 | Unter 500 ms mit 0.29.86 | Eingesparte Antwortgröße vor Kompression |
| --- | ---: | ---: | ---: | ---: |
| Completed | 497,1 ms | 459,2 ms | 8 von 8 | 369.116 Byte |
| Findings | 579,6 ms | 536,4 ms | 1 von 8 | 374.056 Byte |

Alle 36 Wechsel hatten je eine erfolgreiche Antwort, identische Zähler, übereinstimmende Texte und Zeilenzahlen je Tab sowie weiterhin verbundene Dialoge. Ohne Hook-Bestätigung und bei gleichzeitiger Suche lieferten beide Richtungen alle 23 Dialoge. Dasselbe galt bei geöffnetem Workflow status. Workflow status und Finding edit öffneten per Enter #35 in Completed und #49009 in Findings. Escape gab den Fokus zurück. Der bereits bekannte anfängliche Fokus außerhalb des Dialogs bleibt offen.

### Scanstand

Beide Varianten lasen dieselben Dateien nach dem Einbau. 20 vorher bestätigte Fundstellen in TranslationWorkbench.php liegen bei unverändertem Zeileninhalt 40 Zeilen weiter unten. Die Testkopie zeigte 2.881 aktuelle Bestätigungen, 2.878 Completed, 23 Source code replacement und 20 Source issues. Damit ist der Vergleich innerhalb dieser Messreihe aussagekräftig. Für den Vergleich mit P8as.121 ist der Scanstand zu berücksichtigen.

- [x] P8as.123 · Nach einem neuen regulären Scan die 20 Fundstellen und ihre Nachfolger prüfen, die Zähler abgleichen und die Rückkehr zu Findings erneut messen.

## P8as.123 · Nachfolger und Tabwechsel nach Scan 78

Der reguläre Scan 78 (`4c3a669f-10d7-43b7-9346-1b9432dd4e03`) ist abgeschlossen. In der isolierten PostgreSQL-18-Kopie hatten alle 20 verschobenen Fundstellen aus P8as.122 in `TranslationWorkbench.php` genau einen aktiven direkten Nachfolger. Jeder Vorgänger war als `obsolete` markiert. Alle Nachfolger behielten Ausdruck, Spalte und Schlüssel. Die Zeilennummer stieg jeweils um 40. Dateihash, aktuelle Position und Scanbestätigung stimmten überein. Alle 20 Nachfolger erschienen unter Completed.

| Zähler | Nach Einbau vor dem Scan | Nach Scan 78 |
| --- | ---: | ---: |
| Findings | 20.261 | 20.241 |
| Completed | 2.878 | 2.898 |
| Source code replacement | 23 | 3 |
| Source issues | 20 | 0 |
| Aktuelle Bestätigungen | 2.881 | 2.901 |

Keine ID wartet auf Scanbestätigung. Die drei übrigen offenen Ersetzungen betreffen #35835 in `workflow-status.blade.php`, #45333 in `PlaywrightGallery.php` und #48598 in `work-table.blade.php`.

### Wiederholungsmessung in Chromium

Beide Varianten nutzten denselben Scan und die lokalen Ansichtsänderungen. Für A wurde die Livewire-Klasse vor P8as.122 geladen, für B die Klasse aus Workbench 0.29.86. Je Variante ein Warmlauf, anschließend acht Messpaare mit wechselnder Reihenfolge bei 1.440 × 1.000 Pixeln und 25 Zeilen. Die Zeiten sind Mediane vom Klick bis zum zweiten Animationsframe nach der DOM-Aktualisierung.

| Ziel | A vollständig | B Dialoge beibehalten | B unter 500 ms | B schneller als A |
| --- | ---: | ---: | ---: | ---: |
| Completed | 465,9 ms | 447,1 ms | 8 von 8 | 6 von 8 |
| Findings | 525,0 ms | 476,2 ms | 8 von 8 | 8 von 8 |

Alle 36 Wechsel einschließlich der Warmläufe lieferten jeweils eine Livewire-Antwort ohne HTTP- oder JavaScript-Fehler. Die Zähler, die sichtbaren Texte je Tab und die Zeilenzahlen stimmten überein. Alle 23 Dialogelemente blieben verbunden. Variante B sparte je Richtung im Median 369.116 Byte der dekodierten Antwort. Für Findings benötigte PHP 337,2 ms, nach Antwortende vergingen 113,3 ms. Der Vergleich mit den 536,4 ms aus P8as.122 enthält auch Änderungen am Scanbestand. Nur der Vergleich von A und B innerhalb dieser Messreihe isoliert den Effekt der Dialogausgabe.

- [x] P8as.124 · Die elf Tabs wie in P8as.116 mit dem aktuellen Scan erneut messen und die verbleibenden Überschreitungen von 500 ms nach Server- und Browserzeit aufteilen.

## P8as.124 · Elf Tabs in Menüfolge nach Scan 78

Workbench 0.29.86 auf `9fe769e7f` mit lokalen Ansichtsänderungen. Chromium durchlief auf einer isolierten PostgreSQL-18-Kopie die Menüfolge aus P8as.116 bei 1.440 × 1.000 Pixeln. Nach einer Aufwärmrunde folgten fünf Messrunden. Die beiden direkten Wechsel aus P8as.123 kommen in dieser Reihenfolge nicht vor. Completed folgt auf Source issues und Findings auf Translation files.

Die Tabelle zeigt Mediane. Gesamt reicht vom Klick bis zum zweiten Animationsframe nach dem Update. PHP enthält die gemessenen `PDOStatement::execute()`-Aufrufe der Workbench-Verbindung. Direkte `PDO::query()`-Aufrufe fehlen in der PDO-Spalte. Die letzte Spalte misst die Zeit im Browser ab Antwortende. Anforderungsstart und Übertragung sind nur in der Gesamtzeit enthalten.

| Tab | Zähler | P8as.116 (ms) | Gesamt (ms) | PHP (ms) | PDO (ms) | PDO-Aufrufe | Antwort (kB) | Ab Antwortende (ms) |
| --- | ---: | ---: | ---: | ---: | ---: | ---: | ---: | ---: |
| In progress | 0 | 222 | 224 | 134 | 54 | 11 | 600 | 73 |
| Translations | 618 | 416 | 398 | 274 | 179 | 12 | 1013 | 116 |
| Review | 0 | 178 | 176 | 109 | 33 | 11 | 589 | 52 |
| Publication | 0 | 310 | 283 | 213 | 142 | 11 | 582 | 52 |
| Published | 1066 | 322 | 325 | 182 | 56 | 12 | 1324 | 120 |
| Source code replacement | 3 | 437 | 379 | 282 | 162 | 25 | 715 | 63 |
| Source issues | 0 | 226 | 206 | 119 | 25 | 10 | 606 | 72 |
| Completed | 2898 | 532 | 465 | 314 | 152 | 20 | 1321 | 123 |
| Source usage | 59 | 251 | 240 | 125 | 28 | 10 | 844 | 79 |
| Translation files | 28 | 375 | 333 | 204 | 31 | 12 | 1284 | 111 |
| Findings | 20241 | 537 | 493 | 349 | 177 | 21 | 1403 | 117 |

Alle elf Mediane blieben unter 500 ms. Von 55 gemessenen Wechseln lagen 53 unter dieser Marke. Der Median der summierten Wechselzeiten pro Runde sank gegenüber P8as.116 von 3.811 auf 3.640 ms (−4,5 %). Die PHP-Summe sank von 2.568 auf 2.414 ms, die Zeit ab Antwortende lag bei 974 statt 969 ms. Der Vergleich umfasst unterschiedliche Scans und Laufzeitschwankungen.

### Rückkehr von Translation files zu Findings

Die beiden Überschreitungen entfielen auf diesen Wechsel. In Runde 2 vergingen 500,5 ms, davon 349,5 ms in PHP und 116,3 ms ab Antwortende. In Runde 5 waren es 570,6 ms, davon 391,9 ms in PHP und 144,0 ms ab Antwortende. Die 21 gemessenen PDO-Aufrufe benötigten in Runde 5 zusammen 181,4 ms gegenüber 176,9 ms im Median. Der zusätzliche Zeitbedarf verteilt sich damit auf mehrere Anteile. Alle fünf Antworten umfassten jeweils 1.403.357 Byte.

Alle 66 Wechsel einschließlich der Aufwärmrunde ergaben je eine Livewire-Antwort und ein sichtbares Panel ohne HTTP- oder JavaScript-Fehler. Die 13 Zähler stimmten mit P8as.116 überein. Alle Paneltexte waren innerhalb der Messreihe stabil. Gegenüber P8as.116 änderte sich nur die Textprüfsumme von Findings. Sie stimmt mit P8as.123 auf demselben Scan überein.

- [x] P8as.125 · In einer isolierten Variante für Translation files → Findings prüfen, ob der geschlossene Dialogbereich unverändert ist und sicher erhalten bleiben kann. Den Wechsel paarweise messen und bei zusätzlichen Aktionen, offenen Dialogen oder fehlender Hook-Bestätigung die vollständige Ausgabe prüfen.

## P8as.125 · Dialogvergleich von Translation files zu Findings

Die isolierte PostgreSQL-18-Kopie enthielt Scan 78. Chromium wechselte bei 1.440 × 1.000 Pixeln von Findings zu Translation files und zurück. A verwendete Workbench 0.29.86 auf `67e64a425` mit lokalen Ansichtsänderungen. B erlaubte zusätzlich das Beibehalten der geschlossenen Dialoge auf dem Rückweg. Der Hinweg blieb unverändert. Für diesen Rückweg genügte ein einzelner bestätigter Tab-Commit der Workbench ohne weitere Änderungen oder Parameter. Eine Ausnahme für eine Kindkomponente war nicht erforderlich.

### Rückfall bei geöffneten Dateidetails

Die erste Variante änderte nur die PHP-Prüfung. Bei einem programmgesteuerten Klick auf den Tab mit geöffnetem Dialog `translation-file-details` lieferte sie fälschlich den Platzhalter. Der Hook prüfte nur den gemeinsamen Dialogbereich. Die Dateidetails liegen im Tab selbst. Ein direkter Livewire-Aufruf per `$set` löste diesen Fall nicht aus, da der Hook dafür ohnehin keine Bestätigung sendet.

In der zweiten Variante prüfte der Browser beim Ausgangstab Translation files zusätzlich die gesamte Workbench auf offene Dialoge. Die Teständerung wurde nur in die isolierte Seitenantwort eingefügt.

Alle vier Rückfälle lieferten jeweils 23 Dialoge mit HTTP 200. Geprüft wurden ein fehlendes Bestätigungssignal, eine gleichzeitige Suche, ein zusätzlicher Aufruf von `gotoPage` sowie der Tabwechsel bei geöffneten Dateidetails. In beiden Varianten öffneten Workflow status und Finding edit per Enter den Eintrag #49065. Escape gab den Fokus an den Auslöser zurück. Der bekannte anfängliche Fokus außerhalb des Dialogs bestand in beiden Varianten.

### Messung mit zusätzlicher Dialogprüfung

Nach einem Warmlauf pro Variante folgten acht Paare mit wechselnder Reihenfolge. Die Tabelle zeigt Mediane für die Rückkehr zu Findings vom Klick bis zum zweiten Animationsframe nach dem Update.

| Variante | Gesamt | PHP | Ab Antwortende | Dekodierte Antwort | Unter 500 ms |
| --- | ---: | ---: | ---: | ---: | ---: |
| A vollständig | 522,3 ms | 363,5 ms | 133,7 ms | 1.403.238 Byte | 2 von 8 |
| B Dialoge beibehalten | 476,3 ms | 336,4 ms | 117,3 ms | 1.034.122 Byte | 8 von 8 |

B war auf dem Rückweg in allen acht Paaren schneller und sparte jeweils 369.116 Byte. Die 21 gemessenen PDO-Aufrufe benötigten in beiden Varianten rund 171 ms. Der unveränderte Hinweg schwankte zwischen den Messreihen ebenfalls (398,0 und 376,8 ms). Der genaue Zeitgewinn kann daher variieren.

In A war das HTML des gemeinsamen Dialogbereichs innerhalb jeder Sitzung beim Hin- und Rückwechsel bytegleich. Bei allen 36 Wechseln blieben die 23 Dialogelemente verbunden. Die sichtbaren Texte, Zeilenzahlen und Zähler stimmten je Tab überein. Alle Wechsel lieferten jeweils eine Livewire-Antwort ohne HTTP- oder JavaScript-Fehler.

Auch nach dem Öffnen und Schließen der Dateidetails per Escape behielt B die 23 Dialoge beim Rückweg bei. Beide Aktionen öffneten weiterhin #49065 und gaben nach Escape den Fokus zurück.

- [x] P8as.126 · Nach Abstimmung nur den reinen Wechsel von Translation files zu Findings ergänzen. Beim Ausgangstab Translation files offene Dialoge in der gesamten Workbench berücksichtigen. Rückfälle automatisiert absichern und den eingebauten Code in Chromium prüfen.

## P8as.126 · Rückkehr von Translation files zu Findings

Workbench 0.29.87 behält die gemeinsamen Dialoge bei einem reinen, vom Browser bestätigten Wechsel von Translation files zu Findings. Der Browser prüft beim Ausgangstab Translation files auch die Dialoge im Tab selbst. Nur beim Verlassen von Completed bleibt der leere Commit der zugehörigen Tabelle zulässig.

### Prüfungen vor dem neuen Scan

32 gezielte Pest-Tests mit 515 Assertions und Pint waren erfolgreich. Chromium prüfte auf einer isolierten PostgreSQL-18-Kopie von Scan 78 mit lokalen Ansichtsänderungen die bisherige PHP-Klasse und die neue Klasse mit derselben aktualisierten Blade-Ansicht. Nach einem Warmlauf pro Variante folgten acht Paare mit wechselnder Reihenfolge bei 1.440 × 1.000 Pixeln und 25 Findings.

| Variante | Gesamt | PHP | Gemessene PDO-Zeit | Ab Antwortende | Dekodierte Antwort |
| --- | ---: | ---: | ---: | ---: | ---: |
| Vollständige Ausgabe | 841,2 ms | 665,7 ms | 446,8 ms | 155,8 ms | 1.566.753 Byte |
| Dialoge beibehalten | 791,9 ms | 640,4 ms | 446,3 ms | 125,3 ms | 1.192.697 Byte |

Die Tabelle zeigt Mediane. Sieben von acht Rückwechseln waren schneller. Kein Rückwechsel blieb unter 500 ms. Alle 36 Wechsel lieferten je eine Livewire-Antwort ohne HTTP- oder JavaScript-Fehler. Die Zähler, sichtbaren Paneltexte und Zeilenzahlen stimmten überein. Alle 23 gemeinsamen Dialoge blieben verbunden.

Bei geöffneten Dateidetails, fehlender Hook-Bestätigung, gleichzeitiger Suche und zusätzlichem Seitenwechsel lieferte die neue Version alle 23 Dialoge. Workflow status und Finding edit öffneten #49074 und gaben den Fokus nach Escape zurück, auch nach zuvor geschlossenen Dateidetails. Der bekannte anfängliche Tastaturfokus bleibt separat offen.

Anders als bei P8as.125 enthielt der vollständige Dialogbereich in Findings 4.668 Byte mehr als in Translation files. Der HTML-Vergleich zeigte Flaggen statt Sprachkürzeln in den beiden geschlossenen Begründungsdialogen. Beim Öffnen über den Finding-Editor renderten beide Varianten in beiden Dialogen die Flaggen für GB und DE.

### Ausstehende Scanbestätigung

Die Testkopie zeigte 2.873 Completed, 21 wartende Bestätigungen, sieben offene Ersetzungen und vier Source issues. In TranslationWorkbench.php blieben die Zeilennummern gleich. In translation-workbench.blade.php standen die Ausdrücke von #48920, #48922, #48924 und #48925 bei gleicher Spalte jeweils zwei Zeilen tiefer. Der Vergleich mit P8as.125 umfasst daher auch einen anderen Bestätigungsstand.

- [x] P8as.127 · Nach dem regulären Scan die 21 Bestätigungen und vier verschobenen Blade-Fundstellen prüfen. Translation files → Findings erneut paarweise messen und den PDO-Anteil mit P8as.125 und P8as.126 vergleichen.

## P8as.127 · Bestätigungen und Rückkehr zu Findings nach Scan 80

Der reguläre Scan 80 (`c7dd58af-f27c-411a-b9b4-57a7a9290c57`) ist abgeschlossen. Die 21 wartenden Fundstellen behielten ihre IDs und Positionen. Die vier verschobenen Fundstellen in `translation-workbench.blade.php` erhielten jeweils einen aktiven direkten Nachfolger. Ausdruck, Spalte und Schlüssel blieben gleich. Bei allen 25 aktiven Fundstellen stimmten Position, Dateihash und Bestätigung des aktuellen Scans überein. Alle 25 stehen unter Completed.

| Vorgänger | Nachfolger | Neue Position | Schlüssel-ID |
| --- | --- | --- | --- |
| #48920 | #49075 | 80:55 | 1718 |
| #48922 | #49077 | 83:55 | 1719 |
| #48924 | #49079 | 102:81 | 1707 |
| #48925 | #49080 | 127:114 | 1707 |

Die isolierte PostgreSQL-18-Kopie enthielt 2.901 aktuelle Bestätigungen, keine wartenden IDs und 2.898 Completed. Source issues sank von vier auf null. Die drei weiterhin offenen Ersetzungen betreffen #35835, #45333 und #48598 in anderen Dateien.

### Translation files → Findings

Chromium verglich auf `6c3deb9d3` mit lokalen Ansichtsänderungen die PHP-Klasse vor P8as.126 (A) und Workbench 0.29.87 (B) mit derselben aktuellen Blade-Ansicht. Je Variante ein Warmlauf, anschließend acht Messpaare mit wechselnder Reihenfolge bei 1.440 × 1.000 Pixeln und 25 Findings. Die Tabelle zeigt Mediane in Millisekunden. Gesamt reicht vom Klick bis zum zweiten Animationsframe nach dem Update. PDO umfasst die in PHP gemessenen Aufrufe von `PDOStatement::execute()` der Workbench-Verbindung.

| Messreihe | Gesamt | PHP | PDO | PDO-Aufrufe | Ab Antwortende |
| --- | ---: | ---: | ---: | ---: | ---: |
| P8as.125, isolierte Optimierung | 476,3 | 336,4 | 171,2 | 21 | 117,3 |
| P8as.126, vor dem Scan, B | 791,9 | 640,4 | 446,3 | 27 | 125,3 |
| P8as.127, nach dem Scan, A | 515,3 | 367,7 | 169,6 | 21 | 130,9 |
| P8as.127, nach dem Scan, B | 482,6 | 344,6 | 175,0 | 21 | 118,9 |

B war in allen acht Paaren schneller und blieb siebenmal unter 500 ms, A zweimal. B sparte pro Rückwechsel 369.116 Byte. Alle 36 Wechsel lieferten jeweils eine Livewire-Antwort und ein sichtbares Panel ohne HTTP- oder JavaScript-Fehler. Die 13 Zähler, sichtbaren Texte und Zeilenzahlen stimmten je Tab überein. Alle 23 Dialogelemente blieben verbunden. In A war das gemeinsame Dialog-HTML innerhalb jeder Sitzung wieder bytegleich.

### Anteil der historischen Suche

In vier zusätzlichen Rückwechseln genügte die aktuelle Bestätigungstabelle. Ihr Abgleich benötigte im Median 5,8 ms. Die größte gemessene Einzelabfrage war `readWorkflowStates` aus `completedSourceFindings` mit 77,1 ms.

Ein separater Leseversuch auf derselben Kopie verglich `currentScanConfirmedFindingIds` für 2.901 Vorkommen. Für die 21 zuvor wartenden IDs wurden nur im Arbeitsspeicher unbekannte Dateihashes eingesetzt. Nach einem Warmlauf folgten sechs Paare mit wechselnder Reihenfolge. Bei passenden Hashes bestätigte ein Aufruf alle IDs in 5,7 ms. Bei unbekannten Hashes blieben genau die 21 IDs unbestätigt. Sechs Aufrufe benötigten zusammen einschließlich PHP 81,0 ms im Median.

Die historische Suche verursachte im Versuch rund 75 ms Mehrarbeit. Die Differenz von 271,3 ms zwischen den PDO-Medianen vor und nach dem Scan lässt sich damit allein nicht erklären. Der Versuch mit Scan 80 bildet weder den früheren Scanbestand noch die vier verschobenen Fundstellen nach.

- [x] P8as.128 · In einer isolierten Kopie die vollständige Findings-Anfrage mit und ohne ausstehende Bestätigungen vergleichen. Geänderte Ergebniszeilen und verschobene Quellstellen getrennt prüfen und die zusätzlichen Datenbankzeiten je Aufrufer ausweisen.

## P8as.128 · Datenbankzeit der vollständigen Findings-Anfrage

Workbench 0.29.87 auf `2590be4fa` mit lokalen Ansichtsänderungen. Die isolierte PostgreSQL-18-Kopie enthielt Scan 80. Chromium wechselte bei 1.440 × 1.000 Pixeln und 25 Zeilen von Findings zu Translation files und zurück. Nach einem Warmlauf je Variante folgten fünf Runden mit rotierender Startvariante. Aufgezeichnet wurden die vollständigen Rückwechsel einschließlich der Aufrufer von `PDOStatement::execute()` auf der Workbench-Verbindung.

### Varianten

Die temporäre Kopie von `GenerationEditor` variierte die Eingaben und den Kontrollpfad im Testprozess. Quelltexte und Daten des Projekts blieben unverändert.

- A verwendete die aktuellen Nachweise.
- B setzte für dieselben 21 IDs wie in P8as.127 im Arbeitsspeicher unbekannte Dateihashes ein. Die reguläre Suche in älteren Scans fand dafür keine Bestätigung.
- C prüfte die vier aktiven Blade-Nachfolger an den zwei Zeilen höher liegenden früheren Positionen. Die Nachfolger behielten ihre heutigen IDs. Damit bildet die Probe die Auswirkung verschobener Positionen auf die Abschlussprüfung ab.
- D kombinierte B und C.
- E verwendete dieselben Eingaben wie D und ließ die historische Suche für die 21 Test-IDs aus. Diese blieben unbestätigt. Der Kontrollfall ist nur für diese bekannten Testeingaben aussagekräftig. Im Betrieb können ältere Scans eine zurückgesetzte Datei bestätigen.

### Ergebnisse

Mediane je Spalte in Millisekunden. Gesamt reicht vom Klick bis zum zweiten Animationsframe nach dem Update. PHP enthält die gemessene PDO-Zeit. Die Einzelmediane sind nicht exakt addierbar.

| Fall | Offene Findings | Mit Schlüssel auf Seite 1 | Gesamt | PHP | PDO | Davon Historie | PDO-Aufrufe |
| --- | ---: | ---: | ---: | ---: | ---: | ---: | ---: |
| A aktuell | 20.241 | 0 | 511,4 | 368,7 | 184,5 | 0 | 21 |
| B 21 wartend | 20.262 | 13 | 693,8 | 509,5 | 307,5 | 98,9 | 27 |
| C vier Positionen | 20.245 | 4 | 516,7 | 379,9 | 188,5 | 0 | 22 |
| D kombiniert | 20.266 | 16 | 808,8 | 653,7 | 454,6 | 214,4 | 27 |
| E Kontrollfall | 20.266 | 16 | 565,5 | 416,1 | 203,7 | 0 | 22 |

D erreichte eine ähnliche Größenordnung wie P8as.126 mit 791,9 ms Gesamtzeit und 446,3 ms PDO-Zeit. Die Differenz der Historienmediane zwischen B und D lässt sich jedoch nicht den vier verschobenen Positionen zurechnen. Beide Varianten prüften dieselben 21 IDs. Die ersten fünf Messungen mit historischer Suche benötigten 214 bis 219 ms, die folgenden fünf 87 bis 99 ms. Durch die Reihenfolge entfielen drei frühe Messungen auf D und drei späte auf B.

### Wiederholung nach der automatischen Wartung

PostgreSQL verzeichnete in der Testkopie für `translation_workbench_scan_findings` und `translation_workbench_scan_runs` um 01:17:49 Uhr ein Autovacuum. Die Laufzeiten änderten sich im selben Zeitraum. Das ist ein zeitlicher Zusammenhang. Der Einfluss von Wartung, Cache und Systemlast wurde nicht einzeln isoliert. Der anschließende Einzeltest mit den 21 unbekannten Hashes benötigte in einer Lesetransaktion 84,5 ms im Median, mit getrennten Transaktionen rund 80 ms.

Nach der Wartung folgten je Variante ein Warmlauf und drei Messungen. Die folgenden Zeiten erfassen die SQL-Aufrufe je Gruppe. Die letzte Zeile enthält zusätzlich alle übrigen Anteile bis zum zweiten Animationsframe.

| Aufrufer oder Zeitanteil (ms) | A | B | C | D | E |
| --- | ---: | ---: | ---: | ---: | ---: |
| Schemaprüfung | 9,2 | 9,0 | 8,6 | 9,2 | 9,5 |
| currentScanConfirmedFindingIds | 6,4 | 6,2 | 6,1 | 6,2 | 5,9 |
| scanConfirmedFindingIds, Auswahl der Läufe | 0,0 | 2,2 | 0,0 | 2,3 | 0,0 |
| confirmedIdsInScans, Abgleich der Inventare | 0,0 | 90,6 | 0,0 | 89,1 | 0,0 |
| completedSourceFindings einschließlich Workflow-Status | 77,2 | 73,7 | 77,2 | 78,1 | 74,1 |
| readWorkflowStates für die sichtbaren Zeilen | 0,0 | 22,6 | 8,0 | 21,4 | 25,3 |
| page einschließlich Vorauswahl und verschachtelter Findings, ohne obige Gruppen | 46,9 | 49,1 | 47,9 | 48,5 | 50,0 |
| sharedSummaries einschließlich Kandidatengruppen | 16,4 | 17,3 | 16,4 | 18,4 | 19,8 |
| Übrige Aufrufe | 14,8 | 14,7 | 13,8 | 14,8 | 12,2 |
| PDO gesamt | 171,2 | 284,4 | 179,0 | 288,2 | 197,2 |
| Gesamter Rückwechsel | 475,1 | 622,2 | 492,4 | 625,8 | 540,0 |

### Einordnung

Bei identischen IDs und sichtbaren Texten benötigte D rund 91 ms mehr PDO-Zeit als E. Im Median entfielen 89,1 ms auf die drei Inventarabfragen und 2,3 ms auf die Auswahl der Läufe. Der Unterschied zwischen E und A lag bei 26 ms. In E kam für die 16 verknüpften Zeilen auf Seite 1 eine zusätzliche Workflow-Abfrage mit 25,3 ms hinzu. Die vier verschobenen Positionen allein erhöhten die PDO-Zeit gegenüber A um rund 8 ms.

Die beiden Reihen erklären, warum ein späterer Einzeltest den höheren Wert aus P8as.126 nicht reproduzierte. Der Zeitbedarf der Inventarabfragen schwankte stark. Die genaue Ursache des früheren Messwerts lässt sich nachträglich nicht belegen.

Alle 100 Tabwechsel einschließlich der Warmläufe lieferten jeweils eine Livewire-Antwort und ein sichtbares Panel ohne HTTP- oder JavaScript-Fehler. Die 23 Dialogelemente blieben verbunden. Zähler und Findings-Texte waren je Variante über beide Reihen stabil. D und E lieferten dieselben 25 IDs und Texte. Die Simulation der verschobenen Positionen beschränkte sich auf die Abschlussprüfung. Der unabhängig ermittelte Zähler Source issues blieb daher bei null.

- [x] P8as.129 · Auf einer isolierten Kopie nach Abschluss der Importwartung den Inventarabgleich für die 21 IDs untersuchen. Die bestehende Abfrage mit einem gezielten Zugriff auf die zwei betroffenen Dateipfade vergleichen. Aktuelle, frühere und unbekannte Hashes sowie die Zuordnung zum selben Scan prüfen.

## P8as.129 · Gezielter Zugriff auf Dateipfade im Scan-Inventar

Die isolierte PostgreSQL-18-Kopie enthielt nach Import, `VACUUM (ANALYZE)` und `CHECKPOINT` den Stand von Scan 80 mit 2.645 abgeschlossenen Läufen. A verwendet in `confirmedIdsInScans()` weiterhin `jsonb_each_text`. Die temporäre Variante B vergleicht für jedes unterschiedliche Paar aus Pfad und Hash direkt `s.hashes->>w.path = w.hash` mit Prüfung auf ein JSON-Objekt. Beide Varianten verlangen die Finding-ID im selben Scan wie den passenden Inventareintrag.

Für 21 IDs aus zwei Dateien ergaben sieben Eingaben auf jeweils 44 Scan-Gruppen pro Variante 308 Vergleiche mit unabhängig aus Inventar und Scan-Zuordnung ermittelten Soll-IDs. Alle stimmten überein, auch bei fehlenden Pfaden, mehreren Hashes zum selben Pfad und Treffern im falschen Scan. Die vollständige Suche lieferte ebenfalls in allen Fällen die erwarteten IDs.

Median der gesamten Methode `scanConfirmedFindingIds()` einschließlich PDO in Millisekunden. Nach einem Warmlauf folgten zehn Messpaare mit wechselnder Reihenfolge. Die Anzahl der SQL-Aufrufe blieb gleich.

| Eingabe | Bestätigt | SQL-Aufrufe | A | B |
| --- | ---: | ---: | ---: | ---: |
| Aktueller Hash | 21 | 2 | 15,18 | 13,27 |
| Jüngster früherer passender Hash | 21 | 2 | 14,94 | 12,99 |
| Ältester früherer passender Hash | 21 | 2 | 15,21 | 13,21 |
| Unbekannter Hash | 0 | 5 | 74,65 | 64,45 |
| Hash nur in fremdem Scan | 0 | 5 | 75,75 | 63,89 |
| Gemischte Eingabe | 11 | 5 | 74,20 | 65,72 |
| Alle geprüften IDs auf 627 Pfaden | 2.901 | 2 | 115,55 | 113,59 |

Bei zwei Pfaden war B in allen Messpaaren schneller. Bei 2.901 IDs gewann B sieben von zehn Paaren. Eine Kontrollreihe mit je einer bestätigten ID auf 1, 2, 8, 32, 128, 256, 512 und 627 Pfaden ergab durchgehend gleiche IDs und um 1,7 bis 12,4 % kürzere Mediane. Daraus ergibt sich kein Anlass für einen Schwellenwert. Für die vollständige Livewire-Anfrage ist der Gewinn noch offen. Der Produktcode blieb unverändert.

- [x] P8as.130 · Nach Freigabe den direkten Pfadabgleich in der Workbench übernehmen, die Bindung an denselben Scan mit Regressionstests absichern und die vollständige Findings-Anfrage auf der Testkopie nachmessen.

## P8as.130 · Direkter Pfadabgleich im Scan-Inventar

Workbench 0.29.88 liest in `GenerationEditor::confirmedIdsInScans()` den Hash jedes angefragten Pfads direkt aus dem JSONB-Objekt. Der Abgleich verlangt weiterhin, dass derselbe Scan das Finding und den passenden Hash für diesen Pfad enthält. Zwei neue PostgreSQL-Prüfungen decken vertauschte Hashes aus zwei Läufen und einen fehlenden Pfad bei anderweitig vorhandenem Hash ab.

Chromium wechselte auf der isolierten PostgreSQL-18-Kopie von Scan 80 bei 1.440 × 1.000 Pixeln und 25 Zeilen von Findings zu Translation files und zurück. Beide Abfragen verwendeten dieselben lokalen Ansichten und Dateien. Pro Variante und Szenario folgten auf einen Warmlauf sechs Messungen mit wechselnder Reihenfolge. Die Tabelle zeigt Mediane in Millisekunden. Die Browserzeit reicht vom Klick bis zum zweiten Animationsframe nach dem Livewire-Update.

- Im aktuellen Arbeitsbaum fehlen für #49002 und #49003 die Bestätigungen nach der Änderung von `GenerationEditor.php`. Beide Varianten prüfen daher zwei IDs in der Historie.
- Der Belastungsfall simuliert wie D in P8as.128 zusätzlich 21 unbekannte Dateihashes und vier verschobene Positionen in der Abschlussprüfung. Die historische Suche betrifft damit 23 IDs. Auf Seite 1 sind 16 Zeilen verknüpft.

| Szenario | Pfadabgleich | Inventar | Historie gesamt | PDO gesamt | PHP gesamt | Browser |
| --- | --- | ---: | ---: | ---: | ---: | ---: |
| Arbeitsbaum | bisher | 9,7 | 11,4 | 192,3 | 417,8 | 568,8 |
| Arbeitsbaum | direkt | 8,7 | 10,4 | 191,2 | 417,3 | 561,3 |
| Belastungsfall | bisher | 99,0 | 100,7 | 311,7 | 561,1 | 732,5 |
| Belastungsfall | direkt | 85,8 | 87,7 | 298,7 | 551,8 | 726,5 |

Die historische Suche war in allen zwölf Paaren schneller. Die Zahl der PDO-Aufrufe blieb bei 24 im Arbeitsbaum und 27 im Belastungsfall. Im Browser war die direkte Variante je Szenario nur in drei von sechs Paaren schneller. Ein stabiler Vorteil für den gesamten Tabwechsel ist damit offen.

Alle 56 Tabwechsel einschließlich der Warmläufe zeigten das richtige Panel mit einer Livewire-Antwort ohne HTTP- oder JavaScript-Fehler. Die 23 Dialogelemente blieben verbunden. IDs, sichtbare Findings-Texte und Zähler stimmten je Szenario zwischen den Varianten überein. Die isolierte PostgreSQL-Integration bestand 928 Prüfungen.

- [x] P8as.131 · Nach einem regulären Scan die Bestätigungen für #49002 und #49003 kontrollieren und die Rückkehr zu Findings ohne ausstehende Bestätigung messen. Die rund 83 ms für `completedSourceFindings()` nach Einzelabfragen aufschlüsseln.

## P8as.131 · Abschlussabfragen nach Scan 81

Auf der isolierten PostgreSQL-18-Kopie bestätigte der abgeschlossene Scan 81 die aktiven Findings #49002 und #49003. Beide IDs gehören zum Lauf. Der Pfad und beide Hash-Nachweise aus Inventar und letzter Bestätigung stimmen mit der aktuellen `GenerationEditor.php` überein. Beide Findings sind wieder abgeschlossen.

Chromium wechselte mit Workbench 0.29.88 auf `519ceac40` und den lokalen Ansichtsänderungen bei 1.440 × 1.000 Pixeln und 25 Zeilen von Findings zu Translation files und zurück. Nach Import, `VACUUM (ANALYZE)` und `CHECKPOINT` folgten ein Warmlauf und zehn Messungen. Alle 22 Tabwechsel zeigten das richtige Panel, jeweils eine Livewire-Antwort und 23 weiterhin verbundene Dialoge ohne HTTP- oder JavaScript-Fehler. IDs, Texte der Findings-Seite und Zähler blieben stabil.

Für alle 2.901 geprüften Findings lagen direkte Bestätigungen vor. Die historische Suche entfiel vollständig. Von den 2.901 Findings waren 2.898 abgeschlossen. Die Liste enthielt 20.241 offene Findings. Die Abschlussprüfung wertete 514 Schlüssel aus.

| Rückkehr zu Findings | Median (ms) | Minimum (ms) | Maximum (ms) |
| --- | ---: | ---: | ---: |
| Browser bis zum zweiten Animationsframe nach dem Update | 500,95 | 486,20 | 601,20 |
| PHP bis zur Antwort | 358,70 | 328,24 | 420,05 |
| 21 PDO-Aufrufe der Workbench | 176,13 | 167,76 | 199,84 |
| Gesamte Methode `completedSourceFindings()` | 89,95 | 84,82 | 107,25 |
| Beide PDO-Aufrufe der Methode | 78,58 | 73,92 | 90,68 |
| Davon `readWorkflowStates()` | 77,53 | 72,94 | 89,49 |
| Davon `published_value_evidence` | 0,97 | 0,88 | 1,18 |
| Übrige Methodenzeit einschließlich Abruf und Dateiprüfung | 11,52 | 10,69 | 16,58 |

Die rund 83 ms aus P8as.130 umfassten nur die beiden Aufrufe von `PDOStatement::execute()`. Die Gesamtzeit der Methode wurde hier zusätzlich gemessen. Die Mediane wurden separat gebildet.

Die Statusabfrage lief anschließend mit denselben Parametern unter `EXPLAIN (ANALYZE, BUFFERS)` im Lesemodus. Nach einem Warmlauf benötigte PostgreSQL in drei Messungen 64,8 bis 70,7 ms. Der Teilplan `resolved` benötigte davon 52,5 bis 57,9 ms. Er prüfte für 1.031 Review-Zeilen 516 unterschiedliche Kombinationen aus Schlüssel und geprüften Verknüpfungen. Pro Kombination lief `usage_walk` einmal. Die Pläne zeigten keine Lesezugriffe außerhalb des PostgreSQL-Puffers und keine temporären Schreibvorgänge.

- [x] P8as.132 · Auf der isolierten Kopie zählen, wie oft die vollständigen Verknüpfungen aus dem Review exakt mit den aktiven Verknüpfungen übereinstimmen. Nur für diese Fälle einen direkten Vergleich gegen die rekursive Prüfung messen. Abweichende, verschobene und entfernte Verwendungen sowie getrennte Sprachentscheidungen auf Ergebnisgleichheit prüfen.

## P8as.132 · Direkter Vergleich der Review-Verknüpfungen

Auf der isolierten PostgreSQL-18-Kopie von Scan 81 lief die in P8as.131 erfasste Statusabfrage mit denselben Parametern für 514 Schlüssel. A verwendet die unveränderte Abfrage aus Workbench 0.29.88. B vergleicht pro Kombination aus Schlüssel und geprüften Verwendungen das vollständige JSONB-Array mit den aktiven Verknüpfungen in Link-ID-Reihenfolge. Nur bei Gleichheit übernimmt B die aktiven Verknüpfungen direkt. Alle weiteren Prüfungen bleiben erhalten.

| Auflösung | Gruppen | Review-Zeilen |
| --- | ---: | ---: |
| Exakt gleich | 7 | 14 |
| Mit Nachfolgern ohne bestätigte Entfernung | 471 | 940 |
| Mit Nachfolgern und bestätigten Entfernungen | 36 | 73 |
| Unverändert aufgelöst, aber abweichend vom aktiven Bestand | 1 | 2 |
| Keine gültige Auflösung | 1 | 2 |
| Gesamt | 516 | 1.031 |

In 507 Gruppen führten Vorgängerbeziehungen zu mindestens einem aufgelösten Nachfolger. Die längste beobachtete Kette umfasste 53 Übergänge. A und B lieferten identische aufgelöste Verknüpfungen und identische Statuszeilen einschließlich Finding, Sprache, Revision und veröffentlichter Revision. 1.029 Zeilen waren veröffentlicht, zwei im Entwurf.

Vier zusätzliche Eingaben ersetzten die Review-Verwendungen nur innerhalb der Testabfrage. Geprüft wurden exakte Übereinstimmung für alle Schlüssel, ein fehlender erster Eintrag, ein doppelter erster Eintrag und eine abweichende Link-ID für weitere Sprachrevisionen desselben Schlüssels. Alle 1.031 Ergebniszeilen je Fall stimmten zwischen A und B überein. Im letzten Fall blieben bei allen 514 Schlüsseln unterschiedliche Entscheidungen erhalten.

Nach dem Warmlauf folgten je Szenario 20 Messpaare mit wechselnder Reihenfolge. Gemessen wurde die Statusabfrage einschließlich PDO-Abruf. Die Aufrufzahlen für `usage_walk` stammen aus separaten Ausführungsplänen.

| Szenario | Aufrufe A → B | Median A | Median B | B schneller |
| --- | ---: | ---: | ---: | ---: |
| Scan 81 | 516 → 509 | 59,38 ms | 59,04 ms | 11 von 20 |
| Synthetisch vollständig identisch | 514 → 0 | 40,32 ms | 30,45 ms | 20 von 20 |

Die synthetische Eingabe ändert die Gruppierung und dient nur als Kontrollfall. Im aktuellen Bestand profitieren 1,36 % der Gruppen. Bei 0,34 ms Unterschied der Mediane gibt es keinen belastbaren Vorteil für die zusätzliche Verzweigung. Der Produktcode bleibt unverändert.

- [x] P8as.133 · Auf einer isolierten Kopie prüfen, ob eine gemeinsame rekursive Abfrage für mehrere Review-Gruppen die Kosten der 516 Einzelprüfungen senkt. Gruppenzuordnung, Nachfolger, bestätigte Entfernungen und Sprachentscheidungen gegen die bisherige Abfrage vergleichen.

## P8as.133 · Gemeinsame Rekursion für Review-Gruppen

Die isolierte PostgreSQL-18-Kopie enthielt Scan 81. Grundlage war dieselbe Statusabfrage mit 514 Schlüsseln und denselben Parametern wie in P8as.131. A verwendet die bestehende Abfrage. B vergibt je Kombination aus Schlüssel und geprüften Verwendungen eine interne Gruppennummer und führt sie durch eine gemeinsame Rekursion. Aktive Verknüpfungen und bestätigte Entfernungen werden je Gruppe gezählt. Auch die Grenze von 32 Entfernungen gilt pro Gruppe. C berechnet zusätzlich die beiden Gruppenergebnisse mit `MATERIALIZED` jeweils einmal.

B und C lieferten für alle 516 Gruppen dieselben aufgelösten Verknüpfungen wie A. Das schließt die 507 Gruppen mit Nachfolgern und darunter 36 mit bestätigten Entfernungen ein. Alle 1.031 Statuszeilen einschließlich Sprache und Revision stimmten überein. Das galt auch in den vier Kontrollfällen aus P8as.132. Im Fall mit unterschiedlichen Sprachentscheidungen blieben 1.028 Gruppen und getrennte Entscheidungen für alle 514 Schlüssel erhalten.

### Laufzeiten der Statusabfrage

Mediane einschließlich PDO-Abruf nach Warmlauf. Jede Reihe wechselte die Reihenfolge der Varianten. Die zweite Reihe begann in umgekehrter Reihenfolge. Die Werte gelten für die SQL-Abfrage, der Browser war nicht Teil der Messung.

| Vergleich | A | Gemeinsame Rekursion | Schneller als A |
| --- | ---: | ---: | ---: |
| B, erste Reihe | 61,08 ms | 58,20 ms | 16 von 20 |
| B, zweite Reihe | 67,89 ms | 65,73 ms | 17 von 20 |
| C | 60,67 ms | 59,28 ms | 18 von 20 |

Die separate Größenreihe verwendete die ersten 1, 8, 32, 128, 256 und 514 Schlüssel der aufgezeichneten Eingabe mit jeweils zehn Messpaaren. Bei 32 Schlüsseln stieg der Median mit B von 9,87 auf 34,93 ms. Drei Wiederholungen mit je zehn Paaren bestätigten den Nachteil in jedem Paar. Der Plan führte beide Gruppierungen je 32-mal aus. Die Prüfung der Entfernungen erreichte 214 Aufrufe des Teilplans für die zeitbezogene Suche. C vermied die Wiederholungen. Bei 32 Schlüsseln benötigte C 11,00 gegenüber 11,41 ms und in der Kontrollreihe 9,47 gegenüber 9,60 ms. Bei acht Schlüsseln lag C mit 5,09 gegenüber 4,84 ms leicht höher.

### Entscheidung

Im vollständigen Plan sank die Anzahl der rekursiven Aufrufe von 516 auf einen. Die gemeinsame Rekursion verarbeitete weiterhin 8.616 Zeilen. Alle Varianten verzeichneten 95.154 Puffertreffer. Allein die Zugriffe auf Nachfolger, Vorgänge und erste Zuordnungen beanspruchten zusammen 51.483 Puffertreffer. Der geringe Zeitgewinn rechtfertigt den zusätzlichen SQL-Aufwand und die Abhängigkeit vom Ausführungsplan derzeit nicht. Die Workbench bleibt bei A.

- [x] P8as.134 · Auf der Testkopie für Nachfolger, Vorgänge und erste Zuordnungen die Zahl unterschiedlicher IDs und wiederholter Zugriffe bestimmen. Vor einem weiteren SQL-Umbau prüfen, wie viel Arbeit sich durch gemeinsames Lesen tatsächlich vermeiden ließe.

## P8as.134 · Wiederholte Zugriffe in Nachfolgerketten

Die isolierte PostgreSQL-18-Kopie enthielt Scan 81. Grundlage war die aufgezeichnete Statusabfrage mit 514 Schlüsseln aus P8as.131. Die bestehende Abfrage und die gemeinsame Rekursion aus P8as.133 ergaben dieselben 1.031 Statuszeilen. Für die Zählung wurden die zur Nachfolgersuche berechtigten Schritte der gemeinsamen Rekursion mit ihren Suchschlüsseln ausgewertet. Die Aufrufzahlen stimmen mit `EXPLAIN (ANALYZE, BUFFERS)` der bestehenden Abfrage überein.

| Zugriff | Suchschlüssel | Aufrufe | Unterschiedliche IDs | Wiederholungen | Puffertreffer |
| --- | --- | ---: | ---: | ---: | ---: |
| Nachfolger suchen | Vorgänger-ID | 5.781 | 5.725 | 56 | 17.265 |
| Vorgang lesen | Vorgangs-ID | 5.703 | 1.667 | 4.036 | 17.109 |
| Erste Zuordnung lesen | Nachfolger-ID | 5.703 | 5.647 | 56 | 17.109 |

78 Suchen ergaben keinen Nachfolger. Die 5.703 Treffer lieferten 5.647 unterschiedliche Nachfolger und ebenso viele unterschiedliche erste Zuordnungen. Die 56 wiederholten Nachfolgersuchen verteilten sich auf verschiedene Review-Gruppen.

| Vorgangsart | Aufrufe | Unterschiedliche IDs | Wiederholungen |
| --- | ---: | ---: | ---: |
| `complete_rescan` | 3.496 | 204 | 3.292 |
| `source_replacement_applied` | 2.165 | 1.421 | 744 |
| `source_position_decision` | 42 | 42 | 0 |

Bei gemeinsamer Nutzung innerhalb einer Review-Gruppe blieben 4.076 Kombinationen aus Gruppe und Vorgang. Über alle Gruppen hinweg blieben 1.667 IDs. Die häufigste ID kam 280-mal vor. Die maximal 4.036 wiederholten Vorgangsabfragen entsprechen 70,8 % der Vorgangszugriffe. Puffertreffer sind keine physischen Lesevorgänge. Aus der Anzahl folgt keine proportionale Zeitersparnis.

Alle 3.496 Scan-Übergänge hatten einen passenden Eintrag für Scan, Vorgänger und Nachfolger im Verschiebungsindex. Bei 3.472 stimmten zusätzlich Quelldatei und Ausdruck überein. Das spricht dafür, die Prüfung der Vorgangsart getrennt vom umfangreicheren JSON-Ergebnis zu untersuchen. Die Vorgangsart und die Nachweise für jeden einzelnen Übergang bleiben erforderlich. An der Workbench wurde nichts verändert.

- [x] P8as.135 · Auf der Testkopie messen, ob sich die Vorgangsart für wiederholte Scan-IDs gemeinsam lesen lässt. Den Zugriff auf das JSON-Ergebnis nur bei belegbar ausreichenden Indexdaten vermeiden. Statuszeilen und Verknüpfungen auch bei fehlenden Indexeinträgen, Dateiverschiebungen und Formatierungsänderungen vergleichen.

## P8as.135 · Gemeinsame Prüfung der Scan-IDs

Der aktuelle Stand der isolierten PostgreSQL-18-Kopie war Scan 83. Deshalb wurden die Parameter der Findings-Abschlussprüfung für diesen Stand neu ermittelt. Variante A verwendet die bestehende Statusabfrage. B ermittelt einmal die 559 Vorgangs-IDs der Art `complete_rescan`. Ein Übergang kann den direkten Weg nur nehmen, wenn die ID zu dieser Menge gehört, Datei, Ausdruck und Literale übereinstimmen und der Verschiebungsindex genau den Scan, Vorgänger und Nachfolger belegt. Sonst greift die bisherige Prüfung einschließlich JSON-Nachweisen.

### Ergebnisgleichheit

Beide Varianten lieferten dieselben Verknüpfungen für 516 Gruppen und dieselben 1.031 Statuszeilen einschließlich Sprache und Revision. Die vier Kontrollfälle aus P8as.132 stimmten ebenfalls überein. Für die folgenden Prüfungen wurden Nachweise nur in der Testabfrage ausgeblendet. Die letzte Spalte zählt die Gruppen, deren Auflösung sich bei beiden Varianten gegenüber dem vollständigen Bestand änderte.

| Ausgeblendete Nachweise | Geänderte Gruppen |
| --- | ---: |
| Verschiebungsindex | 0 |
| Formatierungsänderungen | 5 |
| Dateiwechsel | 18 |
| Alle JSON-Verschiebungen | 23 |
| Verschiebungsindex und alle JSON-Verschiebungen | 329 |

Im ersten Testaufbau blieb der Index im neuen direkten Zweig sichtbar. Der kombinierte Negativfall deckte diese Asymmetrie auf. Die Tabelle enthält ausschließlich den korrigierten Lauf mit identischem Nachweisangebot.

### Messung und Entscheidung

Nach einem Warmlauf je Variante folgten zwei Reihen mit je 20 Messpaaren und wechselnder Reihenfolge. Die zweite Reihe begann mit der jeweils anderen Variante. Gemessen wurde die Statusabfrage einschließlich PDO-Abruf, ohne Browser.

| Reihe | Median A | Median B | B schneller |
| --- | ---: | ---: | ---: |
| 1 | 58,30 ms | 56,58 ms | 16 von 20 |
| 2 | 58,63 ms | 56,97 ms | 15 von 20 |

Die Einzelzugriffe auf Vorgänge sanken von 5.703 auf 2.231. Die Puffertreffer der gesamten Abfrage sanken von 95.154 auf 84.928. Bei einem einzelnen Schlüssel stieg der Median in zehn Paaren von 3,08 auf 3,41 ms. Der zusätzliche Prüfzweig spart beim vollständigen Bestand rund 1,7 ms. Für diesen Gewinn lohnt es sich derzeit nicht, zwei Wege der Nachweisprüfung zu pflegen. Die produktive SQL-Abfrage bleibt unverändert.

- [x] P8as.136 · Die in P8as.131 gemessenen rund 125 ms zwischen Antwortende und zweitem Animationsframe bei der Rückkehr zu Findings erneut messen. Livewire-DOM-Aktualisierung und anschließende Browserarbeit zeitlich trennen, bevor weitere Änderungen ausgewählt werden.

## P8as.136 · Browserzeit bei der Rückkehr zu Findings

Chromium wechselte auf einer isolierten PostgreSQL-18-Kopie von Scan 85 von Findings zu Translation files und zurück. Stand war `05ce79d2f` mit den lokalen Ansichtsänderungen, 1.440 × 1.000 Pixeln und 25 Zeilen. Auf einen Warmlauf folgten zehn Messungen ohne Chromium-Tracing, fünf separate Aufzeichnungen der Browserarbeit und drei weitere mit Aufrufstellen. Alle 38 Tabwechsel zeigten das richtige Panel, jeweils eine Livewire-Antwort und 23 weiterhin verbundene Dialogelemente ohne HTTP- oder JavaScript-Fehler. Zähler und sichtbarer Text der Findings-Seite blieben stabil.

### Zeitabschnitte ohne Tracing

Die Ressourcenzeit `responseEnd` markiert das Ende des Antwortempfangs. Livewire setzt das HTML des neuen Teilbaums bereits vor dem Hook `morph`. Der Abschnitt bis `morphed` schließt den DOM-Abgleich und die zugehörigen Hooks ein. Zwei aufeinanderfolgende Aufrufe von `requestAnimationFrame` dienen wie in P8as.131 als Näherung für die Darstellung. Sie messen keinen exakten Zeitpunkt der Bildschirmausgabe.

| Abschnitt | Median (ms) | Minimum (ms) | Maximum (ms) |
| --- | ---: | ---: | ---: |
| Klick bis zweiter Frame | 494,55 | 469,40 | 723,60 |
| Antwortende bis zweiter Frame | 120,00 | 102,60 | 137,40 |
| Antwortende bis `morph` | 17,90 | 15,20 | 19,40 |
| `morph` bis `morphed` | 53,95 | 48,50 | 57,50 |
| `morphed` bis erster Frame | 32,75 | 31,00 | 36,60 |
| Erster bis zweiter Frame | 12,55 | 5,10 | 30,70 |

Die Mediane wurden separat gebildet. Jede dekodierte Findings-Antwort umfasste 1.034.452 Byte. Beim längsten Wechsel entfielen 565,8 ms auf die Anfrage, davon 354,0 ms auf die gemessene PHP-Zeit. Der Grund für diese Differenz blieb offen. Der Ausreißer ist enthalten.

### Browserarbeit und Auslöser

Die fünf separaten Aufzeichnungen ergaben im Median 5,94 ms HTML-Verarbeitung vor `morph`, 25,34 ms Layout zwischen `morphed` und dem ersten Frame sowie 2,73 ms Zeichnen zwischen den Frames. Mit Tracing dauerte der DOM-Abgleich im Median 64,8 ms. Die Aufzeichnungen dienen zur Zuordnung der Arbeit und sind getrennt von der Hauptmessung ausgewertet.

In allen drei Kontrollläufen mit Aufrufstellen begann die längste Layoutberechnung beim Lesen von `scrollLeft` in `updateAttributes()` der Flux-Komponente `table-scroll-area` (23,08 / 25,63 / 27,29 ms). Beim Einhängen registriert Flux einen `ResizeObserver` und ruft die Methode zusätzlich per `queueMicrotask` auf. Dieser Lesezugriff löst die Berechnung des ausstehenden Layouts aus. Wie viel davon vermeidbar ist, lässt sich aus dem Aufrufstapel allein nicht ableiten.

- [x] P8as.137 · Nur im isolierten Browser die initiale Scrollmessung mit einer Variante vergleichen, die den ersten ResizeObserver-Aufruf nutzt. Gesamtdauer bis zum zweiten Frame, Layoutzeit und Anzahl der Layoutberechnungen sowie Scrollhinweise bei schmalen und breiten Ansichten prüfen. Keine Änderung an Vendor-Dateien.

## P8as.137 · Erste Scrollmessung der Findings-Tabelle

Chromium verglich auf der isolierten PostgreSQL-18-Kopie von Scan 85 bei Stand `1fbecfef9` mit lokalen Ansichtsänderungen die Rückkehr von Translation files zu Findings. A verwendete die installierte Flux-Version. B ließ ausschließlich in der ausgelieferten Skriptantwort des Testbrowsers den initialen `queueMicrotask` für `table-scroll-area` aus. Der vorhandene `ResizeObserver` und der Scroll-Listener blieben aktiv. Beide Varianten nutzten denselben Server, dieselbe Datenbank und 25 Zeilen je Seite.

### Hauptmessung

Je Breite und Variante gab es einen Warmlauf und acht Messungen mit wechselnder Reihenfolge bei 1.000 Pixeln Höhe. Die Zeit vom Klick bis zum zweiten Animationsframe nach `morphed` schließt die Anfrage ein. Die Zeit ab Antwortende grenzt die Browserarbeit ein. Die beiden Frame-Intervalle beginnen bei `morphed` beziehungsweise beim ersten Frame. Alle Werte sind getrennt gebildete Mediane in Millisekunden.

| Breite | Variante | Klick bis zweiter Frame | Ab Antwortende | Bis erster Frame | Erster bis zweiter Frame |
| --- | --- | ---: | ---: | ---: | ---: |
| 800 px | A | 466,55 | 107,55 | 30,45 | 8,10 |
| 800 px | B | 468,20 | 105,20 | 2,15 | 34,75 |
| 2.400 px | A | 480,50 | 119,40 | 31,15 | 22,85 |
| 2.400 px | B | 484,60 | 124,80 | 2,40 | 52,60 |

Ab Antwortende war B in fünf von acht Paaren bei 800 Pixeln und in drei von acht Paaren bei 2.400 Pixeln schneller. Alle Findings-Antworten enthielten 1.034.452 dekodierte Byte. Die sichtbaren Texte stimmten je Breite überein.

### Layout und Scrollhinweise

Je drei separate Chromium-Aufzeichnungen pro Variante und Breite erfassten Layoutberechnungen auf dem Hauptthread ab Antwortende bis 100 ms nach dem zweiten Frame. Bei A lagen zwei Berechnungen vor. Die große fiel vor den ersten Frame, die kleine kostete rund 0,1 ms. Bei B lag eine Berechnung zwischen den Frames. Nach dem zweiten Frame gab es in diesem Zeitfenster keine weitere Layoutberechnung.

| Breite | Layoutzeit A gesamt, Median | Layoutzeit B gesamt, Median |
| --- | ---: | ---: |
| 800 px | 25,47 ms | 25,76 ms |
| 2.400 px | 28,47 ms | 29,17 ms |

Im unveränderten Tabellenbereich fehlte bei beiden Breiten ein horizontaler Überlauf. Für einen separaten Kontrolllauf begrenzte der Testbrowser den Scrollbereich zunächst auf 480 Pixel und setzte die Mindestbreite der Tabelle auf 2.900 Pixel. Bei beiden Fensterbreiten war das Attribut für den anfänglichen Scrollhinweis bei A im ersten Frame vorhanden, bei B erst im zweiten. Das belegt einen Unterschied im DOM, aber kein sichtbares Flackern. Danach stimmten beide Attribute an den Rändern, in der Mitte, bei 12 und 13 Pixeln Abstand zu beiden Rändern und nach Breitenänderungen überein.

Eine weitere Kontrolle mit unveränderten Breiten zeigte in beiden Varianten denselben horizontalen Überlauf auf Dokumentebene.

| Fensterbreite | Dokumentbreite | Breite des Flux-Scrollbereichs | Inhaltsbreite im Scrollbereich |
| --- | ---: | ---: | ---: |
| 800 px | 1.433 px | 1.360 px | 1.360 px |
| 1.440 px | 1.729 px | 1.360 px | 1.360 px |
| 2.400 px | 2.400 px | 1.990 px | 1.990 px |

Da die Inhaltsbreite der verfügbaren Breite innerhalb von `ui-table-scroll-area` entspricht, setzt Flux dort keine horizontalen Scrollhinweise. Welches Element den Platzbedarf der Seite bestimmt, ist noch offen.

### Entscheidung

Alle 116 Tabwechsel einschließlich Warm- und Kontrollläufen lieferten jeweils eine Livewire-Antwort und ein sichtbares Zielpanel ohne HTTP- oder JavaScript-Fehler. Die Zähler blieben gleich, die 23 Dialogelemente verbunden. B verschiebt die große Layoutberechnung und verzögert das Setzen des Scrollattributs. Ein verlässlicher Zeitgewinn bis zum zweiten Frame ist nicht erkennbar. Flux und die Workbench bleiben unverändert.

- [x] P8as.138 · Im isolierten Browser ermitteln, welche Elemente die Dokumentbreite bei 800 und 1.440 Pixeln bestimmen. Prüfen, ob sich der Überlauf auf die Tabelle begrenzen lässt. Dabei Scrollhinweise, fixierte Kopfzeile und erreichbare Aktionen auch bei 2.400 Pixeln kontrollieren.

## P8as.138 · Dokumentbreite im Findings-Tab

Playwright mit Chromium, 1.000 px Fensterhöhe und 25 Zeilen auf einer isolierten PostgreSQL-Kopie mit Ticket 86. Beim Ausblenden der Tabelle entfiel der Überlauf. Der direkte Flex-Kindknoten des Findings-Callouts neben dem Icon (`.ps-2.flex-1`) übernimmt über `min-width: auto` die Mindestbreite der Tabelle. Eine einzeln gesetzte Mindestbreite von null am Scrollbereich oder am Tabellencontainer änderte daran nichts.

Nur im Browser erhielt der Inhaltsbereich des äußeren Findings-Callouts über `[data-flux-tab-panel][name="findings"] > [data-flux-callout] > .flex-1` die Regel `min-width: 0`. Alle Breiten in CSS-Pixeln.

| Fenster | Dokument vorher | Dokument im Versuch | Tabelle sichtbar | Tabelleninhalt | Horizontaler Scrollweg |
| ---: | ---: | ---: | ---: | ---: | ---: |
| 800 | 1.433 | 800 | 694 | 1.360 | 666 |
| 1.440 | 1.729 | 1.440 | 1.030 | 1.360 | 330 |
| 2.400 | 2.400 | 2.400 | 1.990 | 1.990 | 0 |

Nach dem Laden und nach dem Wechsel über Translation files zurück zu Findings waren die Ergebnisse gleich. Am Anfang, in der Mitte und am Ende entsprachen die beiden Flux-Scrollattribute dem verfügbaren Scrollweg. Bei 2.400 px blieben beide aus. Beim vertikalen Scrollen blieb die erste Kopfzelle bündig am oberen Tabellenrand. „Fundstelle bearbeiten“ war in der ersten und letzten Zeile jeweils per Playwright-Probeklick erreichbar. Die Seite blieb bei `scrollX = 0`. Keine HTTP- oder JavaScript-Fehler. Der Editor wurde dabei nicht geöffnet.

- [x] P8as.139 · Nach Abstimmung die Mindestbreite lokal am äußeren Findings-Callout anpassen und die drei Fensterbreiten mit der kompilierten Anwendung erneut prüfen. Dabei auch Filter und Tastaturbedienung kontrollieren.

## P8as.139 · Seitenbreite im Findings-Tab begrenzen

Workbench 0.29.91 setzt am äußeren Findings-Callout die Mindestbreite des direkten Flex-Inhalts auf null. Bei 800 px erreichte der Tastaturfokus zunächst nur die ersten 10 px des Bearbeiten-Buttons im sichtbaren Bereich. Mit `scroll-pe-8` am lokalen Tabellenscrollbereich berücksichtigt Chromium beim Fokussieren zusätzlich 2 rem am Ende. Die Spaltenbreiten bleiben gleich.

Playwright mit Chromium und kompilierten Vite-Assets auf der isolierten PostgreSQL-Kopie mit Ticket 86 bestätigte beim Laden und nach Rückkehr von Translation files alle drei Breiten aus P8as.138. Die Kopfzeile blieb fixiert, die Scrollattribute stimmten an Anfang, Mitte und Ende. Die Bearbeiten-Buttons der ersten und letzten Zeile waren erreichbar. Der ID-Filter reduzierte 25 Zeilen auf die gesuchte Zeile und zeigte nach dem Löschen wieder 25. Beim Tabben von der Kopfzeile zum ersten Bearbeiten-Button scrollte die Tabelle um 666, 330 bzw. 0 px. Der Button war jeweils ganz sichtbar und die Seite blieb horizontal bei null. Keine HTTP- oder JavaScript-Fehler.

- [x] P8as.140 · Den anfänglichen Tastaturfokus beim direkten Aufruf und beim Tabwechsel separat im isolierten Browser untersuchen.

## P8as.140 · Anfangsfokus der Workbench-Dialoge

Playwright mit Chromium bei 1.440 × 1.000 px, isolierte PostgreSQL-Kopie mit Ticket 87. Findings und Completed jeweils direkt aufgerufen und aus dem anderen Tab angeklickt. Vor der Dialogöffnung lag der Fokus beim Direktaufruf auf `body`, nach dem Tabwechsel auf dem angeklickten Tab. Für Workflow status und Finding edit jeweils den Auslöser der ersten Zeile fokussiert und Enter gedrückt.

Im Ausgangszustand erhielt beim nativen `showModal()` zunächst der Flux-Platzhalter `[data-flux-focus-placeholder]` den Fokus. Die Ereignisaufzeichnung beider Dialoge in Findings zeigte beim Fokusverlust für denselben weiterhin verbundenen Knoten `display: none`. Nach 300 und 1.100 ms war in allen acht Fällen `document.body` aktiv. Das trat auch ohne vorherigen Tabwechsel auf.

Für die Gegenproben wurden Attribute ausschließlich im Browser unmittelbar vor `showModal()` gesetzt. Je Variante gab es acht Öffnungen.

| Ziel | Fokus nach 300 und 1.100 ms | Tab im Dialog | Escape zurück zum Auslöser |
| --- | --- | ---: | ---: |
| Ausgangszustand | body | 8/8 | 8/8 |
| Dialog mit `autofocus` | body | 8/8 | 8/8 |
| Überschrift mit `tabindex="-1"` und `autofocus` | Überschrift | 8/8 | 8/8 |

Der erste Tab führte je Dialog weiterhin zum gleichen Button. Die Gegenprobe deckt weder die Blade-Ausgabe noch den Fokus bei Validierungsfehlern oder verschachtelten Modalen ab.

- [x] P8as.141 · Nach Abstimmung den Anfangsfokus lokal auf die Überschriften von Workflow status und Finding edit setzen. In der gerenderten Anwendung Direktaufruf, Tabwechsel, Tab, Escape und die Rückkehr aus einem untergeordneten Dialog prüfen.

## P8as.141 · Fokus auf den Dialogüberschriften

Workbench 0.29.92 setzt `autofocus` und `tabindex="-1"` auf die Überschriften von Finding edit und Workflow status. Der Browser kann die Überschrift beim Öffnen fokussieren. Die laufende Tab-Reihenfolge bleibt unverändert. Ein Pest-Test prüft beide Attribute im gerenderten HTML.

Playwright mit Chromium bei 1.440 × 1.000 px auf der isolierten PostgreSQL-Kopie mit Ticket 87. Findings und Completed jeweils direkt aufgerufen und aus dem anderen Tab angeklickt. Bei allen acht Öffnungen mit Enter war die richtige Überschrift nach 300 und 1.100 ms fokussiert. Tab erreichte den ersten Button im Dialog und Escape gab den Fokus an den Auslöser in der Tabelle zurück.

Bei allen vier Öffnungen von Workflow status aus Finding edit erhielt die Überschrift des zweiten Dialogs den Fokus. Escape kehrte zum selben Workflow-Button im weiterhin offenen Editor zurück. Keine HTTP- oder JavaScript-Fehler.

- [x] P8as.142 · Im isolierten Browser prüfen, ob bei Validierungsfehlern und beim Wechsel zum Übersetzungsentwurf der vorgesehene Feldfokus erhalten bleibt.

## P8as.142 · Feldfokus nach der Dialogöffnung

Playwright mit Chromium bei 1.440 × 1.000 px auf einer isolierten PostgreSQL-Kopie mit Ticket 87 und eigener Testsitzung. Jeder Fall begann mit einem frisch geladenen Editor. Die Testwerte wurden per Livewire gesetzt. Die Aktionen im Editor wurden per Enter ausgelöst, „Zum Feld“ per Klick. Gemessen wurde nach 350 und 1.250 ms ab der Fehleraktion, dem Schließen der Bestätigung bzw. dem Erreichen des Zieltextfelds.

| Fall | Beobachtung an beiden Messpunkten |
| --- | --- |
| Findings, Schlüssel fehlt | Suche in `assignmentKey` offen und fokussiert |
| Findings, Zuweisungsgrund fehlt | Suche in `assignmentReason` offen und fokussiert |
| Completed, Änderungsgrund fehlt | Suche in `reason` offen und fokussiert |
| Completed, Quelltext kopiert | Zielfeld `value` fokussiert, vollständiger Quelltext markiert |
| Findings, erste Schlüsselzuweisung ohne Zielübersetzung | Nach der Bestätigung ist der übernommene Quelltext im Zielfeld vollständig markiert |

Die Fehleraktion steuert das Feld ausdrücklich auf Anforderung an. Die Überschrift aus P8as.141 holte sich in keinem dieser Fälle den Fokus zurück. Im Vorlauf verursachte ein künstlicher Zuweisungsgrund ohne passende Select-Option eine Flux-Meldung. Der Kontrolllauf mit einem vorhandenen Grund blieb ohne JavaScript- oder HTTP-Fehler. Die Testzuweisung betraf nur die temporäre Kopie.

- [x] P8as.143 · Die Rückkehr von Translation files zu Findings nach der Layoutkorrektur erneut messen. PHP-Zeit, Anfragezeit und Browserzeit bis zum zweiten Frame getrennt ausweisen und langsame Wechsel mit P8as.136 vergleichen.

## P8as.143 · Rückkehr zu Findings nach der Layoutkorrektur

Stand `b79f2952a` einschließlich lokaler Ansichtsänderungen, PostgreSQL-18-Kopie mit Ticket 89. Wie in P8as.136 wechselte Chromium bei 1.440 × 1.000 px von Findings zu Translation files und zurück. Ein Warmlauf, zehn Zeitmessungen und fünf separate Browseraufzeichnungen. Alle 32 Wechsel hatten genau eine Livewire-Antwort, ein sichtbares Zielpanel und 23 weiterhin verbundene Dialoge. Keine HTTP- oder JavaScript-Fehler. Bei jeder Rückkehr blieben die Zähler, der sichtbare Findings-Text und die 25 Zeilen innerhalb der Serie stabil. Die Dokumentbreite betrug 1.440 px.

### Vergleich der zehn Rückwege ohne Tracing

Die Mediane in Millisekunden wurden je Abschnitt aus den Rohdaten berechnet. SQL ist in der PHP-Zeit enthalten, PHP in der Anfragezeit. Zwei aufeinanderfolgende Frames dienen als Näherung für die Darstellung.

| Abschnitt | P8as.136 Median | P8as.143 Median | P8as.143 Min. bis Max. |
| --- | ---: | ---: | ---: |
| Klick bis zweiter Frame | 494,55 | 493,70 | 475,50 bis 540,70 |
| Anfrage bis Antwortende | 359,15 | 366,80 | 344,40 bis 387,60 |
| PHP | 354,44 | 362,38 | 337,52 bis 383,13 |
| Gemessene SQL-Ausführung | 175,81 | 184,42 | 171,79 bis 205,03 |
| Antwortende bis zweiter Frame | 120,00 | 119,95 | 105,00 bis 145,40 |
| Antwortende bis `morph` | 17,90 | 15,70 | 15,10 bis 19,60 |
| DOM-Abgleich zwischen den Hooks | 53,95 | 50,85 | 48,10 bis 56,00 |
| `morphed` bis erster Frame | 32,75 | 33,05 | 30,10 bis 35,00 |
| Erster bis zweiter Frame | 12,55 | 18,80 | 4,90 bis 35,40 |

Beim langsamsten Wechsel (540,7 ms) vergingen 18,3 ms bis zum Anfragestart, 377,0 ms für die Anfrage einschließlich 372,58 ms PHP und 145,4 ms nach Antwortende. Davon unabhängig lag die größte Differenz zwischen Anfrage und PHP bei 6,88 ms. Der frühere Ausreißer mit 723,6 ms insgesamt und 211,81 ms Differenz trat hier nicht auf. Seine Ursache bleibt offen.

Die fünf separaten Aufzeichnungen ergaben im Median 6,01 ms HTML-Verarbeitung vor `morph`, 27,39 ms Layout zwischen `morphed` und dem ersten Frame sowie 2,58 ms Zeichnen zwischen den Frames.

### Unterschied der ersten Seite

Bei weiterhin 20.241 Findings stieg die dekodierte Antwort von 1.034.452 auf 1.067.951 Byte, die Zahl der Elemente im Panel von 2.975 auf 3.065. Die aktuelle erste Seite enthält verknüpfte Zeilen. In allen zehn Läufen kam zu den zuvor 21 SQL-Ausführungen eine weitere hinzu. `GenerationEditor::page()` ruft für diese Zeilen `readWorkflowStates()` mit ausstehenden Prüfungen auf (Median 16,37 ms). Die vorherige Auswertung für `sourceCompletion` schließt diese Prüfungen aus. Der unterschiedliche Seiteninhalt lässt keine isolierte Aussage über den Zeiteffekt der Layoutkorrektur zu. Die Gesamtmediane liegen weniger als eine Millisekunde auseinander.

- [x] P8as.144 · Auf einer isolierten Kopie die zusätzliche Statusabfrage für verknüpfte Zeilen untersuchen. Ausführungsplan und Kosten für ausstehende Prüfungen bestimmen und die unterschiedlichen fachlichen Anforderungen der beiden Aufrufe abgrenzen.

## P8as.144 · Statusabfrage für verknüpfte Findings

Auf der isolierten PostgreSQL-18-Kopie von Ticket 89 wurden beim Rückweg von Translation files zu Findings die beiden Aufrufe von `readWorkflowStates()` mit ihren Parametern erfasst. Stand `20a35081c` mit lokalen Ansichtsänderungen. Die ersten 25 Zeilen enthielten genau ein verknüpftes Finding (#49267).

### Überschneidung und fachliche Grenzen

Beide Aufrufe verwendeten dieselben Publikationsdaten. Die Abschlussprüfung wählte für 514 Schlüssel je ein bestätigtes Finding aus und lieferte 1.031 Sprachzeilen (1.029 veröffentlicht, zwei Entwürfe). Die beiden Entwürfe für #49267 stimmten einschließlich Revision und Publikationsrevision exakt mit dem Ergebnis der Tabellenabfrage überein.

Die Abschlussprüfung ergänzt Dateinachweise und benötigt für ihre Entscheidung keine Unterscheidung zwischen Entwurf und ausstehender Prüfung. Die Tabellenabfrage verlangt diese Unterscheidung für die sichtbaren verknüpften Findings. Diese können außerhalb der bestätigten Menge liegen oder einen anderen Vertreter desselben Schlüssels haben. Außerdem gelten die Review-Nachweise für alle aktiven Verknüpfungen. Ein ungeprüftes Übernehmen der Entwurfszeilen könnte `review` als `draft` ausweisen.

### Messung und Ausführungsplan

Schreibgeschützte Wiederholung mit PDO, zwei Warmläufe und 20 Messungen in wechselnder Reihenfolge. Gemessen wurde `execute()` ohne Ergebnisabruf. Die Ergebnisse jeder Variante wurden nach jedem Lauf auf Stabilität geprüft. Die Gegenprobe entfernt nur den Pending-Zweig samt Join und CASE-Bedingung aus der Tabellenabfrage. Sie dient der Kostenschätzung.

| Abfrage | Median (ms) | Min. bis Max. (ms) |
| --- | ---: | ---: |
| Abschlussprüfung | 62,35 | 60,59 bis 67,56 |
| Sichtbare Zeilen | 13,55 | 12,94 bis 14,76 |
| Sichtbare Zeilen ohne Pending | 7,38 | 7,03 bis 8,77 |

Die gepaarte Differenz lag im Median bei 6,18 ms. Alle 20 Gegenproben waren schneller und ergaben hier dieselben beiden Zeilen. Der Wert umfasst auch Planungsunterschiede. Er ist keine Prognose für eine fachlich vollständige Optimierung.

Im separaten `EXPLAIN (ANALYZE, BUFFERS)` der Tabellenabfrage wurden 5.898 Blocktreffer und keine gelesenen Blöcke gezählt. Sowohl für die Freigabe als auch für die ausstehende Prüfung lief die rekursive Verfolgung der Verknüpfungen zweimal mit jeweils 125 Zeilen. Die letzten Einreichungen und Reviews hatten je Revision denselben Nutzungskontext mit 26 Verknüpfungen. Für beide Einreichungen existierte bereits eine spätere Entscheidung. Im Pending-Zweig scheiterte der Abgleich der Verknüpfungen vor dem Anti-Join. Der innere Indexzugriff auf spätere Entscheidungen hatte null Aufrufe.

- [x] P8as.145 · Isoliert testen, ob sich nach Auswahl der jeweils letzten Einreichung bereits entschiedene Fälle vor dem rekursiven Abgleich ausschließen lassen. Ergebnisse und Pläne auch bei offenen Prüfungen, Widerruf und erneuter Einreichung vergleichen.

## P8as.145 · Frühere Entscheidungsprüfung für Einreichungen

Isolierte PostgreSQL-18-Kopie von Ticket 89, Stand `f03e5706f`. A verwendet die aufgezeichnete Statusabfrage aus P8as.144. B wählt ebenfalls zuerst je Revision die jüngste Einreichung nach Ereignis-ID. In B liegt die Prüfung auf spätere Freigabe oder späteren Widerruf unmittelbar danach in einer LATERAL-Unterabfrage mit `OFFSET 0`, vor dem rekursiven Abgleich der Verknüpfungen. Der Freigabezweig bleibt gleich. Keine Produktänderung.

### Status und Kosten

Verglichen wurden alle Ergebnisfelder in Reihenfolge, mit getrennten Ausführungsplänen und wechselnder Messreihenfolge nach zwei Warmläufen. Mediane für PDO `execute()` in ms ohne Abruf. Bei #49267 war B in allen 20 Paaren schneller. Die gepaarte Ersparnis betrug im Median 4,38 ms. Im Plan sank die Zahl der Blocktreffer von 5.898 auf 2.990. Die Rekursion für offene Prüfungen entfiel für beide entschiedenen Revisionen. Die Freigabeprüfung lief weiterhin zweimal.

| Umfang | Paare | A | B |
| --- | ---: | ---: | ---: |
| Erste Seite, ein verknüpftes Finding #49267 | 20 | 13,05 | 8,86 |
| Stichprobe mit 5 verknüpften Findings | 8 | 14,91 | 10,72 |
| 25 verknüpfte Findings | 8 | 29,60 | 19,97 |
| 100 verknüpfte Findings | 8 | 81,57 | 53,76 |
| 514 verknüpfte Findings | 8 | 126,22 | 174,24 |
| Pending-Abfrage allein über alle Schlüssel | 6 | 3,78 | 7,69 |

Die Stichproben ergänzten #49267 um Vertreter aus der Abschlussprüfung, jeweils mit der Tabellenlogik einschließlich Pending. Bei 514 Findings lieferte jede Variante 1.031 identische Sprachzeilen. A prüfte die Entscheidungen über einen Hash-Anti-Join mit einem sequenziellen Durchlauf. B verwendete einen Nested-Loop-Anti-Join mit 1.029 Indexzugriffen auf die Entscheidungsereignisse. B war in allen acht Paaren langsamer. Auch die separate Pending-Abfrage mit leerem Ergebnis wurde in allen sechs Paaren langsamer.

### Kontrollfälle

Eine temporäre Kopie der Ereignistabelle mit Indizes erhielt zusätzliche Ereignisse für Revision 414. Die übrigen Tabellen blieben unverändert. Damit prüft der Versuch gezielt den Pending-Zweig, keinen vollständigen Freigabevorgang. Pro Zustand wurden zehn Paare und separate Pläne geprüft. Beide Varianten lieferten dieselben Zeilen. Revision 413 blieb durchgehend im Entwurf.

| Letztes simuliertes Ereignis für Revision 414 | Status | Rekursionen für Pending in B über beide Revisionen |
| --- | --- | ---: |
| Einreichung mit aktuellen Verknüpfungen | review | 1 |
| Freigabeereignis | draft | 0 |
| Erneute Einreichung | review | 1 |
| Widerruf | draft | 0 |
| Erneute Einreichung nach Widerruf | review | 1 |
| Neuere Einreichung ohne Verknüpfungen | draft | 0 |

Die leere jüngste Einreichung reaktivierte keine ältere. Das Freigabeereignis beendet die offene Prüfung. Für den Status approved wäre zusätzlich ein passender Freigabenachweis erforderlich.

- [x] P8as.146 · Isoliert eine mengenbasierte Vorprüfung der Entscheidungen für die angeforderten Revisionen testen. Kleine und große Mengen, offene Prüfungen und die Kosten des gemeinsamen Pending-Pfads vergleichen. Aus den bisherigen Stichproben keine feste Umschaltgrenze ableiten.

## P8as.146 · Mengenbasierte Vorprüfung der Entscheidungen

Isolierte PostgreSQL-18-Kopie von Ticket 89, Stand `1b6ac0d8d`. A ist die aufgezeichnete Statusabfrage aus P8as.144. Die Varianten beschränken den Pending-Zweig der Tabelle auf die Schlüssel der angeforderten Findings. Sie wählen die jüngste Einreichung je aktueller Revision und materialisieren nur die noch unentschiedenen Einreichungen mit passender Schlüsselversion vor der rekursiven Prüfung. Der Abgleich umfasst weiterhin sämtliche aktiven Verknüpfungen des Schlüssels.

- B prüft mit `NOT EXISTS` auf spätere Freigaben oder Widerrufe.
- C gruppiert diese Entscheidungsereignisse zuvor über alle Revisionen nach dem Revisionstext und vergleicht die höchste Ereignis-ID je Revision mit der ID der letzten Einreichung.

### Messungen

Zwei getrennte Messreihen mit jeweils eigener Referenz A. Mediane in ms für PDO `execute()` ohne Ergebnisabruf nach zwei Warmläufen, Reihenfolge paarweise gewechselt. Die Stichproben ergänzten #49267 um Vertreter aus der Abschlussprüfung. Der separate Pending-Test umfasst alle Schlüssel ohne Einschränkung auf eine Seite.

| Umfang | Paare je Reihe | A (Reihe 1) | B | A (Reihe 2) | C |
| --- | ---: | ---: | ---: | ---: | ---: |
| Erste Seite mit einem verknüpften Finding | 20 | 14,25 | 9,53 | 13,20 | 10,36 |
| 5 verknüpfte Findings | 8 | 16,04 | 10,95 | 16,02 | 12,45 |
| 25 verknüpfte Findings | 8 | 32,76 | 19,75 | 33,11 | 21,50 |
| 100 verknüpfte Findings | 8 | 88,56 | 48,98 | 92,07 | 50,40 |
| 514 verknüpfte Findings | 8 | 138,20 | 137,76 | 143,44 | 143,95 |
| Pending allein, keine offenen Einreichungen | 6 | 3,67 | 3,93 | 3,92 | 4,01 |
| Pending allein, 50 offene Einreichungen | 8 | 5,84 | 5,91 | 6,20 | 6,35 |

Bei 514 Findings blieb in B ein Nested-Loop-Anti-Join mit 1.029 Indexzugriffen auf Entscheidungen. C las die Ereignistabelle für die Entscheidungen einmal und fasste 1.217 Ereignisse zu 1.072 Revisionen zusammen. Die 1.031 Indexzugriffe auf die jeweils jüngste Einreichung blieben bestehen. Bei dieser Größe gewann B fünf und C vier von acht Paaren. Ein verlässlicher Zeitvorteil ist hier nicht erkennbar. Bei 5, 25 und 100 Findings waren beide Varianten in jedem Paar schneller.

### Kontrollfälle und Folgerung

Alle Ergebnisfelder und die Reihenfolge stimmten mit A überein. Die sechs Ereignisfolgen aus P8as.145 wurden auf temporären Ereignistabellen wiederholt. Einreichung und erneute Einreichung nach Freigabe oder Widerruf führten zu review. Ein Entscheidungsereignis oder eine jüngere Einreichung ohne Verknüpfungen ergaben bei Revision 414 wieder draft. Der getrennte Pending-Test lieferte jeweils die jüngste offene Einreichung oder keine Zeile.

Für 100 weitere Schlüssel wurde je eine Revision eingereicht und jede zweite Einreichung widerrufen. Der Pending-Zweig lieferte genau 50 offene Einreichungen. Im Tabellenstatus hatten die bestehenden Veröffentlichungen für alle 203 Sprachzeilen Vorrang. Die Simulation änderte nur Ereignisse und bildet keinen vollständigen Freigabeablauf ab.

Der gemeinsame Pending-Pfad zeigt keinen Vorteil. Eine feste Umschaltgrenze ist aus den Stichproben nicht ableitbar. Der Produktivcode bleibt unverändert.

- [x] P8as.147 · B und C im isolierten vollständigen Schritt von Translation files zu Findings gegen A messen. Für die Tabellenabfrage die tatsächlich verknüpften Zeilen erfassen und PHP-Zeit, SQL-Zeit, Browserzeit und Ergebnisgleichheit vergleichen. Den gemeinsamen Pending-Pfad unverändert lassen.

## P8as.147 · Tabwechsel mit früher Entscheidungsprüfung

Beim Wechsel von *Translation files* zu *Findings* verkürzen B und C die Statusabfrage. Für den gesamten Wechsel ist kein verlässlicher Zeitgewinn erkennbar. A bleibt im Produktivcode.

Gemessen auf Basis von `cc189f101` mit den lokalen Views und einer isolierten PostgreSQL-18-Kopie von Ticket 89 (Scan `f41207aa-c037-4aea-b5b6-b1fbf6957804`). Nur die Statusabfrage der Tabelle variierte wie in P8as.146. A verwendet die bisherige Abfrage, B prüft offene Einreichungen für die zugewiesenen Schlüssel vor der Rekursion und C gruppiert zusätzlich die Entscheidungen nach Revision. Der gemeinsame Pending-Pfad blieb unverändert.

Playwright mit Chromium, de-DE, dunkel, 1440 × 1000. Nach einer Aufwärmrunde liefen alle sechs Reihenfolgen zweimal mit je einer frischen Seite pro Dreiergruppe und getrennten Cache-Präfixen je Variante. Alle 78 Tabwechsel einschließlich Aufwärmen benötigten jeweils eine Livewire-Antwort. Es gab keine JavaScript- oder HTTP-Fehler. Bei allen 39 Rückwechseln stimmten Gesamtzahl (20.241), die 25 IDs der ersten Seite, sichtbarer Text und Workflow-Daten überein. Jede Antwort umfasste dekodiert 1.067.952 Bytes. Nur #49267 war verknüpft (de #414 und en #413, beide Entwurf). Die Messung erlaubt daher keine Aussage über Seiten mit vielen verknüpften Findings.

Mediane in Millisekunden für zwölf Rückwechsel je Variante. Die Messbereiche überschneiden sich. Der zweite Animationsframe dient als Näherung für die Anzeige im Browser.

| Messbereich | A | B | C |
| --- | ---: | ---: | ---: |
| Statusabfrage | 17,08 | 12,16 | 14,38 |
| SQL insgesamt | 204,13 | 207,00 | 205,79 |
| PHP | 399,16 | 413,51 | 409,72 |
| Anfrage | 403,40 | 418,75 | 414,15 |
| Browser nach der Antwort | 134,15 | 152,55 | 140,40 |
| Klick bis zum zweiten Animationsframe | 550,55 | 589,95 | 575,50 |

Im direkten Vergleich innerhalb derselben Runde sparte B bei der Statusabfrage im Median 4,77 ms (12 von 12 schneller), C 3,95 ms (11 von 12). Der gesamte Wechsel dauerte mit B im Median 21,35 ms länger (4 von 12 schneller), mit C 12,90 ms länger (5 von 12 schneller). Diese Werte sind Mediane der paarweisen Differenzen.

In Runde 5 benötigte C 800,6 ms. Nur hier wurde `GenerationEditor::scanRequirementSummary` bei 30 Sekunden Cache-Laufzeit neu berechnet. Die beiden zusätzlichen Abfragen (24 statt 22) kosteten 9,76 ms für den Scan-Umfang und 37,39 ms für die Fundstellen. Die Zeit für `SourceLocationSummary::inspect()` wurde nicht separat erfasst. Ohne diese gesamte Runde bleiben die paarweisen Differenzen positiv (B +24,10 ms, C +5,10 ms).

- [x] P8as.148 · Mit A auf derselben isolierten Datenbasis Cache-Treffer und Neuberechnung von `scanRequirementSummary` gezielt vergleichen. SQL, PHP-Anteil von `inspect()` und gesamte Anfrage getrennt messen und die Cache-Nutzung beim regulären Tabwechsel prüfen.

## P8as.148 · Kosten der Scan-Zusammenfassung

Die Neuberechnung von `GenerationEditor::scanRequirementSummary` verlängerte den Wechsel von *Translation files* zu *Findings* in allen zwölf Vergleichspaaren. Der Median der paarweisen Mehrzeit lag bei 78,65 ms bis zum zweiten Animationsframe.

Playwright unter denselben Bedingungen wie P8as.147 mit Variante A, Stand `27d86db10`, lokalen Views und einer frischen isolierten PostgreSQL-18-Kopie desselben Scans (Ticket 89). Für die Neuberechnung erhielt ausschließlich der Schlüssel der Zusammenfassung in der Messkopie einen einmaligen Zusatz. Die Gegenseite verwendete den regulären Schlüssel. Cache-Ereignisse und Aufrufe von `inspect()` bestätigten die Zuordnung. Je sechs Paare begannen mit Treffer bzw. Neuberechnung.

| Messbereich in ms | Treffer | Neuberechnung | Paarweise Differenz |
| --- | ---: | ---: | ---: |
| Vorbereitung des Cache-Zugriffs | 15,09 | 14,16 | −0,32 |
| SQL für Scan-Umfang | – | 8,17 | +8,17 |
| SQL für aktive Fundstellen | – | 26,91 | +26,91 |
| SourceLocationSummary::inspect() | – | 24,24 | +24,24 |
| Scan-Zusammenfassung insgesamt | 15,60 | 89,65 | +73,71 |
| Gemessene Workbench-SQL-Zeit | 193,45 | 228,36 | +33,25 |
| PHP insgesamt | 361,00 | 436,48 | +70,74 |
| Livewire-Anfrage | 365,15 | 440,70 | +70,40 |
| Klick bis zum zweiten Animationsframe | 505,45 | 577,20 | +78,65 |

Alle Spalten zeigen Mediane. Die Messbereiche überschneiden sich. Die Laufzeit von `inspect()` umfasst auch das Iterieren des PDO-Ergebnisses und Dateizugriffe. Der gesamte Cache-Callback einschließlich Snapshot-Aufbereitung dauerte im Median 68,56 ms.

In Runde 7 lief der reguläre Eintrag vor dem geplanten Treffer ab (90,50 ms für die Zusammenfassung). Dieses Paar wurde in gleicher Reihenfolge nach einer Aufwärmrunde wiederholt. Ein Kontrollversuch nach 31 Sekunden Wartezeit ergab 98,88 ms mit 24 Workbench-Abfragen, der nächste Rückwechsel 15,61 ms mit 22 Abfragen. Beide Ablaufbeobachtungen und die Aufwärmrunden sind aus dem Paarvergleich ausgenommen. Bei allen 32 Rückwechseln waren Zusammenfassung, Zähler, sichtbarer Text, 25 IDs und Workflow-Daten identisch.

Auch bei einem Treffer kostete die Versionsabfrage mit `count(*)` und `max(id)` im Median 13,90 ms. Ein einzelnes `EXPLAIN (ANALYZE, BUFFERS)` zeigte einen sequenziellen Durchlauf über 49.282 Zeilen, davon 23.139 aktiv, mit 9.096 Puffertreffern. Die Cache-Laufzeit und der Produktivcode bleiben unverändert.

- [x] P8as.149 · Auf einer isolierten Kopie prüfen, ob ein partieller Index auf `id` für aktive Findings die unveränderte Versionsabfrage beschleunigt. Plan, Laufzeit, Indexgröße und Ergebnisgleichheit vergleichen. Keine produktive Schemaänderung.

## P8as.149 · Partieller Index für aktive Findings

Auf der isolierten PostgreSQL-18-Kopie von Ticket 89 (Scan wie P8as.148, Stand `eaa17515e`) beschleunigte der partielle B-Tree-Index auf `translation_workbench_findings (id) WHERE status='active'` die Versionsabfrage in allen 20 Paaren. Der Index belegte 528 KiB. Alle Aufrufe lieferten identisch 23.139 aktive Findings und die höchste aktive ID 49.282.

| Vergleich | Bisher | Mit Index |
| --- | ---: | ---: |
| PDO-Median über 100 Aufrufe je Variante | 10,04 ms | 0,98 ms |
| PDO-Median in den letzten 13 Paaren | 9,38 ms | 0,98 ms |
| PostgreSQL-Plan | Seq Scan | Index Only Scan |
| Berührte Blöcke laut EXPLAIN | 9.096 | 66 |

Nach einem Aufwärmpaar wechselte die Reihenfolge zwischen A/B und B/A. Jede Variante lief in einer eigenen Transaktion auf derselben Tabelle. Nur B legte den Index an. Auf einen Aufwärmaufruf folgten fünf Zeitmessungen mit PDO (prepare, execute und fetch), separat `EXPLAIN (ANALYZE, BUFFERS)` und anschließend Rollback. Die Abfrage aus `scanRequirementSummary` blieb unverändert. Indexaufbau und Rollback lagen außerhalb der Messzeit.

Der Median der paarweisen Differenzen der jeweiligen fünf Aufrufe betrug 9,02 ms. In den letzten 13 Paaren meldeten beide Pläne ausschließlich Puffertreffer. Auch dort lag der Vorteil bei 8,30 ms. Nach `VACUUM (ANALYZE)` waren 9.071 von 9.096 Tabellenseiten als vollständig sichtbar markiert. Der Indexplan benötigte keine Heap-Zugriffe. Nach Schreibvorgängen kann das anders ausfallen. Die Messung erfasst weder den gesamten Tabwechsel noch die Schreibkosten. Das produktive Schema bleibt unverändert.

- [x] P8as.150 · Auf isolierten Kopien die Versionsabfrage unmittelbar nach typischen Änderungen an Findings und nach VACUUM vergleichen. Heap-Zugriffe und zusätzliche Schreibkosten des partiellen Index erfassen, bevor über eine Schemaänderung entschieden wird.

## P8as.150 · Versionsabfrage nach Schreibvorgängen

Der partielle Index aus P8as.149 beschleunigte die erste Versionsabfrage nach dem Commit in allen 48 Paaren. Auch bei 500 ersetzten Findings betrug der paarweise Vorteil im Median 9,58 ms. Für die gesamte Schreibzeit zeigte sich bei 100 und 500 Findings keine einheitliche Richtung.

| Ersetzte Findings | Direkt ohne / mit Index (ms) | Nach VACUUM ohne / mit Index (ms) | Heap-Zugriffe mit Index direkt / nach VACUUM | Schreiben ohne / mit Index (ms) | Paarweise Mehrzeit Schreiben (ms) |
| ---: | ---: | ---: | ---: | ---: | ---: |
| 1 | 11,78 / 1,00 | 11,28 / 1,07 | 13 / 4,5 | 0,54 / 0,50 | −0,04 |
| 100 | 11,59 / 1,28 | 11,21 / 1,15 | 1.224 / 367,5 | 18,42 / 18,45 | +0,79 |
| 500 | 11,79 / 2,15 | 11,15 / 1,13 | 3.673,5 / 0 | 86,84 / 86,78 | +0,18 |

Mediane aus 16 Paaren je Größe nach einer Aufwärmrunde, Reihenfolge je Runde gewechselt. Die letzte Spalte verwendet den Median der Differenzen innerhalb jedes Paars. Bei 100 und 500 Findings war das Schreiben mit Index jeweils in acht von 16 Paaren langsamer. Der Abstand der WAL-Schreibpositionen nahm im paarweisen Median um 64, 6.424 bzw. 29.592 Bytes zu. Das ist eine clusterweite Messung auf dem isolierten Server.

Stand `9af6fb7a3`, PostgreSQL 18, Ticket 89 und Scan wie P8as.148. Zwei getrennte Tabellenkopien mit den bisherigen Indizes und Fremdschlüsseln, nur eine davon mit dem zusätzlichen Index. Nach initialem `VACUUM (ANALYZE)` liefen die Größen 1, 100 und 500 fortlaufend auf beiden Kopien mit denselben über die Tabelle verteilten, jeweils neuen IDs. Analog zum Scanner markierte ein UPDATE die bisherigen Findings als obsolete. Pro Nachfolger folgte ein INSERT mit derselben Position und Verweis auf den Vorgänger. Die PDO-Schreibzeit umfasst beide Schritte ohne Commit, weitere Scan-Tabellen oder Indexaufbau.

Bei deaktiviertem Autovacuum auf den Kopien erfolgten je vier Versionsabfragen direkt nach Commit und nach manuellem VACUUM. Die Tabelle zeigt jeweils den ersten Aufruf. Der anschließende separate Messplan erfasste die Heap-Zugriffe. PostgreSQL wählte durchgehend Seq Scan ohne und Index Only Scan mit Zusatzindex. Alle 816 Abfragen einschließlich Aufwärmen bestätigten 23.139 aktive Findings und die jeweils erwartete höchste ID. Die Messung erfasst weder einen vollständigen Scan noch einen Tabwechsel. Das produktive Schema bleibt unverändert.

- [x] P8as.151 · Den Index auf isolierten Kopien beim vollständigen Wechsel von Translation files zu Findings gegen den bisherigen Stand prüfen. Katalogprüfung beibehalten, Cache-Treffer getrennt auswerten und Antwortgleichheit prüfen. Danach über eine Schemaänderung entscheiden.

## P8as.151 · Tabwechsel mit partiellem Index

Verglichen wurde der Wechsel von *Translation files* zu *Findings* mit Playwright in Chromium (de-DE, dunkel, 1440 × 1000). Zwei getrennte PostgreSQL-18-Instanzen starteten mit demselben Datenverzeichnis als Kopie nach sauberem Herunterfahren (Ticket 89, Scan wie P8as.148). A behielt Schema 14. Nur B erhielt über eine temporäre Version 15 von `WorkingGenerationSchema::upgrade` den partiellen Index aus P8as.149. Die Manifest- und Katalogprüfung blieb aktiv. Stand `23f75ffbb` mit lokalen Views und identischer Messinstrumentierung.

**Effekt des Upgrades.** Die Schemaversion fließt in den Prüfschlüssel von `SourceReplacementGroups::groupEvidence` ein. Auf B passten nach dem Upgrade 0 von 627 Nachweisen, auf A alle 627. Die Workbench prüfte auf B die Dateien bei jedem Aufruf erneut. In den 17 Paaren mit Treffern im Cache der Scan-Zusammenfassung dauerte der Tabwechsel auf B durchgehend länger (paarweiser Median +681,70 ms), obwohl die Versionsabfrage 11,68 ms einsparte. Die Nachweiserneuerung über `reserveEvidenceRenewal` und `prepareSourceEvidence` dauerte auf B einmalig 674 ms. Danach passten alle 627 Nachweise (Ticket 90). A blieb bei Ticket 89.

**Nach Erneuerung.** Mediane in Millisekunden. Die Differenz ist der Median der 18 paarweisen Differenzen B minus A.

| Messbereich | A | B | Differenz | B schneller |
| --- | ---: | ---: | ---: | ---: |
| Versionsabfrage | 13,68 | 1,32 | −12,48 | 18/18 |
| Scan-Zusammenfassung | 15,27 | 2,91 | −12,67 | 18/18 |
| Gemessene Workbench-SQL-Zeit | 192,55 | 179,65 | −13,34 | 17/18 |
| PHP insgesamt | 372,47 | 358,23 | −12,27 | 16/18 |
| Livewire-Anfrage | 376,40 | 362,40 | −13,60 | 15/18 |
| Browser nach der Antwort | 119,60 | 125,90 | +3,95 | 8/18 |
| Klick bis zum zweiten Animationsframe | 511,95 | 511,35 | −4,30 | 12/18 |

Beide Serien umfassten ein Aufwärmpaar und 18 Paare mit wechselnder Reihenfolge und frischer Seite je Variante. Nur in der ersten Serie musste B in Runde 4 die Scan-Zusammenfassung neu berechnen. Dieses Paar blieb aus dem Treffervergleich heraus. Alle 152 Tabwechsel liefen ohne Browser- oder HTTP-Fehler. Bei allen 76 Rückwechseln waren sichtbarer Text, 25 IDs, Zähler, Workflow-Daten, Scan-Zusammenfassung und Antwortgröße (1.067.950 Bytes) identisch.

**Empfehlung.** Den Index für das nächste ohnehin geplante Schema-Upgrade vormerken. Der Server spart zuverlässig Zeit, der gemessene Vorteil für den gesamten Tabwechsel liegt unter einem Prozent. Dafür lohnt sich ein eigener Versionswechsel kaum. Nach jedem Upgrade gemäß [Betriebshandbuch](../operations.md) unmittelbar `translation-workbench:renew-source-evidence` ausführen und die Abdeckung der Nachweise prüfen. Die Ticketnummer allein belegt nach einem Versionswechsel keine gültigen Prüfschlüssel. Produktivschema 14 bleibt unverändert.

- [x] P8as.152 · Für die nächste Schemaänderung prüfen, wie sich nach dem Upgrade fehlende Quellcode-Nachweise anhand der aktuellen Prüfschlüssel erkennen lassen. Zunächst den bestehenden Prüfablauf und seine Grenzen dokumentieren.

## P8as.152 · Nachweisabdeckung nach Schemawechseln

Ein veröffentlichtes Ticket belegt, welche Nachweise die Workbench zuletzt gespeichert hat. Ob sie zu den aktuellen Dateien passen, lässt sich nur durch einen Vergleich der Prüfschlüssel feststellen. In P8as.151 blieb Ticket 89 beim Upgrade aktiv, obwohl keiner der 627 bisherigen Schlüssel mehr passte.

- `SourceEvidenceStore::state` liest zum angeforderten Scan die Ticketnummern und die Prüfschlüssel des aktiven Tickets. Während einer Erneuerung können diese noch zum vorherigen Scan gehören. Die [Abfrage im Betriebshandbuch](../operations.md#source-evidence-after-a-schema-upgrade) zeigt beide Scan-IDs und Tickets.
- `GenerationEditor::publishedEvidenceFiles` ermittelt die für die Vorbereitung relevanten veröffentlichten Fundstellen. `SourceReplacementGroups::groupEvidence` gruppiert passende Aufrufe je Datei und berücksichtigt Datenbank, Schema, Generation, Schemaversion, aufgelösten Pfad, Datei-Hash und nach ID sortierte Fundstellendaten. Eine Gruppe kann viele Findings enthalten.
- `reserveEvidenceRenewal` vergleicht bei ausgeglichenen Tickets die Anzahl und die Schlüssel beider Mengen. Der Aufruf kann ein Ticket reservieren. Ein leeres Ergebnis ist auch bei belegter Sperre möglich. Der Rückgabewert eignet sich daher nicht als lesende Diagnose.
- `prepareSourceEvidence` übernimmt bekannte Treffer und prüft fehlende Gruppen. Nur vollständig bestätigte Gruppen gelangen über `verifiedFingerprints` in die neue Menge. Auch bei gleicher Ticketnummer auf beiden Seiten können Gruppen fehlen. Bei unlesbaren Dateien bricht die Vorbereitung ab. Listen prüfen fehlende Nachweise bei Bedarf erneut.

Für eine lesende Diagnose sind drei Zahlen entscheidend. Passend ist die Schnittmenge der aktuell erwarteten und der aktiven Schlüssel. Fehlend sind erwartete Schlüssel ohne Treffer, überzählig sind aktive Schlüssel außerhalb der erwarteten Menge. Überzählige Schlüssel allein bedeuten keine Lücke. Ohne aktuellen Scan, bei Lesefehlern oder einem Wechsel von Scan, Generation oder Ticket während der Prüfung ist keine belastbare Bestätigung möglich. Eine leere erwartete Menge gesondert ausweisen.

Die SQL-Abfrage wurde mit PostgreSQL 18, dem Original-DDL der beiden Nachweistabellen und synthetischen Daten in sechs Zuständen geprüft. Der Versionswechsel ließ die gespeicherte Anzahl und beide Tickets unverändert. Kein Eingriff in die Entwicklungsdatenbank.

- [x] P8as.153 · Nach Abstimmung einen rein lesenden Diagnosebefehl für Schema ab 12 vorsehen. Vorhandene Prüfschlüsselbildung wiederverwenden, Abdeckung und Ticketstatus getrennt melden und gleich große Mengen mit unterschiedlichen Schlüsseln testen.

## P8as.153 · Lesende Prüfung der Quellcode-Nachweise

Workbench 0.30.0 ergänzt `php artisan translation-workbench:check-source-evidence` für Schema ab 12. Der Befehl nutzt dieselbe Gruppenbildung wie die Erneuerung. Er vergleicht die aktuell erwarteten Prüfschlüssel mit dem aktiven Bestand und zeigt erwartete, passende, fehlende und überzählige Gruppen. Ticketstatus und Abdeckung erscheinen getrennt. Es werden weder Tickets reserviert noch Quelldateien verändert.

- Exit 0 bedeutet veröffentlichtes Ticket für den letzten abgeschlossenen regulären Scan und keine fehlenden Gruppen. Überzählige Schlüssel allein sind keine Lücke. Eine leere erwartete Menge wird ausdrücklich ausgewiesen.
- Exit 1 meldet fehlende Gruppen oder ein ausstehendes bzw. nicht angefordertes Ticket für diesen Scan.
- Exit 2 bedeutet, dass die Abdeckung nicht zuverlässig ermittelt werden konnte. Dazu gehören ein fehlender Scan, ein älteres Schema, Lesefehler oder ein während der Prüfung erkannter Wechsel des Ziels, Scans oder Nachweisstands.

Die Diagnose vergleicht Dateigruppen zum Prüfzeitpunkt. Sie sperrt keine Dateien und ersetzt keine erneute Prüfung der einzelnen Aufrufe. Sie läuft ausschließlich auf Anforderung. Der [Betriebsablauf](../operations.md#source-evidence-after-a-schema-upgrade) beschreibt die getrennte Erneuerung und Nachkontrolle.

Im isolierten PostgreSQL-Test meldete der Befehl für Ticket 89 bei 627 erwarteten und 627 gespeicherten Gruppen einen fehlenden und einen überzähligen Schlüssel (Exit 1). Betroffen war `GenerationEditor.php`. Nach der Erneuerung auf der Kopie passten mit Ticket 90 alle 627 Gruppen (Exit 0). Beide Diagnoseaufrufe liefen mit PostgreSQL-Schreibschutz und derselben Scan-ID.

## P8as.154 · Dateipfade fehlender Nachweise

- [x] Workbench 0.31.0 ergänzt `php artisan translation-workbench:check-source-evidence --details`. Unter der unveränderten Zusammenfassung erscheint bei fehlenden Nachweisen je betroffener Dateigruppe ein projektbezogener relativer Pfad in alphabetischer Reihenfolge. Die Option verwendet dieselben Gruppen und Prüfschlüssel wie die Zählung und stellt keine zusätzliche Datenbankabfrage.

Bei vollständiger Abdeckung entfällt die Liste. Überzählige gespeicherte Prüfschlüssel enthalten keinen rekonstruierbaren Pfad. Die Exit-Codes und der rein lesende Ablauf aus P8as.153 bleiben erhalten.

## P8as.155 · Kandidatensuche für sichtbare Findings

- [x] Die Laufzeit von `GenerationEditor::sharedSummaries()` und die Gruppenzuordnung mit und ohne partiellen Hashindex auf `COALESCE(raw_literal,suggested_literal)` für aktive Findings vergleichen.

Auf der isolierten PostgreSQL-18-Kopie (Schema 14, Ticket 91, Stand `34b2cba89`) belegte der Testindex 2.096 KiB. Die Abfrage blieb unverändert. PostgreSQL sucht damit die aktiven Findings zum selben Literal. Die bestehende PHP-Prüfung der Aufrufargumente bildet weiterhin die Gruppen. Der Index wurde in jeder B-Transaktion zurückgerollt.

Zwei Reihen mit je einem Aufwärmpaar und 16 Messpaaren pro Auswahl, Reihenfolge abwechselnd A/B und B/A. Die zweite Reihe aktualisierte vor jeder Variante mit `ANALYZE` die Statistiken. Die Tabelle zeigt deren Mediane in Millisekunden für die gesamte Methode einschließlich beider Abfragen, Ergebnisabruf und PHP-Gruppierung. Die Ermittlung der Seiten-IDs und der Indexaufbau liegen außerhalb der Messzeit.

| Auswahl aus offenen Findings für de | Bisher | Mit Hashindex |
| --- | ---: | ---: |
| Einzelnes Finding #49282 | 15,55 | 1,35 |
| Ein Finding zum häufigsten Literal | 16,25 | 2,56 |
| Seite 1 mit 25 Zeilen | 17,11 | 2,47 |
| Seite 2 mit 25 Zeilen | 16,80 | 1,85 |
| Seite 100 mit 25 Zeilen | 15,46 | 1,81 |
| Seite 500 mit 25 Zeilen | 16,83 | 3,97 |
| Seite 810 mit 18 Zeilen | 15,63 | 1,67 |
| Erste 100 Zeilen | 15,70 | 2,62 |

Alle 256 Messpaare mit vorgegebenen IDs waren mit Index schneller. Kandidatenzuordnungen und Zusammenfassungen pro ID stimmten jeweils vollständig überein. Für Seite 1 sank die Ausführungszeit der ersten Abfrage in Reihe 2 von 15,20 auf 0,60 ms. Der letzte Messplan zeigte 24 Indexsuchen und 142 statt 9.171 Puffertreffern. In Reihe 1 benötigte die gesamte Methode auf Seite 1 im Median 15,74 bzw. 2,30 ms.

Die zusätzliche Gegenprobe ohne ID-Vorgabe betrifft nur `candidateGroups()`. Die Zuordnung aller 15.258 Einträge war identisch. Bei 56,27 bzw. 56,76 ms und acht schnelleren Indexläufen in 16 Paaren gab es dort keinen erkennbaren Vorteil. Die Messung erlaubt keine Aussage zum gesamten Tabwechsel oder zu Schreibkosten.

**Scan-Stand.** Ticket 91 deckt laut Diagnose 627 von 627 Dateigruppen ab. Von 2.901 verifizierten Fundstellen waren 2.899 durch Scans bestätigt und 2.896 abgeschlossen. Für #49002 und #49003 in `GenerationEditor.php` fehlt die Bestätigung des aktuellen Dateihashes. Das erklärt 20.243 statt 20.241 offene Findings. Nach dem nächsten gespeicherten regulären Scan beide IDs erneut prüfen.

- [x] P8as.156 · Die beiden Indexvorschläge aus P8as.149 und P8as.155 einzeln und gemeinsam auf einer isolierten Kopie vergleichen. Zuerst Lesezeiten und Schreibkosten prüfen, bevor eine Schemaänderung erwogen wird.

## P8as.156 · Beide Indizes im Vergleich

**Scan-Stand.** Der reguläre Scan `03ceda9b-0c00-4f24-865c-7f8317fa4412` bestätigt den aktuellen Dateihash von `GenerationEditor.php` für #49002 und #49003. Beide sind abgeschlossen. Alle 2.901 verifizierten Findings sind scanbestätigt und abgeschlossen. Für Deutsch bleiben 20.238 offen. Ticket 93 ist veröffentlicht und deckt alle 627 Gruppen ohne zusätzliche Gruppen ab.

**Versuch.** Vier identische Tabellenkopien unter PostgreSQL 18 mit Schema 14 und denselben Fremdschlüsseln. A behält die bisherigen Indizes. B ergänzt den partiellen B-Baum auf `id` aus P8as.149, C den partiellen Hashindex auf `COALESCE(raw_literal, suggested_literal)` aus P8as.155. Beide gelten nur für aktive Findings. D ergänzt beide Indizes. Nach `VACUUM ANALYZE` und einer Aufwärmrunde folgen je Fall 16 Messrunden in wechselnder Reihenfolge (ABDC, BCAD, CDBA, DACB). Alle Zeiten sind Mediane in ms. Differenzen sind Mediane der paarweisen Differenzen.

**Lesen.** Gemessen wurden die Anzahl und höchste ID aktiver Findings sowie anschließend `GenerationEditor::sharedSummaries()` einschließlich PHP-Auswertung. Die IDs für offene deutsche Findings standen vorab fest. Seitenauswahl und vollständiger Tabwechsel sind nicht enthalten.

| Auswahl | A | B | C | D | Ersparnis A − D |
| --- | ---: | ---: | ---: | ---: | ---: |
| Erste ID | 29,187 | 18,919 | 16,211 | 2,525 | 26,421 |
| Seite 1 mit 25 IDs | 29,259 | 19,340 | 15,875 | 2,766 | 26,580 |
| Seite 500 mit 25 IDs | 29,166 | 19,906 | 17,325 | 3,856 | 25,241 |
| Erste 100 IDs | 29,156 | 19,808 | 16,726 | 3,707 | 25,522 |

D war in allen 64 Paaren schneller als A. Anzahl, höchste ID und Kandidatenübersichten je ID stimmten über alle Varianten überein, auch bei den Kontrollen nach dem Schreiben.

**Schreiben.** Pro Durchgang setzte ein UPDATE die ausgewählten aktiven Findings auf `obsolete`. Für jedes folgte ein einzelnes INSERT an derselben Position. Die Zeit schließt den Commit aus. Die zusätzlichen WAL-Bytes sind Näherungswerte aus der clusterweiten Änderung von `pg_current_wal_insert_lsn()`.

| Ersetzungen | A | B | C | D | Zeit D − A | WAL D − A in Bytes |
| --- | ---: | ---: | ---: | ---: | ---: | ---: |
| 1 | 0,549 | 0,473 | 0,548 | 0,511 | −0,065 | +136 |
| 100 | 18,902 | 18,671 | 19,123 | 18,640 | −0,654 | +13.648 |
| 500 | 88,634 | 87,362 | 92,457 | 91,532 | +2,797 | +68.992 |

Bei 500 Ersetzungen war D in 11 von 16 Paaren langsamer. Für kleinere Mengen zeigte sich kein konsistenter Mehraufwand bei der Laufzeit. Das WAL-Volumen nahm bei allen drei Größen im Median zu.

Die beiden Lesevorgänge für dieselben 25 unveränderten IDs von Seite 1 waren mit D direkt nach dem Commit und nach manuellem VACUUM jeweils in allen 48 Paaren schneller als mit A. Nach 500 Ersetzungen lagen die Zeiten direkt nach dem Commit bei 49,283 ms (A) und 4,303 ms (D), nach VACUUM bei 48,100 und 3,068 ms. Wegen unterschiedlicher Pufferzustände sind nur Varianten innerhalb derselben Messreihe vergleichbar. Das Anwendungsschema bleibt unverändert.

- [x] P8as.157 · Beide Indizes gemeinsam beim vollständigen Tabwechsel von Translation files zu Findings auf isolierten Kopien mit dem bisherigen Stand vergleichen. Katalogprüfung aktiv lassen, Quellcode-Nachweise nach dem Testupgrade erneuern und mit `check-source-evidence` kontrollieren. Cache-Treffer getrennt auswerten.

## P8as.157 · Tabwechsel mit beiden Indizes

**Versuchsaufbau.** Chromium wechselte mit Playwright von *Translation files* zurück zu *Findings* (de-DE, dunkel, 1440 × 1000). Grundlage war Stand `c2ffd2309` mit denselben lokalen Views und derselben Messinstrumentierung für beide Varianten. Zwei isolierte PostgreSQL-18-Instanzen starteten mit Kopien desselben sauber heruntergefahrenen Clusters mit dem Scan-Stand aus P8as.156. A behielt Schema 14. B erhielt über ein temporäres Upgrade auf Schema 15 beide partiellen Indizes aus P8as.156. Die Manifest- und Katalogprüfung blieb aktiv.

**Nachweise.** Nach dem Testupgrade passten auf B 0 von 627 Nachweisen. Die Erneuerung dauerte einmalig 651 ms. Vor der Browsermessung bestätigte `translation-workbench:check-source-evidence` auf A (Ticket 93) und B (Ticket 94) jeweils 627 passende Gruppen ohne fehlende oder zusätzliche Gruppen. Die Tickets beziehen sich auf die Testkopien.

**Messung.** Nach einem Aufwärmpaar folgten 14 Paare mit wechselnder Reihenfolge und einem frischen Browserkontext je Variante. Gemessen wurde vom Klick bis zum zweiten Animationsframe nach der Livewire-Aktualisierung. Die Tabelle enthält nur Paare mit Cache-Treffern für die Scan-Zusammenfassung auf beiden Seiten. Zeiten in ms, jeweils als Median. Die Differenz ist der Median der paarweisen Differenzen B minus A. Die Messbereiche überschneiden sich.

| Messbereich | A | B | Differenz | B schneller |
| --- | ---: | ---: | ---: | ---: |
| Versionsabfrage | 12,78 | 1,12 | -11,64 | 13/13 |
| SQL für Kandidatenübersichten | 18,44 | 2,08 | -16,36 | 13/13 |
| Erfasste Workbench-SQL-Zeit | 169,16 | 139,45 | -27,76 | 13/13 |
| PHP insgesamt | 339,67 | 312,96 | -26,33 | 12/13 |
| Livewire-Anfrage | 344,00 | 317,10 | -26,60 | 12/13 |
| Browser nach der Antwort | 123,50 | 114,70 | -7,10 | 10/13 |
| Klick bis zum zweiten Animationsframe | 487,70 | 448,20 | -33,80 | 12/13 |

**Cache und Gleichheit.** In Runde 6 benötigte A bei einem Cache-Fehlschlag 97,74 ms für die Scan-Zusammenfassung und 575,8 ms für den Tabwechsel. B benötigte mit Cache-Treffer 2,52 bzw. 441,2 ms. Dieses Paar blieb außerhalb der Tabelle. Alle 60 Tabwechsel der Messserie verliefen ohne Browser- oder HTTP-Fehler. Bei allen 30 Rückwechseln waren die 25 IDs, der sichtbare Text, alle Tab-Zähler (20.238 offene Findings), die Scan-Zusammenfassung und die Antwortgröße (1.056.300 Bytes) gleich. Die erste Seite enthielt keine verknüpften Findings. Ein Vorlauf ohne vollständigen UI-Snapshot wurde vor der Messserie verworfen.

**Bewertung.** In 12 von 13 vergleichbaren Paaren war der vollständige Wechsel mit beiden Indizes schneller. Die paarweise Ersparnis betrug im Median 33,8 ms bzw. 7,1 %. Davon lassen sich rund 28 ms durch die gemessenen SQL-Zeiten erklären. Der Unterschied nach Eingang der Antwort lässt sich den Indizes nicht sicher zuschreiben. Angesichts der Schreibkosten aus P8as.156 empfehlen wir beide Indizes gemeinsam für das nächste Schema-Upgrade. Die Entwicklungsdatenbank bleibt bei Schema 14.

- [x] P8as.158 · Nach Abstimmung beide partiellen Indizes in Schema 15 des Pakets aufnehmen. Neuinstallation, Upgrade von 14, Katalogprüfung und Erneuerung der Nachweise isoliert testen. Das Upgrade der Entwicklungsdatenbank separat abstimmen.

## P8as.158 · Schema 15 im Paket

Workbench 0.32.0 enthält beide partiellen Indizes aus P8as.156 für aktive Findings. Neuinstallationen verwenden Schema 15. Bestehende Installationen behalten ihre Version bis zum expliziten Upgrade.

Der isolierte PostgreSQL-18-Test `tests/Integration/TranslationWorkbench/source-replacement.php` bestand alle 977 Prüfungen. Für jedes Ausgangsschema von 2 bis 14 entsprach der aktualisierte Katalog der Neuinstallation. Geprüft wurden auch die Indexdefinitionen, die Sperre bei konkurrierenden Schreibzugriffen, die Wiederholung des Upgrades und die Ablehnung eines fehlenden Hashindex.

Auf einer isolierten Kopie des Scans `03ceda9b-0c00-4f24-865c-7f8317fa4412` bestätigte `check-source-evidence` mit Schema 14 alle 627 Gruppen. Direkt nach dem Upgrade auf 15 passte keine Gruppe mehr (Exit 1). Nach `renew-source-evidence` deckte Ticket 94 der Kopie alle 627 Gruppen ohne zusätzliche Einträge ab (Exit 0). Ein erneutes Upgrade blieb ohne Änderung.

- [x] P8as.159 · Nach separater Freigabe die Entwicklungsdatenbank sichern, eine Schreibpause einhalten und Schema 14 auf 15 aktualisieren. Anschließend den Katalog prüfen, die Nachweise gemäß [Betriebshandbuch](../operations.md#source-evidence-after-a-schema-upgrade) erneuern und die vollständige Abdeckung sowie unveränderte Finding-Zähler kontrollieren.

## P8as.159 · Schema 15 in der Entwicklungsdatenbank

Am 2. Januar 2027 wurde die lokale Datenbank `buergerfrs` vor dem Upgrade als privates PostgreSQL-Archiv gesichert und mit `pg_restore` vollständig ausgelesen. Der lokale Horizon-Dienst wurde mit dem aktuellen Paketstand neu gestartet. Während der kurzen Worker-Pause gab es vor dem Upgrade keine konkurrierenden Schreibsperren oder offenen Veröffentlichungsläufe. Nach dem Upgrade und der Kontrolle lief der Supervisor wieder.

- `translation-workbench:upgrade-scan-schema --apply` aktualisierte `current_generation_v2` von 14 auf 15. Die Katalogprüfung bestätigte beide gültigen Indizes. PostgreSQL plante für Anzahl und höchste aktive ID einen Index Only Scan auf `workbench_active_id` und für die Literalsuche nach `Save` einen Bitmap Index Scan auf `workbench_active_literal`.
- Die Generation und der reguläre Scan `03ceda9b-0c00-4f24-865c-7f8317fa4412` blieben gleich. Die Prüfsummen über alle 49.282 Findings (23.139 aktiv) und 528 Veröffentlichungsläufe stimmen mit der Sicherungsvorprüfung überein. Alle 528 Benutzerzuordnungen sind gültig.
- Nach `translation-workbench:renew-source-evidence` bestätigte `translation-workbench:check-source-evidence` Ticket 94 mit 627 von 627 Gruppen ohne zusätzliche Einträge. Wie vor dem Upgrade bei Ticket 93 stimmten die gespeicherten Nachweise mit der direkten Dateiprüfung überein.
- Für Deutsch blieben alle 13 Zähler bei allen drei Benutzerfiltern unverändert. Die Gesamtansicht zeigt 20.238 offene Findings, 2.901 abgeschlossene und keine Quellcodeprobleme.

- [x] P8as.160 · Die beiden Abfragen im lokalen Datenbestand schreibgeschützt mit tatsächlichen Laufzeiten und Puffertreffern prüfen. Insbesondere die Tabellenzugriffe beim Index Only Scan mit den Messungen auf den frisch gewarteten Kopien vergleichen.

## P8as.160 · Abfragepläne im lokalen Datenbestand

Schreibgeschützte Messung auf Schema 15 mit Ticket 94 (627 von 627 Gruppen, Scan wie P8as.159). Die erste Reihe folgt P8as.156 mit vorab bestimmten IDs aus 20.238 offenen Findings für Deutsch. Nach einer Aufwärmrunde liefen 20 Runden mit wechselnder Reihenfolge. Die 80 Aufrufe lieferten durchgehend 23.139 aktive Findings, die höchste aktive ID 49.282 und identische Kandidatenübersichten je Auswahl.

Mediane in ms. Die Versionsabfrage umfasst PDO-Vorbereitung, Ausführung und Abruf. Die Übersicht umfasst `sharedSummaries()` einschließlich PHP. Die Gesamtdauer wurde je Aufruf direkt gemessen. Die letzte Spalte zeigt Variante D aus P8as.156 nach `VACUUM ANALYZE`. Die beiden Reihen sind zeitlich getrennt und messen keinen vollständigen Tabwechsel.

| Auswahl | Version | Übersicht | Gesamt lokal | Gesamt Kopie |
| --- | ---: | ---: | ---: | ---: |
| Erste ID | 1,961 | 1,834 | 3,886 | 2,525 |
| Seite 1 mit 25 IDs | 1,989 | 2,136 | 4,184 | 2,766 |
| Seite 500 mit 25 IDs | 1,967 | 3,267 | 5,276 | 3,856 |
| Erste 100 IDs | 2,100 | 3,552 | 5,650 | 3,707 |

**Versionsabfrage.** In den separaten Plänen mit `EXPLAIN (ANALYZE, BUFFERS)` nutzte PostgreSQL `workbench_active_id` per Index Only Scan. Für 8.929 Einträge prüfte es die Sichtbarkeit in der Tabelle. Der Plan meldete 3.213 Puffertreffer und keine nachgeladenen Blöcke. Laut Katalog waren 4.641 von 10.694 Tabellenseiten vollständig sichtbar. Die ältere gewartete Kopie in P8as.149 kam bei gleicher aktiver Anzahl mit 66 Puffertreffern und ohne Heap-Zugriffe aus. Auf der Kopie aus P8as.156 dauerte die Versionsabfrage für Seite 1 im Median 0,971 ms.

Eine zweite schreibgeschützte Transaktion verglich den normalen Plan mit einem sequenziellen Scan derselben Tabelle. Nur für die Gegenprobe waren Indexpläne per `SET LOCAL` deaktiviert. Nach einem Aufwärmpaar war der Index in allen 20 Paaren mit wechselnder Reihenfolge schneller. Die Mediane lagen bei 2,00 und 11,24 ms, die paarweise Ersparnis bei 9,21 ms. Der letzte sequenzielle Plan meldete 10.694 Puffertreffer ohne nachgeladene Blöcke.

**Kandidatensuche.** Die erste Abfrage von `sharedSummaries()` verwendete für alle vier Auswahlen `workbench_active_literal`. Auf Seite 1 und 500 gab es jeweils 24 Hashindex-Suchen. Seite 1 lieferte 43 Zeilen bei 139 Puffertreffern, Seite 500 lieferte 485 Zeilen bei 480 Treffern. Beide Pläne enthalten auch die Primärschlüsselsuchen. Kein Plan dieser Kandidatenabfrage musste Blöcke nachladen.

**Folgerung.** Beide Indizes bleiben sinnvoll. Der Abstand der Versionsabfrage zur gewarteten Kopie beträgt etwa eine Millisekunde. Dafür empfehlen wir derzeit keine Änderung am Autovacuum. Die Messungen haben weder die Daten noch die Wartungseinstellungen verändert.

- [x] P8as.161 · Auf einer isolierten Kopie mit Schema 15 die Laufzeit von `readWorkflowStates()` für die Abschlussprüfung nach Planabschnitten aufschlüsseln. Die Messung aus P8as.157 lag mit beiden Indizes bei rund 68 ms. Frühere Versuche zur Prüfung ausstehender Einreichungen berücksichtigen.

## P8as.161 · Abschlussprüfung mit Schema 15

**Aufbau.** Isolierte PostgreSQL-18-Kopie nach `VACUUM (ANALYZE)` und `CHECKPOINT`, Stand `26c5ecb17`, Scan `03ceda9b-0c00-4f24-865c-7f8317fa4412`, Ticket 94 mit 627 von 627 Gruppen. Die Messung übernahm SQL und Parameter von `readWorkflowStates()` aus der Abschlussprüfung der ersten Seite mit 20.238 offenen Findings für Deutsch. Für 514 Schlüssel lieferten alle regulären Ausführungen dieselben 1.031 Sprachzeilen in gleicher Reihenfolge, alle veröffentlicht. Die Abfrage verwendet `includePending=false`. Die in P8as.145 bis P8as.147 untersuchten offenen Einreichungen gehören zur separaten Abfrage für sichtbare verknüpfte Zeilen.

**Laufzeiten.** In einer schreibgeschützten Transaktion folgten auf zwei Warmläufe 20 Runden mit wechselnder Reihenfolge. PDO benötigte im Median 59,74 ms für Vorbereitung und Ausführung und 59,92 ms einschließlich Abruf. Die rund 68 ms aus P8as.157 stammen aus dem Browserlauf mit anderer Messumgebung. Aus der Differenz lässt sich kein Effekt des Schemawechsels ableiten.

Bei `EXPLAIN (ANALYZE, BUFFERS)` betrug die Ausführungszeit ohne Knotenzeiten 60,43 ms, mit Knotenzeiten 65,17 ms. Alle 40 Pläne meldeten 89.274 Puffertreffer, keine nachgeladenen Blöcke und keine temporären Lese- oder Schreibzugriffe. Die Tabelle zeigt Mediane aus den 20 zeitlich aufgeschlüsselten Plänen. Die Zeiten enthalten untergeordnete Arbeit und überlappen sich. Bei wiederholten Knoten ist die Zeit je Durchlauf mit der Anzahl der Durchläufe multipliziert und daher gerundet.

| Planabschnitt | Durchläufe | Zeit in ms | Puffertreffer |
| --- | ---: | ---: | ---: |
| Freigabeprüfung insgesamt (`approved`) | 1 | 61,89 | 86.080 |
| Auflösung der 516 unterschiedlichen Verwendungsgruppen (`resolved`) | 1 | 54,16 | 79.191 |
| Verknüpfungsketten einschließlich Start (`usage_walk`) | 516 | 37,67 | 75.443 |
| Davon rekursive Schritte | 3.183 | 28,65 | 58.103 |
| Prüfung entfernter Findings | 516 | 6,97 | 643 |
| Davon zeitbezogene Abfrage der entfernten IDs | 54 | 5,72 | 643 |

**Einordnung.** Wie in P8as.131 kostet die Auflösung historischer Verknüpfungen am meisten Zeit. Auf 5.704 Nachfolgersuchen kamen 5.650 Zugriffe auf Vorgänge und ebenso viele auf die erste Zuordnung. Gemeinsame Rekursion und die Vorprüfung von Scan-IDs brachten in P8as.133 und P8as.135 nur geringe Vorteile.

Eine separate Zählung mit denselben Eingaben und denselben Auswahlbedingungen ergab 54 unterschiedliche Entfernungskandidaten für 36 Schlüssel, aber nur 15 unterschiedliche Zeitpunkte. Die größte Gruppe enthielt fünf Kandidaten. Der allgemeine Rückfall auf alle Scanbelege wurde in den gemessenen Plänen nie ausgeführt. Die 5,72 ms für die zeitbezogene Suche umfassen auch die weiterhin notwendige Prüfung der IDs. Der mögliche Gewinn durch Wiederverwendung ist entsprechend begrenzt.

- [x] P8as.162 · Auf einer isolierten Kopie prüfen, ob sich die entfernten IDs je Zeitpunkt einmal auslesen lassen. Mit P7j vergleichen und numerische IDs, überlappende Belege, fehlende Treffer, die Grenze von 32 und den vollständigen Rückfall prüfen. Ergebnisse und Laufzeit der gesamten Statusabfrage vergleichen.

## P8as.162 · Entfernungsnachweise je Zeitpunkt

Auf einer isolierten PostgreSQL-18-Kopie mit Schema 15 und Ticket 94 (627 von 627 Gruppen) verwendeten beide Varianten die Parameter der Abschlussprüfung für die erste Seite der 20.238 offenen Findings für Deutsch. Stand `672701519`, Scan wie P8as.161. A verwendet die bestehende Abfrage aus P7j. B sammelt nach der unveränderten Rekursion aktive Verknüpfungen und mögliche Entfernungen je Verwendungsgruppe. Für Gruppen mit aktiven Verknüpfungen und bis zu 32 Entfernungen liest B die numerisch zu prüfenden JSONB-Elemente je unterschiedlichem Zeitpunkt einmal in ein Array. Bei fehlendem Treffer oder größeren Gruppen bleibt die vollständige Suche über alle abgeschlossenen Scans erhalten.

Alle 516 aufgelösten Gruppen sowie alle 1.031 veröffentlichten Sprachzeilen einschließlich Reihenfolge stimmten überein. Die separat aufgezeichneten Pläne zeigten 54 bzw. 15 Suchen im Zeitindex. Im zeitbezogenen Teilplan sanken die Puffertreffer von 643 auf 179 und in der gesamten Abfrage von 89.274 auf 88.810. Beide Varianten durchliefen die Verknüpfungsketten 516-mal.

### Gesamte Statusabfrage

Gemessen wurde die SQL-Abfrage einschließlich PDO-Vorbereitung und Ergebnisabruf nach zwei Aufwärmpaaren mit wechselnder Reihenfolge. Die Zeiten sind Mediane in ms. Die Ersparnis ist der Median der paarweisen Differenzen A minus B. Die zweite Reihe verwendete jeweils die ersten angegebenen Schlüssel der erfassten Eingabe.

| Auswahl | A | B | Ersparnis | B schneller |
| --- | ---: | ---: | ---: | ---: |
| 514 Schlüssel, erste Reihe | 55,675 | 52,198 | 3,849 | 38/40 |
| 514 Schlüssel, zweite Reihe | 54,803 | 52,318 | 2,811 | 10/12 |
| 1 Schlüssel | 3,089 | 3,161 | −0,016 | 5/12 |
| 8 Schlüssel | 3,864 | 3,997 | −0,154 | 4/12 |
| 32 Schlüssel | 8,105 | 7,846 | 0,410 | 8/12 |
| 128 Schlüssel | 24,337 | 22,786 | 1,884 | 11/12 |
| 514 Schlüssel, erzwungener Rückfall | 126,796 | 128,343 | 1,149 | 8/12 |

Für den Rückfall wurde ausschließlich in der Vergleichsabfrage der gesuchte Zeitpunkt um 100 Jahre verschoben. Beide Varianten lieferten dieselben Ergebnisse wie mit den ursprünglichen Zeitpunkten. Die vollständige Suche bleibt teuer.

### Kontrollfälle und Entscheidung

15 synthetische Fälle ersetzten die Eingabe der Nachweisprüfung und die Scanbelege innerhalb der Testabfrage. Beide Varianten lieferten die erwarteten Ergebnisse für numerische IDs, Strings, verschachtelte IDs, fehlende oder doppelte Einträge, überlappende Belege, andere Zeitpunkte, falsche Vorgangsart, ungültige Arrayform und Gruppen mit bis zu 1.000 Entfernungen. Bei 32 passenden Entfernungen zeigten die Pläne 32 zeitbezogene Suchen für A und eine für B. Bei 33 nutzten beide ausschließlich die vollständige Suche. Ein Treffer zu einem anderen Zeitpunkt wurde auch bei 32 Kandidaten über den Rückfall gefunden.

Der Vorteil für die volle Abschlussprüfung ist reproduzierbar, für kleine Mengen fehlt ein verlässlicher Gewinn. Die zusätzliche SQL-Struktur bleibt vorerst auf den Versuch beschränkt. Paket und Entwicklungsdatenbank blieben unverändert.

- [x] P8as.163 · Auf einer isolierten Kopie A und B beim vollständigen Wechsel von Translation files zu Findings vergleichen. Cache-Treffer getrennt auswerten. Nur bei einem verlässlichen Vorteil für die Gesamtzeit eine Übernahme in die Abschlussprüfung erwägen.

## P8as.163 · Gebündelte Entfernungsnachweise beim Tabwechsel

Playwright wechselte in Chromium von *Findings* zu *Translation files* und zurück. Variante A verwendet die bestehende Abschlussprüfung. Nur für B ersetzte die temporäre Testanwendung die Auflösung in der Abschlussabfrage durch die gebündelte Variante aus P8as.162. Beide verwendeten dieselbe isolierte PostgreSQL-18-Kopie mit Schema 15, denselben Testbenutzer und getrennte Cache-Präfixe. Stand `06731b50a` mit lokalen Ansichtsänderungen, Workbench 0.32.0, de-DE, dunkel, 1.440 × 1.000 Pixel.

Auf ein Aufwärmpaar folgten 24 Messpaare mit wechselnder Reihenfolge und frischem Browserkontext pro Variante. Die Messung reicht vom Klick auf *Findings* bis zum zweiten Animationsframe nach der Livewire-Aktualisierung. Die SQL-Zeit umfasst die erfassten Aufrufe von `PDOStatement::execute()` auf der Workbench-Verbindung. Die Teilzeiten überschneiden sich. Die Tabelle zeigt Mediane in ms für Paare mit Treffern im Cache der Scan-Zusammenfassung auf beiden Seiten. Die Differenz ist der Median der paarweisen Differenzen B minus A.

| Messbereich | A | B | Differenz | B schneller |
| --- | ---: | ---: | ---: | ---: |
| Statusabfrage | 70,54 | 67,87 | -3,75 | 18/23 |
| Erfasste Workbench-SQL-Zeit | 141,73 | 137,92 | -3,83 | 17/23 |
| PHP insgesamt | 310,17 | 311,28 | 2,70 | 11/23 |
| Livewire-Anfrage | 314,20 | 315,20 | 3,00 | 11/23 |
| Browser nach der Antwort | 118,80 | 124,30 | 2,90 | 9/23 |
| Klick bis zum zweiten Animationsframe | 456,60 | 459,80 | 1,60 | 11/23 |

**Cache und Ergebnisgleichheit.** Die Kopie enthielt Ticket 94 und Scan `03ceda9b-0c00-4f24-865c-7f8317fa4412`. Nur in Runde 6 musste A die Scan-Zusammenfassung neu berechnen (23 statt 21 erfasste SQL-Aufrufe). Dieser Wechsel dauerte 542,5 ms gegenüber 430,7 ms bei B mit Cache-Treffer. Das Paar blieb außerhalb der Tabelle. Bei allen 23 übrigen Paaren blieben beide Varianten unter 500 ms.

Alle 100 Tabwechsel einschließlich Aufwärmen liefen mit jeweils einer Livewire-Antwort ohne HTTP- oder JavaScript-Fehler. Bei den 50 Rückwechseln stimmten die 25 sichtbaren IDs, der Text, die Tab-Zähler mit 20.238 offenen Findings, die Scan-Zusammenfassung und die Statusdaten für 514 Schlüssel mit 1.031 Sprachzeilen überein. Die dekodierte Antwort umfasste jedes Mal 1.056.300 Bytes.

**Entscheidung.** Die Statusabfrage sparte in beiden Reihenfolgen Zeit. Beim gesamten Wechsel hing die Richtung des Unterschieds von der Reihenfolge ab. Bei A vor B dauerte B im paarweisen Median 8,6 ms länger, bei B vor A war B 3,4 ms schneller. Insgesamt gewann B nur 11 von 23 Paaren. Damit rechtfertigt die SQL-Ersparnis von 3,75 ms die zusätzliche Komplexität für diesen Tabwechsel nicht. Die bisherige Abschlussprüfung bleibt aktiv.

- [x] P8as.164 · Auf der isolierten Kopie mit Schema 15 die elf Tabs in Menüfolge wie in P8as.124 messen. Überschreitungen von 500 ms nach Cache-Status, Serverzeit und Browserzeit aufschlüsseln und daraus die nächste Priorität ableiten.

## P8as.164 · Elf Tabs mit Schema 15

Chromium durchlief mit Playwright die Menüfolge aus P8as.124 auf einer isolierten PostgreSQL-18-Kopie. Workbench 0.32.0 auf `b5ffb115e` mit lokalen Ansichtsänderungen und der bestehenden Abschlussabfrage, de-DE, dunkel, 1.440 × 1.000 Pixel. Jede Runde begann in einem frischen Browserkontext auf Findings mit geladenen Zählern. Die zehn Messrunden nach der Aufwärmrunde verwendeten denselben Anwendungscache. Der initiale Seitenaufruf ist in den Wechselzeiten nicht enthalten.

Die Tabelle zeigt Mediane, den höchsten Einzelwert und die Anzahl der Wechsel unter 500 ms. Zeiten in ms vom Klick bis zum zweiten Animationsframe nach der Livewire-Aktualisierung. PHP enthält die gemessenen `PDOStatement::execute()`-Aufrufe der Workbench-Verbindung. Der Browseranteil beginnt am Antwortende. Anforderungsstart und Übertragung sind in der Gesamtzeit enthalten. Die Antwortgröße ist dekodiert. P8as.124 umfasst fünf Runden mit anderem Scan, anderen Views und älterem Paketstand. Der Vergleich zeigt die Entwicklung über mehrere Änderungen.

| Tab | Zähler | P8as.124 | Gesamt | PHP | PDO | Browser | Antwort (kB) | Maximum | Unter 500 ms |
| --- | ---: | ---: | ---: | ---: | ---: | ---: | ---: | ---: | ---: |
| In progress | 0 | 224 | 211 | 121 | 42 | 76 | 600 | 227 | 10/10 |
| Translations | 617 | 398 | 377 | 246 | 149 | 113 | 1007 | 384 | 10/10 |
| Review | 0 | 176 | 178 | 94 | 20 | 69 | 589 | 260 | 10/10 |
| Publication | 0 | 283 | 277 | 200 | 128 | 65 | 582 | 296 | 10/10 |
| Published | 1066 | 325 | 299 | 160 | 35 | 117 | 1324 | 326 | 10/10 |
| Source code replacement | 0 | 379 | 329 | 243 | 128 | 66 | 599 | 363 | 10/10 |
| Source issues | 0 | 206 | 178 | 108 | 11 | 59 | 606 | 391 | 10/10 |
| Completed | 2901 | 465 | 446 | 307 | 136 | 114 | 1321 | 463 | 10/10 |
| Source usage | 59 | 240 | 252 | 107 | 11 | 106 | 844 | 336 | 10/10 |
| Translation files | 28 | 333 | 341 | 209 | 20 | 115 | 1284 | 348 | 10/10 |
| Findings | 20238 | 493 | 455 | 307 | 145 | 111 | 1056 | 459 | 10/10 |

**Ergebnis.** Auf der Kopie mit Ticket 94 und Scan `03ceda9b-0c00-4f24-865c-7f8317fa4412` lagen 110 von 110 gemessenen Wechseln unter 500 ms. Der langsamste Wechsel führte zu Completed (463,1 ms). Alle 121 Wechsel einschließlich Aufwärmen lieferten jeweils eine Livewire-Antwort und ein sichtbares Zielpanel ohne HTTP- oder JavaScript-Fehler. Die 13 Zähler und der sichtbare Text je Tab blieben über die Messrunden stabil. Der Median der summierten Wechselzeiten pro Runde sank von 3.640 auf 3.383 ms (rund 7,1 %). Source code replacement enthielt diesmal keine Einträge, in P8as.124 waren es drei.

**Cache.** Bei drei Wechseln meldete der Workbench-Cache mindestens einen Fehlschlag. Die Tabelle vergleicht jeden Einzelfall mit dem Median der neun Wechsel desselben Tabs ohne gemeldeten Fehlschlag. Die PDO-Zeit ist in PHP enthalten.

| Runde und Tab | Neu berechnet | Gesamt (ms) | PHP (ms) | PDO (ms) | Browser (ms) | Gesamt bei Treffern (ms) |
| --- | --- | ---: | ---: | ---: | ---: | ---: |
| 4 · Review | Scan-Zusammenfassung | 259,6 | 165,0 | 52,9 | 80,9 | 177,2 |
| 4 · Source issues | Quellcodeprobleme | 391,4 | 298,6 | 179,2 | 75,1 | 176,8 |
| 8 · Source usage | Scan-Zusammenfassung | 335,6 | 184,1 | 49,5 | 115,0 | 251,1 |

Bei Source issues gab es zwei Fehlmeldungen für denselben Cache-Schlüssel und einen Schreibvorgang. Vom ersten Fehlschlag bis zum Speichern vergingen 195,2 ms. Bei den zwei Neuberechnungen der Scan-Zusammenfassung waren es 72,9 und 74,0 ms.

**Priorität.** Findings und Completed hatten in allen zehn Runden einen Treffer für die Scan-Zusammenfassung. Der Zeitpuffer bis zum Ziel betrug beim jeweils langsamsten Wechsel nur 40,6 bzw. 36,9 ms. P8as.163 zeigte bei Findings bereits einen Wechsel von 542,5 ms mit Neuberechnung. Die aktuelle Reihe belegt daher die Zielerreichung für die gemessene Menüfolge, lässt die beiden Fälle mit abgelaufenem Cache aber offen.

- [x] P8as.165 · Für Findings und Completed jeweils einen Cache-Treffer mit einer gezielten Neuberechnung der Scan-Zusammenfassung auf der isolierten Testkopie vergleichen. Reihenfolge wechseln, alle übrigen Caches beibehalten und Zielüberschreitungen nach Server- und Browserzeit aufteilen.

## P8as.165 · Tabwechsel bei abgelaufener Scan-Zusammenfassung

Playwright wechselte von *Translation files* zu *Findings* und von *Source issues* zu *Completed*. Gleicher Browseraufbau wie in P8as.164, Stand `e13d9c4a9` mit lokalen Ansichtsänderungen, isolierte PostgreSQL-18-Kopie mit Schema 15. Nach einer Aufwärmrunde folgten zwölf Runden mit frischem Browserkontext je Runde. Je sechs Paare pro Tab begannen mit einem Treffer bzw. einer Neuberechnung. Auch die Reihenfolge der beiden Tabs wechselte.

Vor dem Zielklick setzte eine separate Anfrage nur die Ablaufzeit des vorhandenen Eintrags für `tw-source-location-summary` auf 30 Sekunden in der Zukunft oder fünf Sekunden in der Vergangenheit. Alle übrigen Caches liefen regulär weiter. Die Vorbereitung zählt nicht zur Wechselzeit. Die Verteilung der beiden Fälle im Alltag lässt sich aus dieser gezielten Messung nicht ableiten.

Zeiten in ms vom Klick bis zum zweiten Animationsframe nach dem Livewire-Update. PHP enthält die gemessenen SQL-Aufrufe der Workbench-Verbindung. Die Browserzeit beginnt am Antwortende. Die Gesamtzeit enthält zusätzlich den Vorlauf bis zur Anfrage und die Übertragung. Die Spalten bis einschließlich Browser zeigen Mediane.

| Tab | Scan-Zusammenfassung | Gesamt | PHP | SQL | Browser | Maximum gesamt | Unter 500 ms |
| --- | --- | ---: | ---: | ---: | ---: | ---: | ---: |
| Findings | Treffer | 445,5 | 305,8 | 142,5 | 116,0 | 497,3 | 12/12 |
| Findings | Neuberechnung | 526,5 | 388,3 | 176,8 | 119,8 | 587,6 | 1/12 |
| Completed | Treffer | 448,0 | 309,0 | 129,8 | 123,9 | 470,6 | 12/12 |
| Completed | Neuberechnung | 515,7 | 383,5 | 164,0 | 122,4 | 584,1 | 2/12 |

**Paarvergleich.** In allen 24 Paaren dauerte der Wechsel mit Neuberechnung länger. Der Median der paarweisen Differenzen betrug bei Findings +82,8 ms gesamt, davon +80,4 ms in PHP und +1,7 ms im Browser. Bei Completed waren es +66,5 ms gesamt, +76,1 ms in PHP und −5,8 ms im Browser. Die zwei zusätzlichen SQL-Aufrufe erhöhten die gemessene SQL-Zeit im Paarvergleich um 36,0 bzw. 35,1 ms. Vom Cache-Fehlschlag bis zum Speichern vergingen im Median 76,2 bzw. 77,4 ms.

**Über 500 ms.** Bei den elf Überschreitungen in Findings lagen die Mediane bei 389,1 ms PHP und 120,6 ms Browserzeit, bei den zehn in Completed bei 385,9 und 122,6 ms. Beim langsamsten Wechsel in Findings entfielen von 587,6 ms allein 173,1 ms auf den Browser. Eine schnellere Neuberechnung kann daher die Überschreitungen reduzieren, garantiert aber keine Obergrenze.

**Kontrollen.** Ticket 94, Scan `03ceda9b-0c00-4f24-865c-7f8317fa4412`. Alle 104 Wechsel einschließlich Aufwärmen und Ausgangstabs liefen mit je einer Livewire-Antwort ohne HTTP- oder JavaScript-Fehler. Cache-Ereignisse bestätigten die jeweilige Variante. Der gespeicherte Wert vor den Zielklicks hatte stets denselben Hash. Die 48 gemessenen Zielwechsel zeigten je Tab denselben sichtbaren Text und 25 Zeilen. Die beim Einstieg erfassten Zähler blieben über alle Runden gleich (20.238 Findings, 2.901 Completed).

- [x] P8as.166 · Auf einer isolierten Kopie prüfen, ob eine SQL-Projektion auf die von `SourceLocationSummary` benötigten Teile von `scope_snapshot` die Neuberechnung beschleunigt. Übertragene Datenmenge, SQL-Zeit, JSON-Dekodierung und vollständige Ergebnisgleichheit einschließlich erhaltener Findings vergleichen. Cache-Laufzeit unverändert lassen.

## P8as.166 · Scan-Daten für die Positionsprüfung

**Ergebnis.** Am schnellsten war eine Vorprüfung in PostgreSQL. Ohne erhaltene Findings benötigt `SourceLocationSummary::inspect()` keine Daten aus dem Snapshot. Variante D lieferte dann nur `{}` zurück. Bei mindestens einer erhaltenen ID verwendete sie den vollständigen Snapshot.

```sql
SELECT CASE WHEN jsonb_path_exists(scope_snapshot->'reviews', '$.*.preserved[*]')
            THEN scope_snapshot ELSE '{}'::jsonb END
FROM translation_workbench_scan_runs WHERE id = ?
```

Stand `b00aa2c25`, isolierte PostgreSQL-18-Kopie mit Schema 15, Ticket 94 und Scan `03ceda9b-0c00-4f24-865c-7f8317fa4412`. 23.139 aktive Findings, 50 Review-Einträge ohne erhaltene IDs. Pro Serie ein Aufwärmdurchgang und 30 Messrunden mit allen sechs Reihenfolgen je fünfmal. Die zweite Serie ersetzte B durch D. A las den vollständigen Snapshot, B nur `reviews` und `inventory`. C sammelte mit `jsonb_each` die nicht leeren Listen erhaltener IDs, die zugehörigen Dateihashes und die Liste fehlender Pfade.

| Serie | Variante | JSON in Byte | Snapshot per PDO | JSON dekodieren | Beides | Mit Findings und Positionsprüfung |
| --- | --- | ---: | ---: | ---: | ---: | ---: |
| 1 | A | 3.006.927 | 7,406 | 7,356 | 14,827 | 60,471 |
| 1 | B | 3.006.691 | 16,605 | 7,400 | 24,122 | 70,821 |
| 1 | C | 63 | 7,234 | 0,005 | 7,238 | 53,329 |
| 2 | A | 3.006.927 | 7,292 | 7,156 | 14,369 | 60,924 |
| 2 | C | 63 | 7,417 | 0,005 | 7,421 | 53,281 |
| 2 | D | 2 | 2,460 | 0,003 | 2,463 | 47,678 |

Mediane in ms. PDO umfasst Vorbereitung, Ausführung und Abruf über den lokalen Socket. Die Größe entspricht dem zurückgegebenen JSON ohne Protokolldaten. Die letzte Spalte umfasst zusätzlich die reguläre Abfrage der aktiven Findings und den Aufruf von `inspect()`. Cache-Zugriffe, Livewire und Browser waren außerhalb der Messung.

D sparte gegenüber A in allen 30 Runden Zeit. Die paarweise Ersparnis im Median betrug 11,87 ms für den Snapshot einschließlich Dekodierung und 13,26 ms bis zum Ende der Positionsprüfung. Damit allein ist das 500-ms-Ziel aus P8as.165 noch offen.

**Gleichheit.** Die vollständigen Zusammenfassungen einschließlich Beispielen und Scan-Metadaten stimmten in beiden Serien überein. Vier zusätzliche Kontrollfälle je Serie prüften leere Daten, leere Reviews, erhaltene IDs bei passendem Hash und fehlender Datei sowie eine geänderte Datei. Im positiven Fall zählten alle Varianten zwei erhaltene Findings und eine weitere Abweichung. Die Laufzeit bei vorhandenen IDs ist noch offen. Produktivcode und Cache-Laufzeit blieben unverändert.

- [x] P8as.167 · Variante D isoliert mit realistisch großen Snapshots mit und ohne erhaltene IDs prüfen. Mehrkosten des vollständigen Rückfalls messen, ältere Snapshot-Formate und die Gleichheit der Positionsprüfung absichern.

## P8as.167 · Vorprüfung bei erhaltenen Findings

Auf der isolierten PostgreSQL-18-Kopie mit Schema 15 verglichen wir den vollständigen Snapshot (A) mit der JSON-Vorprüfung aus P8as.166 (D). Stand `aa41b36b5`, Ticket 94, Scan `03ceda9b-0c00-4f24-865c-7f8317fa4412`. Eine temporäre Tabelle enthielt drei Fassungen desselben Snapshots. Die Abfrage der 23.139 aktiven Findings simulierte in 50 verschiedenen Dateien jeweils eine abweichende Expression. Je nach Fassung waren null, eine oder alle 50 IDs mit passendem Dateihash als erhalten vermerkt.

Je Fassung folgten auf ein Aufwärmpaar 30 Messpaare mit wechselnder Reihenfolge. Die Fassungen rotierten zwischen den Runden. Zeiten in ms, jeweils Median. Snapshot umfasst PDO-Abruf und JSON-Dekodierung, Gesamt zusätzlich die angepasste Findings-Abfrage und `SourceLocationSummary::inspect()`. Die Differenzen sind Mediane der paarweisen Differenzen D minus A. Negative Werte bedeuten eine Ersparnis.

| Erhaltene IDs | JSON-Byte A / D | Snapshot A | Snapshot D | Differenz Snapshot | Gesamt A | Gesamt D | Differenz gesamt |
| ---: | ---: | ---: | ---: | ---: | ---: | ---: | ---: |
| 0 | 3.006.927 / 2 | 13,10 | 1,76 | −11,31 | 65,60 | 54,05 | −11,94 |
| 1 | 3.006.991 / 3.006.991 | 13,24 | 14,89 | +1,54 | 65,81 | 66,86 | +1,02 |
| 50 | 3.011.962 / 3.011.962 | 13,17 | 14,65 | +1,49 | 65,63 | 66,43 | +0,94 |

Ohne erhaltene IDs war D in allen 30 Paaren schneller. Sobald eine ID erhalten war, stieg die Zeit für den Snapshot in allen 60 Paaren. Beide Varianten zählten jeweils 50, 49 und 0 offene Abweichungen sowie 0, 1 und 50 erhaltene Findings. Auch Beispiele, Dateizähler und Scan-Metadaten stimmten überein.

**Historie.** Für alle 565 abgeschlossenen regulären Scans lieferte die Positionsprüfung mit den heutigen Findings und Dateien dieselben Ergebnisse in A und D. Das prüft die Lesekompatibilität mit älteren Snapshots. Die damaligen Dateistände wurden nicht rekonstruiert. Bei allen 37 Snapshots ohne Versionsfeld und bei 341 von 528 Snapshots mit Format 2 waren IDs erhalten. In diesen 378 Fällen gab D den vollständigen Snapshot bytegleich zurück.

Bei den jüngsten 10, 50 und 100 regulären Scans konnte D den Snapshot in 10, 37 bzw. 71 Fällen auf zwei Byte reduzieren. Die Verteilung der Scans sagt nichts darüber aus, wie oft welcher Snapshot bei einem Cache-Fehlschlag tatsächlich gelesen wurde.

Sieben zusätzliche Fälle prüften fehlende und leere Reviews, passende und geänderte Dateihashes, eine fehlende Datei, eine als Text gespeicherte ID, fehlendes Inventar und Daten ohne Versionsfeld. Format 1 wurde synthetisch geprüft. Alle Ergebnisse einschließlich der erwarteten Anzahl erhaltener Findings stimmten überein.

**Empfehlung.** Der jüngste Datenbestand spricht für D. Vor einem Einbau den Effekt auf den vollständigen Tabwechsel prüfen. Produktivcode, Cache-Laufzeit und Datenbankschema blieben unverändert.

- [x] P8as.168 · A und D in einer isolierten Playwright-Messung mit abgelaufener Scan-Zusammenfassung bei Findings und Completed vergleichen. Den aktuellen Scan und einen Scan mit erhaltenen IDs getrennt auswerten. Sichtbare Inhalte, Zähler und 500-ms-Ziel prüfen.

## P8as.168 · JSON-Vorprüfung beim Tabwechsel

Playwright verglich die vollständige Abfrage (A) und die JSON-Vorprüfung aus P8as.166 (D) auf einer isolierten PostgreSQL-18-Kopie. Schema 15, Ticket 94, Stand `0062f5c25` mit lokalen Ansichtsänderungen. Chromium, de-DE, dunkel, 1.440 × 1.000 Pixel. Für beide Varianten lud die Testanwendung temporäre Fassungen von `GenerationEditor`.

- Aktuell · Scan `03ceda9b-0c00-4f24-865c-7f8317fa4412` ohne erhaltene IDs. Der zurückgegebene JSON-Text umfasste bei A 3.006.927 Byte und bei D zwei Byte.
- Mit IDs · Für `scanRequirementSummary()` verwendeten beide Varianten den jüngsten regulären Scan mit erhaltenen IDs (`507ab58c-c5e0-41ad-9977-458cd9a342d4`). Beide erhielten 3.216.209 Byte. Findings und Quelldateien blieben auf dem heutigen Stand. Dieser Versuch misst den vollständigen Rückfall bei vorhandenen IDs.

Je Scan ein Aufwärmdurchgang und zwölf Messrunden mit frischem Browserkontext und geladenen Zählern. Die Wechsel führten von *Translation files* zu *Findings* und von *Source issues* zu *Completed*. Jedes Paar begann sechsmal mit A und sechsmal mit D. Die Scans hatten getrennte Cache-Präfixe. Vor jedem Zielklick ließ eine separate Anfrage nur die Scan-Zusammenfassung ablaufen.

Mediane in ms. Gesamt reicht vom Klick bis zum zweiten Animationsframe nach dem Livewire-Update. PHP enthält die Neuberechnung vom Snapshot-Abruf bis zum Ende der Positionsprüfung. Browser beginnt am Antwortende. Die Differenz ist der Median der paarweisen Gesamtzeiten D minus A. Negative Werte bedeuten eine Ersparnis.

| Scan | Tab | Gesamt A / D | PHP A / D | Neuberechnung A / D | Browser A / D | Differenz | D schneller | Unter 500 ms A / D |
| --- | --- | ---: | ---: | ---: | ---: | ---: | ---: | ---: |
| Aktuell | Findings | 546,0 / 527,5 | 402,9 / 388,6 | 74,0 / 58,8 | 113,3 / 117,9 | −13,2 | 10/12 | 1 / 1 |
| Aktuell | Completed | 533,0 / 511,8 | 390,0 / 381,4 | 73,8 / 60,9 | 125,1 / 124,2 | −6,3 | 7/12 | 1 / 4 |
| Mit IDs | Findings | 549,7 / 544,2 | 409,2 / 405,4 | 77,0 / 77,7 | 114,6 / 115,0 | −9,4 | 8/12 | 0 / 1 |
| Mit IDs | Completed | 526,5 / 536,8 | 396,3 / 401,2 | 77,6 / 82,7 | 117,7 / 123,0 | 9,7 | 3/12 | 2 / 1 |

**Aktueller Scan.** D verkürzte die Neuberechnung im Paarvergleich bei Findings um 14,48 ms und bei Completed um 12,30 ms. Bei Findings war D in beiden Reihenfolgen jeweils fünfmal schneller. Bei Completed gewann D alle sechs Paare mit A zuerst, aber nur eines mit D zuerst. Dabei änderte sich die paarweise Browserdifferenz von −18,3 auf +19,9 ms. Der Vorteil bei der Neuberechnung blieb in beiden Reihenfolgen erhalten.

**Scan mit IDs.** D kostete bei der Neuberechnung paarweise 3,01 bzw. 4,55 ms mehr. Die gegenläufigen Gesamtzeiten der beiden Tabs belegen für diesen Fall keinen verlässlichen Vorteil. Alle Messwerte einschließlich der drei Findings-Wechsel über 750 ms blieben in der Auswertung.

**Kontrollen.** Alle 208 Wechsel einschließlich Ausgangstabs und Aufwärmen hatten je eine Livewire-Antwort ohne HTTP- oder JavaScript-Fehler. Bei allen 96 gemessenen Zielwechseln bestätigten Cache-Ereignisse die Neuberechnung. Je Scan und Tab stimmten der sichtbare Text, die Zahl der Tabellenzeilen (25) und der Hash der Positionsprüfung überein. Die erfassten Tab-Zähler waren identisch, darunter 20.238 Findings und 2.901 Completed.

**Empfehlung.** D ist für Scans ohne erhaltene IDs sinnvoll. Beim aktuellen Scan erreichten damit 5 von 24 Wechseln das Ziel von unter 500 ms gegenüber 2 von 24 bei A. Mit IDs waren es bei beiden Varianten 2 von 24. Diese Messung erzwang den Cache-Ablauf und erlaubt keine Aussage zur Häufigkeit im Alltag. Produktivcode und Cache-Laufzeit blieben unverändert.

- [x] P8as.169 · Nach Freigabe die JSON-Vorprüfung in `GenerationEditor::scanRequirementSummary()` übernehmen. Den vollständigen Rückfall mit erhaltenen IDs, ältere Formate und die Ergebnisgleichheit in isolierten PostgreSQL-Tests absichern. Das 500-ms-Ziel separat weiterverfolgen.

## P8as.169 · JSON-Vorprüfung in der Positionsprüfung

Workbench 0.32.1 verwendet die in P8as.166 bis P8as.168 geprüfte Variante D. Bei einer Neuberechnung prüft PostgreSQL mit `jsonb_path_exists`, ob ein Review erhaltene IDs enthält. Ohne solche IDs liefert die Abfrage nur `{}`. Bei mindestens einer ID erhält `SourceLocationSummary` weiterhin den vollständigen Snapshot und prüft das gespeicherte Inventar. Ohne abgeschlossenen regulären Scan entfällt die Snapshot-Abfrage. Die Positionsprüfung der aktiven Findings bleibt in allen Fällen bestehen.

Der isolierte PostgreSQL-Test in `tests/Integration/TranslationWorkbench/generation-editor.php` kontrolliert den tatsächlich von PDO abgerufenen JSON-Text. Die bisherige Abfrage scheiterte an dieser Kontrolle. Der Test deckt fehlende und leere Reviews, Snapshots ohne Versionsfeld, Format 1 ohne Inventar, Format 2 mit erhaltenen IDs und eine ID als Text ab. Er prüft auch den expliziten Refresh, den Cache-Treffer nach 29 Sekunden und die Neuberechnung nach 30 Sekunden. Alle 205 Prüfungen des Integrationsskripts bestanden.

Durch die zunächst direkt eingefügte Abfrage verschoben sich übersetzbare Aufrufe in `GenerationEditor.php`. Nach der ersten Erneuerung bestätigte Ticket 95 nur 626 von 627 Dateigruppen. Die ausgelagerte Methode erhält die bisherigen Positionen. Nach erneuter Prüfung und Erneuerung bestätigte Ticket 96 alle 627 Gruppen ohne zusätzliche Einträge für denselben Scan.

Das 500-ms-Ziel bleibt offen. Der nächste messbare Anteil der Neuberechnung ist die nach Dateipfad und ID sortierte Abfrage aller aktiven Findings. Die Reihenfolge bestimmt auch die ersten fünf angezeigten Beispiele.

- [x] P8as.170 · Auf einer isolierten PostgreSQL-Kopie den Ausführungsplan der aktiven Findings in `scanRequirementSummary()` untersuchen. SQL-Zeit, übertragene Datenmenge und PHP-Verarbeitung getrennt messen. Bei Varianten Reihenfolge und vollständige Zusammenfassung einschließlich der Beispiele vergleichen.

## P8as.170 · Sortierte Abfrage aktiver Findings

**Ergebnis.** Die dateiweise Abfrage mit rein assoziativem PDO-Abruf (G) sparte gegenüber der bisherigen Abfrage (A) in allen 24 Messpaaren Zeit. Die paarweise Ersparnis vom Vorbereiten der Abfrage bis zum Ende von `SourceLocationSummary::inspect()` betrug im Median 7,38 ms. Den größten Anteil lieferte der geänderte Abfrageplan.

Stand `d74141bb9`, isolierte PostgreSQL-18-Kopie, Schema 15, Ticket 96 und Scan `03ceda9b-0c00-4f24-865c-7f8317fa4412`. Je Serie vier Varianten, eine Aufwärmrunde und 24 Messrunden in wechselnder Reihenfolge. Alle Varianten nutzten dieselben Dateien, den vorhandenen Indexbestand und 4 MiB `work_mem`. Gemessen wurde der Abschnitt nach dem Snapshot-Abruf bei einer Neuberechnung. Cache-Treffer, Snapshot, Livewire und Browser sind ausgenommen.

Mediane in ms. Für die Serverzeit liefen je Variante separat zwölf Pläne mit `EXPLAIN (ANALYZE, BUFFERS, TIMING OFF, SERIALIZE TEXT)`. KiB bezeichnet das dabei gemeldete Ausgabevolumen. PDO enthält Vorbereitung und Ausführung einschließlich gepufferter Übertragung über den lokalen Socket. PHP umfasst das Iterieren der Zeilen und die Dateiprüfung. Gesamt misst PDO und PHP gemeinsam. Die Serverzeit ist kein zusätzlicher Summand. Die reine Übertragungszeit wurde nicht separat gemessen.

| Serie | Variante | Server | KiB | PDO | PHP | Gesamt |
| --- | --- | ---: | ---: | ---: | ---: | ---: |
| 1 | A · Bisherige Abfrage | 18,94 | 5.008 | 24,28 | 23,22 | 47,53 |
| 1 | B · Numerischer Pfadrang | 24,19 | 5.008 | 27,63 | 22,31 | 49,69 |
| 1 | C · Je Datei mit innerer ID-Sortierung | 13,80 | 5.008 | 19,27 | 22,52 | 41,99 |
| 1 | D · Pfad nur bei Dateiwechsel | 23,20 | 2.170 | 26,77 | 24,92 | 51,51 |
| 2 | A | 19,39 | 5.008 | 23,60 | 22,74 | 46,08 |
| 2 | C | 13,76 | 5.008 | 19,01 | 22,54 | 41,68 |
| 2 | E · Je Datei mit äußerer Sortierung | 13,01 | 5.008 | 18,30 | 22,60 | 40,83 |
| 2 | F · C mit FETCH_ASSOC | 14,32 | 5.008 | 18,98 | 21,34 | 40,32 |
| 3 | A | 18,99 | 5.008 | 23,69 | 22,96 | 46,54 |
| 3 | H · A mit FETCH_ASSOC | 19,24 | 5.008 | 24,37 | 21,91 | 46,32 |
| 3 | E | 12,66 | 5.008 | 18,19 | 22,11 | 40,26 |
| 3 | G · E mit FETCH_ASSOC | 12,94 | 5.008 | 18,20 | 21,17 | 39,20 |

**Pläne.** A las die Findings parallel mit zwei zusätzlichen Prozessen, verband sie per Hash Join mit den Dateien und führte die sortierten Ergebnisse per Gather Merge zusammen. B nummerierte die Pfade mit `row_number()` und benötigte für die externe Sortierung 5.280 KiB temporären Speicher. D verglich mit `lag()` die Datei-IDs. Die Fensterfunktion und das Ergänzen der Pfade in PHP kosteten trotz des kleineren Ergebnisses insgesamt Zeit.

C, E, F und G lasen 1.025 Dateien in Pfadreihenfolge über den vorhandenen Pfadindex und griffen je Datei über `current_finding_position` auf die aktiven Findings zu. C und F sortierten zusätzlich innerhalb der Unterabfrage. In E und G hielt `OFFSET 0` die Unterabfrage im gemessenen Plan getrennt. Der äußere Incremental Sort nutzte die Pfadreihenfolge und sortierte nach ID. Die abschließende Sortierung sichert die Reihenfolge unabhängig vom Plan.

```sql
SELECT f.id, s.path, f.source_line, f.source_column, f.raw_expression
FROM translation_workbench_source_files s
CROSS JOIN LATERAL (
    SELECT id, source_line, source_column, raw_expression
    FROM translation_workbench_findings
    WHERE source_file_id = s.id AND status = 'active'
    OFFSET 0
) f
ORDER BY s.path, f.id
```

In Serie 3 sparte E gegenüber A paarweise 6,36 ms im Median. Bei G entfielen durch `PDO::FETCH_ASSOC` zusätzlich die numerischen Feldschlüssel von `PDO::FETCH_BOTH`. Gegenüber E sank die PHP-Zeit in 23 von 24 Paaren um im Median 0,73 ms. Der dateiweise Plan hatte mehr Puffertreffer (11.848 gegenüber 9.188). Bei vielen Dateien ohne aktive Findings kann die Zahl der einzelnen Indexzugriffe zum Nachteil werden.

**Kontrollen.** Alle Varianten lieferten dieselben fünf Felder in identischer Reihenfolge für 23.139 Findings aus 1.001 Dateien. Die reguläre Zusammenfassung blieb ohne Abweichungen. Bei jeder 500. Zeile ab der ersten wurde zusätzlich im Speicher eine abweichende Expression simuliert. Für 16 der 47 Fälle waren IDs und passende Dateihashes hinterlegt. Die vollständigen Zusammenfassungen stimmten überein, einschließlich 31 offener Abweichungen, 16 erhaltener Findings und der ersten fünf Beispiel-IDs 326, 826, 20537, 2312 und 33234.

- [x] P8as.171 · Auf einer isolierten Kopie A und G bei unterschiedlichen Anteilen aktiver Dateien und unterschiedlich verteilten Findings vergleichen. Planstabilität, Pufferzugriffe, Laufzeit und Ergebnisgleichheit vor einer Übernahme prüfen.

## P8as.171 · Dateiverteilung und Planstabilität

**Entscheidung.** Die dateiweise Abfrage G aus P8as.170 vorerst zurückstellen. Bei 1.025 Dateien gewann sie selbst dann, wenn nur zehn Dateien aktive Findings enthielten. Bei 10.000 bis 50.000 Dateieinträgen mit unverändert 1.001 aktiven Dateien verlor sie in der Hauptserie jedes Paar. Der Anteil aktiver Dateien allein eignet sich daher nicht als Umschaltkriterium.

**Aufbau.** Isolierte PostgreSQL-18-Kopie, Schema 15, Ticket 96, Stand `b10cd48d1`. A liest mit dem bestehenden Join und `FETCH_BOTH`, G mit `CROSS JOIN LATERAL`, `OFFSET 0` und `FETCH_ASSOC`. Beide sortieren nach Pfad und ID. Die ersten sechs Fälle verwenden dieselben 23.139 aktiven Findings und Quelldateien. Für die größeren Kataloge kamen nur Pfade ohne Findings hinzu. Die letzten drei Fälle verteilen dieselben Ausdrücke in eigenen Testschemata auf neu erzeugte Dateien mit passenden Positionen. Die synthetischen Dateien enthalten nur Ausdrücke und Zeilenumbrüche. Ihre PHP-Laufzeiten sind nur innerhalb eines Falls vergleichbar.

Je Fall ein Aufwärmpaar und 16 Messpaare mit wechselnder Reihenfolge. Zeiten in ms vom Vorbereiten der Abfrage bis zum Ende von `inspect()`, jeweils Median. Die Differenz ist der Median der paarweisen Differenzen G minus A. Negative Werte bedeuten eine Ersparnis. Die Puffertreffer stammen aus je sechs separaten `EXPLAIN (ANALYZE, BUFFERS, TIMING OFF, SERIALIZE TEXT)` pro Abfrage. Wiederholte Zugriffe auf denselben Block zählen mehrfach.

| Verteilung | Dateien gesamt | Mit aktiven Findings | Max. Findings je Datei | A | G | Differenz | Puffertreffer A / G |
| --- | ---: | ---: | ---: | ---: | ---: | ---: | ---: |
| Bestand | 1.025 | 1.001 | 646 | 46,44 | 37,93 | −8,33 | 9.188 / 11.848 |
| Weitere Pfade | 2.000 | 1.001 | 646 | 52,18 | 39,90 | −12,34 | 9.130 / 14.729 |
| Weitere Pfade | 5.000 | 1.001 | 646 | 53,23 | 41,58 | −11,60 | 9.173 / 23.772 |
| Weitere Pfade | 10.000 | 1.001 | 646 | 53,68 | 59,23 | +6,17 | 9.245 / 38.834 |
| Weitere Pfade | 20.000 | 1.001 | 646 | 51,52 | 63,91 | +12,74 | 9.387 / 68.957 |
| Weitere Pfade | 50.000 | 1.001 | 646 | 51,33 | 77,79 | +26,02 | 12.099 / 159.325 |
| Gleichmäßig | 1.025 | 1.001 | 24 | 40,97 | 28,97 | −11,51 | 9.053 / 25.503 |
| 90 % in einer Datei | 1.025 | 1.001 | 20.825 | 38,95 | 26,19 | −12,53 | 9.053 / 11.781 |
| Zehn Dateien | 1.025 | 10 | 2.314 | 35,18 | 23,69 | −11,36 | 9.053 / 25.251 |

**Planwechsel.** G verwendete durchgehend einen Nested Loop mit zwei Indexzugriffen und Incremental Sort. Der innere Indexzugriff lief einmal je Katalogeintrag. A wechselte vom parallelen Hash Join im Bestand zum seriellen Hash Join mit externer Sortierung und bei 50.000 Dateien zu einem Nested Loop mit Memoize. Innerhalb jedes Falls blieb die Planstruktur stabil. Die Pläne meldeten keine Lesevorgänge für gemeinsam genutzte Blöcke außerhalb des Puffers.

**JIT-Kontrolle.** Zwischen 5.000 und 10.000 Pfaden stiegen die geschätzten Kosten von G von 410.996 auf 822.001. PostgreSQL aktivierte zusätzlich Inlining und Optimierung. Eine zweite Serie mit 16 Runden pro Fall verglich A und G bei ein- und ausgeschalteter JIT-Kompilierung in wechselnder Reihenfolge. Die Einstellung galt ausschließlich für die jeweilige Testtransaktion.

| Dateien | G minus A mit JIT | G minus A ohne JIT | G mit minus G ohne JIT |
| ---: | ---: | ---: | ---: |
| 1.025 | −9,11 | −9,42 | +0,28 |
| 5.000 | −12,90 | −14,30 | +1,58 |
| 10.000 | +4,83 | −12,68 | +17,11 |
| 20.000 | +8,54 | −9,19 | +17,58 |
| 50.000 | +22,26 | +4,67 | +17,52 |

Bei 10.000 und 20.000 Dateien kehrte sich das Ergebnis ohne JIT um. Bei 50.000 blieb G auch ohne JIT in allen 16 Paaren langsamer. Diese Messpunkte liefern keine allgemeine Grenze für andere Datenbestände oder Server.

**Gleichheit.** In allen neun Fällen stimmten die fünf abgefragten Felder und die Reihenfolge sämtlicher 23.139 Findings überein. Beide Abfragen ergaben regulär keine Abweichungen. Bei 47 simulierten Abweichungen stimmten jeweils auch die vollständigen Zusammenfassungen mit 16 erhaltenen und 31 offenen Findings einschließlich der fünf Beispiele überein. Produktivcode, Schema und Servereinstellungen blieben unverändert.

- [x] P8as.172 · Isoliert prüfen, ob eine vorab auf aktive Datei-IDs begrenzte Abfrage die unnötigen Indexzugriffe von G vermeidet. Gegen A und G im Bestand und in großen Katalogen messen, ohne JIT-Einstellungen oder feste Umschaltgrenzen einzubauen.

## P8as.172 · Vorauswahl aktiver Datei-IDs

**Ergebnis.** Beide Varianten mit Vorauswahl waren in jeweils 208 von 208 Paaren schneller als die bisherige Abfrage A. Für den nächsten Vergleich bevorzugen wir I mit `DISTINCT`. Bei der Vorauswahl nutzte I in allen Fällen einen einzigen Durchlauf des Index für aktive Positionen. J mit `EXISTS` war im Bestand ähnlich schnell, benötigte dort aber eine zusätzliche Indexsuche für jede Datei. Einen durchgängigen Zeitvorteil einer der beiden Varianten gab es nicht.

**Aufbau.** Isolierte PostgreSQL-18-Kopie, Stand `4754dfb45`, Schema 15, Ticket 96. Gleiche neun Verteilungen wie P8as.171 mit 23.139 aktiven Findings. Die ersten sechs Fälle enthalten 1.001 aktive Dateien. Zusätzliche inaktive Pfade erhielten zunächst IDs oberhalb der vorhandenen IDs. Vier Kontrollfälle verwendeten stattdessen negative IDs, damit diese Pfade im Primärindex vor den aktiven Dateien liegen.

A verwendet den bisherigen Join mit `FETCH_BOTH`. G liest wie in P8as.170 je Datei mit `LATERAL` und `FETCH_ASSOC`. I und J ersetzen in G die äußere Dateitabelle durch die nach Pfad sortierte Vorauswahl. Bei I lautet die vollständige Abfrage wie folgt.

```sql
SELECT f.id, s.path, f.source_line, f.source_column, f.raw_expression
FROM (
    SELECT p.id, p.path
    FROM translation_workbench_source_files p
    JOIN (
        SELECT DISTINCT source_file_id
        FROM translation_workbench_findings
        WHERE status = 'active'
    ) a ON a.source_file_id = p.id
    ORDER BY p.path OFFSET 0
) s
CROSS JOIN LATERAL (
    SELECT id, source_line, source_column, raw_expression
    FROM translation_workbench_findings
    WHERE source_file_id = s.id AND status = 'active'
    OFFSET 0
) f
ORDER BY s.path, f.id
```

J verwendet für die Vorauswahl `WHERE EXISTS (SELECT 1 FROM translation_workbench_findings a WHERE a.source_file_id = p.id AND a.status = 'active')`. JIT-Einstellungen blieben unverändert. Keine Variante verwendet eine feste Umschaltgrenze.

**Laufzeiten.** Je Fall eine Aufwärmrunde und 16 Messrunden mit wechselnder Reihenfolge. Mediane in ms vom Vorbereiten der Abfrage bis zum Ende von `SourceLocationSummary::inspect()`. Die letzte Spalte zeigt den Median der paarweisen Differenzen. Negative Werte bedeuten eine Ersparnis. Vergleiche gelten innerhalb einer Zeile.

| Verteilung | A | G | I | J | I minus A |
| --- | ---: | ---: | ---: | ---: | ---: |
| Bestand · 1.025 Dateien | 47,27 | 39,19 | 40,59 | 40,14 | −6,56 |
| 2.000 Dateien | 50,51 | 40,66 | 39,98 | 40,44 | −10,19 |
| 5.000 Dateien | 53,30 | 42,59 | 40,35 | 40,59 | −12,66 |
| 10.000 Dateien | 53,63 | 60,95 | 40,54 | 40,90 | −12,55 |
| 20.000 Dateien | 51,63 | 65,39 | 41,07 | 40,63 | −10,85 |
| 50.000 Dateien | 54,04 | 79,78 | 42,30 | 41,38 | −11,64 |
| Gleichmäßig | 41,26 | 30,11 | 31,85 | 31,28 | −9,42 |
| 90 % in einer Datei | 39,40 | 26,36 | 27,42 | 26,92 | −11,98 |
| Zehn aktive Dateien | 35,90 | 23,08 | 22,13 | 21,82 | −13,67 |
| 5.000 · inaktive IDs zuerst | 59,75 | 41,98 | 39,06 | 40,07 | −20,05 |
| 10.000 · inaktive IDs zuerst | 57,04 | 60,00 | 39,14 | 39,44 | −16,88 |
| 20.000 · inaktive IDs zuerst | 51,66 | 65,59 | 40,46 | 40,56 | −11,09 |
| 50.000 · inaktive IDs zuerst | 51,70 | 80,07 | 40,60 | 41,88 | −11,19 |

**Pläne und Puffer.** Je Fall und Variante wurden acht separate Pläne mit `EXPLAIN (ANALYZE, BUFFERS, TIMING OFF, SERIALIZE TEXT)` erfasst. I und J führten den inneren Abruf der vollständigen Findings genau einmal pro aktiver Datei aus. Im Bestand kostete I gegenüber G paarweise 1,26 ms mehr. Bei 50.000 Dateien mit hohen inaktiven IDs sank die Anzahl der inneren Abrufe von 50.000 auf 1.001 und die Zahl der Puffertreffer von 159.325 auf 12.458. I sparte dort gegenüber G paarweise 37,52 ms.

Bei 50.000 Dateien las J zuerst per Merge Join nur 1.026 Dateizeilen, da die aktiven IDs am Anfang lagen. Mit niedrigen inaktiven IDs wechselte J zum Hash Join mit vollständigem Durchlauf des Dateikatalogs. Beide Varianten blieben schneller als A. Keiner der Pläne von I und J verwendete JIT.

**Kontrollen und Grenze.** Alle 832 gemessenen Aufrufe ergaben dieselbe reguläre Zusammenfassung. Je Verteilung stimmten alle fünf Felder in identischer Reihenfolge sowie die vollständigen Zusammenfassungen mit 31 simulierten offenen und 16 erhaltenen Findings einschließlich der fünf Beispiele überein. Nach `VACUUM ANALYZE` meldeten alle Index-Only-Scans der Vorauswahl null Heap Fetches. Die Kosten nach frischen Schreibvorgängen bleiben offen. Produktivcode und Schema der Anwendung blieben unverändert.

- [x] P8as.173 · Auf einer isolierten Kopie nach Schreibvorgängen und vor erneutem VACUUM die Varianten A, I und J vergleichen. Zusätzliche Tabellenzugriffe der Vorauswahl, Planwechsel und Ergebnisgleichheit im Bestand und im großen Katalog prüfen.

## P8as.173 · Aktive Datei-IDs nach Schreibvorgängen

**Entscheidung.** Die bisherige Abfrage A bleibt vorerst bestehen. Für die aktuelle Kataloggröße ist J mit `EXISTS` der stärkste Kandidat. J war bei 1.025 Dateien in allen sieben Phasen im Median schneller als A. Nach vollständigem Austausch der aktiven Findings verloren jedoch beide Vorauswahlen in beiden großen Katalogen. I mit `DISTINCT` verlor dann auch im kleinen Katalog.

**Aufbau.** Isolierte PostgreSQL-18-Kopie, Stand `e2fedc42c`, Schema 15, Ticket 96. Eine eigene Testtabelle übernahm Spalten, Indizes und Daten der Findings. Nur auf dieser Tabelle war Autovacuum deaktiviert. Nach anfänglichem `VACUUM ANALYZE` wurden in deterministisch gemischter Reihenfolge kumulativ 100, 1.000, 10.000 und 23.139 Findings archiviert und jeweils mit neuer ID und Vorgängerverweis an derselben Position eingefügt. Die Messung simuliert Schreiblast außerhalb des Scan-Workflows. Sie bildet keinen typischen Umfang eines Scans ab.

Die 23.139 aktiven Findings verteilten sich weiter auf 1.001 Dateien. Bei 50.000 Katalogeinträgen lagen die zusätzlichen inaktiven IDs oberhalb (↑) oder unterhalb (↓) der ursprünglichen IDs. Alle drei Kataloge griffen je Phase auf dieselbe Findings-Tabelle zu. Auf den letzten Schreibvorgang folgten getrennte Messungen vor der Wartung, nach `ANALYZE` und nach `VACUUM ANALYZE`. Die Tabelle enthält am Ende mehr archivierte Zeilen als zu Beginn.

**Messung.** A, I und J wie in P8as.172. Je Fall eine Aufwärmrunde und zwölf Messrunden mit allen sechs Reihenfolgen je zweimal. Zeiten in ms als Median von der Abfragevorbereitung bis zum Ende von `SourceLocationSummary::inspect()`. Die letzten beiden Spalten zeigen die medianen Heap Fetches des Index-Only-Scans für die Vorauswahl aus sechs separaten Ausführungsplänen. Diese Zugriffe prüfen die Sichtbarkeit in der Tabelle und können aus dem Puffer bedient werden. `Seq` bezeichnet einen sequenziellen Durchlauf der Findings statt des Index-Only-Scans.

| Dateien | Ersetzte Findings oder Wartung | A | I | J | Heap I | Heap J |
| --- | --- | ---: | ---: | ---: | ---: | ---: |
| 1.025 | Start | 45,22 | 40,15 | 38,95 | 0 | 0 |
| 50.000 ↑ | Start | 52,14 | 41,47 | 40,11 | 0 | 0 |
| 50.000 ↓ | Start | 51,81 | 41,07 | 41,88 | 0 | 0 |
| 1.025 | 100 | 45,19 | 39,25 | 38,61 | 586 | 18 |
| 50.000 ↑ | 100 | 51,21 | 41,58 | 39,94 | 586 | 586 |
| 50.000 ↓ | 100 | 51,02 | 40,98 | 41,77 | 586 | 586 |
| 1.025 | 1.000 | 45,56 | 40,73 | 40,33 | 5244 | 196 |
| 50.000 ↑ | 1.000 | 52,33 | 42,96 | 41,70 | 5244 | 5244 |
| 50.000 ↓ | 1.000 | 51,64 | 42,15 | 43,34 | 5244 | 5244 |
| 1.025 | 10.000 | 56,43 | 51,48 | 45,91 | 25971 | 1045 |
| 50.000 ↑ | 10.000 | 54,89 | 53,40 | 51,73 | 25972 | 25972 |
| 50.000 ↓ | 10.000 | 55,32 | 53,43 | 54,75 | 25972 | 25972 |
| 1.025 | 23.139 | 56,72 | 69,26 | 46,95 | Seq | 1171 |
| 50.000 ↑ | 23.139 | 57,18 | 68,71 | 66,22 | Seq | Seq |
| 50.000 ↓ | 23.139 | 57,74 | 69,84 | 64,65 | Seq | 1171 |
| 1.025 | ANALYZE | 53,84 | 64,06 | 44,50 | Seq | 1171 |
| 50.000 ↑ | ANALYZE | 57,68 | 67,14 | 66,98 | Seq | Seq |
| 50.000 ↓ | ANALYZE | 58,06 | 69,44 | 70,45 | Seq | Seq |
| 1.025 | VACUUM ANALYZE | 55,10 | 42,45 | 41,40 | 0 | 0 |
| 50.000 ↑ | VACUUM ANALYZE | 57,94 | 44,29 | 43,07 | 0 | 0 |
| 50.000 ↓ | VACUUM ANALYZE | 58,20 | 44,19 | 44,46 | 0 | 0 |

**Planwechsel.** Bei 1.025 Dateien prüfte J je Datei die Existenz eines aktiven Findings. Nach 10.000 Ersetzungen fielen bei J 1.045 zusätzliche Tabellenzugriffe an, bei I dagegen 25.971. Nach dem vollständigen Austausch las I die Findings für die Vorauswahl sequenziell. J blieb im kleinen Katalog bei der Indexprüfung und sparte paarweise im Median 10,01 ms gegenüber A.

Bei 50.000 Dateien mit hohen inaktiven IDs las auch J nach dem vollständigen Austausch die Findings für die Vorauswahl sequenziell. Bei niedrigen inaktiven IDs führte J zunächst 50.000 Indexprüfungen aus. Trotz nur 1.171 Heap Fetches verzeichnete der gesamte Plan 132.380 Puffertreffer. Nach `ANALYZE` wechselte auch dieser Fall zum sequenziellen Durchlauf. J verlor dann in beiden großen Katalogen alle zwölf Paare gegen A. Erst nach `VACUUM ANALYZE` benötigten die Index-Only-Scans wieder keine Heap Fetches. Beide Vorauswahlen gewannen dann alle Paare.

**Kontrollen.** Alle 756 gemessenen Aufrufe lieferten regulär keine Abweichungen. In allen 21 Fällen stimmten zwischen A, I und J die fünf Felder aller Zeilen, die Reihenfolge und die vollständige Zusammenfassung mit 31 simulierten offenen und 16 erhaltenen Findings einschließlich der fünf Beispiele überein. Produktivcode, Entwicklungsschema und Wartungseinstellungen der Anwendung blieben unverändert.

- [x] P8as.174 · Den tatsächlichen Umfang neuer und archivierter Findings je regulärem Scan auf einer isolierten Kopie ermitteln. Die Aussagekraft der historischen Zuordnung prüfen und typische sowie hohe Schreiblasten für den nächsten Vergleich von A und J ableiten.

## P8as.174 · Schreiblast regulärer Scans

**Ergebnis.** Von 565 regulären Scans änderten 221 keine Finding-Zeile. Die übrigen 344 änderten im Median 62 Zeilen, am 95. Perzentil 471 und höchstens 2.566. Der vollständige Austausch von 23.139 aktiven Findings in P8as.173 verursachte mit 46.278 Zeilenänderungen rund das 18-Fache des beobachteten Maximums.

**Datenbasis.** Isolierte PostgreSQL-18-Kopie von Generation 15, Ticket 96, letzter Scan `03ceda9b-0c00-4f24-865c-7f8317fa4412`. Berücksichtigt sind alle Operationen `complete_rescan` mit Abschlusszeit und gleichnamiger Scan-ID im Status `completed` vom 21.10.2026 bis 02.01.2027. Die letzten 100 sind nach Abschlusszeit und ID absteigend ausgewählt.

**Zuordnung.** Die 3.460 Einträge in `created` und die 22.532 Nachfolger in `moved` ergaben insgesamt 25.992 Einfügungen. Je Scan stimmten die IDs exakt mit den über `captured_scan_id` ermittelten Finding-IDs überein. Jeder Nachfolger verwies auf den protokollierten Vorgänger. Bei Neuanlagen war `predecessor_id` leer. Die Vorgänger und die 536 IDs in `removed` belegten 23.068 Archivierungen ohne Doppelzählung. Je Scan entsprach diese ID-Menge exakt den archivierten Zeilen mit `retired_at = completed_at`. Alle 565 Abschlusszeiten waren verschieden. Der Zeitvergleich kontrolliert die Zuordnung anhand der IDs.

Von 49.282 Finding-Zeilen entstanden 23.290 außerhalb dieser Scans. Darunter waren 2.821 Einfügungen durch Quellcodeersetzung, 135 durch Positionsentscheidungen und 20.334 ohne zugeordnete Operation. Auch 3.075 der 26.143 Archivierungen lagen außerhalb der Scan-Belege, etwa durch Quellcodeersetzungen und manuelle Entscheidungen. Diese Änderungen bleiben ausgeklammert.

**Verteilung.** Eine Verschiebung zählt als Archivierung und Einfügung. Gezählt werden Änderungen an der Findings-Tabelle. Bestätigungen in anderen Tabellen, Indexarbeit und physische Seitenzugriffe sind darin nicht enthalten. Die Perzentile verwenden den aufgerundeten Rang der je Scan summierten Änderungen.

| Auswahl | Scans | Einfügungen | Archivierungen | P50 | P90 | P95 | P99 | Max. |
|---|---:|---:|---:|---:|---:|---:|---:|---:|
| Alle | 565 | 25.992 | 23.068 | 8 | 251 | 398 | 696 | 2.566 |
| Mit Änderungen | 344 | 25.992 | 23.068 | 62 | 348 | 471 | 1.305 | 2.566 |
| Letzte 100 | 100 | 5.302 | 5.186 | 18 | 285 | 427 | 696 | 1.799 |
| Davon mit Änderungen | 72 | 5.302 | 5.186 | 60 | 398 | 490 | 1.799 | 1.799 |

**Messprofile für A und J.** Die letzten 72 schreibenden Scans bestätigen die Größenordnung für typische und hohe Last. Für den Vergleich eignen sich diese tatsächlich beobachteten Kombinationen aus der gesamten Historie, ergänzt um einen unveränderten Kontrolllauf.

| Profil | Scan-ID (Präfix) | Neu | Verschoben | Entfernt | Einfügungen | Archivierungen | Betroffene Dateien |
|---|---|---:|---:|---:|---:|---:|---:|
| Typisch (P50 mit Änderungen) | `08aaf51d` | 2 | 30 | 0 | 32 | 30 | 2 |
| Hoch (P95 mit Änderungen) | `b1100168` | 15 | 228 | 0 | 243 | 228 | 7 |
| Maximum | `0914b3a5` | 17 | 1.274 | 1 | 1.291 | 1.275 | 42 |

Die Historie belegt die Last einzelner Scans. Wie viele Tabellenblöcke zwischen zwei Wartungsläufen ihre Sichtbarkeitsmarkierung verloren, lässt sich daraus nicht rekonstruieren.

- [x] P8as.175 · A und J auf isolierten Kopien mit 1.025 und 50.000 Dateien ohne Änderungen sowie unmittelbar nach den drei Schreibprofilen aus P8as.174 vergleichen. Je Profil denselben Ausgangszustand herstellen, Ergebnisgleichheit, Ausführungspläne, Heap Fetches und paarweise Laufzeiten prüfen.

## P8as.175 · A und J nach einzelnen Scans

**Ergebnis.** J war in 143 von 144 Paaren schneller. Über alle vier Profile sparte J bei 1.025 Dateien paarweise im Median 5,70 ms, bei 50.000 Dateien mit hohen inaktiven IDs 11,07 ms und mit niedrigen 9,91 ms. J ist damit der bevorzugte Kandidat für die Prüfung im vollständigen Aufruf. Bei einem Treffer im 30-Sekunden-Cache von `scanRequirementSummary()` entfällt die gemessene Abfrage bereits heute.

**Aufbau.** Isolierte PostgreSQL-18-Kopie von Schema 15, Ticket 96, Stand `b74d2a46e`. Vor jedem Profil wurde die Testtabelle aus denselben 49.282 Zeilen in physischer Reihenfolge aufgebaut, neu indiziert und mit `VACUUM ANALYZE` vorbereitet. Nur für diese Tabelle war Autovacuum abgeschaltet. Die drei Kataloge je Profil teilten sich dieselbe Tabelle mit anfangs 23.139 aktiven Findings in 1.001 Dateien. ↑ und ↓ bezeichnen zusätzliche inaktive IDs oberhalb bzw. unterhalb des ursprünglichen Bereichs.

Die Simulation übernahm aus P8as.174 die Anzahlen der Neuanlagen, Verschiebungen, Entfernungen und betroffenen Dateien. Sie verteilte die Änderungen reihum auf die 2, 7 bzw. 42 Dateien mit den meisten aktiven Findings. Nachfolger erhielten an derselben Position eine neue ID. Neue Zeilen verwendeten einen um ein Zeichen gekürzten Ausdruck mit entsprechend versetzter Startspalte. So blieben die Quelldateien unverändert. Die historische Verteilung auf einzelne Tabellenblöcke ist unbekannt. Nach dem Schreiben erfolgte keine weitere Wartung.

**Messung.** A verwendet den bisherigen Join mit `FETCH_BOTH`, J die Vorauswahl mit `EXISTS`, anschließend `LATERAL` und `FETCH_ASSOC`. Nach einem Aufwärmpaar folgten zwölf Paare in wechselnder Reihenfolge. Die Zeiten umfassen SQL, Übertragung und `SourceLocationSummary::inspect()` in Millisekunden. Die Ersparnis ist der Median der paarweisen Differenzen. Die Heap Fetches stammen aus sechs separaten Ausführungsplänen je Variante und Fall.

| Dateien | Änderungen | A | J | Ersparnis | Heap Fetches J |
|---|---:|---:|---:|---:|---:|
| 1.025 | 0 | 45,59 | 39,57 | 5,81 | 0 |
| 1.025 | 62 | 45,42 | 39,08 | 6,12 | 0 |
| 1.025 | 471 | 45,04 | 40,46 | 4,60 | 5 |
| 1.025 | 2.566 | 45,77 | 40,31 | 5,39 | 77 |
| 50.000 ↑ | 0 | 51,03 | 40,20 | 11,39 | 0 |
| 50.000 ↑ | 62 | 51,18 | 40,22 | 10,65 | 166 |
| 50.000 ↑ | 471 | 52,03 | 40,41 | 11,27 | 1.204 |
| 50.000 ↑ | 2.566 | 52,43 | 41,38 | 10,99 | 5.652 |
| 50.000 ↓ | 0 | 52,60 | 42,13 | 10,61 | 0 |
| 50.000 ↓ | 62 | 51,88 | 41,29 | 10,38 | 166 |
| 50.000 ↓ | 471 | 51,45 | 41,67 | 9,91 | 1.204 |
| 50.000 ↓ | 2.566 | 51,50 | 43,12 | 8,69 | 5.652 |

**Pläne und Kontrollen.** A las die Findings sequenziell. J behielt bei allen Lasten den Index-Only-Scan für die Vorauswahl bei. Im kleinen Katalog prüfte J jede Datei einzeln, in den großen Katalogen las J den Index einmal und verband die aktiven Datei-IDs per Merge Join (↑) oder Hash Join (↓). Auch mit 5.652 Heap Fetches blieb J im Median schneller. Der einzige langsamere Einzelwert trat bei 50.000 ↓ und maximaler Last auf. Kumulierte Änderungen über mehrere Scans bleiben eine Grenze dieser Messung.

Alle 288 gemessenen Aufrufe meldeten keine Abweichungen. In allen zwölf Fällen stimmten die fünf benannten Felder jeder Zeile, die Reihenfolge und die Kontrollauswertung mit 31 simulierten offenen und 16 erhaltenen Findings einschließlich der fünf Beispiele überein. Der Testserver wurde beendet. Die Anwendung verwendet weiterhin A.

- [x] P8as.176 · A und J auf einer isolierten Kopie im vollständigen Aufruf von `GenerationEditor::scanRequirementSummary()` vergleichen. Erzwungene Aktualisierung und Cache-Treffer getrennt messen, Ergebnis einschließlich Scan-Metadaten prüfen und über die Umstellung entscheiden.

## P8as.176 · Vollständige Prüfung des Scanbedarfs

**Empfehlung.** Die Abfrage der aktiven Quellpositionen in `GenerationEditor::scanRequirementSummary()` auf J umstellen und die Cache-Logik beibehalten. Bei erzwungener Aktualisierung war J in allen 60 Paaren schneller. Die paarweise Ersparnis betrug im Median 7,34 ms. Bei Cache-Treffern entfällt die Abfrage in beiden Varianten. Die Messung erlaubt keine Aussage zur Häufigkeit von Cache-Treffern im Alltag oder zur Ladezeit eines gesamten Tabs.

| Aufruf | Median A (ms) | Median J (ms) | P95 A (ms) | P95 J (ms) | J schneller |
|---|---:|---:|---:|---:|---:|
| Aktualisierung | 51,95 | 44,29 | 54,08 | 47,85 | 60/60 |
| Cache-Treffer | 1,84 | 1,86 | 2,45 | 2,48 | 28/60 |

**Aufbau.** Stand `f646b0f5a`, isolierte PostgreSQL-18-Kopie, Schema 15, Ticket 96 nach `VACUUM ANALYZE`. A lief mit der Projektklasse. Eine temporäre Klassenkopie für J änderte nur die Positionsabfrage auf `EXISTS` und `LATERAL` sowie deren Abrufmodus auf `FETCH_ASSOC`. Die Workbench-Verbindung war schreibgeschützt. Laravels Datenbank-Cache verwendete eine eigene temporäre Tabelle auf dem Testserver.

Nach vier Aufwärmpaaren wechselte die Reihenfolge von A und J in 60 Paaren. Auf jede Aktualisierung mit `true` folgte unmittelbar ein Aufruf mit `false`. Gemessen wurde die gesamte Methode inklusive Dateiprüfung bei Aktualisierung und Datenbank-Cache, ohne Anwendungsstart. P95 entspricht dem 57. geordneten Wert je Serie. Die paarweise Ersparnis bei Aktualisierung betrug bei A zuerst 7,50 ms und bei J zuerst 7,23 ms.

**Kontrollen.** Bei Aktualisierung liefen fünf Workbench-Abfragen und drei Cache-Anweisungen. Bei Cache-Treffern blieben drei Abfragen für Datenbankidentität, letzten Scan und Finding-Version sowie ein Cache-Lesezugriff. Alle 240 Messaufrufe lieferten identische Ergebnisse ohne Abweichungen oder erhaltene Findings. Scan-ID `03ceda9b-0c00-4f24-865c-7f8317fa4412` und Abschlusszeit stimmten mit der aktiven Operation überein.

Die Empfehlung gilt für den gemessenen Bestand und die Einzelprofile aus P8as.175. Der Nachteil nach vollständigem Austausch bei großen Katalogen aus P8as.173 bleibt relevant. Der Testserver wurde beendet. Die Anwendung verwendet weiterhin A.

- [ ] P8as.177 · Nach Abstimmung nur die Positionsabfrage in `scanRequirementSummary()` auf J umstellen. Auf der isolierten PostgreSQL-Umgebung Reihenfolge der Beispiele, erhaltene Findings, Scan-Metadaten und Cache-Verhalten prüfen.
