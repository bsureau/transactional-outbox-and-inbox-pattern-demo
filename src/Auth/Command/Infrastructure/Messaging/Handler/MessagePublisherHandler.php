<?php

declare(strict_types=1);

namespace App\Auth\Command\Infrastructure\Messaging\Handler;

use App\Shared\Command\Domain\Entity\OutboxMessage;

interface MessagePublisherHandler
{
    public function supports(OutboxMessage $message): bool;
    public function publish(OutboxMessage $message): void;
}
