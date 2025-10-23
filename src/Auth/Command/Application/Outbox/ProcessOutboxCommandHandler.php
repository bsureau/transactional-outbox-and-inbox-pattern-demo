<?php

declare(strict_types=1);

namespace App\Auth\Command\Application\Outbox;

use App\Shared\Command\Domain\Entity\OutboxMessage;
use App\Shared\Command\Domain\Exception\InvalidLimitException;
use App\Shared\Command\Domain\Repository\OutboxRepository;
use App\Shared\Command\Domain\Service\OutboxProcessor;
use App\Shared\Command\Domain\ValueObject\QueryLimit;

final readonly class ProcessOutboxCommandHandler
{
    public function __construct(
        private OutboxRepository $outboxRepository,
        private OutboxProcessor $outboxProcessor,
    ) {
    }

    /**
     * @throws InvalidLimitException
     */
    public function __invoke(ProcessOutboxCommand $command): void
    {
        $messages = $this->findPendingMessages($command->batchSize);

        foreach ($messages as $message) {
            $this->processMessage($message);
        }
    }

    /**
     * @throws InvalidLimitException
     *
     * @return OutboxMessage[]
     */
    public function findPendingMessages(int $batchSize): array
    {
        return $this->outboxRepository
            ->findAllPending(
                new QueryLimit($batchSize)
            );
    }

    public function processMessage(OutboxMessage $message): void
    {
        try {
            $this->outboxProcessor->process($message);
            $message->markAsProcessed();
        } catch (\Throwable $error) {
            $message->markAsFailed($error);
        }

        $this->outboxRepository->save($message);
    }
}
