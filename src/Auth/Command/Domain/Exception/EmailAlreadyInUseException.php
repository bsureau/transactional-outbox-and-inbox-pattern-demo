<?php

declare(strict_types=1);

namespace App\Auth\Command\Domain\Exception;

use App\Auth\Command\Domain\ValueObject\EmailAddress;

final class EmailAlreadyInUseException extends \Exception
{
    public function __construct(EmailAddress $emailAddress)
    {
        parent::__construct(
            \sprintf(
                'Email address "%s" is already in use.',
                $emailAddress,
            )
        );
    }
}
