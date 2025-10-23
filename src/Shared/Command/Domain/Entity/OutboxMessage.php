<?php

declare(strict_types=1);

namespace App\Shared\Command\Domain\Entity;

use App\Shared\Command\Domain\Exception\InvalidMessageIdException;
use App\Shared\Command\Domain\Exception\InvalidMessagePayloadException;
use App\Shared\Command\Domain\Exception\InvalidMessageTypeException;
use App\Shared\Command\Domain\ValueObject\MessageError;
use App\Shared\Command\Domain\ValueObject\MessageId;
use App\Shared\Command\Domain\ValueObject\MessagePayload;
use App\Shared\Command\Domain\ValueObject\MessageStatus;
use App\Shared\Command\Domain\ValueObject\MessageType;

final class OutboxMessage
{
    public function __construct(
        private readonly MessageId $id,
        private readonly MessageType $type,
        private readonly \DateTimeImmutable $occurredOn,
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

    public function occurredOn(): \DateTimeImmutable
    {
        return $this->occurredOn;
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
     * @throws InvalidMessageTypeException
     * @throws InvalidMessagePayloadException
     * @throws \DateMalformedStringException
     * @throws InvalidMessageIdException
     */
    public static function fromData(array $data): OutboxMessage
    {
        return new OutboxMessage(
            new MessageId($data['id']),
            MessageType::from($data['type']),
            new \DateTimeImmutable($data['occurred_on']),
            new MessagePayload($data['payload']),
            MessageStatus::from($data['status']),
        );
    }
}
