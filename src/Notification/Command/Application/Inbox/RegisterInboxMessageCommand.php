<?php

declare(strict_types=1);

namespace App\Notification\Command\Application\Inbox;

final readonly class RegisterInboxMessageCommand
{
    public function __construct(
        public string $messageId,
        public string $messageType,
        public string $messagePayload,
    ) {
    }
}
