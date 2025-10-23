<?php

declare(strict_types=1);

namespace App\Auth\Command\Domain\ValueObject;

use App\Auth\Command\Domain\Exception\InvalidPasswordException;

final readonly class Password implements \Stringable
{
    /**
     * @throws InvalidPasswordException
     */
    public function __construct(
        private string $value,
    ) {
        if (1 !== \preg_match(
            '/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d).{8,}$/',
            $this->value
        )
        ) {
            throw new InvalidPasswordException($this);
        }
    }
    public function __toString(): string
    {
        return $this->value;
    }
}
