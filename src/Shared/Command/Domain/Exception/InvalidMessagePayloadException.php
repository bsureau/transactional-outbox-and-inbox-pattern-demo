<?php

declare(strict_types=1);

namespace App\Shared\Command\Domain\Exception;

use App\Shared\Command\Domain\ValueObject\MessagePayload;

final class InvalidMessagePayloadException extends \Exception
{
    public function __construct(MessagePayload $eventPayload)
    {
        parent::__construct(
            \sprintf(
                'Invalid event payload "%s".',
                $eventPayload,
            )
        );
    }
}
