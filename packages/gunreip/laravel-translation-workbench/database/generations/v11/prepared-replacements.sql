-- Keep concurrent operations out until both backfill and trigger are visible.
LOCK TABLE translation_workbench_operations IN SHARE ROW EXCLUSIVE MODE;

CREATE TABLE translation_workbench_prepared_replacements (
    id uuid PRIMARY KEY REFERENCES translation_workbench_operations ON DELETE CASCADE,
    actor text,
    key_id text,
    run text NOT NULL,
    finish text,
    checksum bytea NOT NULL
);

-- Match the text extraction used by older generations, including absent fields.
CREATE FUNCTION tw_prepared_replacement(op uuid, receipt jsonb)
RETURNS TABLE(actor text, key_id text, run text, finish text, checksum bytea)
LANGUAGE sql STABLE SET search_path = pg_catalog AS $$
    WITH parsed AS MATERIALIZED (SELECT receipt #> '{}' AS doc),
    fields AS MATERIALIZED (
        SELECT doc->>'actor' AS actor,doc->'preview'->>'key_id' AS key_id,
            COALESCE(doc->>'batch',op::text) AS run,doc->>'finish' AS finish
        FROM parsed
    )
    SELECT f.*,sha256(convert_to(jsonb_build_array(op,f.actor,f.key_id,f.run,f.finish)::text,'UTF8'))
    FROM fields f
$$;

INSERT INTO translation_workbench_prepared_replacements (id,actor,key_id,run,finish,checksum)
SELECT o.id,f.*
FROM translation_workbench_operations o
CROSS JOIN LATERAL tw_prepared_replacement(o.id,o.result) f
WHERE o.kind='source_replacement_prepared';

CREATE FUNCTION tw_record_prepared_replacement() RETURNS trigger
LANGUAGE plpgsql SET search_path = pg_catalog AS $$
BEGIN
    EXECUTE format('INSERT INTO %1$I.translation_workbench_prepared_replacements
        (id,actor,key_id,run,finish,checksum)
        SELECT $1,f.* FROM %1$I.tw_prepared_replacement($1,$2) f', TG_TABLE_SCHEMA)
        USING NEW.id, NEW.result;
    RETURN NEW;
END $$;

CREATE TRIGGER record_prepared_replacement AFTER INSERT ON translation_workbench_operations
    FOR EACH ROW WHEN (NEW.kind='source_replacement_prepared')
    EXECUTE FUNCTION tw_record_prepared_replacement();
