<?php

declare(strict_types=1);

namespace App\Notification\Command\Application\Inbox;

use App\Notification\Command\Domain\Repository\InboxRepository;
use App\Shared\Command\Domain\Entity\InboxMessage;
use App\Shared\Command\Domain\Exception\InboxMessageAlreadyRegisteredException;
use App\Shared\Command\Domain\Exception\InvalidMessageIdException;
use App\Shared\Command\Domain\Exception\InvalidMessagePayloadException;
use App\Shared\Command\Domain\ValueObject\MessageId;
use App\Shared\Command\Domain\ValueObject\MessagePayload;
use App\Shared\Command\Domain\ValueObject\MessageStatus;
use App\Shared\Command\Domain\ValueObject\MessageType;

final readonly class RegisterInboxMessageCommandHandler
{
    public function __construct(
        private InboxRepository $inboxRepository,
    ) {
    }

    /**
     * @throws InvalidMessagePayloadException
     * @throws InvalidMessageIdException
     * @throws InboxMessageAlreadyRegisteredException
     */
    public function __invoke(RegisterInboxMessageCommand $command): void
    {
        $messageId = new MessageId($command->messageId);
        $this->verifyIfMessageAlreadyRegistered($messageId);

        $this->registerInboxMessage(
            $messageId,
            MessageType::from($command->messageType),
            new MessagePayload($command->messagePayload),
        );
    }

    /**
     * @throws InboxMessageAlreadyRegisteredException
     */
    private function verifyIfMessageAlreadyRegistered(MessageId $messageId): void
    {
        if (null !== $this->inboxRepository->get($messageId)) {
            throw new InboxMessageAlreadyRegisteredException($messageId);
        }
    }

    private function registerInboxMessage(
        MessageId $messageId,
        MessageType $messageType,
        MessagePayload $messagePayload,
    ): void {
        $inboxMessage = new InboxMessage(
            $messageId,
            $messageType,
            new \DateTimeImmutable(),
            $messagePayload,
            MessageStatus::PENDING,
        );

        $this->inboxRepository->save($inboxMessage);
    }
}
