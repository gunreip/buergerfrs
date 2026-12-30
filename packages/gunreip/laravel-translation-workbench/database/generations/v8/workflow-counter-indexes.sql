-- Latest submission for a revision in ReviewWorklist.
CREATE INDEX workbench_latest_submission ON translation_workbench_events
    ((details->>'revision'), id DESC) WHERE event_type='revision_submitted';

-- Active usages in review context order, including the finding used for the status check.
CREATE INDEX workbench_active_key_links ON translation_workbench_key_findings
    (key_id, id) INCLUDE (finding_id) WHERE valid_to IS NULL;
