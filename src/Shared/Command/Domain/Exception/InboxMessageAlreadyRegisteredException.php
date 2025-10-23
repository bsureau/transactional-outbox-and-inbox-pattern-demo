<?php

declare(strict_types=1);

namespace App\Shared\Command\Domain\Exception;

use App\Shared\Command\Domain\ValueObject\MessageId;

final class InboxMessageAlreadyRegisteredException extends \Exception
{
    public function __construct(MessageId $messageId)
    {
        parent::__construct(
            \sprintf(
                'Inbox message with id "%s" is already registered.',
                $messageId
            )
        );
    }
}
