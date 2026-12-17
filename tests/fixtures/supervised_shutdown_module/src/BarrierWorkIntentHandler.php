<?php

declare(strict_types=1);

namespace Tests\SupervisedShutdown;

use App\Operations\BackgroundJobs\WorkClaim;
use App\Operations\BackgroundJobs\WorkExecutionResult;
use App\Operations\BackgroundJobs\WorkIntentHandlerInterface;
use App\Operations\BackgroundJobs\SyntheticCandleIngestionWorkHandler;
use RuntimeException;

final readonly class BarrierWorkIntentHandler implements WorkIntentHandlerInterface
{
    public function __construct(
        private SyntheticCandleIngestionWorkHandler $handler,
    ) {
    }

    public function handle(WorkClaim $claim, array $intent): WorkExecutionResult
    {
        $directory = getenv('M026_SUPERVISED_BARRIER_DIR');
        if (!is_string($directory) || $directory === '') {
            throw new RuntimeException('Synthetic supervised shutdown barrier directory is not configured.');
        }

        $lock = @fopen($directory . '/barrier.claim', 'x');
        if ($lock !== false) {
            fclose($lock);
            file_put_contents(
                $directory . '/claimed.json',
                json_encode([
                    'work_id' => $claim->workId,
                    'worker_pid' => getmypid(),
                    'claimed_at_ns' => hrtime(true),
                ], JSON_THROW_ON_ERROR),
                LOCK_EX,
            );

            $guardDeadline = hrtime(true) + 40_000_000_000;
            while (!is_file($directory . '/release.json')) {
                if (hrtime(true) >= $guardDeadline) {
                    throw new RuntimeException('Synthetic barrier exceeded its 40-second guard.');
                }
                usleep(1000);
            }
        } elseif (!is_file($directory . '/barrier.claim')) {
            throw new RuntimeException('Could not acquire the synthetic in-flight barrier.');
        }

        return $this->handler->handle($claim, $intent);
    }
}
