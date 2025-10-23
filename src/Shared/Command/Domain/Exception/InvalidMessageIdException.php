<?php

declare(strict_types=1);

namespace App\Shared\Command\Domain\Exception;

use App\Shared\Command\Domain\ValueObject\MessageId;

final class InvalidMessageIdException extends \Exception
{
    public function __construct(MessageId $eventId)
    {
        parent::__construct(
            \sprintf(
                'Invalid event id "%s".',
                $eventId,
            )
        );
    }
}
