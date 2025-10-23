<?php

declare(strict_types=1);

namespace App\Shared\Command\Domain\ValueObject;

enum MessageStatus: string
{
    case PENDING = 'pending';
    case PROCESSED = 'processed';
    case FAILED = 'failed';
}
