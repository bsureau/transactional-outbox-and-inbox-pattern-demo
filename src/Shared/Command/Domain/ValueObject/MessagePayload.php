<?php

declare(strict_types=1);

namespace App\Shared\Command\Domain\ValueObject;

use App\Shared\Command\Domain\Exception\InvalidMessagePayloadException;
use Assert\Assertion;
use Assert\AssertionFailedException;

final readonly class MessagePayload implements \Stringable
{
    /**
     * @throws InvalidMessagePayloadException
     */
    public function __construct(
        private string $value,
    ) {
        try {
            Assertion::isJsonString($value);
        } catch (AssertionFailedException $e) {
            throw new InvalidMessagePayloadException($this);
        }
    }

    public function __toString(): string
    {
        return $this->value;
    }
}
