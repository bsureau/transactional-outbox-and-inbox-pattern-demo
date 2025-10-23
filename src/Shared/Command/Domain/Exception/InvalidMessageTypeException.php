<?php

declare(strict_types=1);

namespace App\Shared\Command\Domain\Exception;

use App\Shared\Command\Domain\ValueObject\MessageType;

final class InvalidMessageTypeException extends \Exception
{
    public function __construct(MessageType $eventType)
    {
        parent::__construct(
            \sprintf(
                'Invalid event type "%s".',
                $eventType->value,
            )
        );
    }
}
