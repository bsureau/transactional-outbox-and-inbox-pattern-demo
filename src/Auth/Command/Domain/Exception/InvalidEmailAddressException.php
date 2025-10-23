<?php

declare(strict_types=1);

namespace App\Auth\Command\Domain\Exception;

use App\Auth\Command\Domain\ValueObject\EmailAddress;

final class InvalidEmailAddressException extends \Exception
{
    public function __construct(EmailAddress $emailAddress)
    {
        parent::__construct(
            \sprintf(
                'Invalid email address "%s".',
                $emailAddress,
            )
        );
    }
}
