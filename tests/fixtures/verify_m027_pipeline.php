<?php

declare(strict_types=1);

use Marko\Core\Application;
use Marko\Database\Connection\ConnectionInterface;

require dirname(__DIR__, 2) . '/vendor/autoload.php';

[$script, $phase] = $argv;

try {
    $application = Application::boot(dirname(__DIR__, 2));
    $connection = $application->container->get(ConnectionInterface::class);

    $claims = $connection->query(
        "SELECT occurrence_id, state, work_id, target_generation FROM schedule_claims WHERE schedule_key = 'synthetic-bootstrap' AND target_key = 'IDX:TEST01' ORDER BY due_at",
    );
    $work = $connection->query(
        "SELECT work_id, state, generation, external_attempts, outcome_code FROM work_intents WHERE target_id = 'IDX:TEST01' AND job_type = 'synthetic.candle_ingestion' ORDER BY created_at",
    );
    $outbox = $connection->query(
        'SELECT o.state, o.work_id, o.transport_job_id, j.id AS queued_job_id FROM outbox_records o LEFT JOIN jobs j ON j.id = o.transport_job_id WHERE o.work_id IN (SELECT work_id FROM work_intents WHERE target_id = ? AND job_type = ?) ORDER BY o.created_at',
        ['IDX:TEST01', 'synthetic.candle_ingestion'],
    );
    $workAttempts = $connection->query(
        'SELECT work_id, attempt_id, state, quota_attempt_id FROM work_attempts WHERE work_id IN (SELECT work_id FROM work_intents WHERE target_id = ? AND job_type = ?) ORDER BY attempt_number',
        ['IDX:TEST01', 'synthetic.candle_ingestion'],
    );
    $quotaAttempts = $connection->query(
        "SELECT attempt_id, state, response_status FROM quota_attempts WHERE account_id = 'a1000000-0000-4000-8000-000000000099' ORDER BY created_at",
    );
    $quotaTotals = $connection->query(
        "SELECT sum(consumed_units) AS consumed, sum(potential_units) AS potential FROM quota_windows WHERE account_id = 'a1000000-0000-4000-8000-000000000099'",
    )[0];
    $checkpoint = $connection->query(
        "SELECT high_water_session FROM ingestion_checkpoints WHERE checkpoint_key = 'synthetic:IDX:TEST01:D'",
    );
    $resolvedGaps = (int) $connection->query(
        "SELECT count(*) AS count FROM ingestion_gaps WHERE checkpoint_key = 'synthetic:IDX:TEST01:D' AND state = 'resolved'",
    )[0]['count'];
    $revisionCount = (int) $connection->query('SELECT count(*) AS count FROM candle_revisions')[0]['count'];
    $headCount = (int) $connection->query('SELECT count(*) AS count FROM candle_heads')[0]['count'];
    $exactValues = $connection->query(
        <<<'SQL'
SELECT r.open::text AS open, r.high::text AS high, r.low::text AS low,
       r.close::text AS close, r.volume::text AS volume,
       r.completion_status, r.validation_status, p.verification_status,
       p.rights_policy_id
FROM candle_revisions r
JOIN candle_heads h ON h.revision_id = r.revision_id
JOIN candles c ON c.candle_id = r.candle_id
JOIN trading_sessions ts ON ts.session_id = c.session_id
JOIN provenance_records p ON p.provenance_id = r.provenance_id
ORDER BY ts.session_date
LIMIT 1
SQL,
    );
    $authority = $connection->query(
        <<<'SQL'
SELECT i.qualified_symbol, i.listing_status, i.coverage_status,
       m.mapping_version, m.verification_status AS mapping_status,
       rp.status AS rights_status,
       count(DISTINCT cs.session_id) AS calendar_sessions,
       count(DISTINCT se.calendar_revision_id) AS eligible_sessions,
       count(DISTINCT pr.provenance_id) AS provenance_records
FROM instruments i
JOIN instrument_mappings m ON m.instrument_id = i.instrument_id
JOIN provenance_records mapping_provenance ON mapping_provenance.provenance_id = m.evidence_ref
JOIN rights_policies rp ON rp.rights_policy_id = mapping_provenance.rights_policy_id
JOIN calendar_revisions cs ON cs.exchange_code = i.exchange_code
JOIN session_eligibility se ON se.calendar_revision_id = cs.calendar_revision_id
                           AND se.instrument_id = i.instrument_id
JOIN provenance_records pr ON pr.provider_code = m.provider_code
WHERE i.qualified_symbol = 'IDX:TEST01'
  AND m.provider_code = 'SYNTHETIC_FIXTURE'
GROUP BY i.qualified_symbol, i.listing_status, i.coverage_status,
         m.mapping_version, m.verification_status, rp.status
SQL,
    );
    $transportRows = (int) $connection->query(
        "SELECT count(*) AS count FROM jobs WHERE queue = 'default'",
    )[0]['count'];

    if (
        count($claims) !== 1
        || $claims[0]['state'] !== 'materialized'
        || $claims[0]['work_id'] === null
        || (int) $claims[0]['target_generation'] !== 1
        || count($work) !== 1
        || $work[0]['work_id'] !== $claims[0]['work_id']
        || (int) $work[0]['generation'] !== 1
        || count($outbox) !== 1
        || $outbox[0]['state'] !== 'delivered'
        || $outbox[0]['work_id'] !== $work[0]['work_id']
        || count($authority) !== 1
        || $authority[0]['qualified_symbol'] !== 'IDX:TEST01'
        || $authority[0]['listing_status'] !== 'active'
        || $authority[0]['coverage_status'] !== 'supported'
        || $authority[0]['mapping_version'] !== 'synthetic-map-v1'
        || $authority[0]['mapping_status'] !== 'verified'
        || $authority[0]['rights_status'] !== 'synthetic_only'
        || (int) $authority[0]['calendar_sessions'] !== 21
        || (int) $authority[0]['eligible_sessions'] !== 21
        || (int) $authority[0]['provenance_records'] < 4
        || count($exactValues) !== ($phase === 'before-worker' ? 0 : 1)
    ) {
        throw new RuntimeException('Schedule, intent, outbox, registry authority, or pre-worker assertions failed.');
    }

    if ($phase === 'before-worker') {
        if (
            $work[0]['state'] !== 'pending'
            || count($workAttempts) !== 0
            || count($quotaAttempts) !== 0
            || $checkpoint !== []
            || $revisionCount !== 0
            || $headCount !== 0
            || $resolvedGaps !== 0
            || $transportRows !== 1
            || $outbox[0]['queued_job_id'] === null
        ) {
            throw new RuntimeException('Pre-worker durable queue state is not the expected single pending item.');
        }
    } else {
        if (
            $work[0]['state'] !== 'completed'
            || $work[0]['outcome_code'] !== 'INGESTION_ACCEPTED'
            || (int) $work[0]['external_attempts'] !== 1
            || count($workAttempts) !== 1
            || $workAttempts[0]['state'] !== 'settled'
            || $workAttempts[0]['quota_attempt_id'] !== $workAttempts[0]['attempt_id']
            || count($quotaAttempts) !== 1
            || $quotaAttempts[0]['attempt_id'] !== $workAttempts[0]['quota_attempt_id']
            || $quotaAttempts[0]['state'] !== 'confirmed'
            || (int) $quotaAttempts[0]['response_status'] !== 200
            || (int) $quotaTotals['consumed'] !== 4
            || (int) $quotaTotals['potential'] !== 0
            || $checkpoint === []
            || $checkpoint[0]['high_water_session'] !== '2037-03-21'
            || $resolvedGaps !== 21
            || $revisionCount !== 21
            || $headCount !== 21
            || $exactValues[0]['open'] !== '10.00000000000000000001'
            || $exactValues[0]['high'] !== '12.00000000000000000002'
            || $exactValues[0]['low'] !== '9.00000000000000000001'
            || $exactValues[0]['close'] !== '11.00000000000000000001'
            || $exactValues[0]['volume'] !== '0'
            || $exactValues[0]['completion_status'] !== 'completed'
            || $exactValues[0]['validation_status'] !== 'valid'
            || $exactValues[0]['verification_status'] !== 'verified'
            || $exactValues[0]['rights_policy_id'] !== 'a1000000-0000-4000-8000-000000000001'
        ) {
            throw new RuntimeException('Integrated durable outcome, accounting, or canonical data assertions failed.');
        }
        if ($phase === 'after-ack-failure' && ($transportRows !== 1 || $outbox[0]['queued_job_id'] === null)) {
            throw new RuntimeException('Failed queue acknowledgment did not preserve the transport row.');
        }
        if ($phase === 'complete' && ($transportRows !== 0 || $outbox[0]['queued_job_id'] !== null)) {
            throw new RuntimeException('Restart did not acknowledge the durable duplicate delivery.');
        }
    }

    fwrite(STDOUT, json_encode([
        'phase' => $phase,
        'schedule_claims' => count($claims),
        'work_state' => $work[0]['state'],
        'outcome' => $work[0]['outcome_code'],
        'work_attempts' => count($workAttempts),
        'quota_attempts' => count($quotaAttempts),
        'quota_consumed' => $quotaTotals['consumed'],
        'quota_potential' => $quotaTotals['potential'],
        'canonical_revisions' => $revisionCount,
        'canonical_heads' => $headCount,
        'resolved_gaps' => $resolvedGaps,
        'checkpoint' => $checkpoint[0]['high_water_session'] ?? null,
        'transport_rows' => $transportRows,
        'exact_source_lexemes' => $exactValues[0] ?? null,
        'authority' => $authority[0],
    ], JSON_THROW_ON_ERROR | JSON_PRETTY_PRINT) . "\n");
} catch (Throwable $exception) {
    fwrite(STDERR, $exception::class . ': ' . $exception->getMessage() . "\n");
    exit(1);
}
