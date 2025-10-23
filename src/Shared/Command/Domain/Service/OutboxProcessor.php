<?php

declare(strict_types=1);

namespace App\Shared\Command\Domain\Service;

use App\Shared\Command\Domain\Entity\OutboxMessage;

interface OutboxProcessor
{
    public function process(OutboxMessage $message): void;
}
