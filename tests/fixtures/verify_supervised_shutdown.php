<?php

declare(strict_types=1);

use Marko\Core\Application;
use Marko\Database\Connection\ConnectionInterface;

require dirname(__DIR__, 2) . '/vendor/autoload.php';

[$script, $evidenceDirectory, $phase] = $argv;

try {
    $fixture = json_decode(
        (string) file_get_contents($evidenceDirectory . '/fixture.json'),
        true,
        flags: JSON_THROW_ON_ERROR,
    );
    $workIds = $fixture['work_ids'];
    $claimed = json_decode(
        (string) file_get_contents($evidenceDirectory . '/claimed.json'),
        true,
        flags: JSON_THROW_ON_ERROR,
    );
    $firstWorkId = $claimed['work_id'];
    if (!in_array($firstWorkId, $workIds, true)) {
        throw new RuntimeException('Worker claimed work outside the authorized fixture.');
    }
    $remainingWorkId = $workIds[0] === $firstWorkId ? $workIds[1] : $workIds[0];

    $application = Application::boot(dirname(__DIR__, 2));
    $connection = $application->container->get(ConnectionInterface::class);
    $rows = $connection->query(
        'SELECT work_id, state, outcome_code, external_attempts FROM work_intents WHERE work_id IN (?, ?) ORDER BY work_id',
        $workIds,
    );
    $byId = [];
    foreach ($rows as $row) {
        $byId[$row['work_id']] = $row;
    }
    $workAttempts = $connection->query(
        'SELECT work_id, state, quota_attempt_id FROM work_attempts WHERE work_id IN (?, ?) ORDER BY work_id',
        $workIds,
    );
    $quotaAttempts = $connection->query(
        "SELECT attempt_id, state FROM quota_attempts WHERE account_id = 'a1000000-0000-4000-8000-000000000099' ORDER BY created_at, attempt_id",
    );
    $quotaWindows = $connection->query(
        <<<'SQL'
SELECT window_kind, sum(consumed_units) AS consumed, sum(potential_units) AS potential
FROM quota_windows
WHERE account_id = 'a1000000-0000-4000-8000-000000000099'
GROUP BY window_kind
ORDER BY window_kind
SQL,
    );
    $quotaTotals = $connection->query(
        <<<'SQL'
SELECT sum(consumed_units) AS consumed, sum(potential_units) AS potential
FROM quota_windows
WHERE account_id = 'a1000000-0000-4000-8000-000000000099'
SQL,
    )[0];
    $revisionCount = (int) $connection->query('SELECT count(*) AS count FROM candle_revisions')[0]['count'];
    $headCount = (int) $connection->query('SELECT count(*) AS count FROM candle_heads')[0]['count'];
    $checkpoint = $connection->query(
        "SELECT high_water_session FROM ingestion_checkpoints WHERE checkpoint_key = 'synthetic:IDX:TEST01:D'",
    );
    $resolvedGaps = (int) $connection->query(
        "SELECT count(*) AS count FROM ingestion_gaps WHERE checkpoint_key = 'synthetic:IDX:TEST01:D' AND state = 'resolved'",
    )[0]['count'];
    $correctionCount = (int) $connection->query('SELECT count(*) AS count FROM ingestion_correction_handoffs')[0]['count'];
    $jobRows = $connection->query(
        'SELECT id FROM jobs WHERE id IN (SELECT transport_job_id FROM outbox_records WHERE work_id IN (?, ?))',
        $workIds,
    );
    $outbox = $connection->query(
        'SELECT state, work_id FROM outbox_records WHERE work_id IN (?, ?) ORDER BY work_id',
        $workIds,
    );

    if ($phase === 'after-signal-drain') {
        if (
            ($byId[$firstWorkId]['state'] ?? null) !== 'completed'
            || ($byId[$remainingWorkId]['state'] ?? null) !== 'pending'
            || count($workAttempts) !== 1
            || $workAttempts[0]['work_id'] !== $firstWorkId
            || $workAttempts[0]['state'] !== 'settled'
            || count($quotaAttempts) !== 1
            || $quotaAttempts[0]['state'] !== 'confirmed'
            || (int) $quotaTotals['consumed'] !== 4
            || (int) $quotaTotals['potential'] !== 0
            || count($jobRows) !== 1
            || $revisionCount !== 21
            || $headCount !== 21
            || $resolvedGaps !== 21
            || $correctionCount !== 0
            || count($outbox) !== 2
            || count(array_filter($outbox, static fn (array $row): bool => $row['state'] === 'delivered')) !== 2
            || $checkpoint === []
            || $checkpoint[0]['high_water_session'] !== '2037-03-21'
        ) {
            throw new RuntimeException('Post-SIGTERM durable drain, ack, or remaining-work assertions failed.');
        }
    } elseif ($phase === 'after-restart') {
        if (count($byId) !== 2) {
            throw new RuntimeException('Restart verification did not find both durable work items.');
        }
        foreach ($workIds as $workId) {
            if (
                $byId[$workId]['state'] !== 'completed'
                || (int) $byId[$workId]['external_attempts'] !== 1
            ) {
                throw new RuntimeException('Restart did not complete each eligible item exactly once.');
            }
        }
        if (
            count($workAttempts) !== 2
            || count(array_filter($workAttempts, static fn (array $row): bool => $row['state'] === 'settled')) !== 2
            || count($quotaAttempts) !== 2
            || count(array_filter($quotaAttempts, static fn (array $row): bool => $row['state'] === 'confirmed')) !== 2
            || (int) $quotaTotals['consumed'] !== 8
            || (int) $quotaTotals['potential'] !== 0
            || count($jobRows) !== 0
            || $revisionCount !== 21
            || $headCount !== 21
            || $resolvedGaps !== 21
            || $correctionCount !== 0
            || count(array_filter($outbox, static fn (array $row): bool => $row['state'] === 'delivered')) !== 2
            || $checkpoint === []
            || $checkpoint[0]['high_water_session'] !== '2037-03-21'
        ) {
            throw new RuntimeException('Restart durable outcome, ack, or duplicate-effect assertions failed.');
        }
    } else {
        throw new RuntimeException('Unknown supervised shutdown verification phase.');
    }

    fwrite(STDOUT, json_encode([
        'phase' => $phase,
        'first_work_id' => $firstWorkId,
        'remaining_work_id' => $remainingWorkId,
        'work_states' => array_column($rows, 'state', 'work_id'),
        'work_attempts' => $workAttempts,
        'quota_attempts' => $quotaAttempts,
        'quota_windows' => $quotaWindows,
        'quota_totals' => $quotaTotals,
        'canonical_revisions' => $revisionCount,
        'canonical_heads' => $headCount,
        'checkpoint_high_water_session' => $checkpoint[0]['high_water_session'] ?? null,
        'resolved_gaps' => $resolvedGaps,
        'correction_handoffs' => $correctionCount,
        'native_transport_rows_remaining' => count($jobRows),
        'outbox_states' => $outbox,
    ], JSON_THROW_ON_ERROR | JSON_PRETTY_PRINT) . "\n");
} catch (Throwable $exception) {
    fwrite(STDERR, $exception::class . ': ' . $exception->getMessage() . "\n");
    exit(1);
}
