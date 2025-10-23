<?php

declare(strict_types=1);

namespace App\Shared\Command\Domain\Entity;

use App\Shared\Command\Domain\Event\DomainEvent;

abstract class AggregateRoot
{
    /** @var DomainEvent[] $events */
    private array $events = [];

    public function addEvent(DomainEvent $event): void
    {
        $this->events[] = $event;
    }

    /** @return DomainEvent[] */
    public function pullEvents(): array
    {
        return $this->events;
    }
}
