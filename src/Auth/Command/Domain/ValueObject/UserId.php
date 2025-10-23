<?php

declare(strict_types=1);

namespace App\Auth\Command\Domain\ValueObject;

use App\Auth\Command\Domain\Exception\InvalidUserIdException;
use Assert\Assertion;
use Assert\AssertionFailedException;

final readonly class UserId implements \Stringable
{
    /**
     * @throws InvalidUserIdException
     */
    public function __construct(
        private string $value,
    ) {
        try {
            Assertion::uuid($value);
        } catch (AssertionFailedException $e) {
            throw new InvalidUserIdException($this);
        }
    }

    public function __toString(): string
    {
        return $this->value;
    }
}
