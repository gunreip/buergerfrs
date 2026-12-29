-- Keep the expression in sync with GenerationEditor::latestPublication().
CREATE INDEX workbench_publication_key_ids ON translation_workbench_publication_runs
    USING gin (jsonb_path_query_array(plan::jsonb, '$.contexts[*].context.key_id') jsonb_path_ops);
