<?php

declare(strict_types=1);

namespace App\Shared\Command\Domain\ValueObject;

use App\Shared\Command\Domain\Exception\InvalidMessageIdException;
use Assert\Assertion;
use Assert\AssertionFailedException;

final readonly class MessageId implements \Stringable
{
    /**
     * @throws InvalidMessageIdException
     */
    public function __construct(
        private string $value,
    ) {
        try {
            Assertion::uuid($value);
        } catch (AssertionFailedException $e) {
            throw new InvalidMessageIdException($this);
        }
    }

    public function __toString(): string
    {
        return $this->value;
    }
}
