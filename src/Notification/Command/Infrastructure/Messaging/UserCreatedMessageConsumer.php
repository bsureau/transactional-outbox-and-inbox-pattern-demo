<?php

declare(strict_types=1);

namespace App\Notification\Command\Infrastructure\Messaging;

use App\Notification\Command\Application\Inbox\RegisterInboxMessageCommand;
use App\Shared\Command\Domain\ValueObject\MessageType;
use App\Shared\Command\Infrastructure\Messaging\RabbitMqConnection;
use PhpAmqpLib\Message\AMQPMessage;
use Psr\Log\LoggerInterface;
use Symfony\Component\Messenger\MessageBusInterface;

final readonly class UserCreatedMessageConsumer
{
    private const string QUEUE_NAME = 'notifications.user_created';

    public function __construct(
        private RabbitMqConnection $connection,
        private MessageBusInterface $commandBus,
        private LoggerInterface $logger,
    ) {
    }

    public function consume(): void
    {
        $channel = $this->connection->channel();

        $channel->queue_declare(
            self::QUEUE_NAME,
            false,
            true,
            false,
            false
        );

        $channel->basic_qos(
            0,
            1,
            false
        );

        $callback = function (AMQPMessage $message) use ($channel): void {
            try {
                $this->commandBus
                    ->dispatch(
                        new RegisterInboxMessageCommand(
                            $message->get('message_id'),
                            MessageType::USER_CREATED->value,
                            $message->getBody(),
                        )
                    );

                $channel->basic_ack($message->get('delivery_tag'));
            } catch (\Throwable $e) {

                $this->logger->error('Error processing user created message', [
                    'error' => $e->getMessage(),
                    'message_id' => $message->get('message_id'),
                ]);

                $channel->basic_nack($message->get('delivery_tag'), false, true);
            }
        };

        $channel->basic_consume(
            self::QUEUE_NAME,
            '',
            false,
            false,
            false,
            false,
            $callback
        );

        while (true) {
            try {
                $channel->wait();
            } catch (\Throwable $e) {
                $this->logger->error('Error in consumer loop', [
                    'error' => $e::class,
                ]);

                break;
            }
        }
    }
}
