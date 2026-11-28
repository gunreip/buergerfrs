<?php

return [
    'action' => [
        'actions' => 'Aktionen',
    ],
    'active' => [
        'active' => 'Aktiv',
        'active_findings' => 'Aktive Fundstellen',
    ],
    'all' => [
        'all' => 'Alle',
        'all_results' => 'Alle Ergebnisse',
    ],
    'assigned' => [
        'already_assigned' => 'Bereits zugewiesen',
        'not_assigned' => 'Nicht zugewiesen',
    ],
    'assignment' => [
        'confirm_assignment' => 'Zuweisung bestätigen',
    ],
    'badge' => [
        'workflow_closed' => 'Workflow abgeschlossen',
    ],
    'blade-var-only' => [
        'count' => ':count',
        'count_parentheses' => '(:count)',
    ],
    'buttons' => [
        'new_scan_required' => 'Neuer Scan erforderlich',
        'open' => 'Offen',
        'open_last_scan' => 'Letzten Scan öffnen',
        'run_new_scan' => 'Neuen Scan starten',
        'tooltips' => [
            'source_files_were_added_changed_or_removed_or_could_not_be_checked' => 'Quelldateien wurden hinzugefügt, geändert oder entfernt, oder konnten nicht überprüft werden.',
            'the_last_scan_has_reached_the_configured_age_limit' => 'Der letzte Scan hat die festgelegte Altersgrenze erreicht.',
        ],
    ],
    'cancel' => [
        'cancel' => 'Abbrechen',
    ],
    'category' => [
        'scan_results_for_category_category' => 'Scan-Ergebnisse für die Kategorie „:category“',
    ],
    'closure' => [
        'confirm_closure' => 'Schließung bestätigen',
        'reason_for_closure' => 'Grund für die Schließung',
    ],
    'complete' => [
        'complete' => 'Fertig',
    ],
    'confirmed' => [
        'unchanged_confirmed_findings' => 'Unveränderte bestätigte Ergebnisse',
    ],
    'create' => [
        'create_a_translation_key_reason' => 'Begründung für die Erstellung eines Übersetzungsschlüssels',
    ],
    'decision' => [
        'decision_not_saved' => 'Entscheidung nicht gespeichert',
    ],
    'details' => [
        'details' => 'Details',
    ],
    'edits' => [
        'edit_translations' => 'Übersetzungen bearbeiten',
    ],
    'expression' => [
        'captured_expression' => 'Erfasste Expression',
    ],
    'files' => [
        'files_requiring_review' => 'Zu prüfende Dateien',
    ],
    'filter' => [
        'toggle' => [
            'match_case' => 'Groß-/Kleinschreibung beachten',
            'whole_word_or_segment' => 'Ganze Wörter oder Wortteile',
        ],
    ],
    'finding' => [
        'blade-var' => [
            'finding_id_reason' => 'Source-Code-Fundstelle #:id: :reason',
        ],
        'edit_finding' => 'Fundstelle bearbeiten',
        'the_finding_at_line_column_needs_review_reason' => 'Das Ergebnis an der Stelle :line::column muss überprüft werden (:reason).',
    ],
    'findings' => [
        'archived_findings' => 'Archivierte Ergebnisse',
        'key_count_findings' => 'Schlüssel #:key · :count Ergebnisse',
        'moved_findings' => 'Verschobene Quellcode-Fundstelle',
        'new_findings' => 'Neue Ergebnisse',
        'selected_findings' => 'Ausgewählte Ergebnisse',
        'open_active_findings_for_this_key_if_only_archived_findings_exist_archived_findings_o' => 'Aktive Befunde für diesen Übersetzungsschlüssel öffnen. Wenn nur archivierte Source-Code-Fundstellen vorhanden sind, öffnet „Archivierte Source-Code-Fundstellen“ den Archivfilter. Die Schaltflächen sind deaktiviert, wenn weder aktive noch archivierte Source-Code-Fundstellen vorhanden sind.',
        'view_findings' => 'Ergebnisse anzeigen',
    ],
    'header' => [
        'source_replacement' => 'Ersetzung im Quellcode',
    ],
    'key' => [
        'key' => 'Schlüssel',
        'suggested_key' => 'Vorgeschlagene Schlüssel',
    ],
    'language' => [
        'language_file' => 'Sprachdatei',
        'language_file_sorted' => 'Sprachdatei sortiert',
        'language_file_was_already_sorted' => 'Die Sprachdatei wurde bereits sortiert',
    ],
    'literal' => [
        'active_findings_linked_to_keys_with_a_completed_publication_each_source_occurrence_is' => 'Aktive Funde, die mit Übersetzungs-Schlüsseln verknüpft sind, für die eine Veröffentlichung vorliegt. Jedes Vorkommen der Quelle wird separat aufgeführt. Eine Veröffentlichung allein bedeutet nicht, dass die Quelle bereits ersetzt werden kann.',
        'finding_old_archived_as_a_duplicate_finding_active_remains_active' => 'Treffer Nr. :old wurde als Duplikat archiviert. Treffer Nr. :active bleibt aktiv.',
        'literal' => 'Wörtlich',
        'open_shows_active_findings_that_still_need_work_for_the_active_target_language_enable' => '„Offen“ zeigt aktive Ergebnisse an, die für die jeweilige Zielsprache noch bearbeitet werden müssen. Aktivieren Sie „Nicht zugewiesen“, um sich auf Ergebnisse ohne Schlüsselzuordnung zu konzentrieren. Bearbeiten Sie die Übersetzungswerte unter „Übersetzungen“.',
        'regular_source_scans_are_available_for_working_data_ui_test_fixtures_are_reset_throug' => 'Für Arbeitsdaten stehen regelmäßige Quellcode-Scans zur Verfügung. UI-Test-Fixtures werden über den Testfall-Schalter zurückgesetzt.',
        'runtime_value_contains_text_that_requires_translation' => 'Der Laufzeitwert enthält Text, der übersetzt werden muss.',
        'source_file' => 'Source-Code Datei',
        'source_replacement_preview' => 'Vorschau auf die Quellcode-Ersetzung',
        'stored_finding_positions_need_to_be_checked_by_a_new_scan' => 'Gespeicherte Fundorte müssen durch einen neuen Scan überprüft werden.',
        'stored_positions_for_findings_in_source_files_no_longer_match_or_could_not_be_verified' => 'Die gespeicherten Positionen für Fundstellen in den Quelldateien stimmen nicht mehr überein oder konnten nicht überprüft werden.',
        'the_displayed_page_is_checked_against_the_current_source_when_loaded_positions_are_ca' => 'Die angezeigte Seite wird beim Laden mit der aktuellen Quelldatei abgeglichen. Die Positionen sind erfasste Scan-Positionen und keine automatisch korrigierten Stellen. Unter „Quelle vergleichen“ können Sie eine Verschiebung oder Löschung explizit mit einer Begründung bestätigen. Die Vorschau zum Ersetzen der Quelle überprüft ein ausgewähltes Vorkommen erneut. Unter „Vorbereiten“ wird ein Plan gespeichert; erst die anschließende Bestätigung schreibt die Quelldatei.',
        'the_latest_scan_could_not_be_verified_open_the_scan_dialog_to_check_the_source' => 'Der letzte Scan konnte nicht überprüft werden. Öffnen Sie den Scan-Dialog, um die Quelle zu überprüfen.',
        'the_scan_found_differences_beyond_position_confirmation_review_this_file_in_a_regular_scan' => 'Der Scan hat Abweichungen festgestellt, die über die Positionsüberprüfung hinausgehen. Überprüfen Sie diese Datei im Rahmen eines regulären Scans.',
        'this_source_occurrence_is_no_longer_active' => 'Dieses Vorkommen ist nicht mehr aktiv.',
        'translation-workbench' => [
            'translation_workbench_overview' => 'Translation Workbench Übersicht',
        ],
        'usage_decision_saved_the_next_scan_checks_the_unchanged_source_before_applying_it_no' => 'Verwendungsentscheidung gespeichert. Beim nächsten Scan wird die unveränderte Quelldatei überprüft, bevor sie angewendet wird. Es wurden weder die Übersetzung noch die Quelldatei geändert.',
        'use_run_scan_to_preview_changes_and_then_save_the_checked_scan_results_source_replace' => 'Verwenden Sie „Scan ausführen“, um eine Vorschau der Änderungen anzuzeigen, und speichern Sie anschließend die markierten Scanergebnisse. Die Quelldateiersetzung bleibt für die betroffenen Dateien gesperrt, bis die Diskrepanz behoben ist.',
        'user_entered_content_is_displayed_unchanged' => 'Vom Benutzer eingegebene Inhalte werden unverändert angezeigt.',
        'your_five_most_recently_edited_keys_including_completed_work_scanner_events_do_not_ch' => 'Ihre fünf zuletzt bearbeiteten Schlüssel, einschließlich abgeschlossener Arbeiten. Scanner-Ereignisse haben keinen Einfluss auf diese Reihenfolge.',
    ],
    'literal-blade-value' => [
        'run_run_language_files_written_and_file_hashes_verified' => 'Ausführung: :run. Sprachdateien wurden geschrieben und die Datei-Hashes überprüft.',
    ],
    'missing' => [
        'missing_immutable_information' => 'Fehlende unveränderliche Informationen',
    ],
    'modals' => [
        'label' => [
            'set-input-select-language' => 'Eingabe einstellen / Sprache auswählen',
        ],
        'publishing_language_files' => 'Publishing language files …',
        'source' => [
            'source' => 'Quelle',
            'source-evidence' => 'Quellenangaben',
        ],
    ],
    'name' => [
        'name' => 'Name',
    ],
    'overview' => [
        'recent-work' => [
            'recently-edited' => 'Zuletzt bearbeitet',
        ],
    ],
    'page' => [
        'per_page' => 'Pro Seite',
    ],
    'position' => [
        'captured_position' => 'Erfasste Position',
    ],
    'publication' => [
        'prepare_publication_count_revisions' => 'Veröffentlichung vorbereiten · :count der Überarbeitungen',
        'publication_closure_could_not_be_checked' => 'Die Schließung der Publikation konnte nicht überprüft werden',
        'publication_closure_reason_is_invalid' => 'Der Grund für die Schließung der Veröffentlichung ist ungültig',
    ],
    'results' => [
        'checking_and_saving_scan_results' => 'Scan-Ergebnisse werden überprüft und gespeichert …',
        'show_scan_results' => 'Scan-Ergebnisse anzeigen',
    ],
    'review' => [
        'review_status' => 'Prüfstatus',
    ],
    'run' => [
        'waiting_to_run' => 'Warten auf den Start',
    ],
    'scan' => [
        'scan_results' => 'Scan-Ergebnisse',
    ],
    'selection' => [
        'check_selection' => 'Auswahl überprüfen',
        'the_selection_changed_check_it_again_before_starting' => 'Die Auswahl hat sich geändert. Überprüfen Sie sie noch einmal, bevor Sie beginnen.',
    ],
    'sort' => [
        'sort_language_file' => 'Sprachdatei sortieren',
    ],
    'source' => [
        'open_a_captured_source_occurrence_first' => 'Öffnen Sie zunächst ein erfasstes Quellvorkommen.',
        'open_source_replacement_preview' => 'Vorschau auf den Source-Code-Ersatz öffnen.',
        'replacement' => [
            'source_replacement_is_not_ready' => 'Der Source-Code-Quelltext-Ersatz ist noch nicht fertig.',
        ],
        'source' => 'Quellcode',
        'source_comparison' => 'Quellcodevergleich',
        'source_path' => 'Quelldatei-Pfad',
        'source_replaced_a_scan_is_required_to_confirm_the_updated_positions' => 'Source-Code-Quelle ersetzt. Zur Bestätigung der aktualisierten Positionen ist ein Scan erforderlich.',
        'source_replacement' => 'Quelle-Code-Ersetzung',
        'source_replacement_preview_is_ready' => 'Die Vorschau für den Source-Code-Quelltext-Ersatz ist fertig.',
        'the_assigned_key_is_already_used_in_source' => 'Der zugewiesene Schlüssel wird im Quellcode bereits verwendet.',
        'the_file_changed_after_source_replacement_run_a_regular_scan' => 'Die Datei hat sich nach dem Ersetzen der Source-Code-Quelle geändert. Führen Sie einen regulären Scan durch.',
        'number_of_active_captured_source_occurrences_or_active_finding_assignments_for_this_k' => 'Anzahl der aktiven erfassten Source-Code-Quellenvorkommen oder aktiven Befundzuordnungen für diesen Schlüssel. Der Wert Null bedeutet, dass keine aktiven Befunde erfasst sind; archivierte Befunde können jedoch weiterhin vorhanden sein. Die Zahlen spiegeln die aktuellen Translation-Workbench-Daten wider, nicht den Stand eines neuen Source-Code-Quellenscans.',
        'source_usage_requires_further_review_before_translation' => 'Die Verwendung der Source-Code-Quelle muss vor der Übersetzung noch einmal geprüft werden.',
    ],
    'tab' => [
        'in-progress' => [
            'content' => [
                'started_work_ordered_by_the_last_manual_edit_status_reflects_saved_revisions_and' => 'Der Vorgang wurde gestartet, basierend auf der letzten manuellen Bearbeitung. Der Status spiegelt gespeicherte Überarbeitungen und erfasste Scans wider; bei „Fortsetzen“ wird der aktuelle Arbeitsablauf erneut überprüft.',
            ],
        ],
    ],
    'tabs' => [
        'completed' => 'Abgeschlossen',
        'findings' => 'Fundstellen',
        'in_progress' => 'In Bearbeitung',
        'publication' => 'Veröffentlichung',
        'published' => 'Veröffentlicht',
        'review' => 'Prüfung',
        'source_issues' => 'Probleme im Source-Code',
        'source_replacement' => 'Ersetzung im Quellcode',
        'source_usage_decisions' => 'Entscheidungen zur Quellcode-Nutzung',
        'translation_files' => 'Übersetzungsdateien',
        'translations' => 'Übersetzungen',
    ],
    'testcase' => [
        'button' => [
            'testcase-off' => 'Testumgebung AUS',
            'testcase-on' => 'Testumgebung EIN',
        ],
        'literals' => [
            'each_activation_starts_with_fresh_test_datasets_saving_only_changes_the_test_database' => 'Jede Aktivierung beginnt mit neuen Testdatensätzen. Beim Speichern werden lediglich die Testdatenbank und die Testdateien geändert.',
        ],
    ],
    'translation' => [
        'findings' => [
            'code-update-plan' => [
                'alredy-current' => 'Bereits aktuell',
            ],
        ],
        'key' => [
            'translation-key' => 'Übersetzungsschlüssel',
            'translation-key-filters' => 'Übersetzungsschlüssel-Filter',
        ],
        'new_translation_key' => 'Neuer Übersetzungsschlüssel',
        'translation' => 'Übersetzung',
        'translation_key' => 'Übersetzungsschlüssel',
        'the_translation_text_currently_stored_in_this_language_file_for_the_displayed_key' => 'Der derzeit in dieser Sprachdatei für den angezeigten Übersetzungsschlüssel gespeicherte Übersetzungstext.',
        'no_matching_translation_keys' => 'Es wurden keine passenden Übersetzungsschlüssel gefunden.',
        'assign_a_translation_key' => 'Einen Übersetzungsschlüssel zuweisen',
        'at_least_three_dot_separated_segments_for_example_ui_button_save' => 'Mindestens drei durch Punkte getrennte Segmente, zum Beispiel ui.button.save.',
        'invalid_translation_key' => 'Ungültiger Übersetzungsschlüssel',
        'valid_translation_key' => 'Gültiger Übersetzungsschlüssel',
        'use_translation_key' => 'Übersetzungsschlüssel verwenden',
        'dynamic_translation_key_needs_an_explicit_assignment' => 'Ein dynamischer Übersetzungsschlüssel muss explizit zugewiesen werden.',
    ],
    'tw-graph-diagnostics' => [
        'summary' => [
            'fail-summary-failed' => [
                'please-copy-the-list-manually' => 'Fehler: Das Kopieren der Zusammenfassung ist fehlgeschlagen. Bitte wählen Sie die Liste manuell aus und kopieren Sie sie.',
            ],
        ],
    ],
    'unavailable' => [
        'unavailable' => 'Nicht verfügbar',
    ],
    'usage' => [
        'usage_decisions_considered' => 'Berücksichtigte Nutzungsentscheidungen',
    ],
    'workflow' => [
        'progress' => [
            'the_scanner_recorded_this_source_occurrence_its_position_and_the_captured_source' => 'Der Scanner hat dieses Vorkommen der Quelle, deren Position und die erfassten Quellenangaben aufgezeichnet. Dabei wird keine Übersetzung zugeordnet oder veröffentlicht.',
        ],
        'resume_automatic_workflow' => 'Automatischen Workflow fortsetzen',
        'view_the_workflow_status_for_this_finding' => 'Den Workflow-Status für diese Fundstelle anzeigen.',
    ],
    'automatic-workflow' => [
        'no_active_work_item_is_available_for_this_key' => 'Für diesen Schlüssel ist kein aktives Workitem vorhanden.',
        'finish_the_existing_publication_or_source_replacement_before_starting_automatic_work' => 'Schließen Sie die bestehende Veröffentlichung oder die Source-Code-Quelltext-Ersetzung ab, bevor Sie mit der automatischen Bearbeitung beginnen.',
        'save_a_translation_draft_for_locale_first' => 'Speichern Sie zunächst einen Übersetzungsentwurf für :locale.',
        'the_saved_revisions_or_assignments_changed_select_the_key_again' => 'Die gespeicherten Überarbeitungen oder Aufgaben haben sich geändert. Wählen Sie den Schlüssel erneut aus.',
        'the_draft_for_locale_is_empty_review_it_manually' => 'Der Entwurf für :locale ist leer. Bitte überprüfen Sie ihn manuell.',
        'select_at_least_one_entry_with_saved_drafts' => 'Wählen Sie mindestens einen Eintrag mit gespeicherten Entwürfen aus.',
        'this_automatic_workflow_is_unavailable' => 'Dieser automatische Workflow ist nicht verfügbar.',
        'a_previous_review_decision_needs_manual_attention' => 'Eine frühere Prüfungsentscheidung muss manuell bearbeitet werden.',
        'a_selected_revision_is_no_longer_published' => 'Eine ausgewählte Überarbeitung wird nicht mehr veröffentlicht.',
        'the_language_file_for_locale_does_not_match_the_published_revision' => 'Die Sprachdatei für :locale stimmt nicht mit der veröffentlichten Version überein.',
    ],
    'tw-graph' => [
        'draft_and_current_result' => 'Vorläufiges und aktuelles Ergebnis',
        'the_draft_tab_preserves_the_original_thought_sketch_the_result_tab_uses_a_separate_co' => 'Auf der Registerkarte „Entwurf“ bleibt die ursprüngliche Gedankenskizze erhalten. Die Registerkarte „Ergebnis“ verwendet eine separate Kopie, die zum endgültigen Diagramm angepasst werden kann, ohne den Entwurf zu verändern. Auf der Registerkarte „Ablaufdiagramm“ werden die oben vorgestellten Ablaufkomponenten zusammengestellt.',
        'thought_draft' => 'Gedankenentwurf',
        'flow_diagram' => 'Ablaufdiagramm',
        'strang_trunk' => 'Übersetzungsschlüssel-Hauptstrang',
        'strang_merge' => 'Übersetzungsschlüssel-Zusammenführung',
        'strang_branch' => 'Übersetzungs-Hauptstrang',
        'strang_rekey' => 'Übersetzungs-Schlüsselwechsel',
        'flow' => 'Ablauf',
        'paths' => 'Pfade',
    ],
    'tw' => [
        'graph' => [
            'loading_overview' => 'Übersicht wird geladen…',
        ],
    ],
    'segment' => [
        'copy_last_segment' => 'Letztes Segment kopieren',
    ],
    'value' => [
        'value_comes_from_the_database_and_is_displayed_unchanged' => 'Der Wert stammt aus der Datenbank und wird unverändert angezeigt.',
        'runtime_value_is_a_technical_identifier_and_does_not_require_translation' => 'Der Laufzeitwert ist eine technische Kennung und muss nicht übersetzt werden.',
    ],
];
