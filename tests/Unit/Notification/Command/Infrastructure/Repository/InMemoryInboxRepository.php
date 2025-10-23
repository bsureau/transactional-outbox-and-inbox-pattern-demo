<?php

declare(strict_types=1);

namespace App\Tests\Unit\Notification\Command\Infrastructure\Repository;

use App\Notification\Command\Domain\Repository\InboxRepository;
use App\Shared\Command\Domain\Entity\InboxMessage;
use App\Shared\Command\Domain\ValueObject\MessageId;

final class InMemoryInboxRepository implements InboxRepository
{
    /** @var InboxMessage[] */
    private array $messages = [];

    public function get(MessageId $id): ?InboxMessage
    {
        if (isset($this->messages[(string) $id])) {
            return $this->messages[(string) $id];
        }
        return null;
    }

    public function save(InboxMessage $message): void
    {
        $this->messages[(string) $message->id()] = $message;
    }

    /** @return InboxMessage[] */
    public function messages(): array
    {
        return $this->messages;
    }
}