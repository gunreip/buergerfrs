<?php

namespace Gunreip\TranslationWorkbench\Generation;

use LogicException;
use PDO;
use PDOException;
use Throwable;

/** Generation-scoped positive evidence. Only publish a complete, successfully prepared batch. */
final class SourceEvidenceStore
{
    use ReadsFindingRows;

    public function __construct(private PDO $db, private string $generation) {}

    /** Read the ticket and its active fingerprints in one snapshot. */
    public function state(string $scan): ?array
    {
        $snapshot = $this->snapshot();
        if (($snapshot['requested_scan'] ?? null) !== $scan) {
            return null;
        }

        return ['ticket' => $snapshot['requested_ticket'], 'pending' => $snapshot['requested_ticket'] !== $snapshot['active_ticket'],
            'known' => $snapshot['known']];
    }

    /** Include the previous active batch even when a new scan has no reservation yet. */
    public function snapshot(): ?array
    {
        $row = $this->query(<<<'SQL'
            SELECT s.requested_scan, s.requested_ticket, s.active_scan, s.active_ticket,
                (SELECT json_agg(e.fingerprint) FROM translation_workbench_source_evidence e
                 WHERE e.generation=s.generation AND e.ticket=s.active_ticket) AS fingerprints
            FROM translation_workbench_evidence_state s WHERE s.generation=?
            SQL, [$this->generation])->fetch(PDO::FETCH_ASSOC);
        if (! $row) {
            return null;
        }

        $row['known'] = array_fill_keys(json_decode($row['fingerprints'] ?? '[]', true, flags: JSON_THROW_ON_ERROR), true);
        unset($row['fingerprints']);

        return $row;
    }

    public static function lockKey(string $scan, int $ticket): string
    {
        return 'tw-warm-source:'.$scan.':'.$ticket;
    }

    /** A replay of a scan cannot reserve again. Renewal requires the observed ticket. */
    public function reserve(string $scan, ?int $observedTicket = null): ?int
    {
        return $this->write($scan, function () use ($scan, $observedTicket) {
            if ($observedTicket !== null) {
                $ticket = $this->query('UPDATE translation_workbench_evidence_state
                    SET requested_ticket=requested_ticket+1
                    WHERE generation=? AND requested_scan=? AND requested_ticket=? RETURNING requested_ticket',
                    [$this->generation, $scan, $observedTicket])->fetchColumn();
            } else {
                $ticket = $this->query(<<<'SQL'
                    INSERT INTO translation_workbench_evidence_state AS state
                        (generation, requested_scan, requested_ticket) VALUES (?, ?, 1)
                    ON CONFLICT (generation) DO UPDATE SET
                        requested_scan=excluded.requested_scan, requested_ticket=state.requested_ticket+1
                    WHERE state.requested_scan <> excluded.requested_scan
                    RETURNING requested_ticket
                    SQL, [$this->generation, $scan])->fetchColumn();
            }

            return $ticket === false ? null : (int) $ticket;
        });
    }

    /** @param  list<string>  $fingerprints */
    public function publish(string $scan, int $ticket, array $fingerprints): bool
    {
        $json = json_encode(array_values($fingerprints), JSON_THROW_ON_ERROR);

        return $this->write($scan, function () use ($scan, $ticket, $json) {
            $changed = $this->query('UPDATE translation_workbench_evidence_state
                SET active_scan=requested_scan, active_ticket=requested_ticket
                WHERE generation=? AND requested_scan=? AND requested_ticket=?
                    AND active_ticket IS DISTINCT FROM requested_ticket', [$this->generation, $scan, $ticket]);
            if (! $changed->rowCount()) {
                return false;
            }
            $this->query('DELETE FROM translation_workbench_source_evidence WHERE generation=?', [$this->generation]);
            $this->query('INSERT INTO translation_workbench_source_evidence (generation,ticket,fingerprint)
                SELECT ?::uuid, ?::bigint, jsonb_array_elements_text(?::jsonb)', [$this->generation, $ticket, $json]);

            return true;
        }) === true;
    }

    /**
     * @param  list<string>  $fingerprints
     * @return array<string, true>
     */
    public function matches(array $fingerprints): array
    {
        if (! $fingerprints) {
            return [];
        }

        $savepoint = $this->db->inTransaction() ? 'tw_evidence_'.bin2hex(random_bytes(8)) : null;
        if ($savepoint) {
            $this->db->exec('SAVEPOINT '.$savepoint);
        } else {
            $this->db->beginTransaction();
        }
        try {
            // Do not wait for maintenance on the optional tables, even with no session timeout.
            $this->db->exec('LOCK TABLE translation_workbench_evidence_state, translation_workbench_source_evidence IN ACCESS SHARE MODE NOWAIT');
            $keys = $this->query(<<<'SQL'
                SELECT e.fingerprint FROM translation_workbench_source_evidence e
                JOIN translation_workbench_evidence_state s ON s.generation=e.generation AND s.active_ticket=e.ticket
                JOIN workbench_generation g ON g.generation=e.generation
                WHERE e.generation=? AND e.fingerprint IN (SELECT jsonb_array_elements_text(?::jsonb))
                SQL, [$this->generation, json_encode(array_values($fingerprints), JSON_THROW_ON_ERROR)])->fetchAll(PDO::FETCH_COLUMN);
            if (! $savepoint) {
                $this->db->commit();
            }
        } catch (Throwable $error) {
            if ($savepoint) {
                $this->db->exec('ROLLBACK TO SAVEPOINT '.$savepoint);
            } elseif ($this->db->inTransaction()) {
                $this->db->rollBack();
            }
            if (! $error instanceof PDOException || ! in_array($error->getCode(), ['42P01', '55P03'], true)) {
                throw $error;
            }
            $keys = [];
        } finally {
            if ($savepoint) {
                $this->db->exec('RELEASE SAVEPOINT '.$savepoint);
            }
        }

        return array_fill_keys($keys, true);
    }

    private function write(string $scan, callable $action): int|bool|null
    {
        if ($this->db->inTransaction()) {
            throw new LogicException('Source evidence writes require their own transaction.');
        }
        $this->db->beginTransaction();
        try {
            // CompleteRescanWriter holds SHARE ROW EXCLUSIVE until the scan commits.
            $this->db->exec("SET LOCAL lock_timeout='250ms'");
            $this->db->exec('LOCK TABLE translation_workbench_scan_runs IN SHARE MODE NOWAIT');
            $latest = $this->query(<<<'SQL'
                SELECT o.id FROM translation_workbench_operations o
                JOIN translation_workbench_scan_runs s ON s.id=o.id
                WHERE o.kind='complete_rescan' AND s.status='completed' AND o.completed_at IS NOT NULL
                  AND EXISTS (SELECT 1 FROM workbench_generation WHERE generation=? AND version>=12)
                ORDER BY o.completed_at DESC,o.id DESC LIMIT 1
                SQL, [$this->generation])->fetchColumn();
            $result = $latest === $scan ? $action() : null;
            $this->db->commit();

            return $result;
        } catch (Throwable $error) {
            if ($this->db->inTransaction()) {
                $this->db->rollBack();
            }
            if ($error instanceof PDOException && $error->getCode() === '55P03') {
                return null;
            }
            throw $error;
        }
    }
}
