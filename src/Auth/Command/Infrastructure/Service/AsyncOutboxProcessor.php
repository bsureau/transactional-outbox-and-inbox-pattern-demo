<?php

declare(strict_types=1);

namespace App\Auth\Command\Infrastructure\Service;

use App\Auth\Command\Infrastructure\Messaging\Handler\MessagePublisherHandlerRegistry;
use App\Shared\Command\Domain\Entity\OutboxMessage;
use App\Shared\Command\Domain\Service\OutboxProcessor;

final readonly class AsyncOutboxProcessor implements OutboxProcessor
{
    public function __construct(
        private MessagePublisherHandlerRegistry $messagePublisherHandlerRegistry,
    ) {
    }

    /**
     * @throws \Exception
     */
    public function process(OutboxMessage $message): void
    {
        foreach ($this->messagePublisherHandlerRegistry as $messagePublisherHandler) {
            if (true === $messagePublisherHandler->supports($message)) {
                $messagePublisherHandler->publish($message);

                return;
            }
        }

        throw new \Exception(
            \sprintf(
                'Could not process message %s. No message publisher handler found.',
                $message->type()->value
            ),
        );
    }
}
