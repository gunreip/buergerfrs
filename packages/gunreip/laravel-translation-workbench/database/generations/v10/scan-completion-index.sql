-- Several complete scans may share a timestamp. ReviewUsageContinuity still checks removed IDs.
CREATE INDEX workbench_complete_rescan_time ON translation_workbench_operations
    (completed_at) WHERE kind = 'complete_rescan';
