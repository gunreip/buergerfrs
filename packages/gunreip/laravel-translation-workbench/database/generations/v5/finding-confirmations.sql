-- Keep the existing ledger and materialize the latest successful scan evidence.
LOCK TABLE translation_workbench_scan_findings, translation_workbench_operations IN SHARE ROW EXCLUSIVE MODE;

CREATE TABLE translation_workbench_finding_confirmations (
    finding_id bigint PRIMARY KEY REFERENCES translation_workbench_findings,
    confirmation_count bigint NOT NULL CHECK (confirmation_count > 0),
    last_scan_id uuid NOT NULL REFERENCES translation_workbench_scan_runs,
    last_seen_at timestamptz NOT NULL,
    source_sha256 text
);

WITH RECURSIVE scans AS MATERIALIZED (
    SELECT s.id,s.created_at,row_number() OVER (ORDER BY s.created_at,s.id) AS sequence
    FROM translation_workbench_scan_runs s
    JOIN translation_workbench_operations o USING (id)
    WHERE s.status='completed' AND o.kind IN ('complete_rescan','automatic_source_confirmation')
), own AS MATERIALIZED (
    SELECT sf.finding_id,count(*) AS confirmations,max(s.sequence) AS latest
    FROM scans s
    JOIN translation_workbench_scan_findings sf ON sf.scan_run_id=s.id
    GROUP BY sf.finding_id
), lineage AS (
    SELECT f.id,coalesce(o.confirmations,0) AS confirmations
    FROM translation_workbench_findings f LEFT JOIN own o ON o.finding_id=f.id
    WHERE f.predecessor_id IS NULL
    UNION ALL
    SELECT f.id,l.confirmations+coalesce(o.confirmations,0)
    FROM lineage l
    JOIN translation_workbench_findings f ON f.predecessor_id=l.id
    LEFT JOIN own o ON o.finding_id=f.id
), latest_hashes AS MATERIALIZED (
    SELECT s.id,h.path,h.hash
    FROM (SELECT DISTINCT latest FROM own) wanted
    JOIN scans ON scans.sequence=wanted.latest
    JOIN translation_workbench_scan_runs s ON s.id=scans.id
    CROSS JOIN LATERAL jsonb_each_text(
        jsonb_path_query_first(s.scope_snapshot, '$ ? (@.mode == "generation_rescan").inventory.hashes ? (@.type() == "object")')
    ) h(path,hash)
)
INSERT INTO translation_workbench_finding_confirmations
    (finding_id,confirmation_count,last_scan_id,last_seen_at,source_sha256)
SELECT f.id,l.confirmations,scans.id,scans.created_at,h.hash
FROM own o
JOIN lineage l ON l.id=o.finding_id
JOIN translation_workbench_findings f ON f.id=o.finding_id
JOIN translation_workbench_source_files file ON file.id=f.source_file_id
JOIN scans ON scans.sequence=o.latest
LEFT JOIN latest_hashes h ON h.id=scans.id AND h.path=file.path;

ANALYZE translation_workbench_finding_confirmations;

-- The operation receipt is inserted after all scan rows, in the same transaction.
CREATE FUNCTION tw_record_finding_confirmations() RETURNS trigger LANGUAGE plpgsql
SET search_path FROM CURRENT AS $$
BEGIN
    WITH RECURSIVE scan AS MATERIALIZED (
        SELECT id,created_at,
            jsonb_path_query_first(scope_snapshot, '$ ? (@.mode == "generation_rescan").inventory.hashes ? (@.type() == "object")') AS hashes
        FROM translation_workbench_scan_runs WHERE id=NEW.id AND status='completed'
    ), findings AS MATERIALIZED (
        SELECT f.id,f.predecessor_id,f.source_file_id
        FROM scan s
        JOIN translation_workbench_scan_findings sf ON sf.scan_run_id=s.id
        JOIN translation_workbench_findings f ON f.id=sf.finding_id
    ), earlier AS (
        SELECT f.id,f.predecessor_id FROM findings f
        LEFT JOIN translation_workbench_finding_confirmations c ON c.finding_id=f.id
        WHERE c.finding_id IS NULL AND f.predecessor_id IS NOT NULL
        UNION ALL
        SELECT e.id,f.predecessor_id FROM earlier e
        JOIN translation_workbench_findings f ON f.id=e.predecessor_id
        LEFT JOIN translation_workbench_finding_confirmations c ON c.finding_id=f.id
        WHERE c.finding_id IS NULL AND f.predecessor_id IS NOT NULL
    ), inherited AS (
        SELECT e.id,c.confirmation_count FROM earlier e
        JOIN translation_workbench_finding_confirmations c ON c.finding_id=e.predecessor_id
    ), hashes AS MATERIALIZED (
        SELECT h.path,h.hash FROM scan s CROSS JOIN LATERAL jsonb_each_text(s.hashes) h(path,hash)
    )
    INSERT INTO translation_workbench_finding_confirmations AS summary
        (finding_id,confirmation_count,last_scan_id,last_seen_at,source_sha256)
    SELECT f.id,1+coalesce(i.confirmation_count,0),s.id,s.created_at,h.hash
    FROM findings f
    JOIN translation_workbench_source_files file ON file.id=f.source_file_id
    CROSS JOIN scan s
    LEFT JOIN hashes h ON h.path=file.path
    LEFT JOIN inherited i ON i.id=f.id
    ON CONFLICT (finding_id) DO UPDATE SET
        confirmation_count=summary.confirmation_count+1,
        last_scan_id=CASE WHEN (excluded.last_seen_at,excluded.last_scan_id) > (summary.last_seen_at,summary.last_scan_id)
                          THEN excluded.last_scan_id ELSE summary.last_scan_id END,
        last_seen_at=greatest(excluded.last_seen_at,summary.last_seen_at),
        source_sha256=CASE WHEN (excluded.last_seen_at,excluded.last_scan_id) > (summary.last_seen_at,summary.last_scan_id)
                           THEN excluded.source_sha256 ELSE summary.source_sha256 END;
    RETURN NULL;
END $$;

CREATE TRIGGER record_finding_confirmations AFTER INSERT ON translation_workbench_operations
    FOR EACH ROW WHEN (NEW.kind IN ('complete_rescan','automatic_source_confirmation'))
    EXECUTE FUNCTION tw_record_finding_confirmations();
