CREATE INDEX workbench_active_id ON translation_workbench_findings (id)
    WHERE status = 'active';

CREATE INDEX workbench_active_literal ON translation_workbench_findings USING hash (COALESCE(raw_literal, suggested_literal))
    WHERE status = 'active';
