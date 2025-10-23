<?php

declare(strict_types=1);

namespace App\Auth\Command\Application\Outbox;

final readonly class ProcessOutboxCommand
{
    public function __construct(
        public int $batchSize,
    ) {
    }
}
