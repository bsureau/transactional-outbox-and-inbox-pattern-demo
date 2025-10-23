<?php

declare(strict_types=1);

namespace App\Tests\Unit\Auth\Command\Infrastructure\Service;

use App\Shared\Command\Domain\Entity\OutboxMessage;
use App\Shared\Command\Domain\Service\OutboxProcessor;

final class InMemoryOutboxProcessor implements OutboxProcessor
{
    private bool $isAvailable = true;

    /**
     * @var OutboxMessage[]
     */
    private array $messages = [];

    public function process(OutboxMessage $message): void
    {
        if (false === $this->isAvailable) {
            throw new \RuntimeException('Event publisher is not available');
        }
        $this->messages[] = $message;
    }

    public function messages(): array
    {
        return $this->messages;
    }

    public function setAvailable(bool $isAvailable): void
    {
        $this->isAvailable = $isAvailable;
    }
}
