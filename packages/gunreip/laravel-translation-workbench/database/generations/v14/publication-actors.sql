-- Keep the backfill and trigger installation atomic with respect to new plans.
LOCK TABLE translation_workbench_publication_runs IN SHARE ROW EXCLUSIVE MODE;

CREATE TABLE translation_workbench_publication_actors (
    id uuid PRIMARY KEY REFERENCES translation_workbench_publication_runs ON DELETE CASCADE,
    plan_hash text NOT NULL,
    actor text,
    checksum bytea NOT NULL
);

CREATE FUNCTION tw_publication_actor(run_id uuid, source_hash text, source_plan text)
RETURNS TABLE(actor text, checksum bytea)
LANGUAGE sql STABLE SET search_path = pg_catalog AS $$
    WITH parsed AS MATERIALIZED (
        SELECT source_plan::jsonb->>'actor' AS actor
        WHERE encode(sha256(convert_to(source_plan,'UTF8')), 'hex') = source_hash
    )
    SELECT p.actor, sha256(convert_to(jsonb_build_array(run_id,source_hash,p.actor)::text,'UTF8'))
    FROM parsed p
$$;

INSERT INTO translation_workbench_publication_actors (id,plan_hash,actor,checksum)
SELECT r.id,r.plan_hash,a.*
FROM translation_workbench_publication_runs r
CROSS JOIN LATERAL tw_publication_actor(r.id,r.plan_hash,r.plan) a;

CREATE FUNCTION tw_record_publication_actor() RETURNS trigger
LANGUAGE plpgsql SET search_path = pg_catalog AS $$
BEGIN
    EXECUTE format('INSERT INTO %1$I.translation_workbench_publication_actors (id,plan_hash,actor,checksum)
        SELECT $1,$2,a.* FROM %1$I.tw_publication_actor($1,$2,$3) a', TG_TABLE_SCHEMA)
        USING NEW.id, NEW.plan_hash, NEW.plan;
    RETURN NEW;
END $$;

CREATE TRIGGER record_publication_actor AFTER INSERT ON translation_workbench_publication_runs
    FOR EACH ROW EXECUTE FUNCTION tw_record_publication_actor();
