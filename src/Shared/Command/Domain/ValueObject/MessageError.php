<?php

declare(strict_types=1);

namespace App\Shared\Command\Domain\ValueObject;

final readonly class MessageError implements \Stringable
{
    public function __construct(
        private string $value,
    ) {
    }

    public function __toString(): string
    {
        return $this->value;
    }
}
