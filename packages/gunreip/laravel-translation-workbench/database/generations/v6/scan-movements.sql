-- Keep receipt insertion and the initial backfill in one consistent generation.
LOCK TABLE translation_workbench_operations IN SHARE ROW EXCLUSIVE MODE;

CREATE TABLE translation_workbench_scan_movements (
    scan_id uuid NOT NULL REFERENCES translation_workbench_operations(id),
    predecessor_id bigint NOT NULL,
    successor_id bigint NOT NULL,
    PRIMARY KEY (scan_id, predecessor_id, successor_id)
);
REVOKE ALL ON translation_workbench_scan_movements FROM PUBLIC;

-- Only index canonical numeric IDs. Other representations still use the JSON check.
CREATE FUNCTION tw_movement_pairs(moves jsonb)
RETURNS TABLE (predecessor_id bigint, successor_id bigint)
LANGUAGE sql IMMUTABLE SET search_path TO pg_catalog AS $$
    SELECT (m->>'predecessor')::bigint, (m->>'successor')::bigint
    FROM jsonb_array_elements(CASE WHEN jsonb_typeof(moves)='array' THEN moves ELSE '[]'::jsonb END) m
    WHERE jsonb_typeof(m->'predecessor')='number' AND jsonb_typeof(m->'successor')='number'
        AND m->>'predecessor' ~ '^[1-9][0-9]{0,17}$'
        AND m->>'successor' ~ '^[1-9][0-9]{0,17}$'
$$;

-- Validate even direct inserts against immutable receipts, expanding each affected scan once.
CREATE FUNCTION tw_validate_scan_movements() RETURNS trigger LANGUAGE plpgsql
SET search_path FROM CURRENT AS $$
BEGIN
    IF EXISTS (
        SELECT scan_id, predecessor_id, successor_id FROM inserted_pairs
        EXCEPT
        SELECT o.id, p.predecessor_id, p.successor_id
        FROM (SELECT DISTINCT scan_id FROM inserted_pairs) i
        JOIN translation_workbench_operations o ON o.id=i.scan_id AND o.kind='complete_rescan'
        CROSS JOIN LATERAL tw_movement_pairs(o.result->'moved') p
    ) THEN
        RAISE EXCEPTION 'Movement missing from complete scan receipt';
    END IF;
    RETURN NULL;
END $$;

CREATE TRIGGER validate_scan_movements AFTER INSERT ON translation_workbench_scan_movements
    REFERENCING NEW TABLE AS inserted_pairs FOR EACH STATEMENT EXECUTE FUNCTION tw_validate_scan_movements();
CREATE TRIGGER immutable_scan_movements BEFORE UPDATE OR DELETE OR TRUNCATE ON translation_workbench_scan_movements
    FOR EACH STATEMENT EXECUTE FUNCTION tw_immutable();

CREATE FUNCTION tw_record_scan_movements() RETURNS trigger LANGUAGE plpgsql
SET search_path FROM CURRENT AS $$
BEGIN
    INSERT INTO translation_workbench_scan_movements
    SELECT NEW.id, p.predecessor_id, p.successor_id FROM tw_movement_pairs(NEW.result->'moved') p
    ON CONFLICT DO NOTHING;
    RETURN NEW;
END $$;

CREATE TRIGGER record_scan_movements AFTER INSERT ON translation_workbench_operations
    FOR EACH ROW WHEN (NEW.kind='complete_rescan') EXECUTE FUNCTION tw_record_scan_movements();

CREATE FUNCTION tw_backfill_scan_movements() RETURNS bigint LANGUAGE plpgsql
SET search_path FROM CURRENT AS $$
DECLARE
    added bigint;
BEGIN
    INSERT INTO translation_workbench_scan_movements
    SELECT o.id, p.predecessor_id, p.successor_id
    FROM translation_workbench_operations o
    CROSS JOIN LATERAL tw_movement_pairs(o.result->'moved') p
    WHERE o.kind='complete_rescan'
    ON CONFLICT DO NOTHING;
    GET DIAGNOSTICS added = ROW_COUNT;
    RETURN added;
END $$;

REVOKE EXECUTE ON FUNCTION tw_backfill_scan_movements() FROM PUBLIC;
SELECT tw_backfill_scan_movements();
ANALYZE translation_workbench_scan_movements;
