-- A reservation does not invalidate the previous, fully published set.
CREATE TABLE translation_workbench_evidence_state (
    generation uuid PRIMARY KEY,
    requested_scan uuid NOT NULL REFERENCES translation_workbench_scan_runs,
    requested_ticket bigint NOT NULL CHECK (requested_ticket > 0),
    active_scan uuid REFERENCES translation_workbench_scan_runs,
    active_ticket bigint,
    CHECK ((active_scan IS NULL) = (active_ticket IS NULL)),
    CHECK (active_ticket BETWEEN 1 AND requested_ticket),
    UNIQUE (generation, active_ticket)
);

CREATE TABLE translation_workbench_source_evidence (
    generation uuid NOT NULL,
    ticket bigint NOT NULL,
    fingerprint text NOT NULL CHECK (fingerprint ~ '^tw-verified-assigned-v[0-9]+:[0-9a-f]{64}$'),
    PRIMARY KEY (generation, fingerprint),
    FOREIGN KEY (generation, ticket) REFERENCES translation_workbench_evidence_state (generation, active_ticket)
        DEFERRABLE INITIALLY DEFERRED
);
