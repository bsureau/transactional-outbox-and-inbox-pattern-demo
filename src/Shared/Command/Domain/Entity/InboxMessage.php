<?php

declare(strict_types=1);

namespace App\Shared\Command\Domain\Entity;

use App\Shared\Command\Domain\Exception\InvalidMessageIdException;
use App\Shared\Command\Domain\Exception\InvalidMessagePayloadException;
use App\Shared\Command\Domain\ValueObject\MessageError;
use App\Shared\Command\Domain\ValueObject\MessageId;
use App\Shared\Command\Domain\ValueObject\MessagePayload;
use App\Shared\Command\Domain\ValueObject\MessageStatus;
use App\Shared\Command\Domain\ValueObject\MessageType;

final class InboxMessage
{
    public function __construct(
        private readonly MessageId $id,
        private readonly MessageType $type,
        private readonly \DateTimeImmutable $receivedOn,
        private readonly MessagePayload $payload,
        private MessageStatus $status,
        private ?MessageError $error = null,
    ) {
    }

    public function markAsProcessed(): void
    {
        $this->status = MessageStatus::PROCESSED;
    }

    public function markAsFailed(\Throwable $error): void
    {
        $this->status = MessageStatus::FAILED;
        $this->error = new MessageError($error->getMessage());
    }

    public function id(): MessageId
    {
        return $this->id;
    }

    public function type(): MessageType
    {
        return $this->type;
    }

    public function receivedOn(): \DateTimeImmutable
    {
        return $this->receivedOn;
    }

    public function payload(): MessagePayload
    {
        return $this->payload;
    }

    public function status(): MessageStatus
    {
        return $this->status;
    }

    public function error(): ?MessageError
    {
        return $this->error;
    }

    /**
     * @throws InvalidMessageIdException
     * @throws InvalidMessagePayloadException
     * @throws \DateMalformedStringException
     */
    public static function fromData(array $data): InboxMessage
    {
        return new InboxMessage(
            new MessageId($data['id']),
            MessageType::from($data['type']),
            new \DateTimeImmutable($data['received_on']),
            new MessagePayload($data['payload']),
            MessageStatus::from($data['status']),
        );
    }
}
