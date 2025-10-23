<?php

declare(strict_types=1);

namespace App\Shared\Command\Domain\ValueObject;

use App\Shared\Command\Domain\Exception\InvalidLimitException;
use Assert\Assertion;
use Assert\AssertionFailedException;

final readonly class QueryLimit
{
    public const int MIN_LIMIT = 1;
    public const int MAX_LIMIT = 100;

    /**
     * @throws InvalidLimitException
     */
    public function __construct(
        private int $value,
    ) {
        try {
            Assertion::between($this->value, self::MIN_LIMIT, self::MAX_LIMIT);
        } catch (AssertionFailedException $e) {
            throw new InvalidLimitException($this);
        }
    }

    public function toInt(): int
    {
        return $this->value;
    }
}
