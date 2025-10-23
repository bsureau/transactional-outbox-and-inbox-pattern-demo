<?php

declare(strict_types=1);

namespace App\Notification\Command\Infrastructure\Repository;

use App\Notification\Command\Domain\Repository\InboxRepository;
use App\Shared\Command\Domain\Entity\InboxMessage;
use App\Shared\Command\Domain\Exception\InvalidMessageIdException;
use App\Shared\Command\Domain\Exception\InvalidMessagePayloadException;
use App\Shared\Command\Domain\ValueObject\MessageId;
use Doctrine\DBAL\Connection;
use Doctrine\DBAL\Exception;

final readonly class SqlInboxRepository implements InboxRepository
{
    public function __construct(
        private Connection $connection,
    ) {
    }

    /**
     * @throws InvalidMessageIdException
     * @throws InvalidMessagePayloadException
     * @throws \DateMalformedStringException
     * @throws Exception
     */
    public function get(MessageId $id): ?InboxMessage
    {
        $result = $this->connection
            ->fetchAssociative(
                'SELECT * 
                        FROM notification.inbox 
                        WHERE id = :id',
                [
                    'id' => (string) $id,
                ]
            );

        if (false === $result) {
            return null;
        }

        return InboxMessage::fromData($result);
    }

    /**
     * @throws Exception
     */
    public function save(InboxMessage $message): void
    {
        $this->connection
            ->executeStatement(
                'INSERT INTO notification.inbox (id, type, received_on, payload, status, error) 
                     VALUES (:id, :type, :receivedOn, :payload, :status, :error)
                     ON CONFLICT (id) 
                     DO UPDATE SET status = :status, error = :error',
                [
                    'id' => (string) $message->id(),
                    'type' => $message->type()->value,
                    'receivedOn' => $message->receivedOn()->format('Y-m-d H:i:s'),
                    'payload' => (string) $message->payload(),
                    'status' => $message->status()->value,
                    'error' => (string) $message->error(),
                ]
            );
    }
}
