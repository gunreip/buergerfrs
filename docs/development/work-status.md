# Arbeitsstand

## Findings-Abfrage vom 29. Dezember 2026

- Workbench 0.26.16 ergänzt Schema 6 für Verschiebungsnachweise. Ergebnisse und Laufzeiten stehen in der [Performance-Roadmap unter P7u](../architecture/performance-roadmap.md#p7u--automatische-ableitung-der-verschiebungspaare).
- Das freigegebene Upgrade der Entwicklungsdatenbank von Schema 4 auf 6 ist abgeschlossen. Katalog, Bestätigungen und Verschiebungspaare sind geprüft. Die offene Liste sank im Median von 834 auf 466 ms, die Suche nach Save von 421 auf 391 ms. Beide ersten Seiten und alle Tab-Zähler blieben gleich.
- [P8b](../architecture/performance-roadmap.md#p8b--reviews-des-letzten-scans) ist mit Workbench 0.26.17 umgesetzt. Die Abfrage der letzten Scan-Reviews liegt bei 6,4 ms. Die Tab-Zähler benötigen mit leerem Cache noch 4,48 s.
- Der letzte reguläre Scan bestätigte #46673 und #46674 mit unveränderten Positionen und passenden Datei-Hashes.
- [P8c](../architecture/performance-roadmap.md#p8c--verschiebungsindex-für-workflow-zähler) nutzt den Verschiebungsindex für die Workflow-Zähler in Workbench 0.26.18. Alle Tab-Zähler zusammen benötigen bei leerem Cache noch 3,73 s.
- [P8d](../architecture/performance-roadmap.md#p8d--aktuelle-veröffentlichungen-gemeinsam-auswerten) ist mit Workbench 0.26.19 umgesetzt. Die gemeinsame Abfrage der fünf Workflow-Zähler sank von 2,90 auf 2,50 s. Alle Tab-Zähler zusammen benötigen mit leerem Cache noch 3,41 s.
- [P8e](../architecture/performance-roadmap.md#p8e--letzte-bearbeitung-nach-ereignisquelle-und-benutzerfilter) grenzt die Hauptkosten von `last_work` auf Veröffentlichungspläne und vorbereitete Quellcode-Ersetzungen ein. Die Messungen waren schreibgeschützt. Für die Umsetzung noch den Umgang mit abweichenden JSON-Typen und die Prüfung mehrerer aktiver Benutzer berücksichtigen. Die lokale Messreihe enthielt nur einen aktiven Benutzer.
- [P8f](../architecture/performance-roadmap.md#p8f--gemeinsame-auswertung-für-die-letzte-bearbeitung) ist mit Workbench 0.26.20 umgesetzt. Die fünf Workflow-Zähler benötigen ohne Filter 2,07 statt 2,48 s, beim aktiven Benutzer 2,10 statt 2,80 s. Für einen Benutzer ohne Treffer stieg der Median um 87 ms.
- [P8g](../architecture/performance-roadmap.md#p8g--kosten-der-planauswahl-und-der-json-typprüfung) zeigt im Leseversuch, dass ein einmaliger Zugriff auf das JSON-Dokument die Puffertreffer der Extraktion halbiert. Die Planauswahl kann bestehen bleiben.
- [P8h](../architecture/performance-roadmap.md#p8h--einmaliger-zugriff-auf-vorbereitete-ersetzungen) ist mit Workbench 0.26.21 umgesetzt. Alle 13 Tab-Zähler blieben gleich. Mit leerem Anwendungscache sank der Median von 3,12 auf 2,80 s. Alle 287 Prüfungen in der isolierten PostgreSQL-Umgebung waren erfolgreich.
- [P8i](../architecture/performance-roadmap.md#p8i--offene-quellcode-ersetzungen-und-letzte-bearbeitung) zeigt im Leseversuch für die fünf Workflow-Zähler ohne Filter 1,72 statt 2,00 s. Der Bestand enthielt keine offenen Ersetzungen. Ein SQL-Vergleich mit künstlichen Daten bestätigte die benutzerübergreifende Auswahl offener Vorgänge.
- [P8j](../architecture/performance-roadmap.md#p8j--gemeinsame-auswertung-vorbereiteter-ersetzungen) ist mit Workbench 0.26.22 umgesetzt. Alle 13 Tab-Zähler mit leerem Anwendungscache benötigen im Median 2,52 statt 2,81 s. Die Einzelaufgabe sank von 674 auf 428 ms. Das direkte Laden der Editordaten blieb bei rund 486 ms.
- [P8k](../architecture/performance-roadmap.md#p8k--abfragen-beim-öffnen-eines-findings) identifiziert die Scan-Historie als teuerste Abfrage in `inspect()`. Ein einmaliger JSON-Zugriff senkte im Versuch die Gesamtzeit je Gruppe um 202 bis 223 ms.
- [P8l](../architecture/performance-roadmap.md#p8l--scan-historie-im-finding-editor) ist mit Workbench 0.26.23 umgesetzt. Die Scan-Historie benötigt rund 73 ms. Der Editor lädt die gesamte Historie weiterhin beim Öffnen. Im Leseversuch sparte das Auslassen beider Historienabfragen weitere rund 180 ms. Als Nächstes das Laden beim ersten Aufklappen von „Recent working history“ abstimmen.
- [P8m](../architecture/performance-roadmap.md#p8m--historie-beim-ersten-aufklappen) ist mit Workbench 0.26.24 umgesetzt. Das Laden der Editordaten benötigt im Median 129 bis 156 ms. Die Historie kommt beim ersten Aufklappen hinzu.
- [P8n](../architecture/performance-roadmap.md#p8n--letzte-veröffentlichung-im-finding-editor) zeigt im isolierten Versuch mit 526 Plänen 0,04 bis 0,40 ms statt rund 102 ms für die letzte Veröffentlichung. Schema 6 und Anwendung bleiben unverändert. Als Nächstes den gezielten GIN-Index und die Vorauswahl zusammen abstimmen.
- [P8o](../architecture/performance-roadmap.md#p8o--veröffentlichungsindex-in-schema-7) ist mit Workbench 0.26.25 umgesetzt. Schema 7 beschleunigt die Abfrage der letzten Veröffentlichung im isolierten Vergleich von rund 102 ms auf unter 1 ms. Die bisherigen Versionen 2 bis 6 bleiben lesbar.
- [P8p](../architecture/performance-roadmap.md#p8p--lokale-aktivierung-von-schema-7) bestätigt das lokale Upgrade auf Schema 7. Die 54 Editorantworten blieben identisch. Die Editordaten benötigen im Median rund 23 ms mit Schlüssel und 3 ms ohne Schlüssel.
- [P8q](../architecture/performance-roadmap.md#p8q--vom-klick-zum-sichtbaren-finding-editor) misst für #46776 im isolierten Chromium-Test 1.291 ms mit 25 offenen Zeilen und 575 ms mit ID-Filter. Alle 25 Zeilen waren ohne Schlüssel. Als Nächstes die unnötige Statusabfrage für diese Zeilen prüfen.
- [P8r](../architecture/performance-roadmap.md#p8r--workflow-zustände-für-aktive-zeilen-mit-schlüssel) ist mit Workbench 0.26.26 umgesetzt. Für #46776 mit ID-Filter sank die SQL-Zeit von 189 auf 41 ms. Auf gemischten Seiten bleibt die Statusabfrage teuer. P8s prüft dafür den Verschiebungsindex.
- [P8s](../architecture/performance-roadmap.md#p8s--verschiebungsindex-für-freigaben-und-ausstehende-reviews) zeigt für 25 zugeordnete Findings im SQL-Versuch rund 63 % weniger Zeit bei identischen Sprachzuständen. P8t soll nach Abstimmung den Verschiebungsindex für Freigaben und ausstehende Reviews verwenden.
- [P8t](../architecture/performance-roadmap.md#p8t--workflow-zustände-mit-verschiebungsindex) ist mit Workbench 0.26.27 umgesetzt. Auf der gemischten Seite sank die Klickzeit im isolierten Chromium-Test von 1.379 auf 1.128 ms. Als Nächstes den Aufwand der erneuten Listendarstellung messen.
- [P8u](../architecture/performance-roadmap.md#p8u--kosten-der-erneuten-listendarstellung) zeigt im isolierten Versuch ohne erneute Listendarstellung bei 25 Findings eine um 404 bis 506 ms kürzere Öffnungszeit. P8v soll die getrennte Aktualisierung des Editors und die Aktualität der Liste prüfen.
- [P8v](../architecture/performance-roadmap.md#p8v--finding-editor-als-livewire-island) erreichte beim direkten Öffnen im isolierten Versuch 215 bis 350 ms. Vor der Übernahme müssen kombinierte Aktionen die vollständige Ansicht behalten und die Tab-Zähler nach Änderungen zeitnah aktualisiert werden.
- [P8w](../architecture/performance-roadmap.md#p8w--direkter-aufruf-aus-der-findings-tabelle) ist mit Workbench 0.26.28 umgesetzt. Der direkte Aufruf aus der Tabelle lag im isolierten Chromium-Test bei 227 bis 344 ms. Nach Zuordnung und Entwurfsspeicherung werden die Tab-Zähler neu abgefragt.
- [P8x](../architecture/performance-roadmap.md#p8x--finding-editor-im-vollständigen-app-layout) bestätigt das Editorziel im vollständigen Testlayout bei allen 25 Öffnungen (201–282 ms). Die Tab-Zähler benötigten im Median 2.563 ms mit leerem Cache und 119 ms bei Wiederholung.
- [P8y](../architecture/performance-roadmap.md#p8y--laufzeit-der-tab-zähler) zeigt bei direkter Wiederholung 60 ms für die Sprachdatei-Nutzungsabfrage von insgesamt 109 ms. Beim Neuaufbau der Zähler bleibt die gemeinsame Workflow-Abfrage mit rund 1,6 s der größte Einzelposten.
- [P8z](../architecture/performance-roadmap.md#p8z--aktive-namen-für-die-sprachdateizähler) zeigt für UNION im isolierten Versuch rund 73 ms statt 88–90 ms bei gefülltem Cache. Alle 13 Zähler und 28 Dateidetails blieben gleich.
- [P8aa](../architecture/performance-roadmap.md#p8aa--sprachdateizähler-mit-aktiven-namen) ist mit Workbench 0.26.29 umgesetzt. Die Sprachdateizähler benötigen im Median 35,43 statt 56,17 ms bei unveränderten Dateidetails.
- [P8ab](../architecture/performance-roadmap.md#p8ab--ausführungspläne-der-workflow-zähler) zeigt 1.081 Suchen nach der letzten Einreichung und 1.031 vollständige Durchläufe der Schlüsselzuordnungen pro Abruf.
- [P8ac](../architecture/performance-roadmap.md#p8ac--indexvergleich-für-die-workflow-zähler) zeigt auf der Kopie mit beiden Indizes 904 statt 1.547 ms für die fünf Workflow-Zähler ohne Filter. Schema 7 bleibt unverändert.
- [P8ad](../architecture/performance-roadmap.md#p8ad--workflow-indizes-in-schema-8) ist mit Workbench 0.26.30 umgesetzt. Auf der privaten Kopie sank der Neuaufbau aller 13 Tab-Zähler von 2.361 auf 1.704 ms.
- [P8ae](../architecture/performance-roadmap.md#p8ae--schema-8-auf-der-entwicklungsdatenbank) ist abgeschlossen. Die Entwicklungsdatenbank verwendet Schema 8 und beide Indizes. Alle 13 Zähler blieben gleich. Der Neuaufbau sank von 2.459 auf 1.740 ms.
- [P8af](../architecture/performance-roadmap.md#p8af--veröffentlichte-fundstellen-einmal-je-abruf-laden) ist abgeschlossen. Im isolierten Vergleich sank der Median für alle 13 Zähler von 1.733 auf 1.461 ms.
- [P8ag](../architecture/performance-roadmap.md#p8ag--gemeinsame-auswahl-im-generationeditor) ist mit Workbench 0.26.31 umgesetzt. Der Median sank von 1.815 auf 1.514 ms.
- [P8ah](../architecture/performance-roadmap.md#p8ah--scanbestätigung-und-zeitanteil-der-workflow-zähler) bestätigt #46861 und #46862 als Nachfolger mit Schlüssel #1956. Keine offenen Quellcodeprobleme. Die fünf Workflow-Zähler beanspruchen 62,5 % der Zeit beim Neuaufbau.
- [P8ai](../architecture/performance-roadmap.md#p8ai--jit-nur-für-die-fünf-workflow-zähler-aussetzen) ist abgeschlossen. Die isolierte Variante spart beim Neuaufbau 135 bis 153 ms.
- [P8aj](../architecture/performance-roadmap.md#p8aj--jit-für-die-workflow-zähler) ist mit Workbench 0.26.32 umgesetzt. Der Median ohne Benutzerfilter sank beim Neuaufbau von 1.498 auf 1.346 ms.
- [P8ak](../architecture/performance-roadmap.md#p8ak--publikationskontexte-einmal-auswerten) ist abgeschlossen. Die isolierte Variante senkte den Median ohne Benutzerfilter von 1.360 auf 1.131 ms.
- [P8al](../architecture/performance-roadmap.md#p8al--gemeinsame-publikationskontexte) ist mit Workbench 0.26.33 umgesetzt. Ohne Benutzerfilter sank der Median beim Neuaufbau von 1.327 auf 1.104 ms.
- [P8am](../architecture/performance-roadmap.md#p8am--publikationszugriffe-beim-neuaufbau) ist abgeschlossen. Die isolierte gemeinsame Auswahl senkte die Zeit für zwei Abfragen von 376 auf 244 ms.
- [P8an](../architecture/performance-roadmap.md#p8an--vollständiger-neuaufbau-mit-gemeinsamen-publikationsdaten) ist abgeschlossen. Die isolierte Variante senkte den Median ohne Filter von 1.103 auf 986 ms. 15 von 18 Neuaufbauten blieben unter einer Sekunde.
- [P8ao](../architecture/performance-roadmap.md#p8ao--gemeinsame-publikationsdaten-im-zählerabruf) ist in Workbench 0.26.34 umgesetzt. Der Median ohne Filter sank beim vollständigen Neuaufbau von 1.141 auf 1.030 ms.
- [P8ap](../architecture/performance-roadmap.md#p8ap--tab-zähler-nach-dem-regulären-scan) bestätigt #46870 und #46871 für Schlüssel #1956. Alle 18 vollständigen Neuaufbauten blieben unter einer Sekunde, alle direkten Cache-Treffer unter 72 ms.
- [P8aq](../architecture/performance-roadmap.md#p8aq--findings-und-modale-nach-dem-scan) zeigt 480 ms für die offene Liste und 431–564 ms für die Suche nach Save. Im Workflow-Status beansprucht die Scanbestätigung allein 811–829 ms.
- [P8ar](../architecture/performance-roadmap.md#p8ar--workflow-status-im-isolierten-vergleich) senkte im isolierten Versuch die Zeit für zwei verknüpfte Findings von rund 1.310 auf 338 und 306 ms. Alle sieben Prüffälle für die Scanbestätigung bestanden.
- [P8ar.1](../architecture/performance-roadmap.md#p8ar1--scanbestätigung-im-workflow-status) ist mit Workbench 0.26.35 umgesetzt. Der Workflow-Status für zwei verknüpfte Findings benötigt im Backend 340 und 311 ms.
- [P8ar.2](../architecture/performance-roadmap.md#p8ar2--prüfung-nach-dem-regulären-scan) bestätigt alle Schritte für #46870 und #46871. [P8as](../architecture/performance-roadmap.md#p8as--publikationsdaten-bei-suche-und-seitenwechsel) ergab im Versuch 260 und 266 ms für „Save“ mit einmaliger Publikationsauswahl.
- [P8as.1](../architecture/performance-roadmap.md#p8as1--gemeinsame-publikationsdaten-für-offene-findings) ist mit Workbench 0.26.36 umgesetzt. Die Suche nach „Save“ lag vor dem Scan bei 280 und 274 ms.
- [P8as.2](../architecture/performance-roadmap.md#p8as2--seitenwechsel-mit-datenbank-cache) bestätigt alle 22 Fundstellen nach dem Scan. Der Kurzzeit-Cache lieferte im Parallelversuch veraltete Daten.
- [P8as.3](../architecture/performance-roadmap.md#p8as3--vorab-extrahierte-publikationskontexte) senkte im isolierten Versuch die Publikationsabfrage von rund 131 auf unter 5 ms. Fehlende Kontexte verfälschten das Ergebnis.
- [P8as.4](../architecture/performance-roadmap.md#p8as4--vollständigkeit-und-rückgriff-auf-den-originalplan) erreichte im isolierten Versuch mit Inhaltsprüfung 203–207 ms für die offene Liste.
- [P8as.5](../architecture/performance-roadmap.md#p8as5--publikationskontexte-in-schema-9) ist mit Workbench 0.26.37 umgesetzt. Das Upgrade auf Schema 9 wurde isoliert geprüft.
- [P8as.6](../architecture/performance-roadmap.md#p8as6--lokale-aktivierung-von-schema-9) ist abgeschlossen. Schema 9 ist lokal aktiv. Alle 526 Läufe sind vollständig übernommen. Die erste offene Seite sank im Median von 346 auf 224 ms.
- [P8as.7](../architecture/performance-roadmap.md#p8as7--erster-listenabruf-und-dateinachweise) bestätigt #46888 und #46889 für Schlüssel #1956. Der Neuaufbau der Dateinachweise kostet rund eine Sekunde. Bei gefülltem Datenbank-Cache sank die Listenzeit im Versuch mit 64 Schlüsseln je Abfrage von 302 auf 238 ms.
- [P8as.8](../architecture/performance-roadmap.md#p8as8--dateinachweise-in-gruppen-lesen) ist mit Workbench 0.26.38 umgesetzt. Bei 627 Cache-Treffern sank der Median der offenen Liste von 309 auf 251 ms.
- [P8as.9](../architecture/performance-roadmap.md#p8as9--dateinachweise-nach-dem-scan-vorbereiten) ist mit Workbench 0.26.39 umgesetzt. Nach regulären Scans werden Dateinachweise im Hintergrund vorbereitet.
- [P8as.10](../architecture/performance-roadmap.md#p8as10--dateinachweise-nach-dem-regulären-scan) ergab nach dem Scan vom 30. Dezember 255 ms mit allen 627 Treffern und 1.191 ms nach Ablauf. Die Ergebnisse waren identisch.
- [P8as.11](../architecture/performance-roadmap.md#p8as11--kosten-der-dateiprüfung-ohne-cache) ergab 679 ms für den Aufrufkontext und 14 ms fürs Einlesen.
- [P8as.12](../architecture/performance-roadmap.md#p8as12--gemeinsame-dateifassung-im-isolierten-versuch) senkte im isolierten Versuch die Listenzeit ohne Cache von 1.168 auf 958 ms.
- [P8as.13](../architecture/performance-roadmap.md#p8as13--gemeinsame-prüfung-der-dateinachweise) ist mit Workbench 0.26.40 umgesetzt. Die Liste ohne Cache sank im Median von 1.193 auf 909 ms. Bei einer erkannten Änderung während der Gruppenprüfung bleibt die Datei für diesen Abruf unbestätigt.
- [P8as.14](../architecture/performance-roadmap.md#p8as14--aufwand-der-blade-erkennung) ergab im isolierten Versuch 891 ms ohne und 804 ms mit Vorprüfung der Blade-Bereiche. Damit entfielen 99,6 % der Bereichsvergleiche.
- [P8as.15](../architecture/performance-roadmap.md#p8as15--vorprüfung-der-blade-bereiche) ist mit Workbench 0.26.41 umgesetzt. Die Listenzeit ohne Cache sank im Median von 931 auf 832 ms.
- [P8as.16](../architecture/performance-roadmap.md#p8as16--kürzere-suche-nach-dem-php-blockende) senkte im isolierten Versuch die Zeit für die Erkennung der PHP-Blockenden von 61,4 auf 5,2 ms.
- [P8as.17](../architecture/performance-roadmap.md#p8as17--blockenden-in-blade-dateien-prüfen) ist mit Workbench 0.26.42 umgesetzt. Die Listenzeit ohne Cache sank im Median von 826 auf 762 ms.
- [P8as.18](../architecture/performance-roadmap.md#p8as18--offene-liste-mit-datenbank-cache) ergab im Median 766 ms mit leerem und 243 ms mit gefülltem Datenbank-Cache.
- [P8as.19](../architecture/performance-roadmap.md#p8as19--ausführungsplan-der-workflow-zustände) ergab 95,4 ms für die Workflow-Abfrage. Die Entfernungsprüfung durchsucht die Operationstabelle 47 Mal sequenziell.
- [P8as.20](../architecture/performance-roadmap.md#p8as20--partieller-index-für-scanzeitpunkte) senkte auf einer isolierten Kopie die Abfragezeit im Median von 106,3 auf 89,2 ms. Alle Ergebnisvergleiche einschließlich der Rückfallfälle stimmten überein.
- [P8as.21](../architecture/performance-roadmap.md#p8as21--scanzeitpunkt-in-schema-10) ist mit Workbench 0.26.43 umgesetzt. Neuaufbau und Upgrades auf Schema 10 sind isoliert geprüft.
- [P8as.22](../architecture/performance-roadmap.md#p8as22--lokale-aktivierung-von-schema-10) ist abgeschlossen. Schema 10 ist lokal aktiv. Die Workflow-Abfrage sank von 96,3 auf 80,1 ms, die offene Liste mit gefülltem Array-Cache von 214,1 auf 188,9 ms. Die Ergebnisse blieben identisch.
- [P8as.23](../architecture/performance-roadmap.md#p8as23--rekursive-nachfolgerprüfung) senkte im schreibgeschützten Versuch die Workflow-Abfrage von 79,6 auf 70,9 ms. Alle Rekursions- und Ergebniszeilen stimmten überein.
- [P8as.24](../architecture/performance-roadmap.md#p8as24--erste-zuordnung-und-gültigkeit-in-der-rekursion) ist mit Workbench 0.26.44 umgesetzt. Die Workflow-Abfrage sank von 86,4 auf 76,8 ms, die Tab-Zähler von 868,5 auf 839,8 ms. Alle verglichenen Ergebnisse blieben gleich.
- [P8as.25](../architecture/performance-roadmap.md#p8as25--gültigkeitsende-bei-aktiven-und-entfernten-verwendungen) ergab im schreibgeschützten Vergleich 63,74 statt 70,41 ms für die Workflow-Abfrage ohne Filter. Alle verglichenen Verwendungslisten und Ergebnisse blieben gleich.
- [P8as.26](../architecture/performance-roadmap.md#p8as26--gültigkeitsende-aus-der-nachfolgerprüfung-übernehmen) ist mit Workbench 0.26.45 umgesetzt. Die Workflow-Abfrage sank von 72,7 auf 65,5 ms, die Tab-Zähler von 804,3 auf 778,5 ms. Die Ergebnisse blieben gleich.
- [P8as.27](../architecture/performance-roadmap.md#p8as27--gesamtzahl-und-seiteninhalt-der-offenen-findings) ergab im schreibgeschützten Versuch für Zählung und erste Seite 26,21 statt 50,65 ms, mit „Save“ 48,29 statt 95,51 ms. Alle 17 Fälle lieferten identische Ergebnisse.
- [P8as.28](../architecture/performance-roadmap.md#p8as28--gemeinsame-auswahl-der-offenen-findings) ist mit Workbench 0.26.46 umgesetzt. Die erste Seite mit gefülltem Cache sank von 244,3 auf 213,0 ms und die Suche nach „Save“ von 238,9 auf 176,3 ms.
- [P8as.29](../architecture/performance-roadmap.md#p8as29--dateiprüfung-nach-dem-scan) bestätigt die Nachfolger #46906 und #46907. Die offene Liste benötigt mit leerem Cache 755,2 ms und mit gefülltem Cache 202,1 ms. Die Dateiprüfung allein kostet 552,0 ms.
- [P8as.30](../architecture/performance-roadmap.md#p8as30--wiederverwendung-geprüfter-dateinachweise) ergab im Leseversuch mit vorab vollständig geprüften Dateigruppen 205,1 statt 731,7 ms bei leerem Anwendungscache. Scanbestätigungen allein reichen nicht aus.
- [P8as.31](../architecture/performance-roadmap.md#p8as31--gültigkeit-der-dateinachweise) ergab nach einer simulierten Stunde 196,7 ms mit länger gültigem Cache, 247,2 ms mit separater Tabelle und 763,4 ms bei fünf Minuten Gültigkeit.
- [P8as.32](../architecture/performance-roadmap.md#p8as32--tagesfrist-für-vollständige-dateinachweise) ist mit Workbench 0.26.47 umgesetzt. Vollständige Dateinachweise gelten 24 Stunden. Nach einer simulierten Stunde sank der Median von 781,0 auf 210,3 ms. Nach Ablauf der Frist benötigte der Neuaufbau 804,9 ms.
- [P8as.33](../architecture/performance-roadmap.md#p8as33--vergleich-der-p8-ziele) bestätigt die gemessenen P8-Ziele mit vorbereiteten Dateinachweisen. Ohne Nachweise benötigen Seite 1 und die ersten Tab-Zähler einzeln 746 bzw. 1.419 ms.
- [P8as.34](../architecture/performance-roadmap.md#p8as34--überlappende-abrufe-von-liste-und-tab-zählern) fand 627 doppelt geprüfte Gruppen nur bei parallelem Start ohne Nachweise. Beim regulären Einstieg folgen die Zähler der Liste.
- [P8as.35](../architecture/performance-roadmap.md#p8as35--dateinachweise-innerhalb-der-zählerberechnung) ergab mit vorbereiteten Dateinachweisen 895,6 ms im bisherigen Ablauf und 887,2 ms im Versuch. Wegen des geringen Vorteils bleibt der Prüfweg unverändert.
- [P8as.36](../architecture/performance-roadmap.md#p8as36--laufzeit-der-13-tab-zähler) ergab 924,84 ms für die erste Berechnung mit vorbereiteten Dateinachweisen und 76,39 ms für die Wiederholung. Die gemeinsame Workflow-Abfrage benötigte rund 495 ms.
- [P8as.37](../architecture/performance-roadmap.md#p8as37--vorbereitete-quellcode-ersetzungen-in-der-zählerabfrage) ergab im Leseversuch 755,9 statt 877,6 ms für alle 13 Zähler bei vorab extrahierten Feldern. Ein Neuaufbau pro Abruf wäre zu teuer.
- [P8as.38](../architecture/performance-roadmap.md#p8as38--abgeleitete-tabelle-für-vorbereitete-ersetzungen) bestätigte isoliert 7,26 statt 133,58 ms für die Teilabfrage bei 416 KiB und rund 0,22 ms Mehrkosten je Einzeltransaktion im Median. 472 Prüfungen bestanden.
- [P8as.39](../architecture/performance-roadmap.md#p8as39--schema-11-für-vorbereitete-ersetzungen) ist mit Workbench 0.26.48 umgesetzt. Auf der isolierten Kopie benötigten alle 13 Zähler bei identischen Ergebnissen im Median 675 statt 1.406 ms.
- [P8as.40](../architecture/performance-roadmap.md#p8as40--lokale-aktivierung-von-schema-11) ist abgeschlossen. Schema 11 ist lokal aktiv. Katalog und alle 1.861 abgeleiteten Zeilen sind geprüft. Alle 13 Zähler blieben gleich. Mit vorbereiteten Dateinachweisen sank der Median von 872,5 auf 708,5 ms.
- [P8as.41](../architecture/performance-roadmap.md#p8as41--gemeinsamer-start-mit-schema-11) ergab beim sequenziellen Einstieg mit leerem Cache 768 ms für die Liste und 730 ms für die Zähler. Die Wiederholung benötigte 195 bzw. 64 ms. Beim parallelen Start prüften beide Prozesse alle 627 Gruppen.
- [P8as.42](../architecture/performance-roadmap.md#p8as42--teilweise-fehlende-dateinachweise) fand lokal 627 gültige Nachweise mit gleichem Ablaufzeitpunkt. Bei 32 fehlenden Gruppen lag der Median der offenen Liste je nach Prüfaufwand zwischen 193 und 470 ms.
- [P8as.43](../architecture/performance-roadmap.md#p8as43--dateinachweise-vor-ablauf-erneuern) ergab nach simuliertem Ablauf 755 ms ohne Vorbereitung und 186 ms mit gezielter Erneuerung vor Ablauf. Der bestehende Job erneuert gültige Treffer nicht.
- [P8as.44](../architecture/performance-roadmap.md#p8as44--geplante-erneuerung-der-dateinachweise) ist mit Workbench 0.27.0 umgesetzt. Der Scheduler startet die Erneuerung alle 30 Minuten mit einer Stunde Vorlauf. Cron ist aktiv, der Befehl wurde isoliert geprüft.
- [P8as.45](../architecture/performance-roadmap.md#p8as45--scanbestätigung-und-regulärer-erneuerungslauf) bestätigt #46906 und #46907 als abgeschlossen. Der reguläre 06:00-Uhr-Lauf endete nach dem Backup mit Exitcode 0. Alle 627 Nachweise waren gültig und blieben unverändert.
- [P8as.46](../architecture/performance-roadmap.md#p8as46--vergleich-mit-workbench-0270) bestätigt alle Zeitziele mit vorbereiteten Dateinachweisen. Bei leerem Cache überschreiten beide direkten Seitenabrufe und die erste Zählerabfrage ihre Ziele.
- [P8as.47](../architecture/performance-roadmap.md#p8as47--zeitanteile-bei-leerem-cache) ordnet der Kontextprüfung bei leerem Cache 445 bis 458 ms pro Abruf zu. Das Speichern dauert 12 bis 14 ms.
- [P8as.48](../architecture/performance-roadmap.md#p8as48--aussagekraft-der-scandaten) zeigt, warum eine Scanbestätigung die strenge Quellcodeprüfung nicht ersetzt.
- [P8as.49](../architecture/performance-roadmap.md#p8as49--isolierter-vergleich-dauerhafter-dateinachweise) erreicht im isolierten Versuch bei leerem Anwendungscache mit 627 vorbereiteten Fingerabdrücken alle gemessenen Ziele.
- [P8as.50](../architecture/performance-roadmap.md#p8as50--austausch-und-ausfall-der-dateinachweise) bestätigt den atomaren Austausch in PostgreSQL mit einem aktiven Bestand je Generation.
- [P8as.51](../architecture/performance-roadmap.md#p8as51--integrationsplan-für-schema-12) beschreibt den Entwurf für Scanabschluss, Queue und Scheduler.
- [P8as.52](../architecture/performance-roadmap.md#p8as52--speicher-und-upgrade-für-schema-12) ergänzt den Nachweisspeicher und das explizite Upgrade in Workbench 0.28.0. Die lokale Generation bleibt auf Schema 11.
- [P8as.56](../architecture/performance-roadmap.md#p8as56--automatische-vorbereitung-nach-dem-scan) bestätigt die automatische Vorbereitung nach dem regulären CLI-Scan unter Schema 12. Der Laravel-Hintergrundprozess hat Auftrag 2 mit 627 Gruppen aktiviert.
- [P8as.60](../architecture/performance-roadmap.md#p8as60--gemeinsamer-bearbeiten-button) bestätigt im isolierten Vergleich einen beschrifteten Bearbeiten-Button mit 142.325 Bytes weniger je Listenantwort. Verzögerten Fokuswechsel bei offenem Tooltip und ResizeObserver-Meldung separat untersuchen.
- [P8as.61](../architecture/performance-roadmap.md#p8as61--sichtprüfung-in-der-findings-tabelle) ist abgenommen. In Workbench 0.29.2 nutzt „Fundstelle bearbeiten“ die gemeinsame Komponente aus [P8as.62](../architecture/performance-roadmap.md#p8as62--gemeinsamer-aktionsbutton). Auch die Scan-Aktionen nutzen den gemeinsamen Button. Die [Bestandsaufnahme der Aktionsbuttons](../architecture/workbench-action-buttons.md) ist abgeschlossen. Mit 0.29.60 sind alle 114 Paare der Klassen A, B1, B2 und B3 umgestellt. Der [isolierte Vergleich](../architecture/workbench-action-buttons.md#abschlussmessung) ergab rund 164 kB weniger HTML pro Findings-Liste mit 25 Zeilen. Mit Workbench 0.29.61 und TW-Graph 0.4.7 sind auch die [18 Sondergruppen](../architecture/workbench-action-buttons.md#sondergruppen) der Klassen C und D umgestellt. Die drei E-Gruppen bleiben bestehen. Workbench 0.29.62 behebt den leeren Dialog [Shared findings](../architecture/workbench-action-buttons.md#shared-findings) beim Öffnen aus dem Editor und den horizontalen Überlauf bei 390 px. Workbench 0.29.63 aktualisiert auch die [weiteren Dialoge aus dem Finding-Editor](../architecture/workbench-action-buttons.md#weitere-dialoge-aus-dem-finding-editor). Seit 0.29.64 ist die [Quellcodevorschau im Finding-Editor](../architecture/workbench-action-buttons.md#quellcodevorschau-im-finding-editor) für aktive Findings mit gespeicherter Zuordnung verfügbar. Seit 0.29.65 nutzen Tabellen und Dialoge den [gemeinsamen Workflow-Status](../architecture/workbench-action-buttons.md#gemeinsamer-workflow-status). Seit 0.29.66 nutzen vier Ansichten [Sprachflaggen ohne Buttons](../architecture/workbench-action-buttons.md#sprachflaggen-und-icon-hinweise). Der Fokuswechsel bei schneller Tasteneingabe bleibt offen.

## Scanprüfung vom 22. Dezember 2026

- Bereits bestätigte Vorkommen sichern die Reihenfolge wiederholter PHP-Aufrufe. Bei gleichem Versatz und gleicher Spalte darf der Scan die übrigen Positionen zuordnen, wenn die historische und aktuelle Methode bis auf Leerraum dieselben Tokens in denselben relativen Zeilen enthalten.
- Bei einem umgebauten Flux-Tab kann das gespeicherte Drei-Zeilen-Fenster aus der Git-Historie den ursprünglichen Tab-Namen belegen. Name und Beschriftung einschließlich Zähler müssen eindeutig passen.
- Die schreibgeschützte Vorschau erkannte zwölf der dreizehn mehrdeutigen Positionen. Zur Abnahme nach einem regulär gespeicherten Scan die Nachfolger von #221 und #44993 prüfen. Bei #45013 passen zwei Button-Texte zum früheren Codeausschnitt. Die Auswahl zwischen dem deaktivierten und dem verlinkten Button erfordert eine manuelle Entscheidung.

## Sammelabschluss vom 21. Dezember 2026

- BuergerFRS 0.6.1, Translation Workbench 0.24.2 und TW-Graph 0.4.5 enthalten die Korrekturen an den übersetzten Oberflächen. Die lokalen Playwright-Werkzeuge erhalten keine eigene Produktversion.
- Der globale Inspector-Schalter protokolliert Änderungen über `admin.settings.translation_inspector_mode.changed`. Der Eintrag enthält den bisherigen und den neuen Schaltzustand. Die persönliche Aktivierung bleibt sitzungsbezogen.
- Die TW-Graph-Übersicht gibt die Layoutdaten nach dem letzten Teilgraphen frei. Der Speichertest prüft weiterhin die vollständige Übersicht mit 128 MiB einschließlich der simulierten Anfragelast.

## Playwright im lokalen Administrationsmenü

- Im Report zeigt „Test run history“ die letzten 20 archivierten Läufe ohne Pagination. „Test results“ bleibt auf Testfälle des geöffneten Laufs beschränkt. Der Vergleich erscheint ab zwei Läufen mit Bildern und bietet nur gemeinsame Bildnamen an.
- Die Run-ID in „Test results“ entspricht der ausgewählten Zeile. „Open report“ führt für andere Läufe direkt zu den Ergebnissen. Im Vergleich sperrt jede Auswahl denselben Lauf auf der Gegenseite.
- Der Playwright-Reporter archiviert nach dem HTML-Reporter unter `storage/app/private/playwright-outputs/runs/`. Die Run-ID ist der Startzeitpunkt in Millisekunden. Historische Galerien verwenden die tatsächlichen PNG-Anhänge des letzten Versuchs je Test, auch bei Fehlern. Läufe ohne Bilder haben keinen Galerie-Link.

- Der Menüpunkt Report zeigt den letzten Lauf mit Flux. Die Übersicht liegt in `resources/views/livewire/admin/playwright-report.blade.php`, die Detailansichten im gleichnamigen Unterordner. Der Reader liest das eingebettete ZIP aus dem HTML-Report. Der Originalreport bleibt unter `/admin/playwright/report/original.html` verfügbar. Ältere Läufe ohne Browserangabe zeigen diese als nicht erfasst an.

- Layout und Vorschau der Gallery liegen in `resources/views/livewire/admin/playwright-gallery.blade.php`. Die Livewire-Komponente `App\Livewire\Admin\PlaywrightGallery` liefert übersetzbare Gruppen, Bildtitel und Hinweise. Die Suche berücksichtigt Titel, Gruppen und technische Bildnamen. Die separat erzeugte HTML-Galerie bleibt offline verfügbar.

- Galerie und Report liegen unter `storage/app/private/playwright-outputs/`. PHP-FPM kann die Ausgaben über vererbte Leserechte laden. Der bisherige Ordner `playwright/` bleibt für die Testsitzung und Diagnosen gesperrt.

- Unter Administration → Playwright öffnen Gallery und Report die lokal vorhandenen Ausgaben in eigenen Tabs. Die Livewire-Galerie benötigt `coverage.json`, der Report seine HTML-Datei. Fehlt die jeweilige Datei, bleibt der Eintrag deaktiviert. Die Galerie zeigt den letzten erfolgreichen Lauf, der Report den zuletzt erzeugten Testbericht.
- Die regulären Admin-Middlewares gelten auch für Playwright. Nur lokal angemeldete Admins und Super-Admins erhalten ohne zusätzliche E-Mail-Prüfung Zugriff auf beide Seiten und die zugehörigen PNGs. Sitzungsdaten und andere Testdateien bleiben privat. Das Menü startet keinen Testlauf.

## Manuelle Begründungen · Translation Workbench 0.24.1

- Die manuellen Auswahllisten und Vorbelegungen lassen Gründe mit dem Zusatz `(Automatic workflow shared candidates)` und den automatischen Grund für Erstentwürfe aus verifizierten Sprachdateien aus. Das gilt auch beim erneuten Öffnen und bei der Rückkehr zum gespeicherten Schlüssel.
- Die ursprünglichen Begründungen bleiben in der Historie erhalten. Manuelle Shared-UI-Gründe und Short Track bleiben auswählbar. 40 gezielte Pest-Tests und Pint bestanden.

## In progress und Zeitüberschreitung · Translation Workbench 0.24.0

- Am 17.12.2026 meldete Nginx um 22:29:20 beim Livewire-Aufruf einen 504. Lauf `d5ccbb20-4638-4c4f-88fe-df50aeb9f54a` schloss bis 22:30:18 alle 25 Schlüssel ab. Den Lauf nicht erneut veröffentlichen.
- Die Vorschau lädt Aufgaben und Sprachstatus gebündelt. Die automatische Fortsetzung bearbeitet bis zu vier Schlüssel oder 32 Dateien je Abschnitt und prüft nach jeder Einheit das Zeitbudget von acht Sekunden. Eine laufende Einzeloperation wird nicht abgebrochen. Automatische Fortsetzungen überspringen vorherige Blockaden. Ein manueller Neuversuch bleibt möglich.
- Die Vorschau trennt die Zahl der zugeordneten Findings von ausstehenden Ersetzungen und Scan-Bestätigungen. Diese beiden Mengen können sich überschneiden. Der gezielte Scan bestätigt in Dateien mit Prüfhinweisen ausschließlich unveränderte Positionen bei passendem Dateihash. Die Prüffälle bleiben offen.
- 156 isolierte PostgreSQL-Prüfungen bestanden. Die lokale Leseprüfung für 25 Schlüssel dauerte 2,58 Sekunden. Alle neun fehlenden Bestätigungen in sechs Dateien waren eindeutig. Der historische Lauf blieb unverändert. Am 18.12.2026 abgenommen. Laut Rückmeldung sind alle betroffenen Findings aufgelöst. Kein weiterer Nachtrag erforderlich.

## Erstentwürfe aus verifizierten Sprachdateien · Translation Workbench 0.24.0

- Die Workbench konnte Werte aus Sprachdateien anzeigen, obwohl Revisionen fehlten. Beim Bestätigen von Shared Candidates legt sie fehlende Erstentwürfe für Englisch und die Zielsprache an, wenn pro fehlender Sprache genau ein verknüpfter Beleg mit Schlüssel, Pfad und aktuellem, nicht leerem Dateiwert übereinstimmt. Bestehende Revisionen bleiben erhalten. Bei ungeklärten Werten bleibt die manuelle Prüfung erforderlich.
- Der reguläre automatische Workflow kündigt die Übernahme in der schreibfreien Vorschau an und überprüft sie beim Start erneut. Die gemeinsame Zuordnung erteilt keine Freigabe. Erst nach Veröffentlichung können die betreffenden Quellstellen ersetzt werden.
- Lokaler Nachtrag zum Lauf `5510f438-042f-4642-9a60-5d87456b5b85` vom 17.12.2026 für 44 Schlüssel mit 292 neu verknüpften Findings. 88 Erstentwürfe (Revisionen 972–1059) mit eigenem Grund und Ereignissen gespeichert. Alle 70 Schlüssel besitzen nun beide Revisionen. Keine Veröffentlichung oder Quellcode-Ersetzung ausgeführt.
- 11 Pest-Tests, 295 isolierte PostgreSQL-Prüfungen und gezieltes Pint bestanden. Die schreibgeschützte Vorschau für #994, #1044, #1040 und #1468 zeigte jeweils beide Sprachen ohne Fehler.

## Shared Candidates nach Übersetzungsaufruf · Translation Workbench 0.24.0

- Bei einer zusätzlichen Zuordnung behält eine unveränderte veröffentlichte Revision ihren Status. Eine noch unveröffentlichte Freigabe mit geändertem Kontext muss erneut geprüft werden. Der isolierte UI-Test prüft beide Fälle.
- Statusfilter, kompakte Listen, Zähler, Shared / UI, Short Track und automatische Zuordnung vergleichen Ausgangstext, Übersetzungsfunktion und weitere Argumente. Für bereits eingesetzte Schlüssel zählt der belegte Ausgangstext. Leerraum zwischen PHP-Tokens und ein abschließendes Komma im Aufruf ändern die Gruppe nicht. Vorhandene Schlüsselverknüpfungen bleiben sichtbar.
- Die schreibgeschützte Short-Track-Abfrage für #44296 ergab #42356 und #43040. #43006 mit explizitem `locale: 'en'` gehört zu einer eigenen Gruppe. Es ist kein neuer Scan erforderlich.

## Quellcodevergleich bei weggefallenen Vorkommen · Translation Workbench 0.23.0

- Abgenommen. Die gezielten Scan- und Modaltests sowie Pint bestehen.
- Bleiben weniger identische Aufrufe als offene Findings übrig, prüft die Scanplanung auch die Fundzeile mit beiden Nachbarzeilen und der Byte-Spalte. Nur beidseitig eindeutige Treffer mit kompatiblem Kontext können verschoben werden. Fehlende Vergleichsdaten, gleichwertige Treffer und mögliche Umformatierungen bleiben zur Prüfung offen.
- „Matching evidence“ zeigt das Ergebnis dieser Prüfung. Grün markiert den Aufruf, Cyan den passenden Kontext, Rot eine Abweichung und Gelb eine ungeklärte Zuordnung. Archivierung setzt die vollständige Abdeckung der Vorkommen voraus.
- Im geprüften Arbeitsstand von `finding-candidates.blade.php` wechselt #28283 von `12:31` nach `11:31`. #28282 ist zur Archivierung vorgesehen. Beide Vorschauen wurden schreibgeschützt geprüft. Der Scan wurde nicht gespeichert.

## Translation Inspector – Reload · Translation Workbench 0.22.1

- Nach erfolgreichem Öffnen ersetzt die Workbench die signierte Adresse im aktuellen Verlaufseintrag durch den Findings-Tab. Ein Reload öffnet die Liste. Ein erneuter Alt-Klick mit eindeutigem Treffer erzeugt einen neuen Link für 30 Minuten.
- 15 Inspector-Tests und gezieltes Pint bestanden. Chromium prüfte den Reload mit isolierter Livewire-Testseite. Der PostgreSQL-Aktivitätseintrag zum Versionswechsel konnte nicht geschrieben werden.

## Translation Inspector – Phase 5 · Zuordnung prüfen

- Der Inspector zeigt bei eindeutigem Treffer die Finding ID und bei aktueller Zuordnung die Key ID. „Shared key“ zählt alle aktiven Fundstellen mit gültiger Zuordnung einschließlich der geöffneten Fundstelle. Bei genau einer steht „Single key“. Eine vom Quelltext abweichende Zuordnung erscheint als „Assigned key“.
- Phase 5 ist abgenommen. Die isolierte Browserprüfung verwendete simulierte Livewire-Antworten. Die Inspector-Tests und die gezielte Pint-Prüfung bestanden. Der projektweite Pint-Lauf meldete 422 Dateien.
- BuergerFRS 0.6.0 und Translation Workbench 0.22.0 sind im Manifest erfasst. PostgreSQL war für die Aktivitätseinträge beider Versionswechsel nicht erreichbar.

## Translation Inspector – Phase 4 · BuergerFRS 0.5.0 und Translation Workbench 0.21.0

- Alt-Klick erkennt auch statische Beschriftungen der Workbench-Komponenten für Tooltips und Detailzeilen sowie Flux-Callout-Überschriften. Der Inspector prüft beim Nachschlagen und beim Öffnen, ob genau eine aktive Fundstelle zu Datei, Zeile, Byte-Spalte und Aufruf im aktuellen Quelltext passt.
- „Open finding“ öffnet die reguläre Bearbeitung im selben Tab. Der signierte Link gilt 30 Minuten für den angemeldeten Benutzer. Die Zuordnung zu einem eigenen Schlüssel erfolgt bei Bedarf im Editor.
- Phase 4 ist abgenommen. Der Wechsel zur Workbench ersetzt die bisherige Ansicht. Das Layout liegt als `flux:modal` mit Callouts für Text, Schlüssel und Quelldatei in `resources/views/livewire/translation-inspector.blade.php`. Der isolierte Chromium-Test bestätigte, dass beim Schließen über Escape oder „Close“ das darunterliegende Modal samt Auswahl erhalten bleibt. PostgreSQL war für die Aktivitätseinträge beider Versionswechsel nicht erreichbar.

## Translation Inspector – Phase 3 · BuergerFRS 0.4.0 und Translation Workbench 0.20.1

- Alt-Klick zeigt für direkte statische Blade-Ausgaben in App- und Paket-Views den relativen Dateipfad mit Zeile und Spalte. Der VS-Code-Link nutzt die WSL-Konfiguration der Workbench. Bei wiederholten Schlüsseln zählt die Position des jeweiligen Aufrufs. Ohne verifizierten View-Pfad entfällt der Link.
- Einfache Literale erhalten das Badge „Unassigned“. Die Anzeige beschreibt den Aufruf im Quellcode. Sie fragt keine gespeicherte Zuordnung in der Workbench ab.
- Phase 3 ist abgenommen. Der Sprung in VS Code wurde bestätigt. Der formatierte Tooltip für den letzten Scan zeigt nach Ablauf der Frist den Sperrgrund. Der isolierte Chromium-Test prüfte den Link und den Tooltip-Wechsel. PostgreSQL war für die Aktivitätseinträge beider Versionswechsel nicht erreichbar.

## Translation Inspector – Phase 2 · BuergerFRS 0.3.0

- Beim Einschalten lädt die Workbench einmal neu. Alt hebt erkennbare Übersetzungen unter dem Mauszeiger hervor. Alt-Klick öffnet den angezeigten Text und den beim Rendern verwendeten Schlüssel. Esc schließt den Dialog.
- Die lokale Blade-Erkennung unterstützt direkte, maskierte Textausgaben mit `__()` oder `trans()` und statischen, gepunkteten Schlüsseln unmittelbar nach einem Tag. Dynamische Schlüssel, Attribute, Literale und PHP-Toasts bleiben außen vor.
- Phase 2 ist abgenommen. Die isolierte Chromium-Prüfung bestätigte unterschiedliche Schlüssel bei gleichem Text, normale Klicks und Livewire-Navigation. Der Versionswechsel von 0.2.0 auf 0.3.0 ist im Manifest erfasst. PostgreSQL war für den Eintrag im Aktivitätsprotokoll nicht erreichbar.

## Translation Inspector – Phase 1

- In der lokalen Umgebung können Admin und Super-Admin den Inspector in den App-Settings freigeben. Die Freigabe ist anfangs ausgeschaltet. Der persönliche Schalter ersetzt die Testcase-Anzeige in der Workbench. Die Testdatenfunktion bleibt für die Browserprüfung verfügbar.
- Die Aktivierung gilt pro Benutzer und Sitzung über Navigation und Neuladen hinweg. Der schwebende Button beendet sie im App-Layout. Logout oder Entzug der globalen Freigabe machen die Aktivierung ungültig. Eine erneute Freigabe aktiviert keine früheren Sitzungen.
- Die lokale Settings-Migration für `app_general.translationInspectorMode` ist in Batch 58 ausgeführt. Der PHP-Standardwert allein führte beim Speichern zu `MissingSettings`. Die Einstellung ist nach der Migration ausgeschaltet.
- Phase 1 ist für BuergerFRS 0.2.0 und Translation Workbench 0.20.0 abgenommen. Die isolierte Chromium-Prüfung bestätigte Neuladen, Livewire-Navigation und Abschalten auf einer anderen Seite.

## Gemeinsam verschobene Aufrufe in PHP und Blade

- Der Scan prüft bei wiederholten Ausdrücken zusätzlich benachbarte Aufrufe mit gleichem Zeilenversatz. Anzahl, Reihenfolge und Spalten müssen passen. Pro Paar muss mindestens ein Codeausschnitt übereinstimmen. Ein nachweisbarer Wechsel der PHP-Methode verhindert diese Zuordnung.
- Die schreibgeschützte Vorschau erkannte alle acht offenen Fälle in `TranslationWorkbenchEntries.php` als Verschiebungen um zwölf Zeilen. Nach dem regulären Scan wurde die Auflösung der Fälle #33991/#35697, #35693/#33997, #33992/#35698 und #35694/#33998 bestätigt. Die Änderung ist für Translation Workbench 0.19.3 abgenommen.

## Verschobene Aufrufe desselben Schlüssels in PHP und Blade

- Bei gleicher Anzahl und Reihenfolge kann der Scan einen umformatierten Aufruf zuordnen, wenn alle übrigen Vorkommen desselben Ausdrucks durch eindeutige Codeausschnitte belegt sind. Die Gruppe muss aus derselben Dateifassung stammen und denselben zugewiesenen Schlüssel verwenden.
- Die schreibgeschützte Vorschau für `HasWorkflowReasons.php` ergab für #41662 den Wechsel von 43:55 nach 49:20 und für #41661 von 53:24 nach 60:24. Beide Fundstellen gehören zu Schlüssel #1960. Der Integrationstest prüft den Erhalt der Zuordnung beim Verschieben.

## Arbeitsabschluss 15. Dezember 2026

- Der Branch `feature/app-settings-workflow` bündelt Laravel Boost und die aktualisierten Abhängigkeiten, BuergerFRS 0.1.4 für die gemeinsamen Oberflächen, TW-Graph 0.4.4 für Tabellen und Übersetzung der Historie sowie Translation Workbench 0.19.0 für Short Track, Sammelzuordnung, Scanbestätigungen und Quellprüfung.
- Die Versionsdatei enthält alle drei Änderungen. Beim BuergerFRS-Wechsel von 0.1.3 auf 0.1.4 war das lokale Aktivitätsprotokoll nicht erreichbar. Die Änderung ist im Commit `1395d391` dokumentiert.
- Die lokalen SQL- und Konsolenexporte sowie die Wiederherstellungsdaten in `lang/.removed/` gehören nicht zum Commit. Das Schema-Upgrade der Entwicklungsdatenbank wurde bei diesem Abschluss nicht ausgeführt.

- Der vollständige isolierte Pest-Lauf bestand zunächst 3.602 von 3.613 Tests. Zehn Fälle bestanden im gezielten Nachlauf mit 87 Assertions. Die Tests berücksichtigen jetzt unter anderem den Livewire-Routenkontext und die veröffentlichten Übersetzungen. Die Prüfung der Admin-Rollen bleibt aktiv.
- Offen bleibt die Speichergrenze der TW-Graph-Übersicht. Der isolierte Test in `OverviewFlowTest.php` scheitert beim Kopieren des Renderpuffers. Die Diagnose mit zusätzlichem Speicher ergab rund 131 MiB Spitzenbedarf bei 13,26 MB HTML. Vor der Integration nach `master` die Speicherbelegung reduzieren und mit `composer test -- tests/Unit/TwGraph/OverviewFlowTest.php --filter="within 128 MiB"` prüfen. Die Grenze bleibt bei 128 MiB.
- Build, beide isolierten Chromium-Prüfungen, 678 isolierte PostgreSQL-Prüfungen, Pint für die geänderten PHP-Quellen und Tests sowie die Dokumentationsprüfung bestanden. Generierte PHPDoc-Dateien sind älter als die Quellen.

## Sammelzuordnung für Shared Candidates

- Zur Abnahme startet „Confirm assignment and replace source code“ nach dem Speichern der Zuordnung automatisch die Ersetzung. Pro Schlüssel prüft der Lauf die veröffentlichten Revisionen und Sprachdateien für Englisch und die Zielsprache. Er ersetzt nur neu ausgewählte Fundstellen und prüft die geänderten Dateien per Nachscan. Blockierte Zuordnungen bleiben für den regulären Workflow erhalten.
- Zur Prüfung bei einem veröffentlichten Schlüssel von zwei zusätzlichen Fundstellen nur eine auswählen. Im Dateivergleich die Ersetzung dieser einen Fundstelle prüfen. Bei fehlender Veröffentlichung muss die Zuordnung bestehen und die Datei unverändert bleiben.
- Für „Individual key“ ist noch zu klären, wie die bewusste Trennung von einer Korrektur unterschieden wird. Der vorherige Schlüssel allein belegt keine Absicht.

- Das Accordion lädt beim ersten Aufklappen je Schlüssel die Übersetzungen und beide Fundstellenlisten. Die Flaggen zeigen den Sprachcode als Tooltip. Fehlt eine Flagge, steht der Sprachcode neben der Sprachbezeichnung. Die Badges „Linked findings“ und „Additional findings“ stehen mit Anzahl im jeweiligen Spaltenkopf „Captured source expression“. Die beiden inneren Tabellen haben transparente Kopfzeilen mit Flux-Callout-Überschriften. Nur zusätzliche Fundstellen sind auswählbar.
- Unter „Fundstellen“ zeigt „Automatic workflow shared candidates“ aktive, nicht zugewiesene Fundstellen mit identischem Literal, genau einem zulässigen Zielschlüssel und vorhandener Übersetzung in der aktiven Zielsprache. Die Auswahl ist unabhängig von Tabellenfiltern und Seiten. Bei einer veralteten Zuordnung wird die gesamte Auswahl zurückgerollt.
- Die Vorschau gruppiert nach Schlüssel-ID. Die schreibgeschützte Prüfung für Deutsch ergab 337 Fundstellen für 74 Schlüssel. Zur Abnahme die Gruppe #1044 aufklappen und #16417 und #16387 anhand der Dateinamen vergleichen. Beide liegen bei 273:49. Die Gruppe hat drei verknüpfte und 95 zusätzliche Fundstellen.
- Einzel-, Gruppen- und Gesamtauswahl sowie das Nachladen wurden isoliert in Chromium geprüft. Der gezielte Livewire-Test sowie die Prüfungen der Spaltentitel, Flaggen und Badges bestanden.

## Zusätzliche Fundstellen veröffentlichter Schlüssel

- Eine zusätzliche Fundstelle behält die Freigabe der unveränderten, aktuell veröffentlichten Revision, sofern die bisherigen Zuordnungen nachvollziehbar bleiben. Vorbereitete Vorgänge prüfen weiterhin ihre konkrete Auswahl.
- Fachlich abgenommen. Die schreibgeschützte Abfrage für #1733 ergab eine offene Ersetzung und keine ausstehende Scanbestätigung. #1235 und #1981 bleiben wegen neuer Entwürfe im Übersetzungsschritt.
- Die isolierten PostgreSQL-Prüfungen für den Arbeitsstand und die Quellcode-Ersetzung bestanden mit 136 und 404 Prüfungen. Die Korrektur ist in der gemeinsamen Minor-Version enthalten.

## Entwicklungsablauf einführen

- Die Arbeiten auf `feature/app-settings-workflow` fortführen. Die Integration seiner bestehenden Historie in `master` erfolgt nach Prüfung des gesamten Diffs, der aktuellen Remote-Regeln und der CI.
- Die Projektanweisungen sind in [AGENTS.md](../../AGENTS.md), [Projektkonventionen](project-conventions.md) und den [Workbench-Anweisungen](../../packages/gunreip/laravel-translation-workbench/AGENTS.md) gebündelt.
- Der [Entwicklungsablauf](lifecycle.md) dokumentiert die erlaubten Git-Operationen und die Freigabegrenzen.
- Die Pest-Feature-Suite hat 113 Tests bestanden. Der isolierte PostgreSQL-Integrationstest `work-in-progress.php` hat 118 Prüfungen bestanden. Die separate Wiederherstellungsprobe mit synthetischen Daten hat Datenbank, Sprachdatei und Archiv-Prüfsumme abgeglichen. Die Probe mit dem eigenen Archiv steht noch aus.
- Offen bleibt der Nachweis in einem neuen VS-Code-Remote-WSL-Chat. GitHub Actions prüft statisch ohne Flux Pro. Die anwendungsbezogenen Prüfungen laufen in WSL mit lokaler Lizenz. Der Test für veraltete Quellzuordnungen in `DynamicOptionConflictViewTest.php` prüft jetzt die dauerhafte Fehlermeldung im Toast des zugehörigen Dialogs.
- Vorgeschlagene erste Vergleichspunkte aus der Historie sind `dde67ede5` für BuergerFRS 0.1.0, `243ed42a` für Workbench 0.8.1 und `25414d98` für TW-Graph 0.2.0. GitHub hatte beim lesenden Abgleich keine Tags. Die Commits vor dem ersten Versionsvorschlag bestätigen.
- Vor der Git-Ausnahme für `lang/.removed/` Sicherungsziel und Aufbewahrung festlegen und den in den [Operations](../operations.md#workbench-archiv) beschriebenen Restore-Probelauf durchführen.

## Translation Workbench – kompakte Scanbestätigungen

- Schema-Version 5 speichert pro bestätigter Fundstelle die Anzahl erfolgreicher regulärer und automatischer Scans, den letzten Bestätigungszeitpunkt und den Hash der zuletzt bestätigten Quelldatei. Ein bestätigter Nachfolger übernimmt den bisherigen Zähler. Eine manuelle Positionsentscheidung allein zählt als Arbeitsereignis, ein anschließender erfolgreicher Scan als Bestätigung.
- „Offene Fundstellen“, die zugehörigen Tab-Zähler und „In Bearbeitung“ verwenden den kompakten Stand. Bei einer zurückgesetzten Dateifassung kann die frühere Bestätigung weiter aus dem Scanverlauf kommen. Die einzelnen Scanbestätigungen und manuellen Entscheidungen bleiben für diese Stufe erhalten.
- Auf einer isolierten Kopie des Workbench-Schemas sank der Median der drei Wiederholungsmessungen für „Offene Fundstellen“ von 3,19 s auf 2,63 s. „In Bearbeitung“ blieb bei rund 4,1 s. Erste Seite und Gesamtzahl stimmten in beiden Listen überein. Das Upgrade dauerte auf der Kopie rund 3 s. Der kompakte Stand belegte 6,8 MiB für 41.289 Fundstellen.
- Der Abfrageplan von „In Bearbeitung“ zeigt die größten verbleibenden Kosten bei der Ermittlung des letzten Arbeitsschritts und der wiederholten Abfrage der Fundstellen- und Nutzungsketten. Als nächsten messbaren Schritt die Zahl dieser wiederholten Abfragen reduzieren und auf derselben Datenbasis vergleichen.
- Der isolierte Test für Quellcode-Ersetzung bestand 404 Prüfungen, der gezielte Workflow-Test 100 Prüfungen und der Pest-Test zur Quellprüfung 5 Tests. Die vollständige Workflow-Integration meldet weiterhin den bekannten Fehler zur Schonung einer inzwischen verwendeten Sprachdatei.
- Die Entwicklungsdatenbank läuft weiter auf Schema-Version 4. Für die Abnahme zuerst mit `php artisan translation-workbench:upgrade-scan-schema` die Zielgeneration prüfen. Das explizite Upgrade erfolgt mit `php artisan translation-workbench:upgrade-scan-schema --apply`. Anschließend beide Listen und die Tab-Zähler mit einem regulären Scan prüfen.

## Translation Workbench Short Track

- Fachlich abgestimmt ist ein Kurzerfassungsdialog für eine aktive Fundstelle mit erfasstem Quelltext und die konfigurierte Hauptzielsprache. Die Vorschau zeigt vorhandene Texte und bei gemeinsam genutzten Schlüsseln die Zahl weiterer betroffener Fundstellen. Die Bestätigung speichert die Zuordnung und die Entwürfe atomar. Die weitere Bearbeitung läuft über „In Bearbeitung“ und den bestehenden automatischen Arbeitsablauf.
- Der isolierte PostgreSQL-Test `generation-editor.php` hat 123 Prüfungen bestanden, darunter Rollback einer fehlgeschlagenen Entwurfsspeicherung und eine zwischenzeitlich geänderte Shared-Key-Revision. Alle drei Dialogschritte wurden als Blade-Ansichten gerendert. Ein isolierter Chromium-Test des Zielfelds hat Fokus und vollständige Markierung geprüft. Die aktuelle isolierte Wiederholung von `generation-editor.php` bestand 138 Prüfungen.
- Der Short-Track-Button sitzt in der Überschriftenzeile des Schlüssel-Callouts. Ein isolierter Chromium-Test bei 1.440 und 360 Pixeln hat die unveränderte Breite des darunterliegenden Inhaltsrasters mit und ohne Button bestätigt.
- Der erste Schritt der UI-Überarbeitung ergänzt oben im Short-Track-Modal einen Überblick mit erfasstem Quellausdruck und aktuell zugewiesenem Schlüssel. Die weitere Gestaltung der Eingabe- und Bestätigungsschritte wird separat abgestimmt.
- Der Überblick zeigt auch den vorgeschlagenen Schlüssel. „Copy last segment“ ergänzt den ausgewählten Präfix direkt im Schlüsselfeld. Der Dialog verwendet dieselbe Aufbereitung des letzten Segments wie die Schlüsselerstellung. Die neuen Short-Track-Texte sind als englische Quellliterale erfasst. Ein Livewire-Test prüft die Ergänzung im Short Track bis zur Übersetzungsvorschau.
- Short Track steht aktiven Fundstellen mit erfasstem Quelltext bis zur ersten Schlüsselzuordnung zur Verfügung. Beim Speichern wird die Zuordnung unter Datenbanksperre erneut geprüft. Die gezielten Livewire-Tests und der isolierte PostgreSQL-Test mit 126 Prüfungen waren erfolgreich.
- Short Track erfasst den Grund für die erste Schlüsselzuordnung automatisch und kennzeichnet ihn mit „Short track“. Validierungs- und Speicherfehler erscheinen im Dialog als Toasts.
- Unter der Schlüsselauswahl zeigt „Translation key“ den gültigen Schlüssel oder einen Hinweis. „Reason“ zeigt den automatisch ermittelten Zuordnungsgrund oder die passende Erläuterung zur Eingabe.
- Der Callout „Translation“ ist beim Öffnen sichtbar. Ein gültiger Schlüssel gibt das Zielfeld frei und lädt den für diesen Schlüssel vorhandenen Zieltext oder den Quelltext. „Review and confirm“ öffnet die Bestätigung. Beim Zurückgehen bleibt der Entwurf für den gewählten Schlüssel erhalten.
- „Translation“ zeigt Flaggen an Quell- und Zielsprache. Beschriftung und erste Zeile des Quelltexts liegen auf einer gemeinsamen Textgrundlinie. Eigene Zeilenumbrüche bleiben erhalten. Ein isolierter Chromium-Test bestätigt die Ausrichtung bei ein- und mehrzeiligem Quelltext.
- Die Reason-Zeile zeigt „Add an initial translation. (Short track)“ bei einer eingegebenen oder bereits vorhandenen Zielübersetzung. Bei leerem Zielfeld oder einem unveränderten Quelltext als Eingabehilfe erscheint ein Hinweis. Der automatische Grund wird beim Bestätigen übernommen.
- Der Toast für einen fehlenden Präfix bleibt bei „Copy last segment“ sichtbar, bis ein passender Präfix oder ein vollständiger gültiger Schlüssel ausgewählt wird. Beim Schließen des Short Track wird der Toast entfernt.
- Für einen neuen Schlüssel kann der Short Track die aktuelle Fundstelle und gezielt ausgewählte offene Fundstellen mit identischem erfasstem Quelltext gemeinsam zuordnen. Der Übersetzungsentwurf wird einmal pro Schlüssel gespeichert. Bei einem vorhandenen Schlüssel werden die vorhandene Übersetzung und die bereits verknüpften Fundstellen angezeigt. Die Bestätigung speichert die zusätzlichen Zuordnungen. Fehlende Zieltexte werden im regulären Workflow ergänzt.
- Elf gezielte Livewire-Tests und 134 Prüfungen im isolierten PostgreSQL-Test sind bestanden. Die Fälle decken die gemeinsame Anlage, den Erhalt vorhandener Übersetzungen, fehlende Zieltexte und zwischenzeitlich geänderte Zuordnungen ab.
- „Additional findings“ zeigt Finding-ID, erfassten Quellausdruck und einen VS-Code-Link zur erfassten Position. Die Checkbox im Tabellenkopf zeigt die Zahl der passenden offenen Fundstellen an und wählt sie über alle Seiten hinweg aus oder ab. Der isolierte PostgreSQL-Test umfasst jetzt 136 Prüfungen einschließlich der Auswahl über mehrere Seiten.
- Bei Änderungen der Schlüsselauswahl im Short Track erscheint „Loading translation …“ erst bei einem formal gültigen, vollständigen Schlüssel. Segmentvorschläge behalten ihren Ladeindikator im Dropdown. Ein isolierter Chromium-Test prüft die Anzeige während laufender Livewire-Anfragen mit gültigen und ungültigen Werten.
- Ein frei eingegebener vollständiger Schlüssel kann im Short Track direkt im Dropdown übernommen werden. Die Option „Übersetzungsschlüssel erstellen“ öffnet zusätzlich den Schlüsseldialog mit der aktuellen Eingabe als Vorgabe. Der Schlüssel wird mit der abschließenden Bestätigung im Short Track gespeichert.
- Der Short Track zeigt für ausgewählte zusätzliche Fundstellen ihren eigenen Standardgrund in „Additional findings“ und in der Bestätigung. Ihre Zuordnungsereignisse speichern diesen Grund auf Englisch. Der Tooltip zu Nachfolger-Fundstellen verwendet einen vorbereiteten Text. Mit dem installierten Blade Formatter wurde der ursprüngliche Parse-Fehler reproduziert und die korrigierte Tabelle erfolgreich formatiert.
- Zur manuellen Nachprüfung im Projekt einen neuen Shared Key mit mehreren ausgewählten Findings anlegen und einen vorhandenen Schlüssel mit und ohne Zielübersetzung um weitere Findings ergänzen.

## Probleme im Source-Code

- „Open + manually decided“ zeigt offene Fundstellen zusammen mit den seit dem letzten erfolgreich gespeicherten regulären Scan manuell entschiedenen Fundstellen. „Source observations“ kennzeichnet gespeicherte Entscheidungen mit einem grünen Badge und nennt die konkrete Entscheidung. Der Beobachtungsfilter „Manually decided“ zeigt nur diese Zeilen. Die vollständige Historie bleibt unter „Resolved“ verfügbar.
- Zur manuellen Nachprüfung im Projekt im neuen Statusfilter eine manuelle Entscheidung speichern und den grünen Badge sowie den Filter „Manually decided“ prüfen.
- Der reguläre Scan kann wiederholte Blade-Aufrufe desselben im Quellcode verwendeten und zugewiesenen Schlüssels gemeinsam zuordnen. Voraussetzung sind dieselbe gespeicherte Dateifassung, vollständige Gruppen, passende Blade-Kontexte, eindeutige unveränderte Spalten und derselbe Zeilenversatz. Bei fehlender eindeutiger Zuordnung bleibt die manuelle Prüfung verfügbar.
- Für die Scan-Abnahme bei der nächsten Bearbeitung eines wiederholten Blade-Aufrufs prüfen, ob der reguläre Scan beide Fundstellen mit entsprechendem Nachfolger erfasst. Die früheren drei Paare sind bereits aufgelöst.
