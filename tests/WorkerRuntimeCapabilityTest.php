<?php

declare(strict_types=1);

it('fails closed when the PHP CLI lacks Marko worker signal capabilities', function (): void {
    $process = proc_open(
        [PHP_BINARY, '-n', dirname(__DIR__) . '/bin/require-pcntl.php'],
        [
            0 => ['pipe', 'r'],
            1 => ['pipe', 'w'],
            2 => ['pipe', 'w'],
        ],
        $pipes,
    );

    expect($process)->not->toBeFalse();

    fclose($pipes[0]);
    $stdout = stream_get_contents($pipes[1]);
    $stderr = stream_get_contents($pipes[2]);
    fclose($pipes[1]);
    fclose($pipes[2]);
    $exitCode = proc_close($process);

    expect($exitCode)->toBe(78)
        ->and($stdout)->toBe('')
        ->and($stderr)->toContain('required PHP extension ext-pcntl is not loaded');
});
