<?php

declare(strict_types=1);

namespace App\Tests\Unit\Notification\Command\Application\Inbox;

use App\Notification\Command\Application\Inbox\RegisterInboxMessageCommand;
use App\Notification\Command\Application\Inbox\RegisterInboxMessageCommandHandler;
use App\Notification\Command\Domain\Repository\InboxRepository;
use App\Shared\Command\Domain\Entity\InboxMessage;
use App\Shared\Command\Domain\Exception\InboxMessageAlreadyRegisteredException;
use App\Shared\Command\Domain\Exception\InvalidMessageIdException;
use App\Shared\Command\Domain\Exception\InvalidMessagePayloadException;
use App\Shared\Command\Domain\ValueObject\MessageId;
use App\Shared\Command\Domain\ValueObject\MessagePayload;
use App\Shared\Command\Domain\ValueObject\MessageStatus;
use App\Shared\Command\Domain\ValueObject\MessageType;
use App\Tests\Unit\Notification\Command\Infrastructure\Repository\InMemoryInboxRepository;
use PHPUnit\Framework\TestCase;
use Ramsey\Uuid\Uuid;

final class RegisterInboxMessageCommandHandlerTest extends TestCase
{
    private InMemoryInboxRepository $inboxRepository;
    private RegisterInboxMessageCommandHandler $registerInboxMessageCommandHandler;

    public function setUp(): void
    {
        $this->inboxRepository = new InMemoryInboxRepository();
        $this->registerInboxMessageCommandHandler = new RegisterInboxMessageCommandHandler($this->inboxRepository);
    }

    /**
     * @throws InvalidMessageIdException
     * @throws InboxMessageAlreadyRegisteredException
     * @throws InvalidMessagePayloadException
     */
    public function test_it_stores_message_in_database(): void
    {
        // GIVEN
        $messageId = Uuid::uuid4()->toString();
        $registerInboxMessageCommand = new RegisterInboxMessageCommand(
            $messageId,
            MessageType::USER_CREATED->value,
            '{"email": "bob@example.com"}',
        );

        // WHEN
        ($this->registerInboxMessageCommandHandler)($registerInboxMessageCommand);

        // THEN
        $this->assertEquals(
            $messageId,
            (string) $this->inboxRepository->messages()[$messageId]->id()
        );
    }

    /**
     * @throws InvalidMessageIdException
     * @throws InvalidMessagePayloadException
     */
    public function test_it_throws_exception_if_message_is_already_stored_in_database(): void
    {
        // GIVEN
        $messageId = Uuid::uuid4()->toString();
        $registerInboxMessageCommand = new RegisterInboxMessageCommand(
            $messageId,
            MessageType::USER_CREATED->value,
            '{"email": "bob@example.com"}',
        );

        $inboxMessage = new InboxMessage(
            new MessageId($registerInboxMessageCommand->messageId),
            MessageType::USER_CREATED,
            new \DateTimeImmutable(),
            new MessagePayload($registerInboxMessageCommand->messagePayload),
            MessageStatus::PENDING,
        );

        $this->inboxRepository->save($inboxMessage);

        // WHEN/THEN
        $this->expectException(InboxMessageAlreadyRegisteredException::class);
        ($this->registerInboxMessageCommandHandler)($registerInboxMessageCommand);
    }
}