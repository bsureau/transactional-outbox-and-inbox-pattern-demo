<?php

declare(strict_types=1);

namespace App\Shared\Command\Domain\ValueObject;

enum MessageType: string
{
    case USER_CREATED = 'user_created';
    case USER_UPDATED = 'user_updated';
}
