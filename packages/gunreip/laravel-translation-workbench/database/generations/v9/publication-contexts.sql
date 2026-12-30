-- Plans are immutable. Block inserts until the backfill and trigger are both visible.
LOCK TABLE translation_workbench_publication_runs IN SHARE ROW EXCLUSIVE MODE;

CREATE TABLE translation_workbench_publication_contexts (
    id uuid PRIMARY KEY REFERENCES translation_workbench_publication_runs ON DELETE CASCADE,
    plan_hash text NOT NULL,
    directory text,
    expected integer NOT NULL,
    items jsonb NOT NULL,
    checksum bytea NOT NULL
);

-- A missing projection is safe: the reader expands the original plan for that run.
CREATE FUNCTION tw_publication_contexts(source_plan text, source_hash text)
RETURNS TABLE(directory text, expected integer, items jsonb, checksum bytea)
LANGUAGE sql STABLE SET search_path = pg_catalog AS $$
    WITH parsed AS MATERIALIZED (
        SELECT source_plan::jsonb AS doc
        WHERE encode(sha256(convert_to(source_plan,'UTF8')), 'hex') = source_hash
    ), extracted AS MATERIALIZED (
        SELECT doc->>'directory' AS directory, jsonb_array_length(doc->'contexts') AS expected,
            coalesce((SELECT jsonb_agg(item->'context' ORDER BY ord)
                FROM jsonb_array_elements(doc->'contexts') WITH ORDINALITY AS t(item,ord)), '[]'::jsonb) AS items
        FROM parsed WHERE jsonb_typeof(doc->'contexts') = 'array'
    )
    SELECT e.*, sha256(convert_to(jsonb_build_array(e.directory,e.items)::text,'UTF8'))
    FROM extracted e
$$;

INSERT INTO translation_workbench_publication_contexts (id,plan_hash,directory,expected,items,checksum)
SELECT r.id,r.plan_hash,c.*
FROM translation_workbench_publication_runs r
CROSS JOIN LATERAL tw_publication_contexts(r.plan,r.plan_hash) c;

CREATE FUNCTION tw_record_publication_contexts() RETURNS trigger
LANGUAGE plpgsql SET search_path = pg_catalog AS $$
BEGIN
    EXECUTE format('INSERT INTO %1$I.translation_workbench_publication_contexts
        (id,plan_hash,directory,expected,items,checksum)
        SELECT $1,$2,c.* FROM %1$I.tw_publication_contexts($3,$2) c', TG_TABLE_SCHEMA)
        USING NEW.id, NEW.plan_hash, NEW.plan;
    RETURN NEW;
END $$;

CREATE TRIGGER record_publication_contexts AFTER INSERT ON translation_workbench_publication_runs
    FOR EACH ROW EXECUTE FUNCTION tw_record_publication_contexts();
