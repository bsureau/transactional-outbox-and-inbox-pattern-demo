<?php

declare(strict_types=1);

namespace App\Auth\Command\Ui\Cli\ProcessOutbox;

use App\Auth\Command\Application\Outbox\ProcessOutboxCommand;
use Psr\Log\LoggerInterface;
use Symfony\Component\Console\Attribute\AsCommand;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Messenger\MessageBusInterface;

#[AsCommand(name: 'app:auth:process-outbox')]
final readonly class ProcessOutboxCommandCli
{
    public function __construct(
        private MessageBusInterface $commandBus,
        private LoggerInterface $logger,
    ) {
    }

    public function __invoke(): int
    {
        try {
            $this->commandBus->dispatch(
                new ProcessOutboxCommand(
                    batchSize: 100,
                )
            );

            return Command::SUCCESS;
        } catch (\Throwable $e) {
            $this->logger
                ->error(
                    $e->getMessage(),
                    [
                        'exception' => $e,
                    ]
                );

            return Command::FAILURE;
        }
    }
}
