<?php

declare(strict_types=1);

namespace App\Notification\Command\Domain\Repository;

use App\Shared\Command\Domain\Entity\InboxMessage;
use App\Shared\Command\Domain\ValueObject\MessageId;

interface InboxRepository
{
    public function get(MessageId $id): ?InboxMessage;
    public function save(InboxMessage $message): void;
}
