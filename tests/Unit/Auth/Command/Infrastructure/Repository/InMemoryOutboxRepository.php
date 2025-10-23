<?php

declare(strict_types=1);

namespace App\Tests\Unit\Auth\Command\Infrastructure\Repository;

use App\Shared\Command\Domain\Entity\OutboxMessage;
use App\Shared\Command\Domain\Repository\OutboxRepository;
use App\Shared\Command\Domain\ValueObject\QueryLimit;
use App\Shared\Command\Domain\ValueObject\MessageStatus;

final class InMemoryOutboxRepository implements OutboxRepository
{
    /** @var OutboxMessage[] */
    private array $outboxMessages = [];

    public function save(OutboxMessage $message): void
    {
        $this->outboxMessages[(string) $message->id()] = $message;
    }

    /** @return OutboxMessage[] */
    public function messages(): array
    {
        return \array_values($this->outboxMessages);
    }

    /**
     * @return OutboxMessage[]
     */
    public function findAllPending(QueryLimit $limit): array
    {
        return \array_slice(
            \array_filter(
                $this->outboxMessages,
                fn(OutboxMessage $message) => MessageStatus::PENDING === $message->status()
            ),
            0,
            $limit->toInt()
        );
    }
}
