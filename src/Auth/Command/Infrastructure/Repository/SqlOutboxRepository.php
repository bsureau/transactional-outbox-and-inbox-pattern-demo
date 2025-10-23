<?php

declare(strict_types=1);

namespace App\Auth\Command\Infrastructure\Repository;

use App\Shared\Command\Domain\Entity\OutboxMessage;
use App\Shared\Command\Domain\Repository\OutboxRepository;
use App\Shared\Command\Domain\ValueObject\MessageStatus;
use App\Shared\Command\Domain\ValueObject\QueryLimit;
use Doctrine\DBAL\Connection;
use Doctrine\DBAL\Exception;

final readonly class SqlOutboxRepository implements OutboxRepository
{
    public function __construct(
        private Connection $connection,
    ) {
    }

    /**
     * @throws Exception
     */
    public function save(OutboxMessage $message): void
    {
        $this->connection
            ->executeStatement(
                'INSERT INTO auth.outbox (id, type, occurred_on, payload, status, error) 
                     VALUES (:id, :type, :occurredOn, :payload, :status, :error)
                     ON CONFLICT (id) 
                     DO UPDATE SET status = :status, error = :error',
                [
                    'id' => (string) $message->id(),
                    'type' => $message->type()->value,
                    'occurredOn' => $message->occurredOn()->format('Y-m-d H:i:s'),
                    'payload' => (string) $message->payload(),
                    'status' => $message->status()->value,
                    'error' => (string) $message->error(),
                ]
            );
    }

    /**
     * @throws \Exception
     *
     * @return OutboxMessage[]
     */
    public function findAllPending(QueryLimit $limit): array
    {
        $results = $this->connection
            ->fetchAllAssociative(
                'SELECT * 
                    FROM auth.outbox 
                    WHERE status = :status 
                    LIMIT :limit
                    FOR UPDATE SKIP LOCKED',
                [
                    'status' => MessageStatus::PENDING->value,
                    'limit' => $limit->toInt(),
                ]
            );

        $messages = [];
        foreach ($results as $result) {
            $messages[] = OutboxMessage::fromData($result);
        }

        return $messages;
    }
}
