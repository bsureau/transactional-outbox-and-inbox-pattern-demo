<?php

declare(strict_types=1);

namespace App\Notification\Command\Ui\Cli\ConsumeUserCreated;

use App\Notification\Command\Infrastructure\Messaging\UserCreatedMessageConsumer;
use Psr\Log\LoggerInterface;
use Symfony\Component\Console\Attribute\AsCommand;
use Symfony\Component\Console\Command\Command;

#[AsCommand(name: 'app:notification:consume-user-created')]
final readonly class ConsumeUserCreatedCommandCli
{
    public function __construct(
        private UserCreatedMessageConsumer $consumer,
        private LoggerInterface $logger,
    ) {
    }

    public function __invoke(): int
    {
        try {
            $this->logger->info('Starting to consume user created messages');

            $this->consumer->consume();

            return Command::SUCCESS;
        } catch (\Throwable $e) {
            $this->logger->error(
                'Error consuming user created messages',
                [
                    'error' => $e->getMessage(),
                    'exception' => $e,
                ]
            );

            return Command::FAILURE;
        }
    }
}
