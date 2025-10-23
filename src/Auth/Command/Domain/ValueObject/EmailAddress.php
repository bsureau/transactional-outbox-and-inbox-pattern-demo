<?php

declare(strict_types=1);

namespace App\Auth\Command\Domain\ValueObject;

use App\Auth\Command\Domain\Exception\InvalidEmailAddressException;

final readonly class EmailAddress implements \Stringable
{
    private string $value;

    /**
     * @throws InvalidEmailAddressException
     */
    public function __construct(
        string $value,
    ) {
        $this->value = \trim($value);
        if (false === \filter_var($value, \FILTER_VALIDATE_EMAIL)) {
            throw new InvalidEmailAddressException($this);
        }
    }

    public function __toString(): string
    {
        return $this->value;
    }
}
