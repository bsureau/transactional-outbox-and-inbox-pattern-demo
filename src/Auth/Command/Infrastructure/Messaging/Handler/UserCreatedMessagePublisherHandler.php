<?php

declare(strict_types=1);

namespace App\Auth\Command\Infrastructure\Messaging\Handler;

use App\Shared\Command\Domain\Entity\OutboxMessage;
use App\Shared\Command\Domain\ValueObject\MessageType;
use App\Shared\Command\Infrastructure\Messaging\RabbitMqConnection;
use PhpAmqpLib\Message\AMQPMessage;

final readonly class UserCreatedMessagePublisherHandler implements MessagePublisherHandler
{
    private const string EXCHANGE = 'auth.events';

    private const string ROUTING_KEY = 'user.created';

    public function __construct(
        private RabbitMqConnection $connection,
    ) {
    }

    public function supports(OutboxMessage $message): bool
    {
        return $message->type()->value === MessageType::USER_CREATED->value;
    }

    public function publish(OutboxMessage $message): void
    {
        $message = new AMQPMessage(
            (string) $message->payload(),
            [
                'message_id' => (string) $message->id(), // Used to ensure idempotency
                'content_type' => 'application/json',
                'delivery_mode' => 2, // persistent
            ]
        );

        $this->connection
            ->channel()
            ->basic_publish(
                $message,
                self::EXCHANGE,
                self::ROUTING_KEY
            );
    }
}
