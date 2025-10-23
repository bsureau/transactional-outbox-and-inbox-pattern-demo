<?php

declare(strict_types=1);

namespace App\Tests\Unit\Auth\Command\Application\Outbox;

use App\Auth\Command\Application\Outbox\ProcessOutboxCommand;
use App\Auth\Command\Application\Outbox\ProcessOutboxCommandHandler;
use App\Auth\Command\Domain\Event\UserCreated;
use App\Auth\Command\Domain\ValueObject\EmailAddress;
use App\Shared\Command\Domain\Entity\OutboxMessage;
use App\Shared\Command\Domain\Exception\InvalidLimitException;
use App\Shared\Command\Domain\Exception\InvalidMessageIdException;
use App\Shared\Command\Domain\Exception\InvalidMessagePayloadException;
use App\Shared\Command\Domain\Exception\InvalidMessageTypeException;
use App\Shared\Command\Domain\ValueObject\MessageId;
use App\Shared\Command\Domain\ValueObject\MessagePayload;
use App\Shared\Command\Domain\ValueObject\MessageStatus;
use App\Shared\Command\Domain\ValueObject\MessageType;
use App\Tests\Unit\Auth\Command\Infrastructure\Repository\InMemoryOutboxRepository;
use App\Tests\Unit\Auth\Command\Infrastructure\Service\InMemoryOutboxProcessor;
use PHPUnit\Framework\TestCase;
use Ramsey\Uuid\Uuid;

final class ProcessOutboxCommandHandlerTest extends TestCase
{
    private InMemoryOutboxRepository $outboxRepository;
    private InMemoryOutboxProcessor $outboxProcessor;
    private ProcessOutboxCommandHandler $processOutboxCommandHandler;

    /**
     * @throws InvalidMessageIdException
     * @throws InvalidMessagePayloadException
     */
    public function setUp(): void
    {
        $this->outboxRepository = new InMemoryOutboxRepository();
        $userCreatedEvent = new UserCreated(
            new EmailAddress('bob@example.com'),
        );
        $storedEvent = new OutboxMessage(
            new MessageId(Uuid::uuid4()->toString()),
            MessageType::USER_CREATED,
            new \DateTimeImmutable(),
            new MessagePayload(\json_encode($userCreatedEvent)),
            MessageStatus::PENDING,
        );
        $this->outboxRepository->save($storedEvent);
        $this->outboxProcessor = new InMemoryOutboxProcessor();
        $this->processOutboxCommandHandler = new ProcessOutboxCommandHandler(
            $this->outboxRepository,
            $this->outboxProcessor
        );
    }

    /**
     * @throws InvalidLimitException
     */
    public function test_it_process_message(): void
    {
        // GIVEN
        $processOutboxCommand = new ProcessOutboxCommand(100);

        // WHEN
        ($this->processOutboxCommandHandler)($processOutboxCommand);

        // THEN
        $this->assertCount(1, $this->outboxProcessor->messages());
    }

    /**
     * @throws InvalidLimitException
     */
    public function test_it_updates_message_status_when_processed(): void
    {
        // GIVEN
        $processOutboxCommand = new ProcessOutboxCommand(100);

        // WHEN
        ($this->processOutboxCommandHandler)($processOutboxCommand);

        // THEN
        $this->assertEquals(
            MessageStatus::PROCESSED,
            $this->outboxRepository->messages()[0]->status()
        );
    }

    /**
     * @throws InvalidLimitException
     */
    public function test_it_updates_message_status_when_failed(): void
    {
        // GIVEN
        $processOutboxCommand = new ProcessOutboxCommand(100);
        $this->outboxProcessor->setAvailable(false);

        // WHEN
        ($this->processOutboxCommandHandler)($processOutboxCommand);

        // THEN
        $this->assertEquals(
            MessageStatus::FAILED,
            $this->outboxRepository->messages()[0]->status()
        );
    }
}
