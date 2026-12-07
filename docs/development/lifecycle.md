# Entwicklungsablauf

## Git und Abschluss

1. Branch, Upstream, HEAD, Index und Arbeitsbaum vor Änderungen prüfen. Vorhandene Änderungen außerhalb des Auftrags erhalten.
2. Kleine, abgeschlossene Änderungen dürfen auf `master` erfolgen, wenn die Remote-Regeln direkte Pushes erlauben. Einen passenden vorhandenen Arbeitsbranch für mehrstufige oder riskante Änderungen und Vorab-CI weiterverwenden. Einen neuen Branch nur bei Bedarf anlegen.
3. Vor dem Commit relevanten Testumfang bestimmen, Diff und Staging gezielt prüfen und nur zugehörige Pfade aufnehmen. Für kleine, klar umrissene Aufgaben nach erfolgreicher Prüfung autonom committen. Bei fachlich abstimmungspflichtigen Änderungen zuerst die Abnahme einholen. Conventional Commits verwenden, zum Beispiel `fix(workbench): preserve removed language entries`.
4. Den geprüften Commit an den vorgesehenen Branch von `origin` pushen. Eine Ablehnung oder unerwarteten Fortschritt am Upstream prüfen, bevor der Push wiederholt wird. Vor Merge oder Branch-Wechsel sicherstellen, dass keine fremden Änderungen betroffen sind. Fast-forward bevorzugen, andernfalls veröffentlichte Historie über einen Merge integrieren. Rebase ist auf eigene, nachweislich unveröffentlichte Commits begrenzt.
5. Bei unklarer Zuordnung von Änderungen, laufenden Git-Operationen oder fachlich mehrdeutigen Konflikten anhalten. Automatische Abläufe verwenden weder Force-Push noch pauschales Staging, automatischen Stash, `git clean` oder destruktiven Reset.

Pest läuft für PHP- und Blade-Verhalten, Pint für PHP-Code und die Dokumentationsprüfung für Anweisungen, Links und projektspezifische Commands. Bei Asset-Änderungen den Vite-Build prüfen. Bei PostgreSQL-spezifischer Semantik, Publikation oder Archivoperationen passende isolierte Workbench-Integrationsfälle hinzunehmen. Gezielte Browserprüfungen laufen gegen eine separate Anwendung, wenn Interaktion oder Layout wesentlich sind.

Branch-Pushes und Pull Requests gegen `master` lösen GitHub-Prüfungen aus. Der Pint-Job prüft die PHP-Dateien im jeweiligen Diff. `composer lint:check` ohne Diff-Option prüft den gesamten Bestand. Für umfangreiche Integration und Release-Kandidaten die Ergebnisse für den vorgesehenen Commit überprüfen. Branch-Schutz und Freigaben bleiben auch für Automatisierungen bindend. Die GitHub-Umgebung `Testing` benötigt die Secrets `FLUX_USERNAME` und `FLUX_LICENSE_KEY` für die Installation von Flux Pro. Die Zugangsdaten gehören ausschließlich in die Secret-Verwaltung oder in die lokale, ignorierte Composer-Authentifizierung.

## Version und Release

- Auswirkung je Komponente bestimmen und die offiziellen Versionen ausschließlich in [versions.json](../../versions.json) verwalten. Patch für Fixes, Minor für Features und Major für beabsichtigt inkompatible Änderungen. Commit-Typen und betroffene Pfade liefern Hinweise. Die fachliche Auswirkung bestimmt den Vorschlag. Reine Prozess- und Dokumentationsänderungen lösen standardmäßig keinen Bump aus.
- Bei Release-Reife ab der bestätigten Komponenten-Referenz vergleichen. Einen fehlenden historischen Tag nicht durch die gesamte Repository-Historie ersetzen. Mit `app:version` die betroffenen Versionen setzen und den Stand mit Manifest committen.
- Nach bestandenen Prüfungen und Prüfung des Ziel-Commits mit `app:release <Komponente>` lokal annotiert taggen. Bei Wiederholung Manifest, Tag und Ziel-Commit abgleichen. Ein Tag auf einem anderen Commit muss untersucht werden.
- Ausschließlich mit ausdrücklicher Freigabe den vorgesehenen Tag zur Veröffentlichung pushen und das GitHub-Release veröffentlichen. Ein Deployment braucht eine eigene ausdrückliche Freigabe. Weitere Details stehen in der [Versionierungsdoku](versioning.md).

## Sitzungsübergabe und Hooks

Den [Arbeitsstand](work-status.md) bei Übergaben mit aktuellem Ziel, Prüfungen, Blockern und nächstem Schritt pflegen. Dauerhafte Architekturentscheidungen in der [Architekturdokumentation](../architecture.md) festhalten. Sensible lokale Daten gehören weder in Arbeitsstand noch Commit.

Ein Codex-Start-Hook kann nach einem IDE-Pilot Branch und Status lesend erfassen. Ein Git-Hook für Commit-Betreffzeilen kann bei Bedarf lokal installiert werden. Eine Veröffentlichung oder ein Deployment wird niemals durch einen Sitzungs- oder Commit-Hook gestartet.
