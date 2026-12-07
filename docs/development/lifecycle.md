# Entwicklungsablauf

## Git und Abschluss

1. Branch, Upstream, HEAD, Index und Arbeitsbaum vor Änderungen prüfen. Vorhandene Änderungen außerhalb des Auftrags erhalten.
2. Kleine, abgeschlossene Änderungen dürfen auf `master` erfolgen, wenn die Remote-Regeln direkte Pushes erlauben. Einen passenden vorhandenen Arbeitsbranch für mehrstufige oder riskante Änderungen und Vorab-CI weiterverwenden. Einen neuen Branch nur bei Bedarf anlegen.
3. Nach der Umsetzung die Versionsentscheidung pro Komponente treffen und die erforderlichen Prüfungen durchführen. Diff und Staging gezielt prüfen und nur zugehörige Pfade aufnehmen. Klar umrissene Aufgaben bei erfolgreicher Prüfung autonom abschließen. Bei fachlich abstimmungspflichtigen Änderungen erfolgt der Abschluss nach der Abnahme. Conventional Commits verwenden, zum Beispiel `fix(workbench): preserve removed language entries`.
4. Den geprüften Commit als Teil desselben Aufgabenabschlusses an den vorgesehenen Branch von `origin` pushen. Eine Ablehnung oder unerwarteten Fortschritt am Upstream prüfen, bevor der Push wiederholt wird. Bei vorgesehenen Branch-Wechseln, Merges und Rebases selbstständig fortfahren, sobald klar ist, dass keine fremden Änderungen betroffen sind. Fast-forward bevorzugen, andernfalls veröffentlichte Historie über einen Merge integrieren. Rebase ist auf eigene, nachweislich unveröffentlichte Commits begrenzt.
5. Bei unklarer Zuordnung von Änderungen, laufenden Git-Operationen oder fachlich mehrdeutigen Konflikten anhalten. Automatische Abläufe verwenden weder Force-Push noch pauschales Staging, automatischen Stash, `git clean` oder destruktiven Reset.

Pest läuft für PHP- und Blade-Verhalten, Pint für PHP-Code und die Dokumentationsprüfung für Anweisungen, Links und projektspezifische Commands. Bei Asset-Änderungen den Vite-Build prüfen. Bei PostgreSQL-spezifischer Semantik, Publikation oder Archivoperationen passende isolierte Workbench-Integrationsfälle hinzunehmen. Gezielte Browserprüfungen laufen gegen eine separate Anwendung, wenn Interaktion oder Layout wesentlich sind.

Branch-Pushes und Pull Requests gegen `master` lösen statische GitHub-Prüfungen für Composer-Metadaten, lokale Dokumentationslinks und die PHP-Syntax geänderter Dateien aus. Pest, Pint, die Prüfung der Artisan-Befehlsdokumentation und der Vite-Build laufen in WSL. Die Flux-Pro-Zugangsdaten bleiben ausschließlich in der lokalen, von Git ignorierten Composer-Authentifizierung. Für umfangreiche Integration und Release-Kandidaten die lokalen und die GitHub-Prüfungen für den vorgesehenen Commit festhalten. Branch-Schutz und Freigaben bleiben auch für Automatisierungen bindend.

## Version und Release

- Pro abgeschlossener Aufgabe die fachliche Auswirkung auf BuergerFRS, Translation Workbench und TW-Graph prüfen. Ein behobener Produktfehler erhöht die Patch-Version, eine neue kompatible Funktion die Minor-Version und eine freigegebene inkompatible Änderung die Major-Version. Sind mehrere Stufen in derselben Komponente erforderlich, gilt die höchste. Reine Entwicklungswerkzeuge, Tests, CI, interne Refactorings und Dokumentation erhalten bei unverändertem Produktverhalten keinen Bump. Übergeordnete Komponenten nur bei eigener fachlicher Auswirkung erhöhen.
- Für jede betroffene Komponente mit `app:version <Komponente> --bump=<Stufe> --dry-run` den Zielwert ermitteln. Die geprüfte Zielversion mit `app:version <Komponente> --set=<Zielversion>` übernehmen und [versions.json](../../versions.json) mit dem zugehörigen Code committen. Komponentenversionen einmal pro abgeschlossenem Umfang erhöhen. Vor einer Wiederholung den geplanten Stand mit HEAD, Diff und Manifest abgleichen. Einen bereits übernommenen Zielwert beibehalten und zwischenzeitliche fremde Versionsänderungen vor dem Anwenden neu bewerten.
- Bei einem releasefertigen Stand auf dem vorgesehenen Integrationsbranch den letzten bestätigten Stand der betroffenen Komponente heranziehen. Bei fehlendem historischen Tag den bestätigten Referenz-Commit verwenden. Nach erfolgreichen Prüfungen und Ziel-Commit-Abgleich mit `app:release <Komponente>` automatisch einen annotierten lokalen Tag anlegen. Bei Wiederholung Manifest, Tag und Ziel-Commit abgleichen. Ein Tag auf einem anderen Commit muss untersucht werden.
- Ausschließlich mit ausdrücklicher Freigabe den vorgesehenen Tag zur Veröffentlichung pushen und das GitHub-Release veröffentlichen. Ein Deployment braucht eine eigene ausdrückliche Freigabe. Weitere Details stehen in der [Versionierungsdoku](versioning.md).

## Sitzungsübergabe und Hooks

Den [Arbeitsstand](work-status.md) bei Übergaben mit aktuellem Ziel, Prüfungen, Blockern und nächstem Schritt pflegen. Dauerhafte Architekturentscheidungen in der [Architekturdokumentation](../architecture.md) festhalten. Sensible lokale Daten gehören weder in Arbeitsstand noch Commit.

Ein Codex-Start-Hook kann nach einem IDE-Pilot Branch und Status lesend erfassen. Ein Git-Hook für Commit-Betreffzeilen kann bei Bedarf lokal installiert werden. Eine Veröffentlichung oder ein Deployment wird niemals durch einen Sitzungs- oder Commit-Hook gestartet.
