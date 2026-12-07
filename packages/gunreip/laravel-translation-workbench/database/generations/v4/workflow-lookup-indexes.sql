CREATE INDEX workbench_finding_link_history ON translation_workbench_key_findings (finding_id, id);
CREATE INDEX workbench_finding_scan_history ON translation_workbench_scan_findings (finding_id, scan_run_id);
