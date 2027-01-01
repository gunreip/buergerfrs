-- File previews use retired neighbours as well as active findings.
CREATE INDEX workbench_findings_source_file ON translation_workbench_findings (source_file_id);
