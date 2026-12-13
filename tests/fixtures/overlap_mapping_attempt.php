<?php

declare(strict_types=1);

$database = getenv('DB_DATABASE');
$username = getenv('DB_USERNAME');
$password = getenv('DB_PASSWORD');
$host = getenv('DB_HOST') ?: '127.0.0.1';
$port = getenv('DB_PORT') ?: '5432';

if (!is_string($database) || !is_string($username) || !is_string($password)) {
    fwrite(STDERR, "Missing isolated database environment.\n");
    exit(1);
}

$pdo = new PDO(
    "pgsql:host={$host};port={$port};dbname={$database}",
    $username,
    $password,
    [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION],
);
$pdo->exec("SET application_name = 'seeknail_mapping_overlap_race'");
$lock = $pdo->query(
    "SELECT pg_try_advisory_xact_lock(hashtextextended('SYNTHETIC_FIXTURE' || chr(31) || 'RACE:TEST01', 0))",
)->fetchColumn();

if ($lock !== false && $lock !== 'f') {
    fwrite(STDOUT, "LOCK_NOT_HELD\n");
    exit(3);
}

fwrite(STDOUT, "LOCK_HELD\n");
fflush(STDOUT);

try {
    $statement = $pdo->prepare(
        <<<'SQL'
INSERT INTO instrument_mappings (
    mapping_id, instrument_id, provider_code, provider_symbol, valid_from,
    valid_to, mapping_version, verification_status, evidence_ref
) VALUES (?, ?, 'SYNTHETIC_FIXTURE', 'RACE:TEST01', '2021-01-01', '2023-01-01',
          'synthetic-map-v1', 'verified', ?)
SQL,
    );
    $statement->execute([
        '40000000-0000-4000-8000-000000000003',
        '30000000-0000-4000-8000-000000000002',
        '20000000-0000-4000-8000-000000000002',
    ]);
    exit(0);
} catch (PDOException $exception) {
    if ($exception->getCode() === '23P01') {
        exit(2);
    }

    fwrite(STDERR, $exception->getMessage() . "\n");
    exit(1);
}
