<?php

declare(strict_types=1);

namespace App\Auth\Command\Domain\Event;

use App\Auth\Command\Domain\ValueObject\EmailAddress;
use App\Shared\Command\Domain\Event\DomainEvent;

final readonly class UserCreated implements DomainEvent
{
    public function __construct(
        private EmailAddress $emailAddress,
    ) {
    }

    public function jsonSerialize(): array
    {
        return [
            'email' => (string) $this->emailAddress,
        ];
    }
}
