<?php

declare(strict_types=1);

namespace App\Auth\Command\Domain\Exception;

use App\Auth\Command\Domain\ValueObject\UserId;

final class InvalidUserIdException extends \Exception
{
    public function __construct(UserId $userId)
    {
        parent::__construct(
            \sprintf(
                'Invalid user id "%s".',
                $userId,
            )
        );
    }
}
