<?php

declare(strict_types=1);

namespace App\Auth\Command\Domain\Exception;

use App\Auth\Command\Domain\ValueObject\Password;

final class InvalidPasswordException extends \Exception
{
    public function __construct(Password $password)
    {
        parent::__construct(
            \sprintf(
                'Invalid password "%s". Must contain at least 8 characters, one uppercase letter, one lowercase letter and one digit.',
                $password,
            )
        );
    }
}
